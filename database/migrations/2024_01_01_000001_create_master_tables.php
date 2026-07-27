<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// =============================================================
// MASTER TABLES
// Urutan: jalankan file ini PERTAMA
// Berisi: tahun_akademik, satuan_waktu, tingkatan_kelas,
//         sekolah (stub), m_kategori_ujian, m_komponen_penilaian
// =============================================================

return new class extends Migration
{
    public function up(): void
    {
        // --------------------------------------------------
        // 1. tahun_akademik
        // --------------------------------------------------
        Schema::create('tahun_akademik', function (Blueprint $table) {
            $table->id('id_tahun');
            $table->year('tahun1')->comment('Tahun mulai, contoh: 2024');
            $table->year('tahun2')->comment('Tahun selesai, contoh: 2025');
            $table->string('periode', 10)->comment('Ganjil / Genap');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status_berjalan', ['ON', 'OFF'])->default('OFF');
            $table->enum('status_pendaftaran', ['ON', 'OFF'])->default('OFF');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 2. satuan_waktu_pendidikan  (semester / triwulan)
        // --------------------------------------------------
        Schema::create('satuan_waktu_pendidikan', function (Blueprint $table) {
            $table->id('id_satuan_waktu');
            $table->string('nama_satuan', 20)->comment('Semester 1 / Semester 2');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun')->cascadeOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->text('keterangan_satuan')->nullable();
            $table->enum('status', ['on', 'off'])->default('on');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 3. tingkatan_kelas  (X, XI, XII)
        // --------------------------------------------------
        Schema::create('tingkatan_kelas', function (Blueprint $table) {
            $table->id('id_tingkatan_kelas');
            $table->unsignedInteger('id_jenjang')->comment('FK ke tabel jenjang (SMP=2, SMA=3)');
            $table->string('tingkat', 10)->comment('10 / 11 / 12');
            $table->text('keterangan')->nullable();
            $table->enum('status_aktif', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->timestamps();
        });

        // --------------------------------------------------
        // 4. kelas
        // --------------------------------------------------
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->foreignId('id_tingkatan_kelas')->constrained('tingkatan_kelas', 'id_tingkatan_kelas');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->unsignedBigInteger('id_prodi')->default(1);
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->string('nama_kelas', 70);
            $table->unsignedInteger('kapasitas_kelas')->default(30);
            $table->string('nrp_wali_kelas', 20)->nullable()->comment('NRP guru wali kelas');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // --------------------------------------------------
        // 5. m_kategori_ujian  (UH, UTS, UAS)
        // --------------------------------------------------
        Schema::create('m_kategori_ujian', function (Blueprint $table) {
            $table->id('id_kategori_ujian');
            $table->string('nama_kategori', 70);
            $table->enum('status_aktif', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->text('keterangan_kategori')->nullable();
            $table->timestamps();
        });

        // Seed kategori ujian — id sesuai yang dipakai di kode CI3
        DB::table('m_kategori_ujian')->insert([
            ['id_kategori_ujian' => 1,  'nama_kategori' => 'Ulangan Harian', 'status_aktif' => 'Aktif', 'keterangan_kategori' => '', 'created_at' => now(), 'updated_at' => now()],
            ['id_kategori_ujian' => 2,  'nama_kategori' => 'Tugas',          'status_aktif' => 'Aktif', 'keterangan_kategori' => '', 'created_at' => now(), 'updated_at' => now()],
            ['id_kategori_ujian' => 3,  'nama_kategori' => 'Quiz',           'status_aktif' => 'Aktif', 'keterangan_kategori' => '', 'created_at' => now(), 'updated_at' => now()],
            ['id_kategori_ujian' => 11, 'nama_kategori' => 'UTS',            'status_aktif' => 'Aktif', 'keterangan_kategori' => '', 'created_at' => now(), 'updated_at' => now()],
            ['id_kategori_ujian' => 12, 'nama_kategori' => 'UAS',            'status_aktif' => 'Aktif', 'keterangan_kategori' => '', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // --------------------------------------------------
        // 6. m_komponen_penilaian  (Pengetahuan, Keterampilan)
        // --------------------------------------------------
        Schema::create('m_komponen_penilaian', function (Blueprint $table) {
            $table->id('id_komponen_penilaian');
            $table->string('nama_komponen', 50);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        DB::table('m_komponen_penilaian')->insert([
            ['nama_komponen' => 'Pengetahuan',   'keterangan' => '', 'created_at' => now(), 'updated_at' => now()],
            ['nama_komponen' => 'Keterampilan',  'keterangan' => '', 'created_at' => now(), 'updated_at' => now()],
            ['nama_komponen' => 'Sikap',         'keterangan' => '', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // --------------------------------------------------
        // 7. r_nilai_huruf  (konversi angka → A/B/C/D)
        // --------------------------------------------------
        Schema::create('r_nilai_huruf', function (Blueprint $table) {
            $table->id('id_nh');
            $table->decimal('dari', 5, 2);
            $table->decimal('sampai', 5, 2);
            $table->string('huruf', 5);
            $table->enum('status', ['on', 'off'])->default('on');
            $table->string('created_by', 20)->nullable();
            $table->timestamps();
        });

        DB::table('r_nilai_huruf')->insert([
            ['dari' => 90, 'sampai' => 100, 'huruf' => 'A',  'status' => 'on', 'created_at' => now(), 'updated_at' => now()],
            ['dari' => 80, 'sampai' => 89,  'huruf' => 'B',  'status' => 'on', 'created_at' => now(), 'updated_at' => now()],
            ['dari' => 70, 'sampai' => 79,  'huruf' => 'C',  'status' => 'on', 'created_at' => now(), 'updated_at' => now()],
            ['dari' => 0,  'sampai' => 69,  'huruf' => 'D',  'status' => 'on', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // --------------------------------------------------
        // 8. r_kelompok_mapel  (Kelompok A, B, C)
        // --------------------------------------------------
        Schema::create('r_kelompok_mapel', function (Blueprint $table) {
            $table->id('id_kel');
            $table->string('nm_kelompok', 100);
            $table->enum('status', ['on', 'off'])->default('on');
            $table->string('created_by', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('r_kelompok_mapel');
        Schema::dropIfExists('r_nilai_huruf');
        Schema::dropIfExists('m_komponen_penilaian');
        Schema::dropIfExists('m_kategori_ujian');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('tingkatan_kelas');
        Schema::dropIfExists('satuan_waktu_pendidikan');
        Schema::dropIfExists('tahun_akademik');
    }
};