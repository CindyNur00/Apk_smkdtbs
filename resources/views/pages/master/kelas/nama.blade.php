@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Master Kelas" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Utama Kontrol Manajemen & Form Filter Dropdown --}}
        <x-common.component-card title="Filter Data Kelas">
            <div class="space-y-6">
                
                {{-- Baris Filter Form Input --}}
                <div class="pt-2">
                    <form action="" method="POST" class="flex flex-col sm:flex-row items-center gap-3 w-full">
                        @csrf
                        
                        {{-- Dropdown Tahun Masuk Akademik --}}
                        <div class="w-full sm:w-64">
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_tahun" required>
                                <option value="">- Tahun Masuk -</option>
                                @foreach($ta as $thn)
                                    @php
                                        $isSelected = false;
                                        foreach($taktif as $tk) {
                                            if($thn->id_tahun == $tk->id_tahun) {
                                                $isSelected = true;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <option value="{{ $thn->id_tahun }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $thn->periode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Pilihan Lembaga Sekolah --}}
                        <div class="w-full sm:w-64">
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_sekolah" required>
                                <option value="">- Sekolah -</option>
                                @foreach($sekolah as $skl)
                                    <option value="{{ $skl->id_sekolah }}" {{ ($id_sekolah_filter ?? '') == $skl->id_sekolah ? 'selected' : '' }}>
                                        {{ $skl->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol Submit Tampilkan --}}
                        <div class="w-full sm:w-auto">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2 text-sm font-medium shadow-sm transition-colors w-full sm:w-auto
                                          bg-gray-900 text-white hover:bg-gray-800 
                                          dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                Tampilkan
                            </button>
                        </div>
                    </form>
                </div>
                
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium italic mt-1">
                    *) Klik Tampilkan Untuk Menampilkan Data
                </p>

                <hr class="border-gray-200 dark:border-gray-800">

                {{-- Bagian Judul Header & Fitur Ekspor Unduh Excel (Hanya muncul jika filter aktif) --}}
                @if(!empty($namasekolah) || !empty($perio))
                    <div class="flex flex-col items-center justify-center text-center space-y-2 py-2">
                        <div class="space-y-0.5">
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

                        {{-- Tombol Unduh Format Excel Bawaan Proyek --}}
                        <div class="pt-2">
                            <a href="{{ url('kelas/download_data_kelas/' . ($id_sekolah_filter ?? 0) . '/' . ($id_tahun_filter ?? 0)) }}" 
                               class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/50 transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Download Format Excel
                            </a>
                        </div>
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
                                <th class="px-4 py-3">Kurikulum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                            @php $no = 0; @endphp
                            
                            @forelse ($tampilkelas as $r)
                                @php 
                                    $no++; 
                                    // Pemanggilan data relasi murni menggunakan DB Builder Laravel (Steril Tanpa Typo)
                                    $walas = DB::table('pegawai')->where('nrp', $r->nrp)->value('nama');
                                    $musyrif1 = DB::table('pegawai')->where('nrp', $r->nrp_musyrif)->value('nama');
                                    $musyrif2 = DB::table('pegawai')->where('nrp', $r->nrp_musyrif2)->value('nama');
                                    $kur = DB::table('sekolah_kurikulum')->where('id_kurikulum', $r->id_kurikulum)->value('nama_kurikulum');
                                @endphp
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors text-center">
                                    <td class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">{{ $no }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-medium font-mono text-xs">{{ $r->angka }}</td>
                                    
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $r->nama_kelas }}
                                    </td>
                                    
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4">{{ $walas ?? '-' }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4 text-gray-500 dark:text-gray-400 text-xs">{{ $musyrif1 ?? '-' }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-left pl-4 text-gray-500 dark:text-gray-400 text-xs">{{ $musyrif2 ?? '-' }}</td>
                                    <td class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 font-mono font-medium text-xs">{{ $r->kapasitas_kelas }}</td>
                                    <td class="px-4 py-3 text-left pl-4">
                                        <span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-800 font-medium text-gray-600 dark:text-gray-300">
                                            {{ $kur ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                        Tidak ditemukan data master kelas. Silahkan tentukan filter tahun masuk dan sekolah terlebih dahulu.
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