<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SiswaController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * 1. Menampilkan Daftar Buku Induk Siswa (GET)
     */
    public function bukuInduk(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        
        // Mendapatkan identitas sekolah user login
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $idsekolah = $userSession->id_sekolah ?? 1;
        
        $sekolahInfo = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolahInfo->id_jenjang ?? null;

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        // Filter otoritas kelola unit sekolah
        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')
                ->where('status_aktif', 'on')
                ->where('kategori', 'Sekolah')
                ->orderBy('id_sekolah', 'asc')
                ->get();
        } else {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')
                    ->where('status_aktif', 'on')
                    ->where('kategori', 'Sekolah')
                    ->whereIn('id_jenjang', ['2', '3'])
                    ->get();
            } else {
                $sekolah = DB::table('sekolah')
                    ->where('status_aktif', 'on')
                    ->where('kategori', 'Sekolah')
                    ->where('id_sekolah', $idsekolah)
                    ->orderBy('id_sekolah', 'asc')
                    ->get();
            }
        }

        $id_tahun = $request->input('id_tahun') ?? ($taktif->first()->id_tahun ?? null);
        $tampilsiswa = collect();

        // Mengambil penanda nama jenjang untuk query dinamis tabel
        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $idsekolah)
            ->get();

        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            
            $tampilsiswa = DB::table("siswa_" . $siswa)
                ->join("rombongan_belajar_" . $siswa, "rombongan_belajar_" . $siswa . ".id_siswa", '=', "siswa_" . $siswa . ".id_siswa")
                ->where("siswa_" . $siswa . ".id_tahun", $id_tahun)
                ->where("rombongan_belajar_" . $siswa . ".id_sekolah", $idsekolah)
                ->select("siswa_" . $siswa . ".*")
                ->get();
        }

        return view('pages.raport.master.buku_induk', compact('sekolah', 'ta', 'taktif', 'tampilsiswa', 'jpen', 'idsekolah'));
    }

    /**
     * 2. Memuat Halaman Formulir Input Siswa Baru (GET)
     */
    public function inputSiswa()
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilprofesi = DB::table('profesi')->orderBy('nama_profesi', 'asc')->get();
        $tampilta      = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $transportasi  = DB::table('moda_transportasi')->orderBy('nama_moda', 'asc')->get();
        $kebutuhan     = DB::table('kebutuhan_khusus')->get();
        $penghasilan   = DB::table('penghasilan_ortu')->get();
        $prov          = DB::table('provinsi')->orderBy('nama', 'asc')->get();

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $idsekolah)
            ->get();

        $id_jenjang = $jpen->first()->id_jenjang ?? null;

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        } else {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        }

        $djenjang = ''; $tpa = "0"; $tingkatkelas = collect();
        foreach ($jpen as $ab) {
            $djenjang = $ab->nama_jenjang;
            if ($ab->nama_jenjang == "TK" || $ab->nama_jenjang == "SD") {
                $tpa = "1";
            } else if ($ab->nama_jenjang == "SMP") {
                $tpa = "2";
            } else if ($ab->nama_jenjang == "SMA") {
                $tpa = "3";
            }
            $tingkatkelas = DB::table('tingkatan_kelas')->where('id_jenjang', $ab->id_jenjang)->get();
        }

        return view('pages.raport.siswa.v_input_siswa', compact(
            'tampiltingkat', 'tampilprofesi', 'tampilta', 'transportasi', 'kebutuhan', 'penghasilan', 'prov', 'sekolah', 'djenjang', 'tpa', 'tingkatkelas', 'idsekolah'
        ));
    }

    /**
     * 3. Menyimpan Registrasi Profil Siswa Baru Multitabel (POST)
     */
    public function tambahSiswa(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = $request->input('id_sekolah');

        $pnd = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $idsekolah)
            ->first();

        $siswa = strtolower($pnd->nama_jenjang);
        $nis = $pnd->kode_pengenal . $request->input('nis');

        // Manajemen Unggah Foto Murid Berbasis Storage Driver Laravel
        $foto_name = 'user-default.png';
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $foto_name = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/img_siswa/siswa_' . $siswa, $foto_name);
        }

        // Simpan Data Utama Profil Siswa
        $nsiswa = [
            'id_siswa' => $nis, 'nis' => $request->input('nis'), 'nisn' => $request->input('nisn'),
            'nama_lengkap' => $request->input('nama_lengkap'), 'nama_panggilan' => $request->input('nama_panggilan'),
            'jk' => $request->input('jk'), 'tempat_lahir' => $request->input('tempat_lahir'), 'tanggal_lahir' => $request->input('tanggal_lahir'),
            'agama' => $request->input('agama'), 'warga_negara' => $request->input('warganegara'), 'email' => $request->input('email'),
            'status_anak' => $request->input('hubungan_anak'), 'status_yatim' => $request->input('status_yatim'), 'tinggal_bersama' => $request->input('tinggal_bersama'),
            'bahasa' => $request->input('bahasa'), 'foto' => $foto_name, 'kode_sidikjari' => '',
            'rt' => $request->input('rt'), 'rw' => $request->input('rw'), 'jalan' => $request->input('jln'), 'desa' => $request->input('desa'),
            'kec' => $request->input('kec'), 'kab' => $request->input('kab'), 'provinsi' => $request->input('prov'), 'kodepos' => $request->input('kodepos'),
            'anak_ke' => $request->input('anak_ke'), 'sdr_kandung' => $request->input('saudara_kandung'), 'sdr_tiri' => $request->input('saudara_tiri'), 'sdr_angkat' => $request->input('saudara_angkat'),
            'telepon' => $request->input('telp'), 'jarak' => $request->input('jarak'), 'transport' => $request->input('sarana'), 'jam' => $request->input('jam'), 'menit' => $request->input('menit'),
            'arsip_nisn' => $request->input('arsip_nisn') == "Y" ? "Y" : "T", 'arsip_akte' => $request->input('arsip_akte') == "Y" ? "Y" : "T", 'arsip_kk' => $request->input('arsip_kk') == "Y" ? "Y" : "T", 'arsip_ijazah' => $request->input('arsip_ijazah') == "Y" ? "Y" : "T", 'arsip_skhun' => $request->input('arsip_skhun') == "Y" ? "Y" : "T",
            'tgl_masuk' => $request->input('tanggal_masuk'), 'id_kelas_awal' => $request->input('tk_awal'), 'id_tahun' => $request->input('tahun_akademik'), 'status_aktif' => $request->input('status_aktif'), 'id_sekolah' => $idsekolah, 'nik' => $request->input('nik'),
            'status_awal_daftar' => $request->input('status_awal_daftar'), 'no_akte' => $request->input('no_akte'), 'layak_pip' => $request->input('layak_pip'), 'alasan_pip' => $request->input('alasan_pip'), 'kode_bank' => $request->input('kode_bank'), 'no_rekening' => $request->input('no_rekening'), 'rekening_an' => $request->input('rekening_an'), 'penerima_kps' => $request->input('penerima_kps'), 'no_kps' => $request->input('no_kps'), 'penerima_kip' => $request->input('penerima_kip'), 'no_kip' => $request->input('no_kip'), 'nama_kip' => $request->input('nama_kip'), 'no_kks' => $request->input('no_kks'), 'sinkronisasi' => '0', 'saldoawal' => '', 'no_kk' => $request->input('no_kk'), 'id_kategori' => '', 'nrp' => $nrp
        ];
        $simpan_siswa = DB::table("siswa_" . $siswa)->insert($nsiswa);

        // Simpan Log Riwayat Kesehatan Siswa
        DB::table("kesehatan_siswa_" . $siswa)->insert([
            'id_siswa' => $nis, 'golongan_darah' => $request->input('goldar'), 'penyakit' => $request->input('penyakit'),
            'kelainan' => $request->input('kelainan'), 'id_kebutuhan_khusus' => $request->input('kebutuhan_khusus_siswa'), 'tinggi_badan' => $request->input('tb'), 'berat_badan' => $request->input('bb')
        ]);

        // Simpan Log Array Pendidikan Asal Murid
        $jrpendidikan = $request->input('jrpendidikan') ?? 0;
        for ($i = 1; $i <= $jrpendidikan; $i++) {
            $nmjenjang = $request->input('jenjang' . $i);
            $idjenjang = DB::table('jenjang_pendidikan')->where('nama_jenjang', $nmjenjang)->value('id_jenjang');
            if ($idjenjang) {
                DB::table("pendidikan_siswa_" . $siswa)->insert([
                    'id_siswa' => $nis, 'sekolah_asal' => $request->input('sekolah_asal' . $i), 'id_jenjang' => $idjenjang, 'tanggal_ijazah' => $request->input('tgijazah' . $i), 'no_ijazah' => $request->input('noijazah' . $i), 'tanggal_skhu' => $request->input('tgskhu' . $i), 'no_skhu' => $request->input('noskhu' . $i), 'no_ujian' => $request->input('noujian' . $i), 'status_sekolah' => $request->input('status_sekolah' . $i)
                ]);
            }
        }

        // Simpan Riwayat Mutasi Pindah Masuk (Jika Ada)
        $pindah_sini_karena = $request->input('pindah_sini_karena');
        if (!empty($pindah_sini_karena)) {
            DB::table("pindah_masuk_siswa_" . $siswa)->insert([
                'id_siswa' => $nis, 'no_surat_pindah' => $request->input('no_surat_pindah_sini'), 'tgl_pindah' => $request->input('tanggal_masuk'), 'id_tahun' => $request->input('tahun_akademik'), 'pindah_sini_karena' => $pindah_sini_karena, 'alasan_pindah' => $request->input('alasan_pindah_sini'), 'nama_sekolah' => $request->input('nama_sekolah_awal'), 'alamat_sekolah' => $request->input('alamat_sekolah_awal')
            ]);
        }

        // Simpan Profil Ortu Ayah & Ibu Kandung
        $this->storeParentData($request, $nis, $siswa);

        return redirect()->route('raport.siswa.buku_induk')->with($simpan_siswa ? 'sukses' : 'gagal', $simpan_siswa ? 'Data Berhasil Disimpan' : 'Data Gagal Disimpan !');
    }

    /**
     * 4. Meninjau Lembar Portofolio Rincian Siswa (GET)
     */
    public function detailSiswa($kode)
    {
        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilprofesi = DB::table('profesi')->get();
        $tampilta      = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $kebutuhan     = DB::table('kebutuhan_khusus')->get();

        $kod = substr($kode, 0, 3);
        $skl = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $kod)->first();
        $dbse = strtolower($skl->nama_jenjang);

        $qsiswa      = DB::table("siswa_" . $dbse)->where('id_siswa', $kode)->get();
        $qsehat      = DB::table("kesehatan_siswa_" . $dbse)->where('id_siswa', $kode)->get();
        $qayah       = DB::table("ortu_ayah_" . $dbse)->where('id_siswa', $kode)->get();
        $qibu        = DB::table("ortu_ibu_" . $dbse)->where('id_siswa', $kode)->get();
        $qwali       = DB::table("ortu_wali_" . $dbse)->where('id_siswa', $kode)->get();
        $qpindah     = DB::table("pindah_masuk_siswa_" . $dbse)->where('id_siswa', $kode)->get();
        $qhobi       = DB::table("hobi_" . $dbse)->where('id_siswa', $kode)->get();
        $qpendidikan = DB::table("pendidikan_siswa_" . $dbse)->where('id_siswa', $kode)->get();

        $hsehat = count($qsehat); $hayah = count($qayah); $hibu = count($qibu); $hwali = count($qwali); $hpindah = count($qpindah); $hhobi = count($qhobi); $hpend = count($qpendidikan);
        $djenjang = $skl->nama_jenjang;
        
        $tpa = match($djenjang) { "TK", "SD" => "1", "SMP" => "2", "SMA" => "3", "PT" => "4", default => "0" };
        $tingkatkelas = DB::table('tingkatan_kelas')->where('id_jenjang', $skl->id_jenjang)->get();

        return view('pages.raport.siswa.v_detail_siswa', compact(
            'qsiswa', 'qsehat', 'qayah', 'qibu', 'qwali', 'qpindah', 'qhobi', 'qpendidikan',
            'hsehat', 'hayah', 'hibu', 'hwali', 'hpindah', 'hhobi', 'hpend', 'djenjang', 'tpa', 'tingkatkelas', 'tampiltingkat', 'tampilprofesi', 'tampilta', 'kebutuhan'
        ));
    }

    /**
     * 5. Menghapus Akun Profil Siswa Berjalan (DELETE)
     */
    public function hapusSiswa($id, $jenjang)
    {
        $db = strtolower($jenjang);
        DB::table("siswa_" . $db)->where('id_siswa', $id)->delete();
        return redirect()->route('raport.siswa.buku_induk')->with('sukses', 'Data siswa berhasil dihapus.');
    }

    /**
     * Private Helper: Sinkronisasi Data Profil Wali Murid
     */
    private function storeParentData(Request $request, $nis, $siswa)
    {
        $rt = $request->input('rt'); $rw = $request->input('rw'); $jln = $request->input('jln'); $desa = $request->input('desa'); $kec = $request->input('kec'); $kab = $request->input('kab'); $prov = $request->input('prov');

        // Ayah
        DB::table("ortu_ayah_" . $siswa)->insert([
            'id_siswa' => $nis, 'nama' => $request->input('nama_ayah'), 'tmp_lahir' => $request->input('tempat_lahir_ayah'), 'tgl_lahir' => $request->input('tgl_lahir_ayah'), 'agama' => $request->input('agama_ayah'), 'kewarganegaraan' => $request->input('warganegara_ayah'), 'id_tingkat_pendidikan' => $request->input('pterakhir_ayah'), 'nama_institusi' => $request->input('institusi_pend_ayah'), 'id_profesi' => $request->input('profesi_ayah'), 'penghasilan' => $request->input('penghasilan_ayah'), 'status' => $request->input('status_ayah'), 'rt' => $rt, 'rw' => $rw, 'jalan' => $jln, 'desa' => $desa, 'kecamatan' => $kec, 'kabupaten' => $kab, 'provinsi' => $prov, 'no_telepon' => $request->input('no_telp_ayah'), 'no_telepon_ayah2' => $request->input('no_telp_ayah2'), 'kebutuhan_khusus' => $request->input('kebutuhan_khusus_ayah'), 'email' => $request->input('email_ayah'), 'nik' => $request->input('nik_ayah'), 'nrp' => $request->input('nrp_ayah')
        ]);

        // Ibu
        DB::table("ortu_ibu_" . $siswa)->insert([
            'id_siswa' => $nis, 'nama' => $request->input('nama_ibu'), 'tmp_lahir' => $request->input('tempat_lahir_ibu'), 'tgl_lahir' => $request->input('tgl_lahir_ibu'), 'agama' => $request->input('agama_ibu'), 'kewarganegaraan' => $request->input('warganegara_ibu'), 'id_tingkat_pendidikan' => $request->input('pterakhir_ibu'), 'nama_institusi' => $request->input('institusi_pend_ibu'), 'id_profesi' => $request->input('profesi_ibu'), 'penghasilan' => $request->input('penghasilan_ibu'), 'status' => $request->input('status_ibu'), 'rt' => $rt, 'rw' => $rw, 'jalan' => $jln, 'desa' => $desa, 'kecamatan' => $kec, 'kabupaten' => $kab, 'provinsi' => $prov, 'no_telepon' => $request->input('no_telp_ibu'), 'no_telepon_ibu2' => $request->input('no_telp_ibu2'), 'kebutuhan_khusus' => $request->input('kebutuhan_khusus_ibu'), 'email' => $request->input('email_ibu'), 'nik' => $request->input('nik_ibu'), 'nrp' => $request->input('nrp_ibu')
        ]);

        // Hobi
        DB::table("hobi_" . $siswa)->insert([
            'id_siswa' => $nis, 'seni' => $request->input('hobiseni'), 'olahraga' => $request->input('hobiolahraga'), 'organisasi' => $request->input('hobiorganisasi'), 'lain' => $request->input('hobilainnya')
        ]);
    }

