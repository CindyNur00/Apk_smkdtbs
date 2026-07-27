<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController; 

// 2. UBAH EXTENDS-NYA MENJADI BaseController
class JadwalController extends BaseController
{
    /**
     * Menggantikan fungsi __construct() lama.
     * Di Laravel, pengecekan login (Auth) disarankan menggunakan Middleware.
     */
    public function __construct()
    {
        // $this->middleware('auth'); // Memastikan pengguna wajib login
    }

    /**
     * 1. MENAMPILKAN MATRIKS JADWAL PELAJARAN SEKOLAH (GET/POST)
     */
    public function lihatjadwal(Request $request)
    {       
        // Mengambil data dari Session Auth Laravel
        $nrp = session('nrp'); 
        $idsekolah = session('id_sekolah');

        // Menggantikan $this->input->post() lama
        $id_tahun = $request->input('id_tahun');
        $id_tingkatan_kelas = $request->input('id_tingkatan_kelas');
        $id_satuan_waktu2 = $request->input('id_satuan_waktu');

        // Mencari Semester/Tahun Akademik Yang Sedang Berjalan (ON)
        $ta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
        $tahun = DB::table('tahun_akademik')->orderBy('tahun1', 'asc')->get(); 

        // Menampilkan ID Sekolah & Jenjang
        $sekolah = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolah->id_jenjang ?? null;

        $tingkatan = DB::table('tingkatan_kelas')->where('id_jenjang', $id_jenjang)->get();
        
        $satuan = [];
        $satuan2 = [];
        $id_satuan_waktu = null;
        $sat = null;

        foreach ($ta as $taa) {
            $satuan = DB::table('satuan_waktu_pendidikan')
                ->where('id_tahun', $taa->id_tahun)
                ->where('id_sekolah', $idsekolah)
                ->orderBy('nama_satuan', 'asc')
                ->get();

            $harini = date("Y-m-d");

            $satuan2 = DB::table('satuan_waktu_pendidikan')
                ->where('id_tahun', $taa->id_tahun)
                ->where('id_sekolah', $idsekolah)
                ->where('tanggal_mulai', '<=', $harini)
                ->where('tanggal_selesai', '>=', $harini)
                ->orderBy('nama_satuan', 'asc')
                ->get();
            
            foreach ($satuan2 as $s) {
                $id_satuan_waktu = $s->id_satuan_waktu;
                $sat = $s->id_satuan_waktu;
            }
        }

        $tmapel = [];
        $tguru = [];
        $tampilkelas = [];
        $baris = 0;
        $jam = [];
        $jadwalhari = [];
        $dk = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

        if (!empty($id_satuan_waktu2)) {
            // Mapping Matriks Mata Pelajaran
            $jadwalnmapel = DB::table('jadwal_mapel')
                ->join('mata_pelajaran', 'jadwal_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_satuan_waktu', $id_satuan_waktu2)
                ->get();

            foreach ($jadwalnmapel as $jhari) {
                $tmapel[$jhari->hari][$jhari->id_kelas][$jhari->id_jam] = $jhari->nama_mapel;
            }

            // Mapping Matriks Nama Guru
            $jadwalguru = DB::table('jadwal_mapel')
                ->join('pegawai', 'jadwal_mapel.nrp', '=', 'pegawai.nrp')
                ->where('id_satuan_waktu', $id_satuan_waktu2)
                ->get();

            foreach ($jadwalguru as $jguru) {
                $tguru[$jguru->hari][$jguru->id_kelas][$jguru->id_jam] = $jguru->nama;
            }

            $takademik = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
            foreach ($takademik as $k) {
                $baris = DB::table('kelas')->where('id_tahun', $k->id_tahun)->count(); 
                $jam = DB::table('jam_pelajaran')
                    ->where('id_sekolah', $idsekolah)
                    ->where('status_jam', 'Aktif')
                    ->orderBy('jam_mulai', 'asc')
                    ->get();

                $tampilkelas = DB::table('kelas')
                    ->where('id_sekolah', $idsekolah)
                    ->where('id_tahun', $k->id_tahun)
                    ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                    ->orderBy('id_tingkatan_kelas', 'asc')
                    ->orderBy('nama_kelas', 'asc')
                    ->get();
            }

            foreach ($tampilkelas as $kl) {
                $jadwalhari = DB::table('jadwal_mapel')->get();
            }
        }

        // Return view tunggal khas Laravel (Komponen header/footer otomatis diatur oleh @extends('layouts.app'))
        return view('pages.keg_belajar_mengajar.jadwal_pelajaran.lihat', compact(
            'ta', 'tahun', 'tingkatan', 'satuan', 'satuan2', 'sat', 
            'tmapel', 'tguru', 'dk', 'baris', 'jam', 'tampilkelas', 'jadwalhari',
            'id_tahun', 'id_tingkatan_kelas', 'id_satuan_waktu2'
        ));
    }

    /**
     * 2. DOWNLOAD FORMAT JADWAL (Gaya RESTful URL Segment)
     */
    public function download_jadwal_mapel($satuan_waktu, $tingkatan_kelas, $tahun_akademik)
    {       
        $idsekolah = session('id_sekolah');

        // Menggantikan $this->uri->segment() dengan variabel parameter routing langsung
        $id_satuan_waktu2 = $satuan_waktu;
        $id_tingkatan_kelas = $tingkatan_kelas;
        $id_tahun = $tahun_akademik;

        $ta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
        $tahun = DB::table('tahun_akademik')->orderBy('tahun1', 'asc')->get(); 

        $sekolah = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolah->id_jenjang ?? null;
        $tingkatan = DB::table('tingkatan_kelas')->where('id_jenjang', $id_jenjang)->get();

        $tmapel = [];
        $tguru = [];
        $tampilkelas = [];
        $baris = 0;
        $jam = [];
        $dk = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

        if (!empty($id_satuan_waktu2)) {
            $jadwalnmapel = DB::table('jadwal_mapel')
                ->join('mata_pelajaran', 'jadwal_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('id_satuan_waktu', $id_satuan_waktu2)
                ->get();

            foreach ($jadwalnmapel as $jhari) {
                $tmapel[$jhari->hari][$jhari->id_kelas][$jhari->id_jam] = $jhari->nama_mapel;
            }

            $jadwalguru = DB::table('jadwal_mapel')
                ->join('pegawai', 'jadwal_mapel.nrp', '=', 'pegawai.nrp')
                ->where('id_satuan_waktu', $id_satuan_waktu2)
                ->get();

            foreach ($jadwalguru as $jguru) {
                $tguru[$jguru->hari][$jguru->id_kelas][$jguru->id_jam] = $jguru->nama;
            }

            $takademik = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
            foreach ($takademik as $k) {
                $baris = DB::table('kelas')
                    ->where('id_tahun', $k->id_tahun)
                    ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                    ->count(); 

                $jam = DB::table('jam_pelajaran')
                    ->where('id_sekolah', $idsekolah)
                    ->where('status_jam', 'Aktif')
                    ->orderBy('jam_mulai', 'asc')
                    ->get();

                $tampilkelas = DB::table('kelas')
                    ->where('id_sekolah', $idsekolah)
                    ->where('id_tahun', $k->id_tahun)
                    ->where('id_tingkatan_kelas', $id_tingkatan_kelas)
                    ->orderBy('id_tingkatan_kelas', 'asc')
                    ->orderBy('nama_kelas', 'asc')
                    ->get();
            }
        }

        return view('pages.kbm.jadwal.download_jadwal_mapel', compact(
            'ta', 'tahun', 'tingkatan', 'tmapel', 'tguru', 'dk', 'baris', 'jam', 'tampilkelas',
            'id_satuan_waktu2', 'id_tingkatan_kelas', 'id_tahun'
        ));
    }

    /**
     * 3. HALAMAN SETTING ALOKASI JAM BELAJAR (GET)
     */
    public function setting_jam_belajar()
    {
        $idsekolah = session('id_sekolah');
        $sekolah_data = DB::table('sekolah')->where('id_sekolah', $idsekolah)->first();
        $id_jenjang = $sekolah_data->id_jenjang ?? null;

        $ta = DB::table('tahun_akademik')->get();
        $taktif = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get(); 

        if ($idsekolah == "8") {
            $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->orderBy('id_sekolah', 'asc')->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $sekolah = DB::table('sekolah')
                    ->where('status_aktif', 'on')
                    ->where('kategori', 'Sekolah')
                    ->where(function($query) {
                        $query->where('id_jenjang', '2')->orWhere('id_jenjang', '3');
                    })->get();
            } else {
                $sekolah = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->where('id_sekolah', $idsekolah)->orderBy('id_sekolah', 'asc')->get();
            }
        }

        $tampil_jam = DB::table('jam_pelajaran')->where('id_sekolah', $idsekolah)->orderBy('jam_mulai', 'asc')->get();

        return view('pages.keg_belajar_mengajar.jadwal_pelajaran.setting_jam', compact('ta', 'taktif', 'sekolah', 'tampil_jam'));
    }

    /**
     * 4. PROSES SIMPAN SETTING JAM (POST)
     */
    public function simpan_jam_belajar(Request $request)
    {
        $idsekolah = session('id_sekolah');

        $status = DB::table('jam_pelajaran')->insert([
            'jam_ke' => $request->input('jam_ke'),
            'jam_mulai' => $request->input('jam_mulai'),
            'jam_selesai' => $request->input('jam_selesai'),
            'id_sekolah' => $idsekolah,
            'status_jam' => $request->input('status')
        ]);

        if ($status) {
            return redirect('jadwal/setting_jam_belajar')->with('sukses', 'Data berhasil disimpan');
        } else {
            return redirect('jadwal/setting_jam_belajar')->with('gagal', 'Data Gagal Tersimpan. Silahkan Cek Kembali !!!');
        }
    }

    /**
     * 5. PROSES UPDATE STATUS JAM (POST)
     */
    public function edit_jam_belajar(Request $request)
    {
        $id_jam = $request->input('id_jam');

        $update = DB::table('jam_pelajaran')
            ->where('id_jam', $id_jam)
            ->update(['status_jam' => $request->input('status_jam')]);

        if ($update) {
            return redirect('jadwal/setting_jam_belajar')->with('sukses', 'Data berhasil diupdate.');
        } else {
            return redirect('jadwal/setting_jam_belajar')->with('gagal', 'Data gagal diupdate.');
        }
    }

