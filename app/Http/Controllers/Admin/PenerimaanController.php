<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        // input dari query string
        $searchVendor = $request->get('search_vendor');   // untuk dropdown & pengadaan
        $filterVendor = $request->get('filter_vendor');   // untuk filter tabel penerimaan

        // --- Ambil vendor aktif untuk dropdown FILTER (boleh difilter nama) ---
        $sqlVendor  = "SELECT * FROM vendor WHERE status = '1'";
        $bindVendor = [];

        if (!empty($searchVendor)) {
            $sqlVendor   .= " AND nama_vendor LIKE ?";
            $bindVendor[] = '%' . $searchVendor . '%';
        }

        $sqlVendor .= " ORDER BY nama_vendor ASC";

        $vendors = collect(DB::select($sqlVendor, $bindVendor));

        // --- Ambil data penerimaan (join pengadaan, vendor, user), bisa difilter vendor ---
        $sqlPenerimaan  = "
            SELECT 
                p.idpenerimaan,
                p.created_at,
                p.status,
                v.nama_vendor,
                u.username,
                pg.idpengadaan
            FROM penerimaan p
            JOIN pengadaan pg ON p.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.idvendor = v.idvendor
            JOIN user u ON p.iduser = u.iduser
            WHERE 1 = 1
        ";
        $bindPenerimaan = [];

        if (!empty($filterVendor)) {
            $sqlPenerimaan   .= " AND v.idvendor = ?";
            $bindPenerimaan[] = $filterVendor;
        }

        $sqlPenerimaan .= " ORDER BY p.idpenerimaan DESC";

        $data = collect(DB::select($sqlPenerimaan, $bindPenerimaan));

        // --- Ambil pengadaan AKTIF untuk dropdown TAMBAH PENERIMAAN ---
        $sqlPengadaan  = "
            SELECT 
                pg.idpengadaan,
                v.nama_vendor
            FROM pengadaan pg
            JOIN vendor v ON pg.idvendor = v.idvendor
            WHERE pg.status = '1'
        ";
        $bindPengadaan = [];

        if (!empty($searchVendor)) {
            $sqlPengadaan   .= " AND v.nama_vendor LIKE ?";
            $bindPengadaan[] = '%' . $searchVendor . '%';
        }

        $sqlPengadaan .= " ORDER BY pg.idpengadaan DESC";

        $pengadaan = collect(DB::select($sqlPengadaan, $bindPengadaan));

        return view('admin.penerimaan.index', compact(
            'data',
            'vendors',
            'pengadaan',
            'searchVendor',
            'filterVendor'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|integer|exists:pengadaan,idpengadaan',
        ]);

        $iduser = auth()->id() ?? session('user_id') ?? 1;

        DB::insert("
            INSERT INTO penerimaan (created_at, status, idpengadaan, iduser)
            VALUES (?, '1', ?, ?)
        ", [
            now(),
            $request->idpengadaan,
            $iduser,
        ]);

        return redirect()
            ->route('penerimaan.index')
            ->with('success', 'Penerimaan baru berhasil dibuat.');
    }

    public function lock($idpenerimaan)
    {
        DB::update("
            UPDATE penerimaan
            SET status = '0'
            WHERE idpenerimaan = ?
        ", [$idpenerimaan]);

        return redirect()
            ->route('penerimaan.index')
            ->with('success', 'Penerimaan berhasil dikunci. Detail tidak dapat diubah lagi.');
    }
}
