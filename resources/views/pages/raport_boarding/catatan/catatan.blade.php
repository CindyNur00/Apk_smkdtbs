@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Catatan Perkembangan & Kedisiplinan Santri" />

    {{-- 🟢 PERBAIKAN 1: Mengubah max-w menjadi w-full agar layout bebas melebar ke pinggir layar --}}
    <div class="w-full mx-auto space-y-6 px-2">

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

        {{-- BARIS 1: FORM FILTER REKAP (MELEBAR PENUH DI ATAS) --}}
        <x-common.component-card title="Filter Riwayat Rekap Catatan">
            <form action="{{ route('raport_boarding.catatan.catatan') }}" method="POST" class="pt-2">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="thn" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thn ?? '') == $t->id_tahun ? 'selected' : '' }}>{{ $t->periode }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Semester---</option>
                            @foreach($satuan_waktu as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($smt ?? '') == $s->nama_satuan ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm h-[38px]">
                            Tampilkan Rekap Histori
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>

        {{-- 🟢 PERBAIKAN 2: Mengubah grid menjadi 4 kolom (lg:grid-cols-4) untuk ekspansi area kanan --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
            
            {{-- Parameter Input Baru (Sisi Kiri - Ambil 1 Bagian) --}}
            <div class="lg:col-span-1">
                <x-common.component-card title="Input Catatan Perkembangan">
                    <form action="{{ route('raport_boarding.absensi.absensi') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik Berjalan</label>
                            <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500" value="{{ $thn_pelajaran }}" readonly>
                            <input type="hidden" name="id_tahun" value="{{ $id_tahun }}">
                        </div>
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                            <select name="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500">
                                <option value="">Pilih Semester</option>
                                @foreach ($satuan_waktu as $w)
                                    <option value="{{ $w->id_satuan_waktu }}">{{ $w->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                            <select name="id_kategori_ujian" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                                <option value="">--Pilih--</option>
                                @foreach ($kategori_ujian as $k)
                                    <option value="{{ $k->id_kategori_ujian }}">{{ $k->keterangan_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelompok Halaqah</label>
                            <select name="kelas" id="kelas" required onchange="loadDaftarSantriCatatan('kelas', 'loadDataCatatan')" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                                <option value="">Pilih Halaqah</option>
                                @foreach ($halaqah as $h)
                                    <option value="{{ $h->nrp }}">{{ $h->kelompok }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 text-xs font-semibold">Reset</button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-xs font-semibold text-white shadow-sm">Simpan Catatan</button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- 🟢 PERBAIKAN 3: Menaikkan porsi area kanan menjadi col-span-3 agar memanjang penuh mengikuti layar --}}
            <div class="lg:col-span-3">
                <x-common.component-card title="Daftar Catatan Perkembangan Terdaftar">
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 w-full">
                        <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                            <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-center w-14">No</th>
                                    <th scope="col" class="px-4 py-3 w-32">NIS</th>
                                    <th scope="col" class="px-6 py-3 w-48">Nama Siswa</th>
                                    <th scope="col" class="px-6 py-3">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white">
                                @forelse ($catatan_list as $c)
                                    <tr class="hover:bg-gray-50/80 transition-colors">
                                        <td class="px-4 py-3.5 text-center font-medium text-gray-900">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3.5 font-mono text-xs font-bold">{{ $c->nis }}</td>
                                        <td class="px-6 py-3.5 font-medium text-gray-900 uppercase text-xs">{{ $c->nama_lengkap }}</td>
                                        <td class="px-6 py-3.5 text-xs text-gray-600 whitespace-normal break-words">{{ $c->catatan }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-8 text-sm text-gray-500">
                                            Tidak ada riwayat catatan perkembangan yang termuat untuk filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-common.component-card>
            </div>
        </div>

        {{-- 🟢 PERBAIKAN 4: Lembar masukan input dinamis (AJAX) diletakkan melebar penuh di bawah grid --}}
        <div id="loadDataCatatan" class="w-full mt-6"></div>
    </div>
@endsection

@push('scripts')
<script>
    function loadDaftarSantriCatatan(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const kelasKey = selectElement.value;
        if (!kelasKey) {
            targetContainer.innerHTML = '';
            return;
        }

        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-4 text-sm text-blue-600 bg-blue-50/50 rounded-xl border border-blue-100">
                <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="font-medium">Memuat formulir isian lembar santri...</span>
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
                <div class="p-4 text-sm text-rose-800 bg-rose-50 rounded-xl border border-rose-100">
                    Gagal memuat formulir input siswa. Silakan coba kembali.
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