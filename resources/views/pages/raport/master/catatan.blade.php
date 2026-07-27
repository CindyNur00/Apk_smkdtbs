@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Catatan Asrama (Boarding)" />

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

        {{-- 1. CARD FORUM INPUT CATATAN BARU --}}
        <x-common.component-card title="Input Catatan Perkembangan Baru">
            {{-- FIX 1: Ubah route form store ke rboarding.r_catatan_store --}}
            <form action="{{ route('rboarding.r_catatan_store') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end max-w-4xl">
                    
                    {{-- Tahun Pelajaran (Read Only) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <input type="text" name="id_tahun" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400" value="{{ $thn_pelajaran }}" readonly>
                    </div>

                    {{-- Pilihan Semester --}}
                    <div>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="smt" required>
                            <option value="">--- Semester ---</option>
                            @foreach($satuan_waktu as $s)
                                {{-- Ubah value menjadi id_satuan_waktu agar langsung valid --}}
                                <option value="{{ $s->id_satuan_waktu }}" {{ ($sa ?? '') == $s->id_satuan_waktu ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilihan Rombel Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelas" id="kelas" required onchange="cekkelas('kelas','loadDataSiswaCatatan');">
                            <option value="">--- Pilih Kelas ---</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Target Div Suntikan Tabel Matriks Input Textarea dari AJAX --}}
                <div id="loadDataSiswaCatatan" class="pt-2"></div>
                
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Catatan
                    </button>
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- 2. CARD MONITORING HISTORI CATATAN --}}
        <x-common.component-card title="Daftar Monitoring Histori Catatan">
            {{-- FIX 2: Ubah route filter view ke rboarding.r_catatan_view --}}
            <form action="{{ route('rboarding.r_catatan_view') }}" method="POST" class="space-y-4 pt-2" id="formFilterView">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end max-w-3xl">
                    
                    {{-- Saring Berdasarkan Tahun --}}
                    <div>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="thn" required>
                            <option value="">--- Tahun Akademik ---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($ta ?? '') == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Saring Berdasarkan Semester --}}
                    <div>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="smt" required>
                            <option value="">--- Semester ---</option>
                            @foreach($satuan_waktu as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($sa ?? '') == $s->nama_satuan ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Filter Eksekusi --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan Rekapitulasi
                        </button>
                    </div>
                </div>
            </form>

            {{-- Hasil Output Tabel Rekap Catatan --}}
            @if(isset($catatan) && count($catatan) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm mt-6">
                    <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatable">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                            <tr>
                                <th class="px-4 py-3 w-14">No</th>
                                <th class="px-4 py-3 w-32">NIS</th>
                                <th class="px-6 py-3 text-left">Nama Lengkap Siswa</th>
                                <th class="px-4 py-3 w-36">Kelas</th>
                                <th class="px-6 py-3 text-left">Catatan Perkembangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                            @php $nomor = 1; @endphp
                            @foreach ($catatan as $c)
                                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $nomor++ }}</td>
                                    <td class="px-4 py-3 text-center font-mono text-gray-700 dark:text-gray-300">{{ $c->nis }}</td>
                                    <td class="px-6 py-3 font-bold text-gray-900 dark:text-white text-left">{{ $c->nama_lengkap }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-md bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 font-semibold">
                                            {{ $c->nama_kelas ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-left text-gray-700 dark:text-gray-300 max-w-md whitespace-normal break-words">
                                        {{ $c->catatan }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- Script AJAX Dropdown Berantai Penarik Form Input Matriks Siswa --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        window.cekkelas = function(id, tampil) {
            var idKelas = $("#" + id).val();
            var targetDiv = $("#" + tampil);

            if (idKelas) {
                $.ajax({
                    // 🟢 FIX 3: Hubungkan URL AJAX ke route rboarding.ajax.cek_kelas sesuai web.php
                    url: "{{ route('rboarding.ajax.cek_kelas') }}", 
                    type: "GET",
                    data: { kelas: idKelas },
                    cache: false,
                    beforeSend: function () {
                        targetDiv.html('<div class="flex items-center justify-center gap-2 py-6 text-sm text-gray-500"><svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Memuat daftar siswa rombel...</span></div>');
                    },
                    success: function (msg) {
                        targetDiv.html(msg);
                    },
                    error: function() {
                        targetDiv.html('<p class="text-sm font-semibold text-rose-600 py-3">⚠️ Gagal memuat data data siswa.</p>');
                    }
                });
            } else {
                targetDiv.html('');
            }
        };

        function validateForm() {
            return true;
        }
    </script>
@endsection