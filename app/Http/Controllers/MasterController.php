<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    /**
     * Menggantikan fungsi __construct() lama CI3.
     * Proteksi login dinonaktifkan sementara sesuai permintaan Anda sebelumnya.
     */
    public function __construct()
    {
        // $this->middleware('auth'); 
    }

    /**
     * 1. MENAMPILKAN DATA MASTER MATA PELAJARAN (GET / POST)
     * Menggantikan: public function matapelajaran()
     */
    public function index(Request $request)
    {
        // Fallback data session buatan sementara selama masa development/testing
        $ar = session('nrp') ?? 'GUR001';
        $idsekolah = session('id_sekolah') ?? 1;

        // Mendapatkan filter sekolah dari form dropdown jika ada
        $id_sekolah_filter = $request->input('id_sekolah');

        // Ambil data sekolah untuk di-render di dropdown filter
        $sekolah = DB::table('sekolah')->where('id_sekolah', $idsekolah)->get();

        // Query dasar mengambil data mata pelajaran
        $query = DB::table('mata_pelajaran');

        // Logika pencarian data: jika user memfilter sekolah, gunakan filter tersebut.
        // Jika tidak, kunci berdasarkan id_sekolah dari user yang sedang login.
        if (!empty($id_sekolah_filter)) {
            $query->where('id_sekolah', $id_sekolah_filter);
        } else {
            $query->where('id_sekolah', $idsekolah);
        }

        $q = $query->get();

        // Mengembalikan view tunggal Blade (Layouting diatur otomatis oleh @extends)
        return view('pages.keg_belajar_mengajar.mata_pelajaran.mapel', compact('sekolah', 'q', 'idsekolah'));
    }

    /**
     * 2. FORM FORMULIR INPUT MATA PELAJARAN BARU
     * Menggantikan: public function inputmapel()
     */
    public function inputmapel()
    {
        // Mengambil semua data kelompok mata pelajaran untuk isi dropdown form
        $idkelompok = DB::table('kelompok_mata_pelajaran')
            ->orderBy('id_kelompok', 'asc')
            ->get();

        return view('pages.keg_belajar_mengajar.mata_pelajaran.input', compact('idkelompok'));
    }

    /**
     * 3. PROSES TRANSAKSI SIMPAN DATA MATA PELAJARAN (POST)
     * Menggantikan: public function tambahmapel()
     */
    public function simpanmapel(Request $request)
    {
        // Validasi input data sederhana khas Laravel
        $request->validate([
            'nama_mapel' => 'required',
            'kelompokmapel' => 'required',
        ]);

        // Tangkap session login
        $idsekolah = session('id_sekolah') ?? 1;

        // Ambil data kiriman form via request object
        $nama_mapel = $request->input('nama_mapel');
        $id_kelompok = $request->input('kelompokmapel');
        $keterangan = $request->input('keterangan');

        // Proses insert data menggunakan Query Builder Native Laravel
        $simpandata = DB::table('mata_pelajaran')->insert([
            'nama_mapel' => $nama_mapel,
            'id_kelompok' => $id_kelompok,
            'id_sekolah' => $idsekolah,
            'keterangan' => $keterangan, // Menyesuaikan field database target Anda
            'status' => 'on' // Set default status aktif saat pertama kali disimpan
        ]);

        // Sistem pengalihan halaman dengan membawa pesan flash session
        if ($simpandata) {
            return redirect('master/mapel')->with('sukses', 'Data berhasil disimpan');
        } else {
            return redirect('master/inputmapel')->with('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
    }

  
  
  
  //==================================================
  //============ KALENDER AKADEMIK ===================
  //==================================================
   public function input_kalender_akademik()
	  { 
		$this->load->view('template/header');
		$ar = $this->session->userdata['nrp'];
        $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
	  	    $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'"); 
			
			$data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
			$data['tahun'] = $this->m_models->getAll("tahun_akademik"); 
			$data['style'] = $this->m_models->getAll ("style_warna order by nama_warna asc");
			

		foreach($data['ta'] as $taa)
		{
			$arw = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah);
		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");
			 $harini = date("Y-m-d");
			 
			 //Mencari Jika Tanggalnya sama dengan tanggal hari ini
			 $arn = array('id_tahun='=>$taa->id_tahun, 'id_sekolah='=>$idsekolah, 'tanggal_mulai<='=>  $harini, 'tanggal_selesai>='=> $harini);
		     $data['satuan2'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arn,"nama_satuan","asc");



		}
		return view('pages.master.kelas.input', compact('jpen', 'ta', 'tahun', 'style', 'satuan', 'satuan2'));
		$this->load->view('template/footer');
       }

   
  
  public function simpan_kalender_akademik(){
		$nrp = $this->session->userdata['nrp'];
		$idsekolah = $this->m_models->getSession($nrp, "id_sekolah");
		$kategori = all ("sekolah","id_sekolah",$idsekolah,"kategori");
		$tanggal_mulai = $this->input->post('tanggal_mulai');
		$tanggal_selesai = $this->input->post('tanggal_selesai');
		$agenda_akademik = $this->input->post('agenda_akademik');
		$id_tahun = $this->input->post('id_tahun');
		$kode_warna = $this->input->post('kode_warna');
		$id_satuan_waktu = $this->input->post('id_satuan_waktu');
		if($kategori=="Sekolah")
		{
			$id_sekolah = $idsekolah;
		} else {
			
			$id_sekolah = all("pegawai","nrp",$nrp,"id_sekolah2");
		}


    $selisih = ((abs(strtotime ($tanggal_mulai) - strtotime ($tanggal_selesai)))/(60*60*24));
for ($i=0; $i <= $selisih; $i++)
    {
 		$tgl_event = date('Y-m-d', strtotime('+'.$i.' days', strtotime($tanggal_mulai)));

		$tgl = date ("Y-m-d");
		$wkt = date ("H:i:s");
		$waktu_input = $tgl." ".$wkt;
		/*$nkbm=array( 'id_kalender_akademik' => '',
					 'tanggal_mulai' => $tanggal_mulai, 
					 'tanggal_selesai' => $tanggal_selesai,
					 'agenda_akademik' =>  $agenda_akademik,
					 'id_sekolah' => $id_sekolah, 
					 'waktu_input' => $waktu_input, 
					 'nrp_input' => $nrp, 
					 'id_tahun' => $id_tahun);*/

		$nkbm=array( 'id_kalender_akademik' => '',
					 'tanggal_event' => $tgl_event,
					 'agenda_akademik' =>  $agenda_akademik,
					 'id_sekolah' => $id_sekolah, 
					 'id_tahun' => $id_tahun,
					 'id_satuan_waktu' => $id_satuan_waktu,
					 'waktu_input' => $waktu_input, 
					 'nrp_input' => $nrp,
					 'warna' => $kode_warna
					 );

		
			$data['simpan_kalender'] = $this->m_models->save_data($nkbm, "sekolah_kalender_akademik2");	


   }


	
if ($data['simpan_kalender'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('master/input_kalender_akademik');		 		  
	 }
	 
	  public function data_kalender_akademik()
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
			
			//if($db!="")
			//{
				//$arry = array('id_sekolah'=>$id_sekolah, 'tanggal_event >=');
				//$data['perangkat'] = $this->m_models->getTabelwhere ("*","sekolah_kalender_akademik2",$arry,"tanggal_event","asc");
				$data['perangkat'] = $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='$id_sekolah' and tanggal_event between '$dari' and '$sampai' ");
			//}
			$this->load->view('master/data_kalender_akademik',$data);
			$this->load->view('template/footer');
       }

       public function kalender_akademik()
	  { 
			$this->load->view('template/header');
			$ar = $this->session->userdata['nrp'];
			$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
			$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");



			$data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
			$data['tahun'] = $this->m_models->getAll("tahun_akademik"); 

				foreach ($data['ta'] as $taa)
				{
						$data['satuan'] = $this->m_models->getAll("satuan_waktu_pendidikan where id_sekolah='$idsekolah' and id_tahun='$taa->id_tahun' and status='on'");
				}
			
			if($kategori=="Sekolah")
			{
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","id_sekolah",$idsekolah);
			} else {
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","kategori",$kategori);
			}
			
			$dari = $this->input->post('dari');
			$sampai = $this->input->post('sampai');
			$id_sekolah = $this->input->post('id_sekolah');
			$id_satuan_waktu = $this->input->post('id_satuan_waktu');


			$id_tahun = $this->input->post('id_tahun');




			$data['periode'] = all("tahun_akademik","id_tahun",$id_tahun,"periode");
			$data['id_skl'] = $idsekolah;
			$data['id_sat'] = $id_satuan_waktu;
			$data['id_thh'] = $id_tahun;
			$data['nama_sekolah'] = all("sekolah","id_sekolah",$idsekolah,"nama");
			$data['nama_satuan'] = all("satuan_waktu_pendidikan","id_satuan_waktu",$id_satuan_waktu,"nama_satuan");
			
			$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");
			//$db = strtolower($kode);



			// menampilkan tanggalnya 
					$data['tmulai'] = $this->m_models->getAll ("satuan_waktu_pendidikan where id_satuan_waktu='$id_satuan_waktu'");

					foreach ($data['tmulai'] as $tm)
					 {

					 	$tanggal_mulai = $tm->tanggal_mulai;




					 	//echo $tangal_mulai;
					 	$bul = explode("-",$tanggal_mulai);

					 	$bll = $bul[1];

					 	if($bll < 10)
					 	{
					 		$mon = str_replace("0","",$bll);
					 	} else {
       
					 		$mon = $bll;
					 	}

					 	$data['tahun2'] = $bul[0];
					 	$data['bulan2'] = $mon;
					 	$bulan2 = $bul[1];
					 	$tahun2 = $bul[0];

					 	//echo $tahun2."abc";

					 }

			
			
				/*$arry = array('id_sekolah'=>$id_sekolah);
				$data['kalender'] = $this->m_models->getTabelwhere ("*","sekolah_kalender_akademik2",$arry,"tanggal_event","asc");*/
				$data['kalender'] =  $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='1'");

				foreach ($data['kalender'] as $kal)
				{
					$tgl = $kal->tanggal_event;
					$sat = $kal->id_satuan_waktu;
					$skl = $kal->id_sekolah;
					$agnd= $kal->agenda_akademik;
					$wrn= $kal->warna;


						//echo $tgl."--".$agnd."abc<br>";
					$arr_agenda[$tgl][$sat][$skl] = $agnd;
					$arr_tagenda[$tgl][$sat][$skl] = $tgl;
					$arr_wr[$tgl][$sat][$skl][$agnd] = $wrn;

				}
				   $data['ragenda'] = $arr_agenda;
				   $data['rwar'] = $arr_wr;
				   $data['rtagenda'] = $arr_tagenda;
			


				#grouping by nama event dan dikelompokkan berdasarkan bulannya
				$data['groupevent'] = $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='1' group by agenda_akademik,id_satuan_waktu");
				foreach ($data['groupevent'] as $event)
				{
					$tanggal = $event->tanggal_event;
					$id_satuan = $event->id_satuan_waktu;
					$sekolah = $event->id_sekolah;
					$agenda= $event->agenda_akademik;
					$warna= $event->warna;
					$arr_event[$tanggal][$id_satuan][$sekolah] = $agenda;
					$arr_warna[$tanggal][$id_satuan][$sekolah][$agenda] = $warna;

						$data['rentang_awal'] = $this->m_models->getAll("sekolah_kalender_akademik2 where agenda_akademik='$agenda' and id_satuan_waktu='$id_satuan' order by tanggal_event asc limit 1");
						foreach ($data['rentang_awal'] as $rawal)
						{
								$tg_awal = $rawal->tanggal_event;
								$id_satuan = $rawal->id_satuan_waktu;
								$sekolah = $rawal->id_sekolah; 

								$arr_awal[$tg_awal][$id_satuan][$sekolah] = $tg_awal;

						}

						$data['rentang_akhir'] = $this->m_models->getAll("sekolah_kalender_akademik2 where agenda_akademik='$agenda' and id_satuan_waktu='$id_satuan' order by tanggal_event desc limit 1");
						foreach ($data['rentang_akhir'] as $rakhir)
						{
								$tg_akhir = $rakhir->tanggal_event;
								$agenda = $rakhir->agenda_akademik;
								$id_sat = $rakhir->id_satuan_waktu;
								$skl = $rakhir->id_sekolah; 
								$idt=$rakhir->id_tahun; 

								
								//$arr_akhir[$tg_akhir][$id_sat][$skl] = $tg_akhir;
								$arr_akhir[$id_sat][$skl][$agenda] = $tg_akhir;


											

						}
				}


				$data['revent'] = $arr_event;
				$data['rwarna'] = $arr_warna;
				$data['rtg_awal'] = $arr_awal;
				$data['rtg_akhir'] = $arr_akhir;




			
			$this->load->view('master/kelas/lihat',$data);
			$this->load->view('template/footer');
       }



public function pilihsemester()
	  { 
			//$this->load->view('template/header');
			$ar = $this->session->userdata['nrp'];
			$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
			$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");
			$id_tahun = $this->input->get("id_tahun");

			$data['satuan'] = $this->m_models->getAll("satuan_waktu_pendidikan where id_sekolah='$idsekolah' and id_tahun='$id_tahun' and status='on'");
			
			
			$this->load->view('master/pilihsemester',$data);
       }


# DOWNLOAD KALENDER AKADEMIK #

       public function download_kalender_akademik()
	  { 
			$ar = $this->session->userdata['nrp'];
			$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 
			$kategori = all("sekolah","id_sekolah",$idsekolah,"kategori");



			$data['ta'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");
			$data['tahun'] = $this->m_models->getAll("tahun_akademik"); 

				foreach ($data['ta'] as $taa)
				{
						$data['satuan'] = $this->m_models->getAll("satuan_waktu_pendidikan where id_sekolah='$idsekolah' and id_tahun='$taa->id_tahun' and status='on'");
				}
			
			if($kategori=="Sekolah")
			{
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","id_sekolah",$idsekolah);
			} else {
				$data['sekolah'] = $this->m_models->getDataByID("sekolah","kategori",$kategori);
			}
			
			$id_satuan_waktu = $this->uri->segment('4');
			$id_tahun = $this->uri->segment('3');


			$data['periode'] = all("tahun_akademik","id_tahun",$id_tahun,"periode");
			$data['id_skl'] = $idsekolah;
			$data['id_sat'] = $id_satuan_waktu;
			$data['id_thh'] = $id_tahun;
			$data['nama_sekolah'] = all("sekolah","id_sekolah",$idsekolah,"nama");
			$data['nama_satuan'] = all("satuan_waktu_pendidikan","id_satuan_waktu",$id_satuan_waktu,"nama_satuan");
			
			$jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");
			$kode = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");
			//$db = strtolower($kode);



			// menampilkan tanggalnya 
					$data['tmulai'] = $this->m_models->getAll ("satuan_waktu_pendidikan where id_satuan_waktu='$id_satuan_waktu'");

					foreach ($data['tmulai'] as $tm)
					 {

					 	$tanggal_mulai = $tm->tanggal_mulai;


					 	//echo $tangal_mulai;
					 	$bul = explode("-",$tanggal_mulai);

					 	$bll = $bul[1];

					 	if($bll < 10)
					 	{
					 		$mon = str_replace("0","",$bll);
					 	} else {
       
					 		$mon = $bll;
					 	}

					 	$data['tahun2'] = $bul[0];
					 	$data['bulan2'] = $mon;
					 	$bulan2 = $bul[1];
					 	$tahun2 = $bul[0];

					 	//echo $tahun2."abc";

					 }

			
			
				/*$arry = array('id_sekolah'=>$id_sekolah);
				$data['kalender'] = $this->m_models->getTabelwhere ("*","sekolah_kalender_akademik2",$arry,"tanggal_event","asc");*/
				$data['kalender'] =  $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='1'");

				foreach ($data['kalender'] as $kal)
				{
					$tgl = $kal->tanggal_event;
					$sat = $kal->id_satuan_waktu;
					$skl = $kal->id_sekolah;
					$agnd= $kal->agenda_akademik;
					$wrn= $kal->warna;

					$arr_agenda[$tgl][$sat][$skl] = $agnd;
					$arr_tagenda[$tgl][$sat][$skl] = $tgl;
					$arr_wr[$tgl][$sat][$skl][$agnd] = $wrn;

				}
				   $data['ragenda'] = $arr_agenda;
				   $data['rwar'] = $arr_wr;
				   $data['rtagenda'] = $arr_tagenda;
			


				#grouping by nama event dan dikelompokkan berdasarkan bulannya
				$data['groupevent'] = $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='1' group by agenda_akademik,id_satuan_waktu");
				foreach ($data['groupevent'] as $event)
				{
					$tanggal = $event->tanggal_event;
					$id_satuan = $event->id_satuan_waktu;
					$sekolah = $event->id_sekolah;
					$agenda= $event->agenda_akademik;
					$warna= $event->warna;

					$arr_event[$tanggal][$id_satuan][$sekolah] = $agenda;
					$arr_warna[$tanggal][$id_satuan][$sekolah][$agenda] = $warna;

						$data['rentang_awal'] = $this->m_models->getAll("sekolah_kalender_akademik2 where agenda_akademik='$agenda' and id_satuan_waktu='$id_satuan' order by tanggal_event asc limit 1");
						foreach ($data['rentang_awal'] as $rawal)
						{
								$tg_awal = $rawal->tanggal_event;
								$id_satuan = $rawal->id_satuan_waktu;
								$sekolah = $rawal->id_sekolah; 

								$arr_awal[$tg_awal][$id_satuan][$sekolah] = $tg_awal;

						}

						$data['rentang_akhir'] = $this->m_models->getAll("sekolah_kalender_akademik2 where agenda_akademik='$agenda' and id_satuan_waktu='$id_satuan' order by tanggal_event desc limit 1");
						foreach ($data['rentang_akhir'] as $rakhir)
						{
								$tg_akhir = $rakhir->tanggal_event;
								$agenda = $rakhir->agenda_akademik;
								$id_sat = $rakhir->id_satuan_waktu;
								$skl = $rakhir->id_sekolah; 
								$idt=$rakhir->id_tahun; 

								
								//$arr_akhir[$tg_akhir][$id_sat][$skl] = $tg_akhir;
								$arr_akhir[$id_sat][$skl][$agenda] = $tg_akhir;

											


						}

						//echo $tg_akhir."abc";
				}


				$data['revent'] = $arr_event;
				$data['rwarna'] = $arr_warna;
				$data['rtg_awal'] = $arr_awal;
				$data['rtg_akhir'] = $arr_akhir;




			
			$this->load->view('master/download_kalender_akademik',$data);
       }



	   
	   
	   # EDIT KALENDER AKADEMIK #
	   public function edit_kalender_akademik()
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
			
			
				$arry = array('id_sekolah'=>$id_sekolah);
				//$data['event'] = $this->m_models->getTabelwhere ("*","sekolah_kalender_akademik2",$arry,"tanggal_mulai","asc");
				$data['event'] = $this->m_models->getAll ("sekolah_kalender_akademik2 where id_sekolah='$id_sekolah' and tanggal_event between '$dari' and '$sampai' ");




			
			$this->load->view('master/edit_kalender_akademik',$data);
			$this->load->view('template/footer');
       }
	   
	   #MENGHAPUS DATA #
	  // $this->m_models->delete_data($id_siswa_sakit, 'id_siswa_sakit', 'siswa_sakit')


       public function delete_kalender_akademik(){
		$nrp = $this->session->userdata['nrp'];
		$idsekolah = $this->m_models->getSession($nrp, "id_sekolah");
		$kategori = all ("sekolah","id_sekolah",$idsekolah,"kategori");
		$id_kalender_akademik = $this->uri->segment(3);

			$data['hapus_kal'] = $this->m_models->delete_data($id_kalender_akademik, 'id_kalender_akademik', 'sekolah_kalender_akademik2');
		
	
if ($data['hapus_kal'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');
        }
      redirect('master/edit_kalender_akademik');		 		  
	 }



	 public function input_tahun_akademik() {
		return view('pages.master.tahun_akademik.input');
	}

	 function simpan_tahun_akademik(){
	 	$tahun1=$this->input->post('tahun1');
	 	$tahun2=$this->input->post('tahun2');
	 	$tgl_mulai=$this->input->post('tanggal_mulai');
	 	$tgl_selesai=$this->input->post('tanggal_selesai');
	 	$periode=$tahun1."/".$tahun2;
	 	$ket="Tahun Pelajaran ".$tahun1."/".$tahun2;
	 	$status_berjalan='OFF';
	 	$status_pendaftaran='OFF';


	 	$data=array(
	 		'tahun1'=>$tahun1,
	 		'tahun2'=>$tahun2,
	 		'periode'=>$periode,
	 		'keterangan'=>$ket,
	 		'tanggal_mulai'=>$tgl_mulai,
	 		'tanggal_selesai'=>$tgl_selesai,
	 		'status_berjalan'=>$status_berjalan,
	 		'status_pendaftaran'=>$status_pendaftaran
	 	);

	 	$data['simpan']=$this->m_models->save_data($data,"tahun_akademik");
	 	if ($data['simpan'] == TRUE) {
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Gagal di Update. Silahkan Cek Kembali !!!');
        }

        redirect(site_url('master/input_tahun_akademik'));
	 }

	public function lihat_tahun_akademik() {
		$tahun = DB::table('tahun_akademik')->get();

		// Gunakan compact() untuk melempar data ke Blade
		return view('pages.master.tahun_akademik.lihat', compact('tahun'));
	}

	 function update_tahun_akademik(){
	 	//$id_tahun=$this->input->post('id_tahun');
	 	$daf=$this->input->post('simpan_daftar');
	 	$ex_daf=explode("-", $daf);
	 	$daftar=$ex_daf[0];
	 	$id_daftar=$ex_daf[1];


	 	$ber=$this->input->post('simpan_berjalan');
	 	$ex_ber=explode("-", $ber);
	 	$berjalan=$ex_ber[0];
	 	$id_berjalan=$ex_ber[1]; 

	 	if($berjalan=='on'){
	 	$on_berjalan_all=array(
	 		'status_berjalan'=>'OFF'
	 	);
	 	$data['update']=$this->m_models->update_noid($on_berjalan_all, 'tahun_akademik');

	 	$on_berjalan=array(
	 		'status_berjalan'=>'ON'
	 	);

	 	$data['update']=$this->m_models->update_data($id_berjalan, 'id_tahun', $on_berjalan, 'tahun_akademik');

	 }else 
	 	if($berjalan=='off'){
	 	$off_berjalan_all=array(
	 		'status_berjalan'=>'OFF'
	 	);
	 	$data['update']=$this->m_models->update_noid($off_berjalan_all, 'tahun_akademik');

	 	$tahun=$this->m_models->getAll("tahun_akademik where id_tahun='$id_berjalan'");
	 	$tahun2=$this->m_models->getAll("tahun_akademik where tahun2='".$tahun[0]->tahun2."'");
	 	$id_tahun2=$tahun2[0]->id_tahun+1;
	 	//echo $id_tahun2."ab".$tahun[0]->tahun2;	 	

	 	$off_berjalan=array(
	 		'status_berjalan'=>'ON'
	 	); 
	 	$data['update']=$this->m_models->update_data($id_tahun2, 'id_tahun', $off_berjalan, 'tahun_akademik');


	 }


	 	if($daftar=='on'){
	 	$on_daftar_all=array(
	 		'status_pendaftaran'=>'OFF'
	 	);
	 	$data['update']=$this->m_models->update_noid($on_daftar_all, 'tahun_akademik');

	 	$on_daftar=array(
	 		'status_pendaftaran'=>'ON'
	 	);

	 	$data['update']=$this->m_models->update_data($id_daftar, 'id_tahun', $on_daftar, 'tahun_akademik');

	 }else 
	 	if($daftar=='off'){
	 	$off_daftar_all=array(
	 		'status_pendaftaran'=>'OFF'
	 	);
	 	$data['update']=$this->m_models->update_noid($off_daftar_all, 'tahun_akademik');

	 	$tahunn=$this->m_models->getAll("tahun_akademik where id_tahun='$id_daftar'");
	 	$tahun22=$this->m_models->getAll("tahun_akademik where tahun2='".$tahunn[0]->tahun2."'");
	 	$id_tahun22=$tahun22[0]->id_tahun+1;
	 	//echo $id_tahun2."ab".$tahun[0]->tahun2;	 	

	 	$off_daftar=array(
	 		'status_pendaftaran'=>'ON'
	 	); 
	 	$data['update']=$this->m_models->update_data($id_tahun22, 'id_tahun', $off_daftar, 'tahun_akademik');

	 }
	if ($data['update'] == TRUE){
            $this->session->set_flashdata('sukses', 'Data berhasil disimpan');
        }else{
            $this->session->set_flashdata('gagal', 'Data Gagal di Update. Silahkan Cek Kembali !!!');
        }

        redirect(site_url('master/lihat_tahun_akademik'));






	 	
	 }

	   
	   
	   
	   
	   
	   
	   #MASTER DIVISI#
	   
}
?>