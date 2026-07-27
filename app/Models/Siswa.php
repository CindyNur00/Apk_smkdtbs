<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Siswa extends BaseModel
{
    protected $table      = 'siswa_smp';
    protected $primaryKey = 'nis';
    public    $incrementing = false; // NIS bukan auto increment
    protected $keyType    = 'string';

    public $timestamps = false;

    // =========================================================
    // SECTION 1 — TAMPIL / READ
    // =========================================================

    /**
     * Ambil semua siswa SMP urut nama
     * CI3: tampil_siswa()
     */
    public function tampil_siswa()
    {
        return DB::table('siswa_smp')
            ->orderBy('nama_lengkap', 'asc')
            ->get();
    }

    /**
     * Ambil data siswa dengan paging (pagination)
     * CI3: getAll($config) — pakai $this->uri->segment(3) untuk offset
     *
     * @param int $perPage  jumlah data per halaman
     * @param int $offset   posisi mulai (dari controller)
     */
    public function getAllPaged($perPage = 10, $offset = 0)
    {
        return DB::table('siswa_smp')
            ->orderBy('nama_lengkap', 'asc')
            ->limit($perPage)
            ->offset($offset)
            ->get();
    }

    /**
     * Hitung total semua siswa (untuk pagination)
     */
    public function countSiswa()
    {
        return DB::table('siswa_smp')->count();
    }

    /**
     * Ambil semua data tingkat pendidikan
     * CI3: tampil_tingkat()
     */
    public function tampil_tingkat()
    {
        return DB::table('tingkat_pendidikan')
            ->orderBy('nama_tp', 'asc')
            ->get();
    }

    /**
     * Ambil semua data profesi
     * CI3: tampil_profesi()
     */
    public function tampil_profesi()
    {
        return DB::table('profesi')
            ->orderBy('nama_profesi', 'asc')
            ->get();
    }

    /**
     * Ambil tahun akademik terbaru
     * CI3: tampil_ta() — order_by('tahun1', 'desc limit 1') ← error syntax CI3
     */
    public function tampil_ta()
    {
        return DB::table('tahun_akademik')
            ->orderBy('tahun1', 'desc')
            ->limit(1)
            ->get();
    }

    /**
     * Ambil semua data 1 siswa beserta data terkait berdasarkan NIS
     * CI3: tampil_dsiswa() — hanya return siswa saja (bug: return di tengah function)
     *
     * Perbaikan: semua tabel dikembalikan sekaligus dalam 1 array
     *
     * @param  string $nis
     * @return array
     */
    public function tampil_dsiswa($nis)
    {
        return [
            'siswa'       => DB::table('siswa_smp')
                                ->where('nis', $nis)->first(),

            'ayah'        => DB::table('ortu_ayah_smp')
                                ->where('nis', $nis)->first(),

            'ibu'         => DB::table('ortu_ibu_smp')
                                ->where('nis', $nis)->first(),

            'wali'        => DB::table('ortu_wali_smp')
                                ->where('nis', $nis)->first(),

            'hobi'        => DB::table('hobi_smp')
                                ->where('nis', $nis)->first(),

            'kesehatan'   => DB::table('kesehatan_siswa_smp')
                                ->where('nis', $nis)->first(),

            'lanjut'      => DB::table('lanjut_siswa_smp')
                                ->where('nis', $nis)->first(),

            'perkembangan'=> DB::table('perkembangan_siswa_smp')
                                ->where('nis', $nis)->first(),

            'pendidikan'  => DB::table('pendidikan_siswa_smp')
                                ->where('nis', $nis)->first(),

            'pindah'      => DB::table('pindah_siswa_smp')
                                ->where('nis', $nis)->first(),
        ];
    }

    // =========================================================
    // SECTION 2 — SIMPAN / INSERT
    // =========================================================

    /**
     * Simpan seluruh data siswa baru ke semua tabel terkait
     * CI3: simpan_dsiswa() — pakai raw query string, rentan SQL Injection
     *
     * Perbaikan:
     * - Pakai DB::table()->insert() dengan array (aman dari SQL Injection)
     * - $data dikirim dari Controller (Request), bukan diambil langsung di Model
     * - Pakai DB::transaction() agar semua insert berhasil atau gagal bersama
     *
     * @param  array $data  data dari $request->all() di Controller
     * @return bool
     */
    public function simpan_dsiswa(array $data)
    {
        return DB::transaction(function () use ($data) {

            // 1. Data utama siswa
            DB::table('siswa_smp')->insert([
                'nama_lengkap'        => $data['nama_lengkap']        ?? null,
                'nama_panggilan'      => $data['nama_panggilan']      ?? null,
                'nis'                 => $data['nis']                 ?? null,
                'nisn'                => $data['nisn']                ?? null,
                'jk'                  => $data['jk']                  ?? null,
                'tempat_lahir'        => $data['tempat_lahir']        ?? null,
                'tanggal_lahir'       => $data['tanggal_lahir']       ?? null,
                'agama'               => $data['agama']               ?? null,
                'warganegara'         => $data['warganegara']         ?? null,
                'email'               => $data['email']               ?? null,
                'hubungan_anak'       => $data['hubungan_anak']       ?? null,
                'bahasa'              => $data['bahasa']              ?? null,
                'fotosiswa'           => $data['fotosiswa']           ?? null,
                'rttgl'               => $data['rttgl']               ?? null,
                'rwtgl'               => $data['rwtgl']               ?? null,
                'jlntgl'              => $data['jlntgl']              ?? null,
                'desatgl'             => $data['desatgl']             ?? null,
                'kectgl'              => $data['kectgl']              ?? null,
                'kabtgl'              => $data['kabtgl']              ?? null,
                'rt'                  => $data['rt']                  ?? null,
                'rw'                  => $data['rw']                  ?? null,
                'jln'                 => $data['jln']                 ?? null,
                'desa'                => $data['desa']                ?? null,
                'kec'                 => $data['kec']                 ?? null,
                'kab'                 => $data['kab']                 ?? null,
                'prov'                => $data['prov']                ?? null,
                'anakke'              => $data['anakke']              ?? null,
                'saudara_kandung'     => $data['saudara_kandung']     ?? null,
                'saudara_tiri'        => $data['saudara_tiri']        ?? null,
                'saudara_angkat'      => $data['saudara_angkat']      ?? null,
                'telptgl'             => $data['telptgl']             ?? null,
                'jaraktgl'            => $data['jaraktgl']            ?? null,
                'saranatgl'           => $data['saranatgl']           ?? null,
                'jarak'               => $data['jarak']               ?? null,
                'sarana'              => $data['sarana']              ?? null,
                'arsip_nisn'          => $data['arsip_nisn']          ?? null,
                'arsip_akte'          => $data['arsip_akte']          ?? null,
                'arsip_kk'            => $data['arsip_kk']            ?? null,
                'arsip_ijazah'        => $data['arsip_ijazah']        ?? null,
                'arsip_skhun'         => $data['arsip_skhun']         ?? null,
                'tanggal_masuk'       => $data['tanggal_masuk']       ?? null,
                'tahun_akademik'      => $data['tahun_akademik']      ?? null,
                'status_aktif'        => $data['status_aktif']        ?? null,
            ]);

            // 2. Data kesehatan
            DB::table('kesehatan_siswa_smp')->insert([
                'nis'       => $data['nis']       ?? null,
                'goldar'    => $data['goldar']    ?? null,
                'penyakit'  => $data['penyakit']  ?? null,
                'kelainan'  => $data['kelainan']  ?? null,
                'tb'        => $data['tb']        ?? null,
                'bb'        => $data['bb']        ?? null,
            ]);

            // 3. Data ayah
            DB::table('ortu_ayah_smp')->insert([
                'nis'                          => $data['nis']                          ?? null,
                'nama_ayah'                    => $data['nama_ayah']                    ?? null,
                'tempat_lahir_ayah'            => $data['tempat_lahir_ayah']            ?? null,
                'tgl_lahir_ayah'               => $data['tgl_lahir_ayah']               ?? null,
                'agama_ayah'                   => $data['agama_ayah']                   ?? null,
                'warganegara_ayah'             => $data['warganegara_ayah']             ?? null,
                'pterakhir_ayah'               => $data['pterakhir_ayah']               ?? null,
                'institusi_pendidikan_ayah'    => $data['institusi_pendidikan_ayah']    ?? null,
                'profesi_ayah'                 => $data['profesi_ayah']                 ?? null,
                'penghasilan_ayah'             => $data['penghasilan_ayah']             ?? null,
                'status_ayah'                  => $data['status_ayah']                  ?? null,
                'rt_ayah'                      => $data['rt_ayah']                      ?? null,
                'rw_ayah'                      => $data['rw_ayah']                      ?? null,
                'jalan_ayah'                   => $data['jalan_ayah']                   ?? null,
                'desa_ayah'                    => $data['desa_ayah']                    ?? null,
                'kec_ayah'                     => $data['kec_ayah']                     ?? null,
                'kab_ayah'                     => $data['kab_ayah']                     ?? null,
                'prov_ayah'                    => $data['prov_ayah']                    ?? null,
                'no_telp_ayah'                 => $data['no_telp_ayah']                 ?? null,
                'no_telp_ayah2'                => $data['no_telp_ayah2']                ?? null,
                'no_telp_ayah3'                => $data['no_telp_ayah3']                ?? null,
                'email_ayah'                   => $data['email_ayah']                   ?? null,
            ]);

            // 4. Data ibu
            DB::table('ortu_ibu_smp')->insert([
                'nis'                         => $data['nis']                         ?? null,
                'nama_ibu'                    => $data['nama_ibu']                    ?? null,
                'tempat_lahir_ibu'            => $data['tempat_lahir_ibu']            ?? null,
                'tgl_lahir_ibu'               => $data['tgl_lahir_ibu']               ?? null,
                'agama_ibu'                   => $data['agama_ibu']                   ?? null,
                'warganegara_ibu'             => $data['warganegara_ibu']             ?? null,
                'pterakhir_ibu'               => $data['pterakhir_ibu']               ?? null,
                'institusi_pendidikan_ibu'    => $data['institusi_pendidikan_ibu']    ?? null,
                'profesi_ibu'                 => $data['profesi_ibu']                 ?? null,
                'penghasilan_ibu'             => $data['penghasilan_ibu']             ?? null,
                'status_ibu'                  => $data['status_ibu']                  ?? null,
                'rt_ibu'                      => $data['rt_ibu']                      ?? null,
                'rw_ibu'                      => $data['rw_ibu']                      ?? null,
                'jalan_ibu'                   => $data['jalan_ibu']                   ?? null,
                'desa_ibu'                    => $data['desa_ibu']                    ?? null,
                'kec_ibu'                     => $data['kec_ibu']                     ?? null,
                'kab_ibu'                     => $data['kab_ibu']                     ?? null,
                'prov_ibu'                    => $data['prov_ibu']                    ?? null,
                'no_telp_ibu'                 => $data['no_telp_ibu']                 ?? null,
                'no_telp_ibu2'                => $data['no_telp_ibu2']                ?? null,
                'no_telp_ibu3'                => $data['no_telp_ibu3']                ?? null,
                'email_ibu'                   => $data['email_ibu']                   ?? null,
            ]);

            // 5. Data wali
            DB::table('ortu_wali_smp')->insert([
                'nis'                          => $data['nis']                          ?? null,
                'nama_wali'                    => $data['nama_wali']                    ?? null,
                'tempat_lahir_wali'            => $data['tempat_lahir_wali']            ?? null,
                'tgl_lahir_wali'               => $data['tgl_lahir_wali']               ?? null,
                'agama_wali'                   => $data['agama_wali']                   ?? null,
                'warganegara_wali'             => $data['warganegara_wali']             ?? null,
                'pterakhir_wali'               => $data['pterakhir_wali']               ?? null,
                'institusi_pendidikan_wali'    => $data['institusi_pendidikan_wali']    ?? null,
                'profesi_wali'                 => $data['profesi_wali']                 ?? null,
                'penghasilan_wali'             => $data['penghasilan_wali']             ?? null,
                'status_wali'                  => $data['status_wali']                  ?? null,
                'rt_wali'                      => $data['rt_wali']                      ?? null,
                'rw_wali'                      => $data['rw_wali']                      ?? null,
                'jalan_wali'                   => $data['jalan_wali']                   ?? null,
                'desa_wali'                    => $data['desa_wali']                    ?? null,
                'kec_wali'                     => $data['kec_wali']                     ?? null,
                'kab_wali'                     => $data['kab_wali']                     ?? null,
                'prov_wali'                    => $data['prov_wali']                    ?? null,
                'no_telp_wali'                 => $data['no_telp_wali']                 ?? null,
                'no_telp_wali2'                => $data['no_telp_wali2']                ?? null,
                'no_telp_wali3'                => $data['no_telp_wali3']                ?? null,
                'email_wali'                   => $data['email_wali']                   ?? null,
            ]);

            // 6. Data hobi
            DB::table('hobi_smp')->insert([
                'nis'            => $data['nis']            ?? null,
                'hobiseni'       => $data['hobiseni']       ?? null,
                'hobiolahraga'   => $data['hobiolahraga']   ?? null,
                'hobiorganisasi' => $data['hobiorganisasi'] ?? null,
                'hobilainnya'    => $data['hobilainnya']    ?? null,
            ]);

            // 7. Data perkembangan
            DB::table('perkembangan_siswa_smp')->insert([
                'nis'               => $data['nis']               ?? null,
                'nama_beasiswa1'    => $data['nama_beasiswa1']    ?? null,
                'bulan_beasiswa1'   => $data['bulan_beasiswa1']   ?? null,
                'nama_beasiswa2'    => $data['nama_beasiswa2']    ?? null,
                'bulan_beasiswa2'   => $data['bulan_beasiswa2']   ?? null,
                'nama_beasiswa3'    => $data['nama_beasiswa3']    ?? null,
                'bulan_beasiswa3'   => $data['bulan_beasiswa3']   ?? null,
                'tanggal_lulus'     => $data['tanggal_lulus']     ?? null,
                'tanggal_ijazah'    => $data['tanggal_ijazah']    ?? null,
                'no_ijazah'         => $data['no_ijazah']         ?? null,
                'tanggal_skhun'     => $data['tanggal_skhun']     ?? null,
                'no_skhun'          => $data['no_skhun']          ?? null,
            ]);

            // 8. Data riwayat pendidikan
            DB::table('pendidikan_siswa_smp')->insert([
                'nis'            => $data['nis']            ?? null,
                'sekolah_asal'   => $data['sekolah_asal']   ?? null,
                'tgijazah'       => $data['tgijazah']       ?? null,
                'noijazah'       => $data['noijazah']       ?? null,
                'tgskhu'         => $data['tgskhu']         ?? null,
                'noskhu'         => $data['noskhu']         ?? null,
                'noujian'        => $data['noujian']        ?? null,
                'status_sekolah' => $data['status_sekolah'] ?? null,
            ]);

            // 9. Data sekolah lanjutan — hanya insert jika diisi
            if (!empty($data['nama_sekolah_lanjut'])) {
                DB::table('lanjut_siswa_smp')->insert([
                    'nis'                    => $data['nis']                    ?? null,
                    'nama_sekolah_lanjut'    => $data['nama_sekolah_lanjut']    ?? null,
                    'program_studi'          => $data['program_studi']          ?? null,
                    'rt_sekolah_lanjutan'    => $data['rt_sekolah_lanjutan']    ?? null,
                    'rw_sekolah_lanjutan'    => $data['rw_sekolah_lanjutan']    ?? null,
                    'jalan_sekolah_lanjutan' => $data['jalan_sekolah_lanjutan'] ?? null,
                    'desa_sekolah_lanjutan'  => $data['desa_sekolah_lanjutan']  ?? null,
                    'kec_sekolah_lanjutan'   => $data['kec_sekolah_lanjutan']   ?? null,
                    'kab_sekolah_lanjutan'   => $data['kab_sekolah_lanjutan']   ?? null,
                    'prov_sekolah_lanjutan'  => $data['prov_sekolah_lanjutan']  ?? null,
                    'tgl_sekolah_lanjutan'   => $data['tgl_sekolah_lanjutan']   ?? null,
                    'nama_perusahaan'        => $data['nama_perusahaan']        ?? null,
                    'jabatan'                => $data['jabatan']                ?? null,
                    'penghasilan'            => $data['penghasilan']            ?? null,
                ]);
            }

            // 10. Data pindah/keluar — hanya insert jika no surat diisi
            if (!empty($data['no_suratpindah'])) {
                DB::table('pindah_siswa_smp')->insert([
                    'nis'                   => $data['nis']                   ?? null,
                    'no_suratpindah'        => $data['no_suratpindah']        ?? null,
                    'tanggal_pindah'        => $data['tanggal_pindah']        ?? null,
                    'alasan_pindah'         => $data['alasan_pindah']         ?? null,
                    'sekolah_tujuan'        => $data['sekolah_tujuan']        ?? null,
                    'rt_sekolah_tujuan'     => $data['rt_sekolah_tujuan']     ?? null,
                    'rw_sekolah_tujuan'     => $data['rw_sekolah_tujuan']     ?? null,
                    'jalan_sekolah_tujuan'  => $data['jalan_sekolah_tujuan']  ?? null,
                    'desa_sekolah_tujuan'   => $data['desa_sekolah_tujuan']   ?? null,
                    'kec_sekolah_tujuan'    => $data['kec_sekolah_tujuan']    ?? null,
                    'kab_sekolah_tujuan'    => $data['kab_sekolah_tujuan']    ?? null,
                    'prov_sekolah_tujuan'   => $data['prov_sekolah_tujuan']   ?? null,
                ]);
            }

        }); // end transaction
    }

    // =========================================================
    // SECTION 3 — HAPUS / DELETE
    // =========================================================

    /**
     * Hapus semua data siswa berdasarkan NIS dari semua tabel terkait
     * CI3: hapus_dsiswa() — NIS diambil dari $this->uri->segment(3)
     *
     * Perbaikan:
     * - NIS dikirim lewat parameter
     * - Pakai DB::transaction() agar semua delete berhasil atau gagal bersama
     *
     * @param  string $nis
     * @return bool
     */
    public function hapus_dsiswa($nis)
    {
        return DB::transaction(function () use ($nis) {
            DB::table('siswa_smp')->where('nis', $nis)->delete();
            DB::table('ortu_ayah_smp')->where('nis', $nis)->delete();
            DB::table('ortu_ibu_smp')->where('nis', $nis)->delete();
            DB::table('ortu_wali_smp')->where('nis', $nis)->delete();
            DB::table('pendidikan_siswa_smp')->where('nis', $nis)->delete();
            DB::table('perkembangan_siswa_smp')->where('nis', $nis)->delete();
            DB::table('kesehatan_siswa_smp')->where('nis', $nis)->delete();
            DB::table('hobi_smp')->where('nis', $nis)->delete();
            DB::table('lanjut_siswa_smp')->where('nis', $nis)->delete();
            DB::table('pindah_siswa_smp')->where('nis', $nis)->delete();
        });
    }
}
