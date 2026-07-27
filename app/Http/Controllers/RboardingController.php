<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Wajib install: composer require barryvdh/laravel-dompdf

class RboardingController extends Controller
{
    // =========================================================================
    // 1. MONITORING DAFTAR CETAK RAPORT PAT BOARDING
    // =========================================================================
    public function dtRPat(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();

        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, [6, 8, 22]), function($q) use ($nrp) {
                return $q->where(function($sub) use ($nrp) {
                    $sub->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
                });
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        $kelasPost = $request->input('kelas');
        $thnPost = $request->input('thn');

        $tampilsiswa = collect([]);
        $nm_kelas = null;
        $smt = null;

        if ($kelasPost && $thnPost) {
            $kls = DB::table('kelas')->where(['id_tahun' => $thnPost, 'id_kelas' => $kelasPost])->first();
            $nm_kelas = $kls->nama_kelas ?? '';

            $smtr = DB::table('satuan_waktu_pendidikan')
                ->where('id_tahun', $thnPost)
                ->where('id_sekolah', $id_sekolah)
                ->where('nama_satuan', 'like', '%II%')
                ->first();
            $smt = $smtr->id_satuan_waktu ?? null;

            $jenjang = 'sma'; 
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasPost)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.dt_r_pat', compact('kelas', 'thn_akademik', 'tampilsiswa', 'nm_kelas', 'id_tahun', 'smt', 'thnPost', 'kelasPost'));
    }

    // =========================================================================
    // 2. PROSES GENERATE UNDUHAN PDF RAPORT PAT BOARDING
    // =========================================================================
    public function rPPat($id_siswa, $id_tahun)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $smtr = DB::table('satuan_waktu_pendidikan')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->where('nama_satuan', 'like', '%II%')
            ->first();
        $smt = $smtr->id_satuan_waktu ?? null;

        $jenjang = 'sma';
        $rombel = "rombongan_belajar_" . $jenjang;
        $siswa = "siswa_" . $jenjang;

        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis", "$rombel.id_kelas")
            ->get();

        if (count($tampilsiswa) == 0) {
            return redirect()->back()->with('gagal', 'Data siswa asrama tidak ditemukan.');
        }

        $nm_siswa = $tampilsiswa[0]->nama_lengkap;
        $nis = $tampilsiswa[0]->nis;
        $idkls = $tampilsiswa[0]->id_kelas;

        $kls = DB::table('kelas')->where(['id_tahun' => $id_tahun, 'id_kelas' => $idkls])->first();
        $nm_kelas = $kls->nama_kelas ?? '';
        $nrp_wakel = $kls->nrp_musyrif ?? null;

        $pegawakel = DB::table('pegawai')->where('nrp', $nrp_wakel)->first();
        $nrp_wakel = $pegawakel->nip ?? '';
        $nm_walikelas = $pegawakel->nama ?? '';

        $semester_nama = $smtr->nama_satuan ?? '';
        $ex = explode(" ", $semester_nama);
        $j_smt = $ex[1] ?? '';

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '';

        $kepsek = DB::table('pegawai')->where(['status_aktf' => 'Aktif', 'id_jabatan' => 1])->orderBy('nama', 'asc')->first();
        $nm_kepsek = $kepsek->nama ?? '';
        $nrp_kepsek = $kepsek->nrp ?? '';

