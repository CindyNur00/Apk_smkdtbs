<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Nilai akademik siswa. Dipakai Penilaian & Raport.
 * Tabel: nilai
 */
class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai';
    public $timestamps = false;
    protected $fillable = ["id_nilai", "id_siswa", "id_mapel", "id_tahun", "semester", "nilai_harian", "nilai_uts", "nilai_uas", "nilai_akhir"];
}
