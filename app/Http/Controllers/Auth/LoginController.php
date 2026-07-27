<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 
use App\Models\User;

class LoginController extends Controller
{
    // ── __construct CI → constructor Laravel ──
    // CI: if ($this->session->userdata('username')) redirect(base_url('admin'))
    public function __construct()
    {
        // Jika sudah login, langsung ke admin
        if (session('username')) {
            // tidak bisa redirect di constructor Laravel, pakai middleware di route
        }
    }

    // ── function index() ──
    // CI: $this->load->view('login')
    public function index() {
        return view('auth.signin'); // Pastikan file Blade Anda berada di resources/views/auth/login.blade.php
    }

    // ── function proses() ──
    // CI: form_validation + Mod_Login->cek() + session->set_userdata()
    public function proses(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mengambil password md5 (sesuai sistem lama Anda)
        $password_md5 = md5($request->password);

        // 1. Cek di tabel pegawai
        $user = DB::table('tb_pengguna')
            ->join('pegawai', 'tb_pengguna.nrp', '=', 'pegawai.nrp')
            ->where('tb_pengguna.username', $request->username)
            ->where('tb_pengguna.password', $password_md5)
            ->first();

       if ($user) {
            // 1. Simpan session manual untuk sistem lama
            session([
                'nrp' => $user->nrp,
                'nama_pengguna' => $user->nama_pengguna,
                'hak_akses' => $user->hak_akses
            ]);

            // 2. AKTIFKAN Auth Laravel (PENTING!)
            // Cari user di model User Laravel (asumsi model User ada)
            // Jika tidak ada, gunakan Auth::loginUsingId($user->id_pengguna)
            $userModel = \App\Models\User::find($user->id_pengguna); 
            if ($userModel) {
                Auth::login($userModel);
            }

            return redirect()->route('admin.index');
        }

        // 2. Jika bukan pegawai, cek di login_siswa
        $siswa = DB::table('login_siswa')
            ->where('username', $request->username)
            ->where('password', $password_md5)
            ->first();

        if ($siswa) {
            session(['nrp' => $siswa->id_siswa, 'hak_akses' => 'siswa']);
            return redirect()->intended('dashboard');
        }

        // Jika gagal
        return back()->with('result_login', 'Username atau Password salah!');
    }

    // ── Logout ──
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('auth.signin');
    }
}

?>