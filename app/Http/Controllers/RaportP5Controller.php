<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf; // 🟢 Menggunakan DomPDF Laravel untuk stream cetak PDF biner

class RaportP5Controller extends Controller
{
    /**
     * 🟢 CONSTRUCTOR MIDDLEWARE PROTEKSI LOGIN
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * 🟢 1. MANAJEMEN MASTER UTAMA DATA PROJEK (GET/POST)
     */
    public function projek(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);

        // Aksi Simpan Data Dinamis Masal jika Request berupa POST
        if ($request->isMethod('post')) {
            $tingkat = $request->input('tingkat');
            $id_array = $request->input('id') ?? [];

            $simpan = false;
            foreach ($id_array as $jml) {
                $projek = $request->input('projek' . $jml);
                $deskripsi = $request->input('deskripsi' . $jml);

                if (!empty($projek) && !empty($deskripsi)) {
                    $simpan = DB::table('rp_projek')->insert([
                        'id_tingkatan_kelas' => $tingkat,
                        'projek'             => $projek,
                        'deskripsi_lengkap'  => $deskripsi, 
                        'status'             => 'on',
                        'created_date'       => Carbon::now(),
                        'created_by'         => $nrp,
                        'update_by'          => null, 
                        'update_date'        => null  
                    ]);
                }
            }

            // 🟢 REDIRECT AMAN: Kembali ke halaman utama tanpa membawa parameter status
            return redirect()->route('raport_P5.master.project.projek')
                ->with('sukses', 'Data master projek berhasil disimpan');
        }

        // Tampilan Mode Fetch Data GET biasa
        $tingkatan = DB::table('tingkatan_kelas')->where('id_tp', '3')->orderBy('tingkat', 'asc')->get();
        
        $projek = DB::table('rp_projek')
            ->select(
                'rp_projek.id_projek',
                'rp_projek.id_tingkatan_kelas',
                'rp_projek.projek',
                'rp_projek.deskripsi as deskripsi_lengkap', 
                'rp_projek.status',
                DB::raw('(SELECT keterangan FROM tingkatan_kelas WHERE id_tingkatan_kelas = rp_projek.id_tingkatan_kelas) as tingkat')
            )
            ->orderBy('id_tingkatan_kelas', 'asc')
            ->orderBy('id_projek', 'asc')
            ->get();

