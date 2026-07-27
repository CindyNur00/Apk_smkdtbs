<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;    
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\RaportController;
use App\Http\Controllers\RboardingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\RaportBoardingController;
use App\Http\Controllers\RaportP5Controller;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\EkstrakulikulerController;

// ── Login ──
Route::get('/login', function () {
    return redirect()->route('signin'); 
})->name('login');

// Pastikan rute aslinya tetap ada
Route::get('/signin', [LoginController::class, 'index'])->name('login'); 
Route::post('/login/proses', [LoginController::class, 'proses'])->name('login.proses');


// Sisanya tetap sama
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/profile', [AdminController::class, 'profil'])->name('profile');
    Route::patch('/profile', [AdminController::class, 'kelola_login'])->name('profile.update');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
// dashboard pages
Route::get('/', function () {
    return view('pages.dashboard.ecommerce', ['title' => ' Dashboard']);
})->name('dashboard');

// Ubah bagian ini dari '/penilaian/input-kkm' menjadi '/penilaian/inputnilai'
Route::get('/penilaian/inputnilai', function () {
    $th = request('th', 1);
    $semester = DB::table('satuan_waktu_pendidikan')->get();
    $tjml_mapel = []; 
    $tjml = [];

    return view('pages.penilaian.inputnilai', [
        'title' => 'Input Nilai KKM',
        'th' => $th,
        'semester' => $semester,
        'tjml_mapel' => $tjml_mapel,
        'tjml' => $tjml
    ]);
})->name('penilaian.inputnilai');

Route::prefix('/penilaian')->name('penilaian.')->group(function () {
    
    // 1. Halaman Kelola Data Rekap Nilai
    Route::get('/nilai_akhir/data_nilai', [PenilaianController::class, 'indexDataNilai'])->name('nilai_akhir.data_nilai');
    Route::post('/nilai_akhir/data_nilai', [PenilaianController::class, 'indexDataNilaiFilter'])->name('nilai_akhir.data_nilai.filter');
    
    // 2. Halaman Form Input Nilai Akhir
    Route::get('/nilai_akhir/input_nilai', [PenilaianController::class, 'indexInputNilai'])->name('nilai_akhir.input_nilai');
    Route::post('/nilai_akhir/simpan_na', [PenilaianController::class, 'simpan_na'])->name('simpan_na');
    
    // 3. Halaman Format Excel (Download / Upload Import)
    Route::get('/nilai_akhir/format_nilai', [PenilaianController::class, 'indexFormatExcel'])->name('nilai_akhir.format_nilai');

    // =========================================================
    // JALUR AJAX DEPENDENCIES SIDE-CHAIN (Rantai Estafet Dropdown)
    // =========================================================
    Route::get('/nilai_akhir/ajax/lht_pilihperiode_options', [PenilaianController::class, 'lhtPilihperiode'])
         ->name('nilai_akhir.ajax.lht_pilihperiode_options');
         
    Route::get('/nilai_akhir/ajax/lht_pilihkelas_options', [PenilaianController::class, 'lhtPilihkelas'])
         ->name('nilai_akhir.ajax.lht_pilihkelas_options');
         
    Route::get('/nilai_akhir/ajax/lht_pilihjadwal_options', [PenilaianController::class, 'lhtPilihjadwal'])
         ->name('nilai_akhir.ajax.lht_pilihjadwal_options');

   Route::get('/nilai_akhir/ajax/lht_pilihjadwal_options',[PenilaianController::class, 'ajaxPilihJadwal'])
         ->name('nilai_akhir.ajax.lht_pilihjadwal_options');



});

Route::get('master/kelas/pilihankelas', [PenilaianController::class, 'pilihankelas'])
     ->name('master.kelas.ajax_pilihan');

Route::get('penilaian/pilihanjadwal', [PenilaianController::class, 'pilihanjadwal'])
     ->name('penilaian.ajax.pilihan_jadwal');

