<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MarginController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->get('mode', 'aktif');

        $data = $mode === 'all'
            ? collect(DB::select('SELECT * FROM vw_margin_penjualan_all'))
            : collect(DB::select('SELECT * FROM vw_margin_penjualan_aktif'));

        return view('admin.margin.index', compact('data', 'mode'));
    }
}