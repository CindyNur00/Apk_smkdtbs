<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EkstrakulikulerController extends Controller
{
    /**
     * Konstruktor Pengamanan Sesi Login & Global Variable
     */
    public function __construct()
    {
        // $this->middleware(function ($request, $next) {
        //     $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
            
        //     Jika tidak ada data pengguna di sesi, tendang ke login
        //     if (!$nrp) {
        //         return redirect()->route('login')->with('gagal', 'Sesi habis, silakan login kembali.');
        //     }
        //     return $next($request);
        // });
    }

    // =========================================================================
    // 1. MASTER JENIS EKSTRAKULIKULER
    // =========================================================================
    
    public function dataJenisEkstrakulikuler()
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $jenis_ekskul = DB::table('ekskul_jenis_ekskul')
            ->where('id_sekolah', $idsekolah)
            ->orderBy('nama_jenis', 'asc')
            ->get();

        return view('pages.raport.ekstrakulikuler.data_jenis_ekstrakulikuler', compact('jenis_ekskul'));
    }

    public function simpanJenisEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);

        $idsekolah = DB::table('pegawai')
            ->where('nrp', $nrp)
            ->value('id_sekolah') ?? 1;

        $nama_jenis = $request->input('nama_jenis');

        if ($nama_jenis) {

            $simpan = DB::table('ekskul_jenis_ekskul')->insert([
                'nama_jenis' => $nama_jenis,
                'id_sekolah' => $idsekolah,
                'status'     => 'on'
            ]);

            if ($simpan) {
                return redirect()->route('raport.master.ekskul.nilai_ekskul')
                    ->with('sukses', 'Jenis ekskul berhasil disimpan');
            }
        }

        return redirect()->route('raport.master.ekskul.nilai_ekskul')
            ->with('gagal', 'Data Sudah Tersedia atau tidak valid.');
    }

    public function simpanEditJenisEkskul(Request $request)
    {
        $id_jenis_ekskul = $request->input('id_jenis_ekskul');
        $status          = $request->input('status');

        if ($id_jenis_ekskul) {

            $update = DB::table('ekskul_jenis_ekskul')
                ->where('id_jenis_ekskul', $id_jenis_ekskul)
                ->update([
                    'status' => $status
                ]);

            if ($update) {
                return redirect()->route('raport.master.ekskul.nilai_ekskul')
                    ->with('sukses', 'Status jenis ekskul berhasil diperbarui');
            }
        }

        return redirect()->route('raport.master.ekskul.nilai_ekskul')
            ->with('gagal', 'Gagal memperbarui data status.');
    }

   // =========================================================================
    // MASTER NAMA EKSTRAKULIKULER (GET)
    // =========================================================================
    public function inputDataEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $jenis_ekskul = DB::table('ekskul_jenis_ekskul')
            ->where(['id_sekolah' => $idsekolah, 'status' => 'on'])
            ->orderBy('nama_jenis', 'asc')
            ->get();

        $tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $id_tahun_aktif = $tahun_aktif->id_tahun ?? 1;

        // AMBIL DATA INI SECARA UTUH
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        $kelas = DB::table('kelas')
            ->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $idsekolah])
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $harini = date("Y-m-d");

        $satuan = DB::table('satuan_waktu_pendidikan')
            ->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $idsekolah])
            ->orderBy('nama_satuan', 'asc')
            ->get();

        $satuan2 = DB::table('satuan_waktu_pendidikan')
            ->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $idsekolah])
            ->where('tanggal_mulai', '<=', $harini)
            ->where('tanggal_selesai', '>=', $harini)
            ->orderBy('nama_satuan', 'asc')
            ->get();

        // PASTIKAN SEMUA VARIABEL INI DI-COMPACT KE VIEW
        return view('pages.raport.master.ekskul.nilai_ekskul', compact(
            'jenis_ekskul', 
            'thn_akademik', 
            'tahun_aktif', 
            'satuan', 
            'satuan2', 
            'id_tahun_aktif',
            'kelas'
        ));
    }

   // =========================================================================
    // MASTER PELATIH EKSTRAKULIKULER (GET)
    // =========================================================================
    public function inputPelatihEkstrakulikuler()
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $jenis_ekskul = DB::table('ekskul_jenis_ekskul')
            ->where(['id_sekolah' => $idsekolah, 'status' => 'on'])
            ->orderBy('nama_jenis', 'asc')
            ->get();

        // 🟢 PERBAIKAN: Menggunakan kolom 'status_berjalan' dengan nilai kapital 'ON' sesuai database
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        
        // 🟢 PERBAIKAN: Ubah nama variabel menjadi $thn_akademik agar klop dibaca oleh @foreach di Blade
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get(); 
        $harini       = date("Y-m-d");

        $satuan = DB::table('satuan_waktu_pendidikan')
            ->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $idsekolah])
            ->orderBy('nama_satuan', 'asc')
            ->get();

        $satuan2 = DB::table('satuan_waktu_pendidikan')
            ->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $idsekolah])
            ->where('tanggal_mulai', '<=', $harini)
            ->where('tanggal_selesai', '>=', $harini)
            ->orderBy('nama_satuan', 'asc')
            ->get();

        return view('pages.raport.ekstrakulikuler.input_pelatih_ekstrakulikuler', compact('jenis_ekskul', 'thn_akademik', 'satuan', 'satuan2'));
    }

    public function cekPelatih(Request $request)
    {
        $jenis_pelatih = $request->input('jenis_pelatih');
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $pelatih = DB::table('pegawai')
            ->where(['id_sekolah' => $idsekolah, 'status_aktf' => 'Aktif'])
            ->orderBy('nama', 'asc')
            ->get();

        return view('pages.raport.ekstrakulikuler.ajax.cek_pelatih', compact('pelatih', 'jenis_pelatih'));
    }

    public function simpanPelatihEkstrakulikuler(Request $request)
    {
        $nrp_user = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp_user)->value('id_sekolah') ?? 1;

        $nrp                = $request->input('nrp');
        $nama_pelatih       = $request->input('nama_pelatih');
        $alamat_pelatih     = $request->input('alamat_pelatih');
        $jk                 = $request->input('jk');
        $no_telepon_pelatih = $request->input('no_telepon_pelatih');
        $keahlian           = $request->input('keahlian');
        $jenis_pelatih      = $request->input('jenis_pelatih');

        // Simpan ke tabel master pelatih ekskul
        $id_inserted = DB::table('ekskul_pelatih_ekskul')->insertGetId([
            'nrp'                => $nrp,
            'nama_pelatih'       => $nama_pelatih,
            'alamat_pelatih'     => $alamat_pelatih,
            'jk'                 => $jk,
            'no_telepon_pelatih' => $no_telepon_pelatih,
            'keahlian'           => $keahlian,
            'jenis_pelatih'      => $jenis_pelatih,
            'id_sekolah'         => $idsekolah,
            'status_pelatih'     => 'on'
        ]);

        // Otomatisasi generate user login baru bagi Pelatih Eksternal
        if ($jenis_pelatih == "Eksternal" && $id_inserted) {
            DB::table('tb_pengguna')->insert([
                'nama_pengguna' => $nama_pelatih,
                'username'      => $nrp,
                'password'      => md5("12345"),
                'activity'      => "on",
                'hak_akses'     => "37",
                'last_aktif'    => "0000-00-00 00:00:00",
                'nrp'           => $nrp,
                'pwd'           => "12345"
            ]);
        }

        return redirect()->route('raport.ekskul.pelatih_data')->with('sukses', 'Data pelatih ekstrakulikuler berhasil disimpan');
    }

    public function dataPelatihEkstrakulikuler(Request $request)
    {
        $nrp_user = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp_user)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        // Mengatur saringan list sekolah berdasarkan hak akses jenjang pendidikan
        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])->orderBy('id_sekolah', 'asc')->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah', 'id_sekolah' => $idsekolah])->get();
            }
        }

        $id_sekolah_input = $request->input('id_sekolah') ?? $idsekolah;
        $pelatih_ekskul = DB::table('ekskul_pelatih_ekskul')->where('id_sekolah', $id_sekolah_input)->orderBy('nama_pelatih', 'asc')->get();

        $dname = [];
        $dpass = [];

        // Pemetaan data otentikasi login akun pelatih
        foreach ($pelatih_ekskul as $plt_eks) {
            $username = "-";
            $pwd = "-";

            if ($plt_eks->jenis_pelatih == "Internal") {
                $log = DB::table('tb_pengguna')->where('nrp', $plt_eks->nrp)->first();
                if ($log) {
                    $username = $log->username;
                    $pwd = $log->pwd;
                }
            // } else {
            //     $log = DB::table('login_pelatih_eksternal')->where('nrp', $plt_eks->id_pelatih_ekskul)->first();
            //     if ($log) {
            //         $username = $log->username;
            //         $pwd = $log->pwd;
            //     }
            }

            $dname[$plt_eks->jenis_pelatih][$plt_eks->id_pelatih_ekskul] = $username;
            $dpass[$plt_eks->jenis_pelatih][$plt_eks->id_pelatih_ekskul] = $pwd;
        }

        return view('pages.raport.ekstrakulikuler.data_pelatih_ekstrakulikuler', compact('ta', 'taktif', 'sekolah', 'pelatih_ekskul', 'dname', 'dpass', 'id_sekolah_input'));
    }

    public function editPelatihEkstrakulikuler(Request $request)
    {
        $nrp_user = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp_user)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])->orderBy('id_sekolah', 'asc')->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where(['status_aktif' => 'on', 'kategori' => 'Sekolah', 'id_sekolah' => $idsekolah])->get();
            }
        }

        $id_sekolah_input = $request->input('id_sekolah') ?? $idsekolah;
        $pelatih_ekskul = DB::table('ekskul_pelatih_ekskul')->where('id_sekolah', $id_sekolah_input)->orderBy('nama_pelatih', 'asc')->get();

        return view('pages.raport.master.ekskul.pelatih.pelatih_edit', compact('ta', 'taktif', 'sekolah', 'pelatih_ekskul', 'id_sekolah_input'));
    }

    // =========================================================================
    // 4. PROSES UPDATE DATA EDIT PELATIH EKSKUL (POST)
    // =========================================================================
    public function simpanEditPelatihEkskul(Request $request)
    {
        $id_pelatih_ekskul  = $request->input('id_pelatih_ekskul');
        $nama_pelatih       = $request->input('nama_pelatih');
        $jk                 = $request->input('jk');
        $alamat_pelatih     = $request->input('alamat_pelatih');
        $keahlian           = $request->input('keahlian');
        $status_pelatih     = $request->input('status_pelatih');
        $no_telepon_pelatih = $request->input('no_telepon_pelatih');

        if ($id_pelatih_ekskul) {
            $update = DB::table('ekskul_pelatih_ekskul')
                ->where('id_pelatih_ekskul', $id_pelatih_ekskul)
                ->update([
                    'alamat_pelatih'     => $alamat_pelatih,
                    'keahlian'           => $keahlian,
                    'jk'                 => $jk,
                    'status_pelatih'     => $status_pelatih,
                    'no_telepon_pelatih' => $no_telepon_pelatih
                ]);

            if ($update) {
                return redirect()->route('raport.ekskul.pelatih_edit')->with('sukses', 'Data profil pelatih berhasil diperbarui');
            }
        }

        return redirect()->route('raport.ekskul.pelatih_edit')->with('gagal', 'Data pelatih gagal disimpan atau tidak ada perubahan.');
    }

    // =========================================================================
    // 5. MANAJEMEN KELOMPOK EKSTRAKULIKULER (GET)
    // =========================================================================
    public function kelompokEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $pelatih = DB::table('ekskul_pelatih_ekskul')->where(['id_sekolah' => $idsekolah, 'status_pelatih' => 'on'])->orderBy('nama_pelatih', 'asc')->get();
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // TAMBAHKAN BARIS INI AGAR VARIABELNYA TERSEDIA DI BLADE
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        $nama_ekskul = DB::table('ekskul_nama_ekskul')
            ->join('ekskul_jenis_ekskul', 'ekskul_nama_ekskul.id_jenis_ekskul', '=', 'ekskul_jenis_ekskul.id_jenis_ekskul')
            ->where(['ekskul_nama_ekskul.id_sekolah' => $idsekolah, 'ekskul_nama_ekskul.status_nama_ekskul' => 'on'])
            ->orderBy('nama_ekskul', 'asc')
            ->get();

        $jenjang = 'sma'; // Default jenjang mapping database diseragamkan
        $siswa_table = "siswa_" . $jenjang;

        $siswa = DB::table($siswa_table)->where(['status_aktif' => 'Aktif', 'id_sekolah' => $idsekolah])->orderBy('nama_lengkap', 'asc')->get();
        $pegawai = DB::table('pegawai')->where(['status_aktf' => 'Aktif', 'id_sekolah' => $idsekolah])->orderBy('nama', 'asc')->get();

        $kelompok = DB::table('ekskul_bagi_pelatih')
            ->join('ekskul_pelatih_ekskul', 'ekskul_bagi_pelatih.id_pelatih_ekskul', '=', 'ekskul_pelatih_ekskul.id_pelatih_ekskul')
            ->join('ekskul_kelompok_ekskul', 'ekskul_bagi_pelatih.id_kelompok_ekskul', '=', 'ekskul_kelompok_ekskul.id_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->join('ekskul_jenis_ekskul', 'ekskul_nama_ekskul.id_jenis_ekskul', '=', 'ekskul_jenis_ekskul.id_jenis_ekskul')
            ->where('ekskul_pelatih_ekskul.id_sekolah', $idsekolah)
            ->select('ekskul_bagi_pelatih.*', 'ekskul_pelatih_ekskul.nama_pelatih', 'ekskul_nama_ekskul.nama_ekskul', 'ekskul_jenis_ekskul.nama_jenis')
            ->get();

        $id_bagi_ekskul = $request->query('toggle_status_id');
        if ($id_bagi_ekskul) {
            $status_sekarang = DB::table('ekskul_bagi_pelatih')->where('id_bagi_ekskul', $id_bagi_ekskul)->value('status_bagi_ekskul');
            $status_baru = ($status_sekarang == 'on') ? 'off' : 'on';
            
            DB::table('ekskul_bagi_pelatih')->where('id_bagi_ekskul', $id_bagi_ekskul)->update(['status_bagi_ekskul' => $status_baru]);
            return redirect()->route('raport.ekskul.kelompok')->with('sukses', 'Status plot kelompok pelatih berhasil diubah');
        }

        // TAMBAHKAN 'thn_akademik' KE DALAM COMPACT DI BAWAH INI
        return view('pages.raport.master.ekskul.edit_ekskul', compact('pelatih', 'thn_akademik', 'id_tahun_aktif', 'nama_ekskul', 'siswa', 'pegawai', 'kelompok'));
    }

    // =========================================================================
    // 6. PROSES SIMPAN KELOMPOK PLOTING PELATIH MASSAL (POST)
    // =========================================================================
    public function simpanKelompokEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $id_nama_ekskul     = $request->input('id_nama_ekskul');
        $id_pelatih_ekskul  = $request->input('id_pelatih_ekskul'); // Berupa Array dari input checkbox/select list
        $tanggal_kelompok   = date("Y-m-d");
        
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $nama_kel_ekskul = DB::table('ekskul_nama_ekskul')->where('id_nama_ekskul', $id_nama_ekskul)->value('nama_ekskul');

        if ($id_nama_ekskul) {
            // Cek keunikan baris kelompok utama
            $ada_kelompok = DB::table('ekskul_kelompok_ekskul')
                ->where(['id_tahun' => $id_tahun, 'id_nama_ekskul' => $id_nama_ekskul, 'id_sekolah' => $idsekolah])
                ->first();

            if (!$ada_kelompok) {
                $id_kelompok_ekskul = DB::table('ekskul_kelompok_ekskul')->insertGetId([
                    'nama_kelompok_ekskul'    => $nama_kel_ekskul,
                    'id_tahun'                 => $id_tahun,
                    'id_nama_ekskul'           => $id_nama_ekskul,
                    'id_pelatih_ekskul'        => '0',
                    'id_sekolah'               => $idsekolah,
                    'tanggal_kelompok_ekskul'  => $tanggal_kelompok,
                    'status_kelompok_ekskul'   => 'on'
                ]);
            } else {
                $id_kelompok_ekskul = $ada_kelompok->id_kelompok_ekskul;
            }

            if ($id_kelompok_ekskul && is_array($id_pelatih_ekskul)) {
                $simpan_siswa = false;
                foreach ($id_pelatih_ekskul as $id_pelatih) {
                    if ($id_pelatih) {
                        $simpan_siswa = DB::table('ekskul_bagi_pelatih')->insert([
                            'id_kelompok_ekskul' => $id_kelompok_ekskul,
                            'id_pelatih_ekskul'  => $id_pelatih,
                            'status_bagi_ekskul' => 'on'
                        ]);
                    }
                }
                
                if ($simpan_siswa) {
                    return redirect()->route('raport.ekskul.kelompok')->with('sukses', 'Data master kelompok bagi pelatih berhasil disimpan');
                }
            }
        }

        return redirect()->route('raport.ekskul.kelompok')->with('gagal', 'Proses simpan gagal, silakan cek kembali isian form Anda.');
    }

    // =========================================================================
    // 7. INPUT ANGGOTA KELOMPOK EKSKUL SISWA (GET)
    // =========================================================================
    public function inputAnggotaEkstrakulikuler()
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelompok_ekskul = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_nama_ekskul.id_sekolah' => $idsekolah, 'ekskul_nama_ekskul.status_nama_ekskul' => 'on', 'ekskul_kelompok_ekskul.id_tahun' => $id_tahun])
            ->orderBy('nama_ekskul', 'asc')
            ->get();

        $jenjang = 'sma';
        $siswa = DB::table('siswa_' . $jenjang)->where(['status_aktif' => 'Aktif', 'id_sekolah' => $idsekolah])->orderBy('nama_lengkap', 'asc')->get();

        return view('pages.raport.ekstrakulikuler.input_anggota_ekstrakulikuler', compact('kelompok_ekskul', 'siswa', 'id_tahun'));
    }

    // =========================================================================
    // 8. PROSES SIMPAN ANGGOTA KELOMPOK SISWA MASSAL (POST)
    // =========================================================================
    public function simpanAnggotaKelompokEkstrakulikuler(Request $request)
    {
        $id_siswa           = $request->input('id_siswa'); // Berupa Array data terpilih
        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');
        $hrini              = date("Y-m-d");
        $jenjang            = 'sma';

        if ($id_kelompok_ekskul && is_array($id_siswa)) {
            $simpan_siswa = false;
            foreach ($id_siswa as $id_sis) {
                if ($id_sis) {
                    $simpan_siswa = DB::table('ekskul_anggota_' . $jenjang)->insert([
                        'id_kelompok_ekskul'    => $id_kelompok_ekskul,
                        'id_siswa'              => $id_sis,
                        'tanggal_anggota'       => $hrini,
                        'status_anggota_ekskul' => 'on'
                    ]);
                }
            }

            if ($simpan_siswa) {
                return redirect()->route('raport.ekskul.anggota_data')->with('sukses', 'Anggota rombel siswa ekskul berhasil disimpan');
            }
        }

        return redirect()->route('raport.ekskul.anggota_data')->with('gagal', 'Data gagal dipetakan, periksa kembali centangan siswa Anda.');
    }

    // =========================================================================
    // 9. MONITORING DAFTAR ANGGOTA REKAP EKSKUL (GET / POST)
    // =========================================================================
    public function dataAnggotaEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = $request->input('id_tahun') ?? (DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1);

        $tahun  = DB::table('tahun_akademik')->get();
        $takad  = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $kelas  = DB::table('kelas')->where('id_tahun', $id_tahun)->get();
        $tingkatan_kelas = DB::table('tingkatan_kelas')->orderBy('tingkat', 'asc')->get();

        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul') ?? 'semua_ekskul';
        $id_tingkatan_kelas = $request->input('id_tingkatan_kelas') ?? 'semua_kelas';

        $kelompok_ekskul = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $id_tahun, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->get();

        $jenjang = 'sma';
        $query = DB::table('ekskul_anggota_' . $jenjang)
            ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
            ->join('ekskul_kelompok_ekskul', 'ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul', '=', 'ekskul_kelompok_ekskul.id_kelompok_ekskul')
            ->join('rombongan_belajar_' . $jenjang, 'siswa_' . $jenjang . '.id_siswa', '=', 'rombongan_belajar_' . $jenjang . '.id_siswa')
            ->join('kelas', 'rombongan_belajar_' . $jenjang . '.id_kelas', '=', 'kelas.id_kelas')
            ->where('ekskul_anggota_' . $jenjang . '.status_anggota_ekskul', 'on')
            ->where('ekskul_kelompok_ekskul.id_tahun', $id_tahun)
            ->where('rombongan_belajar_' . $jenjang . '.id_tahun', $id_tahun)
            ->where('rombongan_belajar_' . $jenjang . '.status', 'on');

        if ($id_kelompok_ekskul != 'semua_ekskul') {
            $query->where('ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul', $id_kelompok_ekskul);
        }
        if ($id_tingkatan_kelas != 'semua_kelas') {
            $query->where('kelas.id_tingkatan_kelas', $id_tingkatan_kelas);
        }

        $anggota = $query->select('siswa_' . $jenjang . '.*', 'ekskul_kelompok_ekskul.nama_kelompok_ekskul', 'kelas.nama_kelas', 'ekskul_anggota_' . $jenjang . '.id_anggota_ekskul')->orderBy('nama_lengkap', 'asc')->get();

        return view('pages.raport.ekstrakulikuler.data_anggota_ekstrakulikuler', compact('tahun', 'takad', 'kelas', 'tingkatan_kelas', 'kelompok_ekskul', 'anggota', 'id_kelompok_ekskul', 'id_tingkatan_kelas', 'id_tahun'));
    }

    // =========================================================================
    // 10. AJAX: CEK NAMA EKSKUL BERDASARKAN TAHUN AKADEMIK (GET)
    // =========================================================================
    public function cekNamaEkskul(Request $request)
    {
        $id_tahun = $request->input('id_tahun');
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $id_tahun, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->select('ekskul_kelompok_ekskul.*', 'ekskul_nama_ekskul.nama_ekskul')
            ->get();

        $html = '<option value="semua_ekskul">--- Semua Ekskul ---</option>';
        foreach($kelompok as $k) {
            $html .= '<option value="'.$k->id_kelompok_ekskul.'">'.$k->nama_ekskul.'</option>';
        }

        return response($html);
    }

    // =========================================================================
    // 11. PROSES HAPUS ANGGOTA KELOMPOK EKSKUL (DELETE LINK)
    // =========================================================================
    public function hapusAnggotaEkstrakulikuler($id)
    {
        $jenjang = 'sma';
        $hapus = DB::table('ekskul_anggota_' . $jenjang)->where('id_anggota_ekskul', $id)->delete();

        if ($hapus) {
            return redirect()->back()->with('sukses', 'Anggota ekskul berhasil dikeluarkan dari kelompok rombel.');
        }
        return redirect()->back()->with('gagal', 'Gagal memproses data penghapusan.');
    }

    // =========================================================================
    // 12. MANAGEMENT SUNTIK / ABSENSI MATRIKS BULANAN EKSKUL (GET)
    // =========================================================================
    public function inputAbsensiEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $bulan = $request->input('bulan') ?? date('m');
        $tahun_pilih = $request->input('tahun') ?? date('Y');
        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $id_tahun, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->get();

        $jenjang = 'sma';
        $siswa_list = collect([]);
        $tabs = [];

        if ($id_kelompok_ekskul && $id_kelompok_ekskul != 'semua_ekskul') {
            $siswa_list = DB::table('ekskul_anggota_' . $jenjang)
                ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
                ->where(['ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul' => $id_kelompok_ekskul, 'ekskul_anggota_' . $jenjang . '.status_anggota_ekskul' => 'on'])
                ->orderBy('nama_lengkap', 'asc')
                ->get();

            $tggl = $tahun_pilih . "-" . $bulan;
            $absensi_raw = DB::table('ekskul_absensi_' . $jenjang)
                ->where('id_kelompok_ekskul', $id_kelompok_ekskul)
                ->where('tanggal_ekskul', 'like', $tggl . '%')
                ->get();

            foreach ($absensi_raw as $hsl) {
                $tg = explode("-", $hsl->tanggal_ekskul);
                $tanggal1 = isset($tg[2]) ? intval($tg[2]) : 1;
                $tabs[$hsl->id_siswa][$tanggal1] = $hsl->absensi;
            }
        }

        return view('pages.raport.ekstrakulikuler.input_absensi_ekstrakulikuler', compact('kelompok', 'siswa_list', 'tabs', 'bulan', 'tahun_pilih', 'id_kelompok_ekskul', 'id_tahun'));
    }

    // =========================================================================
    // 13. PROSES SIMPAN MATRIKS LEMBAR ABSENSI EKSKUL (POST)
    // =========================================================================
    public function simpanAbsensiEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');
        $tanggal            = $request->input('tanggal'); // Y-m-d
        $id_tahun           = $request->input('id_tahun');
        
        $id_sekolah = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';

        $siswa = DB::table('ekskul_anggota_' . $jenjang)
            ->where(['id_kelompok_ekskul' => $id_kelompok_ekskul, 'status_anggota_ekskul' => 'on'])
            ->get();

        if ($tanggal && $tanggal != "0000-00-00" && count($siswa) > 0) {
            $simpan_nsub = false;
            foreach ($siswa as $sswa) {
                $kehadiran = $request->input('kehadiran' . $sswa->id_siswa);
                $alasan    = $request->input('alasan' . $sswa->id_siswa);

                $jml = DB::table('ekskul_absensi_' . $jenjang)
                    ->where(['tanggal_ekskul' => $tanggal, 'id_kelompok_ekskul' => $id_kelompok_ekskul, 'id_siswa' => $sswa->id_siswa])
                    ->count();

                if ($jml == 0) {
                    $simpan_nsub = DB::table('ekskul_absensi_' . $jenjang)->insert([
                        'id_kelompok_ekskul' => $id_kelompok_ekskul,
                        'tanggal_ekskul'     => $tanggal,
                        'id_siswa'            => $sswa->id_siswa,
                        'id_sekolah'          => $id_sekolah,
                        'id_tahun'            => $id_tahun,
                        'absensi'             => $kehadiran,
                        'catatan_absensi'     => $alasan,
                        'nrp_input'           => $nrp,
                        'tanggal_input'       => date("Y-m-d")
                    ]);
                }
            }

            if ($simpan_nsub) {
                return redirect()->route('raport.ekskul.absensi_list')->with('sukses', 'Pencatatan lembar absensi ekskul berhasil dibukukan.');
            }
        }

        return redirect()->route('raport.ekskul.absensi_list')->with('gagal', 'Gagal memproses absensi, tanggal kosong atau lembar absensi sudah pernah dibuat.');
    }




