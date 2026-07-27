@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Master Mata Pelajaran" />

    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Komponen Flash Notification Sukses --}}
        @if (session('sukses'))
            <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 border border-emerald-300 rounded-xl bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div>
                    <span class="font-bold">BERHASIL:</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        {{-- Komponen Flash Notification Gagal --}}
        @if (session('gagal'))
            <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <div>
                    <span class="font-bold">GAGAL:</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        {{-- Card Utama Kontrol Manajemen --}}
        <x-common.component-card title="Manajemen Master Mata Pelajaran">
            <div class="space-y-6">
                
                {{-- Baris Aksi Kontrol Atas (Tambah Data & Filter) --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-2">
                    
                    {{-- Baris Aksi Kontrol Atas (Tambah Data & Filter) --}}
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-2">
                        
                       {{-- Tombol Tambah Data - Logikanya disamakan 100% dengan tombol Tampilkan --}}
                        <div class="w-full md:w-auto">
                            <a href="{{ url('master/inputmapel') }}" 
                            class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition-colors w-full md:w-auto
                                    /* Menggunakan warna background & teks yang sama persis dengan tombol Tampilkan */
                                    bg-gray-900 text-white hover:bg-gray-800 
                                    dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                
                                {{-- Ikon plus otomatis mengikuti warna teks (terang putih, gelap hitam) --}}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                
                                <span>Tambah Data Mapel</span>
                            </a>
                        </div>
                        
                        {{-- Form Filter Tampilkan Berdasarkan Sekolah --}}
                        <form action="" method="POST" onsubmit="return validateForm();" class="flex items-center gap-2 w-full md:w-auto">
                            @csrf
                            <div class="min-w-[200px] w-full md:w-auto">
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_sekolah" required>
                                    <option value="" class="text-gray-900">--- Pilih Sekolah ---</option>
                                    @foreach($sekolah as $d)
                                        <option value="{{ $d->id_sekolah }}" class="text-gray-900" {{ ($id_sekolah ?? '') == $d->id_sekolah ? 'selected' : '' }}>
                                            {{ $d->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" name="submit" value="tampilkan" class="rounded-lg bg-gray-900 text-white dark:bg-gray-100 dark:text-gray-900 px-4 py-2 text-sm font-medium hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">
                                Tampilkan
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Wrapper Kontainer Tabel Data Master --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left" id="datatablefull">
                        <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                            <tr>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-12">No</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-6">Kel. Mapel</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-6">Nama Mapel</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-6">Keterangan</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-24">Status</th>
                                <th class="px-4 py-3 w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                            @php $no = 0; @endphp
                            
                            @forelse ($q as $r)
                                @php 
                                    $no++; 
                                    // Menggantikan fungsi helper all() bawaan CI3 dengan Query Builder native Laravel
                                    $nama_kel = DB::table('kelompok_mata_pelajaran')
                                        ->where('id_kelompok', $r->id_kelompok)
                                        ->value('nama_kelompok');
                                @endphp
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">{{ $no }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-6 font-medium">{{ $nama_kel ?? '-' }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-6 font-semibold text-gray-900 dark:text-white">{{ $r->nama_mapel }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-6 text-gray-500">{{ $r->keterangan ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-700">
                                        @if (strtolower($r->status) == 'on' || strtolower($r->status) == 'aktif')
                                            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-900/30 dark:text-emerald-400">
                                                {{ strtoupper($r->status) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-900/30 dark:text-rose-400">
                                                {{ strtoupper($r->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center flex items-center justify-center gap-1.5">
                                        {{-- Slot Tombol Aksi (Edit/Hapus) Berbasis Rute Laravel --}}
                                        <a href="{{ url('master/editmapel/'.$r->id_mapel) }}" class="rounded p-1 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/50" title="Ubah Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                        Tidak ditemukan data mata pelajaran. Silahkan pilih sekolah terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-common.component-card>
    </div>

    {{-- Script Validasi Form Client-Side --}}
    <script>
        function validateForm() {
            // Taruh logika validasi JavaScript kustom Anda di sini jika diperlukan
            return true;
        }
    </script>
@endsection