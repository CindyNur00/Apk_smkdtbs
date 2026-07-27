<?php
namespace App\Models\Tahfidz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Siswa;
/**
 * Model HarianTahfidz — pengganti Tahfidz_model.php
 * Tabel: tahfiz_harian (CI3 pakai typo "tahfiz" bukan "tahfidz")
 * Kolom: id_siswa, id_kelas_quran, tgl, rc (jml halaman), ket
 */
class HarianTahfidz extends Model
{
    protected $table = 'tahfiz_harian';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['id_siswa','id_kelas_quran','tgl','rc','ket'];
    protected $casts = ['tgl' => 'date'];

    /** Filter rentang tanggal — dipakai di rekap() CI3 */
    public function scopeAntara($query, string $tgl1, string $tgl2) {
        return $query->whereBetween('tgl', [$tgl1, $tgl2]);
    }

    /**
     * Rekap capaian per kelas.
     * Pengganti: fungsi rekap($tgl1,$tgl2) besar di Tahfidz_model.php
     */
    public static function rekapPerKelas(string $tgl1, string $tgl2)
    {
        return \DB::select("
            SELECT a.id_kelas, a.nama_kelas, a.jml_siswa, b.tercapai,
                   IF(b.tercapai IS NULL,0,(b.tercapai/a.jml_siswa)*100) AS persen_tercapai,
                   IF(b.tercapai IS NULL,a.jml_siswa,a.jml_siswa-b.tercapai) AS tdk_tercapai
            FROM (
                SELECT c.id_kelas, c.nama_kelas, COUNT(a.id_siswa) AS jml_siswa
                FROM siswa_sma a
                JOIN rombongan_belajar_sma b ON a.id_siswa=b.id_siswa
                JOIN kelas c ON b.id_kelas=c.id_kelas
                WHERE c.id_tahun=(SELECT id_tahun FROM tahun_akademik WHERE status_berjalan=\'ON\' LIMIT 1)
                GROUP BY c.nama_kelas
            ) a
            LEFT JOIN (
                SELECT nama_kelas, COUNT(IF(ket=\'tercapai\',1,NULL)) AS tercapai
                FROM (
                    SELECT a.id_siswa, c.nama_kelas, SUM(a.rc) AS rc,
                           IF(SUM(a.rc)>=d.bulan,\'tercapai\',\'tidak tercapai\') AS ket
                    FROM tahfiz_harian a
                    JOIN rombongan_belajar_sma b ON a.id_siswa=b.id_siswa
                    JOIN kelas c ON b.id_kelas=c.id_kelas
                    JOIN t_trcapai d ON a.id_kelas_quran=d.kelas
                    WHERE a.tgl BETWEEN ? AND ?
                    GROUP BY a.id_siswa
                ) sub GROUP BY nama_kelas
            ) b ON a.id_kelas=b.id_kelas
        ", [$tgl1, $tgl2]);
    }

    public function siswa(): BelongsTo { return $this->belongsTo(Siswa::class,'id_siswa'); }
    public function kelasQuran(): BelongsTo { return $this->belongsTo(KelasQuran::class,'id_kelas_quran'); }
}
