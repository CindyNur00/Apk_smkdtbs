@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Nilai Akhir" />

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
        <x-common.component-card title="Formulir Entri Nilai Akhir Siswa">
            <form action="{{ route('penilaian.nilai_akhir.input_nilai') }}" method="POST" class="space-y-5 pt-2">
                @csrf

                {{-- Input Row: Komponen Penilaian --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Komponen Yang Dinilai</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="komponen" id="komponen" required>
                            <option value="">-- Pilih Komponen --</option>
                            @foreach ($komponen as $kpn)
                                <option value="{{ $kpn->id_komponen_penilaian }}">{{ $kpn->nama_komponen }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Jumlah Kompetensi Dasar (KD) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Jumlah Kompetensi Dasar</label>
                    <div class="md:col-span-2">
                        <input type="text" 
                               name="kd" 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" 
                               maxlength="3" 
                               placeholder="Contoh: 4"
                               required>
                    </div>
                </div>

                {{-- Input Row: Tahun Akademik --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Tahun Akademik</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 select2" name="idta" readonly>
                            @foreach ($tampilta as $pr)
                                <option value="{{ $pr->id_tahun }}">{{ $pr->tahun1 }} / {{ $pr->tahun2 }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Row: Pilihan Kelas --}}
                <div class="grid grid-cols-1 md:grid-cols-3 items-start gap-1 md:gap-4">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300 pt-2">Kelas</label>
                    <div class="md:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="idkelas" id="idkelas">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($tkelas as $pr)
                                <option value="{{ $pr->id_kelas }}">{{ $pr->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Target Suntikan AJAX --}}
                <div id="loadData2" class="pt-2"></div>

                {{-- Baris Aksi Tombol Batas Bawah --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" 
                            class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-5 py-2.5 text-xs font-semibold hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        Reset
                    </button>
                    
                    <button type="submit" 
                            class="rounded-lg px-5 py-2.5 text-xs font-semibold shadow-sm transition-colors !bg-blue-600 !text-white hover:!bg-blue-700 active:!bg-blue-800 dark:!bg-blue-500 dark:hover:!bg-blue-600"
                            onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">
                        Simpan Nilai
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>

    {{-- Script AJAX Pendeteksi Jadwal Terintegrasi --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#idkelas').change(function() {
                var key = $(this).val();
                var targetContainer = $('#loadData2');

                if (key) {
                    $.ajax({
                        url: "{{ route('penilaian.nilai_akhir.data_nilai') }}",
                        type: "GET", // Menggunakan GET agar kompatibel dengan handler data filter ringan
                        data: { idkelas: key },
                        cache: false,
                        beforeSend: function () {
                            targetContainer.html(`
                                <div class="flex items-center gap-2 p-3 text-sm text-blue-800 border border-blue-200 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-900">
                                    <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="font-medium">Sedang memuat data jadwal mengajar kelas...</span>
                                </div>
                            `);
                        },
                        success: function (msg) {
                            targetContainer.html(msg);
                        },
                        error: function() {
                            targetContainer.html(`
                                <div class="p-3 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-900 font-medium">
                                    Gagal memuat data. Silakan coba segarkan halaman.
                                </div>
                            `);
                        }
                    });
                } else {
                    targetContainer.empty();
                }
            });
        });
    </script>
@endsection