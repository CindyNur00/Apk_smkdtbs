<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Absensi — pengganti Absensi_models.php
 *
 * Tabel: absensi  (absensi pegawai via fingerprint)
 * Kolom dari get_absensi_limit() CI3:
 *   absensi_id, user_id (= nrp pegawai), date, time_in, time_out
 *
 * Absensi siswa ada di tabel terpisah: absensi_siswa_{jenjang}
 */
class Absensi extends Model
{
    protected $table      = 'absensi';
    protected $primaryKey = 'absensi_id';
    public    $timestamps = false;

    protected $fillable = [
        'user_id',      // nrp pegawai
        'date',
        'time_in',
        'time_out',
        'keterangan',
    ];

    protected $casts = [
        'date'     => 'date',
        'time_in'  => 'datetime',
        'time_out' => 'datetime',
    ];

    // ── Scope ─────────────────────────────────────────────────────────────────

    /**
     * 5 absensi terbaru.
     * Pengganti: get_absensi_limit() — LIMIT 5 ORDER BY absensi_id DESC
     */
    public function scopeTerbaru($query, int $limit = 5)
    {
        return $query->orderByDesc('absensi_id')->limit($limit);
    }

    /** Filter by bulan */
    public function scopeBulan($query, string $bulan)
    {
        return $query->whereMonth('date', $bulan);
    }

    /** Filter by tahun */
    public function scopeTahun($query, string $tahun)
    {
        return $query->whereYear('date', $tahun);
    }

    // ── Relasi ────────────────────────────────────────────────────────────────

    /**
     * Pegawai pemilik absensi.
     * Pengganti: JOIN pegawai ON absensi.user_id = pegawai.nrp
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'user_id', 'nrp');
    }
}
