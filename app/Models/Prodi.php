<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Program studi/jurusan. Pengganti: tampil_prodi() di T_kelas.php
 * Tabel: prodi
 */
class Prodi extends Model
{
    protected $table = 'prodi';
    protected $primaryKey = 'id_prodi';
    public $timestamps = false;
    protected $fillable = ["id_prodi", "id_tp", "id_jenjang", "nama_prodi", "keterangan", "status"];
}
