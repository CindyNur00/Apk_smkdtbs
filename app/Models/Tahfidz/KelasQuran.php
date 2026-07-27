<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
/** Model KelasQuran — pengganti tahfidz/BKelasQuranModel.php | Tabel: b_kelas_quran */
class KelasQuran extends Model {
    protected $table = 'b_kelas_quran';
    protected $primaryKey = 'id_kelas_quran';
    public $timestamps = false;
    protected $fillable = ['nama_kelas_quran','id_musyrif','kapasitas','id_tahun'];
}
