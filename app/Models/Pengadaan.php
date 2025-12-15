<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';
    protected $primaryKey = 'idpengadaan';
    public $timestamps = false;

    /**
     * Panggil stored procedure untuk membuat pengadaan baru
     */
    public static function createSP($user_id, $vendor_id, $subtotal, $ppn, $total, $status)
    {
        $result = DB::select("CALL sp_create_pengadaan(?, ?, ?, ?, ?, ?)", [
            $user_id,
            $vendor_id,
            $subtotal,
            $ppn,
            $total,
            $status
        ]);

        // SP mengembalikan id pengadaan baru
        return $result[0]->idpengadaan_baru ?? null;
    }

    /**
     * Ambil semua data pengadaan dari tabel
     */
    public static function getAll()
    {
        return DB::select("
            SELECT 
                p.idpengadaan,
                p.timestamp,
                p.status,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                v.nama_vendor,
                u.username AS nama_user
            FROM pengadaan p
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            JOIN user u ON p.user_iduser = u.iduser
            ORDER BY p.idpengadaan DESC
        ");
    }
}
