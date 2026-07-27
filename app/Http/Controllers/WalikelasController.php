<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Walikelas extends CI_Controller {
	 function __construct()
       {
       	error_reporting(0);
            parent::__construct();
            $this->load->helper('url');
        $this->load->library('pagination');
		$this->load->helper('global');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
    if (!isset($this->session->userdata['id_pengguna'])) {
      redirect(base_url("login"));
    }
            $this->load->library('pagination');
            $this->load->model('modelsiswa/t_siswa'); 
             $this->load->model('m_models'); //load model
       }
	   
	   
	    public function input_absen()
  {
	  $this->load->view('template/header');
	   $ar = $this->session->userdata['nrp'];
	   $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
	   $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");
		$data['jam'] = $this->m_models->getDataByID("jam_pelajaran","id_sekolah",$idsekolah);
		$data['tampilthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");			
		$data['semester'] = $this->m_models->getDataByID("satuan_waktu_pendidikan","status","on");
		
		$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
	
	foreach ($amp['tahun'] as $thn)
	{
		
		$data['periode']=$this->m_models->getAll("satuan_waktu_pendidikan where status='on' and (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')  and id_tahun='$thn->id_tahun'");

		$arraywhere=array('id_sekolah =' => $idsekolah,'id_tahun='=>$thn->id_tahun);
        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas",$arraywhere,"id_tingkatan_kelas","asc");


        	# Menampilkan ID Semester Yang Sesuai dengan tanggal har ini

        $hrini = date("Y-m-d");
        $data['period'] =  $this->m_models->getAll("satuan_waktu_pendidikan where status='on' and id_tahun='$thn->id_tahun' and tanggal_mulai <='$hrini' and tanggal_selesai >='$hrini'");

	}
	  
	    $ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
	  	$data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

      foreach($data['jpen'] as $pnd){
        $nma = strtolower($pnd->nama_jenjang);
	
        $siswa = "".$nma;

       $data['guru'] = $this->m_models->getAll("pegawai where id_sekolah='$idsekolah' order by nama");
	    }
    $this->load->view('walikelas/input_absen',$data);
    $this->load->view('template/footer');
  }
  


  public function pilihkelas()
  {
    $period = $this->input->get('periode'); 
	
	//echo $period;
	$ar = $this->session->userdata['nrp'];
	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");
	 $prd = explode("-",$period);
	$hariini = hari_indo(date("Y-m-d"));
	
	//echo $period;
	
	//Menampilkan 
	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
	
	foreach ($amp['tahun'] as $thn)
	{
    $data['tkelas'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini'  group by jadwal_mapel.id_kelas order by id_tingkatan_kelas,nama_kelas asc");
	}

    $this->load->view('walikelas/pilihkelas',$data);
  }
  
  # Menampilkan Siswa berdasarkan kelas
  public function pilsiswa()
  {
    $id_kelas = $this->input->get('id_kelas');


	//echo $period;
	$ar = $this->session->userdata['nrp'];
	
	//Menampilkan 
	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");


		$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
    
	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
	   

	  // echo $idsekolah;
       foreach($data['jpen'] as $pnd){
		 $nma = strtolower($pnd->nama_jenjang);
         $db = "".$nma;	

		//$data['tsiswa'] = $this->m_models->getAll("siswa_".$siswa." join rombongan_belajar_".$siswa." on siswa_".$siswa.".id_siswa = rombongan_belajar_".$siswa."id_siswa where rombongan_belajar_".$siswa.".id_kelas='$id_kelas' and siswa_".$siswa.".status_aktif='Aktif' order by nama_lengkap asc");

        $data['tsiswa'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
	
}

//echo"abc";

  $this->load->view('walikelas/pilihsiswa',$data);
  }




  # Simpan Absensi Siswa
  //==== Proses Simpan Agenda Kelas =========
  function simpan_absensi_siswa(){
	 $this->load->view('template/header');
	 
	   $ar = $this->session->userdata['nrp'];
	   $jb = $this->m_models->getSession($ar, "nama_jabatan");
       $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
	   
	   
	   $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");
	   

	    $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 
	   
	 
	 
        foreach($jpend['jpen'] as $pnd){
        $nma = strtolower($pnd->nama_jenjang);
        $siswa = "".$nma;
		
		$data['thn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		foreach ($data['thn'] as $tahun)
		{
		$idkelas = $this->input->post('id_kelas');

        $da['dnis'] = $this->m_models->getAll("rombongan_belajar_".$siswa." join siswa_".$siswa." on rombongan_belajar_".$siswa.".id_siswa = siswa_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$idkelas' and siswa_".$siswa.".status_aktif='Aktif'"); 
		
        foreach($da['dnis'] as $i)
            {		
                 $in = $i->id_siswa;
				 // $ids = str_replace(".","",$in); 
				 $kl = $this->input->post('kelas'.$in);
				 $absensi = $this->input->post('absensi'.$in);
				 $alasan = $this->input->post('alasan'.$in);
				 $tanggal = date("Y-m-d"); 
				 $jam = date("H:i:s");
				  $periode =$this->input->post('periode');
				// $guru = $i->nrp;
				 
				 $sesi = $this->input->post('sesi');
				 
				// echo $in;
				//Mencari ID Mata Pelajaran
	 
				 if ($in != "")
				 { 
					 $ar_absensi=array('absensi_id' => '', 
					 'user_id' => $in, 
					 'date' => $tanggal, 
					 'time_in' => '07:30:00', 
					 'time_out' => '12:00:00', 
					 'absensi' => $absensi,
					 'id_tahun' => $tahun->id_tahun, 
					 'id_satuan_waktu' => $periode,
					 'keterangan'=>$alasan,
					 'nrp_piket' => $ar);
						$data['simpan_absensi'] = $this->m_models->save_data($ar_absensi, "absensi_siswa_walikelas"); 
				 } else {

				 }
			}
		}
	  }
	if ($data['simpan_absensi'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
  redirect('walikelas/rekap_absen_bulanan');
    }


  
	public function rekap_absen_bulanan()
	  {  
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];
		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
        $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 

	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
	   
        foreach($data['jpen'] as $pnd){
		 $nma = strtolower($pnd->nama_jenjang);


         $siswa = "".$nma;
		 
		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		foreach($data['idthn'] as $thn)
		 {
			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);
		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");
		   
			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );
			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");
		
		
		  
		  // $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 
			
			  $data['kelas'] = $this->m_models->getAll("kelas where kelas.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' order by kelas.id_tingkatan_kelas asc"); 
			foreach ($data['kelas'] as $kls)
			{
				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');
				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");
			}

		$id_kelas = $this->input->post('id_kelas');
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		
		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
		if($db=="")
		{
				$db="smp";
		} else {
			$db = strtolower($nama_jenjang);

			//echo $db;
		}
		
	
		
		$tggl = $tahun."-".$bulan."";
		
		//$arrw=array('tanggal_absensi like '=> ''.$tggl.'%');
		
		//$data['hasil'] = $this->m_models->getJoin1where("*","absensi_siswa","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");
		$data['hasil'] = $this->m_models->getAll("absensi_siswa join siswa_".$db." on absensi_siswa.user_id = siswa_".$db.".id_siswa where date like '$tggl%' order by nama_lengkap asc");
		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
		
             foreach ($data['hasil'] as $hsl) {
                $id_siswa = $hsl->user_id;
				$tgl = $hsl->date;  
                $tg = explode("-",$tgl);  
				$tanggal1 = $tg[2]; 
				$absensi = $hsl->absensi;
				$data['nrp_masuk'] = $hsl->nrp_piket;
               $arr_abs[$id_siswa][$tanggal1] = $absensi;
               $arr_tgl[$id_siswa][$tanggal1] = $tgl;
              }
			  
              $data['tabs'] =  $arr_abs; 
              $data['ttgl'] =  $arr_tgl; 
			  $data['thdr'] =  $hadir;	  
		 }
	  }

	  $data['wkk'] = $this->m_models->getAll("pegawai where status_aktf='Aktif' and id_sekolah='$idsekolah' and pegawai.id_jabatan='5'");
			foreach ($data['wkk'] as $wakas){
				$data['wakasek_kurikulum'] = $wakas->nama;

			}
		$this->load->view('walikelas/rekap_absen_bulanan',$data);
		$this->load->view('template/footer');
 }

public function download_rekap_absen_siswa_bulanan()
	  {  
	
	
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];
		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
       // $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 
		
	   //$id_kelas = $this->input->post('id_kelas');
	   //$idsekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
	   
	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
	   
        foreach($data['jpen'] as $pnd){
		 $nma = strtolower($pnd->nama_jenjang);
         $siswa = "".$nma;
		 
		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		foreach($data['idthn'] as $thn)
		 {
			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);
		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");
		   
			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );
			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");
		
		
		  
		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 
			foreach ($data['kelas'] as $kls)
			{
				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');
				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");
			}
			//Menampilkan Absensi yang dipilih berdasrkan bulan dan tahun tersebut
			//mencari Data Hasil Pemeriksaan
			//Mencari nama sekolah id sekolah dll
			$uri_seg = $this->uri->segment(3);
			$ur = explode("-",$uri_seg);
		$id_kelas = $ur[0];
		$tahun = $ur[1];
		$bulan = $ur[2];
		
		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
		if($db=="")
		{
				$db="tk";
		} else {
			$db = strtolower($nama_jenjang);
		}
		
	
		
		$tggl = $tahun."-".$bulan."";
		
		$data['hasil'] = $this->m_models->getAll("absensi_siswa_walikelas join siswa_".$db." on absensi_siswa_walikelas.user_id = siswa_".$db.".id_siswa where date like '$tggl%' order by nama_lengkap asc");
		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
		
             foreach ($data['hasil'] as $hsl) {
                $id_siswa = $hsl->user_id;
				$tgl = $hsl->date;  
                $tg = explode("-",$tgl);  
				$tanggal1 = $tg[2]; 
				$absensi = $hsl->absensi;
               $arr_abs[$id_siswa][$tanggal1] = $absensi;
               $arr_tgl[$id_siswa][$tanggal1] = $tgl;
              }
			  
              $data['tabs'] =  $arr_abs; 
              $data['ttgl'] =  $arr_tgl; 
			  $data['thdr'] =  $hadir;	  
		 }
	  }

	  $data['wkk'] = $this->m_models->getAll("pegawai where status_aktf='Aktif' and id_sekolah='$idsekolah' and pegawai.id_jabatan='5'");
			foreach ($data['wkk'] as $wakas){
				$data['wakasek_kurikulum'] = $wakas->nama;

			}
		$this->load->view('walikelas/download_rekap_absen_siswa_bulanan',$data);
 } 
 
 
	
public function upload_absen(){
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
        $jabatan=$this->m_models->getSession($ar, "id_jabatan");
        $data['kategori_ujian'] = $this->m_models->getAll("m_kategori_ujian where keterangan_kategori not like '%Ulangan%' order by keterangan_kategori");
		$id_tahun=ta_berjalan("id_tahun");
		//if ($jabatan=="5"){
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_tingkatan_kelas,nama_kelas", "asc");
		/*} else {
			$ars = array('id_tahun' => $id_tahun, 'nrp'=>$nrp, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		}*/	
		
		//Mencari Tahun Ajaran Yang Sedang Aktif sekarang
		$data['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
	   
		$data['komponen'] =  $this->m_models->getAll("m_komponen_penilaian");
		$data['mapel'] =  $this->m_models->get_data("id_mapel,nama_mapel","mata_pelajaran","where id_sekolah='$idsekolah' and jenis_mapel='Mata Pelajaran' and status='on'");
		
		foreach($data['tahun'] as $th){
			$arw = array('status='=>'on', 'id_sekolah='=>$idsekolah, 'id_tahun='=>$th->id_tahun);
			$data['th'] = $th->id_tahun;
			$data['semester'] = $this->m_models->getTabelwhere("*","satuan_waktu_pendidikan",$arw,"id_satuan_waktu","asc");
		}
		
		$this->load->view('walikelas/upload_absen',$data); 
		$this->load->view('template/footer');
	}
	
	public function download_format_absen(){
		$ar = $this->session->userdata['nrp'];
		$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$id_jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");
		$namajen = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang");
		$db = strtolower($namajen);
	  	$id_kelas = $this->input->post('kelas'); 
	  	$id_tahun = ta_berjalan("id_tahun");
	  	$data['kelas'] = $this->m_models->getAll(" siswa_".$db." where id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas' and id_tahun='$id_tahun' and id_sekolah='$idsekolah' and status='on') order by nama_lengkap asc");
		
		$this->load->view('walikelas/download_format_absen',$data); 
	}


	 public function save_upload_absen(){
		$ar = $this->session->userdata['nrp'];
		$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
		foreach($data['jpen'] as $pnd){ 
			$nma = strtolower($pnd->nama_jenjang);
			$dbse = "".$nma; 
			$data['dbse']= "".$nma;
			$idtahun = $this->input->post('id_ta');
			$hrini = date("Y-m-d");
			$idtahun = all("tahun_akademik","status_berjalan","on","id_tahun");
			//$idtahun = "9";
			if($idsekolah <=9){
				$kd_s = "00".$idsekolah;
			} else {
				$kd_s = "0".$idsekolah;
			}

		//$fileName = $_FILES['file']['name']."_".$ar;
		//Mencari nama depan pegawai
			$nama_peg = all("pegawai","nrp",$ar,"nama");
			$pegg = explode(" ",$nama_peg);
			$n_peg = $pegg[0]."_".substr($pegg[1], 0,2);	
		$fileName = $ar."_".$_FILES['file']['name'];
			//$fileName = $n_peg."_".$_FILES['file']['name'];
        $config['upload_path'] = './assets/'; //buat folder dengan nama assets di root folder
        $config['file_name'] = $fileName;
        $config['allowed_types'] = 'xls|xlsx|csv|XLS|XLSX';
        $config['max_size'] = 10000;
        $this->load->library('upload');
        $this->upload->initialize($config);        
        if(! $this->upload->do_upload('file') )
        	$this->upload->display_errors();
        $media = $this->upload->data('file');
        //$inputFileName = './assets/'.$media['file_name'];
        $nama_file = str_replace (" ","_",$config['file_name']);
		//replace data
		//$inputFileName = './assets/'.$config['file_name'];
        $inputFileName = './assets/'.$nama_file;
        try { 
        	$inputFileType = IOFactory::identify($inputFileName);
        	$objReader = IOFactory::createReader($inputFileType);
        	$objPHPExcel = $objReader->load($inputFileName);
        } catch(Exception $e) {
        	die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
        }
        $sheet = $objPHPExcel->getSheet(0);
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn(); 
            for ($row = 3; $row <= $highestRow; $row++){                  //  Read a row of data into an array                 
            	$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,NULL, TRUE, FALSE);
                //Sesuaikan sama nama kolom tabel di database  
            	$id_siswa = $kd_s."".$rowData[0][0];
            	//echo $id_siswa."abc";
				$nama_kel = "-";
				
				//echo $no_kd."abc";

            	$id_mapel = $this->input->post('id_mapel');
            	$id_satuan_waktu = $this->input->post('id_satuan_waktu');
            	$id_kategori_ujian = $this->input->post('id_kategori_ujian');
            	$id_komponen_penilaian = $this->input->post('id_komponen_penilaian');
            	$tgl_ujian = date("Y-m-d");
            	$tgl_input = date("Y-m-d"); 
				$tahun = $this->input->post('tahun');
				$bulan = $this->input->post('bulan');
				$id_satuan_waktu = $this->input->post('id_satuan_waktu');
				$idtah= $this->input->post('id_ta');
            	$data['kelas'] = $this->m_models->getAll("rombongan_belajar_".$dbse." where id_siswa='$id_siswa' and id_tahun='$idtahun' and status='on'");
            	foreach($data['kelas'] as $kel){
            		$id_kelas = $kel->id_kelas;
            	}
				
            	//if ($pengetahuan != ""){
            		for($i=1; $i<=31; $i++){
						
						if($i<9){
							$tagg = "0".$i;
						} else {
							$tagg = $i;
						}
						
						$tgl = $tahun."-".$bulan."-".$tagg;
						$a = $i+2;
						//echo $rowData[0][$a]."<br>";
				$absen = $rowData[0][$i];
				
				echo $absen;
				   if($absen !=""){
					   
					   
	            	$ncalon=array(
	            		'absensi_id' => '',
	            		'user_id' => $id_siswa,
						'date' => $tgl,		
						'time_in' => "07:00:00", 
						'time_out' => "13:00:00", 
						'absensi' => $absen,
						'id_tahun' => $idtah,
						'id_satuan_waktu' => $id_satuan_waktu,
						'keterangan' => "-", 
						'nrp' => $nrp 
	            	);

						//Cek Data 
						$hitung = $this->m_models->getRows("absensi_siswa_walikelas where date='$tgl' and user_id='$id_siswa'");
				   if($hitung==0){
							$simpan_ncalon = $this->db->insert("absensi_siswa_walikelas",$ncalon);
				   } else {
					   
					   $nsiswa=array(
					'absensi' => $absen,
					); 

					
						 $aryw = array(
						'user_id' => $id_siswa,	
						'tgl' => $tgl
						);



			  $simpan_ncalon = $this->m_models->update_data2($aryw, $nsiswa, "absensi_siswa_walikelas");	 
				   }
				   }
            	}
            }
			//hapus file
            unlink($inputFileName);
        }
        if($simpan_ncalon) { 
        	echo $this->session->set_flashdata('sukses', 'Data Berhasil Diupload');
        } else {
        	echo $this->session->set_flashdata('gagal', 'Data Gagal Diupload !');
        }	
        redirect('walikelas/upload_absen');
    }

     # EKSKUL #
public function nilai_ekskul(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d H:i:s");
		$id_tahun=ta_berjalan("id_tahun");
		//if (($jabatan=="5") or ($jabatan=="12")){
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$id_sekolah);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_kelas", "asc");
		/*} else {
			$ars = array('id_tahun' => $id_tahun, 'nrp'=>$nrp);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		}*/

		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik order by id_tahun asc");

		$semester  = $this->input->post('semester', TRUE);
		$kelas  = $this->input->post('kelas', TRUE);
		$ekskul  = $this->input->post('ekskul', TRUE);
		$id_siswa  = $this->input->post('id_siswa', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		$jenis_raport  = $this->input->post('jenis_raport', TRUE);
		$no = $this->input->post('no', TRUE); 
		if (($semester != "") && ($kelas !="") && ($ekskul != "")&&($no != "")){
			$id_sekolah = all("kelas","id_kelas",$kelas,"id_sekolah");
			$ar_smt = array('id_tahun' => $id_ta, 'id_sekolah'=>$id_sekolah, "nama_satuan like"=>"%".$semester."");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;
			
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db=="")
			{
					$db="smp";
			} else {
				$db = strtolower($nama_jenjang);

				//echo $db;
			}

			for ($i=0; $i <= $no; $i++){ 
				$idsiswa=$id_siswa[$i];
				$nilai = $this->input->post('nilai'.$idsiswa, TRUE);
				$predikat = $this->input->post('predikat'.$idsiswa, TRUE); 
				if (($idsiswa != "") && ($nilai != "") && ($predikat != "")){  
					$ar = array('id_siswa'=>$idsiswa, 'id_tahun' => $id_ta, 'id_satuan_waktu'=>$id_smt, 'id_kelas'=>$kelas, 'nilai'=>$nilai, 'predikat'=>$predikat, 'ekskul'=>$ekskul, 'created_by'=>$nrp, 'created_date'=>$hariini, 'jenis_raport'=>$jenis_raport);
					$simpan=$this->m_models->save_data($ar, 'r_ekskul_'.$db.'');
				}
			}
			if ($simpan== TRUE){
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan');
			}else{
				$this->session->set_flashdata('gagal', 'Silahkan mencoba kembali !!!');
			}
			redirect('walikelas/nilai_ekskul');
		}
		
		$this->load->view('walikelas/nilai_ekskul', $data);
		$this->load->view('template/footer');
	}

	public function ceksiswaekskul(){
		$nrp=$this->session->userdata['nrp'];	
		$kelas  = $this->input->get('kelas', TRUE);
		$id_sekolah=all("kelas", "id_kelas", $kelas, "id_sekolah");
		$id_tahun=ta_berjalan("id_tahun");
		//$rbel="rombongan_belajar_sma";
		//$sswa="siswa_sma";
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$namajen = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang");
		$db = strtolower($namajen);
		$rbel="rombongan_belajar_".$db;
		$sswa="siswa_".$db;
		$ar_r = array('status_aktif =' => 'Aktif', $rbel.".id_kelas"=>$kelas, $rbel.".id_tahun"=>$id_tahun, $rbel.".id_sekolah"=>$id_sekolah);
		$data['rombel'] = $this->m_models->getJoin1where("*", $rbel, $sswa, "$rbel.id_siswa=$sswa.id_siswa", $ar_r, "nama_lengkap", "asc");
		$this->load->view('walikelas/ceksiswaekskul', $data);
	}


	public function lihatekskul(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");
		/*if (($jabatan=="5") or ($jabatan=="12")){
			$ars = array('id_tahun' => $id_tahun);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		} else {*/
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$id_sekolah);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_kelas", "asc");
		//}

		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik where id_tahun >='11' order by id_tahun asc");		
		$smt  = $this->input->post('smt', TRUE);
		$kelas  = $this->input->post('kelas', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		$jenis  = $this->input->post('jenis', TRUE);
		if (($smt != "") && ($kelas != "") && ($id_ta != "")){
			
			$id_sekolah = all("kelas","nama_kelas",$kelas,"id_sekolah");
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db=="")
			{
					$db="smp";
			} else {
				$db = strtolower($nama_jenjang);

				//echo $db;
			}
			
			
			
			$ar_smt = array('id_tahun' => $id_ta, 'id_sekolah'=>$id_sekolah, "nama_satuan like"=>"%".$smt."%");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;

			$ars = array('id_tahun' => $id_ta, 'nama_kelas'=>$kelas);
			$kls = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
			$id_kelas=$kls[0]->id_kelas;
			$data['nama_kelas']=$kelas;

			$data['siswa']=$this->m_models->get_data("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nisn from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nisn, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas') group by id_siswa");
			foreach ($data['siswa'] as $s) {
				$data['ekskul'][$s->id_siswa]=$this->m_models->get_data("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nisn from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nisn, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa='$s->id_siswa' and jenis_raport='$jenis' group by ekskul order by id_ekskul desc");
			}
			$data['jekskul']=$this->m_models->get_data_rows("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and jenis_raport='$jenis' and id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas') group by ekskul order by id_ekskul desc");
		}
		
		$this->load->view('walikelas/lihatekskul', $data);
		$this->load->view('template/footer');
	}	


