<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =============================================================
// RAPORT TABLES
// Urutan: jalankan file ini KEEMPAT
// Berisi:
//   - tb_nilai_akhir      (nilai akhir rekap per mapel/semester)
//   - rp_nilai_akhir      (data raport final lengkap dgn predikat)
//   - r_nilai_deskripsi   (deskripsi pengetahuan/keterampilan/sikap)
//   - r_nilai_sosial      (nilai sikap sosial)
//   - r_nilai_spiritual   (nilai sikap spiritual)
//   - r_mapel_pdss        (setting mapel untuk PDSS)
//   - rp_urutan_mapel     (urutan tampil mapel di raport)
// =============================================================

return new class extends Migration
{
    public function up(): void
    {
        // --------------------------------------------------
        // 1. tb_nilai_akhir
        //    Nilai akhir per siswa per mapel per semester
        //    Sumber: tb_nilai_akhir_sma/smp (CI3)
        //    Ini adalah hasil INPUT guru, belum final raport
        // --------------------------------------------------
        Schema::create('tb_nilai_akhir', function (Blueprint $table) {
            $table->id('id_nilai_akhir');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->string('nrp', 20)->nullable();
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_kategori_ujian')->constrained('m_kategori_ujian', 'id_kategori_ujian');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->date('tgl_input')->nullable();
            $table->decimal('nilai_angka', 5, 2)->default(0);
            $table->string('nilai_huruf', 10)->nullable();
            $table->string('jenjang', 5)->default('SMA');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');

            $table->unique(
                ['id_siswa', 'id_mapel', 'id_kelas', 'id_satuan_waktu', 'id_kategori_ujian', 'id_komponen_penilaian'],
                'uq_nilai_akhir'
            );
        });

        // --------------------------------------------------
        // 2. rp_nilai_akhir
        //    Data RAPORT FINAL — sudah lengkap dengan predikat,
        //    deskripsi, dan KKM. Digenerate saat cetak raport.
        //    Sumber: rp_nilai_akhir (CI3)
        // --------------------------------------------------
        Schema::create('rp_nilai_akhir', function (Blueprint $table) {
            $table->id('id_rp_nilai_akhir');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->string('nrp', 20)->nullable();
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_kategori_ujian')->constrained('m_kategori_ujian', 'id_kategori_ujian');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->foreignId('id_tingkatan_kelas')->constrained('tingkatan_kelas', 'id_tingkatan_kelas');
            $table->datetime('tgl_input')->nullable();
            $table->decimal('nilai_angka', 5, 2)->default(0);
            $table->string('nilai_huruf', 10)->nullable();
            $table->string('predikat', 5)->nullable()->comment('A/B/C/D');
            $table->longText('deskripsi')->nullable();
            $table->decimal('kkm', 5, 2)->default(75);
            $table->string('jenjang', 5)->default('SMA');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');

            $table->unique(
                ['id_siswa', 'id_mapel', 'id_kelas', 'id_satuan_waktu', 'id_kategori_ujian', 'id_komponen_penilaian'],
                'uq_rp_nilai_akhir'
            );
        });

        // --------------------------------------------------
        // 3. r_nilai_deskripsi
        //    Deskripsi narasi per siswa per mapel per semester
        //    Sumber: r_nilai_deskripsi (CI3)
        // --------------------------------------------------
        Schema::create('r_nilai_deskripsi', function (Blueprint $table) {
            $table->id('id_deskripsi');
            $table->string('id_siswa', 20);
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_kategori_ujian')->constrained('m_kategori_ujian', 'id_kategori_ujian');
            $table->longText('deskripsi_pengetahuan')->nullable();
            $table->longText('deskripsi_keterampilan')->nullable();
            $table->longText('deskripsi_sikap')->nullable();
            $table->string('user', 20)->nullable();
            $table->date('tgl_input')->nullable();
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
        });

        // --------------------------------------------------
        // 4. r_nilai_sosialspiritual
        //    Catatan sikap sosial & spiritual per siswa per semester
        //    Sumber: r_nilai_sosialspiritual (CI3)
        // --------------------------------------------------
        Schema::create('r_nilai_sosialspiritual', function (Blueprint $table) {
            $table->id('id_nsosial');
            $table->string('id_siswa', 20);
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->longText('deskripsi')->nullable();
            $table->enum('jenis', ['Sosial', 'Spiritual']);
            $table->string('user', 20)->nullable();
            $table->date('tgl_input')->nullable();
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
            $table->unique(['id_siswa', 'id_tahun', 'id_satuan_waktu', 'jenis'], 'uq_sosialspiritual');
        });

        // --------------------------------------------------
        // 5. rp_urutan_mapel
        //    Urutan tampil mapel di halaman raport
        //    Sumber: rp_urutan_mapel (CI3)
        // --------------------------------------------------
        Schema::create('rp_urutan_mapel', function (Blueprint $table) {
            $table->id('id_urutan');
            $table->unsignedInteger('urutan');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_tingkatan_kelas')->constrained('tingkatan_kelas', 'id_tingkatan_kelas');
            $table->foreignId('id_kel_mapel')->constrained('r_kelompok_mapel', 'id_kel');
            $table->unsignedInteger('id_prodi')->nullable();
            $table->string('jenis_raport', 10)->default('SMA')->comment('SMA / SMP');
            $table->string('petugas', 20)->nullable();
            $table->timestamps();
        });

        // --------------------------------------------------
        // 6. r_mapel_pdss
        //    Setting mapel yang masuk ke PDSS (Pangkalan Data)
        //    Sumber: r_mapel_pdss (CI3)
        // --------------------------------------------------
        Schema::create('r_mapel_pdss', function (Blueprint $table) {
            $table->id('id_m_pdss');
            $table->foreignId('id_kel')->constrained('r_kelompok_mapel', 'id_kel');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->string('kode_mapel', 50)->nullable();
            $table->string('nama_mapel', 100)->nullable();
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_tingkatan_kelas')->constrained('tingkatan_kelas', 'id_tingkatan_kelas');
            $table->unsignedInteger('id_prodi')->nullable();
            $table->string('created_by', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('r_mapel_pdss');
        Schema::dropIfExists('rp_urutan_mapel');
        Schema::dropIfExists('r_nilai_sosialspiritual');
        Schema::dropIfExists('r_nilai_deskripsi');
        Schema::dropIfExists('rp_nilai_akhir');
        Schema::dropIfExists('tb_nilai_akhir');
    }
};