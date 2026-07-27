<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Siswa;
/** Model Murajaah — pengganti tahfidz/MurajaahModel.php | Tabel: tahfidz_murajaah */
class Murajaah extends Model {
    protected $table = 'tahfidz_murajaah';
    protected $primaryKey = 'id_murajaah';
    public $timestamps = false;
    protected $fillable = ['id_siswa','id_kelas_quran','tgl','halaman_awal','halaman_akhir','nilai','ket'];
    protected $casts = ['tgl' => 'date'];
    public function siswa(): BelongsTo { return $this->belongsTo(Siswa::class,'id_siswa'); }
}
