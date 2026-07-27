@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Edit Data Kelas" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Utama Kontrol Manajemen & Form Filter --}}
        <x-common.component-card title="Manajemen Master Kelas">
            <div class="space-y-6">
                
                {{-- Baris Filter Dropdown Atas --}}
                <div class="pt-2">
                    <form action="{{ route('master.kelas.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full">
                        @csrf
                        @method('PUT')
                        
                        {{-- Dropdown Tahun Masuk --}}
                        <div class="w-full sm:w-64">
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_tahun">
                                <option value="">- Tahun Masuk -</option>
                               @foreach($tampilta as $thn)
                                <option value="{{ $thn->id_tahun }}" {{ request('id_tahun') == $thn->id_tahun ? 'selected' : '' }}>
                                    {{ $thn->periode }}
                                </option>
                            @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Sekolah --}}
                        <div class="w-full sm:w-64">
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_sekolah">
                                <option value="">- Sekolah -</option>
                                @foreach($sekolah as $skl)
                                    <option value="{{ $skl->id_sekolah }}" {{ ($id_sekolah ?? '') == $skl->id_sekolah ? 'selected' : '' }}>
                                        {{ $skl->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol Tampilkan Adaptif Tema --}}
                        <div class="w-full sm:w-auto">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2 text-sm font-medium shadow-sm transition-colors w-full sm:w-auto
                                          bg-gray-900 text-white hover:bg-gray-800 
                                          dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                Tampilkan
                            </button>
                        </div>
                    </form>
                </div>

                <hr class="border-gray-200 dark:border-gray-800">

                {{-- Bagian Judul Header Data Hasil Filter --}}
                @if(!empty($namasekolah) || !empty($perio))
                    <div class="text-center space-y-1 py-2">
                        <h2 class="text-base font-bold text-gray-900 dark:text-white uppercase tracking-wide">
                            Data Master Kelas
                        </h2>
                        <p class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase">
                            {{ $namasekolah ?? '' }}
                        </p>
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                            Tahun Akademik: {{ $perio ?? '-' }}
                        </p>
                    </div>
                @endif

                {{-- Wrapper Kontainer Tabel Data Master Kelas --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left" id="datatablefull">
                        <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                            <tr>
                                <th class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 w-12">No</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-28">Tingkatan Kelas</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Nama Kelas</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Wali Kelas</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Musyrifah 1</th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Musyrifah 2</th>
                                <th class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 w-32">Kapasitas Siswa<br><span class="text-xs font-normal text-gray-400">(Per Kelas)</span></th>
                                <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">Kurikulum</th>
                                <th class="px-3 py-3 w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                            @php $no = 0; @endphp
                            
                            @forelse ($tampilkelas as $r)
                                @php 
                                    $no++;
                                    // Bersihkan syntax error value kemarin dengan tanda panah steril
                                    $walas = DB::table('pegawai')->where('nrp', $r->nrp)->value('nama');
                                    $musyrif1 = DB::table('pegawai')->where('nrp', $r->nrp_musyrif)->value('nama');
                                    $musyrif2 = DB::table('pegawai')->where('nrp', $r->nrp_musyrif2)->value('nama');
                                    $kur = DB::table('sekolah_kurikulum')->where('id_kurikulum', $r->id_kurikulum)->value('nama_kurikulum');
                                @endphp

                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-3 py-3 text-center border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">
                                        {{-- Menyimpan input id_kelas tersembunyi dengan aman di dalam kolom nomor --}}
                                        <input type="hidden" name="id_kelas[]" value="{{ $r->id_kelas }}">
                                        {{ $no }}
                                    </td>
                                    <td class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-700 font-medium font-mono">{{ $r->angka }}</td>
                                    
                                    {{-- Kolom Logika Kondisional Cetak Nama Kelas + Keterangan --}}
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-4 font-semibold text-gray-900 dark:text-white">
                                        @if(empty($r->ktr))
                                            {{ $r->nama_kelas }}
                                        @else
                                            {{ $r->nama_kelas }} <span class="text-xs font-normal text-gray-400 dark:text-gray-500">({{ $r->ktr }})</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-4">{{ $walas ?? '-' }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-4 text-gray-500">{{ $musyrif1 ?? '-' }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-4 text-gray-500">{{ $musyrif2 ?? '-' }}</td>
                                    <td class="px-3 py-3 text-center border-r border-gray-200 dark:border-gray-700 font-mono font-medium">{{ $r->kapasitas_kelas }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 pl-4"><span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-800 font-medium">{{ $kur ?? '-' }}</span></td>
                                    
                                    {{-- Tombol Aksi Edit Adaptif Tema --}}
                                    <td class="px-3 py-3 text-center">
                                        <a href="{{ route('master.kelas.edit', ['id_kelas' => $r->id_kelas]) }}" 
                                           class="inline-flex items-center justify-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-semibold shadow-sm transition-colors w-full
                                                  bg-gray-900 text-white hover:bg-gray-800 
                                                  dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                        Tidak ditemukan data master kelas. Silahkan pilih tahun masuk dan sekolah terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-common.component-card>
    </div>
@endsection