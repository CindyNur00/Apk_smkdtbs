<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
/** Model SuratQuran — pengganti tahfidz/VQuranModel.php | Tabel: surat_alquran */
class SuratQuran extends Model {
    protected $table = 'surat_alquran';
    protected $primaryKey = 'no_surat';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['no_surat','nama','jumlah_ayat','juz'];
}
