@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Jadwal Pelajaran Per Guru" />

    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Komponen Flash Notification Sukses --}}
        @if (session('sukses'))
            <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 border border-emerald-300 rounded-xl bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-bold">BERHASIL:</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        {{-- Komponen Flash Notification Gagal (DIREALISASIKAN MENGGUNAKAN IKON TANDA SILANG CRITICAL ERROR) --}}
        @if (session('gagal'))
            <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800 shadow-sm" role="alert">
                {{-- Diperbarui: Mengganti path SVG centang menjadi path silang (X) --}}
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-bold">GAGAL:</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        {{-- Card Konten Utama --}}
        <x-common.component-card>
            <div class="space-y-6">
                
                {{-- Header Judul & Tahun Akademik --}}
                <div class="text-center space-y-1">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Jadwal Pelajaran Per Guru</h3>
                    <p class="text-sm font-semibold text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-400 px-4 py-1.5 rounded-full inline-block">
                        @php
                            $periode_ta = DB::table('tahun_akademik')->where('id_tahun', $th)->value('periode');
                        @endphp
                        Tahun Akademik: {{ $periode_ta ?? '-' }}
                    </p>
                </div>

                {{-- Loop Render Tabel untuk Setiap Semester / Satuan Waktu --}}
                @forelse ($semester as $smt)
                    @php $no = 0; @endphp
                    
                    <div class="space-y-3 pt-4 border-t border-gray-100 dark:border-gray-800 first:border-t-0">
                        <h4 class="text-md font-bold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <span class="w-2 h-4 bg-blue-600 rounded-sm"></span>
                            {{ $smt->nama_satuan }}
                        </h4>

                        {{-- Wrapper Tabel Konten Mengajar --}}
                        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                                    <tr>
                                        <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700 w-12">No.</th>
                                        <th colspan="2" class="px-4 py-2 border-b border-gray-200 dark:border-gray-700">Waktu Mengajar</th>
                                        <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700">Mata Pelajaran</th>
                                        <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700 w-20">KKM</th>
                                        <th rowspan="2" class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Kelas Target</th>
                                    </tr>
                                    <tr class="bg-gray-50 dark:bg-gray-800/50">
                                        <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 font-medium w-32">Hari</th>
                                        <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 font-medium w-40">Durasi Jam</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-center text-gray-700 dark:text-gray-300">
                                    @php
                                        $session_nrp = session('nrp') ?? 'GUR001';
                                        
                                        $jadwal_list = DB::table('jadwal_mapel')
                                            ->where('id_satuan_waktu', $smt->id_satuan_waktu)
                                            ->where('nrp', $session_nrp)
                                            ->where('id_tahun', $th)
                                            ->orderBy('hari', 'desc')
                                            ->get();
                                    @endphp

                                    @forelse ($jadwal_list as $jdwl)
                                        @php $no++; @endphp
                                        <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">{{ $no }}</td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-medium text-gray-900 dark:text-white">{{ $jdwl->hari }}</td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-xs text-gray-500">
                                                @php
                                                    $jam_pelajaran = DB::table('jam_pelajaran')->where('id_jam', $jdwl->id_jam)->first();
                                                    $waktu_mulai = $jam_pelajaran ? substr($jam_pelajaran->jam_mulai, 0, 5) : '00:00';
                                                    $waktu_selesai = $jam_pelajaran ? substr($jam_pelajaran->jam_selesai, 0, 5) : '00:00';
                                                @endphp
                                                {{ $waktu_mulai }} - {{ $waktu_selesai }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-6 font-medium text-gray-900 dark:text-white">
                                                {{ DB::table('mata_pelajaran')->where('id_mapel', $jdwl->id_mapel)->value('nama_mapel') ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-semibold text-blue-600 dark:text-blue-400 bg-blue-50/20">{{ $jdwl->kkm }}</td>
                                            <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">
                                                {{ DB::table('kelas')->where('id_kelas', $jdwl->id_kelas)->value('nama_kelas') ?? '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                                Belum ada plotting jadwal mengajar pada {{ $smt->nama_satuan }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    {{-- Kasus jika data array $semester kosong total dari controller --}}
                    <div class="text-center py-12 text-gray-400 italic">
                        Tidak ditemukan data satuan waktu pendidikan aktif untuk tahun akademik ini.
                    </div>
                @endforelse
            </div>
        </x-common.component-card>
    </div>

    {{-- MODAL DIALOG INPUT KKM --}}
    <div id="tambah-data" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 transform transition-all">
            
            {{-- Modal Header --}}
            <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-gray-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Input Nilai KKM</h3>
                <button type="button" class="text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 p-1.5 rounded-lg" onclick="toggleModal('tambah-data')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Modal Body Form --}}
            <form action="{{ url('penilaian/simpan_nilai_kkm') }}" method="POST" class="space-y-4 p-4 text-sm text-left">
                @csrf
                
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Tahun Akademik</label>
                    <input type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" name="nama" placeholder="Tuliskan Nama">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-500 uppercase">Kelas Target</label>
                    <input type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" name="pekerjaan" placeholder="Tuliskan Pekerjaan">
                </div>

                {{-- Modal Footer Button --}}
                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 px-4 py-2 text-xs font-medium hover:bg-gray-200" onclick="toggleModal('tambah-data')">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 text-white px-4 py-2 text-xs font-medium hover:bg-blue-700" onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script Pemicu Modal --}}
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
    </script>
@endsection