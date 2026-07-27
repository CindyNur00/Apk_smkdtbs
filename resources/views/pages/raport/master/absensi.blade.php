@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Absensi Siswa" />

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Blok Notifikasi Flash Session Laravel --}}
        @if(session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">Tersimpan!</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        @if(session('gagal'))
            <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">Data gagal disimpan!</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        {{-- Card Utama Form Input Absensi --}}
        <x-common.component-card title="Formulir Parameter Absensi">
            <form action="{{ route('raport.master.absensi') }}" method="POST" class="space-y-5 pt-2">
                @csrf
                
                <div class="space-y-4 max-w-2xl">
                    {{-- Dropdown Pilihan Semester --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
                        <label class="text-xs font-bold text-gray-700 dark:text-gray-300 md:text-right md:pr-4">Semester</label>
                        <div class="md:col-span-2">
                            <select name="semester" id="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">--- Pilih Semester ---</option>
                                @foreach ($smster as $s)
                                    <option value="{{ $s->id_satuan_waktu }}">{{ $s->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Dropdown Pilihan Jenis Raport --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
                        <label class="text-xs font-bold text-gray-700 dark:text-gray-300 md:text-right md:pr-4">Jenis Raport</label>
                        <div class="md:col-span-2">
                            <select name="jenis" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                <option value="PTS">PTS (Penilaian Tengah Semester)</option>
                                <option value="PAS">PAS (Penilaian Akhir Semester)</option>
                                <option value="PAT">PAT (Penilaian Akhir Tahun)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Dropdown Pilihan Kelas (Memicu JQuery AJAX) --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
                        <label class="text-xs font-bold text-gray-700 dark:text-gray-300 md:text-right md:pr-4">Kelas</label>
                        <div class="md:col-span-2">
                            <select name="kelas" id="kelas" required onchange="ceksiswaabs('kelas','loadDataSiswaAbs');" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">--- Pilih Rombel Kelas ---</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Container Target Suntikan HTML Hasil AJAX Daftar Siswa & Kolom Sakit/Izin/Alfa --}}
                <div id="loadDataSiswaAbs" class="pt-4 border-t border-gray-100 dark:border-gray-800"></div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Absensi
                    </button>
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset Formulir
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>

    {{-- Script AJAX Penarik Form Matriks Input Absensi Siswa --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        window.ceksiswaabs = function(id, tampil) {
            var idKelas = $("#" + id).val();
            var targetDiv = $("#" + tampil);

            if (idKelas) {
                $.ajax({
                    url: "{{ url('raport/master/ajax/ceksiswaabs') }}",
                    type: "GET",
                    data: { kelas: idKelas },
                    cache: false,
                    beforeSend: function () {
                        targetDiv.html('<div class="flex items-center justify-center gap-2 py-6 text-sm text-gray-500"><svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Memuat tabel absensi siswa...</span></div>');
                    },
                    success: function (msg) {
                        targetDiv.html(msg);
                    },
                    error: function() {
                        targetDiv.html('<p class="text-sm font-semibold text-rose-600 py-3">⚠️ Gagal memuat data matriks siswa absensi.</p>');
                    }
                });
            } else {
                targetDiv.html('');
            }
        };
    </script>
@endsection