<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Boarding extends CI_Controller {
	function __construct() {
		parent::__construct();

		if (!isset($this->session->userdata['id_pengguna'])) {
			redirect(base_url("login"));
		}

		$this->load->model('m_models');
		$this->load->library(array('upload','image_lib'));
		$this->load->helper('tgl_indo');

		$this->load->library('email');
	}

	function getAksesPembinaan($level_user){ 
		/*  level user di pembinaan
			20	Kabag Pembinaan Putra
			21	Kabag Pembinaan Putri
			45	Wali Asrama Putra
			46	Wali Asrama Putri
			87	Staff Kesehatan
			104	Kanit Kesehatan
			118	Staff Pembinaan Putri
			119	Staff Pembinaan Putra
			109	Kanit Kedisiplinan Putra
			120	Kanit Kedisiplinan Putri
			110	Kanit Keasramaan Putra
			121	Kanit Keasramaan Putri
			82 Kanit HTB Putra
			124 Kanit HTB Putri 
			106 Kanit OSMA Putra
			123 Kanit OSMA Putri
			80 Kanit Ibadah Putra
			122 Kanit Ibadah Putri
		 */
		# level user Pembinaan Putra
		$user_pembinaan_putra = array('20+127', '45+127', '119+127', '109+127', '110+127', '80+127', '106+127', '82+127', '10+6');
		# level user Pembinaan Putri
		$user_pembinaan_putri = array('6+27+28', '34+27', '6+27+28', '9+27', '9+27+36','6');
		# level user Pembinaan Putra Putri
		$user_pembinaan_all = array('87+127', '104+127');

		$akses = '';

		# cek lever user ada di user pembinaan mana
		if (in_array($level_user, $user_pembinaan_putra)) {
			$akses = 'Putra';
		}
		if (in_array($level_user, $user_pembinaan_putri)) {
			$akses = 'Putri';
		}
		if (in_array($level_user, $user_pembinaan_all)) {
			$akses = 'PutraPutri';
		}

		# kirim hasilnya
		return $akses;
	}

	function ubahtgl($tgl){

		$ex=explode($tgl, "-");
		$tanggal=$ex[0];
		$bulan=$ex[1];

		$tahun=$ex[2];

		$date=$tahun."-".$bulan."-".$tanggal;
		return $date;

	}

	function getRayon(){
		$d_asrama = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
		foreach ($d_asrama as $key) {
			$asrama[$key->id_kamar] = $key->nama_asrama;
		//	$kamar[$key->id_kamar] = $key->nama;
		}
		return $asrama;
	}

	function getPoin(){
		$unit = $this->input->get('unit'); 

		$exp = explode("-", $unit);
		//$id_unit = $exp[0];
		$klasifikasi =  $exp[0];
		$jenis = $exp[1];

		$data['jenis'] = $jenis;
		#before
		//$data['data_poin'] = $this->m_models->getAll("b_poin where id_unit='$id_unit' AND jenis='$jenis' AND status='On'");

		#after
		if($jenis=="punish"){
			$data['data_poin'] = $this->m_models->getAll("b_poin where klasifikasi='$klasifikasi' AND jenis='$jenis' AND status='On' order by ket_poin,nama asc");
		} else if ($jenis=="reward"){
			$data['data_poin'] = $this->m_models->getAll("b_poin where id_unit='$klasifikasi' AND jenis='$jenis' AND status='On'");
		}

		$this->load->view('boarding/data_point', $data);
		
	}

	function getKelasMusyrifah($nrp){
		$id_kelas = '';
		$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $ta[0]->id_tahun;
		//$d_musyrifah = $this->m_models->get_data("id_kelas", "b_musyrifah", "WHERE nrp='$nrp' AND is_active='1'");
		//$d_musyrifah = $this->m_models->get_data("id_tingkatan_kelas", "b_kelompok_halaqah", "WHERE nrp='$nrp' AND id_tahun='$id_tahun' and status='1'");
		$d_musyrifah = $this->m_models->get_data("id_kelas", "kelas", "WHERE (nrp_musyrif='$nrp' OR nrp_musyrif2='$nrp') AND id_tahun='$id_tahun'");
		foreach ($d_musyrifah as $key) {
			$id_kelas = $key->id_kelas;
			
	 	}
		return $id_kelas;
	}


	function getKelasMusyrifah2($nrp){
		$id_kelas = '';
		$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $ta[0]->id_tahun;
		//$d_musyrifah = $this->m_models->get_data("id_kelas", "b_musyrifah", "WHERE nrp='$nrp' AND is_active='1'");
		$d_musyrifah = $this->m_models->get_data("tingkatan_kelas", "b_kelompok_halaqah", "WHERE nrp='$nrp' AND id_tahun='$id_tahun' and status='1'");
		//$d_musyrifah = $this->m_models->get_data("id_kelas", "kelas", "WHERE (nrp_musyrif='$nrp' OR nrp_musyrif2='$nrp') AND id_tahun='$id_tahun'");
		foreach ($d_musyrifah as $key) {
			//$id_kelas = $key->id_kelas;
			$id_tingkatan_kelas = $key->id_tingkatan_kelas;
			
	 	}
		return $id_tingkatan_kelas;
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsiswa
	public function getSiswaKelas($id_kelas, $fungsi, $param1, $param2){
		
		# pecah data untuk mendaptakn table siswa dan id_sekolah
		$tabel_siswa = 'siswa_sma';
		$tabel_rombel = 'rombongan_belajar_sma';
		$kode_sekolah = '001';
		$id_sekolah = str_replace("0", "", $kode_sekolah);
		$id_kelas = $id_kelas;

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		switch ($fungsi) {
			case 'update_santri':
				$tanggal = date('Y-m-d', strtotime($param1));
				$laporan = trim($param2);

				$data['siswa'] = $this->m_models->get_data($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_rombel.".*", $tabel_rombel, "JOIN ".$tabel_siswa." ON ".$tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa WHERE ".$tabel_rombel.".id_sekolah='$id_sekolah' AND ".$tabel_rombel.".id_tahun='$id_tahun' AND ". $tabel_rombel.".id_kelas='$id_kelas' AND ".$tabel_rombel.".id_siswa NOT IN (SELECT id_siswa FROM b_update_santri WHERE tanggal='$tanggal' AND laporan='$laporan') ");

				break;

			default:
				# query data dari tabel rombel yang id sekolah dipilih dan id tahun akademik sedang aktif, join ke tabel siswa
				$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas);
				$data['siswa'] = $this->m_models->getJoin1where($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_rombel.".*", $tabel_rombel, $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arraywhere, "nama_lengkap", "ASC");
				break;
		}



		return $data['siswa'];
	}

	function asrama(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		$akses_pembinaan = $this->getAksesPembinaan($level_user);

		# ambil data asrama
		$arraywhere = array('b_asrama.jenis' => $akses_pembinaan);
		$data[asrama] = $this->m_models->getJoin1where("alamat.nama_alamat, b_asrama.*", "b_asrama", "alamat", "b_asrama.id_alamat=alamat.id_alamat", $arraywhere, "b_asrama.nama", "ASC");

		# ambil data alamat
		$data[alamat] = $this->m_models->getAll("alamat ORDER BY nama_alamat ASC");
		# tampilkan data ke view
		$this->load->view('boarding/asrama', $data); 

		$this->load->view('template/footer');
	}

	function tambah_asrama(){
		$nama = $this->input->post('nama', TRUE);
        $jenis  = $this->input->post('jenis', TRUE);
        $alamat  = $this->input->post('alamat', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'jenis'  => $jenis,
		    'id_alamat'  => $alamat
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_asrama") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/asrama');
	}

	function edit_asrama(){
		$id_asrama = $this->input->post('id_asrama', TRUE);
		$nama = $this->input->post('nama', TRUE);
        $jenis  = $this->input->post('jenis', TRUE);
        $alamat  = $this->input->post('alamat', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'jenis'  => $jenis,
		    'id_alamat'  => $alamat
		);

		# proses simpan
		if ($this->m_models->update_data($id_asrama, 'id_asrama',$data,"b_asrama") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/asrama');
	}

	function hapus_asrama(){
		$id_asrama = $this->input->post('id_asrama', TRUE);

		# proses hapus
		if ($this->m_models->delete_data($id_asrama, 'id_asrama', 'b_asrama') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/asrama');
	}

	#kamar
	function kamar(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		$akses_pembinaan = $this->getAksesPembinaan($level_user);

		# ambil data kamar
		$arraywhere = array('b_asrama.jenis' => $akses_pembinaan);
		$data['kamar'] = $this->m_models->getJoin1where("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", $arraywhere, "b_kamar.nama", "ASC");
		# ambil data asrama
		$data['asrama'] = $this->m_models->getAll("b_asrama WHERE jenis='$akses_pembinaan' ORDER BY nama ASC");
		# tampilkan data ke view
		$this->load->view('boarding/kamar', $data); 

		$this->load->view('template/footer');
	}

	function tambah_kamar(){
		$nama = $this->input->post('nama', TRUE);
        $kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'kapasitas'  => $kapasitas,
		    'id_asrama'  => $asrama,
		    'status' => '1'
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_kamar") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kamar');
	}

	function edit_kamar(){
		$id_kamar = $this->input->post('id_kamar', TRUE);
		$nama = $this->input->post('nama', TRUE);
        $kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'kapasitas'  => $kapasitas,
		    'id_asrama'  => $asrama
		);

		# proses simpan
		if ($this->m_models->update_data($id_kamar, 'id_kamar', $data, "b_kamar") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/kamar');
	}

	function hapus_kamar(){
		$id_kamar = $this->input->post('id_kamar', TRUE);

		$data = array ('status' => '0');

		# proses hapus
		if ($this->m_models->update_data($id_kamar, 'id_kamar', $data, 'b_kamar') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/kamar');
	}


	# mengambil data sekolah boarding
	#getSekolahBoarding
	public function getSekolahBoarding(){
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya');
		return $this->m_models->getJoin1where("sekolah.id_sekolah, sekolah.nama, sekolah.id_jenjang, sekolah.kode_pengenal, jenjang_pendidikan.nama_jenjang", "sekolah","jenjang_pendidikan", "sekolah.id_jenjang=jenjang_pendidikan.id_jenjang", $arraywhere, "id_sekolah", "ASC");
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsiswa
	public function getsiswa(){
	//	$this->load->view('template/head');
		$sekolah=$this->input->get('kelas'); 
		
		# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$kode_sekolah = $exp[1].'%';
		$id_sekolah = str_replace("0", "", $kode_sekolah);
		$id_kelas = $exp[2];

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		# query data dari tabel rombel yang id sekolah dipilih dan id tahun akademik sedang aktif, join ke tabel siswa
		$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas);
		$data['siswa'] = $this->m_models->getJoin1where($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_rombel.".*", $tabel_rombel, $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arraywhere, "nama_lengkap", "ASC");
		# ambil data siswa yang sudah masuk kamar buat di disable di table santri yang di view
		$arr_siswa_kamar = array();
		$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas, 'b_kamar_santri.id_tahun' => $id_tahun, 'b_kamar_santri.status !=' => 'hold',);
		$siswa_kamar = $this->m_models->getJoin1where("b_kamar_santri.id_siswa,".$tabel_rombel.".*", $tabel_rombel, 'b_kamar_santri', $tabel_rombel.".id_siswa="."b_kamar_santri.id_siswa", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
		foreach ($siswa_kamar as $key) {
			$arr_siswa_kamar[] = $key->id_siswa;
		}

		$data['siswa_kamar'] = $arr_siswa_kamar;

		$arr_siswa_kamar_hold = array();
		$arr_id_kamar_santri = array();
		$arraywhere = array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas, 'b_kamar_santri.id_tahun' => $id_tahun, "b_kamar_santri.status" => "hold");
		$siswa_kamar = $this->m_models->getJoin1where("b_kamar_santri.id_siswa, b_kamar_santri.id_kamar_santri, ".$tabel_rombel.".*", $tabel_rombel, 'b_kamar_santri', $tabel_rombel.".id_siswa="."b_kamar_santri.id_siswa", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
		foreach ($siswa_kamar as $key) {
			$arr_siswa_kamar_hold[] = $key->id_siswa;
			$arr_id_kamar_santri[$key->id_siswa] = $key->id_kamar_santri;
		}

		$data['siswa_kamar_hold'] = $arr_siswa_kamar_hold;
		$data['id_kamar_santri'] = $arr_id_kamar_santri;

		$this->load->view('boarding/siswa_kelas',$data);
		
	//	$this->load->view('template/js');
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsantri
	public function getsantri(){
	//	$this->load->view('template/head');
		$id_kamar=$this->input->get('kamar'); 

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		$santri = $this->m_models->get_data("*", "b_kamar_santri", "WHERE id_kamar='$id_kamar' AND status='in' AND id_tahun='$id_tahun' ");

		foreach ($santri as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_siswa'][] = $id_siswa;
			$d_santri['id_kamar_santri'][] = $key->id_kamar_santri;

			$jenjang=db_siswa($id_siswa);

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$nis=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nis");
			$d_santri['nis'][] = $nis;
		}

		$data['jumlah_santri'] = count($santri);
		
		if (count($santri)!=NULL) {
			$data['santri'] = $d_santri;
		}

		$this->load->view('boarding/siswa_kamar',$data);

	//	$this->load->view('template/js');
	}

	#kamar_santri
	# Fungsi untuk penempatan baru, penempatan ulang tahunan, mutasi keluar santri 
	function kamar_santri(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		//------------------ MENGAMBIL DATA KELAS YANG AKTIF SESUAI TAHUN AKADEMIK ---------------//
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# ambil data sekolah boarding
		$data['sekolah'] = $this->getSekolahBoarding();
		# ambil data tingkatan kelas ex: kelas X, XI, XII
		$tingkat = $this->m_models->get_data("id_tingkatan_kelas, id_jenjang, tingkat", "tingkatan_kelas", "ORDER BY id_tingkatan_kelas");
		foreach ($tingkat as $key) {
			$nama_tingkat[$key->id_jenjang][] = $key->tingkat;
			$id_tingkat[$key->id_jenjang][] = $key->id_tingkatan_kelas;
		}
		$data['nama_tingkat'] = $nama_tingkat;
		$data['id_tingkat'] = $id_tingkat;

		# ambil data kelas yang sekolahnya boarding aja
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya', 'kelas.id_tahun' => $id_tahun);
		$data['d_kelas']= $this->m_models->getJoin1where("sekolah.id_sekolah, kelas.id_kelas, kelas.nama_kelas, kelas.id_tingkatan_kelas", "kelas","sekolah", "kelas.id_sekolah=sekolah.id_sekolah", $arraywhere, "kelas.nama_kelas", "ASC");
		#buat array sekolah berdasarkan id sekolah dan tingkat kelas
		$jumlah_kelas = 0;
		foreach ($data['d_kelas'] as $key) {
			$arr_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->nama_kelas;
			$arr_id_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->id_kelas;
			$jumlah_kelas++;
		}

		$data['kelas'] = $arr_kelas;
		$data['id_kelas'] = $arr_id_kelas;
		$data['jumlah_kelas'] = $jumlah_kelas;

		//----------------------------------------------------------------------------------------//
		//------------------------------- MENGAMBIL DATA ASRAMA ----------------------------------//
		# ambil data asrama
		if ($akses_pembinaaan == 'PutraPutri') {
			$data['asrama'] = $this->m_models->getAll("b_asrama ORDER BY nama ASC");
		}else{
			$data['asrama'] = $this->m_models->get_data("*","b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY id_asrama ASC");
		}
		
		# ambil data kamar		
		$arraywhere = array('b_kamar.status' => '1');
		$kamar = $this->m_models->getJoin1where("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", $arraywhere, "b_kamar.nama", "ASC");
		$jumlah_kamar = 0;
		foreach ($kamar as $key) {
			$jumlah_kamar++;
			$d_kamar[$key->id_asrama][] = $key->nama;
			$d_id_kamar[$key->id_asrama][] = $key->id_kamar;
		}

		$data['kamar'] = $d_kamar;
		$data['id_kamar'] = $d_id_kamar;
		$data['jumlah_kamar'] = $jumlah_kamar;
		//----------------------------------------------------------------------------------------//
		//
		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('boarding/kamar_santri', $data); 

		$this->load->view('template/footer');
	}

	function proses_kamar(){
		$proses = false;
		$simpan_masuk = $this->input->post('simpan_masuk');	
		$simpan_pindah = $this->input->post('simpan_pindah');
		$simpan_keluar = $this->input->post('simpan_keluar');	

		if ($simpan_masuk != null) {
			$siswa = $this->input->post('siswa');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_masuk = to_Ymd($this->input->post('tanggal_masuk'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$siswa_pindahan = $this->input->post('siswa_pindahan');
			$kamar = $this->input->post('kamar');	

			if ($kamar != null) {
				# cari kapasitas kamar
				$data_kamar = $this->m_models->get_data("kapasitas", "b_kamar", "WHERE id_kamar='$kamar' ");
				$kapasitas = $data_kamar[0]->kapasitas;

				# cari isi kamar santri sekarang
				
				$isi_kamar = $this->m_models->getRows("b_kamar_santri WHERE id_kamar='$kamar' AND status='in' AND id_tahun='$tahun_akademik' ");

				# htiung sisa kuota
				$kuota = $kapasitas - $isi_kamar;
			
				if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 

						$exp = explode("_", $siswa[$i]);
						$id_siswa = $exp[0];

						# jika data siswa dari santri yang di hold maka di update data holnya
						if (isset($exp[1])) {
							$id_kamar_santri = $exp[1];

							$data_update = array('pindah' => $tanggal_masuk, 'status' => 'out');
							$proses = $this->m_models->update_data($id_kamar_santri, 'id_kamar_santri' ,$data_update, 'b_kamar_santri');
						}

						$data = array(
							'id_siswa' => $id_siswa, 
							'id_kamar' => $kamar, 
							'masuk' => $tanggal_masuk, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => $siswa_pindahan,
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kamar_santri');
					}
				}else{
					$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				}
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}

		}elseif ($simpan_pindah != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kamar_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_pindah = to_Ymd($this->input->post('tanggal_pindah'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$kamar_pindah = $this->input->post('kamar_pindah');	

			if ($kamar_pindah != null) {
				# cari kapasitas kamar
				$data_kamar = $this->m_models->get_data("kapasitas", "b_kamar", "WHERE id_kamar='$kamar_pindah' ");
				$kapasitas = $data_kamar[0]->kapasitas;

				# cari isi kamar santri sekarang
				$isi_kamar = $this->m_models->getRows("b_kamar_santri WHERE id_kamar='$kamar_pindah' AND status='in' AND id_tahun='$tahun_akademik' ");

				# htiung sisa kuota
				$kuota = $kapasitas - $isi_kamar;

				if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 
						$exp = explode("_", $siswa[$i]);
						$id_siswa = $exp[0];
						$id_kamar_santri = $exp[1];

						$data_update = array('pindah' => $tanggal_pindah, 'status' => 'out');
						$proses = $this->m_models->update_data($id_kamar_santri, 'id_kamar_santri' ,$data_update, 'b_kamar_santri');

						$data = array(
							'id_siswa' => $id_siswa, 
							'id_kamar' => $kamar_pindah, 
							'masuk' => $tanggal_pindah, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => '0',
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kamar_santri');	
					}
				}else{
					$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				}
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}
		}elseif ($simpan_keluar != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kamar_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_keluar = to_Ymd($this->input->post('tanggal_keluar'));

			for ($i=0;$i<$jml_siswa;$i++){ 
				$exp = explode("_", $siswa[$i]);
				$id_kamar_santri = $exp[1];

				$data = array('keluar' => $tanggal_keluar, 'status' => 'out' );
				$proses = $this->m_models->update_data($id_kamar_santri, 'id_kamar_santri' ,$data, 'b_kamar_santri');	
			}

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
		//	$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kamar_santri');
	
	}

	#santri
	function santri(){
		$this->load->view('template/header');

 		# ambil data dari form pencarian
		$sekolah = $this->input->post('sekolah', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

     	# kirim data form buat selected form
     	$data['sekolahpilih'] = $sekolah;
     	$data['tapilih'] = $tahun_akademik;

       	# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$id_sekolah = $exp[1].'%';
		$kode_pengenal = $exp[2].'%';

		
		if ($sekolah != null AND $tahun_akademik != null) {

			# mencari data kamar santri
			$arraywhere = array('b_kamar_santri.id_siswa like ' => $kode_pengenal);
			$santri = $this->m_models->getJoin1where("b_kamar_santri.id_siswa, b_kamar_santri.id_kamar, b_kamar.nama", "b_kamar_santri", "b_kamar", "b_kamar_santri.id_kamar=b_kamar.id_kamar", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['kamar'][$id_siswa] = $key->nama;
				$d_santri['id_kamar'][$id_siswa] = $key->id_kamar;
			}

			# ambil data kamar untuk mecari nama asrama
			$d_asrama = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
			foreach ($d_asrama as $key) {
				$asrama[$key->id_kamar] = $key->nama_asrama;
			}

			# mencari data wali asrama
			$walaswhere = array('b_walas.id_tahun ' => $tahun_akademik);
			$d_walas = $this->m_models->getJoin1where("b_walas.id_kamar, pegawai.nama, pegawai.tlp", "b_walas", "pegawai", "b_walas.nrp=pegawai.nrp", $walaswhere, "b_walas.id_walas", "ASC");
			foreach ($d_walas as $key) {
				$walas['nama'][$key->id_kamar] = $key->nama;
				$walas['telepon'][$key->id_kamar] = $key->tlp;
			}

			# mencari master data pegawai
			$d_pegawai = $this->m_models->get_data("nrp, nama, tlp", "pegawai", "");
			foreach ($d_pegawai as $key) {
				$pegawai['nama'][$key->nrp] = $key->nama;
				$pegawai['telepon'][$key->nrp] = $key->tlp;
			}

			$arrWhere=array($tabel_rombel.'.id_tahun ' => $tahun_akademik, $tabel_rombel.'.id_sekolah ' => $id_sekolah);
			# cari data siswa dengan kriteria kondisi arrWhere di atas
			$siswa = $this->m_models->getJoin2Awhere($tabel_rombel.".*,".$tabel_siswa.".*, kelas.nama_kelas, kelas.nrp as wali_kelas", $tabel_rombel, "kelas", $tabel_rombel.".id_kelas=kelas.id_kelas",  $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arrWhere,"", "id_siswa","asc");

			$jml_siswa = 0;

			foreach ($siswa as $key) {
				# cari id kamar siswa
				$id_kamar = $d_santri['id_kamar'][$key->id_siswa];

				# membuat data array yang akan ditampilkan berdasarkan data yang didapat
				$arr_resume['id_siswa'][] = $key->id_siswa;
				$arr_resume['nis'][] = $key->nis;
				$arr_resume['nisn'][] = $key->nisn;
 				$arr_resume['nama'][] = $key->nama_lengkap;
 				$arr_resume['kelas'][] = $key->nama_kelas;
 				$arr_resume['jk'][] = $key->jk;
 				$arr_resume['kamar'][] = $d_santri['kamar'][$key->id_siswa];
 				$arr_resume['asrama'][] = $asrama[$id_kamar];
 				$arr_resume['walas'][] = $walas['nama'][$id_kamar];
 				$arr_resume['telepon_walas'][] = $walas['telepon'][$id_kamar];
 				$arr_resume['wali_kelas'][] = $pegawai['nama'][$key->wali_kelas];
 				$arr_resume['telepon_wali_kelas'][] = $pegawai['telepon'][$key->wali_kelas]; 				
				$arr_resume['tempat_lahir'][] = $key->tempat_lahir;
				$arr_resume['tanggal_lahir'][] = $key->tanggal_lahir;
				$arr_resume['agama'][] = $key->agama;
				$arr_resume['warga_negara'][] = $key->warga_negara;
				$arr_resume['status_anak'][] = $key->status_anak;
				$arr_resume['anak_ke'][] = $key->anak_ke;
				$arr_resume['sdr_kandung'][] = $key->sdr_kandung;
				$arr_resume['rt'][] = $key->rt;
				$arr_resume['rw'][] = $key->rw;
				$arr_resume['jalan'][] = $key->jalan;
				$arr_resume['desa'][] = desa($key->desa);
				$arr_resume['kec'][] = kecamatan($key->kec);
				$arr_resume['kab'][] = kabupaten($key->kab);
				$arr_resume['provinsi'][] = provinsi($key->provinsi);
				$arr_resume['kodepos'][] = $key->kodepos;


 				# hitung jumlah siswa
				$jml_siswa = $jml_siswa + 1;
			}

		}

 		# kirim dara lengkap
 		$data['santri'] = $arr_resume;
		# kirim dara jumlah row data
 		$data['jml_data'] = $jml_siswa;
		# kirim tabel siswanya
		$data['tabel_siswa'] = $tabel_siswa;
		# kirim tahun bulan cari
		$data['bulan_cari'] = $thnbln;

 		# ambil data sekolah yang ada simtitisnya
		$data['sekolah'] = $this->getSekolahBoarding();

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");

		# tampilkan data ke view
		$this->load->view('boarding/santri', $data); 

		$this->load->view('template/footer');		
	}

	#santri_walas
	function santri_walas(){
		$this->load->view('template/header');
        # Cek Level User untuk menentukan akses pembinaan
        $level_user = $this->session->userdata['hak_akses'];

        # get akses pembinaan
        $akses_pembinaaan = $this->getAksesPembinaan($level_user);

 		# ambil data dari form pencarian
		$sekolah = $this->input->post('sekolah', TRUE);
		$nrp_walas = $this->input->post('walas', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

     	# kirim data form buat selected form
     	$data['sekolahpilih'] = $sekolah;
     	$data['walaspilih'] = $nrp_walas;
     	$data['tapilih'] = $tahun_akademik;

       	# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$id_sekolah = $exp[1].'%';
		$kode_pengenal = $exp[2].'%';

		
		if ($sekolah != null AND $tahun_akademik != null) {

			# mencari data kamar santri
			$arraywhere = array('b_kamar_santri.id_siswa like ' => $kode_pengenal);
			$santri = $this->m_models->getJoin1where("b_kamar_santri.id_siswa, b_kamar_santri.id_kamar, b_kamar.nama", "b_kamar_santri", "b_kamar", "b_kamar_santri.id_kamar=b_kamar.id_kamar", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['kamar'][$id_siswa] = $key->nama;
				$d_santri['id_kamar'][$id_siswa] = $key->id_kamar;
			}

			# ambil data kamar untuk mecari nama asrama
			$d_asrama = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
			foreach ($d_asrama as $key) {
				$asrama[$key->id_kamar] = $key->nama_asrama;
			}

			# mencari data wali asrama
			$walaswhere = array('b_walas.id_tahun ' => $tahun_akademik);
			$d_walas = $this->m_models->getJoin1where("b_walas.id_kamar, b_walas.nrp, pegawai.nama, pegawai.tlp", "b_walas", "pegawai", "b_walas.nrp=pegawai.nrp", $walaswhere, "b_walas.id_walas", "ASC");
			foreach ($d_walas as $key) {
				$walas['nrp'][$key->id_kamar] = $key->nrp;
				$walas['nama'][$key->id_kamar] = $key->nama;
				$walas['telepon'][$key->id_kamar] = $key->tlp;
			}

			# mencari master data pegawai
			$d_pegawai = $this->m_models->get_data("nrp, nama, tlp", "pegawai", "");
			foreach ($d_pegawai as $key) {
				$pegawai['nama'][$key->nrp] = $key->nama;
				$pegawai['telepon'][$key->nrp] = $key->tlp;
			}

			$arrWhere=array($tabel_rombel.'.id_tahun ' => $tahun_akademik, $tabel_rombel.'.id_sekolah ' => $id_sekolah, 'b_kamar_santri.id_tahun' => $tahun_akademik);
			# cari data siswa dengan kriteria kondisi arrWhere di atas
			$siswa = $this->m_models->getJoin3where($tabel_rombel.".*,".$tabel_siswa.".*, kelas.nama_kelas, kelas.nrp as wali_kelas", $tabel_rombel, "kelas", $tabel_rombel.".id_kelas=kelas.id_kelas",  $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", "b_kamar_santri", $tabel_rombel.".id_siswa=b_kamar_santri.id_siswa", $arrWhere,"", "id_siswa","asc");

			$jml_siswa = 0;

			foreach ($siswa as $key) {
				# cari id kamar siswa
				$id_kamar = $d_santri['id_kamar'][$key->id_siswa];

				if ($walas['nrp'][$id_kamar] == $nrp_walas) {
				
				# membuat data array yang akan ditampilkan berdasarkan data yang didapat
				$arr_resume['id_siswa'][] = $key->id_siswa;
				$arr_resume['nis'][] = $key->nis;
				$arr_resume['nisn'][] = $key->nisn;
 				$arr_resume['nama'][] = $key->nama_lengkap;
 				$arr_resume['kelas'][] = $key->nama_kelas;
 				$arr_resume['jk'][] = $key->jk;
 				$arr_resume['kamar'][] = $d_santri['kamar'][$key->id_siswa];
 				$arr_resume['asrama'][] = $asrama[$id_kamar];
 				$arr_resume['walas'][] = $walas['nama'][$id_kamar];
 				$arr_resume['telepon_walas'][] = $walas['telepon'][$id_kamar];
 				$arr_resume['wali_kelas'][] = $pegawai['nama'][$key->wali_kelas];
 				$arr_resume['telepon_wali_kelas'][] = $pegawai['telepon'][$key->wali_kelas]; 				
				$arr_resume['tempat_lahir'][] = $key->tempat_lahir;
				$arr_resume['tanggal_lahir'][] = $key->tanggal_lahir;
				$arr_resume['agama'][] = $key->agama;
				$arr_resume['warga_negara'][] = $key->warga_negara;
				$arr_resume['status_anak'][] = $key->status_anak;
				$arr_resume['anak_ke'][] = $key->anak_ke;
				$arr_resume['sdr_kandung'][] = $key->sdr_kandung;
				$arr_resume['rt'][] = $key->rt;
				$arr_resume['rw'][] = $key->rw;
				$arr_resume['jalan'][] = $key->jalan;
				$arr_resume['desa'][] = desa($key->desa);
				$arr_resume['kec'][] = kecamatan($key->kec);
				$arr_resume['kab'][] = kabupaten($key->kab);
				$arr_resume['provinsi'][] = provinsi($key->provinsi);
				$arr_resume['kodepos'][] = $key->kodepos;


 				# hitung jumlah siswa
				$jml_siswa = $jml_siswa + 1;

				}
			}

		}

 		# kirim dara lengkap
 		$data['santri'] = $arr_resume;
		# kirim dara jumlah row data
 		$data['jml_data'] = $jml_siswa;
		# kirim tabel siswanya
		$data['tabel_siswa'] = $tabel_siswa;
		# kirim tahun bulan cari
		$data['bulan_cari'] = $thnbln;

 		# ambil data sekolah yang ada simtitisnya
		$data['sekolah'] = $this->getSekolahBoarding();

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");

        if ($akses_pembinaaan=='Putra') {
            $data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_sekolah='20' OR id_sekolah='21' OR id_sekolah='22') AND jk='Laki-laki' ORDER BY nama ASC");
        }elseif($akses_pembinaaan=='Putri') {
            //$data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_sekolah='20' OR id_sekolah='21' OR id_sekolah='22') AND jk='Perempuan' ORDER BY nama ASC");
            $data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_jabatan='21') AND jk='Perempuan' ORDER BY nama ASC");
        }else{
        //    $data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_sekolah='20' OR id_sekolah='21' OR id_sekolah='22') ORDER BY nama ASC");
            $data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_jabatan='21') ORDER BY nama ASC");
        }

		# tampilkan data ke view
		$this->load->view('boarding/santri_walas', $data); 

		$this->load->view('template/footer');	
	}
		
	

	#bagi_walas
	function bagi_walas(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

 		# ambil data dari form pencarian
		//$pembinaan = $this->input->post('pembinaan', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

        #ini untuk akses pembinaan yang dari sesion bukan dari form pencarian
        $pembinaan = $akses_pembinaaan;

     	# kirim data form buat selected form
     	$data['pembinaanpilih'] = $pembinaan;
     	$data['tapilih'] = $tahun_akademik;

     	if ($pembinaan != null AND $tahun_akademik != null) {
			# mencari data kamar santri
			$data['kamar'] = $this->m_models->get_data("b_kamar.*, b_asrama.nama as nama_rayon", "b_kamar", "JOIN b_asrama ON b_kamar.id_asrama=b_asrama.id_asrama WHERE id_kamar NOT IN ( SELECT id_kamar FROM b_walas WHERE id_tahun='$tahun_akademik') AND b_kamar.status='1' AND b_asrama.jenis='$pembinaan' ");

			# mencari data karyawan yang jabatan walas
			if ($pembinaan=='Putra') {
				$jk = 'Laki-laki';
			}else{
				$jk = 'Perempuan';
			}

			//$data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_sekolah='20' OR id_sekolah='21' OR id_sekolah='22') AND jk='$jk' ORDER BY nama ASC");
			$data['walas'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_jabatan='21') AND jk='$jk' ORDER BY nama ASC");

			# mencari data walas sebelum tahun akademik yang di pilih
			$tahun_akademik_sebelum = $tahun_akademik - 1;
			$walas_dulu = $this->m_models->get_data("nrp, id_kamar", "b_walas", "WHERE id_tahun='$tahun_akademik_sebelum'");
			foreach ($walas_dulu as $key) {
				$walas_sebelum[$key->id_kamar] = $key->nrp;
			}

			$data['walas_sebelum'] = $walas_sebelum;
     	}


		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");

		# tampilkan data ke view
		$this->load->view('boarding/bagi_walas', $data); 

		$this->load->view('template/footer');		
	}

	function simpan_walas(){
		$proses = false;
		$submit = $this->input->post('submit');	
	
		if ($submit != null) {
			$kamar = $this->input->post('kamar');
			$nrp = $this->input->post('nrp');
			$tahun_akademik = $this->input->post('tahun_akademik');
			$pembinaan = $this->input->post('pembinaan');
				
			if (count($kamar) > 0) { 
			for ($i = 0; $i < count($kamar); $i++){ 
				$id_kamar = $kamar[$i];
				if ($nrp[$id_kamar] != '') {
					# masukan ke array buat di simpan sekaligus
					$data[$i]['id_walas'] = '';
					$data[$i]['id_kamar'] = $id_kamar;
					$data[$i]['nrp'] = $nrp[$id_kamar];
					$data[$i]['id_tahun'] = $tahun_akademik;
					$data[$i]['pembinaan'] = $pembinaan;
				}
			}

			# proses simpan ke tabel perpus_anggota
			$proses = $this->m_models->save_batch($data,"b_walas");
			}

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/bagi_walas');
	}

	function walas(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

 		# ambil data dari form pencarian
		//$pembinaan = $this->input->post('pembinaan', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

        #ini untuk akses pembinaan yang dari sesion bukan dari form pencarian
        $pembinaan = $akses_pembinaaan;

     	# kirim data form buat selected form
     	//$data['pembinaanpilih'] = $pembinaan;
     	$data['tapilih'] = $tahun_akademik;

     	if ($pembinaan != null AND $tahun_akademik != null) {
			# mencari data kamar santri
			if ($akses_pembinaaan == 'PutraPutri') {
				$arraywhere = array('b_walas.id_tahun ' => $tahun_akademik);
			}else{
				$arraywhere = array('b_walas.id_tahun ' => $tahun_akademik, 'b_walas.pembinaan' => $pembinaan);
			}
			
			$data['walas'] = $this->m_models->getJoin2Awhere("b_walas.*, b_kamar.nama as nama_kamar, pegawai.nama", "b_walas", "b_kamar", "b_walas.id_kamar=b_kamar.id_kamar", "pegawai", "b_walas.nrp=pegawai.nrp", $arraywhere, "b_walas.id_walas", "ASC");

			if ($pembinaan=='Putra') {
				$jk = 'Laki-laki';
			}else{
				$jk = 'Perempuan';
			}
			# mencari data karyawan yang jabatan walas dan jenis kelamin sesuai putra putri
			//$data['pegawai'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_sekolah='20' OR id_sekolah='21' OR id_sekolah='22') AND jk='$jk' ORDER BY nama ASC");
			$data['pegawai'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE (id_jabatan='21') AND jk='$jk' ORDER BY nama ASC");

			# ambil data kamar nama asrama
			$asrama = $this->m_models->getJoin1("b_asrama.nama as nama_rayon, b_kamar.id_kamar", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.id_kamar", "ASC");
			foreach ($asrama as $key) {
				$asrama[$key->id_kamar] = $key->nama_rayon;
			}

			$data['asrama'] = $asrama;

     	}

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# ambil data tahun akademik aktif
		$data['ta_aktif'] = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON' ORDER BY periode DESC");

		# tampilkan data ke view
		$this->load->view('boarding/walas', $data); 

		$this->load->view('template/footer');			
	}

	function edit_walas(){
		$id_walas = $this->input->post('id_walas', TRUE);
		$nrp = $this->input->post('nrp', TRUE);

 		$data = array ('nrp' => $nrp);

		# proses simpan
		if ($this->m_models->update_data($id_walas, 'id_walas', $data, "b_walas") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/walas');
	}

	// function getTahunAkademik($tanggal){
	// 	# ambil data tahun akademik 
	// 	$data = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE tanggal_mulai >= '$tanggal' AND tanggal_selesai <= '$tanggal'");
		
	// 	//getAll("tahun_akademik where tanggal_mulai <='$tanggal' and tanggal_selesai >='$tanggal'");
	// 	$id_tahun = $data[0]->id_tahun;

	// 	return $id_tahun;
	// }

	function getTahunAkademik($tanggal){
		# ambil data tahun akademik 
		$data = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE tanggal_mulai <= '$tanggal' AND tanggal_selesai >= '$tanggal'");
		$id_tahun = $data[0]->id_tahun;

		return $id_tahun;
	}

	#mutasi
	function mutasi(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		# ambil data dari post pencarian
		$rentang_tanggal = $this->input->post('rentang_tanggal', TRUE); 
		$jenis_mutasi = $this->input->post('mutasi', TRUE);
		$data['mutasi_pilih'] = $jenis_mutasi;

		if ($rentang_tanggal != null AND $jenis_mutasi != null) {
			$exp = explode("-",$rentang_tanggal);
			$tanggal_dari = date_db(trim($exp[0]));
			$tanggal_sampai = date_db(trim($exp[1]));

			$rayon = $this->getRayon();

			if ($jenis_mutasi == 'mutasi_masuk') {
				$santri = $this->m_models->get_data("b_kamar_santri.id_siswa, b_kamar_santri.masuk, b_kamar_santri.id_kamar, b_kamar.nama as nama_kamar", "b_kamar_santri", "JOIN b_kamar ON b_kamar_santri.id_kamar=b_kamar.id_kamar WHERE b_kamar_santri.siswa_pindahan='1' AND b_kamar_santri.masuk >= '$tanggal_dari' AND  b_kamar_santri.masuk <= '$tanggal_sampai' ORDER BY b_kamar_santri.masuk ASC");
			}else{
				$santri = $this->m_models->get_data("b_kamar_santri.id_siswa, b_kamar_santri.keluar, b_kamar_santri.id_kamar, b_kamar.nama as nama_kamar", "b_kamar_santri", "JOIN b_kamar ON b_kamar_santri.id_kamar=b_kamar.id_kamar WHERE b_kamar_santri.keluar >= '$tanggal_dari' AND  b_kamar_santri.keluar <= '$tanggal_sampai' ORDER BY b_kamar_santri.keluar ASC");
			}

			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$jenjang=db_siswa($id_siswa);

				if ($jenis_mutasi == 'mutasi_masuk') {
					$d_santri['tanggal'][] = mediumdate_indo($key->masuk);
					$id_tahun = $this->getTahunAkademik($key->masuk);
				}else{
					$d_santri['tanggal'][] = mediumdate_indo($key->keluar);
					$id_tahun = $this->getTahunAkademik($key->keluar);					
				}

				$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$nis=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nis");
				$d_santri['nis'][] = $nis;
				$d_santri['kamar'][] = $key->nama_kamar;
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['jenjang'][] = strtoupper($jenjang);

				$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $id_tahun, 
					'rombongan_belajar_'.$jenjang.'.id_siswa' => $id_siswa);
				$kelas = $this->m_models->getJoin1where("kelas.nama_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
				$d_santri['kelas'][] = $kelas[0]->nama_kelas;

			}
			$data['jumlah_santri'] = count($santri);
			
			$data['santri'] = $d_santri;	
		}

		$this->load->view('boarding/mutasi',$data);

		$this->load->view('template/footer');		
	}

	#resume_mutasi
	function resume_mutasi(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		# ambil data dari post pencarian
		$bulan  = $this->input->post('bln', TRUE);
        $tahun  = $this->input->post('thn', TRUE);
        $thnbln = $tahun.'-'.$bulan;
        $thnblntgl = $tahun.'-'.$bulan.'-15';
        $akhir_bulan = date('Y-m-d', strtotime($thnbln.'-01'));
        $bln_sebelum = date('m', strtotime($thnblntgl . '- 1 month'));
        $bulan_sebelum = date('Y-m', strtotime($thnblntgl . '- 1 month'));
		$akhir_bulan_sebelum = date('Y-m-d', strtotime($bulan_sebelum.'-01'));

        $data['bln_pilih'] = $bulan;
        $data['bln_sebelum'] = $bln_sebelum;
        $data['thn_pilih'] = $tahun;

        if ($bulan != NULL AND $tahun != NULL) {
        	$id_tahun = $this->getTahunAkademik($thnbln.'-01');

        	$rayon = $this->getRayon();
       	
        	
        	# ambil data walas order by nama untuk dapatkan nama semua wala
        	$walas = $this->m_models->get_data("b_walas.*, pegawai.nama as nama_walas", "b_walas", " JOIN pegawai ON b_walas.nrp=pegawai.nrp WHERE b_walas.pembinaan='$akses_pembinaaan' AND b_walas.id_tahun='$id_tahun' GROUP BY b_walas.nrp ORDER BY pegawai.nama ASC ");
        	foreach ($walas as $key) {
        		# set kosong tiap perulangan
        		$nama_rayon = '';
        		$nama_kamar = '';
        		$nama_rayon_tmp = '';
        		$total_jml_santri_bulan_cari = 0;
        		$total_jml_santri_sebelum_bulan_cari = 0;
        		$total_jml_santri_keluar_bulan_cari = 0;
        		$nama_kelas = '';
        		$nama_kelas_tmp = '';
        		$nama_kelas_tmp1 = '';

		        # mencari data kamar tiap walas
		        $kamar = $this->m_models->get_data("b_kamar.nama as nama_kamar, b_walas.id_kamar", "b_walas", " JOIN b_kamar ON b_walas.id_kamar=b_kamar.id_kamar WHERE b_walas.pembinaan='$akses_pembinaaan' AND b_walas.id_tahun='$id_tahun' AND b_walas.nrp='$key->nrp' ORDER BY b_kamar.id_asrama DESC");
		        foreach ($kamar as $kam) {
		        	# mengisi nama-nama kamar
		        	$nama = $kam->nama_kamar;
		        	if ($nama_kamar == '') {
		        		$nama_kamar = $nama;
		        	}else{
		        		$nama_kamar = $nama_kamar.', '.$nama;
		        	}

		        	# mengisi nama rayon
		        	if ($nama_rayon == '') {
		        		$nama_rayon = $rayon[$kam->id_kamar];
		        	}elseif ($nama_rayon_tmp != $rayon[$kam->id_kamar]) {
		        		$nama_rayon = $nama_rayon .' &bull; '.$rayon[$kam->id_kamar];
		        	}
		        	$nama_rayon_tmp = $rayon[$kam->id_kamar];

		        	# mengisi nama kelas
		        	$nama_kelas_tmp1 = $this->get1Kelas($kam->id_kamar, $id_tahun);
		        	if ($nama_kelas == '') {
		        		$nama_kelas = $nama_kelas_tmp1;
		        	}elseif ($nama_kelas_tmp != $nama_kelas_tmp1) {
		        		$nama_kelas = $nama_kelas  .' &bull; '. $nama_kelas_tmp1;
		        	}
		        	$nama_kelas_tmp = $nama_kelas_tmp1;

		        	# mencari jumlah santri aktif pada bulan cari
		        	$jml_santri_bulan_cari = $this->JumlahSantriPerKamar($kam->id_kamar, $akhir_bulan, $id_tahun);
		        	$total_jml_santri_bulan_cari += $jml_santri_bulan_cari;
		        	$sum_santri_bulan_cari += $jml_santri_bulan_cari;

		        	# mencari jumlah santri aktif sebelum bulan cari
		        	$jml_santri_sebelum_bulan_cari = $this->JumlahSantriPerKamar($kam->id_kamar, $akhir_bulan_sebelum, $id_tahun);
		        	$total_jml_santri_sebelum_bulan_cari += $jml_santri_sebelum_bulan_cari;
		        	$sum_santri_sebelum_bulan_cari += $jml_santri_sebelum_bulan_cari;

		        	# mencari jumlah santri pindah pada bulan cari
		        	$jml_santri_pindah_bulan_cari = $this->JumlahMutasiMasuk($kam->id_kamar, $thnbln, $id_tahun);
		        	$total_jml_santri_pindah_bulan_cari += $jml_santri_pindah_bulan_cari;
		        	$sum_santri_pindah_bulan_cari += $jml_santri_pindah_bulan_cari;;

		        	# mencari jumlah santri keluar pada bulan cari
		        	$jml_santri_keluar_bulan_cari = $this->JumlahMutasiKeluar($kam->id_kamar, $thnbln, $id_tahun);
		        	$total_jml_santri_keluar_bulan_cari += $jml_santri_keluar_bulan_cari;
		        	$sum_santri_keluar_bulan_cari += $jml_santri_keluar_bulan_cari;

		        	# mencari kelas berdasarkan sample santri karena biasanya sama kelasnya
		        	//$kelas = $this->get1Kelas($kam->id_kamar, $id_tahun);
		        }

        		$d_resume['walas'][] = $key->nama_walas;
        		$d_resume['kelas'][] = $nama_kelas;
        		$d_resume['rayon'][] = $nama_rayon;
        		$d_resume['kamar'][] = $nama_kamar;
        		$d_resume['jml_sebelum_bulan_cari'][] = $total_jml_santri_sebelum_bulan_cari;
        		$d_resume['jml_santri_pindahan'][] = $total_jml_santri_pindah_bulan_cari;
        		$d_resume['jml_santri_keluar'][] = $total_jml_santri_keluar_bulan_cari;
        		$d_resume['jml_bulan_cari'][] = $total_jml_santri_bulan_cari;
        	}

        	$data['resume'] = $d_resume;
   			$data['sum_santri_bulan_cari'] = $sum_santri_bulan_cari;
   			$data['sum_santri_sebelum_bulan_cari'] = $sum_santri_sebelum_bulan_cari;
   			$data['sum_santri_pindah_bulan_cari'] = $sum_santri_pindah_bulan_cari;
   			$data['sum_santri_keluar_bulan_cari'] = $sum_santri_keluar_bulan_cari;
        	$data['jumlah_walas'] = count($walas);

        }

		$this->load->view('boarding/resume_mutasi',$data);

		$this->load->view('template/footer');			
	}
/*
	function getKamarPerWalas($akses_pembinaaan, $nrp, $id_tahun){
        # mencari data kamar tiap walas
        $kamar = $this->m_models->get_data("b_kamar.nama", "b_walas", " JOIN b_kamar ON b_walas.id_kamar=b_kamar.id_kamar WHERE b_walas.pembinaan='$akses_pembinaaan' AND b_walas.id_tahun='$id_tahun' AND b_walas.nrp='$nrp' ORDER BY b_kamar.id_asrama ASC");
        foreach ($kamar as $key) {
        	$nama = $key->nama;
        	echo $key->nama;
        	if ($nama_kamar == '') {
        		$nama_kamar = $nama;
        	}else{
        		$nama_kamar = $nama_kamar.','.$nama;
        	}
        } 

        return $nama_kamar;
	}
*/
	#JumlahSantriPerKamar
	function JumlahSantriPerKamar($id_kamar, $akhir_bulan, $tahun_akademik){
		# cari jumlah santri baru yang masuk, yang siswa_pindah false
		$arraywhere = array(
			'b_kamar_santri.id_kamar' => $id_kamar,
			'b_kamar_santri.siswa_pindahan' => '0', 
			'b_kamar_santri.id_tahun' => $tahun_akademik
		);
		$santri_baru = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere, "id_siswa", "ASC");

		# cari jumlah santri yang masuk pindahan sampai akhir bulan tgl cari
		$arraywhere2 = array(
			'b_kamar_santri.id_kamar' => $id_kamar,
			'b_kamar_santri.siswa_pindahan' => '1', 
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.masuk <=' => $akhir_bulan
		);
		$santri_pindahan = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere2, "id_siswa", "ASC");		

		# cari jumlah santri yang keluar sampai akhir bulan tgl cari
		$arraywhere3 = array(
			'b_kamar_santri.id_kamar' => $id_kamar,
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.keluar !=' => '0000-00-00',
			'b_kamar_santri.keluar <=' => $akhir_bulan
		);
		$santri_keluar = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere3, "id_siswa", "ASC");

		# hitung santri aktif pada bulan cari
		$jumlah_santri = $santri_baru + $santri_pindahan - $santri_keluar;
		return $jumlah_santri;
	}

	function JumlahMutasiMasuk($id_kamar, $bulan, $tahun_akademik){
		# cari jumlah santri yang masuk pindahan sampai akhir bulan tgl cari
		$arraywhere = array(
			'b_kamar_santri.id_kamar' => $id_kamar,
			'b_kamar_santri.siswa_pindahan' => '1', 
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.masuk like' => $bulan.'%'
		);
		$santri_pindahan = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere, "id_siswa", "ASC");		

		return $santri_pindahan;
	}

	function JumlahMutasiKeluar($id_kamar, $bulan, $tahun_akademik){
		# cari jumlah santri yang masuk pindahan sampai akhir bulan tgl cari
		$arraywhere = array(
			'b_kamar_santri.id_kamar' => $id_kamar,
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.keluar like' => $bulan.'%'
		);
		$santri_keluar = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere, "id_siswa", "ASC");		

		return $santri_keluar;
	}

	function get1Kelas($id_kamar, $tahun_akademik){

		$santri = $this->m_models->get_data("id_siswa", "b_kamar_santri", "WHERE id_kamar='$id_kamar' AND id_tahun='$tahun_akademik'");

		$id_siswa = $santri[0]->id_siswa; 

		$jenjang=db_siswa($id_siswa);

		if ($jenjang != '') {
			$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $tahun_akademik, 
							'rombongan_belajar_'.$jenjang.'.id_siswa' => $id_siswa);
			$kelas = $this->m_models->getJoin1where("kelas.nama_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
			$nama_kelas = $kelas[0]->nama_kelas;
		}

		return $nama_kelas;
	}

	function getTingkatKelas($nama_kelas, $tahun_akademik){
		$arraywhere = array('kelas.nama_kelas' => $nama_kelas, 'kelas.id_tahun' =>  $tahun_akademik);
		$kelas = $this->m_models->getJoin1where("tingkatan_kelas.tingkat", "kelas", "tingkatan_kelas", "kelas.id_tingkatan_kelas=tingkatan_kelas.id_tingkatan_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
		$tingkat = $kelas[0]->tingkat;

		return $tingkat;		
	}

	#jumlah_santri
	function jumlah_santri(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		# ambil data dari post pencarian
		$jenjang  = $this->input->post('jenjang', TRUE); 
		$bulan  = $this->input->post('bln', TRUE);
        $tahun  = $this->input->post('thn', TRUE);
        $thnbln = $tahun.'-'.$bulan;
        $thnblntgl = $tahun.'-'.$bulan.'-15';
        $akhir_bulan = date('Y-m-d', strtotime($thnbln.'-01'));
        $bln_sebelum = date('m', strtotime($thnblntgl . '- 1 month'));
        $bulan_sebelum = date('Y-m', strtotime($thnblntgl . '- 1 month'));
		$akhir_bulan_sebelum = date('Y-m-d', strtotime($bulan_sebelum.'-01'));

		$data['kamar'] = $this->m_models->get_data("b_kamar.nama, b_kamar.id_kamar", "b_kamar", " GROUP BY nama ORDER BY id_kamar ASC");
		$tot_kamar = count($data['kamar']);
		$data['tot_kamar'] = $tot_kamar;

		$data['jenjangpilih'] = $jenjang;
        $data['bln_pilih'] = $bulan;
        $data['bln_sebelum'] = $bln_sebelum;
        $data['thn_pilih'] = $tahun;

        if ($bulan != NULL AND $tahun != NULL) {
        	$id_tahun = $this->getTahunAkademik($thnbln.'-01');

        	# ambil data seua rayon sesuai akses pembinaan
        	$x = 0;
        	$rayon = $this->m_models->get_data("*", "b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY nama ASC");
        	foreach ($rayon as $key) {
        		$jumlah_kamar_per_rayon = 0;
        		$jumlah_santri_per_rayon = 0;
        		$nama_kelas_tmp1 = array('');
        		$kelas = '';

        	 	# cari data kamar sesuai id_asrama
        	 	$kamar = $this->m_models->get_data("id_kamar, nama", "b_kamar", "WHERE id_asrama='$key->id_asrama' AND status='1'");
        	 	foreach ($kamar as $kam) {
        	 		$nama_rayon = $key->nama;
        	 		# mencari kelas tiap rayon
        	 		$n_kelas = $this->get1Kelas($kam->id_kamar, $id_tahun);
		        	$nama_kelas_tmp1[] = $n_kelas;

		        //	$exp = explode(' ', $n_kelas);
		        //	$tingkatan_kelas = $exp[0];
		        	$tingkatan_kelas = $this->getTingkatKelas($n_kelas, $id_tahun);

		        	# cek jejang cari sama dengan data jenjang santri, jika ya sama baru itung
		        	$jenjang_santri = $this->cekJenjang($tingkatan_kelas);
		        	if ($jenjang_santri == $jenjang OR $jenjang == 'SMPSMA') { 
	        	 		# cari jumlah santri per kamar
	        	 		$jumlah_santri_per_kamar = $this->JumlahSantriPerKamar($kam->id_kamar, $akhir_bulan, $id_tahun);
	        	 		$santri_per_kamar[$kam->nama][$nama_rayon] = $jumlah_santri_per_kamar;

	        	 		# buat jumlah santri per tingkatan kelas di array
	        	 		$jumlah_santri_per_kelas[$tingkatan_kelas][$x] = $jumlah_santri_per_kamar;

	        	 		# buat ngecek aja data sebenarnya yang ke ambil
	        	 		//$santri_per_kamar_rayon[$x] = $key->nama . ' '.$jumlah_santri_per_kamar;

	        	 		# simpan tingakatan kelas 
	        	 		$tingkatan[$x] = $tingkatan_kelas;

	        	 		# perhitungan jumlah santri per rayon
	        	 		$jumlah_santri_per_rayon += $jumlah_santri_per_kamar; 

	        	 		# nama rayon
	        	 		$d_rayon[$x] = $nama_rayon;

	        	 		$x++;
		        	}
        	 	}

	        	 	# mengisi data kelas
	        	 	$arr_kelas = array_unique($nama_kelas_tmp1);
	        	 	foreach ($arr_kelas as $key => $value) {
	        	 		if ($value != '') {
	        	 			$nm_kelas = $value.'<br>';
	        	 			$kelas = $kelas.$nm_kelas;
	        	 		}
	        	 	}
	        	 	$nama_kelas[$nama_rayon] = $kelas;

	        	 	# jumlah santri per rayon
	        	 	$jumlah_santri[$nama_rayon] = $jumlah_santri_per_rayon;

	        	 	# jumlah kamar per rayon
	        	 	$jumlah_kamar[$nama_rayon] = count($kamar);

        	 } 

        	$rayon_unix = array_unique($d_rayon);
        	$data['rayon'] = $rayon_unix;

        	$data['jumlah_rayon'] = $i;
        	$data['kelas'] = $nama_kelas;
        	$data['santri_per_kamar'] = $santri_per_kamar;

        	// buat ngecek aja
        	//$data['santri_per_kamar_rayon'] = $santri_per_kamar_rayon;

        	$data['jumlah_kamar'] = $jumlah_kamar;
        	$data['jumlah_santri'] = $jumlah_santri;
        	$data['total_kamar'] = array_sum($jumlah_kamar);
        	$data['total_santri'] =array_sum($jumlah_santri);

        	# perhitungan buat jumlah santri per tingkatan kelas
        	
        	$tingkatan_unik = array_unique($tingkatan);
        	foreach ($tingkatan_unik as $key => $value) {
				$jml_tmp = 0;
			    for ($a=0; $a <= $x; $a++) { 
        			$jml_tmp += $jumlah_santri_per_kelas[$value][$a];
        		}	
        		$arr_jumlah_per_tingkatan_kelas[$value] = $jml_tmp;
        	}
        	
        	$data['jumlah_santri_per_tingkatan'] = $arr_jumlah_per_tingkatan_kelas;
        }
		
		$this->load->view('boarding/jumlah_santri',$data);
		
		if ($bulan != NULL AND $tahun != NULL) {
			$this->load->view('boarding/jumlah_santri_per_kelas',$data);
		}


		$this->load->view('template/footer');			
	}

	function cekJenjang($tingkatan_kelas){
		$SMP = array('VII', 'VIII', 'IX');
		$SMA = array('X', 'XI', 'XII');

		if (in_array(trim($tingkatan_kelas), $SMP)) {
			return 'SMP';
		}

		if (in_array(trim($tingkatan_kelas), $SMA)) {
			return 'SMA';
		}
	}

	#input_siswa_sakit
	# Fungsi untuk input siswa yang sakit
	function input_siswa_sakit(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		//------------------ MENGAMBIL DATA KELAS YANG AKTIF SESUAI TAHUN AKADEMIK ---------------//
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# ambil data sekolah boarding
		$data['sekolah'] = $this->getSekolahBoarding();
		# ambil data tingkatan kelas ex: kelas X, XI, XII
		$tingkat = $this->m_models->get_data("id_tingkatan_kelas, id_jenjang, tingkat", "tingkatan_kelas", "ORDER BY id_tingkatan_kelas");
		foreach ($tingkat as $key) {
			$nama_tingkat[$key->id_jenjang][] = $key->tingkat;
			$id_tingkat[$key->id_jenjang][] = $key->id_tingkatan_kelas;
		}
		$data['nama_tingkat'] = $nama_tingkat;
		$data['id_tingkat'] = $id_tingkat;

		# ambil data kelas yang sekolahnya boarding aja
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya', 'kelas.id_tahun' => $id_tahun);
		$data['d_kelas']= $this->m_models->getJoin1where("sekolah.id_sekolah, kelas.id_kelas, kelas.nama_kelas, kelas.id_tingkatan_kelas", "kelas","sekolah", "kelas.id_sekolah=sekolah.id_sekolah", $arraywhere, "kelas.nama_kelas", "ASC");
		#buat array sekolah berdasarkan id sekolah dan tingkat kelas
		$jumlah_kelas = 0;
		foreach ($data['d_kelas'] as $key) {
			$arr_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->nama_kelas;
			$arr_id_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->id_kelas;
			$jumlah_kelas++;
		}

		$data['kelas'] = $arr_kelas;
		$data['id_kelas'] = $arr_id_kelas;
		$data['jumlah_kelas'] = $jumlah_kelas;

		//----------------------------------------------------------------------------------------//
		//------------------------------- MENGAMBIL DATA ASRAMA ----------------------------------//
		# ambil data asrama
		/*
		if ($akses_pembinaaan == 'PutraPutri') {
			$data['asrama'] = $this->m_models->getAll("b_asrama ORDER BY nama ASC");
		}else{
			$data['asrama'] = $this->m_models->get_data("*","b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY nama ASC");
		}
		
		# ambil data kamar		
		$kamar = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
		$jumlah_kamar = 0;
		foreach ($kamar as $key) {
			$jumlah_kamar++;
			$d_kamar[$key->id_asrama][] = $key->nama;
			$d_id_kamar[$key->id_asrama][] = $key->id_kamar;
		}

		$data['kamar'] = $d_kamar;
		$data['id_kamar'] = $d_id_kamar;
		$data['jumlah_kamar'] = $jumlah_kamar;
		*/
		//----------------------------------------------------------------------------------------//
		//
		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('kesehatan/input_siswa_sakit', $data); 

		$this->load->view('template/footer');
	}

	function simpan_siswa_sakit(){
		$user = $this->session->userdata['nrp'];
		$proses = false;
		$simpan = $this->input->post('simpan');		
		$jml_siswa = count($this->input->post('siswa'));

		if ($simpan!= null AND $jml_siswa != 0) {
			$siswa = $this->input->post('siswa');
			$tanggal_sakit = date_db($this->input->post('tanggal_sakit'));
			$penyakit = $this->input->post('penyakit');
			$tahun_akademik = $this->input->post('tahun_akademik');			
			$id_kelas = $this->input->post('id_kelas');	
			$jk = $this->input->post('jk');
			if ($jk == 'Laki-laki') {
				$pembinaan = 'Putra';
			}else{
				$pembinaan = 'Putri';
			}

			for ($i=0;$i <$jml_siswa;$i ++){ 	
				$cek_data = $this->m_models->getRows("siswa_sakit WHERE id_siswa='$siswa[$i]' AND tanggal_sakit='$tanggal_sakit' ");
				$id_siswa = $siswa[$i];
				$penyakit_siswa = $penyakit[$id_siswa];
				if ($cek_data == 0 AND $penyakit != '') { 
					$data = array(
						'id_siswa' => $id_siswa, 
						'id_kelas' => $id_kelas, 
						'id_tahun' => $tahun_akademik,
						'id_penyakit' => $penyakit_siswa,
						'tanggal_sakit' => $tanggal_sakit, 
						'pembinaan' => $pembinaan, 
						'nrp' => $user 
					);

					$proses = $this->m_models->save_data($data, 'siswa_sakit');
				}
			}
		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/input_siswa_sakit');
	}

	function input_sakit(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		//------------------ MENGAMBIL DATA KELAS YANG AKTIF SESUAI TAHUN AKADEMIK ---------------//
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# ambil data sekolah boarding
		$data['sekolah'] = $this->getSekolahBoarding();
		# ambil data tingkatan kelas ex: kelas X, XI, XII
		$tingkat = $this->m_models->get_data("id_tingkatan_kelas, id_jenjang, tingkat", "tingkatan_kelas", "ORDER BY id_tingkatan_kelas");
		foreach ($tingkat as $key) {
			$nama_tingkat[$key->id_jenjang][] = $key->tingkat;
			$id_tingkat[$key->id_jenjang][] = $key->id_tingkatan_kelas;
		}
		$data['nama_tingkat'] = $nama_tingkat;
		$data['id_tingkat'] = $id_tingkat;

		# ambil data kelas yang sekolahnya boarding aja
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya', 'kelas.id_tahun' => $id_tahun);
		$data['d_kelas']= $this->m_models->getJoin1where("sekolah.id_sekolah, kelas.id_kelas, kelas.nama_kelas, kelas.id_tingkatan_kelas", "kelas","sekolah", "kelas.id_sekolah=sekolah.id_sekolah", $arraywhere, "kelas.nama_kelas", "ASC");
		#buat array sekolah berdasarkan id sekolah dan tingkat kelas
		$jumlah_kelas = 0;
		foreach ($data['d_kelas'] as $key) {
			$arr_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->nama_kelas;
			$arr_id_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->id_kelas;
			$jumlah_kelas++;
		}

		$data['kelas'] = $arr_kelas;
		$data['id_kelas'] = $arr_id_kelas;
		$data['jumlah_kelas'] = $jumlah_kelas;

		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('kesehatan/input_sakit', $data); 

		$this->load->view('template/footer');
	}
	#simpan_sakit
	function simpan_sakit(){
		$user = $this->session->userdata['nrp'];
		$proses = false;
		$simpan = $this->input->post('simpan');		

		if ($simpan!= null) {
			$siswa = $this->input->post('pasien');
			$tanggal_sakit = date_db($this->input->post('tanggal_sakit'));
			$penyakit = $this->input->post('penyakit');
			$keluhan = $this->input->post('keluhan');
			$therapy = $this->input->post('therapy');
			$tahun_akademik = $this->input->post('tahun_akademik');			
			$id_kelas = $this->input->post('id_kelas');	
			$id_sekolah = $this->input->post('id_sekolah');
			# jika id sekolah 7 yang arttinya STQ ga usah isi pembinaan
			if ($id_sekolah != '7') {
				$jk = $this->input->post('jk');
			}
			
			if ($jk == 'Laki-laki') {
				$pembinaan = 'Putra';
			}elseif($jk == 'Perempuan'){
				$pembinaan = 'Putri';
			}else{
				$pembinaan = '';
			}
 	
				$cek_data = $this->m_models->getRows("siswa_sakit WHERE id_siswa='$siswa' AND tanggal_sakit='$tanggal_sakit' ");
				$id_siswa = $siswa;
				if ($cek_data == 0 AND $penyakit != '') { 
					$data = array(
						'id_siswa' => $id_siswa, 
						'id_kelas' => $id_kelas, 
						'id_sekolah' => $id_sekolah, 
						'id_tahun' => $tahun_akademik,
						'id_penyakit' => $penyakit,
						'tanggal_sakit' => $tanggal_sakit, 
						'pembinaan' => $pembinaan, 
						'nrp' => $user,
						'keluhan' => $keluhan, 
						'therapy' => $therapy
					);

					$proses = $this->m_models->save_data($data, 'siswa_sakit');
				}
		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/input_sakit');
	}

	# fungsi mengambil data siswa kelas buat JS
	public function getsiswa2(){
		$this->load->view('template/head');
		$sekolah=$this->input->get('kelas'); 
		
		# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$kode_sekolah = $exp[1].'%';
		$id_sekolah = str_replace("0", "", $exp[1]);
		$id_kelas = $exp[2];
		# kirim data 
		$data['id_kelas'] = $id_kelas;
		$data['id_sekolah'] = $id_sekolah;
		$nrp = $this->session->userdata['nrp'];
		$data['petugas'] = $this->m_models->get_data("nama, nrp", "pegawai", "WHERE nrp='$nrp'");

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		# query data dari tabel rombel yang id sekolah dipilih dan id tahun akademik sedang aktif, join ke tabel siswa
		if ($tabel_siswa == 'siswa_pt') {
			$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun);
		}else{
			$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas);
		}
		
		$data['siswa'] = $this->m_models->getJoin1where($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_siswa.".jk,".$tabel_rombel.".*", $tabel_rombel, $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arraywhere, "nama_lengkap", "ASC");

		$data['jk'] = $data['siswa'][0]->jk;

		# ambil data penyakit
		$data['penyakit'] = $this->m_models->getAll("penyakit WHERE status='ON' ORDER BY nama_penyakit ASC");

		$this->load->view('kesehatan/form_sakit',$data);
		
		$this->load->view('template/js');
	}

	# fungsi mengambil data mahasantri buat JS
	public function getSDM(){
		$this->load->view('template/head');
		
		$nrp = $this->session->userdata['nrp'];
		$data['petugas'] = $this->m_models->get_data("nama, nrp", "pegawai", "WHERE nrp='$nrp'");
		
		$data['sdm'] = $this->m_models->get_data("pegawai.nama, pegawai.nrp", "pegawai", "WHERE status_aktf='Aktif' ORDER By nama ASC");

		# ambil data penyakit
		$data['penyakit'] = $this->m_models->getAll("penyakit WHERE status='ON' ORDER BY nama_penyakit ASC");

		$this->load->view('kesehatan/form_sakit_sdm', $data);
		
		$this->load->view('template/js');
	}

	/* --------------------------------- PERIZINAN --------------------------------------- */

	function waktu_perizinan(){
		$this->load->view('template/header');

		# ambil data asrama
		$data[waktu_perizinan] = $this->m_models->get_data("*", "b_waktu_perizinan", "");

		# tampilkan data ke view
		$this->load->view('boarding/waktu_perizinan', $data); 

		$this->load->view('template/footer');
	}

	function edit_waktu_perizinan(){
		$nama_waktu = $this->input->post('nama_waktu', TRUE);
        $jam  = $this->input->post('jam', TRUE);

 		$data = array ('jam'  => $jam );

		# proses simpan
		if ($this->m_models->update_data($nama_waktu, 'nama_waktu', $data,"b_waktu_perizinan") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/waktu_perizinan');
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsantri
	public function getSantriChekOut(){
		$this->load->view('template/head');
		$nrp = $this->session->userdata['nrp'];
	//	$nrp = '989899';
		$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");

		$tanggal_check_out = date_db($this->input->get('tanggal')); 
		$data['tanggal_check_out'] = $tanggal_check_out;

		$rayon = $this->getRayon();
		
		$santri = $this->m_models->get_data("b_kamar_santri.id_kamar, b_kamar_santri.id_siswa, b_kamar.nama as nama_kamar", "b_kamar_santri", "JOIN b_walas ON b_kamar_santri.id_kamar=b_walas.id_kamar JOIN b_kamar ON b_kamar_santri.id_kamar=b_kamar.id_kamar WHERE b_walas.nrp='$nrp' AND b_kamar_santri.id_siswa NOT IN (SELECT id_siswa FROM b_izin WHERE tanggal='$tanggal_check_out') ORDER BY  nama_kamar ASC");

		foreach ($santri as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_siswa'][] = $id_siswa;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa);
			# mencari kelas
			$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $ta[0]->id_tahun, 
							'rombongan_belajar_'.$jenjang.'.id_siswa' => $id_siswa);
			$kelas = $this->m_models->getJoin1where("kelas.nama_kelas, kelas.id_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
			$d_santri['nama_kelas'][] = $kelas[0]->nama_kelas;
			$d_santri['id_kelas'][] = $kelas[0]->id_kelas;

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$d_santri['rayon'][] = $rayon[$key->id_kamar];
			$d_santri['nama_kamar'][] = $key->nama_kamar;
			$d_santri['id_kamar'][] = $key->id_kamar;
		}
		# jumlah santri yang ada di bwah walas login
		$data['jumlah_santri'] = count($santri);
		# kirim data santri
		if (count($santri)!=NULL) {
			$data['santri'] = $d_santri;
		}

		# data seting jam maximal pulang izin
		$data['max_check_in'] = $this->m_models->get_data('jam', 'b_waktu_perizinan', "where nama_waktu='Berakhir'");

		$this->load->view('boarding/santri_check_out', $data);

		$this->load->view('template/js');
	}

	#input_perizinan_pekanan
	function input_perizinan_pekanan(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];

		$rayon = $this->getRayon();

		$arraywhere = array('b_izin.check_in' => '00:00:00', 'b_izin.nrp' => $nrp, 'b_izin.jenis' => 'Pekanan');
		$izin = $this->m_models->getJoin2Awhere("b_izin.*, b_kamar.nama as nama_kamar, kelas.nama_kelas", "b_izin", "b_kamar", "b_izin.id_kamar=b_kamar.id_kamar", "kelas", "b_izin.id_kelas=kelas.id_kelas", $arraywhere, "b_izin.id_siswa", "ASC");

		foreach ($izin as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_izin'][] = $key->id_izin;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa);

			$d_santri['nama_kelas'][] = $key->nama_kelas;

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$d_santri['rayon'][] = $rayon[$key->id_kamar];
			$d_santri['nama_kamar'][] = $key->nama_kamar;
			$d_santri['minta_izin'][] = $key->minta_izin;
			$d_santri['max_check_in'][] = $key->max_check_in;
			$d_santri['check_out'][] = $key->check_out;
			$d_santri['tujuan'][] = $key->tujuan;
			$d_santri['tanggal'][] = $key->tanggal;

		}
		# jumlah santri yang ada di bwah walas login
		$data['jumlah_santri'] = count($izin);
		# kirim data santri
		if (count($izin)!=NULL) {
			$data['santri'] = $d_santri;
		}

		# tampilkan data ke view
		$this->load->view('boarding/input_perizinan_pekanan', $data); 

		$this->load->view('template/footer');		
	}

	function simpan_perizinan_pekanan(){
		$proses = false;
		$simpan = $this->input->post('simpan');	
		$jml_siswa = count($this->input->post('siswa'));

		if ($simpan != null AND $jml_siswa != 0) {
			$siswa = $this->input->post('siswa');
			$tanggal = $this->input->post('tanggal');
			$max_check_in = $this->input->post('max_check_in');
			$id_kamar = $this->input->post('id_kamar');
			$id_kelas = $this->input->post('id_kelas');
			$nrp = $this->session->userdata['nrp'];
			$minta_izin = $this->input->post('minta_izin');		
			$check_out = $this->input->post('check_out');
			$tujuan = $this->input->post('tujuan');
			$keterangan = $this->input->post('keterangan');	
			$pendamping = $this->input->post('pendamping');		

			
			for ($i=0;$i<$jml_siswa;$i++){ 
				$id_siswa = $siswa[$i];
				if ($tujuan[$id_siswa] != '') {
					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_izin'] = '';
					$data[$i]['tanggal'] = $tanggal;
					$data[$i]['id_siswa'] = $id_siswa;
					$data[$i]['id_kamar'] = $id_kamar[$id_siswa];
					$data[$i]['id_kelas'] = $id_kelas[$id_siswa];
					$data[$i]['nrp'] = $nrp;
					$data[$i]['jenis'] = 'Pekanan';
					$data[$i]['minta_izin'] = $minta_izin[$id_siswa];
					$data[$i]['tgl_max_check_in'] = $tanggal;
					$data[$i]['max_check_in'] = $max_check_in;
					$data[$i]['check_out'] = time_db($check_out[$id_siswa]);
					$data[$i]['tgl_check_in'] = $tanggal;
					$data[$i]['check_in'] = '00:00:00';
					$data[$i]['telat'] = 0;
					$data[$i]['tujuan'] = $tujuan[$id_siswa];
					$data[$i]['keterangan'] = $keterangan[$id_siswa];
					$data[$i]['memo'] = '';
					$data[$i]['pendamping'] = $pendamping[$id_siswa];
				}
			}

			# proses simpan ke tabel perpus_anggota
			if (is_array($data) && count($data)>0) {
				$proses = $this->m_models->save_batch($data,"b_izin");
			}

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/input_perizinan_pekanan');		
	}

	#update_perizinan_pekanan dan perizinan insidentil
	function update_perizinan_pekanan(){
		$this->load->helper('absen');
		$proses = false;
		$simpan = $this->input->post('simpan');	
		$jml_siswa = count($this->input->post('id_izin'));

		if ($simpan != null AND $jml_siswa != 0) {
			$id_izin = $this->input->post('id_izin');
			$check_in = $this->input->post('check_in');
			$max_check_in = $this->input->post('max_check_in');
			
			for ($i=0;$i<$jml_siswa;$i++){ 
				$id = $id_izin[$i];
				if ($check_in[$id] != '') {
					$check_in_db = time_db($check_in[$id]);
					$int_check_in = strtotime($check_in_db); 
					$int_max_check_in = strtotime($max_check_in[$id]);
					# cari jumlah telat dalam menit 
					if ($int_check_in > $int_max_check_in) {
						$telat = cek_telat_masuk($max_check_in[$id], $check_in_db);
					}else{
						$telat = 0;
					}
					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_izin'] = $id;
					$data[$i]['check_in'] = $check_in_db;
					$data[$i]['telat'] = $telat;
				}
			}

			# proses simpan ke tabel perpus_anggota
			$proses = $this->m_models->update_batch($data,"b_izin", "id_izin");

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		if ($simpan=='simpan_check_in') {
			redirect('boarding/input_perizinan_insidentil');
		}else{
			redirect('boarding/input_perizinan_pekanan');
		}
				
	}

	#input_perizinan_insidentil
	function input_perizinan_insidentil(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$rayon = $this->getRayon();
		
		$santri = $this->m_models->get_data("b_kamar_santri.id_kamar, b_kamar_santri.id_siswa, b_kamar.nama as nama_kamar", "b_kamar_santri", "JOIN b_walas ON b_kamar_santri.id_kamar=b_walas.id_kamar JOIN b_kamar ON b_kamar_santri.id_kamar=b_kamar.id_kamar WHERE b_walas.nrp='$nrp' ORDER BY  nama_kamar ASC");

		foreach ($santri as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_siswa'][] = $id_siswa;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa);

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
		}
		# jumlah santri yang ada di bwah walas login
		$data['jumlah_santri'] = count($santri);
		# kirim data santri
		if (count($santri)!=NULL) {
			$data['santri'] = $d_santri;
		}
		

		$arraywhere = array('b_izin.check_in' => '00:00:00', 'b_izin.nrp' => $nrp, 'b_izin.jenis' => 'Insidentil');
		$izin = $this->m_models->getJoin2Awhere("b_izin.*, b_kamar.nama as nama_kamar, kelas.nama_kelas", "b_izin", "b_kamar", "b_izin.id_kamar=b_kamar.id_kamar", "kelas", "b_izin.id_kelas=kelas.id_kelas", $arraywhere, "b_izin.id_siswa", "ASC");

		foreach ($izin as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_izin'][] = $key->id_izin;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa);

			$d_santri['nama_kelas'][] = $key->nama_kelas;

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$d_santri['rayon'][] = $rayon[$key->id_kamar];
			$d_santri['nama_kamar'][] = $key->nama_kamar;
			$d_santri['minta_izin'][] = $key->minta_izin;
			$d_santri['tgl_max_check_in'][] = $key->tgl_max_check_in;
			$d_santri['max_check_in'][] = $key->max_check_in;
			$d_santri['check_out'][] = $key->check_out;
			$d_santri['tujuan'][] = $key->tujuan;
			$d_santri['tanggal'][] = $key->tanggal;

		}
		# jumlah santri yang ada di bwah walas login
		$data['jumlah_siswa'] = count($izin);
		# kirim data santri
		if (count($izin)!=NULL) {
			$data['siswa'] = $d_santri;
		}

		# tampilkan data ke view
		$this->load->view('boarding/input_perizinan_insidentil', $data); 

		$this->load->view('template/footer');		
	}

	function simpan_perizinan_insidentil(){
		$proses = false;
		$simpan = $this->input->post('simpan');	

		if ($simpan != null) {
			$siswa = $this->input->post('siswa');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal = date_db($this->input->post('tanggal'));
			$tgl_max_check_in = date_db($this->input->post('tgl_max_check_in'));
			$max_check_in = time_db($this->input->post('max_check_in'));
			$nrp = $this->session->userdata['nrp'];		
			$check_out = $this->input->post('check_out');
			$tujuan = $this->input->post('tujuan');	
			$memo = $this->input->post('memo');	

			$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
			$id_tahun = $ta[0]->id_tahun;
			
			for ($i=0;$i<$jml_siswa;$i++){
				if ($tujuan[$i] != '') {
					$jenjang=db_siswa($siswa[$i]);
					# mencari kelas
					
					$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $id_tahun, 
									'rombongan_belajar_'.$jenjang.'.id_siswa' => $siswa[$i]);
					$kelas = $this->m_models->getJoin1where("kelas.id_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");

					# mencari id kamar
					$kamar = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$siswa[$i]' AND id_tahun='$id_tahun' ");

					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_izin'] = '';
					$data[$i]['tanggal'] = $tanggal;
					$data[$i]['id_siswa'] = $siswa[$i];
					$data[$i]['id_kamar'] = $kamar[0]->id_kamar;
					$data[$i]['id_kelas'] = $kelas[0]->id_kelas;
					$data[$i]['nrp'] = $nrp;
					$data[$i]['jenis'] = 'Insidentil';
					$data[$i]['minta_izin'] = '1';
					$data[$i]['tgl_max_check_in'] = $tgl_max_check_in;
					$data[$i]['max_check_in'] = $max_check_in;
					$data[$i]['check_out'] = time_db($check_out);
					$data[$i]['tgl_check_in'] = '0000-00-00';
					$data[$i]['check_in'] = '00:00:00';
					$data[$i]['telat'] = 0;
					$data[$i]['tujuan'] = $tujuan;
					$data[$i]['keterangan'] = '';
					$data[$i]['memo'] = $memo;
					$data[$i]['pendamping'] = '';
				}
			}

			# proses simpan ke tabel perpus_anggota
			$proses = $this->m_models->save_batch($data,"b_izin");

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/input_perizinan_insidentil');		
	}

	function chek_in_izin_insidentil(){
		$this->load->helper('absen');

		$id_izin = $this->input->post('id_izin', TRUE);
		$tgl_check_in = $this->input->post('tgl_check_in', TRUE);
        $check_in  = time_db($this->input->post('check_in', TRUE));
        $tgl_max_check_in = $this->input->post('tgl_max_check_in', TRUE);
        $max_check_in = $this->input->post('max_check_in', TRUE);
        # konversi ke tanggal unik
        $unix_tgl_check_in = strtotime($tgl_check_in);
        $unix_check_in = strtotime($check_in);
        $unix_tgl_max_check_in = strtotime($tgl_max_check_in);
        $unix_max_check_in = strtotime($max_check_in);
        # cek kondisi dan hitung telat
        if ($unix_tgl_check_in > $unix_tgl_max_check_in) {
        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
        }elseif($unix_tgl_check_in == $unix_tgl_max_check_in AND $unix_check_in > $unix_max_check_in){
        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
        }else{
        	$telat = 0;
        }
        
        $keterangan  = $this->input->post('keterangan', TRUE);

 		$data = array (
		    'id_izin' => $id_izin,
		    'tgl_max_check_in'  => $tgl_max_check_in,
		    'max_check_in'  => $max_check_in,
		    'tgl_check_in'  => $tgl_check_in,
		    'check_in'  => $check_in,
		    'telat' => $telat,
		    'keterangan'  => $keterangan
		);

		# proses simpan
		if ($this->m_models->update_data($id_izin, 'id_izin', $data, "b_izin") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/input_perizinan_insidentil');				
	}

	#perizinan
	function perizinan(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
	//	$level_user = 78;
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);
	//	$akses_pembinaaan = 'Putri';

		# ambil data dari post pencarian
		$rentang_tanggal = $this->input->post('rentang_tanggal', TRUE); 
		$jenis_perizinan = $this->input->post('perizinan', TRUE);
		$walas = $this->input->post('walas', TRUE);

		# kirim data untuk pencarian
		$data['perizinan_pilih'] = $jenis_perizinan;
		$data['walaspilih'] = $walas;
		# data walas sesaui akses pembinaan putra ato putri untuk pencarian
		$arrWhere = array('b_walas.pembinaan' => $akses_pembinaaan);
		$data['walas'] = $this->m_models->getJoin1whereGroup("b_walas.*, pegawai.nama", "b_walas", "pegawai", "b_walas.nrp=pegawai.nrp", $arrWhere, "b_walas.nrp", "pegawai.nama", "ASC");

		if ($rentang_tanggal != null AND $jenis_perizinan != null) {
			$exp = explode("-",$rentang_tanggal);
			$tanggal_dari = date_db(trim($exp[0]));
			$tanggal_sampai = date_db(trim($exp[1]));
			# kirim data tgl cari
			$data[tgl_dari] = $tanggal_dari;
			$data[tgl_sampai] = $tanggal_sampai;

			$rayon = $this->getRayon();

			# ambil nrp walas login atau dari pencarian
			if ($level_user=='45+127' OR $level_user=='46+127') {
				$nrp = $this->session->userdata['nrp'];
			}else{
				$nrp = $walas;
			}
			# kirim data nrp walas buat print
			$data[nrp] = $nrp;

			if ($jenis_perizinan == 'semuaizin') {
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai,
									'b_izin.nrp' => $nrp);
			}else{
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai, 
									'b_izin.jenis' => $jenis_perizinan, 'b_izin.nrp' => $nrp);
			}
			
			$santri = $this->m_models->getJoin2Awhere("b_izin.*, b_kamar.nama as nama_kamar, kelas.nama_kelas", "b_izin", "b_kamar", "b_izin.id_kamar=b_kamar.id_kamar", "kelas", "b_izin.id_kelas=kelas.id_kelas", $arraywhere, "b_izin.id_siswa", "ASC");

			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['id_izin'][] = $key->id_izin;
				$d_santri['tanggal'][] = $key->tanggal;

				# CEK JEJANG
				$jenjang=db_siswa($id_siswa);
				$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['nama_kamar'][] = $key->nama_kamar;
				$d_santri['nama_kelas'][] = $key->nama_kelas;
				$d_santri['minta_izin'][] = $key->minta_izin;
				$d_santri['tgl_max_check_in'][] = $key->tgl_max_check_in;
				$d_santri['max_check_in'][] = $key->max_check_in;
				$d_santri['check_out'][] = $key->check_out;
				$d_santri['tgl_check_in'][] = $key->tgl_check_in;
				$d_santri['check_in'][] = $key->check_in;
				$d_santri['tujuan'][] = $key->tujuan;
				$d_santri['memo'][] = $key->memo;
				$d_santri['keterangan'][] = $key->keterangan;
				$d_santri['jenis'][] = $key->jenis;
			}
			$data['jumlah_santri'] = count($santri);
			
			$data['santri'] = $d_santri;	
		}
	
		# tampilkan data ke view
		if ($level_user=='45+127' OR $level_user=='46+127') {
			$this->load->view('boarding/perizinan', $data);
		}else{
			$this->load->view('boarding/perizinan_santri', $data);
		}
	
		$this->load->view('template/footer');			
	}

	#perizinan_print
	function perizinan_print($tgl_dari, $tgl_sampai, $nrp_walas, $jenis){
		$this->load->helper('absen');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
	//	$level_user = 78;
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);
	//	$akses_pembinaaan = 'Putri';

		# data walas sesaui akses pembinaan putra ato putri untuk pencarian
		$arrWhere = array('b_walas.pembinaan' => $akses_pembinaaan);
		$data['walas'] = $this->m_models->getJoin1whereGroup("b_walas.*, pegawai.nama", "b_walas", "pegawai", "b_walas.nrp=pegawai.nrp", $arrWhere, "b_walas.nrp", "pegawai.nama", "ASC");

			$jenis_perizinan = $jenis;
			$tanggal_dari = $tgl_dari;
			$tanggal_sampai = $tgl_sampai;

			$rayon = $this->getRayon();

			$nrp = $nrp_walas;

			if ($jenis_perizinan == 'semuaizin') {
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai,
									'b_izin.nrp' => $nrp);
			}else{
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai, 
									'b_izin.jenis' => $jenis_perizinan, 'b_izin.nrp' => $nrp);
			}
			
			$santri = $this->m_models->getJoin2Awhere("b_izin.*, b_kamar.nama as nama_kamar, kelas.nama_kelas", "b_izin", "b_kamar", "b_izin.id_kamar=b_kamar.id_kamar", "kelas", "b_izin.id_kelas=kelas.id_kelas", $arraywhere, "b_izin.id_kamar", "ASC");

			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['id_izin'][] = $key->id_izin;
				$d_santri['tanggal'][] = $key->tanggal;

				# CEK JEJANG
				$jenjang=db_siswa($id_siswa);
				$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$data_rayon[] = $rayon[$key->id_kamar];
				$d_santri['nama_kamar'][] = $key->nama_kamar;
				$d_santri['nama_kelas'][] = $key->nama_kelas;
			//	$d_santri['minta_izin'][] = $key->minta_izin;
				$d_santri['check_out'][] = $key->check_out;
				$d_santri['tgl_max_check_in'][] = $key->tgl_max_check_in;
				$d_santri['max_check_in'][] = $key->max_check_in;
				$tgl_max_check_in = $key->tgl_max_check_in;
				$max_check_in = $key->max_check_in;
			//	$d_santri['check_out'][] = $key->check_out;
				$tgl_check_in = $key->tgl_check_in;
				$check_in = $key->check_in;
				$d_santri['tujuan'][] = $key->tujuan;
				$data_tujuan[] = $key->tujuan;
				$d_santri['memo'][] = $key->memo;
				$d_santri['keterangan'][] = $key->keterangan;
				$d_santri['jenis'][] = $key->jenis;
				$d_santri['pendamping'][] = $key->pendamping;

				# hitung ketelatan
		        $unix_tgl_check_in = strtotime($tgl_check_in);
		        $unix_check_in = strtotime($check_in);
		        $unix_tgl_max_check_in = strtotime($tgl_max_check_in);
		        $unix_max_check_in = strtotime($max_check_in);
		        # cek kondisi dan hitung telat
		        if ($unix_tgl_check_in > $unix_tgl_max_check_in) {
		        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
		        }elseif($unix_tgl_check_in == $unix_tgl_max_check_in AND $unix_check_in > $unix_max_check_in){
		        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
		        }else{
		        	$telat = 0;
		        }

		        # simpaan data OT Telat
		        
		        if ($telat <= 30) {
		        	$data_ot[] = 1;
		        	$d_santri['ot'][] = 'Ya';
		        }elseif($telat > 30 AND $telat <= 120){
		        	$data_telat1[] = 1;
		        	$d_santri['terlambat'][] = $telat;
		        }else{
		        	$data_telat2[] = 1;
		        	$d_santri['terlambat'][] = $telat;
		        }
		        
			}
			$data['jumlah_santri'] = count($santri);
			
			$data['santri'] = $d_santri;	

		# cari tahun akademik
		$data_ta = $this->m_models->get_data("periode", "tahun_akademik", "WHERE tanggal_mulai <= '$tanggal_dari' AND tanggal_selesai >= '$tanggal_dari'");
		$data[tahun_akademik] = $data_ta[0]->periode;
		# tanggal rekap
		$data[tanggal_rekap] = $tanggal_dari;
		# mencari nama bulan
		$data[bulan] = bulan(ltrim(substr($tanggal_dari,5,2), '0'));
		# mencari pekan ke berapa
	    $data[pekan] = weekNumberOfMonth($tanggal_dari);
	    # mencari nama walas
	    $data[walas] = pegawai($nrp);
	   
	    if ($akses_pembinaaan == 'Putra') {
	    	$data[ust] = 'Ust';
	    	$data[pembinaan] = 'IKHWAN';
	    }else{
	    	$data[ust] = 'Ustdh';
	    	$data[pembinaan] = 'AKHWAT';
	    }
	    # mencari rayon
	    $rayon_unix = array_unique($data_rayon);
	    $jumlah_rayon = count($rayon_unix);
	    $x = 1;
	    foreach ($rayon_unix as $key => $value) {
	    	if($x == 1){
	    		$nama_rayon = $value;
	    	}else{
	    		$nama_rayon = $nama_rayon .' & '. $value;
	    	}
	    	$x++;
	    }
	    $data[rayon] = $nama_rayon;

	    # menghitung rekap perizinan tujuan
	    $tujuan = array_count_values($data_tujuan);
	    $tujuan[1] = $tujuan[Fajar] + $tujuan[Surya] + $tujuan[Krucuk] + $tujuan[Cilimus];
		$tujuan[2] = $tujuan[Kuningan];
		$tujuan[3] = $tujuan[Cirebon];
		$tujuan[4] = $tujuan[Pulang] + $tujuan[Lainnya];

		$data[tujuan] = $tujuan;
		$data[total_tujuan] = count($data_tujuan);

		# kirim data kehadirran
		$data[ot] = count($data_ot);
		$data[telat1] = count($data_telat1);
		$data[telat2] = count($data_telat2);

	    $this->load->library('pdf');

	//    $customPaper = array(0,0,269.291339,368.503937);
		$this->pdf->setPaper('A4', 'potrait');
	   	$this->pdf->load_view('boarding/perizinan_print', $data);
	   	$this->pdf->render();

	   	$this->pdf->stream("laporan_perizinan.pdf", array('Attachment'=>0));		
	}

	#edit_izin
	function edit_izin(){
		$this->load->helper('absen');

		$id_izin = $this->input->post('id_izin', TRUE);
		$tanggal = $this->input->post('tanggal', TRUE);
		$minta_izin = $this->input->post('minta_izin', TRUE);
        $tujuan  = $this->input->post('tujuan', TRUE);
        $check_out  = $this->input->post('check_out', TRUE);
        $tgl_check_in  = $this->input->post('tgl_check_in', TRUE);
        $check_in  = $this->input->post('check_in', TRUE);
        $tgl_max_check_in = $this->input->post('tgl_max_check_in', TRUE);
        $max_check_in = $this->input->post('max_check_in', TRUE);
        $telat = cek_telat_masuk($max_check_in, $check_in);
        # konversi ke tanggal unik
        $unix_tgl_check_in = strtotime($tgl_check_in);
        $unix_check_in = strtotime($check_in);
        $unix_tgl_max_check_in = strtotime($tgl_max_check_in);
        $unix_max_check_in = strtotime($max_check_in);
        # cek kondisi dan hitung telat
        if ($unix_tgl_check_in > $unix_tgl_max_check_in) {
        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
        }elseif($unix_tgl_check_in == $unix_tgl_max_check_in AND $unix_check_in > $unix_max_check_in){
        	$telat = get_selisih_menit($tgl_max_check_in, $max_check_in, $tgl_check_in, $check_in);
        }else{
        	$telat = 0;
        }
        $memo  = $this->input->post('memo', TRUE);
        $keterangan  = $this->input->post('keterangan', TRUE);

 		$data = array (
		    'id_izin' => $id_izin,
		    'tanggal' => $tanggal,
		    'minta_izin'  => $minta_izin,
		    'tujuan'  => $tujuan,
		    'check_out'  => $check_out,
		    'tgl_max_check_in'  => $tgl_max_check_in,
		    'max_check_in'  => $max_check_in,
		    'tgl_check_in'  => $tgl_check_in,
		    'check_in'  => $check_in,
		    'telat' => $telat,
		    'memo'  => $memo,
		    'keterangan'  => $keterangan
		);

		# proses simpan
		if ($this->m_models->update_data($id_izin, 'id_izin', $data, "b_izin") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/perizinan');		
	}

	#hapus_izin
	function hapus_izin(){
		$id_izin = $this->input->post('id_izin', TRUE);

		# proses hapus
		if ($this->m_models->delete_data($id_izin, 'id_izin', 'b_izin') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/perizinan');		
	}

	#resume_perizinan
	function resume_perizinan(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		//$level_user = 78;
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);
		//$akses_pembinaaan = 'Putri';

		# ambil data dari post pencarian
		$rentang_tanggal = $this->input->post('rentang_tanggal', TRUE); 
		$jenis_perizinan = $this->input->post('perizinan', TRUE);
		$walas = $this->input->post('walas', TRUE);

		# kirim data untuk pencarian
		$data['perizinan_pilih'] = $jenis_perizinan;
		$data['walaspilih'] = $walas;
		# data walas sesaui akses pembinaan putra ato putri untuk pencarian
		$arrWhere = array('b_walas.pembinaan' => $akses_pembinaaan);
		$data['walas'] = $this->m_models->getJoin1whereGroup("b_walas.*, pegawai.nama", "b_walas", "pegawai", "b_walas.nrp=pegawai.nrp", $arrWhere, "b_walas.nrp", "pegawai.nama", "ASC");

		if ($rentang_tanggal != null AND $jenis_perizinan != null) {
			$exp = explode("-",$rentang_tanggal);
			$tanggal_dari = date_db(trim($exp[0]));
			$tanggal_sampai = date_db(trim($exp[1]));

			$rayon = $this->getRayon();

			# ambil nrp walas login atau dari pencarian
			if ($level_user=='45+127' OR $level_user=='46+127') {
				$nrp = $this->session->userdata['nrp'];
			}else{
				$nrp = $walas;
			}

			if ($jenis_perizinan == 'semuaizin') {
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai,
									'b_izin.nrp' => $nrp);
			}else{
				$arraywhere = array('b_izin.tanggal >=' => $tanggal_dari, 'b_izin.tanggal <=' => $tanggal_sampai, 
									'b_izin.jenis' => $jenis_perizinan, 'b_izin.nrp' => $nrp);
			}
			
			$santri = $this->m_models->getJoin2AwhereGroup(
				"b_izin.*, COUNT(b_izin.id_siswa) AS jumlah_izin, 
				SUM(IF(b_izin.minta_izin=1,1,0)) AS izin, 
				SUM(IF(b_izin.minta_izin=0,1,0)) AS tidak_izin, 
				SUM(IF(b_izin.telat!=0,1,0)) AS jumlah_terlambat, 
				SUM(b_izin.telat) as waktu_terlambat, 
				b_kamar.nama as nama_kamar, kelas.nama_kelas", 
				"b_izin", "b_kamar", "b_izin.id_kamar=b_kamar.id_kamar", "kelas", "b_izin.id_kelas=kelas.id_kelas", $arraywhere, "b_izin.id_siswa", "b_izin.id_siswa", "ASC");

			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$nis = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nis");
				$d_santri['nis'][] = $nis;
				$d_santri['nama'][] = $nama;
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['nama_kamar'][] = $key->nama_kamar;
				$d_santri['nama_kelas'][] = $key->nama_kelas;
				$d_santri['jumlah_izin'][] = $key->jumlah_izin;
				$d_santri['izin'][] = $key->izin;
				$d_santri['tidak_izin'][] = $key->tidak_izin;
				$d_santri['jumlah_terlambat'][] = $key->jumlah_terlambat;
				$d_santri['waktu_terlambat'][] = $key->waktu_terlambat;
			}

			$data['jumlah_santri'] = count($santri);
			
			$data['santri'] = $d_santri;	
		}
	
		# tampilkan data ke view
		if ($level_user=='45+127' OR $level_user=='46+127') {
			$this->load->view('boarding/resume_perizinan', $data);
		}else{
			$this->load->view('boarding/resume_perizinan_santri', $data);
		}
	
		$this->load->view('template/footer');				
	}

	#unit
	function unit(){
		$this->load->view('template/header');

		# ambil data unit
		$data['unit'] = $this->m_models->getAll("b_unit WHERE status='1' ORDER BY id_unit ASC ");

		# tampilkan data ke view
		$this->load->view('boarding/unit', $data); 

		$this->load->view('template/footer');
	}

	#tambah_unit
	function tambah_unit(){
		$nama = $this->input->post('nama', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'status' => 1
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_unit") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/unit');
	}

	#edit_unit
	function edit_unit(){
		$id_unit = $this->input->post('id_unit', TRUE);
		$nama = $this->input->post('nama', TRUE);

 		$data = array (
		    'nama' => $nama,
		);

		# proses simpan
		if ($this->m_models->update_data($id_unit, 'id_unit', $data, "b_unit") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/unit');
	}

	#hapus_unit
	function hapus_unit(){
		$id_unit = $this->input->post('id_unit', TRUE);

 		$data = array (
		    'status' => 0,
		);

		# proses simpan
		if ($this->m_models->update_data($id_unit, 'id_unit', $data, "b_unit") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/unit');
	}

	#data_reward_point
	function data_reward_point(){
		$this->load->view('template/header');

		# ambil data unit
		$arraywhere = array('b_poin.jenis' => 'reward' );
		$data['poin'] = $this->m_models->getJoin1where("b_poin.*, b_unit.nama as nama_unit", "b_poin", "b_unit", "b_poin.id_unit=b_unit.id_unit", $arraywhere, "b_poin.id_poin", "ASC");
		# tampilkan data ke view
		$this->load->view('boarding/data_reward_point', $data); 

		$this->load->view('template/footer');
	}

	#edit_reward_pointt
	function edit_reward_point(){
		$id_poin = $this->input->post('id_poin', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$poin = $this->input->post('poin', TRUE);
		$penghargaan = $this->input->post('penghargaan', TRUE);
		$masa_berlaku = $this->input->post('masa_berlaku', TRUE);
		$status = $this->input->post('status', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'poin' => $poin,
		    'penghargaan' => $penghargaan,
		    'masa_berlaku' => $masa_berlaku,
		    'status' => $status
		);

		# proses simpan
		if ($this->m_models->update_data($id_poin, 'id_poin', $data, "b_poin") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/data_reward_point');
	}

	#add_reward_point
	function add_reward_point(){
		$this->load->view('template/header');

		$proses = false;
		$simpan = $this->input->post('simpan');

		if ($simpan != null) {
			$unit = $this->input->post('unit');
			$nama = $this->input->post('nama_input');
			$jml_data = count($this->input->post('nama_input'));
			$poin = $this->input->post('poin_input');
			$penghargaan = $this->input->post('penghargaan');
			$masa_berlaku = $this->input->post('masa_berlaku');

			# cari id terakhir terakhir
			$id_akhir = $this->m_models->get_data("MAX(id_poin) AS id", "b_poin", "WHERE jenis='reward' ");
			$id_akhirnya = $id_akhir[0]->id;

			if ($id_akhirnya=='') {
				$no_urut = 0;
			}else{
				$no_urut = (int) substr($id_akhirnya,1,4);
			}

			for ($i=0;$i <$jml_data;$i++){  
				if ($nama[$i] != '' AND $poin[$i] != '') { 
					# buat id baru terurut
					$no_urut++;
					$id_baru = 'R'.sprintf("%04s", $no_urut); 
					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_poin'] = $id_baru;
					$data[$i]['nama'] = $nama[$i];
					$data[$i]['poin'] = $poin[$i];
					$data[$i]['jenis'] = 'reward';
					$data[$i]['id_unit'] = $unit;
					$data[$i]['penghargaan'] = $penghargaan[$i];
					$data[$i]['masa_berlaku'] = $masa_berlaku[$i];
					$data[$i]['status'] = 'On';
				}
			}

			# proses simpan ke tabel b_poin
			if (count($data) != 0) {
				$proses = $this->m_models->save_batch($data, "b_poin");
			}
			
			# proses simpan
			if ($proses == TRUE) {
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
			}

			redirect('boarding/data_reward_point');
		}

		# ambil data unit untuk ditampilkan di form
		$data[unit] = $this->m_models->getAll("b_unit WHERE status='1' ORDER BY nama ASC");

		$this->load->view('boarding/add_reward_point', $data); 

		$this->load->view('template/footer');
	}

	#data_reward_point
	function data_punish_point(){
		$this->load->view('template/header');

		# ambil data unit
		#before
		$data['poin'] = $this->m_models->get_data("p.*, u.nama as nama_unit, s.keterangan", "b_poin p", "JOIN b_unit u ON p.id_unit=u.id_unit JOIN b_sanksi s ON s.id_sanksi=p.sanksi WHERE p.jenis='punish' ORDER BY id_poin ASC ");

		#after
		//$data['poin'] = $this->m_models->get_data("p.*, s.keterangan", "b_poin p", "JOIN b_sanksi s ON s.id_sanksi=p.sanksi WHERE p.jenis='punish' ORDER BY id_poin ASC ");

		$data['sanksi'] = $this->m_models->get_data("*", "b_sanksi", "ORDER BY id_sanksi ASC");
		# tampilkan data ke view
		$this->load->view('boarding/data_punish_point', $data); 

		$this->load->view('template/footer');
	}

	#edit_punish_point
	function edit_punish_point(){
		$id_poin = $this->input->post('id_poin', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$klasifikasi = $this->input->post('klasifikasi', TRUE);
		$poin = $this->input->post('poin', TRUE);
		$ket_poin = $this->input->post('ket_poin', TRUE);
		//$sanksi = $this->input->post('sanksi', TRUE);
		$sanksi = 0;
		$status = $this->input->post('status', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'klasifikasi' => $klasifikasi,
		    'poin' => $poin,
		    'sanksi' => $sanksi,
		    'ket_poin' => $ket_poin,
		    'status' => $status
		);

		# proses simpan
		if ($this->m_models->update_data($id_poin, 'id_poin', $data, "b_poin") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/data_punish_point');
	}

	#add_reward_point
	function add_punish_point(){
		$this->load->view('template/header');

		$proses = false;
		$simpan = $this->input->post('simpan');

		if ($simpan != null) {
			$unit = $this->input->post('unit');
			$nama = $this->input->post('nama_input');
			$jml_data = count($this->input->post('nama_input'));
			$poin = $this->input->post('poin_input');
			$klasifikasi = $this->input->post('sanksi');
			$sanksi = $this->input->post('keterangan');

			# cari id terakhir terakhir
			$id_akhir = $this->m_models->get_data("MAX(id_poin) AS id", "b_poin", "WHERE jenis='punish' ");
			$id_akhirnya = $id_akhir[0]->id;

			if ($id_akhirnya=='') {
				$no_urut = 0;
			}else{
				$no_urut = (int) substr($id_akhirnya,1,4);
			}

			for ($i=0;$i <$jml_data;$i++){  
				if ($nama[$i] != '' AND $poin[$i] != '') { 
					# buat id baru terurut
					$no_urut++;
					$id_baru = 'P'.sprintf("%04s", $no_urut); 
					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_poin'] = $id_baru;
					$data[$i]['nama'] = $nama[$i];
					$data[$i]['poin'] = $poin[$i];
					$data[$i]['jenis'] = 'punish';
					$data[$i]['klasifikasi'] = $klasifikasi[$i];
					$data[$i]['id_unit'] = $unit;
					$data[$i]['sanksi'] = $sanksi[$i];
					$data[$i]['status'] = 'On';
				}
			}

			# proses simpan ke tabel b_poin
			if (count($data) != 0) {
				$proses = $this->m_models->save_batch($data, "b_poin");
			}
			
			# proses simpan
			if ($proses == TRUE) {
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
			}

			redirect('boarding/data_punish_point');
		}

		# ambil data unit untuk ditampilkan di form
		$data['unit'] = $this->m_models->getAll("b_unit WHERE status='1' ORDER BY nama ASC");

		$data['sanksi'] = $this->m_models->get_data("*", "b_sanksi", "ORDER BY id_sanksi ASC");
		$sanksi_json = array();
		foreach ($data['sanksi'] as $key) {
			$sanksi_json[$key->id_sanksi] = $key->keterangan;
		}

		$data['sanksi_json'] = $sanksi_json;

		$this->load->view('boarding/add_punish_point', $data); 

		$this->load->view('template/footer');
	}

	#point_punish
	function point_punish(){
		$this->load->view('template/header');

		/* ------ DATA UNTUK FORM TAMBAH DATA ---- */
		# ambil walas yang login aktif
		$nrp = $this->session->userdata['nrp'];
		# ambil data tahun akademik yang sedang aktif
		$id_tahun = 0;
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");
		if (isset($data['ta'][0]->id_tahun)) {
			$id_tahun = $data['ta'][0]->id_tahun;
		}
		
		$santri_walas = $this->m_models->get_data("s.nama_lengkap, r.id_siswa, k.nama_kelas", "rombongan_belajar_sma r", "JOIN siswa_sma s ON r.id_siswa=s.id_siswa JOIN kelas k ON r.id_kelas=k.id_kelas WHERE r.id_tahun='$id_tahun' AND status='on' ORDER BY r.id_kelas ASC, s.nama_lengkap ASC");
		foreach ($santri_walas as $key) {
			$d_santri_walas['id_siswa'][] = $key->id_siswa;
			$d_santri_walas['nama'][] =$key->nama_lengkap;
			$d_santri_walas['kelas'][] =$key->nama_kelas;
		}

		# kirim data santri untuk pencarian santri input point
		$data['jumlah_santri_walas'] = count($santri_walas);
		$data['santri_walas'] = $d_santri_walas;

		# mencari data poin punish
		$data['unit'] = $this->m_models->get_data("u.*", "b_poin p", "JOIN b_unit u ON u.id_unit=p.id_unit WHERE p.jenis='punish' GROUP BY p.id_unit ORDER BY u.id_unit ASC ");		

		/* ------ END DATA UNTUK FORM TAMBAH DATA ---- */

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $semester  = $this->input->post('semester', TRUE);
        $kelas  = $this->input->post('kelas', TRUE);	

        if ($ta != null AND $kelas != null) {
	        $data[tapilih] = $ta;
	        $data[kelaspilih] = $kelas;
	        $data[semester] = $semester;

	       	# mengambil data rayon
			$rayon = $this->getRayon();

			if ($kelas == 'all' AND $semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish');
			}elseif ($kelas == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish', 'b_poin_santri.semester' => $semester);
			}elseif ($semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin.jenis' => 'punish');
			} else {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin.jenis' => 'punish', 'b_poin_santri.semester' => $semester);

			}
			
			$poin_santri = $this->m_models->getJoin4whereGroup("b_poin_santri.id_siswa, b_poin_santri.id_kamar, b_kamar.nama as nama_kamar, kelas.nama_kelas, SUM(b_poin_santri.poin) AS jumlah_poin", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_siswa", "b_poin_santri.id_siswa", "ASC");
			
			foreach ($poin_santri as $key) { 
				$id_siswa = $key->id_siswa;
				$d_santri['id_siswa'][] = $id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$d_santri['nis'][] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['kamar'][] = $key->nama_kamar;
				$d_santri['kelas'][] = $key->nama_kelas;
				$d_santri['poin'][] = $key->jumlah_poin; 
			}
			# jumlah santri yang ada di bwah walas login
			$data['jumlah_santri'] = count($poin_santri);
			# kirim data santri
			if (count($poin_santri)!=NULL) {
				$data['santri'] = $d_santri;
			}
        }
		
		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/point_punish', $data); 

		$this->load->view('template/footer');
	}

	function getDetailPointPunish(){
		$poin = $this->input->get('poin'); 

		$exp = explode("-", $poin);
		$id_poin = $exp[0];

		$data['poin'] = $this->m_models->get_data("p.nama, p.klasifikasi, p.poin, s.keterangan, s.ket_poin", "b_poin p", "JOIN b_sanksi s ON p.ket_poin=s.ket_poin WHERE p.id_poin='$id_poin' ");
		foreach ($data['poin'] as $po){

			//echo $po->ket_poin."abc";
			$data['sanksi'] = $this->m_models->getAll("b_sanksi where ket_poin='$po->ket_poin'");
		}

		$this->load->view('boarding/detail_point', $data);
	}

	function add_point_punish(){
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		$file_bukti = '';
		$file_bukti2 = '';
		$file_bukti3 = '';

		/* -- upload berkas -- */
		$this->upload->initialize(array(
			'file_name' => 'file_'.time(),
	        'upload_path' => './assets/file_bukti', // nama folder gambar
	        'allowed_types' => 'jpg|png|jpeg|bmp|JPG|PNG|JPEG|BMP', // format gambar
	        'quality' => '40%',
            'width' => 400,
            'height' => 200
	        )); 

		if($this->upload->do_upload('file_bukti')){
        	$data_upload = $this->upload->data();
        	# ambil nama buat di simpan di tabel database
        	$file_bukti = $data_upload['file_name'];       		
		}else{
			$error = $this->upload->display_errors();
			print_r($error);
		}


		//File 2

			$this->upload->initialize(array(
			'file_name' => 'file_b'.time(),
	        'upload_path' => './assets/file_bukti', // nama folder gambar
	        'allowed_types' => 'jpg|png|jpeg|bmp|JPG|PNG|JPEG|BMP', // format gambar
	        'quality' => '40%',
            'width' => 400,
            'height' => 200
	        )); 

		if($this->upload->do_upload('file_bukti2')){
        	$data_upload = $this->upload->data();
        	# ambil nama buat di simpan di tabel database
        	$file_bukti2 = $data_upload['file_name'];       		
		}else{
			$error = $this->upload->display_errors();
			print_r($error);
		}



		//file 3

		$this->upload->initialize(array(
			'file_name' => 'file_c'.time(),
	        'upload_path' => './assets/file_bukti', // nama folder gambar
	        'allowed_types' => 'jpg|png|jpeg|bmp|JPG|PNG|JPEG|BMP', // format gambar
	        'quality' => '40%',
            'width' => 400,
            'height' => 200
	        )); 

		if($this->upload->do_upload('file_bukti3')){
        	$data_upload = $this->upload->data();
        	# ambil nama buat di simpan di tabel database
        	$file_bukti3 = $data_upload['file_name'];       		
		}else{
			$error = $this->upload->display_errors();
			print_r($error);
		}





		/* -- end upload berkas --*/

		# get data dari form
		$tanggal = to_Ymd($this->input->post('tanggal', TRUE));
        $tahun_akademik  = $this->input->post('tahun_akademik', TRUE);
        $id_siswa  = $this->input->post('id_siswa', TRUE);
        $kronologi  = clearDoubleSpace($this->input->post('kronologi', TRUE));
        $poin  = $this->input->post('poin', TRUE);
        $nrp = $this->session->userdata['nrp'];

        # mencari poin dan id_poin
        $exp = explode("-", $poin);
        $id_poin = $exp[0];
        $poin = $exp[1];
        $klasifikasi = $exp[2];
        //$sanksi = $exp[3];
        $sanksi = $this->input->post('sanksi', TRUE);

        #mencari semester berpasa
		$semester = 0;
		$d_semester = $this->m_models->get_data("nama_satuan", "satuan_waktu_pendidikan", "WHERE id_tahun='$tahun_akademik' AND tanggal_mulai<='$tanggal' AND tanggal_selesai>='$tanggal' ");
		if (isset($d_semester[0]->nama_satuan)) {
			if ($d_semester[0]->nama_satuan == 'Semester I') {
				$semester = 1;
			}else{
				$semester = 2;
			}
		}

        for ( $i=0; $i<count($id_siswa); $i++ ){

	        #cari id_kamar
	        $kamar = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$id_siswa[$i]' AND id_tahun='$tahun_akademik' AND status='in' ");
	        $id_kamar = $kamar[0]->id_kamar;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa[$i]);
			# mencari kelas
			$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $tahun_akademik, 
								'rombongan_belajar_'.$jenjang.'.id_siswa' => $id_siswa[$i]);
			$kelas = $this->m_models->getJoin1where("kelas.id_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
			$id_kelas = $kelas[0]->id_kelas;

			$data[$i]['id_poin_santri'] = '';
		    $data[$i]['tanggal'] = $tanggal;
		    $data[$i]['id_siswa'] = $id_siswa[$i];
		    $data[$i]['id_poin'] = $id_poin;
		    $data[$i]['poin'] = $poin;
		    $data[$i]['klasifikasi'] = $klasifikasi;
		    $data[$i]['sanksi'] = $sanksi;
		    $data[$i]['kronologi'] = $kronologi;
		    $data[$i]['komentar'] = '';
		    $data[$i]['id_tahun'] = $tahun_akademik;
		    $data[$i]['semester'] = $semester;
		    $data[$i]['id_kamar'] = $id_kamar;
		    $data[$i]['id_kelas'] = $id_kelas;
		    $data[$i]['nrp'] = $nrp;
		    $data[$i]['file_bukti'] = $file_bukti;
		    $data[$i]['file_bukti2'] = $file_bukti2;
		    $data[$i]['file_bukti3'] = $file_bukti3;
		    $data[$i]['created_at'] = date("Y-m-d H:i:s");
		    $data[$i]['updated_by'] = '';
		    $data[$i]['updated_at'] = '0000-00-00 00:00:00';

		    // Nama Siswa
		    $nama_siswa = all("siswa_sma","id_siswa",$id_siswa[$i],"nama_lengkap");
		    //NIS
		    $nama_siswa = all("siswa_sma","id_siswa",$id_siswa[$i],"nis");
		     //Poin
		    $punish = all("b_poin","id_poin",$id_poin,"nama");
		     //Tingkat
		    $tingkat = all("b_poin","id_poin",$id_poin,"klasifikasi");
		    // Nama Karyawan
		    $nama_pelapor = all("pegawai","nrp",$nrp,"nama");

		    // Email
		   //$email_tujuan = all("pegawai","nrp",$nrp,"email");


		    # Kirim Email Ke BK
							$email_tujuan = "nursitihikmah@gmail.com";
							$ci = get_instance();
							$config['protocol'] = "smtp";
							$config['smtp_host'] = "mail.smkdtbs.com";
							$config['smtp_port'] = "587";
							$config['smtp_user'] = "admin@smkdtbs.com";
							$config['smtp_pass'] = "Bismillah@99";
							$config['charset'] = "utf-8";
							$config['mailtype'] = "html";
							$ci->email->initialize($config);
							$ci->email->to($email_tujuan);
							$ci->email->from('admin@smkdtbs.com','SMK Daarut Tauhiid Boarding School');
							$ci->email->subject('Laporan Pelanggaran Santri');
							$filename = 'http://mail.smkdtbs.com/images/kop_dt.jpg';
							$ci->email->attach($filename);
							$img_prs = $ci->email->attachment_cid($filename);

							//======= boarding ========
							$htmlContent = '
							<body style="margin: 0; padding: 0; background:#ececec; font-family:arial;">
							<div style="width:80%;background:#fff; margin:0 auto;">
								<div style="width:100%; padding:5%;">
									<img src=cid:'. $img_prs .' alt="SMK DTBS" width="90%" style="display: block;" />
									<div style="width:80%; padding:5%; font-size:16px">
										Assalamualaikum Warahmatullahi Wabarakatuh <b>'.strtoupper($ssw->nama_lengkap).'</b>,<br/><br/>
										Berdasarkan Hasil Pengamatan Tindakan Dari Tim Binsis, Dengan ini Saya a.n '.$nama_pelapor.' menginformasikan bahwa  Pada Tanggal  '.tgl_indo($tanggal).', Ananda : <br/>
										<div style=" auto; width:80%;">
											<table width="80%" style="margin:1% auto" cellspacing="0">
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:1%; background:#3c8dbc;;color:#fff;" colspan="2">Data Siswa</td>
												</tr>
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;">NIS</td>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;text-align:left;">'.$nis.'</td>
												</tr>
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;">Nama</td>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;; text-align:left;">'.strtoupper($nama_siswa).'</td>
												</tr>
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;">Punishment</td>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px; text-align:left;">'.$punish.'</td>
												</tr>
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;">Tingkat Pelanggaran</td>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px; text-align:left;">'.$tingkat.'</td>
												</tr>
												<tr>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;">Kronologi</td>
													<td style="border-bottom:1px solid #ccc; padding:2px 15px 2px 15px;; text-align:left;">'.$kronologi.'</td>
												</tr>
											</table>
										</div> 
										<p>Dinyatakan : </p> 
										<div style="margin:1%;padding:1%;text-align:center;">
											<p style=";font-size:1.2em;padding:0.5%;border:1px solid #eee"><b style="background:#FFF6CA">'.$status_kel.'</b></p>
											
											<small>Info Lebih Lanjut Dapat Di Akses Melalui Website <a href="http://smkdtbs.com">Sistem Informasi Akademik SMK DTBS</a></small>
										</div>
										<div style="border-top:1px solid #ccc;padding-top:5%;margin-top:5%; font-size:12px">
											<table border="0" width="80%">
												<tr>
													<td>
														<address>
															<b style="color:#F9883A"> SMK Daarut Tauhiid Boarding School (Kampus Putri) </b><br/>
															Jl. Gegerkalong Girang Isola, Sukasari<br/>
															Kota Bandung - Jawa Barat<br/>
															Kode Pos 40154<br/>
														</address>
													</td>
													<td>
														<address>
															<b style="color:#F9883A">SMK Daarut Tauhiid Boarding School (Kampus Putra)</b><br/>
															Jl. Cigugur Girang Pangsor, Cigugur Girang,<br/>
															Parongpong, Kab. Bandung Barat - Jawa Barat<br/>
														</address>
													</td>
												</tr>
											</table>
										</div>
									</div>
								</div>
							</div>
						</body>';
						
						
						
						
						
						
						

							$ci->email->message($htmlContent);
							//send with smtp mail
							$this->email->send();
							//sms atribute;				
					


 		}

 		# proses simpan ke tabel perpus_anggota
		$proses = $this->m_models->save_batch($data,"b_poin_santri");



		








		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/point_punish');
	}

	#detail_punish
	function detail_punish($id_siswa, $tahun_akademik, $semester){
		$this->load->view('template/header');
		# ambil post dari form cari
		$data[id_siswa] = $id_siswa;
		$data[tahun_akademik] = $tahun_akademik;
		$data[semester] = $semester;
    //    $tahun_akademik  = $this->input->post('tahun_akademik', TRUE);
    //    $id_siswa  = $this->input->post('id_siswa', TRUE);
    
		# Cek nrp untuk mengaktifkan link delete, jika nrp login sama dengan nrp poin santri maka tampilkan link
		$data[nrp_walas] = $this->session->userdata['nrp'];

		$rayon = $this->getRayon();

		if ($semester == 'all') {
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa, 'b_poin.jenis' => 'punish');
		}else{
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa,  'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'punish');
		}

		/*$data[poin] = $this->m_models->getJoin5where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit, b_poin.klasifikasi, b_sanksi.keterangan", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			"b_sanksi", "b_poin_santri.sanksi=b_sanksi.id_sanksi",
			$arraywhere, "b_poin.id_unit", "ASC");*/


$data[poin] = $this->m_models->getJoin4where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit, b_poin.klasifikasi, b_poin.ket_poin", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			$arraywhere, "b_poin.id_unit", "ASC");

			# mencari data santri
			foreach ($data[poin] as $key) {
				$id_siswa = $key->id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'] = $nama;
				$d_santri['nis'] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'] = $rayon[$key->id_kamar];
				$d_santri['kamar'] = $key->nama_kamar;
				$d_santri['kelas'] = $key->nama_kelas;
				$d_santri['total_poin'] = $key->jumlah_poin;

				break;
			}

			#kirim data santri
			$data['santri'] = $d_santri;
			$data['periode'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik'");

			# mencari detail poin santri
			foreach ($data[poin] as $key) {
				/*$d_poin[$key->id_unit]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->id_unit]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->id_unit]['kronologi'][] = $key->kronologi;
				$d_poin[$key->id_unit]['sanksi'][] = $key->keterangan;
				$d_poin[$key->id_unit]['tanggal'][] = $key->tanggal;
				$d_poin[$key->id_unit]['walas'][] = $key->walas;
				$d_poin[$key->id_unit]['nrp'][] = $key->nrp;
				$d_poin[$key->id_unit]['poin'][] = $key->poin;
				$d_poin[$key->id_unit]['file_bukti'][] = $key->file_bukti;*/

				$d_poin[$key->klasifikasi]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->klasifikasi]['ket_poin'][] = $key->ket_poin;
				$d_poin[$key->klasifikasi]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->klasifikasi]['kronologi'][] = $key->kronologi;
				//$d_poin[$key->klasifikasi]['sanksi'][] = $key->keterangan;
				$d_poin[$key->klasifikasi]['sanksi'][] = $key->sanksi;
				$d_poin[$key->klasifikasi]['tanggal'][] = $key->tanggal;
				$d_poin[$key->klasifikasi]['walas'][] = $key->walas;
				$d_poin[$key->klasifikasi]['nrp'][] = $key->nrp;
				$d_poin[$key->klasifikasi]['poin'][] = $key->poin;
				$d_poin[$key->klasifikasi]['file_bukti'][] = $key->file_bukti;
				$d_poin[$key->klasifikasi]['file_bukti2'][] = $key->file_bukti2;
				$d_poin[$key->klasifikasi]['file_bukti3'][] = $key->file_bukti3;
				//$arr_unit[] = $key->id_unit; 
				$arr_unit[] = $key->klasifikasi; 
				$jumlah_poin += $key->poin;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($data[poin]);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$unit = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($unit as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data[unit] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data[unit_poin] = $arr_unik;

		# mengirim data nama semester
		switch ($semester) {
			case '1':
				$data['nama_semester'] = "Semester I";
				break;

			case '2':
				$data['nama_semester'] = "Semester II";
				break;	

			default:
				$data['nama_semester'] = "Semester I & II";
				break;
		}
        
		# tampilkan data ke view
		$this->load->view('boarding/detail_punish', $data); 

		$this->load->view('template/footer');
	}

	//function hapus_poin($jenis){
	function hapus_poin() {
		$id_poin_santri = $this->input->post('id_poin_santri', TRUE);
		$jenis = $this->input->post('jenis', TRUE);

		# proses hapus
		if ($this->m_models->delete_data($id_poin_santri, 'id_poin_santri', 'b_poin_santri') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		if ($jenis == 'reward') {
			redirect('boarding/point_rewards');
		}else{
			redirect('boarding/point_punish');
		}	
	}


	function hapus_poin2() {
		$id_poin_santri = $this->uri->segment(3);
		$jenis = $this->uri->segment(4);

	
		# proses hapus
		if ($this->m_models->delete_data($id_poin_santri, 'id_poin_santri', 'b_poin_santri') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/punish_by_date');
		/*if ($jenis == 'reward') {
			redirect('boarding/point_rewards');
		}else{
			redirect('boarding/punish_by_date');
		}*/	
	}

	function download_file($nm_file){
		$this->load->helper('download');
		
		force_download('assets/file_bukti/'.$nm_file, NULL);
	}

	function file_bukti($nama_file){
		$this->load->view('template/header');

		$data[nama_file] = $nama_file;
		# tampilkan data ke view
		$this->load->view('boarding/file_bukti', $data); 

		$this->load->view('template/footer');
	}

	function getPilihSiswa(){
		$this->load->view('template/head');
		$siswa = $this->input->get('siswa'); 
		$data['pilih_siswa'] = $siswa;

		if ($siswa == 'kelas') {
			# ambil data tahun akademik yang sedang aktif
			$id_tahun = 0;
			$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");
			if (isset($data['ta'][0]->id_tahun)) {
				$id_tahun = $data['ta'][0]->id_tahun;
			}

			# ambil data santri berdasarkan wali santri
			$data['kelas'] = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun' ORDER BY nama_kelas DESC ");

		}elseif ($siswa == 'kamar') {
			# ambil data santri berdasarkan wali santri
			$data['kamar'] = $this->m_models->get_data("nama, id_kamar", "b_kamar", "WHERE status='1' ORDER BY nama ASC ");
		}

		$this->load->view('boarding/f_pilih_siswa', $data);	
	}

	#point_rewards
	function point_rewards(){
		$this->load->view('template/header');

		/* ------ DATA UNTUK FORM TAMBAH DATA ---- */
		# ambil walas yang login aktif
		$nrp = $this->session->userdata['nrp'];

		# ambil data tahun akademik yang sedang aktif
		$id_tahun = 0;
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");
		if (isset($data['ta'][0]->id_tahun)) {
			$id_tahun = $data['ta'][0]->id_tahun;
		}

		# ambil data santri berdasarkan wali santri
		$santri_walas = $this->m_models->get_data("s.nama_lengkap, r.id_siswa, k.nama_kelas", "rombongan_belajar_sma r", "JOIN siswa_sma s ON r.id_siswa=s.id_siswa JOIN kelas k ON r.id_kelas=k.id_kelas WHERE r.id_tahun='$id_tahun' AND status='on' ORDER BY r.id_kelas ASC, s.nama_lengkap ASC");
		foreach ($santri_walas as $key) {
			$d_santri_walas['id_siswa'][] = $key->id_siswa;
			$d_santri_walas['nama'][] =$key->nama_lengkap;
			$d_santri_walas['kelas'][] =$key->nama_kelas;
		}
		# kirim data santri untuk pencarian santri input point
		$data['jumlah_santri_walas'] = count($santri_walas);
		$data['santri_walas'] = $d_santri_walas;

		# mencari data poin punish
		$data['unit'] = $this->m_models->get_data("u.*", "b_poin p", "JOIN b_unit u ON u.id_unit=p.id_unit WHERE p.jenis='reward' GROUP BY p.id_unit ORDER BY u.id_unit ASC ");	

		/* ------ END DATA UNTUK FORM TAMBAH DATA ---- */

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $semester  = $this->input->post('semester', TRUE);
        $kelas  = $this->input->post('kelas', TRUE);	

        if ($ta != null AND $kelas != null) {
	        $data[tapilih] = $ta;
	        $data[kelaspilih] = $kelas;
	        $data[semester] = $semester;

	        # mengambil data rayon
			$rayon = $this->getRayon();

			if ($kelas == 'all' AND $semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'reward');
			}elseif ($kelas == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'reward', 'b_poin_santri.semester' => $semester);
			}elseif ($semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin.jenis' => 'reward');
			}
			
			$poin_santri = $this->m_models->getJoin4whereGroup("b_poin_santri.id_siswa, b_poin_santri.id_kamar, b_kamar.nama as nama_kamar, kelas.nama_kelas, SUM(b_poin_santri.poin) AS jumlah_poin", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_siswa", "b_poin_santri.id_siswa", "ASC");
			
			foreach ($poin_santri as $key) { 
				$id_siswa = $key->id_siswa;
				$d_santri['id_siswa'][] = $id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$d_santri['nis'][] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['kamar'][] = $key->nama_kamar;
				$d_santri['kelas'][] = $key->nama_kelas;
				$d_santri['poin'][] = $key->jumlah_poin; 
			}
			# jumlah santri yang ada di bwah walas login
			$data['jumlah_santri'] = count($poin_santri);
			# kirim data santri
			if (count($poin_santri)!=NULL) {
				$data['santri'] = $d_santri;
			}
        }
		
		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/point_rewards', $data); 

		$this->load->view('template/footer');

	}

	function add_point_rewards(){
		$file_bukti = '';

		/* -- upload berkas -- */
		$this->upload->initialize(array(
			'file_name' => 'file_'.time(),
	        'upload_path' => './assets/file_bukti', // nama folder gambar
	        'allowed_types' => 'jpg|png|jpeg|bmp', // format gambar
	        )); 

		if($this->upload->do_upload('file_bukti')){
        	$data_upload = $this->upload->data();
        	# ambil nama buat di simpan di tabel database
        	$file_bukti = $data_upload['file_name'];       		
		}else{
			$error = $this->upload->display_errors();
			print_r($error);
		}
		/* -- end upload berkas --*/

		# get data dari form
		$tanggal = to_Ymd($this->input->post('tanggal', TRUE));
        $tahun_akademik  = $this->input->post('tahun_akademik', TRUE);
        $id_siswa  = $this->input->post('id_siswa', TRUE);
        $komentar  = clearDoubleSpace($this->input->post('komentar', TRUE));
        $kronologi  = clearDoubleSpace($this->input->post('kronologi', TRUE));
        $poin  = $this->input->post('poin', TRUE);
        $id_kelas  = $this->input->post('id_kelas', TRUE);
        $id_kamar  = $this->input->post('id_kamar', TRUE);
        $nrp = $this->session->userdata['nrp'];

        # mencari poin dan id_poin
        $exp = explode("-", $poin);
        $id_poin = $exp[0];
        $poin = $exp[1];

        #mencari semester berapa
		$semester = 0;
		$d_semester = $this->m_models->get_data("nama_satuan", "satuan_waktu_pendidikan", "WHERE id_tahun='$tahun_akademik' AND tanggal_mulai<='$tanggal' AND tanggal_selesai>='$tanggal' ");
		if (isset($d_semester[0]->nama_satuan)) {
			if ($d_semester[0]->nama_satuan == 'Semester I') {
				$semester = 1;
			}else{
				$semester = 2;
			}
		}

		# jika yang dipilih group siswa kamar atau kelas, maka cari dulu siswa atau kelasnya
		if ($id_kelas != null) {
			$id_siswa = array();
			$siswa = $this->m_models->get_data("id_siswa", "rombongan_belajar_sma", "WHERE id_tahun='$tahun_akademik' AND id_kelas='$id_kelas' ");
			foreach ($siswa as $key) {
				$id_siswa[] = $key->id_siswa;
			}

		}elseif ($id_kamar != null) {
			$id_siswa = array();
			$siswa = $this->m_models->get_data("id_siswa", "b_kamar_santri", "WHERE id_tahun='$tahun_akademik' AND id_kamar='$id_kamar' AND status='in' ");
			foreach ($siswa as $key) {
				$id_siswa[] = $key->id_siswa;
			}
		}

        for ( $i=0; $i<count($id_siswa); $i++ ){
	        #cari id_kamar
	        $kamar = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$id_siswa[$i]' AND id_tahun='$tahun_akademik' AND status='in' ");
	        $id_kamar = $kamar[0]->id_kamar;

			# CEK JEJANG
			$jenjang=db_siswa($id_siswa[$i]);
			# mencari kelas
			$arraywhere = array('rombongan_belajar_'.$jenjang.'.id_tahun' => $tahun_akademik, 
								'rombongan_belajar_'.$jenjang.'.id_siswa' => $id_siswa[$i]);
			$kelas = $this->m_models->getJoin1where("kelas.id_kelas", "rombongan_belajar_".$jenjang, "kelas", "rombongan_belajar_".$jenjang.".id_kelas=kelas.id_kelas", $arraywhere, "kelas.nama_kelas", "ASC");
			$id_kelas = $kelas[0]->id_kelas;

			$data[$i]['id_poin_santri'] = '';
		    $data[$i]['tanggal'] = $tanggal;
		    $data[$i]['id_siswa'] = $id_siswa[$i];
		    $data[$i]['id_poin'] = $id_poin;
		    $data[$i]['poin'] = $poin;
		    $data[$i]['klasifikasi'] = '';
		    $data[$i]['sanksi'] = '';
		    $data[$i]['kronologi'] = $kronologi;
		    $data[$i]['komentar'] = $komentar;
		    $data[$i]['id_tahun'] = $tahun_akademik;
		    $data[$i]['semester'] = $semester;
		    $data[$i]['id_kamar'] = $id_kamar;
		    $data[$i]['id_kelas'] = $id_kelas;
		    $data[$i]['nrp'] = $nrp;
		    $data[$i]['file_bukti'] = $file_bukti;
		    $data[$i]['created_at'] = date("Y-m-d H:i:s");
		    $data[$i]['updated_by'] = '';
		    $data[$i]['updated_at'] = '0000-00-00 00:00:00';
		}

 		# proses simpan ke tabel perpus_anggota
		$proses = $this->m_models->save_batch($data,"b_poin_santri");

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/point_rewards');
	}

	function detail_rewards($id_siswa, $tahun_akademik, $semester){
		$this->load->view('template/header');

		$data[id_siswa] = $id_siswa;
		$data[tahun_akademik] = $tahun_akademik;
		$data[semester] = $semester;
		# ambil post dari form cari
    //    $tahun_akademik  = $this->input->post('tahun_akademik', TRUE);
    //    $id_siswa  = $this->input->post('id_siswa', TRUE);
	
		# Cek nrp untuk mengaktifkan link delete, jika nrp login sama dengan nrp poin santri maka tampilkan link
		$data[nrp_walas] = $this->session->userdata['nrp'];

		$rayon = $this->getRayon();

		if ($semester == 'all') {
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa, 'b_poin.jenis' => 'reward');
		}else{
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa,  'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'reward');
		}
		$data[poin] = $this->m_models->getJoin4where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			$arraywhere, "b_poin.id_unit", "ASC");

			# mencari data santri
			foreach ($data[poin] as $key) {
				$id_siswa = $key->id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'] = $nama;
				$d_santri['nis'] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'] = $rayon[$key->id_kamar];
				$d_santri['kamar'] = $key->nama_kamar;
				$d_santri['kelas'] = $key->nama_kelas;
				$d_santri['total_poin'] = $key->jumlah_poin;

				break;
			}

			#kirim data santri
			$data['santri'] = $d_santri;
			$data['periode'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik'");

			# mencari detail poin santri
			foreach ($data[poin] as $key) {
				$d_poin[$key->id_unit]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->id_unit]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->id_unit]['kronologi'][] = $key->kronologi;
				$d_poin[$key->id_unit]['sanksi'][] = $key->sanksi;
				$d_poin[$key->id_unit]['tanggal'][] = $key->tanggal;
				$d_poin[$key->id_unit]['walas'][] = $key->walas;
				$d_poin[$key->id_unit]['nrp'][] = $key->nrp;
				$d_poin[$key->id_unit]['poin'][] = $key->poin;
				$d_poin[$key->id_unit]['file_bukti'][] = $key->file_bukti;
				$arr_unit[] = $key->id_unit; 
				$jumlah_poin += $key->poin;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($data[poin]);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$unit = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($unit as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data[unit] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data[unit_poin] = $arr_unik;

		switch ($semester) {
			case '1':
				$data['nama_semester'] = "Semester I";
				break;

			case '2':
				$data['nama_semester'] = "Semester II";
				break;	

			default:
				$data['nama_semester'] = "Semester I & II";
				break;
		}
        
		# tampilkan data ke view
		$this->load->view('boarding/detail_rewards', $data); 

		$this->load->view('template/footer');
	}

	#report_by_punish_point
	function report_by_punish_point(){
		$this->load->view('template/header');

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $unit  = $this->input->post('unit', TRUE);	
        $semester  = $this->input->post('semester', TRUE);

        if ($ta != null AND $unit != null) {
	        $data[tapilih] = $ta;
	        $data[unitpilih] = $unit;
	        $data[semester] = $semester;

	        # mengambil data rayon
			$rayon = $this->getRayon();

			if ($semester == 'all') {
				if ($unit == 'SemuaUnit') {
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish');
				}else{
					//$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish', 'b_poin.id_unit' => $unit);
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish', 'b_poin.klasifikasi' => $unit);
				}
			}else{
				if ($unit == 'SemuaUnit') {
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'punish');
				}else{
					//$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'punish', 'b_poin.id_unit' => $unit);
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'punish', 'b_poin.klasifikasi' => $unit);
				}				
			}
			
			$poin_santri = $this->m_models->getJoin4whereGroup("b_poin_santri.id_siswa, b_poin_santri.id_kamar, b_poin.poin as nilai_poin, b_poin.nama, b_poin.id_unit, b_poin.klasifikasi, COUNT(b_poin_santri.id_poin) AS freq", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_poin", "b_poin_santri.id_poin", "ASC");
			
			foreach ($poin_santri as $key) { 
				$d_poin['id_unit'][] = $key->id_unit;
				$d_poin['nama_poin'][] = $key->nama;
				$d_poin['klasifikasi'][] = $key->klasifikasi;
				$d_poin['poin'][] = $key->nilai_poin;
				$d_poin['freq'][] = $key->freq;
				$total = $key->nilai_poin * $key->freq;
				$d_poin['total'][] = $total;
				$arr_unit[] = $key->id_unit; 
				$jumlah_poin += $total;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($poin_santri);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$d_unit = array();
			$data['d_unit'] = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($data['d_unit'] as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data['unit'] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data['unit_poin'] = $arr_unik;
        }
		
		$data['d_unit'] = $this->m_models->get_data("u.*", "b_poin p", "JOIN b_unit u ON u.id_unit=p.id_unit WHERE p.jenis='punish' GROUP BY p.id_unit ORDER BY u.id_unit ASC ");	

		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/report_by_punish_point', $data); 

		$this->load->view('template/footer');
	}

	#report_by_reward_point
	function report_by_reward_point(){
		$this->load->view('template/header');

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $unit  = $this->input->post('unit', TRUE);	
        $semester  = $this->input->post('semester', TRUE);

        if ($ta != null AND $unit != null) {
	        $data[tapilih] = $ta;
	        $data[unitpilih] = $unit;
	        $data[semester] = $semester;

	        # mengambil data rayon
			$rayon = $this->getRayon();
			if ($pembinaan == 'Putra') {
				$jk = 'Laki-laki';
			}elseif ($pembinaan == 'Putri') {
				$jk = 'Perempuan';
			}

			if ($semester == 'all') {
				if ($unit == 'SemuaUnit') {
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'reward');
				}else{
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'reward', 'b_poin.id_unit' => $unit);
				}
			}else{
				if ($unit == 'SemuaUnit') {
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'reward');
				}else{
					$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'reward', 'b_poin.id_unit' => $unit);
				}				
			}
			
			$poin_santri = $this->m_models->getJoin4whereGroup("b_poin_santri.id_siswa, b_poin_santri.id_kamar, b_poin.poin as nilai_poin, b_poin.nama, b_poin.id_unit, COUNT(b_poin_santri.id_poin) AS freq", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_poin", "b_poin_santri.id_poin", "ASC");
			
			foreach ($poin_santri as $key) { 
				$d_poin['id_unit'][] = $key->id_unit;
				$d_poin['nama_poin'][] = $key->nama;
				$d_poin['poin'][] = $key->nilai_poin;
				$d_poin['freq'][] = $key->freq;
				$total = $key->nilai_poin * $key->freq;
				$d_poin['total'][] = $total;
				$arr_unit[] = $key->id_unit; 
				$jumlah_poin += $total;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($poin_santri);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$d_unit = array();
			$data['d_unit'] = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($data['d_unit'] as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data['unit'] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data['unit_poin'] = $arr_unik;
        }

       	$data['d_unit'] = $this->m_models->get_data("u.*", "b_poin p", "JOIN b_unit u ON u.id_unit=p.id_unit WHERE p.jenis='reward' GROUP BY p.id_unit ORDER BY u.id_unit ASC ");	
		
		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/report_by_reward_point', $data); 

		$this->load->view('template/footer');
	}

	#report_by_student
	function report_by_student(){
		$this->load->view('template/header');

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $kelas  = $this->input->post('kelas', TRUE);	
        $semester  = $this->input->post('semester', TRUE);

        if ($ta != null AND $kelas != null) {
	        $data[tapilih] = $ta;
	        $data[kelaspilih] = $kelas;
	        $data[semester] = $semester;

	        # mengambil data rayon
			$rayon = $this->getRayon();

			if ($semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas);
			}else{
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin_santri.semester' => $semester);
			}
			
			$poin_santri = $this->m_models->getJoin4whereGroup("b_poin_santri.id_siswa, b_poin_santri.id_kamar, b_kamar.nama as nama_kamar, kelas.nama_kelas, 
				SUM(IF(b_poin.jenis='punish', b_poin_santri.poin, 0)) AS punish_poin, 
				SUM(IF(b_poin.jenis='reward', b_poin_santri.poin, 0)) AS reward_poin", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_siswa", "b_poin_santri.id_siswa", "ASC");
			
			foreach ($poin_santri as $key) { 
				$id_siswa = $key->id_siswa;
				$d_santri['id_siswa'][] = $id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$d_santri['nis'][] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['kamar'][] = $key->nama_kamar;
				$d_santri['kelas'][] = $key->nama_kelas;
				$d_santri['punish_poin'][] = $key->punish_poin; 
				$d_santri['reward_poin'][] = $key->reward_poin;
				$d_santri['saldo'][] = $key->reward_poin - $key->punish_poin;
			}
			# jumlah santri yang ada di bwah walas login
			$data['jumlah_santri'] = count($poin_santri);
			# kirim data santri
			if (count($poin_santri)!=NULL) {
				$data['santri'] = $d_santri;
			}
        }
		
		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/report_by_student', $data); 

		$this->load->view('template/footer');

	}

	function getKlasifikasi(){
		$this->load->view('template/head');
		$poin = $this->input->get('poin'); 

		$exp = explode("-", $poin);
		$id_poin = $exp[0];
	//	$jenis = $exp[1];

		$data['klasifikasi'] = $this->m_models->get_data("klasifikasi", "b_poin", "where id_poin='$id_poin' ");
	//	$data['poin'] = $this->m_models->get_data("*", "b_poin", "where id_unit='$id_unit' AND jenis='$jenis' AND status='On'");

		$this->load->view('boarding/klasifikasi', $data);
		
		$this->load->view('template/js');
	}

	#cetak_poin
	function detail_rewards_print($id_siswa, $tahun_akademik, $semester){

		$data['nrp_walas'] = $this->session->userdata['nrp'];

		$rayon = $this->getRayon();

		if ($semester == 'all') {
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa, 'b_poin.jenis' => 'reward');
		}else{
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa,  'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'reward');
		}
		$data['poin'] = $this->m_models->getJoin4where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			$arraywhere, "b_poin.id_unit", "ASC");

			# mencari data santri
			foreach ($data['poin'] as $key) {
				$id_siswa = $key->id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'] = $nama;
				$d_santri['nis'] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'] = $rayon[$key->id_kamar];
				$d_santri['kamar'] = $key->nama_kamar;
				$d_santri['kelas'] = $key->nama_kelas;
				$d_santri['total_poin'] = $key->jumlah_poin;

				break;
			}

			#kirim data santri
			$data['santri'] = $d_santri;
			$data['periode'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik'");

			# mencari detail poin santri
			foreach ($data['poin'] as $key) {
				$d_poin[$key->id_unit]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->id_unit]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->id_unit]['kronologi'][] = $key->kronologi;
				$d_poin[$key->id_unit]['sanksi'][] = $key->sanksi;
				$d_poin[$key->id_unit]['tanggal'][] = $key->tanggal;
				$d_poin[$key->id_unit]['walas'][] = $key->walas;
				$d_poin[$key->id_unit]['nrp'][] = $key->nrp;
				$d_poin[$key->id_unit]['poin'][] = $key->poin;
				$d_poin[$key->id_unit]['file_bukti'][] = $key->file_bukti;
				$arr_unit[] = $key->id_unit; 
				$jumlah_poin += $key->poin;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($data['poin']);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$d_unit = array();
			$unit = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($unit as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data['unit'] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data['unit_poin'] = $arr_unik;

		# mengirim data nama semester
		switch ($semester) {
			case '1':
				$data['nama_semester'] = "Semester I";
				break;

			case '2':
				$data['nama_semester'] = "Semester II";
				break;	

			default:
				$data['nama_semester'] = "Semester I & II";
				break;
		}

	    $this->load->library('pdf');

	//    $customPaper = array(0,0,269.291339,368.503937);
		$this->pdf->setPaper('A4', 'potrait');
	   	$this->pdf->load_view('boarding/detail_rewards_print', $data);
	   	$this->pdf->render();

	   	$this->pdf->stream("point_rewards.pdf", array('Attachment'=>0));
	}

	#cetak_poin
	function detail_punish_print($id_siswa, $tahun_akademik, $semester){

		$data['nrp_walas'] = $this->session->userdata['nrp'];

		$rayon = $this->getRayon();

		if ($semester == 'all') {
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa, 'b_poin.jenis' => 'punish');
		}else{
			$arraywhere = array('b_poin_santri.id_tahun' => $tahun_akademik, 'b_poin_santri.id_siswa' => $id_siswa,  'b_poin_santri.semester' => $semester, 'b_poin.jenis' => 'punish');
		}
		
		/*$data['poin'] = $this->m_models->getJoin5where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit, b_poin.klasifikasi, b_sanksi.keterangan", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			"b_sanksi", "b_poin_santri.sanksi=b_sanksi.id_sanksi",
			$arraywhere, "b_poin.id_unit", "ASC");*/


$data[poin] = $this->m_models->getJoin4where("b_poin_santri.*, b_kamar.nama as nama_kamar, kelas.nama_kelas, pegawai.nama as walas, b_poin.nama as nama_poin, b_poin.id_unit, b_poin.klasifikasi, b_poin.ket_poin", "b_poin_santri", 
			"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
			"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
			"pegawai", "b_poin_santri.nrp=pegawai.nrp", 
			"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
			$arraywhere, "b_poin.id_unit", "ASC");



			# mencari data santri
			foreach ($data['poin'] as $key) {
				$id_siswa = $key->id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'] = $nama;
				$d_santri['nis'] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'] = $rayon[$key->id_kamar];
				$d_santri['kamar'] = $key->nama_kamar;
				$d_santri['kelas'] = $key->nama_kelas;
				$d_santri['total_poin'] = $key->jumlah_poin;

				break;
			}

			#kirim data santri
			$data['santri'] = $d_santri;
			$data['periode'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik'");

			# mencari detail poin santri
			foreach ($data['poin'] as $key) {
				/*$d_poin[$key->id_unit]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->id_unit]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->id_unit]['kronologi'][] = $key->kronologi;
				$d_poin[$key->id_unit]['sanksi'][] = $key->keterangan;
				$d_poin[$key->id_unit]['tanggal'][] = $key->tanggal;
				$d_poin[$key->id_unit]['walas'][] = $key->walas;
				$d_poin[$key->id_unit]['nrp'][] = $key->nrp;
				$d_poin[$key->id_unit]['poin'][] = $key->poin;
				$d_poin[$key->id_unit]['file_bukti'][] = $key->file_bukti;*/

				$d_poin[$key->klasifikasi]['id_poin_santri'][] = $key->id_poin_santri;
				$d_poin[$key->klasifikasi]['nama_poin'][] = $key->nama_poin;
				$d_poin[$key->klasifikasi]['kronologi'][] = $key->kronologi;
				$d_poin[$key->klasifikasi]['sanksi'][] = $key->keterangan;
				$d_poin[$key->klasifikasi]['tanggal'][] = $key->tanggal;
				$d_poin[$key->klasifikasi]['walas'][] = $key->walas;
				$d_poin[$key->klasifikasi]['nrp'][] = $key->nrp;
				$d_poin[$key->klasifikasi]['poin'][] = $key->poin;
				$d_poin[$key->klasifikasi]['file_bukti'][] = $key->file_bukti;
				//$arr_unit[] = $key->id_unit; 
				$arr_unit[] = $key->klasifikasi; 

				//$arr_unit[] = $key->id_unit; 
				$jumlah_poin += $key->poin;
			}
			# jumlah data poin semuanya
			$data['jumlah_data'] = count($data['poin']);
			$data['dat'] = $d_poin;
			$data['total_poin'] = $jumlah_poin;

			# cari data unit buat header perulangan unit poin
			$d_unit = array();
			$unit = $this->m_models->getAll("b_unit ORDER BY nama ASC");
			foreach ($unit as $key) {
				$d_unit[$key->id_unit] = $key->nama;
			}
			$data['unit'] = $d_unit;

			# data unit poin yang ada di pencarian
			$unit_unik = array_unique($arr_unit);
			foreach ($unit_unik as $key => $value) {
				$arr_unik[] = $value; 
			}
			$data['unit_poin'] = $arr_unik;

		switch ($semester) {
			case '1':
				$data['nama_semester'] = "Semester I";
				break;

			case '2':
				$data['nama_semester'] = "Semester II";
				break;	

			default:
				$data['nama_semester'] = "Semester I & II";
				break;
		}

	    $this->load->library('pdf');

	//    $customPaper = array(0,0,269.291339,368.503937);
		$this->pdf->setPaper('A4', 'potrait');
	   	$this->pdf->load_view('boarding/detail_punish_print', $data);
	   	$this->pdf->render();

	   	$this->pdf->stream("point_punish.pdf", array('Attachment'=>0));
	}

	function info_kamar(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		# ambil data dari post pencarian
		$jenjang  = 'SMPSMA'; 
		$bulan  = date('m');
        $tahun  = date('Y');
        $thnbln = $tahun.'-'.$bulan;
        $thnblntgl = $tahun.'-'.$bulan.'-15';
        $akhir_bulan = date('Y-m-d', strtotime($thnbln.'-01'));

        $tahun=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");

    	$id_tahun = $tahun[0]->id_tahun;

	 	# cari data kamar sesuai 
	 	$d_kamar = $this->m_models->get_data("k.id_kamar, k.nama, k.kapasitas, a.nama AS asrama", "b_kamar k", "JOIN b_asrama a ON k.id_asrama=a.id_asrama WHERE k.status='1' AND a.jenis='$akses_pembinaaan' ORDER BY k.nama ASC ");
	 	$i = 1;
	 	$total_kapasitas = 0;
	 	$total_santri = 0;
	 	foreach ($d_kamar as $kam) {

	 		$jumlah_santri_per_kamar = $this->JumlahSantriPerKamar($kam->id_kamar, $akhir_bulan, $id_tahun);
	 		$kapasitas = $kam->kapasitas;
	 		$tersedia = $kam->kapasitas - $jumlah_santri_per_kamar;

	 		# cari jumlah santri per kamar yang masih tersedia
	 		if ($tersedia > 0) {
		 		$kamar['nama_kamar'][$i] = $kam->nama;
		 		$kamar['nama_asrama'][$i] = $kam->asrama;
		 		$kamar['jumlah_santri'][$i] = $jumlah_santri_per_kamar;
		 		$kamar['kapasitas'][$i] = $kapasitas;
		 		$kamar['tersedia'][$i] = $tersedia;
	        	$i++;
	 		}

	 		$total_kapasitas += $kapasitas;
	 		$total_santri += $jumlah_santri_per_kamar;

	 	}

	 	$data['kamar'] = $kamar;

	 	# cari jumlah Asrama
	 	$data['jumlah_asrama'] = $this->m_models->getRows("b_asrama WHERE jenis='$akses_pembinaaan' ");
	 	# cari jumlah kamar
	 	$data['total_kamar'] = count($d_kamar);
	 	# cari kapasitas 
	 	$data['total_kapasitas'] = $total_kapasitas;
	 	# cari jumlah santri 
	 	$data['total_santri'] = $total_santri;
        
		$this->load->view('boarding/info_kamar',$data);

		$this->load->view('template/footer');			
	}




#================================ PENGASUHAN ================================#
#============================================================================#

	#kelas_quran_santri
	# Fungsi untuk penempatan baru, penempatan ulang tahunan, mutasi keluar kelas quran
	function kelas_quran_santri(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		//------------------ MENGAMBIL DATA KELAS YANG AKTIF SESUAI TAHUN AKADEMIK ---------------//
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# ambil data sekolah boarding
		$data['sekolah'] = $this->getSekolahBoarding();
		# ambil data tingkatan kelas ex: kelas X, XI, XII
		$tingkat = $this->m_models->get_data("id_tingkatan_kelas, id_jenjang, tingkat", "tingkatan_kelas", "ORDER BY id_tingkatan_kelas");
		foreach ($tingkat as $key) {
			$nama_tingkat[$key->id_jenjang][] = $key->tingkat;
			$id_tingkat[$key->id_jenjang][] = $key->id_tingkatan_kelas;
		}
		$data['nama_tingkat'] = $nama_tingkat;
		$data['id_tingkat'] = $id_tingkat;

		# ambil data kelas yang sekolahnya boarding aja
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya', 'kelas.id_tahun' => $id_tahun);
		$data['d_kelas']= $this->m_models->getJoin1where("sekolah.id_sekolah, kelas.id_kelas, kelas.nama_kelas, kelas.id_tingkatan_kelas", "kelas","sekolah", "kelas.id_sekolah=sekolah.id_sekolah", $arraywhere, "kelas.nama_kelas", "ASC");
		#buat array sekolah berdasarkan id sekolah dan tingkat kelas
		$jumlah_kelas = 0;
		foreach ($data['d_kelas'] as $key) {
			$arr_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->nama_kelas;
			$arr_id_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->id_kelas;
			$jumlah_kelas++;
		}

		$data['kelas'] = $arr_kelas;
		$data['id_kelas'] = $arr_id_kelas;
		$data['jumlah_kelas'] = $jumlah_kelas;

		//----------------------------------------------------------------------------------------//
		//------------------------------- MENGAMBIL DATA ASRAMA ----------------------------------//
		# ambil data asrama
		// if ($akses_pembinaaan == 'PutraPutri') {
		// 	$data['tk'] = $this->m_models->getAll("b_asrama ORDER BY nama ASC");
		// }else{
		// 	$data['tk'] = $this->m_models->get_data("*","b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY id_asrama ASC");
		// }
		$data['tk'] = $this->m_models->getAll("b_tingkatan_kelas ORDER BY id_tk ASC");
		
		# ambil data kelas quran		
		$kamar = $this->m_models->getJoin1("b_kelas_quran.nama as nama_kelas_quran, b_asrama.id_asrama, b_kelas_quran.*", "b_kelas_quran", "b_asrama", "b_kelas_quran.tingkatan_kelas=b_asrama.id_asrama", "b_kelas_quran.id_kelas_quran", "ASC");
		$jumlah_kamar = 0;
		foreach ($kamar as $key) {
			$jumlah_kamar++;
			$d_kamar[$key->id_asrama][] = $key->nama;
			$d_id_kamar[$key->id_asrama][] = $key->id_kelas_quran;
		}

		$data['kamar'] = $d_kamar;
		$data['id_kamar'] = $d_id_kamar;
		$data['jumlah_kamar'] = $jumlah_kamar;
		//----------------------------------------------------------------------------------------//
		//
		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('boarding/kelas_quran_santri', $data); 

		$this->load->view('template/footer');
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsiswa_kelas_quran
	public function getsiswa_kelas_quran(){
	//	$this->load->view('template/head');
		$sekolah=$this->input->get('kelas'); 
		
		# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$kode_sekolah = $exp[1].'%';
		$id_sekolah = str_replace("0", "", $kode_sekolah);
		$id_kelas = $exp[2];

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		# query data dari tabel rombel yang id sekolah dipilih dan id tahun akademik sedang aktif, join ke tabel siswa
		$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas);
		$data['siswa'] = $this->m_models->getJoin1where($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_rombel.".*", $tabel_rombel, $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arraywhere, "nama_lengkap", "ASC");
		# ambil data siswa yang sudah masuk kamar buat di disable di table santri yang di view
		$arr_siswa_kamar = array();
		$siswa_kamar = $this->m_models->getJoin1where("b_kelas_quran_santri.id_siswa,".$tabel_rombel.".*", $tabel_rombel, 'b_kelas_quran_santri', $tabel_rombel.".id_siswa="."b_kelas_quran_santri.id_siswa", $arraywhere, "b_kelas_quran_santri.id_siswa", "ASC");
		foreach ($siswa_kamar as $key) {
			$arr_siswa_kamar[] = $key->id_siswa;
		}

		$data['siswa_kamar'] = $arr_siswa_kamar;

		$data['siswa_kamar_hold'] = array();

		$this->load->view('boarding/siswa_kelas',$data);
		
	//	$this->load->view('template/js');
	}

	# fungsi mengambil data santi buat JS
	#getsantri_kelas_quran
	public function getsantri_kelas_quran(){
		$id_kamar=$this->input->get('kamar'); 
		
		$santri = $this->m_models->get_data("*", "b_kelas_quran_santri", "WHERE id_kelas_quran='$id_kamar' AND status='in'");

		foreach ($santri as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_siswa'][] = $id_siswa;
			$d_santri['id_kelas_quran_santri'][] = $key->id_kelas_quran_santri;

			$jenjang=db_siswa($id_siswa);

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$nis=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nis");
			$d_santri['nis'][] = $nis;
		}

		$data['jumlah_santri'] = count($santri);
		
		if (count($santri)!=NULL) {
			$data['santri'] = $d_santri;
		}

		$this->load->view('boarding/santri_kelas_quran',$data);

	}

	function proses_kelas_quran(){
		$proses = false;
		$simpan_masuk = $this->input->post('simpan_masuk');	
		$simpan_pindah = $this->input->post('simpan_pindah');
		$simpan_keluar = $this->input->post('simpan_keluar');	

		if ($simpan_masuk != null) {
			$siswa = $this->input->post('siswa');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_masuk = date_db($this->input->post('tanggal_masuk'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$siswa_pindahan = $this->input->post('siswa_pindahan');
			$kamar = $this->input->post('kamar');	

			# cari kapasitas kamar
			// $data_kamar = $this->m_models->get_data("kapasitas", "b_kamar", "WHERE id_kamar='$kamar' ");
			// $kapasitas = $data_kamar[0]->kapasitas;

			# cari isi kamar santri sekarang
			// $isi_kamar = $this->m_models->getRows("b_kamar_santri WHERE id_kamar='$kamar' AND status='in' ");

			# htiung sisa kuota
			// $kuota = $kapasitas - $isi_kamar;

			if ($kamar != null) {
			//	if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 
						$data = array(
							'id_siswa' => $siswa[$i], 
							'id_kelas_quran' => $kamar, 
							'masuk' => $tanggal_masuk, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => $siswa_pindahan,
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kelas_quran_santri');
					}
				// }else{
				// 	$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				// }
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}

		}elseif ($simpan_pindah != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kelas_quran_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_pindah = date_db($this->input->post('tanggal_pindah'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$kamar_pindah = $this->input->post('kamar_pindah');	

			# cari kapasitas kamar
			// $data_kamar = $this->m_models->get_data("kapasitas", "b_kamar", "WHERE id_kamar='$kamar' ");
			// $kapasitas = $data_kamar[0]->kapasitas;

			// # cari isi kamar santri sekarang
			// $isi_kamar = $this->m_models->getRows("b_kamar_santri WHERE id_kamar='$kamar' AND status='in' ");

			// # htiung sisa kuota
			// $kuota = $kapasitas - $isi_kamar;

			if ($kamar_pindah != null) {
			//	if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 
						$exp = explode("_", $siswa[$i]);
						$id_siswa = $exp[0];
						$id_kelas_quran_santri = $exp[1];

						$data_update = array('pindah' => $tanggal_pindah, 'status' => 'out');
						$proses = $this->m_models->update_data($id_kelas_quran_santri, 'id_kelas_quran_santri' ,$data_update, 'b_kelas_quran_santri');

						$data = array(
							'id_siswa' => $id_siswa, 
							'id_kelas_quran' => $kamar_pindah, 
							'masuk' => $tanggal_pindah, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => '0',
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kelas_quran_santri');	
					}
				// }else{
				// 	$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				// }
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}
		}elseif ($simpan_keluar != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kelas_quran_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_keluar = date_db($this->input->post('tanggal_keluar'));

			for ($i=0;$i<$jml_siswa;$i++){ 
				$exp = explode("_", $siswa[$i]);
				$id_siswa = $exp[0];
				$id_kelas_quran_santri = $exp[1];

				$data = array('keluar' => $tanggal_keluar, 'status' => 'out' );
				$proses = $this->m_models->update_data($id_kelas_quran_santri, 'id_kelas_quran_santri' ,$data, 'b_kelas_quran_santri');	
			}

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
		//	$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kelas_quran_santri');
	
	}

	#kelompok_halaqah_santri
	# Fungsi untuk penempatan baru, penempatan ulang tahunan, mutasi keluar kelompok_halaqah_santri
	function kelompok_halaqah_santri(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);

		//------------------ MENGAMBIL DATA KELAS YANG AKTIF SESUAI TAHUN AKADEMIK ---------------//
		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;

		# ambil data sekolah boarding
		$data['sekolah'] = $this->getSekolahBoarding();
		# ambil data tingkatan kelas ex: kelas X, XI, XII
		$tingkat = $this->m_models->get_data("id_tingkatan_kelas, id_jenjang, tingkat", "tingkatan_kelas", "ORDER BY id_tingkatan_kelas");
		foreach ($tingkat as $key) {
			$nama_tingkat[$key->id_jenjang][] = $key->tingkat;
			$id_tingkat[$key->id_jenjang][] = $key->id_tingkatan_kelas;
		}
		$data['nama_tingkat'] = $nama_tingkat;
		$data['id_tingkat'] = $id_tingkat;

		# ambil data kelas yang sekolahnya boarding aja
		$arraywhere=array('sekolah.kategori' => 'Sekolah', 'sekolah.boarding' => 'Ya', 'kelas.id_tahun' => $id_tahun);
		$data['d_kelas']= $this->m_models->getJoin1where("sekolah.id_sekolah, kelas.id_kelas, kelas.nama_kelas, kelas.id_tingkatan_kelas", "kelas","sekolah", "kelas.id_sekolah=sekolah.id_sekolah", $arraywhere, "kelas.nama_kelas", "ASC");
		#buat array sekolah berdasarkan id sekolah dan tingkat kelas
		$jumlah_kelas = 0;
		foreach ($data['d_kelas'] as $key) {
			$arr_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->nama_kelas;
			$arr_id_kelas[$key->id_sekolah][$key->id_tingkatan_kelas][] = $key->id_kelas;
			$jumlah_kelas++;
		}

		$data['kelas'] = $arr_kelas;
		$data['id_kelas'] = $arr_id_kelas;
		$data['jumlah_kelas'] = $jumlah_kelas;

		//----------------------------------------------------------------------------------------//
		//------------------------------- MENGAMBIL DATA ASRAMA ----------------------------------//
		# ambil data asrama
		// if ($akses_pembinaaan == 'PutraPutri') {
		// 	$data['asrama'] = $this->m_models->getAll("b_asrama ORDER BY nama ASC");
		// }else{
		// 	$data['asrama'] = $this->m_models->get_data("*","b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY id_asrama ASC");
		// }
		$data['tk'] = $this->m_models->getAll("b_tingkatan_kelas ORDER BY id_tk ASC");
		
		# ambil data kelompok halaqah
		$arraywhere=array('b_kelompok_halaqah.status'=>'1');	
		$kamar = $this->m_models->getJoin1where("b_kelompok_halaqah.nama as nama_kelompok_halaqah, b_asrama.id_asrama, b_kelompok_halaqah.status,b_kelompok_halaqah.*", "b_kelompok_halaqah", "b_asrama", "b_kelompok_halaqah.tingkatan_kelas=b_asrama.id_asrama", $arraywhere, "b_kelompok_halaqah.nama", "ASC");

		//$kamar = $this->m_models->getJoin1("b_kelompok_halaqah.nama as nama_kelompok_halaqah, b_asrama.id_asrama, b_kelompok_halaqah.*", "b_kelompok_halaqah", "b_asrama", "b_kelompok_halaqah.tingkatan_kelas=b_asrama.id_asrama", "b_kelompok_halaqah.nama", "ASC");
		$jumlah_kamar = 0;
		foreach ($kamar as $key) {
			$jumlah_kamar++;
			$d_kamar[$key->id_asrama][] = $key->nama;
			$d_id_kamar[$key->id_asrama][] = $key->id_kelompok_halaqah;
		}

		$data['kamar'] = $d_kamar;
		$data['id_kamar'] = $d_id_kamar;
		$data['jumlah_kamar'] = $jumlah_kamar;
		//----------------------------------------------------------------------------------------//
		//
		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('boarding/kelompok_halaqah_santri', $data); 

		$this->load->view('template/footer');
	}

	# fungsi mengambil data siswa kelas buat JS
	#getsiswa_kelas_quran
	public function getsiswa_kelompok_halaqah(){
		$sekolah=$this->input->get('kelas'); 
		
		# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$kode_sekolah = $exp[1].'%';
		$id_sekolah = str_replace("0", "", $kode_sekolah);
		$id_kelas = $exp[2];

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		
		# query data dari tabel rombel yang id sekolah dipilih dan id tahun akademik sedang aktif, join ke tabel siswa
		$arraywhere=array($tabel_rombel.".id_sekolah" => $id_sekolah, $tabel_rombel.".id_tahun" => $id_tahun, $tabel_rombel.".id_kelas" => $id_kelas);
		$data['siswa'] = $this->m_models->getJoin1where($tabel_siswa.".id_siswa, ".$tabel_siswa.".nis, ".$tabel_siswa.".nama_lengkap,".$tabel_rombel.".*", $tabel_rombel, $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arraywhere, "nama_lengkap", "ASC");
		# ambil data siswa yang sudah masuk kamar buat di disable di table santri yang di view
		$arr_siswa_kamar = array();
		$siswa_kamar = $this->m_models->getJoin1where("b_kelompok_halaqah_santri.id_siswa,".$tabel_rombel.".*", $tabel_rombel, 'b_kelompok_halaqah_santri', $tabel_rombel.".id_siswa="."b_kelompok_halaqah_santri.id_siswa", $arraywhere, "b_kelompok_halaqah_santri.id_siswa", "ASC");
		foreach ($siswa_kamar as $key) {
			$arr_siswa_kamar[] = $key->id_siswa;
		}

		$data['siswa_kamar'] = $arr_siswa_kamar;

		$data['siswa_kamar_hold'] = array();

		$this->load->view('boarding/siswa_kelas',$data);
		
	}

	# fungsi mengambil data santi buat JS
	#getsantri_kelas_quran
	public function getsantri_kelompok_halaqah(){
		$id_kamar=$this->input->get('kamar'); 
		
		$santri = $this->m_models->get_data("*", "b_kelompok_halaqah_santri", "WHERE id_kelompok_halaqah='$id_kamar' AND status='in'");

		foreach ($santri as $key) {
			$id_siswa = $key->id_siswa;
			$d_santri['id_siswa'][] = $id_siswa;
			$d_santri['id_kelompok_halaqah_santri'][] = $key->id_kelompok_halaqah_santri;

			$jenjang=db_siswa($id_siswa);

			$nama=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
			$d_santri['nama'][] = $nama;
			$nis=all("siswa_".$jenjang, "id_siswa", $id_siswa, "nis");
			$d_santri['nis'][] = $nis;
		}

		$data['jumlah_santri'] = count($santri);
		
		if (count($santri)!=NULL) {
			$data['santri'] = $d_santri;
		}

		$this->load->view('boarding/santri_kelompok_halaqah',$data);

	}

	function proses_kelompok_halaqah(){
		$proses = false;
		$simpan_masuk = $this->input->post('simpan_masuk');	
		$simpan_pindah = $this->input->post('simpan_pindah');
		$simpan_keluar = $this->input->post('simpan_keluar');	

		if ($simpan_masuk != null) {
			$siswa = $this->input->post('siswa');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_masuk = date_db($this->input->post('tanggal_masuk'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$siswa_pindahan = $this->input->post('siswa_pindahan');
			$kamar = $this->input->post('kamar');	
				

					
			if ($kamar != null) {
				# cari kapasitas kamar
				$data_kamar = $this->m_models->get_data("kapasitas", "b_kelompok_halaqah", "WHERE id_kelompok_halaqah='$kamar' ");
				$kapasitas = $data_kamar[0]->kapasitas;

				# cari isi kamar santri sekarang
				$isi_kamar = $this->m_models->getRows("b_kelompok_halaqah WHERE id_kelompok_halaqah='$kamar' AND status='in'");

				# htiung sisa kuota
				$kuota = $kapasitas - $isi_kamar;

				if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 
						$data = array(
							'id_siswa' => $siswa[$i], 
							'id_kelompok_halaqah' => $kamar, 
							'masuk' => $tanggal_masuk, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => $siswa_pindahan,
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kelompok_halaqah_santri');
					}
				}else{
				 	$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				}
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}

		}elseif ($simpan_pindah != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kelompok_halaqah_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_pindah = date_db($this->input->post('tanggal_pindah'));
			$tahun_akademik = $this->input->post('tahun_akademik');
			$kamar_pindah = $this->input->post('kamar_pindah');	

			if ($kamar_pindah != null) {
				# cari kapasitas kamar
				$data_kamar = $this->m_models->get_data("kapasitas", "b_kelompok_halaqah", "WHERE id_kelompok_halaqah='$kamar_pindah' ");
				$kapasitas = $data_kamar[0]->kapasitas;

				# cari isi kamar santri sekarang
				$isi_kamar = $this->m_models->getRows("b_kelompok_halaqah WHERE id_kelompok_halaqah='$kamar_pindah' AND status='in'");

				# htiung sisa kuota
				$kuota = $kapasitas - $isi_kamar;

				if ($jml_siswa <= $kuota) {
					for ($i=0;$i<$jml_siswa;$i++){ 
						$exp = explode("_", $siswa[$i]);
						$id_siswa = $exp[0];
						$id_kelompok_halaqah_santri = $exp[1];
						$data_update = array('pindah' => $tanggal_pindah, 'status' => 'out');
						$proses = $this->m_models->update_data($id_kelompok_halaqah_santri, 'id_kelompok_halaqah_santri' ,$data_update, 'b_kelompok_halaqah_santri');

						$data = array(
							'id_siswa' => $id_siswa, 
							'id_kelompok_halaqah' => $kamar_pindah, 
							'masuk' => $tanggal_pindah, 
							'keluar' => '0000-00-00', 
							'pindah' => '0000-00-00',
							'id_tahun' => $tahun_akademik,
							'siswa_pindahan' => '0',
							'status' => 'in' 
						);
						$proses = $this->m_models->save_data($data, 'b_kelompok_halaqah_santri');	
					}
				}else{
					$this->session->set_flashdata('gagal', 'Data gagal disimpan, jumlah santri yang dipilih melebihi kapasitas kamar.');
				}
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan, Kamar Tujuan tidak dipilih.');
			}
		}elseif ($simpan_keluar != null) {
			$siswa = $this->input->post('siswa');
		//	$id = $this->input->post('id_kelompok_halaqah_santri');
			$jml_siswa = count($this->input->post('siswa'));
			$tanggal_keluar = date_db($this->input->post('tanggal_keluar'));

			for ($i=0;$i<$jml_siswa;$i++){ 
				$exp = explode("_", $siswa[$i]);
				$id_siswa = $exp[0];
				$id_kelompok_halaqah_santri = $exp[1];

				$data = array('keluar' => $tanggal_keluar, 'status' => 'out' );
				$proses = $this->m_models->update_data($id_kelompok_halaqah_santri, 'id_kelompok_halaqah_santri' ,$data, 'b_kelompok_halaqah_santri');	
			}

		}

		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
		//	$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kelompok_halaqah_santri');
	
	}

	#kelas_quran
	function kelas_quran(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		$akses_pembinaan = $this->getAksesPembinaan($level_user);

		# ambil data kamar
		$arraywhere = array();
		$data['kamar'] = $this->m_models->getJoin1where("b_tingkatan_kelas.nama as nama_asrama, b_tingkatan_kelas.id_tk, b_kelas_quran.*", "b_kelas_quran", "b_tingkatan_kelas", "b_kelas_quran.tingkatan_kelas=b_tingkatan_kelas.id_tk", $arraywhere, "b_kelas_quran.id_kelas_quran", "ASC");
		# ambil data asrama
		$data['tingkatan_kelas'] = $this->m_models->getAll("b_tingkatan_kelas ORDER BY id_tk ASC");
		# tampilkan data ke view
		$this->load->view('boarding/kelas_quran', $data); 

		$this->load->view('template/footer');
	}

	function tambah_kelas_quran(){
		$nama = $this->input->post('nama', TRUE);
    //    $kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'tingkatan_kelas'  => $asrama,
		    'status'  => '1'
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_kelas_quran") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kelas_quran');
	}

	function edit_kelas_quran(){
		$id_kelas_quran = $this->input->post('id_kelas_quran', TRUE);
		$nama = $this->input->post('nama', TRUE);
        //$kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);

 		$data = array (
		    'nama' => $nama,
		    'tingkatan_kelas'  => $asrama
		);

		# proses simpan
		if ($this->m_models->update_data($id_kelas_quran, 'id_kelas_quran', $data, "b_kelas_quran") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/kelas_quran');
	}

	function hapus_kelas_quran(){
		$id_kelas_quran = $this->input->post('id_kelas_quran', TRUE);

		$data = array ('status' => '0');

		# proses hapus
		if ($this->m_models->update_data($id_kelas_quran, 'id_kelas_quran', $data, 'b_kelas_quran') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/kelas_quran');
	}

	#kelompok_halaqah
	function kelompok_halaqah(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];
		$akses_pembinaan = $this->getAksesPembinaan($level_user);

		# ambil data kamar
		$arraywhere = array('b_kelompok_halaqah.status' => '1');
		$data['ta']=$this->m_models->getAll("tahun_akademik");
		$data['kamar'] = $this->m_models->getJoin1where("b_tingkatan_kelas.nama as nama_asrama, b_tingkatan_kelas.id_tk, b_kelompok_halaqah.*", "b_kelompok_halaqah", "b_tingkatan_kelas", "b_kelompok_halaqah.tingkatan_kelas=b_tingkatan_kelas.id_tk", $arraywhere, "b_kelompok_halaqah.nama", "ASC");
		# ambil data asrama
		$data['tingkatan_kelas'] = $this->m_models->getAll("b_tingkatan_kelas ORDER BY id_tk ASC");

		# ambil data guru 
		$data['Guru']=$this->m_models->getAll("pegawai");
		# tampilkan data ke view
		$this->load->view('boarding/kelompok_halaqah', $data); 

		$this->load->view('template/footer');
	}

	function tambah_kelompok_halaqah(){
		$nama = $this->input->post('nama', TRUE);
        $kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);
        $nrp  = $this->input->post('nrp', TRUE);
        $jk  = $this->input->post('jk', TRUE);

        $tahun_akademik=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
        $id_tahun=$tahun_akademik[0]->id_tahun;


 		$data = array (
		    'nama' => $nama,
		    'kapasitas'  => $kapasitas,
		    'tingkatan_kelas'  => $asrama,
		    'nrp'  => $nrp,
		    'jk'=>$jk,
		    'id_tahun'=>$id_tahun,
		    'status' => '1'
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_kelompok_halaqah") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/kelompok_halaqah');
	}

	function edit_kelompok_halaqah(){
		$id_kelompok_halaqah = $this->input->post('id_kelompok_halaqah', TRUE);
		$nama = $this->input->post('nama', TRUE);
        $kapasitas  = $this->input->post('kapasitas', TRUE);
        $asrama  = $this->input->post('asrama', TRUE);
        $nrp  = $this->input->post('nrp', TRUE);


 		$data = array (
		    'nama' => $nama,
		    'kapasitas'  => $kapasitas,
		    'tingkatan_kelas'  => $asrama,
		    'nrp'  => $nrp

		);

		# proses simpan
		if ($this->m_models->update_data($id_kelompok_halaqah, 'id_kelompok_halaqah', $data, "b_kelompok_halaqah") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/kelompok_halaqah');
	}

	function hapus_kelompok_halaqah(){
		$id_kelompok_halaqah = $this->input->post('id_kelompok_halaqah', TRUE);

		$data = array ('status' => '0');

		# proses hapus
		if ($this->m_models->update_data($id_kelompok_halaqah, 'id_kelompok_halaqah', $data, 'b_kelompok_halaqah') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/kelompok_halaqah');
	}

	# UPDATE SANTRI

	// function getPickupUpdateSantri($nik, ){
	// 	$data_pickup= array();
	// 	$pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nik='$nik' AND mulai='$tanggal_update_sebelumnya' AND laporan='$jenis_laporan_sebelumnya'");
	// 	foreach ($histori as $key) {
	// 		$data_histori['keterangan'] = $key->keterangan;
	// 		$data_histori['id_penyakit'] = $key->id_penyakit;
	// 		$data_histori['penanganan'] = $key->penanganan;
	// 		$data_histori['tindak_lanjut'] = $key->tindak_lanjut;
	// 	}
	// }

	function CekWaktuUpdate($time){
		$waktu_update = $this->m_models->getAll("b_waktu_update_santri");
		$waktu_mulai_pagi = (int) str_replace(":", "", $waktu_update[0]->waktu_mulai);
		$waktu_berakhir_pagi = (int) str_replace(":", "", $waktu_update[0]->waktu_berakhir);
		$waktu_mulai_malam = (int) str_replace(":", "", $waktu_update[1]->waktu_mulai);
		$waktu_berakhir_malam = (int) str_replace(":", "", $waktu_update[1]->waktu_berakhir);

		$time = (int) str_replace(":", "", $time);
		
		if ($time >= $waktu_mulai_pagi && $time <= $waktu_berakhir_pagi) {
			$waktu['is_waktu_update'] = TRUE;
			$waktu['laporan_update'] = 'Pagi';
		}elseif($time >= $waktu_mulai_malam && $time <= $waktu_berakhir_malam){
			$waktu['is_waktu_update'] = TRUE;
			$waktu['laporan_update'] = 'Malam';
		}else{
			$waktu['is_waktu_update'] = FALSE;
		}

		return $waktu;
	}

	#entri_kondisi_santrit
	function entri_kondisi_santri(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$kelas = $this->getKelasMusyrifah($nrp);

		/* jika dibuat buka pick up tanggal entri
		* misal kita panggil data pickup dari database dengan memanggil fungsi getPickUp()
		* nanti keluarnya tanggal untuk dimasukan ke tanggal_update entri
		* $tanggal_update[] = date('j M Y').' - Pagi'; 
		* $tanggal_update[] = '1 Dec 2018 - Pagi'; 
		*/
	
		# waktu entri
		$waktu = date("H:i:s");
		$waktu_sekarang = date("Y-m-d H:i:s");

		# cari data apakah ada yg harus di pickup
		$data_pickup= array();
		$pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nama='update_santri' AND nik='$nrp' AND jenis='tanggal' AND mulai<='$waktu_sekarang' AND berakhir>='$waktu_sekarang'");
		foreach ($pickup as $key) {
			$data_pickup['tanggal'] = date('j M Y', strtotime($key->nilai1));
			$data_pickup['laporan'] = $key->nilai2;
		}

		# cek apakah waktunya update, kalau ya maka ini yang utama, yg pickup ga bakalan dimunculin
		$waktu_update = $this->CekWaktuUpdate($waktu);

		if ($waktu_update['is_waktu_update'] === TRUE) {
			$data['jenis_laporan'] = $waktu_update['laporan_update'];
			$data['tanggal'] = date('j M Y');
			$data['waktu'] = '';

			# cek apakah sudah entri hadir semua di tabel b_update_santri_full, kalo ada form ditutup
			$hadir_semua = false;
			$tanggal_sekarang = date("Y-m-d");
			$update_santri_full = $this->m_models->get_data("musyrifah, p.nama", "b_update_santri_full u", "JOIN pegawai p ON u.musyrifah=p.nrp WHERE id_kelas='$kelas' AND tanggal_update='$tanggal_sekarang' AND laporan='$waktu_update[laporan_update]' ");
			foreach ($update_santri_full as $key) {
				$hadir_semua = true;
				$nama_musyrifah = $key->nama;
			}

			if ($hadir_semua == true) {
				$this->session->set_flashdata('cant_entri', 'Data sudah di entri hadir semua. <i> Updated by <b>'.$nama_musyrifah.'</b></i>');
			}else{
				# cek apakah sudah ada inputan hari ini ( berarti hadir semua false ), maka tombol hadir semua di hide
				$tidak_hadir = false;
				$update_santri = $this->m_models->get_data("id_siswa", "b_update_santri", "WHERE id_kelas='$kelas' AND tanggal='$tanggal_sekarang' AND laporan='$waktu_update[laporan_update]' ");
				foreach ($update_santri as $key) {
					$tidak_hadir = true;
				}
				$data['tidak_hadir'] = $tidak_hadir;

				$santri = $this->getSiswaKelas($kelas, 'update_santri', $data['tanggal'], $data['jenis_laporan']);
				# kirim data santri sekelas 
				$data['santri'] = $santri;
				$data['id_kelas'] = $kelas;
			}

		}elseif(isset($data_pickup['tanggal'])){
			$data['jenis_laporan'] = $data_pickup['laporan'];
			$data['tanggal'] = $data_pickup['tanggal'];
			$data['waktu'] = '';

			# cek apakah sudah entri hadir semua di tabel b_update_santri_full, kalo ada form ditutup
			$hadir_semua = false;
			$tanggal_sekarang = date('Y-m-d', strtotime($data['tanggal']));
			$update_santri_full = $this->m_models->get_data("musyrifah, p.nama", "b_update_santri_full u", "JOIN pegawai p ON u.musyrifah=p.nrp WHERE id_kelas='$kelas' AND tanggal_update='$tanggal_sekarang' AND laporan='$waktu_update[laporan_update]' ");
			foreach ($update_santri_full as $key) {
				$hadir_semua = true;
				$nama_musyrifah = $key->nama;
			}

			if ($hadir_semua == true) {
				$this->session->set_flashdata('cant_entri', 'Data sudah di entri hadir semua. <i> Updated by <b>'.$nama_musyrifah.'</b></i>');
			}else{
				# cek apakah sudah ada inputan hari ini ( berarti hadir semua false ), maka tombol hadir semua di hide
				$tidak_hadir = false;
				$update_santri = $this->m_models->get_data("id_siswa", "b_update_santri", "WHERE id_kelas='$kelas' AND tanggal='$tanggal_sekarang' AND laporan='$data[jenis_laporan]' ");
				foreach ($update_santri as $key) {
					$tidak_hadir = true;
				}
				$data['tidak_hadir'] = $tidak_hadir;

				$santri = $this->getSiswaKelas($kelas, 'update_santri', $data[tanggal], $data[jenis_laporan]);
				# kirim data santri sekelas 
				$data['santri'] = $santri;
				$data['id_kelas'] = $kelas;	
			}		
		}else{
			$this->session->set_flashdata('cant_entri', 'Belum memasuki waktu entri data.');
		}

		# tampilkan data ke view
		$this->load->view('boarding/entri_kondisi_santri', $data); 

		$this->load->view('template/footer');		
	}


	#entri_kondisi_santrit
	function entri_kondisi_santri_adum(){
		$this->load->view('template/header');

		$data['tanggal'] = date('j M Y');

		$id_tahun = $this->getTahunAkademik(date("Y-m-d"));
		$data['kelas'] = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun'  ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");

		# tampilkan data ke view
		$this->load->view('boarding/entri_kondisi_santri_adum', $data); 

		$this->load->view('template/footer');		
	}

	public function getFormEntriAdum(){
		$kelas = $this->input->get('id_kelas'); 
		$tanggal = $this->input->get('tanggal'); 

		if ($kelas != NULL AND $tanggal != NULL) {
			$exp = explode("-", $tanggal);
			$tanggal_laporan = date('Y-m-d', strtotime(trim($exp[0])));
			$jenis_laporan = trim($exp[1]);

			$data['tanggal'] = $tanggal_laporan;
			$data['jenis_laporan'] = $jenis_laporan;
			$data['waktu'] = '';

			# cek apakah sudah entri hadir semua di tabel b_update_santri_full, kalo ada form ditutup
			$hadir_semua = false;
			$update_santri_full = $this->m_models->get_data("musyrifah, p.nama", "b_update_santri_full u", "JOIN pegawai p ON u.musyrifah=p.nrp WHERE id_kelas='$kelas' AND tanggal_update='$tanggal_laporan' ");
			foreach ($update_santri_full as $key) {
				$hadir_semua = true;
				$nama_musyrifah = $key->nama;
			}

			if ($hadir_semua == true) {
				$this->session->set_flashdata('cant_entri', 'Data sudah di entri hadir semua. <i> Updated by <b>'.$nama_musyrifah.'</b></i>');
			}else{
				# cek apakah sudah ada inputan hari ini ( berarti hadir semua false ), maka tombol hadir semua di hide
				$tidak_hadir = false;
				$update_santri = $this->m_models->get_data("id_siswa", "b_update_santri", "WHERE id_kelas='$kelas' AND tanggal='$tanggal_laporan' AND laporan='$jenis_laporan' ");
				foreach ($update_santri as $key) {
					$tidak_hadir = true;
				}
				$data['tidak_hadir'] = $tidak_hadir;

				$santri = $this->getSiswaKelas($kelas, 'update_santri', $data['tanggal'], $data['jenis_laporan']);
				# kirim data santri sekelas 
				$data['santri'] = $santri;
				$data['id_kelas'] = $kelas;
			}			

			$this->load->view('boarding/f_entri_kondisi_santri_adum', $data);
		}else{
			$this->session->set_flashdata('info', 'Tangal entri belum dipilih.');
			$this->load->view('boarding/notification');

		}
		
	}	

	# fungsi mengambil form sakit buat JS
	#getFormSakit
	public function getFormSakit(){
		$id_siswa = $this->input->get('siswa'); 
		$tanggal = $this->input->get('tanggal'); 

		$exp = explode("-", $tanggal);
		$tanggal_laporan = date('Y-m-d', strtotime(trim($exp[0])));
		$jenis_laporan = trim($exp[1]);

		# mencari histori sakit sebelumnya
		if ($jenis_laporan == 'Pagi') {
			$jenis_laporan_sebelumnya = 'Malam';
			$tanggal_update_sebelumnya = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_laporan)));
		}elseif($jenis_laporan == 'Malam'){
			$jenis_laporan_sebelumnya = 'Pagi';
			$tanggal_update_sebelumnya = $tanggal_laporan;
		}

		$data_histori = array();
		$histori = $this->m_models->get_data("*", "b_update_santri", "WHERE id_siswa='$id_siswa' AND tanggal='$tanggal_update_sebelumnya' AND laporan='$jenis_laporan_sebelumnya'");
		foreach ($histori as $key) {
			$data_histori['keterangan'] = $key->keterangan;
			$data_histori['id_penyakit'] = $key->id_penyakit;
			$data_histori['penanganan'] = $key->penanganan;
			$data_histori['tindak_lanjut'] = $key->tindak_lanjut;
		}

		$data['histori'] = $data_histori;

		# mengambil data kamar siswa
		$id_kamar = 0;
		$kamar = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$id_siswa' AND status='in' ");
		foreach ($kamar as $key) {
			$id_kamar = $key->id_kamar;
		}		
		$data['id_kamar'] = $id_kamar;

		# mengambil data penyakit
		$data['penyakit'] = $this->m_models->get_data("id_penyakit, nama_penyakit", "penyakit", "WHERE status='ON' ORDER BY nama_penyakit ");

		$this->load->view('boarding/f_kondisi_santri_sakit', $data);
		
	}

	#getFormPulang
	public function getFormPulang(){
		$id_siswa = $this->input->get('siswa'); 
		$tanggal = $this->input->get('tanggal'); 

		$exp = explode("-", $tanggal);
		$tanggal_laporan = date('Y-m-d', strtotime(trim($exp[0])));
		$jenis_laporan = trim($exp[1]);

		# mencari histori sakit sebelumnya
		if ($jenis_laporan == 'Pagi') {
			$jenis_laporan_sebelumnya = 'Malam';
			$tanggal_update_sebelumnya = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_laporan)));
		}elseif($jenis_laporan == 'Malam'){
			$jenis_laporan_sebelumnya = 'Pagi';
			$tanggal_update_sebelumnya = $tanggal_laporan;
		}

		$data_histori = array();
		$histori = $this->m_models->get_data("*", "b_update_santri", "WHERE id_siswa='$id_siswa' AND tanggal='$tanggal_update_sebelumnya' AND laporan='$jenis_laporan_sebelumnya'");
		foreach ($histori as $key) {
			$data_histori['keterangan'] = $key->keterangan;
		}

		$data['histori'] = $data_histori;

		# mengambil data kamar siswa
		$id_kamar = 0;
		$kamar = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$id_siswa' AND status='in' ");
		foreach ($kamar as $key) {
			$id_kamar = $key->id_kamar;
		}		
		$data['id_kamar'] = $id_kamar;

		$this->load->view('boarding/f_kondisi_santri_pulang', $data);
		
	}

	public function simpan_kondisi_santri(){
		$id_siswa = $this->input->post('siswa', TRUE);
        $id_kelas = $this->input->post('id_kelas', TRUE);
        $id_kamar = $this->input->post('id_kamar', TRUE);
		$musyrifah = $this->session->userdata['nrp'];
		$tanggal = $this->input->post('tanggal', TRUE);
		$waktu = $this->input->post('waktu', TRUE);
		$laporan = $this->input->post('laporan', TRUE);
		$is_pulang = $this->input->post('is_pulang', TRUE);
		$is_sakit = $this->input->post('is_sakit', TRUE);
		$in_asrama = '0';
		$id_penyakit = $this->input->post('id_penyakit', TRUE);
		$keterangan = $this->input->post('keluhan', TRUE);
		$penanganan = $this->input->post('penanganan', TRUE);
		$tindak_lanjut = $this->input->post('tindak_lanjut', TRUE);
		$created_by = $this->session->userdata['nrp'];
		$updated_by = '';
		$created_at = date('Y-m-d H:i:s');
		$updated_at = '';
		$is_adum = $this->input->post('is_adum', TRUE);

		# untuk menentukan in_asrama jika di Klinik DT maka dianggap hadir di asrama
		if ($tindak_lanjut == 'Klinik DT') {
			$in_asrama = '1';
		}

		# jika waktu kosong maka diisi waktu sekarang
		if ($waktu == '') {
			$waktu = date('H:i:s');
		}

 		$data = array (
		    'id_update_santri' => '',
		    'id_siswa'  => $id_siswa,
		    'id_kelas'  => $id_kelas,
		    'musyrifah' => $musyrifah,
		    'tanggal' => $tanggal,
		    'waktu' => $waktu,
		    'laporan' => $laporan,
		    'is_pulang' => $is_pulang,
		    'is_sakit' => $is_sakit,
		    'in_asrama' => $in_asrama,
		    'id_penyakit' => $id_penyakit,
		    'keterangan' => clearDoubleSpace($keterangan),
		    'penanganan' => clearDoubleSpace($penanganan),
		    'tindak_lanjut' => $tindak_lanjut,
		    'created_by' => $created_by,
		    'updated_by' => $updated_by,
		    'created_at' => $created_at,
		    'updated_at' => $updated_at
		);

		# proses simpan
		if ($this->m_models->save_data($data,"b_update_santri") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		if ($is_adum == 'yess') {
			redirect('boarding/entri_kondisi_santri_adum');
		}else{
			redirect('boarding/entri_kondisi_santri');
		}
				
	}

	function hapus_update_santri(){
		$id_update_santri = $this->input->post('id_update_santri', TRUE);

		# proses hapus
		if ($this->m_models->delete_data($id_update_santri, 'id_update_santri', 'b_update_santri') == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}

		redirect('boarding/data_kondisi_santri');
	}

	function update_santri_full(){
		$nrp = $this->session->userdata['nrp'];
		$id_kelas = $this->getKelasMusyrifah($nrp);
		$tanggal = $this->input->get('tanggal');

		$exp = explode("-", $tanggal);
		$tanggal_laporan = date('Y-m-d', strtotime(trim($exp[0])));
		$jenis_laporan = trim($exp[1]);

 		$data = array (
		    'id' => '',
		    'id_kelas'  => $id_kelas,
		    'tanggal_update'  => $tanggal_laporan,
		    'waktu_update'  => date('H:i:s'),
		    'laporan'  => $jenis_laporan,
		    'musyrifah' => $nrp
		);

		# proses simpan
		$this->m_models->save_data($data, "b_update_santri_full");
	}

	#data_kondisi_santri
	function data_kondisi_santri(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$data['nrp_login'] = $nrp;
		$data['id_jabatan'] = $this->m_models->getSession($nrp, "id_jabatan");

		if ($this->input->post('tanggal') != NULL) {

			$tanggal_update = to_Ymd($this->input->post('tanggal', TRUE));
			$laporan_update = $this->input->post('laporan', TRUE);

			# mencari tahun akademik yang sedang aktif
			$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE tanggal_mulai<='$tanggal_update' AND tanggal_selesai>='$tanggal_update' ");
			$id_tahun = $tahun_akademik[0]->id_tahun;

		}else{
		
			# mencari tahun akademik yang sedang aktif
			$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
			$id_tahun = $tahun_akademik[0]->id_tahun;

			# mencari data periode laporan yang akan di load
			$waktu = (int) date("His"); // waktu online membuka fungsi ini
			# ambil data update santri
			$waktu_update = $this->m_models->getAll("b_waktu_update_santri");
			$waktu_mulai_pagi = (int) str_replace(":", "", $waktu_update[0]->waktu_mulai);
			$waktu_mulai_malam = (int) str_replace(":", "", $waktu_update[1]->waktu_mulai);

			# jika waktu sekarang kurang dari waktu mulai pagi, misal waktu mulai jam 3 ini baru jam 2 maka data update diambil laporan malam hari sebelumnya
			if ($waktu < $waktu_mulai_pagi) {
				$tanggal_update = date('Y-m-d', strtotime("-1 day", date('Y-m-d')));
				$laporan_update = "Malam";
			}elseif($waktu >= $waktu_mulai_pagi && $waktu <= $waktu_mulai_malam){
				$tanggal_update = date('Y-m-d');
				$laporan_update = "Pagi";
			}elseif($waktu >= $waktu_mulai_malam){
				$tanggal_update = date('Y-m-d');
				$laporan_update = "Malam";		
			}

		}

		# mengambil update santri tanggal sekarang
		# dengan full data detail
		$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
		$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);
		$update['total_santri'][1] = $total_santri;
		$update['santri_pulang'][1] = $update_santri['santri_pulang'];
		$update['persen_santri_pulang'][1] = ($update_santri['santri_pulang'] / $total_santri) * 100;
		$update['santri_diasrama'][1] = $total_santri - $update_santri['santri_pulang'];
		$update['persen_santri_diasrama'][1] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
		$update['tanggal_update'][1] = $tanggal_update;
		$update['laporan_update'][1] = $laporan_update;
		$update['santri_sakit'][1] = $update_santri['santri_sakit'];

		# ambil data detail santri pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '0'
		);
		$data['detail_santri_pulang'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		# ambil data detail santri sakit di asrama
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '1'
		);
		$data['detail_santri_diasrama'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		# mengambil update santri tanggal kemarin
		# dengan full data detail
		$tanggal_update = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_update)));
		$laporan_update = "Malam";
		$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
		$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);
		$update['total_santri'][2] = $total_santri;
		$update['santri_pulang'][2] = $update_santri['santri_pulang'];
		$update['persen_santri_pulang'][2] = ($update_santri['santri_pulang'] / $total_santri) * 100;
		$update['santri_diasrama'][2] = $total_santri - $update_santri['santri_pulang'];
		$update['persen_santri_diasrama'][2] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
		$update['tanggal_update'][2] = $tanggal_update;
		$update['laporan_update'][2] = $laporan_update;
		$update['santri_sakit'][2] = $update_santri['santri_sakit'];

		# ambil data detail santri pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '0'
		);
		$data['detail_santri_pulang_kemarin'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, kelas.nama_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		# ambil data detail santri sakit di asrama
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '1'
		);
		$data['detail_santri_diasrama_kemarin'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, kelas.nama_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");


		for ($i=1; $i<=5 ; $i++) { 
			$idx = $i+2;
			$tanggal_update = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_update)));
			$laporan_update = "Malam";
			$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
			$id_tahun = $this->getTahunAkademik($tanggal_update);
			$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);
			$update['total_santri'][$idx] = $total_santri;
			$update['santri_pulang'][$idx] = $update_santri['santri_pulang'];
			$update['santri_sakit'][$idx] = $update_santri['santri_sakit'];
			$update['persen_santri_pulang'][$idx] = ($update_santri['santri_pulang'] / $total_santri) * 100;
			$update['santri_diasrama'][$idx] = $total_santri - $update_santri['santri_pulang'];
			$update['persen_santri_diasrama'][$idx] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
			$update['tanggal_update'][$idx] = $tanggal_update;
			$update['laporan_update'][$idx] = $laporan_update;		
		}

		$data['update_santri'] = $update;

		# mencari data kelas yg belum update
		# mencari data musyrifah dulu
		$nrp_ses=$this->session->userdata['nrp'];
		$d_pegawai = $this->m_models->get_data("nrp", "pegawai", "WHERE nrp='$nrp_ses'");
		foreach ($d_pegawai as $key) {
			$pegawai[$key->nrp] = $key->nama; 
		}

		$tanggal_update = date('Y-m-d', strtotime("+5 day", strtotime($tanggal_update)));
		for ($i=0; $i<=1 ; $i++) { 
			$tanggal_update_on = date('Y-m-d', strtotime("+".$i." day", strtotime($tanggal_update)));
			$id_tahun = $this->getTahunAkademik($tanggal_update_on);
			# laporan pagi
			$kelas = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun' AND id_kelas NOT IN (SELECT id_kelas FROM b_update_santri WHERE tanggal='$tanggal_update_on' AND laporan='Pagi') AND id_kelas NOT IN (SELECT id_kelas FROM b_update_santri_full WHERE tanggal_update='$tanggal_update_on' AND laporan='Pagi') ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC ");
			$a = 0;
			$belum_update_pagi = array();
			foreach ($kelas as $key) {
				$belum_update_pagi['kelas'][$a] = $key->nama_kelas;

				$musyrifah = $this->m_models->get_data("nrp_musyrif, nrp_musyrif2", "kelas", "WHERE id_kelas='$key->id_kelas' AND id_tahun='$id_tahun'");

				$musyrifah1 = "";
				$musyrifah2 = "";
				if (isset($musyrifah[0]->nrp_musyrif)) {
					$musyrifah1 = $pegawai[$musyrifah[0]->nrp_musyrif];
					$musyrifah2 = $pegawai[$musyrifah[0]->nrp_musyrif2];
				}

				$belum_update_pagi['musyrifah1'][$a] = $musyrifah1;
				$belum_update_pagi['musyrifah2'][$a] = $musyrifah2;
				$a++;
			}
			# laporan Malam
			$kelas = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun' AND id_kelas NOT IN (SELECT id_kelas FROM b_update_santri WHERE tanggal='$tanggal_update_on' AND laporan='Malam') AND id_kelas NOT IN (SELECT id_kelas FROM b_update_santri_full WHERE tanggal_update='$tanggal_update_on' AND laporan='Malam') ORDER BY nama_kelas ASC ");
			$a = 0;
			$belum_update_malam = array();
			foreach ($kelas as $key) {
				$belum_update_malam['kelas'][$a] = $key->nama_kelas;

				$musyrifah = $this->m_models->get_data("nrp_musyrif, nrp_musyrif2", "kelas", "WHERE id_kelas='$key->id_kelas' AND id_tahun='$id_tahun'");

				$musyrifah1 = "";
				$musyrifah2 = "";
				if (isset($musyrifah[0]->nrp_musyrif)) {
					$musyrifah1 = $pegawai[$musyrifah[0]->nrp_musyrif];
					$musyrifah2 = $pegawai[$musyrifah[0]->nrp_musyrif2];
				}

				$belum_update_malam['musyrifah1'][$a] = $musyrifah1;
				$belum_update_malam['musyrifah2'][$a] = $musyrifah2;
				$a++;
			}

			//$belum_update[$tanggal_update_on]['Pagi'] = $belum_update_pagi;
			//$belum_update[$tanggal_update_on]['Malam'] = $belum_update_malam;

			$arr_belum_update_pagi[$tanggal_update_on] = $belum_update_pagi;
			$arr_belum_update_malam[$tanggal_update_on] = $belum_update_malam;

			$a++;
		}

		//$data['belum_update'] = $belum_update;
		$data['belum_update_pagi'] = $arr_belum_update_pagi;
		$data['belum_update_malam'] = $arr_belum_update_malam;


		# tampilkan data ke view
		$this->load->view('boarding/data_kondisi_santri', $data); 

		$this->load->view('template/footer');		
	}

	function GetUpdateSantri($tanggal_cari, $laporan_update){
		# mengabil santri pulang yang sakit pulang atau yang pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_cari,
			'b_update_santri.laporan <=' => $laporan_update,
			'b_update_santri.in_asrama' => '0'
		);
		$santri_pulang = $this->m_models->getRowsAWhere("id_siswa", "b_update_santri", $arraywhere, "id_siswa", "ASC");	

		# mengambil data santri yang sakit tapi masih di asrama
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_cari,
			'b_update_santri.laporan <=' => $laporan_update,
			'b_update_santri.in_asrama' => '1',
			'b_update_santri.is_sakit' => '1'
		);
		$santri_sakit_diasrama = $this->m_models->getRowsAWhere("id_siswa", "b_update_santri", $arraywhere, "id_siswa", "ASC");	
		# mengambil data semua yang sakit, diasrama/pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_cari,
			'b_update_santri.laporan <=' => $laporan_update,
			'b_update_santri.is_sakit' => '1'
		);
		$santri_sakit= $this->m_models->getRowsAWhere("id_siswa", "b_update_santri", $arraywhere, "id_siswa", "ASC");

		$update_santri['santri_pulang'] = $santri_pulang;
		$update_santri['santri_sakit_diasrama'] = $santri_sakit_diasrama;
		$update_santri['santri_sakit'] = $santri_sakit;

		return $update_santri;
	}

	#JumlahSantriPerTanggal
	function JumlahSantriPerTanggal($tanggal_cari, $tahun_akademik){
		# cari jumlah santri baru yang masuk, yang siswa_pindah false
		$arraywhere = array(
			'b_kamar_santri.siswa_pindahan' => '0', 
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.masuk <=' => $tanggal_cari
		);
		$santri_baru = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere, "id_siswa", "ASC");

		# cari jumlah santri yang masuk pindahan sampai akhir bulan tgl cari
		$arraywhere2 = array(
			'b_kamar_santri.siswa_pindahan' => '1', 
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.masuk <=' => $tanggal_cari
		);
		$santri_pindahan = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere2, "id_siswa", "ASC");		

		# cari jumlah santri yang keluar sampai akhir bulan tgl cari
		$arraywhere3 = array(
			'b_kamar_santri.id_tahun' => $tahun_akademik,
			'b_kamar_santri.keluar !=' => '0000-00-00',
			'b_kamar_santri.keluar <=' => $tanggal_cari
		);
		$santri_keluar = $this->m_models->getRowsAWhere("id_siswa", "b_kamar_santri", $arraywhere3, "id_siswa", "ASC");

		# hitung santri aktif pada bulan cari
		$jumlah_santri = $santri_baru + $santri_pindahan - $santri_keluar;
		return $jumlah_santri;
	}

	function print_kehadiran_santri($tanggal, $laporan){

		$tanggal_update = $tanggal;
		$laporan_update = $laporan;

		# mencari tahun akademik yang sedang aktif
		$tahun_akademik = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE tanggal_mulai<='$tanggal_update' AND tanggal_selesai>='$tanggal_update' ");
		$id_tahun = $tahun_akademik[0]->id_tahun;

	
		# mengambil update santri tanggal sekarang
		# dengan full data detail
		$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
		$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);
		$update['total_santri'][1] = $total_santri;
		$update['santri_pulang'][1] = $update_santri['santri_pulang'];
		$update['persen_santri_pulang'][1] = ($update_santri['santri_pulang'] / $total_santri) * 100;
		$update['santri_diasrama'][1] = $total_santri - $update_santri['santri_pulang'];
		$update['persen_santri_diasrama'][1] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
		$update['tanggal_update'][1] = $tanggal_update;
		$update['laporan_update'][1] = $laporan_update;
		$update['santri_sakit'][1] = $update_santri['santri_sakit'];

		# ambil data detail santri pulang
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '0'
		);
		$data['detail_santri_pulang'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas, kelas.id_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		# ambil data detail santri sakit di asrama
		$arraywhere = array(
			'b_update_santri.tanggal' => $tanggal_update, 
			'b_update_santri.laporan' => $laporan_update,
			'b_update_santri.in_asrama' => '1'
		);
		$data['detail_santri_diasrama'] = $this->m_models->getJoin2Awhere("siswa_sma.nama_lengkap, b_update_santri.keterangan, b_update_santri.is_sakit, b_update_santri.id_update_santri, b_update_santri.musyrifah, kelas.nama_kelas, kelas.id_kelas", "b_update_santri", "siswa_sma", "b_update_santri.id_siswa=siswa_sma.id_siswa", "kelas", "b_update_santri.id_kelas=kelas.id_kelas", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		$data['tanggal'] = $tanggal_update;

		$data['boarding'] = $this;

		$this->load->library('pdf');
		$this->pdf->setPaper('A4', 'potrait');
	   	$this->pdf->load_view('boarding/kehadiran_santri_pdf', $data);
	   	$this->pdf->render();

	   	$this->pdf->stream("kehadiran-santri.pdf", array('Attachment'=>0));

	}

	function getMusyrifKelas($kelas, $tanggal){
		$id_tahun = $this->getTahunAkademik($tanggal);

		$musyrifah1 = $this->m_models->get_data("pegawai.nama", "kelas", "JOIN pegawai ON kelas.nrp_musyrif=pegawai.nrp  WHERE kelas.id_kelas='$kelas' AND kelas.id_tahun='$id_tahun'");
		$musyrifah2 = $this->m_models->get_data("pegawai.nama", "kelas", "JOIN pegawai ON kelas.nrp_musyrif2=pegawai.nrp  WHERE kelas.id_kelas='$kelas' AND kelas.id_tahun='$id_tahun'");

		return $musyrifah1[0]->nama.' dan '.$musyrifah2[0]->nama;		
	}

	#checklist_aktivitas
	function checklist_aktivitas(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
	
		# waktu entri
		$tanggal = date("Y-m-d");
		$waktu_sekarang = date("Y-m-d H:i:s");

		# waktu entri buat cek masih bisa atau tidak
		$jam = (int) date("Hi");

		if ( $jam < 2200 ) {

			# cari data apakah ada yg harus di pickup
			$data_pickup= array();
			$pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nama='checklist_aktivitas' AND nik='$nrp' AND jenis='tanggal' AND mulai<='$waktu_sekarang' AND berakhir>='$waktu_sekarang'");
			foreach ($pickup as $key) {
				$data_pickup['tanggal'] = date('j M Y', strtotime($key->nilai1));
			}

			# cek apakah ada pickup, kalo ada maka dahulukan
			if(isset($data_pickup['tanggal'])){
				$data['tanggal'] = $data_pickup['tanggal'];
				$tanggal = date('Y-m-d', strtotime($data['tanggal']));

				# cek apakah data sudah di isi belum, kalo belumada maka isi dulu datanya
				$laporan_checklist = $this->m_models->getRows("b_checklist_musyrifah WHERE musyrifah='$nrp' AND tanggal='$tanggal' ");
				if ($laporan_checklist == 0) {
					$aktivitas = $this->m_models->get_data("*", "b_aktivitas_musyrifah", "ORDER by no_urut ASC");
					foreach ($aktivitas as $key) {
						$var = 'act_' . $key->id_aktivitas;
						$var2 = 'ket_' . $key->id_aktivitas;
						$data_save[$var] = 0;
						$data_save[$var2] = '';
					}

					$data_save['id_checklist'] = '';
					$data_save['musyrifah'] = $nrp;
					$data_save['tanggal'] = $tanggal;
					$data_save['total'] = 0;
					$data_save['updated_at'] = $waktu_sekarang;

					$this->m_models->save_data($data_save, "b_checklist_musyrifah");
				}

				$data['checklist'] = $this->m_models->get_data("*", "b_checklist_musyrifah", "WHERE musyrifah='$nrp' AND tanggal='$tanggal'");
				$data['aktivitas'] = $this->m_models->get_data("*", "b_aktivitas_musyrifah", "WHERE is_on='1' ORDER by no_urut ASC");
		
			}else{
				$data['tanggal'] = date('j M Y');

				# cek apakah data sudah di isi belum, kalo belumada maka isi dulu datanya
				$laporan_checklist = $this->m_models->getRows("b_checklist_musyrifah WHERE musyrifah='$nrp' AND tanggal='$tanggal' ");
				if ($laporan_checklist == 0) {
					$aktivitas = $this->m_models->get_data("*", "b_aktivitas_musyrifah", "ORDER by no_urut ASC");
					foreach ($aktivitas as $key) {
						$var = 'act_' . $key->id_aktivitas;
						$var2 = 'ket_' . $key->id_aktivitas;
						$data_save[$var] = 0;
						$data_save[$var2] = '';
					}

					$data_save['id_checklist'] = '';
					$data_save['musyrifah'] = $nrp;
					$data_save['tanggal'] = $tanggal;
					$data_save['total'] = 0;
					$data_save['updated_at'] = $waktu_sekarang;

					$this->m_models->save_data($data_save, "b_checklist_musyrifah");
				}

				$data['checklist'] = $this->m_models->get_data("*", "b_checklist_musyrifah", "WHERE musyrifah='$nrp' AND tanggal='$tanggal'");
				$data['aktivitas'] = $this->m_models->get_data("*", "b_aktivitas_musyrifah", "WHERE is_on='1' ORDER by no_urut ASC");

			}

			# tampilkan data ke view
			$this->load->view('boarding/checklist_aktivitas', $data); 

		}else{

			$this->session->set_flashdata('info', 'Waktu entri telah ditutup.');
			$this->load->view('boarding/notification'); 

		}

		$this->load->view('template/footer');		
	}

	function simpan_checklist_aktivitas(){
		// $posted  = $this->input->post(); 
		// var_dump($posted);

		$aktivitas = $this->m_models->get_data("*", "b_aktivitas_musyrifah", "WHERE is_on='1' ORDER by no_urut ASC");
		# masukan data ke array buat disimpan sekaligus
		foreach ($aktivitas as $key) {
			$var = 'act_' . $key->id_aktivitas;
			$var2 = 'ket_' . $key->id_aktivitas;
			$data[$var] = $this->input->post($var, TRUE);
			$data[$var2] = $this->input->post($var2, TRUE);
		}

		$waktu = date("Y-m-d H:i:s");

		$data['total'] = $this->input->post('total', TRUE);
		$data['updated_at'] = $waktu;
		$id_checklist = $this->input->post('id_checklist', TRUE);

		# proses update ke tabel checklist
		if ($this->m_models->update_data($id_checklist, "id_checklist", $data, "b_checklist_musyrifah") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		# tampilkan data ke view
		$this->load->view('boarding/notification', $data); 
	}

	#data_checklist
	function data_checklist(){
		$this->load->view('template/header');

		$this->load->view('boarding/data_checklist', $data); 

		$this->load->view('template/footer');
	}

	#data_checklist
	function data_checklist_musyrifah(){
		$bulan = $this->input->post('bln', TRUE);
		$tahun = $this->input->post('thn', TRUE);
		
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;

		$data['tanggal_akhir'] = date("t", strtotime('01-'.$bulan.'-'.$tahun));

		# mencari data musyrifah yang sudah isi checklist
		$thnbln = $tahun.'-'.$bulan;
		$data['musyrifah'] = $this->m_models->get_data("pegawai.nrp, pegawai.nama, b_checklist_musyrifah.tanggal", "b_checklist_musyrifah", "JOIN pegawai ON b_checklist_musyrifah.musyrifah=pegawai.nrp WHERE tanggal like '$thnbln%' GROUP BY musyrifah ORDER by pegawai.nama ASC");
		# ambil semua nilai aktivitas di periode cari
		$nilai = array();
		$total_nilai = $this->m_models->get_data("musyrifah, tanggal, total", "b_checklist_musyrifah", "WHERE tanggal like '$thnbln%'");
		foreach ($total_nilai as $key) {
			$nilai[$key->musyrifah][$key->tanggal] = $key->total;
		}
		$data['nilai_total'] = $nilai;

		$this->load->view('boarding/data_checklist_musyrifah', $data); 
	}

	#data_checklist
	function data_checklist_musyrifah_excel($bln, $thn){
		$bulan = $bln;
		$tahun = $thn;
		
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;

		$data['tanggal_akhir'] = date("t", strtotime('01-'.$bulan.'-'.$tahun));

		# mencari data musyrifah yang sudah isi checklist
		$thnbln = $tahun.'-'.$bulan;
		$data['musyrifah'] = $this->m_models->get_data("pegawai.nrp, pegawai.nama, b_checklist_musyrifah.tanggal", "b_checklist_musyrifah", "JOIN pegawai ON b_checklist_musyrifah.musyrifah=pegawai.nrp WHERE tanggal like '$thnbln%' GROUP BY musyrifah ORDER by pegawai.nama ASC");
		# ambil semua nilai aktivitas di periode cari
		$nilai = array();
		$total_nilai = $this->m_models->get_data("musyrifah, tanggal, total", "b_checklist_musyrifah", "WHERE tanggal like '$thnbln%'");
		foreach ($total_nilai as $key) {
			$nilai[$key->musyrifah][$key->tanggal] = $key->total;
		}
		$data['nilai_total'] = $nilai;

		$this->load->view('boarding/data_checklist_musyrifah_excel', $data);
	}

	function musyrifah(){
		
		// # Cek Level User untuk menentukan akses pembinaan
		// $level_user = $this->session->userdata['hak_akses'];
		// # get akses pembinaan
		// $akses_pembinaaan = $this->getAksesPembinaan($level_user);

 		# ambil data dari form pencarian
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);
        $export = $this->input->post('export', TRUE);

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# ambil data tahun akademik aktif
		$data['ta_aktif'] = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON' ORDER BY periode DESC");
		$ta_aktif = $data['ta_aktif'][0]->id_tahun;
		if ($tahun_akademik == null) {
			$tahun_akademik = $ta_aktif;
		}

		$status_btn = 'enable';
        if ($tahun_akademik < $ta_aktif) {
            $status_btn = 'disabled';
        }



     	# kirim data form buat selected form
     	$data['tapilih'] = $tahun_akademik; 

		# mencari musrifah yang sudah ada
		$data['data_musyrifah'] = $this->m_models->get_data("kelas.id_kelas, kelas.nama_kelas, kelas.nrp_musyrif, kelas.nrp_musyrif2", "kelas", "WHERE id_tahun='$tahun_akademik'  ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");  

		# mencari data karyawan yang jabatan musrifah
		$data['pegawai'] = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE id_jabatan='21' ORDER BY nama ASC");
		$data['kelas']=$this->m_models->get_data("id_kelas, nama_kelas", "kelas", "WHERE id_tahun='$tahun_akademik' ORDER BY id_tingkatan_kelas ASC");

		# ambil data pegawai
		$pegawai = $this->m_models->get_data("nrp, nama", "pegawai", "WHERE id_jabatan='21' ORDER BY nama ASC");
		foreach ($pegawai as $key) {
			$pegawai[$key->nrp] = $key->nama;
		}

		$data['musyrifah'] = $pegawai;

		if ($export == 'excel') {

			$data['tahun_akademik'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik' ");

			$this->load->view('boarding/musyrifah_excel', $data);

		} elseif ($export == 'pdf') {

			$data['tahun_akademik'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik' ");

		    $this->load->library('pdf');
			$this->pdf->setPaper('A4', 'potrait');
		   	$this->pdf->load_view('boarding/musyrifah_pdf', $data);
		   	$this->pdf->render();

		   	$this->pdf->stream("musyrifah.pdf", array('Attachment'=>0));

		}else{

			$this->load->view('template/header');
			# tampilkan data ke view
			$this->load->view('boarding/musyrifah', $data);
			$this->load->view('template/footer');

		}					
	}

	function edit_musyrifah(){
		$id_kelas = $this->input->post('id_kelas', TRUE);
		$musyrifah1 = $this->input->post('musyrifah1', TRUE);
		$musyrifah2 = $this->input->post('musyrifah2', TRUE);
		$musyrifah_old1 = $this->input->post('musyrifah_old1', TRUE);
		$musyrifah_old2 = $this->input->post('musyrifah_old2', TRUE);

 		$data = array ('nrp_musyrif' => $musyrifah1, 'nrp_musyrif2' => $musyrifah2);

		# proses simpan
		if ($this->m_models->update_data($id_kelas, 'id_kelas', $data, "kelas") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		# jika data musyrif berubah maka simpan ke histroy update
		$nrp = $this->session->userdata['nrp'];
		if ($musyrifah_old1 != $musyrifah1) {
	 		$data = array (
	 			'id_musyrifah_update' => '',
			    'id_kelas' => $id_kelas,
			    'nrp_musyrifah_old'  => $musyrifah_old1,
			    'nrp_musyrifah_new'  => $musyrifah1,
			    'created_by'  => $nrp,
			    'created_at '  => date('Y-m-d H:i:s')
			);
			$this->m_models->save_data($data,"b_musyrifah_update");	
		}

		if ($musyrifah_old2 != $musyrifah2) {
	 		$data = array (
	 			'id_musyrifah_update' => '',
			    'id_kelas' => $id_kelas,
			    'nrp_musyrifah_old2'  => $musyrifah_old2,
			    'nrp_musyrifah_new2'  => $musyrifah2,
			    'created_by'  => $nrp,
			    'created_at '  => date('Y-m-d H:i:s')
			);
			$this->m_models->save_data($data,"b_musyrifah_update");	
		}
	
		redirect('boarding/musyrifah');
	}

	function detail_musyrifah(){ 
		$this->load->view('template/head');
		$id = $this->input->post('id', TRUE);
		
		# --------- data pegawai musyrifah ------------ #
		$data['detail_musyrifah'] = $this->m_models->get_data("*", "pegawai", "WHERE nrp='id'");
		# ----------------------------------------- #

		$this->load->view('boarding/detail_musyrifah', $data); 
		$this->load->view('template/js');
	}

	#santri
	function data_santri(){
		$this->load->view('template/header');

 		# ambil data dari form pencarian
		$sekolah = $this->input->post('sekolah', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

     	# kirim data form buat selected form
     	$data['sekolahpilih'] = $sekolah;
     	$data['tapilih'] = $tahun_akademik;
     	$data['kelaspilih'] = $kelas;

       	# pecah data untuk mendaptakn table siswa dan id_sekolah
		$exp = explode("-", $sekolah);
		$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
		$tabel_siswa = 'siswa_'.strtolower($exp[0]);
		$id_sekolah = $exp[1].'%';
		$kode_pengenal = $exp[2].'%';

		
		if ($sekolah != null AND $tahun_akademik != null) {

			# mencari data kamar santri
			$arraywhere = array('b_kamar_santri.id_siswa like ' => $kode_pengenal);
			$santri = $this->m_models->getJoin1where("b_kamar_santri.id_siswa, b_kamar_santri.id_kamar, b_kamar.nama", "b_kamar_santri", "b_kamar", "b_kamar_santri.id_kamar=b_kamar.id_kamar", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['kamar'][$id_siswa] = $key->nama;
				$d_santri['id_kamar'][$id_siswa] = $key->id_kamar;
			}

			# ambil data kamar untuk mecari nama asrama
			$d_asrama = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
			foreach ($d_asrama as $key) {
				$asrama[$key->id_kamar] = $key->nama_asrama;
			}

			# mencari master data pegawai
			$d_pegawai = $this->m_models->get_data("nrp, nama, tlp", "pegawai", "");
			foreach ($d_pegawai as $key) {
				$pegawai['nama'][$key->nrp] = $key->nama;
				$pegawai['telepon'][$key->nrp] = $key->tlp;
			}

			# mencari data musyrifah
			$d_musyrifah = $this->m_models->get_data("kelas.id_kelas, kelas.nama_kelas, kelas.nrp_musyrif, kelas.nrp_musyrif2", "kelas", "WHERE id_tahun='$tahun_akademik' ORDER BY nama_kelas DESC");
			foreach ($d_musyrifah as $key) {
				$musyrifah[$key->id_kelas]['m1'] = $pegawai['nama'][$key->nrp_musyrif];
				$musyrifah[$key->id_kelas]['m2'] = $pegawai['nama'][$key->nrp_musyrif2];
			}

			$arrWhere=array($tabel_rombel.'.id_tahun ' => $tahun_akademik, $tabel_rombel.'.id_sekolah ' => $id_sekolah);

			if ($kelas != 'semua_kelas') {
				$arrWhere=array('kelas.nama_kelas' => $kelas);

			}
			
			# cari data siswa dengan kriteria kondisi arrWhere di atas
			$siswa = $this->m_models->getJoin2Awhere($tabel_rombel.".*,".$tabel_siswa.".*, kelas.nama_kelas, kelas.nrp as wali_kelas", $tabel_rombel, "kelas", $tabel_rombel.".id_kelas=kelas.id_kelas",  $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arrWhere,"", $tabel_siswa.".nama_lengkap","asc");

			$jml_siswa = 0;

			foreach ($siswa as $key) {
				# cari id kamar siswa
				$id_kamar = $d_santri['id_kamar'][$key->id_siswa];

				# membuat data array yang akan ditampilkan berdasarkan data yang didapat
				$arr_resume['id_siswa'][] = $key->id_siswa;
				$arr_resume['nis'][] = $key->nis;
				$arr_resume['nisn'][] = $key->nisn;
 				$arr_resume['nama'][] = $key->nama_lengkap;
 				$arr_resume['kelas'][] = $key->nama_kelas;
 				$arr_resume['jk'][] = $key->jk;
 				$arr_resume['kamar'][] = $d_santri['kamar'][$key->id_siswa];
 			//	$arr_resume['asrama'][] = $asrama[$id_kamar];
 				// $arr_resume['walas'][] = $walas['nama'][$id_kamar];
 				$arr_resume['musyrifah1'][] = $musyrifah[$key->id_kelas]['m1'];
 				$arr_resume['musyrifah2'][] = $musyrifah[$key->id_kelas]['m2'];
 				$arr_resume['telepon_walas'][] = $walas['telepon'][$id_kamar];
 				$arr_resume['wali_kelas'][] = $pegawai['nama'][$key->wali_kelas];
 				$arr_resume['telepon_wali_kelas'][] = $pegawai['telepon'][$key->wali_kelas]; 				
				$arr_resume['tempat_lahir'][] = $key->tempat_lahir;
				$arr_resume['tanggal_lahir'][] = $key->tanggal_lahir;
				$arr_resume['agama'][] = $key->agama;
				$arr_resume['warga_negara'][] = $key->warga_negara;
				$arr_resume['status_anak'][] = $key->status_anak;
				$arr_resume['anak_ke'][] = $key->anak_ke;
				$arr_resume['sdr_kandung'][] = $key->sdr_kandung;
				$arr_resume['rt'][] = $key->rt;
				$arr_resume['rw'][] = $key->rw;
				$arr_resume['jalan'][] = $key->jalan;
				$arr_resume['desa'][] = desa($key->desa);
				$arr_resume['kec'][] = kecamatan($key->kec);
				$arr_resume['kab'][] = kabupaten($key->kab);
				$arr_resume['provinsi'][] = provinsi($key->provinsi);
				$arr_resume['kodepos'][] = $key->kodepos;


 				# hitung jumlah siswa
				$jml_siswa = $jml_siswa + 1;
			}

		}

 		# kirim dara lengkap
 		$data['santri'] = $arr_resume;
		# kirim dara jumlah row data
 		$data['jml_data'] = $jml_siswa;
		# kirim tabel siswanya
		$data['tabel_siswa'] = $tabel_siswa;
		# kirim tahun bulan cari
		$data['bulan_cari'] = $thnbln;

 		# ambil data sekolah yang ada simtitisnya
		$data['sekolah'] = $this->getSekolahBoarding();

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# ambil data kelas
		$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");

		if ($this->input->post('export', TRUE) == 'pdf') { echo "string";
			# export pdf
			# 
			# ambil data tahun akademik
			$data['periode_ta'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik' ");

		    $this->load->library('pdf');
			$this->pdf->setPaper('A4', 'potrait');
		   	$this->pdf->load_view('boarding/data_santri_pdf', $data);
		   	$this->pdf->render();

		   	$this->pdf->stream("data-santri.pdf", array('Attachment'=>0));

		}else{
			# tampilkan data ke view
			$this->load->view('boarding/data_santri', $data);
		}
		 

		$this->load->view('template/footer');		
	}

	// #entri_my
	// function entri_my(){
	// 	$this->load->view('template/header');
	// 	$nrp = $this->session->userdata['nrp'];
	
	// 	# waktu entri
	// 	$tanggal = date("Y-m-d");
	// 	$waktu_sekarang = date("Y-m-d H:i:s");

	// 	# waktu entri buat cek masih bisa atau tidak
	// 	$jam = (int) date("Hi");

	// 	if ( $jam < 2100 ) {

	// 		# cari data apakah ada yg harus di pickup
	// 		// $data_pickup= array();
	// 		// $pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nama='entri_my' AND nik='$nrp' AND jenis='tanggal' AND mulai<='$waktu_sekarang' AND berakhir>='$waktu_sekarang'");
	// 		// foreach ($pickup as $key) {
	// 		// 	$data_pickup['tanggal'] = date('j M Y', strtotime($key->nilai1));
	// 		// }

	// 		// # cek apakah ada pickup, kalo ada maka dahulukan
	// 		// if(isset($data_pickup['tanggal'])){
	// 		// 	$data['tanggal'] = $data_pickup['tanggal'];
	// 		// 	$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");
		
	// 		// }else{
	// 		// 	$data['tanggal'] = date('j M Y');
	// 		// 	$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");

	// 		// }

	// 		$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");

	// 		# tampilkan data ke view
	// 		$this->load->view('boarding/entri_my', $data); 

	// 	}else{

	// 		$this->session->set_flashdata('info', 'Waktu entri telah ditutup.');
	// 		$this->load->view('boarding/notification'); 

	// 	}

	// 	$this->load->view('template/footer');		
	// }

	#entri_my
	function entri_my(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
	
		# waktu entri
		$tanggal = date("Y-m-d");
		$waktu_sekarang = date("Y-m-d H:i:s");

		# waktu entri buat cek masih bisa atau tidak
		$jam = (int) date("Hi");

		if ( $jam < 2100 ) {

//			cari data apakah ada yg harus di pickup
			$data_pickup= array();
			$pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nama='entri_my' AND nik='$nrp' AND jenis='tanggal' AND mulai<='$waktu_sekarang' AND berakhir>='$waktu_sekarang'");
			foreach ($pickup as $key) {
				$data_pickup['tanggal'] = date('j M Y', strtotime($key->nilai1));
			}

			# cek apakah ada pickup, kalo ada maka dahulukan
			if(isset($data_pickup['tanggal'])){
				$data['tanggal'] = $data_pickup['tanggal'];
				$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");
		
			}else{
				$data['tanggal'] = date('j M Y');
				$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");

			}

			$data['aktivitas_utama'] = $this->m_models->get_data("*", "b_aktivitas_my_utama", "ORDER BY id_aktivitas_my_utama ASC");

			$nrp = $this->session->userdata['nrp'];
			

		    $th=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
		    $id_tahun = $th[0]->id_tahun;
		    
		    $id_kel= $this->m_models->get_data("id_kelas", "kelas", "WHERE (nrp_musyrif='$nrp' OR nrp_musyrif2='$nrp') AND id_tahun='$id_tahun'");
		    $id_kelas=$id_kel[0]->id_kelas; 
		    //echo $id_kelas."12345";
		    //echo $id_tahun;
		    $data['kelas'] = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun'  ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");

		    $data['siswa'] = $siswa;
		    $data['id_kelas'] = $id_kelas;
		    $data['id_tahun'] = $id_tahun;

			# tampilkan data ke view
			$this->load->view('boarding/entri_my_santri', $data); 

		}else{

			$this->session->set_flashdata('info', 'Waktu entri telah ditutup.');
			$this->load->view('boarding/notification'); 

		}

		$this->load->view('template/footer');		
	}

	public function getSantriEntriMY(){

		$id_kelas = $this->input->get('id'); 
		$tanggal = $this->input->get('tanggal'); 
		$tanggal = date("Y-m-d", strtotime($tanggal));
		$thn=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
		$id_tahun = $thn[0]->id_tahun;

		$data['siswa'] = $this->m_models->get_data("a.id_siswa, b.nama_lengkap", "rombongan_belajar_sma a", "JOIN siswa_sma b ON a.id_siswa=b.id_siswa WHERE a.id_tahun='$id_tahun' AND a.id_kelas='$id_kelas' AND a.id_siswa NOT IN (SELECT id_siswa FROM b_my_santri WHERE tanggal='$tanggal ') ORDER BY b.nama_lengkap ASC");
	    
		$this->load->view('boarding/f_santri_entri_my', $data);
	}

	function simpan_entri_my_per_santri(){

		$nrp = $this->session->userdata['nrp'];
		$tanggal = $this->input->post('tanggal', TRUE);
		$tanggal = date("Y-m-d", strtotime($tanggal));

		$f_subuh = '0';
		$f_dzuhur = '0';
		$f_ashar = '0';
		$f_maghrib = '0';
		$f_isya = '0';
		$r_subuh = '0';
		$r_dzuhur1 = '0';
		$r_dzuhur2 = '0';
		$r_ashar = '0';
		$r_maghrib = '0';
		$r_isya = '0';
		$dhuha = '0';
		$tahajud = '0';
		$d_subuh = '0';
		$d_dzuhur = '0';
		$d_ashar = '0';
		$d_maghrib = '0';
		$d_isya = '0';
		$sedekah = '0';
		$tsp = '0';
		$s_senin_kamis = '0';
		$s_daud = '0';

		if($this->input->post('f_subuh', TRUE) != null){
			$f_subuh = '1';
		}
		if($this->input->post('f_dzuhur', TRUE) != null){
			$f_dzuhur = '1';
		}
		if($this->input->post('f_ashar', TRUE) != null){
			$f_ashar = '1';
		}
		if($this->input->post('f_maghrib', TRUE) != null){
			$f_maghrib = '1';
		}
		if($this->input->post('f_isya', TRUE) != null){
			$f_isya = '1';
		}
		if($this->input->post('r_subuh', TRUE) != null){
			$r_subuh = '1';
		}
		if($this->input->post('r_dzuhur1', TRUE) != null){
			$r_dzuhur1 = '1';
		}
		if($this->input->post('r_dzuhur2', TRUE) != null){
			$r_dzuhur2 = '1';
		}
		if($this->input->post('r_ashar', TRUE) != null){
			$r_ashar = '1';
		}
		if($this->input->post('r_maghrib', TRUE) != null){
			$r_maghrib = '1';
		}
		if($this->input->post('tahajud', TRUE) != null){
			$tahajud = '1';
		}
		if($this->input->post('r_isya', TRUE) != null){
			$r_isya = '1';
		}
		if($this->input->post('dhuha', TRUE) != null){
			$dhuha = '1';
		}
		if($this->input->post('d_subuh', TRUE) != null){
			$d_subuh = '1';
		}
		if($this->input->post('d_dzuhur') != null){
			$d_dzuhur = '1';
		}
		if($this->input->post('d_ashar') != null){
			$d_ashar = '1';
		} 
		if($this->input->post('d_maghrib') != null){
			$d_maghrib = '1';
		}
		if($this->input->post('d_isya') != null){
			$d_isya = '1';
		}
		if($this->input->post('sedekah') != null){
			$sedekah = '1';
		}
		if($this->input->post('tsp') != null){
			$tsp = '1';
		}
		if($this->input->post('s_senin_kamis') != null){
			$s_senin_kamis = '1';
		}
		if($this->input->post('s_daud') != null){
			$s_daud = '1';
		}

		$data_save = array (
			'id_my_santri' 	=> '',
			'id_siswa' 		=> $this->input->post('id_siswa', TRUE),
			'id_kelas' 		=> $this->input->post('id_kelas', TRUE),
			'tanggal' 		=> $tanggal,
			'musyrifah' 	=> $nrp,
			'f_subuh' 		=> $f_subuh,
			'f_dzuhur' 		=> $f_dzuhur,
			'f_ashar' 		=> $f_ashar,
			'f_maghrib' 	=> $f_maghrib,
			'f_isya' 		=> $f_isya,
			'r_subuh' 		=> $r_subuh,
			'r_dzuhur1' 	=> $r_dzuhur1,
			'r_dzuhur2' 	=> $r_dzuhur2,
			'r_ashar' 		=> $r_ashar,
			'r_maghrib' 	=> $r_maghrib,
			'r_isya' 		=> $r_isya,
			'tahajud' 		=> $tahajud,
			'dhuha' 		=> $dhuha,
			'd_subuh' 		=> $d_subuh,
			'd_dzuhur' 		=> $d_dzuhur,
			'd_ashar' 		=> $d_ashar,
			'd_maghrib' 	=> $d_maghrib,
			'd_isya' 		=> $d_isya,
			'sedekah' 		=> $sedekah,
			//'tsp' 			=> $tsp,
			's_senin_kamis' => $s_senin_kamis,
			's_daud' 		=> $s_daud,
			'created_by' 	=> $nrp,
			'updated_by' 	=> '',
			'created_at' 	=> date("Y-m-d H:i:s"),
			'updated_at' 	=> '0000-00-00 00:00:00'
		);

		# proses simpan ke b_my_santri
		$proses = $this->m_models->save_data($data_save, "b_my_santri");

		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Entri data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Entri data gagal disimpan.');
		}

		redirect('boarding/entri_my');
	}

	#edit_my
	function edit_my(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$id_my_santri = $this->uri->segment(3);
	
		# waktu entri
		$tanggal = date("Y-m-d");
		$waktu_sekarang = date("Y-m-d H:i:s");

		# waktu entri buat cek masih bisa atau tidak
		$jam = (int) date("Hi");

		if ( $jam < 2400 ) {

		    $data['my'] = $this->m_models->get_data("a.*, b.nama_lengkap AS nama_siswa, c.nama_kelas", "b_my_santri a", "JOIN siswa_sma b ON a.id_siswa=b.id_siswa JOIN kelas c ON a.id_kelas=c.id_kelas WHERE id_my_santri='$id_my_santri' ");

			# tampilkan data ke view
			$this->load->view('boarding/edit_my_santri', $data); 

		}

		$this->load->view('template/footer');		
	}


	function simpan_edit_my_per_santri(){

		$nrp = $this->session->userdata['nrp'];
		$id_my_santri = $this->input->post('id_my_santri', TRUE);

		$f_subuh = '0';
		$f_dzuhur = '0';
		$f_ashar = '0';
		$f_maghrib = '0';
		$f_isya = '0';
		$r_subuh = '0';
		$r_dzuhur1 = '0';
		$r_dzuhur2 = '0';
		$r_ashar = '0';
		$r_maghrib = '0';
		$r_isya = '0';
		$tahajud = '0';
		$dhuha = '0';
		$d_subuh = '0';
		$d_dzuhur = '0';
		$d_ashar = '0';
		$d_maghrib = '0';
		$d_isya = '0';
		$sedekah = '0';
		$tsp = '0';
		$s_senin_kamis = '0';
		$s_daud = '0';

		if($this->input->post('f_subuh', TRUE) != null){
			$f_subuh = '1';
		}
		if($this->input->post('f_dzuhur', TRUE) != null){
			$f_dzuhur = '1';
		}
		if($this->input->post('f_ashar', TRUE) != null){
			$f_ashar = '1';
		}
		if($this->input->post('f_maghrib', TRUE) != null){
			$f_maghrib = '1';
		}
		if($this->input->post('f_isya', TRUE) != null){
			$f_isya = '1';
		}
		if($this->input->post('r_subuh', TRUE) != null){
			$r_subuh = '1';
		}
		if($this->input->post('r_dzuhur1', TRUE) != null){
			$r_dzuhur1 = '1';
		}
		if($this->input->post('r_dzuhur2', TRUE) != null){
			$r_dzuhur2 = '1';
		}
		if($this->input->post('r_ashar', TRUE) != null){
			$r_ashar = '1';
		}
		if($this->input->post('r_maghrib', TRUE) != null){
			$r_maghrib = '1';
		}
		if($this->input->post('r_isya', TRUE) != null){
			$r_isya = '1';
		}
		if($this->input->post('tahajud', TRUE) != null){
			$tahajud = '1';
		}
		if($this->input->post('dhuha', TRUE) != null){
			$dhuha = '1';
		}
		if($this->input->post('d_subuh', TRUE) != null){
			$d_subuh = '1';
		}
		if($this->input->post('d_dzuhur') != null){
			$d_dzuhur = '1';
		}
		if($this->input->post('d_ashar') != null){
			$d_ashar = '1';
		}
		if($this->input->post('d_maghrib') != null){
			$d_maghrib = '1';
		}
		if($this->input->post('d_isya') != null){
			$d_isya = '1';
		}
		if($this->input->post('sedekah') != null){
			$sedekah = '1';
		}
		if($this->input->post('tsp') != null){
			$tsp = '1';
		}
		if($this->input->post('s_senin_kamis') != null){
			$s_senin_kamis = '1';
		}
		if($this->input->post('s_daud') != null){
			$s_daud = '1';
		}

		$data_save = array (
			'f_subuh' 		=> $f_subuh,
			'f_dzuhur' 		=> $f_dzuhur,
			'f_ashar' 		=> $f_ashar,
			'f_maghrib' 	=> $f_maghrib,
			'f_isya' 		=> $f_isya,
			'r_subuh' 		=> $r_subuh,
			'r_dzuhur1' 	=> $r_dzuhur1,
			'r_dzuhur2' 	=> $r_dzuhur2,
			'r_ashar' 		=> $r_ashar,
			'r_maghrib' 	=> $r_maghrib,
			'r_isya' 		=> $r_isya,
			'tahajud' 		=> $tahajud,
			'dhuha' 		=> $dhuha,
			'd_subuh' 		=> $d_subuh,
			'd_dzuhur' 		=> $d_dzuhur,
			'd_ashar' 		=> $d_ashar,
			'd_maghrib' 	=> $d_maghrib,
			'd_isya' 		=> $d_isya,
			'sedekah' 		=> $sedekah,
			'tsp' 			=> $tsp,
			's_senin_kamis' => $s_senin_kamis,
			's_daud' 		=> $s_daud,
			'updated_by' 	=> $nrp,
			'updated_at' 	=> date("Y-m-d H:i:s")
		);

		# proses simpan ke b_my_santri
		$proses = $this->m_models->update_data($id_my_santri, 'id_my_santri', $data_save, "b_my_santri");

		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Entri data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Entri data gagal disimpan.');
		}

		redirect('boarding/rekapitulasi_my');
	}
	function entri_my_awal($tanggal, $id_kelas){
		$nrp = $this->session->userdata['nrp'];
		$id_tahun = $this->getTahunAkademik($tanggal);
		$siswa = $this->m_models->get_data("id_siswa", "rombongan_belajar_sma", "WHERE id_kelas='$id_kelas' AND id_tahun='$id_tahun'");
		$i = 0;
		foreach ($siswa as $key) {
			$data_save[$i]['id_my_santri'] = '';
			$data_save[$i]['id_siswa'] = $key->id_siswa;
			$data_save[$i]['id_kelas'] = $id_kelas;
			$data_save[$i]['tanggal'] = $tanggal;
			$data_save[$i]['musyrifah'] = $nrp;
			$data_save[$i]['f_subuh'] = '0';
			$data_save[$i]['f_dzuhur '] = '0';
			$data_save[$i]['f_ashar'] = '0';
			$data_save[$i]['f_maghrib'] = '0';
			$data_save[$i]['f_isya'] = '0';
			$data_save[$i]['r_subuh'] = '0';
			$data_save[$i]['r_dzuhur1'] = '0';
			$data_save[$i]['r_dzuhur2'] = '0';
			$data_save[$i]['r_ashar'] = '0';
			$data_save[$i]['r_maghrib'] = '0';
			$data_save[$i]['r_isya'] = '0';
			$data_save[$i]['dhuha'] = '0';
			$data_save[$i]['d_subuh'] = '0';
			$data_save[$i]['d_dzuhur'] = '0';
			$data_save[$i]['d_ashar'] = '0';
			$data_save[$i]['d_maghrib'] = '0';
			$data_save[$i]['d_isya'] = '0';
			$data_save[$i]['sedekah'] = '0';
			$data_save[$i]['tsp'] = '0';
			$data_save[$i]['s_senin_kamis'] = '0';
			$data_save[$i]['s_daud'] = '0';
			$data_save[$i]['created_by'] = $nrp;
			$data_save[$i]['updated_by'] = '';
			$data_save[$i]['created_at '] = date("Y-m-d H:i:s");
			$data_save[$i]['updated_at '] = '0000-00-00 00:00:00';
			$i++;
		}
		# proses simpan ke b_my_santri
		$proses = $this->m_models->save_batch($data_save, "b_my_santri");
	}

	public function getAktivitasMY(){

		$aktivitas_my_utama = $this->input->get('id'); 
		$tanggal = $this->input->get('tanggal'); 
		$tanggal = date("Y-m-d", strtotime($tanggal));

		# data aktivitas my
		$data['aktivitas_my'] = $this->m_models->get_data("*", "b_aktivitas_my", "WHERE aktivitas_my_utama='$aktivitas_my_utama'");

		$nrp = $this->session->userdata['nrp'];
	    $data['id_kelas'] = $this->getKelasMusyrifah($nrp);
	    $id_tahun = $this->getTahunAkademik($tanggal);
	    $data['kelas'] = $this->m_models->get_data("nama_kelas, id_kelas", "kelas", "WHERE id_tahun='$id_tahun'  ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");
	    
		$this->load->view('boarding/f_aktivitas_my', $data);
	}

	public function getFormEntriMY(){
		$nrp = $this->session->userdata['nrp'];
		//$id_kelas = $this->getKelasMusyrifah($nrp);
		$tanggal = $this->input->get('tanggal');
		$tanggal = date("Y-m-d", strtotime($tanggal));
		$id_kelas = $this->input->get('id_kelas'); 
		$data['id_kelas'] = $id_kelas;

		$laporan_entri_my = $this->m_models->getRows("b_my_santri WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ");
		if ($laporan_entri_my == 0) {
			$this->entri_my_awal($tanggal, $id_kelas);
		}

		$field_aktivitas_my = $this->input->get('aktivitas_my'); 
		if ($field_aktivitas_my != null) {
			$data['field_aktivitas_my'] = $field_aktivitas_my;
			$data['tanggal_laporan'] = $tanggal;

			# menghitung total yang sudah di check
			$data['my_check'] = $this->m_models->get_data("SUM(".$field_aktivitas_my.") as jumlah_check", "b_my_santri", " WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ");

			# data aktivitas my
			$data['my_santri'] = $this->m_models->get_data("id_my_santri, ".$field_aktivitas_my.", siswa_sma.nama_lengkap", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ORDER BY siswa_sma.nama_lengkap ASC ");

			$this->load->view('boarding/f_entri_my_santri', $data);
		}else{
			$this->session->set_flashdata('info', 'Aktivitas belum dipilih.');
			$this->load->view('boarding/notification'); 
		}
	}

	function simpan_entri_my_santri(){
		$waktu = date("Y-m-d H:i:s");
		// $posted  = $this->input->post(); 
		// var_dump($posted);
		
		$field_aktivitas_my = $this->input->post('field_aktivitas_my', TRUE);
		$tanggal = $this->input->post('tanggal_laporan', TRUE);
		$id_kelas = $this->input->post('id_kelas', TRUE);

		$my_santri = $this->m_models->get_data("id_my_santri", "b_my_santri", "WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ");
		# masukan data ke array buat diupdate langsung semua
		$i = 0;
		foreach ($my_santri as $key) {
			$nilai = $this->input->post($key->id_my_santri, TRUE);
			$data_update[$i]['id_my_santri'] = $key->id_my_santri;
			$data_update[$i][$field_aktivitas_my] = $nilai;
			$data_update[$i]['updated_at'] = $waktu;
			$i++;
		}

		# proses update ke tabel checklist
		if ($this->m_models->update_batch($data_update, "b_my_santri", "id_my_santri") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		# tampilkan data ke view
		$this->load->view('boarding/notification'); 
	}

	#rekapitulasi_my
	function rekapitulasi_my(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
	   //$id_kelas = $this->getKelasMusyrifah($nrp);
		$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $ta[0]->id_tahun;
		$d_musyrifah = $this->m_models->get_data("id_kelompok_halaqah,tingkatan_kelas", "b_kelompok_halaqah", "WHERE nrp='$nrp' AND id_tahun='$id_tahun' and status='1'");
		foreach ($d_musyrifah as $key) {
			$id_kelas = $key->tingkatan_kelas;
			$idkel = $key->id_kelompok_halaqah;
			
	 	}
		if ($id_kelas != 0) {
			//$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "WHERE id_kelas='$id_kelas'");
			$data['kelas'] = $this->m_models->getAll("kelas where id_kelas in (select id_kelas from rombongan_belajar_sma join b_kelompok_halaqah_santri on rombongan_belajar_sma.id_siswa = b_kelompok_halaqah_santri.id_siswa where id_kelompok_halaqah='$idkel' and rombongan_belajar_sma.id_tahun='$id_tahun'  and b_kelompok_halaqah_santri.status='in' ) ");
		}else{
			# mencari data semua kelas
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");	
		}

		# tampilkan data ke view
		$this->load->view('boarding/rekapitulasi_my', $data); 

		$this->load->view('template/footer');
	}

	public function getPeriodeRekapMY(){
		//$this->load->view('template/head');
		$jenis_periode = $this->input->get('jenis_periode'); 
		if ($jenis_periode != null) {
			$data['jenis_periode'] = $jenis_periode;
			$this->load->view('boarding/f_periode_rekap_my', $data);
		}

		$this->load->view('template/js');
	}

	function rekapitulasi_my_data(){ 
		$level_user = $this->session->userdata['hak_akses'];
		$data['level_user'] = explode("+", $level_user);
		$jenis_periode  = $this->input->post('jenis_periode', TRUE); 
		$periode = $this->input->post('periode', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);
		$nrp = $this->session->userdata['nrp'];

		
		$taktif = all("tahun_akademik","status_berjalan","ON","id_tahun");
		$data['kel'] = $this->m_models->getAll("b_kelompok_halaqah where nrp='$nrp' and id_tahun='$taktif' and status='1'");
		foreach ($data['kel'] as $kl){
			$id_kelompok_halaqah = $kl->id_kelompok_halaqah;
		}

		# untuk pencarian nama tertentu
		$filter_nama = '';
		if ($nama != null) {
			$filter_nama = "AND siswa_sma.nama_lengkap like '%".$nama."%'";
		}

		if ($jenis_periode == 'harian' AND $kelas != null AND $periode != null) {
			$tanggal = to_Ymd($periode);

			# cari id kelas berdasarkan nama kelas dan tahun akademik
			$th=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");

			$tahun_akademik = $th[0]->id_tahun;
			$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = $d_kelas[0]->id_kelas;

			// Mencari Kelompok Santri

			//$data['my_santri'] = $this->m_models->get_data("siswa_sma.nama_lengkap, b_my_santri.*", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ".$filter_nama." ORDER BY siswa_sma.nama_lengkap ASC");
			$data['my_santri'] = $this->m_models->get_data("siswa_sma.nama_lengkap, b_my_santri.*", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa JOIN b_kelompok_halaqah_santri ON b_my_santri.id_siswa = b_kelompok_halaqah_santri.id_siswa  WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' and b_kelompok_halaqah_santri.id_kelompok_halaqah='$id_kelompok_halaqah' ".$filter_nama." ORDER BY siswa_sma.nama_lengkap ASC");

			if ($export_excel == 'true') {
				$data['tanggal'] = $tanggal;
				$data['kelas'] = $kelas;
				$this->load->view('boarding/rekapitulasi_my_harian_excel', $data);
			}else{
				$this->load->view('boarding/rekapitulasi_my_harian', $data);
			}

		}elseif($jenis_periode == 'bulanan' AND $kelas != null){
			/*$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
			$exp = explode("-", $rentangtanggal);
			$tanggal_mulai = to_Ymd2(trim($exp[0]));
			$tanggal_sampai = to_Ymd2(trim($exp[1]));*/
			$bln = $this->input->post('bln', TRUE);
			$thn = $this->input->post('thn', TRUE);
			$tanggal_mulai = $thn."-".$bln."-01";
			$tanggal_sampai = $thn."-".$bln."-31";

			# cari id kelas berdasarkan nama kelas dan tahun akademik
			$tahun_akademik = $this->getTahunAkademik($tanggal_sampai);
			$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = 0;
			if (isset($d_kelas[0]->id_kelas)) {
				$id_kelas = $d_kelas[0]->id_kelas;
			}

			# menghitung data sebulan berdasarkan id siswa
			/*$data['my_santri'] = $this->m_models->get_data("siswa_sma.nama_lengkap, 
				SUM(f_subuh+f_dzuhur+f_ashar+f_maghrib+f_isya) AS nc_fardhu,

				SUM(r_subuh+r_dzuhur1+r_dzuhur2+r_ashar+r_maghrib+r_isya) AS nc_rawatib, 
				SUM(tahajud) As nc_tahajud,
				SUM(dhuha) As nc_dhuha,
				SUM(d_subuh+d_dzuhur+d_ashar+d_maghrib+d_isya) AS nc_dzikir,
				SUM(sedekah) As nc_sedekah,
				SUM(s_senin_kamis) As nc_s_senin_kamis,
				SUM(s_daud) As nc_s_daud ", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa WHERE id_kelas='$id_kelas' AND b_my_santri.id_kelompok_halaqah='$id_kelompok_halaqah'  AND tanggal>='$tanggal_mulai' AND tanggal<='$tanggal_sampai' ".$filter_nama." GROUP BY b_my_santri.id_siswa ORDER BY siswa_sma.nama_lengkap ASC");*/
			$data['my_santri'] = $this->m_models->get_data("siswa_sma.nama_lengkap, 
				SUM(f_subuh) AS nc_fsubuh,
				SUM(f_dzuhur) AS nc_fdzuhur,
				SUM(f_ashar) AS nc_fashar,
				SUM(f_maghrib) AS nc_fmaghrib,
				SUM(f_isya) AS nc_fisya,
				SUM(r_subuh+r_dzuhur1+r_dzuhur2+r_maghrib+r_isya) AS nc_rawatib, 
				SUM(tahajud) As nc_tahajud,
				SUM(dhuha) As nc_dhuha,
				SUM(hafalan) As nc_hafalan,
				SUM(istigfar) As nc_istighfar,
				SUM(d_subuh+d_dzuhur+d_ashar+d_maghrib+d_isya) AS nc_dzikir,
				SUM(sedekah) As nc_sedekah,
				SUM(kajian_alhikam) As nc_alhikam,
				SUM(kajian_marifatullah) As nc_marifatullah,
				SUM(tahsin) As nc_tahsin,
				SUM(mentoring_senin) As nc_mentoring_senin,
				SUM(murojaah) As nc_murojaah,
				SUM(tasymi) As nc_tasymi,
				SUM(s_senin_kamis) As nc_s_senin_kamis,
				SUM(s_daud) As nc_s_daud ", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa WHERE id_kelas='$id_kelas' AND b_my_santri.id_kelompok_halaqah='$id_kelompok_halaqah'  AND tanggal>='$tanggal_mulai' AND tanggal<='$tanggal_sampai' ".$filter_nama." GROUP BY b_my_santri.id_siswa ORDER BY siswa_sma.nama_lengkap ASC");
			//b_kelompok_halaqah_santri.id_kelompok_halaqah='$id_kelompok_halaqah'
			# mengambil data SM aktivitas selain Shaum
			//$sm = $this->m_models->get_data("aktivitas_my_utama, SUM(sm) AS nilai_sm", "b_aktivitas_my", "GROUP BY aktivitas_my_utama");
			$tm = explode("-",$tanggal_mulai);
			$perio = $tm[0]."-".$tm[1]."-00";
			$sm = $this->m_models->get_data("id_aktivitas_my, sm", "b_aktivitas_my", "WHERE periode_berlaku='$perio'");
			foreach ($sm as $key) {
				$data_sm[$key->id_aktivitas_my] = $key->sm;
			}
			$data['sm'] = $data_sm;

			# mengambil data SM buat shaum senin kamis + daud
			$data['sm_senin_kamis'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_senin_kamis'");
			$data['sm_daud'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_daud'");

			if ($export_excel == 'true') {
				$data['kelas'] = $kelas;
				$data['tanggal_mulai'] = $tanggal_mulai;
				$data['tanggal_sampai'] = $tanggal_sampai;
				// $data['tahun'] = $thn;
				// $data['bulan'] = $bln;
				$this->load->view('boarding/rekapitulasi_my_bulanan_excel', $data);
			}else{
				$this->load->view('boarding/rekapitulasi_my_bulanan', $data);
			}
		}else{
			$this->session->set_flashdata('info', 'Form pencarian belum diisi lengkap, silakan lengkapi data.');
			$this->load->view('boarding/notification'); 
		}

	}


		#perangkingan_my_santri
	function perangkingan_my_santri(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$id_kelas = $this->getKelasMusyrifah($nrp);

		# mencari data tingkatak kelas yg dipegang musyrif
		$data['tingkatan_kelas_musyrifah'] = $this->m_models->get_data("id_tingkatan_kelas", "kelas", "WHERE id_kelas='$id_kelas'");

		# mencari data semua tingkatan kelas
		$data['tingkatan_kelas'] = $this->m_models->get_data("id_tingkatan_kelas, tingkat", "tingkatan_kelas", "WHERE id_jenjang='6' ORDER BY id_tingkatan_kelas ASC");

		# tampilkan data ke view
		$this->load->view('boarding/perangkingan_my_santri', $data); 

		$this->load->view('template/footer');
	}

	function perangkingan_my_santri_data(){ 
		$tingkatan_kelas = $this->input->post('tingkatan_kelas', TRUE);
		$jumlah_ranking = $this->input->post('jumlah_ranking', TRUE);
		$urutan = $this->input->post('urutan', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);
		$export_pdf = $this->input->post('export_pdf', TRUE);

		if( $jumlah_ranking != null ){
			// $bln = $this->input->post('bln', TRUE);
			// $thn = $this->input->post('thn', TRUE);
			// $bulan = $thn.'-'.$bln;
			
			$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
			$exp = explode("-", $rentangtanggal);
			$tanggal_mulai = to_Ymd2(trim($exp[0]));
			$tanggal_sampai = to_Ymd2(trim($exp[1]));

			$filter_tingkatan_kelas = '';
			if ($tingkatan_kelas != 'all') {
				$filter_tingkatan_kelas = "AND k.id_tingkatan_kelas='$tingkatan_kelas'";
			}

			# menghitung data sebulan berdasarkan id siswa
			$my_santri = $this->m_models->get_data("s.nama_lengkap, my.id_siswa, k.nama_kelas,
				SUM(f_subuh+f_dzuhur+f_ashar+f_maghrib+f_isya) AS nc_fardhu, 
				SUM(r_subuh+r_dzuhur1+r_dzuhur2+r_maghrib+r_isya) AS nc_rawatib, 
				SUM(tahajud) As nc_tahajud,
				SUM(dhuha) As nc_dhuha,
				SUM(d_subuh+d_dzuhur+d_ashar+d_maghrib+d_isya) AS nc_dzikir,
				SUM(sedekah) As nc_sedekah,
				
				SUM(s_senin_kamis) As nc_s_senin_kamis,
				SUM(s_daud) As nc_s_daud ", "b_my_santri my", "JOIN siswa_sma s ON my.id_siswa=s.id_siswa JOIN kelas k ON my.id_kelas=k.id_kelas WHERE my.tanggal>='$tanggal_mulai' AND my.tanggal<='$tanggal_sampai' ".$filter_tingkatan_kelas." GROUP BY my.id_siswa ORDER BY s.nama_lengkap ASC");

			# mengambil data SM aktivitas selain Shaum
			$sm = $this->m_models->get_data("aktivitas_my_utama, SUM(sm) AS nilai_sm", "b_aktivitas_my", "GROUP BY aktivitas_my_utama");
			foreach ($sm as $key) {
				$data_sm[$key->aktivitas_my_utama] = $key->nilai_sm;
			}
			$data['sm'] = $data_sm;

			# mengambil data SM buat shaum senin kamis + daud
			$data['sm_senin_kamis'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_senin_kamis'");
			$data['sm_daud'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_daud'");

            $nilai_rata = array();
            $arr_nc_fardhu = array();
            $arr_nilai_fardhu = array();
           	$arr_nc_rawatib = array();
            $arr_nilai_rawatib = array();
            $arr_nc_tahajud = array();
            $arr_nilai_tahajud = array();
            $arr_nc_dhuha = array();
            $arr_nilai_dhuha = array();
            $arr_nc_dzikir = array();
            $arr_nilai_dzikir = array();
            $arr_nc_sedekah = array();
            $arr_nilai_sedekah = array();
            
            $arr_nilai_tsp = array();
            $arr_nc_s_senin_kamis = array();
            $arr_nilai_s_senin_kamis = array();
            $arr_nc_s_daud = array();
            $arr_nilai_s_daud = array();
            $nama_siswa = array();
            $nama_kelas = array();
            foreach ($my_santri as $key) { 
                # FARDHU
                $sm_fardhu = $data['sm']['1'];
                $nc_fardhu = $key->nc_fardhu;
                $arr_nc_fardhu[$key->id_siswa] = $nc_fardhu;
                $nilai_fardhu = $nc_fardhu / $sm_fardhu * 100;
                if ($nilai_fardhu > 100) {
                    $nilai_fardhu = 100;
                }
                $arr_nilai_fardhu[$key->id_siswa] = $nilai_fardhu;

                # RAWATIB
                $sm_rawatib = $data['sm']['2'];
                $nc_rawatib = $key->nc_rawatib;
                $arr_nc_rawatib[$key->id_siswa] = $nc_rawatib;
                $nilai_rawatib = $nc_rawatib / $sm_rawatib * 100;
                if ($nilai_rawatib > 100) {
                    $nilai_rawatib = 100;
                }
                $arr_nilai_rawatib[$key->id_siswa] = $nilai_rawatib;

                # tahajud
                $sm_tahajud = $data['sm']['3'];
                $nc_tahajud = $key->nc_tahajud;
                $arr_nc_tahajud[$key->id_siswa] = $nc_tahajud;
                $nilai_tahajud = $nc_tahajud / $sm_tahajud * 100;
                if ($nilai_tahajud > 100) {
                    $nilai_tahajud = 100;
                }
                $arr_nilai_tahajud[$key->id_siswa] = $nilai_tahajud;

                # dhuha
                $sm_dhuha = $data['sm']['4'];
                $nc_dhuha = $key->nc_dhuha;
                $arr_nc_dhuha[$key->id_siswa] = $nc_dhuha;
                $nilai_dhuha = $nc_dhuha / $sm_dhuha * 100;
                if ($nilai_dhuha > 100) {
                    $nilai_dhuha = 100;
                }
                $arr_nilai_dhuha[$key->id_siswa] = $nilai_dhuha;

                # dzikir
                $sm_dzikir = $data['sm']['5'];
                $nc_dzikir = $key->nc_dzikir;
                $arr_nc_dzikir[$key->id_siswa] = $nc_dzikir;
                $nilai_dzikir = $nc_dzikir / $sm_dzikir * 100;
                if ($nilai_dzikir > 100) {
                    $nilai_dzikir = 100;
                }
                $arr_nilai_dzikir[$key->id_siswa] = $nilai_dzikir;

                # sedekah
                $sm_sedekah = $data['sm']['6'];
                $nc_sedekah = $key->nc_sedekah;
                $arr_nc_sedekah[$key->id_siswa] = $nc_sedekah;
                $nilai_sedekah = $nc_sedekah / $sm_sedekah * 100;
                if ($nilai_sedekah > 100) {
                    $nilai_sedekah = 100;
                }
                $arr_nilai_sedekah[$key->id_siswa] = $nilai_sedekah;

                # tsp
                // $sm_tsp = $data['sm']['7'];
                // $nc_tsp = $key->nc_tsp;
                // $arr_nc_tsp[$key->id_siswa] = $nc_tsp;
                // $nilai_tsp = $nc_tsp / $sm_tsp * 100;
                // if ($nilai_tsp > 100) {
                //     $nilai_tsp = 100;
                // }
                // $arr_nilai_tsp[$key->id_siswa] = $nilai_tsp;

                # senin kamis
                $sm_s_senin_kamis = $data['sm_senin_kamis'][0]->sm;
                $nc_s_senin_kamis = $key->nc_s_senin_kamis;
                $arr_nc_s_senin_kamis[$key->id_siswa] = $nc_s_senin_kamis;
                $nilai_s_senin_kamis = $nc_s_senin_kamis / $sm_s_senin_kamis * 100;
                if ($nilai_s_senin_kamis > 100) {
                    $nilai_s_senin_kamis = 100;
                }
                $arr_nilai_s_senin_kamis[$key->id_siswa] = $nilai_s_senin_kamis;

                # daud
                $sm_s_daud = $data['sm_daud'][0]->sm;
                $nc_s_daud = $key->nc_s_daud;
                $arr_nc_s_daud[$key->id_siswa] = $nc_s_daud;
                $nilai_s_daud = $nc_s_daud / $sm_s_daud * 100;
                if ($nilai_s_daud > 100) {
                    $nilai_s_daud = 100;
                }
                $arr_nilai_s_daud[$key->id_siswa] = $nilai_s_daud;

                # menghitung nilai rata-rata tiap santri
                $nilai_rata[$key->id_siswa] = ($nilai_fardhu + $nilai_rawatib + $nilai_tahajud + $nilai_dhuha + $nilai_dzikir + $nilai_sedekah + $nilai_s_senin_kamis + $nilai_s_daud) / 9;

                $nama_siswa[$key->id_siswa] = $key->nama_lengkap;
                $nama_kelas[$key->id_siswa] = $key->nama_kelas;
            }	

            # sorting data berdasarkan perintah pencarian
            if ($urutan == 'terbesar') {
            	arsort($nilai_rata);
            }else{
            	asort($nilai_rata);
            }
           	
           	$data['rangking_my'] = $nilai_rata;
           	$data['jumlah_ranking'] = $jumlah_ranking;
            $data['nc_fardhu'] = $arr_nc_fardhu;
            $data['nilai_fardhu'] = $arr_nilai_fardhu;
           	$data['nc_rawatib'] = $arr_nc_rawatib;
            $data['nilai_rawatib'] = $arr_nilai_rawatib;
            $data['nc_tahajud'] = $arr_nc_tahajud;
            $data['nilai_tahajud'] = $arr_nilai_tahajud;
            $data['nc_dhuha'] = $arr_nc_dhuha;
            $data['nilai_dhuha'] = $arr_nilai_dhuha;
            $data['nc_dzikir'] = $arr_nc_dzikir;
            $data['nilai_dzikir'] = $arr_nilai_dzikir;
            $data['nc_sedekah'] = $arr_nc_sedekah;
            $data['nilai_sedekah'] = $arr_nilai_sedekah;
            // $data['nc_tsp'] = $arr_nc_tsp;
            $data['nilai_tsp'] = $arr_nilai_tsp;
            $data['nc_s_senin_kamis'] = $arr_nc_s_senin_kamis;
            $data['nilai_s_senin_kamis'] = $arr_nilai_s_senin_kamis;
            $data['nc_s_daud'] = $arr_nc_s_daud;
            $data['nilai_s_daud'] = $arr_nilai_s_daud;
            $data['nama_siswa'] = $nama_siswa;
            $data['nama_kelas'] = $nama_kelas;

			if ($export_excel == 'true') {

				$angkatan = $this->m_models->get_data("tingkat", "tingkatan_kelas", "WHERE id_tingkatan_kelas='$tingkatan_kelas'");
				$data['angkatan'] = $angkatan[0]->tingkat;
				$data['periode'] = $rentangtanggal;
				$this->load->view('boarding/perangkingan_my_santri_data_excel', $data);

			} elseif ($export_pdf == 'true') {

				$angkatan = $this->m_models->get_data("tingkat", "tingkatan_kelas", "WHERE id_tingkatan_kelas='$tingkatan_kelas'");
				$data['angkatan'] = $angkatan[0]->tingkat;
				$data['periode'] = $rentangtanggal;

			    $this->load->library('pdf');
				$this->pdf->setPaper('A4', 'landscape');
			   	$this->pdf->load_view('boarding/perangkingan_my_santri_data_pdf', $data);
			   	$this->pdf->render();

			   	$this->pdf->stream("data_perangkingan_my_santri_data.pdf", array('Attachment'=>0));

			}else{

				$this->load->view('boarding/perangkingan_my_santri_data', $data);

			}
		}else{

			$this->session->set_flashdata('info', 'Form pencarian belum diisi lengkap, silakan lengkapi data.');
			$this->load->view('boarding/notification'); 

		}

	}

	function rentang_tanggal_db($rentangtanggal){
		$exp = explode("-", $rentangtanggal);

		# mencari tanggal pertama
		$tanggal1 = explode("/", trim($exp[0]));
		$tanggal1_db = $tanggal1[2].'-'.$tanggal1[1].'-'.$tanggal1[0];

		# mencari tanggal kedua
		$tanggal2 = explode("/", trim($exp[1]));
		$tanggal2_db = $tanggal2[2].'-'.$tanggal2[1].'-'.$tanggal2[0];

		$periode = array('tanggal1' => $tanggal1_db, 'tanggal2' => $tanggal2_db);

		return $periode;
	}


	#kamar
	function data_kamar(){
		$this->load->view('template/header');

		# ambil data kamar
		$arraywhere = array('b_kamar.status' => '1');
		$data['kamar'] = $this->m_models->getJoin1where("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", $arraywhere, "b_kamar.nama", "ASC");

		$kelas = array();
		$id_tahun = $this->getTahunAkademik(date("Y-m-d"));
		$kamar = $this->m_models->getAll("b_kamar where status='1'");
		foreach ($kamar as $key) {
			$kelas = $this->m_models->get_data("rombongan_belajar_sma.id_kelas, b_kamar_santri.id_kamar", "b_kamar_santri", "JOIN rombongan_belajar_sma ON b_kamar_santri.id_siswa=rombongan_belajar_sma.id_siswa WHERE rombongan_belajar_sma.id_tahun='$id_tahun' AND b_kamar_santri.id_tahun='$id_tahun' AND b_kamar_santri.status='in' group by id_kamar");
			foreach ($kelas as $kel) {
				$kelas[$kel->id_kamar] = $kel->id_kelas;
			}
		}

		$data['kelas'] = $kelas;

		# mencari master data pegawai
		$d_pegawai = $this->m_models->get_data("nrp, nama", "pegawai", "");
		foreach ($d_pegawai as $key) {
			$pegawai['nama'][$key->nrp] = $key->nama;
		}

		# mencari data musyrifah
		$d_musyrifah = $this->m_models->get_data("kelas.id_kelas, kelas.nama_kelas, kelas.nrp_musyrif, kelas.nrp_musyrif2", "kelas", "WHERE id_tahun='$id_tahun' ORDER BY nama_kelas DESC");
		foreach ($d_musyrifah as $key) {
			$musyrifah[$key->id_kelas]['m1'] = $pegawai['nama'][$key->nrp_musyrif];
			$musyrifah[$key->id_kelas]['m2'] = $pegawai['nama'][$key->nrp_musyrif2];
		}

		$data['musyrifah'] = $musyrifah;

		# tampilkan data ke view
		$this->load->view('boarding/data_kamar', $data); 

		$this->load->view('template/footer');
	}

	function santri_kamar($id_kamar){
		$this->load->view('template/header');

		$id_kamar=$this->uri->segment(3);
		$tahun_akademik=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
		$id_tahun = $tahun_akademik[0]->id_tahun;
		

		# ambil data kamar
		$arraywhere = array('b_kamar_santri.id_kamar' => $id_kamar, 'b_kamar_santri.id_tahun' => $id_tahun);
		$data['santri'] = $this->m_models->getJoin1where("siswa_sma.nama_lengkap, siswa_sma.nis", "b_kamar_santri", "siswa_sma", "b_kamar_santri.id_siswa=siswa_sma.id_siswa", $arraywhere, "siswa_sma.nama_lengkap", "ASC");

		# tampilkan data ke view
		$this->load->view('boarding/santri_kamar', $data); 

		$this->load->view('template/footer');
	}

	#entri_haid
	function entri_haid(){
		$this->load->helper('absen');
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		//$id_kelas = $this->getKelasMusyrifah($nrp);
		//$data['id_kelas'] = $id_kelas;

		//Menampilkan kelas yang anak didiknya ada musyrifah tersebut
		$taktif = all("tahun_akademik","status_berjalan","ON","id_tahun");

	
		# waktu entri
		$tanggal = date("Y-m-d");
		$waktu_sekarang = date("Y-m-d H:i:s");

		# waktu entri buat cek masih bisa atau tidak
		$jam = (int) date("Hi");

		if ( $jam < 2100 ) {

			# cari data apakah ada yg harus di pickup
			$data_pickup= array();
			$pickup = $this->m_models->get_data("*", "b_pickup", "WHERE nama='entri_haid' AND nik='$nrp' AND jenis='tanggal' AND mulai<='$waktu_sekarang' AND berakhir>='$waktu_sekarang'");
			foreach ($pickup as $key) {
				$data_pickup['tanggal'] = date('j M Y', strtotime($key->nilai1));
			}

			# cek apakah ada pickup, kalo ada maka dahulukan
			if(isset($data_pickup['tanggal'])){
				$data['tanggal'] = $data_pickup['tanggal'];
				$tanggal = date('Y-m-d', strtotime($data['tanggal']));
				$tanggal_sekarang = $tanggal;

				# mencari dulu tanggal update terakhir / kemarin
				$tanggal_kemarin = date('Y-m-d', strtotime("-1 day", strtotime($tanggal)));
				$tanggal_haid_update = $tanggal_kemarin;
				$haid_update = $this->m_models->get_data("*", "b_haid_update WHERE id_kelas='$id_kelas' AND tanggal_update='$tanggal'");
				foreach ($haid_update as $key) {
					$tanggal_haid_update = $key->tanggal_update;
				}
		
			}else{
				$data['tanggal'] = date('j M Y');
				$tanggal_sekarang = $tanggal;

				# mencari dulu tanggal update terakhir / kemarin
				$tanggal_kemarin = date('Y-m-d', strtotime("-1 day", strtotime($tanggal)));
				$tanggal_haid_update = $tanggal_kemarin;
				$haid_update = $this->m_models->get_data("*", "b_haid_update","WHERE id_kelas='$id_kelas' ORDER BY tanggal_update DESC limit 1");
				foreach ($haid_update as $key) {
					$tanggal_haid_update = $key->tanggal_update;
				}
			}

			# jika tanggal sekarang belum ada apdet, maka data yang akan ditampilkan adalah dari data trakhir update/kemarin
			$plus_hari = 0;
			if ($tanggal != $tanggal_haid_update) {
				$tanggal = $tanggal_haid_update;
				$plus_hari = 1;
			}
			$data['update_hari_ini'] = $plus_hari;

			$haid = array();
			# ambil semua data HAID terakhir
			$d_haid = $this->m_models->get_data("*", "b_haid","WHERE (id_siswa, tanggal)  IN (SELECT id_siswa, MAX(tanggal) FROM b_haid GROUP BY id_siswa)");
			foreach ($d_haid as $key) {
				$haid['hari_ke'][$key->id_siswa] = $key->hari_ke;
				$haid['tanggal'][$key->id_siswa] = $key->tanggal;
			}

			# ambil semua data siswa

			$kel = $this->m_models->get_data("id_kelompok_halaqah","b_kelompok_halaqah","WHERE nrp='$nrp' and id_tahun='$taktif' and status='1'");
			foreach ($kel as $k){
				$id_kel = $k->id_kelompok_halaqah;
			}

			//$data['siswa'] = $this->m_models->get_data("siswa_sma.nama_lengkap, rombongan_belajar_sma.id_siswa", "rombongan_belajar_sma", "JOIN siswa_sma ON rombongan_belajar_sma.id_siswa=siswa_sma.id_siswa WHERE id_kelas='$id_kelas' ORDER by nama_lengkap ASC");
			$data['siswa'] = $this->m_models->get_data("siswa_sma.nama_lengkap, b_kelompok_halaqah_santri.id_siswa", "siswa_sma", "JOIN b_kelompok_halaqah_santri ON b_kelompok_halaqah_santri.id_siswa=siswa_sma.id_siswa WHERE id_kelompok_halaqah='$id_kel' ORDER by nama_lengkap ASC");

			# membuat data hari haid
			$is_haid = array();
			$hari = array();
			foreach ($data['siswa'] as $key) {
				if (isset($haid['tanggal'][$key->id_siswa])) {
					if ($tanggal == $haid['tanggal'][$key->id_siswa] && ($tanggal_haid_update == $tanggal_kemarin || $tanggal_haid_update == $tanggal)) {
						$is_haid[$key->id_siswa] = '1';
						$hari[$key->id_siswa] = $haid['hari_ke'][$key->id_siswa] + $plus_hari;
					}else{
						$tanggal_akhir_haid = $haid['tanggal'][$key->id_siswa];

						$tanggal_akhir_haid_int = (int) str_replace("-", "", $tanggal_akhir_haid);
						$tanggal_sekarang_int = (int) str_replace("-", "", $tanggal_sekarang);

						if ($tanggal_sekarang_int > $tanggal_akhir_haid_int) {
							$hari[$key->id_siswa] = 0 - get_selisih_hari($tanggal_akhir_haid, $tanggal_sekarang);
						}else{
							$hari[$key->id_siswa] = 0;
						}
					}
				}else{
					$hari[$key->id_siswa] = '0';
				}
			}

			$data['is_haid'] = $is_haid;
			$data['hari'] = $hari;

			# tampilkan data ke view
			$this->load->view('boarding/entri_haid', $data); 

		}else{

			$this->session->set_flashdata('info', 'Waktu entri telah ditutup.');
			$this->load->view('boarding/notification'); 

		}

		$this->load->view('template/footer');		
	}

	function simpan_haid(){
		$nrp = $this->session->userdata['nrp'];
		// $posted  = $this->input->post(); 
		// var_dump($posted);

		$id_kelas = $this->input->post('id_kelas', TRUE);
		$tanggal = $this->input->post('tanggal', TRUE);
		$haid = array();
		$d_haid = $this->m_models->get_data("id_siswa, id_haid", "b_haid", "WHERE id_kelas='$id_kelas' AND tanggal='$tanggal'");
		foreach ($d_haid as $key) {
			$haid[$key->id_siswa] = $key->id_haid;
		}

		$siswa = $this->m_models->get_data("id_siswa, id_kelas", "rombongan_belajar_sma", "WHERE id_kelas='$id_kelas'");
		# masukan data ke array buat disimpan sekaligus
		$i = 0;
		$data = array();
		$jml_hapus = 0;
		foreach ($siswa as $key) {
			$data_post = $this->input->post($key->id_siswa, TRUE);
			#jika yang di poskan ada di ceklis, dan di data haid hari ini belum ada, maka di insert
			if ($data_post != null && !isset($haid[$key->id_siswa])) {
				if ($data_post < 1) {
					$data_post = 1;
				}

				$data[$i]['id_haid'] = '';
				$data[$i]['id_siswa'] = $key->id_siswa;
				$data[$i]['id_kelas'] = $key->id_kelas;
				$data[$i]['id_kamar'] = $this->getKamarSantri($key->id_siswa);
				$data[$i]['musyrifah'] = $nrp;
				$data[$i]['tanggal'] = $tanggal;
				$data[$i]['hari_ke'] = $data_post;
				$data[$i]['created_at'] = date("Y-m-d H:i:s");
				$i++;
			}elseif ($data_post == null && isset($haid[$key->id_siswa])) { echo $data_post;
				$this->m_models->delete_data($haid[$key->id_siswa], 'id_haid', 'b_haid');
				$jml_hapus++;
			}
		}

		# proses insert ke tabel haid
		if (count($data) > 0) {
			if ($this->m_models->save_batch($data, "b_haid") == TRUE) {
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
			}
		}elseif ($jml_hapus > 0) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}


		# cari update history
		$haid_update = $this->m_models->get_data("id_haid_update", "b_haid_update", "WHERE id_kelas='$id_kelas' AND tanggal_update='$tanggal'");
		foreach ($haid_update as $key) {
	 		$data_update = array (
			    'waktu_update' => date("H:i:s"),
			    'musyrifah' => $nrp
			);

			# proses update
			$this->m_models->update_data($key->id_haid_update, 'id_haid_update', $data_update, "b_haid_update");
		}

		if (count($haid_update) == 0) {
			# simpan update terakhir 
	 		$data_save = array (
			    'id_haid_update' => '',
			    'id_kelas'  => $id_kelas,
			    'tanggal_update'  => $tanggal,
			    'waktu_update'  => date("H:i:s"),
			    'musyrifah' => $nrp
			);

			# proses simpan data history update
			$this->m_models->save_data($data_save, "b_haid_update");	
		}

		# tampilkan data ke view
		$this->load->view('boarding/notification'); 
	}

	function getKamarSantri($id_siswa){
		$id_kamar = 0;
		$santri = $this->m_models->get_data("id_kamar", "b_kamar_santri", "WHERE id_siswa='$id_siswa' AND status='in'");
		foreach ($santri as $key) {	
			$id_kamar = $key->id_kamar;
		}	
		return $id_kamar;
	}

	function data_haid(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		//$id_kelas = $this->getKelasMusyrifah($nrp);
$ta = $this->m_models->get_data("id_tahun", "tahun_akademik", "WHERE status_berjalan='ON'");
		$id_tahun = $ta[0]->id_tahun;
		$d_musyrifah = $this->m_models->get_data("id_kelompok_halaqah,tingkatan_kelas", "b_kelompok_halaqah", "WHERE nrp='$nrp' AND id_tahun='$id_tahun' and status='1'");
		foreach ($d_musyrifah as $key) {
			$id_kelas = $key->tingkatan_kelas;
			$idkel = $key->id_kelompok_halaqah;
			
	 	}
		if ($id_kelas != 0) {
			//$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "WHERE id_kelas='$id_kelas'");
			$data['kelas'] = $this->m_models->getAll("kelas where id_kelas in (select id_kelas from rombongan_belajar_sma join b_kelompok_halaqah_santri on rombongan_belajar_sma.id_siswa = b_kelompok_halaqah_santri.id_siswa where id_kelompok_halaqah='$idkel' and rombongan_belajar_sma.id_tahun='$id_tahun'  and b_kelompok_halaqah_santri.status='in' ) ");
		}else{
			# mencari data semua kelas
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");	
		}

		# tampilkan data ke view
		$this->load->view('boarding/data_haid', $data); 

		$this->load->view('template/footer');
	}

	public function getPeriodeDataHaid(){
		$jenis_periode = $this->input->get('jenis_periode'); 
		if ($jenis_periode != null) {
			$data['jenis_periode'] = $jenis_periode;
			$this->load->view('boarding/f_periode_data_haid', $data);
		}

		$this->load->view('template/js');
	}

	function data_haid_proses(){ 
		$this->load->helper('absen');
		$jenis_periode  = $this->input->post('jenis_periode', TRUE); 
		$periode = $this->input->post('periode', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		# untuk pencarian nama tertentu
		$filter_nama = '';
		if ($nama != null) {
			$filter_nama = "AND s.nama_lengkap like '%".$nama."%'";
		}

		if ($jenis_periode == 'harian' AND $kelas != null AND $periode != null) {
			$tanggal = to_Ymd($periode);
			$filter_kelas = '';

			# cari id kelas berdasarkan nama kelas dan tahun akademik dan masukan ke filter kelas
			if ($kelas != 'all') {
				$th=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
				$tahun_akademik = $th[0]->id_tahun;
				$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
				$id_kelas = $d_kelas[0]->id_kelas;
				$filter_kelas = "AND id_kelas='".$id_kelas."'";
			}
			# mengambil data haid by pencarian
			$data['santri_haid'] = $this->m_models->get_data("s.nama_lengkap, p.nama, h.*", "b_haid h", 
				"JOIN siswa_sma s ON h.id_siswa=s.id_siswa JOIN pegawai p ON h.musyrifah=p.nrp WHERE tanggal='$tanggal' ".$filter_kelas." ".$filter_nama." ORDER BY h.hari_ke ASC, s.nama_lengkap ASC");

			# mengambil data haid pertama dari periode haid terakhir
			$haid = array();
			$d_haid = $this->m_models->get_data("*", "b_haid", "WHERE (id_siswa, tanggal)  IN (SELECT id_siswa, MAX(tanggal) FROM b_haid WHERE hari_ke='1' GROUP BY id_siswa)");
			foreach ($d_haid as $key) {
				$haid[$key->id_siswa] = $key->tanggal;
			}
			$data['pertama_haid'] = $haid;

			if ($export_excel == 'true') {
				$data['tanggal'] = $tanggal;
				$data['kelas'] = $kelas;
				$this->load->view('boarding/data_haid_harian_excel', $data);
			}else{
				$this->load->view('boarding/data_haid_harian', $data);
			}

		}elseif($jenis_periode == 'bulanan' AND $kelas != null){
			if ($kelas != 'all') {
				// $bln = $this->input->post('bln', TRUE);
				// $thn = $this->input->post('thn', TRUE);
				// $bulan = $thn.'-'.$bln;
				// $data['tanggal_akhir'] = date("t", strtotime('01-'.$bln.'-'.$thn));
				// $data['tahun'] = $thn;
				// $data['bulan'] = $bln;

				$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
				$exp = explode("-", $rentangtanggal);
				$tanggal_mulai = to_Ymd2(trim($exp[0]));
				$tanggal_sampai = to_Ymd2(trim($exp[1]));

				$data['tanggal_mulai'] = $tanggal_mulai;
				$data['jumlah_hari'] = get_selisih_hari($tanggal_mulai, $tanggal_sampai);
				$data['rentangtanggal'] = $rentangtanggal;

				# cari id kelas berdasarkan nama kelas dan tahun akademik
				$bulan_tgl1 = $tanggal_mulai;
				$tahun_akademik = $this->getTahunAkademik($bulan_tgl1);
				$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
				$id_kelas = $d_kelas[0]->id_kelas;
				$filter_kelas = "id_kelas='".$id_kelas."'";

				# mengambil data haid by pencarian
				$santri_haid = array();
				$d_santri_haid = $this->m_models->get_data("s.nama_lengkap, h.id_siswa, h.tanggal, h.hari_ke", "b_haid h", 
				"JOIN siswa_sma s ON h.id_siswa=s.id_siswa WHERE tanggal>='$tanggal_mulai' AND tanggal<='$tanggal_sampai' AND ".$filter_kelas." ".$filter_nama." ORDER BY s.nama_lengkap ASC");
				foreach ($d_santri_haid as $key) {
					$santri_haid[$key->id_siswa][$key->tanggal] = $key->hari_ke;
				}
				$data['santri_haid'] = $santri_haid;

				# mencari data santri kelas dipilih
				$data['santri'] = $this->m_models->get_data("s.nama_lengkap, r.id_siswa", "rombongan_belajar_sma r", 
				"JOIN siswa_sma s ON r.id_siswa=s.id_siswa WHERE ".$filter_kelas." ".$filter_nama." ORDER BY s.nama_lengkap ASC");

				# mencari total haid per siswa
				$total = array();
				$d_santri_haid = $this->m_models->get_data("h.id_siswa, COUNT(h.id_siswa) AS total_haid", "b_haid h", 
				"JOIN siswa_sma s ON h.id_siswa=s.id_siswa WHERE tanggal>='$tanggal_mulai' AND tanggal<='$tanggal_sampai' AND ".$filter_kelas." ".$filter_nama." GROUP BY h.id_siswa");
				foreach ($d_santri_haid as $key) {
					$total[$key->id_siswa] = $key->total_haid;
				}
				$data['total'] = $total;

				if ($export_excel == 'true') {
					$data['kelas'] = $kelas;
					$this->load->view('boarding/data_haid_bulanan_excel', $data);
				}else{
					$this->load->view('boarding/data_haid_bulanan', $data);
				}

			}else{
				$this->session->set_flashdata('info', 'Silakan pilih kelas tertentu, kriteria Semu Kelas tidak diijinkan untuk periode bulanan.');
				$this->load->view('boarding/notification'); 				
			}

		}else{
			$this->session->set_flashdata('info', 'Form pencarian belum diisi lengkap, silakan lengkapi data.');
			$this->load->view('boarding/notification'); 
		}
	}

	#poin_kelas
	function poin_kelas(){
		$this->load->view('template/header');

		$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY nama_kelas ASC");

		$this->load->view('boarding/poin_kelas', $data); 

		$this->load->view('template/footer');
	}

	function data_poin_kelas(){
		$kelas  = $this->input->post('kelas', TRUE); 
		$bulan = $this->input->post('bln', TRUE);
		$tahun = $this->input->post('thn', TRUE);

		$periode = $tahun.'-'.$bulan;
		$tanggal = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-01'));
		$tahun_akademik = $this->getTahunAkademik($tanggal);

		#cari id kelas berdasarkan tahun akademik
		$kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
		$id_kelas = $kelas[0]->id_kelas;

		$data['poin_kelas'] = $this->m_models->get_data("s.nama_lengkap, p.*, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode like '$periode%' GROUP BY p.id_siswa ORDER by s.nama_lengkap ASC");

		$data['indikator'] = $this->m_models->get_data("*", "b_indikator_poin_kelas", "WHERE status='on' ORDER by id ASC");

		$data['id_kelas'] = $id_kelas;
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		$data['tahun_akademik'] = $tahun_akademik;
	
		$this->load->view('boarding/data_poin_kelas', $data); 

	}

	function data_poin_kelas_excel($id_kelas, $bulan, $tahun, $tahun_akademik){
		$periode = $tahun.'-'.$bulan;
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;

		$data['poin_kelas'] = $this->m_models->get_data("s.nama_lengkap, p.*, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode like '$periode%' GROUP BY p.id_siswa ORDER by s.nama_lengkap ASC");

		$data['indikator'] = $this->m_models->get_data("*", "b_indikator_poin_kelas", "WHERE status='on' ORDER by id ASC");
		
		$this->load->view('boarding/data_poin_kelas_excel', $data); 
	}

	function entri_poin_kelas(){
		$kelas  = $this->input->post('kelas', TRUE); 
		$bulan = $this->input->post('bln', TRUE);
		$tahun = $this->input->post('thn', TRUE);

		$bulan_sekarang = date("Ym");
		$bulan_pilih = $tahun.$bulan;
		$selisih = $bulan_sekarang - $bulan_pilih;

		# pengajuan harus bulan berjalan atau satu bulan sebelumnya
		if ( $bulan_pilih == $bulan_sekarang OR $selisih == 1 OR $selisih == 89) {

			$periode = $tahun.'-'.$bulan;
			$tanggal = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-01'));
			$tahun_akademik = $this->getTahunAkademik($tanggal);
			$nrp = $this->session->userdata['nrp'];

			#cari id kelas berdasarkan tahun akademik
			$kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = $kelas[0]->id_kelas;

			#cek data apakah sudah ada atau belu, kalau belum entri dulu dengan data kosong
			$data_poin_kelas = $this->m_models->getRows("b_poin_kelas WHERE id_kelas='$id_kelas' AND periode like '$periode%'");

			if ($data_poin_kelas == 0) {
				# ambil semua data siswa satu kelas
				$siswa = $this->m_models->get_data("id_siswa", "rombongan_belajar_sma", "WHERE id_kelas='$id_kelas'");
				$i = 0;
				$data_save = array();
				foreach ($siswa as $key) {
					$data_save[$i]['id'] = '';
					$data_save[$i]['id_siswa'] = $key->id_siswa;
					$data_save[$i]['id_kelas'] = $id_kelas;
					$data_save[$i]['periode'] = $tanggal;
					$data_save[$i]['nik'] = $nrp;
					$data_save[$i]['indikator_1'] = 0;
					$data_save[$i]['indikator_2'] = 0;
					$data_save[$i]['indikator_3'] = 0;
					$data_save[$i]['indikator_4'] = 0;
					$data_save[$i]['indikator_5'] = 0;
					$data_save[$i]['indikator_6'] = 0;
					$data_save[$i]['indikator_7'] = 0;
					$data_save[$i]['indikator_8'] = 0;
					$data_save[$i]['indikator_9'] = 0;
					$data_save[$i]['indikator_10'] = 0;
					$data_save[$i]['created_at'] = date("Y-m-d H:i:s");
					$data_save[$i]['updated_at'] = '';
					$data_save[$i]['updated_by'] = '';
					$i++;
				}

				$this->m_models->save_batch($data_save, "b_poin_kelas");
			}

			$data['poin_kelas'] = $this->m_models->get_data("s.nama_lengkap, p.*, 
				SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
				"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode like '$periode%' GROUP BY p.id_siswa ORDER by s.nama_lengkap ASC");

			$data['indikator'] = $this->m_models->get_data("*", "b_indikator_poin_kelas", "WHERE status='on' ORDER by id ASC");

			$this->load->view('boarding/entri_poin_kelas', $data); 

		}else{
			$this->session->set_flashdata('info', 'Bulan pengajuan harus bulan berjalan atau satu bulan sebelumnya.');
			$this->load->view('boarding/notification');
		}
	

	}

	function simpan_poin_kelas(){
		$nrp = $this->session->userdata['nrp'];
		// $posted  = $this->input->post(); 
		// var_dump($posted);

		$id = $this->input->post('id_poin', TRUE);

		$indikator = $this->m_models->get_data("id", "b_indikator_poin_kelas", "WHERE status='on' ORDER by id ASC");

		for ($i=0; $i < count($id); $i++) { 
			$data[$i]['id'] = $id[$i];

			foreach ($indikator as $in) {
				$data[$i]['indikator_'.$in->id] = $this->input->post($id[$i].'_indikator_'.$in->id, TRUE);
			}
		}

		$proses = $this->m_models->update_batch($data, "b_poin_kelas", "id");
		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}
		# tampilkan data ke view
		$this->load->view('boarding/notification'); 
	}

	#poin_akumulasi
	function poin_akumulasi(){
		$this->load->view('template/header');

		$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY nama_kelas ASC");

		$this->load->view('boarding/poin_akumulasi', $data); 

		$this->load->view('template/footer');
	}

	function data_poin_akumulasi(){
		$kelas  = $this->input->post('kelas', TRUE); 
		$bulan = $this->input->post('bln', TRUE);
		$tahun = $this->input->post('thn', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		$periode = $tahun.'-'.$bulan;
		$tanggal = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-01'));
		$tahun_akademik = $this->getTahunAkademik($tanggal);

		#cari id kelas berdasarkan tahun akademik
		$kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
		$id_kelas = 0;
		if(isset($kelas[0]->id_kelas)){
			$id_kelas = $kelas[0]->id_kelas;
		}

		# QUR'AN
		# cari dari poin dengan id R0006, R0007 R0008 R0009
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND ( id_poin='R0006' OR id_poin='R0007' OR id_poin='R0008' OR id_poin='R0009') GROUP BY id_siswa ");
		$quran = array();
		foreach ($poin_santri as $key) {
			$quran[$key->id_siswa] = $key->jumlah_poin;
		}

		# BRRT kamar terbaik
		# cari dari poin dengan id R0010
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0010' GROUP BY id_siswa ");
		$brrt = array();
		foreach ($poin_santri as $key) {
			$brrt[$key->id_siswa] = $key->jumlah_poin;
		}

		# MY terbaik
		# cari dari poin dengan id R0011
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0011' GROUP BY id_siswa ");
		$my_terbaik = array();
		foreach ($poin_santri as $key) {
			$my_terbaik[$key->id_siswa] = $key->jumlah_poin;
		}

		# santri ter BAKU
		# cari dari poin dengan id R0012
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0012' GROUP BY id_siswa ");
		$santri_BAKU = array();
		foreach ($poin_santri as $key) {
			$santri_BAKU[$key->id_siswa] = $key->jumlah_poin;
		}

		# kegiatan OSIS
		# cari dari poin dengan id R0017
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0017' GROUP BY id_siswa ");
		$osis = array();
		foreach ($poin_santri as $key) {
			$osis[$key->id_siswa] = $key->jumlah_poin;
		}

		# BRRT kelas
		# cari dari poin dengan id R0018
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0018' GROUP BY id_siswa ");
		$brrt_kelas = array();
		foreach ($poin_santri as $key) {
			$brrt_kelas[$key->id_siswa] = $key->jumlah_poin;
		}

		# Kelas Prestasi
		# cari dari poin dengan id R0019
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin='R0019' GROUP BY id_siswa ");
		$kelas_prestasi = array();
		foreach ($poin_santri as $key) {
			$kelas_prestasi[$key->id_siswa] = $key->jumlah_poin;
		}
		
		# perlombaan
		# cari dari poin dengan id 
		/*$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND ( 
			   id_poin='R0020' || id_poin='R0021' || id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' 
			|| id_poin='R0026' || id_poin='R0027' || id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' 
			|| id_poin='R0033' || id_poin='R0034' || id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' 
			|| id_poin='R0039' || id_poin='R0040' || id_poin='R0041' || id_poin='R0042' || id_poin='R0043' || id_poin='R0044' 
			|| id_poin='R0045' || id_poin='R0046' || id_poin='R0047' || id_poin='R0048'
			) GROUP BY id_siswa ");*/


		# cari dari poin dengan id - id perlombaan
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND ( 
			   id_poin='R0021' || id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' 
			|| id_poin='R0027' || id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0032' 
			|| id_poin='R0033' || id_poin='R0034' || id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' 
			|| id_poin='R0039' || id_poin='R0040' || id_poin='R0041' || id_poin='R0042' || id_poin='R0043'
			) GROUP BY id_siswa ");



		$perlombaan = array();
		foreach ($poin_santri as $key) {
			$perlombaan[$key->id_siswa] = $key->jumlah_poin;
		}

		# ajuan poin kelas
		$d_poin_kelas = $this->m_models->get_data("s.nama_lengkap, p.id_siswa, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode like '$periode%' GROUP BY p.id_siswa ORDER by s.nama_lengkap ASC");
		$poin_kelas = array();
		foreach ($d_poin_kelas as $key) {
			$poin_kelas[$key->id_siswa] = $key->total;
		}	

		# total pelanggaran
		# cari dari poin dengan jenis poin punish
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$periode%' AND id_poin like 'P%' GROUP BY id_siswa ");
		$poin_pelanggaran = array();
		foreach ($poin_santri as $key) {
			$poin_pelanggaran[$key->id_siswa] = $key->jumlah_poin;
		}	

		$santri_walas = $this->m_models->get_data("s.nama_lengkap, r.id_siswa, k.nama_kelas", "rombongan_belajar_sma r", "JOIN siswa_sma s ON r.id_siswa=s.id_siswa JOIN kelas k ON r.id_kelas=k.id_kelas WHERE r.id_tahun='$tahun_akademik' AND r.id_kelas='$id_kelas' AND r.status='on' ORDER BY r.id_kelas ASC, s.nama_lengkap ASC");
		$poin_akumulasi = array();
		$i = 0;
		foreach ($santri_walas as $key) { 
			$poin_akumulasi['id_siswa'][] = $key->id_siswa;
			$poin_akumulasi['nama'][] = $key->nama_lengkap;
			$poin_akumulasi['kelas'][] = $key->nama_kelas;

			# point quran
			if (isset($quran[$key->id_siswa])) {
				$poin_akumulasi['quran'][] = $quran[$key->id_siswa];
			}else{
				$poin_akumulasi['quran'][] = 0;
			}
			# point brrt
			if (isset($brrt[$key->id_siswa])) {
				$poin_akumulasi['brrt'][] = $brrt[$key->id_siswa];
			}else{
				$poin_akumulasi['brrt'][] = 0;
			}
			# point my terbaik
			if (isset($my_terbaik[$key->id_siswa])) {
				$poin_akumulasi['my_terbaik'][] = $my_terbaik[$key->id_siswa];
			}else{
				$poin_akumulasi['my_terbaik'][] = 0;
			}
			# point SANTRI TER BAKU
			if (isset($santri_BAKU[$key->id_siswa])) {
				$poin_akumulasi['santri_BAKU'][] = $santri_BAKU[$key->id_siswa];
			}else{
				$poin_akumulasi['santri_BAKU'][] = 0;
			}
			# point SANTRI TER BAKU
			if (isset($osis[$key->id_siswa])) {
				$poin_akumulasi['osis'][] = $osis[$key->id_siswa];
			}else{
				$poin_akumulasi['osis'][] = 0;
			}
			# point BRTT KELAS
			if (isset($brrt_kelas[$key->id_siswa])) {
				$poin_akumulasi['brrt_kelas'][] = $brrt_kelas[$key->id_siswa];
			}else{
				$poin_akumulasi['brrt_kelas'][] = 0;
			}
			# point KELAS prestasi
			if (isset($kelas_prestasi[$key->id_siswa])) {
				$poin_akumulasi['kelas_prestasi'][] = $kelas_prestasi[$key->id_siswa];
			}else{
				$poin_akumulasi['kelas_prestasi'][] = 0;
			}
			# point perlombaan
			if (isset($perlombaan[$key->id_siswa])) {
				$poin_akumulasi['perlombaan'][] = $perlombaan[$key->id_siswa];
			}else{
				$poin_akumulasi['perlombaan'][] = 0;
			}
			# point kelas
			if (isset($poin_kelas[$key->id_siswa])) {
				$poin_akumulasi['poin_kelas'][] = $poin_kelas[$key->id_siswa];
			}else{
				$poin_akumulasi['poin_kelas'][] = 0;
			}
			# point pelanggaran
			if (isset($poin_pelanggaran[$key->id_siswa])) {
				$poin_akumulasi['poin_pelanggaran'][] = $poin_pelanggaran[$key->id_siswa];
			}else{
				$poin_akumulasi['poin_pelanggaran'][] = 0;
			}

			$i++;
		}
		$data['poin'] = $poin_akumulasi;
		$data['jumlah_siswa'] = $i;

		# cek apakah bulan cari merupakan bulan awal di semester, kalo iya berarti bulan sebelumnya nilai akumulasi di reset / di nol kan lagi jagi ga usah di lakukan pencarian data
		$awal_bulan_semester = $this->m_models->getRows("satuan_waktu_pendidikan WHERE tanggal_mulai like '$periode%' ");
		if ( $awal_bulan_semester == 1 ) {
			$data['poin_bulan_lalu'] = array();
		}else{
			$tanggal_dari = '0000-00-00';
			$tanggal_sampai = '0000-00-00';
			$semester = $this->m_models->get_data("tanggal_mulai", "satuan_waktu_pendidikan", "WHERE tanggal_mulai<='$tanggal' AND tanggal_selesai>='$tanggal' ");
			if (isset($semester[0]->tanggal_mulai)) {
				$tanggal_dari = $semester[0]->tanggal_mulai;
			}
			$tanggal_sampai = date('Y-m-d', strtotime($periode . '- 1 month'));
			# cari poin akhir bulan sebelumnya
			$data['poin_bulan_lalu'] = $this->getAkumulasiPoin($tanggal_dari, $tanggal_sampai, $id_kelas);
		}			
		
		if ($export_excel == 'true') {
			$data['id_kelas'] = $id_kelas;
			$data['bulan'] = $bulan;
			$data['tahun'] = $tahun;
			$data['tahun_akademik'] = $tahun_akademik;
			$this->load->view('boarding/data_poin_akumulasi_excel', $data);
		}else{
			$this->load->view('boarding/data_poin_akumulasi', $data); 
		}
	}

	function getAkumulasiPoin($tanggal_dari, $tanggal_sampai, $id_kelas){
		# QUR'AN
		# cari dari poin dengan id R0006, R0007 R0008 R0009
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( id_poin='R0006' OR id_poin='R0007' OR id_poin='R0008' OR id_poin='R0009') GROUP BY id_siswa ");
		$quran = array();
		foreach ($poin_santri as $key) {
			$quran[$key->id_siswa] = $key->jumlah_poin;
		}

		# BRRT kamar terbaik
		# cari dari poin dengan id R0010
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0010' GROUP BY id_siswa ");
		$brrt = array();
		foreach ($poin_santri as $key) {
			$brrt[$key->id_siswa] = $key->jumlah_poin;
		}

		# MY terbaik
		# cari dari poin dengan id R0011
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0011' GROUP BY id_siswa ");
		$my_terbaik = array();
		foreach ($poin_santri as $key) {
			$my_terbaik[$key->id_siswa] = $key->jumlah_poin;
		}

		# santri ter BAKU
		# cari dari poin dengan id R0012
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0012' GROUP BY id_siswa ");
		$santri_BAKU = array();
		foreach ($poin_santri as $key) {
			$santri_BAKU[$key->id_siswa] = $key->jumlah_poin;
		}

		# kegiatan OSIS
		# cari dari poin dengan id R0017
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0017' GROUP BY id_siswa ");
		$osis = array();
		foreach ($poin_santri as $key) {
			$osis[$key->id_siswa] = $key->jumlah_poin;
		}

		# BRRT kelas
		# cari dari poin dengan id R0018
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0018' GROUP BY id_siswa ");
		$brrt_kelas = array();
		foreach ($poin_santri as $key) {
			$brrt_kelas[$key->id_siswa] = $key->jumlah_poin;
		}

		# Kelas Prestasi
		# cari dari poin dengan id R0019
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin='R0019' GROUP BY id_siswa ");
		$kelas_prestasi = array();
		foreach ($poin_santri as $key) {
			$kelas_prestasi[$key->id_siswa] = $key->jumlah_poin;
		}
		
		# perlombaan
		# cari dari poin dengan id 
		/*$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			   id_poin='R0020' || id_poin='R0021' || id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' 
			|| id_poin='R0026' || id_poin='R0027' || id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' 
			|| id_poin='R0033' || id_poin='R0034' || id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' 
			|| id_poin='R0039' || id_poin='R0040' || id_poin='R0041' || id_poin='R0042' || id_poin='R0043' || id_poin='R0044' 
			|| id_poin='R0045' || id_poin='R0046' || id_poin='R0047' || id_poin='R0048'
			) GROUP BY id_siswa ");*/


		#cari dari poin dengan id id baru
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			   id_poin='R0021' || id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' 
			|| id_poin='R0027' || id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0032' 
			|| id_poin='R0033' || id_poin='R0034' || id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' 
			|| id_poin='R0039' || id_poin='R0040' || id_poin='R0041' || id_poin='R0042' || id_poin='R0043'
			) GROUP BY id_siswa ");


		$perlombaan = array();
		foreach ($poin_santri as $key) {
			$perlombaan[$key->id_siswa] = $key->jumlah_poin;
		}

		# ajuan poin kelas
		$d_poin_kelas = $this->m_models->get_data("s.nama_lengkap, p.id_siswa, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode>='$tanggal_dari' AND periode<='$tanggal_sampai' GROUP BY p.id_siswa ORDER by s.nama_lengkap ASC");
		$poin_kelas = array();
		foreach ($d_poin_kelas as $key) {
			$poin_kelas[$key->id_siswa] = $key->total;
		}	

		# total pelanggaran
		# cari dari poin dengan jenis poin punish
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin like 'P%' GROUP BY id_siswa ");
		$poin_pelanggaran = array();
		foreach ($poin_santri as $key) {
			$poin_pelanggaran[$key->id_siswa] = $key->jumlah_poin;
		}	

		$santri_walas = $this->m_models->get_data("s.nama_lengkap, r.id_siswa, k.nama_kelas", "rombongan_belajar_sma r", "JOIN siswa_sma s ON r.id_siswa=s.id_siswa JOIN kelas k ON r.id_kelas=k.id_kelas WHERE r.id_kelas='$id_kelas' ORDER BY r.id_kelas ASC, s.nama_lengkap ASC");
		$poin_akumulasi = array();
		foreach ($santri_walas as $key) { 

			# point quran
			if (isset($quran[$key->id_siswa])) {
				$poin_quran = $quran[$key->id_siswa];
			}else{
				$poin_quran = 0;
			}
			# point brrt
			if (isset($brrt[$key->id_siswa])) {
				$poin_brrt = $brrt[$key->id_siswa];
			}else{
				$poin_brrt = 0;
			}
			# point my terbaik
			if (isset($my_terbaik[$key->id_siswa])) {
				$poin_my_terbaik = $my_terbaik[$key->id_siswa];
			}else{
				$poin_my_terbaik = 0;
			}
			# point SANTRI TER BAKU
			if (isset($santri_BAKU[$key->id_siswa])) {
				$santri_BAKU = $santri_BAKU[$key->id_siswa];
			}else{
				$santri_BAKU = 0;
			}
			# point SANTRI TER BAKU
			if (isset($osis[$key->id_siswa])) {
				$poin_osis = $osis[$key->id_siswa];
			}else{
				$poin_osis = 0;
			}
			# point BRTT KELAS
			if (isset($brrt_kelas[$key->id_siswa])) {
				$poin_brrt_kelas = $brrt_kelas[$key->id_siswa];
			}else{
				$poin_brrt_kelas = 0;
			}
			# point KELAS prestasi
			if (isset($kelas_prestasi[$key->id_siswa])) {
				$poin_kelas_prestasi = $kelas_prestasi[$key->id_siswa];
			}else{
				$poin_kelas_prestasi = 0;
			}
			# point perlombaan
			if (isset($perlombaan[$key->id_siswa])) {
				$poin_perlombaan = $perlombaan[$key->id_siswa];
			}else{
				$poin_perlombaan = 0;
			}
			# point kelas
			if (isset($poin_kelas[$key->id_siswa])) {
				$poin_ajuan_kelas = $poin_kelas[$key->id_siswa];
			}else{
				$poin_ajuan_kelas = 0;
			}
			# point pelanggaran
			if (isset($poin_pelanggaran[$key->id_siswa])) {
				$poin_pelanggaran = $poin_pelanggaran[$key->id_siswa];
			}else{
				$poin_pelanggaran = 0;
			}

			$poin_saldo = $poin_quran + $poin_brrt + $poin_my_terbaik + $santri_BAKU + $poin_osis + $poin_brrt_kelas + $poin_kelas_prestasi + $poin_perlombaan + $poin_ajuan_kelas - $poin_pelanggaran;

			$poin_akumulasi[$key->id_siswa] = $poin_saldo;
		}

		return $poin_akumulasi;
	}

	function getAkumulasiGlobal($tanggal_dari, $tanggal_sampai, $id_kelas){
		# QUR'AN
		# cari dari poin dengan id R0006, R0007 R0008 R0009
		/*$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			id_poin='R0006' || id_poin='R0007' || id_poin='R0008' || id_poin='R0009' || id_poin='R0010' || id_poin='R0011' ||
			id_poin='R0012' || id_poin='R0017' || id_poin='R0018' || id_poin='R0019' || id_poin='R0020' || id_poin='R0021' ||
			id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' || id_poin='R0027' ||
			id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0033' || id_poin='R0034' ||
			id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' || id_poin='R0039' || id_poin='R0040' ||
			id_poin='R0041' || id_poin='R0042' || id_poin='R0043' || id_poin='R0044' || id_poin='R0045' || id_poin='R0046' ||
			id_poin='R0047' || id_poin='R0048'
		)");*/

		// Poin Poin Keseluruhan yang Baru
		$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			id_poin='R0006' || id_poin='R0007' || id_poin='R0008' || id_poin='R0009' || id_poin='R0010' || id_poin='R0011' ||
			id_poin='R0012' || id_poin='R0017' || id_poin='R0018' || id_poin='R0019' || id_poin='R0021' || id_poin='R0022' ||
			id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' || id_poin='R0027' || id_poin='R0028' ||
			id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0032' || id_poin='R0033' || id_poin='R0034' ||
			id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' || id_poin='R0039' || id_poin='R0040' ||
			id_poin='R0041' || id_poin='R0042' || id_poin='R0043'
		)");
		$jumlah_poin_reward = 0;
		if (isset($poin_santri[0]->jumlah_poin)) {
			$jumlah_poin_reward = $poin_santri[0]->jumlah_poin;
		}

		# ajuan poin kelas
		$d_poin_kelas = $this->m_models->get_data("s.nama_lengkap, p.id_siswa, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode>='$tanggal_dari' AND periode<='$tanggal_sampai' ");
		$poin_kelas = 0;
		foreach ($d_poin_kelas as $key) {
			$poin_kelas = $key->total;
		}	

		# total pelanggaran
		# cari dari poin dengan jenis poin punish
		$poin_santri = $this->m_models->get_data("SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin like 'P%' ");
		foreach ($poin_santri as $key) {
			$poin_pelanggaran = $key->jumlah_poin;
		}	
		if ($poin_pelanggaran == null) {
			$poin_pelanggaran = 0;
		}


		$poin_akumulasi['point_rewards'] = $jumlah_poin_reward;
		$poin_akumulasi['point_punish'] = $poin_pelanggaran;
		$poin_akumulasi['point_kelas'] = $poin_kelas;

		return $poin_akumulasi;
	}

	function getAkumulasiAkhirBulanan($tanggal_dari, $tanggal_sampai, $id_kelas){
		# QUR'AN
		# cari dari poin dengan id R0006, R0007 R0008 R0009
		/*$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			id_poin='R0006' || id_poin='R0007' || id_poin='R0008' || id_poin='R0009' || id_poin='R0010' || id_poin='R0011' ||
			id_poin='R0012' || id_poin='R0017' || id_poin='R0018' || id_poin='R0019' || id_poin='R0020' || id_poin='R0021' ||
			id_poin='R0022' || id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' || id_poin='R0027' ||
			id_poin='R0028' || id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0033' || id_poin='R0034' ||
			id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' || id_poin='R0039' || id_poin='R0040' ||
			id_poin='R0041' || id_poin='R0042' || id_poin='R0043' || id_poin='R0044' || id_poin='R0045' || id_poin='R0046' ||
			id_poin='R0047' || id_poin='R0048'
		)");*/


			// Yang Baru
			$poin_santri = $this->m_models->get_data("id_siswa, SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND ( 
			id_poin='R0006' || id_poin='R0007' || id_poin='R0008' || id_poin='R0009' || id_poin='R0010' || id_poin='R0011' ||
			id_poin='R0012' || id_poin='R0017' || id_poin='R0018' || id_poin='R0019' || id_poin='R0021' || id_poin='R0022' ||
			id_poin='R0023' || id_poin='R0024' || id_poin='R0025' || id_poin='R0026' || id_poin='R0027' || id_poin='R0028' ||
			id_poin='R0029' || id_poin='R0030' || id_poin='R0031' || id_poin='R0032' || id_poin='R0033' || id_poin='R0034' ||
			id_poin='R0035' || id_poin='R0036' || id_poin='R0037' || id_poin='R0038' || id_poin='R0039' || id_poin='R0040' ||
			id_poin='R0041' || id_poin='R0042' || id_poin='R0043'
		)");

		$jumlah_poin_reward = 0;
		if (isset($poin_santri[0]->jumlah_poin)) {
			$jumlah_poin_reward = $poin_santri[0]->jumlah_poin;
		}

		# ajuan poin kelas
		$d_poin_kelas = $this->m_models->get_data("s.nama_lengkap, p.id_siswa, 
			SUM(p.indikator_1 + p.indikator_2 + p.indikator_3 + p.indikator_4 + p.indikator_5 + p.indikator_6 + p.indikator_7 + p.indikator_8 + p.indikator_9 + p.indikator_10) as total", 
			"b_poin_kelas p", "JOIN siswa_sma s ON p.id_siswa=s.id_siswa WHERE id_kelas='$id_kelas' AND periode>='$tanggal_dari' AND periode<='$tanggal_sampai' ");
		$poin_kelas = 0;
		foreach ($d_poin_kelas as $key) {
			$poin_kelas = $key->total;
		}	

		# total pelanggaran
		# cari dari poin dengan jenis poin punish
		$poin_santri = $this->m_models->get_data("SUM(poin) AS jumlah_poin", "b_poin_santri", "WHERE id_kelas='$id_kelas' AND tanggal>='$tanggal_dari' AND tanggal<='$tanggal_sampai' AND id_poin like 'P%' ");
		$poin_pelanggaran = 0;
		foreach ($poin_santri as $key) {
			$poin_pelanggaran = $key->jumlah_poin;
		}	

		$poin_akumulasi = $jumlah_poin_reward + $poin_kelas - $poin_pelanggaran;
		return $poin_akumulasi;
	}

	#akumulasi_global
	function akumulasi_global(){
		$this->load->view('template/header');

		$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY nama_kelas ASC");

		$this->load->view('boarding/akumulasi_global', $data); 

		$this->load->view('template/footer');
	}

	function data_akumulasi_global(){
		$bulan = $this->input->post('bln', TRUE);
		$tahun = $this->input->post('thn', TRUE);

		$bulan_sekarang = date("Ym");
		$bulan_pilih = $tahun.$bulan;
		$selisih = $bulan_sekarang - $bulan_pilih;

		$periode = $tahun.'-'.$bulan;
		$tanggal = date('Y-m-d', strtotime($tahun.'-'.$bulan.'-01'));
		$tahun_akademik = $this->getTahunAkademik($tanggal);
		$nrp = $this->session->userdata['nrp'];

		# pengajuan harus bulan berjalan atau satu bulan sebelumnya
		$entri_mode = false;
		if ( $bulan_pilih==$bulan_sekarang OR $selisih==1 OR $selisih==89) {
			$entri_mode = true;
			#cek data apakah sudah ada atau belu, kalau belum entri dulu dengan data kosong
			$data_poin_akumulasi = $this->m_models->getRows("b_poin_akumulasi WHERE periode like '$periode%'");

			if ($data_poin_akumulasi == 0) {
				# ambil semua data kelas
				$kelas = $this->m_models->get_data("id_kelas, id_tingkatan_kelas", "kelas", "WHERE id_tahun='$tahun_akademik'");
				$i = 0;
				$data_save = array();
				foreach ($kelas as $key) {
					$data_save[$i]['id'] = '';
					$data_save[$i]['id_kelas'] = $key->id_kelas;
					$data_save[$i]['id_tingkatan_kelas'] = $key->id_tingkatan_kelas;
					$data_save[$i]['periode'] = $tanggal;
					$data_save[$i]['poin_program_disiplin'] = 0;
					$data_save[$i]['updated_by'] = $nrp;
					$data_save[$i]['updated_at'] = date("Y-m-d H:i:s");

					$i++;
				}

				if (isset($data_save)) {
					$this->m_models->save_batch($data_save, "b_poin_akumulasi");
				}
			}
		}
		$data['entri_mode'] = $entri_mode;

		$data['poin_kelas_7'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='8' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		$data['poin_kelas_8'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='9' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		$data['poin_kelas_9'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='10' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		# cek apakah bulan cari merupakan bulan awal di semester, kalo iya berarti bulan sebelumnya nilai akumulasi di reset / di nol kan lagi jagi ga usah di lakukan pencarian data
		$poin_bulan_lalu = array();
		$awal_bulan_semester = $this->m_models->getRows("satuan_waktu_pendidikan WHERE tanggal_mulai like '$periode%' ");
		if ( $awal_bulan_semester == 1 ) {
			# $poin_bulan_lalu kosong
		}else{
			$tanggal_dari = '0000-00-00';
			$tanggal_sampai = '0000-00-00';
			$semester = $this->m_models->get_data("tanggal_mulai", "satuan_waktu_pendidikan", "WHERE tanggal_mulai<='$tanggal' AND tanggal_selesai>='$tanggal' ");
			if (isset($semester[0]->tanggal_mulai)) {
				$tanggal_dari = $semester[0]->tanggal_mulai;
			}
			$tanggal_sampai = date('Y-m-d', strtotime($periode . '- 1 month'));
			# cari poin akhir bulan sebelumnya
			
			$kelas_akumulasi_global = $this->m_models->get_data("id_kelas", "b_poin_akumulasi", "WHERE periode like '$periode%' ");
			foreach ($kelas_akumulasi_global as $key) {
				$poin_bulan_lalu[$key->id_kelas] = $this->getAkumulasiAkhirBulanan($tanggal_dari, $tanggal_sampai, $key->id_kelas);
			}
				
		}

		# mencari akumluasi global
		$tanggal_dari = $periode.'-01';
		$tanggal_sampai = date('Y-m-d', strtotime($periode));
	//	echo $tanggal_dari . ' '.$tanggal_sampai ;
		# cari poin global bulan sekarang
		$poin_penghargaan = array();
		$poin_pelanggaran = array();
		$kelas_akumulasi_global = $this->m_models->get_data("id_kelas", "b_poin_akumulasi", "WHERE periode like '$periode%' ");
		foreach ($kelas_akumulasi_global as $key) {
			# cari sisa salod bulan lalu
			$saldo_poin_bulan_lalu = 0;
			if (isset($poin_bulan_lalu[$key->id_kelas])) {
				$saldo_poin_bulan_lalu = $poin_bulan_lalu[$key->id_kelas];
			}
			# cari akumulasi bulan sekarang
			$akumulasi_global = $this->getAkumulasiGlobal($tanggal_dari, $tanggal_sampai, $key->id_kelas);
			$poin_penghargaan[$key->id_kelas] = $akumulasi_global['point_rewards'] + $akumulasi_global['point_kelas'] + $saldo_poin_bulan_lalu;
			$poin_pelanggaran[$key->id_kelas] = $akumulasi_global['point_punish'];
		}

		$data['poin_penghargaan'] = $poin_penghargaan;
		$data['poin_pelanggaran'] = $poin_pelanggaran;
		$data['periode'] = $tahun.'-'.$bulan;
		$data['tahun_akademik'] = $tahun_akademik;

		$this->load->view('boarding/data_akumulasi_global', $data); 

	}

	function data_akumulasi_global_excel($periode, $tahun_akademik){

		$data['poin_kelas_7'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='8' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		$data['poin_kelas_8'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='9' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		$data['poin_kelas_9'] = $this->m_models->get_data("k.nama_kelas, p.id, p.id_kelas, p.poin_program_disiplin", 
			"b_poin_akumulasi p", "JOIN kelas k ON p.id_kelas=k.id_kelas WHERE p.id_tingkatan_kelas='10' AND p.periode like '$periode%' ORDER by k.nama_kelas ASC");

		# cek apakah bulan cari merupakan bulan awal di semester, kalo iya berarti bulan sebelumnya nilai akumulasi di reset / di nol kan lagi jagi ga usah di lakukan pencarian data
		$poin_bulan_lalu = array();
		$awal_bulan_semester = $this->m_models->getRows("satuan_waktu_pendidikan WHERE tanggal_mulai like '$periode%' ");
		if ( $awal_bulan_semester == 1 ) {
			# $poin_bulan_lalu kosong
		}else{
			$tanggal_dari = '0000-00-00';
			$tanggal_sampai = '0000-00-00';
			$tanggal = date("Y-m-d");
			$semester = $this->m_models->get_data("tanggal_mulai", "satuan_waktu_pendidikan", "WHERE tanggal_mulai<='$tanggal' AND tanggal_selesai>='$tanggal' ");
			if (isset($semester[0]->tanggal_mulai)) {
				$tanggal_dari = $semester[0]->tanggal_mulai;
			}
			$tanggal_sampai = date('Y-m-d', strtotime($periode . '- 1 month'));
			# cari poin akhir bulan sebelumnya
			
			$kelas_akumulasi_global = $this->m_models->get_data("id_kelas", "b_poin_akumulasi", "WHERE periode like '$periode%' ");
			foreach ($kelas_akumulasi_global as $key) {
				$poin_bulan_lalu[$key->id_kelas] = $this->getAkumulasiAkhirBulanan($tanggal_dari, $tanggal_sampai, $key->id_kelas);
			}
				
		}

		# mencari akumluasi global
		$tanggal_dari = $periode.'-01';
		$tanggal_sampai = date('Y-m-d', strtotime($periode));
	//	echo $tanggal_dari . ' '.$tanggal_sampai ;
		# cari poin global bulan sekarang
		$kelas_akumulasi_global = $this->m_models->get_data("id_kelas", "b_poin_akumulasi", "WHERE periode like '$periode%' ");
		foreach ($kelas_akumulasi_global as $key) {
			# cari sisa salod bulan lalu
			$saldo_poin_bulan_lalu = 0;
			if (isset($poin_bulan_lalu[$key->id_kelas])) {
				$saldo_poin_bulan_lalu = $poin_bulan_lalu[$key->id_kelas];
			}
			# cari akumulasi bulan sekarang
			$akumulasi_global = $this->getAkumulasiGlobal($tanggal_dari, $tanggal_sampai, $key->id_kelas);
			$poin_penghargaan[$key->id_kelas] = $akumulasi_global['point_rewards'] + $akumulasi_global['point_kelas'] + $saldo_poin_bulan_lalu;
			$poin_pelanggaran[$key->id_kelas] = $akumulasi_global['point_punish'];
		}

		$data['poin_penghargaan'] = $poin_penghargaan;
		$data['poin_pelanggaran'] = $poin_pelanggaran;
		$data['periode'] = $periode;
		$data['tahun_akademik'] = $tahun_akademik;

		$this->load->view('boarding/data_akumulasi_global_excel', $data); 

	}

	function simpan_akumulasi_global(){
		$nrp = $this->session->userdata['nrp'];
		// $posted  = $this->input->post(); 
		// var_dump($posted);

		$periode = $this->input->post('periode', TRUE);
		$kelas_akumulasi_global = $this->m_models->get_data("id", "b_poin_akumulasi", "WHERE periode like '$periode%' ");
		$i = 0;
		foreach ($kelas_akumulasi_global as $key) {
			$data[$i]['id'] = $key->id;
			$data[$i]['poin_program_disiplin'] = $this->input->post($key->id, TRUE);
			$i++;
		}

		$proses = $this->m_models->update_batch($data, "b_poin_akumulasi", "id");
		# proses simpan
		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}
		# tampilkan data ke view
		$this->load->view('boarding/notification'); 
	}

	function getLaporanUpdateSantri(){
		$periode = $this->input->get('periode');
		if ($periode == '1') {
			$periode = '30';
		}elseif ($periode == '3') {
			$periode = '90';
		}

		$data['periode'] = $periode;

		$tanggal_sekarang = date('Y-m-d');
		$tanggal_update = date('Y-m-d', strtotime("+1 day", strtotime($tanggal_sekarang)));

		for ($i=1; $i<=$periode ; $i++) { 
			$idx = $i;
			$tanggal_update = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_update)));
			$laporan_update = "Malam";
			$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
			$id_tahun = $this->getTahunAkademik($tanggal_update);
			$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);
			$update['total_santri'][$idx] = $total_santri;
			$update['santri_pulang'][$idx] = $update_santri['santri_pulang'];
			$update['santri_sakit'][$idx] = $update_santri['santri_sakit'];
			$update['persen_santri_pulang'][$idx] = ($update_santri['santri_pulang'] / $total_santri) * 100;
			$update['santri_diasrama'][$idx] = $total_santri - $update_santri['santri_pulang'];
			$update['persen_santri_diasrama'][$idx] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
			$update['tanggal_update'][$idx] = $tanggal_update;
			$update['laporan_update'][$idx] = $laporan_update;		
		}

		$data['update_santri'] = $update;

		$this->load->view('boarding/laporan_update_santri', $data); 

	}

	#santri
	function santri_by_musyrifah(){

 		# ambil data dari form pencarian
		$sekolah = $this->input->post('sekolah', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
        $tahun_akademik = $this->input->post('tahun_akademik', TRUE);

        if ($this->input->post('export', TRUE) == 'pdf' OR $this->input->post('export', TRUE) == '') {
        	$this->load->view('template/header');
        }

		if ($sekolah != null AND $tahun_akademik != null) {


	     	# kirim data form buat selected form
	     	$data['sekolahpilih'] = $sekolah;
	     	$data['tapilih'] = $tahun_akademik;
	     	$data['kelaspilih'] = $kelas;

			# pecah data untuk mendaptakn table siswa dan id_sekolah
			$exp = explode("-", $sekolah);
			$tabel_rombel = 'rombongan_belajar_'.strtolower($exp[0]);
			$tabel_siswa = 'siswa_'.strtolower($exp[0]);
			$id_sekolah = $exp[1].'%';
			$kode_pengenal = $exp[2].'%';

			# mencari data kamar santri
			$arraywhere = array('b_kamar_santri.id_siswa like ' => $kode_pengenal);
			$santri = $this->m_models->getJoin1where("b_kamar_santri.id_siswa, b_kamar_santri.id_kamar, b_kamar.nama", "b_kamar_santri", "b_kamar", "b_kamar_santri.id_kamar=b_kamar.id_kamar", $arraywhere, "b_kamar_santri.id_siswa", "ASC");
			foreach ($santri as $key) {
				$id_siswa = $key->id_siswa;
				$d_santri['kamar'][$id_siswa] = $key->nama;
				$d_santri['id_kamar'][$id_siswa] = $key->id_kamar;
			}

			# ambil data kamar untuk mecari nama asrama
			$d_asrama = $this->m_models->getJoin1("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", "b_kamar.nama", "ASC");
			foreach ($d_asrama as $key) {
				$asrama[$key->id_kamar] = $key->nama_asrama;
			}

			# mencari master data pegawai
			$d_pegawai = $this->m_models->get_data("nrp, nama, tlp", "pegawai", "");
			foreach ($d_pegawai as $key) {
				$pegawai['nama'][$key->nrp] = $key->nama;
				$pegawai['telepon'][$key->nrp] = $key->tlp;
			}

			# mencari data musyrifah
			$d_musyrifah = $this->m_models->get_data("kelas.id_kelas, kelas.nama_kelas, kelas.nrp_musyrif, kelas.nrp_musyrif2", "kelas", "WHERE id_tahun='$tahun_akademik' ORDER BY nama_kelas DESC");
			foreach ($d_musyrifah as $key) {
				$musyrifah[$key->id_kelas]['m1'] = $pegawai['nama'][$key->nrp_musyrif];
				$musyrifah[$key->id_kelas]['m2'] = $pegawai['nama'][$key->nrp_musyrif2];
			}

			$arrWhere=array($tabel_rombel.'.id_tahun ' => $tahun_akademik, $tabel_rombel.'.id_sekolah ' => $id_sekolah);

			if ($kelas != 'semua_kelas') {
				$arrWhere=array('kelas.id_kelas' => $kelas);

			}

			# JIKA DI EXPORT
			if ($this->input->post('export', TRUE) != NULL) {
				# cari data siswa dengan kriteria kondisi arrWhere di atas
				$siswa = $this->m_models->getJoin2Awhere($tabel_rombel.".*,".$tabel_siswa.".*, kelas.nama_kelas, kelas.nrp as wali_kelas", $tabel_rombel, "kelas", $tabel_rombel.".id_kelas=kelas.id_kelas",  $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arrWhere,"", $tabel_siswa.".nama_lengkap","asc");

				$jml_siswa = 0;

				foreach ($siswa as $key) {
					# cari id kamar siswa
					$nama_kamar = '';
					if (isset($d_santri['kamar'][$key->id_siswa])) {
						$nama_kamar = $d_santri['kamar'][$key->id_siswa];
					}

					$arr_nama_kamar[$key->id_kelas][] = $nama_kamar;
					$arr_kelas[] = $key->id_kelas;

					# membuat data array yang akan ditampilkan berdasarkan data yang didapat
					$arr_resume[$key->id_kelas][$nama_kamar]['id_siswa'][] = $key->id_siswa;
					$arr_resume[$key->id_kelas][$nama_kamar]['nis'][] = $key->nis;
					$arr_resume[$key->id_kelas][$nama_kamar]['nisn'][] = $key->nisn;
	 				$arr_resume[$key->id_kelas][$nama_kamar]['nama'][] = $key->nama_lengkap;
	 				$arr_resume[$key->id_kelas][$nama_kamar]['kelas'][] = $key->nama_kelas;
	 				$arr_resume[$key->id_kelas][$nama_kamar]['jk'][] = $key->jk;
	 				$arr_resume[$key->id_kelas][$nama_kamar]['kamar'][] = $nama_kamar;
	 				$arr_resume[$key->id_kelas]['musyrifah1'][] = $musyrifah[$key->id_kelas]['m1'];
	 				$arr_resume[$key->id_kelas]['musyrifah2'][] = $musyrifah[$key->id_kelas]['m2'];

	 				# hitung jumlah siswa
					$jml_siswa = $jml_siswa + 1;
				}
			}else{
				# cari data siswa dengan kriteria kondisi arrWhere di atas
				$siswa = $this->m_models->getJoin2Awhere($tabel_rombel.".*,".$tabel_siswa.".*, kelas.nama_kelas, kelas.nrp as wali_kelas", $tabel_rombel, "kelas", $tabel_rombel.".id_kelas=kelas.id_kelas",  $tabel_siswa, $tabel_rombel.".id_siswa=".$tabel_siswa.".id_siswa", $arrWhere,"", $tabel_siswa.".nama_lengkap","asc");

				$jml_siswa = 0;

				foreach ($siswa as $key) {
					# cari id kamar siswa
					//$id_kamar = $d_santri['id_kamar'][$key->id_siswa];
					
					$nama_kamar = '';
					if (isset($d_santri['kamar'][$key->id_siswa])) {
						$nama_kamar = $d_santri['kamar'][$key->id_siswa];
					}

					$arr_resume['id_siswa'][] = $key->id_siswa;
					$arr_resume['nis'][] = $key->nis;
					$arr_resume['nisn'][] = $key->nisn;
	 				$arr_resume['nama'][] = $key->nama_lengkap;
	 				$arr_resume['kelas'][] = $key->nama_kelas;
	 				$arr_resume['jk'][] = $key->jk;
	 				$arr_resume['kamar'][] = $nama_kamar;
	 				$arr_resume['musyrifah1'][] = $musyrifah[$key->id_kelas]['m1'];
	 				$arr_resume['musyrifah2'][] = $musyrifah[$key->id_kelas]['m2'];

	 				# hitung jumlah siswa
					$jml_siswa = $jml_siswa + 1;
				}				
			}


			# kirim dara lengkap
	 		$data['santri'] = $arr_resume;
			# kirim dara jumlah row data
	 		$data['jml_data'] = $jml_siswa;
			# kirim tabel siswanya
			$data['tabel_siswa'] = $tabel_siswa;
			# kirim tahun bulan cari
			//$data['bulan_cari'] = $thnbln;
			
		}


 		# ambil data sekolah yang ada simtitisnya
		$data['sekolah'] = $this->getSekolahBoarding();

		# ambil data tahun akademik
		$data['ta'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# ambil data kelas
		$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");

		if ($tahun_akademik == NULL) {
			$tahun_akademik = $this->getTahunAkademik(date('Y-m-d'));
		}

		# mencari musrifah yang sudah ada
		$data['data_musyrifah'] = $this->m_models->get_data("kelas.id_kelas, kelas.nama_kelas, kelas.nrp_musyrif, kelas.nrp_musyrif2", "kelas", "WHERE id_tahun='$tahun_akademik' AND (nrp_musyrif!='' OR nrp_musyrif2!='') ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");

		# ambil data pegawai
		$d_pegawai = $this->m_models->get_data("nrp, nama", "pegawai", "");
		foreach ($d_pegawai as $key) {
			$pegawai[$key->nrp] = $key->nama;
		}
		$data['pegawai'] = $pegawai;


		if ($this->input->post('export', TRUE) == 'pdf') {
		//	$this->load->view('template/header');
			# export pdf
			$data['kelas'] = array_unique($arr_kelas);
			$data['arr_kamar'] = $arr_nama_kamar;
			# ambil data tahun akademik
			$data['periode_ta'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik' ");

		    $this->load->library('pdf');
			$this->pdf->setPaper('A4', 'potrait');
		   	$this->pdf->load_view('boarding/santri_by_musyrifah_pdf', $data);
		   	$this->pdf->render();

		   	$this->pdf->stream("santri-by-musyrifah.pdf", array('Attachment'=>0));

		   	$this->load->view('template/footer');

		}else if ($this->input->post('export', TRUE) == 'excel') { 
			$data['kelas'] = array_unique($arr_kelas);
			$data['arr_kamar'] = $arr_nama_kamar;
			# ambil data tahun akademik
			$data['periode_ta'] = $this->m_models->get_data("periode", "tahun_akademik", "WHERE id_tahun='$tahun_akademik' ");

		   	$this->load->view('boarding/santri_by_musyrifah_excel', $data);

		}else{
		//	$this->load->view('template/header');
			# tampilkan data ke view
			$this->load->view('boarding/santri_by_musyrifah', $data);
			$this->load->view('template/footer');
		}

		//$this->load->view('template/footer');
				
	}

	function pengosongan_kamar(){
		$this->load->view('template/header');
		# Cek Level User untuk menentukan akses pembinaan
		$level_user = $this->session->userdata['hak_akses'];

		# get akses pembinaan
		$akses_pembinaaan = $this->getAksesPembinaan($level_user);


		//----------------------------------------------------------------------------------------//
		//------------------------------- MENGAMBIL DATA ASRAMA ----------------------------------//
		# ambil data asrama
		if ($akses_pembinaaan == 'PutraPutri') {
			$data['asrama'] = $this->m_models->getAll("b_asrama ORDER BY nama ASC");
		}else{
			$data['asrama'] = $this->m_models->get_data("*","b_asrama", "WHERE jenis='$akses_pembinaaan' ORDER BY id_asrama ASC");
		}
		
		# ambil data kamar		
		$arraywhere = array('b_kamar.status' => '1');
		$kamar = $this->m_models->getJoin1where("b_asrama.nama as nama_asrama, b_asrama.id_asrama, b_kamar.*", "b_kamar", "b_asrama", "b_kamar.id_asrama=b_asrama.id_asrama", $arraywhere, "b_kamar.nama", "ASC");
		$jumlah_kamar = 0;
		foreach ($kamar as $key) {
			$jumlah_kamar++;
			$d_kamar[$key->id_asrama][] = $key->nama;
			$d_id_kamar[$key->id_asrama][] = $key->id_kamar;
		}

		$data['kamar'] = $d_kamar;
		$data['id_kamar'] = $d_id_kamar;
		$data['jumlah_kamar'] = $jumlah_kamar;
		//----------------------------------------------------------------------------------------//
		//
		# ambil data tahun akademik yang sedang aktif
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");

		$this->load->view('boarding/pengosongan_kamar', $data); 

		$this->load->view('template/footer');		
	}

	function simpan_pengosongan_kamar(){
		$where_kamar = "";
		$proses = FALSE;

		$kamar = $this->input->post('kamar', TRUE);
		for ($i=0; $i<count($kamar); $i++){ 
			if ($where_kamar == "") {
				$where_kamar = "id_kamar=".$kamar[$i];
			}else{
				$where_kamar = $where_kamar." OR id_kamar=".$kamar[$i];
			}
		}

		if (count($kamar) > 0 ) {
			$ta=$this->m_models->getAll("tahun_akademik where status_berjalan='ON'");
			$id_tahun = $ta[0]->id_tahun;
			$proses = $this->m_models->holdKamar($where_kamar, $id_tahun);
		//	$proses = $this->m_models->holdKamar($where_kamar);
		}

		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Kamar berhasil dikosongkan.');
		}else{
			$this->session->set_flashdata('gagal', 'Kamar gagal dikosongkan.');
		}

		redirect('boarding/pengosongan_kamar');
	}

	#rekapitulasi_my
	function rekap_kondisi_santri(){
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$id_kelas = $this->getKelasMusyrifah($nrp);
		//$taktif = all("tahun_akademik","status_berjalan","ON","id_tahun");

		if ($id_kelas != 0) {
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "WHERE id_kelas='$id_kelas'");
			//$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "WHERE id_tingkatan_kelas='$id_tingkatan_kelas' and id_tahun='$taktif'");
		}else{
			# mencari data semua kelas
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY id_tingkatan_kelas ASC, nama_kelas ASC");	
		}

		# tampilkan data ke view
		$this->load->view('boarding/rekap_kondisi_santri', $data); 

		$this->load->view('template/footer');
	}

	function rekap_kondisi_santri_detail(){ 
		$jenis_laporan = $this->input->post('jenis_laporan', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
		$exp = explode("-", $rentangtanggal);
		$tanggal_mulai = to_Ymd2(trim($exp[0]));
		$tanggal_sampai = to_Ymd2(trim($exp[1]));


		# untuk pencarian nama tertentu
		$filter_laporan = '';
		if ($jenis_laporan != 'semua_laporan') {
			$filter_laporan = "AND u.laporan='".$jenis_laporan."'";
		}

		# cari id kelas berdasarkan nama kelas dan tahun akademik
		$filter_kelas = '';
		$tahun_akademik = $this->getTahunAkademik($tanggal_sampai);
		if ($kelas != 'semua_kelas') {
			$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = 0;
			if (isset($d_kelas[0]->id_kelas)) {
				$id_kelas = $d_kelas[0]->id_kelas;

				$filter_kelas = "AND u.id_kelas='".$id_kelas."'";
			}
		}

		# untuk pencarian nama tertentu
		$filter_nama = '';
		if ($nama != null) {
			$filter_nama = "AND s.nama_lengkap like '%".$nama."%'";
		}

		$data['update_santri'] = $this->m_models->get_data("s.nama_lengkap, k.nama_kelas, p.nama_penyakit, u.*", "b_update_santri u", "JOIN siswa_sma s ON u.id_siswa=s.id_siswa 
			JOIN kelas k ON k.id_kelas=u.id_kelas
			LEFT JOIN penyakit p ON p.id_penyakit=u.id_penyakit
			WHERE  u.tanggal >= '$tanggal_mulai' AND u.tanggal <= '$tanggal_sampai' 
			".$filter_laporan." ".$filter_kelas." ".$filter_nama."
			ORDER BY u.tanggal ASC, u.laporan ASC ");

		if ($export_excel == 'true') {
			// $data['kelas'] = $kelas;
			// $data['tahun'] = $thn;
			// $data['bulan'] = $bln;
			// $this->load->view('boarding/rekap_kondisi_santri_detail_excel', $data);
		}else{
			$this->load->view('boarding/rekap_kondisi_santri_detail', $data);
		}	
	}

	function rekap_kondisi_santri_data(){ 
		$this->load->helper('absen');

		// $jenis_laporan = $this->input->post('jenis_laporan', TRUE);
		// $kelas = $this->input->post('kelas', TRUE);
		// $nama = $this->input->post('nama', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		$rentangtanggal = $this->input->post('rentangtanggal', TRUE);
		$exp = explode("-", $rentangtanggal);
		$tanggal_mulai = to_Ymd2(trim($exp[0])); 
		$tanggal_sampai = to_Ymd2(trim($exp[1]));


		// # untuk pencarian nama tertentu
		// $filter_laporan = '';
		// if ($jenis_laporan != 'semua_laporan') {
		// 	$filter_laporan = "AND u.laporan='".$jenis_laporan."'";
		// }

		// # cari id kelas berdasarkan nama kelas dan tahun akademik
		// $filter_kelas = '';
		// $tahun_akademik = $this->getTahunAkademik($tanggal_sampai);
		// if ($kelas != 'semua_kelas') {
		// 	$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
		// 	$id_kelas = 0;
		// 	if (isset($d_kelas[0]->id_kelas)) {
		// 		$id_kelas = $d_kelas[0]->id_kelas;

		// 		$filter_kelas = "AND u.id_kelas='".$id_kelas."'";
		// 	}
		// }

		// # untuk pencarian nama tertentu
		// $filter_nama = '';
		// if ($nama != null) {
		// 	$filter_nama = "AND s.nama_lengkap like '%".$nama."%'";
		// }

		$periode =  get_selisih_hari($tanggal_mulai, $tanggal_sampai);

		$tanggal_update = date('Y-m-d', strtotime("-1 day", strtotime($tanggal_mulai)));

		for ($i=1; $i<=$periode+1 ; $i++) { 
			$idx = $i;
			$tgl=date('Y-m-d');
			$tanggal_update = date('Y-m-d', strtotime('+1 days', strtotime($tanggal_update)));
				// ECHO $tanggal_update;
			$id_tahun = $this->getTahunAkademik($tanggal_update);
			$total_santri = $this->JumlahSantriPerTanggal($tanggal_update, $id_tahun);

			$laporan_update = "Pagi";
			$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
			$update['total_santri'][$idx]['Pagi'] = $total_santri;
			$update['santri_pulang'][$idx]['Pagi'] = $update_santri['santri_pulang'];
			$update['santri_sakit'][$idx]['Pagi'] = $update_santri['santri_sakit'];
			//$update['persen_santri_pulang'][$idx] = ($update_santri['santri_pulang'] / $total_santri) * 100;
			$update['santri_diasrama'][$idx]['Pagi'] = $total_santri - $update_santri['santri_pulang'];
			//$update['persen_santri_diasrama'][$idx] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
			$update['tanggal_update'][$idx]['Pagi'] = $tanggal_update;	

			$laporan_update = "Malam";
			$update_santri = $this->GetUpdateSantri($tanggal_update, $laporan_update);
			$update['total_santri'][$idx]['Malam'] = $total_santri;
			$update['santri_pulang'][$idx]['Malam'] = $update_santri['santri_pulang'];
			$update['santri_sakit'][$idx]['Malam'] = $update_santri['santri_sakit'];
			//$update['persen_santri_pulang'][$idx] = ($update_santri['santri_pulang'] / $total_santri) * 100;
			$update['santri_diasrama'][$idx]['Malam'] = $total_santri - $update_santri['santri_pulang'];
			//$update['persen_santri_diasrama'][$idx] = (($total_santri - $update_santri['santri_pulang']) / $total_santri) * 100;
			$update['tanggal_update'][$idx]['Malam'] = $tanggal_update;	
		}

		$data['update_santri'] = $update;
		$data['periode_hari'] = $periode;

		if ($export_excel == 'true') {
			// $data['kelas'] = $kelas;
			// $data['tahun'] = $thn;
			// $data['bulan'] = $bln;
			// $this->load->view('boarding/rekap_kondisi_santri_detail_excel', $data);
		}else{
			$this->load->view('boarding/rekap_kondisi_santri_data', $data);
		}	
	}


	# Pelanggaran Harian Siswa #
	public function input_pelanggaran_harian()
         {
            $this->load->view('template/header');
            $ar = $this->session->userdata['nrp'];
            $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
            $data['sekolah'] = $this->m_models->getDataByID("sekolah","id_sekolah",$idsekolah);
            $data['golongan']=$this->m_models->getAll("pramuka_golongan");
          // $data['siswa'] = $this->m_models->getAll("pegawai where status_aktf='Aktif' order by nama asc");

            $data['nrp'] = $ar;
            $data['nama_pegawai'] = all("pegawai","nrp",$ar,"nama");
            $jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");
			$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

			$db = strtolower($kode);
			$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.status='=>'on');
			$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere," nama_lengkap","asc");
 			 	 
 			 $data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		     $data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
			
			$harini = date("Y-m-d");
			foreach($data['ta'] as $taa)
		   {
				$arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
			     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
				 $harini = date("Y-m-d");
				 
				 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
				 $arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
			     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			    	//$data['st'] = $this->m_models->getAll ("satuan_waktu_pendidikan");
			}
            $this->load->view('boarding/input_pelanggaran_harian',$data);
            $this->load->view('template/footer');
         }


         function simpan_pelanggaran_harian(){

         	$ar = $this->session->userdata['nrp'];
            $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		$tanggal_pelanggaran = $this->input->post('tanggal_pelanggaran', TRUE);
        $id_tahun  = $this->input->post('id_tahun', TRUE);
        $id_siswa  = $this->input->post('id_siswa', TRUE);
        $nama_poin_pelanggaran  = $this->input->post('nama_pelanggaran', TRUE);
        $poin_pelanggaran  = $this->input->post('poin_pelanggaran', TRUE);
        $kategori_pelanggaran  = $this->input->post('kategori_pelanggaran', TRUE);
        $hrini = date("Y-m-d");

            $jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");
			$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

			$db = strtolower($kode);
			$arraywhere=array('siswa_'.$db.'.status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.status='=>'on','siswa_'.$db.'.id_siswa' => $id_siswa,'rombongan_belajar_'.$db.'.id_tahun='=>$id_tahun);
			$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere," nama_lengkap","asc");
			foreach ($data['siswa'] as $sis)
			{
				$id_kelas = $sis->id_kelas;	


			}

				$nama_poin = str_replace("'","_",$nama_poin_pelanggaran);
 


 		$deb = array (
		    'id_pelanggaran_harian' => '',
		    'id_siswa'  => $id_siswa,
		    'id_kelas'  => $id_kelas,
		    'id_tahun'  => $id_tahun,
		    'tanggal_pelanggaran'  => $tanggal_pelanggaran,
		    'nama_poin_pelanggaran'  => $nama_poin,
		    'poin_pelanggaran'  => $poin_pelanggaran,
		    'kategori_pelanggaran'  => $kategori_pelanggaran,
		    'nrp_binsis'  => $ar,
		    'created_at'  => $hrini
		);

		# proses simpan
		if ($this->m_models->save_data($deb,"b_pelanggaran_harian") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/data_pelanggaran_harian');
	}


	function data_pelanggaran_harian(){ 
		$nrp = $this->session->userdata['nrp'];
		$id_jabatan=all("pegawai","nrp",$nrp,"id_jabatan");
		$data['nrp'] = $nrp;
        $id_sekolah = $this->m_models->getSession($nrp, "id_sekolah"); 
		$this->load->view('template/header');
		$dari=$this->input->post('dari');
		$sampai=$this->input->post('sampai');

		if (($dari != "") && ($sampai != "")){
			if($id_jabatan=="4"){
			$ar = array('tanggal_pelanggaran >='=>$dari, 'tanggal_pelanggaran <='=>$sampai);
		    $data['pelanggaran'] = $this->m_models->getJoin1where("b_pelanggaran_harian.*, nis, nama_lengkap", "b_pelanggaran_harian", "siswa_sma", "siswa_sma.id_siswa=b_pelanggaran_harian.id_siswa", $ar,"tanggal_pelanggaran","asc");
			} else {
			$ar = array('tanggal_pelanggaran >='=>$dari, 'tanggal_pelanggaran <='=>$sampai,'nrp_binsis'=>$nrp);
		    $data['pelanggaran'] = $this->m_models->getJoin1where("b_pelanggaran_harian.*, nis, nama_lengkap", "b_pelanggaran_harian", "siswa_sma", "siswa_sma.id_siswa=b_pelanggaran_harian.id_siswa", $ar,"tanggal_pelanggaran","asc");
			} 
		}
		
		$this->load->view('boarding/data_pelanggaran_harian',$data);
		$this->load->view('template/footer');
	}

	function hapus_pelanggaran_harian(){ 
		$id = $this->uri->segment(3);
		$hapus=$this->m_models->delete_data($id, "id_pelanggaran_harian", "b_pelanggaran_harian");
		if ($hapus == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus. Silahkan Cek Kembali !!!');
		}
		redirect('boarding/data_pelanggaran_harian');		
	}

	// Setting SK
	 public function setting_sk_hasil_sidang()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$data['nrp'] = $ar;
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
		
		$arry = array('id_sekolah'=> $idsekolah);
		$data['sk_sidang'] = $this->m_models->getTabelwhere("*","b_no_surat_pelanggaran",$arry,"periode_surat","asc");

		$arw = array('id_sekolah'=> $idsekolah,'id_jabatan'=> '23','status_aktf'=> 'Aktif');
		$data['peg'] = $this->m_models->getTabelwhere("*","pegawai",$arw,"nama","asc");
	
		$this->load->view('boarding/setting_sk_hasil_sidang',$data);
		$this->load->view('template/footer');
      }


      function simpan_sk_sidang(){

         	$ar = $this->session->userdata['nrp'];
            $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		$no_surat_pelanggaran = $this->input->post('no_surat_pelanggaran', TRUE);
		$bulan_sk = $this->input->post('bulan_sk', TRUE);
		$tahun_sk = $this->input->post('tahun_sk', TRUE);
		$periode_surat="".$tahun_sk."-".$bulan_sk."-00";
		$tanggal_surat = $this->input->post('tanggal_surat', TRUE);
		$nrp_penyusun = $this->input->post('nrp_penyusun', TRUE);
       
 


 		$deb = array (
		    'id_no_surat_pelanggaran' => '',
		    'id_sekolah'  => $idsekolah,
		    'no_surat_pelanggaran'  => $no_surat_pelanggaran,
		    'periode_surat'  => $periode_surat,
		    'tanggal_surat'  => $tanggal_surat,
		    'nrp_penyusun'  => $nrp_penyusun);

		# proses simpan
		if ($this->m_models->save_data($deb,"b_no_surat_pelanggaran") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/setting_sk_hasil_sidang');
	}

	function hapus_sk_hasil_sidang(){ 
		$id = $this->uri->segment(3);
		$hapus=$this->m_models->delete_data($id, "id_no_surat_pelanggaran", "b_no_surat_pelanggaran");
		if ($hapus == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus. Silahkan Cek Kembali !!!');
		}
		redirect('boarding/setting_sk_hasil_sidang');		
	}


	function print_sk_hasil_sidang(){ 
		$this->load->view('template/header');
		$nrp = $this->session->userdata['nrp'];
		$id_jabatan=all("pegawai","nrp",$nrp,"id_jabatan");
		$data['nrp'] = $nrp;
        $id_sekolah = $this->m_models->getSession($nrp, "id_sekolah"); 
		$bulan_sk=$this->input->post('bulan_sk');
		$tahun_sk=$this->input->post('tahun_sk');

		$bl_thn = $tahun_sk."-".$bulan_sk."";
		$periode = $bl_thn."-00";

		$data['periode'] = $periode;

		$tgl1 = $bl_thn."-01";
		$tgl2 = $bl_thn."-31";


		if (($bulan_sk != "") && ($tahun_sk != "")){
			//$ar = array('tanggal_pelanggaran >='=>$dari, 'tanggal_pelanggaran <='=>$sampai);
		    //$data['sk'] = $this->m_models->getJoin1where("b_pelanggaran_harian.*, nis, nama_lengkap", "b_pelanggaran_harian", "siswa_sma", "siswa_sma.id_siswa=b_pelanggaran_harian.id_siswa", $ar,"tanggal_pelanggaran","asc");
			//$data['sk'] = $this->m_models->getJoin1where("b_pelanggaran_harian.*, nis, nama_lengkap", "b_pelanggaran_harian", "siswa_sma", "siswa_sma.id_siswa=b_pelanggaran_harian.id_siswa", $ar,"tanggal_pelanggaran","asc");
				$data['sk'] = $this->m_models->getAll("b_pelanggaran_harian where tanggal_pelanggaran between '$tgl1' and '$tgl2' group by id_kelas order by id_kelas asc");
				$data['no_sk'] = $this->m_models->getAll("b_no_surat_pelanggaran where periode_surat='$periode' group by periode_surat");

				foreach ($data['sk'] as $skk){

					$hitung = $this->m_models->getRows("b_pelanggaran_harian where id_kelas='$skk->id_kelas' and tanggal_pelanggaran between '$tgl1' and '$tgl2' group by id_siswa order by id_kelas asc");
					$arr_jumlah[$periode][$skk->id_kelas] = $hitung;
				}
				$data['rjumlah'] = $arr_jumlah;




				
		}
		 
		$this->load->view('boarding/print_sk_hasil_sidang',$data);
		$this->load->view('template/footer');
	}

	function download_sk_hasil_sidang(){ 
		$nrp = $this->session->userdata['nrp'];
		$id_jabatan=all("pegawai","nrp",$nrp,"id_jabatan");
		$data['nrp'] = $nrp;
        $id_sekolah = $this->m_models->getSession($nrp, "id_sekolah"); 
		/*$bulan_sk=$this->urisegment->post('bulan_sk');
		$tahun_sk=$this->input->post('tahun_sk');*/

		$period = explode("-",$this->uri->segment(3));
		$tahun_sk = $period[0];
		$bulan_sk = $period[1];
		$id_kelas = $this->uri->segment(4);
		$data['nama_kelas'] = all("kelas","id_kelas",$id_kelas,"nama_kelas");
		$data['tahun_sk'] = $tahun_sk ;

		$bl_thn = $tahun_sk."-".$bulan_sk."";
		$periode = $bl_thn."-00";

		if($bulan_sk=="10"){
			$bl = $bulan_sk;
		} else {
			$bl = str_replace("0","",$bulan_sk);
		}

		$bulan=array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
		$data['nama_bulan'] = $bulan[$bl];


		$data['periode'] = $periode;


		$tgl1 = $bl_thn."-01";
		$tgl2 = $bl_thn."-31";


		if (($period != "") && ($id_kelas != "")){
			
				$data['sk'] = $this->m_models->getAll("b_pelanggaran_harian where tanggal_pelanggaran between '$tgl1' and '$tgl2' group by id_kelas order by id_kelas asc");
				$data['no_sk'] = $this->m_models->getAll("b_no_surat_pelanggaran where periode_surat='$periode' group by periode_surat");
				//$data['dpelanggar'] = $this->m_models->getAll("b_pelanggaran_harian where id_kelas = '$id_kelas' and tanggal_pelanggaran between '$tgl1' and '$tgl2' ");

				foreach ($data['sk'] as $skk){
					$hitung = $this->m_models->getRows("b_pelanggaran_harian where id_kelas='$skk->id_kelas' and tanggal_pelanggaran between '$tgl1' and '$tgl2' group by id_siswa order by id_kelas asc");
					$arr_jumlah[$periode][$skk->id_kelas] = $hitung;
				}
				$data['rjumlah'] = $arr_jumlah;

				// menampilkan nomor_surat

				foreach ($data['no_sk'] as $nosk){
					$data['no_surat'] = $nosk->no_surat_pelanggaran;
					$nrp_penyusun = $nosk->nrp_penyusun;
				}



				// Menampilkan Data2 Siswa yang sama namanya
				$data['dpelanggar2'] = $this->m_models->getAll("b_pelanggaran_harian join siswa_sma on b_pelanggaran_harian.id_siswa = siswa_sma.id_siswa where id_kelas = '$id_kelas' and tanggal_pelanggaran between '$tgl1' and '$tgl2' group  by b_pelanggaran_harian.id_siswa order by nama_lengkap asc ");
				foreach ($data['dpelanggar2'] as $dpl2){
					$data['dpelanggar'] = $this->m_models->getAll("b_pelanggaran_harian where id_kelas = '$id_kelas' and id_siswa='$dpl2->id_siswa' and tanggal_pelanggaran between '$tgl1' and '$tgl2' ");
					foreach ($data['dpelanggar'] as $dpl){
					   $hitung = $this->m_models->getRows("b_pelanggaran_harian where id_kelas = '$id_kelas' and id_siswa='$dpl2->id_siswa' and tanggal_pelanggaran between '$tgl1' and '$tgl2'");
					   $id_siswa = $dpl2->id_siswa;
					   $arr_cols[$id_siswa][$id_kelas] = $hitung;
					   $arr_cols[$id_siswa][$id_kelas] = $hitung;
					}

					$data['rcols'] = $arr_cols;
				}	
		}

		
		// Menampilkan Waka Kesiswaan
		$data['kes'] = $this->m_models->getAll("pegawai where id_jabatan='4'");
		foreach ($data['kes'] as $kesis){
		$data['nama_waka_sis'] = $kesis->nama;
	     }


	     // Menampilkan Waka Kesiswaan
		$data['penyusun'] = $this->m_models->getAll("pegawai where nrp='$nrp_penyusun'");
		foreach ($data['penyusun'] as $ssn){
		$data['nama_penyusun'] = $ssn->nama;
	     }

	     // Menampilkan Waka Kesiswaan
		$data['kep'] = $this->m_models->getAll("pegawai where id_jabatan='1'");
		foreach ($data['kep'] as $keps){
		$data['nama_kep'] = $keps->nama;
	     }
		 
		$this->load->view('boarding/download_sk_hasil_sidang',$data);
	}


	function input_jurnal(){

		$this->load->view("template/header");
		$id_tahun=ta_berjalan("id_tahun");
		$data['idthn']=$id_tahun;
		$data['tahun']=$this->m_models->getAll("tahun_akademik");
		$arw=array("id_tahun"=>$id_tahun);
		$data['kelas']=$this->m_models->getTabelwhere ("nama_kelas,id_kelas","kelas",$arw,"nama_kelas","asc");
		$this->load->view("boarding/input_jurnal_catatan",$data);
		$this->load->view("template/footer");
	}

	function cek_kelas(){
		$id_kelas=$this->input->get("id_kelas");
		$arkelas=array("rombongan_belajar_sma.id_kelas"=>$id_kelas);
		$data['siswa']=$this->m_models->getJoin1where("rombongan_belajar_sma.id_kelas,rombongan_belajar_sma.id_siswa,siswa_sma.nama_lengkap,siswa_sma.id_siswa", "rombongan_belajar_sma", "siswa_sma", "id_siswa",$arkelas, "siswa_sma.id_siswa", "asc");
		$this->load->view("boarding/t_siswa",$data);
	}

	function lihat_jurnal(){
		$this->load->view("template/header");
		$id_tahun=$this->input->post("id_tahun");
		//echo $id_tahun;
		$idtahun=ta_berjalan("id_tahun");
		$data['idthn']=$idtahun;
		$data['tahun']=$this->m_models->getAll("tahun_akademik");
		$arsiswa=array("rombongan_belajar_sma.id_tahun"=>$id_tahun,"jurnal_catatan.id_tahun"=>$id_tahun);
		$data['tampil_siswa']=$this->m_models->getJoin1where("rombongan_belajar_sma.id_kelas,rombongan_belajar_sma.id_siswa,jurnal_catatan.id_siswa,rombongan_belajar_sma.id_tahun, jurnal_catatan.id_tahun, jurnal_catatan.catatan", "jurnal_catatan","rombongan_belajar_sma","id_siswa", $arsiswa, "jurnal_catatan.id_siswa", "asc");
		$this->load->view("boarding/v_lihat_jurnal_catatan",$data);
		$this->load->view("template/footer");
	}

	function simpan_jurnal(){
		$id_siswa=$this->input->post("id_siswa");
		$id_kelas=$this->input->post("id_kelas");
		$catatan=$this->input->post("catatan");
		$tgl=$this->input->post("tgl");
		$id_tahun=$this->input->post("id_tahun");
		$data=array(
			'id_siswa'=>$id_siswa,
			'id_kelas'=>$id_kelas,
			'catatan'=>$catatan,
			'tgl'=>$tgl,
			'id_tahun'=>$id_tahun
		);

		$data['simpan']=$this->m_models->save_data($data,"jurnal_catatan");

		if ($data['simpan'] == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
		}

		redirect('boarding/lihat_jurnal');

	}


	// Sanksi
	function data_sanksi(){
		$this->load->view('template/header');

		# ambil data unit
		#before
		//$data['poin'] = $this->m_models->get_data("p.*, u.nama as nama_unit, s.keterangan", "b_poin p", "JOIN b_unit u ON p.id_unit=u.id_unit JOIN b_sanksi s ON s.id_sanksi=p.sanksi WHERE p.jenis='punish' ORDER BY id_poin ASC ");

		#after
		//$data['poin'] = $this->m_models->get_data("p.*, s.keterangan", "b_poin p", "JOIN b_sanksi s ON s.id_sanksi=p.sanksi WHERE p.jenis='punish' ORDER BY id_poin ASC ");

		$data['sanksi'] = $this->m_models->get_data("*", "b_sanksi", "ORDER BY ket_poin ASC");
		# tampilkan data ke view
		$this->load->view('boarding/data_sanksi', $data); 

		$this->load->view('template/footer');
	}


	# Edit Sanksi #
	function edit_sanksi(){
		$id_sanksi = $this->input->post('id_sanksi', TRUE);
		$keterangan = $this->input->post('keterangan', TRUE);
		$ket_poin = $this->input->post('ket_poin', TRUE);
		//$sanksi = $this->input->post('sanksi', TRUE);
		

 		$data = array (
		    'keterangan' => $keterangan,
		    'ket_poin' => $ket_poin
		);

		# proses simpan
		if ($this->m_models->update_data($id_sanksi, 'id_sanksi', $data, "b_sanksi") == TRUE) {
			$this->session->set_flashdata('sukses', 'Data berhasil diupdate.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal diupdate.');
		}

		redirect('boarding/data_sanksi');
	}

	function add_sanksi(){
		$this->load->view('template/header');

		$proses = false;
		$simpan = $this->input->post('simpan');

		if ($simpan != null) {
			$ket_poin = $this->input->post('ket_poin');
			$nama = $this->input->post('nama_input');

			# cari id terakhir terakhir
			$id_akhir = $this->m_models->get_data("MAX(id_poin) AS id", "b_poin", "WHERE jenis='punish' ");
			$id_akhirnya = $id_akhir[0]->id;

			if ($id_akhirnya=='') {
				$no_urut = 0;
			}else{
				$no_urut = (int) substr($id_akhirnya,1,4);
			}

			for ($i=0;$i <$jml_data;$i++){  
				//if ($nama[$i] != '' AND $ket_poin != '') { 
				if ($nama[$i] != '') { 
					# buat id baru terurut
					$no_urut++;
					$id_baru = 'P'.sprintf("%04s", $no_urut); 
					# masukan data ke array buat disimpan sekaligus
					$data[$i]['id_sanksi'] = '';
					$data[$i]['keterangan'] = $nama[$i];
					$data[$i]['ket_poin'] = $ket_poin;
				}
			}

			# proses simpan ke tabel b_poin
			if (count($data) != 0) {
				$proses = $this->m_models->save_batch($data, "b_sanksi"); 
			}
			
			# proses simpan
			if ($proses == TRUE) {
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
			}else{
				$this->session->set_flashdata('gagal', 'Data gagal disimpan.');
			}

			redirect('boarding/data_sanksi');
		}

		# ambil data unit untuk ditampilkan di form
		$data['unit'] = $this->m_models->getAll("b_unit WHERE status='1' ORDER BY nama ASC");

		$data['sanksi'] = $this->m_models->get_data("*", "b_sanksi", "ORDER BY id_sanksi ASC");
		$sanksi_json = array();
		foreach ($data['sanksi'] as $key) {
			$sanksi_json[$key->id_sanksi] = $key->keterangan;
		}

		$data['sanksi_json'] = $sanksi_json;

		$this->load->view('boarding/add_sanksi', $data); 

		$this->load->view('template/footer');
	}



	# Punish By Date #
#point_punish
	function punish_by_date(){
		$this->load->view('template/header');

		/* ------ DATA UNTUK FORM TAMBAH DATA ---- */
		# ambil walas yang login aktif
		$nrp = $this->session->userdata['nrp'];
		$level = $this->session->userdata['level_user'];


		# ambil data tahun akademik yang sedang aktif
		$id_tahun = 0;
		$data['ta'] = $this->m_models->get_data("id_tahun, periode", "tahun_akademik", "WHERE status_berjalan='ON'");
		if (isset($data['ta'][0]->id_tahun)) {
			$id_tahun = $data['ta'][0]->id_tahun;
		}
		
		$santri_walas = $this->m_models->get_data("s.nama_lengkap, r.id_siswa, k.nama_kelas", "rombongan_belajar_sma r", "JOIN siswa_sma s ON r.id_siswa=s.id_siswa JOIN kelas k ON r.id_kelas=k.id_kelas WHERE r.id_tahun='$id_tahun' AND status='on' ORDER BY r.id_kelas ASC, s.nama_lengkap ASC");
		foreach ($santri_walas as $key) {
			$d_santri_walas['id_siswa'][] = $key->id_siswa;
			$d_santri_walas['nama'][] =$key->nama_lengkap;
			$d_santri_walas['kelas'][] =$key->nama_kelas;
		}

		# kirim data santri untuk pencarian santri input point
		$data['jumlah_santri_walas'] = count($santri_walas);
		$data['santri_walas'] = $d_santri_walas;

		# mencari data poin punish
		$data['unit'] = $this->m_models->get_data("u.*", "b_poin p", "JOIN b_unit u ON u.id_unit=p.id_unit WHERE p.jenis='punish' GROUP BY p.id_unit ORDER BY u.id_unit ASC ");		

		/* ------ END DATA UNTUK FORM TAMBAH DATA ---- */

		/* ------ Data untuk tampil setelah pencarian --- */
        $ta  = $this->input->post('tahun_akademik', TRUE);
        $semester  = $this->input->post('semester', TRUE);
        $kelas  = $this->input->post('kelas', TRUE);	
        $dari  = $this->input->post('dari', TRUE);	
        $sampai  = $this->input->post('sampai', TRUE);	

        //if ($ta != null AND $kelas != null) {
	        $data[tapilih] = $ta;
	        $data[kelaspilih] = $kelas;
	        $data[semester] = $semester;

	       	# mengambil data rayon
			$rayon = $this->getRayon();

			/*if ($kelas == 'all' AND $semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish');
			}elseif ($kelas == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'b_poin.jenis' => 'punish', 'b_poin_santri.semester' => $semester);
			}elseif ($semester == 'all') {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin.jenis' => 'punish');
			} else {
				$arraywhere = array('b_poin_santri.id_tahun' => $ta, 'kelas.id_tingkatan_kelas' => $kelas, 'b_poin.jenis' => 'punish', 'b_poin_santri.semester' => $semester);

			}*/
			$tday = date("Y-m-d");
			if ($dari != '' AND $sampai != '') {
				$arraywhere = array('b_poin_santri.tanggal >= ' => $dari, 'b_poin_santri.tanggal <= ' => $sampai,'jenis'=>'punish');
			}elseif ($dari == '') {
				$arraywhere = array('b_poin_santri.tanggal' => $tday,'jenis'=>'punish');
			}

			// function getJoin4where($select, $tabel, $tabeljoin1, $idjoin1, $tabeljoin2, $idjoin2, $tabeljoin3, $idjoin3, $tabeljoin4, $idjoin4, $arraywhere, $fieldorder, $jenis_orderby) {

			
			$poin_santri = $this->m_models->getJoin4where("b_poin_santri.id_siswa,b_poin_santri.id_poin_santri,b_poin_santri.nrp,b_poin_santri.tanggal,b_poin_santri.file_bukti,b_poin_santri.file_bukti2,b_poin_santri.file_bukti3,b_poin_santri.sanksi,b_poin.nama as nama_poin,b_poin.ket_poin,b_poin.klasifikasi,b_poin.jenis, b_poin_santri.id_kamar, b_kamar.nama as nama_kamar, kelas.nama_kelas", "b_poin_santri", 
				"b_kamar", "b_poin_santri.id_kamar=b_kamar.id_kamar", 
				"kelas", "b_poin_santri.id_kelas=kelas.id_kelas", 
				"pegawai", "b_poin_santri.nrp=pegawai.nrp",
				"b_poin", "b_poin_santri.id_poin=b_poin.id_poin",
				$arraywhere, "b_poin_santri.id_siswa", "ASC");
			
			foreach ($poin_santri as $key) { 
				$id_siswa = $key->id_siswa;
				$d_santri['id_siswa'][] = $id_siswa;

				# CEK JEJANG
				$jenjang = db_siswa($id_siswa);
				$nama = all("siswa_".$jenjang, "id_siswa", $id_siswa, "nama_lengkap");
				$d_santri['nama'][] = $nama;
				$d_santri['nis'][] = substr($id_siswa, 3, strlen($id_siswa));
				$d_santri['rayon'][] = $rayon[$key->id_kamar];
				$d_santri['kamar'][] = $key->nama_kamar;
				$d_santri['kelas'][] = $key->nama_kelas;
				$d_santri['nama_poin'][] = $key->nama_poin; 
				$d_santri['ket_poin'][] = $key->ket_poin; 
				$d_santri['klasifikasi'][] = $key->klasifikasi; 
				$d_santri['sanksi'][] = $key->sanksi; 
				$d_santri['file_bukti'][] = $key->file_bukti; 
				$d_santri['file_bukti2'][] = $key->file_bukti2; 
				$d_santri['file_bukti3'][] = $key->file_bukti3;  
				$d_santri['tanggal'][] = $key->tanggal; 
				$d_santri['nrp'][] = $key->nrp; 
				$d_santri['id_poin_santri'][] = $key->id_poin_santri; 
				$d_santri['jenis'][] = $key->jenis; 
			}
			# jumlah santri yang ada di bwah walas login
			$data['jumlah_santri'] = count($poin_santri);
			# kirim data santri
			if (count($poin_santri)!=NULL) {
				$data['santri'] = $d_santri;
			}
       // }
		
		$data['tak'] = $this->m_models->get_data("id_tahun, periode, status_berjalan", "tahun_akademik", "ORDER BY periode DESC");
		# tampilkan data ke view
		$this->load->view('boarding/punish_by_date', $data); 

		$this->load->view('template/footer');
	}


# ENTRI MY PERSANTRI
	public function entri_my_persantri(){
		//menampilkan tampilan header konten
		$this->load->view('template/header');
		// menampilkan id_siswa
		$data['id_siswa'] = $this->session->userdata['nrp'];
		$ids = $this->session->userdata['nrp'];
		$taktif = all("tahun_akademik","status_berjalan","ON","id_tahun");

		$data['kel'] = $this->m_models->getAll("b_kelompok_halaqah_santri where id_siswa='$ids' and id_tahun='$taktif' and status='in'");
		foreach ($data['kel'] as $kl){
			$data['id_kelompok_halaqah'] = $kl->id_kelompok_halaqah;
			$data['nrp_musyrif'] = all("b_kelompok_halaqah","id_kelompok_halaqah",$kl->id_kelompok_halaqah,"nrp");
			$kl = $this->m_models->get_data("id_kelas", "rombongan_belajar_sma", "WHERE id_siswa='$ids' and id_tahun='$taktif'");
			foreach ($kl as $k){
				$data['id_kelas'] = $k->id_kelas;
			}
			
		}

		
		$this->load->view('boarding/entri_my_persantri',$data);
		//menampilkan tampilan footer
		$this->load->view('template/footer');
	}


	function simpan_my_bysantri(){

		//$nrp = $this->session->userdata['nrp'];

		//$id_siswa = $this->session->userdata['nrp']; 
		//$id_kel = all(""); 

		//$tanggal = $this->input->post('tanggal', TRUE);
		//$tanggal = date("Y-m-d", strtotime($tanggal));
		$tanggal = $this->input->post('tag', TRUE);

		$f_subuh = $this->input->post('f_subuh', TRUE);
		$f_dzuhur = $this->input->post('f_dzuhur', TRUE);
		$f_ashar = $this->input->post('f_ashar', TRUE);
		$f_maghrib = $this->input->post('f_maghrib', TRUE);
		$f_isya = $this->input->post('f_isya', TRUE);
		$r_subuh = $this->input->post('r_subuh', TRUE);
		$r_dzuhur1 = $this->input->post('r_dzuhur1', TRUE);
		$r_dzuhur2 = $this->input->post('r_dzuhur2', TRUE);
		//$r_ashar = $this->input->post('r_ashar', TRUE);
		$r_ashar = "0";
		$r_maghrib = $this->input->post('r_maghrib', TRUE);
		$r_isya = $this->input->post('r_isya', TRUE);
		$dhuha = $this->input->post('dhuha', TRUE);
		$tahajud = $this->input->post('tahajud', TRUE);
		$d_subuh = $this->input->post('d_subuh', TRUE);
		$d_dzuhur = $this->input->post('d_dzuhur', TRUE);
		$d_ashar = $this->input->post('d_ashar', TRUE);
		$d_maghrib = $this->input->post('d_maghrib', TRUE);
		$d_isya = $this->input->post('d_isya', TRUE);
		$sedekah = $this->input->post('sedekah', TRUE);
		$tsp = $this->input->post('tsp', TRUE);
		$s_senin_kamis = $this->input->post('s_senin_kamis', TRUE);
		$mentoring_senin = $this->input->post('mentoring_senin', TRUE);
		$murojaah = $this->input->post('murojaah', TRUE);
		$tasymi = $this->input->post('tasymi', TRUE);
		$tahsin = $this->input->post('tahsin', TRUE);
		$kajian_marifatullah = $this->input->post('kajian_marifatullah', TRUE);
		$kajian_alhikam = $this->input->post('kajian_alhikam', TRUE);
		//$s_daud = $this->input->post('s_daud', TRUE);
		$s_daud = "0";

		/*$f_subuh = '0';
		$f_dzuhur = '0';
		$f_ashar = '0';
		$f_maghrib = '0';
		$f_isya = '0';
		$r_subuh = '0';
		$r_dzuhur1 = '0';
		$r_dzuhur2 = '0';
		$r_ashar = '0';
		$r_maghrib = '0';
		$r_isya = '0';
		$dhuha = '0';
		$tahajud = '0';
		$d_subuh = '0';
		$d_dzuhur = '0';
		$d_ashar = '0';
		$d_maghrib = '0';
		$d_isya = '0';
		$sedekah = '0';
		$tsp = '0';
		$s_senin_kamis = '0';
		$s_daud = '0';

		if($this->input->post('f_subuh', TRUE) != 0){
			$f_subuh = '1';
		}
		if($this->input->post('f_dzuhur', TRUE) != 0){
			$f_dzuhur = '1';
		}
		if($this->input->post('f_ashar', TRUE) != 0){
			$f_ashar = '1';
		}
		if($this->input->post('f_maghrib', TRUE) != 0){
			$f_maghrib = '1';
		}
		if($this->input->post('f_isya', TRUE) != 0){
			$f_isya = '1';
		}
		if($this->input->post('r_subuh', TRUE) != 0){
			$r_subuh = '1';
		}
		if($this->input->post('r_dzuhur1', TRUE) != 0){
			$r_dzuhur1 = '1';
		}
		if($this->input->post('r_dzuhur2', TRUE) != 0){
			$r_dzuhur2 = '1';
		}
		if($this->input->post('r_ashar', TRUE) != 0){
			$r_ashar = '1';
		}
		if($this->input->post('r_maghrib', TRUE) != 0){
			$r_maghrib = '1';
		}
		if($this->input->post('tahajud', TRUE) != 0){
			$tahajud = '1';
		}
		if($this->input->post('r_isya', TRUE) != 0){
			$r_isya = '1';
		}
		if($this->input->post('dhuha', TRUE) != 0){
			$dhuha = '1';
		}
		if($this->input->post('d_subuh', TRUE) != 0){
			$d_subuh = '1';
		}
		if($this->input->post('d_dzuhur') != 0){
			$d_dzuhur = '1';
		}
		if($this->input->post('d_ashar') != 0){
			$d_ashar = '1';
		} 
		if($this->input->post('d_maghrib') != 0){
			$d_maghrib = '1';
		}
		if($this->input->post('d_isya') != 0){
			$d_isya = '1';
		}
		if($this->input->post('sedekah') != 0){
			$sedekah = '1';
		}
		if($this->input->post('tsp') != 0){
			$tsp = '1';
		}
		if($this->input->post('s_senin_kamis') != 0){
			$s_senin_kamis = '1';
		}
		if($this->input->post('s_daud') != 0){
			$s_daud = '1';
		}*/

		$data_save = array (
			'id_my_santri' 	=> '',
			'id_siswa' 		=> $this->input->post('id_siswa', TRUE),
			'id_kelas' 		=> $this->input->post('id_kelas', TRUE),
			'id_kelompok_halaqah' 		=> $this->input->post('id_kelompok_halaqah', TRUE),
			'tanggal' 		=> $tanggal,
			'musyrifah' 	=> $this->input->post('nrp_musyrif', TRUE),
			'f_subuh' 		=> $f_subuh,
			'f_dzuhur' 		=> $f_dzuhur,
			'f_ashar' 		=> $f_ashar,
			'f_maghrib' 	=> $f_maghrib,
			'f_isya' 		=> $f_isya,
			'r_subuh' 		=> $r_subuh,
			'r_dzuhur1' 	=> $r_dzuhur1,
			'r_dzuhur2' 	=> $r_dzuhur2,
			'r_ashar' 		=> $r_ashar,
			'r_maghrib' 	=> $r_maghrib,
			'r_isya' 		=> $r_isya,
			'tahajud' 		=> $tahajud,
			'dhuha' 		=> $dhuha,
			'd_subuh' 		=> $d_subuh,
			'd_dzuhur' 		=> $d_dzuhur,
			'd_ashar' 		=> $d_ashar,
			'd_maghrib' 	=> $d_maghrib,
			'd_isya' 		=> $d_isya,
			'sedekah' 		=> $sedekah,
			//'tsp' 			=> $tsp,
			's_senin_kamis' => $s_senin_kamis,
			's_daud' 		=> $s_daud,
			'mentoring_senin' => $mentoring_senin,
			'murojaah' 		=> $murojaah,
			'tasymi' 		=> $tasymi,
			'tahsin' 		=> $tahsin,
			'kajian_marifatullah' 		=> $kajian_marifatullah,
			'kajian_alhikam' 		=> $kajian_alhikam,
			'created_by' 	=> $this->input->post('nrp_musyrif', TRUE),
			'updated_by' 	=> '',
			'created_at' 	=> date("Y-m-d H:i:s"),
			'updated_at' 	=> '0000-00-00 00:00:00'
		);

		# proses simpan ke b_my_santri
		$proses = $this->m_models->save_data($data_save, "b_my_santri");

		if ($proses == TRUE) {
			$this->session->set_flashdata('sukses', 'Entri data berhasil disimpan.');
		}else{
			$this->session->set_flashdata('gagal', 'Entri data gagal disimpan.');
		}

		redirect('boarding/rekapitulasi_my_persantri');
	}


	function rekapitulasi_my_persantri(){
		$this->load->view('template/header');
		//$nrp = $this->session->userdata['nrp'];
		$id_siswa = $this->session->userdata['nrp'];

		$taktif = all("tahun_akademik","status_berjalan","ON","id_tahun");
		$dkel= $this->m_models->get_data("id_kelas", "rombongan_belajar_sma", "WHERE id_tahun='$taktif' and id_siswa='$id_siswa'");
		foreach ($dkel as $dk){
			$id_kelas = $dk->id_kelas;
		}

		$dsis= $this->m_models->get_data("nama_lengkap,nis,id_siswa", "siswa_sma", "WHERE id_siswa='$id_siswa'");
		foreach ($dsis as $ds){
			$nama_lengkap = $ds->nama_lengkap;
			$nis = $ds->nis;
			$idsan = $ds->id_siswa;
		}

		$data['kel'] = $this->m_models->getAll("b_kelompok_halaqah_santri where id_siswa='$id_siswa' and id_tahun='$taktif' and status='in'");
		foreach ($data['kel'] as $kl){
			$data['id_kelompok_halaqah'] = $kl->id_kelompok_halaqah;
			$data['nrp_musyrif'] = all("b_kelompok_halaqah","id_kelompok_halaqah",$kl->id_kelompok_halaqah,"nrp");
			$data[nama_musy1] = all("b_kelompok_halaqah","id_kelompok_halaqah",$kl->id_kelompok_halaqah,"nama");
			
			
		}


		$data[nama_lengkap] = $nama_lengkap;
		$data[nis] = $nis;
		$data[id_siswa] = $id_siswa;

		//$id_kelas = $this->getKelasMusyrifah($nrp);

		if ($id_kelas != 0) {
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "WHERE id_kelas='$id_kelas'");
		}else{
			# mencari data semua kelas
			$data['kelas'] = $this->m_models->get_data("nama_kelas", "kelas", "GROUP BY nama_kelas ORDER BY nama_kelas ASC");	
		}

		# tampilkan data ke view
		$this->load->view('boarding/rekapitulasi_my_persantri', $data);  

		$this->load->view('template/footer');
	}


	function rekapitulasi_my_data_persantri(){ 
		$jenis_periode  = $this->input->post('jenis_periode', TRUE); 
		$periode = $this->input->post('periode', TRUE);
		$kelas = $this->input->post('kelas', TRUE);
		$nama = $this->input->post('nama', TRUE);
		$export_excel = $this->input->post('export_excel', TRUE);

		# untuk pencarian nama tertentu
		$filter_nama = '';
		if ($nama != null) {
			$filter_nama = "AND siswa_sma.nama_lengkap like '%".$nama."%'";
		}

		/*if ($jenis_periode == 'harian' AND $kelas != null AND $periode != null) {
			$tanggal = to_Ymd($periode);

			# cari id kelas berdasarkan nama kelas dan tahun akademik
			$tahun_akademik = $this->getTahunAkademik($tanggal);
			$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = $d_kelas[0]->id_kelas;

			$data['my_santri'] = $this->m_models->get_data("siswa_smp.nama_lengkap, b_my_santri.*", "b_my_santri", "JOIN siswa_smp ON b_my_santri.id_siswa=siswa_smp.id_siswa WHERE id_kelas='$id_kelas' AND tanggal='$tanggal' ".$filter_nama." ORDER BY siswa_smp.nama_lengkap ASC");

			if ($export_excel == 'true') {
				$data['tanggal'] = $tanggal;
				$data['kelas'] = $kelas;
				$this->load->view('boarding/rekapitulasi_my_harian_excel', $data);
			}else{
				$this->load->view('boarding/rekapitulasi_my_harian', $data);
			}

		}else*/

		if($jenis_periode == 'bulanan' AND $kelas != null){
			$bln = $this->input->post('bln', TRUE);
			$thn = $this->input->post('thn', TRUE);
			$id_siswa = $this->input->post('id_siswa', TRUE);
			$bulan = $thn.'-'.$bln;
			
			

			$kalender = CAL_GREGORIAN;
			$hari = cal_days_in_month($kalender, $bln, $thn);
			$data['hari'] = $hari;
			$data['bulan'] = $bulan;

			//echo $hari."abc";


			# cari id kelas berdasarkan nama kelas dan tahun akademik
			$bulan_tgl1 = $bulan.'-01';
			//echo $bulan_tgl1;
			//$tahun_akademik = $this->getTahunAkademik($bulan_tgl1);
			$tahun_akademik = all("tahun_akademik","status_berjalan","ON","id_tahun");

			$d_kelas = $this->m_models->get_data("id_kelas", "kelas", "WHERE nama_kelas='$kelas' AND id_tahun='$tahun_akademik' ");
			$id_kelas = $d_kelas[0]->id_kelas;

			# menghitung data sebulan berdasarkan id siswa
			/*$data['my_santri'] = $this->m_models->get_data("siswa_smp.nama_lengkap, b_my_santri.*, 
				SUM(f_subuh+f_dzuhur+f_ashar+f_maghrib+f_isya) AS nc_fardhu, 
				SUM(r_subuh+r_dzuhur1+r_dzuhur2+r_maghrib+r_isya) AS nc_rawatib, 
				SUM(tahajud) As nc_tahajud,
				SUM(dhuha) As nc_dhuha,
				SUM(d_subuh+d_dzuhur+d_ashar+d_maghrib+d_isya) AS nc_dzikir,
				SUM(sedekah) As nc_sedekah,
				SUM(tsp) As nc_tsp,
				SUM(s_senin_kamis) As nc_s_senin_kamis,
				SUM(s_daud) As nc_s_daud ", "b_my_santri", "JOIN siswa_smp ON b_my_santri.id_siswa=siswa_smp.id_siswa WHERE id_kelas='$id_kelas' AND tanggal like '$bulan%' ".$filter_nama." GROUP BY b_my_santri.id_siswa ORDER BY siswa_smp.nama_lengkap ASC");*/

				$data['my_santri'] = $this->m_models->get_data("siswa_sma.nama_lengkap, b_my_santri.*, 
				SUM(f_subuh+f_dzuhur+f_ashar+f_maghrib+f_isya) AS nc_fardhu, 
				SUM(r_subuh+r_dzuhur1+r_dzuhur2+r_maghrib+r_isya) AS nc_rawatib, 
				SUM(tahajud) As nc_tahajud,
				SUM(dhuha) As nc_dhuha,
				SUM(d_subuh+d_dzuhur+d_ashar+d_maghrib+d_isya) AS nc_dzikir,
				SUM(sedekah) As nc_sedekah,
				SUM(s_senin_kamis) As nc_s_senin_kamis,
				SUM(s_daud) As nc_s_daud ", "b_my_santri", "JOIN siswa_sma ON b_my_santri.id_siswa=siswa_sma.id_siswa WHERE b_my_santri.id_siswa='$id_siswa' AND tanggal like '$bulan%' ".$filter_nama." GROUP BY b_my_santri.id_siswa ORDER BY siswa_sma.nama_lengkap ASC");


				//$data['my_santri2'] = $this->m_models->get_data("*", "b_my_santri", "WHERE id_kelas='$id_kelas' AND tanggal like '$bulan%' ORDER BY tanggal ASC");
				$data['my_santri2'] = $this->m_models->get_data("*", "b_my_santri", "WHERE id_siswa='$id_siswa' AND tanggal like '$bulan%' ORDER BY tanggal ASC");
				foreach ($data['my_santri2'] as $my){
						$id_siswa = $my->id_siswa;
						$tanggal = $my->tanggal;
						$f_sub = $my->f_subuh;
						$f_dzh = $my->f_dzuhur; 
						$f_ash = $my->f_ashar;
						$f_mag = $my->f_maghrib;
						$f_isy = $my->f_isya;

                        $r_sub = $my->r_subuh;
						$r_dzh1 = $my->r_dzuhur1;
						$r_dzh2 = $my->r_dzuhur2;
						$r_ash = $my->r_ashar;
						$r_mag = $my->r_maghrib;
						$r_isy = $my->r_isya;

						$tah = $my->tahajud;
						$dhu = $my->dhuha;

						$d_sub = $my->d_subuh;
						$d_dzh = $my->d_dzuhur;
						$d_ash = $my->d_ashar;
						$d_mag = $my->d_maghrib;
						$d_isy = $my->d_isya;

						$tl = $my->tilawah;
						$sed = $my->sedekah;
						$tp = $my->tsp;
						$hafalan = $my->hafalan;
						$alhikam = $my->alhikam;
						$marifatullah = $my->marifatullah;
						$tahsin = $my->tahsin;
						$mentoring_senin = $my->mentoring_senin;
						$murojaah = $my->murojaah;
						$tasymi = $my->tasymi;

						$senin = $my->s_senin_kamis;
						$daud = $my->s_daud;

						$arr_fsub[$id_siswa][$tanggal] = $f_sub;
						$arr_fdzh[$id_siswa][$tanggal] = $f_dzh;
						$arr_fash[$id_siswa][$tanggal] = $f_ash;
						$arr_fmag[$id_siswa][$tanggal] = $f_mag;
						$arr_fisy[$id_siswa][$tanggal] = $f_isy;

						$arr_rsub[$id_siswa][$tanggal] = $r_sub;
						$arr_rdzh1[$id_siswa][$tanggal] = $r_dzh1;
						$arr_rdzh2[$id_siswa][$tanggal] = $r_dzh2;
						$arr_rash[$id_siswa][$tanggal] = $r_ash;
						$arr_rmag[$id_siswa][$tanggal] = $r_mag;
						$arr_risy[$id_siswa][$tanggal] = $r_isy;

						$arr_tah[$id_siswa][$tanggal] = $tah;
						$arr_dhu[$id_siswa][$tanggal] = $dhu;

						$arr_dsub[$id_siswa][$tanggal] = $d_sub;
						$arr_ddzh[$id_siswa][$tanggal] = $d_dzh;
						$arr_dash[$id_siswa][$tanggal] = $d_ash;
						$arr_dmag[$id_siswa][$tanggal] = $d_mag;
						$arr_disy[$id_siswa][$tanggal] = $d_isy;

						$arr_tl[$id_siswa][$tanggal] = $tl;
						$arr_sed[$id_siswa][$tanggal] = $sed;
						$arr_tp[$id_siswa][$tanggal] = $tp;
						$arr_hafalan[$id_siswa][$tanggal] = $hafalan;
						$arr_istigfar[$id_siswa][$tanggal] = $istigfar;
						$arr_alhikam[$id_siswa][$tanggal] = $alhikam;
						$arr_marifatullah[$id_siswa][$tanggal] = $marifatullah;
						$arr_tahsin[$id_siswa][$tanggal] = $tahsin;
						$arr_mentoring_senin[$id_siswa][$tanggal] = $mentoring_senin;
						$arr_murojaah[$id_siswa][$tanggal] = $murojaah;
						$arr_tasymi[$id_siswa][$tanggal] = $tasymi;


						$arr_senin[$id_siswa][$tanggal] = $senin;
						$arr_daud[$id_siswa][$tanggal] = $daud;
				}
				$data['f_sub'] = $arr_fsub;
				$data['f_dzh'] = $arr_fdzh;
				$data['f_ash'] = $arr_fash;
				$data['f_mag'] = $arr_fmag;
				$data['f_isy'] = $arr_fisy;

				$data['r_sub'] = $arr_rsub;
				$data['r_dzh1'] = $arr_rdzh1;
				$data['r_dzh2'] = $arr_rdzh2;
				$data['r_ash'] = $arr_rash;
				$data['r_mag'] = $arr_rmag;
				$data['r_isy'] = $arr_risy;

				$data['tah'] = $arr_tah;
				$data['dhu'] = $arr_dhu;

				$data['d_sub'] = $arr_dsub;
				$data['d_dzh'] = $arr_ddzh;
				$data['d_ash'] = $arr_dash;
				$data['d_mag'] = $arr_dmag;
				$data['d_isy'] = $arr_disy;

				$data['tl'] = $arr_tl;
				$data['sed'] = $arr_sed;
				$data['tp'] = $arr_tp;
				$data['hafalan'] = $arr_hafalan;
				$data['istigfar'] = $arr_istigfar;
				$data['alhikam'] = $arr_alhikam;
				$data['marifatullah'] = $arr_marifatullah;
				$data['tahsin'] = $arr_tahsin;
				$data['mentoring_senin'] = $arr_mentoring_senin;
				$data['murojaah'] = $arr_murojaah;
				$data['tasymi'] = $arr_tasymi;

				$data['senin'] = $arr_senin;
				$data['daud'] = $arr_daud;
			# mengambil data SM aktivitas selain Shaum
			$sm = $this->m_models->get_data("aktivitas_my_utama, SUM(sm) AS nilai_sm", "b_aktivitas_my", "GROUP BY aktivitas_my_utama");
			foreach ($sm as $key) {
				$data_sm[$key->aktivitas_my_utama] = $key->nilai_sm;
			}
			$data['sm'] = $data_sm;

			# mengambil data SM buat shaum senin kamis + daud
			$data['sm_senin_kamis'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_senin_kamis'");
			$data['sm_daud'] = $this->m_models->get_data("sm", "b_aktivitas_my", "WHERE id_aktivitas_my='s_daud'");

			if ($export_excel == 'true') {
				$data['kelas'] = $kelas;
				$data['tahun'] = $thn;
				$data['bulan'] = $bln;
				$this->load->view('boarding/rekapitulasi_my_bulanan_excel', $data);
			}else{
				$this->load->view('boarding/rekapitulasi_my_bulanan_persantri', $data);
			}
		}else{
			$this->session->set_flashdata('info', 'Form pencarian belum diisi lengkap, silakan lengkapi data.');
			$this->load->view('boarding/notification'); 
		}

	}




}
?>