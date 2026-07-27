<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
/** Model Ukj — pengganti tahfidz/UkjModel.php | Tabel: tahfidz_ukj (Ujian Kenaikan Juz) */
class Ukj extends Model {
    protected $table = 'tahfidz_ukj';
    protected $primaryKey = 'id_ukj';
    public $timestamps = false;
    protected $fillable = ['id_siswa','id_kelas_quran','tgl','juz','nilai','ket'];
    protected $casts = ['tgl' => 'date'];
}
