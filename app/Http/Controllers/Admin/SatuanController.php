<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->get('mode', 'aktif');

        $data = $mode === 'all'
            ? collect(DB::select('SELECT * FROM vw_satuan_all'))
            : collect(DB::select('SELECT * FROM vw_satuan_aktif'));

        return view('admin.satuan.index', compact('data', 'mode'));
    }
}
