<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
/**
 * Pembagian siswa ke kelas. Tabel bersufiks jenjang: rombongan_belajar_sma/smp/sd
 * Tabel: rombongan_belajar_sma
 */
class RombonganBelajar extends Model
{
    protected $table = 'rombongan_belajar_sma';
    protected $primaryKey = 'id_rombel';
    public $timestamps = false;
    protected $fillable = ["id_rombel", "id_siswa", "id_tahun", "id_kelas", "keterangan"];
    public $incrementing = false;
}
