<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Pengganti: JOIN jenjang_pendidikan. Dipakai di Sekolah, Kelas, Siswa.
 * Tabel: jenjang_pendidikan
 */
class JenjangPendidikan extends Model
{
    protected $table = 'jenjang_pendidikan';
    protected $primaryKey = 'id_jenjang';
    public $timestamps = false;
    protected $fillable = ["id_jenjang", "nama_jenjang", "kode"];
}