/**
     * 1. Mengelola Parameter Awal Pembagian Kelas Siswa (GET)
     */
    public function pembagianKelas()
    {
        // Mengambil data penanda tingkat untuk operasional pembagian kelas
        $tampilsiswa   = DB::table('siswa_smp')->where('status_aktif', 'Aktif')->get(); // Menggunakan salah satu tabel jenjang master
        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilta      = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
        
        return view('pages.raport.siswa.v_bagi_kelas', compact('tampilsiswa', 'tampiltingkat', 'tampilta'));
    }

    /**
     * 2. Filter Penyaringan Data Untuk Keperluan Pengeditan Masal (GET/POST)
     */
    public function editDataSiswa(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $userSession = DB::table('pegawai')->where('nrp', $nrp)->first();
        $idsekolah = $userSession->id_sekolah ?? 1;
        
        $sekolahInfo = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolahInfo->id_jenjang ?? null;

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        // Penyaringan unit hak kelola sekolah
        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        } else {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        }

        $id_sekolah_post = $request->input('id_sekolah') ?? $idsekolah;
        $id_tahun_post   = $request->input('id_tahun');
        $tampilsiswa     = collect();

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $id_sekolah_post)
            ->get();

        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            $tampilsiswa = DB::table("siswa_" . $siswa)
                ->where('id_tahun', $id_tahun_post)
                ->where('id_sekolah', $id_sekolah_post)
                ->orderBy('id_siswa', 'asc')
                ->get();
        }

        return view('pages.raport.siswa.v_edit_data_siswa', compact('ta', 'taktif', 'sekolah', 'jpen', 'tampilsiswa'));
    }

    /**
     * 3. Memuat Lembar Form Modifikasi Data Individu Siswa (GET)
     */
    public function editSiswa($kode)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah_user = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $transportasi  = DB::table('moda_transportasi')->orderBy('nama_moda', 'asc')->get();
        $tampiltingkat = DB::table('tingkat_pendidikan')->get();
        $tampilprofesi = DB::table('profesi')->get();
        $tampilta      = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $kebutuhan     = DB::table('kebutuhan_khusus')->get();
        $prov          = DB::table('provinsi')->orderBy('nama', 'asc')->get();

        $kod = substr($kode, 0, 3);
        $skl = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $kod)->first();
        $dbse = strtolower($skl->nama_jenjang);

        $djenjang = $skl->nama_jenjang;
        $tpa = match($djenjang) { "TK" => "1", "SD" => "2", "SMP" => "3", "SMA" => "4", default => "0" };
        $tingkatkelas = DB::table('tingkatan_kelas')->where('id_jenjang', $skl->id_jenjang)->get();

        $tampilsiswa = DB::table("siswa_" . $dbse)->get();
        $qsiswa      = DB::table("siswa_" . $dbse)->where('id_siswa', $kode)->get();
        
        // Memuat komponen wilayah administratif kab/kec/kel secara dinamis
        $kab = collect(); $kec = collect(); $kel = collect();
        foreach ($qsiswa as $qs) {
            $kab = DB::table('kabupaten')->where('id_prov', $qs->provinsi)->get();
            $kec = DB::table('kecamatan')->where('id_kab', $qs->kab)->get();
            $kel = DB::table('kelurahan')->where('id_kec', $qs->kec)->get();
        }

        $qsehat      = DB::table("kesehatan_siswa_" . $dbse)->where('id_siswa', $kode)->get();
        $qayah       = DB::table("ortu_ayah_" . $dbse)->where('id_siswa', $kode)->get();
        $qibu        = DB::table("ortu_ibu_" . $dbse)->where('id_siswa', $kode)->get();
        $qwali       = DB::table("ortu_wali_" . $dbse)->where('id_siswa', $kode)->get();
        
        $kabwali = collect(); $kecwali = collect(); $kelwali = collect();
        foreach ($qwali as $qw) {
            $kabwali = DB::table('kabupaten')->where('id_prov', $qw->provinsi)->get();
            $kecwali = DB::table('kecamatan')->where('id_kab', $qw->kab)->get();
            $kelwali = DB::table('kelurahan')->where('id_kec', $qw->kec)->get();
        }

        $qpindah     = DB::table("pindah_masuk_siswa_" . $dbse)->where('id_siswa', $kode)->get();
        $qhobi       = DB::table("hobi_" . $dbse)->where('id_siswa', $kode)->get();
        $qpendidikan = DB::table("pendidikan_siswa_" . $dbse)->where('id_siswa', $kode)->get();

        // Penghitungan total baris riwayat data sekunder
        $hsehat      = DB::table("kesehatan_siswa_" . $dbse)->where('id_siswa', $kode)->count();
        $hayah       = DB::table("ortu_ayah_" . $dbse)->where('id_siswa', $kode)->count();
        $hibu        = DB::table("ortu_ibu_" . $dbse)->where('id_siswa', $kode)->count();
        $hwali       = DB::table("ortu_wali_" . $dbse)->where('id_siswa', $kode)->count();
        $hpindah     = DB::table("pindah_masuk_siswa_" . $dbse)->where('id_siswa', $kode)->count();
        $hhobi       = DB::table("hobi_" . $dbse)->where('id_siswa', $kode)->count();
        $hpendidikan = DB::table("pendidikan_siswa_" . $dbse)->where('id_siswa', $kode)->count();

        return view('pages.raport.siswa.v_edit_siswa', compact(
            'transportasi', 'tampiltingkat', 'tampilprofesi', 'tampilta', 'kebutuhan', 'prov', 'djenjang', 'tpa', 'tingkatkelas',
            'tampilsiswa', 'qsiswa', 'kab', 'kec', 'kel', 'qsehat', 'qayah', 'qibu', 'qwali', 'kabwali', 'kecwali', 'kelwali',
            'qpindah', 'qhobi', 'qpendidikan', 'hsehat', 'hayah', 'hibu', 'hwali', 'hpindah', 'hhobi', 'hpendidikan'
        ));
    }

    /**
     * 4. Eksekutor Penyimpan Pembaruan Hasil Pengeditan Siswa (POST)
     */
    public function saveEditSiswa(Request $request)
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;
        
        $pnd = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->first();
        $siswa = strtolower($pnd->nama_jenjang);

        $kode = $request->input('id_siswa');

        $nsiswa = [
            'nisn' => $request->input('nisn'), 'nama_lengkap' => $request->input('nama_lengkap'), 'nama_panggilan' => $request->input('nama_panggilan'),
            'jk' => $request->input('jk'), 'tempat_lahir' => $request->input('tempat_lahir'), 'tanggal_lahir' => $request->input('tanggal_lahir'),
            'agama' => $request->input('agama'), 'warga_negara' => $request->input('warganegara'), 'email' => $request->input('email'),
            'status_anak' => $request->input('hubungan_anak'), 'status_yatim' => $request->input('status_yatim'), 'tinggal_bersama' => $request->input('tinggal_bersama'),
            'bahasa' => $request->input('bahasa'), 'rt' => $request->input('rt'), 'rw' => $request->input('rw'), 'jalan' => $request->input('jln'),
            'desa' => $request->input('desa'), 'kec' => $request->input('kec'), 'kab' => $request->input('kab'), 'provinsi' => $request->input('prov'),
            'kodepos' => $request->input('kodepos'), 'anak_ke' => $request->input('anak_ke'), 'sdr_kandung' => $request->input('saudara_kandung'),
            'sdr_tiri' => $request->input('saudara_tiri'), 'sdr_angkat' => $request->input('saudara_angkat'), 'telepon' => $request->input('telp'),
            'jarak' => $request->input('jarak'), 'transport' => $request->input('sarana'), 'jam' => $request->input('jam'), 'menit' => $request->input('menit'),
            'arsip_nisn' => $request->input('arsip_nisn') == "Y" ? "Y" : "T", 'arsip_akte' => $request->input('arsip_akte') == "Y" ? "Y" : "T",
            'arsip_kk' => $request->input('arsip_kk') == "Y" ? "Y" : "T", 'arsip_ijazah' => $request->input('arsip_ijazah') == "Y" ? "Y" : "T", 'arsip_skhun' => $request->input('arsip_skhun') == "Y" ? "Y" : "T",
            'tgl_masuk' => $request->input('tanggal_masuk'), 'id_kelas_awal' => $request->input('tk_awal'), 'id_tahun' => $request->input('tahun_akademik'),
            'status_aktif' => $request->input('status_aktif'), 'id_sekolah' => $idsekolah, 'nik' => $request->input('nik'),
            'status_awal_daftar' => $request->input('status_awal_daftar'), 'no_akte' => $request->input('no_akte'), 'layak_pip' => $request->input('layak_pip'),
            'alasan_pip' => $request->input('alasan_pip'), 'kode_bank' => $request->input('kode_bank'), 'no_rekening' => $request->input('no_rekening'),
            'rekening_an' => $request->input('rekening_an'), 'penerima_kps' => $request->input('penerima_kps'), 'no_kps' => $request->input('no_kps'),
            'penerima_kip' => $request->input('penerima_kip'), 'no_kip' => $request->input('no_kip'), 'nama_kip' => $request->input('nama_kip'), 'no_kks' => $request->input('no_kks'),
        ];
        
        $update_siswa = DB::table("siswa_" . $siswa)->where('id_siswa', $kode)->update($nsiswa);

        // Menggunakan skema Sakti updateOrInsert agar memotong separuh logika percabangan if/else legacy
        DB::table("kesehatan_siswa_" . $siswa)->updateOrInsert(
            ['id_siswa' => $kode],
            [
                'golongan_darah' => $request->input('goldar'), 'penyakit' => $request->input('penyakit'), 'kelainan' => $request->input('kelainan'),
                'id_kebutuhan_khusus' => $request->input('kebutuhan_khusus_siswa'), 'tinggi_badan' => $request->input('tb'), 'berat_badan' => $request->input('bb')
            ]
        );

        // Update Ortu Ayah
        DB::table("ortu_ayah_" . $siswa)->updateOrInsert(
            ['id_siswa' => $kode],
            [
                'nama' => $request->input('nama_ayah'), 'tmp_lahir' => $request->input('tempat_lahir_ayah'), 'tgl_lahir' => $request->input('tgl_lahir_ayah'),
                'agama' => $request->input('agama_ayah'), 'kewarganegaraan' => $request->input('warganegara_ayah'), 'id_tingkat_pendidikan' => $request->input('pterakhir_ayah'),
                'nama_institusi' => $request->input('institusi_pendidikan_ayah'), 'id_profesi' => $request->input('profesi_ayah'), 'penghasilan' => $request->input('penghasilan_ayah'),
                'status' => $request->input('status_ayah'), 'rt' => $request->input('rt'), 'rw' => $request->input('rw'), 'jalan' => $request->input('jln'),
                'desa' => $request->input('desa'), 'kecamatan' => $request->input('kec'), 'kabupaten' => $request->input('kab'), 'provinsi' => $request->input('prov'),
                'no_telepon' => $request->input('no_telp_ayah'), 'no_telepon_ayah2' => $request->input('no_telp_ayah2'), 'kebutuhan_khusus' => $request->input('kebutuhan_khusus_ayah'),
                'email' => $request->input('email_ayah'), 'nik' => $request->input('nik_ayah'), 'nrp' => $request->input('nrp_ayah')
            ]
        );

        // Update Ortu Ibu
        DB::table("ortu_ibu_" . $siswa)->updateOrInsert(
            ['id_siswa' => $kode],
            [
                'nama' => $request->input('nama_ibu'), 'tmp_lahir' => $request->input('tempat_lahir_ibu'), 'tgl_lahir' => $request->input('tgl_lahir_ibu'),
                'agama' => $request->input('agama_ibu'), 'kewarganegaraan' => $request->input('warganegara_ibu'), 'id_tingkat_pendidikan' => $request->input('pterakhir_ibu'),
                'nama_institusi' => $request->input('institusi_pendidikan_ibu'), 'id_profesi' => $request->input('profesi_ibu'), 'penghasilan' => $request->input('penghasilan_ibu'),
                'status' => $request->input('status_ibu'), 'rt' => $request->input('rt'), 'rw' => $request->input('rw'), 'jalan' => $request->input('jln'),
                'desa' => $request->input('desa'), 'kecamatan' => $request->input('kec'), 'kabupaten' => $request->input('kab'), 'provinsi' => $request->input('prov'),
                'no_telepon' => $request->input('no_telp_ibu'), 'no_telepon_ibu2' => $request->input('no_telp_ibu2'), 'kebutuhan_khusus' => $request->input('kebutuhan_khusus_ibu'),
                'email' => $request->input('email_ibu'), 'nik' => $request->input('nik_ibu'), 'nrp' => $request->input('nrp_ibu')
            ]
        );

        // Update Ortu Wali (Jika Nama Wali Diisi)
        if (!empty($request->input('nama_wali'))) {
            DB::table("ortu_wali_" . $siswa)->updateOrInsert(
                ['id_siswa' => $kode],
                [
                    'nama' => $request->input('nama_wali'), 'tmp_lahir' => $request->input('tempat_lahir_wali'), 'tgl_lahir' => $request->input('tgl_lahir_wali'),
                    'agama' => $request->input('agama_wali'), 'kewarganegaraan' => $request->input('warganegara_wali'), 'id_tingkat_pendidikan' => $request->input('pterakhir_wali'),
                    'nama_institusi' => $request->input('institusi_pendidikan_wali'), 'id_profesi' => $request->input('profesi_wali'), 'penghasilan' => $request->input('penghasilan_wali'),
                    'status' => $request->input('status_wali'), 'rt' => $request->input('rt_wali'), 'rw' => $request->input('rw_wali'), 'jalan' => $request->input('jalan_wali'),
                    'desa' => $request->input('desa_wali'), 'kecamatan' => $request->input('kec_wali'), 'kabupaten' => $request->input('kab_wali'), 'provinsi' => $request->input('prov_wali'),
                    'no_telepon' => $request->input('no_telp_wali'), 'no_telepon_wali2' => $request->input('no_telp_wali2'), 'kebutuhan_khusus' => $request->input('kebutuhan_khusus_wali'),
                    'email' => $request->input('email_wali'), 'nik' => $request->input('nik_wali'), 'nrp' => $request->input('nrp_wali')
                ]
            );
        }

        // Update Mutasi Pindah Masuk (Jika Riwayat Diisi)
        if (!empty($request->input('alasan_pindah_sini'))) {
            $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
            DB::table("pindah_masuk_siswa_" . $siswa)->updateOrInsert(
                ['id_siswa' => $kode],
                [
                    'no_surat_pindah' => $request->input('no_surat_pindah_sini'), 'tgl_pindah' => $request->input('tanggal_masuk'), 'id_tahun' => $taktif->id_tahun ?? 1,
                    'pindah_sini_karena' => $request->input('pindah_sini_karena'), 'nama_sekolah' => $request->input('nama_sekolah_awal'), 'alamat_sekolah' => $request->input('alamat_sekolah_awal')
                ]
            );
        }

        // Update Hobi Siswa
        DB::table("hobi_" . $siswa)->updateOrInsert(
            ['id_siswa' => $kode],
            [
                'seni' => $request->input('hobiseni'), 'olahraga' => $request->input('hobiolahraga'), 'organisasi' => $request->input('hobiorganisasi'), 'lain' => $request->input('hobilainnya')
            ]
        );

        // Update Looping Riwayat Jenjang Pendidikan Asal Siswa
        $jrpendidikan = $request->input('jrpendidikan') ?? 0;
        for ($i = 1; $i <= $jrpendidikan; $i++) {
            $nmjenjang = $request->input('jenjang' . $i);
            $idjenjang = DB::table('jenjang_pendidikan')->where('nama_jenjang', $nmjenjang)->value('id_jenjang');
            if ($idjenjang) {
                DB::table("pendidikan_siswa_" . $siswa)->updateOrInsert(
                    ['id_siswa' => $kode, 'id_jenjang' => $idjenjang],
                    [
                        'sekolah_asal' => $request->input('sekolah_asal' . $i), 'tanggal_ijazah' => $request->input('tanggal_ijazah' . $i),
                        'no_ijazah' => $request->input('no_ijazah' . $i), 'tanggal_skhu' => $request->input('tgskhu' . $i),
                        'no_skhu' => $request->input('noskhu' . $i), 'no_ujian' => $request->input('noujian' . $i), 'status_sekolah' => $request->input('status_sekolah' . $i)
                    ]
                );
            }
        }

        return redirect()->route('raport.siswa.edit_data_siswa')->with('sukses', 'Data profil kesiswaan berhasil diperbarui.');
    }

 //=============================== Pilih Desa ==============================================//
 public function pilihDesa(Request $request)
    {
        // Mendeteksi request parameter id_kecamatan dari berbagai input form (Siswa, Ayah, Ibu, Wali, Tinggal)
        $idkec = $request->get('kec') 
            ?? ($request->get('kec_ayah') 
            ?? ($request->get('kec_ibu') 
            ?? ($request->get('kectgl') ?? null)));

        $desa = DB::table('kelurahan')
            ->where('id_kec', $idkec)
            ->orderBy('nama', 'asc')
            ->get();

        // Mengembalikan data parsial menuju wadah penampung JQuery HTML
        return view('pages.raport.siswa.partials.f_pilihdesa', compact('desa'));
    }

    /**
     * 2. AJAX: Memuat Tingkatan Kelas Berdasarkan Unit Sekolah (GET)
     */
    public function pilihTingkat(Request $request)
    {
        $id_sekolah = $request->get('id_sekolah');
        
        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $id_sekolah)
            ->get();

        $djenjang = ''; $tpa = "0"; $tingkatkelas = collect();
        foreach ($jpen as $ab) {
            $djenjang = $ab->nama_jenjang;
            $tpa = match($djenjang) { "TK", "SD" => "1", "SMP" => "2", "SMA" => "3", default => "0" };
            $tingkatkelas = DB::table('tingkatan_kelas')->where('id_jenjang', $ab->id_jenjang)->get();
        }

        return view('pages.raport.siswa.partials.cektingkat', compact('djenjang', 'tpa', 'tingkatkelas'));
    }

    /**
     * 3. Halaman Monitoring Siswa Aktif Berjalan (GET/POST)
     */
    public function siswaAktif(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        
        $sekolahInfo = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolahInfo->id_jenjang ?? null;

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        } else {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        }

        $id_sekolah_post = $request->input('id_sekolah') ?? $idsekolah;
        $tampilsiswa = collect();

        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $id_sekolah_post)->get();
        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            $tampilsiswa = DB::table("siswa_" . $siswa)
                ->where('id_sekolah', $id_sekolah_post)
                ->where('status_aktif', 'Aktif')
                ->orderBy('id_siswa', 'asc')
                ->get();
        }

        return view('pages.raport.siswa.v_siswa_aktif', compact('ta', 'taktif', 'sekolah', 'tampilsiswa', 'idsekolah'));
    }

    /**
     * 4. Halaman Monitoring Mutasi Keluar / Siswa Pindah (GET/POST)
     */
    public function siswaPindah(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        } else {
            if (in_array($id_jenjang, ["2", "3"])) {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        }

        $id_sekolah_post = $request->input('id_sekolah') ?? $idsekolah;
        $tampilsiswa = collect();

        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $id_sekolah_post)->get();
        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            $tampilsiswa = DB::table("pindah_keluar_siswa_" . $siswa)
                ->join("siswa_" . $siswa, "pindah_keluar_siswa_" . $siswa . ".id_siswa", '=', "siswa_" . $siswa . ".id_siswa")
                ->where("siswa_" . $siswa . ".id_sekolah", $id_sekolah_post)
                ->orderBy('nama_lengkap', 'asc')
                ->select("pindah_keluar_siswa_" . $siswa . ".*", "siswa_" . $siswa . ".nama_lengkap", "siswa_" . $siswa . ".nis", "siswa_" . $siswa . ".jk")
                ->get();
        }

        return view('pages.raport.siswa.v_siswa_pindah_keluar', compact('ta', 'taktif', 'sekolah', 'tampilsiswa'));
    }

    /**
     * 5. Form Pencatatan Mutasi Keluar Siswa Baru (GET)
     */
    public function inputSiswaPindah()
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $sekolah = DB::table('sekolah')->where('kategori', 'sekolah')->get();
        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->get();
        
        $tampilsiswa = collect();
        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            $tampilsiswa = DB::table("siswa_" . $siswa)
                ->where('status_aktif', 'Aktif')
                ->where('id_sekolah', $idsekolah)
                ->get();
        }

        return view('pages.raport.siswa.v_input_siswa_pindah', compact('sekolah', 'tampilsiswa'));
    }

    /**
     * 6. Proses Eksekusi Simpan Mutasi Keluar Siswa (POST)
     */
    public function tambahSiswaPindah(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $nis = $request->input('nis');
        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->get();
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $pindah_sukses = false;
        foreach ($jpen as $pnd) {
            $siswa = strtolower($pnd->nama_jenjang);
            $ids = DB::table("siswa_" . $siswa)->where('nis', $nis)->value('id_siswa');

            if ($ids) {
                // Insert riwayat mutasi keluar
                DB::table("pindah_keluar_siswa_" . $siswa)->insert([
                    'id_siswa'           => $ids,
                    'no_surat_pindah'    => $request->input('no_surat_pindah'),
                    'tgl_pindah'         => $request->input('tanggal_pindah'),
                    'id_tahun'           => $id_tahun,
                    'pindah_sini_karena' => $request->input('pindah_karena'),
                    'alasan_pindah'      => $request->input('alasan_pindah'),
                    'nama_sekolah'       => $request->input('nama_sekolah'),
                    'alamat_sekolah'     => $request->input('alamat_sekolah')
                ]);

                // Nonaktifkan status siswa aktif
                $pindah_sukses = DB::table("siswa_" . $siswa)->where('id_siswa', $ids)->update(['status_aktif' => 'Tidak Aktif']);
            }
        }

        return redirect()->route('raport.siswa.siswa_pindah')->with($pindah_sukses ? 'sukses' : 'gagal', $pindah_sukses ? 'Data berhasil disimpan' : 'Gagal memproses mutasi.');
    }

    /**
     * 7. Unduh File Spreadsheet Laporan Siswa Aktif Berjalan (GET Excel)
     */
    public function exportExcelSiswaAktif($id_sekolah)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->value('id_jenjang');
        $dj = DB::table('jenjang_pendidikan')->where('id_jenjang', $id_jenjang)->value('nama_jenjang');
        $nama_sekolah = DB::table('sekolah')->where('id_sekolah', $id_sekolah)->value('nama');
        $nama_pengunduh = DB::table('pegawai')->where('nrp', $nrp)->value('nama');

        $db = strtolower($dj);
        $data_siswa = DB::table("siswa_" . $db)
            ->where('id_sekolah', $id_sekolah)
            ->where('status_aktif', 'Aktif')
            ->orderBy('nis', 'asc')
            ->get();

        return response()->view('exports.siswa_aktif_excel', [
            'data' => $data_siswa,
            'nama_sekolah' => $nama_sekolah,
            'nama_pengunduh' => $nama_pengunduh,
            'db' => $db
        ])
        ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
        ->header('Content-Disposition', 'attachment; filename=Laporan_Data_Siswa_Aktif.xls')
        ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
        ->header('Expires', '0');
    }

