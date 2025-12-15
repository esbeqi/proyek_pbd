<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->get('mode', 'aktif');

        $data = $mode === 'all'
            ? collect(DB::select('SELECT * FROM vw_barang_all'))
            : collect(DB::select('SELECT * FROM vw_barang_aktif'));

        return view('admin.barang.index', compact('data', 'mode'));
    }
}
