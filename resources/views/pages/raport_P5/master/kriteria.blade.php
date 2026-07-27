@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Master Kriteria Penilaian Projek" />

    <div class="w-full mx-auto space-y-6 px-2">

        {{-- Notifikasi Flash Message Laravel --}}
        @if (session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 rounded-xl border border-emerald-200" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div><span class="font-bold">Berhasil!</span> {{ session('sukses') }}</div>
            </div>
        @endif

        @if (session('gagal'))
            <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 rounded-xl border border-rose-200" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div><span class="font-bold">Gagal!</span> {{ session('gagal') }}</div>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
            
            {{-- SEKSI KIRI: FORM TAMBAH KRITERIA BARU --}}
            <div class="xl:col-span-1">
                <x-common.component-card title="Tambah Kriteria Penilaian">
                    <form action="{{ route('raport_P5.master.kriteria') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Nama Kriteria / Capaian</label>
                            <input type="text" 
                                   name="kriteria" 
                                   class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition-all dark:bg-gray-900 dark:border-gray-700" 
                                   placeholder="Contoh: Sangat Berkembang (SB)" 
                                   required>
                        </div>
                        
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                Simpan Kriteria
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- SEKSI KANAN: DAFTAR TABEL KRITERIA --}}
            <div class="xl:col-span-2">
                <x-common.component-card title="Daftar Parameter Kriteria">
                    <div class="overflow-x-auto w-full pt-2">
                        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatable">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-center width-12">No</th>
                                    <th scope="col" class="px-6 py-3">Kriteria Penilaian</th>
                                    <th scope="col" class="px-4 py-3 text-center width-24">Status</th>
                                    <th scope="col" class="px-4 py-3 text-center width-28">Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @forelse ($kriteria as $k)
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200">{{ $k->kriteria }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if(strtolower($k->status) == 'on')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200 dark:bg-gray-800 dark:text-gray-400">
                                                    Non-Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                {{-- Tombol Aktifkan (ON) --}}
                                                <a href="{{ route('raport_P5.master.kriteria.status', ['id' => $k->id_kriteria, 'status' => 'on']) }}" 
                                                   class="p-1 rounded text-emerald-600 hover:bg-emerald-50 transition-colors" 
                                                   title="Set Aktif">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </a>
                                                {{-- Tombol Non-Aktifkan (OFF) --}}
                                                <a href="{{ route('raport_P5.master.kriteria.status', ['id' => $k->id_kriteria, 'status' => 'off']) }}" 
                                                   class="p-1 rounded text-rose-600 hover:bg-rose-50 transition-colors" 
                                                   title="Set Non-Aktif">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white dark:bg-gray-900">
                                        <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                            Belum ada data parameter kriteria penilaian yang terdaftar.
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