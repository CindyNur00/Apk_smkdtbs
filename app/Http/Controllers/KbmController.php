<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kbm extends CI_Controller {
	 function __construct()
       {
            parent::__construct();
            $this->load->helper('url');
			$this->load->helper('download');
        $this->load->library('pagination');
		 $this->load->helper(array('form', 'url'));
    if (!isset($this->session->userdata['id_pengguna'])) {
      redirect(base_url("login"));
    }
            $this->load->library('pagination');
            $this->load->model('m_models'); 
       }


//======================================================================
//=========== UPLOAD DATA PERANGKAT KBM ===============
//======================================================================
   public function upload_perangkat_kbm()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
	  	    $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'"); 
			
			
			 $arw2 = array( 'id_sekolah'=>$idsekolah,'status'=> 'on');
		     $data['prt'] = $this->m_models->getTabelwhere ("*","sekolah_jenis_perangkat_kbm",$arw2,"nama_perangkat","asc");
			 
			 /* $arp = array( 'id_sekolah'=>$idsekolah,'status'=> 'on');
		     $data['mapel'] = $this->m_models->getTabelwhere ("*","mata_pelajaran",$arw2,"nama_mapel","asc");*/
			 
			  $data['mapel'] = $this->m_models->getAll ("mata_pelajaran where id_sekolah='$idsekolah' and status='on' and (nama_mapel not like 'istirahat%' or nama_mapel not like '%sholat%') ");
		   
			
			
			$data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
			$data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
		
		//echo $idsekolah."123";
		foreach($data['ta'] as $taa)
		{
			$arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			 $harini = date("Y-m-d");
			 
			 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
			 $arn = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
		     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");
		    	
		}
		
		$this->load->view('kbm/upload_perangkat_kbm',$data);
		$this->load->view('template/footer');
       }
	   
	   
	   
	  public function simpan_perangkat_kbm(){
		$nrp = $this->session->userdata['nrp'];
		
		$idsekolah = $this->m_models->getSession($nrp, "id_sekolah");
		$kategori = all ("sekolah","id_sekolah",$idsekolah,"kategori");
		if($kategori=="Sekolah")
		{
			$id_sekolah = $idsekolah;
		} else {
			
			$id_sekolah = all("pegawai","nrp",$nrp,"id_sekolah");
		}
		
							
		// setting konfigurasi upload 
        $config['upload_path'] = './dokumen/perangkatkbm';
        $config['allowed_types'] = 'doc|docx|xls|xlsx|pdf';
	   // $config['max_size']       = '5000';
	    $config['max_size']       = '200000000'; 
		//Mengubah Nama Dokumennya ...
	   // $config['file_name']       = 'dk';
	   
	   $id_satuan_waktu= $this->input->post('id_satuan_waktu');
        $id_mapel= $this->input->post('id_mapel');
		$id_tahun= $this->input->post('id_tahun');
		$catatan= $this->input->post('catatan');
		$id_jenis_perangkat= $this->input->post('id_jenis_perangkat');
		
		$tahun = date("Y-m-d");
		$nama_prt = all("sekolah_jenis_perangkat_kbm","id_jenis_perangkat",$id_jenis_perangkat,"nama_perangkat");
		$nama_mapel = all("mata_pelajaran","id_mapel",$id_mapel,"nama_mapel");

		$fileName = $_FILES['nama_dokumen']['name'];


		
		$fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
	   
	   if($id_mapel=="")
	   {
	    $config['file_name']       = ''.$nama_prt.'_'.$tahun.'.'.$fileExtension;
	   } else {
		$config['file_name']       = ''.$nama_prt.'_'.$nama_mapel.'-'.$tahun.'.'.$fileExtension;  
	   }


	   // $config['file_name'] = $fileName;

	  // $config['file_name'] = $this->input->post('nama_dokumen');

	  // $config['file_name']       = 'dokumenguru'; 

	

        // load library upload
        $this->load->library('upload', $config);

        #foto
        if (!$this->upload->do_upload('nama_dokumen')){
            $error = $this->upload->display_errors();
            print_r($error);
			
			
        } else { 
            $data_upload = $this->upload->data();
            

		 $tanggal_upload= date("Y-m-d");
		 $waktu_upload=date("H:i:s");
		  
		            $nkbm=array( 'id_dokumen_perangkat' => '',
								'tanggal_upload' => $tanggal_upload, 
								'waktu_upload' => $waktu_upload,
								'id_jenis_perangkat' => $id_jenis_perangkat,
								'nama_dokumen' =>  $data_upload['file_name'],
								'id_mapel' =>  $id_mapel,
								'id_sekolah' => $id_sekolah, 
								'nrp' => $nrp, 
								'id_satuan_waktu' => $id_satuan_waktu, 
								'id_tahun' => $id_tahun,
								'catatan_dokumen' => $catatan);
							$data['simpan_nkbm'] = $this->m_models->save_data($nkbm, "sekolah_dokumen_perangkat_kbm");

        }
					
	
if ($data['simpan_nkbm'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('kbm/upload_perangkat_kbm');		 		  
	 }
	 
	 
	 
	
	 
	  public function data_perangkat_kbm()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
		
		if($idsekolah=="8")   
		  {
			   $arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah');
			   $data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");
		  } else {
			  if(($id_jenjang=="2") || ($id_jenjang=="3"))
			  { 
				$data['sekolah']  = $this->m_models->getAll("sekolah where status_aktif='on' and kategori='Sekolah' and (id_jenjang='2' or id_jenjang='3')");  
			 } else {
				$arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah','id_sekolah ='=>$idsekolah );
			    $data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");
			 }
			  
		  }
		
		$dari = $this->input->post('dari');
		$sampai = $this->input->post('sampai');
		$id_sekolah = $this->input->post('id_sekolah');
		
		$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

	       $db = strtolower($kode);
		
		
		if($db!="")
		{
		$arry = array('tanggal_upload>='=>$dari,'tanggal_upload <='=>$sampai, 'id_sekolah'=>$id_sekolah);
		$data['perangkat'] = $this->m_models->getTabelwhere ("*","sekolah_dokumen_perangkat_kbm",$arry,"tanggal_upload","asc");
		}
		
		$this->load->view('kbm/data_perangkat_kbm',$data);
		$this->load->view('template/footer');
       }
	   
	   
	    public function edit_perangkat_kbm()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
		
		if($idsekolah=="8")   
		  {
			   $arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah');
			   $data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");
		  } else {
			  if(($id_jenjang=="2") || ($id_jenjang=="3"))
			  { 
				$data['sekolah']  = $this->m_models->getAll("sekolah where status_aktif='on' and kategori='Sekolah' and (id_jenjang='2' or id_jenjang='3')");  
			 } else {
				$arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah','id_sekolah ='=>$idsekolah );
			    $data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");
			 }
			  
		  }
		
		$dari = $this->input->post('dari');
		$sampai = $this->input->post('sampai');
		$id_sekolah = $this->input->post('id_sekolah');
		
		$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

	       $db = strtolower($kode);
		
		
		if($db!="")
		{
		$arry = array('tanggal_upload>='=>$dari,'tanggal_upload <='=>$sampai, 'id_sekolah'=>$id_sekolah);
		$data['perangkat'] = $this->m_models->getTabelwhere ("*","sekolah_dokumen_perangkat_kbm",$arry,"tanggal_upload","asc");
		}
		
		$this->load->view('kbm/edit_perangkat_kbm',$data);
		$this->load->view('template/footer');
       }
	   
	   
	   //=========Input Master Jenis KBM=======//
	  
	  public function jenis_perangkat_kbm(){
		//menampilkan tampilan header konten
		$this->load->view('template/header');
       //Membagi Penanggung jawab Al Quran 
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$data['perangkat'] = $this->m_models->getDataByID ("sekolah_jenis_perangkat_kbm","id_sekolah",$idsekolah);
	  	   
		$this->load->view('kbm/jenis_perangkat_kbm',$data);
		//menampilkan tampilan footer
		$this->load->view('template/footer');
	}
	
	  public function simpan_jenis_perangkat(){
		//menampilkan tampilan header konten
		$this->load->view('template/header');
       
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$nama_perangkat = $this->input->post('nama_perangkat');
	  	   
		   
		   
		 $nkbm=array( 'id_jenis_perangkat' => '',
								'nama_perangkat' => $nama_perangkat, 
								'id_sekolah' => $idsekolah,
								'status' => 'on');
							$data['simpan_nkbm'] = $this->m_models->save_data($nkbm, "sekolah_jenis_perangkat_kbm");
      				
	
if ($data['simpan_nkbm'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('kbm/jenis_perangkat_kbm');		
	}
	
	
	 public function simpan_edit_jenis_perangkat(){
		//menampilkan tampilan header konten
		$this->load->view('template/header');
       
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$id_jenis_perangkat = $this->input->post('id_jenis_perangkat');
		$status = $this->input->post('status');
	  	   
		   
		   
		 $nkbm=array( 'status' => $status);
												
			$data['simpan_jperangkat'] = $this->m_models->update_data($id_jenis_perangkat,"id_jenis_perangkat",$nkbm, "sekolah_jenis_perangkat_kbm");
			//$data['simpan_nkbm'] = $this->m_models->save_data($nkbm, "sekolah_jenis_perangkat_kbm");
      				
	
if ($data['simpan_jperangkat'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('kbm/jenis_perangkat_kbm');		
	}
	
	
	//Hapus Perangkat KBM
	function hapus_perangkat_kbm(){
		$id_dokumen = $this->uri->segment(3);
		$data['tampil'] = $this->m_models->getDataByID("sekolah_dokumen_perangkat_kbm","id_dokumen_perangkat",$id_dokumen);
			foreach ($data['tampil'] as $tmp)
			{
			  $nama_dokumen = $tmp->nama_dokumen;
			  $file_name = './dokumen/perangkatkbm/'.$nama_dokumen.'';
			  if(file_exists($file_name))
			  {
				 unlink($file_name);  
			  }
			}
		$data['hapusdata'] = $this->m_models->delete_data($id_dokumen, 'id_dokumen_perangkat', 'sekolah_dokumen_perangkat_kbm');
				
		if($data['hapusdata']== TRUE)	
		{		
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}
		redirect('kbm/edit_perangkat_kbm');
	}
	

//===============================================
//=========== UPLOAD DATA JOBDESK ===============
//===============================================
   public function upload_jobdesk()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
	  	    $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'"); 
			
			$data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
			$data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
		

		foreach($data['ta'] as $taa)
		{
			$arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			 $harini = date("Y-m-d");
			 
			 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
			 $arn = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
		     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");
		}
		$this->load->view('kbm/upload_jobdesk',$data);
		$this->load->view('template/footer');
       }
	
	
	
	public function simpan_jobdesk(){
		$nrp = $this->session->userdata['nrp'];
		
		$idsekolah = $this->m_models->getSession($nrp, "id_sekolah");
		$kategori = all ("sekolah","id_sekolah",$idsekolah,"kategori");
		if($kategori=="Sekolah")
		{
			$id_sekolah = $idsekolah;
		} else {
			
			$id_sekolah = all("pegawai","nrp",$nrp,"id_sekolah2");
		}
		
							
		// setting konfigurasi upload 
        $config['upload_path'] = './dokumen/jobdesk';
        $config['allowed_types'] = 'doc|docx|xls|xlsx|pdf';
	    $config['max_size']       = '5000';
		//Mengubah Nama Dokumennya ...
	   // $config['file_name']       = 'dk';
	   
	   $id_satuan_waktu= $this->input->post('id_satuan_waktu');
		$id_tahun= $this->input->post('id_tahun');
		$catatan= $this->input->post('catatan');
		$nama_dokumen= $this->input->post('nama_dokumen');
		
		$tahun = date("Y-m-d");
		$th = all("tahun_akademik","id_tahun",$id_tahun,"periode");
		$nama_mapel = all("mata_pelajaran","id_mapel",$id_mapel,"nama_mapel");
		$nama_sekolah = all("sekolah","id_sekolah",$id_sekolah,"nama");
	   
	   // $config['file_name']       = 'jobdesk-'.$nama_sekolah.'- ta_'.$th.'-'.$tahun;
	    $config['file_name']       = ''.$nama_dokumen.'-'.$nama_sekolah;
        // load library upload
        $this->load->library('upload', $config);

        #foto
        if (!$this->upload->do_upload('nama_dokumen')){
            $error = $this->upload->display_errors();
            print_r($error);
			
			
        } else { 
            $data_upload = $this->upload->data();
            
		 $tanggal_upload= date("Y-m-d");
		 $waktu_upload=date("H:i:s");
		  
		            $nkbm=array( 'id_dokumen_jobdesk' => '',
								'tgl_upload_jobdesk' => $tanggal_upload, 
								'waktu_upload_jobdesk' => $waktu_upload,
								'nama_dokumen' =>  $data_upload['file_name'],
								'id_sekolah' => $id_sekolah, 
								'nrp' => $nrp, 
								'id_satuan_waktu' => $id_satuan_waktu, 
								'id_tahun' => $id_tahun,
								'catatan' => $catatan);
							$data['simpan_nkbm'] = $this->m_models->save_data($nkbm, "sekolah_dokumen_jobdesk");
        }					
	
if ($data['simpan_nkbm'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('kbm/upload_jobdesk');		 		  
	 }
	
	
	
	 public function data_jobdesk()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
		
		
	  	if($kategori=="Sekolah")
		{
			$data['sekolah'] = $this->m_models->getDataByID("sekolah","id_sekolah",$idsekolah);
		} else {
			$data['sekolah'] = $this->m_models->getDataByID("sekolah","kategori",$kategori);
		}
		
		$dari = $this->input->post('dari');
		$sampai = $this->input->post('sampai');
		$id_sekolah = $this->input->post('id_sekolah');
		
		$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

	       $db = strtolower($kode);
		
		
		if($db!="")
		{
		$arry = array('tgl_upload_jobdesk>='=>$dari,'tgl_upload_jobdesk <='=>$sampai, 'id_sekolah'=>$id_sekolah);
		$data['perangkat'] = $this->m_models->getTabelwhere ("*","sekolah_dokumen_jobdesk",$arry,"tgl_upload_jobdesk","asc");
		}
		
		$this->load->view('kbm/data_jobdesk',$data);
		$this->load->view('template/footer');
       }
	   
	   
	   
	   	 public function edit_data_jobdesk()
	  { 
			$this->load->view('template/header');
			$ar = $this->session->userdata['nrp'];
			$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
			$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
			
			
			if($kategori=="Sekolah")
			{
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","id_sekolah",$idsekolah);
			} else {
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","kategori",$kategori);
			}
			
			$dari = $this->input->post('dari');
			$sampai = $this->input->post('sampai');
			$id_sekolah = $this->input->post('id_sekolah');
			
			$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

			   $db = strtolower($kode);
			if($db!="")
			{
				$arry = array('tgl_upload_jobdesk>='=>$dari,'tgl_upload_jobdesk <='=>$sampai, 'id_sekolah'=>$id_sekolah);
				$data['perangkat'] = $this->m_models->getTabelwhere ("*","sekolah_dokumen_jobdesk",$arry,"tgl_upload_jobdesk","asc");
			}
			$this->load->view('kbm/edit_data_jobdesk',$data);
			$this->load->view('template/footer');
       }
	   
	   
	   
	   //Hapus Perangkat KBM
	function hapus_data_jobdesk(){
		$id_dokumen = $this->uri->segment(3);
		$data['tampil'] = $this->m_models->getDataByID("sekolah_dokumen_jobdesk","id_dokumen_jobdesk",$id_dokumen);
			foreach ($data['tampil'] as $tmp)
			{
			  $nama_dokumen = $tmp->nama_dokumen;
			  $file_name = './dokumen/jobdesk/'.$nama_dokumen.'';
			  if(file_exists($file_name))
			  {
				 unlink($file_name);  
			  }
			}
		$data['hapusdata'] = $this->m_models->delete_data($id_dokumen, 'id_dokumen_jobdesk', 'sekolah_dokumen_jobdesk');
				
		if($data['hapusdata']== TRUE)	
		{		
			$this->session->set_flashdata('sukses', 'Data berhasil dihapus.');
		}else{
			$this->session->set_flashdata('gagal', 'Data gagal dihapus.');
		}
		redirect('kbm/edit_data_jobdesk');
	}
	   
	   
	   
	
	//==================== END JOBDESK ====================
	//=====================================================
	public function input_absensi_belajar()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];

       $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
		
      foreach($data['jpen'] as $pnd){
		  
		 $nma = strtolower($pnd->nama_jenjang);
		
         $siswa = "".$nma;
		 
		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		foreach($data['idthn'] as $thn)
		 {
			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun,'id_sekolah'=>$idsekolah);
		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");
		   
			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );
			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");
		
		   $arraywhere1 = array('id_tahun =' => $thn->id_tahun,'id_sekolah'=>$idsekolah);
		   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); 

			   $id_kelas = $this->input->post('id_kelas');
               $id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

					
				  $data['jpnd'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$id_sekolah'");
				  
				  foreach ($data['jpnd'] as $jpnd)
				  {
					   $nam = strtolower($jpnd->nama_jenjang);
						$db = "".$nam;
						
					
					$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$db.'.id_kelas='=>$id_kelas,'rombongan_belajar_'.$db.'.status='=>'on');
					$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere,"nama_lengkap","asc");
				  }
		 }
	  }
		$this->load->view('kbm/input_absensi_belajar',$data);
		$this->load->view('template/footer');
 }
 
 //Simpan Absensi Belajar
  public function simpan_absensi_belajar(){
	$this->load->view('template/header');
	$ar = $this->session->userdata['nrp'];
		
	$id_tahun = $this->input->post('id_tahun');
	$id_satuan_waktu = $this->input->post('id_satuan_waktu');
	$id_kelas = $this->input->post('id_kelas');
	$tanggal = $this->input->post('tanggal');
	$data['kelas'] = $this->m_models->getDataByID("kelas","id_kelas",$id_kelas);
	$tgl = "Y-m-d";
	
	
	foreach ($data['kelas'] as $kls)
	{
		//Menampilkan jenjang dari kelas tersebut
		$id_jenjang = all("sekolah","id_sekolah",$kls->id_sekolah,"id_jenjang");
		$nama_jenjang = all ("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang");
		$db = strtolower($nama_jenjang);
		
		
		$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.id_tahun='=>$id_tahun,'rombongan_belajar_'.$db.'.id_kelas='=>$id_kelas,'rombongan_belajar_'.$db.'.status='=>'on');
		$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere,"nama_lengkap","asc");
		

	   foreach ($data['siswa'] as $sswa)
		{
		    $kehadiran = $this->input->post('kehadiran'.$sswa->id_siswa);
		    $alasan = $this->input->post('alasan'.$sswa->id_siswa);

			//Membaca  Apakah Tanggal trsbut Sudah ada apa belum
			$jml = $this->m_models->getRows("belajar_malam_absensi_".$db." where tanggal_belajar='$tanggal' and id_siswa='$sswa->id_siswa'");
			
		if($tanggal !="000-00-00")
		{
			if($jml == 0)
			{
			$sub=array(
			  'id_absensi_belajar' => '',
			  'tanggal_belajar' => $tanggal, 
			  'id_satuan_waktu' => $id_satuan_waktu, 
			  'id_siswa'=> $sswa->id_siswa,
			  'absensi'=> $kehadiran,
			  'keterangan'=> $alasan,
			  'nrp_input'=> $ar,
			  'tanggal_input'=> $tgl);
				$data['simpan_nsub'] = $this->m_models->save_data($sub, "belajar_malam_absensi_".$db."");
			} else
			{	
			}
		} else {
			
		}
		}
	}
	  if ($data['simpan_nsub'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
		redirect('kbm/rekap_absensi_per_bulan');
	}
	
	  //Rekap Absensi Per Bulan
	  public function rekap_absensi_per_bulan()
	  {  
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];
		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		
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
		
		   $arraywhere1 = array('id_tahun =' => $thn->id_tahun,'id_sekolah'=>$idsekolah);
		   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); 
			foreach ($data['kelas'] as $kls)
			{
				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');
				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");
			}
	
		 
		//Mencari nama sekolah id sekolah dll
		$id_kelas = $this->input->post('id_kelas');
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		
		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
		if($db!="")
		{
				
		
		$tggl = $tahun."-".$bulan."";
		
		$arrw=array('tanggal_belajar like '=> ''.$tggl.'%');
		
		$data['hasil'] = $this->m_models->getJoin1where("*","belajar_malam_absensi_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");
		
		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
		}
             foreach ($data['hasil'] as $hsl) {
                $id_siswa = $hsl->id_siswa;
				$tgl = $hsl->tanggal_belajar;  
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
		$this->load->view('kbm/rekap_absensi_per_bulan',$data);
		$this->load->view('template/footer');
 }
 
 
 //Detail Absensi Per Bulan
 public function detail_rekap_absensi_per_bulan()
	  {  
	  $this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$classid=$this->uri->segment(3);
		
		$cs = explode("-",$classid);
		$tahun = $cs[0];
		$bulan = $cs[1];
		$id_siswa = $cs[2];
		
		$id_sekolah = substr($id_siswa,0,3);
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
	
		
		$tggl = $tahun."-".$bulan."";
		
		$data['siswa'] = $this->m_models->getDataByID("siswa_".$db,"id_siswa",$id_siswa);
		$arrw=array('tanggal_belajar like '=> ''.$tggl.'%','id_siswa'=>$id_siswa);
		$data['hasil'] = $this->m_models->getJoin1where("*","belajar_malam_absensi_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");
		
		$this->load->view('kbm/detail_rekap_absensi_per_bulan',$data);
		$this->load->view('template/footer');
 }
 
	  
	  public function download_rekap_absensi_per_bulan()
	  {  
		$ar = $this->session->userdata['nrp'];
		//Mencari nama sekolah id sekolah dll
		$classid=$this->uri->segment(3);
		
		$cs = explode("-",$classid);
		$id_kelas = $cs[0];
		$tahun = $cs[1];
		$bulan = $cs[2];
		
		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
		/*if($db=="")
		{
				$db="sma";
		} else {
			$db = strtolower($nama_jenjang);
		}*/
		
		$tggl = $tahun."-".$bulan."";
		
		$arrw=array('tanggal_belajar like '=> ''.$tggl.'%');
		
		$data['hasil'] = $this->m_models->getJoin1where("*","belajar_malam_absensi_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");
		
		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
		
             foreach ($data['hasil'] as $hsl) {
                $id_siswa = $hsl->id_siswa;
				$tgl = $hsl->tanggal_belajar;  
                $tg = explode("-",$tgl);  
				$tanggal1 = $tg[2]; 
				$absensi = $hsl->absensi;
               $arr_abs[$id_siswa][$tanggal1] = $absensi;
               $arr_tgl[$id_siswa][$tanggal1] = $tgl;
              }
              $data['tabs'] =  $arr_abs; 
              $data['ttgl'] =  $arr_tgl; 
			  $data['thdr'] =  $hadir;	  
		$this->load->view('kbm/download_rekap_absensi_per_bulan',$data);
 } 
 
  public function pilihkelas()
	  { 
		$id_tahun = $this->input->get('idta');
		$ar = $this->session->userdata['nrp'];
		$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		$arw2 = array( 'id_sekolah'=>$idsekolah,'id_tahun'=>$id_tahun);
        $data['kelas'] = $this->m_models->getTabelwhere ("*","kelas",$arw2,"nama_kelas","asc");
		$this->load->view('kbm/pilihkelas_absen_belajar',$data);
       }
 
 
 //============== Rekap Absensi Per periode ====================
  public function rekap_absensi_per_periode()
	  {  
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];
		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
		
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
		
		   $arraywhere1 = array('id_tahun =' => $thn->id_tahun,'id_sekolah'=>$idsekolah);
		   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); 
			foreach ($data['kelas'] as $kls)
			{
				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');
				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");
			}

			//Mencari nama sekolah id sekolah dll
			$id_kelas = $this->input->post('id_kelas');
			$bulan = $this->input->post('bulan');
			$tahun = $this->input->post('tahun');
			$bulan2 = $this->input->post('bulan2');
			$tahun2 = $this->input->post('tahun2');
		
			$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
		if($db!="")
		{
				
		
		$tggl = $tahun."-".$bulan."";
		$tggl2 = $tahun2."-".$bulan2."";
		
		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");
		
				 foreach ($data['hasil2'] as $hsl) { 
					$id_siswa = $hsl->id_siswa;
					$id_kls = $hsl->id_kelas;
					$data['hasil'] = $this->m_models->getAll("belajar_malam_absensi_".$db." join siswa_".$db." on belajar_malam_absensi_".$db.".id_siswa = siswa_".$db.".id_siswa where belajar_malam_absensi_".$db.".id_siswa='$id_siswa' and belajar_malam_absensi_".$db.".tanggal_belajar between '$tggl-01' and '$tggl2-31' order by nama_lengkap  asc ");
					$jhadir=0;  $jizin=0;   $jsakit=0;   $jtk=0;
					foreach($data['hasil'] as $hsl2)
					{
						$id_siswa = $hsl2->id_siswa;		
						$id_kelas = $hsl2->id_kelas;		
						$absen = $hsl2->absensi;	
						
						if($absen=="H"){ $jhadir = $jhadir + 1; }
						if($absen=="I"){ $jizin = $jizin + 1; }
						if($absen=="S"){ $jsakit = $jsakit + 1; }
						if($absen=="TK"){ $jtk = $jtk + 1; }
					}
					$arr_hadir[$id_siswa][$id_kelas]= $jhadir;				
					$arr_izin[$id_siswa][$id_kelas]= $jizin;				
					$arr_sakit[$id_siswa][$id_kelas]= $jsakit;				
					$arr_tk[$id_siswa][$id_kelas]= $jtk;				
				  }
				  $data['thadir'] =  $arr_hadir; 
				  $data['tizin'] =  $arr_sakit; 
				  $data['tsakit'] =  $arr_izin; 
				$data['ttk'] =  $arr_tk; 
		   }
		 }
	  }
		$this->load->view('kbm/rekap_absensi_per_periode',$data);
		$this->load->view('template/footer');
 }
 
 
 
 //Per Periode
 public function detail_rekap_absensi_per_periode()
	  {  
	  $this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		$classid=$this->uri->segment(3);
		//$tahun-$bulan-$tahun2-$bulan2-$r->id_siswa
		$cs = explode("-",$classid);
		$tahun = $cs[0];
		$bulan = $cs[1];
		$tahun2 = $cs[2];
		$bulan2 = $cs[3];
		$id_siswa = $cs[4];
		
		$id_sekolah = substr($id_siswa,0,3);
		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
		$db = strtolower($nama_jenjang);
	
		
		$tggl = $tahun."-".$bulan."";
		$tggl2 = $tahun2."-".$bulan2."";
		
		$data['siswa'] = $this->m_models->getDataByID("siswa_".$db,"id_siswa",$id_siswa);
		$arrw=array('tanggal_belajar >= '=> ''.$tggl,'tanggal_belajar >= '=> ''.$tggl2,'id_siswa'=>$id_siswa);
		$data['hasil'] = $this->m_models->getJoin1where("*","belajar_malam_absensi_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");
		
		$this->load->view('kbm/detail_rekap_absensi_per_periode',$data);
		$this->load->view('template/footer');
 }
 
 
 
 