// =========================================================================
// SAKLAR GRUP UTAMA: MANAJEMEN EVALUASI & CETAK RAPORT SISWA
// =========================================================================
Route::prefix('/raport')->name('raport.')->group(function () {

    // -----------------------------------------------------------------
    // A. SUB-MENU: PENGATURAN PREDIKAT CAPAIAN (SPIRITUAL, SOSIAL, DLL)
    // -----------------------------------------------------------------
    Route::prefix('/master')->name('master.')->group(function () {

        Route::match(['get', 'post'], '/predikat_spiritual', [RaportController::class, 'predikatSpiritual'])
            ->name('predikat_spiritual');
            
        Route::match(['get', 'post'], '/predikat_sosial', [RaportController::class, 'predikatSosial'])
            ->name('predikat_sosial');
            
        Route::match(['get', 'post'], '/predikat_pengetahuan', [RaportController::class, 'predikatPengetahuan'])
            ->name('predikat_pengetahuan');
            
        Route::match(['get', 'post'], '/predikat_keterampilan', [RaportController::class, 'predikatKeterampilan'])
            ->name('predikat_keterampilan');

        Route::get('/ajax/ceksiswaabs', [RaportController::class, 'cekSiswaAbs'])
            ->name('ajax.ceksiswaabs');



    // -----------------------------------------------------------------
    // B. SUB-MENU: LEMBAR JURNAL INPUT KARAKTER & ABSENSI MANUAL
    // -----------------------------------------------------------------

        Route::match(['get', 'post'], '/nilai_spiritual', [RaportController::class, 'nilaiSpiritual'])
            ->name('nilai_spiritual');
            
        Route::match(['get', 'post'], '/nilai_sosial', [RaportController::class, 'nilaiSosial'])
            ->name('nilai_sosial');

        // -----------------------------------------------------------------

        Route::match(['get', 'post'], '/deskripsi/deskripsi_mapel', [RaportController::class, 'nilaiSosialSpiritual'])
            ->name('deskripsi.deskripsi_mapel');

        // Route untuk menampilkan halaman form upload (GET)
        Route::match(['get', 'post'],'/deskripsi/upload_deskripsi', [RaportController::class, 'showUploadDeskripsi'])
            ->name('deskripsi.upload_deskripsi.form');

        // Route untuk memproses file Excel (POST)
        Route::post('/deskripsi/upload_deskripsi/store', [RaportController::class, 'saveUploadDeskripsi'])
            ->name('deskripsi.upload_deskripsi.store');

        Route::post('/save_upload_deskripsi', [RaportController::class, 'saveUploadDeskripsi'])
            ->name('deskripsi.save_upload_deskripsi');

        Route::post('/deskripsi/download_format_deskripsi', [RaportController::class, 'downloadFormatDeskripsi'])
            ->name('deskripsi.download_format_deskripsi');

        // -----------------------------------------------------------------

        Route::match(['get', 'post'],'/absensi', [RaportController::class, 'absensi'])
            ->name('absensi');

        // Rute AJAX untuk menarik data siswa berdasarkan kelas pada form absensi
        Route::get('/ajax/ceksiswaabs', [RaportController::class, 'cekSiswaAbs'])
            ->name('ajax.ceksiswaabs');
            // ---------------------------------------------------------------------
            // 4. MANAGEMENT INPUT & REKAP ABSENSI JURNAL EKSKUL
            // --------------------------------------------------------------------
            
            // Halaman isian lembar matriks jurnal absensi bulanan ekskul
            Route::match(['get', 'post'], '/absensi-list', [App\Http\Controllers\EkstrakulikulerController::class, 'inputAbsensiEkstrakulikuler'])
                ->name('absensi_list');
            // Proses simpan/update lembar absensi berkala siswa
            Route::post('/absensi-save', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanAbsensiEkstrakulikuler'])
                ->name('absensi_save');
            // Jalur cetak / unduh print report rekap absensi ekskul per bulan (URL Segment Dinamis)
            Route::get('/download-absensi/{id_kelompok_ekskul}/{tahun}/{bulan}/{id_tahun}/{id_tingkatan_kelas}', [App\Http\Controllers\EkstrakulikulerController::class, 'downloadRekapAbsensiEkskulPerBulan'])
                ->name('download_absensi');

            // Jalur Halaman Utama & Simpan Interval Nilai
            Route::match(['get', 'post'],'/interval_nilai', [RaportController::class, 'intervalNilai'])
                ->name('interval_nilai');

            Route::post('/interval_nilai/store', [RaportController::class, 'intervalNilaiStore'])
                ->name('interval_nilai.store');
            
            // Jalur Pengubah Status Saklar (ON/OFF) via Link Target _blank
            Route::get('/interval_nilai/status/{id}/{status}', [RaportController::class, 'statusIntervalNilai'])
                    ->name('interval_nilai.status');

        // =========================================================================
        // KELOMPOK RUTE OPERASIONAL PERLOMBAAN & PRESTASI SISWA
        // =========================================================================
        Route::prefix('/prestasi')->name('prestasi.')->group(function () {
            
            // 1. Tampilan Awal Formulir Pendaftaran Keikutsertaan Lomba (GET)
            Route::get('/input_prestasi', [SiswaController::class, 'inputIkutSertaLomba'])
                ->name('input_prestasi');

            // 2. AJAX Endpoint: Memuat Daftar Siswa Delegasi Berdasarkan Unit Sekolah (GET)
            Route::get('/ajax/pilih_peserta', [SiswaController::class, 'pilihPeserta'])
                ->name('ajax.pilih_peserta');

            // 3. Eksekutor Penyimpan Data Pendaftaran Lomba Baru (POST)
            Route::post('/simpan_partisipasi', [SiswaController::class, 'simpanIkutSertaLomba'])
                ->name('simpan_partisipasi');

            Route::match(['get', 'post'], '/input_prestasi', [SiswaController::class, 'inputPrestasiSiswa'])
                ->name('input_prestasi');

            // Data Prestasi Siswa / Rekap (GET & POST)
            Route::match(['get', 'post'], '/prestasi_siswa', [SiswaController::class, 'dataPrestasiSiswa'])
                ->name('prestasi_siswa');

            // Edit Prestasi Siswa (GET & POST)
            Route::match(['get', 'post'], '/edit_prestasi', [SiswaController::class, 'editPrestasiSiswa'])
                ->name('edit_prestasi');

            // =========================================================================
            // KELOMPOK RUTE UNDUH REKAP EXCEL (MEMPERTAHANKAN FORMAT URL LAMA)
            // =========================================================================
            // 11. Download Excel Rekap Partisipasi Ikut Serta Lomba
            Route::get('/download_excel_partisipasi/{id_tahun}/{id_sekolah}', [SiswaController::class, 'downloadExcelIkutSertaLomba'])
                ->name('download_excel_partisipasi');

            // 12. Download Excel Rekap Hasil Capaian Prestasi Lomba Siswa
            Route::get('/download_excel_prestasi/{id_tahun}/{id_sekolah}', [SiswaController::class, 'downloadExcelPrestasiLomba'])
                ->name('download_excel_prestasi');


        });

            // -----------------------------------------------------------------
            // SUB-MENU: setting_mapel
            // -----------------------------------------------------------------
            Route::post('/setting_mapel', [RaportController::class, 'setMapel'])
            ->name('setting_mapel');

            // 2. Akses Awal Halaman Pengaturan Urutan Mapel (GET jika dibutuhkan saat muat awal)
            Route::get('/setting_mapel', [RaportController::class, 'setMapel'])
                ->name('setting_mapel');

            // 3. Aksi Hapus Master Urutan/Mapping Mapel (GET/DELETE)
            Route::get('/hsetmapel/{id}', [RaportController::class, 'hapusSetMapel'])
                ->name('hsetmapel');

            // =========================================================================
            // KELOMPOK RUTE PENGATURAN TANGGAL PENERBITAN RAPORT
            // =========================================================================
                
                // 1. Memuat Halaman Utama Manajemen Tanggal Raport (GET)
                Route::get('/setting_tanggal', [RaportController::class, 'setTanggalCetak'])
                    ->name('setTanggalCetak');

                Route::get('/setting_tanggal', [RaportController::class, 'setTanggalCetak'])
                    ->name('setting_tanggal'); // 🟢 Menjadi sama dengan panggilan di Blade
                    
                Route::post('/setting_tanggal', [RaportController::class, 'setTanggalCetak'])
                    ->name('setting_tanggal');
                

        // -----------------------------------------------------------------
        // C. SUB-MENU: MASTER KELOMPOK MAPEL & STRUKTUR URUTAN KURIKULUM
        // -----------------------------------------------------------------
        Route::match(['get', 'post'], '/kelompok_mapel', [RaportController::class, 'kelMapel'])
            ->name('kelompok_mapel');

        Route::match(['get', 'post'], '/set_mapel', [RaportController::class, 'setMapel'])
            ->name('set_mapel');

        Route::get('/hsetmapel/{id_urutan}', [RaportController::class, 'hsetmapel'])
            ->name('hsetmapel');

        // ---------------------------------------------------------------------
        // 1. MASTER JENIS EKSTRAKURIKULER
        // ---------------------------------------------------------------------
        // Halaman list data jenis ekskul
        Route::get('/jenis', [App\Http\Controllers\EkstrakulikulerController::class, 'dataJenisEkstrakulikuler'])
            ->name('jenis');
        // Proses simpan jenis ekskul baru
        Route::post('/jenis/store', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanJenisEkstrakulikuler'])
            ->name('jenis.store');
        // Proses edit/update status aktif jenis ekskul
        Route::post('/jenis/update-status', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanEditJenisEkskul'])
            ->name('jenis.update_status');

        // ---------------------------------------------------------------------
        // 2. MASTER NAMA EKSTRAKURIKULER
        // ---------------------------------------------------------------------

        // Halaman utama / Input Ekskul
       Route::match(['get', 'post'],'/ekskul/nilai_ekskul', [App\Http\Controllers\EkstrakulikulerController::class, 'inputDataEkstrakulikuler'])
            ->name('ekskul.nilai_ekskul');

        // Halaman Lihat Ekskul (Gunakan method yang relevan untuk rekap/lihat data)
        Route::match(['get', 'post'], '/ekskul/lihat_ekskul', [App\Http\Controllers\EkstrakulikulerController::class, 'dataNilaiEkstrakulikuler'])
            ->name('ekskul.lihat_ekskul');

        // Halaman Edit Ekskul (Gunakan method untuk manajemen/edit kelompok ekskul)
        Route::match(['get', 'post'], '/ekskul/edit_ekskul', [App\Http\Controllers\EkstrakulikulerController::class, 'kelompokEkstrakulikuler'])
            ->name('ekskul.edit_ekskul');

        // Halaman form tambah ekskul baru
        Route::get('/ekskul/nilai_ekskul/tambah', [EkstrakulikulerController::class, 'inputDataEkstrakulikuler'])
            ->name('ekskul.nilai_ekskul.tambah');


        // ---------------------------------------------------------------------
        // 3. MASTER KELOMPOK PLOTING & ANGGOTA EKSKUL SISWA
        // ---------------------------------------------------------------------
        // Halaman manajemen kelompok pembagian pelatih ekskul (Mendukung GET & POST Filter)
        Route::match(['get', 'post'], '/kelompok', [App\Http\Controllers\EkstrakulikulerController::class, 'kelompokEkstrakulikuler'])
            ->name('kelompok');
        // Proses simpan data master kelompok bagi pelatih massal
        Route::post('/kelompok/store', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanKelompokEkstrakulikuler'])
            ->name('kelompok.store');
        // Halaman form input pemetaan siswa masuk ke kelompok ekskul
        Route::get('/anggota-input', [App\Http\Controllers\EkstrakulikulerController::class, 'inputAnggotaEkstrakulikuler'])
            ->name('anggota_input');
        // Proses simpan anggota kelompok siswa massal
        Route::post('/anggota-store', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanAnggotaKelompokEkstrakulikuler'])
            ->name('anggota_store');
        // Halaman monitoring rekap daftar anggota ekskul siswa
        Route::match(['get', 'post'], '/anggota-data', [App\Http\Controllers\EkstrakulikulerController::class, 'dataAnggotaEkstrakulikuler'])
            ->name('anggota_data');
        // Proses kick/hapus anggota keluar dari rombel kelompok ekskul
        Route::get('/anggota-hapus/{id}', [App\Http\Controllers\EkstrakulikulerController::class, 'hapusAnggotaEkstrakulikuler'])
            ->name('anggota_hapus');
        // Tautan halaman detail peninjauan anggota di suatu kelompok ekskul
        Route::get('/detail-kelompok/{id}', [App\Http\Controllers\EkstrakulikulerController::class, 'detailKelompokEkstrakulikuler'])
            ->name('detail_kelompok');

        // ---------------------------------------------------------------------
        // 5. MANAGEMENT PENILAIAN EKSTRAKURIKULER
        // ---------------------------------------------------------------------
        // Halaman lembar isian input nilai rapor ekskul siswa
        Route::match(['get', 'post'], '/nilai-list', [App\Http\Controllers\EkstrakulikulerController::class, 'inputNilaiEkstrakulikuler'])
            ->name('nilai_list');
        // Proses simpan input nilai ekskul massal ke database
        Route::post('/nilai-save', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanNilaiEkstrakulikuler'])
            ->name('nilai_save');
        // Halaman monitoring rekap nilai rapor ekskul yang sudah terbit
        Route::match(['get', 'post'], '/nilai-data', [App\Http\Controllers\EkstrakulikulerController::class, 'dataNilaiEkstrakulikuler'])
            ->name('nilai_data');
        // Jalur cetak / unduh print report rekap nilai ekskul per semester (URL Segment Dinamis)
        Route::get('/download-nilai/{id_kelompok_ekskul}/{id_satuan_waktu}/{id_kategori_ujian}/{id_tahun}', [App\Http\Controllers\EkstrakulikulerController::class, 'downloadNilaiEkstrakulikuler'])
            ->name('download_nilai');

        // ---------------------------------------------------------------------
        // 6. MASTER DATA PROFIL & AKUN LOGIN PELATIH
        // ---------------------------------------------------------------------

        Route::prefix('/ekskul/pelatih')->name('ekskul.pelatih.')->group(function () {

            // Halaman form tambah biodata pelatih baru (Internal/Eksternal)
            Route::get('/pelatih-input', [App\Http\Controllers\EkstrakulikulerController::class, 'inputPelatihEkstrakulikuler'])
                ->name('pelatih_input');
            // Proses simpan profil pelatih sekaligus auto-generate user login jika eksternal
            Route::post('/pelatih-store', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanPelatihEkstrakulikuler'])
                ->name('pelatih_store');
            // Halaman monitoring daftar data pelatih beserta cetak password
            Route::match(['get', 'post'], '/pelatih_data', [App\Http\Controllers\EkstrakulikulerController::class, 'dataPelatihEkstrakulikuler'])
                ->name('pelatih_data');
            // Halaman form edit/mengubah profil pelatih sekolah
            Route::match(['get', 'post'], '/pelatih_edit', [App\Http\Controllers\EkstrakulikulerController::class, 'editPelatihEkstrakulikuler'])
                ->name('pelatih_edit');
            // Proses eksekusi update data perubahan profil pelatih
            Route::post('/pelatih-update-exec', [App\Http\Controllers\EkstrakulikulerController::class, 'simpanEditPelatihEkskul'])
                ->name('pelatih_update_exec');

        });

        // ---------------------------------------------------------------------
        // 7. JALUR AJAX SELECT DROPDOWN DINAMIS (URL STRINGS MURNI)
        // ---------------------------------------------------------------------
        Route::get('/ajax/cek-pelatih', [App\Http\Controllers\EkstrakulikulerController::class, 'cekPelatih']);
        Route::get('/ajax/cek-nama-ekskul', [App\Http\Controllers\EkstrakulikulerController::class, 'cekNamaEkskul']);
        Route::get('/ajax/cek-kelompok-pelatih', [App\Http\Controllers\EkstrakulikulerController::class, 'cekKelompokPelatih']);
        Route::get('/ajax/cek-ekskul', [App\Http\Controllers\EkstrakulikulerController::class, 'cekEkskul']);
        
        // -----------------------------------------------------------------
        // E. SUB-MENU: NILAI SOSIAL
        // -----------------------------------------------------------------
        // Route::get('/nilai_sosial', [RaportController::class, 'nilaiSosial'])->name('nilai_sosial');
        // Route::post('/nilai_sosial/save', [RaportController::class, 'nilaiSosial'])->name('nilai_sosial.save');
        // Route::get('/ceksiswasos', [RaportController::class, 'cekSiswaSos']);

    });

    
        // -----------------------------------------------------------------
        // D. SUB-MENU: REKAP KEGIATAN & SINKRONISASI PANGKALAN DATA PDSS
        // -----------------------------------------------------------------
            Route::match(['get', 'post'], '/master/kegiatan_sekolah', [RaportController::class, 'kegSekolah'])
                ->name('master.kegiatan_sekolah');

            Route::match(['get', 'post'], '/master/mapel_pdss', [RaportController::class, 'mapelPdss'])
                ->name('master.mapel_pdss');

            Route::match(['get', 'post'], '/master/raport_pdss', [RaportController::class, 'pdssView'])
                ->name('master.raport_pdss');

            Route::get('pdf/downloadpdss/{kelas}/{semester}/{thn}', [RaportController::class, 'downloadPdss'])
                ->name('pdf.downloadpdss');




    // -----------------------------------------------------------------
    // F. SUB-MENU: PENGATURAN MATRIKS LEDGER & TANGGAL RAPORT
    // -----------------------------------------------------------------
    Route::match(['get', 'post'], '/leger_nilai', [RaportController::class, 'leger_nilai'])
        ->name('leger_nilai');
    Route::post('/raport/leger/download', [RaportController::class, 'downloadLegerNilai'])
        ->name('pdf.downloadlegernilai');

    Route::match(['get', 'post'], '/set_tanggal', [RaportController::class, 'setTanggalCetak'])
        ->name('set_tanggal');

    // -----------------------------------------------------------------
    // E. SUB-MENU: FILTER MONITORING DAFTAR CETAK RAPORT (PTS, PAS, PAT)
    // -----------------------------------------------------------------
    Route::match(['get', 'post'], '/raport_pts', [RaportController::class, 'dtRaportPts'])
        ->name('raport_pts');

    Route::match(['get', 'post'], '/raport_pas', [RaportController::class, 'dtRaportPas'])
        ->name('raport_pas');

    Route::match(['get', 'post'], '/raport_pat', [RaportController::class, 'dtRaportPat'])
        ->name('raport_pat');

    Route::match(['get', 'post'], '/transkrip_nilai', [RaportController::class, 'transkripNilaiView'])
        ->name('transkrip_nilai');

    Route::match(['get', 'post'], '/aca_nilai', [RaportController::class, 'acaNilai'])
        ->name('aca_nilai');

    // -----------------------------------------------------------------
    // G. JALUR UTAMA STREAM PRINT PDF DOKUMEN RAPORT SISWA
    // -----------------------------------------------------------------
    Route::get('/r_pts/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPts'])
        ->name('pdf.r_pts');
        
    Route::get('/r_pts_merdeka/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPtsMerdeka'])
        ->name('pdf.r_pts_merdeka');

    Route::get('/r_pas/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPas'])
        ->name('pdf.r_pas');
        
    Route::get('/r_pas_merdeka/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPasMerdeka'])
        ->name('pdf.r_pas_merdeka');

    Route::get('/r_pat/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPat'])
        ->name('pdf.r_pat');
        
    Route::get('/r_pat_merdeka/{id_siswa}/{id_tahun}/{smt}', [RaportController::class, 'rPatMerdeka'])
        ->name('pdf.r_pat_merdeka');

   Route::get('/transkripnilai/{id_siswa}/{id_tahun}', [RaportController::class, 'transkripNilaiPdf'])
    ->name('pdf.transkripnilai');

    Route::get('/downloadlegernilai/{id_kelas}/{thn}/{id_kat_ujian}/{nm_semester}', [RaportController::class, 'downloadlegernilai'])
        ->name('downloadlegernilai');


    // -----------------------------------------------------------------
    // H. JALUR INTERAL AJAX REQ (ESTAFET COMPONENT)
    // -----------------------------------------------------------------
    Route::get('/ceksiswa', [RaportController::class, 'cekSiswa'])->name('ajax.ceksiswa');
    Route::get('/ceksiswasos', [RaportController::class, 'cekSiswaSos'])->name('ajax.ceksiswasos');
});


// =========================================================================
// JALUR AJAX MANDIRI DESKRIPSI MAPEL SOSIAL (TARUH DI PALING BAWAH FILE)
// =========================================================================
Route::get('/raport/ajax/ceksiswasosial', [App\Http\Controllers\RaportController::class, 'cekSiswaSosial']);

// =========================================================================
// 🟢 GRUP RUTE ASRAMA MANDIRI (TARUH DI PALING BAWAH FILE WEB.PHP)
// =========================================================================
Route::group(['prefix' => 'raport/master', 'as' => 'rboarding.'], function () {
    
    // Form Utama Catatan
    Route::get('/catatan', [RboardingController::class, 'rCatatan'])->name('catatan');
    
    // 🎯 INI DIA: Rute Simpan Massal (Penyebab Error)
    Route::post('/catatan/store', [RboardingController::class, 'rCatatanStore'])->name('r_catatan_store');
    
    // Filter Rekap Catatan
    Route::post('/catatan/view', [RboardingController::class, 'rCatatanView'])->name('r_catatan_view');
    
    // AJAX Dropdown Kelas
    Route::get('/ajax/cek_kelas', [RaportController::class, 'cekKelasBoarding'])->name('ajax.cek_kelas');

    // Rute PAT, PAS, dan Nilai Matriks Lainnya...
    Route::match(['get', 'post'], '/dt_r_pat', [RboardingController::class, 'dtRPat'])->name('dt_r_pat');
    Route::get('/r_p_pat/{id_siswa}/{id_tahun}', [RboardingController::class, 'rPPat'])->name('r_p_pat');
    Route::match(['get', 'post'], '/r_legger', [RboardingController::class, 'rLegger'])->name('r_legger');
    Route::match(['get', 'post'], '/dt_r_pas', [RboardingController::class, 'dtRPas'])->name('dt_r_pas');
    Route::get('/r_p_pas/{id_siswa}/{id_tahun}/{id_smt}', [RboardingController::class, 'rPPas'])->name('r_p_pas');
});

// =========================================================================
// JALUR AJAX GURU: Diletakkan sesuai base_url aslimu ('raportboarding/cekkelasraport')
// =========================================================================
Route::prefix('/raportboarding')->group(function () {
    Route::get('/cekkelasraport', [PenilaianController::class, 'cekKelasRaport'])
        ->name('raportboarding.cekkelasraport');
});


Route::prefix('/keg_belajar_mengajar')->group(function () {

    // ── Jadwal Mengajar ──────────────────────────────────────────────────────
    Route::get('/jadwal_pelajaran/lihat',                      [JadwalController::class, 'lihatjadwal'])          ->name('keg_belajar_mengajar.jadwal_pelajaran.lihat');
    Route::get('/jadwal_perguru/lihat',                   [JadwalController::class, 'lihat_jadwal_perguru'])   ->name('keg_belajar_mengajar.jadwal_perguru.lihat');
    Route::get('download/{sw}/{tk?}',        [JadwalController::class, 'downloadJadwalMapel'])  ->name('download');

    // ── Setting Jam Belajar ──────────────────────────────────────────────────
    Route::get ('/jadwal_pelajaran/setting_jam',               [JadwalController::class, 'setting_jam_belajar'])    ->name('keg_belajar_mengajar.jadwal_pelajaran.setting_jam');
    Route::post('/jadwal_pelajaran/setting_jam',               [JadwalController::class, 'simpanJamBelajar'])     ->name('keg_belajar_mengajar.jadwal_pelajaran.setting_jam.simpan');
    Route::put ('/jadwal_pelajaran/setting_jam/{idJam}',       [JadwalController::class, 'editJamBelajar'])       ->name('keg_belajar_mengajar.jadwal_pelajaran.setting_jam.edit');

    // ── Input Jadwal Mapel ───────────────────────────────────────────────────
    Route::get ('/jadwal_pelajaran/input',                    [JadwalController::class, 'tambahJadwal'])         ->name('keg_belajar_mengajar.jadwal_pelajaran.tambah');
    Route::post('/jadwal_pelajaran/input',                    [JadwalController::class, 'simpanJadwal'])         ->name('keg_belajar_mengajar.jadwal_pelajaran.tambah.simpan');

});

// ==========================================
// 2. KELOMPOK RUTE MASTER DATA MATA PELAJARAN
// ==========================================
Route::controller(MasterController::class)->group(function () {
    
    // Tampilan Utama Tabel Master Mata Pelajaran (GET dan POST untuk Filter Sekolah)
    Route::get('/keg_belajar_mengajar/jadwal_pelajaran/mapel', 'index')->name('keg_belajar_mengajar.jadwal_pelajaran.mapel.index');
    Route::post('/keg_belajar_mengajar/jadwal_pelajaran/mapel', 'index')->name('keg_belajar_mengajar.jadwal_pelajaran.mapel.filter');
    
    // Formulir Aksi Tambah Data Mapel Baru
    Route::get('/master/inputmapel', 'inputmapel')->name('master.mapel.create');
    Route::post('/master/simpanmapel', 'simpanmapel')->name('master.mapel.store');
    
    // Formulir Aksi Ubah/Edit Data Mapel (Menggunakan Parameter ID)
    Route::get('/master/editmapel/{id_mapel}', 'editmapel')->name('master.mapel.edit');
    Route::post('/master/updatemapel/{id_mapel}', 'updatemapel')->name('master.mapel.update');
});

Route::controller(KelasController::class)->group(function () {
    
    // =========================================================================
    // MODUL 1: HANDLING MASTER TINGKATAN KELAS
    // =========================================================================
    
    // Form Tampilan Input Tingkatan Kelas Baru
    Route::get('/master/tingkatan-kelas/input', 'input_tkelas')->name('master.kelas.tingkat.create');
    
    // Proses Transaksi Simpan Tingkatan Kelas Baru (POST)
    Route::post('/master/tingkatan-kelas/simpan', 'simpan_tkelas')->name('master.kelas.tingkat.store');
    
    // Tampilan Daftar Master Tingkatan Kelas (Mendukung GET dan POST untuk Filter)
    Route::get('/kbm/v_tingkatan_kelas', 'tingkatan_kelas')->name('kelas.tingkat.index');
    Route::post('/kbm/v_tingkatan_kelas', 'tingkatan_kelas')->name('kelas.tingkat.filter');
    
    // Proses Simpan Edit Status Aktif Tingkatan Kelas (POST)
    Route::post('/kelas/simpan_edit_tingkatan_kelas', 'simpan_edit_tingkatan_kelas')->name('kelas.tingkat.update');


    // =========================================================================
    // MODUL 2: HANDLING DATA MASTER KELAS & EDIT KELAS
    // =========================================================================
    
    // Tampilan Utama Tabel Master Nama Kelas (GET & POST untuk Filter Tahun/Sekolah)
    Route::get('/master/kelas/nama', 'index')->name('master.kelas.index');
    Route::post('/master/kelas/nama', 'index')->name('master.kelas.filter');
    
    // Halaman Formulir Input Pembuatan Kelas Baru
    Route::get('/master/kelas/input', 'create')->name('master.kelas.create');
    
    // Proses Transaksi Tambah Data Kelas Baru (POST)
    Route::post('/master/kelas/tambahkelas', 'store')->name('master.kelas.store');
    
    // Halaman Formulir Edit Data Master Kelas (RESTful URL Parameter ID)
    Route::get('/master/kelas/edit/{id_kelas}', [KelasController::class, 'edit'])->name('master.kelas.edit');
    
    
    // Proses Simpan Transaksi Edit Kelas (POST)
    Route::post('/master/kelas/edit/{id_kelas}', 'edit')->name('master.kelas.update_edit');


    // =========================================================================
    // MODUL 3: HANDLING PEMBAGIAN KELAS SISWA (ROMBEL)
    // =========================================================================
    
    // Tampilan Utama Pembagian Rombongan Belajar Siswa (GET & POST Filter)
    Route::get('/master/kelas/pembagian_kelas', 'pembagian_kelas')->name('master.kelas.rombel.index');
    Route::post('/master/kelas/pembagian_kelas', 'pembagian_kelas')->name('master.kelas.rombel.filter');
    
    // Proses Transaksi Simpan Pembagian Kelas Massal (POST)
    Route::post('/master/kelas/simpanbagikelas', 'simpanbagikelas')->name('master.kelas.rombel.store');
    
    // Tampilan List Data Siswa yang Sudah Masuk Rombongan Belajar
    Route::get('/kelas/rombongan_belajar', 'rombongan_belajar')->name('master.rombel.list_index');
    Route::post('/kelas/rombongan_belajar', 'rombongan_belajar')->name('master.rombel.list_filter');
    
    // API AJAX Endpoint Pendukung Input Dependen Dropdown Pilih Kelas
    Route::get('/master/kelas/pilihankelas', 'pilihankelas')->name('master.kelas.ajax_pilihan');


    // =========================================================================
    // MODUL 4: MANAGEMENT EDIT ROMBEL MASSAL & KENAIKAN KELAS TAHUNAN
    // =========================================================================
    
    // Tampilan Pemrosesan Siklus Kenaikan Kelas Tahunan Siswa
    Route::get('/master/kelas/kenaikan_kelas', 'kenaikan_kelas')->name('master.kelas.kenaikan.index');
    Route::post('/master/kelas/kenaikan_kelas', 'kenaikan_kelas')->name('master.kelas.kenaikan.filter');
    
    // Tampilan Formulir Edit Anggota Rombongan Belajar secara Massal
    Route::get('/master/kelas/edit_rombongan_belajar', 'edit_rombongan_belajar')->name('master.rombel.edit_massal');
    
    // Proses Simpan Update Mutasi Rombel Massal (POST Loop Array)
    Route::post('/master/kelas/simpan_edit_rombongan_belajar', 'simpan_edit_rombongan_belajar')->name('master.rombel.update_massal');
    
    // Tampilan Form Manajemen Pra-Upload Penyesuaian Kelas Eksternal (Excel Preview)
    Route::get('/master/kelas/upload_pembagian_kelas', 'upload_pembagian_kelas')->name('master.kelas.preview_upload');
    Route::post('/master/kelas/upload_pembagian_kelas', 'upload_pembagian_kelas')->name('master.kelas.preview_filter');
});

// Kelompok Utama Rute Master Data (Prefix: master)
Route::prefix('master')->name('master.')->group(function () {

    // ==========================================
    // 1. MODUL TAHUN AKADEMIK (TA)
    // ==========================================
    Route::prefix('tahun_akademik')->name('ta.')->group(function () {
        // Halaman Daftar Tabel Tahun Akademik
        Route::get('/lihat', [MasterController::class, 'lihat_tahun_akademik'])->name('index');
        
        // Halaman Form Input Tahun Akademik Baru
        Route::get('/input', [MasterController::class, 'input_tahun_akademik'])->name('create');
        
        // Proses Simpan Data TA Baru dari Form Input
        Route::post('/simpan', [MasterController::class, 'simpan_tahun_akademik'])->name('store');
    });

    // Proses Update Toggle Status (Berjalan / Pendaftaran)
    // Sesuai dengan action: master/update_tahun_akademik pada Blade Tabel TA
    Route::post('update_tahun_akademik', [MasterController::class, 'update_tahun_akademik'])
         ->name('ta.update-status');


    // ==========================================
    // 2. MODUL KALENDER AKADEMIK
    // ==========================================
    Route::prefix('kalender_akademik')->name('kalender.')->group(function () {
        // Halaman Form Input Agenda Kalender Baru
        Route::get('/input', [MasterController::class, 'input_kalender_akademik'])->name('create');
        
        // Proses Simpan Agenda Kalender Berantai (Looping Event)
        Route::post('/simpan', [MasterController::class, 'simpan_kalender_akademik'])->name('store');
        
        // Tampilan Lembar Manajemen Data Kalender (Filter Rentang Tanggal)
        Route::get('/data', [MasterController::class, 'data_kalender_akademik'])->name('data');
        Route::post('/data', [MasterController::class, 'data_kalender_akademik'])->name('data.filter');
        
        // Halaman Lihat Kalender Utama (Full Calendar Render Data)
       Route::get('/lihat', [MasterController::class, 'kalender_akademik'])->name('index');
        Route::post('/lihat', [MasterController::class, 'kalender_akademik'])->name('view.filter');
        
        // Halaman Form Edit Kalender
        Route::get('/edit', [MasterController::class, 'edit_kalender_akademik'])->name('edit');
        Route::post('/edit', [MasterController::class, 'edit_kalender_akademik'])->name('edit.filter');
        
        // Proses Hapus Agenda Kalender (Menggunakan Parameter Segmen ID)
        Route::get('/delete/{id}', [MasterController::class, 'delete_kalender_akademik'])->name('delete');
    });

    // AJAX Handler: Pilihan Dependen Dropdown Semester Kalender
    Route::get('pilihsemester', [MasterController::class, 'pilihsemester'])->name('kalender.ajax_semester');

});

// ==========================================
// 3. DOWNLOAD & DOKUMEN KALENDER
// Sesuai dengan url segment: kelas/download_kalender_akademik/{id_tahun}/{id_satuan}
// ==========================================
Route::get('kelas/download_kalender_akademik/{id_tahun}/{id_satuan}', [MasterController::class, 'download_kalender_akademik'])
     ->name('master.kalender.download');


// ==========================================
// 5. RAPORT BOARDING
// ==========================================
Route::prefix('raport_boarding')->name('raport_boarding.')->group(function () {

        // 1. ABSENSI
        Route::get('/absensi/absensi', [RaportBoardingController::class, 'absensi'])->name('absensi.absensi');
        Route::post('/absensi/absensi', [RaportBoardingController::class, 'simpanAbsensi'])->name('absensi.absensi');

        // Rute ini otomatis akan digabung menjadi: raport_boarding.absensi.cek_siswa
        Route::get('/ajax/cek-kelas', [RaportBoardingController::class, 'cekKelas'])
            ->name('absensi.cek_siswa');

        // 2. CATATAN
        Route::match(['get', 'post'], '/catatan/catatan', [RaportBoardingController::class, 'rCatatan'])
            ->name('catatan.catatan'); // Menyesuaikan alias form utama
            
        // Rute POST khusus untuk mengeksekusi simpan masal data catatan santri
        Route::post('catatan./r_catatan/simpan', [RaportBoardingController::class, 'rCatatan'])
            ->name('catatan.r_catatan');

        // ------------------------------------------------------------------
        // FITUR UTAMA: LEGER NILAI BOARDING SISWA
        // ------------------------------------------------------------------
        
        // Rute GET untuk membuka halaman Leger awal
        Route::match(['get', 'post'],'/leger/leger', [RaportBoardingController::class, 'legerNilai'])
            ->name('leger.leger'); // Opsional jika kamu butuh alias pemanggilan sidebar

        // Rute GET khusus untuk mengunduh berkas cetak dokumen excel/pdf leger nilai
        Route::get('/leger/download_leger_nilai/{kelas}/{thn}/{id_kat_ujian}/{semester}', [RaportBoardingController::class, 'downloadLegerNilai'])
            ->name('leger.download_leger_nilai');

            
        // ------------------------------------------------------------------
        // FITUR UTAMA: RAPORT BOARDING SISWA
        // ------------------------------------------------------------------

        // Rute GET untuk pertama kali memuat halaman saringan filter raport
        Route::prefix('raport')->name('raport.')->group(function () {
            Route::get('/raport', [RaportBoardingController::class, 'dtraport'])
                ->name('raport');

            // Rute POST untuk memproses saringan filter dan menampilkan daftar tabel siswa
            Route::post('/raport', [RaportBoardingController::class, 'dtraport']);

            // Rute GET khusus untuk mencetak halaman lembar raport santri individual
            // Pola segment URL mengikuti variabel: /r-raport/{id_siswa}/{thn}/{smt}/{ujian}
            Route::get('/r_raport/{id_siswa}/{thn}/{smt}/{ujian}', [RaportBoardingController::class, 'rRaport'])
                ->name('r_raport.print');
        });

        // ------------------------------------------------------------------
        // FITUR: DOWNLOAD MASTER FORMAT & UPLOAD NILAI HAFALAN
        // ------------------------------------------------------------------
        
        // 1. Rute GET untuk pertama kali memuat halaman form upload & download format
        Route::prefix('hafalan')->name('hafalan.')->group(function () {
            Route::get('/upload_hafalan', [RaportBoardingController::class, 'uploadHafalan'])
                ->name('upload_hafalan.index');

            // 2. Rute POST untuk memproses request unduh berkas template Excel (.xls / .xlsx)
            Route::post('/download_format_hafalan', [RaportBoardingController::class, 'downloadFormatHafalan'])
                ->name('download_format_hafalan');

            // 3. Rute POST untuk mengeksekusi import file Excel nilai yang diunggah musyrif
           Route::post('/save-upload-hafalan', [RaportBoardingController::class, 'saveUploadHafalan'])
            ->name('save_upload_hafalan');
        });

        // ------------------------------------------------------------------
        // FITUR: DOWNLOAD MASTER FORMAT & UPLOAD NILAI MUTABAAH YAUMIYAH (MY)
        // ------------------------------------------------------------------
        
        // 1. Rute GET untuk memuat halaman form utama manajemen MY
        Route::prefix('my')->name('my.')->group(function () {
            Route::get('/upload_my', [RaportBoardingController::class, 'uploadMy'])
                ->name('upload_my');

            // 2. Rute POST untuk memproses request unduh berkas template Excel MY (.xls)
            Route::post('/download_format_my', [RaportBoardingController::class, 'downloadFormatMy'])
                ->name('download_format_my');

            // 3. Rute POST untuk mengeksekusi import file Excel nilai MY yang diunggah musyrif
            Route::post('/save-upload-my', [RaportBoardingController::class, 'saveUploadMy'])
                ->name('save_upload_my');
        });

        // ------------------------------------------------------------------
        // FITUR: DOWNLOAD MASTER FORMAT & UPLOAD NILAI AKHIR (MAPEL)
        // ------------------------------------------------------------------
        
        // 1. Rute GET untuk pertama kali memuat halaman form utama manajemen Nilai Akhir
        Route::prefix('nilai_akhir')->name('nilai_akhir.')->group(function () {
            Route::get('/upload_nilai_akhir', [RaportBoardingController::class, 'uploadNilaiAkhir'])
                ->name('upload_nilai_akhir');

            // 2. Rute POST untuk memproses request unduh berkas template Excel Nilai Akhir (.xls)
            Route::post('/download_format_na', [RaportBoardingController::class, 'downloadFormatNa'])
                ->name('download_format_na');

            // 3. Rute POST untuk mengeksekusi import file Excel nilai akhir yang diunggah musyrif
            Route::post('/save_upload_akhir', [RaportBoardingController::class, 'saveUploadAkhir'])
                ->name('save_upload_akhir');
        });

        // ------------------------------------------------------------------
        // FITUR: MANAJEMEN URUTAN MATA PELAJARAN RAPORT
        // ------------------------------------------------------------------
        
        // 1. Ambil & Filter data urutan mapel (GET)
        Route::prefix('master')->name('master.')->group(function () {

                Route::get('/mapel', [RaportBoardingController::class, 'mapel'])
                    ->name('mapel');

                // 🟢 PERBAIKAN: Izinkan method GET dan POST masuk ke fungsi setMapel
                Route::match(['get', 'post'], '/setting_mapel', [RaportBoardingController::class, 'setMapel'])
                    ->name('setting_mapel');

                Route::delete('/setting_mapel/delete/{id}', [RaportBoardingController::class, 'hsetMapel'])
                    ->name('setting_mapel.destroy');

        });
});

Route::prefix('raport_P5')->name('raport_P5.')->group(function () {
        
        // ------------------------------------------------------------------
        // FITUR: MANAJEMEN CATATAN PROSES PROJEK SANTRI (P5RA)
        // ------------------------------------------------------------------
        
        // Router Input Catatan Proses P5RA
        Route::match(['get', 'post'], '/catatan_proses', [RaportP5Controller::class, 'catatanproses'])->name('catatan_proses');
        Route::get('/cekkelas', [RaportP5Controller::class, 'cekkelas'])->name('cekkelas');

        // ------------------------------------------------------------------
        // FITUR: FORM INPUT & TRANSAKSI REKAP PENILAIAN PROJEK (P5RA)
        // ------------------------------------------------------------------
        
        // 1. Rute Hybrid untuk memuat Halaman Form Utama (GET) & Memproses Simpan Nilai Massal (POST)
        Route::match(['get', 'post'], '/penilaian', [RaportP5Controller::class, 'penilaian'])
            ->name('penilaian');

        // Router Input Transaksi Penilaian P5RA & Cascade AJAX Dropdowns

        
        Route::get('/cekprojek', [RaportP5Controller::class, 'cekprojek'])->name('cekprojek');
        Route::get('/cektema', [RaportP5Controller::class, 'cektema'])->name('cektema');
        Route::get('/ceksubtema', [RaportP5Controller::class, 'ceksubtema'])->name('ceksubtema');
        Route::get('/cekkelasp', [RaportP5Controller::class, 'cekkelasp'])->name('cekkelasp');

        // Monitoring Catatan & Cetak PDF Raport
        Route::match(['get', 'post'], '/raport/dt_raport', [RaportP5Controller::class, 'dtraport'])->name('raport.dt_raport');
        Route::get('/raport/r_raport/{id_siswa}/{id_tahun}/{smt}', [RaportP5Controller::class, 'cetakRaportPdf'])->name('raport.r_raport');

        Route::prefix('master')->name('master.')->group(function () {

            // Master Kriteria (Buka Halaman via GET & Simpan Data via POST)
            Route::match(['get', 'post'], '/kriteria', [RaportP5Controller::class, 'kriteria'])
                ->name('kriteria');

            // Jalur Aksi Mengubah Toggle Status Kriteria (ON/OFF)
            Route::get('/kriteria/status/{id}/{status}', [RaportP5Controller::class, 'statusKriteria'])
                ->name('kriteria.status');

            
            Route::prefix('project')->name('project.')->group(function () {
    
                // 1. Rute Utama Halaman Form & Rekap -> Nama Resmi: raport_P5.master.project.projek
                Route::match(['get', 'post'], '/projek', [RaportP5Controller::class, 'projek'])
                    ->name('projek'); 

                // 2. Aksi Toggle Status -> Nama Resmi: raport_P5.master.project.projek.status
                Route::get('/projek/status/{id}/{status}', [RaportP5Controller::class, 'statusProjek'])
                    ->name('projek.status');

                // 3. Endpoint AJAX Form Input Dinamis -> Nama Resmi: raport_P5.master.project.projek.cekjml
                Route::get('/cekjmlp', [RaportP5Controller::class, 'cekjmlp'])
                    ->name('projek.cekjml');
            });


            Route::prefix('tema')->name('tema.')->group(function () {
                Route::match(['get', 'post'], '/tema', [App\Http\Controllers\RaportP5Controller::class, 'tema'])
                ->name('tema');

                // Toggle Status Tema -> raport_P5.master.tema.status
                Route::get('/tema/status/{id}/{status}', [App\Http\Controllers\RaportP5Controller::class, 'statusTema'])
                    ->name('tema.status');

                // Dropdown Slot Dinamis Jumlah Tema -> raport_P5.master.tema.cekjml
                Route::get('/cekjmltema', [App\Http\Controllers\RaportP5Controller::class, 'cekjmltema'])
                    ->name('tema.cekjml');


                // ==========================================
                // SUB-MODUL: MASTER SUB-TEMA PROJEK
                // ==========================================
                // Halaman Utama & Simpan Sub-Tema (GET/POST) -> raport_P5.master.subtema
                Route::match(['get', 'post'], '/subtema', [App\Http\Controllers\RaportP5Controller::class, 'subtema'])
                    ->name('subtema');

                // Toggle Status Sub-Tema -> raport_P5.master.subtema.status
                Route::get('/subtema/status/{id}/{status}', [App\Http\Controllers\RaportP5Controller::class, 'statusSubsubtema'])
                    ->name('subtema.status');

            });
                
        });


});

Route::prefix('santri')->name('santri.')->group(function () {
        

        Route::prefix('kelulusan_santri')->name('kelulusan_santri.')->group(function () {
        
            // 1. Rekap Panel Utama Monitoring Alumni
            Route::match(['get', 'post'], '/data', [AlumniController::class, 'data_alumni'])->name('data');
            
            // 2. Berkas Lembar Informasi Profil Detail Alumni
            Route::get('/detail/{id}', [AlumniController::class, 'detailalumni'])->name('detail');

            // 3. Panel Moderasi List Sunting Alumni
            Route::match(['get', 'post'], '/input', [AlumniController::class, 'edit_data_alumni'])->name('input');

            Route::post('/simpan', [App\Http\Controllers\AlumniController::class, 'simpan_kelulusan_siswa'])
                ->name('store');

            // 4. Formulir Pengisian Lembar Edit Individu (GET)
            Route::get('/sunting/{id}', [AlumniController::class, 'f_edit_alumni'])->name('form_edit');

            // 5. Eksekusi Proses Simpan Update Profil & Upload Foto (POST)
            Route::post('/simpan-profil', [AlumniController::class, 'save_editalumni'])->name('save_profil');

            // 6. Form Transaksi Distribusi Sekolah Lanjutan (GET/POST)
            Route::match(['get', 'post'], '/sekolah-lanjutan', [AlumniController::class, 'sekolah_alumni'])->name('sekolah');

            // 7. Monitoring Matriks Statistik Jenjang Distribusi
            Route::match(['get', 'post'], '/statistik', [AlumniController::class, 'dt_sekolah_alumni'])->name('statistik');

            // 8. Endpoint Jalur AJAX Fetch Balikan Slot Siswa
            Route::get('/cekta', [AlumniController::class, 'cekta'])->name('cekta');

              // Rombongan Belajar
            Route::match(['get', 'post'], '/rombongan_belajar/data', [KelasController::class, 'rombongan_belajar']);
            Route::get('/pilihkelas', [KelasController::class, 'pilihankelas'])->name('pilihkelas');
            
            // Tambah/Edit Kelas
            Route::post('/tambahkelas', [KelasController::class, 'tambahkelas'])->name('tambah');
            Route::get('/edit/{id}', [KelasController::class, 'edit_kelas'])->name('edit');
            Route::post('/simpan_edit', [KelasController::class, 'simpan_edit_kelas'])->name('simpan_edit');

            });
                        
                


});




// calender pages
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');

// profile pages
Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');

// authentication pages
Route::get('/signin', function () {
    return view('pages.auth.signin', ['title' => 'Sign In']);
})->name('signin');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');






















