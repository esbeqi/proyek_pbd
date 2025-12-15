<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DetailPengadaanController extends Controller
{
    public function create(Request $request, $idpengadaan)
    {
        // header pengadaan + vendor
        $pengadaan = DB::selectOne("
            SELECT 
                p.*,
                v.nama_vendor
            FROM pengadaan p
            JOIN vendor v ON p.idvendor = v.idvendor
            WHERE p.idpengadaan = ?
            LIMIT 1
        ", [$idpengadaan]);

        if (!$pengadaan) {
            return redirect()
                ->route('pengadaan.index')
                ->with('error', 'Pengadaan tidak ditemukan.');
        }

        $searchBarang = $request->get('search_barang');
        $filterBarang = $request->get('filter_barang');

        // DETAIL PENGADAAN (bisa filter barang)
        $sqlDetails  = "
            SELECT 
                dp.*,
                b.nama AS nama_barang,
                s.nama_satuan
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpengadaan = ?
        ";
        $bindDetails = [$idpengadaan];

        if (!empty($filterBarang)) {
            $sqlDetails   .= " AND dp.idbarang = ?";
            $bindDetails[] = $filterBarang;
        }

        $sqlDetails .= " ORDER BY dp.iddetail_pengadaan DESC";

        $details = collect(DB::select($sqlDetails, $bindDetails));

        // BARANG AKTIF (bisa di-search)
        $sqlBarang  = "SELECT * FROM barang WHERE status = '1'";
        $bindBarang = [];

        if (!empty($searchBarang)) {
            $sqlBarang   .= " AND nama LIKE ?";
            $bindBarang[] = '%' . $searchBarang . '%';
        }

        $sqlBarang .= " ORDER BY nama ASC";

        $barang = collect(DB::select($sqlBarang, $bindBarang));

        return view('admin.detail_pengadaan.create', compact(
            'idpengadaan',
            'pengadaan',
            'details',
            'barang',
            'searchBarang',
            'filterBarang'
        ));
    }

    public function store(Request $request, $idpengadaan)
    {
        // Cek status pengadaan
        $pengadaan = DB::selectOne("
            SELECT status FROM pengadaan WHERE idpengadaan = ?
        ", [$idpengadaan]);

        if (!$pengadaan) {
            return redirect()
                ->route('pengadaan.index')
                ->with('error', 'Pengadaan tidak ditemukan.');
        }

        if ($pengadaan->status != '1') {
            return redirect()
                ->route('detail_pengadaan.create', $idpengadaan)
                ->with('error', 'Pengadaan sudah selesai, tidak bisa menambah detail.');
        }

        // Validasi
        $request->merge(['idpengadaan' => $idpengadaan]);
        $request->validate([
            'idpengadaan' => 'required|integer|exists:pengadaan,idpengadaan',
            'idbarang'    => 'required|integer|exists:barang,idbarang',
            'jumlah'      => 'required|integer|min:1',
        ]);

        try {
            DB::statement("CALL sp_insert_detail_pengadaan(?, ?, ?)", [
                $idpengadaan,
                $request->idbarang,
                $request->jumlah
            ]);

            return redirect()
                ->route('detail_pengadaan.create', $idpengadaan)
                ->with('success', 'Detail pengadaan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan detail: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // Cari pengadaan terkait detail ini + status
        $row = DB::selectOne("
            SELECT dp.idpengadaan, p.status
            FROM detail_pengadaan dp
            JOIN pengadaan p ON p.idpengadaan = dp.idpengadaan
            WHERE dp.iddetail_pengadaan = ?
            LIMIT 1
        ", [$id]);

        if (!$row) {
            return redirect()
                ->back()
                ->with('error', 'Detail pengadaan tidak ditemukan.');
        }

        if ($row->status != '1') {
            return redirect()
                ->back()
                ->with('error', 'Pengadaan sudah selesai, detail tidak bisa dihapus.');
        }

        try {
            DB::delete("
                DELETE FROM detail_pengadaan
                WHERE iddetail_pengadaan = ?
            ", [$id]);

            return redirect()
                ->route('detail_pengadaan.create', $row->idpengadaan)
                ->with('success', 'Detail pengadaan dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus detail: ' . $e->getMessage());
        }
    }
}