// =========================================================================
    // 14. AJAX: CEK KELOMPOK PELATIH BERDASARKAN TAHUN AKADEMIK (GET)
    // =========================================================================
    public function cekKelompokPelatih(Request $request)
    {
        $idta = $request->input('idta');
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->where(['id_tahun' => $idta, 'id_sekolah' => $idsekolah])
            ->orderBy('nama_kelompok_ekskul', 'asc')
            ->get();

        $html = '<option value="">--- Pilih Kelompok ---</option>';
        foreach ($kelompok as $k) {
            $html .= '<option value="'.$k->id_kelompok_ekskul.'">'.$k->nama_kelompok_ekskul.'</option>';
        }

        return response($html);
    }

    // =========================================================================
    // 15. DOWNLOAD FILE REKAP ABSENSI BULANAN EKSKUL (GET REPORT)
    // =========================================================================
    public function downloadRekapAbsensiEkskulPerBulan(Request $request)
    {
        // Menangkap data saringan via parameter request (Sesuai modifikasi rute Laravel)
        $id_kelompok_ekskul = $request->id_kelompok_ekskul;
        $tahun_pilih        = $request->tahun;
        $bulan              = $request->bulan;
        $id_tahun           = $request->id_tahun;
        $id_tingkatan_kelas = $request->id_tingkatan_kelas;

        $id_sekolah = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';

        $tggl = $tahun_pilih . "-" . $bulan;

        $query = DB::table('ekskul_anggota_' . $jenjang)
            ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
            ->join('ekskul_kelompok_ekskul', 'ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul', '=', 'ekskul_kelompok_ekskul.id_kelompok_ekskul')
            ->join('rombongan_belajar_' . $jenjang, 'siswa_' . $jenjang . '.id_siswa', '=', 'rombongan_belajar_' . $jenjang . '.id_siswa')
            ->join('kelas', 'rombongan_belajar_' . $jenjang . '.id_kelas', '=', 'kelas.id_kelas')
            ->where('ekskul_anggota_' . $jenjang . '.status_anggota_ekskul', 'on')
            ->where('ekskul_kelompok_ekskul.id_tahun', $id_tahun)
            ->where('rombongan_belajar_' . $jenjang . '.id_tahun', $id_tahun);

        if ($id_kelompok_ekskul != 'semua_ekskul') {
            $query->where('ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul', $id_kelompok_ekskul);
        }
        if ($id_tingkatan_kelas != 'semua_kelas') {
            $query->where('kelas.id_tingkatan_kelas', $id_tingkatan_kelas);
        }

        $hasil2 = $query->select('siswa_' . $jenjang . '.*')->orderBy('nama_lengkap', 'asc')->get();

        $absensi_raw = DB::table('ekskul_absensi_' . $jenjang)
            ->where('tanggal_ekskul', 'like', $tggl . '%');
        if ($id_kelompok_ekskul != 'semua_ekskul') {
            $absensi_raw->where('id_kelompok_ekskul', $id_kelompok_ekskul);
        }
        $hasil = $absensi_raw->get();

        $tabs = [];
        $ttgl = [];
        foreach ($hasil as $hsl) {
            $tg = explode("-", $hsl->tanggal_ekskul);
            $tanggal1 = isset($tg[2]) ? intval($tg[2]) : 1;
            $tabs[$hsl->id_siswa][$tanggal1] = $hsl->absensi;
            $ttgl[$hsl->id_siswa][$tanggal1] = $hsl->tanggal_ekskul;
        }

        return view('pages.raport.ekstrakulikuler.report.download_rekap_absensi_ekskul_per_bulan', compact('hasil2', 'tabs', 'ttgl', 'bulan', 'tahun_pilih', 'id_kelompok_ekskul'));
    }

    // =========================================================================
    // 16. DETAIL ANGGOTA ROMBEL KELOMPOK EKSKUL (GET)
    // =========================================================================
    public function detailKelompokEkstrakulikuler($id)
    {
        $jenjang = 'sma';

        $anggota = DB::table('ekskul_anggota_' . $jenjang)
            ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
            ->where('id_kelompok_ekskul', $id)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $kelompok = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id)->first();

        return view('pages.raport.ekstrakulikuler.detail_kelompok_ekstrakulikuler', compact('anggota', 'kelompok'));
    }

    // =========================================================================
    // 17. HALAMAN UTAMA FORM INPUT NILAI EKSKUL (GET / POST)
    // =========================================================================
    public function inputNilaiEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $tgl = date("Y-m-d");
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->get();

        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');
        $id_kategori_ujian  = $request->input('id_kategori_ujian');

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $id_tahun, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->select('ekskul_kelompok_ekskul.*', 'ekskul_nama_ekskul.nama_ekskul')
            ->get();

        $jenjang = 'sma';
        $siswa_list = collect([]);
        if ($id_kelompok_ekskul) {
            $siswa_list = DB::table('ekskul_anggota_' . $jenjang)
                ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
                ->where(['id_kelompok_ekskul' => $id_kelompok_ekskul, 'status_anggota_ekskul' => 'on'])
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.ekstrakulikuler.input_nilai_ekstrakulikuler', compact('thn_akademik', 'semester', 'kelompok', 'siswa_list', 'id_kelompok_ekskul', 'id_kategori_ujian', 'id_tahun'));
    }

    // =========================================================================
    // 18. PROSES SIMPAN DATA FORM INPUT NILAI MASSAL (POST)
    // =========================================================================
    public function simpanNilaiEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';

        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');
        $id_nama_ekskul     = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_nama_ekskul');
        
        $id_tahun           = $request->input('id_tahun');
        $id_satuan_waktu    = "21"; // Mengunci nilai statis isian sesuai sistem legacy kamu
        $tanggal            = $request->input('tanggal') ?? date('Y-m-d');

        $siswa = DB::table('ekskul_anggota_' . $jenjang)
            ->where(['id_kelompok_ekskul' => $id_kelompok_ekskul, 'status_anggota_ekskul' => 'on'])
            ->get();

        if ($id_kelompok_ekskul && count($siswa) > 0) {
            $simpan = false;
            foreach ($siswa as $has) {
                $id_siswa     = $request->input('idsis' . $has->id_siswa);
                $nilai_ekskul = $request->input('nilai_ekskul' . $has->id_siswa);

                if ($nilai_ekskul != "" && $id_siswa) {
                    $simpan = DB::table('ekskul_nilai_ekskul')->insert([
                        'id_nama_ekskul'    => $id_nama_ekskul,
                        'tanggal_nilai'     => $tanggal,
                        'id_siswa'          => $id_siswa,
                        'id_tahun'          => $id_tahun,
                        'id_satuan_waktu'   => $id_satuan_waktu,
                        'id_sekolah'        => $idsekolah,
                        'nilai_ekskul'      => $nilai_ekskul,
                        'id_kategori_ujian' => '13'
                    ]);
                }
            }

            if ($simpan) {
                return redirect()->route('raport.master.ekskul.nilai_ekskul')->with('sukses', 'Pemberian nilai ekstrakulikuler berhasil disimpan.');
            }
        }

        return redirect()->route('raport.master.ekskul.nilai_ekskul')->with('gagal', 'Gagal memproses, periksa kelayakan isian nilai.');
    }

    // =========================================================================
    // 19. REKAP MONITORING DAFTAR NILAI EKSKUL SISWA (GET / POST)
    // =========================================================================
    public function dataNilaiEkstrakulikuler(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $tgl = date("Y-m-d");
        $thn_akademik = DB::table('tahun_akademik')->get();
        $kategori = DB::table('m_kategori_ujian')->where('status_aktif', 'Aktif')->where('keterangan_kategori', 'like', '%Penilaian%')->get();

        $id_tahun           = $request->input('idta') ?? (DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1);
        $id_satuan_waktu    = $request->input('id_satuan_waktu');
        $id_kategori_ujian  = $request->input('id_kategori_ujian');
        $id_kelompok_ekskul = $request->input('id_kelompok_ekskul');

        $kelas = DB::table('kelas')
            ->where(['id_tahun' => $id_tahun, 'id_sekolah' => $idsekolah])
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $satuan_waktu  = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->get();
        $satuan_waktu2 = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->where('id_tahun', $id_tahun)->get();

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $id_tahun, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->select('ekskul_kelompok_ekskul.*', 'ekskul_nama_ekskul.nama_ekskul')
            ->get();

        $jenjang = 'sma';
        $hasil = collect([]);
        $hasil2 = collect([]);
        $tnil = [];

        if ($id_kelompok_ekskul) {
            $id_nama_ekskul = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_nama_ekskul');

            $hasil = DB::table('ekskul_nilai_ekskul')
                ->join('siswa_' . $jenjang, 'ekskul_nilai_ekskul.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
                ->where([
                    'ekskul_nilai_ekskul.id_tahun'          => $id_tahun,
                    'ekskul_nilai_ekskul.id_sekolah'        => $idsekolah,
                    'ekskul_nilai_ekskul.id_satuan_waktu'   => $id_satuan_waktu,
                    'ekskul_nilai_ekskul.id_nama_ekskul'     => $id_nama_ekskul,
                    'ekskul_nilai_ekskul.id_kategori_ujian' => $id_kategori_ujian
                ])
                ->select('ekskul_nilai_ekskul.*', 'ekskul_nilai_ekskul.id_tahun as tah')
                ->get();

            $hasil2 = DB::table('ekskul_anggota_' . $jenjang)
                ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
                ->where(['ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul' => $id_kelompok_ekskul, 'ekskul_anggota_' . $jenjang . '.status_anggota_ekskul' => 'on'])
                ->orderBy('nama_lengkap', 'asc')
                ->get();

            foreach ($hasil as $hsl) {
                $tnil[$hsl->id_siswa][$hsl->tah][$hsl->id_satuan_waktu] = $hsl->nilai_ekskul;
            }
        }

        return view('pages.raport.master.ekskul.lihat_ekskul', compact(
            'thn_akademik', 'kategori', 'satuan_waktu', 'satuan_waktu2', 'kelompok', 
            'hasil2', 'tnil', 'id_tahun', 'id_satuan_waktu', 'id_kategori_ujian', 
            'id_kelompok_ekskul', 'kelas'
        ));
    }

    // =========================================================================
    // 20. DOWNLOAD FILE REKAP NILAI EKSKUL PER SEMESTER (GET REPORT)
    // =========================================================================
    public function downloadNilaiEkstrakulikuler(Request $request)
    {
        // Menangkap data saringan via parameter rute dinamis Laravel
        $id_kelompok_ekskul = $request->id_kelompok_ekskul;
        $id_satuan_waktu    = $request->id_satuan_waktu;
        $id_kategori_ujian  = $request->id_kategori_ujian;
        $id_tahun           = $request->id_tahun;

        $id_sekolah = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_sekolah') ?? 1;
        $id_nama_ekskul = DB::table('ekskul_kelompok_ekskul')->where('id_kelompok_ekskul', $id_kelompok_ekskul)->value('id_nama_ekskul');
        $jenjang = 'sma';

        $hasil2 = DB::table('ekskul_anggota_' . $jenjang)
            ->join('siswa_' . $jenjang, 'ekskul_anggota_' . $jenjang . '.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
            ->where(['ekskul_anggota_' . $jenjang . '.id_kelompok_ekskul' => $id_kelompok_ekskul, 'ekskul_anggota_' . $jenjang . '.status_anggota_ekskul' => 'on'])
            ->orderBy('nama_lengkap', 'asc')
            ->select('siswa_' . $jenjang . '.*')
            ->get();

        $hasil = DB::table('ekskul_nilai_ekskul')
            ->join('siswa_' . $jenjang, 'ekskul_nilai_ekskul.id_siswa', '=', 'siswa_' . $jenjang . '.id_siswa')
            ->where([
                'ekskul_nilai_ekskul.id_tahun'          => $id_tahun,
                'ekskul_nilai_ekskul.id_sekolah'        => $idsekolah,
                'ekskul_nilai_ekskul.id_satuan_waktu'   => $id_satuan_waktu,
                'ekskul_nilai_ekskul.id_nama_ekskul'     => $id_nama_ekskul,
                'ekskul_nilai_ekskul.id_kategori_ujian' => $id_kategori_ujian
            ])
            ->select('ekskul_nilai_ekskul.*', 'ekskul_nilai_ekskul.id_tahun as tah')
            ->get();

        $tnil = [];
        foreach ($hasil as $hsl) {
            $tnil[$hsl->id_siswa][$hsl->tah][$hsl->id_satuan_waktu] = $hsl->nilai_ekskul;
        }

        return view('pages.raport.ekstrakulikuler.report.download_nilai_ekstrakulikuler', compact('hasil2', 'tnil', 'id_satuan_waktu', 'id_tahun'));
    }

    // =========================================================================
    // 21. AJAX: CEK DATA EKSKUL BERDASARKAN TAHUN AKADEMIK (GET)
    // =========================================================================
    public function cekEkskul(Request $request)
    {
        $idta = $request->input('idta');
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelompok = DB::table('ekskul_kelompok_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_kelompok_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where(['ekskul_kelompok_ekskul.id_tahun' => $idta, 'ekskul_kelompok_ekskul.id_sekolah' => $idsekolah])
            ->select('ekskul_kelompok_ekskul.*', 'ekskul_nama_ekskul.nama_ekskul')
            ->get();

        $html = '<option value="">--- Pilih Kelompok Ekskul ---</option>';
        foreach ($kelompok as $k) {
            $html .= '<option value="'.$k->id_kelompok_ekskul.'">'.$k->nama_ekskul.'</option>';
        }

        return response($html);
    }

}
?>