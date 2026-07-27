@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Data Predikat Nilai Sikap Sosial" />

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

        {{-- 🟢 PERBAIKAN 1: FORM INPUT PREDIKAT (Dibuat Atas-Bawah agar tidak menjepit tabel) --}}
        <x-common.component-card title="Input Predikat Sosial">
            <form action="{{ route('raport.master.predikat_sosial') }}" method="POST" class="pt-2">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    
                    {{-- Input Isian Huruf Predikat --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Predikat</label>
                        <input type="text" name="predikat" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: A, B, C, atau D">
                    </div>

                    {{-- Input Isian Uraian Deskripsi --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Deskripsi Kelulusan</label>
                        <textarea name="deskripsi" required rows="2" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Tuliskan deskripsi kompetensi sikap sosial siswa..."></textarea>
                    </div>

                    {{-- Dropdown Pilihan Kurikulum Berlaku --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kurikulum Sekolah</label>
                        <select name="kurikulum" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih Kurikulum</option>
                            @foreach ($kurikulum as $k)
                                <option value="{{ $k->id_kurikulum }}">{{ $k->nama_kurikulum }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tombol Aksi Simpan Form --}}
                <div class="flex items-center justify-end gap-2 pt-4 mt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Data
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- 🟢 PERBAIKAN 2: TABEL REKAP DATA FULL LEBAR KE PINGGIR --}}
        <x-common.component-card title="Daftar Master Predikat Sosial">
            @if(isset($r_predikat) && count($r_predikat) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-center w-16">No</th>
                                <th scope="col" class="px-6 py-3.5 text-center w-32">Predikat</th>
                                <th scope="col" class="px-6 py-3.5">Deskripsi Kompetensi</th>
                                <th scope="col" class="px-6 py-3.5 w-64">Kurikulum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($r_predikat as $p)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-6 py-4 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center px-3 py-1 text-xs font-bold rounded-md bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40 uppercase">
                                            {{ $p->predikat }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300 leading-relaxed font-medium">{{ $p->deskripsi }}</td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-200 font-semibold">
                                        {{ $p->nama_kurikulum }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <i class="fa fa-folder-open text-3xl mb-2 block text-gray-300"></i>
                    Belum ada master data predikat sikap sosial yang tersimpan di dalam database.
                </div>
            @endif
        </x-common.component-card>

    </div>
@endsection