<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $data = collect(DB::select('SELECT * FROM vw_user'));

        return view('admin.user.index', compact('data'));
    }
}
