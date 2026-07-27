@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Master Kelas" />

    <div class="max-w-4xl mx-auto space-y-6">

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
        <x-common.component-card title="Input Master Data Kelas Baru">
            <form action="{{ route('master.kelas.store') }}" method="POST" class="space-y-5 pt-2">
                @csrf {{-- 1. 🟢 KEAMANAN: Memastikan token CSRF Laravel selalu terpasang di atas form --}}

                {{-- Input Row: Tingkat / Grade Kelas --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Tingkat / Grade Kelas</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="tingkatkelas" required>
                            <option value="">--- Pilih ---</option>
                            @foreach ($tampiltkelas as $pr)
                                <option value="{{ $pr->id_tingkatan_kelas }}">{{ $pr->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Kurikulum --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Kurikulum</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_kurikulum" required>
                            <option value="">--- Pilih ---</option>
                            @foreach ($kurikulum as $kr)
                                <option value="{{ $kr->id_kurikulum }}">{{ $kr->nama_kurikulum }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Program Studi --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Program Studi</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="prodi">
                            <option value="">--- Pilih (Opsional) ---</option>
                            @foreach ($tampilprodi as $pr)
                                <option value="{{ $pr->id_prodi }}">{{ $pr->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Tahun Pelajaran --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Tahun Pelajaran</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="tahun_pelajaran" required>
                            <option value="">--- Pilih ---</option>
                            @foreach ($tampilta as $pr)
                                <option value="{{ $pr->id_tahun }}">{{ $pr->tahun1 }} / {{ $pr->tahun2 }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Wali Kelas --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Wali Kelas</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="walikelas" required>
                            <option value="">--- Pilih ---</option>
                            @foreach ($tampilpegawai as $peg)
                                <option value="{{ $peg->nrp }}">{{ $peg->nrp }} - {{ $peg->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Musyrif / Musyrifah 1 --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Musyrif / Musyrifah 1</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="musyrif">
                            <option value="">--- Pilih (Opsional) ---</option>
                            @foreach ($tampilpegawai as $peg)
                                <option value="{{ $peg->nrp }}">{{ $peg->nrp }} - {{ $peg->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Musyrif / Musyrifah 2 --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Musyrif / Musyrifah 2</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="musyrif2">
                            <option value="">--- Pilih (Opsional) ---</option>
                            @foreach ($tampilpegawai as $peg)
                                <option value="{{ $peg->nrp }}">{{ $peg->nrp }} - {{ $peg->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Nama Kelas --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <div class="space-y-0.5">
                        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Kelas</label>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Contoh : X1, XI IPA 1</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               name="nama_kelas" 
                               maxlength="50" 
                               placeholder="Masukkan nama kelas..." 
                               required>
                    </div>
                </div>

                {{-- Input Row: Kapasitas Siswa --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Kapasitas Siswa Per Kelas</label>
                    <div class="md:col-span-2">
                        <input type="text" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               name="kapasitas" 
                               maxlength="10" 
                               placeholder="Contoh: 30" 
                               required>
                    </div>
                </div>

                {{-- Input Row: Nama Lain Kelas (Keterangan) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <div class="space-y-0.5">
                        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Lain Kelas</label>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Contoh : Umar Bin Khottob, Bilal Bin Rabbah, dll</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               name="keterangan" 
                               maxlength="30" 
                               placeholder="Masukkan nama julukan/keterangan kelas..." 
                               required>
                    </div>
                </div>

                {{-- Loop Data Hidden Input ID Tahun --}}
                @if(isset($id_thn) && is_iterable($id_thn))
                    @foreach ($id_thn as $th)
                        <input type="hidden" value="{{ $th->id_tahun }}" name="id_tahun">
                    @endforeach
                @endif

                {{-- Baris Aksi Tombol Batas Bawah --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" 
                            name="reset" 
                            class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-5 py-2.5 text-xs font-semibold hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        Reset
                    </button>
                    
                    {{-- 2. 🟢 FORMATTING: Penegasan class warna putih murni (!text-white) untuk menghindari tabrakan dengan CSS global bawaan TailAdmin --}}
                    <button type="submit" 
                            name="submit" 
                            id="submit" 
                            class="rounded-lg px-5 py-2.5 text-xs font-semibold shadow-sm transition-colors !bg-red-600 !text-white hover:!bg-red-700 active:!bg-red-800 dark:!bg-red-500 dark:hover:!bg-red-600"
                            onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">
                        <span class="text-black font-semibold">Simpan Kelas</span>
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection