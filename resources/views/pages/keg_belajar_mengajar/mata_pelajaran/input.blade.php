@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Data Mata Pelajaran" />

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

        {{-- Card Formulir Input --}}
        <x-common.component-card title="Form Tambah Mata Pelajaran">
            <form action="{{ url('master/simpanmapel') }}" method="POST" class="space-y-5 pt-2">
                @csrf

                {{-- Input Nama Mata Pelajaran --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Mata Pelajaran</label>
                    <input type="text" 
                           class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" 
                           name="nama_mapel" 
                           maxlength="100" 
                           placeholder="Masukkan nama mata pelajaran..."
                           required>
                </div>

                {{-- Dropdown Kelompok Mata Pelajaran --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kelompok Mata Pelajaran</label>
                    <select name="kelompokmapel" 
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                            required>
                        <option value="">-- Pilih Kelompok --</option>
                        @foreach ($idkelompok as $pr)
                            <option value="{{ $pr->id_kelompok }}">{{ $pr->nama_kelompok }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Textarea Keterangan --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Keterangan</label>
                    <textarea class="w-full h-24 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 placeholder-gray-400" 
                              name="keterangan" 
                              placeholder="Jika ada keterangan, isi kolom ini. Jika tidak ada, abaikan saja."></textarea>
                </div>

                {{-- Input Hidden ID Tahun (Jika masih dibutuhkan untuk struktur database lawas Anda) --}}
                @if (isset($id_thn))
                    @foreach ($id_thn as $th)
                        <input type="hidden" value="{{ $th->id_tahun }}" name="id_tahun">
                    @endforeach
                @endif

                {{-- Action Buttons --}}
                <div class="flex items-center gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" 
                            name="submit" 
                            id="submit" 
                            class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700 shadow-sm transition-colors"
                            onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">
                        Simpan Data
                    </button>
                    <button type="reset" 
                            name="reset" 
                            class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-5 py-2 text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        Reset Form
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection