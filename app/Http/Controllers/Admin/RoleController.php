<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $data = collect(DB::select('SELECT * FROM vw_role'));

        return view('admin.role.index', compact('data'));
    }
}