    /**
     * 6. HALAMAN FORM INPUT STRUKTUR PLOTTING JADWAL (GET)
     */
   public function tambahjadwal()
    {
        // Set default bypass jika session login belum diset (agar tidak null)
        $idsekolah = session('id_sekolah') ?? 1; 

        // 1. Ambil data master jam dan mapel awal
        $jam = DB::table('jam_pelajaran')->where('id_sekolah', $idsekolah)->where('status_jam', 'Aktif')->orderBy('jam_mulai', 'asc')->get();
        $mapel = DB::table('mata_pelajaran')->where('id_sekolah', $idsekolah)->where('status', 'on')->orderBy('nama_mapel', 'asc')->get();
        $th = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
        $jpen = DB::table('sekolah')->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')->where('id_sekolah', $idsekolah)->get();

        // 2. PINDAHKAN INISIALISASI ARRAY KOSONG KE LUAR LOOP AGAR SELALU TERDEFINISI
        $kelas = [];
        $semester = [];
        $guru = []; // <--- Ini kunci penangkal error undefined variable $guru
        $arr_jamke = [];
        $i = 0;

        // Ambil data guru secara global berdasarkan ID Sekolah (Posisinya aman di luar loop)
        $guru = DB::table('pegawai')->where('id_sekolah', $idsekolah)->orderBy('nama')->get();

        foreach ($jpen as $pnd) {
            foreach ($th as $dth) {
                $kelas = DB::table('kelas')->where('id_sekolah', $idsekolah)->where('id_tahun', $dth->id_tahun)->orderBy('id_tingkatan_kelas', 'asc')->get();
                $semester = DB::table('satuan_waktu_pendidikan')->where('id_sekolah', $idsekolah)->where('id_tahun', $dth->id_tahun)->where('status', 'on')->orderBy('nama_satuan', 'asc')->get();
            }

            // Loop perhitungan jam ke-berapa
            foreach ($jam as $jm) {
                $i++;
                $arr_jamke[$jm->jam_mulai][$i] = $jm->id_jam;
            }
        }

        $jmlh = $i;
        $jamke = $arr_jamke;

        // Sekarang semua variabel dijamin ada isinya (minimal berupa array kosong jika query DB tidak ketemu)
        return view('pages.keg_belajar_mengajar.jadwal_pelajaran.input', compact('jam', 'mapel', 'kelas', 'semester', 'guru', 'jmlh', 'jamke'));
    }
    /**
     * 7. PROSES TRANSAKSI SIMPAN DATA JADWAL BULK LOOP (POST)
     */
    public function simpanjadwal(Request $request)
    {
        // Tambahkan validasi dasar
        $request->validate([
            'hari' => 'required',
            'kelas' => 'required',
            'periode' => 'required',
        ]);

        $idsekolah = session('id_sekolah');
        $ta = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun') ?? 1;

        $simpan_terlaksana = false;

        // Gunakan DB Transaction agar jika ada 1 gagal, tidak ada data sampah tersimpan
        DB::transaction(function () use ($request, $ta, $idsekolah, &$simpan_terlaksana) {
            for ($i = 1; $i <= 13; $i++) {
                if ($request->filled('mapel'.$i)) {
                    DB::table('jadwal_mapel')->insert([
                        'id_tahun'        => $ta, 
                        'id_sekolah'      => $idsekolah, 
                        'id_kelas'        => $request->kelas, 
                        'id_satuan_waktu' => $request->periode, 
                        'hari'            => $request->hari, 
                        'id_jam'          => $request->input('jam'.$i),
                        'jam_ke'          => $i, // Sebaiknya gunakan index loop $i daripada hardcode '1'
                        'id_ruangan'      => $request->input('ruangan'.$i),
                        'nrp'             => $request->input('nrp'.$i),
                        'id_mapel'        => $request->input('mapel'.$i),
                        'kkm'             => '75',
                        'keterangan'      => '-'
                    ]);
                    $simpan_terlaksana = true;
                }
            }
        });

        return $simpan_terlaksana 
            ? redirect()->route('jadwal.tambah')->with('sukses', 'Data berhasil disimpan')
            : redirect()->route('jadwal.tambah')->with('gagal', 'Tidak ada data yang disimpan');
    }