//============== Download Rekapitulasi Per Periode ======================
public function download_rekap_absensi_per_periode()
	  {  
		$ar = $this->session->userdata['nrp'];
		
		//$id_kelas-$tahun-$bulan-$tahun2-$bulan2
		$classid=$this->uri->segment(3);
		
		$cs = explode("-",$classid);
		//$id_kelas = $cs[0];
		$id_kelas = $cs[0];
		$tahun = $cs[1];
		$bulan = $cs[2];
		$tahun2 = $cs[3];
		$bulan2 = $cs[4];
		
		//$id_siswa = $cs[5];
		
			$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");
			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 
			$db = strtolower($nama_jenjang);
			if($db!="")
			{
				$tggl = $tahun."-".$bulan."";
				$tggl2 = $tahun2."-".$bulan2."";
				
			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on'  order by nama_lengkap asc");
		
				 foreach ($data['hasil2'] as $hsl) { 
					$id_siswa = $hsl->id_siswa;
					$id_kls = $hsl->id_kelas;
					$data['hasil'] = $this->m_models->getAll("belajar_malam_absensi_".$db." join siswa_".$db." on belajar_malam_absensi_".$db.".id_siswa = siswa_".$db.".id_siswa where belajar_malam_absensi_".$db.".id_siswa='$id_siswa' and belajar_malam_absensi_".$db.".tanggal_belajar between '$tggl-01' and '$tggl2-31' order by nama_lengkap  asc ");
					$jhadir=0;  $jizin=0;   $jsakit=0;   $jtk=0;
					foreach($data['hasil'] as $hsl2)
					{
						$id_siswa = $hsl2->id_siswa;		
						$id_kelas = $hsl2->id_kelas;		
						$absen = $hsl2->absensi;	
						
						if($absen=="H"){ $jhadir = $jhadir + 1; }
						if($absen=="I"){ $jizin = $jizin + 1; }
						if($absen=="S"){ $jsakit = $jsakit + 1; }
						if($absen=="TK"){ $jtk = $jtk + 1; }
					}
					$arr_hadir[$id_siswa][$id_kelas]= $jhadir;				
					$arr_izin[$id_siswa][$id_kelas]= $jizin;				
					$arr_sakit[$id_siswa][$id_kelas]= $jsakit;				
					$arr_tk[$id_siswa][$id_kelas]= $jtk;				
				  }
				  $data['thadir'] =  $arr_hadir; 
				  $data['tizin'] =  $arr_sakit; 
				  $data['tsakit'] =  $arr_izin; 
				$data['ttk'] =  $arr_tk; 
		   }
		$this->load->view('kbm/download_rekap_absensi_per_periode',$data);
 }
 
 
 //Edit Abensi Belajar Malam
 public function edit_absensi_belajar()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
		
		//Mencari tanggal di bulan ini
		$tgl = date("Y-m-d");
		$bl = explode("-",$tgl);
		$bulan = $bl[1];

       $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");
		
      foreach($data['jpen'] as $pnd){
		  
		 $nma = strtolower($pnd->nama_jenjang);
		
         $siswa = "".$nma;
		 
		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
		foreach($data['idthn'] as $thn)
		 {
			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun,'id_sekolah'=>$idsekolah);
		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");
		   
			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );
			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");
		
		   $arraywhere1 = array('id_tahun =' => $thn->id_tahun,'id_sekolah'=>$idsekolah);
		   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); 

			   $id_kelas = $this->input->post('id_kelas');
               $id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

					
				  $data['jpnd'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$id_sekolah'");
				  
				  foreach ($data['jpnd'] as $jpnd)
				  {
					   $nam = strtolower($jpnd->nama_jenjang);
						$db = "".$nam;
						
					
					$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$db.'.id_kelas='=>$id_kelas,'rombongan_belajar_'.$db.'.status='=>'on');
					$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere,"nama_lengkap","asc");
					
					$tanggal = $this->input->post('tanggal'); 
					
					   $arrw1 = array('tanggal_belajar'=>$tanggal);
					  $data['absensi'] = $this->m_models->getTabelwhere("*","belajar_malam_absensi_".$db,$arrw1,"id_siswa","asc"); 
					  
					  foreach ($data['absensi'] as $absen)
					  {
						 $id_siswa = $absen->id_siswa; 
						 $tanggal_belajar = $absen->tanggal_belajar; 
						 $absensi = $absen->absensi; 
						 $keterangan = $absen->keterangan; 
						  
						 $arr_absen[$id_siswa][$tanggal_belajar] = $absensi;
						 $arr_ket[$id_siswa][$tanggal_belajar] = $keterangan;
					  }
					  $data['absen'] = $arr_absen;
					  $data['ket'] = $arr_ket;
				  }
		 }
	  }
		$this->load->view('kbm/edit_absensi_belajar',$data);
		$this->load->view('template/footer');
 }
 
 
 
 
 
 //Simpan Edit Absensi Belajar Malam
 
  public function simpan_edit_absensi_belajar(){
	$this->load->view('template/header');
	$ar = $this->session->userdata['nrp'];
		
	$id_tahun = $this->input->post('id_tahun');
	$id_satuan_waktu = $this->input->post('id_satuan_waktu');
	$id_kelas = $this->input->post('id_kelas');
	$tanggal = $this->input->post('tanggal');
	$data['kelas'] = $this->m_models->getDataByID("kelas","id_kelas",$id_kelas);
	$tgl = "Y-m-d";
	
	
	foreach ($data['kelas'] as $kls)
	{
		//Menampilkan jenjang dari kelas tersebut
		$id_jenjang = all("sekolah","id_sekolah",$kls->id_sekolah,"id_jenjang");
		$nama_jenjang = all ("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang");
		$db = strtolower($nama_jenjang);
		
		
		$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$db.'.id_tahun='=>$id_tahun,'rombongan_belajar_'.$db.'.id_kelas='=>$id_kelas,'rombongan_belajar_'.$db.'.status='=>'on');
		$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$db."","rombongan_belajar_".$db."","id_siswa",$arraywhere,"nama_lengkap","asc");
		

	   foreach ($data['siswa'] as $sswa)
		{
		    $kehadiran = $this->input->post('kehadiran'.$sswa->id_siswa);
		    $alasan = $this->input->post('alasan'.$sswa->id_siswa);

			 $nabsen=array('absensi' => $kehadiran,'alasan'=>$alasan);
			 $nid=array('absensi' => $kehadiran,'alasan'=>$alasan);
					
			//update_data2($array, $data, $table)				
			$data['simpan_absensi'] = $this->m_models->update_data2($id_jenis_perangkat,"id_jenis_perangkat",$nabsen, "belajar_malam_absensi_".$db);
		}
	}
	  if ($data['simpan_nsub'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
		redirect('kbm/rekap_absensi_per_bulan');
	}
 
 

 
 
 //================ END ABSENSI BELAJAR MALAM =====================
 //================================================================



	//================ KD dan KI  =======
	function input_kompetensi_inti_dasar_guru(){
    $this->load->view('template/header');
    $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
    $data['kd_dasar']=$this->m_models->getAll('kur_kompetensi_dasar join kur_kompetensi_inti on kur_kompetensi_dasar.id_kompetensi_inti=kur_kompetensi_inti.id_kompetensi_inti join tingkatan_kelas on kur_kompetensi_dasar.id_tingkatan_kelas=tingkatan_kelas.id_tingkatan_kelas join sekolah on kur_kompetensi_dasar.id_sekolah=sekolah.id_sekolah join mata_pelajaran on kur_kompetensi_dasar.id_mapel=mata_pelajaran.id_mapel ');
    $data['Tingkat']=$this->m_models->getAll("tingkatan_kelas");
     $ar = $this->session->userdata['nrp'];
       $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
    

    $data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
    $data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
		
		//echo $idsekolah."123";
		foreach($data['ta'] as $taa)
		{
			$arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			 $harini = date("Y-m-d");
			 
			 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
			 $arn = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
		     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");
		    	
		}



       $data['komponen_penilaian'] = $this->m_models->getAll("m_komponen_penilaian order by id_komponen_penilaian asc ");

       $data['mata_pelajaran'] = $this->m_models->getAll("mata_pelajaran where status='on' and id_sekolah='$idsekolah' and jenis_mapel='Mata Pelajaran' order by nama_mapel asc");

    // Mencari Jenjang Sekolah
    $id_jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");
    $data['Tingkat']=$this->m_models->getAll("tingkatan_kelas where id_jenjang='$id_jenjang' ");
    $this->load->view('kbm/input_kompetensi_inti_dasar_guru',$data);
    $this->load->view('template/footer');
}



public function simpan_ki_kd_guru(){ 
		//menampilkan tampilan header konten
		$this->load->view('template/header');
       
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

        // Simpan Data kedalam Kompetensi Inti Guru
        $proses = false;
		$simpan = $this->input->post('simpan');
		$kode_ki_guru = $this->input->post('kode_ki_guru');
		$kompetensi_inti_guru = $this->input->post('kompetensi_inti_guru');
		$id_tingkatan_kelas = $this->input->post('id_tingkatan_kelas');
		$id_mapel = $this->input->post('id_mapel');
		$id_satuan_waktu = $this->input->post('id_satuan_waktu');
		$id_tahun = $this->input->post('id_tahun');
		$id_komponen_penilaian = $this->input->post('id_komponen_penilaian');
		$hitung_ki = $this->m_models->getRows("kur_kompetensi_inti_guru where id_satuan_waktu='$id_satuan_waktu' and id_mapel='$id_mapel' and nrp_guru='$ar' and id_tingkatan_kelas='$id_tingkatan_kelas' and kode_ki_guru='$kode_ki_guru' and id_komponen_penilaian='$id_komponen_penilaian'");
 


if($hitung_ki == "0")
	{
        $nkikd=array( 'id_kompetensi_inti_guru' => '',
					 'kode_ki_guru' => $kode_ki_guru, 
					 'kompetensi_inti_guru' => $kompetensi_inti_guru,
					 'id_komponen_penilaian' => $id_komponen_penilaian,
					 'id_tingkatan_kelas' => $id_tingkatan_kelas,
					 'id_sekolah' => $idsekolah,
					 'id_mapel' => $id_mapel,
					 'id_satuan_waktu' => $id_satuan_waktu,
					 'id_tahun' => $id_tahun,
					 'nrp_guru' => $ar,
					 'status_ki_guru' => 'on');
		$data['simpan_kikd'] = $this->m_models->save_data($nkikd, "kur_kompetensi_inti_guru");


		// Menampilkan kode kompetensi inti guru yang baru di inputkan sekarang
		$tampil_ki = $this->m_models->getAll("kur_kompetensi_inti_guru where id_satuan_waktu='$id_satuan_waktu' and id_mapel='$id_mapel' and nrp_guru='$ar' and id_tingkatan_kelas='$id_tingkatan_kelas' and kode_ki_guru='$kode_ki_guru'");
 		
 		foreach ($tampil_ki as $tamp_ki)
 		{
 			$id_kompetensi_inti_guru = $tamp_ki->id_kompetensi_inti_guru;

 		
$jml_data = count($this->input->post('kode_kd_guru_input'));


 			for ($i=0;$i <$jml_data;$i++){ 
		// Simpan Data kedalam Kompetensi Dasar Guru
 				$kode_kd_guru= $this->input->post('kode_kd_guru_input');
 				$kompetensi_dasar_guru= $this->input->post('kompetensi_dasar_guru_input');


 				$jumlah_kd = $this->m_models->getRows("kur_kompetensi_dasar_guru where id_satuan_waktu='$id_satuan_waktu' and id_mapel='$id_mapel' and nrp_guru='$ar' and id_tingkatan_kelas='$id_tingkatan_kelas' and kode_kd_guru='$kode_kd_guru[$i]'");
  for ($k=0;$k <$jml_data;$k++){ 
 				if($jumlah_kd == 0) {
		   $nkd=array( 'id_kompetensi_dasar_guru' => '',
					 'id_kompetensi_inti_guru' => $id_kompetensi_inti_guru, 
					 'kode_kd_guru' => $kode_kd_guru[$k],
					 'kompetensi_dasar_guru' => $kompetensi_dasar_guru[$k],
					 'id_tingkatan_kelas' => $id_tingkatan_kelas,
					 'id_sekolah' => $idsekolah,
					 'id_mapel' => $id_mapel,
					 'id_satuan_waktu' => $id_satuan_waktu,
					 'id_tahun' => $id_tahun,
					 'nrp_guru' => $ar,
					 'status_kd_guru' => 'on');

		// Menampilkan Data yang 
		$data['simpan_kd'] = $this->m_models->save_data($nkd, "kur_kompetensi_dasar_guru");
}
 
	//Simpan rincian Kompetensi Inti
       

			//Tampilkan Data Dari Kompetensi dasar supaya muncul di 

$data_ki = $this->m_models->getAll("kur_kompetensi_dasar_guru where id_satuan_waktu='$id_satuan_waktu' and id_mapel='$id_mapel' and nrp_guru='$ar' and id_tingkatan_kelas='$id_tingkatan_kelas' and kode_kd_guru='$kode_kd_guru[$i]' and id_kompetensi_inti_guru='$id_kompetensi_inti_guru'");
foreach ($data_ki as $kii){
			$kode_materi_guru = $this->input->post('kode_materi_guru_input');
			$uraian_materi = $this->input->post('materi_guru_input');
			
$id_komp_inti_guru = $kii->id_kompetensi_inti_guru;
$id_komp_dasar_guru = $kii->id_kompetensi_dasar_guru;


			 
  

  for ($j=0;$j <$jml_data;$j++){ 
			   $nmateri=array( 'id_materi_guru' => '',
								'id_kompetensi_inti_guru' => $id_komp_inti_guru, 
								'id_kompetensi_dasar_guru' => $id_komp_dasar_guru,
								'kode_materi_guru' =>  $kode_materi_guru[$j],
								'uraian_materi' =>  $uraian_materi[$j],
								'id_tingkatan_kelas' => $id_tingkatan_kelas, 
								'id_sekolah' => $idsekolah, 
								'id_mapel' => $id_mapel, 
								'id_satuan_waktu' => $id_satuan_waktu,
								'id_tahun' => $id_tahun,
								'nrp_guru' => $ar,
								'status_materi_guru' => 'on'
								);
			  $proses = $this->m_models->save_data($nmateri, "kur_materi_guru");
}
			  }
		}
	  }
	}
}

if ($proses == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
	
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        	
        }
      redirect('kbm/data_kompetensi_inti_dasar_guru');		 
}
	  

	  # DATA KOMPETENSI DASAR INTI GURU #

public function data_kompetensi_inti_dasar_guru(){ 
	 $this->load->view('template/header');
	   $ar = $this->session->userdata['nrp'];
       $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
       $data['nama_sekolah'] = all("sekolah","id_sekolah",$idsekolah,"nama");
       $id_tingkatan_kelas = $this->input->post('id_tingkatan_kelas');
       $id_tahun = $this->input->post('id_tahun');
       $id_satuan_waktu = $this->input->post('id_satuan_waktu');


   // $data['kd_inti']=$this->m_models->getAll('kur_kompetensi_inti join m_komponen_penilaian on kur_kompetensi_inti.id_komponen_penilaian=m_komponen_penilaian.id_komponen_penilaian join tingkatan_kelas on kur_kompetensi_inti.id_tingkatan_kelas=tingkatan_kelas.id_tingkatan_kelas join sekolah on kur_kompetensi_inti.id_sekolah=sekolah.id_sekolah join mata_pelajaran on kur_kompetensi_inti.id_mapel=mata_pelajaran.id_mapel');
   

    // Mencari Jenjang Sekolah
    $id_jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");
    $data['Tingkat']=$this->m_models->getAll("tingkatan_kelas where id_jenjang='$id_jenjang' ");
    $data['thn_akademik'] = $this->m_models->getAll("tahun_akademik");
    $data['idthn'] = all("tahun_akademik","status_berjalan","ON","id_tahun");

    $data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
    $data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
		
		foreach($data['ta'] as $taa)
		{
			 $arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			 $harini = date("Y-m-d");
			 
			 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
			 $arn = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
		     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");	



		     if($id_tingkatan_kelas ==""){
		     
   				 $data['kd_inti']=$this->m_models->getAll("kur_materi_guru join kur_kompetensi_inti_guru on kur_materi_guru.id_kompetensi_inti_guru = kur_kompetensi_inti_guru.id_kompetensi_inti_guru join kur_kompetensi_dasar_guru on kur_materi_guru.id_kompetensi_dasar_guru =  kur_kompetensi_dasar_guru.id_kompetensi_dasar_guru where kur_materi_guru.id_sekolah='$idsekolah' and kur_materi_guru.id_tahun='$taa->id_tahun' order by kur_kompetensi_inti_guru.id_tingkatan_kelas asc");
   			 } else {
   			 	 $data['kd_inti']=$this->m_models->getAll("kur_materi_guru join kur_kompetensi_inti_guru on kur_materi_guru.id_kompetensi_inti_guru = kur_kompetensi_inti_guru.id_kompetensi_inti_guru join kur_kompetensi_dasar_guru on kur_materi_guru.id_kompetensi_dasar_guru =  kur_kompetensi_dasar_guru.id_kompetensi_dasar_guru where kur_materi_guru.id_sekolah='$idsekolah' and kur_materi_guru.id_tahun='$id_tahun' and kur_kompetensi_inti_guru.id_satuan_waktu='$id_satuan_waktu' and kur_kompetensi_inti_guru.id_tingkatan_kelas='$id_tingkatan_kelas' order by kur_kompetensi_inti_guru.id_tingkatan_kelas asc");
   			 }


   			 foreach ($data['kd_inti'] as $kdinti){
    	$id_tingkatan_kelas = $kdinti->id_tingkatan_kelas;
    	$itahun = $kdinti->id_tahun;
    	$isatuanwaktu = $kdinti->id_satuan_waktu;
    	$nama_tingkat = all("tingkatan_kelas","id_tingkatan_kelas",$id_tingkatan_kelas,"tingkat");
    	$nama_komponen = all("m_komponen_penilaian","id_komponen_penilaian",$kdinti->id_komponen_penilaian,"nama_komponen");
    	$nama_mapel = all("mata_pelajaran","id_mapel",$kdinti->id_mapel,"nama_mapel");
    	$nama_periode = all("tahun_akademik","id_tahun",$itahun,"periode");
    	$nama_satuan = all("satuan_waktu_pendidikan","id_satuan_waktu",$isatuanwaktu,"nama_satuan");
    	$arr_nama_tingkat[$kdinti->id_kompetensi_inti_guru][$kdinti->id_tahun] = $nama_tingkat;
    	$arr_nama_komponen[$kdinti->id_kompetensi_inti_guru][$kdinti->id_tahun] = $nama_komponen;
    	$arr_nama_mapel[$kdinti->id_kompetensi_inti_guru][$kdinti->id_tahun] = $nama_mapel;
    	$arr_nama_periode[$kdinti->id_kompetensi_inti_guru][$kdinti->id_tahun] = $nama_periode;
    	$arr_nama_satuan[$kdinti->id_kompetensi_inti_guru][$kdinti->id_tahun] = $nama_satuan;
    }

    	$data['ntingkat'] = $arr_nama_tingkat;
    	$data['nkomponen'] = $arr_nama_komponen;
    	$data['nmapel'] = $arr_nama_mapel;
    	$data['nperiode'] = $arr_nama_periode;
    	$data['nsatuan'] = $arr_nama_satuan;
    


    	
    }


    $this->load->view('kbm/data_kompetensi_inti_dasar_guru',$data);
    $this->load->view('template/footer');
}


public function pilih_satuan_waktu(){   
	   $ar = $this->session->userdata['nrp'];
       $idsekolah = $this->m_models->getSession($ar, "id_sekolah");
       $data['nama_sekolah'] = all("sekolah","id_sekolah",$idsekolah,"nama");
       $id_tahun = $this->input->get("id_tahun");

$arn = array('id_tahun='=>$id_tahun, 'id_sekolah='=>$idsekolah);
$data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");
$this->load->view('kbm/pilih_satuan_waktu',$data);

}
	 }
?>