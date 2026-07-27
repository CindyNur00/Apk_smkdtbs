<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Presensi extends CI_Controller {
	function __construct() {
		parent::__construct();

		if (!isset($this->session->userdata['id_pengguna'])) {
			redirect(base_url("login"));
		}

		$this->load->model('m_models');
	//	$this->load->helper('tgl_indo');
	}

	#data_log
	function data_log(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];

		$data['pegawai'] = $this->m_models->get_data("p.nrp, p.nama", "pegawai p", "JOIN sekolah s ON p.id_sekolah=s.id_sekolah WHERE s.kategori='Non Sekolah' ");
		$data['sekolah'] = $this->m_models->get_data("id_sekolah, nama", "sekolah", "WHERE kategori='Non Sekolah' ");

		# tampilkan data ke view
		$this->load->view('presensi/data_log', $data); 

		$this->load->view('template/footer');
	}

	function data_log_detail(){ 
		$pegawai = $this->input->post('pegawai', TRUE);
		$divisi = $this->input->post('divisi', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
		$exp = explode("-", $rentangtanggal);
		$tanggal_mulai = to_Ymd2(trim($exp[0]));
		$tanggal_sampai = to_Ymd2(trim($exp[1]));

	//	echo $pegawai ." ".$divisi. " ".$tanggal_mulai ." ".$tanggal_sampai;


		# untuk pencarian nama tertentu
		$filter_pegawai = '';
		if ($pegawai != 'semua_pegawai') {
		//	$filter_pegawai = "AND u.laporan='".$jenis_laporan."'";
		}

		# cari id kelas berdasarkan nama kelas dan tahun akademik
		$filter_divisi = '';


		$data['log_presensi'] = $this->m_models->get_data("a.*, p.nama", "abs_log a", "JOIN pegawai p ON a.user_id=p.nrp 
			WHERE  a.log_time >= '$tanggal_mulai' AND a.tanggal <= '$tanggal_sampai' 
			".$filter_pegawai." ".$filter_divisi."
			ORDER BY a.log_time ASC ");

		if ($export_excel == 'true') {
			// $data['kelas'] = $kelas;
			// $data['tahun'] = $thn;
			// $data['bulan'] = $bln;
			// $this->load->view('boarding/rekap_kondisi_santri_detail_excel', $data);
		}else{
			$this->load->view('presensi/data_log_detail', $data);
		}	

	}


}