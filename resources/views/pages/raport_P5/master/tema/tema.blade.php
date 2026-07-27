@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Master Data Tema Projek P5RA" />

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

        {{-- Tab Navigasi Sub-Modul Konten --}}
        <div class="border-b border-gray-200 dark:border-gray-700">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                <li class="me-2">
                    <a href="{{ route('raport_P5.master.tema.tema') }}" class="inline-block p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 font-bold">
                        Master Tema
                    </a>
                </li>
                <li class="me-2">
                    <a href="{{ route('raport_P5.master.tema.subtema') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300">
                        Sub Tema
                    </a>
                </li>
            </ul>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
            
            {{-- SEKSI KIRI: FORM CONFIG INPUT TEMA BARU --}}
            <div class="xl:col-span-1">
                <x-common.component-card title="Konfigurasi Tema Baru">
                    <form action="{{ route('raport_P5.master.tema.tema') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        {{-- Dropdown Pilihan Induk Projek --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Induk Projek Khidmat</label>
                            <select name="id_projek" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih Projek --</option>
                                @foreach ($projek as $p)
                                    <option value="{{ $p->id_projek }}">{{ $p->projek }} (Tingkat: {{ $p->tingkat }})</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Jumlah Dinamis Field Input Tema --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Jumlah Input Tema Sekaligus</label>
                            <select name="jml" id="jml" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" onchange="cekjmlTemaAJAX('jml', 'loadDataTemaSlots');" required>
                                <option value="">-- Pilih Jumlah --</option>
                                @for ($i = 1; $i <= 20; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        {{-- Container Balikan AJAX Field Input Slot Dinamis --}}
                        <div id="loadDataTemaSlots" class="w-full space-y-4"></div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                            <button type="reset" onclick="document.getElementById('loadDataTemaSlots').innerHTML = '';" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                Simpan Tema
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- SEKSI KANAN: TABEL REKAP DAFTAR STRUKTUR TEMA --}}
            <div class="xl:col-span-2">
                <x-common.component-card title="Daftar Matriks Tema Projek P5RA">
                    <div class="overflow-x-auto w-full pt-2">
                        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatable">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-center width-12">No</th>
                                    <th scope="col" class="px-4 py-3 text-center">Tingkat</th>
                                    <th scope="col" class="px-6 py-3">Induk Projek</th>
                                    <th scope="col" class="px-6 py-3">Uraian Tema P5RA</th>
                                    <th scope="col" class="px-4 py-3 text-center width-24">Status</th>
                                    <th scope="col" class="px-4 py-3 text-center width-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @forelse ($tema as $t)
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-center font-bold text-xs text-gray-600 dark:text-gray-400">{{ $t->tingkat ?? '-' }}</td>
                                        <td class="px-6 py-3 text-xs font-medium text-blue-700 max-w-[150px] truncate" title="{{ $t->projek }}">{{ $t->projek }}</td>
                                        <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200 text-xs">{{ $t->tema }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if(strtolower($t->status) == 'on')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200 dark:bg-gray-800 dark:text-gray-400">
                                                    Non-Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('raport_P5.master.tema.tema.status', [$t->id_tema, 'on']) }}" 
                                                   class="p-1 rounded text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition-colors" title="Aktifkan (ON)">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('raport_P5.master.tema.tema.status', [$t->id_tema, 'off']) }}" 
                                                   class="p-1 rounded text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors" title="Nonaktifkan (OFF)">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white dark:bg-gray-900">
                                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                            Belum ada data parameter tema projek yang terdaftar.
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
    const ajaxBaseUrl = "{{ url('raport_P5/master/project') }}/";

    function cekjmlTemaAJAX(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const key = selectElement.value;
        if (!key) {
            targetContainer.innerHTML = '';
            return;
        }

        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-3 text-xs text-blue-600 bg-blue-50/40 rounded-lg border border-blue-100 my-2">
                <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Menyiapkan baris input tema baru...</span>
            </div>
        `;

        fetch(`${ajaxBaseUrl}cekjmltema?jml=${encodeURIComponent(key)}`, {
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
            console.error('AJAX Tema Jml Failure:', error);
            targetContainer.innerHTML = `<span class="text-rose-600 text-xs block my-2">Gagal memuat slot formulir dinamis.</span>`;
        });
    }
</script>
@endpush