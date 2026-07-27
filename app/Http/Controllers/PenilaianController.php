<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class PenilaianController extends Controller
{
    /**
     * Middleware: pastikan user sudah login
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Halaman Kelola Data Rekap Nilai (Metode GET)
     */
    public function indexDataNilai(Request $request)
    {
        // 1. Ambil parameter 'th' dari URL (default ke 1)
        $th = $request->get('th', 1);

        // 2. Ambil data master pendukung drop-down filter
        $tampilta = DB::table('tahun_akademik')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->get(); 
        $semester = DB::table('satuan_waktu_pendidikan')->get(); 

        // 3. Set placeholder awal array kosong untuk metode render awal GET
        $infotanggal = [];
        $komponen = [];
        $nssw = [];
        $tnilai = [];

        return view('pages.penilaian.nilai_akhir.data_nilai', compact(
            'th', 
            'tampilta', 
            'kategori_ujian',
            'semester', 
            'infotanggal',
            'komponen',
            'nssw',
            'tnilai'
        ));
    }

    /**
     * Halaman POST Eksekusi Pengolahan Hasil Filter Data Ledger Nilai
     */
   /**
     * Halaman POST: Memproses Saringan Parameter Ledger Nilai Akhir
     */
    public function indexDataNilaiFilter(Request $request)
    {
        // 1. Ambil data input saringan dari form Blade
        $idta_filter = $request->input('idta');
        $id_kategori_filter = $request->input('id_kategori_ujian');
        $th = $idta_filter;

        // 2. Muat kembali master drop-down agar select option tidak kosong saat page dirender ulang
        $tampilta = DB::table('tahun_akademik')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->get();

        // 3. Dapatkan ID Sekolah dan Suffix Jenjang dinamis ('sma' atau 'smp')
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang = $this->getJenjang($idSekolah);

        // 4. Pastikan string nama tabel dinamis aman dari SQL injection
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        // 5. Ambil data komponen pendukung rekap
        $komponen = DB::table('m_komponen_penilaian')->orderBy('nama_komponen')->get();
        
        // 6. Tarik meta info jadwal mengajar berdasarkan tahun ajaran terpilih
        $infotanggal = DB::table('jadwal_mapel')
            ->where('id_tahun', $idta_filter)
            ->limit(1)
            ->get();
        
        // 🟢 PERBAIKAN MUTLAK: Mengganti tabel 'siswa' kosongan dengan tabel dinamis sesuai phpMyAdmin (siswa_sma / siswa_smp)
        $nssw = DB::table("siswa_{$clean_jenjang}")
            ->limit(10)
            ->get(); 

        $tnilai = []; // Placeholder matriks nilai awal

        // 7. Kembalikan ke view dengan data yang sudah steril dari tabel 'siswa' manual
        return view('pages.penilaian.nilai_akhir.data_nilai', compact(
            'th', 'tampilta', 'kategori_ujian', 'semester', 
            'infotanggal', 'komponen', 'nssw', 'tnilai',
            'idta_filter', 'id_kategori_filter'
        ));
    }

    /**
     * Halaman Input Manual Nilai Akhir KKM Guru
     */
    public function indexInputNilai()
    {
        $komponen = DB::table('m_komponen_penilaian')->get();
        $tampilta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get(); 
        $tkelas = DB::table('kelas')->get();
        $th = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $th)->get();

        return view('pages.penilaian.nilai_akhir.input_nilai', compact('komponen', 'tampilta', 'tkelas', 'th', 'semester'));
    }

    /**
     * Halaman Format & Upload Excel Bulk
     */
    public function indexFormatExcel()
    {
        $kelas = DB::table('kelas')->get();
        $tahun = DB::table('tahun_akademik')->get(); 
        $kategori_ujian = DB::table('m_kategori_ujian')->get();

        return view('pages.penilaian.nilai_akhir.format_nilai', compact('kelas', 'tahun', 'kategori_ujian'));
    }

    /**
     * AJAX Handler: Cek Jadwal Mengajar per Kelas terpilih di Blade
     */
    public function cekjadwal(Request $request)
    {
        $idkelas = $request->input('idkelas');
        $ar = session('nrp');
        $th = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil data jadwal mapel unik menggunakan distinct() kebal MySQL Strict Mode 1055
        $jadwalData = DB::table('jadwal_mapel')
            ->join('kelas', 'jadwal_mapel.id_kelas', '=', 'kelas.id_kelas')
            ->select('jadwal_mapel.*', 'kelas.nama_kelas')
            ->where('jadwal_mapel.id_kelas', $idkelas)
            ->where('jadwal_mapel.nrp', $ar)
            ->where('jadwal_mapel.id_tahun', $th)
            ->distinct()
            ->get();

        // Mengembalikan partial view opsi baris data jadwal untuk disuntikkan ke halaman utama
        return view('pages.penilaian.partials.jadwal_options', compact('jadwalData'));
    }

    /**
     * PROSES INPUT NILAI ULANGAN HARIAN
     */
    public function inputNilaiUlanganHarian(Request $request)
    {
        // Mengamankan pengambilan NRP & Sekolah dari Session Laravel murni, fallback ke 1/null jika kosong
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        
        $jenjang = $this->getJenjang($idSekolah);
        $data = $this->getBaseData($idSekolah);

        // Semester berdasarkan Tahun Akademik berjalan
        $ta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $data['semester'] = $ta ? $this->getSemesterAktif($idSekolah, $ta->id_tahun) : collect();

        // Filter kategori: Singkirkan entri UTS (11) dan UAS (12)
        $data['ujian'] = DB::table('m_kategori_ujian')
            ->whereNotIn('id_kategori_ujian', [11, 12])
            ->get();

        // Ambil data kiriman parameter Request input form
        $idJadwal = $request->input('jadwal');
        $ujian = $request->input('ujian');
        $idta = $request->input('idta');
        $idkelas = $request->input('idkelas');
        $periode = $request->input('periode');
        $guru = $this->getGuruMapelFromJadwal($idJadwal);

        // Memuat seluruh metadata ringkasan kueri parameter
        $data['dtujian']    = DB::table('m_kategori_ujian')->where('id_kategori_ujian', $ujian)->get();
        $data['dtakademik'] = DB::table('tahun_akademik')->where('id_tahun', $idta)->get();
        $data['dtkelas']    = DB::table('kelas')->where('id_kelas', $idkelas)->get();
        $data['dtguru']     = DB::table('pegawai')->where('nrp', $guru['nrp'])->get();
        $data['dtmapel']    = DB::table('mata_pelajaran')->where('id_mapel', $guru['id_mapel'])->get();
        $data['dtperiode']  = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $periode)->get();

        // 🟢 KEAMANAN: Memastikan string nama tabel dinamis rombel aman dari SQL Injection (Whitelist Wholesome)
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $data['siswa'] = DB::table("rombongan_belajar_{$clean_jenjang}")
            ->where('id_sekolah', $idSekolah)
            ->get();

        return view('pages.penilaian.input_nilai_ulangan', $data);
    }

    /**
     * =========================================================
     * INTERNAL PRIVATE HELPERS (MURNI QUERY BUILDER)
     * =========================================================
     */
    
    private function getJenjang(int $idSekolah): string
    {
        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('sekolah.id_sekolah', $idSekolah)
            ->first();

        return strtolower($jpen->nama_jenjang ?? 'sma');
    }

    private function getBaseData(int $idSekolah): array
    {
        $jenjang = $this->getJenjang($idSekolah);

        return [
            'sekolah'   => DB::table('sekolah')->where('kategori', 'sekolah')->get(),
            'jpen'      => DB::table('sekolah')
                ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
                ->where('sekolah.id_sekolah', $idSekolah)
                ->get(),
            'tampilta'  => DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get(),
            'ujian'     => DB::table('m_kategori_ujian')->get(),
            'mapel'     => DB::table('mata_pelajaran')
                ->where('id_sekolah', $idSekolah)
                ->orderBy('nama_mapel')
                ->get(),
            'komponen'  => DB::table('m_komponen_penilaian')->get(),
            'jenjang'   => $jenjang,
        ];
    }

    private function getSemesterAktif(int $idSekolah, int $idTahun): \Illuminate\Support\Collection
    {
        return DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_tahun', $idTahun)
            ->where('id_sekolah', $idSekolah)
            ->get();
    }

    private function getGuruMapelFromJadwal(?int $idJadwal): array
    {
        if (!$idJadwal) return ['nrp' => null, 'id_mapel' => null];

        $jadwal = DB::table('jadwal_mapel')->where('id_jadwal_mapel', $idJadwal)->first();

        return [
            'nrp'      => $jadwal->nrp    ?? null,
            'id_mapel' => $jadwal->id_mapel ?? null,
        ];
    }

