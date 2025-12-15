<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil margin aktif untuk dropdown
        $sqlMargin  = "SELECT * FROM margin_penjualan WHERE status = '1' ORDER BY idmargin_penjualan ASC";
        $marginList = collect(DB::select($sqlMargin));

        // Ambil daftar penjualan (join user & margin_penjualan)
        $sqlPenjualan = "
            SELECT 
                p.idpenjualan,
                p.created_at,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                u.username,
                m.persen AS margin_persen
            FROM penjualan p
            JOIN user u ON p.iduser = u.iduser
            JOIN margin_penjualan m ON p.idmargin_penjualan = m.idmargin_penjualan
            ORDER BY p.idpenjualan DESC
        ";

        $penjualans = collect(DB::select($sqlPenjualan));

        return view('admin.penjualan.index', compact('marginList', 'penjualans'));
    }

    public function create()
    {
        // Kita tidak pakai halaman create terpisah, langsung pakai index
        return redirect()->route('penjualan.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'idmargin_penjualan' => 'required|integer|exists:margin_penjualan,idmargin_penjualan',
        ]);

        $iduser = auth()->id() ?? session('user_id') ?? 1;

        DB::insert("
            INSERT INTO penjualan (created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
            VALUES (?, 0, 0, 0, ?, ?)
        ", [
            now(),
            $iduser,
            $request->idmargin_penjualan,
        ]);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan baru berhasil dibuat. Silakan tambahkan detail barang.');
    }
}