        return view('pages.raport_P5.master.project.projek', compact('tingkatan', 'projek'));
    }

    /**
     * 🟢 AKSI SWITCH TOGGLE STATUS DATA PROJEK (AKTIF/NON-AKTIF)
     */
    public function statusProjek($id, $status)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        
        DB::table('rp_projek')->where('id_projek', $id)->update([
            'status'      => $status,
            'update_by'   => $nrp,
            'update_date' => Carbon::today()->toDateString()
        ]);

        // 🟢 REDIRECT AMAN: Lempar kembali ke halaman utama projek biasa
        return redirect()->route('raport_P5.master.project.projek')
            ->with('sukses', 'Status parameter projek berhasil diubah');
    }

    /**
     * 🟢 3. MANAJEMEN MASTER DATA TEMA PROJEK (GET/POST)
     */
    public function tema(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);

        if ($request->isMethod('post')) {
            $id_projek = $request->input('id_projek');
            $id_array  = $request->input('id') ?? [];

            $simpan = false;
            foreach ($id_array as $jml) {
                $tema = $request->input('tema' . $jml);

                if (!empty($tema)) {
                    $simpan = DB::table('rp_tema')->insert([
                        'id_projek'    => $id_projek,
                        'tema'         => $tema,
                        'status'       => 'on',
                        'created_date' => Carbon::now(),
                        'created_by'   => $nrp,
                        'update_by'    => null, // 🟢 AMAN: Tangkal error MySQL 1364
                        'update_date'  => null
                    ]);
                }
            }

            // 🟢 PERBAIKAN: Dialihkan ke rute index master tema yang tepat
            return redirect()->route('raport_P5.master.tema.tema')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data master tema berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        $projek = DB::table('rp_projek')
            ->select('rp_projek.*', DB::raw('(SELECT keterangan FROM tingkatan_kelas WHERE id_tingkatan_kelas = rp_projek.id_tingkatan_kelas) as tingkat'))
            ->where('status', 'on')
            ->orderBy('id_tingkatan_kelas', 'asc')
            ->orderBy('id_projek', 'asc')
            ->get();

        $tema = DB::table('rp_tema')
            ->select(
                'rp_tema.*',
                DB::raw('(SELECT keterangan FROM tingkatan_kelas WHERE id_tingkatan_kelas IN (SELECT id_tingkatan_kelas FROM rp_projek WHERE id_projek = rp_tema.id_projek)) as tingkat'),
                DB::raw('(SELECT projek FROM rp_projek WHERE id_projek = rp_tema.id_projek) as projek')
            )
            ->orderBy('id_projek', 'asc')
            ->orderBy('id_tema', 'asc')
            ->get();

        return view('pages.raport_P5.master.tema.tema', compact('projek', 'tema'));
    }

    /**
     * 🟢 AKSI SWITCH TOGGLE STATUS DATA TEMA
     */
    public function statusTema($id, $status)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        
        DB::table('rp_tema')->where('id_tema', $id)->update([
            'status'      => $status,
            'update_by'   => $nrp,
            'update_date' => Carbon::today()->toDateString()
        ]);

        // 🟢 PERBAIKAN: Dialihkan ke rute index master tema yang tepat
        return redirect()->route('raport_P5.master.tema.tema')->with('sukses', 'Status parameter tema berhasil diperbarui');
    }

    /**
     * 🟢 MANAJEMEN MASTER DATA SUB-TEMA PROJEK (GET/POST)
     */
    public function subtema(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);

        if ($request->isMethod('post')) {
            $id_tema  = $request->input('id_tema');
            $id_array = $request->input('id') ?? [];

            $simpan = false;
            foreach ($id_array as $jml) {
                $subtema = $request->input('subtema' . $jml);

                if (!empty($subtema)) {
                    $simpan = DB::table('rp_subtema')->insert([
                        'id_tema'      => $id_tema,
                        'subtema'      => $subtema,
                        'status'       => 'on',
                        'created_date' => Carbon::now(),
                        'created_by'   => $nrp,
                        'update_by'    => null, // 🟢 AMAN: Tangkal error MySQL 1364
                        'update_date'  => null
                    ]);
                }
            }

            // 🟢 PERBAIKAN: Dialihkan ke rute index master sub-tema yang tepat
            return redirect()->route('raport_P5.master.subtema')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data master sub-tema berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        $tema = DB::table('rp_tema')
            ->select(
                'rp_tema.*',
                DB::raw('(SELECT keterangan FROM tingkatan_kelas WHERE id_tingkatan_kelas IN (SELECT id_tingkatan_kelas FROM rp_projek WHERE id_projek = rp_tema.id_projek)) as tingkat'),
                DB::raw('(SELECT projek FROM rp_projek WHERE id_projek = rp_tema.id_projek) as projek')
            )
            ->where('status', 'on')
            ->orderBy('id_projek', 'asc')
            ->orderBy('id_tema', 'asc')
            ->get();

        $subtema = DB::table('rp_subtema')
            ->select(
                'rp_subtema.*',
                DB::raw('(SELECT keterangan FROM tingkatan_kelas WHERE id_tingkatan_kelas IN (SELECT id_tingkatan_kelas FROM rp_projek WHERE id_projek IN (SELECT id_projek FROM rp_tema WHERE id_tema = rp_subtema.id_tema))) as tingkat'),
                DB::raw('(SELECT projek FROM rp_projek WHERE id_projek IN (SELECT id_projek FROM rp_tema WHERE id_tema = rp_subtema.id_tema)) as projek'),
                DB::raw('(SELECT tema FROM rp_tema WHERE id_tema = rp_subtema.id_tema) as tema')
            )
            ->orderBy('id_tema', 'asc')
            ->orderBy('id_subtema', 'asc')
            ->get();

        return view('pages.raport_P5.master.tema.subtema', compact('tema', 'subtema'));
    }

    /**
     * 🟢 AKSI SWITCH TOGGLE STATUS DATA SUB-TEMA
     */
    public function statusSubsubtema($id, $status)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        
        DB::table('rp_subtema')->where('id_subtema', $id)->update([
            'status'      => $status,
            'update_by'   => $nrp,
            'update_date' => Carbon::today()->toDateString()
        ]);

        // 🟢 PERBAIKAN: Dialihkan ke rute index master sub-tema yang tepat
        return redirect()->route('raport_P5.master.tema.subtema')->with('sukses', 'Status parameter sub-tema berhasil diperbarui');
    }

    /**
     * 🟢 7. MANAJEMEN MASTER DATA KRITERIA PENILAIAN (GET/POST)
     */
    public function kriteria(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);

        // Aksi eksekusi simpan data jika form disubmit (POST)
        if ($request->isMethod('post')) {
            $kriteria = $request->input('kriteria');

            if (!empty($kriteria)) {
                $simpan = DB::table('rp_kriteria')->insert([
                    'kriteria'     => $kriteria,
                    'status'       => 'on',
                    'created_date' => Carbon::now(),
                    'created_by'   => $nrp
                ]);

                // 🟢 PERBAIKAN: Ubah alias rute ke raport_P5 agar sinkron dengan web.php kamu
                return redirect()->route('raport_P5.master.kriteria')
                    ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data master kriteria berhasil disimpan' : 'Silahkan mencoba kembali !!!');
            }
        }

        // Ambil list data master kriteria (GET)
        $kriteria = DB::table('rp_kriteria')->orderBy('id_kriteria', 'asc')->get();
        
        // 🟢 PERBAIKAN: Sesuaikan nama folder view ke raport_P5 agar seragam
        return view('pages.raport_P5.master.kriteria', compact('kriteria'));
    }

    /**
     * 🟢 8. AKSI SWITCH TOGGLE STATUS DATA KRITERIA (ON/OFF)
     */
    public function statusKriteria($id, $status)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        
        DB::table('rp_kriteria')->where('id_kriteria', $id)->update([
            'status'      => $status,
            'update_by'   => $nrp,
            'update_date' => Carbon::today()->toDateString()
        ]);

        // 🟢 PERBAIKAN: Ubah redirect target rute ke raport_P5
        return redirect()->route('raport_P5.master.kriteria')
            ->with('sukses', 'Status capaian kriteria berhasil diperbarui');
    }

	/**
     * 1. DATA INPUTAN TRANSAKSI CATATAN PROSES PROJEK (GET/POST)
     */
    public function catatanproses(Request $request)
    {
        // Ambil NRP dari session atau Guard Auth Laravel
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan    = $user->id_jabatan ?? null;
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $hariini    = Carbon::today()->toDateString();

        // 🟢 1. PROSES SIMPAN / UPDATE MASSAL (METODE POST)
        if ($request->isMethod('post') && $request->has('idsiswa')) {
            $semester  = $request->input('semester');
            $id_projek = $request->input('id_projek');
            $idsiswa   = $request->input('idsiswa') ?? [];

            $simpan = false;
            foreach ($idsiswa as $id_siswa) {
                $catatan = $request->input('catatan' . $id_siswa);

                // Hanya proses field catatan yang diisi oleh guru
                if (!empty($id_siswa) && !empty($catatan)) {
                    // Menggunakan updateOrInsert untuk mencegah duplikasi data rekap jika di-submit ulang
                    $simpan = DB::table('rp_catatan')->updateOrInsert(
                        [
                            'id_siswa'        => $id_siswa,
                            'id_tahun'        => $id_tahun,
                            'id_satuan_waktu' => $semester,
                            'id_projek'       => $id_projek,
                        ],
                        [
                            'catatan'         => $catatan,
                            'created_date'    => $hariini,
                            'created_by'      => $nrp
                        ]
                    );
                }
            }

            // ⚠️ DIUBAH: Redirect disesuaikan ke alias rute grup raport_P5 kamu yang aktif
            return redirect()->route('raport_P5.catatan_proses')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data catatan proses berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        // 🟢 2. PROSES AMBIL DATA & FILTER TAMPILAN (METODE GET)
        $thn = $request->input('thn');
        $smt = $request->input('smt');
        
        $catatan = collect();
        $ta = $thn; 
        $sa = $smt;

        // Deteksi tabel dinamis siswa berdasarkan jenjang unit sekolah (siswa_sma, siswa_smk, dll)
        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        $siswa_table = "siswa_" . strtolower($jenjang);

        if (!empty($thn) && !empty($smt)) {
            $id_satuan = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', 'like', '%' . $smt . '%')
                ->where('id_tahun', $thn)
                ->value('id_satuan_waktu') ?? 0;

            // Deteksi nama tabel rombongan belajar yang benar sesuai jenjang (contoh: rombongan_belajar_sma)
            $rombel_table = 'rombongan_belajar_' . strtolower($jenjang);
            
            // Fallback jika tabel pendaftaran_xxx tidak ada, kita gunakan rombongan_belajar atau abaikan join kelas jika tidak wajib
            $tabel_relasi_kelas = Schema::hasTable($rombel_table) ? $rombel_table : null;

            $query = DB::table('rp_catatan')
                ->select(
                    'rp_catatan.*',
                    "{$siswa_table}.nis",
                    "{$siswa_table}.nama_lengkap",
                    'kelas.nama_kelas', 
                    'rp_projek.projek'  
                )
                ->join($siswa_table, "{$siswa_table}.id_siswa", '=', 'rp_catatan.id_siswa')
                ->leftJoin('rp_projek', 'rp_projek.id_projek', '=', 'rp_catatan.id_projek');

            // Lakukan join ke kelas jika tabel rombongan belajar/pendaftaran tersedia
            if ($tabel_relasi_kelas) {
                $query->leftJoin($tabel_relasi_kelas, function($join) use ($siswa_table, $tabel_relasi_kelas, $thn) {
                        $join->on("{$tabel_relasi_kelas}.id_siswa", '=', "{$siswa_table}.id_siswa")
                             ->where("{$tabel_relasi_kelas}.id_tahun", '=', $thn);
                    })
                    ->leftJoin('kelas', 'kelas.id_kelas', '=', "{$tabel_relasi_kelas}.id_kelas");
            } else {
                // Fallback jika tabel relasi rombel tidak ada, join langsung ke kelas jika ada kolom id_kelas di siswa/catatan
                $query->leftJoin('kelas', 'kelas.id_kelas', '=', "{$siswa_table}.id_kelas");
            }

            $catatan = $query->where('rp_catatan.id_tahun', $thn)
                ->where('rp_catatan.id_satuan_waktu', $id_satuan)
                ->orderBy("{$siswa_table}.nama_lengkap", 'asc')
                ->get();
        }

        // Ambil daftar rombel berdasarkan otentikasi hak akses Musyrif / Wali Kelas
        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, [5, 6, 8, 10, 22]), function($query) use ($nrp) {
                return $query->where(function($q) use ($nrp) {
                    $q->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
                });
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        // Persiapan data dropdown pendukung form bingan
        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '-';
        $thn_akademik  = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu  = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->orderBy('nama_satuan', 'asc')->get();
        $semester      = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->value('id_satuan_waktu');

        return view('pages.raport_P5.catatan.catatan_proses', compact(
            'id_tahun', 'thn_pelajaran', 'thn_akademik', 'satuan_waktu', 'kelas', 'catatan', 'ta', 'sa', 'semester'
        ));

    }
    /**
     * 2. AJAX ENDPOINT: GET SISWA & PROJEK BERDASARKAN KELAS
     */
    public function cekkelas(Request $request)
    {
        $kelas = $request->input('kelas');
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        
        $rombel_table = "rombongan_belajar_" . strtolower($jenjang);
        $siswa_table  = "siswa_" . strtolower($jenjang);

        $tampilsiswa = DB::table($rombel_table)
            ->select("{$siswa_table}.id_siswa", "{$siswa_table}.nama_lengkap", "{$siswa_table}.nis")
            ->join($siswa_table, "{$siswa_table}.id_siswa", '=', "{$rombel_table}.id_siswa")
            ->where("{$rombel_table}.id_kelas", $kelas)
            ->where("{$rombel_table}.id_tahun", $id_tahun)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $id_tingkatan_kelas = DB::table('kelas')->where('id_kelas', $kelas)->value('id_tingkatan_kelas');
        $projek = DB::table('rp_projek')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('status', 'on')->orderBy('id_projek', 'asc')->get();

        return view('pages.raport_projek.partials.cekkelas', compact('tampilsiswa', 'projek'));
    }

    /**
     * 3. DATA INPUTAN TRANSAKSI PENILAIAN PROJEK (GET/POST)
     */
    public function penilaian(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan    = $user->id_jabatan ?? null;
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $hariini    = Carbon::today()->toDateString();

        if ($request->isMethod('post') && $request->has('idsiswa')) {
            $semester   = $request->input('semester');
            $ex_subtema = explode("|", $request->input('id_subtema'));
            
            $subtema_id = $ex_subtema[0] ?? 0;
            $tema_id    = $ex_subtema[1] ?? 0;
            $projek_id  = $ex_subtema[2] ?? 0;
            $kelas_id   = $ex_subtema[3] ?? 0;
            $idsiswa    = $request->input('idsiswa') ?? [];

            $simpan = false;
            foreach ($idsiswa as $id_siswa) {
                $nilai = $request->input('nilai' . $id_siswa);

                if (!empty($id_siswa) && !empty($nilai)) {
                    $simpan = DB::table('rp_nilai')->insert([
                        'id_siswa'        => $id_siswa,
                        'id_tahun'        => $id_tahun,
                        'id_satuan_waktu' => $semester,
                        'id_kelas'        => $kelas_id,
                        'id_projek'       => $projek_id,
                        'id_tema'         => $tema_id,
                        'id_subtema'      => $subtema_id,
                        'nilai'           => $nilai,
                        'created_date'    => $hariini,
                        'created_by'      => $nrp
                    ]);
                }
            }

            return redirect()->route('raport_P5.penilaian')
                ->with($simpan ? 'sukses' : 'gagal', $simpan ? 'Data penilaian berhasil disimpan' : 'Silahkan mencoba kembali !!!');
        }

        $thn = $request->input('thn');
        $smt = $request->input('smt');
        
        $penilaian = collect();
        $ta = $thn; $sa = $smt;

        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        $siswa_table = "siswa_" . strtolower($jenjang);

        if (!empty($thn) && !empty($smt)) {
            $id_satuan = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', 'like', '%' . $smt . '%')
                ->where('id_tahun', $thn)
                ->value('id_satuan_waktu') ?? 0;

            $penilaian = DB::table('rp_nilai')
                ->select(
                    'rp_nilai.*',
                    "{$siswa_table}.nis",
                    "{$siswa_table}.nama_lengkap",
                    DB::raw('(SELECT projek FROM rp_projek WHERE id_projek = rp_nilai.id_projek) as projek'),
                    DB::raw('(SELECT tema FROM rp_tema WHERE id_tema = rp_nilai.id_tema) as tema'),
                    DB::raw('(SELECT subtema FROM rp_subtema WHERE id_subtema = rp_nilai.id_subtema) as subtema')
                )
                ->join($siswa_table, "{$siswa_table}.id_siswa", '=', 'rp_nilai.id_siswa')
                ->where('rp_nilai.id_tahun', $thn)
                ->where('rp_nilai.id_satuan_waktu', $id_satuan)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, [5, 6, 8, 10, 22]), function($query) use ($nrp) {
                return $query->where(function($q) use ($nrp) {
                    $q->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
                });
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '-';
        $thn_akademik  = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu  = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->orderBy('nama_satuan', 'asc')->get();
        $semester_aktif = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->value('id_satuan_waktu');

        return view('pages.raport_P5.penilaian', compact(
            'id_tahun', 'thn_pelajaran', 'thn_akademik', 'satuan_waktu', 'kelas', 'penilaian', 'ta', 'sa', 'semester_aktif'
        ));
    }

    /**
     * 4. AJAX CASCADE DROP-DOWNS LISTS FOR PROJEK EVALUATION
     */
    public function cekprojek(Request $request)
    {
        $kelas = $request->input('kelas');
        $id_tingkat = DB::table('kelas')->where('id_kelas', $kelas)->value('id_tingkatan_kelas');
        $projek = DB::table('rp_projek')->where('id_tingkatan_kelas', $id_tingkat)->where('status', 'on')->orderBy('id_projek', 'asc')->get();
        
        return view('pages.raport_projek.partials.cekprojek', compact('kelas', 'projek'));
    }

    public function cektema(Request $request)
    {
        $id_projek = explode("|", $request->input('id_projek'))[0];
        $tema = DB::table('rp_tema')->where('id_projek', $id_projek)->where('status', 'on')->orderBy('id_tema', 'asc')->get();
        
        return view('pages.raport_projek.partials.cektema', compact('tema'));
    }

    public function ceksubtema(Request $request)
    {
        $id_tema = explode("|", $request->input('id_tema'))[0];
        $subtema = DB::table('rp_subtema')->where('id_tema', $id_tema)->where('status', 'on')->orderBy('id_subtema', 'asc')->get();
        
        return view('pages.raport_projek.partials.ceksubtema', compact('subtema'));
    }

    public function cekkelasp(Request $request)
    {
        $ex = explode("|", $request->input('id_subtema'));
        $kelas = $ex[3] ?? 0;

        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        
        $rombel_table = "rombongan_belajar_" . strtolower($jenjang);
        $siswa_table  = "siswa_" . strtolower($jenjang);

        $tampilsiswa = DB::table($rombel_table)
            ->select("{$siswa_table}.id_siswa", "{$siswa_table}.nama_lengkap", "{$siswa_table}.nis")
            ->join($siswa_table, "{$siswa_table}.id_siswa", '=', "{$rombel_table}.id_siswa")
            ->where("{$rombel_table}.id_kelas", $kelas)
            ->where("{$rombel_table}.id_tahun", $id_tahun)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $kriteria = DB::table('rp_kriteria')->where('status', 'on')->orderBy('id_kriteria', 'asc')->get();

        return view('pages.raport_projek.partials.cekkelasp', compact('tampilsiswa', 'kriteria'));
    }

    /**
     * 5. MONITORING MONITOR PRINT PREVIEW RAPORT (GET/POST)
     */
    public function dtraport(Request $request)
    {
        // Ambil data petugas aktif dari session atau login guard
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $user = DB::table('pegawai')->where('nrp', $nrp)->first();
        
        $jabatan    = $user->id_jabatan ?? null;
        $id_sekolah = $user->id_sekolah ?? 1;
        $id_tahun   = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        // Menangkap request parameter filter
        $kelas_input = $request->input('kelas');
        $smt_input   = $request->input('smt');
        $thn_input   = $request->input('thn');

        $tampilsiswa = collect();
        $nm_kelas = ''; 
        $smtr = collect(); 
        $smt = 0; 
        
        // 🟢 PERBAIKAN: Berikan fallback ke id_tahun aktif jika thn_input masih kosong (akses awal)
        $thn = $thn_input ?? $id_tahun;

        // Jika filter pencarian kelas dijalankan oleh user
        if (!empty($kelas_input)) {
            $kls = DB::table('kelas')
                ->where('id_tahun', $thn)
                ->where('nama_kelas', $kelas_input)
                ->first();
                
            $nm_kelas = $kls->nama_kelas ?? '';
            
            $smtr = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', $smt_input)
                ->where('id_sekolah', $id_sekolah)
                ->where('id_tahun', $thn)
                ->get();
                
            $smt = $smtr[0]->id_satuan_waktu ?? 0;

            // Tarik cluster jenjang sekolah anak dinamis (siswa_sma / siswa_smk / siswa_smp)
            $jenjang = DB::table('sekolah')
                ->where('id_sekolah', $id_sekolah)
                ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
                ->value('nama_jenjang') ?? 'sma';
            
            $rombel_table = "rombongan_belajar_" . strtolower($jenjang);
            $siswa_table  = "siswa_" . strtolower($jenjang);

            $tampilsiswa = DB::table($rombel_table)
                ->select("{$siswa_table}.id_siswa", "{$siswa_table}.nama_lengkap", "{$siswa_table}.nis")
                ->join($siswa_table, "{$siswa_table}.id_siswa", '=', "{$rombel_table}.id_siswa")
                ->where("{$rombel_table}.id_kelas", $kls->id_kelas ?? 0)
                ->where("{$rombel_table}.id_tahun", $thn)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        // Ambil master daftar kelas untuk filter dropdown berdasarkan hak otentikasi
        $自由 = [5, 12, 24]; // Jabatan structural/admin pembimbing besar
        $kelas = DB::table('kelas')
            ->select('nama_kelas')
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, $自由), function($query) use ($nrp) {
                return $query->where('nrp', $nrp);
            })
            ->groupBy('nama_kelas')
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $semester     = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->get();

        // 🟢 PERBAIKAN: Ubah 'dt_raport' menjadi 'dtraport' agar match dengan berkas Blade kamu
        return view('pages.raport_P5.raport.dt_raport', compact(
            'id_tahun', 'kelas', 'thn_akademik', 'semester', 'tampilsiswa', 'nm_kelas', 'smt', 'thn', 'smt_input'
        ));
    }

    /**
     * 6. ENGINE STREAM DOCUMENT GENERATOR PDF RAPORT BINARY (DOMPDF)
     */
    public function cetakRaportPdf($id_siswa, $id_tahun, $smt)
    {
        $nrp = session('nrp') ?? (auth()->user()?->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $id_sekolah)
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->value('nama_jenjang') ?? 'sma';
        
        $siswa_table  = "siswa_" . strtolower($jenjang);
        $rombel_table = "rombongan_belajar_" . strtolower($jenjang);

        $tampilsiswa = DB::table($rombel_table)
            ->select("{$siswa_table}.id_siswa", "{$siswa_table}.nama_lengkap", "{$siswa_table}.nis", "{$rombel_table}.id_kelas")
            ->join($siswa_table, "{$siswa_table}.id_siswa", '=', "{$rombel_table}.id_siswa")
            ->where("{$rombel_table}.id_siswa", $id_siswa)
            ->where("{$rombel_table}.id_tahun", $id_tahun)
            ->first();

        if (!$tampilsiswa) {
            return redirect()->back()->with('gagal', 'Data berkas santri tidak ditemukan!');
        }

        $nm_siswa = $tampilsiswa->nama_lengkap;
        $nis      = $tampilsiswa->nis;
        $idkls    = $tampilsiswa->id_kelas;

        $kls = DB::table('kelas')->where('id_tahun', $id_tahun)->where('id_kelas', $idkls)->first();
        $e = explode(" ", $kls->nama_kelas ?? 'Kelas -');
        $nm_kelas = ($e[0] ?? '') . " " . ($e[1] ?? '');

        $nrp_wakel        = $kls->nrp ?? null;
        $nm_walikelas     = DB::table('pegawai')->where('nrp', $nrp_wakel)->value('nama') ?? '-';
        $semester         = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $smt)->value('nama_satuan') ?? '-';
        $thn_pelajaran    = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '-';
        $program_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('program_keahlian') ?? '-';
        $kompetensi_keahlian = DB::table('prodi')->where('id_prodi', $kls->id_prodi ?? 0)->value('kompetensi_keahlian') ?? '-';

        $id_tingkatan_kelas = $kls->id_tingkatan_kelas ?? 0;
        $ket  = DB::table('tingkatan_kelas')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->value('keterangan') ?? '';
        $fase = ($ket == "10") ? "E" : (($ket == "11" || $ket == "12") ? "F" : "-");

        // Mengambil nama Kepala Sekolah dari histori jabatan
        $pegawai = DB::table('r_history_kepsek')
            ->select('nrp', DB::raw('(SELECT nama FROM pegawai WHERE nrp = r_history_kepsek.nrp) as nama'))
            ->whereRaw('? BETWEEN id_tahun_mulai AND id_tahun_selesai', [$id_tahun])
            ->whereRaw('? BETWEEN id_satuan_waktu_mulai AND id_satuan_waktu_selesai', [$smt])
            ->first();

        $nm_kepsek  = $pegawai->nama ?? 'Kepala Sekolah';
        $nrp_kepsek = $pegawai->nrp ?? '-';

        // Penarikan Matriks Penilaian Struktur Bersarang (Projek -> Tema -> Subtema -> Nilai)
        $projek = DB::table('rp_projek')->where('id_tingkatan_kelas', $id_tingkatan_kelas)->where('status', 'on')->orderBy('id_projek', 'asc')->get();
        
        $tema = []; $subtema = []; $penilaian = []; $catatan = [];
        foreach ($projek as $p) {
            $tema[$p->id_projek] = DB::table('rp_tema')->where('id_projek', $p->id_projek)->where('status', 'on')->orderBy('id_tema', 'asc')->get();
            
            foreach ($tema[$p->id_projek] as $t) {
                $subtema[$t->id_tema] = DB::table('rp_subtema')->where('id_tema', $t->id_tema)->where('status', 'on')->orderBy('id_subtema', 'asc')->get();
                
                foreach ($subtema[$t->id_tema] as $s) {
                    $penilaian[$s->id_subtema] = DB::table('rp_nilai')
                        ->where('id_subtema', $s->id_subtema)
                        ->where('id_siswa', $id_siswa)
                        ->where('id_tahun', $id_tahun)
                        ->where('id_satuan_waktu', $smt)
                        ->orderBy('id_nilai', 'desc')
                        ->get(); // Diambil sebagai collection agar aman dicek dengan [0] di view
                }
            }
            $catatan[$p->id_projek] = DB::table('rp_catatan')->where('id_projek', $p->id_projek)->where('id_siswa', $id_siswa)->where('id_tahun', $id_tahun)->where('id_satuan_waktu', $smt)->orderBy('id_catatan', 'desc')->get();
        }

        $kriteria = DB::table('rp_kriteria')->where('status', 'on')->orderBy('id_kriteria', 'asc')->get();

        // Format Tanggal Raport Indonesia Menggunakan Carbon
        \Carbon\Carbon::setLocale('id');
        $tanggal_cetak = \Carbon\Carbon::now()->translatedFormat('d F Y');

        $pack = compact(
            'nm_siswa', 'nis', 'nm_kelas', 'nm_walikelas', 'nrp_wakel', 'semester', 'thn_pelajaran', 
            'program_keahlian', 'kompetensi_keahlian', 'fase', 'nm_kepsek', 'nrp_kepsek',
            'projek', 'tema', 'subtema', 'penilaian', 'catatan', 'kriteria', 'tanggal_cetak'
        );

        // 🟢 INJEKSI DOMPDF STREAMING DOWNLOAD ENGINE (Portrait A4)
        $pdf = Pdf::loadView('pages.raport_P5.raport.r_raport', $pack);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream("Raport_P5_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }
}