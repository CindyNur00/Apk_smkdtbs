@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Rekap Nilai Akhir" />

    <div class="max-w-7xl mx-auto space-y-6">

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

        {{-- Card Filter Pencarian Komponen Nilai --}}
        <x-common.component-card title="Saring Parameter Rekap Nilai">
            <form action="{{ route('penilaian.nilai_akhir.data_nilai.filter') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Dropdown Tahun Academic --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="idta" id="idta" required>
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach ($tampilta as $pr)
                                <option value="{{ $pr->id_tahun }}" {{ ($idta_filter ?? '') == $pr->id_tahun ? 'selected' : '' }}>
                                    {{ $pr->tahun1 }} / {{ $pr->tahun2 }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Kategori Ujian --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="id_kategori_ujian" id="id_kategori_ujian" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori_ujian as $k)
                                <option value="{{ $k->id_kategori_ujian }}" {{ ($id_kategori_filter ?? '') == $k->id_kategori_ujian ? 'selected' : '' }}>
                                    {{ $k->keterangan_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Kontainer Dinamis untuk Dropdown Hasil Suntikan AJAX --}}
                <div id="loadData1" class="pt-1"></div>
                <div id="loadDataKelas" class="pt-1"></div>
                <div id="loadDataJadwal" class="pt-1"></div>

                <div class="flex justify-end pt-2 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" class="rounded-lg bg-gray-900 px-6 py-2 text-sm font-semibold text-white hover:bg-gray-800 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200 transition-colors shadow-sm">
                        Tampilkan Rekap Nilai
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- Memanggil File Parsial Tabel Hasil Evaluasi dan Meta Info Mengajar --}}
        @if(isset($nssw) && count($nssw) > 0)
            <div class="mt-6">
                @include('pages.penilaian.nilai_akhir.partials._tabel_nilai')
            </div>
        @endif
    </div>

   {{-- Script JQuery AJAX Dropdown Berantai Terintegrasi --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            
            // ==========================================
            // RANTAI 1: Tahun Akademik -> Memuat Periode
            // ==========================================
            $('#idta').change(function() {
                var idta = $(this).val();
                var targetPeriode = $('#loadData1');
                
                $('#loadDataKelas').empty();
                $('#loadDataJadwal').empty();

                if (idta) {
                    $.ajax({
                        url: "{{ route('penilaian.nilai_akhir.ajax.lht_pilihperiode_options') }}",
                        type: "GET",
                        data: { idta: idta },
                        cache: false,
                        beforeSend: function () {
                            targetPeriode.html(`
                                <div class="flex items-center gap-2 p-2.5 text-xs text-blue-800 border border-blue-200 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-900 mb-2">
                                    <svg class="animate-spin h-3.5 w-3.5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Memuat sub-periode akademik...</span>
                                </div>
                            `);
                        },
                        success: function (msg) {
                            targetPeriode.html(msg);
                        }
                    });
                } else {
                    targetPeriode.empty();
                }
            });

           // ==========================================
            // RANTAI 2: Periode (Semester) -> Memuat Kelas
            // ==========================================
            $(document).on('change', '#id_satuan_waktu, select[name="periode"]', function() {
                var valPeriode = $(this).val();
                var targetKelas = $('#loadDataKelas');
                
                $('#loadDataJadwal').empty();

                if (valPeriode) {
                    var payload = valPeriode.includes('-') ? valPeriode : valPeriode + '-' + $('#idta').val();

                    $.ajax({
                        // 🟢 PERBAIKAN: Disamakan dengan web.php (Buang _options)
                        url: "{{ route('penilaian.nilai_akhir.ajax.lht_pilihkelas_options') }}", 
                        type: "GET",
                        data: { periode: payload },
                        cache: false,
                        beforeSend: function () {
                            targetKelas.html(`<p class="text-xs text-gray-400 italic p-2">Memuat daftar kelas mengajar...</p>`);
                        },
                        success: function (msg) {
                            targetKelas.html(msg);
                        }
                    });
                } else {
                    targetKelas.empty();
                }
            });

            // ==========================================
            // RANTAI 3: Kelas -> Memuat Mata Pelajaran
            // 🟢 PERBAIKAN: Nama Route disamakan dengan web.php (lht_pilihjadwal)
            // ==========================================
           $(document).on('change', '#idkelas, select[name="idkelas"]', function() {

                var idkelas = $(this).val();
                var targetJadwal = $('#loadDataJadwal');

                if (idkelas) {

                    $.ajax({
                        url: "{{ route('penilaian.nilai_akhir.ajax.lht_pilihjadwal_options') }}",
                        type: "GET",

                        data: {
                            idkelas: idkelas
                        },

                        cache: false,

                        beforeSend: function () {
                            targetJadwal.html(`
                                <p class="text-xs text-gray-400 italic p-2">
                                    Memuat daftar mata pelajaran...
                                </p>
                            `);
                        },

                        success: function (msg) {
                            targetJadwal.html(msg);
                        }
                    });

                } else {
                    targetJadwal.empty();
                }
            });

        });
    </script>
@endsection