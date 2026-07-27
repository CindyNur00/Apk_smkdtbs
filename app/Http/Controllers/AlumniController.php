<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AlumniController extends Controller
{
    /**
     * Konstruktor Pengaman Otentikasi Modul
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * 🟢 1. REKAP MONITORING DATA ALUMNI (GET)
     */
    public function data_alumni(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $ta = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        // 🟢 PERBAIKAN: Buat variabel $periode_aktif agar tidak undefined di Blade
        $periode_aktif = $taktif?->periode ?? '-';

        if ($idsekolah == "5") {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        } else {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        }

        $id_sekolah_input = $request->input('id_sekolah');
        $id_tahun_input = $request->input('id_tahun');
        $tampilsiswa = collect();

        if ($id_sekolah_input && $id_tahun_input) {
            $tampilsiswa = DB::table('alumni')->where('id_tahun', $id_tahun_input)->where('id_sekolah', $id_sekolah_input)->orderBy('id_siswa', 'asc')->get();
        }

        // 🟢 Tambahkan 'periode_aktif' ke dalam compact()
        return view('pages.santri.kelulusan_santri.data', compact('ta', 'taktif', 'sekolah', 'tampilsiswa', 'periode_aktif'));
    }

    /**
     * 🟢 2. DETAIL PROFIL BERKAS ALUMNI
     */
    public function detailalumni($id)
    {
        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilprofesi = DB::table('profesi')->get();
        $tampilta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $kebutuhan = DB::table('kebutuhan_khusus')->get();

        $kod = substr($id, 0, 3);
        $sekolah = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('sekolah.id_sekolah', $kod)
            ->first();

        $qsiswa = DB::table('alumni')->where('id_siswa', $id)->first();
        $qlanjut = DB::table('al_melanjutkan')->where('id_siswa', $id)->first();
        $hlanjut = DB::table('al_melanjutkan')->where('id_siswa', $id)->count();

        return view('pages.alumni.detail_alumni', compact('tampiltingkat', 'tampilprofesi', 'tampilta', 'kebutuhan', 'sekolah', 'qsiswa', 'qlanjut', 'hlanjut'));
    }

   /**
     * 🟢 3. PANEL DATA ALUMNI EDIT LIST MODERASI
     */
    public function edit_data_alumni(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        $idsekolah = $user->id_sekolah ?? 1;

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $periode_aktif = $taktif?->periode ?? '-';
        $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->get();

        $tkelas = DB::table('kelas')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $taktif?->id_tahun ?? 1)
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $id_sekolah_input = $request->input('id_sekolah');
        $id_tahun_input = $request->input('id_tahun');
        
        // 🟢 INI BAGIAN PENTING: Inisialisasi variabel agar tidak undefined
        $tampilsiswa = collect(); 

       if ($request->has('idkelas')) {
			$tampilsiswa = DB::table('alumni')
				// Sesuaikan nama tabel 'rombongan_belajar_sma' dengan tabel kelas Anda
				->join('rombongan_belajar_sma', 'alumni.id_siswa', '=', 'rombongan_belajar_sma.id_siswa')
				->where('rombongan_belajar_sma.id_kelas', $request->input('idkelas'))
				->select('alumni.*', 'rombongan_belajar_sma.id_kelas') // Pastikan pilih kolom dengan benar
				->orderBy('alumni.id_siswa', 'asc')
				->get();
		}

        // 🟢 Variabel $tampilsiswa sekarang PASTI ada di sini
        return view('pages.santri.kelulusan_santri.input', compact('ta', 'taktif', 'sekolah', 'tampilsiswa', 'tkelas', 'periode_aktif'));
    }

    /**
     * 🟢 4. FORM LEMBAR EDIT PROFIL INDIVIDU (GET)
     */
    public function f_edit_alumni($id)
    {
        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilprofesi = DB::table('profesi')->get();
        $tampilta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $kebutuhan = DB::table('kebutuhan_khusus')->get();

        $qsiswa = DB::table('alumni')->where('id_siswa', $id)->first();
        $qlanjut = DB::table('al_melanjutkan')->where('id_siswa', $id)->first();
        $hlanjut = DB::table('al_melanjutkan')->where('id_siswa', $id)->count();

        $provinsi = DB::table('provinsi')->orderBy('nama', 'asc')->get();
        
        $kabupaten = $qsiswa ? DB::table('kabupaten')->where('id_prov', $qsiswa->provinsi)->orderBy('nama', 'asc')->get() : collect();
        $kecamatan = $qsiswa ? DB::table('kecamatan')->where('id_kab', $qsiswa->kab)->orderBy('nama', 'asc')->get() : collect();
        $kelurahan = $qsiswa ? DB::table('kelurahan')->where('id_kec', $qsiswa->kec)->orderBy('nama', 'asc')->get() : collect();
        
        $profesi = DB::table('profesi')->orderBy('nama_profesi', 'asc')->get();

        return view('pages.alumni.f_edit_alumni', compact('tampiltingkat', 'tampilprofesi', 'tampilta', 'kebutuhan', 'qsiswa', 'qlanjut', 'hlanjut', 'provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'profesi'));
    }

    /**
     * 🟢 5. EKSEKUSI PROSES SIMPAN EDIT PROFIL & UPLOAD FOTO (POST)
     */
    public function save_editalumni(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_siswa = $request->input('id_siswa');

        $ndata = [
            'nisn'            => $request->input('nisn'),
            'nik'             => $request->input('nik'),
            'no_akte'         => $request->input('no_akte'),
            'nomor_ijazah'    => $request->input('nomor_ijazah'),
            'nama_panggilan'  => $request->input('nama_panggilan'),
            'warga_negara'    => $request->input('warganegara'),
            'angkatan'        => $request->input('angkatan'),
            'jalan'           => $request->input('jalan'),
            'rt'              => $request->input('rt'),
            'rw'              => $request->input('rw'),
            'provinsi'        => $request->input('prov'),
            'desa'            => $request->input('desa'),
            'kec'             => $request->input('kec'),
            'kab'             => $request->input('kab'),
            'kodepos'         => $request->input('kodepos'),
            'telepon'         => $request->input('telepon'),
            'telepon2'        => $request->input('telepon2'),
            'email'           => $request->input('email'),
            'akun_ig'         => $request->input('akun_ig'),
            'akun_fb'         => $request->input('akun_fb'),
            'akun_twitter'    => $request->input('akun_twitter'),
            'nama_ayah'       => $request->input('nama_ayah'),
            'id_profesi_ayah' => $request->input('profesi_ayah'),
            'nama_ibu'        => $request->input('nama_ibu'),
            'id_profesi_ibu'  => $request->input('profesi_ibu'),
            'bahasa'          => $request->input('bahasa'),
        ];

        // Manajemen Unggah Foto Menggunakan Store Engine Laravel Bawaan
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_thumb.' . $file->getClientOriginalExtension();
            
            // Simpan fisik gambar ke direktori public/img_siswa
            $file->move(public_path('img_siswa'), $filename);
            $ndata['foto'] = $filename;
        }

        $update = DB::table('alumni')->where('id_siswa', $id_siswa)->update($ndata);

        // 🟢 PERBAIKAN: Menggunakan alias rute terstruktur yang aktif pada sistem Anda
        if ($update) {
            return redirect()->route('siswa.kelulusan.index')->with('sukses', 'Data berkas profil alumni berhasil diperbarui.');
        }
        return redirect()->route('siswa.kelulusan.index')->with('gagal', 'Data tidak mengalami perubahan atau gagal disimpan.');
    }

    /**
     * 🟢 6. TRANSAKSI SEKOLAH LANJUTAN ALUMNI (GET/POST)
     */
    public function sekolah_alumni(Request $request)
    {
        $ta = DB::table('tahun_akademik')->get();
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 2;
        $id_tahun = $id_tahun_aktif - 1;

        if ($request->isMethod('post')) {
            $ta_input = $request->input('ta');
            $idsiswa_arr = $request->input('id_siswa') ?? [];
            $petugas = session('nrp') ?? (auth()->user()?->nrp ?? null);
            $hariini = Carbon::now()->toDateString();

            $status_simpan = false;
            foreach ($idsiswa_arr as $id_siswa) {
                $sekolah = $request->input('sekolah' . $id_siswa);
                if (!empty($id_siswa)) {
                    $status_simpan = DB::table('h_sklh_alumni')->insert([
                        'id_siswa'  => $id_siswa,
                        'id_tahun'  => $ta_input,
                        'tgl_input' => $hariini,
                        'petugas'   => $petugas,
                        'sekolah'   => $sekolah
                    ]);
                }
            }

            // 🟢 PERBAIKAN: Menggunakan rute nama alias siswa terstruktur
            return redirect()->route('siswa.alumni.sekolah')
                ->with($status_simpan ? 'sukses' : 'gagal', $status_simpan ? 'Rekap sekolah alumni berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        return view('pages.alumni.sekolah_alumni', compact('ta', 'id_tahun'));
    }

    /**
     * 🟢 7. ENDPOINT FETCH AJAX SLOT SISWA BELUM REKAP TEMA SEKOLAH
     */
    public function cekta(Request $request)
    {
        $id_tahun = $request->query('ta');
        $alumni = DB::table('alumni')
            ->where('id_tahun', $id_tahun)
            ->whereNotIn('id_siswa', function ($query) {
                $query->select('id_siswa')->from('h_sklh_alumni');
            })
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('pages.alumni.partials.cekta', compact('alumni'));
    }

    /**
     * 🟢 8. MONITORING STATISTIK DISTRIBUSI JENJANG ALUMNI
     */
    public function dt_sekolah_alumni(Request $request)
    {
        $ta = DB::table('tahun_akademik')->get();
        $ta_input = $request->input('ta');

        $alumni = collect(); $id_tahun = null;
        $a_smk = 0; $a_sma = 0; $a_ma = 0; $a_ponpes = 0;

        if (!empty($ta_input)) {
            $id_tahun = $ta_input;
            
            $alumni = DB::table('h_sklh_alumni')
                ->join('alumni', 'h_sklh_alumni.id_siswa', '=', 'alumni.id_siswa')
                ->where('h_sklh_alumni.id_tahun', $ta_input)
                ->orderBy('nama_lengkap', 'asc')
                ->get();

            $baseQuery = DB::table('h_sklh_alumni')
                ->join('alumni', 'h_sklh_alumni.id_siswa', '=', 'alumni.id_siswa')
                ->where('h_sklh_alumni.id_tahun', $ta_input);

            $a_smk = (clone $baseQuery)->where('sekolah', 'like', 'SMK%')->count();
            $a_sma = (clone $baseQuery)->where('sekolah', 'like', 'SMA%')->count();
            $a_ma  = (clone $baseQuery)->where('sekolah', 'like', 'MA%')->count();
            $a_ponpes = (clone $baseQuery)->where('sekolah', 'like', '%Ponpes%')->count();
        }

        return view('pages.alumni.dt_sekolah_alumni', compact('ta', 'id_tahun', 'alumni', 'a_smk', 'a_sma', 'a_ma', 'a_ponpes'));
    }
}