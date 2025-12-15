<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenerimaanController extends Controller
{
    /**
     * Tampilkan form & tabel detail penerimaan.
     */
    public function create(Request $request, $idpenerimaan)
    {
        // Ambil header penerimaan + vendor + idpengadaan
        $penerimaan = DB::selectOne("
            SELECT 
                p.*,
                v.nama_vendor,
                pg.idpengadaan
            FROM penerimaan p
            JOIN pengadaan pg ON p.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.idvendor = v.idvendor
            WHERE p.idpenerimaan = ?
            LIMIT 1
        ", [$idpenerimaan]);

        if (!$penerimaan) {
            return redirect()
                ->route('penerimaan.index')
                ->with('error', 'Penerimaan tidak ditemukan.');
        }

        // search & filter barang
        $searchBarang = $request->get('search_barang');
        $filterBarang = $request->get('filter_barang');

        // DETAIL PENERIMAAN (boleh difilter barang)
        $sqlDetails  = "
            SELECT
                dp.*,
                b.nama AS nama_barang
            FROM detail_penerimaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenerimaan = ?
        ";
        $bindDetails = [$idpenerimaan];

        if (!empty($filterBarang)) {
            $sqlDetails   .= " AND dp.idbarang = ?";
            $bindDetails[] = $filterBarang;
        }

        $sqlDetails .= " ORDER BY dp.iddetail_penerimaan DESC";

        $details = collect(DB::select($sqlDetails, $bindDetails));

        // BARANG AKTIF UNTUK DROPDOWN (boleh di-search)
        $sqlBarang  = "SELECT * FROM barang WHERE status = '1'";
        $bindBarang = [];

        if (!empty($searchBarang)) {
            $sqlBarang   .= " AND nama LIKE ?";
            $bindBarang[] = '%' . $searchBarang . '%';
        }

        $sqlBarang .= " ORDER BY nama ASC";

        $barang = collect(DB::select($sqlBarang, $bindBarang));

        // 🔥 REKAP PENGADAAN: semua barang yang dipesan + sudah diterima + sisa
        $rekapPengadaan = collect(DB::select("
            SELECT 
                dp.idbarang,
                b.nama AS nama_barang,
                s.nama_satuan,
                dp.jumlah AS jumlah_dipesan,
                IFNULL(SUM(dp2.jumlah_terima), 0) AS jumlah_sudah_diterima,
                (dp.jumlah - IFNULL(SUM(dp2.jumlah_terima), 0)) AS sisa
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN penerimaan p2 ON p2.idpengadaan = dp.idpengadaan
            LEFT JOIN detail_penerimaan dp2 
                ON dp2.idpenerimaan = p2.idpenerimaan
               AND dp2.idbarang = dp.idbarang
            WHERE dp.idpengadaan = ?
            GROUP BY 
                dp.idbarang,
                b.nama,
                s.nama_satuan,
                dp.jumlah
            ORDER BY b.nama ASC
        ", [$penerimaan->idpengadaan]));

        return view('admin.detail_penerimaan.create', compact(
            'idpenerimaan',
            'penerimaan',
            'barang',
            'details',
            'searchBarang',
            'filterBarang',
            'rekapPengadaan'
        ));
    }

    /**
     * Simpan detail penerimaan via stored procedure.
     */
    public function store(Request $request, $idpenerimaan)
    {
        // cek status penerimaan dulu
        $penerimaan = DB::selectOne("
            SELECT status FROM penerimaan WHERE idpenerimaan = ?
        ", [$idpenerimaan]);

        if (!$penerimaan) {
            return redirect()
                ->route('penerimaan.index')
                ->with('error', 'Penerimaan tidak ditemukan.');
        }

        if ($penerimaan->status != '1') {
            return redirect()
                ->route('detail_penerimaan.create', $idpenerimaan)
                ->with('error', 'Penerimaan sudah dikunci, tidak bisa menambah detail.');
        }

        // validasi
        $request->merge(['idpenerimaan' => $idpenerimaan]);
        $request->validate([
            'idpenerimaan'   => 'required|integer|exists:penerimaan,idpenerimaan',
            'idbarang'       => 'required|integer|exists:barang,idbarang',
            'jumlah_terima'  => 'required|integer|min:1',
        ]);

        try {
            DB::statement("CALL sp_insert_detail_penerimaan(?, ?, ?)", [
                $idpenerimaan,
                $request->idbarang,
                $request->jumlah_terima
            ]);

            return redirect()
                ->route('detail_penerimaan.create', $idpenerimaan)
                ->with('success', 'Detail penerimaan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan detail: ' . $e->getMessage());
        }
    }

    /**
     * Hapus detail penerimaan (kalau penerimaan masih draft).
     */
    public function destroy($iddetail)
    {
        // cari penerimaan terkait + statusnya
        $row = DB::selectOne("
            SELECT dp.idpenerimaan, p.status
            FROM detail_penerimaan dp
            JOIN penerimaan p ON p.idpenerimaan = dp.idpenerimaan
            WHERE dp.iddetail_penerimaan = ?
            LIMIT 1
        ", [$iddetail]);

        if (!$row) {
            return redirect()
                ->back()
                ->with('error', 'Detail penerimaan tidak ditemukan.');
        }

        if ($row->status != '1') {
            return redirect()
                ->back()
                ->with('error', 'Penerimaan sudah dikunci, tidak bisa menghapus detail.');
        }

        try {
            DB::delete("
                DELETE FROM detail_penerimaan
                WHERE iddetail_penerimaan = ?
            ", [$iddetail]);

            return redirect()
                ->route('detail_penerimaan.create', $row->idpenerimaan)
                ->with('success', 'Detail penerimaan dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus detail: ' . $e->getMessage());
        }
    }
}
