@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Catatan Perkembangan & Kedisiplinan Santri" />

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

        {{-- STRUKTUR GRID UTAMA --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
            
            {{-- KARTU KIRI: FORM CONFIG INPUT BARU (Ambil 1 Kolom) --}}
            <div class="lg:col-span-1">
                <x-common.component-card title="Input Catatan">
                    <form action="{{ route('raport_boarding.absensi') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        {{-- Tahun Akademik berjalan --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                            <input type="text" name="id_tahun_label" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400" value="{{ $thn_pelajaran }}" readonly>
                            <input type="hidden" name="id_tahun" value="{{ $id_tahun }}">
                        </div>

                        {{-- Dropdown Pilihan Semester --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                            <select name="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                <option value="">Pilih Semester</option>
                                @foreach ($satuan_waktu as $w)
                                    <option value="{{ $w->id_satuan_waktu }}" {{ ($semester ?? '') == $w->id_satuan_waktu ? 'selected' : '' }}>
                                        {{ $w->nama_satuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Kategori Ujian --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                            <select name="id_kategori_ujian" id="id_kategori_ujian" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                                <option value="">--Pilih--</option>
                                @foreach ($kategori_ujian as $k)
                                    <option value="{{ $k->id_kategori_ujian }}">{{ $k->keterangan_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Pilihan Kelompok Halaqah (Trigger AJAX) --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelompok Halaqah</label>
                            <select name="kelas" id="kelas" required onchange="cekkelasAJAX('kelas', 'loadData1')" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 select2">
                                <option value="">Pilih Halaqah</option>
                                @foreach ($halaqah as $k)
                                    <option value="{{ $k->nrp }}">{{ $k->kelompok }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol Submit & Reset Form Utama --}}
                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-4 py-2 text-xs font-semibold transition-colors">
                                Reset
                            </button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-xs font-semibold text-white transition-colors shadow-sm">
                                Simpan
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- KARTU KANAN: TABEL REKAP/FILTER RIWAYAT CATATAN TERSEDIA (Ambil 3 Kolom - Melebar Full) --}}
            <div class="lg:col-span-3 space-y-6">
                
                {{-- Saringan Pencarian Histori Konten Rekap --}}
                <x-common.component-card title="Filter Riwayat Rekap Catatan">
                    <form action="{{ route('raport_boarding.absensi') }}" method="POST" class="pt-2">
                        @csrf
                        <div class="flex flex-col sm:flex-row items-end gap-3">
                            <div class="flex-1 w-full">
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                                <select name="thn" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                    <option value="">---Tahun Akademik---</option>
                                    @foreach($thn_akademik as $t)
                                        <option value="{{ $t->id_tahun }}" {{ ($ta ?? '') == $t->id_tahun ? 'selected' : '' }}>{{ $t->periode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1 w-full">
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                                <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                    <option value="">---Semester---</option>
                                    @foreach($satuan_waktu as $s)
                                        <option value="{{ $s->nama_satuan }}" {{ ($sa ?? '') == $s->nama_satuan ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full sm:w-auto rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-xs font-semibold text-white transition-colors shadow-sm h-[38px]">
                                Tampilkan
                            </button>
                        </div>
                    </form>
                </x-common.component-card>

                {{-- Tabel Utama Riwayat Rekap Catatan --}}
                <x-common.component-card title="Daftar Catatan Perkembangan Terdaftar">
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 w-full">
                        <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                            <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-center w-14">No</th>
                                    <th scope="col" class="px-4 py-3 w-32">NIS</th>
                                    <th scope="col" class="px-6 py-3 w-48">Nama Siswa</th>
                                    <th scope="col" class="px-6 py-3 w-40">Kelas</th>
                                    <th scope="col" class="px-6 py-3">Catatan Evaluasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent font-medium">
                                @forelse ($catatan as $c)
                                    <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3.5 text-center font-bold text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3.5 font-mono text-xs font-bold text-gray-700 dark:text-gray-300">{{ $c->nis }}</td>
                                        <td class="px-6 py-3.5 text-gray-900 dark:text-white uppercase text-xs font-semibold">{{ $c->nama_lengkap }}</td>
                                        {{-- Memanggil Helper atau Atribut Kelas Relasi Rombel --}}
                                        <td class="px-6 py-3.5 text-xs text-gray-600 dark:text-gray-400 uppercase">
                                            {{ $c->nm_kelas ?? ($c->kelompok ?? '-') }}
                                        </td>
                                        <td class="px-6 py-3.5 text-xs text-gray-600 dark:text-gray-400 whitespace-normal max-w-sm break-words italic">
                                            "{{ $c->catatan }}"
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-sm text-gray-500 dark:text-gray-400">
                                            Tidak ada data rekap riwayat catatan perkembangan santri aktif.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-common.component-card>
            </div>
        </div>

        {{-- Kontainer Isian Lembar Santri Hasil AJAX (Diposisikan horizontal melintang penuh di bawah) --}}
        <div id="loadData1" class="w-full mt-6"></div>
    </div>
@endsection

@push('scripts')
<script>
    /**
     * Pemuatan Data Lembar Kerja Isian Santri Menggunakan Fetch API Murni
     */
    function cekkelasAJAX(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;

        const kelasKey = selectElement.value;
        if (!kelasKey) {
            targetContainer.innerHTML = '';
            return;
        }

        // Loader Animasi Putar Tailwind
        targetContainer.innerHTML = `
            <div class="flex items-center gap-2 p-4 text-sm text-blue-600 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-950/20 rounded-xl border border-blue-100 dark:border-blue-900/30 mt-4">
                <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="font-medium">Memuat lembar daftar santri halaqah...</span>
            </div>
        `;

        const targetUrl = `{{ route('raport_boarding.absensi.cek_siswa') }}?kelas=${encodeURIComponent(kelasKey)}&id=${encodeURIComponent(elementId)}`;

        fetch(targetUrl, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(htmlResult => {
            targetContainer.innerHTML = htmlResult;
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            targetContainer.innerHTML = `
                <div class="p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/20 dark:text-rose-400 rounded-xl border border-rose-100 dark:border-rose-900/30 mt-4">
                    Gagal memuat formulir lembar siswa. Silakan coba kembali atau segarkan halaman.
                </div>
            `;
        });
    }

    // Inisialisasi plugin Select2 pendukung dropdown pencarian cepat
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('select.select2').select2({
                width: '100%'
            });
        }
    });
</script>
@endpush