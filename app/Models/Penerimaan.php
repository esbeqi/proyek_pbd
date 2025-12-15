<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    protected $primaryKey = 'idpenerimaan';
    public $timestamps = false;

    /**
     * Panggil stored procedure untuk membuat penerimaan baru
     */
    public static function createSP($idpengadaan, $iduser, $status)
    {
        $result = DB::select("CALL sp_create_penerimaan(?, ?, ?)", [
            $idpengadaan,
            $iduser,
            $status
        ]);

        return $result[0]->idpenerimaan_baru ?? null;
    }

    /**
     * Ambil semua data penerimaan
     */
    public static function getAll()
    {
        return DB::select("
            SELECT 
                pr.idpenerimaan,
                pr.created_at,
                pr.status,
                u.username AS nama_user,
                p.idpengadaan,
                p.total_nilai AS nilai_pengadaan
            FROM penerimaan pr
            JOIN user u ON pr.iduser = u.iduser
            JOIN pengadaan p ON pr.idpengadaan = p.idpengadaan
            ORDER BY pr.idpenerimaan DESC
        ");
    }
}
