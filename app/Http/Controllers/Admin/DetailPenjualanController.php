<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenjualanController extends Controller
{
    public function create(Request $request, $idpenjualan)
    {
        // Ambil header penjualan + user + margin
        $penjualan = DB::selectOne("
            SELECT 
                p.*,
                u.username,
                m.persen AS margin_persen
            FROM penjualan p
            JOIN user u ON p.iduser = u.iduser
            JOIN margin_penjualan m ON p.idmargin_penjualan = m.idmargin_penjualan
            WHERE p.idpenjualan = ?
            LIMIT 1
        ", [$idpenjualan]);

        if (!$penjualan) {
            return redirect()
                ->route('penjualan.index')
                ->with('error', 'Penjualan tidak ditemukan.');
        }

        // Search & filter barang
        $searchBarang = $request->get('search_barang');
        $filterBarang = $request->get('filter_barang');

        // Detail penjualan (bisa difilter per barang)
        $sqlDetails  = "
            SELECT 
                dp.*,
                b.nama AS nama_barang
            FROM detail_penjualan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenjualan = ?
        ";
        $bindDetails = [$idpenjualan];

        if (!empty($filterBarang)) {
            $sqlDetails   .= " AND dp.idbarang = ?";
            $bindDetails[] = $filterBarang;
        }

        $sqlDetails .= " ORDER BY dp.iddetail_penjualan DESC";

        $details = collect(DB::select($sqlDetails, $bindDetails));

        // Barang aktif untuk dropdown (boleh di-search)
        $sqlBarang  = "SELECT * FROM barang WHERE status = '1'";
        $bindBarang = [];

        if (!empty($searchBarang)) {
            $sqlBarang   .= " AND nama LIKE ?";
            $bindBarang[] = '%' . $searchBarang . '%';
        }

        $sqlBarang .= " ORDER BY nama ASC";

        $barang = collect(DB::select($sqlBarang, $bindBarang));

        return view('admin.detail_penjualan.create', compact(
            'idpenjualan',
            'penjualan',
            'details',
            'barang',
            'searchBarang',
            'filterBarang'
        ));
    }

    public function store(Request $request, $idpenjualan)
    {
        $request->merge(['idpenjualan' => $idpenjualan]);

        $request->validate([
            'idpenjualan' => 'required|integer|exists:penjualan,idpenjualan',
            'idbarang'    => 'required|integer|exists:barang,idbarang',
            'jumlah'      => 'required|integer|min:1',
        ]);

        try {
            DB::statement("CALL sp_insert_detail_penjualan(?, ?, ?)", [
                $idpenjualan,
                $request->idbarang,
                $request->jumlah
            ]);

            return redirect()
                ->route('detail_penjualan.create', $idpenjualan)
                ->with('success', 'Detail penjualan berhasil ditambahkan.');
        } catch (\Exception $e) {
            // Bisa error stok tidak cukup, barang tidak aktif, dsb (dari SIGNAL di SP / TRIGGER)
            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan detail: ' . $e->getMessage());
        }
    }
}