// =========================================================
    // AJAX: Pilih Kelas Berdasarkan Tahun Akademik (Dependen Dropdown)
    // =========================================================
    public function pilihankelas(Request $request)
    {
        $idta = $request->input('idta');
        $nrp  = session('nrp') ?? (auth()->user()->nrp ?? null);

        // Menggunakan distinct() untuk mengamankan data kelas unik kebal MySQL Strict 1055
        $tkelas = DB::table('kelas')
            ->join('jadwal_mapel', 'kelas.id_kelas', '=', 'jadwal_mapel.id_kelas')
            ->select('kelas.*')
            ->where('kelas.id_tahun', $idta)
            ->where('jadwal_mapel.nrp', $nrp)
            ->distinct()
            ->orderBy('kelas.id_tingkatan_kelas')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('pages.penilaian.partials.pilihkelas_options', compact('tkelas'));
    }

    // =========================================================
    // AJAX: Pilih Paket Informasi Jadwal Berdasarkan Kelas Terpilih
    // =========================================================
    public function pilihanjadwal(Request $request)
    {
        $idkelas   = $request->input('idkelas');
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);

        $kelasRow  = DB::table('kelas')->where('id_kelas', $idkelas)->first();
        $idTahun   = $kelasRow->id_tahun   ?? null;
        $idSekolah = $kelasRow->id_sekolah ?? null;

        // Fetch sub-query menggunakan closure whereIn standar Laravel
        $guru = DB::table('pegawai')
            ->where('nrp', $nrp)
            ->whereIn('nrp', function ($q) use ($idkelas) {
                $q->select('nrp')->from('jadwal_mapel')->where('id_kelas', $idkelas);
            })->get();

        $jadwal = DB::table('jadwal_mapel')
            ->where('id_kelas', $idkelas)
            ->whereIn('nrp', function ($q) use ($idkelas) {
                $q->select('nrp')->from('jadwal_mapel')->where('id_kelas', $idkelas);
            })->get();

        $mapel = DB::table('mata_pelajaran')
            ->whereIn('id_mapel', function ($q) use ($idkelas) {
                $q->select('id_mapel')->from('jadwal_mapel')->where('id_kelas', $idkelas);
            })->get();

        $semester = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_tahun', $idTahun)
            ->where('id_sekolah', $idSekolah)
            ->get();

        return view('pages.penilaian.partials.pilihjadwal_options', compact('guru', 'jadwal', 'mapel', 'semester'));
    }

    // =========================================================
    // PROSES SIMPAN NILAI ULANGAN HARIAN MASSAL
    // =========================================================
    public function simpanNilaiUlangan(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $tglInput  = Carbon::today()->toDateString();
        $period    = $request->input('periode');
        [$periode] = explode('-', $period);

        $jadwal = DB::table('jadwal_mapel')
            ->where('id_jadwal_mapel', $request->input('jadwal'))
            ->first();

        $mapel = $jadwal->id_mapel ?? null;
        $thn   = $jadwal->id_tahun ?? null;

        $kelas          = $request->input('idkelas');
        $kategoriUjian  = $request->input('ujian');
        $temaUjian      = $request->input('tema');
        $komponenUjian  = $request->input('komponen');
        $totalsiswa     = (int) $request->input('totalsiswa', 0);
        
        $tglUjian = $request->input('tanggal')
            ? Carbon::createFromFormat('d/m/Y', $request->input('tanggal'))->toDateString()
            : null;

        $berhasil = false;

        // Eksekusi Bulk Transaction menggunakan proteksi Whitelist string nama tabel dinamis
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa = $request->input("id_siswa{$a}");
            $nilai   = $request->input("nilai{$a}");

            $cek = DB::table("tb_nilai_ujian_{$clean_jenjang}")
                ->where('id_mapel', $mapel)
                ->where('id_kategori_ujian', $kategoriUjian)
                ->where('id_komponen_penilaian', $komponenUjian)
                ->where('id_kelas', $kelas)
                ->where('id_siswa', $idSiswa)
                ->count();

            if ($cek === 0) {
                DB::table("tb_nilai_ujian_{$clean_jenjang}")->insert([
                    'id_siswa'              => $idSiswa,
                    'id_sekolah'            => $idSekolah,
                    'id_mapel'              => $mapel,
                    'id_tahun'              => $thn,
                    'nrp'                   => $nrp,
                    'id_satuan_waktu'       => $periode,
                    'id_kelas'              => $kelas,
                    'id_kategori_ujian'     => $kategoriUjian,
                    'id_komponen_penilaian' => $komponenUjian,
                    'tema_ujian'            => $temaUjian,
                    'tgl_input'             => $tglInput,
                    'nilai_angka'           => $nilai,
                    'nilai_huruf'           => '',
                ]);
                $berhasil = true;
            }
        }

        $msg = $berhasil ? 'Data Berhasil Disimpan' : 'Data Gagal Disimpan atau Sudah Ada!';
        return redirect()->route('penilaian.nilai_akhir.input_nilai')
            ->with($berhasil ? 'sukses' : 'gagal', $msg);
    }

    // =========================================================
    // SIMPAN EDIT / MODIFIKASI NILAI ULANGAN HARIAN
    // =========================================================
    public function simpanEditNilaiUlanganHarian(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $mapel           = $request->input('id_mapel');
        $idKelas         = $request->input('id_kelas');
        $idSatuanWaktu   = $request->input('id_satuan_waktu');
        $idKategoriUjian = $request->input('ujian');
        $totalsiswa      = (int) $request->input('totalsiswa', 0);

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa = $request->input("id_siswa{$a}");
            $nilai   = $request->input("nilai{$idSiswa}");

            if ($nilai !== null && $nilai !== '') {
                DB::table("tb_nilai_ujian_{$clean_jenjang}")
                    ->where('id_siswa', $idSiswa)
                    ->where('id_sekolah', $idSekolah)
                    ->where('id_mapel', $mapel)
                    ->where('nrp', $nrp)
                    ->where('id_satuan_waktu', $idSatuanWaktu)
                    ->where('id_kelas', $idKelas)
                    ->where('id_kategori_ujian', $idKategoriUjian)
                    ->update(['nilai_angka' => $nilai]);
            }
        }

        return redirect()->route('penilaian.nilai_akhir.data_nilai')->with('sukses', 'Data Berhasil Diupdate');
    }

    // =========================================================
    // SIMPAN NILAI REMEDIAL (SISTEM CEK AMBANG BATAS KKM)
    // =========================================================
    public function simpanNilaiRemedialUlanganHarian(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $tglInput            = Carbon::today()->toDateString();
        $kelas               = $request->input('idkelas');
        $mapel               = $request->input('id_mapel');
        $kategoriUjian       = $request->input('ujian');
        $periode             = $request->input('periode');
        $temaUjian           = $request->input('tema_ujian');
        $idKomponenPenilaian = $request->input('id_komponen_penilaian');
        $tglRemedial         = $request->input('tgl_remedial');
        $kkm                 = (float) $request->input('kkm', 0);
        $totalsiswa          = (int) $request->input('totalsiswa', 0);

        $thn = DB::table('satuan_waktu_pendidikan')
            ->where('id_satuan_waktu', $periode)
            ->value('id_tahun');

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $berhasil = false;

        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa = $request->input("id_siswa{$a}");
            $nilai   = (float) $request->input("nilai{$idSiswa}", 0);

            // 1. Catat ke log riwayat tabel remedial
            DB::table("tb_nilai_remedial_ujian_{$clean_jenjang}")->insert([
                'id_siswa'                => $idSiswa,
                'id_sekolah'              => $idSekolah,
                'id_mapel'                => $mapel,
                'id_tahun'                => $thn,
                'nrp'                     => $nrp,
                'id_satuan_waktu'         => $periode,
                'id_kelas'                => $kelas,
                'id_kategori_ujian'       => $kategoriUjian,
                'id_komponen_penilaian'   => $idKomponenPenilaian,
                'tema_ujian'              => $temaUjian,
                'tgl_remedial_ujian'      => $tglRemedial,
                'tgl_input_remedial'      => $tglInput,
                'nilai_angka_remedial'    => $nilai,
                'nilai_huruf_remedial'    => '',
            ]);

            // 2. Update nilai di tabel utama (Aturan: Nilai remedial tdk boleh melebihi batas KKM)
            $nilaiUpdate = $nilai >= $kkm ? $kkm : $nilai;

            DB::table("tb_nilai_ujian_{$clean_jenjang}")
                ->where('id_siswa', $idSiswa)
                ->where('id_sekolah', $idSekolah)
                ->where('id_mapel', $mapel)
                ->where('id_tahun', $thn)
                ->where('nrp', $nrp)
                ->where('id_satuan_waktu', $periode)
                ->where('id_kelas', $kelas)
                ->where('id_kategori_ujian', $kategoriUjian)
                ->where('id_komponen_penilaian', $idKomponenPenilaian)
                ->where('tema_ujian', $temaUjian)
                ->update(['nilai_angka' => $nilaiUpdate]);

            $berhasil = true;
        }

        $msg = $berhasil ? 'Data Remedial Berhasil Disimpan' : 'Gagal Menyimpan Data!';
        return redirect()->route('penilaian.nilai_akhir.data_nilai')->with($berhasil ? 'sukses' : 'gagal', $msg);
    }

    // =========================================================
    // DISPLAY LEDGER DATA NILAI AKHIR (BEBAS ERROR 1055)
    // =========================================================
    public function dataNilaiAkhir(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);
        $data      = $this->getBaseData($idSekolah);

        $data['ujian'] = DB::table('m_kategori_ujian')
            ->where('status_aktif', 'Aktif')
            ->where('keterangan_kategori', 'not like', '%Ulangan%')
            ->orderBy('nama_kategori')
            ->get();

        $idmapel = $request->input('idmapel', '');
        [$idMapel, $idKls] = array_pad(explode('-', $idmapel), 2, null);
        
        $periodeRaw = $request->input('periode', '');
        [$periode]  = array_pad(explode('-', $periodeRaw), 1, null);
        $idKategoriUjian = $request->input('id_kategori_ujian');

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $namaSiswa = DB::table("tb_nilai_akhir_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "tb_nilai_akhir_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->where('id_mapel', $idMapel)
            ->where('id_satuan_waktu', $periode)
            ->where("tb_nilai_akhir_{$clean_jenjang}.id_kelas", $idKls)
            ->where("tb_nilai_akhir_{$clean_jenjang}.id_kategori_ujian", $idKategoriUjian)
            ->get();

        // Menyusun matriks nilai asosiatif siswa kustom
        $tnilai = [];
        foreach ($namaSiswa as $ssw) {
            $idKomponen = $ssw->id_komponen_penilaian;
            $idSiswa     = $ssw->id_siswa;
            $nilai = ($idKomponen == 3) 
                ? $ssw->nilai_huruf 
                : number_format($ssw->nilai_angka) . ' (' . $ssw->nilai_huruf . ')';
            $tnilai[$idSiswa][$idKomponen] = $nilai;
        }

        $data['namasiswa'] = $namaSiswa;
        $data['tnilai']    = $tnilai;
        $data['komponen']  = DB::table('m_komponen_penilaian')->orderBy('nama_komponen')->get();
        
        // 🟢 SOLUSI 1055: Mengganti groupBy sql mentah dengan distinct() untuk mengambil record unik siswa
        $data['nssw'] = DB::table("tb_nilai_akhir_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "tb_nilai_akhir_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->select("siswa_{$clean_jenjang}.*", "tb_nilai_akhir_{$clean_jenjang}.keterangan")
            ->where('id_mapel', $idMapel)
            ->where('id_satuan_waktu', $periode)
            ->where("tb_nilai_akhir_{$clean_jenjang}.id_kelas", $idKls)
            ->distinct()
            ->get();

        $infoTanggal = DB::table("tb_nilai_akhir_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "tb_nilai_akhir_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->where('id_mapel', $idMapel)
            ->where('id_satuan_waktu', $periode)
            ->where("tb_nilai_akhir_{$clean_jenjang}.id_kelas", $idKls)
            ->orderByDesc("tb_nilai_akhir_{$clean_jenjang}.id_nilai_akhir")
            ->first();

        $data['infotanggal'] = $infoTanggal ? collect([$infoTanggal]) : collect();
        $data['jml_kd'] = 0;

        if ($infoTanggal) {
            $jmKd = DB::table('r_jml_kd')
                ->where('id_tahun', $infoTanggal->id_tahun)
                ->where('id_satuan_waktu', $infoTanggal->id_satuan_waktu)
                ->where('id_komponen_penilaian', $infoTanggal->id_komponen_penilaian)
                ->where('id_mapel', $infoTanggal->id_mapel)
                ->where('id_kelas', $infoTanggal->id_kelas)
                ->first();
            $data['jml_kd'] = $jmKd->jml_kd ?? 0;
        }

        return view('pages.penilaian.nilai_akhir.data_nilai', $data);
    }
// =========================================================
    // PROSES SIMPAN MODIFIKASI / EDIT NILAI AKHIR SISWA
    // =========================================================
    public function simpanEditNilaiAkhir(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $mapel               = $request->input('id_mapel');
        $idKelas             = $request->input('id_kelas');
        $idta                = $request->input('id_tahun');
        $idSatuanWaktu       = $request->input('id_satuan_waktu');
        $idKomponenPenilaian = $request->input('id_komponen_penilaian');
        $idKategoriUjian     = $request->input('id_kategori_ujian');
        $jmlKd               = $request->input('jml_kd');
        $totalsiswa          = (int) $request->input('totalsiswa', 0);

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        // Update Ledger Nilai Massal per Siswa
        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa = $request->input("id_siswa{$a}");
            $nilai   = $request->input("nilai{$idSiswa}");

            DB::table("tb_nilai_akhir_{$clean_jenjang}")
                ->where('id_siswa', $idSiswa)
                ->where('id_sekolah', $idSekolah)
                ->where('id_mapel', $mapel)
                ->where('id_satuan_waktu', $idSatuanWaktu)
                ->where('id_kelas', $idKelas)
                ->where('id_kategori_ujian', $idKategoriUjian)
                ->where('id_komponen_penilaian', $idKomponenPenilaian)
                ->update(['nilai_angka' => $nilai]);
        }

        // Sinkronisasi pembaruan rekap kuota Kompetensi Dasar (r_jml_kd)
        DB::table('r_jml_kd')
            ->where('id_tahun', $idta)
            ->where('id_sekolah', $idSekolah)
            ->where('id_mapel', $mapel)
            ->where('id_satuan_waktu', $idSatuanWaktu)
            ->where('id_kelas', $idKelas)
            ->where('id_kategori_ujian', $idKategoriUjian)
            ->where('id_komponen_penilaian', $idKomponenPenilaian)
            ->update(['petugas' => $nrp, 'jml_kd' => $jmlKd]);

        return redirect()->route('penilaian.nilai_akhir.data_nilai')
            ->with('sukses', 'Data Berhasil Disimpan');
    }

    // =========================================================
    // FORM DISPLAY: Tampilan Awal Lembar Input Nilai Akhir KKM
    // =========================================================
    public function inputNilaiAkhir(Request $request)
    {
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $data      = $this->getBaseData($idSekolah);

        $idta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun');
        
        $data['tkelas'] = DB::table('kelas')
            ->where('id_sekolah', $idSekolah)
            ->where('id_tahun', $idta)
            ->get();
            
        $data['semester'] = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_tahun', $idta)
            ->get();
            
        $data['ujian'] = DB::table('m_kategori_ujian')->get();

        return view('pages.penilaian.nilai_akhir.input_nilai', $data);
    }

    // =========================================================
    // PROSES SIMPAN BARU DATA LEDGER NILAI AKHIR MASSAL
    // =========================================================
    public function simpanNilaiAkhir(Request $request)
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $tglInput      = Carbon::today()->toDateString();
        $period        = $request->input('periode');
        [$periode]     = explode('-', $period);
        $jadwalId      = $request->input('jadwal');
        
        $jadwal = DB::table('jadwal_mapel')->where('id_jadwal_mapel', $jadwalId)->first();
        $mapel  = $jadwal->id_mapel ?? null;
        $thn    = $jadwal->id_tahun ?? null;

        $kelas         = $request->input('idkelas');
        $komponenUjian = $request->input('komponen');
        $totalsiswa    = (int) $request->input('totalsiswa', 0);

        $berhasil = false;
        
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa = $request->input("id_siswa{$a}");
            $nilai   = $request->input("nilai{$a}");

            $cek = DB::table("tb_nilai_akhir_{$clean_jenjang}")
                ->where('id_mapel', $mapel)
                ->where('id_komponen_penilaian', $komponenUjian)
                ->where('id_kelas', $kelas)
                ->where('id_siswa', $idSiswa)
                ->where('id_satuan_waktu', $period)
                ->count();

            if ($cek === 0) {
                DB::table("tb_nilai_akhir_{$clean_jenjang}")->insert([
                    'id_siswa'              => $idSiswa,
                    'id_sekolah'            => $idSekolah,
                    'id_mapel'              => $mapel,
                    'id_tahun'              => $thn,
                    'nrp'                   => $nrp,
                    'id_satuan_waktu'       => $periode,
                    'id_kelas'              => $kelas,
                    'id_komponen_penilaian' => $komponenUjian,
                    'tgl_input'             => $tglInput,
                    'nilai_angka'           => $nilai,
                    'nilai_huruf'           => '',
                ]);
                $berhasil = true;
            }
        }

        $msg = $berhasil ? 'Data Berhasil Disimpan' : 'Data Gagal Disimpan atau Record Sudah Ada!';
        return redirect()->route('penilaian.nilai_akhir.input_nilai')->with($berhasil ? 'sukses' : 'gagal', $msg);
    }

    // =========================================================
    // REKAP TABEL LEDGER: Data Riwayat Nilai Tugas Siswa
    // =========================================================
    public function dataNilaiTugas(Request $request)
    {
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);
        $data      = $this->getBaseData($idSekolah);

        $tugas   = $request->input('tugas');
        
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $tugasRow = DB::table("tb_nilai_tugas_{$clean_jenjang}")->where('id_nilai_tugas', $tugas)->first();
        
        $idKls   = $tugasRow->id_kelas        ?? null;
        $idMapel = $tugasRow->id_mapel        ?? null;
        $periode = $tugasRow->id_satuan_waktu ?? null;
        $tugaske = $tugasRow->tugas_ke        ?? null;

        $data['tgs']       = DB::table("tb_nilai_tugas_{$clean_jenjang}")->where('id_nilai_tugas', $tugas)->get();
        $data['namasiswa'] = DB::table("rombongan_belajar_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "rombongan_belajar_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->where("rombongan_belajar_{$clean_jenjang}.id_kelas", $idKls)
            ->select("siswa_{$clean_jenjang}.*", "rombongan_belajar_{$clean_jenjang}.id_kelas")
            ->get();

        // Pemetaan matriks asosiatif ledger nilai tugas siswa
        $tnilai = [];
        foreach ($data['namasiswa'] as $ssw) {
            $nilaiSiswa = DB::table("tb_nilai_tugas_{$clean_jenjang}")
                ->where('id_mapel', $idMapel)
                ->where('tugas_ke', $tugaske)
                ->where('id_satuan_waktu', $periode)
                ->where("id_kelas", $idKls)
                ->where("id_siswa", $ssw->id_siswa)
                ->first();
                
            if ($nilaiSiswa) {
                $tnilai[$ssw->id_siswa][$nilaiSiswa->tugas_ke] = $nilaiSiswa->nilai_tugas;
            }
        }
        $data['tnilai'] = $tnilai;

        return view('pages.penilaian.nilai_akhir.data_nilai_tugas', $data);
    }

    // =========================================================
    // PROSES SIMPAN ENTRI NILAI TUGAS MASSAL HUKUM DISTINCT
    // =========================================================
    public function simpanNilaiTugas(Request $request)
    {
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $tglInput  = Carbon::today()->toDateString();
        $period    = $request->input('periode');
        [$periode] = explode('-', $period);
        $jadwalId  = $request->input('jadwal');
        
        $jadwal        = DB::table('jadwal_mapel')->where('id_jadwal_mapel', $jadwalId)->first();
        $mapel         = $jadwal->id_mapel        ?? null;
        $idSatuanWaktu = $jadwal->id_satuan_waktu ?? null;

        $idKelas    = $request->input('idkelas');
        $idta       = $request->input('idta');
        $jenistugas = $request->input('jenis_tugas');
        $tugaske    = $request->input('tugas_ke');
        $tematugas  = $request->input('nama_tugas');
        $tglTugas   = $request->input('tgl_tugas');
        $komponen   = $request->input('komponen');
        $totalsiswa = (int) $request->input('totalsiswa', 0);

        $berhasil = false;
        
        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        for ($a = 1; $a <= $totalsiswa; $a++) {
            $idSiswa    = $request->input("id_siswa{$a}");
            $nilaiTugas = $request->input("nilai{$a}");

            if ($nilaiTugas === null || $nilaiTugas === '') continue;

            $cek = DB::table("tb_nilai_tugas_{$clean_jenjang}")
                ->where('id_mapel', $mapel)
                ->where('id_komponen_penilaian', $komponen)
                ->where('id_kelas', $idKelas)
                ->where('id_siswa', $idSiswa)
                ->where('tema_tugas', $tematugas)
                ->count();

            if ($cek === 0) {
                DB::table("tb_nilai_tugas_{$clean_jenjang}")->insert([
                    'id_siswa'              => $idSiswa,
                    'id_mapel'              => $mapel,
                    'id_tahun'              => $idta,
                    'id_komponen_penilaian' => $komponen,
                    'id_satuan_waktu'       => $idSatuanWaktu,
                    'id_kelas'              => $idKelas,
                    'jenis_tugas'           => $jenistugas,
                    'tugas_ke'              => $tugaske,
                    'nama_kelompok'         => null,
                    'tema_tugas'            => $tematugas,
                    'nilai_tugas'           => $nilaiTugas,
                    'tgl_tugas'             => $tglTugas,
                    'tgl_input'             => $tglInput,
                ]);
                $berhasil = true;
            }
        }

        $msg = $berhasil ? 'Data Berhasil Disimpan' : 'Gagal Menyimpan Data!';
        return redirect()->route('penilaian.nilai_akhir.data_nilai')->with($berhasil ? 'sukses' : 'gagal', $msg);
    }

    // =========================================================
    // DISPLAY LEDGER DATA: Rekapitulasi Nilai Akhir UAS Siswa
    // =========================================================
    public function dataNilaiUas(Request $request)
    {
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);
        $data      = $this->getBaseData($idSekolah);

        $idmapel = $request->input('idmapel', '');
        [$idMapel, $idKls] = array_pad(explode('-', $idmapel), 2, null);
        
        $periodeRaw = $request->input('periode', '');
        [$periode]  = array_pad(explode('-', $periodeRaw), 1, null);

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $namaSiswa = DB::table("tb_nilai_ujian_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "tb_nilai_ujian_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->where('id_mapel', $idMapel)
            ->where('id_satuan_waktu', $periode)
            ->where("tb_nilai_ujian_{$clean_jenjang}.id_kelas", $idKls)
            ->where("tb_nilai_ujian_{$clean_jenjang}.id_kategori_ujian", 12) // Kategori Tetap: UAS = 12
            ->get();

        $tnilai = [];
        foreach ($namaSiswa as $ssw) {
            $tnilai[$ssw->id_siswa][$ssw->id_komponen_penilaian] = $ssw->nilai_angka;
        }

        $data['namasiswa'] = $namaSiswa;
        $data['tnilai']    = $tnilai;
        $data['komponen']  = DB::table('m_komponen_penilaian')->orderBy('nama_komponen')->get();

        return view('pages.penilaian.nilai_akhir.data_nilai_uas', $data);
    }

    // =========================================================
    // DISPLAY LEDGER DATA: Rekapitulasi Nilai Akhir UTS Siswa
    // =========================================================
    public function dataNilaiUts(Request $request)
    {
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);
        $data      = $this->getBaseData($idSekolah);

        $idmapel = $request->input('idmapel', '');
        [$idMapel, $idKls] = array_pad(explode('-', $idmapel), 2, null);
        
        $periodeRaw = $request->input('periode', '');
        [$periode]  = array_pad(explode('-', $periodeRaw), 1, null);

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        $namaSiswa = DB::table("tb_nilai_ujian_{$clean_jenjang}")
            ->join("siswa_{$clean_jenjang}", "tb_nilai_ujian_{$clean_jenjang}.id_siswa", '=', "siswa_{$clean_jenjang}.id_siswa")
            ->where('id_mapel', $idMapel)
            ->where('id_satuan_waktu', $periode)
            ->where("tb_nilai_ujian_{$clean_jenjang}.id_kelas", $idKls)
            ->where("tb_nilai_ujian_{$clean_jenjang}.id_kategori_ujian", 11) // Kategori Tetap: UTS = 11
            ->get();

        $tnilai = [];
        foreach ($namaSiswa as $ssw) {
            $tnilai[$ssw->id_siswa][$ssw->id_komponen_penilaian] = $ssw->nilai_angka;
        }

        $data['namasiswa'] = $namaSiswa;
        $data['tnilai']    = $tnilai;
        $data['komponen']  = DB::table('m_komponen_penilaian')->orderBy('nama_komponen')->get();

        return view('pages.penilaian.nilai_akhir.data_nilai_uts', $data);
    }

    // =========================================================
    // MANAGEMENT FORM: Pengaturan Global Batas Nilai KKM Guru
    // =========================================================
    public function inputNilaiKkm()
    {
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);

        $tahun    = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
        $semester = collect();
        $jadwal   = collect();

        foreach ($tahun as $th) {
            $smtrList = DB::table('satuan_waktu_pendidikan')
                ->where('status', 'on')
                ->where('id_sekolah', $idSekolah)
                ->where('id_tahun', $th->id_tahun)
                ->orderBy('id_satuan_waktu')
                ->get();

            $semester = $semester->merge($smtrList);

            foreach ($smtrList as $smtr) {
                // 🟢 SOLUSI 1055: Mengganti groupBy sql mentah dengan distinct() untuk mengambil entri KKM unik kelas mengajar
                $jdwlList = DB::table('jadwal_mapel')
                    ->join('kelas', 'jadwal_mapel.id_kelas', '=', 'kelas.id_kelas')
                    ->select('kelas.nama_kelas', 'kelas.id_tingkatan_kelas', 'jadwal_mapel.*')
                    ->where('id_satuan_waktu', $smtr->id_satuan_waktu)
                    ->where('jadwal_mapel.nrp', $nrp)
                    ->where('jadwal_mapel.id_tahun', $th->id_tahun)
                    ->distinct()
                    ->orderBy('kelas.id_tingkatan_kelas')
                    ->get();

                $jadwal = $jadwal->merge($jdwlList);
            }
        }

        return view('pages.penilaian.input_nilai_kkm', compact('tahun', 'semester', 'jadwal'));
    }

    // =========================================================
    // SIMPAN FORMULA: Aksi Pembaruan KKM Baru Mengajar
    // =========================================================
    public function simpanNilaiKkm(Request $request)
    {
        $idJadwal = $request->input('id_jadwal');
        $kkm      = $request->input('kkm');

        DB::table('jadwal_mapel')
            ->where('id_jadwal_mapel', $idJadwal)
            ->update(['kkm' => $kkm]);

        return redirect()->route('penilaian.input-nilai-kkm')->with('sukses', 'Data KKM Berhasil Diperbarui');
    }

    // =========================================================
    // DYNAMIC AJAX NESTED NEST: Penyaring Sub-Periode Lembar Ledger
    // =========================================================
    public function lhtPilihperiode(Request $request)
    {
        $idta      = $request->input('idta');
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);

        
        $periode = DB::table('satuan_waktu_pendidikan')
            ->where('status', 'on')
            ->where('id_tahun', $idta) 
            ->where('id_sekolah', $idSekolah)
            ->get();

        return view('pages.penilaian.nilai_akhir.ajax.lht_pilihperiode_options', compact('periode'));
    }

    // =========================================================
    // DYNAMIC AJAX NESTED NEST: Penyaring Sub-Kelas Berdasarkan TA
    // =========================================================
   /**
     * DYNAMIC AJAX: Memuat Dropdown Daftar Kelas Berdasarkan Periode Terpilih
     */
    public function lhtPilihkelas(Request $request)
    {
        $period = $request->get('periode');
        
        if (!$period) {
            return '<option value=""></option>';
        }

        // Pecah gabungan id_satuan_waktu dan id_tahun (Contoh: "1-14")
        $p = explode('-', $period);
        $id_satuan_waktu = $p[0];
        $id_tahun        = $p[1] ?? null;

        // Ambil data kelas mengajar secara aman
        $tkelas = \DB::table('jadwal_mapel')
            ->join('kelas', 'jadwal_mapel.id_kelas', '=', 'kelas.id_kelas')
            ->where('jadwal_mapel.id_tahun', $id_tahun)
            ->select('kelas.id_kelas', 'kelas.nama_kelas', 'jadwal_mapel.id_tahun')
            ->distinct()
            ->orderBy('kelas.nama_kelas', 'asc')
            ->get();

        // 🟢 ANTISIPASI: Cek apakah file blade options ada
        if (view()->exists('pages.penilaian.nilai_akhir.ajax.lht_pilihkelas_options')) {
            return view('pages.penilaian.nilai_akhir.ajax.lht_pilihkelas_options', compact('tkelas'));
        }

        // 🟢 FALLBACK: Jika file blade tidak ketemu / salah folder, kita langsung inject HTML-nya di sini agar tidak memicu Error 500!
        $html = '<div>';
        $html .= '<label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>';
        $html .= '<select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="idkelas" id="idkelas" required>';
        $html .= '<option value=""></option>';
        foreach ($tkelas as $k) {
            $html .= '<option value="' . $k->id_kelas . '-' . $k->id_tahun . '">' . $k->nama_kelas . '</option>';
        }
        $html .= '</select></div>';

        return $html;
    }

    // =========================================================
    // DYNAMIC AJAX NESTED NEST: Penyaring Sub-Jadwal / Mapel Berjalan
    // =========================================================
    public function lhtPilihjadwal(Request $request)
    {
        $idkelas = $request->input('idkelas');
        $nrp     = session('nrp') ?? (auth()->user()->nrp ?? null);
        [$idKls, $periode] = array_pad(explode('-', $idkelas), 2, null);

        // 🟢 SOLUSI 1055: Filter mapel unik via distinct()
        $tmapel = DB::table('kelas')
            ->join('jadwal_mapel', 'kelas.id_kelas', '=', 'jadwal_mapel.id_kelas')
            ->select('kelas.*', 'jadwal_mapel.id_mapel')
            ->where('kelas.id_kelas', $idKls)
            ->where('jadwal_mapel.nrp', $nrp)
            ->where('id_satuan_waktu', $periode)
            ->distinct()
            ->get();

        return view('pages.penilaian.nilai_akhir.ajax.lht_pilihjadwal_options', compact('tmapel'));
    }

    // =========================================================
    // VALIDASI LOG: Cek Ketersediaan Kuota Riwayat Tugas Terinput
    // =========================================================
    public function cektugas(Request $request)
    {
        $idKelas   = $request->input('id_kelas');
        $nrp       = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idSekolah = session('id_sekolah') ?? (auth()->user()->id_sekolah ?? 1);
        $jenjang   = $this->getJenjang($idSekolah);

        $kelasRow = DB::table('kelas')->where('id_kelas', $idKelas)->first();
        $idtahh   = $kelasRow->id_tahun ?? null;

        $allowed_jenjang = ['sd', 'smp', 'sma', 'smk'];
        $clean_jenjang = in_array($jenjang, $allowed_jenjang) ? $jenjang : 'sma';

        // 🟢 SOLUSI 1055: Grouping digantikan select distinct untuk mencegah redundansi baris riwayat tugas
        $tugas = DB::table("tb_nilai_tugas_{$clean_jenjang}")
            ->join('jadwal_mapel', "tb_nilai_tugas_{$clean_jenjang}.id_mapel", '=', 'jadwal_mapel.id_mapel')
            ->select("tb_nilai_tugas_{$clean_jenjang}.tema_tugas", "tb_nilai_tugas_{$clean_jenjang}.id_komponen_penilaian", "tb_nilai_tugas_{$clean_jenjang}.jenis_tugas", "tb_nilai_tugas_{$clean_jenjang}.tugas_ke")
            ->where("tb_nilai_tugas_{$clean_jenjang}.id_kelas", $idKelas)
            ->where('jadwal_mapel.id_tahun', $idtahh)
            ->where('jadwal_mapel.nrp', $nrp)
            ->distinct()
            ->get();

        return view('pages.penilaian.partials.cektugas_options', compact('tugas'));
    }

    public function ajaxPilihJadwal(Request $request)
    {
        $idkelas = $request->idkelas;

        $jadwal = DB::table('mata_pelajaran')
            ->get();

        return view(
            'pages.penilaian.nilai_akhir.partials._jadwal_options',
            compact('jadwal')
        );
    }

}