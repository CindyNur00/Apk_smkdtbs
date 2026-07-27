@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Absensi Boarding & Halaqah" />

    <div class="max-w-6xl mx-auto space-y-6">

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

        {{-- KARTU UTAMA FORM INPUT ABSENSI --}}
        <x-common.component-card title="Form Input Absensi">
            <form action="{{ route('raport_boarding.absensi.absensi') }}" method="POST" class="space-y-5 pt-2">
                @csrf
                
                {{-- Grid Input Saringan (Sekarang Menjadi 4 Kolom Sejajar dan Rapi) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- 1. Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">Pilih Semester</option>
                            @foreach ($smster as $s)
                                <option value="{{ $s->id_satuan_waktu }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Pilihan Kategori Ujian --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select name="jenis" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">--Pilih--</option>
                            @foreach ($kategori_ujian as $k)
                                <option value="{{ $k->id_kategori_ujian }}">{{ $k->keterangan_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Pilihan Mata Pelajaran --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                        <select name="id_mapel" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">--Pilih Mata Pelajaran--</option>
                            @isset($mapel)
                                @foreach($mapel as $mpl)
                                    <option value="{{ $mpl->id_mapel }}">{{ $mpl->mapel }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    {{-- 4. Pilihan Kelompok Halaqah (Triggers AJAX) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelompok Halaqah</label>
                        <select name="kelas" id="kelas" required onchange="cekSiswaAbsensi('kelas', 'loadData1')" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">Pilih Halaqah</option>
                            <option value="all">All</option>
                            @foreach ($halaqah as $k)
                                <option value="{{ $k->nrp }}">{{ $k->kelompok }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tempat Menampilkan Potongan Tabel AJAX Siswa --}}
                <div id="loadData1" class="mt-6"></div>

                {{-- Tombol Aksi Formulir --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Absensi
                    </button>
                </div>
            </form>
        </x-common.component-card>

    </div>
@endsection

@push('scripts')
<script>
    function cekSiswaAbsensi(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;

        const kelasKey = selectElement.value;
        if (!kelasKey) {
            targetContainer.innerHTML = '';
            return;
        }

        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-4 text-sm text-blue-600 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-950/20 rounded-xl border border-blue-100 dark:border-blue-900/30 mt-4">
                <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="font-medium">Memuat daftar santri aktif...</span>
            </div>
        `;

        const targetUrl = `{{ route('raport_boarding.absensi.cek_siswa') }}?kelas=${encodeURIComponent(kelasKey)}&id=${encodeURIComponent(elementId)}`;

        fetch(targetUrl, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(htmlResult => {
            targetContainer.innerHTML = htmlResult;
        })
        .catch(error => {
            console.error('Error:', error);
            targetContainer.innerHTML = `
                <div class="p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/20 dark:text-rose-400 rounded-xl border border-rose-100 dark:border-rose-900/30 mt-4">
                    Gagal memuat data santri. Silakan coba kembali.
                </div>
            `;
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('select.select2').select2({ width: '100%' });
        }
    });
</script>
@endpush