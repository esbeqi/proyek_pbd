<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanBarangController extends Controller
{
    public function index(Request $request)
    {
        $search       = $request->get('search_barang');
        $filterStatus = $request->get('status', 'aktif'); // default aktif saja

        $sql  = "SELECT * FROM vw_laporan_stok_barang WHERE 1=1";
        $bind = [];

        // Filter status barang
        if ($filterStatus === 'aktif') {
            $sql .= " AND status = '1'";
        } elseif ($filterStatus === 'nonaktif') {
            $sql .= " AND status = '0'";
        }

        // Search barang
        if (!empty($search)) {
            $sql   .= " AND nama LIKE ?";
            $bind[] = '%' . $search . '%';
        }

        $sql .= " ORDER BY nama ASC";

        $data = collect(DB::select($sql, $bind));

        return view('admin.laporan.barang', compact('data', 'search', 'filterStatus'));
    }
}
