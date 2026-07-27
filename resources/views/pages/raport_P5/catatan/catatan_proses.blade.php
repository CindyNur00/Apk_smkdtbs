@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Catatan Proses Projek Santri" />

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

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
            
            {{-- SEKSI KIRI: FORM CONFIG INPUT CATATAN PROSES --}}
            <div class="xl:col-span-1">
                <x-common.component-card title="Input Catatan Proses">
                   <form action="{{ route('raport_P5.catatan_proses') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        {{-- Tahun Akademik (Read Only) --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                            <input type="text" name="id_tahun" class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-600 font-medium outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400" value="{{ $thn_pelajaran }}" readonly>
                        </div>

                        {{-- Dropdown Pilihan Semester --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                            <select name="semester" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih Semester --</option>
                                @foreach ($satuan_waktu as $w)
                                    <option value="{{ $w->id_satuan_waktu }}" @selected($semester == $w->id_satuan_waktu)>
                                        {{ $w->nama_satuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Pilihan Kelas (Trigger AJAX) --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                            <select name="kelas" id="kelas" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" onchange="cekkelasAJAX('kelas', 'loadData1');" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Container Target AJAX --}}
                        <div id="loadData1" class="w-full"></div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                Simpan Catatan
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- SEKSI KANAN: FILTER & DAFTAR REKAP DATA YANG SUDAH MASUK --}}
            <div class="xl:col-span-2 space-y-4">
                <x-common.component-card title="Filter Rekapitulasi Catatan">
                    <form action="{{ route('raport_P5.catatan_proses') }}" method="GET" class="pt-2">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                                <select name="thn" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                    <option value="">--- Pilih Tahun Akademik ---</option>
                                    @foreach ($thn_akademik as $t)
                                        <option value="{{ $t->id_tahun }}" @selected($t->id_tahun == $ta)>
                                            {{ $t->periode }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                                <select name="smt" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                    <option value="">--- Pilih Semester ---</option>
                                    @foreach ($satuan_waktu as $s)
                                        <option value="{{ $s->nama_satuan }}" @selected($s->nama_satuan == $sa)>
                                            {{ $s->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end mt-4">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                Tampilkan Rekapitulasi
                            </button>
                        </div>
                    </form>
                </x-common.component-card>

                <x-common.component-card title="Daftar Catatan Proses Projek Santri">
                    <div class="overflow-x-auto w-full pt-2">
                        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatable">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-center width-12">No</th>
                                    <th class="px-4 py-3 text-center width-24">NIS</th>
                                    <th class="px-6 py-3">Nama Lengkap Santri</th>
                                    <th class="px-4 py-3 text-center">Kelas</th>
                                    <th class="px-6 py-3">Projek Khidmat</th>
                                    <th class="px-6 py-3">Deskripsi Catatan Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @forelse ($catatan as $c)
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-center font-mono text-xs">{{ $c->nis }}</td>
                                        <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200 uppercase text-xs">{{ $c->nama_lengkap }}</td>
                                        <td class="px-4 py-3 text-center">
                                            {{-- Memanggil Helper Global / Hasil Map Data di Controller --}}
                                            <span class="px-2 py-0.5 bg-gray-100 border text-gray-700 text-xs rounded font-bold">{{ $c->nama_kelas ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 py-3 text-xs font-medium text-blue-700 dark:text-blue-400 font-semibold">{{ $c->projek }}</td>
                                        <td class="px-6 py-3 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                                            {{ $c->catatan ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white dark:bg-gray-900">
                                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                            Gunakan filter di atas untuk memuat daftar catatan proses p5ra/projek santri.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-common.component-card>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script type="text/javascript">
    // Mengarahkan basis URL endpoint fetch API ke prefix router Laravel
    var bb = "{{ url('raportboarding') }}/";

    /**
     * Pemuatan Data Siswa Per Kelas via Fetch API (Substitusi Modern $.ajax CI3)
     */
    function cekkelasAJAX(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const key = selectElement.value;
        if (!key) {
            targetContainer.innerHTML = '';
            return;
        }

        // Tampilkan State Loading Spinner Tailwind
        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-3 text-sm text-blue-600 bg-blue-50/50 rounded-xl border border-blue-100 my-2">
                <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="font-medium text-xs">Memuat data santri rombel...</span>
            </div>
        `;

        fetch(`${bb}cekkelas?kelas=${encodeURIComponent(key)}&id=${encodeURIComponent(elementId)}`, {
            method: "GET",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(response => {
            if (!response.ok) throw new Error('Jalur Fetch API Terputus');
            return response.text();
        })
        .then(htmlResult => {
            targetContainer.innerHTML = htmlResult;
        })
        .catch(error => {
            console.error('AJAX Failure:', error);
            targetContainer.innerHTML = `<small class="text-rose-600 block my-2">Gagal memuat list santri.</small>`;
        });
    }
</script>
@endpush