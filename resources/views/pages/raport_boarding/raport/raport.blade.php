@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Cetak Raport Boarding & Halaqah" />

    <div class="w-full mx-auto space-y-6 px-2">

        {{-- KARTU 1: FILTER PARAMETER PENCARIAN --}}
        <x-common.component-card title="Parameter Saringan Data Santri">
            <form action="{{ route('raport_boarding.raport.raport') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 items-end">
                    
                    {{-- 1. Pilihan Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="thn" id="thn" required onchange="cekKelompokHalaqah('thn', 'loadData1')" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thn ?? $id_tahun) == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Kontainer Pilihan Kelompok Halaqah (AJAX) --}}
                    <div id="loadData1">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelompok Halaqah</label>
                        <select name="kelas" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">---Halaqah---</option>
                            @foreach($halaqah as $h)
                                <option value="{{ $h->nrp }}" {{ ($kelas_aktif ?? '') == $h->nrp ? 'selected' : '' }}>
                                    {{ $h->kelompok }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500">
                            @foreach($semester as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($smt_aktif ?? '') == $s->nama_satuan ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. Pilihan Kategori Ujian --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select name="ujian" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                            @foreach ($kategori_ujian as $k)
                                <option value="{{ $k->id_kategori_ujian }}" {{ ($ujian_aktif ?? '') == $k->id_kategori_ujian ? 'selected' : '' }}>
                                    {{ $k->keterangan_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 5. Tombol Filter Jalankan --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm h-[38px]">
                            Tampilkan Santri
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>

        {{-- KARTU 2: DAFTAR SANTRI SIAP CETAK (MELEBAR FULL KE PINGGIR LAYAR) --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)
            <x-common.component-card title="Daftar Evaluasi Raport Santri">
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 w-full shadow-sm">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-16">No</th>
                                <th scope="col" class="px-6 py-3.5 w-40">NIS</th>
                                <th scope="col" class="px-6 py-3.5">Nama Lengkap Santri</th>
                                <th scope="col" class="px-6 py-3.5 w-64">Kelompok / Kelas</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent font-medium">
                            @foreach ($tampilsiswa as $s)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    {{-- Nomor Baris --}}
                                    <td class="px-4 py-3.5 text-center font-bold text-gray-900 dark:text-white">
                                        {{ $loop->iteration }}
                                    </td>
                                    
                                    {{-- NIS --}}
                                    <td class="px-6 py-3.5 font-mono text-xs font-bold text-gray-700 dark:text-gray-300 tracking-wider">
                                        {{ $s->nis }}
                                    </td>
                                    
                                    {{-- Nama Lengkap --}}
                                    <td class="px-6 py-3.5 text-gray-900 dark:text-white uppercase text-xs font-semibold">
                                        {{ $s->nama_lengkap }}
                                    </td>
                                    
                                    {{-- Nama Kelas Rombel --}}
                                    <td class="px-6 py-3.5 text-xs text-gray-600 dark:text-gray-400 uppercase">
                                        {{ $s->nm_kelas ?? $s->kelompok }}
                                    </td>
                                    
                                    {{-- Tombol Aksi Print Unduh --}}
                                    <td class="px-4 py-3.5 text-center">
                                        <a href="{{ route('raport_boarding.raport.r_raport.print', [$s->id_siswa, $thn, $smt_aktif, $ujian]) }}" 
                                            target="_blank" 
                                            class="inline-flex items-center justify-center p-2 text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors shadow-sm"
                                            title="Cetak Lembar Raport">
                                                <svg class="w-4 h-4 stroke-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    /**
     * Engine Pemanggilan Filter Dropdown Kelompok Halaqah via Fetch API
     */
    function cekKelompokH(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const key = selectElement.value;
        if (!key) return;

        const targetUrl = `{{ route('raport_boarding.absensi.cek_siswa') }}?kelas=${encodeURIComponent(key)}&id=${encodeURIComponent(elementId)}`;

        fetch(targetUrl, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            targetContainer.innerHTML = html;
        })
        .catch(err => console.error('Error fetching data:', err));
    }
</script>
@endpush