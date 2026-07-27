@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Tahun Akademik" />

    <div class="max-w-3xl mx-auto space-y-6">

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

        {{-- Card Formulir Utama --}}
        <x-common.component-card title="Tambah Tahun Akademik Baru">
            {{-- Sesuaikan route name sesuai dengan yang terdaftar di web.php Anda --}}
            <form action="{{ route('master.ta.store') }}" method="POST" class="space-y-5 pt-2">
                @csrf

                {{-- Input Row: Tahun Akademik (Rentang Tahun1 / Tahun2) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-center gap-2 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                    <div class="md:col-span-2 flex items-center gap-3">
                        <input type="number" 
                               name="tahun1" 
                               placeholder="Contoh: 2025" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               required>
                        <span class="text-gray-400 font-bold">/</span>
                        <input type="number" 
                               name="tahun2" 
                               placeholder="Contoh: 2026" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               required>
                    </div>
                </div>

                {{-- Input Row: Tanggal Mulai --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-center gap-2 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal Mulai</label>
                    <div class="md:col-span-2">
                        <input type="date" 
                               name="tanggal_mulai" 
                               value="{{ date('Y-m-d') }}" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               required>
                    </div>
                </div>

                {{-- Input Row: Tanggal Selesai --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-center gap-2 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal Selesai</label>
                    <div class="md:col-span-2">
                        <input type="date" 
                               name="tanggal_selesai" 
                               value="{{ date('Y-m-d') }}" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               required>
                    </div>
                </div>

                {{-- Baris Aksi Tombol Batas Bawah --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" 
                            class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-5 py-2.5 text-xs font-semibold hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        Reset
                    </button>
                    
                    <button type="submit" 
                            class="rounded-lg px-5 py-2.5 text-xs font-semibold shadow-sm transition-colors !bg-blue-600 !text-white hover:!bg-blue-700 active:!bg-blue-800 dark:!bg-blue-500 dark:hover:!bg-blue-600">
                        Simpan Data
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection