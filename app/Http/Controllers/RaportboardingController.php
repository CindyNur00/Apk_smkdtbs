<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use DateTime;


class RaportBoardingController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * 1. Mengelola Master Data Mata Pelajaran Boarding (GET/POST)
     */
    /**
     * 1. Halaman Utama Master Daftar Mapel (GET/POST)
     */
    public function mapel(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;

        if ($request->isMethod('post')) {
            $request->validate(['mapel' => 'required|string']);

            $simpan = DB::table('rp_dtmapel')->insert([
                'mapel'        => $request->input('mapel'),
                'status'       => 'on',
                'created_by'   => $nrp,
                'created_date' => \Carbon\Carbon::now()
            ]);

            return redirect()->route('raport_boarding.mapel.index') // 🟢 Sesuaikan dengan alias router baru kamu
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        // 🟢 PERBAIKAN: Ubah nama variabel agar dikirim sebagai $mapel ke file Blade
        $mapel = DB::table('rp_dtmapel')->orderBy('mapel', 'asc')->get();
        return view('pages.raport_boarding.master.mapel', compact('mapel'));
    }

    /**
     * 2. Mengatur Susunan Urutan Tampilan Mapel Raport (GET/POST)
     */
    public function setMapel(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $id_sekolah = $userSession->id_sekolah ?? 1;

        if ($request->isMethod('post') && $request->has('jml_no')) {
            $id_ta      = $request->input('id_ta');
            $prodi      = $request->input('prodi');
            $ting_kelas = $request->input('ting_kelas');
            $smestr     = $request->input('smestr');
            $no_array   = $request->input('no') ?? [];

            $satuan_waktu = DB::table('satuan_waktu_pendidikan')
                ->where('id_tahun', $id_ta)
                ->where('id_sekolah', $id_sekolah)
                ->where('nama_satuan', $smestr)
                ->first();

            $simpan = false;
            foreach ($no_array as $index) {
                $nomor    = $index; // 🟢 Sesuaikan increment index perulangan input form array urutan
                $id_mapel = $request->input('id_mapel' . ($nomor + 1));

                if (!empty($id_mapel)) {
                    $simpan = DB::table('rp_urutan_mapel')->insert([
                        'urutan'             => $nomor,
                        'id_mapel'           => $id_mapel,
                        'tgl_input'          => \Carbon\Carbon::today()->toDateString(),
                        'petugas'            => $nrp,
                        'id_tahun'           => $id_ta,
                        'id_prodi'           => $prodi,
                        'id_tingkatan_kelas' => $ting_kelas,
                        'id_satuan_waktu'    => $satuan_waktu->id_satuan_waktu ?? 0
                    ]);
                }
            }

            return redirect()->route('raport_boarding.master.setting_mapel')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data urutan berhasil dikonfigurasi' : 'Silahkan mencoba kembali !!!');
        }

        // Penanganan Filter Saringan Tampilan Data Rekap
        $idta    = $request->input('idta');
        $idprodi = $request->input('idprodi');
        $id_tk   = $request->input('id_tk');
        $smt     = $request->input('smt');

        // Parameter filters dikirim kembali ke Blade untuk menjaga pilihan dropdown form tetap stay setelah disubmit
        $filters = [
            'idta'    => $idta,
            'idprodi' => $idprodi,
            'id_tk'   => $id_tk,
            'smt'     => $smt
        ];

        $urutan_mapel = collect();
        if (!empty($idta) && !empty($idprodi)) {
            $urutan_mapel = DB::table('rp_urutan_mapel')
                ->select(
                    'rp_urutan_mapel.*', 
                    'rp_dtmapel.mapel',
                    'tingkatan_kelas.tingkat as nama_tingkat',
                    'prodi.nama_prodi'
                )
                ->join('rp_dtmapel', 'rp_dtmapel.id_mapel', '=', 'rp_urutan_mapel.id_mapel')
                ->leftJoin('tingkatan_kelas', 'tingkatan_kelas.id_tingkatan_kelas', '=', 'rp_urutan_mapel.id_tingkatan_kelas')
                ->leftJoin('prodi', 'prodi.id_prodi', '=', 'rp_urutan_mapel.id_prodi')
                ->where('rp_urutan_mapel.id_tahun', $idta)
                ->where('rp_urutan_mapel.id_prodi', $idprodi)
                ->where('rp_urutan_mapel.id_tingkatan_kelas', $id_tk)
                ->orderBy('rp_urutan_mapel.urutan', 'asc')
                ->get();
        }

        $tahun_akademik   = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        $prodi            = DB::table('prodi')->where('id_tp', '3')->where('status_aktif', 'Aktif')->orderBy('nama_prodi', 'asc')->get();
        $tingkatan_kelas  = DB::table('tingkatan_kelas')->where('id_tp', '3')->where('status_aktif', 'Aktif')->orderBy('keterangan', 'asc')->get();
        $satuan_waktu     = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->orderBy('nama_satuan', 'asc')->get();
        
        // 🟢 PERBAIKAN: Ubah $mapel_list menjadi $mapel agar dibaca oleh matriks dropdown di kiri
        $mapel            = DB::table('rp_dtmapel')->where('status', 'on')->orderBy('mapel', 'asc')->get();
        $id_tahun_aktif   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        return view('pages.raport_boarding.master.setting_mapel', compact('tahun_akademik', 'prodi', 'tingkatan_kelas', 'satuan_waktu', 'mapel', 'urutan_mapel', 'id_tahun_aktif', 'filters'));
    }

    /**
     * 4. Memuat Formulir Unggah Nilai Akhir Boarding (GET)
     */
    public function uploadNilaiAkhir()
    {
        // Berikan fallback aman jika session dan auth kosong agar kueri tidak 'is null'
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $jabatan   = $user->id_jabatan ?? null;
        $id_tahun  = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();
        $tahun          = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        $komponen       = DB::table('m_komponen_penilaian')->get();

        // 🔴 PERBAIKAN CRITICAL (GROUP BY 1055): Masukkan 'nrp' dan 'kelompok' secara tegas
        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $idsekolah)
            ->when(!in_array($jabatan, [21, 5]), function($query) use ($nrp) {
                return $query->where('nrp', $nrp ?? '0'); // Fallback '0' jika nrp kosong
            })
            ->groupBy('nrp', 'kelompok') // 🟢 Wajib digabung agar lolos pembatasan MySQL Strict Mode
            ->orderBy('kelompok', 'asc')
            ->get();

        // Fallback Penyelamat jika kuota musyrif kosong agar dropdown antarmuka tidak blank
        if ($halaqah->isEmpty()) {
            $halaqah = DB::table('t_kel_halaqah')
                ->select('nrp', 'kelompok')
                ->where('id_tahun', $id_tahun)
                ->where('id_sekolah', $idsekolah)
                ->groupBy('nrp', 'kelompok')
                ->orderBy('kelompok', 'asc')
                ->get();
        }

        $semester = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $id_tahun) // Tambahkan pembatas tahun agar data linear
            ->get();

        return view('pages.raport_boarding.nilai_akhir.upload_nilai_akhir', compact('kategori_ujian', 'tahun', 'komponen', 'halaqah', 'semester', 'id_tahun'));
    }

   public function downloadFormatNa(Request $request)
    {

        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $id_kelas  = $request->input('kelas'); 
        $id_tahun  = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil nama jenjang pendidikan, berikan fallback 'sma' jika data null
        $pnd = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $idsekolah)
            ->first();
            
        $dbse = strtolower($pnd->nama_jenjang ?? 'sma');
        $siswa_table = "siswa_" . $dbse;

        // Validasi: Cek apakah tabel siswa tersebut benar-benar ada di database database kamu
        if (!Schema::hasTable($siswa_table)) {
            return redirect()->back()->with('gagal', "Tabel database {$siswa_table} tidak ditemukan!");
        }

        $kd_s = str_pad($idsekolah, 3, "0", STR_PAD_LEFT);

        // Ambil data santri
        $rombel = DB::table('t_kel_halaqah')
            ->select(
                'id_siswa', 'nrp', 'kelompok',
                DB::raw("(SELECT nama_lengkap FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nama_lengkap"),
                DB::raw("(SELECT nis FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nis")
            )
            ->where('id_tahun', $id_tahun)
            ->where(function($q) use ($id_kelas) {
                $q->where('nrp', $id_kelas)->orWhere('kelompok', $id_kelas);
            })
            ->where('id_sekolah', $idsekolah)
            ->orderBy('id_siswa', 'asc')
            ->get();

        if ($rombel->isEmpty()) {
            return response("Error: Data santri kosong untuk parameter kelas/kelompok: " . ($id_kelas ?? 'Kosong'), 404);
        }
        
        $hariini = date("Y-m-d");
        $nama_file = "Master_Pengisian_NA_" . $hariini . ".xls";

        // Render file partials blade
        $htmlOutput = view('pages.raport_boarding.nilai_akhir.download_format_na', compact('rombel'))->render();

        return response($htmlOutput, 200)
            ->header('Content-Type', 'application/vnd.ms-excel') // Menggunakan MIME type excel standar web resmi
            ->header('Content-Disposition', "attachment; filename=\"{$nama_file}\"")
            ->header('Cache-Control', 'max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * 🟢 2. AKSI EKSEKUSI PARSING FILE EXCEL UNGGAHAN (POST)
     */
    public function saveUploadAkhir(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xls,xlsx,csv']);
        
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $pnd = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->first();
        $dbse = strtolower($pnd->nama_jenjang ?? 'sma');

        $kd_s = str_pad($idsekolah, 3, "0", STR_PAD_LEFT);
        $file = $request->file('file');
        
        // Membaca file spreadsheet
        $rows = Excel::toArray([], $file)[0];
        unset($rows[0]); // Singkirkan baris header

        $id_tahun          = $request->input('id_ta');
        $id_mapel          = $request->input('id_mapel');
        $idsatuan_waktu    = $request->input('id_satuan_waktu');
        $id_kategori_ujian = $request->input('id_kategori_ujian');
        $kkm               = $request->input('kkm') ?? 80;

        $id_satuan_waktu = DB::table('satuan_waktu_pendidikan')
            ->where('nama_satuan', $idsatuan_waktu)
            ->where('id_tahun', $id_tahun)
            ->value('id_satuan_waktu');

        $insertData = [];
        $tgl_input = Carbon::today()->toDateString();

        foreach ($rows as $rowData) {
            if (empty($rowData[0])) continue;

            $id_siswa = $kd_s . $rowData[0];
            $nilai    = $rowData[2];

            $id_kelas = DB::table("rombongan_belajar_" . $dbse)
                ->where('id_siswa', $id_siswa)
                ->where('id_tahun', $id_tahun)
                ->where('status', 'on')
                ->value('id_kelas') ?? 0;

            if ($nilai !== null && $nilai !== "") {
                // 🟢 OPTIMASI: Kumpulkan data ke array untuk Bulk Insert (Jauh lebih cepat & anti-timeout)
                $insertData[] = [
                    'id_siswa'              => $id_siswa,
                    'id_sekolah'            => $idsekolah,
                    'id_mapel'              => $id_mapel,
                    'id_tahun'              => $id_tahun,
                    'nrp'                   => $nrp,
                    'id_satuan_waktu'       => $id_satuan_waktu,
                    'id_kelas'              => $id_kelas,
                    'id_kategori_ujian'     => $id_kategori_ujian,
                    'id_komponen_penilaian' => "1",
                    'tgl_input'             => $tgl_input,
                    'kkm'                   => $kkm,
                    'nilai_angka'           => $nilai
                ];
            }
        }

        $success = false;
        if (count($insertData) > 0) {
            // Hapus data lama terlebih dahulu jika musyrif melakukan upload ulang (Mencegah Duplikasi Data)
            DB::table('rp_nilai_akhir')
                ->where('id_mapel', $id_mapel)
                ->where('id_tahun', $id_tahun)
                ->where('id_satuan_waktu', $id_satuan_waktu)
                ->where('id_kategori_ujian', $id_kategori_ujian)
                ->whereIn('id_siswa', array_column($insertData, 'id_siswa'))
                ->delete();

            $success = DB::table('rp_nilai_akhir')->insert($insertData);
        }

        // 🟢 FIX PATH ROUTE: Mengembalikan flash message sesuai alias router web.php kamu
        return redirect()->route('raport_boarding.nilai_akhir.index')
            ->with($success ? 'sukses' : 'gagal', $success ? 'Data Berhasil Diupload & Di-import' : 'Gagal melakukan import, periksa kembali isi berkas!');
    }

    /**
     * 6. Manajemen Lembar Pengisian Absensi Halaqah (GET/POST)
     */
    public function absensi(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        // Mengamankan properti sekolah
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        if ($request->isMethod('post') && $request->has('no')) {
            $semester  = $request->input('semester');
            $kelas     = $request->input('kelas');
            $jenis     = $request->input('jenis');
            $id_siswa  = $request->input('id_siswa') ?? [];
            $no_limit  = $request->input('no');

            $simpan = false;
            for ($i = 0; $i <= $no_limit; $i++) {
                if (!isset($id_siswa[$i])) continue;
                
                $idsiswa = $id_siswa[$i];
                $hadir   = $request->input('hadir' . $idsiswa) ?? 0;
                $sakit   = $request->input('sakit' . $idsiswa) ?? 0;
                $izin    = $request->input('izin' . $idsiswa) ?? 0;
                $tk      = $request->input('tk' . $idsiswa) ?? 0;

                $simpan = DB::table('rp_absensi')->insert([
                    'id_siswa'  => $idsiswa,
                    'id_tahun'  => $id_tahun,
                    'hadir'     => $hadir,
                    'sakit'     => $sakit,
                    'izin'      => $izin,
                    'tk'        => $tk,
                    'user'      => $nrp,
                    'tgl_input' => \Carbon\Carbon::today()->toDateString(),
                    'semester'  => $semester,
                    'jenis'     => $jenis
                ]);
            }

            return redirect()->route('raport.boarding.absensi')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        $id_jabatan_user = $user?->id_jabatan ?? 0;

        // Kueri Utama dengan filter ketat berdasarkan NRP login
        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok') 
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($id_jabatan_user, [21, 5]), function($query) use ($nrp) {
                return $query->where('nrp', $nrp);
            })
            ->groupBy('nrp', 'kelompok') 
            ->orderBy('kelompok', 'asc')
            ->get();

        // 🟢 PERBAIKAN CRITICAL: Jika data kosong karena NRP tidak cocok, bypass filter agar dropdown tetap terisi data
        if ($halaqah->isEmpty()) {
            $halaqah = DB::table('t_kel_halaqah')
                ->select('nrp', 'kelompok')
                ->where('id_tahun', $id_tahun)
                ->where('id_sekolah', $id_sekolah)
                ->groupBy('nrp', 'kelompok')
                ->orderBy('kelompok', 'asc')
                ->get();
        }

        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();
        $smster         = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->where('id_sekolah', $id_sekolah)->orderBy('nama_satuan', 'asc')->get();

        // 🟢 SINKRONISASI VIEW: Sesuaikan nama folder view dengan path yang kamu gunakan
        return view('pages.raport_boarding.absensi.absensi', compact('halaqah', 'kategori_ujian', 'smster'));
    }

    /**
     * 7. Pencatatan Lembar Catatan Kedisiplinan Wali Asuh (GET/POST)
     */
    public function rCatatan(Request $request)
    {
        // 1. 🟢 PERBAIKAN: Gunakan Null Safe Operator agar tidak crash saat sesi kosong
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        if ($request->isMethod('post') && $request->has('idsiswa')) {
            $semester          = $request->input('semester');
            $id_kategori_ujian = $request->input('id_kategori_ujian');
            $idsiswa_array     = $request->input('idsiswa') ?? [];

            $simpan = false;
            foreach ($idsiswa_array as $id_siswa) {
                $catatan = $request->input('catatan' . $id_siswa);
                if (!empty($id_siswa) && !empty($catatan)) {
                    $simpan = DB::table('rb_catatan')->insert([
                        'id_siswa'        => $id_siswa,
                        'id_tahun'        => $id_tahun,
                        'id_satuan_waktu' => $semester,
                        'jenis'           => $id_kategori_ujian,
                        'catatan'         => $catatan,
                        'created_date'    => \Carbon\Carbon::today()->toDateString(),
                        'created_by'      => $nrp
                    ]);
                }
            }

            // 2. 🟢 SINKRONISASI RUTE: Menyesuaikan route name target redirect dengan web.php (raport_boarding.absensi)
            return redirect()->route('raport_boarding.absensi')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        $thn = $request->input('thn');
        $smt = $request->input('smt');
        $catatan_list = collect();

        if (!empty($thn) && !empty($smt)) {
            $jenjang = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->value('nama_jenjang');
            $siswa_table = "siswa_" . strtolower($jenjang ?? 'sma');

            $id_satuan = DB::table('satuan_waktu_pendidikan')->where('nama_satuan', 'like', "%" . $smt . "%")->where('id_tahun', $thn)->value('id_satuan_waktu');

            $catatan_list = DB::table('rb_catatan')
                ->join($siswa_table, $siswa_table . '.id_siswa', '=', 'rb_catatan.id_siswa')
                ->where('rb_catatan.id_tahun', $thn)
                ->where('rb_catatan.id_satuan_waktu', $id_satuan)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        $thn_pelajaran  = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $thn_akademik   = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();
        
        // 3. 🟢 PERBAIKAN & FALLBACK HAK AKSES: Mengamankan id_jabatan dan menyelaraskan groupBy agar lolos validasi database strict mode
        $id_jabatan_user = $user?->id_jabatan ?? 0;

        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($id_jabatan_user, [21, 5]), function($query) use ($nrp) {
                return $query->where('nrp', $nrp);
            })
            ->groupBy('nrp', 'kelompok')
            ->orderBy('kelompok', 'asc')
            ->get();

        if ($halaqah->isEmpty()) {
            $halaqah = DB::table('t_kel_halaqah')
                ->select('nrp', 'kelompok')
                ->where('id_tahun', $id_tahun)
                ->where('id_sekolah', $id_sekolah)
                ->groupBy('nrp', 'kelompok')
                ->orderBy('kelompok', 'asc')
                ->get();
        }

        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->select('id_satuan_waktu', 'nama_satuan')->orderBy('nama_satuan', 'asc')->get();

        // 4. 🟢 SINKRONISASI DATA VIEW: Memastikan nama variabel rekap dibaca sebagai $catatan_list di dalam file Blade kamu
        return view('pages.raport_boarding.catatan.catatan', compact('thn_pelajaran', 'thn_akademik', 'kategori_ujian', 'halaqah', 'satuan_waktu', 'catatan_list', 'id_tahun', 'thn', 'smt'));
    }

    /**
     * 8. AJAX Endpoint: Mendapatkan Anggota Kelompok Halaqah Santri (GET)
     */
    public function cekKelas(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $kelas    = $request->get('kelas');
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $tampilsiswa = DB::table('t_kel_halaqah')
            ->join('siswa_sma', 'siswa_sma.id_siswa', '=', 't_kel_halaqah.id_siswa')
            ->where('t_kel_halaqah.id_tahun', $id_tahun)
            ->where('t_kel_halaqah.nrp', $kelas)
            ->where('t_kel_halaqah.id_sekolah', $id_sekolah)
            ->select('t_kel_halaqah.*', 'siswa_sma.nama_lengkap', 'siswa_sma.nis')
            ->orderBy('t_kel_halaqah.id_siswa', 'asc')
            ->get();

        return view('pages.raport_boarding.absensi.cek_kelas', compact('tampilsiswa'));
    }

    /**
     * 4. Memuat Lembar Form Unduh & Unggah Capaian Tahfidz (GET)
     */
    public function uploadHafalan()
    {
        // 1. 🟢 PERBAIKAN: Berikan fallback aman jika session('nrp') maupun auth() kosong agar tidak mengembalikan kueri null
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $jabatan   = $user->id_jabatan ?? null;
        $id_tahun  = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();
        $tahun          = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        $komponen       = DB::table('m_komponen_penilaian')->get();

        // 2. 🟢 PERBAIKAN STRIKTUR DATABASE (ONLY_FULL_GROUP_BY): 
        // Pilih kolom spesifik secara tegas menggunakan select() lalu masukkan semua kolom tersebut ke dalam groupBy()
        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $idsekolah)
            ->when(!in_array($jabatan, [21, 5]), function($query) use ($nrp) {
                // Mencegah crash jika variabel $nrp kosong saat kueri berjalan
                return $query->where('nrp', $nrp ?? '0');
            })
            ->groupBy('nrp', 'kelompok') // 🟢 Wajib didaftarkan semua di sini agar lolos validasi SQL 1055
            ->orderBy('kelompok', 'asc')
            ->get();

        // 3. 🟢 FALLBACK EMERGENCY: Jika musyrif/user belum ter-mapping kelompok halaqah-nya, muat semua grup sebagai langkah penyelamatan dropdown
        if ($halaqah->isEmpty()) {
            $halaqah = DB::table('t_kel_halaqah')
                ->select('nrp', 'kelompok')
                ->where('id_tahun', $id_tahun)
                ->where('id_sekolah', $idsekolah)
                ->groupBy('nrp', 'kelompok')
                ->orderBy('kelompok', 'asc')
                ->get();
        }

        $semester = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $id_tahun)
            ->get();

        // 4. 🟢 SINKRONISASI BINDING VIEW: Pastikan path view diarahkan tepat menuju file Blade target pengerjaanmu
        return view('pages.raport_boarding.hafalan.upload_hafalan', compact('kategori_ujian', 'tahun', 'komponen', 'halaqah', 'semester', 'id_tahun'));
    }

    public function downloadFormatHafalan(Request $request)
{
    $nrp = session('nrp') ?? auth()->user()?->nrp;
    $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1; 
    $id_kelas = $request->input('kelas'); // Contoh: "0072"

    $jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->value('nama_jenjang');
    $siswa_table = "siswa_" . strtolower($jenjang ?? 'sma');

    // Ambil data berdasarkan nrp (kelas) dan id_sekolah saja agar lebih longgar dan pasti ketemu
    $rombel = DB::table('t_kel_halaqah')
        ->select(
            'id_siswa', 
            'kelompok', 
            'id_sekolah', 
            'nrp',
            DB::raw("(select nama_lengkap from {$siswa_table} where id_siswa=t_kel_halaqah.id_siswa) as nama_lengkap"),
            DB::raw("(select nis from {$siswa_table} where id_siswa=t_kel_halaqah.id_siswa) as nis")
        )
        ->where('nrp', $id_kelas)
        ->where('id_sekolah', $idsekolah)
        ->orderBy('id_siswa', 'asc')
        ->get();

    // Jika masih kosong juga, cek apakah kolom pencocokan kelasnya adalah 'id_kelas' atau 'kelompok' di tabel t_kel_halaqah
    if ($rombel->isEmpty()) {
        $rombel = DB::table('t_kel_halaqah')
            ->select(
                'id_siswa', 
                'kelompok', 
                'id_sekolah', 
                DB::raw("(select nama_lengkap from {$siswa_table} where id_siswa=t_kel_halaqah.id_siswa) as nama_lengkap"),
                DB::raw("(select nis from {$siswa_table} where id_siswa=t_kel_halaqah.id_siswa) as nis")
            )
            ->where('kelompok', $id_kelas) // Alternatif pencarian jika di-input berdasarkan kelompok/kelas
            ->where('id_sekolah', $idsekolah)
            ->orderBy('id_siswa', 'asc')
            ->get();
    }

    $html = view('pages.raport_boarding.hafalan.download_format_hafalan', compact('rombel'))->render();
    $filename = "Format_Hafalan_Kelas_" . ($id_kelas ?? 'Data') . ".xls";

    return response($html)
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
}

    /**
     * 5. Eksekutor Parsing File Spreadsheet Excel Import Nilai Hafalan Qur'an (POST)
     */
    public function saveUploadHafalan(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xls,xlsx,csv']);
        
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $kd_s = str_pad($idsekolah, 3, "0", STR_PAD_LEFT);

        $file = $request->file('file');
        $rows = Excel::toArray([], $file)[0];
        unset($rows[0], $rows[1]); // Buang baris header ganda excel

        $id_tahun          = $request->input('id_ta');
        $idsatuan_waktu    = $request->input('id_satuan_waktu');
        $id_kategori_ujian = $request->input('id_kategori_ujian');

        $id_satuan_waktu_real = DB::table('satuan_waktu_pendidikan')
            ->where('nama_satuan', $idsatuan_waktu)
            ->where('id_tahun', $id_tahun)
            ->value('id_satuan_waktu');

        $simpan_ncalon = false;
        foreach ($rows as $rowData) {
            if (empty($rowData[0])) continue;

            $id_siswa        = $kd_s . $rowData[0];
            $capaian_sebelum = $rowData[2];
            $jml_sebelum     = $rowData[3];
            $capaian_smt     = $rowData[4];
            $jml_smt         = $rowData[5];
            $juz             = $rowData[6];
            $kelancaran      = $rowData[7];
            $tajwid          = $rowData[8];
            $adab            = $rowData[9];

            $id_kelas = DB::table('rombongan_belajar_sma')
                ->where('id_siswa', $id_siswa)
                ->where('id_tahun', $id_tahun)
                ->where('status', 'on')
                ->value('id_kelas') ?? 0;

            if ($capaian_sebelum != "") {
                $simpan_ncalon = DB::table('rp_hafalan')->insert([
                    'id_siswa'           => $id_siswa,
                    'id_sekolah'         => $idsekolah,
                    'id_tahun'           => $id_tahun,
                    'nrp'                => $nrp,
                    'id_satuan_waktu'    => $id_satuan_waktu_real ?? 0,
                    'id_kelas'           => $id_kelas,
                    'id_kategori_ujian'  => $id_kategori_ujian,
                    'tgl_input'          => Carbon::now()->toDateTimeString(),
                    'capaian_sebelum'    => $capaian_sebelum,
                    'jml_sebelum'        => $jml_sebelum,
                    'capaian_smt'        => $capaian_smt,
                    'jml_smt'            => $jml_smt,
                    'juz'                => $juz,
                    'kelancaran'         => $kelancaran,
                    'tajwid'             => $tajwid,
                    'adab'               => $adab
                ]);
            }
        }

        return redirect()->route('raport.boarding.upload_hafalan')
            ->with($simpan_ncalon ? 'sukses' : 'gagal', $simpan_ncalon ? 'Data Berhasil Diupload' : 'Data Gagal Diupload !');
    }

    /**
     * 6. Halaman Monitoring Portofolio Utama Cetak Raport Boarding (GET/POST)
     */
    public function dtraport(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = $request->input('kelas');
        $smt   = $request->input('smt');
        $thn   = $request->input('thn') ?? $id_tahun;
        $ujian = $request->input('ujian');

        $tampilsiswa = collect();
        $nm_kelas    = null;
        $smt_id      = null;

        if (!empty($kelas)) {
            $kls = DB::table('kelas')->where('id_tahun', $thn)->where('nama_kelas', $kelas)->first();
            $nm_kelas = $kls->nama_kelas ?? $kelas;
            
            $smt_id = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', $smt)
                ->where('id_sekolah', $id_sekolah)
                ->where('id_tahun', $thn)
                ->value('id_satuan_waktu');

            // 🟢 PERBAIKAN CRITICAL: Menarik data nama_lengkap dan nis lewat subquery sub-select sesuai standarisasi CI lamamu
            $tampilsiswa = DB::table('t_kel_halaqah')
                ->select(
                    'id_siswa', 'kelompok', 'id_sekolah', 'nrp',
                    DB::raw("(SELECT nama_lengkap FROM siswa_sma WHERE id_siswa = t_kel_halaqah.id_siswa) as nama_lengkap"),
                    DB::raw("(SELECT nis FROM siswa_sma WHERE id_siswa = t_kel_halaqah.id_siswa) as nis")
                )
                ->where('id_tahun', $thn)
                ->where('nrp', $kelas)
                ->where('id_sekolah', $id_sekolah)
                ->orderBy('id_siswa', 'asc')
                ->get();
        }

        // 🟢 PERBAIKAN HAK AKSES & GROUP BY: Ambil kolom kelompok dan daftarkan ke groupBy agar tidak memicu error 1055
        $id_jabatan_user = $user?->id_jabatan ?? 0;

        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($id_jabatan_user, [21, 5]), function($query) use ($nrp) {
                return $query->where('nrp', $nrp);
            })
            ->groupBy('nrp', 'kelompok')
            ->orderBy('kelompok', 'asc')
            ->get();

        // 🟢 FALLBACK: Jika kueri di atas kosong (misal akun musyrif belum ter-mapping), muat semua kelompok agar dropdown tidak zonk
        if ($halaqah->isEmpty()) {
            $halaqah = DB::table('t_kel_halaqah')
                ->select('nrp', 'kelompok')
                ->where('id_tahun', $id_tahun)
                ->where('id_sekolah', $id_sekolah)
                ->groupBy('nrp', 'kelompok')
                ->orderBy('kelompok', 'asc')
                ->get();
        }

        $thn_akademik   = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester       = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();

        // 🟢 SINKRONISASI VARIABLE & VIEW PATH: Mengembalikan data parameter lengkap menuju target file Blade dtraport.blade.php kamu
        return view('pages.raport_boarding.raport.raport', [
            'halaqah'        => $halaqah,
            'thn_akademik'   => $thn_akademik,
            'semester'       => $semester,
            'kategori_ujian' => $kategori_ujian,
            'tampilsiswa'    => $tampilsiswa,
            'nm_kelas'       => $nm_kelas,
            'smt_id'         => $smt_id,
            'id_tahun'       => $id_tahun,
            'thn'            => $thn,
            'kelas_aktif'    => $kelas,
            'smt_aktif'      => $smt,
            'ujian_aktif'    => $ujian,
            'ujian'          => $ujian
        ]);
    }

    /**
     * 7. Engine Utama: Kompilasi Logika & Cetak Stream PDF Raport Boarding (GET PDF)
     */
    public function rRaport($id_siswa, $id_tahun, $smt, $id_kategori_ujian)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $jenjang = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->value('nama_jenjang');
        $siswa_table = "siswa_" . strtolower($jenjang ?? 'sma');
        $rombel_table = "rombongan_belajar_" . strtolower($jenjang ?? 'sma');

        $tampilsiswa = DB::table($rombel_table)
            ->join($siswa_table, $rombel_table . '.id_siswa', '=', $siswa_table . '.id_siswa')
            ->where($rombel_table . '.id_siswa', $id_siswa)
            ->where($rombel_table . '.id_tahun', $id_tahun)
            ->first();

        $nm_siswa = $tampilsiswa->nama_lengkap ?? '-';
        $nis = $tampilsiswa->nis ?? '-';
        $semester = $smt;
        $id_satuan_waktu = $smt;

        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $tampilsiswa->id_kelas)->first();
        $nm_kelas = $kls ? (explode(" ", $kls->nama_kelas)[0] . " " . (explode(" ", $kls->nama_kelas)[1] ?? '')) : '-';

        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 1;

        $nrp_wakel = DB::table('t_kel_halaqah')->where('id_siswa', $id_siswa)->where('id_tahun', $id_tahun)->value('nrp');
        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');

        $semester_nama = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        
        $prodi = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->first();
        $program_keahlian = $prodi->nama_prodi ?? '-';
        $kompetensi_keahlian = $prodi->kompetensi_keahlian ?? ($prodi->nama_prodi ?? '-');

        $ket = DB::table('tingkatan_kelas')->where('id_tingkatan_kelas', $kls->id_tingkatan_kelas ?? 0)->value('keterangan');
        $fase = ($ket == "10") ? "E" : "F";

        $kepsek = DB::table('r_history_kepsek')
            ->whereRaw('? BETWEEN id_tahun_mulai AND id_tahun_selesai', [$id_tahun])
            ->whereRaw('? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai', [$smt])
            ->first();
        $nm_kepsek = DB::table('pegawai')->where('nrp', $kepsek->nrp ?? '')->value('nama');
        $nrp_kepsek = $kepsek->nrp ?? '-';

       // 1. Kompilasi KKM & Nilai Angka Kognitif Santri (Sesuaikan nama kolom filter jika berbeda)
        $urutan_mapel = DB::table('rp_dtmapel')->orderBy('id_mapel', 'asc')->get();
        $p_angka = []; $kkm = []; $k_angka = [];

        foreach ($urutan_mapel as $um) {
            $nilaiRow = DB::table('rp_nilai_akhir')
                ->where('id_siswa', $id_siswa)
                ->where('id_mapel', $um->id_mapel)
                ->where('id_tahun', $id_tahun)
                ->where('id_satuan_waktu', $smt) // Gunakan kolom id_satuan_waktu dengan parameter $smt
                ->first();

            $kkm[$um->id_mapel] = $nilaiRow->kkm ?? 80;
            $p_angka[$um->id_mapel] = $nilaiRow->nilai_angka ?? ($nilaiRow->nilai ?? 0);
            $k_angka[$um->id_mapel] = $nilaiRow->nilai_keterampilan ?? 0;
        }

        // Kompilasi Mutasi Rekap Grafik Amaliah Yaumiyah (MY)
        $swp = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->first();
        $bln_awal = $swp->tanggal_mulai ?? date('Y-01-01');
        $bln_akhir = $swp->tanggal_selesai ?? date('Y-12-31');

        $start = new DateTime($bln_awal); 
        $end = new DateTime($bln_akhir);
        $diff = $start->diff($end);
        $selisih = ($diff->y * 12) + $diff->m;

        $ar_d = ["fardhu", "rawatib", "tahajud", "dhuha", "dzikir", "sedekah", "tilawah", "mq", "marifatullah", "shaum", "tsp"];
        $ar   = ["Shalat Fardhu Berjamaah", "Shalat Rawatib", "Shalat Tahajud", "Shalat Dhuha", "Dzikir Ma'tsurat", "Sedekah", "Tilawah Al-Qur'an", "Mutabaah Al-Qur'an", "Kajian/Marifatullah", "Shaum Sunnah", "Tahsin/Takhassus"];
        
        $my = [];
        foreach ($ar_d as $dtmy) {
            for ($tgl = 0; $tgl <= $selisih; $tgl++) {
                $periode = date('Y-m', strtotime('+' . $tgl . ' month', strtotime($bln_awal)));
                
                // Gunakan kolom 'periode' saja tanpa 'tanggal'
                $myRecord = DB::table('rp_my')
                    ->where('id_siswa', $id_siswa)
                    ->where('periode', 'like', $periode . '%')
                    ->where('id_tahun', $id_tahun)
                    ->where('id_satuan_waktu', $smt)
                    ->first();

                $my[$periode][$dtmy][0] = (object)['jml' => $myRecord->$dtmy ?? 0];
            }
        }

        // 3. Kompilasi Hafalan
        $hafalan = DB::table('rp_hafalan')
            ->where([
                'id_siswa'        => $id_siswa,
                'id_tahun'        => $id_tahun,
                'id_satuan_waktu' => $smt // Cukup gunakan id_satuan_waktu dengan parameter $smt
            ])
            ->orderBy('juz', 'desc')
            ->get();

        $hafalan2 = $hafalan; // Untuk cadangan rentang halaman

        $absensi = DB::table('rp_absensi')
                ->where('id_siswa', $id_siswa)
                ->where('id_tahun', $id_tahun)
                ->where('semester', $smt) // Pastikan kolom di tabel rp_absensi memang bernama 'semester'
                ->first();

        $catatan = DB::table('rb_catatan')
            ->where('id_siswa', $id_siswa)
            ->where('id_tahun', $id_tahun)
            ->where('id_satuan_waktu', $smt) // Sesuaikan dengan nama kolom tabel rb_catatan Anda
            ->first();

        $pdf = Pdf::loadView('pages.raport_boarding.raport.r_raport', compact(
            'tampilsiswa', 'nm_siswa', 'nis', 'program_keahlian', 'kompetensi_keahlian', 
            'nm_kelas', 'semester_nama', 'semester', 'thn_pelajaran', 'prodi', 'fase', // <-- pastikan 'semester' ada di sini
            'nm_kepsek', 'nrp_kepsek', 'kepsek', 'nrp_wakel', 'nm_walikelas', 'urutan_mapel', 
            'kkm', 'p_angka', 'k_angka', 'my', 'hafalan', 'hafalan2', 'absensi', 'catatan', 
            'selisih', 'bln_awal', 'ar_d', 'ar', 'id_tahun', 'id_satuan_waktu', 'id_tingkatan_kelas', 'id_kategori_ujian'
        ));

        return $pdf->setPaper('a4', 'portrait')->stream("Raport_Boarding_" . ($tampilsiswa->nama_lengkap ?? 'Santri') . ".pdf");
    }

    /**
     * 🟢 MANAJEMEN HALAMAN LEGER NILAI (GET & POST)
     */
    public function legerNilai(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $id_jabatan_user = $user?->id_jabatan ?? 0;
        $id_sekolah = $user->id_sekolah ?? 1;
        
        // Mengambil ID tahun akademik berjalan yang aktif sebagai default
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // 1. Tangkap parameter input post filter pencarian data terlebih dahulu DI ATAS
        $nama_kelas   = $request->input('kelas');
        $smtr         = $request->input('smt');
        $thn          = $request->input('thn') ?? $id_tahun_aktif; // Gunakan default jika kosong
        $id_kat_ujian = $request->input('id_kat_ujian');

        // Ambil data dropdown filter parameter dasar
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();

        // 2. Hak Akses Saringan Kelompok Halaqah (Gunakan variabel $thn yang sudah didefinisikan)
        $halaqah = DB::table('t_kel_halaqah')
            ->select('id_siswa', 'kelompok', 'id_sekolah', 'nrp', 'jenis')
            ->where('id_tahun', $thn)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($id_jabatan_user, [21, 5]), function ($query) use ($nrp) {
                return $query->where('nrp', $nrp);
            })
            ->groupBy('nrp', 'id_siswa', 'kelompok', 'id_sekolah', 'jenis')
            ->orderBy('kelompok', 'asc')
            ->orderBy('id_siswa', 'asc')
            ->get();

        // 3. Ambil data siswa berdasarkan kelas/nrp yang dipilih dari form
        $siswa = collect([]);
        if (!empty($nama_kelas)) {
            $siswa = DB::table('t_kel_halaqah')
                ->where('nrp', $nama_kelas) // Menggunakan $nama_kelas (value '0077') sebagai filter nrp halaqah
                ->where('id_tahun', $thn)
                ->where('id_sekolah', $id_sekolah)
                ->get();
        }

        // Inisialisasi data bungkus array penampung
        $dataLeger = [];

        if ($request->isMethod('post') && !empty($nama_kelas)) {
            $dataLeger = $this->getLegerData($id_sekolah, $nama_kelas, $smtr, $thn, $id_kat_ujian);
            
            // DEBUG: Cek apakah variabel ini kosong
            if (empty($dataLeger['siswa']) || count($dataLeger['siswa']) == 0) {
                // (Opsional bisa di-comment jika sudah normal)
                // dd("Helper mengembalikan data kosong. Parameter: ", $id_sekolah, $nama_kelas, $smtr, $thn, $id_kat_ujian);
            }
        }

        return view('pages.raport_boarding.leger.leger', array_merge([
            'id_tahun'       => $id_tahun_aktif,
            'thn_akademik'   => $thn_akademik,
            'semester'       => $semester,
            'kategori_ujian' => $kategori_ujian,
            'halaqah'        => $halaqah,
            'thn'            => $thn,
            'id_kat_ujian'   => $id_kat_ujian,
            'tampilsiswa'    => $siswa,
            'nm_kelas'       => $nama_kelas,
            'nm_semester'    => $smtr,
        ], $dataLeger));
    }

    /**
     * 🟢 MANAJEMEN DOWNLOAD / EKSPOR CETAK LEGER NILAI (GET SEGMENT)
     */
    public function downloadLegerNilai($kelas, $thn, $id_kat_ujian, $semester)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        $id_sekolah = $user->id_sekolah ?? 1;

        $smtr = str_replace('-', ' ', $semester);
        $dataLeger = $this->getLegerData($id_sekolah, $kelas, $smtr, $thn, $id_kat_ujian);

        $view = view('pages.raport_boarding.leger.download_leger_nilai', array_merge([
            'thn'          => $thn,
            'id_kat_ujian' => $id_kat_ujian,
        ], $dataLeger));

        // Menjadikannya file unduhan Excel langsung
        $filename = "Leger_Nilai_Boarding_" . date('Y-m-d') . ".xls";
        
        return response($view)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * 🔒 FUNGSI PRIVATE BANTUAN INTERNAL (COMPILATION REFACTORING ENGINE)
     */
    private function getLegerData($id_sekolah, $nama_kelas, $smtr, $thn, $id_kat_ujian)
    {
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $smt = DB::table('satuan_waktu_pendidikan')
            ->where('id_sekolah', $id_sekolah)
            ->where('nama_satuan', $smtr)
            ->where('id_tahun', $thn)
            ->value('id_satuan_waktu') ?? 1;

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $thn)->value('periode');

        // Menentukan nama tabel relasi dinamis berdasarkan tingkat klaster sekolah santri
        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
            
        $siswa_table = "siswa_" . strtolower($jenjang);

        // Ambil daftar santri aktif dari kelompok halaqah
        $tampilsiswa = DB::table('t_kel_halaqah')
            ->select(
                'id_siswa', 'kelompok', 'id_sekolah', 'nrp',
                DB::raw("(SELECT nama_lengkap FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nama_lengkap"),
                DB::raw("(SELECT nis FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nis")
            )
            ->where('id_tahun', $thn)
            ->where('id_sekolah', $id_sekolah)
            ->where(function($query) use ($nama_kelas) {
                $query->where('nrp', $nama_kelas)
                      ->orWhere('kelompok', $nama_kelas);
            })
            ->get();

        // 🟢 DEBUGGER EKSTREM: Ambil sampel data mentah tabel untuk tahun ini
        if ($tampilsiswa->isEmpty()) {
            $sampel_data = DB::table('t_kel_halaqah')
                ->where('id_tahun', $thn)
                ->limit(10)
                ->get();

            dd("Tabel t_kel_halaqah kosong atau parameter tidak cocok!", [
                'parameter_yang_dikirim_form' => [
                    'id_tahun' => $thn,
                    'pilihan_kelas (nama_kelas)' => $nama_kelas,
                    'id_sekolah' => $id_sekolah
                ],
                'contoh_10_baris_data_di_tabel_t_kel_halaqah_untuk_id_tahun_ini' => $sampel_data
            ]);
        }

       
        $urutan_mapel = DB::table('rp_dtmapel')->orderBy('id_mapel', 'asc')->get();
        
        $p_angka = [];
        foreach ($tampilsiswa as $t) {
            foreach ($urutan_mapel as $u) {
                $nilai = DB::table('rp_nilai_akhir')
                    ->where('id_siswa', $t->id_siswa)
                    ->where('id_sekolah', '1')
                    ->where('id_mapel', $u->id_mapel)
                    ->where('id_tahun', $thn)
                    ->where('id_satuan_waktu', $smt)
                    ->where('id_kategori_ujian', $id_kat_ujian)
                    ->value('nilai_angka') ?? 0;
                
                $p_angka[$t->id_siswa][$u->id_mapel] = $nilai;
            }
        }

        // --- MANAJEMEN PERHITUNGAN KALENDER AKADEMIK AMALIAH YAUMIYAH (MY) ---
        $bln_awal  = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('tanggal_mulai') ?? Carbon::now()->startOfSemester()->toDateString();
        $bln_akhir = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('tanggal_selesai') ?? Carbon::now()->endOfSemester()->toDateString();

        $start   = new DateTime($bln_awal);
        $end     = new DateTime($bln_akhir);
        $diff    = $start->diff($end);
        $selisih = ($diff->y * 12) + $diff->m;

        $ar   = ["Shalat Fardu", "Shalat Sunnah Rawatib", "Tahajud", "Duha", "Dzikir", "Sedekah", "Tilawah", "Kajian MQ Pagi", "Kajian Ma'rifatullah", "Shaum Senin/Kamis", "TSP"];
        $ar_d = ["fardhu", "rawatib", "tahajud", "dhuha", "dzikir", "sedekah", "tilawah", "mq", "marifatullah", "shaum", "tsp"];

        $my_data = [];
        foreach ($tampilsiswa as $t) {
            foreach ($ar_d as $dtmy) {
                for ($tgl = 0; $tgl <= $selisih; $tgl++) {
                    $periode = date('Y-m', strtotime('+' . $tgl . ' month', strtotime($bln_awal)));
                    
                    $jml_ibadah = DB::table('rp_my')
                        ->where('id_siswa', $t->id_siswa)
                        ->where('periode', 'like', $periode . '%')
                        ->where('id_tahun', $id_tahun_aktif)
                        ->where('id_satuan_waktu', $smt)
                        ->where('id_kategori_ujian', $id_kat_ujian)
                        ->orderBy('id_my', 'desc')
                        ->value($dtmy) ?? 0;

                    $my_data[$periode][$dtmy][] = (object)['jml' => $jml_ibadah];
                }
            }
        }

        // --- PENARIKAN DATA RIWAYAT CAPAIAN HAFALAN & ABSENSI ---
        $hafalan_data = [];
        $absensi_data = [];
        $catatan_data = [];

        foreach ($tampilsiswa as $t) {
            $hafalan_data = DB::table('rp_hafalan')
                ->where('id_siswa', $t->id_siswa)
                ->where('id_tahun', $id_tahun_aktif)
                ->where('id_satuan_waktu', $smt)
                ->where('id_kategori_ujian', $id_kat_ujian)
                // 🟢 HAPUS KLAUSA groupBy DI SINI, CUKUP GUNAKAN orderBy
                ->orderBy('id_hafalan', 'desc')
                ->orderBy('juz', 'desc')
                ->get()
                ->toArray();

            $absensi_data = DB::table('rp_absensi')
                ->where('id_siswa', $t->id_siswa)
                ->where('id_tahun', $id_tahun_aktif)
                ->where('semester', $smt)
                ->where('jenis', $id_kat_ujian)
                ->orderBy('id_absensi', 'desc')
                ->get()
                ->toArray();

            $catatan_data = DB::table('rb_catatan')
                ->where('id_siswa', $t->id_siswa)
                ->where('id_tahun', $id_tahun_aktif)
                ->where('id_satuan_waktu', $smt)
                ->where('jenis', $id_kat_ujian)
                ->orderBy('id_catatan', 'desc')
                ->get()
                ->toArray();
        
        }

        return [
            'nm_kelas'      => $nama_kelas,
            'id_tahun'      => $thn,
            'nm_semester'   => $smtr,
            'smt'           => $smt,
            'thn_pelajaran' => $thn_pelajaran,
            'tampilsiswa'   => $tampilsiswa,
            'urutan_mapel'  => $urutan_mapel,
            'p_angka'       => $p_angka,
            'bln_awal'      => $bln_awal,
            'bln_akhir'     => $bln_akhir,
            'selisih'       => $selisih,
            'ar'            => $ar,
            'ar_d'          => $ar_d,
            'my'            => $my_data,
            'hafalan'       => $hafalan_data,
            'absensi'       => $absensi_data,
            'catatan'       => $catatan_data,
        ];
    }

    /**
     * 1. 🟢 HALAMAN UTAMA FORM INPUT & REKAP MY (GET & POST)
     */
    public function uploadMy(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $jabatan   = $user->id_jabatan ?? null;
        $id_tahun  = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori')->get();
        $tahun          = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();

        // Mengatasi aturan ONLY_FULL_GROUP_BY MySQL 8
        $halaqah = DB::table('t_kel_halaqah')
            ->select('nrp', 'kelompok')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $idsekolah)
            ->when(!in_array($jabatan, [21, 5]), function($query) use ($nrp) {
                return $query->where('nrp', $nrp ?? '0');
            })
            ->groupBy('nrp', 'kelompok')
            ->orderBy('kelompok', 'asc')
            ->get();

        // Mencari semester aktif berdasarkan loop data tahun berjalan
        $semester = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $id_tahun)
            ->orderBy('id_satuan_waktu', 'asc')
            ->get();

        return view('pages.raport_boarding.my.upload_my', compact('kategori_ujian', 'tahun', 'halaqah', 'semester', 'id_tahun'));
    }

    /**
     * 2. 🟢 EXPORT BLANKO FORMAT EXCEL FORMAT MUTABAAH YAUMIYAH
     */
    public function downloadFormatMy(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        $idsekolah = $user->id_sekolah ?? 1;
        
        $id_kelas = $request->input('kelas'); 
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Klaster dinamis nama tabel database anak berdasarkan sekolah
        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $idsekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
            
        $siswa_table = "siswa_" . strtolower($jenjang);

        $rombel = DB::table('t_kel_halaqah')
            ->select(
                'id_siswa', 'nrp',
                DB::raw("(SELECT nama_lengkap FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nama_lengkap"),
                DB::raw("(SELECT nis FROM {$siswa_table} WHERE id_siswa = t_kel_halaqah.id_siswa) as nis")
            )
            ->where('id_tahun', $id_tahun)
            ->where('nrp', $id_kelas)
            ->where('id_sekolah', $idsekolah)
            ->orderBy('id_siswa', 'asc')
            ->get();

        $hariini = date("Y-m-d");
        $nama_file = "Master_Pengisian_MY_" . $hariini . ".xls";

        $htmlOutput = view('pages.raport_boarding.my.download_format_my', compact('rombel'))->render();

        return response($htmlOutput, 200)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', "attachment; filename=\"{$nama_file}\"")
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * 3. 🟢 IMPORT & PARSING DATA EXCEL MUTABAAH YAUMIYAH (PhpSpreadsheet Engine)
     */
    public function saveUploadMy(Request $request)
    {
        // Validasi ekstensi file yang diupload musyrif
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv'
        ]);

        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $idsekolah = $user->id_sekolah ?? 1;
        $idtahun   = $request->input('id_ta');
        $id_kategori_ujian = $request->input('id_kategori_ujian');
        $idsatuan_waktu    = $request->input('id_satuan_waktu');
        
        // Pembuatan tanggal periode: YYYY-MM-00
        $periode = $request->input('thn') . "-" . $request->input('bln') . "-00";
        $tgl_input = Carbon::now()->toDateTimeString();

        // Ambil ID Satuan Waktu Relasional
        $id_satuan_waktu = DB::table('satuan_waktu_pendidikan')
            ->where('nama_satuan', $idsatuan_waktu)
            ->where('id_tahun', $idtahun)
            ->value('id_satuan_waktu') ?? 1;

        // Cluster jenjang sekolah
        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $idsekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        $dbse = strtolower($jenjang);

        // Format padding kode sekolah musyrif
        $kd_s = $idsekolah <= 9 ? "00" . $idsekolah : "0" . $idsekolah;

        // Penamaan file sanitasi spasi
        $file = $request->file('file');
        $pegg = explode(" ", $user->nama ?? 'Musyrif');
        $n_peg = ($pegg[0] ?? 'User') . "_" . substr($pegg[1] ?? 'Asuh', 0, 2);
        $fileName = time() . "_" . $n_peg . "_" . str_replace(' ', '_', $file->getClientOriginalName());

        // Pindahkan berkas ke folder public/assets
        $file->move(public_path('assets'), $fileName);
        $inputFileName = public_path('assets/' . $fileName);

        try {
            $inputFileType = IOFactory::identify($inputFileName);
            $objReader     = IOFactory::createReader($inputFileType);
            $objPHPExcel   = $objReader->load($inputFileName);
            
            $sheet         = $objPHPExcel->getSheet(0);
            $highestRow    = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            $batchData = [];

            // Membaca baris excel dimulai dari baris ke-2 (Baris 1 adalah Header)
            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
                
                if (empty($rowData[0][0])) continue; // Lewati jika NIS kosong

                $id_siswa = $kd_s . "" . $rowData[0][0];

                // Cari ID Kelas / Rombel Belajar Siswa Aktif
                $id_kelas = DB::table("rombongan_belajar_" . $dbse)
                    ->where('id_siswa', $id_siswa)
                    ->where('id_tahun', $idtahun)
                    ->where('status', 'on')
                    ->value('id_kelas') ?? 0;

                if (!empty($periode)) {
                    $batchData[] = [
                        'id_siswa'          => $id_siswa,
                        'id_sekolah'        => $idsekolah,
                        'periode'           => $periode,
                        'id_tahun'          => $idtahun,
                        'nrp'               => $nrp,
                        'id_satuan_waktu'   => $id_satuan_waktu,
                        'id_kelas'          => $id_kelas,
                        'id_kategori_ujian' => $id_kategori_ujian,
                        'tgl_input'         => $tgl_input,
                        'fardhu'            => $rowData[0][2] ?? 0,
                        'rawatib'           => $rowData[0][3] ?? 0,
                        'tahajud'           => $rowData[0][4] ?? 0,
                        'dhuha'             => $rowData[0][5] ?? 0,
                        'dzikir'            => $rowData[0][6] ?? 0,
                        'sedekah'           => $rowData[0][7] ?? 0,
                        'tilawah'           => $rowData[0][8] ?? 0,
                        'mq'                => $rowData[0][9] ?? 0,
                        'marifatullah'      => $rowData[0][10] ?? 0,
                        'shaum'             => $rowData[0][11] ?? 0,
                        'tsp'               => $rowData[0][12] ?? 0,
                    ];
                }
            }

            // Eksekusi penyimpanan massal (Bulk Insert) untuk performa tinggi
            if (count($batchData) > 0) {
                DB::table('rp_my')->insert($batchData);
                session()->flash('sukses', 'Data Mutabaah Yaumiyah (MY) Berhasil Diupload');
            } else {
                session()->flash('gagal', 'Dokumen kosong atau tidak sesuai kriteria!');
            }

        } catch (Exception $e) {
            session()->flash('gagal', 'Error membaca file: ' . $e->getMessage());
        } finally {
            // Hapus file sampah di public/assets setelah selesai di-parsing agar server hemat storage
            if (file_exists($inputFileName)) {
                unlink($inputFileName);
            }
        }

        return redirect()->route('raport_boarding.my.index');
    }
    
}

