<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Jabatan pegawai. Dipakai di Pegawai.php
 * Tabel: jabatan
 */
class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $primaryKey = 'id_jabatan';
    public $timestamps = false;
    protected $fillable = ["id_jabatan", "nama_jabatan", "keterangan"];
}
