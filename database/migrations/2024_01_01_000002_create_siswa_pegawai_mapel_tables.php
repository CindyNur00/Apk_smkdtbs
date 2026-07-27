<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =============================================================
// SISWA, PEGAWAI, MATA PELAJARAN
// Urutan: jalankan file ini KEDUA (setelah master tables)
// =============================================================

return new class extends Migration
{
    public function up(): void
    {
        // --------------------------------------------------
        // 1. siswa  (gabungan siswa_sma + siswa_smp)
        //    Kolom jenjang membedakan SMA / SMP
        // --------------------------------------------------
        Schema::create('siswa', function (Blueprint $table) {
            $table->string('id_siswa', 20)->primary();
            $table->string('nis', 20)->nullable();
            $table->string('nisn', 20)->nullable();
            $table->string('nama_lengkap', 70);
            $table->string('nama_panggilan', 70)->nullable();
            $table->enum('jk', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir', 30)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama', 10)->default('Islam');
            $table->string('email', 40)->nullable();
            $table->text('foto')->nullable();
            $table->string('telepon', 20)->nullable();
            // Alamat
            $table->string('jalan', 255)->nullable();
            $table->string('desa', 30)->nullable();
            $table->string('kec', 30)->nullable();
            $table->string('kab', 30)->nullable();
            $table->string('provinsi', 30)->nullable();
            $table->string('kodepos', 10)->nullable();
            // Metadata
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->string('jenjang', 5)->default('SMA')->comment('SMA / SMP');
            $table->enum('status_aktif', ['Aktif', 'Tidak Aktif', 'Lulus', 'Keluar'])->default('Aktif');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 2. rombongan_belajar  (siswa ↔ kelas per tahun)
        //    Menggantikan relasi implisit di CI3
        // --------------------------------------------------
        Schema::create('rombongan_belajar', function (Blueprint $table) {
            $table->id();
            $table->string('id_siswa', 20);
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
            $table->unique(['id_siswa', 'id_tahun'], 'uq_siswa_tahun');
        });

        // --------------------------------------------------
        // 3. pegawai  (guru / staff)
        // --------------------------------------------------
        Schema::create('pegawai', function (Blueprint $table) {
            $table->string('nrp', 20)->primary();
            $table->string('nuptk', 20)->nullable();
            $table->string('nip', 30)->nullable();
            $table->string('nama', 70);
            $table->string('tmp_lhr', 25)->nullable();
            $table->date('tgl_lhr')->nullable();
            $table->enum('jk', ['Laki-laki', 'Perempuan']);
            $table->date('tgl_masuk')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kec', 30)->nullable();
            $table->string('kota', 30)->nullable();
            $table->string('email', 50)->nullable();
            $table->text('foto')->nullable();
            $table->enum('status_aktif', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->string('tlp', 15)->nullable();
            $table->string('agama', 10)->default('Islam');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 4. mata_pelajaran
        // --------------------------------------------------
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id('id_mapel');
            $table->text('nama_mapel');
            $table->string('kode_mapel', 20)->nullable();
            $table->foreignId('id_kelompok')->nullable()->constrained('r_kelompok_mapel', 'id_kel');
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->enum('jenis_mapel', ['Mata Pelajaran', 'Non Mata Pelajaran'])->default('Mata Pelajaran');
            $table->text('keterangan_mapel')->nullable();
            $table->enum('status', ['on', 'off'])->default('on');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 5. jadwal_mapel  (+ kolom kkm seperti di CI3)
        // --------------------------------------------------
        Schema::create('jadwal_mapel', function (Blueprint $table) {
            $table->id('id_jadwal_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->string('nrp', 20)->nullable()->comment('NRP guru pengampu');
            $table->string('hari', 15)->nullable();
            $table->unsignedInteger('jam_ke')->nullable();
            $table->decimal('kkm', 5, 2)->default(75)->comment('KKM mapel ini');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('nrp')->references('nrp')->on('pegawai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_mapel');
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('rombongan_belajar');
        Schema::dropIfExists('siswa');
    }
};