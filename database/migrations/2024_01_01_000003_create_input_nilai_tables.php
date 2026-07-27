<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =============================================================
// INPUT NILAI
// Urutan: jalankan file ini KETIGA
// Berisi:
//   - tb_nilai_ujian    (UH, UTS, UAS — 1 tabel, beda kategori)
//   - tb_nilai_remedial (remedial UH)
//   - tb_nilai_tugas    (tugas harian)
//   - tb_nilai_quiz     (quiz)
//   - tb_nilai_akhir    (nilai akhir per semester)
// =============================================================

return new class extends Migration
{
    public function up(): void
    {
        // --------------------------------------------------
        // 1. tb_nilai_ujian
        //    Satu tabel untuk UH / UTS / UAS
        //    Dibedakan: id_kategori_ujian (1=UH, 11=UTS, 12=UAS)
        //    Sumber: tb_nilai_ujian_sma + tb_nilai_ujian_smp (CI3)
        // --------------------------------------------------
        Schema::create('tb_nilai_ujian', function (Blueprint $table) {
            $table->id('id_nilai_ujian');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->string('nrp', 20)->nullable()->comment('NRP guru yang input');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_kategori_ujian')->constrained('m_kategori_ujian', 'id_kategori_ujian')
                  ->comment('1=UH, 11=UTS, 12=UAS');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->string('tema_ujian', 200)->nullable()->comment('Topik / KD yang diujikan');
            $table->date('tgl_ujian')->nullable();
            $table->date('tgl_input')->nullable();
            $table->decimal('nilai_angka', 5, 2)->default(0);
            $table->string('nilai_huruf', 5)->nullable();
            $table->string('jenjang', 5)->default('SMA')->comment('SMA / SMP');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');

            // Cegah input ganda per siswa per mapel per ujian
            $table->unique(
                ['id_siswa', 'id_mapel', 'id_kelas', 'id_satuan_waktu', 'id_kategori_ujian', 'id_komponen_penilaian'],
                'uq_nilai_ujian'
            );
        });

        // --------------------------------------------------
        // 2. tb_nilai_remedial
        //    Nilai remedial setelah UH / UTS / UAS
        //    Sumber: tb_nilai_remedial_ujian_sma/smp (CI3)
        // --------------------------------------------------
        Schema::create('tb_nilai_remedial', function (Blueprint $table) {
            $table->id('id_nilai_remedial');
            $table->string('id_siswa', 20);
            $table->unsignedBigInteger('id_sekolah')->default(1);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->string('nrp', 20)->nullable();
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_kategori_ujian')->constrained('m_kategori_ujian', 'id_kategori_ujian');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->string('tema_ujian', 200)->nullable();
            $table->date('tgl_remedial')->nullable();
            $table->date('tgl_input')->nullable();
            $table->decimal('nilai_angka_remedial', 5, 2)->default(0);
            $table->string('nilai_huruf_remedial', 5)->nullable();
            $table->string('jenjang', 5)->default('SMA');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
        });

        // --------------------------------------------------
        // 3. tb_nilai_tugas
        //    Nilai tugas harian (individu / kelompok)
        //    Sumber: tb_nilai_tugas_sma/smp (CI3)
        // --------------------------------------------------
        Schema::create('tb_nilai_tugas', function (Blueprint $table) {
            $table->id('id_nilai_tugas');
            $table->string('id_siswa', 20);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->enum('jenis_tugas', ['Individu', 'Kelompok'])->default('Individu');
            $table->unsignedInteger('tugas_ke')->default(1)->comment('Tugas ke-berapa');
            $table->string('nama_kelompok', 100)->nullable();
            $table->text('tema_tugas')->nullable();
            $table->decimal('nilai_tugas', 5, 2)->default(0);
            $table->date('tgl_tugas')->nullable();
            $table->date('tgl_input')->nullable();
            $table->string('jenjang', 5)->default('SMA');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
        });

        // --------------------------------------------------
        // 4. tb_nilai_quiz
        //    Sumber: tb_nilai_quis_sma/smp (CI3)
        // --------------------------------------------------
        Schema::create('tb_nilai_quiz', function (Blueprint $table) {
            $table->id('id_nilai_quiz');
            $table->string('id_siswa', 20);
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel');
            $table->foreignId('id_tahun')->constrained('tahun_akademik', 'id_tahun');
            $table->foreignId('id_satuan_waktu')->constrained('satuan_waktu_pendidikan', 'id_satuan_waktu');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas');
            $table->foreignId('id_komponen_penilaian')->constrained('m_komponen_penilaian', 'id_komponen_penilaian');
            $table->unsignedInteger('quiz_ke')->default(1)->comment('Quiz ke-berapa');
            $table->text('tema_quiz')->nullable();
            $table->decimal('nilai_quiz', 5, 2)->default(0);
            $table->date('tgl_quiz')->nullable();
            $table->date('tgl_input')->nullable();
            $table->string('jenjang', 5)->default('SMA');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_nilai_quiz');
        Schema::dropIfExists('tb_nilai_tugas');
        Schema::dropIfExists('tb_nilai_remedial');
        Schema::dropIfExists('tb_nilai_ujian');
    }
};