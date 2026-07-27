@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Berkas Master Mutabaah Yaumiyah (MY)" />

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

        {{-- BLOK 1: UNDUH MASTER BLANKO EXCEL --}}
        <x-common.component-card title="Download Master Pengisian MY (Untuk Ke Raport)">
            <div class="space-y-4 pt-2">
                <div class="bg-blue-50/50 dark:bg-blue-950/20 p-4 rounded-xl border border-blue-100 dark:border-blue-900/30 text-sm text-gray-600 dark:text-gray-400 space-y-2">
                    <p class="font-bold text-blue-900 dark:text-blue-400">Petunjuk Operasional Pengisian:</p>
                    <ol class="list-decimal space-y-1 pl-5">
                        <li>Pilih Kelompok Halaqah aktif kemudian klik tombol <span class="font-bold">"Download Blanko Format"</span>.</li>
                        <li>Edit dan isi data nilai amaliah ibadah (MY) santri di Excel sesuai contoh yang diberikan.</li>
                        <li>Simpan kembali berkas dengan format <span class="font-bold">Excel Workbook (.xls / .xlsx)</span> serta pastikan nama file tidak mengandung simbol khusus (., !, @, dsb).</li>
                        <li>Gunakan form di bawahnya untuk memilih Tahun Akademik, Kategori Ujian, Periode Bulan, dan unggah berkas.</li>
                    </ol>
                </div>

                {{-- Form Download Format --}}
                <form action="{{ route('raport_boarding.my.download_format_my') }}" method="POST" class="pt-2">
                    @csrf
                    <div class="flex flex-col sm:flex-row items-end gap-3">
                        <div class="flex-1 w-full">
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Kelompok Halaqah</label>
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="kelas" required>                            
                                <option value="">--- Pilih Halaqah ---</option>
                                @foreach($halaqah as $h)
                                    <option value="{{ $h->nrp }}">{{ $h->kelompok }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors h-[38px] shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            Download Blanko Format
                        </button>
                    </div>
                </form>
            </div>
        </x-common.component-card>
            
        {{-- BLOK 2: UPLOAD FILE EXCEL NILAI MY --}}
        <x-common.component-card title="Upload Data Nilai Mutabaah Yaumiyah">
            <form action="{{ route('raport_boarding.my.save_upload_my') }}" method="POST" class="space-y-4 pt-2" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- 1. Input Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="id_ta" required>
                            <option value="">--Pilih--</option>
                            @foreach($tahun as $t)
                                <option value="{{ $t->id_tahun }}" @selected(defined('ta_berjalan') ? $t->id_tahun == ta_berjalan('id_tahun') : false)>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Input Kategori Ujian --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="id_kategori_ujian" id="id_kategori_ujian" required>
                            <option value="">--Pilih--</option>
                            @foreach($kategori_ujian as $k)
                                <option value="{{ $k->id_kategori_ujian }}">{{ $k->keterangan_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Input Satuan Waktu / Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Satuan Waktu</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="id_satuan_waktu" id="id_satuan_waktu" required>
                            <option value="">--Pilih--</option>
                            <option value="Semester I">Semester I</option>
                            <option value="Semester II">Semester II</option>
                        </select>
                    </div>
                </div>

                {{-- Container Target AJAX loadData1 --}}
                <div id="loadData1" class="w-full"></div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- 4. Dropdown Pemilihan Bulan --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Periode Bulan</label>
                        <select name="bln" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            @php
                                $bulan_list = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                            @endphp
                            @for ($i = 1; $i < count($bulan_list); $i++)
                                @php $valueBulan = $i <= 9 ? "0".$i : $i; @endphp
                                <option value="{{ $valueBulan }}" @selected($i == ($blnd ?? date('n')))>
                                    {{ $bulan_list[$i] }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- 5. Dropdown Pemilihan Tahun Kalender --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Periode Tahun</label>
                        <select name="thn" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            <option value="{{ $thnd ?? date('Y') }}" selected>{{ $thnd ?? date('Y') }}</option>
                            <option value="">---Pilih---</option>
                            @for ($i = 2020; $i <= date("Y") + 5; $i++)
                                <option value="{{ $i }}" @selected($i == date("Y"))>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- 6. File Unggahan Excel --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Berkas Excel Nilai MY</label>
                        <input type="file" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" name="file" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- 7. Tanggal Upload Otomatis --}}
                    <div class="md:col-span-1">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Transaksi Dokumen</label>
                        @php $hrini = date("Y-m-d"); @endphp
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 font-medium" value="{{ \Carbon\Carbon::parse($hrini)->locale('id')->translatedFormat('d F Y') }}" name="tanggal_upload" readonly>
                    </div>
                </div>

                {{-- Catatan Validitas (Pewarnaan Warning Dipertegas & Kontras Tinggi) --}}
                <div class="my-4 flex items-start gap-3 p-4 text-sm text-amber-900 bg-amber-50/80 dark:bg-amber-950/30 dark:text-amber-400 rounded-xl border border-amber-300 dark:border-amber-900/60 shadow-sm transition-all animate-pulse">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <span class="font-black text-amber-950 dark:text-amber-300 uppercase tracking-wide block mb-0.5 text-xs">
                            ⚠️ Peringatan Penting:
                        </span>
                        <span class="leading-relaxed">
                            Pastikan kebenaran <span class="font-bold underline decoration-amber-500/50">Nomor Induk Siswa (NIS)</span> di dalam sheet Excel. Ketidaksesuaian NIS akan menyebabkan seluruh data nilai Mutabaah Yaumiyah gagal di-import ke sistem raport santri.
                        </span>
                    </div>
                </div>
                
                {{-- Tombol Submit Form Upload --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800 mt-5">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2.5 text-sm font-semibold transition-colors focus:ring-2 focus:ring-gray-300 outline-none">
                        Reset Form
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-6 py-2.5 text-sm font-semibold text-white transition-colors shadow-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unggah & Import Data
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection