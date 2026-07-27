<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        return view('signin');
    }

    /**
     * Proses login — menggantikan getLoginData() di Mod_Login CI3
     *
     * Alur asli CI3:
     *  1. Cek username + md5(password) + activity='on' di tb_pengguna
     *  2. Cek nrp + status_aktf='Aktif' di tabel pegawai
     *  3. Simpan session, redirect ke admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = md5($request->input('password')); // sesuai CI3

        // Langkah 1: cek tb_pengguna
        $pengguna = DB::table('tb_pengguna')
            ->where('username', $username)
            ->where('password', $password)
            ->where('activity', 'on')
            ->first();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('result_login', '<br>Username atau Password yang anda masukkan salah.');
        }

        // Langkah 2: cek pegawai aktif
        $pegawai = DB::table('pegawai')
            ->where('nrp', $pengguna->nrp)
            ->where('status_aktf', 'Aktif')
            ->first();

        if (!$pegawai) {
            return redirect()->route('login')
                ->with('result_login', '<br>Maaf user sudah di nonaktifkan.');
        }

        // Langkah 3: simpan session (menggantikan $this->session->set_userdata di CI3)
        Session::put('logged_in',      true);
        Session::put('id_pengguna',    $pengguna->id_pengguna);
        Session::put('username',       $pengguna->username);
        Session::put('nama_pengguna',  $pengguna->nama_pengguna);
        Session::put('hak_akses',      $pengguna->hak_akses);
        Session::put('last_aktif',     $pengguna->last_aktif);
        Session::put('nrp',            $pengguna->nrp);

        return redirect()->route('admin.index');
    }

    /**
     * Logout — hapus semua session
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('signin');
    }

    // =========================================================
    // Metode di bawah ini menggantikan cek() dan cek_siswa()
    // di Mod_Login CI3. Digunakan jika masih diperlukan secara
    // terpisah (misalnya untuk login siswa).
    // =========================================================

    /**
     * Cek login pengguna admin (tb_pengguna) — tanpa md5, tanpa cek pegawai
     * Setara dengan cek() di CI3
     */
    public function cekPengguna(string $username, string $password)
    {
        return DB::table('tb_pengguna')
            ->where('username', $username)
            ->where('password', $password)
            ->get();
    }

    /**
     * Cek login siswa (login_siswa) — setara dengan cek_siswa() di CI3
     */
    public function cekSiswa(string $username, string $password)
    {
        return DB::table('login_siswa')
            ->where('username', $username)
            ->where('password', $password)
            ->get();
    }
}