        $id_tingkatan_kelas = DB::table($rombel)->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun])->value('id_tingkatan_kelas') ?? 1;

        $mapel = DB::table('r_p_mapel')
            ->where(['id_tahun' => $id_tahun, 'id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_satuan_waktu' => $smt])
            ->select('id_mapel', 'nama_mapel', 'kkm')
            ->orderBy('id_mapel', 'asc')
            ->get();

        $nilai_siswa = [];
        foreach ($mapel as $m) {
            $score = DB::table('r_p_nilai')
                ->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_mapel' => $m->id_mapel, 'id_siswa' => $id_siswa])
                ->value('nilai') ?? 0;
            $nilai_siswa[$m->id_mapel] = $score;
        }

        $prestasi = DB::table('r_p_prestasi')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->orderBy('id_prestasi', 'asc')->get();
        $catatan = DB::table('r_p_catatan')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->orderBy('id_catatan', 'asc')->get();

        $data = compact('tampilsiswa', 'nm_siswa', 'nis', 'nm_kelas', 'nrp_wakel', 'nm_walikelas', 'semester_nama', 'j_smt', 'thn_pelajaran', 'nm_kepsek', 'nrp_kepsek', 'mapel', 'nilai_siswa', 'prestasi', 'catatan');

        $pdf = Pdf::loadView('pages.raport.r_p_pat_pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PAT_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 3. HALAMAN INPUT & MONITORING REKAP CATATAN ASRAMA (GET)
    // =========================================================================
    public function rCatatan()
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();

        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        
        // Ambil ID tahun akademik berjalan
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '';
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        // 🟢 PERBAIKAN KUERI KELAS: Longgarkan filter tahun dan sekolah agar data ditarik global dulu
        $kelas = DB::table('kelas')
            ->where('id_sekolah', $id_sekolah)
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->orderBy('nama_satuan', 'asc')->get();
        $semester_aktif = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->value('id_satuan_waktu') ?? '';
        $jenjang = 'sma';

        return view('pages.raport.master.catatan', compact('id_tahun', 'thn_pelajaran', 'thn_akademik', 'kelas', 'satuan_waktu', 'semester_aktif', 'jenjang'));
    }

    // =========================================================================
    // 4. ACTION PROCESS: SIMPAN MASSAL INPUTAN CATATAN SISWA (POST)
    // =========================================================================
    public function rCatatanStore(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $hariini = date("Y-m-d");

        $semester = $request->input('semester');
        $idsiswa_array = $request->input('idsiswa');

        if ($semester && is_array($idsiswa_array)) {
            $simpan = false;

            foreach ($idsiswa_array as $id_siswa) {
                $catatan = $request->input('catatan' . $id_siswa);

                if ($id_siswa && $catatan) {
                    $simpan = DB::table('r_p_catatan')->updateOrInsert(
                        ['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun, 'id_satuan_waktu' => $semester],
                        [
                            'catatan' => $catatan,
                            'created_date' => $hariini,
                            'created_by' => $nrp
                        ]
                    );
                }
            }

            if ($simpan) {
                return redirect()->route('rboarding.r_catatan')->with('sukses', 'Data catatan asrama berhasil disimpan.');
            }
        }

        return redirect()->route('rboarding.r_catatan')->with('gagal', 'Silakan mencoba kembali dengan melengkapi baris formulir !!!');
    }

    // =========================================================================
    // 5. ACTION PROCESS: TAMPILKAN DAFTAR MONITORING REKAP CATATAN (POST)
    // =========================================================================
    public function rCatatanView(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_tahun_aktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun_aktif)->value('periode') ?? '';
        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun_aktif)->orderBy('nama_satuan', 'asc')->get();
        
        $kelas = DB::table('kelas')->where(['id_tahun' => $id_tahun_aktif, 'id_sekolah' => $id_sekolah])->orderBy('nama_kelas', 'asc')->get();

        $thn = $request->input('thn');
        $smt = $request->input('smt');
        $catatan = collect([]);

        if ($thn && $smt) {
            $jenjang = 'sma';
            $siswa = "siswa_" . $jenjang;
            $rombel = "rombongan_belajar_" . $jenjang;

            $satuan = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', 'like', '%' . $smt . '%')
                ->where('id_tahun', $thn)
                ->first();

            $id_satuan = $satuan->id_satuan_waktu ?? 0;

            $catatan = DB::table('r_p_catatan')
                ->join($siswa, 'r_p_catatan.id_siswa', '=', "$siswa.id_siswa")
                ->leftJoin($rombel, function($join) use ($rombel, $thn) {
                    $join->on('r_p_catatan.id_siswa', '=', "$rombel.id_siswa")
                         ->where("$rombel.id_tahun", '=', $thn);
                })
                ->leftJoin('kelas', "$rombel.id_kelas", '=', 'kelas.id_kelas')
                ->where('r_p_catatan.id_tahun', $thn)
                ->where('r_p_catatan.id_satuan_waktu', $id_satuan)
                ->select('r_p_catatan.*', "$siswa.nama_lengkap", "$siswa.nis", 'kelas.nama_kelas')
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.master.catatan', [
            'id_tahun' => $id_tahun_aktif,
            'thn_pelajaran' => $thn_pelajaran,
            'thn_akademik' => $thn_akademik,
            'kelas' => $kelas,
            'satuan_waktu' => $satuan_waktu,
            'catatan' => $catatan,
            'ta' => $thn,
            'sa' => $smt
        ]);
    }

    // =========================================================================
    // 6. HALAMAN SINKRONISASI LEGGER NILAI PAT BOARDING (GLOBAL)
    // =========================================================================
    public function rLegger(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();

        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, [6, 8, 22]), function($q) use ($nrp) {
                return $q->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
            })
            ->orderBy('id_tingkatan_kelas', 'asc')
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->orderBy('nama_satuan', 'asc')->get();
        $semester_aktif = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->value('id_satuan_waktu') ?? '';

        $kelasPost = $request->input('kelas');
        $thnPost = $request->input('thn');
        $smtPost = $request->input('smt');

        $tampilsiswa = collect([]);
        $mapel = collect([]);
        $nilai_siswa = [];
        $prestasi = [];
        $catatan = [];
        $tasmi = [];
        $nm_kelas = $nrp_wakel = $nm_walikelas = $thn_pelajaran = $nilai_smt = $data_kirim = null;
        $jml_mapel = 0;

        if ($kelasPost && $thnPost && $smtPost) {
            $ex_smt = explode(" ", $smtPost);
            $smt_nama_clean = $ex_smt[1] ?? '';
            $data_kirim = $kelasPost . "/" . $thnPost . "/" . $smt_nama_clean;

            $kls = DB::table('kelas')->where(['id_tahun' => $thnPost, 'id_kelas' => $kelasPost])->first();
            $nm_kelas = $kls->nama_kelas ?? '';
            $nrp_wakel_raw = $kls->nrp_musyrif ?? null;

            $peg = DB::table('pegawai')->where('nrp', $nrp_wakel_raw)->first();
            $nrp_wakel = $peg->nip ?? '';
            $nm_walikelas = $peg->nama ?? '';

            $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $thnPost)->value('periode') ?? '';

            $jenjang = 'sma';
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasPost)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();

            $satuan = DB::table('satuan_waktu_pendidikan')
                ->where('nama_satuan', 'like', '%' . $smtPost . '%')
                ->where('id_tahun', $thnPost)
                ->first();
            $id_satuan = $satuan->id_satuan_waktu ?? 0;

            $nilai_smt = (str_contains($smtPost, 'I') && !str_contains($smtPost, 'II')) ? "GANJIL" : "GENAP";

            foreach ($tampilsiswa as $s) {
                $id_siswa = $s->id_siswa;
                $id_tingkatan_kelas = DB::table($rombel)->where(['id_siswa' => $id_siswa, 'id_tahun' => $thnPost])->value('id_tingkatan_kelas') ?? 1;

                $mapel = DB::table('r_p_mapel')
                    ->where(['id_tahun' => $thnPost, 'id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_satuan_waktu' => $id_satuan])
                    ->orderBy('id_mapel', 'asc')
                    ->get();

                $no = 1;
                foreach ($mapel as $m) {
                    $score = DB::table('r_p_nilai')
                        ->where(['id_tahun' => $thnPost, 'id_satuan_waktu' => $id_satuan, 'id_mapel' => $m->id_mapel, 'id_siswa' => $id_siswa])
                        ->value('nilai') ?? 0;
                    $nilai_siswa[$m->id_mapel][$id_siswa] = $score;
                    $jml_mapel = $no++;
                }

                $prestasi[$id_siswa] = DB::table('r_p_prestasi')->where(['id_tahun' => $thnPost, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $id_satuan])->get();
                $catatan[$id_siswa] = DB::table('r_p_catatan')->where(['id_tahun' => $thnPost, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $id_satuan])->get();

                $tgl_mulai = $satuan->tanggal_mulai ?? '1970-01-01';
                $tgl_selesai = $satuan->tanggal_selesai ?? '2030-01-01';

                $tasmi[$id_siswa] = DB::table('t_tasmi')
                    ->where('id_siswa', $id_siswa)
                    ->whereBetween('tgl', [$tgl_mulai, $tgl_selesai])
                    ->orderBy('tgl', 'asc')
                    ->get();
            }
        }

        return view('pages.raport.r_legger', compact('kelas', 'thn_akademik', 'satuan_waktu', 'semester_aktif', 'tampilsiswa', 'mapel', 'nilai_siswa', 'prestasi', 'catatan', 'tasmi', 'nm_kelas', 'nrp_wakel', 'nm_walikelas', 'thn_pelajaran', 'nilai_smt', 'data_kirim', 'jml_mapel', 'kelasPost', 'thnPost', 'smtPost'));
    }

    // =========================================================================
    // 7. MONITORING DAFTAR CETAK RAPORT PAS BOARDING
    // =========================================================================
    public function dtRPas(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();

        $jabatan = $userSession->id_jabatan ?? 0;
        $id_sekolah = $userSession->id_sekolah ?? 1;
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->when(!in_array($jabatan, [6, 8, 22]), function($q) use ($nrp) {
                return $q->where(function($sub) use ($nrp) {
                    $sub->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
                });
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        $thn_akademik = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $satuan_waktu = DB::table('satuan_waktu_pendidikan')->where('id_tahun', $id_tahun)->orderBy('nama_satuan', 'asc')->get();

        $kelasPost = $request->input('kelas');
        $thnPost = $request->input('thn');
        $smtPost = $request->input('smt');

        $tampilsiswa = collect([]);
        $nm_kelas = $thn_view = $smt_view = null;

        if ($kelasPost && $thnPost && $smtPost) {
            $kls = DB::table('kelas')->where(['id_tahun' => $thnPost, 'id_kelas' => $kelasPost])->first();
            $nm_kelas = $kls->nama_kelas ?? '';
            $thn_view = $thnPost;
            
            $ex_smt = explode(" ", $smtPost);
            $smt_view = $ex_smt[1] ?? '';

            $jenjang = 'sma';
            $rombel = "rombongan_belajar_" . $jenjang;
            $siswa = "siswa_" . $jenjang;

            $tampilsiswa = DB::table($rombel)
                ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
                ->where("$rombel.id_kelas", $kelasPost)
                ->where("$rombel.id_tahun", $thnPost)
                ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis")
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.dt_r_pas', compact('kelas', 'thn_akademik', 'satuan_waktu', 'tampilsiswa', 'nm_kelas', 'thn_view', 'smt_view', 'kelasPost', 'thnPost', 'smtPost'));
    }

    // =========================================================================
    // 8. PROSES GENERATE UNDUHAN PDF RAPORT PAS BOARDING
    // =========================================================================
    public function rPPas($id_siswa, $id_tahun, $id_smt)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $smtr = DB::table('satuan_waktu_pendidikan')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->where('nama_satuan', 'like', '%' . $id_smt . '%')
            ->first();
        $smt = $smtr->id_satuan_waktu ?? null;

        $jenjang = 'sma';
        $rombel = "rombongan_belajar_" . $jenjang;
        $siswa = "siswa_" . $jenjang;

        $tampilsiswa = DB::table($rombel)
            ->join($siswa, "$rombel.id_siswa", '=', "$siswa.id_siswa")
            ->where("$rombel.id_siswa", $id_siswa)
            ->where("$rombel.id_tahun", $id_tahun)
            ->select("$siswa.id_siswa", "$siswa.nama_lengkap", "$siswa.nis", "$rombel.id_kelas")
            ->get();

        if (count($tampilsiswa) == 0) {
            return redirect()->back()->with('gagal', 'Data siswa tidak ditemukan.');
        }

        $nm_siswa = $tampilsiswa[0]->nama_lengkap;
        $nis = $tampilsiswa[0]->nis;
        $idkls = $tampilsiswa[0]->id_kelas;

        $kls = DB::table('kelas')->where(['id_tahun' => $id_tahun, 'id_kelas' => $idkls])->first();
        $nm_kelas = $kls->nama_kelas ?? '';
        $nrp_wakel = $kls->nrp_musyrif ?? null;

        $peg = DB::table('pegawai')->where('nrp', $nrp_wakel)->first();
        $nrp_wakel = $peg->nip ?? '';
        $nm_walikelas = $peg->nama ?? '';

        $semester_nama = $smtr->nama_satuan ?? '';
        $ex = explode(" ", $semester_nama);
        $j_smt = $ex[1] ?? '';

        $thn_pelajaran = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode') ?? '';

        $kepsek = DB::table('pegawai')->where(['status_aktf' => 'Aktif', 'id_jabatan' => 1])->orderBy('nama', 'asc')->first();
        $nm_kepsek = $kepsek->nama ?? '';
        $nrp_kepsek = $kepsek->nrp ?? '';

        $id_tingkatan_kelas = DB::table($rombel)->where(['id_siswa' => $id_siswa, 'id_tahun' => $id_tahun])->value('id_tingkatan_kelas') ?? 1;

        $mapel = DB::table('r_p_mapel')
            ->where(['id_tahun' => $id_tahun, 'id_tingkatan_kelas' => $id_tingkatan_kelas, 'id_satuan_waktu' => $smt])
            ->get();

        $nilai_siswa = [];
        foreach ($mapel as $m) {
            $score = DB::table('r_p_nilai')
                ->where(['id_tahun' => $id_tahun, 'id_satuan_waktu' => $smt, 'id_mapel' => $m->id_mapel, 'id_siswa' => $id_siswa])
                ->value('nilai') ?? 0;
            $nilai_siswa[$m->id_mapel] = $score;
        }

        $prestasi = DB::table('r_p_prestasi')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->get();
        $catatan = DB::table('r_p_catatan')->where(['id_tahun' => $id_tahun, 'id_siswa' => $id_siswa, 'id_satuan_waktu' => $smt])->get();

        $tgl_mulai = $smtr->tanggal_mulai ?? '1970-01-01';
        $tgl_selesai = $smtr->tanggal_selesai ?? '2030-01-01';

        $tasmi = DB::table('t_tasmi')->where('id_siswa', $id_siswa)->whereBetween('tgl', [$tgl_mulai, $tgl_selesai])->orderBy('tgl', 'asc')->get();

        $data = compact('tampilsiswa', 'nm_siswa', 'nis', 'nm_kelas', 'nrp_wakel', 'nm_walikelas', 'semester_nama', 'j_smt', 'thn_pelajaran', 'nm_kepsek', 'nrp_kepsek', 'mapel', 'nilai_siswa', 'prestasi', 'catatan', 'tasmi');

        $pdf = Pdf::loadView('pages.raport.r_p_pas_pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream("Raport_PAS_" . str_replace(' ', '_', $nm_siswa) . ".pdf");
    }

    // =========================================================================
    // 9. HALAMAN UTAMA MANAJEMEN MASTER MATA PELAJARAN BOARDING
    // =========================================================================
    public function tampilMapel()
    {
        $mapel = DB::table('r_p_mapel')
            ->join('tahun_akademik', 'r_p_mapel.id_tahun', '=', 'tahun_akademik.id_tahun')
            ->join('satuan_waktu_pendidikan', 'r_p_mapel.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
            ->join('tingkatan_kelas', 'r_p_mapel.id_tingkatan_kelas', '=', 'tingkatan_kelas.id_tingkatan_kelas')
            ->select('r_p_mapel.id_mapel', 'r_p_mapel.nama_mapel', 'r_p_mapel.kkm', 'tahun_akademik.periode', 'satuan_waktu_pendidikan.nama_satuan', 'tingkatan_kelas.tingkat')
            ->orderBy('id_mapel', 'asc')
            ->get();

        $semester = DB::table('satuan_waktu_pendidikan')->select('nama_satuan')->groupBy('nama_satuan')->get();
        $tahun = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        $tingkat = DB::table('tingkatan_kelas')->where('id_jenjang', 6)->get(); // SMA dikunci ke id_jenjang 6

        return view('rboarding.v_mapel_boarding', compact('mapel', 'semester', 'tahun', 'tingkat'));
    }

    // =========================================================================
    // 10. SIMPAN MASTER MATA PELAJARAN BARU
    // =========================================================================
    public function simpanMapelBoarding(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);

        $inserted = DB::table('r_p_mapel')->insert([
            'nama_mapel' => $request->input('nama_mapel'),
            'id_tahun' => $request->input('id_tahun'),
            'id_satuan_waktu' => $request->input('id_satuan_waktu'),
            'kkm' => $request->input('kkm'),
            'id_tingkatan_kelas' => $request->input('id_tingkatan_kelas'),
            'created_by' => $nrp,
            'created_date' => date('Y-m-d')
        ]);

        if ($inserted) {
            return redirect()->back()->with('sukses', 'Data mapel berhasil disimpan');
        }
        return redirect()->back()->with('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
    }

    // =========================================================================
    // 11. HALAMAN UTAMA FORM INPUT NILAI ASRAMA SISWA
    // =========================================================================
    public function tampilInputNilai()
    {
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->where(function($q) use ($nrp) {
                $q->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        return view('rboarding.v_nilai_boarding', compact('kelas'));
    }

    // =========================================================================
    // 12. MENAMPILKAN MATRIKS FORM TAMBAH NILAI (GET)
    // =========================================================================
    public function tambahInputNilai()
    {
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelas = DB::table('kelas')
            ->join('pegawai', 'kelas.nrp_musyrif', '=', 'pegawai.nrp')
            ->where('kelas.id_tahun', $id_tahun)
            ->where('kelas.id_sekolah', $id_sekolah)
            ->where(function($q) use ($nrp) {
                $q->where('kelas.nrp_musyrif', $nrp)->orWhere('kelas.nrp_musyrif2', $nrp);
            })
            ->select('pegawai.nrp', 'pegawai.id_jabatan', 'kelas.id_kelas', 'kelas.nama_kelas', 'kelas.id_tingkatan_kelas', 'kelas.id_sekolah')
            ->orderBy('kelas.id_tingkatan_kelas', 'asc')
            ->get();

        $mapel = DB::table('r_p_mapel')->orderBy('id_mapel', 'asc')->get();

        return view('rboarding.t_input_nilai', compact('kelas', 'mapel'));
    }

    // =========================================================================
    // 13. AJAX: AMBIL DAFTAR SISWA KELAS (UNTUK FORM INPUT DATA)
    // =========================================================================
    public function cekKelas1(Request $request)
    {
        $kelas = $request->get('id_kelas');
        
        // Disesuaikan menggunakan tabel target sma sesuai dengan standardisasi project berjalan
        $siswa = DB::table('siswa_sma')
            ->join('rombongan_belajar_sma', 'siswa_sma.id_siswa', '=', 'rombongan_belajar_sma.id_siswa')
            ->where('rombongan_belajar_sma.id_kelas', $kelas)
            ->get();

        return view("rboarding.t_siswa", compact('siswa'));
    }

    // =========================================================================
    // 14. AJAX: AMBIL DAFTAR MAPEL BERDASARKAN TINGKATAN KELAS
    // =========================================================================
    public function cekMapel1(Request $request)
    {
        $kelas = $request->get('id_kelas');
        $kls_data = DB::table('kelas')->where('id_kelas', $kelas)->first();
        $tingkat = $kls_data->id_tingkatan_kelas ?? 0;

        $mapel = DB::table('r_p_mapel')->where('id_tingkatan_kelas', $tingkat)->get();

        return view("rboarding.t_mapel", compact('mapel', 'kelas'));
    }

    // =========================================================================
    // 15. AJAX: LOAD MATRIKS NILAI BERDASARKAN SISWA DAN MAPEL PILIHAN
    // =========================================================================
    public function cekNilai1(Request $request)
    {
        $mapel_raw = $request->get('id_mapel'); 
        $ting = explode("-", $mapel_raw);
        $map = $ting[0] ?? 0;
        $kel = $ting[1] ?? 0;

        $siswa = DB::table('siswa_sma')
            ->join('rombongan_belajar_sma', 'siswa_sma.id_siswa', '=', 'rombongan_belajar_sma.id_siswa')
            ->where('rombongan_belajar_sma.id_kelas', $kel)
            ->get();

        $arr_nil = [];
        foreach ($siswa as $s) {
            $nil_data = DB::table('r_p_nilai')
                ->where(['id_siswa' => $s->id_siswa, 'id_mapel' => $map])
                ->first();
                
            if ($nil_data) {
                $arr_nil[$s->id_siswa][$map][$kel] = $nil_data->nilai;
            }
        }

        return view("rboarding.t_nilai", ['siswa' => $siswa, 'map' => $map, 'nilaii' => $arr_nil]);
    }

    // =========================================================================
    // 16. ACTION PROCESS: SIMPAN MASSAL INPUTAN NILAI BOARDING (POST)
    // =========================================================================
    public function simpanNilaiBoarding(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $cek = $request->input('cek') ?? [];
        $mapel = $request->input('id_mapel');

        $mapel_data = DB::table('r_p_mapel')->where('id_mapel', $mapel)->first();
        
        if (!$mapel_data) {
            return redirect()->back()->with('gagal', 'Mata pelajaran asrama tidak valid.');
        }

        $simpan = false;
        for ($i = 0; $i < count($cek); $i++) { 
            $nilai = $request->input('nilai' . $cek[$i]) ?? 0;
            
            $simpan = DB::table('r_p_nilai')->updateOrInsert(
                [
                    'id_siswa' => $cek[$i],
                    'id_mapel' => $mapel,
                    'id_tahun' => $mapel_data->id_tahun,
                    'id_satuan_waktu' => $mapel_data->id_satuan_waktu,
                ],
                [
                    'nilai' => $nilai,
                    'is_active' => '1',
                    'created_by' => $nrp,
                    'created_date' => date('Y-m-d')
                ]
            );
        }

        if ($simpan) {
            return redirect()->route('rboarding.tampil_input_nilai')->with('sukses', 'Data nilai berhasil disimpan');
        }
        return redirect()->route('rboarding.tampil_input_nilai')->with('gagal', 'Gagal memproses penyimpanan data.');
    }

    // =========================================================================
    // 17. HALAMAN UTAMA FORM INPUT PRESTASI ASRAMA SISWA
    // =========================================================================
    public function tampilInputPrestasi()
    {
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null); 
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelas = DB::table('kelas')
            ->where('id_tahun', $id_tahun)
            ->where('id_sekolah', $id_sekolah)
            ->where(function($q) use ($nrp) {
                $q->where('nrp_musyrif', $nrp)->orWhere('nrp_musyrif2', $nrp);
            })
            ->orderBy('nama_kelas', 'asc')
            ->get();

        return view('rboarding.v_prestasi_boarding', compact('kelas'));
    }

    // =========================================================================
    // 18. MENAMPILKAN MATRIKS FORM TAMBAH PRESTASI SISWA
    // =========================================================================
    public function tambahInputPrestasi()
    {
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelas = DB::table('kelas')
            ->join('pegawai', 'kelas.nrp_musyrif', '=', 'pegawai.nrp')
            ->where('kelas.id_tahun', $id_tahun)
            ->where('kelas.id_sekolah', $id_sekolah)
            ->where(function($q) use ($nrp) {
                $q->where('kelas.nrp_musyrif', $nrp)->orWhere('kelas.nrp_musyrif2', $nrp);
            })
            ->select('pegawai.nrp', 'pegawai.id_jabatan', 'kelas.id_kelas', 'kelas.nama_kelas', 'kelas.id_tingkatan_kelas', 'kelas.id_sekolah')
            ->orderBy('kelas.id_tingkatan_kelas', 'asc')
            ->get();

        return view('rboarding.t_input_prestasi', compact('kelas'));
    }

    // =========================================================================
    // 19. ACTION PROCESS: SIMPAN MASSAL INPUTAN PRESTASI BOARDING (POST)
    // =========================================================================
    public function simpanPrestasiBoarding(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $cek = $request->input('cek') ?? [];
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $satuan_aktif = DB::table('satuan_waktu_pendidikan')->where('status', 'on')->first();
        $id_satuan = $satuan_aktif->id_satuan_waktu ?? 1;

        $simpan = false;
        for ($j = 0; $j < count($cek); $j++) { 
            $prestasi = $request->input('prestasi' . $cek[$j]);
            $ket = $request->input('ket' . $cek[$j]);

            if ($prestasi) {
                $simpan = DB::table('r_p_prestasi')->insert([
                    'id_siswa' => $cek[$j],
                    'id_tahun' => $id_tahun,
                    'id_satuan_waktu' => $id_satuan,
                    'prestasi' => $prestasi,
                    'ket' => $ket,
                    'created_by' => $nrp,
                    'created_date' => date('Y-m-d')
                ]);
            }
        }

        if ($simpan) {
            return redirect()->route('rboarding.tampil_input_prestasi')->with('sukses', 'Data berhasil Disimpan');
        }
        return redirect()->route('rboarding.tampil_input_prestasi')->with('gagal', 'Silakan lengkapi baris isian prestasi siswa.');
    }
// =========================================================================
    // 20. AJAX: AMBIL DAFTAR PRESTASI SISWA BERDASARKAN KELAS
    // =========================================================================
    public function cekSis1(Request $request)
    {
        $id_kelas = $request->get('id_kelas');
        $jenjang = 'sma'; // Disesuaikan dengan standardisasi database project berjalan kamu
        $siswa_table = "siswa_" . $jenjang;
        $rombel_table = "rombongan_belajar_" . $jenjang;

        $siswa = DB::table($siswa_table)
            ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
            ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
            ->where("$rombel_table.id_kelas", $id_kelas)
            ->get();

        $presta = [];
        $keter = [];

        foreach ($siswa as $s) {
            $prestasi_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
                ->join('r_p_prestasi', "$rombel_table.id_siswa", '=', 'r_p_prestasi.id_siswa')
                ->where("$rombel_table.id_kelas", $id_kelas)
                ->where("$siswa_table.id_siswa", $s->id_siswa)
                ->get();

            foreach ($prestasi_data as $pres) {
                $presta[$pres->id_siswa][$pres->id_kelas] = $pres->prestasi;
                $keter[$pres->id_siswa][$pres->id_kelas] = $pres->ket;
            }
        }

        return view('rboarding.t_prestasi', compact('siswa', 'presta', 'keter'));
    }

    // =========================================================================
    // 21. HALAMAN UTAMA SINKRONISASI LEGGER GANJIL (GET)
    // =========================================================================
    public function tampilRaportGanjil()
    {
        $tahun = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();
        return view('rboarding.v_ledger_ganjil', compact('tahun'));
    }

    // =========================================================================
    // 22. AJAX: AMBIL KELAS BERDASARKAN FILTER TAHUN AKADEMIK
    // =========================================================================
    public function tampilKelas1(Request $request)
    {
        $id_tahun = $request->get("id_tahun");
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $id_sekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $kelas = DB::table('kelas')
            ->join('pegawai', 'kelas.nrp_musyrif', '=', 'pegawai.nrp')
            ->where('kelas.id_tahun', $id_tahun)
            ->where('kelas.id_sekolah', $id_sekolah)
            ->where(function($q) use ($nrp) {
                $q->where('kelas.nrp_musyrif', $nrp)->orWhere('kelas.nrp_musyrif2', $nrp);
            })
            ->select('pegawai.nrp', 'pegawai.id_jabatan', 'kelas.id_kelas', 'kelas.nama_kelas', 'kelas.id_tingkatan_kelas', 'kelas.id_sekolah', 'kelas.id_tahun')
            ->orderBy('kelas.id_tingkatan_kelas', 'asc')
            ->get();

        return view('rboarding.tampil_kelas', compact('kelas', 'id_tahun'));
    }

    // =========================================================================
    // 23. PRATINJAU MATRIKS REKAPITULASI LEDGER SEMESTER 1 (GET/POST)
    // =========================================================================
    public function cekRaport1(Request $request)
    {
        $id_kelas_raw = $request->get('id_kelas');
        $ex = explode('-', $id_kelas_raw);
        $id_kelas = $ex[0] ?? 0;
        $id_tahun = $ex[1] ?? 0;

        $jenjang = 'sma';
        $siswa_table = "siswa_" . $jenjang;
        $rombel_table = "rombongan_belajar_" . $jenjang;

        $siswa = DB::table($siswa_table)
            ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
            ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
            ->where("$rombel_table.id_kelas", $id_kelas)
            ->select("$siswa_table.id_siswa", "$siswa_table.nama_lengkap", "$siswa_table.nis")
            ->get();

        $arr_cetak = [];
        foreach ($siswa as $sis) {
            $cetak_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
                ->join('r_p_nilai', "$rombel_table.id_siswa", '=', 'r_p_nilai.id_siswa')
                ->join('satuan_waktu_pendidikan', 'satuan_waktu_pendidikan.id_satuan_waktu', '=', 'r_p_nilai.id_satuan_waktu')
                ->where("$rombel_table.id_kelas", $id_kelas)
                ->where("$rombel_table.id_siswa", $sis->id_siswa)
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->where('satuan_waktu_pendidikan.nama_satuan', 'Semester I')
                ->get();

            foreach ($cetak_data as $key) {
                $arr_cetak[$key->id_siswa][$key->id_mapel][$key->id_kelas] = $key->nilai;
            }
        }

        $kelas_data = DB::table('kelas')->where(['id_kelas' => $id_kelas, 'id_tahun' => $id_tahun])->first();
        $tingkat = $kelas_data->id_tingkatan_kelas ?? 0;

        $mapel = DB::table('r_p_mapel')->where(['id_tingkatan_kelas' => $tingkat, 'id_tahun' => $id_tahun])->get();
        $row_map = count($mapel);

        // Ambil Data Tasmi (Capaian Juz & Predikat)
        $arr_juz = [];
        $arr_pre = [];
        foreach ($siswa as $sis1) {
            $tasmi_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('t_tasmi', 't_tasmi.id_siswa', '=', "$rombel_table.id_siswa")
                ->where("$rombel_table.id_siswa", $sis1->id_siswa)
                ->get();

            foreach ($tasmi_data as $keyy) {
                $arr_juz[$keyy->id_siswa][] = $keyy->juz;
                $arr_pre[$keyy->id_siswa][] = $keyy->predikat;
            }
        }

        // Ambil Data Capaian Prestasi
        $arr_tas = [];
        $arr_ket = [];
        foreach ($siswa as $sis2) {
            $capres_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('r_p_prestasi', 'r_p_prestasi.id_siswa', '=', "$rombel_table.id_siswa")
                ->where("$rombel_table.id_siswa", $sis2->id_siswa)
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->get();

            foreach ($capres_data as $capres1) {
                $arr_tas[$capres1->id_siswa][] = $capres1->prestasi;
                $arr_ket[$capres1->id_siswa][] = $capres1->ket;
            }
        }

        // Ambil Data Catatan Perkembangan Wali Asrama
        $catatan1 = [];
        foreach ($siswa as $sis3) {
            $catat_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('r_p_catatan', 'r_p_catatan.id_siswa', '=', "$rombel_table.id_siswa")
                ->join('satuan_waktu_pendidikan', 'r_p_catatan.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
                ->where("$rombel_table.id_siswa", $sis3->id_siswa)
                ->where('satuan_waktu_pendidikan.nama_satuan', 'Semester I')
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->get();

            foreach ($catat_data as $cat1) {
                $catatan1[$cat1->id_siswa][$cat1->id_kelas] = $cat1->catatan;
            }
        }

        return view('rboarding.t_ledger_ganjil', compact('siswa', 'arr_cetak', 'mapel', 'row_map', 'arr_juz', 'arr_pre', 'arr_tas', 'arr_ket', 'catatan1', 'id_kelas', 'id_tahun'));
    }

    // =========================================================================
    // 24. DOWNLOAD / PRINT REKAP LEDGER SEMESTER 1 (DOKUMEN PRINT)
    // =========================================================================
    public function downloadLedgerSem1(Request $request, $id_kelas1)
    {
        $ex = explode('-', $id_kelas1);
        $id_kelas = $ex[0] ?? 0;
        $id_tahun = $ex[1] ?? 0;

        $tahun1 = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->select('id_tahun', 'periode')->get();
        
        $kel1 = DB::table('kelas')
            ->join('pegawai', 'pegawai.nrp', '=', 'kelas.nrp_musyrif')
            ->where('kelas.id_kelas', $id_kelas)
            ->select('kelas.id_kelas', 'kelas.nrp_musyrif', 'pegawai.nrp', 'pegawai.nama')
            ->get();

        $jenjang = 'sma';
        $siswa_table = "siswa_" . $jenjang;
        $rombel_table = "rombongan_belajar_" . $jenjang;

        $siswa = DB::table($siswa_table)
            ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
            ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
            ->where("$rombel_table.id_kelas", $id_kelas)
            ->select("$siswa_table.id_siswa", "$siswa_table.nama_lengkap", "$siswa_table.nis")
            ->get();

        $arr_cetak = [];
        foreach ($siswa as $sis) {
            $cetak_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', "$rombel_table.id_kelas", '=', 'kelas.id_kelas')
                ->join('r_p_nilai', "$rombel_table.id_siswa", '=', 'r_p_nilai.id_siswa')
                ->join('satuan_waktu_pendidikan', 'satuan_waktu_pendidikan.id_satuan_waktu', '=', 'r_p_nilai.id_satuan_waktu')
                ->where("$rombel_table.id_kelas", $id_kelas)
                ->where("$rombel_table.id_siswa", $sis->id_siswa)
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->where('satuan_waktu_pendidikan.nama_satuan', 'Semester I')
                ->get();

            foreach ($cetak_data as $key) {
                $arr_cetak[$key->id_siswa][$key->id_mapel][$key->id_kelas] = $key->nilai;
            }
        }

        $kelas_data = DB::table('kelas')->where(['id_kelas' => $id_kelas, 'id_tahun' => $id_tahun])->first();
        $tingkat = $kelas_data->id_tingkatan_kelas ?? 0;

        $mapel = DB::table('r_p_mapel')->where(['id_tingkatan_kelas' => $tingkat, 'id_tahun' => $id_tahun])->get();
        $row_map = count($mapel);

        $arr_juz = [];
        $arr_pre = [];
        foreach ($siswa as $sis1) {
            $tasmi_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('t_tasmi', 't_tasmi.id_siswa', '=', "$rombel_table.id_siswa")
                ->where("$rombel_table.id_siswa", $sis1->id_siswa)
                ->get();

            foreach ($tasmi_data as $keyy) {
                $arr_juz[$keyy->id_siswa][] = $keyy->juz;
                $arr_pre[$keyy->id_siswa][] = $keyy->predikat;
            }
        }

        $arr_tas = [];
        $arr_ket = [];
        foreach ($siswa as $sis2) {
            $capres_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('r_p_prestasi', 'r_p_prestasi.id_siswa', '=', "$rombel_table.id_siswa")
                ->where("$rombel_table.id_siswa", $sis2->id_siswa)
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->get();

            foreach ($capres_data as $capres1) {
                $arr_tas[$capres1->id_siswa][] = $capres1->prestasi;
                $arr_ket[$capres1->id_siswa][] = $capres1->ket;
            }
        }

        $catatan1 = [];
        foreach ($siswa as $sis3) {
            $catat_data = DB::table($siswa_table)
                ->join($rombel_table, "$siswa_table.id_siswa", '=', "$rombel_table.id_siswa")
                ->join('kelas', 'kelas.id_kelas', '=', "$rombel_table.id_kelas")
                ->join('r_p_catatan', 'r_p_catatan.id_siswa', '=', "$rombel_table.id_siswa")
                ->join('satuan_waktu_pendidikan', 'r_p_catatan.id_satuan_waktu', '=', 'satuan_waktu_pendidikan.id_satuan_waktu')
                ->where("$rombel_table.id_siswa", $sis3->id_siswa)
                ->where('satuan_waktu_pendidikan.nama_satuan', 'Semester I')
                ->where("$rombel_table.id_tahun", $id_tahun)
                ->get();

            foreach ($catat_data as $cat1) {
                $catatan1[$cat1->id_siswa][$cat1->id_kelas] = $cat1->catatan;
            }
        }

        return view('rboarding.print_ledger_sem1', compact('siswa', 'arr_cetak', 'mapel', 'row_map', 'arr_juz', 'arr_pre', 'arr_tas', 'arr_ket', 'catatan1', 'tahun1', 'kel1', 'id_kelas', 'id_tahun'));
    }
}