@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Tahun Akademik" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Komponen Flash Notification Sukses --}}
        @if (session('sukses'))
            <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 border border-emerald-300 rounded-xl bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div>
                    <span class="font-bold">Alhamdulillah BERHASIL:</span> {{ session('sukses') }}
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

        {{-- Card Utama Kontainer Tabel --}}
        <x-common.component-card title="Manajemen Status Tahun Akademik">
            {{-- Form POST untuk menangani update data toggle ON/OFF --}}
            <form action="{{ route('master.ta.update-status') }}" method="POST">
                @csrf
                
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left" id="datatablefull">
                        
                        {{-- Struktur Header Tabel Berlapis (Rowspan/Colspan) --}}
                        <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center divide-y divide-gray-200 dark:divide-gray-700">
                            <tr>
                                <th rowspan="2" class="px-3 py-4 border-r border-gray-200 dark:border-gray-700 w-12 text-center bg-gray-100 dark:bg-gray-800">No.</th>
                                <th rowspan="2" class="px-4 py-4 border-r border-gray-200 dark:border-gray-700 text-center bg-gray-100 dark:bg-gray-800">Periode</th>
                                <th rowspan="2" class="px-4 py-4 border-r border-gray-200 dark:border-gray-700 text-center bg-gray-100 dark:bg-gray-800">Tanggal Mulai</th>
                                <th rowspan="2" class="px-4 py-4 border-r border-gray-200 dark:border-gray-700 text-center bg-gray-100 dark:bg-gray-800">Tanggal Selesai</th>
                                <th colspan="2" class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 text-center bg-gray-50 dark:bg-gray-800/60 font-bold">Tahun Berjalan</th>
                                <th colspan="2" class="px-4 py-2 text-center bg-gray-50 dark:bg-gray-800/60 font-bold">Tahun Pendaftaran</th>
                            </tr>
                            <tr>
                                <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 text-center w-24 bg-gray-100 dark:bg-gray-800">Aksi</th>
                                <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 text-center w-24 bg-gray-100 dark:bg-gray-800">Status</th>
                                <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 text-center w-24 bg-gray-100 dark:bg-gray-800">Aksi</th>
                                <th class="px-4 py-2 text-center w-24 bg-gray-100 dark:bg-gray-800">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                            @php $no_urut = 0; @endphp
                            
                            @forelse($tahun as $row)
                                @php $no_urut++; @endphp
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors text-center">
                                    {{-- No & Periode --}}
                                    <td class="px-3 py-3 border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30 text-center">{{ $no_urut }}</td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-semibold text-gray-900 dark:text-white">{{ $row->periode }}</td>
                                    
                                    {{-- Tanggal Mulai & Selesai --}}
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-xs text-gray-600 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($row->tanggal_mulai)->locale('id')->isoFormat('D MMMM YYYY') }}
                                    </td>
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-xs text-gray-600 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($row->tanggal_selesai)->locale('id')->isoFormat('D MMMM YYYY') }}
                                    </td>
                                    
                                    {{-- Kolom Aksi Tahun Berjalan --}}
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-center">
                                        @if($row->status_berjalan == 'ON')
                                            <button type="submit" name="simpan_berjalan" value="off-{{ $row->id_tahun }}" 
                                                    class="inline-flex justify-center items-center rounded-lg px-4 py-1.5 text-xs font-bold shadow-sm transition-all text-center min-w-[64px]
                                                           !bg-red-600 !text-white hover:!bg-red-700 active:!bg-red-800 dark:!bg-red-500 dark:hover:!bg-red-600">
                                                OFF
                                            </button>
                                        @else
                                            <button type="submit" name="simpan_berjalan" value="on-{{ $row->id_tahun }}" 
                                                    class="inline-flex justify-center items-center rounded-lg px-4 py-1.5 text-xs font-bold shadow-sm transition-all text-center min-w-[64px]
                                                           !bg-emerald-600 !text-white hover:!bg-emerald-700 active:!bg-emerald-800 dark:!bg-emerald-500 dark:hover:!bg-emerald-600">
                                                ON
                                            </button>
                                        @endif
                                    </td>

                                    {{-- Status Badge Tahun Berjalan --}}
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-center">
                                        <span class="inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $row->status_berjalan == 'ON' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/20 dark:text-emerald-400' : 'bg-gray-50 text-gray-600 ring-gray-500/10 dark:bg-gray-800/30 dark:text-gray-400' }}">
                                            {{ $row->status_berjalan }}
                                        </span>
                                    </td>

                                    {{-- Kolom Aksi Tahun Pendaftaran --}}
                                    <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 text-center">
                                        @if($row->status_pendaftaran == 'ON')
                                            <button type="submit" name="simpan_daftar" value="off-{{ $row->id_tahun }}" 
                                                    class="inline-flex justify-center items-center rounded-lg px-4 py-1.5 text-xs font-bold shadow-sm transition-all text-center min-w-[64px]
                                                           !bg-red-600 !text-white hover:!bg-red-700 active:!bg-red-800 dark:!bg-red-500 dark:hover:!bg-red-600">
                                                OFF
                                            </button>
                                        @else
                                            <button type="submit" name="simpan_daftar" value="on-{{ $row->id_tahun }}" 
                                                    class="inline-flex justify-center items-center rounded-lg px-4 py-1.5 text-xs font-bold shadow-sm transition-all text-center min-w-[64px]
                                                           !bg-emerald-600 !text-white hover:!bg-emerald-700 active:!bg-emerald-800 dark:!bg-emerald-500 dark:hover:!bg-emerald-600">
                                                ON
                                            </button>
                                        @endif
                                    </td>

                                    {{-- Status Badge Tahun Pendaftaran --}}
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-bold ring-1 ring-inset {{ $row->status_pendaftaran == 'ON' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/20 dark:text-emerald-400' : 'bg-gray-50 text-gray-600 ring-gray-500/10 dark:bg-gray-800/30 dark:text-gray-400' }}">
                                            {{ $row->status_pendaftaran }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-400 italic bg-gray-50/50 dark:bg-gray-800/10">
                                        Belum ada data tahun akademik yang tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection