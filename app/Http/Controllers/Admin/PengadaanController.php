<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $searchVendor = $request->get('search_vendor');
        $filterVendor = $request->get('filter_vendor');

        // vendor aktif (buat filter & form tambah)
        $sqlVendor  = "SELECT * FROM vendor WHERE status = '1'";
        $bindVendor = [];

        if (!empty($searchVendor)) {
            $sqlVendor   .= " AND nama_vendor LIKE ?";
            $bindVendor[] = '%' . $searchVendor . '%';
        }

        $sqlVendor .= " ORDER BY nama_vendor ASC";

        $vendors = collect(DB::select($sqlVendor, $bindVendor));

        // Data pengadaan
        $sqlPengadaan  = "
            SELECT 
                p.idpengadaan,
                p.created_at,
                p.status,
                v.nama_vendor,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai
            FROM pengadaan p
            JOIN vendor v ON p.idvendor = v.idvendor
            WHERE 1 = 1
        ";
        $bindPengadaan = [];

        if (!empty($filterVendor)) {
            $sqlPengadaan   .= " AND p.idvendor = ?";
            $bindPengadaan[] = $filterVendor;
        }

        $sqlPengadaan .= " ORDER BY p.idpengadaan DESC";

        $pengadaans = collect(DB::select($sqlPengadaan, $bindPengadaan));

        return view('admin.pengadaan.index', compact(
            'vendors',
            'pengadaans',
            'searchVendor',
            'filterVendor'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idvendor' => 'required|exists:vendor,idvendor',
        ]);

        $iduser = session('user_id') ?? 1;

        DB::insert("
            INSERT INTO pengadaan (created_at, status, iduser, idvendor, subtotal_nilai, ppn, total_nilai)
            VALUES (?, '1', ?, ?, 0, 0, 0)
        ", [
            now(),
            $iduser,
            $request->idvendor,
        ]);

        return redirect()->route('pengadaan.index')
                         ->with('success', 'Data pengadaan baru berhasil dibuat.');
    }
}
