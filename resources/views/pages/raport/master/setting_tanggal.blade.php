@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Pengaturan Tanggal Penerbitan Raport Siswa" />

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

        {{-- CARD FORM 1: FORM INPUT UTAMA SET TANGGAL RAPORT --}}
        <x-common.component-card title="Input Tanggal Raport">
            {{-- Mengarahkan Aksi ke Rute POST Khusus Eksekusi Simpan Data --}}
            <form action="{{ route('raport.master.setting_tanggal') }}" method="POST">
                @csrf
                
                {{-- Menggunakan gap-6 untuk memberikan ruang bernapas antar elemen input --}}
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6 items-start">
                    
                    {{-- 1. Input Penanggalan Raport (Diberikan isolasi z-index tertinggi) --}}
                    <div class="relative z-30">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Cetak Raport</label>
                        <input type="date" 
                               name="tgl_raport" 
                               required 
                               class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 cursor-pointer relative z-40">
                    </div>

                    {{-- 2. Dropdown Tahun Akademik berjalan --}}
                    <div class="relative z-20">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_ta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih Tahun</option>
                            @foreach ($tahun_akademik as $ta)
                                <option value="{{ $ta->id_tahun }}" {{ ($id_tahun_aktif ?? '') == $ta->id_tahun ? 'selected' : '' }}>
                                    {{ $ta->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Dropdown Satuan Waktu Semester --}}
                    <div class="relative z-20">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="nama_satuan" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih Semester</option>
                            @foreach ($semester as $s)
                                <option value="{{ $s->nama_satuan }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. Dropdown Pilihan Kategori Ujian --}}
                    <div class="relative z-20">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select name="kat_ujian" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategori_ujian as $kat)
                                <option value="{{ $kat->id_kategori_ujian }}">{{ $kat->keterangan_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 5. Dropdown Multi-Select Tingkatan Kelas (Isolasi z-index terendah agar tidak menindih input date) --}}
                    <div class="relative z-10">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tingkatan Kelas (Multi)</label>
                        <select name="ting_kelas[]" required multiple class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 min-h-[38px] select2-field">
                            @foreach ($tingkatan_kelas as $tk)
                                <option value="{{ $tk->id_tingkatan_kelas }}">{{ $tk->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tombol Submit Form --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Aturan Tanggal
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- CARD FORM 2: PENYARINGAN FILTER & TABEL REKAPITULASI LEBAR PENUH --}}
        <x-common.component-card title="Daftar Mapping Tanggal Penerbitan Raport">
            
            {{-- Form Filter Pencarian Saringan (Mengarahkan ke Rute POST Khusus View) --}}
            <form action="{{ route('raport.master.setting_tanggal') }}" method="POST" class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6">
                @csrf
                <div class="flex items-end gap-3 max-w-md">
                    <div class="flex-1">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Saring Berdasarkan Tahun Akademik</label>
                        <select name="idta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Tahun Akademik</option>
                            @foreach ($tahun_akademik as $ta)
                                <option value="{{ $ta->id_tahun }}" {{ ($id_tahun_aktif ?? '') == $ta->id_tahun ? 'selected' : '' }}>
                                    {{ $ta->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-xs font-semibold text-white transition-colors shadow-sm h-[34px]">
                        Tampilkan Data
                    </button>
                </div>
            </form>

            {{-- Struktur Tabel Rekap Master Melebar Luas ke Pinggir --}}
            @if(isset($tgl_raport) && count($tgl_raport) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-center w-16">No</th>
                                <th scope="col" class="px-6 py-3.5">Tahun Akademik</th>
                                <th scope="col" class="px-6 py-3.5">Semester</th>
                                <th scope="col" class="px-6 py-3.5">Kategori Ujian</th>
                                <th scope="col" class="px-6 py-3.5">Tingkatan Kelas</th>
                                <th scope="col" class="px-6 py-3.5 w-52">Tanggal Cetak Raport</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($tgl_raport as $t)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-6 py-4 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $t->periode }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-700 dark:text-gray-300">{{ $t->nama_satuan }}</td>
                                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $t->keterangan_kategori }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-800 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-900/30">
                                            Kelas {{ $t->tingkat }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-emerald-600 dark:text-emerald-400">
                                        {{ \Carbon\Carbon::parse($t->tanggal)->translatedFormat('d F Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <i class="fa fa-calendar-o text-3xl mb-2 block text-gray-300"></i>
                    Belum ada kriteria pemetaan aturan penanggalan raport yang dimuat. Silakan gunakan filter di atas.
                </div>
            @endif
        </x-common.component-card>

    </div>
@endsection

@push('scripts')
<script>
    // Memastikan JQuery siap sebelum dieksekusi agar tidak muncul "$ is not defined"
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof $ !== 'undefined') {
            $('.select2-field').select2({
                placeholder: "Pilih Tingkatan Kelas",
                allowClear: true,
                width: '100%'
            });
        }
    });
</script>
@endpush