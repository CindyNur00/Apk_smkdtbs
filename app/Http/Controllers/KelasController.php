<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    // ... [Fungsi input_tkelas, simpan_tkelas, tingkatan_kelas, dll tetap sama] ...

    /**
     * MODUL 4 & 5: PEMBAGIAN KELAS (ROMBEL)
     */
    public function rombongan_belajar(Request $request)
    {
        $idsekolah = session('id_sekolah') ?? 1;
        $idta = $request->input('idta');
        $idkelas = $request->input('idkelas');

        $tampilta = DB::table('tahun_akademik')->get();
        $tampilrombel = collect();

        if ($request->isMethod('post') && $idta) {
            $jpen = DB::table('sekolah')
                ->join('jenjang_pendidikan', 'jenjang_pendidikan.id_jenjang', '=', 'sekolah.id_jenjang')
                ->where('id_sekolah', $idsekolah)
                ->get();

            foreach ($jpen as $pnd) {
                $suffix = strtolower($pnd->nama_jenjang);
                
                $query = DB::table("rombongan_belajar_{$suffix}")
                    ->join('tahun_akademik', "tahun_akademik.id_tahun", '=', "rombongan_belajar_{$suffix}.id_tahun")
                    ->join('kelas', "kelas.id_kelas", '=', "rombongan_belajar_{$suffix}.id_kelas")
                    ->join("siswa_{$suffix}", "siswa_{$suffix}.id_siswa", '=', "rombongan_belajar_{$suffix}.id_siswa")
                    ->select("rombongan_belajar_{$suffix}.*", "tahun_akademik.periode", "kelas.nama_kelas", "siswa_{$suffix}.nama_lengkap", "siswa_{$suffix}.nis", "siswa_{$suffix}.jk", "siswa_{$suffix}.tanggal_lahir", "tahun_akademik.tahun1", "tahun_akademik.tahun2")
                    ->where('kelas.id_tahun', $idta)
                    ->where("siswa_{$suffix}.status_aktif", "Aktif");

                if ($idkelas && $idkelas !== 'Semua') {
                    $query->where("rombongan_belajar_{$suffix}.id_kelas", $idkelas);
                }

                $tampilrombel = $query->orderBy('nama_lengkap', 'asc')->get();
            }
        }

        return view('pages.santri.rombongan_belajar.data', compact('tampilta', 'tampilrombel', 'idta', 'idkelas'));
    }

    public function pilihankelas(Request $request)
    {
        $idta = $request->input('idta');
        $idsekolah = session('id_sekolah') ?? 1;

        $tkelas = DB::table('kelas')
            ->where('id_sekolah', $idsekolah)
            ->where('id_tahun', $idta)
            ->orderBy('id_tingkatan_kelas', 'asc')
            ->get();

        return view('pages.master.kelas.partials.pilihkelas_options', compact('tkelas'));
    }
    
    public function index(Request $request)
    {
        // 1. Ambil ID Sekolah dari user yang login (Lebih aman)
        $tampilkelas = collect(); 
        $namasekolah = '';
        $perio = '';
        $idsekolah_user = Auth::user()->id_sekolah; 
        $id_jenjang = DB::table('sekolah')->where('id_sekolah', $idsekolah_user)->value('id_jenjang');

        $data['ta'] = DB::table('tahun_akademik')->get();
        $data['taktif'] = DB::table('tahun_akademik')->where('status_berjalan', 'ON')->get();

        // 2. Logika Filter Sekolah
        if ($idsekolah_user == "8") {
            $data['sekolah'] = DB::table('sekolah')->where('status_aktif', 'on')->where('kategori', 'Sekolah')->get();
        } else {
            if ($id_jenjang == "2" || $id_jenjang == "3") {
                $data['sekolah'] = DB::table('sekolah')->where('status_aktif', 'on')->whereIn('id_jenjang', ['2', '3'])->get();
            } else {
                $data['sekolah'] = DB::table('sekolah')->where('id_sekolah', $idsekolah_user)->get();
            }
        }

        // 3. Tampil Kelas dengan Filter
        $id_sekolah_filter = $request->input('id_sekolah');
        $id_tahun_filter = $request->input('id_tahun');
        
        $data['tampilkelas'] = DB::table('kelas')
            ->join('tahun_akademik', 'kelas.id_tahun', '=', 'tahun_akademik.id_tahun')
            ->join('tingkatan_kelas', 'kelas.id_tingkatan_kelas', '=', 'tingkatan_kelas.id_tingkatan_kelas')
            ->join('prodi', 'kelas.id_prodi', '=', 'prodi.id_prodi')
            ->select('tingkatan_kelas.keterangan as angka', 'kelas.*', 'tahun_akademik.*', 'prodi.*')
            ->where('kelas.id_sekolah', $id_sekolah_filter)
            ->where('kelas.id_tahun', $id_tahun_filter)
            ->orderBy('tingkatan_kelas.keterangan', 'asc')
            ->get();

        return view('pages.master.kelas.nama', compact('tampilta', 'sekolah', 'tampilkelas', 'namasekolah', 'perio'));
    }

    public function create() // Biasanya 'input_kelas' di Laravel disebut 'create'
    {
        // Mengambil data user yang sedang login menggunakan Auth
        $user = Auth::user(); 
        $idsekolah = $user->id_sekolah;
        
        // Mengambil id_jenjang sekolah
        $jenjang = DB::table('sekolah')
            ->where('id_sekolah', $idsekolah)
            ->value('id_jenjang');

        // Menyiapkan data untuk view
        $data['tampiljjg'] = DB::table('jenjang_pendidikan')->get();
        
        $data['tampilta'] = DB::table('tahun_akademik')
            ->where('status_berjalan', 'ON')
            ->get();
            
        $data['semester'] = DB::table('satuan_waktu_pendidikan')->get();
        
        $data['tampilpegawai'] = DB::table('pegawai')
            ->where('status_aktf', 'Aktif')
            ->orderBy('nama', 'asc')
            ->get();

        $data['tampiltkelas'] = DB::table('tingkatan_kelas')
            ->where('status_aktif', 'Aktif')
            ->where('id_jenjang', $jenjang)
            ->orderBy('id_tp', 'asc')
            ->get();

        $data['tampilprodi'] = DB::table('prodi')
            ->where('status_aktif', 'Aktif')
            ->where('id_jenjang', $jenjang)
            ->get();

        $data['kurikulum'] = DB::table('sekolah_kurikulum')
            ->orderBy('nama_kurikulum', 'asc')
            ->get();

        // Mengirim data ke view Blade
        return view('master.kelas.input', $data);
    }

    // public function edit(Request $request, $id_kelas)
    // {
    //     // Ambil data kelas yang akan diedit
    //     $kelas = DB::table('kelas')->where('id_kelas', $id_kelas)->first();
        
    //     // Ambil data untuk dropdown/filter jika diperlukan
    //     $tampilta = DB::table('tahun_akademik')->get();
    //     $sekolah = DB::table('sekolah')->get();
        
    //     // Objek data untuk menghindari error "Undefined variable" di Blade
    //     $data = (object) [
    //         'id_tahun' => $request->id_tahun,
    //         'id_kelas' => $id_kelas
    //     ];

    //     return view('pages.master.kelas.edit', compact('tampilta', 'sekolah', 'kelas', 'data'));
    // }

    // Pengganti tambahkelas()
    public function store(Request $request)
    {
        $idsekolah = Session::get('id_sekolah');
        
        $hitung = DB::table('kelas')
            ->where('id_tingkatan_kelas', $request->tingkatkelas)
            ->where('id_tahun', $request->tahun_pelajaran)
            ->where('id_sekolah', $idsekolah)
            ->count();

        if ($hitung == 0) {
            DB::table('kelas')->insert([
                'id_tingkatan_kelas' => $request->tingkatkelas,
                'id_tahun'           => $request->tahun_pelajaran,
                'id_prodi'           => $request->prodi,
                'id_sekolah'         => $idsekolah,
                'nama_kelas'         => $request->nama_kelas,
                'kapasitas_kelas'    => $request->kapasitas,
                'nrp'                => $request->walikelas,
                'nrp_musyrif'        => $request->musyrif,
                'nrp_musyrif2'       => $request->musyrif2,
            ]);
        }
        return redirect()->route('master.kelas.index');
    }

    // Pengganti editkelas() & form_edit_kelas()
    public function edit(Request $request, $id_kelas)
    {
        // 1. Inisialisasi default agar compact() tidak pernah menemui variabel yang tidak ada
        $kelas = DB::table('kelas')->where('id_kelas', $id_kelas)->first();
        $tampilta = DB::table('tahun_akademik')->get();
        $sekolah = DB::table('sekolah')->get();
        
        // Inisialisasi variabel untuk filter agar tidak error
        $tampilkelas = collect();
        $namasekolah = null;
        $perio = null;
        
        // 2. Logika Filter (Hanya jika ada request)
        if ($request->has('id_tahun') && $request->has('id_sekolah')) {
            $idt = $request->id_tahun;
            $ids = $request->id_sekolah;
            
            $tampilkelas = DB::table('kelas')
                ->where('id_sekolah', $ids)
                ->where('id_tahun', $idt)
                ->get();
            $namasekolah = DB::table('sekolah')->where('id_sekolah', $ids)->value('nama');
            $perio = DB::table('tahun_akademik')->where('id_tahun', $idt)->value('periode');
        }

        // 3. Compact sekarang aman karena semua variabel di atas sudah dipastikan ada
        return view('pages.master.kelas.edit', compact(
            'tampilta', 
            'sekolah', 
            'tampilkelas', 
            'namasekolah', 
            'perio', 
            'kelas'
        ));
    }

   

    
}

?>