public function upload_ekskul(){
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
        $jabatan=$this->m_models->getSession($ar, "id_jabatan");
        $data['kategori_ujian'] = $this->m_models->getAll("m_kategori_ujian where keterangan_kategori not like '%Ulangan%' order by keterangan_kategori");
		$id_tahun=ta_berjalan("id_tahun");
		//if ($jabatan=="5"){
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_tingkatan_kelas,nama_kelas", "asc");
		/*} else {
			$ars = array('id_tahun' => $id_tahun, 'nrp'=>$nrp, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		}*/	
		
		//Mencari Tahun Ajaran Yang Sedang Aktif sekarang
		$data['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        //$idsekolah = $this->m_models->getSession($ar, "id_sekolah");
        $idsekolah = 6;
	   
		$data['komponen'] =  $this->m_models->getAll("m_komponen_penilaian");
		$data['mapel'] =  $this->m_models->get_data("id_mapel,nama_mapel","mata_pelajaran","where id_sekolah='$idsekolah' and jenis_mapel='Mata Pelajaran' and status='on'");
		
		foreach($data['tahun'] as $th){
			$arw = array('status='=>'on', 'id_sekolah='=>$idsekolah, 'id_tahun='=>$th->id_tahun);
			$data['th'] = $th->id_tahun;
			$data['semester'] = $this->m_models->getTabelwhere("*","satuan_waktu_pendidikan",$arw,"id_satuan_waktu","asc");
		}
		
		$this->load->view('walikelas/upload_ekskul',$data); 
		$this->load->view('template/footer');
	}	


	public function editekskul(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");

		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik order by id_tahun asc");		
		$smt  = $this->input->post('smt', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		if (($smt != "") && ($id_ta != "")){
			$ar_smt = array('id_tahun' => $id_ta, "nama_satuan like"=>"%".$smt."%");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;

			$data['ekskul']=$this->m_models->get_data("*", "r_ekskul_sma", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' group by ekskul, id_kelas order by ekskul, id_kelas asc");
		}
		
		$this->load->view('walikelas/editekskul', $data);
		$this->load->view('template/footer');
	}

	public function e_ekskul(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");

		$id_ekskul = $this->uri->segment(3);
		$data['dekskul']=$this->m_models->get_data("id_kelas, ekskul, id_satuan_waktu, id_tahun", "r_ekskul_sma", " where id_ekskul='$id_ekskul'");
		$data['ekskul']=$this->m_models->get_data("(select nis from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nis, (select nisn from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nisn, (select nama_lengkap from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nama, r_ekskul_sma.*", "r_ekskul_sma", " where id_kelas='".$data['dekskul'][0]->id_kelas."' and ekskul='".$data['dekskul'][0]->ekskul."' and id_tahun='".$data['dekskul'][0]->id_tahun."' and id_satuan_waktu='".$data['dekskul'][0]->id_satuan_waktu."' order by id_siswa asc");
		

		$idekskul  = $this->input->post('id_ekskul', TRUE); 
		if ((count($idekskul) != "")){ 
			for ($i=0; $i <= count($idekskul); $i++){ 
				$i_ekskul=$idekskul[$i];
				$nilai = $this->input->post('nilai'.$i_ekskul, TRUE);
				$predikat = $this->input->post('predikat'.$i_ekskul, TRUE);  //echo "$i_ekskul $nilai $predikat";
				if (($i_ekskul != "") && ($nilai != "") && ($predikat != "")){
					$ar = array('nilai'=>$nilai, 'predikat'=>$predikat);
					$simpan=$this->m_models->update_data($i_ekskul, "id_ekskul", $ar, 'r_ekskul_sma');
				}
			}
			if ($simpan== TRUE){
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan');
			}else{
				$this->session->set_flashdata('gagal', 'Silahkan mencoba kembali !!!');
			}
			redirect('walikelas/editekskul');
		}


		$this->load->view('walikelas/e_ekskul', $data);
		$this->load->view('template/footer');
	}

  
   






# EKSTRAKURIKULER SMP #
public function nilai_ekskulsmp(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");
		if (($jabatan=="5") or ($jabatan=="12")){
			$ars = array('id_tahun' => $id_tahun);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		} else {
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$id_sekolah, 'nrp'=>$nrp);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_kelas", "asc");
		}

		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik order by id_tahun asc");

		$semester  = $this->input->post('semester', TRUE);
		$kelas  = $this->input->post('kelas', TRUE);
		//$ekskul  = $this->input->post('ekskul', TRUE);
		$id_siswa  = $this->input->post('id_siswa', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		$id_ekskul  = $this->input->post('id_ekskul', TRUE);
		$jenis_raport  = $this->input->post('jenis_raport', TRUE);
		$no = $this->input->post('no', TRUE); 
		if (($semester != "") && ($kelas !="")&&($no != "")){
			$id_sekolah = all("kelas","id_kelas",$kelas,"id_sekolah");
			$ar_smt = array('id_tahun' => $id_ta, 'id_sekolah'=>$id_sekolah, "nama_satuan like"=>"%".$semester."");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;
			
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db=="")
			{
					$db="smp";
			} else {
				$db = strtolower($nama_jenjang);

				//echo $db;
			}
				//echo $no."abc";
			for ($i=0; $i <= $no; $i++){ 
				$idsiswa=$id_siswa[$i];
				$id_ekskul = $this->input->post('id_ekskul'.$idsiswa, TRUE);
				$predikat = $this->input->post('predikat'.$idsiswa, TRUE); 
				$nilai = "0"; 
				
				if (($idsiswa != "") && ($predikat != "")){  
					//nAMA eKSKUL
					$ekskul = all("ekskul_nama_ekskul","id_nama_ekskul",$id_ekskul,"nama_ekskul");
					$ar = array('id_siswa'=>$idsiswa, 'id_tahun' => $id_ta, 'id_satuan_waktu'=>$id_smt, 'id_kelas'=>$kelas, 'nilai'=>$nilai, 'predikat'=>$predikat, 'ekskul'=>$ekskul, 'created_by'=>$nrp, 'created_date'=>$hariini, 'jenis_raport'=>$jenis_raport, 'id_nama_ekskul'=>$id_ekskul);
					$simpan=$this->m_models->save_data($ar, 'r_ekskul_'.$db.'');
				}
			}
			if ($simpan== TRUE){
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan');
			}else{
				$this->session->set_flashdata('gagal', 'Silahkan mencoba kembali !!!');
			}
			redirect('walikelas/nilai_ekskulsmp');
		}
		
		$this->load->view('walikelas/nilai_ekskulsmp', $data);
		$this->load->view('template/footer');
	}

	public function ceksiswaekskulsmp(){
		$nrp=$this->session->userdata['nrp'];	
		$kelas  = $this->input->get('kelas', TRUE);
		$id_sekolah=all("kelas", "id_kelas", $kelas, "id_sekolah");
		$id_tahun=ta_berjalan("id_tahun");
		//$rbel="rombongan_belajar_sma";
		//$sswa="siswa_sma";
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$namajen = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang");
		$db = strtolower($namajen);
		$rbel="rombongan_belajar_".$db;
		$sswa="siswa_".$db;
		$ar_r = array('status_aktif =' => 'Aktif', $rbel.".id_kelas"=>$kelas, $rbel.".id_tahun"=>$id_tahun, $rbel.".id_sekolah"=>$id_sekolah);
		$data['rombel'] = $this->m_models->getJoin1where("*", $rbel, $sswa, "$rbel.id_siswa=$sswa.id_siswa", $ar_r, "nama_lengkap", "asc");
		
		$data['ekskul'] = $this->m_models->get_data("id_nama_ekskul,nama_ekskul","ekskul_nama_ekskul","where id_sekolah='$id_sekolah' and status_nama_ekskul='on' order by nama_ekskul asc");
		$data['predikat'] = $this->m_models->get_data("id_r_predikat,predikat","r_predikat","where id_sekolah='$id_sekolah' and jenis='ekstrakurikuler' order by predikat asc");
		$this->load->view('walikelas/ceksiswaekskulsmp', $data);
	}


	public function lihatekskulsmp(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");
		if (($jabatan=="5") or ($jabatan=="12")){
			$ars = array('id_tahun' => $id_tahun);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		} else {
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$id_sekolah, 'nrp'=>$nrp);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_kelas", "asc");
		}

		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik where id_tahun >='11' order by id_tahun asc");		
		$smt  = $this->input->post('smt', TRUE);
		$kelas  = $this->input->post('kelas', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		$jenis  = $this->input->post('jenis', TRUE);
		if (($smt != "") && ($kelas != "") && ($id_ta != "")){
			
			$id_sekolah = all("kelas","nama_kelas",$kelas,"id_sekolah");
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db=="")
			{
					$db="smp";
			} else {
				$db = strtolower($nama_jenjang);

				//echo $db;
			}
			
			
			
			$ar_smt = array('id_tahun' => $id_ta, 'id_sekolah'=>$id_sekolah, "nama_satuan like"=>"%".$smt."%");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;

			$ars = array('id_tahun' => $id_ta, 'nama_kelas'=>$kelas);
			$kls = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
			$id_kelas=$kls[0]->id_kelas;
			$data['nama_kelas']=$kelas;

			$data['siswa']=$this->m_models->get_data("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nisn from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nisn, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas') and jenis_raport='$jenis' group by id_siswa");
			foreach ($data['siswa'] as $s) {
				$data['ekskul'][$s->id_siswa]=$this->m_models->get_data("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nisn from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nisn, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa='$s->id_siswa' and jenis_raport='$jenis'  group by ekskul order by id_ekskul desc");
			}
			$data['jekskul']=$this->m_models->get_data_rows("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas') and jenis_raport='$jenis' group by ekskul");
		}
		
		$this->load->view('walikelas/lihatekskulsmp', $data);
		$this->load->view('template/footer');
	}	


public function upload_ekskulsmp(){
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
        $jabatan=$this->m_models->getSession($ar, "id_jabatan");
        $data['kategori_ujian'] = $this->m_models->getAll("m_kategori_ujian where keterangan_kategori not like '%Ulangan%' order by keterangan_kategori");
		$id_tahun=ta_berjalan("id_tahun");
		//if ($jabatan=="5"){
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_tingkatan_kelas,nama_kelas", "asc");
		/*} else {
			$ars = array('id_tahun' => $id_tahun, 'nrp'=>$nrp, 'id_sekolah'=>$idsekolah);
	        $data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		}*/	
		
		//Mencari Tahun Ajaran Yang Sedang Aktif sekarang
		$data['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		
		$ar = $this->session->userdata['nrp'];
		$jb = $this->m_models->getSession($ar, "nama_jabatan");
        //$idsekolah = $this->m_models->getSession($ar, "id_sekolah");
        $idsekolah = 6;
	   
		$data['komponen'] =  $this->m_models->getAll("m_komponen_penilaian");
		$data['mapel'] =  $this->m_models->get_data("id_mapel,nama_mapel","mata_pelajaran","where id_sekolah='$idsekolah' and jenis_mapel='Mata Pelajaran' and status='on'");
		
		foreach($data['tahun'] as $th){
			$arw = array('status='=>'on', 'id_sekolah='=>$idsekolah, 'id_tahun='=>$th->id_tahun);
			$data['th'] = $th->id_tahun;
			$data['semester'] = $this->m_models->getTabelwhere("*","satuan_waktu_pendidikan",$arw,"id_satuan_waktu","asc");
		}
		
		$this->load->view('walikelas/upload_ekskulsmp',$data); 
		$this->load->view('template/footer');
	}	


	public function editekskulsmp(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");
		
		if (($jabatan=="5") or ($jabatan=="12")){
			$ars = array('id_tahun' => $id_tahun);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
		} else {
			$ars = array('id_tahun' => $id_tahun, 'id_sekolah'=>$id_sekolah, 'nrp'=>$nrp);
			$data['kelas'] = $this->m_models->getTabelwhere("*", "kelas", $ars, "id_kelas", "asc");
		}
		$data['thn_akademik'] = $this->m_models->getAll("tahun_akademik where id_tahun >='11' order by id_tahun asc");	 
		$smt  = $this->input->post('smt', TRUE);
		$kelas  = $this->input->post('kelas', TRUE);
		$id_ta  = $this->input->post('id_ta', TRUE);
		$jenis  = $this->input->post('jenis', TRUE);
		if (($smt != "") && ($kelas != "") && ($id_ta != "")){
			
			$id_sekolah = all("kelas","nama_kelas",$kelas,"id_sekolah");
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db=="")
			{
					$db="smp";
			} else {
				$db = strtolower($nama_jenjang);

				//echo $db;
			}
			
			
			
			$ar_smt = array('id_tahun' => $id_ta, 'id_sekolah'=>$id_sekolah, "nama_satuan like"=>"%".$smt."%");
			$data['smster'] = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan", $ar_smt, "nama_satuan", "asc");
			$id_smt=$data['smster'][0]->id_satuan_waktu;

			$ars = array('id_tahun' => $id_ta, 'nama_kelas'=>$kelas);
			$kls = $this->m_models->getTabelwhere("*", "kelas", $ars, "nama_kelas", "asc");
			$id_kelas=$kls[0]->id_kelas;
			$data['nama_kelas']=$kelas;

			$data['siswa']=$this->m_models->get_data("(select nis from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nis, (select nisn from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nisn, (select nama_lengkap from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as nama, (select jk from siswa_".$db." where id_siswa=r_ekskul_".$db.".id_siswa) as jk, r_ekskul_".$db.".* ", "r_ekskul_".$db."", " where id_tahun='$id_ta' and id_satuan_waktu='$id_smt' and id_siswa in (select id_siswa from rombongan_belajar_".$db." where id_kelas='$id_kelas') and jenis_raport='$jenis' order by id_siswa asc");
			
		}
		$this->load->view('walikelas/editekskulsmp', $data);
		$this->load->view('template/footer');
	}

	public function e_ekskulsmp(){ 
		$this->load->view('template/header'); 
		$nrp=$this->session->userdata['nrp']; 
		$jabatan=$this->m_models->getSession($nrp, "id_jabatan");
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$hariini=date("Y-m-d");
		$id_tahun=ta_berjalan("id_tahun");

		$id_ekskul = $this->uri->segment(3);
		$data['dekskul']=$this->m_models->get_data("id_kelas, ekskul, id_satuan_waktu, id_tahun", "r_ekskul_sma", " where id_ekskul='$id_ekskul'");
		$data['ekskul']=$this->m_models->get_data("(select nis from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nis, (select nisn from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nisn, (select nama_lengkap from siswa_sma where id_siswa=r_ekskul_sma.id_siswa) as nama, r_ekskul_sma.*", "r_ekskul_sma", " where id_kelas='".$data['dekskul'][0]->id_kelas."' and ekskul='".$data['dekskul'][0]->ekskul."' and id_tahun='".$data['dekskul'][0]->id_tahun."' and id_satuan_waktu='".$data['dekskul'][0]->id_satuan_waktu."' order by id_siswa asc");
		

		$idekskul  = $this->input->post('id_ekskul', TRUE);
		if ((count($idekskul) != "")){ 
			for ($i=0; $i <= count($idekskul); $i++){ 
				$i_ekskul=$idekskul[$i];
				$nilai = $this->input->post('nilai'.$i_ekskul, TRUE);
				$predikat = $this->input->post('predikat'.$i_ekskul, TRUE); 
				if (($i_ekskul != "") && ($nilai != 0) && ($predikat != "")){
					$ar = array('nilai'=>$nilai, 'predikat'=>$predikat);
					$simpan=$this->m_models->update_data($i_ekskul, "id_ekskul", $ar, 'r_ekskul_smp');
				}
			}
			if ($simpan== TRUE){
				$this->session->set_flashdata('sukses', 'Data berhasil disimpan');
			}else{
				$this->session->set_flashdata('gagal', 'Silahkan mencoba kembali !!!');
			}
			redirect('walikelas/editekskulsmp');
		}


		$this->load->view('walikelas/e_ekskulsmp', $data);
		$this->load->view('template/footer');
	}
	
	
	public function hset_ekskul(){ 
		$nrp=$this->session->userdata['nrp']; 
		$id_sekolah=$this->m_models->getSession($nrp, "id_sekolah");
		$id_urutan = $this->uri->segment(3);

		$simpan=$this->m_models->delete_data($id_urutan, "id_ekskul", "r_ekskul_smp");
		if ($simpan== TRUE){
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus');
		}else{
			$this->session->set_flashdata('gagal', 'Silahkan mencoba kembali !!!');
		}
		redirect('walikelas/editekskulsmp');
	}


  
   
}




?>
