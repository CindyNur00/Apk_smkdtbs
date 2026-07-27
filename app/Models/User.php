<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // 1. Arahkan ke tabel Anda yang sesungguhnya
    protected $table = 'tb_pengguna'; 

    // 2. Beritahu primary key-nya
    protected $primaryKey = 'id_pengguna';

    // 3. Matikan timestamps jika tabel Anda tidak punya created_at/updated_at
    public $timestamps = false; 

    // 4. Sesuaikan kolom yang bisa diisi (Fillable) dengan kolom di tb_pengguna
    protected $fillable = [
        'username', 
        'password', 
        'nama_pengguna', 
        'email',
        // tambahkan kolom lain jika ada
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * PENTING: Override fungsi getAuthPassword untuk menangani MD5
     * Ini mencegah Laravel mencoba melakukan pengecekan bcrypt pada password MD5 Anda.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }
}