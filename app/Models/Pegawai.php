<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Pegawai — pengganti pegawai_model/Pegawai_model.php
 *
 * Tabel: pegawai
 * Dipakai oleh: Absensi, Kelas (wali kelas), KBM, Penggajian, dll.
 */
class Pegawai extends Model
{
    protected $table      = 'pegawai';
    protected $primaryKey = 'nrp';       // primary key bukan id tapi nrp (string)
    public    $incrementing = false;     // karena nrp bukan auto-increment
    protected $keyType    = 'string';
    public    $timestamps = false;

    protected $fillable = [
        'nrp',
        'nama',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'no_telp',
        'email',
        'foto',
        'id_jabatan',
        'id_jabatan2',
        'id_sekolah',
        'id_sekolah2',
        'golongan',
        'status_aktf',      // kolom CI3 pakai 'f' bukan 't': status_aktf
        'tmt',              // tanggal mulai tugas
        'tanggal_masuk',
        'tanggal_keluar',
        'no_sk',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'tanggal_masuk'  => 'date',
        'tanggal_keluar' => 'date',
        'tmt'            => 'date',
    ];

    // ── Scope ────────────────────────────────────────────────────────────────

    /** Pengganti: where('status_aktf','Aktif') */
    public function scopeAktif($query)
    {
        return $query->where('status_aktf', 'Aktif');
    }

    /**
     * Guru tahfidz.
     * Pengganti: gurutahfidz() di Pegawai_model.php CI3
     *   where("id_jabatan='21'")
     */
    public function scopeGuruTahfidz($query)
    {
        return $query->where('id_jabatan', '21');
    }

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Jabatan pegawai.
     * Pengganti: JOIN jabatan ON jabatan.id_jabatan = pegawai.id_jabatan
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }

    /**
     * Jabatan kedua (jabatan rangkap).
     */
    public function jabatan2(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan2');
    }

    /**
     * Sekolah induk.
     * Pengganti: JOIN sekolah ON sekolah.id_sekolah = pegawai.id_sekolah
     */
    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah');
    }

    /**
     * Sekolah kedua (penugasan tambahan).
     */
    public function sekolah2(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah2');
    }

    /**
     * Akun login pegawai.
     * Pengganti: JOIN tb_pengguna ON tb_pengguna.nrp = pegawai.nrp
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'nrp', 'nrp');
    }

    /**
     * Absensi harian.
     * Pengganti: JOIN absensi ON absensi.user_id = pegawai.nrp
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'user_id', 'nrp');
    }

    /**
     * Kelas yang diwali.
     * Pengganti: WHERE kelas.nrp = pegawai.nrp
     */
    public function kelasWali(): HasMany
    {
        return $this->hasMany(Kelas::class, 'nrp', 'nrp');
    }

    /**
     * Data penggajian.
     */
    public function penggajian(): HasMany
    {
        return $this->hasMany(Penggajian::class, 'nrp', 'nrp');
    }
}
