@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Pelatih Ekstrakurikuler" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Blok Notifikasi Status (Flash Message) --}}
        @if(session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">BERHASIL!</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        @if(session('gagal'))
            <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">GAGAL!</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        {{-- MAIN CARD --}}
        <x-common.component-card title="Input Pelatih Ekstrakurikuler">
            
            <div class="box-header with-border mb-4">
                <h3 class="box-title font-bold text-base text-gray-800 dark:text-gray-200">Input Pelatih Ekstrakurikuler</h3>
            </div>

            <form action="{{ route('raport.ekskul.pelatih_simpan') }}" method="POST" class="form-horizontal space-y-5">
                @csrf
                
                {{-- Dropdown Jenis Pelatih --}}
                <div class="form-group grid grid-cols-1 md:grid-cols-5 gap-4 items-center">
                    <label class="control-label md:col-span-2 text-xs font-bold text-gray-700 dark:text-gray-300">Jenis Pelatih Ekstrakurikuler</label>
                    <div class="md:col-span-3">
                        <select class="form-control select2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="jenis_pelatih" id="jenis_pelatih" required>
                            <option value="">---Pilih---</option>
                            <option value="Internal">Internal</option>
                            <option value="Eksternal">Eksternal</option>
                        </select>
                    </div>
                </div>

                {{-- Target Wadah Hasil Suntikan AJAX --}}
                <div id="loadData1" class="space-y-4 pt-2"></div>
                
                {{-- Dropdown Status --}}
                <div class="form-group grid grid-cols-1 md:grid-cols-5 gap-4 items-center">
                    <label class="control-label md:col-span-2 text-xs font-bold text-gray-700 dark:text-gray-300">Status</label>
                    <div class="md:col-span-3">
                        <select class="form-control select2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="status_aktif" required>
                            <option value="on">on</option>
                            <option value="off">off</option>
                        </select>
                    </div>
                </div>
                
                {{-- Footer Tombol Aksi --}}
                <div class="box-footer flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" name="submit" id="submit" class="btn btn-danger rounded-lg bg-rose-600 hover:bg-rose-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm" onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan</button>
                    <button type="reset" name="reset" class="btn btn-primary rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">Reset</button>
                </div>
            </form>

        </x-common.component-card>
    </div>

    {{-- Script AJAX JQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#jenis_pelatih').on('change', function() {
                var key = $(this).val();
                var targetDiv = $("#loadData1");

                if (key) {
                    $.ajax({
                        url: "{{ route('raport.ekskul.cek_pelatih') }}",
                        type: "GET",
                        data: { jenis_pelatih: key },
                        cache: false,
                        beforeSend: function () {
                            targetDiv.html("<div class='flex items-center gap-2 py-4 text-sm text-gray-500'><i class='fa fa-cog fa-spin text-blue-600'></i><span>memuat data...</span></div>");
                        },
                        success: function (msg) {
                            targetDiv.html(msg);
                        },
                        error: function() {
                            targetDiv.html("<p class='text-sm font-semibold text-rose-600 py-2'>⚠️ Gagal memuat data pelatih.</p>");
                        }
                    });
                } else {
                    targetDiv.html('');
                }
            });
        });
    </script>
@endsection