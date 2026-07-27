@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Nilai Ekstrakurikuler Siswa" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Blok Notifikasi Status Transaksi --}}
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

        {{-- MAIN CARD FORM --}}
        <x-common.component-card title="Input Ekskul">
            
            {{-- Tab Navigasi Sub-Menu --}}
            <div class="border-b border-gray-200 dark:border-gray-800 mb-6">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.nilai_ekskul') }}" class="inline-block p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 font-bold">
                            <i class="fa fa-edit mr-1"></i> Input Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.lihat_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-eye mr-1"></i> Lihat Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.edit_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-edit mr-1"></i> Edit Ekskul
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Form Main Body --}}
            <form action="{{ route('raport.master.ekskul.nilai_ekskul') }}" method="POST" class="space-y-5 pt-2">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end max-w-6xl">
                    
                    {{-- Dropdown Pilihan Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_ta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ $id_tahun_aktif == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="semester" id="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="I">Semester I</option>
                            <option value="II">Semester II</option>
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Jenis Raport --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Jenis Raport</label>
                        <select name="jenis_raport" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            <option value="PTS">PTS</option>
                            <option value="PAS">PAS</option>
                            <option value="PAT">PAT</option>
                        </select>
                    </div>

                    {{-- Input Nama Ekskul --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Ekskul</label>
                        <input type="text" name="ekskul" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Nama Ekskul">
                    </div>

                    {{-- Dropdown Pilihan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select name="kelas" id="kelas" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Target Div Wadah Hasil Suntikan Ajax Matriks Siswa --}}
                <div id="loadData1" class="pt-2"></div>
                
                {{-- Tombol Aksi Form --}}
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan
                    </button>
                    <button type="reset" id="btnReset" class="rounded-lg bg-rose-600 hover:bg-rose-700 text-white px-5 py-2 text-sm font-semibold transition-colors shadow-sm">
                        Reset
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>

    {{-- Script AJAX Event Listener JQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            // Mengamati perubahan pada dropdown kelas (menggantikan onchange inline CI)
            $('#kelas').on('change', function() {
                var idKelas = $(this).val();
                var targetDiv = $("#loadData1");

                if (idKelas) {
                    $.ajax({
                        url: "/raport/master/ceksiswaekskul", // String URL Route Laravel yang bersih
                        type: "GET",
                        data: { 
                            kelas: idKelas,
                            id: 'kelas'
                        },
                        cache: false,
                        beforeSend: function () {
                            targetDiv.html('<div class="flex items-center gap-2 py-4 text-sm text-gray-500"><svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>memuat data...</span></div>');
                        },
                        success: function (msg) {
                            targetDiv.html(msg);
                        },
                        error: function() {
                            targetDiv.html('<p class="text-sm font-semibold text-rose-600 py-2">⚠️ Gagal memuat data siswa.</p>');
                        }
                    });
                } else {
                    targetDiv.html('');
                }
            });

            // Pembersihan container ajax saat tombol reset ditekan
            $('#btnReset').on('click', function() {
                $("#loadData1").html('');
            });
        });
    </script>
@endsection