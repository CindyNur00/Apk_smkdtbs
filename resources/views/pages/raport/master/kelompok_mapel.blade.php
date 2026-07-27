@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Pengaturan Kelompok Mata Pelajaran" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Blok Notifikasi Status Transaksi --}}
        @if(session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">Berhasil!</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        @if(session('gagal'))
            <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">Gagal!</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            {{-- FORM INPUT KELOMPOK MAPEL BARU --}}
            <div class="lg:col-span-1">
                <x-common.component-card title="Tambah Kelompok Mapel">
                    <form action="{{ route('raport.master.kelompok_mapel') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        {{-- Input Nama Kelompok --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Nama Kelompok</label>
                            <input type="text" name="kelompok" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: Kelompok A (Umum)">
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center gap-2 pt-2">
                            <button type="submit" class="flex-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 py-2 text-sm font-semibold text-white transition-colors shadow-sm text-center">
                                Simpan Data
                            </button>
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- TABEL MONITORING DATA KELOMPOK --}}
            <div class="lg:col-span-2">
                <x-common.component-card title="Daftar Kelompok Mata Pelajaran">
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm mt-2">
                        <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatable">
                            <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                                <tr>
                                    <th class="px-4 py-3 w-14">No</th>
                                    <th class="px-6 py-3 text-left">Nama Kelompok Mata Pelajaran</th>
                                    <th class="px-6 py-3 w-32 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                                @forelse ($kelompok as $index => $k)
                                    <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $index + 1 }}</td>
                                        <td class="px-6 py-3 text-gray-900 dark:text-white font-semibold text-left">
                                            {{ $k->nm_kelompok }}
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            @if(strtoupper($k->status) == 'ON' || strtoupper($k->status) == 'AKTIF')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> {{ $k->status }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span> {{ $k->status ?? 'OFF' }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-8 text-center text-gray-400 italic">
                                            Belum ada data kelompok mata pelajaran yang dikonfigurasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-common.component-card>
            </div>

        </div>
    </div>
@endsection