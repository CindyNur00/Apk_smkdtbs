<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    // Index: Mengarahkan dashboard sesuai jabatan
    public function index()
    {
        // Pastikan user sudah terautentikasi oleh Laravel
        if (!Auth::check()) {
            return redirect()->route('signin');
        }

        $user = Auth::user();
        $id_jabatan = $user->id_jabatan ?? null;

        $data['id_jabatan'] = $id_jabatan;

        // Logika routing jabatan Anda
        return match ($id_jabatan) {
            '15' => $this->statistik(),
            '17', '18' => $this->keuangan(),
            '21' => view('pengasuhan.dashboard'),
            '12' => $this->data_siswa(),
            '1' => $this->resume_global(),
            '5' => $this->dash_kurikulum(),
            default => view('pages.dashboard.ecommerce', $data),
        };
    }

    // Fungsi untuk memperbarui Profil / Login
   public function profil()
	{
		// Mengambil data user yang sedang login
		$user = Auth::user(); 

		// WAJIB: Kirim data $user ke view 'master.profil'
		return view('master.profil', compact('user'));
	}

    public function kelola_login(Request $request)
	{
		$request->validate([
			'first_name' => 'required',
			'email' => 'required|email',
		]);

		// Update berdasarkan ID user yang sedang login
		DB::table('tb_pengguna')
			->where('id_pengguna', Auth::id())
			->update([
				'first_name' => $request->first_name,
				'last_name'  => $request->last_name,
				'email'      => $request->email
			]);

		return back()->with('sukses', 'Profil berhasil diupdate!');
	}

    public function logout(Request $request)
    {
        // Catat last_aktif sebelum logout
        DB::table('tb_pengguna')->where('nrp', session('nrp'))
            ->update(['last_aktif' => date("Y-m-d H:i:s")]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/signin');
    }

    // Contoh konversi fungsi statistik
    private function statistik($data)
    {
        $hariini = date("Y-m-d");
        $id_tahun = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->value('id_tahun');
        
        // Contoh Query Eloquent/DB
        $data['hadir'] = DB::table('absensi')->where('date', $hariini)->where('absensi', 'H')->count();
        $data['izin'] = DB::table('absensi')->where('date', $hariini)->where('absensi', 'I')->count();
        
        // ... (konversi query lainnya mengikuti pola DB::table) ...

        return view('tu.statistik', $data);
    }

    
	public function level_user(){

		$this->load->view('template/header');

		$data['level_user'] = $this->m_models->getAll('level_user');

		$this->load->view('master/level_user',$data);

		$this->load->view('template/footer');

	}




	function keuangan(){	

		$hariini = date("Y-m-d");	

		$tgl_sebelum=date('Y-m-d', strtotime('-1 days', strtotime($hariini)));

		$data['hariini']=$hariini;

		$data['tgl_sebelum']=$tgl_sebelum;



		$id_tahun=ta_berjalan("periode");

		$where=array("id_akun like "=>"1.1.1.%", "nama_akun not like "=>"%PPDB%");

		$data['akun'] = $this->m_models->getTabelwhere("*", "akun", $where, "id_akun", "asc");



		#STATISTIK SISWA 

		$data['siswa7']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='8') and id_tahun='$id_tahun' ");

		$data['siswa8']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='9') and id_tahun='$id_tahun'");

		$data['siswa9']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='10') and id_tahun='$id_tahun'");



		$total_santri=0;

		$ar_k7=array('id_tingkatan_kelas' => "8", "id_tahun"=>$id_tahun);

		$data['kelas7']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k7, "nama_kelas", "asc");

		foreach ($data['kelas7'] as $k7) {

			$data['dt_kelas7'][$k7->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k7->id_kelas' ");

			$data['nama_kelas'][$k7->id_kelas]=$k7->nama_kelas;

			$total_santri += $data['dt_kelas7'][$k7->id_kelas];

		}

		$data['jumlah_kelas7']=$total_santri;



		$total_santri=0;

		$ar_k8=array('id_tingkatan_kelas' => "9", "id_tahun"=>$id_tahun);

		$data['kelas8']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k8, "nama_kelas", "asc");

		foreach ($data['kelas8'] as $k8) {

			$data['dt_kelas8'][$k8->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k8->id_kelas' ");

			$data['nama_kelas'][$k8->id_kelas]=$k8->nama_kelas;

			$total_santri += $data['dt_kelas8'][$k8->id_kelas];

		}

		$data['jumlah_kelas8']=$total_santri;



		$total_santri=0;

		$ar_k9=array('id_tingkatan_kelas' => "10", "id_tahun"=>$id_tahun);

		$data['kelas9']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k9, "nama_kelas", "asc");

		foreach ($data['kelas9'] as $k9) {

			$data['dt_kelas9'][$k9->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k9->id_kelas' ");

			$data['nama_kelas'][$k9->id_kelas]=$k9->nama_kelas;

			$total_santri += $data['dt_kelas9'][$k9->id_kelas];

		}

		$data['jumlah_kelas9']=$total_santri;









		#pencarian nama siswa

		$nama = $this->input->post('nama');

		if ($nama != ""){

			$this->load->view('template/header');

			$ar_s=array('nama_lengkap like' => "%".$nama."%");

			$data['siswa']=$this->m_models->getTabelwhere("id_siswa, nis, nama_lengkap", "siswa_smp", $ar_s, "nama_lengkap", "asc");

			$id_tahun=ta_berjalan("id_tahun");

			$kelas=kelas("smp", $data['siswa'][0]->id_siswa, $id_tahun);

			

			if ($kelas != ""){

				$this->session->set_flashdata('sukses', "NIS : ".$data['siswa'][0]->nis."<br> Nama Siswa : ".$data['siswa'][0]->nama_lengkap." <br> Kelas : ".$kelas);

			} else {

				$this->session->set_flashdata('gagal', 'Data Tidak Tersedia!!!');

			}

			$this->load->view('laporan_keuangan/keuangan', $data);

			$this->load->view('template/footer');

		} else {

			$this->load->view('laporan_keuangan/keuangan', $data);

		}

	}



	function piket_arafah(){

		$this->load->helper('tgl_indo');

	//	$this->load->view('template/header');



		# ambil data jadwal piket

		$data['piket_senin'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Senin' AND j.is_active='1' ORDER BY p.nama ASC");

		$data['piket_selasa'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Selasa' AND j.is_active='1' ORDER BY p.nama ASC");

		$data['piket_rabu'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Rabu' AND j.is_active='1' ORDER BY p.nama ASC");

		$data['piket_kamis'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Kamis' AND j.is_active='1' ORDER BY p.nama ASC");

		$data['piket_jumat'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Jumat' AND j.is_active='1' ORDER BY p.nama ASC");

		$data['piket_sabtu'] = $this->m_models->get_data("p.nama, j.nik, j.id, j.waktu_piket", "b_jadwal_piket_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.hari='Sabtu' AND j.is_active='1' ORDER BY p.nama ASC");



		# mengatur tampilan colapsed

		$collapsed['Senin'] = 'collapsed-box';

		$fa['Senin'] = 'fa fa-plus';

		$collapsed['Selasa'] = 'collapsed-box';

		$fa['Selasa'] = 'fa fa-plus';

		$collapsed['Rabu'] = 'collapsed-box';

		$fa['Rabu'] = 'fa fa-plus';

		$collapsed['Kamis'] = 'collapsed-box';

		$fa['Kamis'] = 'fa fa-plus';

		$collapsed['Jumat'] = 'collapsed-box';

		$fa['Jumat'] = 'fa fa-plus';

		$collapsed['Sabtu'] = 'collapsed-box';

		$fa['Sabtu'] = 'fa fa-plus';



		# jangan di collased data hari ini

		$hari_ini = hari_indo(date("Y-m-d"));

		$collapsed[$hari_ini] = '';

		$fa[$hari_ini] = 'fa fa-minus';



		$data['collapsed'] = $collapsed;

		$data['fa'] = $fa;



		# mencari tanggal sekarang pekan ke berapa

		$pekan = $this->getTanggalPekanan(date('Y-m'));

		$tanggal_sekarang = date('Ymd');

		foreach ($pekan as $key => $value) {

			$pekan_ke = $key;

			$pekan_start = preg_replace("/[^0-9]/", "", $value['1']);

			$pekan_end =preg_replace("/[^0-9]/", "", $value['2']);



			if ($pekan_start <= $tanggal_sekarang AND $pekan_end >= $tanggal_sekarang) {

				$pekan_sekarang = $pekan_ke;

				break;

			}

		}



        # ambil data jadwal korlap

		$d_korlap = $this->m_models->get_data("p.nama, j.nik, j.hari, j.kegiatan, j.pekan_ke, j.id", "b_jadwal_korlap_arafah j", "JOIN pegawai p ON j.nik=p.nrp WHERE j.is_active='1' AND pekan_ke='$pekan_sekarang' ");

		$korlap = array();

		foreach ($d_korlap as $key) {

			$korlap[$key->hari][$key->kegiatan] = $key->nama;

		}

		$data['korlap'] = $korlap;



		# tampilkan data ke view

		$this->load->view('pengasuhan/piket_arafah', $data); 



	//	$this->load->view('template/footer');

	}



	function data_siswa(){

		$hariini = date("Y-m-d");

		$bulan = date("Y-m"); 

		$id_tahun=ta_berjalan("periode");

		$data['periode']=all("tahun_akademik", "id_tahun", $id_tahun, "periode");

		$data['hariini']=$hariini;

		$data['bulan']=$bulan;



		#STATISTIK SISWA 

		$data['siswa7']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='8') and id_tahun='$id_tahun' ");

		$data['siswa8']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='9') and id_tahun='$id_tahun' ");

		$data['siswa9']=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas in (select id_kelas from kelas where id_tingkatan_kelas='10') and id_tahun='$id_tahun' ");



		$ar_k7=array('id_tingkatan_kelas' => "8", "id_tahun"=>$id_tahun);

		$data['kelas7']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k7, "nama_kelas", "asc");

		foreach ($data['kelas7'] as $k7) {

			$data['dt_kelas7'][$k7->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k7->id_kelas' ");

			$data['nama_kelas'][$k7->id_kelas]=$k7->nama_kelas;

		}



		$ar_k8=array('id_tingkatan_kelas' => "9", "id_tahun"=>$id_tahun);

		$data['kelas8']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k8, "nama_kelas", "asc");

		foreach ($data['kelas8'] as $k8) {

			$data['dt_kelas8'][$k8->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k8->id_kelas' ");

			$data['nama_kelas'][$k8->id_kelas]=$k8->nama_kelas;

		}



		$ar_k9=array('id_tingkatan_kelas' => "10", "id_tahun"=>$id_tahun);

		$data['kelas9']=$this->m_models->getTabelwhere("id_kelas, nama_kelas", "kelas", $ar_k9, "nama_kelas", "asc");

		foreach ($data['kelas9'] as $k9) {

			$data['dt_kelas9'][$k9->id_kelas]=$this->m_models->get_data_rows("id_siswa", "rombongan_belajar_smp", "where id_siswa in (select id_siswa from siswa_smp where status_aktif='Aktif') and id_kelas = '$k9->id_kelas' ");

			$data['nama_kelas'][$k9->id_kelas]=$k9->nama_kelas;

		}

		



		#ABSENSI SISWA

		$hrini = date("Y-m-d");

		$idsekolah='1';

        # mencari siswa yang masuk 

       	$siswa_hadir = $this->m_models->getRows("absensi_siswa join siswa_smp on absensi_siswa.user_id = siswa_smp.id_siswa where absensi='H' and date='$hrini' and siswa_smp.id_sekolah = '$idsekolah' group by absensi_siswa.user_id");

       	# mencari siswa izin

        $siswa_izin = $this->m_models->getRows("absensi_siswa join siswa_smp on absensi_siswa.user_id =  siswa_smp.id_siswa where absensi='I' and date='$hrini' and siswa_smp.id_sekolah = '$idsekolah' group by absensi_siswa.user_id");

        # mencari siswa sakit

        $siswa_sakit = $this->m_models->getRows("absensi_siswa join siswa_smp on absensi_siswa.user_id =  siswa_smp.id_siswa where absensi='S' and date='$hrini' and siswa_smp.id_sekolah = '$idsekolah' group by absensi_siswa.user_id");

        # mencari siswa tanpa keterangan

        $siswa_alpa = $this->m_models->getRows("absensi_siswa join siswa_smp on absensi_siswa.user_id =  siswa_smp.id_siswa where absensi='TK' and date='$hrini' and siswa_smp.id_sekolah = '$idsekolah' group by absensi_siswa.user_id");

        # Total Siswa

		$siswa_aktif = $this->m_models->getRows("siswa_smp where status_aktif='Aktif' and id_sekolah='$idsekolah'");

		$prosen = (($siswa_hadir+$siswa_izin+$siswa_sakit+$siswa_alpa) / $siswa_aktif ) * 100;



		$data['siswa_hadir'] = $siswa_hadir;

		$data['siswa_izin'] = $siswa_izin;

		$data['siswa_sakit'] = $siswa_sakit;

		$data['siswa_alpa'] = $siswa_alpa;

		$data['prosen'] = $prosen;



		$this->load->view('tu/data_siswa', $data);

	}



}

?>