//===============================Input kelompok Al Quran=====================
/**
     * 1. Manajemen Master Kelompok Al-Quran (GET)
     */
    public function kelompokAlquran(Request $request)
    {
        $nrp = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('id_sekolah', $idsekolah)
            ->get();

        $ta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $tahun = DB::table('tahun_akademik')->get();

        $siswa_aktif = collect();
        $pegawai     = collect();
        $kelompok    = collect();
        $siswa_db    = 'smp';

        foreach ($jpen as $pnd) {
            $siswa_db = strtolower($pnd->nama_jenjang);
            $siswa_aktif = DB::table("siswa_" . $siswa_db)->where('status_aktif', 'Aktif')->where('id_sekolah', $idsekolah)->orderBy('nama_lengkap', 'asc')->get();
            $pegawai     = DB::table('pegawai')->where('status_aktf', 'Aktif')->where('id_sekolah', $idsekolah)->orderBy('nama', 'asc')->get();
            $kelompok    = DB::table("m_alquran_" . $siswa_db)->get();
        }

        // Jalankan Aksi Toggle Status Aktif (ON/OFF) Kelompok via Parameter Parameter Segment URI
        $id_kelmpk = $request->segment(3);
        if (!empty($id_kelmpk)) {
            $current_status = DB::table("m_alquran_" . $siswa_db)->where('id_kel_alquran', $id_kelmpk)->value('status');
            $new_status = ($current_status == 'on') ? 'off' : 'on';
            
            DB::table("m_alquran_" . $siswa_db)->where('id_kel_alquran', $id_kelmpk)->update(['status' => $new_status]);
            return redirect()->route('raport.siswa.kelompok_alquran');
        }

        return view('pages.raport.siswa.kelompok_alquran', compact('siswa_aktif', 'pegawai', 'kelompok', 'ta', 'tahun'));
    }

    /**
     * 2. Menyimpan Master & Anggota Kelompok Al-Quran Baru (POST)
     */
    public function simpanKelompokAlquran(Request $request)
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;

        $pnd = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->first();
        $siswa_db = strtolower($pnd->nama_jenjang);

        $nrp            = $request->input('nrp');
        $nama_kel       = $request->input('nama_kelompok');
        $id_tahun_post  = $request->input('ta');
        $id_siswa       = $request->input('id_siswa') ?? [];

        // Insert ke Master Kelompok Al-Quran
        $id_master = DB::table("m_alquran_" . $siswa_db)->insertGetId([
            'nama_kel_alquran' => $nama_kel,
            'id_tahun'         => $id_tahun_post,
            'nrp_pembimbing'   => $nrp,
            'status'           => 'on'
        ]);

        // Bulk Insert Anggota untuk Efisiensi RAM Server
        $batch_anggota = [];
        foreach ($id_siswa as $sid) {
            if (!empty($sid)) {
                $batch_anggota[] = [
                    'id_siswa' => $sid,
                    'kelompok' => $id_master,
                    'status'   => 'ON'
                ];
            }
        }

        if (count($batch_anggota) > 0) {
            DB::table("anggota_alquran_" . $siswa_db)->insert($batch_anggota);
        }

        return redirect()->route('raport.siswa.kelompok_alquran')->with('sukses', 'Kelompok Al-Quran berhasil dibentuk.');
    }

    /**
     * 3. Lembar Rincian / Detail Anggota Kelompok Al-Quran (GET)
     */
    public function detailKelompokAlquran($kelompok)
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;

        $pnd = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->first();
        $siswa_db = strtolower($pnd->nama_jenjang);

        $kelompok_info = DB::table("m_alquran_" . $siswa_db)->where('id_kel_alquran', $kelompok)->first();
        
        $anggota = DB::table("anggota_alquran_" . $siswa_db)
            ->join("siswa_" . $siswa_db, "anggota_alquran_" . $siswa_db . ".id_siswa", '=', "siswa_" . $siswa_db . ".id_siswa")
            ->where('kelompok', $kelompok)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('pages.raport.siswa.detail_kelompok_alquran', compact('kelompok_info', 'anggota'));
    }

    /**
     * 4. Manajemen Modul Bimbingan Belajar / Bimbel (GET)
     */
    public function kelompokBimbel()
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;

        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $mapel = DB::table('mata_pelajaran')->where('id_sekolah', $idsekolah)->get();

        $siswa_aktif = collect();
        $pegawai     = collect();
        $kelompok    = collect();
        $siswa_db    = 'smp';

        foreach ($jpen as $pnd) {
            $siswa_db = strtolower($pnd->nama_jenjang);
            $siswa_aktif = DB::table("siswa_" . $siswa_db)->where('status_aktif', 'Aktif')->where('id_sekolah', $idsekolah)->orderBy('nama_lengkap', 'asc')->get();
            $pegawai     = DB::table('pegawai')->where('status_aktf', 'Aktif')->where('id_sekolah', $idsekolah)->orderBy('nama', 'asc')->get();
            $kelompok    = DB::table('kelompok_bimbel')->where('id_sekolah', $idsekolah)->get();
        }

        return view('pages.raport.siswa.kelompok_bimbel', compact('siswa_aktif', 'pegawai', 'kelompok', 'taktif', 'mapel'));
    }

    /**
     * 5. Menyimpan Master & Anggota Rombel Bimbel (POST)
     */
    public function simpanKelompokBimbel(Request $request)
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;

        $pnd = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->first();
        $siswa_db = strtolower($pnd->nama_jenjang);

        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();

        $id_master = DB::table('kelompok_bimbel')->insertGetId([
            'nama_kel_bimbel' => $request->input('nama_kelompok'),
            'id_tahun'         => $taktif->id_tahun ?? 1,
            'id_mapel'         => $request->input('id_mapel'),
            'id_sekolah'       => $idsekolah,
            'nrp_pembimbing'   => $request->input('nrp'),
            'status'           => 'ON'
        ]);

        $id_siswa = $request->input('id_siswa') ?? [];
        $batch_anggota = [];
        
        foreach ($id_siswa as $sid) {
            if (!empty($sid)) {
                $batch_anggota[] = [
                    'id_siswa' => $sid,
                    'kelompok' => $id_master,
                    'status'   => 'ON'
                ];
            }
        }

        if (count($batch_anggota) > 0) {
            DB::table("anggota_bimbel_" . $siswa_db)->insert($batch_anggota);
        }

        return redirect()->route('raport.siswa.kelompok_bimbel')->with('sukses', 'Kelompok Belajar Siswa Berhasil Disimpan.');
    }

    /**
     * 6. AJAX: Memuat Anggota Kelas Berdasarkan Count Input Jumlah Kelas (GET)
     */
    public function pilihKelas(Request $request)
    {
        $ar = session('nrp') ?? auth()->user()?->nrp;
        $idsekolah = DB::table('pegawai')->where('nrp', $ar)->value('id_sekolah') ?? 1;
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();

        $kelas = DB::table('kelas')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $taktif->id_tahun ?? 1)
            ->orderBy('nama_kelas', 'asc')
            ->get();

        return view('pages.raport.siswa.partials.f_jml_kelas', compact('kelas'));
    }

    // =========================================================================
    // 1. INPUT PRESTASI SISWA
    // =========================================================================
    public function inputPrestasiSiswa(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('sekolah.id_sekolah', $idsekolah)
            ->get();

        $idthn = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $tahun = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        // Pengkondisian saringan sekolah berdasarkan hak akses jenjang
        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')
                ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                ->orderBy('id_sekolah', 'asc')
                ->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                    ->whereIn('id_jenjang', ['2', '3'])
                    ->get();
            } else {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah', 'id_sekolah' => $idsekolah])
                    ->orderBy('id_sekolah', 'asc')
                    ->get();
            }
        }

        $ikutserta = collect([]);
        $peserta = collect([]);
        $dbse = 'sma'; // Default fallback jenjang

        foreach ($jpen as $pnd) {
            $nma = strtolower($pnd->nama_jenjang);
            $dbse = $nma;
            
            $id_tahun = $request->input('id_tahun');
            
            $ikutserta = DB::table('siswa_event_lomba_' . $dbse)
                ->where(['id_sekolah' => $idsekolah, 'id_tahun' => $id_tahun])
                ->orderBy('tanggal_mulai', 'asc')
                ->get(); 
                
            $peserta = DB::table('siswa_peserta_lomba_' . $dbse)->get();

            $siswa = DB::table('siswa_' . $dbse)
                ->where(['status_aktif' => 'Aktif', 'id_sekolah' => $idsekolah])
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pages.raport.master.prestasi.input_prestasi', compact(
            'jpen', 'idthn', 'tahun', 'sekolah', 'dbse', 'ikutserta', 'peserta', 'siswa'
        ));
    }

    // =========================================================================
    // 2. DATA PARTISIPASI / PRESTASI SISWA
    // =========================================================================
    public function dataPrestasiSiswa(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $idthn = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $tahun = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')
                ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                ->orderBy('id_sekolah', 'asc')
                ->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                    ->whereIn('id_jenjang', ['2', '3'])
                    ->get();
            } else {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah', 'id_sekolah' => $idsekolah])
                    ->orderBy('id_sekolah', 'asc')
                    ->get();
            }
        }

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('sekolah.id_sekolah', $idsekolah)
            ->get();

        $ikutserta = collect([]);
        $peserta_grup = [];
        $dbse = 'sma';
        
        // Ambil input id_sekolah dari filter form view, fallback ke pegawai idsekolah
        $id_sekolah_input = $request->input('id_sekolah') ?? $idsekolah;
        $id_tahun = $request->input('id_tahun') ?? ($idthn->id_tahun ?? 1);

        foreach ($jpen as $pnd) {
            $nma = strtolower($pnd->nama_jenjang);
            $dbse = $nma;
            
            // Query utama rekap data prestasi/event lomba berdasarkan filter sekolah & tahun
            $ikutserta = DB::table('siswa_prestasi_lomba_' . $dbse)
                ->where([
                    'id_sekolah' => $id_sekolah_input, 
                    'id_tahun' => $id_tahun
                ])
                ->orderBy('tanggal_mulai', 'asc')
                ->get();  

            // Jika Anda memerlukan data mapping grup peserta per event lomba untuk ditampilkan di tabel view:
            $peserta_raw = DB::table('siswa_peserta_lomba_' . $dbse)
                ->join('siswa_' . $dbse, 'siswa_peserta_lomba_' . $dbse . '.id_siswa', '=', 'siswa_' . $dbse . '.id_siswa')
                ->get();

            foreach ($peserta_raw as $p) {
                $peserta_grup[$p->id_event_lomba][] = $p;
            }
        }

        return view('pages.raport.master.prestasi.prestasi_siswa', compact(
            'idthn', 'tahun', 'sekolah', 'jpen', 'dbse', 'id_tahun', 'idsekolah', 'ikutserta', 'peserta_grup'
        ));
    }

    // =========================================================================
    // 3. EDIT PRESTASI SISWA
    // =========================================================================
    public function editPrestasiSiswa(Request $request)
    {
        $nrp = session('nrp') ?? (auth()->user()->nrp ?? null);
        $idsekolah = DB::table('pegawai')->where('nrp', $nrp)->value('id_sekolah') ?? 1;
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah)->value('id_jenjang');

        $idthn = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->first();
        $tahun = DB::table('tahun_akademik')->orderBy('id_tahun', 'asc')->get();

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')
                ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                ->orderBy('id_sekolah', 'asc')
                ->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah'])
                    ->whereIn('id_jenjang', ['2', '3'])
                    ->get();
            } else {
                $sekolah = DB::table('sekolah')
                    ->where(['status_aktif' => 'on', 'kategori' => 'Sekolah', 'id_sekolah' => $idsekolah])
                    ->orderBy('id_sekolah', 'asc')
                    ->get();
            }
        }

        $jpen = DB::table('sekolah')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
            ->where('sekolah.id_sekolah', $idsekolah)
            ->get();

        $ikutserta = collect([]);
        $dbse = 'sma';
        $id_tahun = $request->input('id_tahun');

        foreach ($jpen as $pnd) {
            $nma = strtolower($pnd->nama_jenjang);
            $dbse = $nama;
            
            $ikutserta = DB::table('siswa_prestasi_lomba_' . $dbse)
                ->where(['id_sekolah' => $idsekolah, 'id_tahun' => $id_tahun])
                ->orderBy('tanggal_mulai', 'asc')
                ->get();  
        }

        return view('pages.siswa.edit_prestasi_siswa', compact(
            'idthn', 'tahun', 'sekolah', 'jpen', 'dbse', 'id_tahun', 'idsekolah', 'ikutserta'
        ));
    }
}
?>