@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Berkas Master Nilai Akhir Mata Pelajaran" />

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

        {{-- BLOK 1: UNDUH MASTER BLANKO EXCEL NILAI AKHIR --}}
        <x-common.component-card title="Download Master Pengisian Nilai Akhir (Untuk Ke Raport)">
            <div class="space-y-4 pt-2">
                <div class="bg-blue-50/50 dark:bg-blue-950/20 p-4 rounded-xl border border-blue-100 dark:border-blue-900/30 text-sm text-gray-600 dark:text-gray-400 space-y-2">
                    <p class="font-bold text-blue-900 dark:text-blue-400">Petunjuk Operasional Pengisian:</p>
                    <ol class="list-decimal space-y-1 pl-5">
                        <li>Pilih Kelompok Halaqah aktif kemudian klik tombol <span class="font-bold">"Download Blanko Format"</span>.</li>
                        <li>Edit dan isi data capaian kompetensi nilai akhir mata pelajaran santri di Excel sesuai dengan regulasi kurikulum.</li>
                        <li>Simpan kembali berkas dengan format <span class="font-bold">Excel Workbook (.xls / .xlsx)</span> serta pastikan nama file tidak mengandung simbol khusus (., !, @, dsb).</li>
                        <li>Gunakan form di bawahnya untuk menentukan Tahun Akademik, Kategori Ujian, Semester (untuk memuat dropdown Mata Pelajaran via AJAX), dan unggah file.</li>
                    </ol>
                </div>

                {{-- Form Download Format --}}
                <form action="{{ route('raport_boarding.nilai_akhir.download_format_na') }}" method="POST" class="pt-2">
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
            
        {{-- BLOK 2: UPLOAD FILE EXCEL NILAI AKHIR MAPEL --}}
        <x-common.component-card title="Upload Berkas Nilai Akhir Siswa">
            <form action="{{ route('raport_boarding.nilai_akhir.save_upload_akhir') }}" method="POST" class="space-y-4 pt-2" enctype="multipart/form-data">
                @csrf
                
                {{-- KKM Hidden Constraint --}}
                <input type="hidden" value="80" name="kkm" required>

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

                    {{-- 3. Input Satuan Waktu / Semester (Trigger AJAX Dropdown Mapel) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Satuan Waktu</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="id_satuan_waktu" id="id_satuan_waktu" onchange="cekmapelAJAX('id_satuan_waktu', 'loadData1');" required>
                            <option value="">--Pilih--</option>
                            <option value="Semester I">Semester I</option>
                            <option value="Semester II">Semester II</option>
                        </select>
                    </div>
                </div>
                
                {{-- Container Target AJAX (Dropdown Pilihan Mata Pelajaran Terikat) --}}
                <div id="loadData1" class="w-full"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- 4. Tanggal Upload Otomatis --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Transaksi Dokumen</label>
                        @php $hrini = date("Y-m-d"); @endphp
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 font-medium" value="{{ \Carbon\Carbon::parse($hrini)->locale('id')->translatedFormat('d F Y') }}" name="tanggal_upload" readonly>
                    </div>
                    
                    {{-- 5. File Unggahan Excel --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Berkas Excel Nilai Mapel</label>
                        <input type="file" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" name="file" required>
                    </div>
                </div>  
                
                {{-- Catatan Validitas --}}
                <div class="my-4 flex items-start gap-3 p-4 text-sm text-amber-900 bg-amber-50/80 dark:bg-amber-950/30 dark:text-amber-400 rounded-xl border border-amber-300 dark:border-amber-900/60 shadow-sm transition-all animate-pulse">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <span class="font-black text-amber-950 dark:text-amber-300 uppercase tracking-wide block mb-0.5 text-xs">
                            ⚠️ Peringatan Penting:
                        </span>
                        <span class="leading-relaxed">
                            Pastikan kebenaran <span class="font-bold underline decoration-amber-500/50">Nomor Induk Siswa (NIS)</span> di dalam berkas Excel. Ketidaksesuaian nomor identitas santri akan menyebabkan seluruh muatan nilai akhir mata pelajaran gagal tersinkronisasi ke dalam raport.
                        </span>
                    </div>
                </div>
                
                {{-- Tombol Aksi Form --}}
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

@push('scripts')
<script type="text/javascript">
    var bb = "{{ url('raportboarding') }}/";

    /**
     * Pemuatan Data Dropdown Pilihan Mata Pelajaran via AJAX Fetch API
     */
    function cekmapelAJAX(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const key = selectElement.value;
        if (!key) {
            targetContainer.innerHTML = '';
            return;
        }

        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-3 text-sm text-blue-600 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-950/20 rounded-xl border border-blue-100 dark:border-blue-900/30 my-2">
                <svg class="animate-spin h-4 w-4 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="font-medium text-xs">Memuat daftar kurikulum mata pelajaran...</span>
            </div>
        `;

        fetch(`${bb}cek_mapel?id_satuan_waktu=${encodeURIComponent(key)}`, {
            method: "GET",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(htmlResult => {
            targetContainer.innerHTML = htmlResult;
        })
        .catch(error => {
            console.error('AJAX Fetch Error:', error);
            targetContainer.innerHTML = `<small class="text-rose-600 block my-2">Gagal memuat parameter mata pelajaran.</small>`;
        });
    }
</script>
@endpush