    /**
     * 8. HALAMAN TAMPILAN DATA JADWAL INTERNAL INDIVIDUAL GURU (GET)
     */
   public function lihat_jadwal_perguru()
	{
		// 1. Definisikan variabel string title di baris paling atas fungsi
		$title = "Jadwal Pelajaran Per Guru";

		$ar = session('nrp') ?? 'GUR001';
		$idsekolah = session('id_sekolah') ?? 1;
		$idsekolah2 = session('id_sekolah2') ?? 1;
		
		$tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();
		
		$th_id = null;
		$all_semesters = [];
		$tjml = []; $tmap = []; $tkel = []; $tjam = []; $thari = [];

		foreach ($tahun as $th) {
			$th_id = $th->id_tahun;
			$semester = DB::table('satuan_waktu_pendidikan')
				->where(function($query) use ($idsekolah, $idsekolah2) {
					$query->where('id_sekolah', $idsekolah)->orWhere('id_sekolah', $idsekolah2);
				})
				->where('status', 'on')
				->where('id_tahun', $th->id_tahun)
				->get();

			foreach ($semester as $smtr) {
				$all_semesters[] = $smtr;

				$jadwal = DB::table('jadwal_mapel')
					->where('id_satuan_waktu', $smtr->id_satuan_waktu)
					->where('nrp', $ar)
					->where('id_tahun', $th->id_tahun)
					->orderBy('id_jadwal_mapel', 'asc')
					->get();  

				foreach ($jadwal as $jdwl) {
					$jumlah = DB::table('jadwal_mapel')
						->where('id_satuan_waktu', $smtr->id_satuan_waktu)
						->where('nrp', $ar)
						->where('id_tahun', $th->id_tahun)
						->count();

					$tjml[$smtr->id_satuan_waktu][$jdwl->id_jadwal_mapel] = $jumlah;
					$tmap[$smtr->id_satuan_waktu][$jdwl->id_jadwal_mapel] = $jdwl->id_mapel;
					$tkel[$smtr->id_satuan_waktu][$jdwl->id_jadwal_mapel] = $jdwl->id_kelas;
					$tjam[$smtr->id_satuan_waktu][$jdwl->id_jadwal_mapel] = $jdwl->id_jam;
					$thari[$smtr->id_satuan_waktu][$jdwl->id_jadwal_mapel] = $jdwl->hari; 
				}
			}
		}

		return view('pages.keg_belajar_mengajar.jadwal_perguru.lihat', [
			'title'    => $title,
			'tahun'    => $tahun,
			'th'       => $th_id,
			'semester' => $all_semesters,
			'tjml'     => $tjml,
			'tmap'     => $tmap,
			'tkel'     => $tkel,
			'tjam'     => $tjam,
			'thari'    => $thari
		]);
	}

//========================================================================================

//======================================= END JADWAL =====================================

//========================================================================================

  

  

  

//    public function input_daily_class_agenda()

//   {

// 	  $this->load->view('template/header');

// 	   $ar = $this->session->userdata['nrp'];

// 	   $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	   $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

// 		$data['jam'] = $this->m_models->getDataByID("jam_pelajaran","id_sekolah",$idsekolah);

// 		$data['tampilthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");			

// 		$data['semester'] = $this->m_models->getDataByID("satuan_waktu_pendidikan","status","on");

		

// 		$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

		

// 		$data['periode']=$this->m_models->getAll("satuan_waktu_pendidikan where status='on' and (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')  and id_tahun='$thn->id_tahun'");

// 	}

	  

// 	    $ar = $this->session->userdata['nrp'];

// 		$jb = $this->m_models->getSession($ar, "nama_jabatan");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	  	$data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");



//       foreach($data['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

	

//         $siswa = "".$nma;

// 		foreach($data['th'] as $dth)

//       {

//        $data['kelas'] = $this->m_models->getAll("kelas where id_sekolah='$idsekolah' and id_tahun='".$dth->id_tahun."' and  order by nama_kelas  asc");

//       }



//        $data['guru'] = $this->m_models->getAll("pegawai where id_sekolah='$idsekolah' order by nama");

// 	    }

//     $this->load->view('jadwal/v_input_daily_agenda',$data); 

//     $this->load->view('template/footer');

//   }

  

//   public function pilihkelas()

//   {

//     $period = $this->input->get('periode'); 

//     $ar = $this->session->userdata['nrp'];

	

//   $jabatan = $this->m_models->getSession ($ar,"id_jabatan");

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	 $prd = explode("-",$period);

// 	$hariini = hari_indo(date("Y-m-d"));

	

// 	//echo $period;

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{



//       // $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.id_mapel='12'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



//     if($jabatan=="25"){

//       $data['tkelas'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini' and jadwal_mapel.id_mapel='12'  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

//     } else {

// 	    $data['tkelas'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

//     }

// 	    $jk=$this->m_models->getRows("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and jadwal_mapel.nrp='$ar' and (id_mapel='13' or id_mapel='12')  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

// 	    if ($jk != 0){

// 	   		$data['tkelas2'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini' and (id_mapel='13' or id_mapel='12') group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

// 	    }









// 	}



//     $this->load->view('jadwal/pilihkelas',$data);

//   }

  

  

  

//   public function pilihkelas2()

//   {

//     //$period = $this->input->get('periode'); 

//     $id_tahun = $this->input->get('idta'); 

	

	

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	//$prd = explode("-",$period);

// 	$hariini = hari_indo(date("Y-m-d"));

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

//     $data['tkelas'] = $this->m_models->getAll("kelas where id_sekolah='$idsekolah' and id_tahun='$id_tahun'");

	



//     $this->load->view('jadwal/pilihkelas2',$data);

//   }

  

  

  

  

  

  

  

//   public function pilihjadwal()

//   {

//     $idkelas = $this->input->get('idkelas'); 

//     $ar = $this->session->userdata['nrp'];

	

// 	$pr = explode("-",$idkelas);

// 	$kelas = $pr[0];

// 	$period = $pr[1];

	

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

	

// 	$hariini = hari_indo(date("Y-m-d"));

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

// 		$data['tjadwal'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and jadwal_mapel.id_kelas='$kelas' and hari='$hariini' and jadwal_mapel.id_mapel <>'100' and jadwal_mapel.nrp='$ar' group by jadwal_mapel.id_mapel");



// 		$jk=$this->m_models->getRows("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and id_mapel='13' and jadwal_mapel.id_kelas='$kelas' and jadwal_mapel.id_mapel <>'100' group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

// 		if ($jk != 0){

// 			$data['tjadwal2'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini' and id_mapel='13' and jadwal_mapel.id_kelas='$kelas' and jadwal_mapel.id_mapel <>'100' group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

// 		}

	

// 		// menampilkan nama sekolahnya

// 		foreach ($data['tjadwal'] as $jadwal) {

// 			$idsekolah = $jadwal->id_sekolah;

// 			$jenjang = all("sekolah","id_sekolah",$jadwal->id_sekolah,"id_jenjang");

// 			$ssw = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

// 			$siswa = strtolower($ssw);

// 			//$siswa;

// 			$data['tsiswa'] = $this->m_models->getAll("siswa_".$siswa." join rombongan_belajar_".$siswa." on siswa_".$siswa.".id_siswa = rombongan_belajar_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$jadwal->id_kelas' and siswa_".$siswa.".status_aktif='Aktif' order by nama_lengkap asc");

// 		}



// 		foreach ($data['tjadwal2'] as $jadwal2) {

// 			$idsekolah2 = $jadwal2->id_sekolah;

// 			$jenjang2 = all("sekolah","id_sekolah",$jadwal2->id_sekolah,"id_jenjang");

// 			$ssw2 = all("jenjang_pendidikan","id_jenjang",$jenjang2,"nama_jenjang");

// 			$siswa2 = strtolower($ssw2);

// 			//$siswa;

// 			$data['tsiswa2'] = $this->m_models->getAll("siswa_".$siswa2." join rombongan_belajar_".$siswa2." on siswa_".$siswa2.".id_siswa = rombongan_belajar_".$siswa2.".id_siswa where rombongan_belajar_".$siswa2.".id_kelas='$jadwal2->id_kelas' and siswa_".$siswa2.".status_aktif='Aktif' order by nama_lengkap asc");

// 		}

// 	}



//     $this->load->view('jadwal/pilihjadwal',$data);

//   }



//   function inputpokok(){

//     $this->load->view("jadwal/pokok_bahasan");

//   }





//   # KI dan KD

//   public function pilihki()

//   {



//   	//$pr->id_jadwal_mapel."-".$pr->id_satuan_waktu

//     $idj = $this->input->get('idjadwal'); 



//     $pisah = explode("-",$idj);



//     $id_jadwal = $pisah[0];

//     $id_satuan_waktu = $pisah[1];





//     // menampilkan  yang ada di jadwal

//     $kel = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_kelas");

//     $tkt = all("kelas","id_kelas",$kel,"id_tingkatan_kelas");

//      $map = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_mapel");









	

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	 $prd = explode("-",$period);

// 	$hariini = hari_indo(date("Y-m-d"));

	

	

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

 



//     $data['ki'] = $this->m_models->getAll("kur_kompetensi_inti where id_tingkatan_kelas='$tkt' and id_sekolah='$idsekolah' and id_mapel='$map' and status_ki='on'");

//     //$data['ki'] = $this->m_models->getAll("kur_kompetensi_inti_guru where id_tingkatan_kelas='$tkt' and id_sekolah='$idsekolah' and id_mapel='$map' and status_ki='on'");

//     //$data['hitungki'] =  $this->m_models->getRows("kur_kompetensi_inti_guru where id_tingkatan_kelas='$tkt' and id_sekolah='$idsekolah' and id_mapel='$map' and status_ki='on'");

//     $data['hitungki'] =  $this->m_models->getRows("kur_kompetensi_inti where id_tingkatan_kelas='$tkt' and id_sekolah='$idsekolah' and id_mapel='$map' and status_ki='on'");

	



// 	}







//     $this->load->view('jadwal/pilihki',$data);

//   }





//   public function pilihkd() 

//   {



//   	//$pr->id_jadwal_mapel."-".$pr->id_satuan_waktu

//     $id_ki = $this->input->get('id_ki'); 

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");



// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

//     $data['kd'] = $this->m_models->getAll("kur_kompetensi_dasar where id_kompetensi_inti='$id_ki' and id_sekolah='$idsekolah' and status_kd='on'");

// 	}



//     $this->load->view('jadwal/pilihkd',$data);

//   }



// public function pilihjumlahkd() 

//   {    

//   	$id_ki = $this->input->get('id_ki'); 

//   	$data['id_ki'] = $id_ki;

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

//    // $data['kd'] = $this->m_models->getAll("kur_kompetensi_dasar where id_kompetensi_inti='$id_ki' and id_sekolah='$idsekolah' and status_kd='on'");



//     $data['jml_kd'] = $this->m_models->getRows("kur_kompetensi_dasar where id_kompetensi_inti='$id_ki' and id_sekolah='$idsekolah' and status_kd='on'");

// 	}



//     $this->load->view('jadwal/pilihjumlahkd',$data);

//   }



//   public function pilihkd2() 

//   {   

//   //jumlah_kd 

//   	$jumlah_kd = $this->input->get('jumlah_kd'); 

//   	$jkd = explode("-",$jumlah_kd);

//   	$data['jumlah_kd'] = $jkd[0];

//   	$id_ki = $jkd[1];

//   	//$data['id_ki'] = $id_ki;

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

//     $data['kompetensi_dasar'] = $this->m_models->getAll("kur_kompetensi_dasar_guru where id_kompetensi_inti_guru='$id_ki' and id_sekolah='$idsekolah' and status_kd_guru='on'");



//    // $data['jml_kd'] = $this->m_models->getRows("kur_kompetensi_dasar where id_kompetensi_inti='$id_ki' and id_sekolah='$idsekolah' and status_kd='on'");

// 	}



//     $this->load->view('jadwal/pilihkd2',$data);

//   }





// public function pilihmateri() 

//   {  

//   	error_reporting(0);

//     $this->load->view('template/js') ;

//     $ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//   $id_kd_guru = $this->input->get('id_kd');

 

  

//   $data['materi_guru'] = $this->m_models->getAll("kur_materi_guru where id_kompetensi_dasar_guru='$id_kd_guru' and id_sekolah='$idsekolah' and status_materi_guru='on'");





//   //jumlah_kd 

//   /*	$jumlah_kd = $this->input->get('jumlah_kd'); 

//   	$jkd = explode("-",$jumlah_kd);

//   	$data['jumlah_kd'] = $jkd[0];

//   	$id_ki = $jkd[1];*/





//   	/*$id_kd_guru = $this->input->get('id_kd');



//   	echo $id_kd_guru."abcabc";

//   	//$data['id_ki'] = $id_ki;

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	//foreach ($amp['tahun'] as $thn)

// 	//{

//     $data['materi_guru'] = $this->m_models->getAll("kur_materi_guru where id_kompetensi_kd_guru='$id_kd_guru' and id_sekolah='$idsekolah' and status_materi_guru='on'");



//    // $data['jml_kd'] = $this->m_models->getRows("kur_kompetensi_dasar where id_kompetensi_inti='$id_ki' and id_sekolah='$idsekolah' and status_kd='on'");

// 	//}*/



//     $this->load->view('jadwal/pilihmateri',$data);

//   }





  

 

  

//   //Cek Satuan

//    public function cek_satuan()

//   {

//     $id_tahun = $this->input->get('id_tahun'); 

// 	$ar = $this->session->userdata['nrp'];

			 

// 			 //========== Menampilkan ID Sekolah ============

//              $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 			 $id_jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");



// 			$arw = array('id_tahun='=>$id_tahun, 'id_sekolah='=>$idsekolah);

// 		     $data['satuan'] = $this->m_models->getTabelwhere ("*","satuan_waktu_pendidikan",$arw,"nama_satuan","asc");

//     $this->load->view('jadwal/cek_satuan',$data);

//   }

  

//   //==== Proses Simpan Agenda Kelas =========

//   function simpan_daily_agenda(){

// 	 $this->load->view('template/header');

	 

// 	   $ar = $this->session->userdata['nrp'];

// 	   $jb = $this->m_models->getSession($ar, "nama_jabatan");

//        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//        $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

	   

	   

// 	   $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");

// 	   $kategori2 = all("sekolah","id_sekolah",$idsekolah2,"kategori");

	   

// 	   if(($kategori1=="Sekolah") && ($kategori2=="Non Sekolah"))

// 		   {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

// 		   } 

// 	   else if (($kategori1=="Non Sekolah") && ($kategori2=="Sekolah"))

// 		   {

// 			   $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah2'");

			   

// 		   } 

// 	  else if (($kategori1=="Sekolah") && ($kategori1=="Sekolah"))

// 		   {

// 			$jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

			

// 		   } else {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

			   

// 		   }

	   

	   

	   

//       // $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

	   

// 	   $idjadwal = $this->input->post('idjadwal');

// 		//'".$pr->id_jadwal."-".$period."'

		

// 		//echo $idjadwal."12345";

		

// 		         $bgn = explode("-",$idjadwal);

// 				 $id_jadwal = $bgn[0];

// 				 $periode = $bgn[1];

// 				 $id_kls = $bgn[2];

				 

				 

				 

	 

//         foreach($jpend['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

//         $siswa = "".$nma;

		

// 		$data['thn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach ($data['thn'] as $tahun)

// 		{

// 		$idkelas = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_kelas");

// 		$id_mapel = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_mapel");

// 		$nrp_guru = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"nrp");

		

		

		

//         $da['dnis'] = $this->m_models->getAll("rombongan_belajar_".$siswa." join siswa_".$siswa." on rombongan_belajar_".$siswa.".id_siswa = siswa_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$idkelas' and siswa_".$siswa.".status_aktif='Aktif'"); 

		

//         foreach($da['dnis'] as $i)

//             {		

//                  $in = $i->id_siswa;

// 				 // $ids = str_replace(".","",$in); 

// 				 $kl = $this->input->post('kelas'.$in);

// 				 $absensi = $this->input->post('absensi'.$in);

// 				 $alasan = $this->input->post('alasan'.$in);

// 				 $tanggal = date("Y-m-d"); 

// 				 $pokok_bahasan = $this->input->post('pokok_bahasan');

// 				//  $pokok_bahasan = $this->input->post('id_kd');

// 				 $murajaah = $this->input->post('murajaah');

// 				 $agenda_kelas = $this->input->post('agenda_kelas');

// 				 $jam = date("H:i:s");

// 				 $guru = $i->nrp;

				 

// 				 $sesi = $this->input->post('sesi');

				 

// 				 if($sesi=="")

// 				 {

// 					$jamke = "0"; 

// 				 } else {

// 					$jamke = $sesi; 

// 				 }

				 

	 

// 				 if ($in != "")

// 				 { 

// 					 /*$bagi_kelas=array('id_agenda_kelas' => '', 

// 					 'id_siswa' => $in, 

// 					 'absensi' => $absensi, 

// 					 'alasan' => $alasan, 

// 					 'id_tahun' => $tahun->id_tahun, 

// 					 'id_satuan_waktu' => $periode,

// 					 'id_mapel'=>$id_mapel,

// 					 'id_kelas'=>$id_kls,

// 					 'jam_ke' => $sesi,

// 					 //'surah' => $murajaah,

// 					 //'pokok_bahasan' => $agenda_kelas,

// 					 'tanggal' => $tanggal,

// 					 'time_in' => $jam,

// 					 'nrp_guru' => $nrp_guru,

// 					 'nrp_masuk' => $ar);

// */

// 					 $bagi_kelas=array('id_agenda_kelas' => '', 

// 					 'id_siswa' => $in, 

// 					 'absensi' => $absensi, 

// 					 'alasan' => $alasan, 

// 					 'id_tahun' => $tahun->id_tahun, 

// 					 'id_satuan_waktu' => $periode,

// 					 'id_mapel'=>$id_mapel,

// 					 'id_kelas'=>$id_kls,

// 					 'jam_ke' => $sesi,

// 					 'surah' => $murajaah,

// 					 'pokok_bahasan' => $pokok_bahasan,

// 					 'tanggal' => $tanggal,

// 					 'time_in' => $jam,

// 					 'nrp_guru' => $nrp_guru,

// 					 'nrp_masuk' => $ar);



// 						$data['simpan_nilai'] = $this->m_models->save_data($bagi_kelas, "tb_agenda_kelas_".$siswa); 

					 





// 					 /*if($agenda_kelas==""){

					 	  

//                        $this->session->set_flashdata('gagal', 'Data Gagal Disimpan. Silahkan Hubungi bagian Kurikulum Untuk Mengisi KI,KD dan Materi !!!');	

// 		              redirect('jadwal/input_daily_class_agenda');

//                } else {

// 						$data['simpan_nilai'] = $this->m_models->save_data($bagi_kelas, "tb_agenda_kelas_".$siswa); 

//                 }*/



// 				 }

// 			}



// 			$id_ki = $this->input->post('id_ki');

// 		 	$id_kd = $this->input->post('id_kd');

// 			$ar_detail=array('id_tahun' => $tahun->id_tahun, 

// 				'id_satuan_waktu' => $periode,

// 				'id_mapel'=>$id_mapel,

// 				'id_kelas'=>$id_kls,

// 				'tanggal_detail' => $tanggal,

// 				'time_in_detail' => $jam,

// 				'nrp_guru_detail' => $nrp_guru,

// 				'nrp_guru_masuk_detail' => $ar,

// 				'id_kompetensi_inti_guru' => $id_ki,

//                 'id_kompetensi_dasar_guru' => $id_kd

// 			);

// 			if (($id_ki != "") && ($id_kd != "")){

// 				$s_detail = $this->m_models->save_data($ar_detail, "tb_detail_agenda_kelas_smp");

// 			}

			

// 		}

// 	  }

// 	if ($data['simpan_nilai'] == TRUE) {

//             $this->session->set_flashdata('sukses', 'Data berhasil disimpan');

//             redirect('jadwal/rekap_daily_class_perhari');

//         }else{	

// 		        $this->session->set_flashdata('gagal', 'Data Gagal Disimpan. Silahkan Cek Kembali !!!');	

// 		        redirect('jadwal/input_daily_class_agenda'); 

//         }

// 		redirect('jadwal/rekap_daily_class_perhari');	  

//   //redirect('jadwal/rekap_daily_class_agenda')

//     }

	

	

	

	

	

	

	

 

// 	//============================================

// 	//===== REKAPITULASI CLASS AGENDA ============

// 	//============================================

// 	public function rekap_daily_class_agenda()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

//         $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 



//        $jabatan = $this->m_models->getSession ($ar,"id_jabatan");

		

// 	   //$id_kelas = $this->input->post('id_kelas');

// 	   //$idsekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

// 		if($jabatan=="25")

// 		{

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.id_mapel='12'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 		} else {

//        $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



//     }





//       foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

// 			//Menampilkan Absensi yang dipilih berdasrkan bulan dan tahun tersebut

// 			//mencari Data Hasil Pemeriksaan

// 			//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$bulan = $this->input->post('bulan');

// 		$tahun = $this->input->post('tahun');

		

// 		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 		$db = strtolower($nama_jenjang);

// 		if($db=="")

// 		{

// 				$db= $siswa;

// 		} else {

// 			$db = strtolower($nama_jenjang);

// 		}

		

	

		

// 		$tggl = $tahun."-".$bulan."";





		

// 		$arrw=array('tanggal like '=> ''.$tggl.'%','tb_agenda_kelas_'.$db.'.id_kelas'=>$id_kelas,'nrp_guru'=> $ar);

// 		//$data['hasil'] = $this->m_models->getTabelwhere("*", "tb_agenda_kelas_".$db."",$arrw,"tanggal","asc");

		

// 		$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

		

// 		//$data['hasil2'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tanggal like '$tggl%' and tb_agenda_kelas_".$db.".id_kelas='$id_kelas' group by tb_agenda_kelas_".$db.".id_siswa order by nama_lengkap asc");

// 		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

//              foreach ($data['hasil'] as $hsl) {

//                 $id_siswa = $hsl->id_siswa;

// 				$tgl = $hsl->tanggal;  

//                 $tg = explode("-",$tgl);  

// 				$tanggal1 = $tg[2]; 

// 				$absensi = $hsl->absensi;





// 				$data['nrp_masuk'] = $hsl->nrp_masuk;

//                $arr_abs[$id_siswa][$tanggal1] = $absensi;

//                $arr_tgl[$id_siswa][$tanggal1] = $tgl;

//               }





//               $data['tabs'] =  $arr_abs; 

//               $data['ttgl'] =  $arr_tgl; 

// 			  $data['thdr'] =  $hadir;	  

// 		 }

// 	  }

// 		$this->load->view('jadwal/rekap_daily_class_agenda',$data);

// 		$this->load->view('template/footer');

//  }	





//  // ==== daily CUSTOM========

// public function rekap_daily_class_custom()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

// 		$data['nrp_gmapel']= $ar;

// 		$data['nama_gmapel']= all("pegawai","nrp",$ar,"nama");



		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

	

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 			 $nma = strtolower($pnd->nama_jenjang);

// 			 $siswa = "".$nma;

			 

// 				$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 				foreach($data['idthn'] as $thn)

// 				 {

// 					 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 					 $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

				   

// 					 $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 					 $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

				

// 					   /*$arraywhere1 = array('id_tahun =' => $thn->id_tahun,'nrp =' => $ar);

// 					   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); */

					   

// 					   $jumlah  = $this->m_models->getRows("kelas where id_tahun='$thn->id_tahun' and nrp='$ar'");

// 						$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

						

// 						 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun,'id_sekolah'=>$idsekolah);

// 						 $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

						

						

					

// 					//	echo $jumlah;

// 							/*if($jumlah > 0)

// 							{			

// 								$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'nrp =' => $ar);

// 								$data['kelas']  = $this->m_models->getTabelwhere("*", "kelas",$arraywhere,"nama_kelas","asc");

// 							} else {

// 								//Mencari  Nama kelas dan Wali Kelas di Kelas tersebut

// 								/*$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'id_sekolah'=>'1', 'id_sekolah'=>'2');

// 								$data['kelas']  = $this->m_models->getTabelwhere("*", "kelas",$arraywhere,"nama_kelas","asc");

								

// 								//$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'id_sekolah'=>'1', 'id_sekolah'=>'2');

// 								$data['kelas']  = $this->m_models->getAll("kelas where id_tahun='$thn->id_tahun' and (id_sekolah='1' or id_sekolah='2')");

// 							}*/

					   

// 						foreach ($data['kelas'] as $kls)

// 						{

// 							$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 							$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 						}



// 						$data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



						

// 			//Mencari nama sekolah id sekolah dll

// 			$id_kelas = $this->input->post('id_kelas');

// 			$id_th_kelas = all("kelas","id_kelas",$id_kelas,"id_tahun");



// 			/*$bulan = $this->input->post('bulan');

// 			$tahun = $this->input->post('tahun');

// 			$bulan2 = $this->input->post('bulan2');

// 			$tahun2 = $this->input->post('tahun2');*/







			

// 			$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 				$db="smp";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			//$tggl = $tahun."-".$bulan."";

// 			//$tggl2 = $tahun2."-".$bulan2."";



// 			$tggl = $this->input->post('dari');

// 			$tggl2 = $this->input->post('sampai');





// 			// Menampilkan Mata Pelajaran Yang di Ampu Oleh Guru Tersebut Pada Tahun Ajaran tersebut

// 			$data['map'] = $this->m_models->getAll("jadwal_mapel join mata_pelajaran on jadwal_mapel.id_mapel = mata_pelajaran.id_mapel where id_tahun='$id_th_kelas' and id_kelas='$id_kelas' and jadwal_mapel.nrp='$ar' group by jadwal_mapel.id_mapel");

// 			foreach($data['map'] as $mpl){

// 					$data['nama_mapel'] = $mpl->nama_mapel;

// 					$data['id_map'] = $mpl->id_mapel;





// 			//}



			

			

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

// 				 foreach ($data['hasil2'] as $hsl) { 

// 					$id_siswa = $hsl->id_siswa;

// 					$id_kls = $hsl->id_kelas;

					

// 					$data['hasil'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tb_agenda_kelas_".$db.".id_kelas='$id_kelas' and tb_agenda_kelas_".$db.".id_siswa='$id_siswa' and id_mapel='$mpl->id_mapel' and nrp_guru='$ar' and tb_agenda_kelas_".$db.".tanggal between '$tggl' and '$tggl2' order by nama_lengkap  asc ");

// 					$jhadir=0;  $jizin=0;   $jsakit=0;   $jtk=0;

// 					foreach($data['hasil'] as $hsl2)

// 					{

// 						$id_siswa = $hsl2->id_siswa;		

// 						$id_kelas = $hsl2->id_kelas;		

// 						$absen = $hsl2->absensi;	

						

// 						if($absen=="H"){ $jhadir = $jhadir + 1; }

// 						if($absen=="I"){ $jizin = $jizin + 1; }

// 						if($absen=="S"){ $jsakit = $jsakit + 1; }

// 						if($absen=="TK"){ $jtk = $jtk + 1; }

// 					}

					

// 					$arr_hadir[$id_siswa][$id_kelas]= $jhadir;				

// 					$arr_izin[$id_siswa][$id_kelas]= $jizin;				

// 					$arr_sakit[$id_siswa][$id_kelas]= $jsakit;				

// 					$arr_tk[$id_siswa][$id_kelas]= $jtk;				

// 				  }

// 				  $data['thadir'] =  $arr_hadir; 

// 				  $data['tizin'] =  $arr_izin; 

// 				  $data['tsakit'] =  $arr_sakit; 

// 				  $data['ttk'] =  $arr_tk; 

// 			}

// 			 }

// 	  }

// 		$this->load->view('jadwal/rekap_daily_class_custom',$data);

// 		$this->load->view('template/footer');

//  }



//  public function rekap_daily_class_pengganti()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

//         $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 

		

// 	   //$id_kelas = $this->input->post('id_kelas');

// 	   //$idsekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

// 			//Menampilkan Absensi yang dipilih berdasrkan bulan dan tahun tersebut

// 			//mencari Data Hasil Pemeriksaan

// 			//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$bulan = $this->input->post('bulan');

// 		$tahun = $this->input->post('tahun');

		

// 		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 		$db = strtolower($nama_jenjang);

// 		if($db=="")

// 		{

// 				$db= $siswa;

// 		} else {

// 			$db = strtolower($nama_jenjang);

// 		}

		

	

		

// 		$tggl = $tahun."-".$bulan."";





		

// 		$arrw=array('tanggal like '=> ''.$tggl.'%','tb_agenda_kelas_'.$db.'.id_kelas'=>$id_kelas,'nrp_guru'=> $ar);

// 		//$data['hasil'] = $this->m_models->getTabelwhere("*", "tb_agenda_kelas_".$db."",$arrw,"tanggal","asc");

		

// 		$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

		

// 		//$data['hasil2'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tanggal like '$tggl%' and tb_agenda_kelas_".$db.".id_kelas='$id_kelas' group by tb_agenda_kelas_".$db.".id_siswa order by nama_lengkap asc");

// 		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

//              foreach ($data['hasil'] as $hsl) {

//                 $id_siswa = $hsl->id_siswa;

// 				$tgl = $hsl->tanggal;  

//                 $tg = explode("-",$tgl);  

// 				$tanggal1 = $tg[2]; 

// 				$absensi = $hsl->absensi;





// 				$data['nrp_masuk'] = $hsl->nrp_masuk;

//                $arr_abs[$id_siswa][$tanggal1] = $absensi;

//                $arr_tgl[$id_siswa][$tanggal1] = $tgl;

//               }





//               $data['tabs'] =  $arr_abs; 

//               $data['ttgl'] =  $arr_tgl; 

// 			  $data['thdr'] =  $hadir;	  

// 		 }

// 	  }

// 		$this->load->view('jadwal/rekap_daily_class_pengganti',$data);

// 		$this->load->view('template/footer');

//  }	

 

 

 

 

 

 

 

//  //========= Rekap Agnda Class Per hari ===================

//  public function rekap_daily_class_perhari()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];



//     $jabatan = $this->m_models->getSession ($ar,"id_jabatan");

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		  // $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas, kelas.nama_kelas asc"); 

// 			 if($jabatan=="25")

//     {

//        $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.id_mapel='12'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

//     } else {

//        $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



//     }



//       foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

	

		 

// 		//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');

// 		$id_agenda_kelas = $this->input->post('id_agenda_kelas');

		

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

		

		

// 		foreach($data['agenda'] as $agenda)

// 		{

// 			$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="smp";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['pokok_bahasan'] = $agenda->pokok_bahasan;

// 			$data['murajaah'] = $agenda->surah;

// 			$data['tnggl'] = $agenda->tanggal;

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");

			

// 			$arrw=array('tanggal'=>$agenda->tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$agenda->id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");





// 				// Menampilkan Kompetensi Inti yang disampaikan

// 			   // $data['ki'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_inti_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru = kur_kompetensi_inti_guru.id_kompetensi_inti_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_inti_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru");

// 			    $data['ki'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_inti on tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru = kur_kompetensi_inti.id_kompetensi_inti where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_inti.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru");



// 				// Menampilkan Kompetensi dasar dan Materi yang disampaikan



// 			    //$data['kd'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_dasar_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_dasar_guru = kur_kompetensi_dasar_guru.id_kompetensi_dasar_guru join kur_materi_guru on tb_detail_agenda_kelas_".$db.".id_materi_guru = kur_materi_guru.id_materi_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_dasar_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_materi_guru");

// 			    $data['kd'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_dasar on tb_detail_agenda_kelas_".$db.".id_kompetensi_dasar_guru = kur_kompetensi_dasar.id_kompetensi_dasar where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_dasar.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_materi_guru");

// 				// Menampilkan Agenda Kelas

// 				$data['agenda'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by agenda_kelas order by time_in_detail desc limit 1");







			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$data['nrp_masuk'] = $hsl->nrp_masuk;

// 					$id_kelas = $hsl->id_kelas;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

					



// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als;

// 					  $data['tmsk'] =  $arr_msk; 

// 		}

// 	}

// }

	 

// 		$this->load->view('jadwal/rekap_daily_class_perhari',$data);

// 		$this->load->view('template/footer');

//  }	

 



//  public function rekap_daily_class_pengganti_perhari()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas, kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

	

		 

// 		//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');

// 		$id_agenda_kelas = $this->input->post('id_agenda_kelas');

		

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

		

		

// 		foreach($data['agenda'] as $agenda)

// 		{

// 			$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="tk";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['pokok_bahasan'] = $agenda->pokok_bahasan;

// 			$data['murajaah'] = $agenda->surah;

// 			$data['tnggl'] = $agenda->tanggal;

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");

			

// 			$arrw=array('tanggal'=>$agenda->tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$agenda->id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$data['nrp_masuk'] = $hsl->nrp_masuk;

// 					$id_kelas = $hsl->id_kelas;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

					



// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als;

// 					  $data['tmsk'] =  $arr_msk; 

// 		}

// 	}

// }

	 

// 		$this->load->view('jadwal/rekap_daily_class_pengganti_perhari',$data);

// 		$this->load->view('template/footer');

//  }	

 

 

//  //======== Download Agenda Class Per Hari ======

//  public function download_rekap_daily_class_perhari()

// 	  {  

	

// 		//Mencari nama sekolah id sekolah dll

// 		/*$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');*/

// 		//$id_agenda_kelas = $this->input->get('id_agenda_kelas');

// 		$id_agenda_kelas = $this->uri->segment(3);



// 			$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

// 	}

		

		

// 		foreach($data['agenda'] as $agenda)

// 		{

// 			$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="smp";

// 			} else {

// 				$db = strtolower($nama_jenjang);



// 			}

	





// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['murajaah'] = $agenda->surah;

// 			$data['tnggl'] = $agenda->tanggal;

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");

// 			$data['kelass'] = all("kelas","id_kelas",$agenda->id_kelas,"nama_kelas");

// 			$data['period'] = all("tahun_akademik","id_tahun",$agenda->id_tahun,"periode");

			

// 			$arrw=array('tanggal'=>$agenda->tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$agenda->id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

			

// 			// Menampilkan Kompetensi Inti yang disampaikan

// 			    $data['ki'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_inti_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru = kur_kompetensi_inti_guru.id_kompetensi_inti_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_inti_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru");



// 				// Menampilkan Kompetensi dasar dan Materi yang disampaikan



// 			    $data['kd'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_dasar_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_dasar_guru = kur_kompetensi_dasar_guru.id_kompetensi_dasar_guru join kur_materi_guru on tb_detail_agenda_kelas_".$db.".id_materi_guru = kur_materi_guru.id_materi_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_dasar_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_materi_guru");

// 				// Menampilkan Agenda Kelas

// 				//$data['agenda'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by agenda_kelas");

// 			    $data['agenda'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by agenda_kelas order by time_in_detail desc limit 1");





// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$agenda->id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$data['nrp_masuk'] = $hsl->nrp_masuk;

// 					$data['idkel'] = $hsl->id_kelas;

// 					$data['tgg'] = $hsl->tanggal;

// 					$data['id_mapel'] = $hsl->id_mapel;

// 					$data['pokok_bahasan'] = $hsl->pokok_bahasan;

// 					$data['id_th'] = $hsl->id_tahun;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als; 

// 		}

// 		//$this->load->view('jadwal/download_rekap_daily_class_perhari',$data);

// 		$this->load->view('jadwal/download_rekap_daily_class_perhari',$data);

//  }

 

 

 

//  public function download_rekap_daily_class_agenda()

// 	  {  

	

	

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

//         //$idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 

		

// 	   //$id_kelas = $this->input->post('id_kelas');

// 	   //$idsekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

// 			//Menampilkan Absensi yang dipilih berdasrkan bulan dan tahun tersebut

// 			//mencari Data Hasil Pemeriksaan

// 			//Mencari nama sekolah id sekolah dll

// 			$uri_seg = $this->uri->segment(3);

// 			$ur = explode("-",$uri_seg);

// 		$id_kelas = $ur[0];

// 		$tahun = $ur[1];

// 		$bulan = $ur[2];

		

// 		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 		$db = strtolower($nama_jenjang);

// 		if($db=="")

// 		{

// 				$db="tk";

// 		} else {

// 			$db = strtolower($nama_jenjang);

// 		}

		

	

		

// 		$tggl = $tahun."-".$bulan."";

		

// 		$arrw=array('tanggal like '=> ''.$tggl.'%','tb_agenda_kelas_'.$db.'.id_kelas'=>$id_kelas,'nrp_guru'=> $ar);

// 		//$data['hasil'] = $this->m_models->getTabelwhere("*", "tb_agenda_kelas_".$db."",$arrw,"tanggal","asc");

		

// 		$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

		

// 		//$data['hasil2'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tanggal like '$tggl%' and tb_agenda_kelas_".$db.".id_kelas='$id_kelas' group by tb_agenda_kelas_".$db.".id_siswa order by nama_lengkap asc");

// 		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

//              foreach ($data['hasil'] as $hsl) {

//                 $id_siswa = $hsl->id_siswa;

// 				$tgl = $hsl->tanggal;  

//                 $tg = explode("-",$tgl);  

// 				$tanggal1 = $tg[2]; 

// 				$absensi = $hsl->absensi;

// 				$data['nrp_masuk'] = $hsl->nrp_guru;

//                $arr_abs[$id_siswa][$tanggal1] = $absensi;

//                $arr_tgl[$id_siswa][$tanggal1] = $tgl;

//               }

			  

//               $data['tabs'] =  $arr_abs; 

//               $data['ttgl'] =  $arr_tgl; 

// 			  $data['thdr'] =  $hadir;	  

// 		 }

// 	  }

// 		$this->load->view('jadwal/download_rekap_daily_class_agenda',$data);

//  } 





//   public function download_rekap_daily_class_custom()

// 	  {  

	

// 		$ar = $this->session->userdata['nrp'];

// 		$data['nrp_gmapel']= $ar;

// 		$data['nama_gmapel']= all("pegawai","nrp",$ar,"nama");



		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

	

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 			 $nma = strtolower($pnd->nama_jenjang);

// 			 $siswa = "".$nma;

			 

// 				$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 				foreach($data['idthn'] as $thn)

// 				 {

// 					 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 					 $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

				   

// 					 $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 					 $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

				

// 					   /*$arraywhere1 = array('id_tahun =' => $thn->id_tahun,'nrp =' => $ar);

// 					   $data['kelas'] = $this->m_models->getTabelwhere("*","kelas",$arraywhere1,"nama_kelas","asc"); */

					   

// 					   $jumlah  = $this->m_models->getRows("kelas where id_tahun='$thn->id_tahun' and nrp='$ar'");

// 						$idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

						

// 						 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun,'id_sekolah'=>$idsekolah);

// 						 $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

						

						

					

// 					//	echo $jumlah;

// 							/*if($jumlah > 0)

// 							{			

// 								$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'nrp =' => $ar);

// 								$data['kelas']  = $this->m_models->getTabelwhere("*", "kelas",$arraywhere,"nama_kelas","asc");

// 							} else {

// 								//Mencari  Nama kelas dan Wali Kelas di Kelas tersebut

// 								/*$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'id_sekolah'=>'1', 'id_sekolah'=>'2');

// 								$data['kelas']  = $this->m_models->getTabelwhere("*", "kelas",$arraywhere,"nama_kelas","asc");

								

// 								//$arraywhere=array('id_tahun = ' => $thn->id_tahun, 'id_sekolah'=>'1', 'id_sekolah'=>'2');

// 								$data['kelas']  = $this->m_models->getAll("kelas where id_tahun='$thn->id_tahun' and (id_sekolah='1' or id_sekolah='2')");

// 							}*/

					   

// 						foreach ($data['kelas'] as $kls)

// 						{

// 							$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 							$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 						}



// 						$data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



						

// 			//Mencari nama sekolah id sekolah dll

// 			$tggl = $this->uri->segment(3);

// 			$tggl2 = $this->uri->segment(4);

// 			$id_kelas = $this->uri->segment(5);

// 			$id_mapel = $this->uri->segment(6);

// 			$data['kelass'] = all("kelas","id_kelas",$id_kelas,"nama_kelas");

// 			$id_th_kelas = all("kelas","id_kelas",$id_kelas,"id_tahun");

// 			$data['period'] = all("tahun_akademik","id_tahun",$id_th_kelas,"periode");



// 			/*$bulan = $this->input->post('bulan');

// 			$tahun = $this->input->post('tahun');

// 			$bulan2 = $this->input->post('bulan2');

// 			$tahun2 = $this->input->post('tahun2');*/







			

// 			$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 				$db="smp";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			//$tggl = $tahun."-".$bulan."";

// 			//$tggl2 = $tahun2."-".$bulan2."";

// 			$data['dar'] = $this->uri->segment(3);

// 			$data['samp'] = $this->uri->segment(4);



			





// 			// Menampilkan Mata Pelajaran Yang di Ampu Oleh Guru Tersebut Pada Tahun Ajaran tersebut

// 			$data['map'] = $this->m_models->getAll("jadwal_mapel join mata_pelajaran on jadwal_mapel.id_mapel = mata_pelajaran.id_mapel where id_tahun='$id_th_kelas' and id_kelas='$id_kelas' and jadwal_mapel.id_mapel='$id_mapel' group by jadwal_mapel.id_mapel");

// 			foreach($data['map'] as $mpl){

// 					$data['nama_mapel'] = $mpl->nama_mapel;

// 					$data['id_map'] = $mpl->id_mapel;



			

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

// 				 foreach ($data['hasil2'] as $hsl) { 

// 					$id_siswa = $hsl->id_siswa;

// 					$id_kls = $hsl->id_kelas;

					

// 					$data['hasil'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tb_agenda_kelas_".$db.".id_kelas='$id_kelas' and tb_agenda_kelas_".$db.".id_siswa='$id_siswa' and id_mapel='$mpl->id_mapel' and nrp_guru='$ar' and tb_agenda_kelas_".$db.".tanggal between '$tggl' and '$tggl2' order by nama_lengkap  asc ");

// 					$jhadir=0;  $jizin=0;   $jsakit=0;   $jtk=0;

// 					foreach($data['hasil'] as $hsl2)

// 					{

// 						$id_siswa = $hsl2->id_siswa;		

// 						$id_kelas = $hsl2->id_kelas;		

// 						$absen = $hsl2->absensi;	

// 						$data['nrp_masuk'] = $hsl2->nrp_masuk;

						

// 						if($absen=="H"){ $jhadir = $jhadir + 1; }

// 						if($absen=="I"){ $jizin = $jizin + 1; }

// 						if($absen=="S"){ $jsakit = $jsakit + 1; }

// 						if($absen=="TK"){ $jtk = $jtk + 1; }

// 					}

					

// 					$arr_hadir[$id_siswa][$id_kelas]= $jhadir;				

// 					$arr_izin[$id_siswa][$id_kelas]= $jizin;				

// 					$arr_sakit[$id_siswa][$id_kelas]= $jsakit;				

// 					$arr_tk[$id_siswa][$id_kelas]= $jtk;				

// 				  }

// 				  $data['thadir'] =  $arr_hadir; 

// 				  $data['tizin'] =  $arr_izin; 

// 				  $data['tsakit'] =  $arr_sakit; 

// 				  $data['ttk'] =  $arr_tk; 

// 			}

// 			 }

// 	  }

// 		$this->load->view('jadwal/download_rekap_daily_class_custom',$data);

//  } 

 

 

//  //================== Edit Daily Class Agenda =======================

 

//  //========= Rekap Agnda Class Per hari ===================

//  public function edit_daily_class_agenda()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

//     $jabatan = $this->m_models->getSession ($ar,"id_jabatan");

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

// 		  if($jabatan=="25"){

//        $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.id_mapel='12'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 



//       } else {

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

//       }

			



//       foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

	

		 

// 		//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');

// 		$id_agenda_kelas = $this->input->post('id_agenda_kelas');

		

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

		

		

// 		foreach($data['agenda'] as $agenda)

// 		{

// 			$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="tk";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['murajaah'] = $agenda->surah;

// 			$data['tnggl'] = $agenda->tanggal;

// 			$data['pokok_bahasan'] = $agenda->pokok_bahasan;

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['idmap'] = $agenda->id_mapel;

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");





// 			// Menampilkan Kompetensi Inti yang disampaikan

// 			    $data['ki'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_inti_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru = kur_kompetensi_inti_guru.id_kompetensi_inti_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_inti_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_kompetensi_inti_guru");



// 				// Menampilkan Kompetensi dasar dan Materi yang disampaikan



// 			    $data['kd'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." join kur_kompetensi_dasar_guru on tb_detail_agenda_kelas_".$db.".id_kompetensi_dasar_guru = kur_kompetensi_dasar_guru.id_kompetensi_dasar_guru join kur_materi_guru on tb_detail_agenda_kelas_".$db.".id_materi_guru = kur_materi_guru.id_materi_guru where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and kur_kompetensi_dasar_guru.id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by tb_detail_agenda_kelas_".$db.".id_materi_guru");

// 				// Menampilkan Agenda Kelas

// 				$data['agenda'] = $this->m_models->getAll("tb_detail_agenda_kelas_".$db." where tanggal_detail='$agenda->tanggal' and nrp_guru_detail='$agenda->nrp_masuk' and id_mapel='$agenda->id_mapel' and id_kelas='$agenda->id_kelas' group by agenda_kelas order by time_in_detail desc limit 1");





			

// 			$arrw=array('tanggal'=>$agenda->tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$agenda->id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als; 

// 		}

// 	}

// }

	 

// 		$this->load->view('jadwal/edit_daily_class_agenda',$data);

// 		$this->load->view('template/footer');

//  }	

 

 

//  //  ========= Simpan Edit Daily Agenda Class

 

//  public function simpan_edit_daily(){



// 		 $this->load->view('template/header');

	 

// 	   $ar = $this->session->userdata['nrp'];

// 	   $jb = $this->m_models->getSession($ar, "nama_jabatan");

//        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//        $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

	   

	   

// 	   $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");

// 	   $kategori2 = all("sekolah","id_sekolah",$idsekolah2,"kategori");

	   

// 	   if(($kategori1=="Sekolah") && ($kategori2=="Non Sekolah"))

// 		   {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

// 		   } 

// 	   else if (($kategori1=="Non Sekolah") && ($kategori2=="Sekolah"))

// 		   {

// 			   $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah2'");

			   

// 		   } 

// 	  else if (($kategori1=="Sekolah") && ($kategori1=="Sekolah"))

// 		   {

// 			$jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

			

// 		   } else {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

			   

// 		   }

	   

	

// 	 //  $idjadwal = $this->input->post('idjadwal');

		

// 		         $bgn = explode("-",$idjadwal);

// 				 $id_jadwal = $bgn[0];

// 				 $periode = $bgn[1];

// 				 $id_kls = $bgn[2];

				 

				 

				 

	 

//         foreach($jpend['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

//         $siswa = "".$nma;

		

// 		$data['thn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach ($data['thn'] as $tahun)

// 		{

// 		//$idkelas = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_kelas");

// 		$idkelas = $this->input->post('id_kelas');

// 		$tnggl = $this->input->post('tnggl');

// 		$id_mapel = $this->input->post('idmap');

// 		$idtahun = $this->input->post('idta');

		

// 		/*$id_jadwal= $this->input->post('id_jadwal');

// 		 $id_tahun= $this->input->post('id_tahun');

// 		 $id_mapel= $this->input->post('id_mapel');

// 		 $id_satuan_waktu= $this->input->post('id_satuan_waktu');

// 		 $id_kelas= $this->input->post('id_kelas');

// 		 $tanggal= $this->input->post('tanggal');*/



		

// 		//echo $idkelas."--abc";

		

//         $da['dnis'] = $this->m_models->getAll("rombongan_belajar_".$siswa." join siswa_".$siswa." on rombongan_belajar_".$siswa.".id_siswa = siswa_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$idkelas' and siswa_".$siswa.".status_aktif='Aktif'"); 

		

//         foreach($da['dnis'] as $i)

//             {		

//                  $in = $i->id_siswa;



                

// 				 // $ids = str_replace(".","",$in); 

// 				 $kl = $this->input->post('kelas'.$in);

// 				 $absensi = $this->input->post('absensi'.$in);

// 				 $alasan = $this->input->post('alasan'.$in);

// 				 $pokok_bahasan = $this->input->post('pokok_bahasan');

// 				 $murajaah = "0";

// 				 $guru = $i->nrp;

				 

// 				 $sesi = $this->input->post('sesi');

				 

// 				 if($sesi=="")

// 				 {

// 					$jamke = "0"; 

// 				 } else {

// 					$jamke = $sesi; 

// 				 }

				 



// 				// echo $in."abc";

// 				 if ($in != "")

// 				 { 

					 

// 					$nsiswa=array(

// 					'absensi' => $absensi, 

// 					'alasan' => $alasan );



					

// 			 $aryw = array('id_tahun='=>$idtahun, 'id_kelas='=>$idkelas, 'id_mapel='=>$id_mapel,'tanggal='=>$tnggl,'id_siswa='=>$in);



			 	

			 

// 			  //$data['simpan_kkm'] = $this->m_models->update_data($aryw,"id_jadwal_mapel",$nsiswa, "jadwal_mapel");

// 			  //update_data2($array, $data, $table)

// 			  $data['simpan'] = $this->m_models->update_data2( $aryw, $nsiswa, "tb_agenda_kelas_".$siswa);	

// 				 } else {



// 				 }

// 			}

// 		}

// 	  }

// 	if ($data['simpan'] == TRUE) {



//             $this->session->set_flashdata('sukses', 'Data berhasil disimpan');

//         }else{

//             $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');

//         }

// 		redirect('jadwal/rekap_daily_class_agenda');	  

//   //redirect('jadwal/rekap_daily_class_agenda');

//     }

	







// public function daily_class_agenda_per_bulan()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

//         $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2"); 

		

// 	   //$id_kelas = $this->input->post('id_kelas');

// 	   //$idsekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

// 			//Menampilkan Absensi yang dipilih berdasrkan bulan dan tahun tersebut

// 			//mencari Data Hasil Pemeriksaan

// 			//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$bulan = $this->input->post('bulan');

// 		$tahun = $this->input->post('tahun');

		

// 		$id_sekolah = all("kelas","id_kelas",$id_kelas,"id_sekolah");

// 		$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 		$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 		$db = strtolower($nama_jenjang);

// 		if($db=="")

// 		{

// 				$db="tk";

// 		} else {

// 			$db = strtolower($nama_jenjang);

// 		}

		

	

		

// 		$tggl = $tahun."-".$bulan."";

		

// 		$arrw=array('tanggal like '=> ''.$tggl.'%','tb_agenda_kelas_'.$db.'.id_kelas'=>$id_kelas);

// 		//$data['hasil'] = $this->m_models->getTabelwhere("*", "tb_agenda_kelas_".$db."",$arrw,"tanggal","asc");

		

// 		$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

		

// 		//$data['hasil2'] = $this->m_models->getAll("tb_agenda_kelas_".$db." join siswa_".$db." on tb_agenda_kelas_".$db.".id_siswa = siswa_".$db.".id_siswa where tanggal like '$tggl%' and tb_agenda_kelas_".$db.".id_kelas='$id_kelas' group by tb_agenda_kelas_".$db.".id_siswa order by nama_lengkap asc");

// 		$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

		

//              foreach ($data['hasil'] as $hsl) {

//                 $id_siswa = $hsl->id_siswa;

// 				$tgl = $hsl->tanggal;  

//                 $tg = explode("-",$tgl);  

// 				$tanggal1 = $tg[2]; 

// 				$absensi = $hsl->absensi;

//                $arr_abs[$id_siswa][$tanggal1] = $absensi;

//                $arr_tgl[$id_siswa][$tanggal1] = $tgl;

//               }

			  

//               $data['tabs'] =  $arr_abs; 

//               $data['ttgl'] =  $arr_tgl; 

// 			  $data['thdr'] =  $hadir;	  

// 		 }

// 	  }

// 		$this->load->view('jadwal/daily_class_agenda_per_bulan',$data);

// 		$this->load->view('template/footer');

//  }



	  

	

 

//  public function daily_class_agenda_per_hari()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

	

		 

// 		//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');

// 		$id_agenda_kelas = $this->input->post('id_agenda_kelas');

		

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

		

		

// 		//foreach($data['agenda'] as $agenda)

// 		//{

// 			//$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="tk";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['pokok_bahasan'] = $agenda->pokok_bahasan;

// 			$data['murajaah'] = $agenda->surah;

// 			$tanggal= $this->input->post('tanggal');

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");

			

// 			$arrw=array('tanggal'=>$tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als; 

// 		//}

// 	}

// }

	 

// 		$this->load->view('jadwal/daily_class_agenda_per_hari',$data);

// 		$this->load->view('template/footer');

//  }	

 

 

 

 

 

//  //======= JS Lihat Agenda===========

//    public function pilihagenda()

//   {

//     $id_kelas = $this->input->get('id_kelas'); 

	

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	//$idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

	

	

// 	 $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");

// 	   $kategori2 = all("sekolah","id_sekolah",$idsekolah2,"kategori");

	   

// 	   if(($kategori1=="Sekolah") && ($kategori2=="Non Sekolah"))

// 		   {

// 			  $jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");

// 		   } 

// 	   else if (($kategori1=="Non Sekolah") && ($kategori2=="Sekolah"))

// 		   {

// 			  // $jenjang = all("sekolah","id_sekolah",$idsekolah2,"id_jenjang");

// 		   }  else {

// 			   $jenjang = all("sekolah","id_sekolah",$idsekolah,"id_jenjang");

// 		   }

		   

// 	$ssw = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

// 	$siswa = strtolower($ssw);

	

// 	//Menampilkan

// 	$data['tagenda'] = $this->m_models->getAll("tb_agenda_kelas_".$siswa." where id_kelas='$id_kelas' and nrp_masuk='$ar' group by tanggal  order by tanggal asc");

//     $this->load->view('jadwal/pilihagenda',$data);

//   }

  

//   //======== LIHAT DATA AGENDA CLASS PER HARI 

//   public function informasi_absensi_siswa(){

// 		$this->load->view('template/header');



		

// 		//Mencari Tahun Ajaran Yang Sedang Aktif sekarang

// 		$data['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

		

		

		

		

		

		

// 		$ar = $this->session->userdata['nrp'];

// 		$jb = $this->m_models->getSession($ar, "nama_jabatan");

	

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//         $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

		

// 		 if($idsekolah=="8")   

// 			{

// 			   $arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah');

// 			   $data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");

// 			} else {

// 				  if(($id_jenjang=="2") || ($id_jenjang=="3"))

// 				  { 

// 					$data['sekolah']  = $this->m_models->getAll("sekolah where status_aktif='on' and kategori='Sekolah' and (id_jenjang='2' or id_jenjang='3')");  

// 				 } else {

// 					$arrayw=array('status_aktif ='=>'on','kategori ='=>'Sekolah','id_sekolah ='=>$idsekolah );

// 					$data['sekolah']  = $this->m_models->getTabelwhere("*", "sekolah",$arrayw,"id_sekolah","asc");

// 				 }

			  

// 			}

	

// 		$ids  = $this->input->post('id_sekolah');

// 		$dari  = $this->input->post('dari');

// 		$sampai  = $this->input->post('sampai');

// 		$id_jenjang = all("sekolah","id_sekolah",$ids,"id_jenjang");

// 		$skl = strtolower(all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"));

		

// 		#Menampilkan Jadwal yang ada di Hari tersebut

		

// 		$data['jadwal'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where kelas.id_sekolah='$idsekolah'  and hari='Kamis' and jadwal_mapel.nrp !='' group by jadwal_mapel.nrp  order by kelas.nama_kelas, kelas.nama_kelas asc");

		  

// 		$this->load->view('jadwal/informasi_absensi_siswa',$data); 

// 		$this->load->view('template/footer');

// 	}

  

//   //===== DAILY CLASS AGENDA  PER HARI ========













// 	// DAILY CLASS PENGGANTI //

// 	public function input_daily_class_pengganti()

//   {

// 	  $this->load->view('template/header');

// 	   $ar = $this->session->userdata['nrp'];

// 	   $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	   $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

// 		$data['jam'] = $this->m_models->getDataByID("jam_pelajaran","id_sekolah",$idsekolah);

// 		$data['tampilthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");			

// 		$data['semester'] = $this->m_models->getDataByID("satuan_waktu_pendidikan","status","on");

		

// 		$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

		

// 		$data['periode']=$this->m_models->getAll("satuan_waktu_pendidikan where status='on' and (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')  and id_tahun='$thn->id_tahun'");

// 	}

	  

// 	    $ar = $this->session->userdata['nrp'];

// 		$jb = $this->m_models->getSession($ar, "nama_jabatan");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	  	$data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");



//       foreach($data['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

	

//         $siswa = "".$nma;

// 		foreach($data['th'] as $dth)

//       {

//        $data['kelas'] = $this->m_models->getAll("kelas where id_sekolah='$idsekolah' and id_tahun='".$dth->id_tahun."' and  order by nama_kelas  asc");

//       }



//        $data['guru'] = $this->m_models->getAll("pegawai where id_sekolah='$idsekolah' order by nama");

// 	    }

//     $this->load->view('jadwal/input_daily_class_pengganti',$data);

//     $this->load->view('template/footer');

//   }


//    public function pilihkelas_pengganti()

//   {

//     $period = $this->input->get('periode'); 

	

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

// 	$idsekolah = $this->m_models->getSession($ar, "id_sekolah");

// 	 $prd = explode("-",$period);

// 	$hariini = hari_indo(date("Y-m-d"));

	

// 	//echo $period;

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

//     $data['tkelas'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and hari='$hariini'  group by jadwal_mapel.id_kelas order by kelas.id_tingkatan_kelas asc");

// 	}



//     $this->load->view('jadwal/pilihkelas_pengganti',$data);

//   }





//    public function pilihjadwal_pengganti()

//   {

//     $idkelas = $this->input->get('idkelas'); 

	

// 	$pr = explode("-",$idkelas);

// 	$kelas = $pr[0];

// 	$period = $pr[1];

	

	

// 	//echo $period;

// 	$ar = $this->session->userdata['nrp'];

	

// 	$hariini = hari_indo(date("Y-m-d"));

	

// 	//Menampilkan 

// 	$amp['tahun'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

	

// 	foreach ($amp['tahun'] as $thn)

// 	{

//     $data['tjadwal'] = $this->m_models->getAll("kelas join jadwal_mapel on kelas.id_kelas = jadwal_mapel.id_kelas where kelas.id_tahun='$thn->id_tahun' and id_satuan_waktu='$period' and jadwal_mapel.id_kelas='$kelas' and hari='$hariini' and jadwal_mapel.id_mapel <>'100' group by jadwal_mapel.id_mapel");

	

// 	// menampilkan nama sekolahnya

// 		foreach ($data['tjadwal'] as $jadwal) {

// 			$idsekolah = $jadwal->id_sekolah;

// 			$jenjang = all("sekolah","id_sekolah",$jadwal->id_sekolah,"id_jenjang");

// 			$ssw = all("jenjang_pendidikan","id_jenjang",$jenjang,"nama_jenjang");

// 			$siswa = strtolower($ssw);

			

// 			 //$siswa;

			

// 	$data['tsiswa'] = $this->m_models->getAll("siswa_".$siswa." join rombongan_belajar_".$siswa." on siswa_".$siswa.".id_siswa = rombongan_belajar_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$jadwal->id_kelas' and siswa_".$siswa.".status_aktif='Aktif' order by nama_lengkap asc");

// 		}

// 	}



//     $this->load->view('jadwal/pilihjadwal_pengganti',$data);

//   }





//   function simpan_daily_agenda_pengganti(){

// 	 $this->load->view('template/header');

	 

// 	   $ar = $this->session->userdata['nrp'];

// 	   $jb = $this->m_models->getSession($ar, "nama_jabatan");

//        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//        $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

	   

	   

// 	   $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");

// 	   $kategori2 = all("sekolah","id_sekolah",$idsekolah2,"kategori");

	   

// 	   if(($kategori1=="Sekolah") && ($kategori2=="Non Sekolah"))

// 		   {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

// 		   } 

// 	   else if (($kategori1=="Non Sekolah") && ($kategori2=="Sekolah"))

// 		   {

// 			   $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah2'");

			   

// 		   } 

// 	  else if (($kategori1=="Sekolah") && ($kategori1=="Sekolah"))

// 		   {

// 			$jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

			

// 		   } else {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

			   

// 		   }

	   

	   

	   

//       // $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

	   

// 	   $idjadwal = $this->input->post('idjadwal');

// 		//'".$pr->id_jadwal."-".$period."'

		

// 		//echo $idjadwal."12345";

		

// 		         $bgn = explode("-",$idjadwal);

// 				 $id_jadwal = $bgn[0];

// 				 $periode = $bgn[1];

// 				 $id_kls = $bgn[2];

				 

				 

				 

	 

//         foreach($jpend['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

//         $siswa = "".$nma;

		

// 		$data['thn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach ($data['thn'] as $tahun)

// 		{

// 		$idkelas = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_kelas");

// 		$id_mapel = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_mapel");

// 		$nrp_guru = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"nrp");

		

		

		

//         $da['dnis'] = $this->m_models->getAll("rombongan_belajar_".$siswa." join siswa_".$siswa." on rombongan_belajar_".$siswa.".id_siswa = siswa_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$idkelas' and siswa_".$siswa.".status_aktif='Aktif'"); 

		

//         foreach($da['dnis'] as $i)

//             {		

//                  $in = $i->id_siswa;

// 				 // $ids = str_replace(".","",$in); 

// 				 $kl = $this->input->post('kelas'.$in);

// 				 $absensi = $this->input->post('absensi'.$in);

// 				 $alasan = $this->input->post('alasan'.$in);

// 				 $tanggal = date("Y-m-d"); 

// 				// $pokok_bahasan = $this->input->post('pokok_bahasan');

// 				  $pokok_bahasan = $this->input->post('pokok_bahasan');

// 				 $murajaah = $this->input->post('murajaah');

// 				 $jam = date("H:i:s");

// 				 $guru = $i->nrp;

				 

// 				 $sesi = $this->input->post('sesi');

				 

// 				 if($sesi=="")

// 				 {

// 					$jamke = "0"; 

// 				 } else {

// 					$jamke = $sesi; 

// 				 }

				 

// 				// echo $in;

// 				//Mencari ID Mata Pelajaran

	 

// 				 if ($in != "")

// 				 { 

// 					 $bagi_kelas=array('id_agenda_kelas' => '', 

// 					 'id_siswa' => $in, 

// 					 'absensi' => $absensi, 

// 					 'alasan' => $alasan, 

// 					 'id_tahun' => $tahun->id_tahun, 

// 					 'id_satuan_waktu' => $periode,

// 					 'id_mapel'=>$id_mapel,

// 					 'id_kelas'=>$id_kls,

// 					 'jam_ke' => $sesi,

// 					 'surah' => $murajaah,

// 					 'pokok_bahasan' => $pokok_bahasan,

// 					 'tanggal' => $tanggal,

// 					 'time_in' => $jam,

// 					 'nrp_guru' => $nrp_guru,

// 					 'nrp_masuk' => $ar);

// 						$data['simpan_nilai'] = $this->m_models->save_data($bagi_kelas, "tb_agenda_kelas_".$siswa); 

// 				 } else {



// 				 }

// 			}

// 		}

// 	  }

// 	if ($data['simpan_nilai'] == TRUE) {

//             $this->session->set_flashdata('sukses', 'Data berhasil disimpan');

//         }else{

//             $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');

//         }

// 		redirect('jadwal/rekap_daily_class_pengganti_perhari');	  

//   //redirect('jadwal/rekap_daily_class_agenda')

//     }





//     public function edit_daily_class_pengganti()

// 	  {  

// 		$this->load->view('template/header');

// 		$ar = $this->session->userdata['nrp'];

		

// 		//Mencari tanggal di bulan ini

// 		$tgl = date("Y-m-d");

// 		$bl = explode("-",$tgl);

// 		$bulan = $bl[1];

// 		$data['tampilta'] = $this->m_models->getAll("tahun_akademik");

//         $idsekolah = $this->m_models->getSession($ar, "id_sekolah"); 

		

	   

// 	   $data['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on jenjang_pendidikan.id_jenjang = sekolah.id_jenjang where id_sekolah='$idsekolah'");

	   

//         foreach($data['jpen'] as $pnd){

// 		 $nma = strtolower($pnd->nama_jenjang);

//          $siswa = "".$nma;

		 

// 		$data['idthn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach($data['idthn'] as $thn)

// 		 {

// 			 $ars = array('status'=>'on','id_tahun'=>$thn->id_tahun);

// 		     $data['satuan_waktu']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$ars,"nama_satuan","asc");

		   

// 			  $arr2=array( 'status' => 'on','tanggal_mulai <='=> $tgl,'tanggal_selesai >='=> $tgl );

// 			  $data['satuan_waktu2']  = $this->m_models->getTabelwhere("*", "satuan_waktu_pendidikan",$arr2,"nama_satuan","asc");

		

		

		  

// 		   $data['kelas'] = $this->m_models->getAll("jadwal_mapel join kelas on jadwal_mapel.id_kelas = kelas.id_kelas where jadwal_mapel.id_tahun = '$thn->id_tahun' and kelas.id_sekolah='$idsekolah' and jadwal_mapel.nrp='$ar'  group by jadwal_mapel.id_kelas order by kelas.nama_kelas asc"); 

// 			foreach ($data['kelas'] as $kls)

// 			{

// 				$arraywhere=array('status_aktif' => 'Aktif','rombongan_belajar_'.$siswa.'.id_tahun='=>$thn->id_tahun,'rombongan_belajar_'.$siswa.'.id_kelas='=>$kls->id_kelas,'rombongan_belajar_'.$siswa.'.status='=>'on');

// 				$data['siswa']  = $this->m_models->getJoin1where("*","siswa_".$siswa."","rombongan_belajar_".$siswa."","id_siswa",$arraywhere,"nama_lengkap","asc");

// 			}

	

		 

// 		//Mencari nama sekolah id sekolah dll

// 		$id_kelas = $this->input->post('id_kelas');

// 		$id_tahun = $this->input->post('idta');

// 		$id_agenda_kelas = $this->input->post('id_agenda_kelas');

		

// 		$data['agenda'] = $this->m_models->getDataByID("tb_agenda_kelas_".$nma."","id_agenda_kelas",$id_agenda_kelas);

		

		

// 		foreach($data['agenda'] as $agenda)

// 		{

// 			$id_sekolah = all("kelas","id_kelas",$agenda->id_kelas,"id_sekolah");

// 			$id_jenjang = all("sekolah","id_sekolah",$id_sekolah,"id_jenjang");

// 			$nama_jenjang = all("jenjang_pendidikan","id_jenjang",$id_jenjang,"nama_jenjang"); 

// 			$db = strtolower($nama_jenjang);

// 			if($db=="")

// 			{

// 					$db="tk";

// 			} else {

// 				$db = strtolower($nama_jenjang);

// 			}

			

// 			$data['id_agenda_kelas'] = $agenda->id_agenda_kelas;

// 			$data['murajaah'] = $agenda->surah;

// 			$data['tnggl'] = $agenda->tanggal;

// 			$data['pokok_bahasan'] = $agenda->pokok_bahasan;

// 			$data['mapel'] = all("mata_pelajaran","id_mapel",$agenda->id_mapel,"nama_mapel");

// 			$data['idmap'] = $agenda->id_mapel;

// 			$data['guru_mapel'] = all("pegawai","nrp",$agenda->nrp_masuk,"nama");

			

// 			$arrw=array('tanggal'=>$agenda->tanggal,'tb_agenda_kelas_'.$db.'.id_kelas'=>$agenda->id_kelas);

// 			$data['hasil'] = $this->m_models->getJoin1where("*","tb_agenda_kelas_".$db."","siswa_".$db."","id_siswa",$arrw,"nama_lengkap","asc");

			

// 			$data['hasil2'] = $this->m_models->getAll("rombongan_belajar_".$db." join siswa_".$db." on rombongan_belajar_".$db.".id_siswa = siswa_".$db.".id_siswa where rombongan_belajar_".$db.".id_kelas='$id_kelas' and rombongan_belajar_".$db.".status='on' order by nama_lengkap asc");

			

// 				 foreach ($data['hasil'] as $hsl) {

// 					$id_siswa = $hsl->id_siswa;

// 					$tgl = $hsl->tanggal;

// 					$absensi = $hsl->absensi;

// 					$alasan = $hsl->alasan;

// 					$arr_abs[$id_siswa][$tgl] = $absensi;

// 					$arr_als[$id_siswa][$tgl] = $alasan;

// 				  }

// 					  $data['tabs'] =  $arr_abs; 

// 					  $data['tals'] =  $arr_als; 

// 		}

// 	}

// }

	 

// 		$this->load->view('jadwal/edit_daily_class_pengganti',$data);

// 		$this->load->view('template/footer');

//  }	

 

 

//  //  ========= Simpan Edit Daily Agenda Class

 

//  public function simpan_edit_daily_pengganti(){



// 		 $this->load->view('template/header');

	 

// 	   $ar = $this->session->userdata['nrp'];

// 	   $jb = $this->m_models->getSession($ar, "nama_jabatan");

//        $idsekolah = $this->m_models->getSession($ar, "id_sekolah");

//        $idsekolah2 = $this->m_models->getSession($ar, "id_sekolah2");

	   

	   

// 	   $kategori1 = all("sekolah","id_sekolah",$idsekolah,"kategori");

// 	   $kategori2 = all("sekolah","id_sekolah",$idsekolah2,"kategori");

	   

// 	   if(($kategori1=="Sekolah") && ($kategori2=="Non Sekolah"))

// 		   {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

// 		   } 

// 	   else if (($kategori1=="Non Sekolah") && ($kategori2=="Sekolah"))

// 		   {

// 			   $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah2'");

			   

// 		   } 

// 	  else if (($kategori1=="Sekolah") && ($kategori1=="Sekolah"))

// 		   {

// 			$jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where (id_sekolah='$idsekolah' or id_sekolah='$idsekolah2')");

			

// 		   } else {

// 			  $jpend['jpen'] = $this->m_models->getAll("sekolah join jenjang_pendidikan on sekolah.id_jenjang = jenjang_pendidikan.id_jenjang where id_sekolah='$idsekolah'"); 

			   

// 		   }

	   

	

// 	 //  $idjadwal = $this->input->post('idjadwal');

		

// 		         $bgn = explode("-",$idjadwal);

// 				 $id_jadwal = $bgn[0];

// 				 $periode = $bgn[1];

// 				 $id_kls = $bgn[2];

				 

				 

				 

	 

//         foreach($jpend['jpen'] as $pnd){

//         $nma = strtolower($pnd->nama_jenjang);

//         $siswa = "".$nma;

		

// 		$data['thn'] = $this->m_models->getDataByID("tahun_akademik","status_berjalan","ON");

// 		foreach ($data['thn'] as $tahun)

// 		{

// 		//$idkelas = all("jadwal_mapel","id_jadwal_mapel",$id_jadwal,"id_kelas");

// 		$idkelas = $this->input->post('id_kelas');

// 		$tnggl = $this->input->post('tnggl');

// 		$id_mapel = $this->input->post('idmap');

// 		$idtahun = $this->input->post('idtahun');

		

// 		/*$id_jadwal= $this->input->post('id_jadwal');

// 		 $id_tahun= $this->input->post('id_tahun');

// 		 $id_mapel= $this->input->post('id_mapel');

// 		 $id_satuan_waktu= $this->input->post('id_satuan_waktu');

// 		 $id_kelas= $this->input->post('id_kelas');

// 		 $tanggal= $this->input->post('tanggal');*/



		

		

		

//         $da['dnis'] = $this->m_models->getAll("rombongan_belajar_".$siswa." join siswa_".$siswa." on rombongan_belajar_".$siswa.".id_siswa = siswa_".$siswa.".id_siswa where rombongan_belajar_".$siswa.".id_kelas='$idkelas' and siswa_".$siswa.".status_aktif='Aktif'"); 

		

//         foreach($da['dnis'] as $i)

//             {		

//                  $in = $i->id_siswa;



                

// 				 // $ids = str_replace(".","",$in); 

// 				 $kl = $this->input->post('kelas'.$in);

// 				 $absensi = $this->input->post('absensi'.$in);

// 				 $alasan = $this->input->post('alasan'.$in);

// 				 $pokok_bahasan = $this->input->post('pokok_bahasan');

// 				 $murajaah = "0";

// 				 $guru = $i->nrp;

				 

// 				 $sesi = $this->input->post('sesi');

				 

// 				 if($sesi=="")

// 				 {

// 					$jamke = "0"; 

// 				 } else {

// 					$jamke = $sesi; 

// 				 }

				 

// 				 if ($in != "")

// 				 { 

// 					 /*$bagi_kelas=array('id_agenda_kelas' => '', 

// 					 'id_siswa' => $in, 

// 					 'absensi' => $absensi, 

// 					 'alasan' => $alasan, 

// 					 'id_tahun' => $tahun->id_tahun, 

// 					 'id_satuan_waktu' => $periode,

// 					 'id_mapel'=>$id_mapel,

// 					 'id_kelas'=>$id_kls,

// 					 'jam_ke' => $sesi,

// 					 'surah' => $murajaah,

// 					 'pokok_bahasan' => $pokok_bahasan,

// 					 'tanggal' => $tanggal,

// 					 'time_in' => $jam,

// 					 'nrp_guru' => $nrp_guru,

// 					 'nrp_masuk' => $ar);

// 						$data['simpan_nilai'] = $this->m_models->save_data($bagi_kelas, "tb_agenda_kelas_".$siswa); */

						

// 					$nsiswa=array(

// 					'absensi' => $absensi, 

// 					'alasan' => $alasan );



					

// 			 $aryw = array('id_tahun='=>$idtahun, 'id_kelas='=>$idkelas, 'id_mapel='=>$id_mapel,'tanggal='=>$tnggl,'id_siswa='=>$in);

// 			  //$data['simpan_kkm'] = $this->m_models->update_data($aryw,"id_jadwal_mapel",$nsiswa, "jadwal_mapel");

// 			  //update_data2($array, $data, $table)

// 			  $data['simpan'] = $this->m_models->update_data2( $aryw, $nsiswa, "tb_agenda_kelas_".$siswa);	

// 				 } else {



// 				 }

// 			}

// 		}

// 	  }

// 	if ($data['simpan'] == TRUE) {

//             $this->session->set_flashdata('sukses', 'Data berhasil disimpan');

//         }else{

//             $this->session->set_flashdata('gagal', 'Data Sudah Tersedia. Silahkan Cek Kembali !!!');

//         }

// 		//redirect('jadwal/rekap_daily_class_agenda');	  

//   redirect('jadwal/rekap_daily_class_pengganti');

//     }

	



  

   

}
?>