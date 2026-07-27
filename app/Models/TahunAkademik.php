<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model TahunAkademik
 *
 * Tabel: tahun_akademik
 * Dipakai hampir semua modul.
 * Kolom CI3: id_tahun, tahun1, tahun2, status_berjalan
 */
class TahunAkademik extends Model
{
    protected $table      = 'tahun_akademik';
    protected $primaryKey = 'id_tahun';
    public    $timestamps = false;

    protected $fillable = [
        'tahun1',           // contoh: 2024
        'tahun2',           // contoh: 2025
        'status_berjalan',  // ON / OFF
    ];

    // ── Scope ─────────────────────────────────────────────────────────────────

    /**
     * Tahun akademik yang sedang berjalan.
     * Pengganti: getAll("tahun_akademik where status_berjalan='ON'")
     *   atau helper ta_berjalan("id_tahun") di CI3
     */
    public function scopeBerjalan($query)
    {
        return $query->where('status_berjalan', 'ON');
    }

    /** Ambil tahun aktif (static helper, pengganti fungsi ta_berjalan()) */
    public static function aktif(): ?self
    {
        return static::where('status_berjalan', 'ON')->first();
    }

    // ── Relasi ────────────────────────────────────────────────────────────────

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_tahun');
    }
}
