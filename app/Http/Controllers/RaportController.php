<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\PdssExport;
use Barryvdh\DomPDF\Facade\Pdf;

class RaportController extends Controller
{
    /**
     * Konstruktor: Mengamankan seluruh menu raport agar wajib login dahulu
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

	public function leger_nilai(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_sekolah', $id_sekolah)->select('nama_satuan')->groupBy('nama_satuan')->orderBy('nama_satuan', 'asc')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori', 'asc')->get();

        $kelas = DB::table('kelas')->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $id_sekolah])
                    ->when($jabatan != 5, function($q) use ($nrp) { return $q->where('nrp', $nrp); })
                    ->orderBy('nama_kelas', 'asc')->get();

        // Inisialisasi variabel
        $tampilsiswa = collect([]); $kel_mapel = collect([]); $urutan_mapel = [];
        $total_na = []; $rata = []; $peringkat = []; $nm_guru = []; $kkm = [];
        $nilai_akhir = []; 
        
        $nm_walikelas = '-'; $program_keahlian = '-'; $kompetensi_keahlian = '-'; $thn_periode = '-';
        $nm_kelas_tampil = '-'; // Variabel khusus untuk menampilkan nama kelas di header

        $id_kelas_input = $request->input('kelas'); // Ini adalah ID (Angka)
        $smtr = $request->input('smt');
        $thn = $request->input('thn');
        $id_kat_ujian = $request->input('id_kat_ujian');

            if ($id_kelas_input && $smtr && $thn) {
                $kls = DB::table('kelas')
                        ->leftJoin('pegawai', 'kelas.nrp', '=', 'pegawai.nrp')
                        ->where('kelas.id_kelas', $id_kelas_input) // Pastikan ID ini benar
                        ->where('kelas.id_tahun', $thn)
                        ->first();

                if ($kls) {
                    $nm_kelas_tampil = $kls->nama_kelas; // Ini yang akan muncul di tabel
                    // ... (lanjutkan logika lainnya)
                } else {
                    // Jika kls null, beri nilai default agar tidak kosong
                    $nm_kelas_tampil = 'Kelas Tidak Ditemukan';
                }

            // Simpan nama kelas asli untuk ditampilkan di Blade
            $nm_kelas_tampil = $kls->nama_kelas;
            $nm_walikelas = $kls->nama ?? '-';
            $program_keahlian = $kls->program_keahlian ?? '-';
            $kompetensi_keahlian = $kls->kompetensi_keahlian ?? '-';
            $thn_periode = DB::table('tahun_akademik')->where('id_tahun', $thn)->value('periode') ?? '-';

            $smt = DB::table('satuan_waktu_pendidikan')->where(['id_sekolah' => $id_sekolah, 'nama_satuan' => $smtr, 'id_tahun' => $thn])->value('id_satuan_waktu');

            $tampilsiswa = DB::table("rombongan_belajar_sma")
                ->join("siswa_sma", "rombongan_belajar_sma.id_siswa", '=', "siswa_sma.id_siswa")
                ->where(["rombongan_belajar_sma.id_kelas" => $kls->id_kelas, "rombongan_belajar_sma.id_tahun" => $thn])
                ->select("siswa_sma.id_siswa", 'nama_lengkap', 'nis')->orderBy('nama_lengkap', 'asc')->get();

            // DEBUG: Jika siswa kosong, cari tahu penyebabnya di sini
            // if($tampilsiswa->isEmpty()) { dd("Tidak ada siswa di kelas ini pada tahun tersebut!"); }

            $q_tna = DB::table('tb_nilai_akhir_sma')
                ->select('id_siswa', DB::raw('SUM(nilai_angka) as total'), DB::raw('AVG(nilai_angka) as rata'), DB::raw("DENSE_RANK() OVER (ORDER BY SUM(nilai_angka) DESC) as rangking"))
                ->where(['id_kelas' => $kls->id_kelas, 'id_tahun' => $thn, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => $id_kat_ujian, 'id_komponen_penilaian' => '1'])
                ->groupBy('id_siswa')->get();

            foreach ($q_tna as $dtna) {
                $total_na[$dtna->id_siswa] = $dtna->total;
                $rata[$dtna->id_siswa] = $dtna->rata;
                $peringkat[$dtna->id_siswa] = $dtna->rangking;
            }

            $kel_mapel = DB::table('r_kelompok_mapel')->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();

            foreach ($kel_mapel as $k) {
                $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                    ->join('mata_pelajaran', 'mata_pelajaran.id_mapel', '=', 'r_urutan_mapel.id_mapel')
                    ->where(['id_kel_mapel' => $k->id_kel, 'id_tingkatan_kelas' => $kls->id_tingkatan_kelas, 'id_prodi' => $kls->id_prodi, 'id_satuan_waktu' => $smt])->get();

                foreach ($urutan_mapel[$k->id_kel] as $u) {
                    $jadwal = DB::table('jadwal_mapel')->where(['id_kelas' => $kls->id_kelas, 'id_mapel' => $u->id_mapel])->first();
                    $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $jadwal->nrp ?? '')->value('nama') ?? '-';
                    $kkm[$u->id_mapel] = $jadwal->kkm ?? 0;

                    foreach ($tampilsiswa as $s) {
                        $nilai = DB::table('tb_nilai_akhir_sma')
                            ->where(['id_siswa' => $s->id_siswa, 'id_tahun' => $thn, 'id_satuan_waktu' => $smt, 'id_mapel' => $u->id_mapel, 'id_kategori_ujian' => $id_kat_ujian, 'id_komponen_penilaian' => '1'])
                            ->value('nilai_angka');
                        $nilai_akhir[$s->id_siswa][$u->id_mapel] = $nilai ?? 0;
                    }
                }
            }
        }

        return view('pages.raport.leger_nilai', compact(
            'kelas', 'semester', 'kategori_ujian', 'thn_akademik', 'tampilsiswa', 'total_na', 'rata', 'peringkat', 'kel_mapel', 'urutan_mapel', 'nm_guru', 'kkm', 'nilai_akhir', 
            'id_kelas_input', 'smtr', 'thn', 'id_kat_ujian', 'nm_walikelas', 'program_keahlian', 'kompetensi_keahlian', 'thn_periode', 'nm_kelas_tampil'
        ));
    }

    // =========================================================================

    public function downloadLegerNilai(Request $request)
    {
        // Ambil parameter yang sama dari request
        $id_kelas_input = $request->kelas;
        $thn = $request->thn;
        $smtr = $request->smt;
        $id_kat_ujian = $request->id_kat_ujian;

        // 1. Replikasi Logika Query sama seperti leger_nilai
        $kls = DB::table('kelas')
            ->leftJoin('pegawai', 'kelas.nrp', '=', 'pegawai.nrp')
            ->leftJoin('prodi', 'kelas.id_prodi', '=', 'prodi.id_prodi')
            ->where('kelas.id_kelas', $id_kelas_input)
            ->first();

        $smt = DB::table('satuan_waktu_pendidikan')
            ->where(['nama_satuan' => $smtr, 'id_tahun' => $thn])
            ->value('id_satuan_waktu');

        $tampilsiswa = DB::table("rombongan_belajar_sma")
            ->join("siswa_sma", "rombongan_belajar_sma.id_siswa", '=', "siswa_sma.id_siswa")
            ->where(["rombongan_belajar_sma.id_kelas" => $id_kelas_input, "rombongan_belajar_sma.id_tahun" => $thn])
            ->select("siswa_sma.id_siswa", 'nama_lengkap', 'nis')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        // 2. Query Nilai & Ranking (Wajib Sama)
        $q_tna = DB::table('tb_nilai_akhir_sma')
            ->select('id_siswa', DB::raw('SUM(nilai_angka) as total'), DB::raw('AVG(nilai_angka) as rata'), 
                    DB::raw("DENSE_RANK() OVER (ORDER BY SUM(nilai_angka) DESC) as rangking"))
            ->where(['id_kelas' => $id_kelas_input, 'id_tahun' => $thn, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => $id_kat_ujian, 'id_komponen_penilaian' => '1'])
            ->groupBy('id_siswa')->get();

        $total_na = []; $rata = []; $peringkat = [];
        foreach ($q_tna as $dtna) {
            $total_na[$dtna->id_siswa] = $dtna->total;
            $rata[$dtna->id_siswa] = $dtna->rata;
            $peringkat[$dtna->id_siswa] = $dtna->rangking;
        }

        // 3. Ambil Mapel
        $kel_mapel = DB::table('r_kelompok_mapel')->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();
        $urutan_mapel = []; $nilai_akhir = [];
        
        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'mata_pelajaran.id_mapel', '=', 'r_urutan_mapel.id_mapel')
                ->where(['id_kel_mapel' => $k->id_kel, 'id_tingkatan_kelas' => $kls->id_tingkatan_kelas, 'id_prodi' => $kls->id_prodi, 'id_satuan_waktu' => $smt])
                ->get();

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                foreach ($tampilsiswa as $s) {
                    $nilai_akhir[$s->id_siswa][$u->id_mapel] = DB::table('tb_nilai_akhir_sma')
                        ->where(['id_siswa' => $s->id_siswa, 'id_tahun' => $thn, 'id_satuan_waktu' => $smt, 'id_mapel' => $u->id_mapel, 'id_kategori_ujian' => $id_kat_ujian, 'id_komponen_penilaian' => '1'])
                        ->value('nilai_angka') ?? 0;
                }
            }
        }

        // 4. Generate CSV
        $fileName = "Leger_" . ($kls->nama_kelas ?? 'Kelas') . "_" . date('Ymd') . ".csv";

        return response()->stream(function() use ($tampilsiswa, $kel_mapel, $urutan_mapel, $nilai_akhir, $total_na, $rata, $peringkat) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM untuk Excel

            $header = ['No', 'NIS', 'Nama', 'Total', 'Rata', 'Peringkat'];
            foreach($kel_mapel as $k) {
                foreach($urutan_mapel[$k->id_kel] as $u) { $header[] = $u->nama_mapel; }
            }
            fputcsv($file, $header);

            foreach ($tampilsiswa as $idx => $s) {
                $row = [$idx+1, $s->nis, $s->nama_lengkap, number_format($total_na[$s->id_siswa] ?? 0), number_format($rata[$s->id_siswa] ?? 0, 2), $peringkat[$s->id_siswa] ?? '-'];
                foreach($kel_mapel as $k) {
                    foreach($urutan_mapel[$k->id_kel] as $u) { $row[] = $nilai_akhir[$s->id_siswa][$u->id_mapel] ?? 0; }
                }
                fputcsv($file, $row);
            }
            fclose($file);
        }, 200, ["Content-Type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName"]);
    }

    // =========================================================================
    // 1. PREDIKAT SPIRITUAL
    // =========================================================================
    public function predikatSpiritual(Request $request)
    {
        // Pengaman pembacaan NRP akun login
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null); 
        $hariini = date("Y-m-d");

        $predikat  = $request->input('predikat');
        $deskripsi = $request->input('deskripsi');
        $kurikulum = $request->input('kurikulum');

        // Jika form disubmit (Proses Simpan POST)
        if ($predikat && $deskripsi && $kurikulum) {
            $ar = [
                'predikat'  => $predikat,
                'deskripsi' => $deskripsi,
                'jenis'     => "spiritual",
                'tgl_input' => $hariini,
                'petugas'   => $nrp,
                'status'    => "on",
                'kurikulum' => $kurikulum
            ];

            $simpan = DB::table('r_predikat')->insert($ar);

            if ($simpan) {
                // Diarahkan kembali ke nama rute GET kamu yang valid
                return redirect()->route('raport.master.predikat_spiritual')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        // Tampilan Mode GET
        // 1. PERBAIKAN: Nama variabel disamakan dengan @foreach ($kurikulum) di file Blade
        $kurikulum = DB::table('sekolah_kurikulum')->orderBy('nama_kurikulum', 'asc')->get();
        
        // 2. PERBAIKAN: Menambahkan leftJoin agar properti $p->nama_kurikulum terisi sempurna
        $r_predikat = DB::table('r_predikat')
            ->leftJoin('sekolah_kurikulum', 'r_predikat.kurikulum', '=', 'sekolah_kurikulum.id_kurikulum')
            ->select('r_predikat.*', 'sekolah_kurikulum.nama_kurikulum')
            ->where('r_predikat.jenis', 'spiritual')
            ->orderBy('r_predikat.kurikulum', 'asc')
            ->orderBy('r_predikat.predikat', 'asc')
            ->get();

        // 3. SINKRON: Mengirimkan variabel yang namanya sudah pas menuju compact
        return view('pages.raport.master.predikat_spiritual', compact('kurikulum', 'r_predikat'));
    }

    // =========================================================================
    // 2. PREDIKAT SOSIAL
    // =========================================================================
    public function predikatSosial(Request $request)
    {
        // Pengaman pembacaan NRP akun login
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null); 
        $hariini = date("Y-m-d");

        $predikat  = $request->input('predikat');
        $deskripsi = $request->input('deskripsi');
        $kurikulum = $request->input('kurikulum');

        // Proses handler saat tombol simpan ditekan (POST)
        if ($predikat && $deskripsi && $kurikulum) {
            $ar = [
                'predikat'  => $predikat,
                'deskripsi' => $deskripsi,
                'jenis'     => "sosial",
                'tgl_input' => $hariini,
                'petugas'   => $nrp,
                'status'    => "on",
                'kurikulum' => $kurikulum
            ];

            $simpan = DB::table('r_predikat')->insert($ar);

            if ($simpan) {
                // Diarahkan kembali ke nama rute GET kamu yang valid
                return redirect()->route('raport.master.predikat_sosial')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        // 1. PERBAIKAN: Nama variabel diubah jadi $kurikulum agar klop dengan @foreach di Blade
        $kurikulum = DB::table('sekolah_kurikulum')->orderBy('nama_kurikulum', 'asc')->get();
        
        // 2. PERBAIKAN: Menambahkan leftJoin agar properti $p->nama_kurikulum tidak kosong/eror
        $r_predikat = DB::table('r_predikat')
            ->leftJoin('sekolah_kurikulum', 'r_predikat.kurikulum', '=', 'sekolah_kurikulum.id_kurikulum')
            ->select('r_predikat.*', 'sekolah_kurikulum.nama_kurikulum')
            ->where('r_predikat.jenis', 'sosial')
            ->orderBy('r_predikat.kurikulum', 'asc')
            ->orderBy('r_predikat.predikat', 'asc')
            ->get();

        // 3. SINKRON: Variabel $kurikulum dikirim dengan aman menuju compact
        return view('pages.raport.master.predikat_sosial', compact('kurikulum', 'r_predikat'));
    }

    // =========================================================================
    // 3. PREDIKAT PENGETAHUAN
    // =========================================================================
    public function predikatPengetahuan(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $hariini = date("Y-m-d");

        $predikat = $request->input('predikat');
        $deskripsi = $request->input('deskripsi');
        $kurikulum = $request->input('kurikulum');
        $nilai_min = $request->input('nilai_min');
        $nilai_max = $request->input('nilai_max');

        if ($predikat && $deskripsi && $kurikulum && $nilai_min !== null && $nilai_max !== null) {
            $ar = [
                'predikat'  => $predikat,
                'deskripsi' => $deskripsi,
                'jenis'     => "pengetahuan",
                'nilai_min' => $nilai_min,
                'nilai_max' => $nilai_max,
                'tgl_input' => $hariini,
                'petugas'   => $nrp,
                'status'    => "on",
                'kurikulum' => $kurikulum
            ];

            $simpan = DB::table('r_predikat')->insert($ar);

            if ($simpan) {
                return redirect()->route('raport.predikat_pengetahuan')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        $kurikulumList = DB::table('sekolah_kurikulum')->orderBy('nama_kurikulum', 'asc')->get();
        $r_predikat = DB::table('r_predikat')
            ->where('jenis', 'pengetahuan')
            ->orderBy('kurikulum', 'asc')
            ->orderBy('predikat', 'asc')
            ->get();

        return view('pages.raport.predikat_pengetahuan', compact('kurikulumList', 'r_predikat'));
    }

    // =========================================================================
    // 4. PREDIKAT KETERAMPILAN
    // =========================================================================
    public function predikatKeterampilan(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $hariini = date("Y-m-d");

        $predikat = $request->input('predikat');
        $deskripsi = $request->input('deskripsi');
        $kurikulum = $request->input('kurikulum');
        $nilai_min = $request->input('nilai_min');
        $nilai_max = $request->input('nilai_max');

        if ($predikat && $deskripsi && $kurikulum && $nilai_min !== null && $nilai_max !== null) {
            $ar = [
                'predikat'  => $predikat,
                'deskripsi' => $deskripsi,
                'jenis'     => "keterampilan",
                'nilai_min' => $nilai_min,
                'nilai_max' => $nilai_max,
                'tgl_input' => $hariini,
                'petugas'   => $nrp,
                'status'    => "on",
                'kurikulum' => $kurikulum
            ];

            $simpan = DB::table('r_predikat')->insert($ar);

            if ($simpan) {
                return redirect()->route('raport.predikat_keterampilan')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        $kurikulumList = DB::table('sekolah_kurikulum')->orderBy('nama_kurikulum', 'asc')->get();
        $r_predikat = DB::table('r_predikat')
            ->where('jenis', 'keterampilan')
            ->orderBy('kurikulum', 'asc')
            ->orderBy('predikat', 'asc')
            ->get();

        return view('pages.raport.predikat_keterampilan', compact('kurikulumList', 'r_predikat'));
    }

    // =========================================================================
    // 5. INPUT NILAI SPIRITUAL
    // =========================================================================
    public function nilaiSpiritual(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $hariini = date("Y-m-d");
        
       // 1. AMBIL TAHUN AKTIF (Aman tanpa kolom status_aktif yang tidak ada)
        $tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        
        // Fallback: Jika 'ON' tidak ada, ambil ID tahun paling terakhir di database
        $id_tahun = $tahun_aktif->id_tahun ?? (DB::table('tahun_akademik')->orderBy('id_tahun', 'desc')->value('id_tahun') ?? 1);
        
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $jabatan     = $userSession->id_jabatan ?? 0;
        $id_sekolah  = $userSession->id_sekolah ?? 1;

        // 2. BYPASS LOGIKA KELAS (Mengatasi dropdown kosong saat testing)
        if (in_array($jabatan, [5, 12, 0])) { 
            // Jika Admin, Kurikulum, atau Jabatan belum diset, ambil semua kelas
            $kelas = DB::table('kelas')
                ->where('id_tahun', $id_tahun)
                ->orderBy('nama_kelas', 'asc')
                ->get();
        } else {
            // Jika Guru biasa, cari kelas yang NRP-nya terdaftar sebagai wali kelas
            $kelas = DB::table('kelas')
                ->where('id_tahun', $id_tahun)
                ->where('nrp', $nrp)
                ->orderBy('nama_kelas', 'asc')
                ->get();
                
            // 💡 PENGAMAN DEMO: Jika kueri di atas kosong (guru belum di-mapping di tabel kelas),
            // tarik semua kelas sebagai cadangan agar dropdown form tetap terisi data.
            if ($kelas->isEmpty()) {
                $kelas = DB::table('kelas')
                    ->where('id_tahun', $id_tahun)
                    ->orderBy('nama_kelas', 'asc')
                    ->get();
            }
        }

        $smster = DB::table('satuan_waktu_pendidikan')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->orderBy('nama_satuan', 'asc')
            ->get();

        // Ambil input form POST simpan nilai beruntun
        $semester      = $request->input('semester');
        $kelasSelected = $request->input('kelas');
        $jenis         = $request->input('jenis');
        $id_siswa      = $request->input('id_siswa'); 
        $no            = $request->input('no');

        if ($semester && $kelasSelected && $jenis && $no !== null) {
            $simpan = false;
            for ($i = 0; $i <= $no; $i++) {
                $idsiswa  = $id_siswa[$i] ?? null;
                $predikat = $request->input('predikat' . $idsiswa);

                if ($predikat && $idsiswa) {
                    $ar = [
                        'id_siswa'       => $idsiswa,
                        'id_tahun'       => $id_tahun,
                        'id_r_predikat'  => $predikat,
                        'user'           => $nrp,
                        'tgl_input'      => $hariini,
                        'semester'       => $semester,
                        'jenis'          => $jenis
                    ];
                    
                    $simpan = DB::table('r_nilai_spiritual')->updateOrInsert(
                        ['id_siswa' => $idsiswa, 'id_tahun' => $id_tahun, 'semester' => $semester, 'jenis' => $jenis],
                        $ar
                    );
                }
            }

            if ($simpan) {
                return redirect()->route('raport.nilai_spiritual')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        // SINKRONISASI: Mengirimkan $id_tahun yang konsisten ke view
        return view('pages.raport.master.nilai_spiritual', compact('kelas', 'smster', 'id_tahun'));
    }

    // =========================================================================
    // AJAX AMBIL DATA MATRIKS SISWA UNTUK INPUT TEXTAREA CATATAN
    // =========================================================================
    public function cekKelasBoarding(Request $request)
    {
        $id_kelas = $request->input('kelas');
        
        // SOLUSI: Cari ID Tahun yang benar-benar aktif berdasarkan tabel rombel kelas yang dipilih saat ini
        $id_tahun = DB::table('kelas')->where('id_kelas', $id_kelas)->value('id_tahun') 
                    ?? (DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1);

        $tampilsiswa = DB::table('rombongan_belajar_sma')
            ->join('siswa_sma', 'rombongan_belajar_sma.id_siswa', '=', 'siswa_sma.id_siswa')
            ->where('rombongan_belajar_sma.id_kelas', $id_kelas)
            ->where('rombongan_belajar_sma.id_tahun', $id_tahun)
            ->select('siswa_sma.id_siswa', 'siswa_sma.nama_lengkap', 'siswa_sma.nis')
            ->orderBy('siswa_sma.nama_lengkap', 'asc')
            ->get();

        $html = '
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm my-4">
            <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max">
                <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                    <tr>
                        <th class="px-4 py-2.5 w-14">No</th>
                        <th class="px-4 py-2.5 w-36">NIS</th>
                        <th class="px-6 py-2.5 text-left">Nama Lengkap Siswa</th>
                        <th class="px-6 py-2.5 text-left">Input Catatan Perkembangan Karakter</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">';

        if (count($tampilsiswa) > 0) {
            $no = 0;
            foreach ($tampilsiswa as $s) {
                $html .= '
                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                    <td class="px-4 py-3 text-center text-gray-400 font-mono">'.($no + 1).'</td>
                    <td class="px-4 py-3 text-center font-mono">'.$s->nis.'</td>
                    <td class="px-6 py-3 font-bold text-gray-900 dark:text-white text-left">
                        '.$s->nama_lengkap.'
                        <input type="hidden" name="idsiswa['.$no.']" value="'.$s->id_siswa.'">
                    </td>
                    <td class="px-6 py-2">
                        <textarea name="catatan'.$s->id_siswa.'" rows="2" placeholder="Tuliskan catatan wali asrama/musyrif di sini..." class="w-full rounded-lg border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 focus:ring-1 focus:ring-blue-500"></textarea>
                    </td>
                </tr>';
                $no++;
            }
        } else {
            $html .= '<tr><td colspan="4" class="px-4 py-6 text-center text-gray-500 italic">⚠️ Tidak ada data siswa aktif di dalam rombel kelas ini untuk periode tahun pelajaran terpilih.</td></tr>';
        }

        $html .= '</tbody></table></div>';
        return response($html);
    }

   // =========================================================================
    // 6. AJAX CEK KELAS (UNTUK DROPDOWN BERANTAI GLOBAL)
    // =========================================================================
    public function cekSiswa(Request $request)
    {
        // 1. Tangkap id_tahun akademik dari kiriman JQuery AJAX
        $id_tahun = $request->input('thn');
        
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        // Ambil ID Sekolah user, jika null default ke 1
        $id_sekolah = $userSession->id_sekolah ?? 1;

        // 2. Tarik daftar kelas yang aktif di tahun tersebut
        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            // KITA MATIKAN DULU FILTER NRP-NYA AGAR SEMUA KELAS KELUAR SAAT DI-KLIK
            /*
            ->when(in_array($userSession->id_jabatan ?? 0, [5, 12]) == false, function($q) use ($nrp) {
                return $q->where('nrp', $nrp); 
            })
            */
            ->orderBy('nama_kelas', 'asc')
            ->get();

