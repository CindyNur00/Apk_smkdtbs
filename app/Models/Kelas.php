<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class TKelas extends Model
{
    // Karena ini model kustom, kita definisikan tabel utamanya jika perlu
    protected $table = 'kelas';

    // =========================================================
    // SECTION 1 — TAMPIL / READ
    // =========================================================

    /**
     * CI3: tampil_siswa()
     */
    public function tampil_siswa()
    {
        return DB::table('siswa_sma')
            ->orderBy('nama_lengkap', 'asc')
            ->get();
    }

    /**
     * CI3: tampil_kelas() - Dengan banyak Join
     */
    public function tampil_kelas()
    {
        return DB::table('kelas')
            ->join('tahun_akademik', 'tahun_akademik.id_tahun', '=', 'kelas.id_tahun')
            ->join('tingkatan_kelas', 'tingkatan_kelas.id_tingkatan_kelas', '=', 'kelas.id_tingkatan_kelas')
            ->join('prodi', 'prodi.id_prodi', '=', 'kelas.id_prodi')
            ->join('pegawai', 'pegawai.nrp', '=', 'kelas.nrp')
            ->orderBy('id_kelas', 'asc')
            ->get();
    }

    /**
     * CI3: tampil_tingkatan_kelas()
     */
    public function tampil_tingkatan_kelas()
    {
        return DB::table('tingkatan_kelas')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'tingkatan_kelas.id_jenjang')
            ->join('tingkat_pendidikan', 'tingkat_pendidikan.id_tp', '=', 'tingkatan_kelas.id_tp')
            ->orderBy('id_tingkatan_kelas', 'asc')
            ->get();
    }

    public function tampil_tingkat()
    {
        return DB::table('tingkat_pendidikan')->orderBy('nama_tp', 'asc')->get();
    }

    public function tampil_pegawai()
    {
        return DB::table('pegawai')->orderBy('nama', 'asc')->get();
    }

    public function tampil_profesi()
    {
        return DB::table('profesi')->orderBy('nama_profesi', 'asc')->get();
    }

    public function tampil_ta()
    {
        return DB::table('tahun_akademik')
            ->orderBy('tahun1', 'desc')
            ->limit(1)
            ->get();
    }

    public function tampil_prodi()
    {
        return DB::table('prodi')
            ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'prodi.id_jenjang')
            ->join('tingkat_pendidikan', 'tingkat_pendidikan.id_tp', '=', 'prodi.id_tp')
            ->orderBy('nama_prodi', 'asc')
            ->get();
    }

    public function tampil_jenjang_pendidikan()
    {
        return DB::table('jenjang_pendidikan')->orderBy('id_jenjang', 'desc')->get();
    }

    public function tampil_rombel()
    {
        return DB::table('rombongan_belajar')
            ->join('tahun_akademik', 'tahun_akademik.id_tahun', '=', 'rombongan_belajar.id_tahun')
            ->join('kelas', 'kelas.id_kelas', '=', 'rombongan_belajar.id_kelas')
            ->join('siswa_sma', 'siswa_sma.nis', '=', 'rombongan_belajar.nis')
            ->orderBy('nama_lengkap', 'asc')
            ->get();
    }

    // =========================================================
    // SECTION 2 — SIMPAN / INSERT
    // =========================================================

    /**
     * Simpan data siswa SMA ke berbagai tabel (Kesehatan, Ortu, Hobi, dll)
     * CI3: simpan_dsiswa()
     */
    public function simpan_dsiswa(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. Tabel Utama Siswa
            DB::table('siswa_sma')->insert([
                'nama_lengkap'   => $data['nama_lengkap'] ?? null,
                'nama_panggilan' => $data['nama_panggilan'] ?? null,
                'nis'            => $data['nis'] ?? null,
                'nisn'           => $data['nisn'] ?? null,
                'jk'             => $data['jk'] ?? null,
                'tempat_lahir'   => $data['tempat_lahir'] ?? null,
                'tanggal_lahir'  => $data['tanggal_lahir'] ?? null,
                'agama'          => $data['agama'] ?? null,
                'warganegara'    => $data['warganegara'] ?? null,
                'email'          => $data['email'] ?? null,
                'hubungan_anak'  => $data['hubungan_anak'] ?? null,
                'bahasa'         => $data['bahasa'] ?? null,
                'fotosiswa'      => $data['fotosiswa'] ?? null,
                'rttgl'          => $data['rttgl'] ?? null,
                'rwtgl'          => $data['rwtgl'] ?? null,
                'jlntgl'         => $data['jlntgl'] ?? null,
                'desatgl'        => $data['desatgl'] ?? null,
                'kectgl'         => $data['kectgl'] ?? null,
                'kabtgl'         => $data['kabtgl'] ?? null,
                'rt'             => $data['rt'] ?? null,
                'rw'             => $data['rw'] ?? null,
                'jln'            => $data['jln'] ?? null,
                'desa'           => $data['desa'] ?? null,
                'kec'            => $data['kec'] ?? null,
                'kab'            => $data['kab'] ?? null,
                'prov'           => $data['prov'] ?? null,
                'anakke'         => $data['anakke'] ?? null,
                'saudara_kandung'=> $data['saudara_kandung'] ?? null,
                'saudara_tiri'   => $data['saudara_tiri'] ?? null,
                'saudara_angkat' => $data['saudara_angkat'] ?? null,
                'telptgl'        => $data['telptgl'] ?? null,
                'jaraktgl'       => $data['jaraktgl'] ?? null,
                'saranatgl'      => $data['saranatgl'] ?? null,
                'jarak'          => $data['jarak'] ?? null,
                'sarana'         => $data['sarana'] ?? null,
                'arsip_nisn'     => $data['arsip_nisn'] ?? null,
                'arsip_akte'     => $data['arsip_akte'] ?? null,
                'arsip_kk'       => $data['arsip_kk'] ?? null,
                'arsip_ijazah'   => $data['arsip_ijazah'] ?? null,
                'arsip_skhun'    => $data['arsip_skhun'] ?? null,
                'tanggal_masuk'  => $data['tanggal_masuk'] ?? null,
                'tahun_akademik' => $data['tahun_akademik'] ?? null,
                'status_aktif'   => $data['status_aktif'] ?? null,
            ]);

            // 2. Tabel Kesehatan
            DB::table('kesehatan_siswa_sma')->insert([
                'nis'      => $data['nis'] ?? null,
                'goldar'   => $data['goldar'] ?? null,
                'penyakit' => $data['penyakit'] ?? null,
                'kelainan' => $data['kelainan'] ?? null,
                'tb'       => $data['tb'] ?? null,
                'bb'       => $data['bb'] ?? null,
            ]);

            // 3. Tabel Ortu Ayah
            DB::table('ortu_ayah_sma')->insert([
                'nis'               => $data['nis'] ?? null,
                'nama_ayah'         => $data['nama_ayah'] ?? null,
                'tempat_lahir_ayah' => $data['tempat_lahir_ayah'] ?? null,
                'tgl_lahir_ayah'    => $data['tgl_lahir_ayah'] ?? null,
                'agama_ayah'        => $data['agama_ayah'] ?? null,
                'warganegara_ayah'  => $data['warganegara_ayah'] ?? null,
                'pterakhir_ayah'    => $data['pterakhir_ayah'] ?? null,
                'institusi_pendidikan_ayah' => $data['institusi_pendidikan_ayah'] ?? null,
                'profesi_ayah'      => $data['profesi_ayah'] ?? null,
                'penghasilan_ayah'  => $data['penghasilan_ayah'] ?? null,
                'status_ayah'       => $data['status_ayah'] ?? null,
                'rt_ayah'           => $data['rt_ayah'] ?? null,
                'rw_ayah'           => $data['rw_ayah'] ?? null,
                'jalan_ayah'        => $data['jalan_ayah'] ?? null,
                'desa_ayah'         => $data['desa_ayah'] ?? null,
                'kec_ayah'          => $data['kec_ayah'] ?? null,
                'kab_ayah'          => $data['kab_ayah'] ?? null,
                'prov_ayah'         => $data['prov_ayah'] ?? null,
                'no_telp_ayah'      => $data['no_telp_ayah'] ?? null,
                'email_ayah'        => $data['email_ayah'] ?? null,
            ]);

            // 4. Tabel Ortu Ibu
            DB::table('ortu_ibu_sma')->insert([
                'nis'               => $data['nis'] ?? null,
                'nama_ibu'          => $data['nama_ibu'] ?? null,
                'tempat_lahir_ibu'  => $data['tempat_lahir_ibu'] ?? null,
                'tgl_lahir_ibu'     => $data['tgl_lahir_ibu'] ?? null,
                'agama_ibu'         => $data['agama_ibu'] ?? null,
                'warganegara_ibu'   => $data['warganegara_ibu'] ?? null,
                'pterakhir_ibu'     => $data['pterakhir_ibu'] ?? null,
                'institusi_pendidikan_ibu' => $data['institusi_pendidikan_ibu'] ?? null,
                'profesi_ibu'       => $data['profesi_ibu'] ?? null,
                'penghasilan_ibu'   => $data['penghasilan_ibu'] ?? null,
                'status_ibu'        => $data['status_ibu'] ?? null,
                'rt_ibu'            => $data['rt_ibu'] ?? null,
                'rw_ibu'            => $data['rw_ibu'] ?? null,
                'jalan_ibu'         => $data['jalan_ibu'] ?? null,
                'desa_ibu'          => $data['desa_ibu'] ?? null,
                'kec_ibu'           => $data['kec_ibu'] ?? null,
                'kab_ibu'           => $data['kab_ibu'] ?? null,
                'prov_ibu'          => $data['prov_ibu'] ?? null,
                'no_telp_ibu'       => $data['no_telp_ibu'] ?? null,
                'email_ibu'         => $data['email_ibu'] ?? null,
            ]);

            // 5. Tabel Ortu Wali
            DB::table('ortu_wali_sma')->insert([
                'nis'                => $data['nis'] ?? null,
                'nama_wali'          => $data['nama_wali'] ?? null,
                'tempat_lahir_wali'  => $data['tempat_lahir_wali'] ?? null,
                'tgl_lahir_wali'     => $data['tgl_lahir_wali'] ?? null,
                'agama_wali'         => $data['agama_wali'] ?? null,
                'warganegara_wali'   => $data['warganegara_wali'] ?? null,
                'pterakhir_wali'     => $data['pterakhir_wali'] ?? null,
                'institusi_pendidikan_wali' => $data['institusi_pendidikan_wali'] ?? null,
                'profesi_wali'       => $data['profesi_wali'] ?? null,
                'penghasilan_wali'   => $data['penghasilan_wali'] ?? null,
                'status_wali'        => $data['status_wali'] ?? null,
                'rt_wali'            => $data['rt_wali'] ?? null,
                'rw_wali'            => $data['rw_wali'] ?? null,
                'jalan_wali'         => $data['jalan_wali'] ?? null,
                'desa_wali'          => $data['desa_wali'] ?? null,
                'kec_wali'           => $data['kec_wali'] ?? null,
                'kab_wali'           => $data['kab_wali'] ?? null,
                'prov_wali'          => $data['prov_wali'] ?? null,
                'no_telp_wali'       => $data['no_telp_wali'] ?? null,
                'email_wali'         => $data['email_wali'] ?? null,
            ]);

            // 6. Hobi
            DB::table('hobi_sma')->insert([
                'nis'            => $data['nis'] ?? null,
                'hobiseni'       => $data['hobiseni'] ?? null,
                'hobiolahraga'   => $data['hobiolahraga'] ?? null,
                'hobiorganisasi' => $data['hobiorganisasi'] ?? null,
                'hobilainnya'    => $data['hobilainnya'] ?? null,
            ]);

            // 7. Perkembangan
            DB::table('perkembangan_siswa_sma')->insert([
                'nis'             => $data['nis'] ?? null,
                'nama_beasiswa1'  => $data['nama_beasiswa1'] ?? null,
                'bulan_beasiswa1' => $data['bulan_beasiswa1'] ?? null,
                'nama_beasiswa2'  => $data['nama_beasiswa2'] ?? null,
                'bulan_beasiswa2' => $data['bulan_beasiswa2'] ?? null,
                'nama_beasiswa3'  => $data['nama_beasiswa3'] ?? null,
                'bulan_beasiswa3' => $data['bulan_beasiswa3'] ?? null,
                'tanggal_lulus'   => $data['tanggal_lulus'] ?? null,
                'tanggal_ijazah'  => $data['tanggal_ijazah'] ?? null,
                'no_ijazah'       => $data['no_ijazah'] ?? null,
                'tanggal_skhun'   => $data['tanggal_skhun'] ?? null,
                'no_skhun'        => $data['no_skhun'] ?? null,
            ]);

            // 8. Riwayat Pendidikan
            DB::table('pendidikan_siswa_sma')->insert([
                'nis'            => $data['nis'] ?? null,
                'sekolah_asal'   => $data['sekolah_asal'] ?? null,
                'tgijazah'       => $data['tgijazah'] ?? null,
                'noijazah'       => $data['noijazah'] ?? null,
                'tgskhu'         => $data['tgskhu'] ?? null,
                'noskhu'         => $data['noskhu'] ?? null,
                'noujian'        => $data['noujian'] ?? null,
                'status_sekolah' => $data['status_sekolah'] ?? null,
            ]);

            // 9. Melanjutkan (Hanya jika diisi)
            if (!empty($data['nama_sekolah_lanjut'])) {
                DB::table('lanjut_siswa_sma')->insert([
                    'nis'                 => $data['nis'] ?? null,
                    'nama_sekolah_lanjut' => $data['nama_sekolah_lanjut'] ?? null,
                    'program_studi'       => $data['program_studi'] ?? null,
                    'rt_sekolah_lanjutan' => $data['rt_sekolah_lanjutan'] ?? null,
                    'rw_sekolah_lanjutan' => $data['rw_sekolah_lanjutan'] ?? null,
                    'jalan_sekolah_lanjutan' => $data['jalan_sekolah_lanjutan'] ?? null,
                    'desa_sekolah_lanjutan'  => $data['desa_sekolah_lanjutan'] ?? null,
                    'kec_sekolah_lanjutan'   => $data['kec_sekolah_lanjutan'] ?? null,
                    'kab_sekolah_lanjutan'   => $data['kab_sekolah_lanjutan'] ?? null,
                    'prov_sekolah_lanjutan'  => $data['prov_sekolah_lanjutan'] ?? null,
                    'tgl_sekolah_lanjutan'   => $data['tgl_sekolah_lanjutan'] ?? null,
                    'nama_perusahaan'     => $data['nama_perusahaan'] ?? null,
                    'jabatan'             => $data['jabatan'] ?? null,
                    'penghasilan'         => $data['penghasilan'] ?? null,
                ]);
            }

            // 10. Pindah/Keluar (Hanya jika diisi)
            if (!empty($data['no_suratpindah'])) {
                DB::table('pindah_siswa_sma')->insert([
                    'nis'            => $data['nis'] ?? null,
                    'no_suratpindah' => $data['no_suratpindah'] ?? null,
                    'tanggal_pindah' => $data['tanggal_pindah'] ?? null,
                    'alasan_pindah'  => $data['alasan_pindah'] ?? null,
                    'sekolah_tujuan' => $data['sekolah_tujuan'] ?? null,
                    'rt_sekolah_tujuan' => $data['rt_sekolah_tujuan'] ?? null,
                    'rw_sekolah_tujuan' => $data['rw_sekolah_tujuan'] ?? null,
                    'jalan_sekolah_tujuan' => $data['jalan_sekolah_tujuan'] ?? null,
                    'desa_sekolah_tujuan'  => $data['desa_sekolah_tujuan'] ?? null,
                    'kec_sekolah_tujuan'   => $data['kec_sekolah_tujuan'] ?? null,
                    'kab_sekolah_tujuan'   => $data['kab_sekolah_tujuan'] ?? null,
                    'prov_sekolah_tujuan'  => $data['prov_sekolah_tujuan'] ?? null,
                ]);
            }
        });
    }

    public function simpan_dprodi(array $data)
    {
        return DB::table('prodi')->insert([
            'id_tp'      => $data['tingkat'],
            'id_jenjang' => $data['jenjang'],
            'nama_prodi' => $data['namaprodi'],
            'keterangan' => $data['keterangan'],
            'status'     => $data['status'],
        ]);
    }

    public function simpan_dtkelas(array $data)
    {
        return DB::table('tingkatan_kelas')->insert([
            'id_jenjang' => $data['jenjang'],
            'id_tp'      => $data['tingkat'],
            'nama_tingkatan_kelas' => $data['nama_kelas'],
            'keterangan' => $data['keterangan'],
            'status'     => $data['status'],
        ]);
    }

    public function simpan_dkelas(array $data)
    {
        return DB::table('kelas')->insert([
            'id_tingkatan_kelas' => $data['tingkatkelas'],
            'id_tahun'           => $data['ta'],
            'id_prodi'           => $data['prodi'],
            'nama_kelas'         => $data['nama_kelas'],
            'kapasitas'          => $data['kapasitas'],
            'nrp'                => $data['walikelas'],
            'keterangan'         => $data['keterangan'],
        ]);
    }

    /**
     * Pembagian Kelas (Rombongan Belajar)
     * CI3: simpan_dbagikelas()
     */
    public function simpan_dbagikelas(array $inputData)
    {
        // Ambil siswa yang belum masuk rombel tahun '3' (seperti logika CI3 kamu)
        $dnis = DB::table('siswa_sma')
            ->whereNotIn('nis', function ($query) {
                $query->select('nis')->from('rombongan_belajar')->where('id_tahun', '3');
            })->get();

        return DB::transaction(function () use ($dnis, $inputData) {
            foreach ($dnis as $i) {
                $in = $i->nis;
                
                // Mengambil nilai dari input yang dikirim controller
                // misal: 'kelas12345' => '12345-10'
                if (isset($inputData['kelas' . $in])) {
                    $kl = $inputData['kelas' . $in];
                    $bg = explode("-", $kl);
                    
                    $nis = $bg[0] ?? "";
                    $kelas = $bg[1] ?? "";

                    if ($nis != "") {
                        DB::table('rombongan_belajar')->insert([
                            'id_rombel' => null, // auto increment
                            'nis'       => $nis,
                            'id_tahun'  => '3',
                            'id_kelas'  => $kelas,
                            'keterangan' => '-'
                        ]);
                    }
                }
            }
        });
    }
}