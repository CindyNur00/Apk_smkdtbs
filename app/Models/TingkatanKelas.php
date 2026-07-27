<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Pengganti: tampil_tingkatan_kelas() di T_kelas.php
 * Tabel: tingkatan_kelas
 */
class TingkatanKelas extends Model
{
    protected $table = 'tingkatan_kelas';
    protected $primaryKey = 'id_tingkatan_kelas';
    public $timestamps = false;
    protected $fillable = ["id_tingkatan_kelas", "id_jenjang", "id_tp", "nama_kelas", "keterangan", "status"];
    public $incrementing = false;
}