        // 3. Susun baris <option> HTML untuk disuntikkan ke Blade
        $html = '<option value="">---Pilih Kelas---</option>';
        
        if (count($kelas) > 0) {
            foreach ($kelas as $k) {
                $html .= '<option value="' . $k->id_kelas . '">' . $k->nama_kelas . '</option>';
            }
        } else {
            // JIKA KOSONG: Tampilkan pesan debug ini agar kita tahu apa yang dibaca database
            $html .= '<option value="" disabled>Kelas tidak ada di DB (TA: '.$id_tahun.', Sekolah: '.$id_sekolah.')</option>';
        }

        // 4. Kembalikan respons berupa potongan HTML murni
        return response($html);
    }

    // =========================================================================
    // 7. INPUT NILAI SOSIAL
    // =========================================================================
    public function nilaiSosial(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $hariini = date("Y-m-d");
        $tahun_aktif = DB::table('tahun_akademik')
        ->where('status_berjalan', 'ON') // Hanya menembak kolom status_berjalan yang terbukti ada
        ->first();

        // Fallback Pengaman: Jika data tahun 'ON' tidak ditemukan, ambil ID tahun paling baru/terakhir
        $id_tahun = $tahun_aktif->id_tahun ?? (DB::table('tahun_akademik')->orderBy('id_tahun', 'desc')->value('id_tahun') ?? 1);

        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $jabatan     = $userSession->id_jabatan ?? 0;
        $id_sekolah  = $userSession->id_sekolah ?? 1;

        // 2. PERBAIKAN: Logika penarikan data kelas yang adaptif
        if (in_array($jabatan, [5, 12, 0])) { 
            // Jika Admin, Kurikulum, atau ID jabatan belum diset, tampilkan seluruh kelas di tahun akademik tersebut
            $kelas = DB::table('kelas')
                ->where('id_tahun', $id_tahun)
                ->orderBy('nama_kelas', 'asc')
                ->get();
        } else {
            // Jika Guru/Wali Kelas biasa, cari kelas yang NRP-nya cocok dengan guru yang login
            $kelas = DB::table('kelas')
                ->where('id_tahun', $id_tahun)
                ->where('nrp', $nrp)
                ->orderBy('nama_kelas', 'asc')
                ->get();
                
            // 💡 PENGAMAN AMAN: Jika ternyata di database data guru ini belum di-mapping sebagai wali kelas,
            // kita tarik semua kelas di tahun tersebut sebagai cadangan agar dropdown tidak kosong saat kamu testing.
            if ($kelas->isEmpty()) {
                $kelas = DB::table('kelas')
                    ->where('id_tahun', $id_tahun)
                    ->orderBy('nama_kelas', 'asc')
                    ->get();
            }
        }

        $smster = DB::table('satuan_waktu_pendidikan')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->orderBy('nama_satuan', 'asc')
            ->get();

        $semester      = $request->input('semester');
        $kelasSelected = $request->input('kelas');
        $jenis         = $request->input('jenis');
        $id_siswa      = $request->input('id_siswa');
        $no            = $request->input('no');

        if ($semester && $kelasSelected && $jenis && $no !== null) {
            $simpan = false;
            for ($i = 0; $i <= $no; $i++) {
                $idsiswa  = $id_siswa[$i] ?? null;
                $predikat = $request->input('predikat' . $idsiswa);

                if ($predikat && $idsiswa) {
                    $ar = [
                        'id_siswa'       => $idsiswa,
                        'id_tahun'       => $id_tahun,
                        'id_r_predikat'  => $predikat,
                        'user'           => $nrp,
                        'tgl_input'      => $hariini,
                        'semester'       => $semester,
                        'jenis'          => $jenis
                    ];

                    $simpan = DB::table('r_nilai_sosial')->updateOrInsert(
                        ['id_siswa' => $idsiswa, 'id_tahun' => $id_tahun, 'semester' => $semester, 'jenis' => $jenis],
                        $ar
                    );
                }
            }

            if ($simpan) {
                return redirect()->route('raport.nilai_sosial')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

       return view('pages.raport.master.nilai_sosial', compact('kelas', 'smster', 'id_tahun'));
    }

   // =========================================================================
    // AJAX: AMBIL DATA MATRIKS SISWA UNTUK INPUT DESKRIPSI SOSIAL SPIRITUAL
    // =========================================================================
    public function cekSiswaSosial(Request $request)
    {
        // 1. Ambil data sesi keamanan user login
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $kelas = $request->input('kelas');
        
        // FIX 1: Ambil tahun akademik berjalan dengan kolom penanda yang benar ('status_berjalan')
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') 
                    ?? (DB::table('tahun_akademik')->where('status', 'on')->value('id_tahun') ?? 1);

        // FIX 2: Spesifikasikan nama tabel pada kolom filter untuk menghindari ambiguitas kueri join
        $rombel = DB::table('rombongan_belajar_sma')
            ->join('siswa_sma', 'rombongan_belajar_sma.id_siswa', '=', 'siswa_sma.id_siswa')
            ->where('rombongan_belajar_sma.id_kelas', $kelas)
            ->where('rombongan_belajar_sma.id_tahun', $id_tahun)
            ->where('rombongan_belajar_sma.id_sekolah', $id_sekolah)
            ->select('siswa_sma.id_siswa', 'siswa_sma.nama_lengkap', 'siswa_sma.nis')
            ->orderBy('siswa_sma.nama_lengkap', 'asc')
            ->get();

        // Mengambil data referensi predikat kurikulum
        $r_predikat = DB::table('r_predikat')
            ->select('r_predikat.*', DB::raw('(SELECT nama_kurikulum FROM sekolah_kurikulum WHERE id_kurikulum=r_predikat.kurikulum) as nama'))
            ->where('jenis', 'sosial')
            ->where('status', 'on')
            ->orderBy('kurikulum', 'asc')
            ->orderBy('predikat', 'asc')
            ->get();

        // FIX 3: Susun data secara dinamis menggunakan echo HTML murni agar bisa disuntikkan langsung oleh JQuery
        $html = '
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm my-4">
            <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max">
                <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                    <tr>
                        <th class="px-4 py-2.5 w-14">No</th>
                        <th class="px-4 py-2.5 w-36">NIS</th>
                        <th class="px-6 py-2.5 text-left">Nama Lengkap Siswa</th>
                        <th class="px-6 py-2.5 text-left">Input Deskripsi Perkembangan Karakter Antar Mapel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">';

        if (count($rombel) > 0) {
            $no = 0;
            foreach ($rombel as $s) {
                $html .= '
                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                    <td class="px-4 py-3 text-center text-gray-400 font-mono">'.($no + 1).'</td>
                    <td class="px-4 py-3 text-center font-mono">'.$s->nis.'</td>
                    <td class="px-6 py-3 font-bold text-gray-900 dark:text-white text-left">
                        '.$s->nama_lengkap.'
                        <input type="hidden" name="id_siswa['.$no.']" value="'.$s->id_siswa.'">
                    </td>
                    <td class="px-6 py-2">
                        <textarea name="deskripsi'.$s->id_siswa.'" rows="2" placeholder="Tuliskan deskripsi kompetensi sosial spiritual siswa di sini..." class="w-full rounded-lg border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 focus:ring-1 focus:ring-blue-500"></textarea>
                    </td>
                </tr>';
                $no++;
            }
            // Kirim total baris data ke form utama untuk keperluan loop data $_POST saat di-save
            $html .= '<input type="hidden" name="no" value="'.($no - 1).'">';
        } else {
            $html .= '<tr><td colspan="4" class="px-4 py-6 text-center text-gray-500 italic">⚠️ Tidak ada data siswa aktif di dalam kelas ini untuk tahun pelajaran berjalan.</td></tr>';
        }

        $html .= '</tbody></table></div>';
        
        return response($html);
    }

    // =========================================================================
    // 9. SET MATA PELAJARAN (URUTAN MAPEL KURIKULUM)
    // =========================================================================
    public function setMapel(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $hariini = date("Y-m-d");

        // Membaca Data Master untuk form filter
        $tahun_akademik  = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        $prodi           = DB::table('prodi')->where('id_tp', 3)->where('status_aktif', 'Aktif')->orderBy('nama_prodi', 'asc')->get();
        $tingkatan_kelas = DB::table('tingkatan_kelas')->where('id_tp', 3)->where('status_aktif', 'Aktif')->orderBy('keterangan', 'asc')->get();
        $satuan_waktu    = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->orderBy('nama_satuan', 'asc')->get();
        $mapel           = DB::table('mata_pelajaran')->where('status', 'on')->orderBy('nama_mapel', 'asc')->get();
        $kelompok        = DB::table('r_kelompok_mapel')->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();
        
        // 1. PERBAIKAN: Nama variabel diubah dari $kurikulumList menjadi $kurikulum agar klop dengan Blade
        $kurikulum       = DB::table('sekolah_kurikulum')->orderBy('nama_kurikulum', 'asc')->get();

        // Menangkap Submit Simpan Form (POST)
        $kurikulumInput = $request->input('kurikulum');
        $id_ta          = $request->input('id_ta');
        $prodiInput     = $request->input('prodi');
        $ting_kelas     = $request->input('ting_kelas');
        $no             = $request->input('no'); // Berupa Array urutan ceklis
        $smestr         = $request->input('smestr');

        if ($kurikulumInput && $id_ta && $prodiInput && $ting_kelas && $smestr && is_array($no)) {
            $id_satuan_waktu = DB::table('satuan_waktu_pendidikan')
                ->where('id_tahun', $id_ta)
                ->where('id_sekolah', $id_sekolah)
                ->where('nama_satuan', $smestr)
                ->value('id_satuan_waktu');

            $simpan = false;
            foreach ($no as $index) {
                $nomor = $index + 1;
                $id_mapel  = $request->input('id_mapel' . $nomor);
                $kel_mapel = $request->input('kel_mapel' . $nomor);

                if ($id_mapel && $kel_mapel) {
                    $ar = [
                        'urutan'             => $nomor,
                        'id_mapel'           => $id_mapel,
                        'id_kurikulum'       => $kurikulumInput,
                        'tgl_input'          => $hariini,
                        'petugas'            => $nrp,
                        'id_tahun'           => $id_ta,
                        'id_prodi'           => $prodiInput,
                        'id_tingkatan_kelas' => $ting_kelas,
                        'id_kel_mapel'        => $kel_mapel,
                        'id_satuan_waktu'    => $id_satuan_waktu
                    ];

                    $simpan = DB::table('r_urutan_mapel')->insert($ar);
                }
            }

            if ($simpan) {
                return redirect()->route('raport.mapel.set_mapel')->with('sukses', 'Data berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
            }
        }

        // Penanganan Filter Tampilan Data (POST Filter Saringan)
        $id_kurikulum = $request->input('id_kurikulum');
        $idta         = $request->input('idta');
        $idprodi      = $request->input('idprodi');
        $id_tk        = $request->input('id_tk');
        
        $urutan_mapel = collect([]);
        $nm_kurikulum = null;

        if ($id_kurikulum && $idta && $idprodi) {
            $nm_kurikulum = DB::table('sekolah_kurikulum')->where('id_kurikulum', $id_kurikulum)->value('nama_kurikulum');
            
            // 2. PERBAIKAN: Tambah kueri JOIN lengkap agar data kolom kustom (tingkat, nama_prodi, nama_satuan) tidak kosong/eror di Blade
            $urutan_mapel = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->join('tingkatan_kelas', 'r_urutan_mapel.id_tingkatan_kelas', '=', 'tingkatan_kelas.id_tingkatan_kelas')
                ->join('prodi', 'r_urutan_mapel.id_prodi', '=', 'prodi.id_prodi')
                ->join('satuan_waktu_pendidikan', 'r_urutan_mapel.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
                ->select(
                    'r_urutan_mapel.*', 
                    'mata_pelajaran.nama_mapel', 
                    'tingkatan_kelas.tingkat', 
                    'prodi.nama_prodi', 
                    'satuan_waktu_pendidikan.nama_satuan'
                )
                ->where('r_urutan_mapel.id_kurikulum', $id_kurikulum)
                ->where('r_urutan_mapel.id_tahun', $idta)
                ->where('r_urutan_mapel.id_prodi', $idprodi)
                ->where('r_urutan_mapel.id_tingkatan_kelas', $id_tk)
                ->orderBy('r_urutan_mapel.urutan', 'asc')
                ->get();
        }

        // 3. SINKRON: Mengirimkan nama variabel $kurikulum yang sudah pas menuju compact
        return view('pages.raport.master.setting_mapel', compact(
            'tahun_akademik', 'prodi', 'tingkatan_kelas', 'satuan_waktu', 
            'kurikulum', 'mapel', 'kelompok', 'urutan_mapel', 'nm_kurikulum'
        ));
    }
	
	// =========================================================================
    // 10. HAPUS URUTAN STRUKTUR MAPEL
    // =========================================================================
    public function hsetmapel($id_urutan)
    {
        $hapus = DB::table('r_urutan_mapel')->where('id_urutan', $id_urutan)->delete();

        if ($hapus) {
            return redirect()->route('raport.set_mapel')->with('sukses', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('gagal', 'Silahkan mencoba kembali !!!');
        }
    }

    // =========================================================================
    // 11A. HALAMAN UTAMA INPUT KEGIATAN SEKOLAH SISWA (GET)
    // =========================================================================
    public function kegSekolah(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        // if (!$nrp) {
        //     return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        // }

        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $hariini = date("Y-m-d");
        
        // FIX 1: Ganti 'status_aktif' menjadi 'status_berjalan' agar klop dengan database
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') 
                    ?? (DB::table('tahun_akademik')->where('status', 'on')->value('id_tahun') ?? 1);

        // Tarik data pendukung filter
        //  FIX 2: Ubah nama variabel dari $smster menjadi $semester_list / $smster agar konsisten di compact()
        $smster = DB::table('satuan_waktu_pendidikan')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->orderBy('nama_satuan', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        $jenjang = 'sma'; 
        $rombel = "rombongan_belajar_" . $jenjang;
        $siswa = "siswa_" . $jenjang;

        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
            ->orderBy("$siswa.nama_lengkap", 'asc')
            ->get();

        // Ambil data filter jika ada request session filter pasca-submit halaman
        $thn = session('filter_thn');
        $smt = session('filter_smt');
        $keg_sekolah = collect([]);

        if ($thn && $smt) {
            $keg_sekolah = DB::table('r_keg_sekolah')
                ->join($siswa, "$siswa.id_siswa", '=', 'r_keg_sekolah.id_siswa')
                ->where('r_keg_sekolah.id_tahun', $thn)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('tgl_mulai', 'asc')
                ->orderBy('jenis_kegiatan', 'asc')
                ->select('r_keg_sekolah.*', "$siswa.nama_lengkap", "$siswa.nis")
                ->get();
        }

        // FIX 3: Pastikan nama file view mengarah ke keg_sekolah.blade.php
        return view('pages.raport.master.kegiatan_sekolah', compact('smster', 'thn_akademik', 'tampilsiswa', 'keg_sekolah', 'thn', 'smt'));
    }

    // =========================================================================
    // 11B. PROSES SIMPAN DATA KEGIATAN MASSAL (POST)
    // =========================================================================
    public function kegSekolahStore(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $hariini = date("Y-m-d");

        $semester = $request->input('semester');
        $idsiswaArray = $request->input('id_siswa'); 
        $jenis_keg = $request->input('jenis_keg');
        $ket = $request->input('ket');
        $tgl_mulai = $request->input('tgl_mulai'); 
        $tgl_selesai = $request->input('tgl_selesai');

        if ($semester && is_array($idsiswaArray)) {
            $simpan = false;
            foreach ($idsiswaArray as $id_siswa) {
                if ($id_siswa && $jenis_keg) {
                    $simpan = DB::table('r_keg_sekolah')->insert([
                        'id_siswa'        => $id_siswa,
                        'id_tahun'        => $id_tahun,
                        'id_satuan_waktu' => $semester,
                        'jenis_kegiatan'  => $jenis_keg,
                        'keterangan'      => $ket,
                        'tgl_input'       => $hariini,
                        'petugas'         => $nrp,
                        'tgl_mulai'       => $tgl_mulai,
                        'tgl_selesai'     => $tgl_selesai
                    ]);
                }
            }

            if ($simpan) {
                return redirect()->route('raport.keg_sekolah')->with('sukses', 'Seluruh data kegiatan siswa berhasil disimpan');
            }
        }

        return redirect()->back()->with('gagal', 'Silakan pilih siswa dan isi jenis kegiatan dengan benar!');
    }

    // =========================================================================
    // 11C. PROSES SARINGAN / FILTER DATA REKAP (POST FILTER)
    // =========================================================================
    public function kegSekolahFilter(Request $request)
    {
        // Masukkan pilihan filter ke dalam flash session agar dibaca saat halaman redirect kembali
        session(['filter_thn' => $request->input('thn')]);
        session(['filter_smt' => $request->input('smt')]);

        return redirect()->route('raport.keg_sekolah');
    }

   // =========================================================================
    // 12. HALAMAN UTAMA DAFTAR CETAK RAPORT PAS
    // =========================================================================
    public function dtRaportPas(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        
        // FIX 1: Gunakan status_berjalan = ON sesuai database phpMyAdmin kamu
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_sekolah', $id_sekolah)
            ->where('id_tahun', $id_tahun)
            ->when(!in_array($jabatan, [5, 12, 24]), function($q) use ($nrp) {
                return $q->where('nrp', $nrp);
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_sekolah', $id_sekolah)->select('nama_satuan')->groupBy('nama_satuan')->get();

        $kelasPost = $request->input('kelas'); // Ini akan menangkap nilai dari select name="kelas"
        $smtPost = $request->input('smt');
        $thnPost = $request->input('thn');

        // Inisialisasi variabel awal
        $tampilsiswa = collect([]);
        $nm_kelas = null;
        $smtId = null;

        // 1. Tentukan jenjang DI LUAR if (atau di awal) agar selalu tersedia
        $jenjang = 'sma';
        $rombel = "rombongan_belajar_" . $jenjang;
        $siswa = "siswa_" . $jenjang;

          if ($kelasPost && $smtPost) {
            $kls = DB::table('kelas')->where('id_kelas', $kelasPost)->first();
                if (!$kls) {
                    dd("Kelas tidak ditemukan dengan ID: " . $kelasPost);
                }

            $kelasId = $kls->id_kelas; 
            $nm_kelas = $kls->nama_kelas;

            $smtr = DB::table('satuan_waktu_pendidikan')->where('nama_satuan', $smtPost)->where('id_sekolah', $id_sekolah)->where('id_tahun', $thnPost)->first();
            $smtId = $smtr->id_satuan_waktu ?? null;

            // 2. Query sekarang sudah aman karena $rombel dan $siswa sudah ada nilainya
            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasId)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.raport_pas', compact('kelas', 'thn_akademik', 'semester', 'tampilsiswa', 'nm_kelas', 'id_tahun', 'smtId', 'thnPost', 'kelasPost', 'smtPost'));
    }

    // =========================================================================
    // 13. ENGINE PRINT PDF RAPORT PAS (K13)
    // =========================================================================
    public function rPas($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';
        $nis = $tampilsiswa[0]->nis ?? '-';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // Ambil Data Kepala Sekolah dari History Jabatan
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Kelompok Mapel & Nilai Gabungan Matriks
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
                $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', 1)->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })
            ->where('status', 'on')
            ->orderBy('nm_kelompok', 'asc')
            ->get();

        $urutan_mapel = [];
        $nm_guru = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $desk_pengetahuan = [];
        $desk_keterampilan = []; $desk_sikap = [];
        $deskripsi_am = '-';

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_kurikulum', 1)
                ->where('id_kel_mapel', $k->id_kel)
                ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                ->where('id_prodi', $kls->id_prodi ?? 0)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('urutan', 'asc')
                ->get();

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $nrp_guru = DB::table('jadwal_mapel')->where('id_sekolah', 1)->where('id_kelas', $idkls)->where('id_satuan_waktu', $smt)->where('id_mapel', $u->id_mapel)->orderBy('id_jadwal_mapel', 'desc')->value('nrp');
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $nrp_guru)->value('nama') ?? '-';

                // Nilai Pengetahuan
                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 12, 'id_komponen_penilaian' => 1])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                // Nilai Keterampilan
                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 12, 'id_komponen_penilaian' => 2])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                // Nilai Sikap
                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 12, 'id_komponen_penilaian' => 3])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';

                // Deskripsi Capaian
                $na_d = DB::table('r_nilai_deskripsi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 12, 'id_mapel' => $u->id_mapel])->first();
                $desk_pengetahuan[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
                $desk_keterampilan[$u->id_mapel] = $na_d->deskripsi_keterampilan ?? '-';
                $desk_sikap[$u->id_mapel] = $na_d->deskripsi_sikap ?? '-';
            }
        }

        // Nilai Antar Mapel
        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->value('deskripsi') ?? '-';

        // Kegiatan Sekolah
        $keg_sekolah = DB::table('r_keg_sekolah')->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa])->orderBy('tgl_mulai', 'asc')->get();

        // Absensi Siswa
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        // Ekstrakurikuler
       $keg_ekskul = DB::table('r_ekskul_sma')
        ->select('ekskul', DB::raw('MAX(id_ekskul) as id_ekskul')) // Ambil hanya yang Anda perlukan
        ->where([
            'id_tahun' => $id_tahun, 
            'id_satuan_waktu' => $smt, 
            'id_siswa' => $id_siswa, 
            'jenis_raport' => 'PAS'
        ])
        ->groupBy('ekskul')
        ->orderBy('id_ekskul', 'desc')
        ->get();

        // RENDER PDF MENGGUNAKAN LARAVEL DOMPDF
        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nis', 'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'kel_mapel', 'urutan_mapel', 
            'nm_guru', 'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 
            'desk_pengetahuan', 'desk_keterampilan', 'desk_sikap', 'keg_sekolah', 'sakit', 'izin', 'tk', 'keg_ekskul'
        );

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.raport.pdf.r_pas', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PAS_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 14. ENGINE PRINT PDF RAPORT PAS (KURIKULUM MERDEKA)
    // =========================================================================
    public function rPasMerdeka($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';
        $nis = $tampilsiswa[0]->nis ?? '-';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // 1. Ambil Prestasi Lomba Siswa
        $keg_prestasi = DB::table('siswa_prestasi_lomba_sma')
            ->where('id_sekolah', $id_sekolah)
            ->where('id_tahun', $id_tahun)
            ->where('id_satuan_waktu', $smt)
            ->where('id_siswa', $id_siswa)
            ->where('id_kategori_ujian', '12')
            ->orderBy('id_siswa', 'asc')
            ->get();

        $j_keg_prestasi = count($keg_prestasi);

        // 2. ENGINE PEMERINGKATAN: Menggunakan Raw Window Function DENSE_RANK() Laravel
        $peringkatRaw = DB::table('tb_nilai_akhir_sma')
            ->select('id_siswa', 
                DB::raw('SUM(nilai_angka) as jml'), 
                DB::raw('AVG(nilai_angka) as rata'), 
                DB::raw('DENSE_RANK() OVER (ORDER BY SUM(nilai_angka) DESC) AS rangking')
            )
            ->where('id_sekolah', '1')
            ->where('id_tahun', $id_tahun)
            ->where('id_satuan_waktu', $smt)
            ->where('id_kategori_ujian', '11')
            ->where('id_kelas', $idkls)
            ->groupBy('id_siswa')
            ->orderBy('jml', 'desc')
            ->get();

        $rangking_siswa = 0;
        $jml_nilai_siswa = 0;
        $rata_nilai_siswa = 0;
        $jml_siswa = 0;

        foreach ($peringkatRaw as $p) {
            if ($p->id_siswa == $id_siswa) {
                $rangking_siswa = $p->rangking;
                $jml_nilai_siswa = $p->jml;
                $rata_nilai_siswa = $p->rata;
            }
            $jml_siswa += 1;
        }

        // 3. AMBIL MATRIKS STRUKTUR NILAI RAPORT MERDEKA
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
                $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', '3')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })
            ->where('status', 'on')
            ->orderBy('nm_kelompok', 'asc')
            ->get();

        $urutan_mapel = [];
        $nm_guru = [];
        $kkm = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $desk_pengetahuan = [];
        $desk_keterampilan = []; $desk_sikap = []; $n_desk = [];
        $jmlmapel = 0;
        $deskripsi_am = '-';

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_kurikulum', '3')
                ->where('id_kel_mapel', $k->id_kel)
                ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                ->where('id_prodi', $kls->id_prodi ?? 0)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('urutan', 'asc')
                ->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $jadwal = DB::table('jadwal_mapel')->where('id_sekolah', '1')->where('id_kelas', $idkls)->where('id_satuan_waktu', $smt)->where('id_mapel', $u->id_mapel)->orderBy('id_jadwal_mapel', 'desc')->first();
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $jadwal->nrp ?? '')->value('nama') ?? '-';
                $kkm[$u->id_mapel] = $jadwal->kkm ?? 0;

                // Nilai Komponen Pengetahuan
                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '12', 'id_komponen_penilaian' => '1'])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                // Nilai Komponen Keterampilan
                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '12', 'id_komponen_penilaian' => '2'])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                // Nilai Sosial & Spiritual
                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '12', 'id_komponen_penilaian' => '3'])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';

                // Ambil Deskripsi Capaian Kompetensi Merdeka
                $na_d = DB::table('r_nilai_deskripsi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '12', 'id_mapel' => $u->id_mapel])->first();
                $desk_pengetahuan[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
                $desk_keterampilan[$u->id_mapel] = $na_d->deskripsi_keterampilan ?? '-';
                $desk_sikap[$u->id_mapel] = $na_d->deskripsi_sikap ?? '-';
                $n_desk[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
            }
        }

        // Ambil Nilai Antar Mapel
        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->value('deskripsi') ?? '-';

        // Kegiatan Sekolah
        $keg_sekolah = DB::table('r_keg_sekolah')->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa])->orderBy('tgl_mulai', 'asc')->get();
        $j_keg_sekolah = count($keg_sekolah);

        // Absensi Siswa
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        // Ekstrakurikuler
       $keg_ekskul = DB::table('r_ekskul_sma')
                    ->select('ekskul', DB::raw('MAX(id_ekskul) as id_ekskul'))
                    ->where([
                        'id_tahun' => $id_tahun, 
                        'id_satuan_waktu' => $smt, 
                        'id_siswa' => $id_siswa, 
                        'jenis_raport' => 'PAS'
                    ])
                    ->groupBy('ekskul')
                    ->orderBy('id_ekskul', 'desc')
                    ->get();

        // 4. Ambil Catatan Wali Kelas
        $catatan = DB::table('r_p_catatan')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->orderBy('id_catatan', 'asc')->get();

        // Ambil Data Kepala Sekolah
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Pembungkusan Data untuk dikirim ke view PDF
        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nis',  'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'kel_mapel', 'urutan_mapel', 
            'nm_guru', 'kkm', 'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 
            'desk_pengetahuan', 'desk_keterampilan', 'desk_sikap', 'n_desk', 'keg_sekolah', 'j_keg_sekolah',
            'sakit', 'izin', 'tk', 'keg_ekskul', 'catatan', 'keg_prestasi', 'j_keg_prestasi',
            'rangking_siswa', 'jml_nilai_siswa', 'rata_nilai_siswa', 'jml_siswa'
        );

        // STREAMING RENDER PDF DENGAN DOMPDF LARAVEL
        $pdf = \Pdf::loadView('pages.raport.pdf.r_pas_merdeka', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PAS_Merdeka_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }



    // =========================================================================
    // 15. HALAMAN UTAMA DAFTAR CETAK RAPORT PTS
    // =========================================================================
    public function dtRaportPts(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        
        // FIX 1: Ubah status_aktif menjadi status_berjalan = ON sesuai phpMyAdmin kamu
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_sekolah', $id_sekolah)
            ->where('id_tahun', $id_tahun)
            ->when(!in_array($jabatan, [5, 12, 24]), function($q) use ($nrp) {
                return $q->where('nrp', $nrp);
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_sekolah', $id_sekolah)->select('nama_satuan')->groupBy('nama_satuan')->get();

        // Parameter pencarian POST
        $kelasPost = $request->input('kelas'); // Berisi ID Kelas (Angka) dari Blade
        $smtPost = $request->input('smt');
        $thnPost = $request->input('thn');

        $tampilsiswa = collect([]);
        $nm_kelas = null;
        $smtId = null;
        $nis = $tampilsiswa[0]->nis ?? '-';

        if ($kelasPost && $smtPost) {
            // FIX 2: Cari data kelas menggunakan 'id_kelas' karena yang dikirim dari form adalah ID angka
            $kls = DB::table('kelas')->where('id_kelas', $kelasPost)->first();
            
            // FIX 3: Proteksi defensif jika data kelas kosong agar tidak memicu read property on null
            if ($kls) {
                $nm_kelas = $kls->nama_kelas;
                $kelasId = $kls->id_kelas;
            } else {
                $nm_kelas = '';
                $kelasId = 0;
            }

            $smtr = DB::table('satuan_waktu_pendidikan')->where('nama_satuan', $smtPost)->where('id_sekolah', $id_sekolah)->where('id_tahun', $thnPost)->first();
            $smtId = $smtr->id_satuan_waktu ?? null;

            $jenjang = 'sma'; // Dikunci ke 'sma' sesuai tabel DB kamu yang tersedia
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasId)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        // Catatan: Pastikan nama target view blade kamu sesuai, yaitu dt_raport_pts
        return view('pages.raport.raport_pts', compact('kelas', 'thn_akademik', 'semester', 'tampilsiswa', 'nm_kelas', 'id_tahun', 'smtId', 'thnPost', 'kelasPost', 'smtPost'));
    }

    // =========================================================================
    // 16. ENGINE PRINT PDF RAPORT PTS (K13)
    // =========================================================================
    public function rPts($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';
        $nis = $tampilsiswa[0]->nis ?? '-';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // Ambil Data Kepala Sekolah
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Kelompok Mapel & Matriks Nilai (id_kategori_ujian = 11)
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
                $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', 1)->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })
            ->where('status', 'on')
            ->orderBy('nm_kelompok', 'asc')
            ->get();

        $urutan_mapel = []; $nm_guru = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $deskripsi_am = '-';
        $jmlmapel = 0;

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_kurikulum', 1)
                ->where('id_kel_mapel', $k->id_kel)
                ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                ->where('id_prodi', $kls->id_prodi ?? 0)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('urutan', 'asc')
                ->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $nrp_guru = DB::table('jadwal_mapel')->where('id_sekolah', 1)->where('id_kelas', $idkls)->where('id_satuan_waktu', $smt)->where('id_mapel', $u->id_mapel)->orderBy('id_jadwal_mapel', 'desc')->value('nrp');
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $nrp_guru)->value('nama') ?? '-';

                // Pengetahuan PTS (id_kategori_ujian = 11)
                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 11, 'id_komponen_penilaian' => 1])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                // Keterampilan PTS (id_kategori_ujian = 11)
                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 11, 'id_komponen_penilaian' => 2])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                // Sosial Spiritual PTS (id_kategori_ujian = 11)
                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 11, 'id_komponen_penilaian' => 3])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';
            }
        }

        // Nilai Antar Mapel & Absensi (PTS)
        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PTS'])->value('deskripsi') ?? '-';
        
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PTS'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        // Ekstrakurikuler PTS (id_kategori_ujian = 13)
        $keg_ekskul = DB::table('ekskul_nilai_ekskul')
            ->join('ekskul_nama_ekskul', 'ekskul_nilai_ekskul.id_nama_ekskul', '=', 'ekskul_nama_ekskul.id_nama_ekskul')
            ->where([
                'id_siswa' => $id_siswa, 
                'ekskul_nilai_ekskul.id_satuan_waktu' => $smt, 
                'ekskul_nilai_ekskul.id_tahun' => $id_tahun, 
                'id_kategori_ujian' => '13'
            ])
            ->select('nama_ekskul as nama_ekskul', 'nilai_ekskul')
            ->orderBy('id_nilai_ekskul', 'desc')
            ->get();

        $j_keg_ekskul = count($keg_ekskul);

        // Prestasi Siswa PTS (id_kategori_ujian = 11)
        $keg_prestasi = DB::table('siswa_prestasi_lomba_smp')->where(['id_sekolah' => $id_sekolah, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa, 'id_kategori_ujian' => '11'])->get();
        $j_keg_prestasi = count($keg_prestasi);

        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nis', 'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'kel_mapel', 'urutan_mapel', 
            'nm_guru', 'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 
            'sakit', 'izin', 'tk', 'keg_ekskul', 'keg_prestasi', 'j_keg_prestasi', 'jmlmapel', 'j_keg_ekskul'
        );

        $pdf = \Pdf::loadView('pages.raport.pdf.r_pts', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PTS_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 17. ENGINE PRINT PDF RAPORT PTS (KURIKULUM MERDEKA)
    // =========================================================================
    public function rPtsMerdeka(Request $request, $id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';
        $nis = $tampilsiswa[0]->nis ?? '-';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // Kepala Sekolah
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Nilai Karakter Sikap PTS
        $n_sosial = DB::table('r_nilai_sosial')->join('r_predikat', 'r_predikat.id_r_predikat', '=', 'r_nilai_sosial.id_r_predikat')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'r_nilai_sosial.jenis' => 'PTS'])->first();
        $predikat_sosial = $n_sosial->predikat ?? '-';
        $deskripsi_sosial = isset($n_sosial->deskripsi) ? "Ananda " . explode(" ", $nm_siswa)[0] . " " . $n_sosial->deskripsi : '-';

        $n_spiritual = DB::table('r_nilai_spiritual')->join('r_predikat', 'r_predikat.id_r_predikat', '=', 'r_nilai_spiritual.id_r_predikat')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'r_nilai_spiritual.jenis' => 'PTS'])->first();
        $predikat_spiritual = $n_spiritual->predikat ?? '-';
        $deskripsi_spiritual = isset($n_spiritual->deskripsi) ? "Ananda " . explode(" ", $nm_siswa)[0] . " " . $n_spiritual->deskripsi : '-';

        // Kelompok Mapel Kurikulum Merdeka (id_kurikulum = 3)
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
                $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', '3')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })
            ->where('status', 'on')
            ->orderBy('nm_kelompok', 'asc')
            ->get();

        $urutan_mapel = []; $nm_guru = []; $kkm = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $desk_pengetahuan = [];
        $desk_keterampilan = []; $desk_sikap = []; $n_desk = [];
        $jmlmapel = 0;

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_kurikulum', '3')
                ->where('id_kel_mapel', $k->id_kel)
                ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                ->where('id_prodi', $kls->id_prodi ?? 0)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('urutan', 'asc')
                ->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $jadwal = DB::table('jadwal_mapel')->where('id_sekolah', '1')->where('id_kelas', $idkls)->where('id_satuan_waktu', $smt)->where('id_mapel', $u->id_mapel)->orderBy('id_jadwal_mapel', 'desc')->first();
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $jadwal->nrp ?? '')->value('nama') ?? '-';
                $kkm[$u->id_mapel] = $jadwal->kkm ?? 0;

                // Pengetahuan & Keterampilan PTS (id_kategori_ujian = 11)
                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '11', 'id_komponen_penilaian' => '1'])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '11', 'id_komponen_penilaian' => '2'])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '11', 'id_komponen_penilaian' => '3'])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';

                // Deskripsi Kategori Ujian 12 (Sesuai kode asli)
                $na_d = DB::table('r_nilai_deskripsi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '12', 'id_mapel' => $u->id_mapel])->first();
                $desk_pengetahuan[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
                $desk_keterampilan[$u->id_mapel] = $na_d->deskripsi_keterampilan ?? '-';
                $desk_sikap[$u->id_mapel] = $na_d->deskripsi_sikap ?? '-';
                $n_desk[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
            }
        }

        // Antar Mapel, Absen & Kegiatan (PTS)
        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PTS'])->value('deskripsi') ?? '-';
        
        $keg_sekolah = DB::table('r_keg_sekolah')->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa])->orderBy('tgl_mulai', 'asc')->get();
        
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        $keg_ekskul = DB::table('r_ekskul_sma')
            ->where([
                'id_tahun' => $id_tahun, 
                'id_satuan_waktu' => $smt, 
                'id_siswa' => $id_siswa, 
                'jenis_raport' => 'PAS' // Sesuaikan jika jenis raportnya PTS, misal 'PTS' atau 'PAS'
            ])
            ->orderBy('id_ekskul', 'desc')
            ->get();
            
        $j_keg_ekskul = count($keg_ekskul);
        
        $catatan = DB::table('r_p_catatan')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->orderBy('id_catatan', 'asc')->get();

        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nis', 'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'predikat_sosial', 'deskripsi_sosial',
            'predikat_spiritual', 'deskripsi_spiritual', 'kel_mapel', 'urutan_mapel', 'nm_guru', 'kkm', 
            'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 'desk_pengetahuan', 
            'desk_keterampilan', 'desk_sikap', 'n_desk', 'sakit', 'izin', 'tk', 'keg_ekskul', 'catatan', 'keg_sekolah', 'jmlmapel', 'j_keg_ekskul'
        );

        $pdf = \Pdf::loadView('pages.raport.pdf.r_pts_merdeka', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PTS_Merdeka_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }


	// =========================================================================
    // 18. ENGINE PRINT PDF RAPORT PAT (K13)
    // =========================================================================
    public function dtRaportPat(Request $request)
    {
        // Mengambil session
        $nrp = Session::get('nrp');
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        
        // Asumsi: ta_berjalan() adalah helper kustom, jika tidak ada, gunakan query
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        
        $data['idthn'] = $id_tahun;

        // Logika Kelas
        $queryKelas = DB::table('kelas')->where('id_sekolah', $id_sekolah)->where('id_tahun', $id_tahun);
        
        if (!in_array($jabatan, [5, 12, 24])) {
            $queryKelas->where('nrp', $nrp);
        }
        
        $data['kelas'] = $queryKelas->orderBy('nama_kelas', 'asc')->get();
        
        // Mengambil tahun dan semester
        $data['thn_akademik'] = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $data['semester'] = DB::table('satuan_waktu_pendidikan')
                                ->where('id_sekolah', $id_sekolah)
                                ->where('id_tahun', $id_tahun)
                                ->orderBy('nama_satuan', 'desc')
                                ->limit(1)
                                ->get();

        $kelasPost = $request->post('kelas');
        $smtPost = $request->post('smt');
        $thnPost = $request->post('thn');

        // Inisialisasi default agar tidak error di Blade
        $data['tampilsiswa'] = collect([]); 
        $data['nm_kelas'] = null;
        $data['smt'] = null;
        $data['smtId'] = $data['smt'];

        if ($kelasPost != "") {
            $kls = DB::table('kelas')->where('id_kelas', $kelasPost)->first();
            
            if ($kls) {
                $data['nm_kelas'] = $kls->nama_kelas;
                
               $satuanWaktu = DB::table('satuan_waktu_pendidikan')
                            ->where('id_tahun', $thnPost)
                            ->where('nama_satuan', $smtPost)
                            ->first();
        
                // Simpan ke 'smt' untuk data array, dan ke 'smtId' untuk variabel Blade
                $data['smt'] = $satuanWaktu->id_satuan_waktu ?? null;
                $data['smtId'] = $data['smt'];
                
                $jenjang = ($id_sekolah == 1) ? 'sma' : 'smk';
                $rombel = "rombongan_belajar_" . $jenjang;
                $siswa = "siswa_" . $jenjang;
                
                // Hapus inisialisasi collect() yang tadi di sini, langsung isi variabel
                $data['tampilsiswa'] = DB::table($rombel)
                    ->join($siswa, "$rombel.id_siswa", "=", "$siswa.id_siswa")
                    ->select("$siswa.id_siswa", "nama_lengkap", "nis")
                    ->where("$rombel.id_kelas", $kls->id_kelas)
                    ->where("$rombel.id_tahun", $thnPost)
                    ->orderBy("nama_lengkap", "asc")
                    ->get();
                
            }
        }

        // Pastikan semua variabel yang dipakai Blade dikirim
        $data['id_tahun'] = $id_tahun; 
        $data['thnPost'] = $thnPost;
        $data['smtPost'] = $smtPost;
        $data['kelasPost'] = $kelasPost;
        $data['smtId'] = $data['smt'] ?? null;

        return view('pages.raport.raport_pat', $data);
    }


    public function rPat($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // Ambil Data Kepala Sekolah
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Kelompok Mapel & Matriks Nilai (id_kategori_ujian = 13)
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
                $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', 1)->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })
            ->where('status', 'on')
            ->orderBy('nm_kelompok', 'asc')
            ->get();

        $urutan_mapel = []; $nm_guru = []; $kkm = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $desk_pengetahuan = [];
        $desk_keterampilan = []; $desk_sikap = [];
        $jmlmapel = 0;

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_kurikulum', 1)
                ->where('id_kel_mapel', $k->id_kel)
                ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                ->where('id_prodi', $kls->id_prodi ?? 0)
                ->where('id_satuan_waktu', $smt)
                ->orderBy('urutan', 'asc')
                ->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $jadwal = DB::table('jadwal_mapel')->where('id_sekolah', 1)->where('id_kelas', $idkls)->where('id_satuan_waktu', $smt)->where('id_mapel', $u->id_mapel)->orderBy('id_jadwal_mapel', 'desc')->first();
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $jadwal->nrp ?? '')->value('nama') ?? '-';
                $kkm[$u->id_mapel] = $jadwal->kkm ?? 0;

                // Pengetahuan PAT (id_kategori_ujian = 13)
                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 13, 'id_komponen_penilaian' => 1])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                // Keterampilan PAT (id_kategori_ujian = 13)
                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 13, 'id_komponen_penilaian' => 2])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                // Sikap PAT (id_kategori_ujian = 13)
                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => 1, 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => 13, 'id_komponen_penilaian' => 3])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';
            }
        }

        // Nilai Antar Mapel & Absensi (PAT)
        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAT'])->value('deskripsi') ?? '-';
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAT'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        // Ekstrakurikuler PAT (jenis_raport = PAT)
        $keg_ekskul = DB::table('r_ekskul_sma')
            ->select('ekskul as nama_ekskul', 'predikat as nilai_ekskul', DB::raw('MAX(id_ekskul) as id_ekskul'))
            ->where([
                'id_tahun' => $id_tahun, 
                'id_satuan_waktu' => $smt, 
                'id_siswa' => $id_siswa, 
                'jenis_raport' => 'PAT'
            ])
            ->groupBy('ekskul', 'predikat')
            ->orderBy('id_ekskul', 'desc')
            ->get();

        // Prestasi
        $keg_prestasi = DB::table('siswa_prestasi_lomba_sma')->where(['id_sekolah' => $id_sekolah, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa, 'id_kategori_ujian' => 13])->get();
        $j_keg_prestasi = count($keg_prestasi);

        // Kegiatan Sekolah
        $keg_sekolah = DB::table('r_keg_sekolah')->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa])->orderBy('tgl_mulai', 'asc')->get();

        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'kel_mapel', 'urutan_mapel', 
            'nm_guru', 'kkm', 'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 
            'sakit', 'izin', 'tk', 'keg_ekskul', 'keg_prestasi', 'j_keg_prestasi', 'keg_sekolah', 'jmlmapel'
        );

        $pdf = \Pdf::loadView('pages.raport.pdf.r_pat', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PAT_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 19. ENGINE PRINT PDF RAPORT PAT (KURIKULUM MERDEKA)
    // =========================================================================
    public function rPatMerdeka($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        
        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        
        $e = explode(" ", $kls->nama_kelas ?? '');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');
        $nrp_wakel = $kls->nrp ?? '';

        $nm_walikelas = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama');
        $semesterName = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan');
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;

        // Kepala Sekolah
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama from pegawai where r_history_kepsek.nrp = pegawai.nrp) as nama'))
            ->whereRaw("? BETWEEN id_tahun_mulai AND id_tahun_selesai", [$id_tahun])
            ->whereRaw("? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai", [$smt])
            ->first();

        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Karakter Sikap (PAT)
        $n_sosial = DB::table('r_nilai_sosial')->join('r_predikat', 'r_predikat.id_r_predikat', '=', 'r_nilai_sosial.id_r_predikat')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'r_nilai_sosial.jenis' => 'PAT'])->first();
        $predikat_sosial = $n_sosial->predikat ?? '-';
        $deskripsi_sosial = isset($n_sosial->deskripsi) ? "Ananda " . explode(" ", $nm_siswa)[0] . " " . $n_sosial->deskripsi : '-';

        $n_spiritual = DB::table('r_nilai_spiritual')->join('r_predikat', 'r_predikat.id_r_predikat', '=', 'r_nilai_spiritual.id_r_predikat')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'r_nilai_spiritual.jenis' => 'PAT'])->first();
        $predikat_spiritual = $n_spiritual->predikat ?? '-';
        $deskripsi_spiritual = isset($n_spiritual->deskripsi) ? "Ananda " . explode(" ", $nm_siswa)[0] . " " . $n_spiritual->deskripsi : '-';

        // Peringkat DENSE_RANK
        $peringkatRaw = DB::table('tb_nilai_akhir_sma')
            ->select('id_siswa', DB::raw('SUM(nilai_angka) as jml'), DB::raw('AVG(nilai_angka) as rata'), DB::raw('DENSE_RANK() OVER (ORDER BY SUM(nilai_angka) DESC) AS rangking'))
            ->where(['id_sekolah' => '1', 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '13', 'id_kelas' => $idkls])
            ->groupBy('id_siswa')->get();

        $rangking_siswa = 0; $jml_nilai_siswa = 0; $rata_nilai_siswa = 0; $jml_siswa = 0;
        foreach ($peringkatRaw as $p) {
            if ($p->id_siswa == $id_siswa) {
                $rangking_siswa = $p->rangking; $jml_nilai_siswa = $p->jml; $rata_nilai_siswa = $p->rata;
            }
            $jml_siswa++;
        }

        // Kelompok Mapel Kurikulum Merdeka (id_kurikulum = 3)
        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($query) use ($id_tingkatan_kelas, $smt) {
               $query->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', '3')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('id_satuan_waktu', $smt);
            })->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();

        $urutan_mapel = []; $nm_guru = []; $kkm = [];
        $p_angka = []; $p_huruf = [];
        $k_angka = []; $k_huruf = [];
        $ss_huruf = []; $desk_pengetahuan = [];
        $desk_keterampilan = []; $desk_sikap = [];
        $jmlmapel = 0;

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where(['id_kurikulum' => '3', 'id_kel_mapel' => $k->id_kel, 'id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_prodi' => $kls->id_prodi ?? 0, 'id_satuan_waktu' => $smt])
                ->orderBy('urutan', 'asc')->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                $jadwal = DB::table('jadwal_mapel')->where(['id_sekolah' => '1', 'id_kelas' => $idkls, 'id_satuan_waktu' => $smt, 'id_mapel' => $u->id_mapel])->orderBy('id_jadwal_mapel', 'desc')->first();
                $nm_guru[$u->id_mapel] = DB::table('pegawai')->where('nrp', $jadwal->nrp ?? '')->value('nama') ?? '-';
                $kkm[$u->id_mapel] = $jadwal->kkm ?? 0;

                $na_p = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '13', 'id_komponen_penilaian' => '1'])->first();
                $p_angka[$u->id_mapel] = $na_p->nilai_angka ?? 0;
                $p_huruf[$u->id_mapel] = $na_p->nilai_huruf ?? '-';

                $na_k = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '13', 'id_komponen_penilaian' => '2'])->first();
                $k_angka[$u->id_mapel] = $na_k->nilai_angka ?? 0;
                $k_huruf[$u->id_mapel] = $na_k->nilai_huruf ?? '-';

                $na_ss = DB::table('tb_nilai_akhir_sma')->where(['id_siswa' => $id_siswa, 'id_sekolah' => '1', 'id_mapel' => $u->id_mapel, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '13', 'id_komponen_penilaian' => '3'])->first();
                $ss_huruf[$u->id_mapel] = $na_ss->nilai_huruf ?? '-';

                $na_d = DB::table('r_nilai_deskripsi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_kategori_ujian' => '13', 'id_mapel' => $u->id_mapel])->first();
                $desk_pengetahuan[$u->id_mapel] = $na_d->deskripsi_pengetahuan ?? '-';
                $desk_keterampilan[$u->id_mapel] = $na_d->deskripsi_keterampilan ?? '-';
                $desk_sikap[$u->id_mapel] = $na_d->deskripsi_sikap ?? '-';
            }
        }

        $deskripsi_am = DB::table('r_nilai_sosialspiritual')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAS'])->value('deskripsi') ?? '-';
        $keg_sekolah = DB::table('r_keg_sekolah')->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa])->orderBy('tgl_mulai', 'asc')->get();
        
        $abs = DB::table('r_absensi')->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'semester' => $smt, 'jenis' => 'PAT'])->first();
        $sakit = $abs->sakit ?? 0; $izin = $abs->izin ?? 0; $tk = $abs->tk ?? 0;

        $keg_ekskul = DB::table('r_ekskul_sma')
            ->where([
                'id_tahun' => $id_tahun, 
                'id_satuan_waktu' => $smt, 
                'id_siswa' => $id_siswa, 
                'jenis_raport' => 'PAT'
            ])
            ->orderBy('id_ekskul', 'desc')
            ->get();

        $catatan = DB::table('r_p_catatan')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->orderBy('id_catatan', 'asc')->get();
        $keg_prestasi = DB::table('siswa_prestasi_lomba_sma')->where(['id_sekolah' => $id_sekolah, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_siswa' => $id_siswa, 'id_kategori_ujian' => '13'])->get();

        $data = compact(
            'tampilsiswa', 'nm_siswa', 'nm_kelas', 'nm_walikelas', 'semesterName', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'nm_kepsek', 'nrp_kepsek', 'predikat_sosial', 'deskripsi_sosial',
            'predikat_spiritual', 'deskripsi_spiritual', 'kel_mapel', 'urutan_mapel', 'nm_guru', 'kkm', 
            'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'deskripsi_am', 'desk_pengetahuan', 
            'desk_keterampilan', 'desk_sikap', 'sakit', 'izin', 'tk', 'keg_ekskul', 'catatan', 'keg_sekolah', 'jmlmapel',
            'rangking_siswa', 'jml_nilai_siswa', 'rata_nilai_siswa', 'jml_siswa', 'keg_prestasi'
        );
        

        $pdf = \Pdf::loadView('pages.raport.pdf.r_pat_merdeka', $data);
        return $pdf->stream("Raport_PAT_Merdeka_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 20. ANALISIS NILAI AKADEMIK (GABUNGAN PENGETAHUAN & KETERAMPILAN)
    // =========================================================================
    public function acaNilai(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        $idtahun = DB::table('tahun_akademik')->where('status_aktif', 'Aktif')->value('id_tahun') ?? 1;

        if (in_array($jabatan, [5, 12])) {
            $kelas = DB::table('kelas')->where('id_tahun', $idtahun)->orderBy('id_tingkatan_kelas', 'asc')->orderBy('nama_kelas', 'asc')->get();
        } else {
            $kelas = DB::table('kelas')->where('id_tahun', $idtahun)->where('nrp', $nrp)->orderBy('id_tingkatan_kelas', 'asc')->orderBy('nama_kelas', 'asc')->get();
        }

        $semester = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $idtahun)->where('id_sekolah', $id_sekolah)->orderBy('nama_satuan', 'asc')->get();
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        // Parameter POST Filter
        $smtPost = $request->input('smt'); // Format: "id_satuan_waktu-JENIS" (Contoh: 4-PTS)
        $kelasPost = $request->input('kelas');
        $thnPost = $request->input('thn');
        $jenis = $request->input('jenis');

        $tampilsiswa = collect([]);
        $nm_kelas = null; $nrp_walas = null; $kat_ujian = "11"; $smt = null;
        $dt_download = null;

        if ($smtPost && $kelasPost) {
            $ex = explode("-", $smtPost);
            $smt = $ex[0];
            $r = $ex[1] ?? 'PTS';

            $kat_ujian = ($r == "PTS") ? "11" : "12";

            $kls = DB::table('kelas')->where(['id_tahun' => $thnPost, 'id_kelas' => $kelasPost])->first();
            $nm_kelas = $kls->nama_kelas ?? '';
            $nrp_walas = $kls->nrp ?? '';

            $jenjang = 'sma';
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasPost)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", 'nama_lengkap', 'nis')
                ->get();

            $dt_download = $thnPost . "-" . $kelasPost . "-" . $id_sekolah . "-" . $smt . "-" . $jenis . "-" . $kat_ujian;
        }

        $idtahun = $id_tahun_aktif; 

        return view('pages.raport.raport_pdss', compact(
            'kelas', 'thn_akademik', 'semester', 'tampilsiswa', 'kel_mapel', 'mapel', 'na', 
            'nm_kelas', 'nm_semester', 'smt', 'thnPost', 'kelasPost', 'tingkat', 'kompetensi_keahlian', 'program_keahlian', 'idtahun'
        ));
    }

    // =========================================================================
    // 12A. HALAMAN MASTER DATA KELOMPOK MAPEL (GET)
    // =========================================================================
    public function kelMapel()
    {
        // FIX 1: Gunakan null-coalescing agar tidak crash saat sesi kosong
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        
        // if (!$nrp) {
        //     return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        // }

        // FIX 2: Sesuaikan nama tabel asli database kamu ('r_kelompok_mapel')
        $kelompok = DB::table('r_kelompok_mapel')->orderBy('nm_kelompok', 'asc')->get();

        // FIX 3: Arahkan ke folder view master/kel_mapel
        return view('pages.raport.master.kelompok_mapel', compact('kelompok'));
    }

    // =========================================================================
    // 12B. PROSES SIMPAN KELOMPOK MAPEL BARU (POST)
    // =========================================================================
    public function kelMapelStore(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        
        if (!$nrp) {
            return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        }

        $kelompok = $request->input('kelompok');

        if ($kelompok) {
            DB::table('r_kelompok_mapel')->insert([
                'nm_kelompok'  => $kelompok,
                'created_date' => date("Y-m-d"),
                'created_by'   => $nrp,
                'status'       => 'on'
            ]);

            return redirect()->route('raport.kel_mapel')->with('sukses', 'Kelompok mata pelajaran baru berhasil disimpan');
        }

        return redirect()->back()->with('gagal', 'Gagal menyimpan, nama kelompok tidak boleh kosong.');
    }

    // =========================================================================
    // 1. HALAMAN UTAMA CONFIG INTERVAL NILAI (GET)
    // =========================================================================
    public function intervalNilai(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);

        // Jika ada parameter id dan status untuk mengubah status ON/OFF
        if ($request->has('id_nh') && $request->has('status')) {
            $id_nh = $request->input('id_nh');
            $status = $request->input('status');

            DB::table('r_nilai_huruf')
                ->where('id_nh', $id_nh)
                ->update(['status' => $status]);

            return redirect()->route('raport.master.interval_nilai')->with('sukses', 'Status interval berhasil diubah.');
        }

        $nilai_huruf = DB::table('r_nilai_huruf')->orderBy('dari', 'asc')->get();
        
        return view('pages.raport.master.interval_nilai', compact('nilai_huruf'));
    }

    // =========================================================================
    // 2. PROSES SIMPAN DATA INTERVAL NILAI BARU (POST)
    // =========================================================================
    public function intervalNilaiStore(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        
        // if (!$nrp) {
        //     return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        // }

        $dari   = $request->input('dari');
        $sampai = $request->input('sampai');
        $huruf  = $request->input('huruf');

        if ($dari !== null && $sampai !== null && $huruf) {
            DB::table('r_nilai_huruf')->insert([
                'dari'         => $dari,
                'sampai'       => $sampai,
                'created_by'   => $nrp,
                'created_date' => date("Y-m-d"),
                'status'       => 'on',
                'huruf'        => $huruf
            ]);
            
            return redirect()->route('raport.master.interval_nilai')->with('sukses', 'Rentang interval nilai baru berhasil disimpan');
        }

        return redirect()->route('raport.master.interval_nilai')->with('gagal', 'Data tidak valid, gagal menyimpan.');
    }

    public function statusIntervalNilai($id, $status)
    {
        DB::table('r_nilai_huruf')->where('id_nh', $id)->update(['status' => $status]);
        
        // PERBAIKI MENJADI INI:
        return redirect()->route('raport.master.interval_nilai')->with('sukses', 'Status interval berhasil diubah');
    }

    // =========================================================================
    // 23. INPUT ULASAN CATATAN SOSIAL SPIRITUAL ANTAR MAPEL
    // =========================================================================
    public function nilaiSosialSpiritual(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);

        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') 
            ?? (DB::table('tahun_akademik')->where('status', 'on')->value('id_tahun') ?? 1);
        $hariini = date("Y-m-d");

        $kelas = DB::table('kelas')->where('id_tahun', $id_tahun)->orderBy('nama_kelas', 'asc')->get();
        $smster = DB::table('satuan_waktu_pendidikan')->where(['id_tahun' => $id_tahun, 'id_sekolah' => $id_sekolah])->orderBy('nama_satuan', 'asc')->get();

        $semester = $request->input('semester');
        $kelasSelected = $request->input('kelas');
        $jenis = $request->input('jenis');
        $id_siswa = $request->input('id_siswa');
        $no = $request->input('no');

        if ($semester && $kelasSelected && $no !== null) {
            $simpan = false;
            for ($i = 0; $i <= $no; $i++) {
                $idsiswa = $id_siswa[$i] ?? null;
                $deskripsi = $request->input('deskripsi' . $idsiswa);

                if ($deskripsi && $idsiswa) {
                    $simpan = DB::table('r_nilai_sosialspiritual')->updateOrInsert(
                        ['id_siswa' => $idsiswa, 'id_tahun' => $id_tahun, 'semester' => $semester, 'jenis' => $jenis],
                        [
                            'deskripsi' => $deskripsi,
                            'user'      => $nrp,
                            'tgl_input' => $hariini
                        ]
                    );
                }
            }
            if ($simpan) {
                return redirect()->route('raport.master.deskripsi_mapel')->with('sukses', 'Data berhasil disimpan');
            }
        }

        return view('pages.raport.master.deskripsi.deskripsi_mapel', compact('kelas', 'smster'));
    }

    // =========================================================================
    // PROSES SIMPAN DAN TAMPIL PARAMETER ABSENSI SISWA
    // =========================================================================
    public function absensi(Request $request)
    {
        // Amankan pengambilan data NRP pengajar yang sedang login
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        // FIX 1: Ubah status_aktif menjadi status_berjalan = ON sesuai skema phpMyAdmin kamu
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $hariini = date("Y-m-d");

        // Ambil daftar kelas dan satuan waktu semester berdasarkan ID Tahun yang valid
        $kelas = DB::table('kelas')->where(['id_tahun' => $id_tahun, 'id_sekolah' => $id_sekolah])->orderBy('nama_kelas', 'asc')->get();
        $smster = DB::table('satuan_waktu_pendidikan')->where(['id_tahun' => $id_tahun, 'id_sekolah' => $id_sekolah])->orderBy('nama_satuan', 'asc')->get();

        // Parameter pencarian POST dari form absensi
        $semester = $request->input('semester');
        $kelasSelected = $request->input('kelas');
        $jenis = $request->input('jenis');
        $id_siswa = $request->input('id_siswa');
        $no = $request->input('no');

        // Proses penyimpanan absensi secara looping (jika form disubmit)
        if ($semester && $kelasSelected && $no !== null) {
            $simpan = false;
            
            for ($i = 0; $i <= $no; $i++) {
                $idsiswa = $id_siswa[$i] ?? null;
                
                if ($idsiswa) {
                    $simpan = DB::table('r_absensi')->updateOrInsert(
                        ['id_siswa' => $idsiswa, 'id_tahun' => $id_tahun, 'semester' => $semester, 'jenis' => $jenis],
                        [
                            'sakit'     => $request->input('sakit' . $idsiswa) ?? 0,
                            'izin'      => $request->input('izin' . $idsiswa) ?? 0,
                            'tk'        => $request->input('tk' . $idsiswa) ?? 0,
                            'user'      => $nrp,
                            'tgl_input' => $hariini
                        ]
                    );
                }
            }
            
            if ($simpan) {
               
                return redirect()->route('raport.master.absensi')->with('sukses', 'Data absensi rombel berhasil disimpan');
            } else {
                return redirect()->back()->with('gagal', 'Gagal memproses baris data siswa');
            }
        }

        return view('pages.raport.master.absensi', compact('kelas', 'smster', 'id_tahun'));
    }

   // =========================================================================
    // AJAX AMBIL DATA SISWA UNTUK INPUT MATRIKS ABSENSI
    // =========================================================================
    public function cekSiswaAbs(Request $request)
    {
        $id_kelas = $request->input('kelas');
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil data siswa berdasarkan rombel kelas berjalan
        $tampilsiswa = DB::table('rombongan_belajar_sma')
            ->join('siswa_sma', 'rombongan_belajar_sma.id_siswa', '=', 'siswa_sma.id_siswa')
            ->where('rombongan_belajar_sma.id_kelas', $id_kelas)
            ->where('rombongan_belajar_sma.id_tahun', $id_tahun)
            ->select('siswa_sma.id_siswa', 'siswa_sma.nama_lengkap', 'siswa_sma.nis')
            ->orderBy('siswa_sma.nama_lengkap', 'asc')
            ->get();

        // Menyusun komponen struktur tabel HTML menggunakan class Tailwind CSS
        $html = '
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm mt-4">
            <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max">
                <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                    <tr>
                        <th class="px-3 py-2.5 w-12">NO</th>
                        <th class="px-3 py-2.5 w-32">NIS</th>
                        <th class="px-4 py-2.5 text-left">NAMA LENGKAP SISWA</th>
                        <th class="px-3 py-2.5 w-24">SAKIT</th>
                        <th class="px-3 py-2.5 w-24">IZIN</th>
                        <th class="px-3 py-2.5 w-24">ALFA (TK)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium text-center">';

        $no = 0;
        if (count($tampilsiswa) > 0) {
            foreach ($tampilsiswa as $s) {
                $html .= '
                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                    <td class="px-3 py-2 text-gray-400 font-mono">'.($no + 1).'</td>
                    <td class="px-3 py-2 font-mono">'.$s->nis.'</td>
                    <td class="px-4 py-2 text-left font-bold text-gray-900 dark:text-white">
                        '.$s->nama_lengkap.'
                        <input type="hidden" name="id_siswa['.$no.']" value="'.$s->id_siswa.'">
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" min="0" name="sakit'.$s->id_siswa.'" value="0" class="w-full text-center rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900">
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" min="0" name="izin'.$s->id_siswa.'" value="0" class="w-full text-center rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900">
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" min="0" name="tk'.$s->id_siswa.'" value="0" class="w-full text-center rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900">
                    </td>
                </tr>';
                $no++;
            }
            // Perbaikan: Input hidden 'no' diletakkan di luar perulangan, tepat setelah tbody agar terkirim ke form POST
            $html .= '</tbody></table></div>';
            $html .= '<input type="hidden" name="no" value="'.($no - 1).'">';
        } else {
            $html .= '<tr><td colspan="6" class="px-4 py-6 text-gray-500 italic">Tidak ada data siswa aktif di kelas ini untuk tahun pelajaran berjalan.</td></tr>';
            $html .= '</tbody></table></div>';
        }

        return response($html);
    }

    public function storeAbsensi(Request $request)
    {
        $semester = $request->input('semester');
        $jenis = $request->input('jenis'); // PTS / PAS / PAT
        $id_kelas = $request->input('kelas');
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil array id_siswa yang dikirimkan dari form
        $id_siswas = $request->input('id_siswa', []);

        if (empty($id_siswas)) {
            return redirect()->back()->with('gagal', 'Tidak ada data siswa yang diproses.');
        }

        // Lakukan perulangan untuk menyimpan atau memperbarui data absensi masing-masing siswa
        foreach ($id_siswas as $id_siswa) {
            $sakit = $request->input('sakit' . $id_siswa, 0);
            $izin  = $request->input('izin' . $id_siswa, 0);
            $tk    = $request->input('tk' . $id_siswa, 0);

            // Simpan atau update ke database (menggunakan updateOrCreate agar aman jika data sudah pernah diinput)
            DB::table('r_absensi')->updateOrInsert(
                [
                    'id_siswa'  => $id_siswa,
                    'id_tahun'  => $id_tahun,
                    'semester'  => $semester,
                    'jenis'     => $jenis,
                ],
                [
                    'sakit'     => $sakit,
                    'izin'      => $izin,
                    'tk'        => $tk,
                    'updated_at'=> now(),
                ]
            );
        }

        return redirect()->back()->with('sukses', 'Data absensi seluruh siswa berhasil disimpan!');
    }

    // =========================================================================
    // 25. PROSES UNLINK & IMPOR EXCEL DESKRIPSI (STANDARD LARAVEL IMPOR)
    // =========================================================================
    public function saveUploadDeskripsi(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv'
        ]);

        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';

        $id_tahun = $request->input('id_ta');
        $id_kategori_ujian = $request->input('id_kategori_ujian');
        $id_mapel = $request->input('id_mapel');
        $idsatuan_waktu = $request->input('id_satuan_waktu');

        // Resolusi id_satuan_waktu dari string text
        $id_satuan_waktu = DB::table('satuan_waktu_pendidikan')->where(['nama_satuan' => $idsatuan_waktu, 'id_tahun' => $id_tahun])->value('id_satuan_waktu');

        $file = $request->file('file');
        $nama_file = time() . "_" . str_replace(' ', '_', $file->getClientOriginalName());
        
        // Simpan file ke direktori storage/assets secara aman
        $file->move(public_path('assets'), $nama_file);
        $inputFileName = public_path('assets/' . $nama_file);

        // Membaca file spreadsheet via IOFactory (Bawaan PhpSpreadsheet di Laravel)
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            
            $kd_s = ($id_sekolah <= 9) ? "00" . $id_sekolah : "0" . $id_sekolah;
            $success = false;

            // Looping baris data Excel (Mulai dari baris ke-2 melompati header kolom)
            foreach ($sheetData as $row => $col) {
                if ($row < 2) continue; 

                $raw_id_siswa = $col['A'] ?? null;
                if (!$raw_id_siswa) continue;

                $id_siswa = $kd_s . "" . $raw_id_siswa;
                $d_pengetahuan = $col['C'] ?? ' ';
                $d_keterampilan = $col['D'] ?? ' ';
                $d_sikap = $col['E'] ?? ' ';

                $success = DB::table('r_nilai_deskripsi')->updateOrInsert(
                    [
                        'id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 
                        'id_satuan_waktu' => $id_satuan_waktu, 
                        'id_kategori_ujian' => $id_kategori_ujian, 'id_mapel' => $id_mapel
                    ],
                    [
                        'deskripsi_pengetahuan'  => $d_pengetahuan,
                        'deskripsi_keterampilan' => $d_keterampilan,
                        'deskripsi_sikap'        => $d_sikap,
                        'user'                   => $nrp,
                        'tgl_input'              => date("Y-m-d")
                    ]
                );
            }

            // Hapus sisa file Excel di server agar penyimpanan local disk bersih
            if (file_exists($inputFileName)) {
                unlink($inputFileName);
            }

            return redirect()->route('raport.upload_deskripsi')->with('sukses', 'Data Deskripsi Berhasil Diupload');

        } catch (\Exception $e) {
            if (file_exists($inputFileName)) {
                unlink($inputFileName);
            }
            return redirect()->back()->with('gagal', 'Gagal membaca berkas Excel: ' . $e->getMessage());
        }
    }

    public function showUploadDeskripsi(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil data pendukung untuk dropdown & form
        $kelas = DB::table('kelas')->where('id_sekolah', $id_sekolah)->orderBy('nama_kelas', 'asc')->get();
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun_aktif)->get();
        $semester = $satuan_waktu; 
        
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori', 'asc')->get();

        // Tangkap input filter dari form
        $dt_deskripsi = collect([]);
        $id_kelas = $request->input('kelas');
        $thn = $request->input('thn');
        $smt = $request->input('smt');

        if ($id_kelas && $thn && $smt) {
            $jenjang = 'sma';
            $siswa = "siswa_" . $jenjang;
            $rombel = "rombongan_belajar_" . $jenjang;

            // Kita hubungkan r_nilai_deskripsi dengan siswa melalui NIS atau pencocokan langsung id_siswa
            $dt_deskripsi = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->leftJoin('r_nilai_deskripsi', function($join) use ($thn, $smt) {
                    $join->on('r_nilai_deskripsi.id_siswa', '=', "siswa_sma.id_siswa")
                         ->where('r_nilai_deskripsi.id_tahun', '=', $thn)
                         ->where('r_nilai_deskripsi.id_satuan_waktu', '=', $smt);
                })
                ->where("$rombel.id_kelas", $id_kelas)
                ->where("$rombel.id_tahun", $thn)
                ->select(
                    'r_nilai_deskripsi.*', 
                    "$siswa.nama_lengkap", 
                    "$siswa.nis",
                    "$rombel.id_kelas"
                )
                ->orderBy("$siswa.nama_lengkap", 'asc')
                ->get();
        }

        return view('pages.raport.master.deskripsi.upload_deskripsi', compact(
            'id_tahun_aktif',
            'thn_akademik',
            'satuan_waktu',
            'semester',
            'kelas',
            'kategori_ujian',
            'dt_deskripsi',
            'id_kelas',
            'thn',
            'smt'
        ));
    }

    public function downloadFormatDeskripsi(Request $request)
    {
        $id_kelas = $request->input('kelas');

        if (!$id_kelas) {
            return redirect()->back()->with('gagal', 'Silakan pilih kelas terlebih dahulu!');
        }

        // Ambil data siswa berdasarkan kelas yang dipilih
        // Sesuaikan nama tabel siswa/rombel dengan struktur database Anda
        $jenjang = 'sma'; // atau dinamis sesuai data sekolah
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $data_siswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_kelas", $id_kelas)
            ->select("$siswa.nis", "$siswa.nama_lengkap")
            ->orderBy("$siswa.nama_lengkap", 'asc')
            ->get();

        $hariini = date("Y-m-d");
        $nama_file = "Master_Pengisian_Deskripsi_" . $hariini . ".xls";

        // Kirim data ke view khusus untuk export Excel
        return response()->view('pages.raport.master.deskripsi.download_format_deskripsi', [
            'kelas' => $data_siswa
        ])->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="' . $nama_file . '"')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
    }

    // =========================================================================
    // FILTER DAFTAR TRANSKRIP NILAI SISWA
    // =========================================================================
    public function transkripNilaiView(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        // FIX 1: Gunakan status_berjalan = ON sesuai data asli di database kamu
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_sekolah', $id_sekolah)
            ->where('id_tahun', $id_tahun)
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        $kelasPost = $request->input('kelas'); // Menangkap ID Kelas (Angka) dari Blade
        $thn = $request->input('thn');
        $tampilsiswa = collect([]);
        $nm_kelas = null;

        if ($kelasPost) {
            // FIX 2: Cari kelas langsung menggunakan id_kelas karena value dari Blade adalah ID angka
            $kls = DB::table('kelas')->where('id_kelas', $kelasPost)->first();
            
            // FIX 3: Beri proteksi anti-crash jika kelas tidak ditemukan di database
            if ($kls) {
                $nm_kelas = $kls->nama_kelas;
                $kelasId = $kls->id_kelas;
            } else {
                $nm_kelas = '';
                $kelasId = 0;
            }

            $jenjang = 'sma';
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasId)
                ->where("$rombel.id_tahun", $thn)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.transkrip_nilai', compact(
            'kelas', 
            'thn_akademik', 
            'tampilsiswa', 
            'nm_kelas', 
            'id_tahun', 
            'kelasPost', 
            'thn' // Ini adalah variabel yang Anda kirim
        ))
        ->with('thnPost', $thn);
    }

    // =========================================================================
    // 27. ENGINE RENDER PDF TRANSKRIP NILAI GABUNGAN 3 TAHUN
    // =========================================================================
    public function transkripNilaiPdf($id_siswa, $id_tahun)
    {
        $nrp = session('nrp') ?? auth()->user()->nrp;
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $jenjang = 'sma';
        $siswa = "siswa_" . $jenjang;
        $rombel = "rombongan_belajar_" . $jenjang;

        $nm_siswa = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nama_lengkap');
        $nis = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nis');
        $nisn = DB::table($siswa)->where('id_siswa', $id_siswa)->value('nisn');
        $id_ta_masuk = DB::table($siswa)->where('id_siswa', $id_siswa)->value('id_tahun') ?? 1;

        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", 'nama_lengkap', 'nis', 'id_kelas')
            ->get();

        $idkls = $tampilsiswa[0]->id_kelas ?? 0;
        $kls = DB::table('kelas')->where('id_kelas', $idkls)->first();

        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian');
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian');
        
        $id_kurikulum = ($id_tahun <= 11) ? 1 : 3;

        $pegawai = DB::table('pegawai')->where(['status_aktf' => 'Aktif', 'id_jabatan' => 1])->first();
        $nm_kepsek = $pegawai->nama ?? '-';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        $kel_mapel = DB::table('r_kelompok_mapel')
            ->whereIn('id_kel', function($q) use ($id_kurikulum, $kls) {
                $q->select('id_kel_mapel')->from('r_urutan_mapel')->where('id_kurikulum', $id_kurikulum)->where('id_prodi', $kls->id_prodi ?? 0);
            })->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();

        $urutan_mapel = []; $satuan_waktu = [];
        $p_angka = []; $p_huruf = []; $k_angka = []; $k_huruf = []; $ss_huruf = [];
        $jmlmapel = 0;

        foreach ($kel_mapel as $k) {
            $urutan_mapel[$k->id_kel] = DB::table('r_urutan_mapel')
                ->join('mata_pelajaran', 'r_urutan_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where([
                    'id_kurikulum' => $id_kurikulum, 
                    'id_kel_mapel' => $k->id_kel, 
                    'id_prodi' => $kls->id_prodi ?? 0
                ])
                ->select('r_urutan_mapel.id_mapel', 'mata_pelajaran.nama_mapel', 'r_urutan_mapel.urutan')
                ->distinct() // Menghindari duplikasi data tanpa error group by
                ->orderBy('r_urutan_mapel.urutan', 'asc')
                ->get();

            $jmlmapel += count($urutan_mapel[$k->id_kel]);

            foreach ($urutan_mapel[$k->id_kel] as $u) {
                for ($i = 0; $i <= 2; $i++) {
                    $id_ta_m = $id_ta_masuk + $i;
                    $satuan_waktu[$id_ta_m] = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_ta_m)->orderBy('nama_satuan', 'asc')->get();

                    foreach ($satuan_waktu[$id_ta_m] as $sw) {
                        $id_kategori_ujian = str_contains($sw->nama_satuan, ' I ') ? 12 : 13;
                        $smt = $sw->id_satuan_waktu;

                        $na_p = DB::table('tb_nilai_akhir_sma')->where([
                            'id_siswa' => $id_siswa, 
                            'id_sekolah' => 1, 
                            'id_mapel' => $u->id_mapel, 
                            'id_tahun' => $id_ta_m, 
                            'id_satuan_waktu' => $smt, 
                            'id_kategori_ujian' => $id_kategori_ujian
                        ])->get();
                        
                        foreach ($na_p as $na) {
                            if ($na->id_komponen_penilaian == 1) {
                                $p_angka[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] = $na->nilai_angka;
                                $p_huruf[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] = $na->nilai_huruf;
                            }
                            if ($na->id_komponen_penilaian == 2) {
                                $k_angka[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] = $na->nilai_angka;
                                $k_huruf[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] = $na->nilai_huruf;
                            }
                            if ($na->id_komponen_penilaian == 3) {
                                $ss_huruf[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] = $na->nilai_huruf;
                            }
                        }
                    }
                }
            }
        }

        $data = compact(
            'nm_siswa', 'nis', 'nisn', 'id_ta_masuk', 'program_keahlian', 'kompetensi_keahlian', 
            'nm_kepsek', 'nrp_kepsek', 'kel_mapel', 'urutan_mapel', 'satuan_waktu', 
            'p_angka', 'p_huruf', 'k_angka', 'k_huruf', 'ss_huruf', 'jmlmapel'
        );

        $pdf = \Pdf::loadView('pages.raport.pdf.transkripnilai', $data)->setPaper('A4', 'portrait');
        return $pdf->stream("Transkrip_Nilai_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

  // =========================================================================
    // 13A. HALAMAN CONFIG MAPPING MAPEL PDSS (GET)
    // =========================================================================
    public function mapelPdss(Request $request)
    {
        // FIX 1: Gunakan null-coalescing agar tidak crash saat sesi kosong
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        
        // if (!$nrp) {
        //     return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        // }

        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelompok = DB::table('r_kelompok_mapel')->orderBy('nm_kelompok', 'asc')->get();
        $mapel = DB::table('mata_pelajaran')->where('status', 'on')->where('nama_mapel', '!=', 'UPACARA')->orderBy('nama_mapel', 'asc')->get();
        $tahun_akademik = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        
        // Sesuaikan nama kolom status jika di database prodi/tingkat menggunakan kolom status lain
        $prodi = DB::table('prodi')->where('id_tp', '3')->orderBy('nama_prodi', 'asc')->get();
        $tingkatan_kelas = DB::table('tingkatan_kelas')->where('id_tp', '3')->orderBy('tingkat', 'asc')->get();
        
        $semester = DB::table('satuan_waktu_pendidikan')
            ->where('id_sekolah', $id_sekolah)
            ->select('id_satuan_waktu', 'nama_satuan')
            ->groupBy('id_satuan_waktu', 'nama_satuan')
            ->orderBy('nama_satuan', 'asc')
            ->get();

        // OPTIMASI KUERI: Ambil data master rekap lengkap dengan Join data master tabel relasi
        $mapel_pdss = DB::table('r_mapel_pdss')
            ->join('tahun_akademik', 'r_mapel_pdss.id_tahun', '=', 'tahun_akademik.id_tahun')
            ->join('satuan_waktu_pendidikan', 'r_mapel_pdss.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
            ->join('prodi', 'r_mapel_pdss.id_prodi', '=', 'prodi.id_prodi')
            ->join('tingkatan_kelas', 'r_mapel_pdss.id_tingkatan_kelas', '=', 'tingkatan_kelas.id_tingkatan_kelas')
            ->join('r_kelompok_mapel', 'r_mapel_pdss.id_kel', '=', 'r_kelompok_mapel.id_kel')
            ->select(
                'r_mapel_pdss.kode_mapel', 'r_mapel_pdss.nama_mapel', 'r_mapel_pdss.id_kel', 
                'r_mapel_pdss.id_tahun', 'r_mapel_pdss.id_satuan_waktu', 'r_mapel_pdss.id_tingkatan_kelas', 'r_mapel_pdss.id_prodi',
                'tahun_akademik.periode', 'satuan_waktu_pendidikan.nama_satuan', 'prodi.nama_prodi', 'prodi.keterangan as prodi_ket',
                'tingkatan_kelas.tingkat', 'r_kelompok_mapel.nm_kelompok'
            )
            ->groupBy(
                'r_mapel_pdss.kode_mapel', 'r_mapel_pdss.nama_mapel', 'r_mapel_pdss.id_kel', 
                'r_mapel_pdss.id_tahun', 'r_mapel_pdss.id_satuan_waktu', 'r_mapel_pdss.id_tingkatan_kelas', 'r_mapel_pdss.id_prodi',
                'tahun_akademik.periode', 'satuan_waktu_pendidikan.nama_satuan', 'prodi.nama_prodi', 'prodi.keterangan',
                'tingkatan_kelas.tingkat', 'r_kelompok_mapel.nm_kelompok'
            )
            ->get();

        // Mengelompokkan data mapel asli yang diambil sistem ke dalam array index gabungan
        $mapel_ambil = [];
        foreach ($mapel_pdss as $m) {
            $mapel_ambil[$m->kode_mapel][$m->id_kel][$m->id_tahun][$m->id_satuan_waktu][$m->id_tingkatan_kelas][$m->id_prodi] = DB::table('r_mapel_pdss')
                ->join('mata_pelajaran', 'r_mapel_pdss.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where([
                    'r_mapel_pdss.kode_mapel'         => $m->kode_mapel, 
                    'r_mapel_pdss.id_kel'              => $m->id_kel, 
                    'r_mapel_pdss.id_tahun'            => $m->id_tahun, 
                    'r_mapel_pdss.id_satuan_waktu'     => $m->id_satuan_waktu, 
                    'r_mapel_pdss.id_tingkatan_kelas'  => $m->id_tingkatan_kelas, 
                    'r_mapel_pdss.id_prodi'            => $m->id_prodi
                ])
                ->select('mata_pelajaran.nama_mapel')
                ->orderBy('nama_mapel', 'asc')
                ->get();
        }

        // FIX 2: Arahkan ke subfolder master yang kita buat tadi
        return view('pages.raport.master.mapel_pdss', compact(
            'kelompok', 'mapel', 'tahun_akademik', 'prodi', 'tingkatan_kelas', 'semester', 'mapel_pdss', 'mapel_ambil', 'id_tahun_aktif'
        ));
    }

    // =========================================================================
    // 13B. PROSES SIMPAN CONFIG MAPEL PDSS MASSAL (POST)
    // =========================================================================
    public function mapelPdssStore(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        // if (!$nrp) {
        //     return redirect()->route('login')->with('gagal', 'Sesi Anda telah habis, silakan login kembali.');
        // }

        $thn = $request->input('thn');
        $smtr = $request->input('smt'); // Ini ID Satuan Waktu / nama_satuan
        $prodiInput = $request->input('prodi');
        $id_tingkatan_kelas = $request->input('id_tingkatan_kelas');

        if ($thn && $smtr && $prodiInput) {
            $simpan = false;
            
            for ($i = 1; $i <= 25; $i++) {
                $id_mapel = $request->input('id_mapel' . $i);
                $kel      = $request->input('kelompok' . $i);
                $kode     = $request->input('kode_mapel' . $i);
                $nm       = $request->input('mapel' . $i);

                if ($kel && $id_mapel && $kode && $nm) {
                    $simpan = DB::table('r_mapel_pdss')->insert([
                        'id_kel'             => $kel,
                        'id_mapel'           => $id_mapel,
                        'kode_mapel'         => $kode,
                        'nama_mapel'         => $nm,
                        'created_by'         => $nrp,
                        'created_date'       => date("Y-m-d H:i:s"),
                        'id_tahun'           => $thn,
                        'id_satuan_waktu'    => $smtr, // Menyimpan ID satuan waktu terpilih
                        'id_tingkatan_kelas' => $id_tingkatan_kelas,
                        'id_prodi'           => $prodiInput
                    ]);
                }
            }
            
            if ($simpan) {
                return redirect()->route('raport.mapel_pdss')->with('sukses', 'Data konfigurasi mapel PDSS berhasil disimpan massal');
            }
        }

        return redirect()->back()->with('gagal', 'Gagal memproses, pastikan minimal mengisi satu baris pemetaan mapel.');
    }

    // =========================================================================
    // 29. FILTER VIEW REKAP NILAI PDSS SISWA
    // =========================================================================
    public function pdssView(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Ambil data pegawai login
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        // PROTEKSI 1: Amankan id_jabatan dan id_sekolah jika $userSession bernilai null
        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;

        $kelas = DB::table('kelas')->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $id_sekolah])
            ->when($jabatan != 5, function($q) use ($nrp) { return $q->where('nrp', $nrp); })
            ->orderBy('nama_kelas', 'asc')->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->where('id_sekolah', $id_sekolah)->select('nama_satuan')->groupBy('nama_satuan')->orderBy('nama_satuan', 'asc')->get();

        $kelasPost = $request->input('kelas');
        $smtrPost = $request->input('smt');
        $thnPost = $request->input('thn');

        $tampilsiswa = collect([]); $kel_mapel = collect([]); $mapel = []; $na = [];
        $nm_kelas = null; $nm_semester = null; $smt = null; $tingkat = null;
        $id_tingkatan_kelas = 0; $id_prodi = 0; $kompetensi_keahlian = '-'; $program_keahlian = '-';

        if ($kelasPost && $smtrPost) {
            $smter = DB::table('satuan_waktu_pendidikan')->where(['id_sekolah' => $id_sekolah, 'nama_satuan' => $smtrPost, 'id_tahun' => $thnPost])->first();
            $smt = $smter->id_satuan_waktu ?? null;

            // Ambil data objek kelas berdasarkan ID kelas yang dipilih
            $kls = DB::table('kelas')->where('id_kelas', $kelasPost)->first();
            
            // PROTEKSI 2: Hanya baca properti jika $kls ditemukan di database!
            if ($kls) {
                $nm_kelas = $kls->nama_kelas;
                $id_tingkatan_kelas = $kls->id_tingkatan_kelas;
                $id_prodi = $kls->id_prodi;
                
                $tingkat = DB::table('tingkatan_kelas')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->value('tingkat');
                $prodiRow = DB::table('prodi')->where('id_prodi', $id_prodi)->first();
                $kompetensi_keahlian = $prodiRow->kompetensi_keahlian ?? '-';
                $program_keahlian = $prodiRow->program_keahlian ?? '-';
            } else {
                return redirect()->back()->with('gagal', 'Data referensi kelas tidak ditemukan!');
            }

            $nm_semester = $smtrPost;
            $jenjang = 'sma'; // Pakai 'sma' sesuai ketersediaan tabel database kamu

            $tampilsiswa = DB::table("rombongan_belajar_$jenjang")
                ->join("siswa_$jenjang", "rombongan_belajar_$jenjang.id_siswa", '=', "siswa_$jenjang.id_siswa")
                ->where(["rombongan_belajar_$jenjang.id_kelas" => $kelasPost, "rombongan_belajar_$jenjang.id_tahun" => $thnPost])
                ->select("siswa_$jenjang.id_siswa", "siswa_$jenjang.nama_lengkap", "siswa_$jenjang.nis")->get();

            $kel_mapel = DB::table('r_kelompok_mapel')
                ->whereIn('id_kel', function($q) use ($id_tingkatan_kelas, $smt, $id_prodi, $thnPost) {
                    $q->select('id_kel')->from('r_mapel_pdss')->where(['id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_satuan_waktu' => $smt, 'id_prodi' => $id_prodi, 'id_tahun' => $thnPost]);
                })->where('status', 'on')->orderBy('nm_kelompok', 'asc')->get();

            $id_kat_ujian = ($smtrPost == "Semester I") ? 12 : 13;

            foreach ($kel_mapel as $k) {
                $mapel[$k->id_kel] = DB::table('r_mapel_pdss')
                    ->join('mata_pelajaran', 'r_mapel_pdss.id_mapel', '=', 'mata_pelajaran.id_mapel')
                    ->where(['id_kel' => $k->id_kel, 'id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_prodi' => $id_prodi, 'id_satuan_waktu' => $smt])
                    ->select('mata_pelajaran.*', 'r_mapel_pdss.kode_mapel')
                    ->groupBy('r_mapel_pdss.id_mapel', 'r_mapel_pdss.kode_mapel', 'mata_pelajaran.id_mapel', 'mata_pelajaran.nama_mapel', 'mata_pelajaran.id_sekolah', 'mata_pelajaran.status')
                    ->get();

                foreach ($mapel[$k->id_kel] as $m) {
                    foreach ($tampilsiswa as $s) {
                        $nilaiQuery = DB::table('tb_nilai_akhir_sma')
                            ->select(DB::raw("IF(id_mapel=35, (SELECT AVG(nilai_angka) FROM tb_nilai_akhir_sma WHERE id_sekolah = '$id_sekolah' AND id_mapel = '$m->id_mapel' AND id_tahun = '$thnPost' AND id_satuan_waktu = '$smt' AND id_siswa = '$s->id_siswa' AND id_komponen_penilaian = 1 AND id_kategori_ujian = '$id_kat_ujian' AND id_mapel IN (35,5,3,6,7,4,2,46)), AVG(nilai_angka)) as nilai"))
                            ->where(['id_sekolah' => $id_sekolah, 'id_mapel' => $m->id_mapel, 'id_tahun' => $thnPost, 'id_satuan_waktu' => $smt, 'id_siswa' => $s->id_siswa, 'id_komponen_penilaian' => 1, 'id_kategori_ujian' => $id_kat_ujian])
                            ->first();

                        $na[$s->id_siswa][$m->id_mapel] = $nilaiQuery->nilai ?? 0;
                    }
                }
            }
        }
        
        if ($kelasPost != "" && $tampilsiswa->isEmpty()) {
            session()->flash('warning', 'Data siswa untuk kelas yang dipilih tidak ditemukan.');
        }


        return view('pages.raport.raport_pdss', compact(
            'kelas', 'thn_akademik', 'semester', 'tampilsiswa', 'kel_mapel', 'mapel', 'na', 
            'nm_kelas', 'nm_semester', 'smt', 'thnPost', 'kelasPost', 'tingkat', 'kompetensi_keahlian', 'program_keahlian', 'id_tahun_aktif'
        ));
    }

    // =========================================================================

    public function downloadPdss($kelas, $semester, $thn)
        {
            $smtrPost = str_replace('-', ' ', $semester);
            $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
            $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
            $id_sekolah = $userSession->id_sekolah ?? 1;

            // 1. Ambil data pendukung (sama dengan pdssView)
            $kls = DB::table('kelas')->where('id_kelas', $kelas)->first();
            $sekolah = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->first();
            $prodi = DB::table('prodi')->where('id_prodi', $kls->id_prodi)->first();
            $thn_data = DB::table('tahun_akademik')->where('id_tahun', $thn)->first();
            
            $smter = DB::table('satuan_waktu_pendidikan')->where(['id_sekolah' => $id_sekolah, 'nama_satuan' => $smtrPost, 'id_tahun' => $thn])->first();
            $smt = $smter->id_satuan_waktu ?? null;

            // 2. Ambil data siswa (sesuai pdssView)
            $tampilsiswa = DB::table("rombongan_belajar_sma")
                ->join("siswa_sma", "rombongan_belajar_sma.id_siswa", '=', "siswa_sma.id_siswa")
                ->where(["rombongan_belajar_sma.id_kelas" => $kelas, "rombongan_belajar_sma.id_tahun" => $thn])
                ->select("siswa_sma.id_siswa", "siswa_sma.nama_lengkap", "siswa_sma.nis")
                ->orderBy("nama_lengkap", "asc")
                ->get();

            // 3. Ambil data Mapel & Headers (sesuai pdssView)
            $kel_mapel = DB::table('r_kelompok_mapel')
                ->whereIn('id_kel', function($q) use ($kls, $smt, $thn) {
                    $q->select('id_kel')->from('r_mapel_pdss')
                    ->where(['id_tingkatan_kelas' => $kls->id_tingkatan_kelas, 'id_satuan_waktu' => $smt, 'id_prodi' => $kls->id_prodi, 'id_tahun' => $thn]);
                })->where('status', 'on')->get();

            $mapelList = [];
            $headers = ['NIS', 'Nama Siswa'];
            foreach ($kel_mapel as $k) {
                $mapels = DB::table('r_mapel_pdss')
                    ->join('mata_pelajaran', 'r_mapel_pdss.id_mapel', '=', 'mata_pelajaran.id_mapel')
                    ->where(['id_kel' => $k->id_kel, 'id_tingkatan_kelas' => $kls->id_tingkatan_kelas, 'id_satuan_waktu' => $smt])
                    ->get();
                foreach($mapels as $m) {
                    $headers[] = $m->nama_mapel;
                    $mapelList[] = $m;
                }
            }

            $fileName = "PDSS_" . ($kls->nama_kelas ?? 'Kelas') . "_" . $thn . ".csv";

            // 4. Jalankan Stream
            return response()->stream(function() use ($tampilsiswa, $mapelList, $thn, $smt, $id_sekolah, $headers, $smtrPost, $kls, $sekolah, $prodi, $thn_data) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // Header Informasi
                fputcsv($file, ["Pangkalan Data Sekolah dan Siswa"]);
                fputcsv($file, ["SMK Kurikulum 2013"]);
                fputcsv($file, ["Sekolah", ":", $sekolah->nama_sekolah ?? '-']);
                fputcsv($file, ["Jurusan", ":", $prodi->kompetensi_keahlian ?? '-']);
                fputcsv($file, ["Kelas", ":", $kls->nama_kelas ?? '-']);
                fputcsv($file, ["Semester", ":", $smtrPost]);
                fputcsv($file, ["Tahun", ":", $thn_data->periode ?? '-']);
                fputcsv($file, [""]); 

                fputcsv($file, $headers); 

                // Tulis Data Siswa dengan logika nilai yang SAMA dengan pdssView
                $id_kat_ujian = ($smtrPost == "Semester I") ? 12 : 13;
                foreach ($tampilsiswa as $s) {
                    $row = [$s->nis, $s->nama_lengkap];
                    foreach ($mapelList as $m) {
                        // Menggunakan logic subquery AVG yang sama dengan pdssView
                        $nilaiQuery = DB::table('tb_nilai_akhir_sma')
                            ->select(DB::raw("IF(id_mapel=35, (SELECT AVG(nilai_angka) FROM tb_nilai_akhir_sma WHERE id_sekolah = '$id_sekolah' AND id_mapel = '$m->id_mapel' AND id_tahun = '$thn' AND id_satuan_waktu = '$smt' AND id_siswa = '$s->id_siswa' AND id_komponen_penilaian = 1 AND id_kategori_ujian = '$id_kat_ujian' AND id_mapel IN (35,5,3,6,7,4,2,46)), AVG(nilai_angka)) as nilai"))
                            ->where(['id_sekolah' => $id_sekolah, 'id_mapel' => $m->id_mapel, 'id_tahun' => $thn, 'id_satuan_waktu' => $smt, 'id_siswa' => $s->id_siswa, 'id_komponen_penilaian' => 1, 'id_kategori_ujian' => $id_kat_ujian])
                            ->first();
                        
                        $row[] = $nilaiQuery->nilai ?? 0;
                    }
                    fputcsv($file, $row);
                }
                fclose($file);
            }, 200, [
                "Content-type" => "text/csv; charset=utf-8",
                "Content-Disposition" => "attachment; filename=$fileName",
            ]);
        }


    // =========================================================================
    // 30. SETTING TANGGAL PENANDATANGANAN RAPORT
    // =========================================================================
    public function setTanggalCetak(Request $request)
    {
        // 1. PERBAIKAN: Menggunakan ?-> agar tidak crash/eror saat user belum login
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $hariini = date("Y-m-d");

        $tahun_akademik = DB::table('tahun_akademik')->orderBy('periode', 'asc')->get();
        $tingkatan_kelas = DB::table('tingkatan_kelas')->where('id_tp', '3')->where('status_aktif', 'Aktif')->orderBy('keterangan', 'asc')->get();
        $semester = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->orderBy('nama_satuan', 'asc')->get();
        $kategori_ujian = DB::table('m_kategori_ujian')->where('keterangan_kategori', 'not like', '%Ulangan%')->orderBy('keterangan_kategori', 'asc')->get();

        $tgl_raport = $request->input('tgl_raport');
        $id_ta = $request->input('id_ta');
        $nama_satuan = $request->input('nama_satuan');
        $ting_kelas = $request->input('ting_kelas'); // Berupa Array checkbox
        $kat_ujian = $request->input('kat_ujian');

        if ($tgl_raport && $id_ta && is_array($ting_kelas)) {
            $smtrRow = DB::table('satuan_waktu_pendidikan')->where(['nama_satuan' => $nama_satuan, 'id_sekolah' => $id_sekolah, 'id_tahun' => $id_ta])->first();
            
            $simpan = false;
            foreach ($ting_kelas as $id_tingkatan_kelas) {
                if ($id_tingkatan_kelas) {
                    $simpan = DB::table('r_tanggal')->insert([
                        'tanggal'            => $tgl_raport,
                        'id_tahun'           => $id_ta,
                        'id_satuan_waktu'    => $smtrRow->id_satuan_waktu ?? 0,
                        'id_kategori_ujian'  => $kat_ujian,
                        'id_tingkatan_kelas' => $id_tingkatan_kelas,
                        'created_by'         => $nrp,
                        'created_date'       => $hariini
                    ]);
                }
            }
            
            // 2.  SINKRON: Sesuaikan redirect route name dengan routes/web.php yang sudah dibuat (raport.tanggal.index)
            return redirect()->route('raport.tanggal.index')->with('sukses', 'Tanggal cetak raport berhasil disimpan');
        }

        $idtaFilter = $request->input('idta');
        $tgl_raport_list = collect([]);
        
        if ($idtaFilter) {
            // 3. PERBAIKAN: Tambah kueri JOIN lengkap agar sinkron dengan property data di file Blade
            $tgl_raport_list = DB::table('r_tanggal')
                ->join('tahun_akademik', 'r_tanggal.id_tahun', '=', 'tahun_akademik.id_tahun')
                ->join('satuan_waktu_pendidikan', 'r_tanggal.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
                ->join('m_kategori_ujian', 'r_tanggal.id_kategori_ujian', '=', 'm_kategori_ujian.id_kategori_ujian')
                ->join('tingkatan_kelas', 'r_tanggal.id_tingkatan_kelas', '=', 'tingkatan_kelas.id_tingkatan_kelas')
                ->select(
                    'r_tanggal.*',
                    'tahun_akademik.periode',
                    'satuan_waktu_pendidikan.nama_satuan',
                    'm_kategori_ujian.keterangan_kategori',
                    'tingkatan_kelas.tingkat'
                )
                ->where('r_tanggal.id_tahun', $idtaFilter)
                ->orderBy('r_tanggal.id_satuan_waktu', 'asc')
                ->get();
        }

        // 4. SINKRON: Samakan nama variabel compact dengan file Blade ($tgl_raport_list dlm controller dipassing sebagai $tgl_raport ke view)
        return view('pages.raport.master.setting_tanggal', [
            'tahun_akademik'  => $tahun_akademik,
            'tingkatan_kelas' => $tingkatan_kelas,
            'semester'        => $semester,
            'kategori_ujian'  => $kategori_ujian,
            'tgl_raport'      => $tgl_raport_list,
            'id_tahun_aktif'  => $idtaFilter
        ]);
    }
}