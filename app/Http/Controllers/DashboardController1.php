<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
	function __construct() {
		parent::__construct();
		if (!isset($this->session->userdata['id_pengguna'])) {
			redirect(base_url("login"));
		}
		$this->load->model('m_models');
		$this->load->helper('global');
	}

	function kepala_sekolah(){
		$this->load->view('template/header');
		//$this->load->view('dashboard/kepala-sekolah');
		$this->resume_global();
		$this->get_data_pegawai();
		$this->get_data_siswa();
		$this->get_data_keuangan();
		$this->load->view('template/footer');	
	}

	# resume global
	public function resume_global(){
		# jumlah pegawai aktif
		$data['jumlah_pegawai_aktif'] = $this->m_models->getRows("pegawai where status_aktf='Aktif'");

		# jumlah siswa aktif
		$data['jumlah_siswa_aktif'] = $this->m_models->getRows("siswa_smp where status_aktif='Aktif'");

		# saldo keuangan
		$where = array("id_akun like "=>"1.1.1.%", "nama_akun like "=>"KAS%", "nama_akun not like "=>"%PPDB%",);
		$akun = $this->m_models->getTabelwhere("*", "akun", $where, "id_akun", "asc");
		$saldo_kas = 0;
        foreach ($akun as $key) {  
            $saldo_kas += saldoakhir($key->id_akun, "2018-12-01", date('Y-m-d')); 
      	}
      	$data['saldo_kas'] = $saldo_kas;

		$where = array("id_akun like "=>"1.1.1.%", "nama_akun not like "=>"%PPDB%", "nama_akun not like "=>"%KAS%");
		$akun = $this->m_models->getTabelwhere("*", "akun", $where, "id_akun", "asc");
		$saldo_bank = 0;
        foreach ($akun as $key) {  
            $saldo_bank += saldoakhir($key->id_akun, "2018-12-01", date('Y-m-d')); 
      	}
      	$data['saldo_bank'] = $saldo_bank;

		$this->load->view('dashboard/resume_global', $data);
	}

	# kepegawain
	public function get_data_pegawai(){
		$this->load->helper('tgl_indo');
		$jam_masuk = '07:31:00';
		if (date("l") == 'Monday') {
			$jam_masuk = '07:01:00';
		}

		$data['pegawai_terajin'] = $this->m_models->get_data("p.nama, a.time_in", "absensi a", "JOIN pegawai p ON a.user_id=p.nrp WHERE a.date='".date("Y-m-d")."' AND a.time_in<'$jam_masuk' ORDER BY a.time_in ASC LIMIT 3");

		$data['pegawai_terlambat'] = $this->m_models->get_data("p.nama, a.time_in", "absensi a", "JOIN pegawai p ON a.user_id=p.nrp WHERE a.date='".date("Y-m-d")."' AND a.time_in>='$jam_masuk' ORDER BY a.time_in DESC LIMIT 3");

		$data['jumlah_pegawai_aktif'] = $this->m_models->getRows("pegawai where status_aktf='Aktif'");
    	$data['jumlah_pegawai_hadir'] = $this->m_models->getRows("absensi where date='".date("Y-m-d")."' and absensi='H'");
    	$data['jumlah_pegawai_ijin'] = $this->m_models->getRows("absensi where date='".date("Y-m-d")."' and absensi='I'");
    	$data['jumlah_pegawai_sakit'] = $this->m_models->getRows("absensi where date='".date("Y-m-d")."' and absensi='S'");
    	$data['jumlah_pegawai_alpa'] = $this->m_models->getRows("absensi where date='".date("Y-m-d")."' and absensi='TK'");

		$data['pegawai_cuti'] = $this->m_models->get_data("p.nama, p.nrp", "absensi a", "JOIN pegawai p ON a.user_id=p.nrp WHERE a.date like '".date("Y-m")."%' AND absensi='C' GROUP BY a.user_id ASC LIMIT 3");

		$data['pegawai_resign'] = $this->m_models->get_data("p.nama, r.tgl_keluar", "resign r", "JOIN pegawai p ON r.nrp=p.nrp WHERE r.tgl_keluar like '".date("Y-m")."%' ORDER BY tgl_keluar DESC LIMIT 3");

		$this->load->view('dashboard/data_pegawai', $data);
	}	

	# kepegawain
	public function get_data_siswa(){
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# mencari data periode laporan yang akan di load
		$waktu = (int) date("His"); // waktu online membuka fungsi ini
		# ambil data update santri
		$waktu_update = $this->m_models->getAll("b_waktu_update_santri");
		$waktu_mulai_pagi = (int) str_replace(":", "", $waktu_update[0]->waktu_mulai);
		$waktu_mulai_malam = (int) str_replace(":", "", $waktu_update[1]->waktu_mulai);

		if($waktu >= $waktu_mulai_pagi && $waktu <= $waktu_mulai_malam){
			$tanggal_update = date('Y-m-d');
			$laporan_update = "Pagi";
		}elseif($waktu >= $waktu_mulai_malam){
			$tanggal_update = date('Y-m-d');
			$laporan_update = "Malam";		
		}

		$data['tanggal_update'] = $tanggal_update;
		$data['laporan_update'] = $laporan_update;

		# ambil data detail santri pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '0'
		);
		$data['detail_santri_pulang'] = $this->m_models->getJoin2Awhere("siswa_smp.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas", "b_update_santri", "siswa_smp", "b_update_santri.id_siswa=siswa_smp.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");

		# ambil data detail santri sakit di asrama
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '1'
		);
		$data['detail_santri_diasrama'] = $this->m_models->getJoin2Awhere("siswa_smp.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas", "b_update_santri", "siswa_smp", "b_update_santri.id_siswa=siswa_smp.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");

		$total_santri = 0;
		$ar_k7=array('id_tingkatan_kelas' => "8", "id_tahun"=>$id_tahun);
		$data['kelas7']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k7, "nama_kelas", "asc");
		foreach ($data['kelas7'] as $k7) {
			$data['dt_kelas7'][$k7->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k7->id_kelas' ");
			$data['nama_kelas'][$k7->id_kelas]=$k7->nama_kelas;
			$total_santri += $data['dt_kelas7'][$k7->id_kelas];
		}
		$data['jumlah_kelas7'] = $total_santri;

		$total_santri = 0;
		$ar_k8=array('id_tingkatan_kelas' => "9", "id_tahun"=>$id_tahun);
		$data['kelas8']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k8, "nama_kelas", "asc");
		foreach ($data['kelas8'] as $k8) {
			$data['dt_kelas8'][$k8->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k8->id_kelas' ");
			$data['nama_kelas'][$k8->id_kelas]=$k8->nama_kelas;
			$total_santri += $data['dt_kelas8'][$k8->id_kelas];
		}
		$data['jumlah_kelas8'] = $total_santri;

		$total_santri = 0;
		$ar_k9=array('id_tingkatan_kelas' => "10", "id_tahun"=>$id_tahun);
		$data['kelas9']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k9, "nama_kelas", "asc");
		foreach ($data['kelas9'] as $k9) {
			$data['dt_kelas9'][$k9->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k9->id_kelas' ");
			$data['nama_kelas'][$k9->id_kelas]=$k9->nama_kelas;
			$total_santri += $data['dt_kelas9'][$k9->id_kelas];
		}
		$data['jumlah_kelas9'] = $total_santri;

		$this->load->view('dashboard/data_siswa', $data);
	}

	# keuangan
	public function get_data_keuangan(){
		######### nitip satu tabel untuk siswa
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		$tanggal_absen = date("Y-m-d");
	//	$tanggal_absen = "2019-08-26";

		# siswa tidak masuk kelas
		$data['siswa_tidak_hadir'] = $this->m_models->get_data("s.nama_lengkap, k.nama_kelas, a.absensi", "rombongan_belajar_smp AS r", "JOIN absensi_siswa AS a ON r.id_siswa=a.user_id JOIN siswa_smp AS s ON r.id_siswa=s.id_siswa JOIN kelas AS k ON r.id_kelas=k.id_kelas WHERE r.id_tahun='$id_tahun' AND a.id_tahun='$id_tahun' AND a.date='$tanggal_absen' AND a.absensi!='H' ORDER BY k.id_tingkatan_kelas ASC, k.nama_kelas ASC, s.nama_lengkap ASC ");


		$this->load->helper('tgl_indo');

		$data['tanggal_sekarang'] = date("Y-m-d");
		$data['tanggal_kemarin'] = date('Y-m-d', strtotime('-1 days', strtotime(date('Y-m-d'))));

		$where = array("id_akun like "=>"1.1.1.%", "nama_akun not like "=>"%PPDB%");
		$data['akun'] = $this->m_models->getTabelwhere("*", "akun", $where, "id_akun", "asc");

		$this->load->view('dashboard/data_keuangan', $data);
	}

}