@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Nilai KKM" />

    {{-- Blok Notifikasi Flash Session Bawaan Laravel --}}
    <div class="mb-6 space-y-4">
        @if(session('sukses'))
            <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 border border-emerald-300 rounded-xl bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div>
                    <span class="font-bold">BERHASIL:</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        @if(session('gagal'))
            <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <div>
                    <span class="font-bold">GAGAL:</span> {{ session('gagal') }}
                </div>
            </div>
        @endif
    </div>

    @php
        // Mengambil data Periode Akademik secara aman via Query Builder
        $periode = DB::table('tahun_akademik')->where('id_tahun', $th)->value('periode');
        $ar = session('nrp');
    @endphp

    {{-- Container Utama Aplikasi --}}
    <div class="max-w-7xl mx-auto space-y-6">
        
        <x-common.component-card title="Tahun Akademik: {{ $periode ?? '-' }}">
            <div class="space-y-10 pt-2">
                
                {{-- Loop Berdasarkan Data Semester / Satuan Waktu --}}
                @foreach ($semester as $smt)
                    <div class="space-y-4">
                        <h4 class="text-base font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wide border-b border-gray-100 dark:border-gray-800 pb-2">
                            {{ $smt->nama_satuan }}
                        </h4>

                        {{-- Desain Tabel Data Jadwal Mengajar & KKM --}}
                        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                                    <tr>
                                        <th class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 w-12">No.</th>
                                        <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Mata Pelajaran</th>
                                        <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-24">KKM</th>
                                        <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-32">Kelas</th>
                                        <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-44">Jam Mengajar <span class="text-xs font-normal text-gray-400">(Jam)</span></th>
                                        <th class="px-4 py-3 w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                                    @php
                                        $no = 0;
                                        
                                        // 🟢 SOLUSI 1055: Menggunakan distinct() agar terbebas dari jebakan ONLY_FULL_GROUP_BY MySQL Strict
                                        $jadwalData = DB::table('jadwal_mapel')
                                            ->join('kelas', 'jadwal_mapel.id_kelas', '=', 'kelas.id_kelas')
                                            ->select('jadwal_mapel.*', 'kelas.id_tingkatan_kelas', 'kelas.nama_kelas')
                                            ->where('jadwal_mapel.id_satuan_waktu', $smt->id_satuan_waktu)
                                            ->where('jadwal_mapel.nrp', $ar)
                                            ->where('jadwal_mapel.id_tahun', $th)
                                            ->distinct()
                                            ->orderBy('kelas.id_tingkatan_kelas', 'asc')
                                            ->orderBy('kelas.nama_kelas', 'asc')
                                            ->get();

                                        $lastJdwl = null;
                                    @endphp

                                    @forelse ($jadwalData as $jdwl)
                                        @php 
                                            $no++; 
                                            $lastJdwl = $jdwl;
                                            
                                            // Mengambil relasi nama mapel & kelas murni Laravel Builder
                                            $nama_mapel = DB::table('mata_pelajaran')->where('id_mapel', $jdwl->id_mapel)->value('nama_mapel');
                                            $nama_kel = DB::table('kelas')->where('id_kelas', $jdwl->id_kelas)->value('nama_kelas');
                                        @endphp
                                        <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors text-center">
                                            <td class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">{{ $no }}</td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4 font-semibold text-gray-900 dark:text-white">
                                                {{ $nama_mapel ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono font-bold text-blue-600 dark:text-blue-400">
                                                {{ $jdwl->kkm }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-medium">
                                                {{ $nama_kel ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono">
                                                {{ $tjml_mapel[$smt->id_satuan_waktu][$jdwl->id_jadwal_mapel] ?? 0 }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <a href="{{ url('penilaian/form_input_kkm/'.$jdwl->id_jadwal_mapel) }}" 
                                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-blue-50 text-xs font-semibold text-blue-600 hover:bg-blue-100 dark:bg-blue-950/30 dark:text-blue-400 transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                                Jadwal mengajar belum tersedia pada semester ini.
                                            </td>
                                        </tr>
                                    @endforelse

                                    {{-- Baris Footer Akumulasi Total Jam --}}
                                    @if($lastJdwl)
                                        <tr class="bg-gray-50 dark:bg-gray-800/50 font-bold text-center">
                                            <td colspan="4" class="px-4 py-3 text-left pl-4 border-r border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white">
                                                Total Jam Mengajar
                                            </td>
                                            <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-base text-gray-900 dark:text-white">
                                                {{ $tjml[$smt->id_satuan_waktu][$lastJdwl->id_jadwal_mapel] ?? 0 }}
                                            </td>
                                            <td></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

            </div>
        </x-common.component-card>
    </div>

    {{-- 🟢 MODAL UPDATE DIUBAH KE STRUKTUR TAILWIND & FLOWBITE (Aman Dari Struktur Rusak Bootstrap) --}}
    <div id="tambah-data" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-xl shadow dark:bg-gray-700 border dark:border-gray-600">
                <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                        Input Nilai KKM Baru
                    </h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="tambah-data">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <form action="{{ url('penilaian/simpan_nilai_kkm') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <input type="text" name="nama" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Tuliskan Nama">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <input type="text" name="pekerjaan" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white" placeholder="Tuliskan Pekerjaan">
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2 border-t dark:border-gray-600">
                        <button type="reset" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-lg dark:bg-gray-600 dark:text-gray-300">Reset</button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700" onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan KKM</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection