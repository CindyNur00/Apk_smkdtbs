<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Sekolah — pengganti modelsekolah/T_sekolah.php
 *
 * Tabel: sekolah
 * Kolom dari simpan_dsekolah() CI3:
 *   nama, nss, npsn, provinsi, kabupaten, kecamatan, desa, jalan,
 *   kodepos, telp, fax, daerah, status, akreditasi, tahun_akreditasi,
 *   npwprutin, npwpbop, skberdiri, tglsk, penandatangansk,
 *   thberdiri, thnpenegrian, waktu_kbm, statusgedung,
 *   jarakkec, jarakkab, lintasan, lintang, bujur,
 *   penyelenggara, logo, id_jenjang, kategori, kode_pengenal,
 *   kode_jurnal, status_aktif
 */
class Sekolah extends Model
{
    protected $table      = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    public    $timestamps = false;

    protected $fillable = [
        'nama',
        'nss',
        'npsn',
        'provinsi', 'kabupaten', 'kecamatan', 'desa', 'jalan', 'kodepos',
        'telp', 'fax',
        'daerah',
        'status',
        'akreditasi',
        'tahun_akreditasi',
        'npwprutin', 'npwpbop',
        'skberdiri', 'tglsk', 'penandatangansk',
        'thberdiri', 'thnpenegrian',
        'waktu_kbm',
        'statusgedung',
        'jarakkec', 'jarakkab',
        'lintasan', 'lintang', 'bujur',
        'penyelenggara',
        'logo',
        'id_jenjang',
        'kategori',
        'kode_pengenal',    // prefix NIS siswa: kode_pengenal + nis
        'kode_jurnal',      // untuk no transaksi keuangan
        'status_aktif',
    ];

    // ── Scope ────────────────────────────────────────────────────────────────

    /** Pengganti: where('status_aktif','on') */
    public function scopeAktif($query)
    {
        return $query->where('status_aktif', 'on');
    }

    /** Pengganti: where('kategori','Sekolah') */
    public function scopeKategoriSekolah($query)
    {
        return $query->where('kategori', 'Sekolah');
    }

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Jenjang pendidikan (SMA, SMP, SD, dll).
     * Pengganti: join('jenjang_pendidikan','jenjang_pendidikan.id_jenjang=sekolah.id_jenjang')
     */
    public function jenjang(): BelongsTo
    {
        return $this->belongsTo(JenjangPendidikan::class, 'id_jenjang');
    }

    /** Daftar kelas di sekolah ini */
    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_sekolah');
    }

    /** Daftar pegawai di sekolah ini */
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'id_sekolah');
    }

    /** Tahun akademik yang berjalan di sekolah ini */
    public function tahunAkademikBerjalan()
    {
        return TahunAkademik::where('status_berjalan', 'ON')->first();
    }
}
