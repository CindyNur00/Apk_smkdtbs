@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Setting Manajemen Mata Pelajaran PDSS" />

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

        {{-- MAIN CARD BLOK FORM INPUT --}}
        <x-common.component-card title="Konfigurasi Pemetaan Mata Pelajaran PDSS">
            <form action="{{ route('raport.master.mapel_pdss') }}" method="POST" class="space-y-6 pt-2">
                @csrf
                
                {{-- Form Saringan Atas --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 max-w-5xl">
                    {{-- Pilihan Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="thn" required>
                            <option value="">Pilih</option>
                            @foreach($tahun_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ $id_tahun_aktif == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="smt" required>
                            <option value="">Pilih</option>
                            @foreach($semester as $s)
                                <option value="{{ $s->id_satuan_waktu }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilihan Program Studi (Prodi) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Program Studi / Prodi</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="prodi" required>
                            <option value="">Pilih</option>
                            @foreach($prodi as $p)
                                <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi ?? $p->keterangan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilihan Tingkatan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tingkatan Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="id_tingkatan_kelas" required>
                            <option value="">Pilih</option>
                            @foreach($tingkatan_kelas as $tk)
                                <option value="{{ $tk->id_tingkatan_kelas }}">{{ $tk->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Matriks Formulir Input Batch (Maksimal 25 Baris) --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                            <tr>
                                <th class="px-3 py-2.5 w-12">No</th>
                                <th class="px-4 py-2.5 w-56 text-left">Kelompok</th>
                                <th class="px-4 py-2.5 w-44 text-left">Kode Mapel PDSS</th>
                                <th class="px-4 py-2.5 text-left">Nama Mapel PDSS</th>
                                <th class="px-4 py-2.5 w-64 text-left">Mapel Pengambilan Aplikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                            @for ($i = 1; $i <= 25; $i++)
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-800/20 transition-colors">
                                    <td class="px-3 py-2 text-center text-gray-400 font-mono">{{ $i }}</td>
                                    {{-- Kolom Dropdown Kelompok --}}
                                    <td class="px-3 py-1.5">
                                        <select class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelompok{{ $i }}">
                                            <option value="">Pilih Kelompok</option>
                                            @foreach($kelompok as $k)
                                                <option value="{{ $k->id_kel }}">{{ $k->nm_kelompok }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    {{-- Kolom Kode Mapel --}}
                                    <td class="px-3 py-1.5">
                                        <input type="text" name="kode_mapel{{ $i }}" class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                    </td>
                                    {{-- Kolom Nama Mapel --}}
                                    <td class="px-3 py-1.5">
                                        <input type="text" name="mapel{{ $i }}" class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                    </td>
                                    {{-- Kolom Mapel Pengambilan --}}
                                    <td class="px-3 py-1.5">
                                        <select name="id_mapel{{ $i }}" class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                            <option value="">Pilih Mapel Asli</option>
                                            @foreach($mapel as $m)
                                                <option value="{{ $m->id_mapel }}">{{ $m->nama_mapel }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                {{-- Blok Tombol Submit Formulir --}}
                <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Pemetaan Mapel
                    </button>
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- CARD REKAP MONITORING HISTORI PEMETAAN MAPEL PDSS --}}
        <x-common.component-card title="Daftar Rekapitulasi Pemetaan Mapel PDSS">
            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm mt-2">
                <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatablefull">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                        <tr>
                            <th class="px-3 py-3 w-12">No</th>
                            <th class="px-4 py-3 text-center">Tahun Akademik</th>
                            <th class="px-4 py-3 text-center">Semester</th>
                            <th class="px-4 py-3 text-left">Prodi</th>
                            <th class="px-4 py-3 w-28 text-center">Tingkat</th>
                            <th class="px-5 py-3 text-left">Kelompok</th>
                            <th class="px-4 py-3 text-left">Kode Mapel</th>
                            <th class="px-5 py-3 text-left">Nama Mapel PDSS</th>
                            <th class="px-5 py-3 text-left">Mapel Pengambilan Sistem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                        @forelse ($mapel_pdss as $index => $m)
                            <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                <td class="px-3 py-3 text-center text-gray-400 font-mono">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-center text-gray-800 dark:text-gray-200">{{ $m->periode }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-blue-600 dark:text-blue-400">{{ $m->nama_satuan }}</td>
                                <td class="px-4 py-3 text-left">{{ $m->nama_prodi ?? $m->prodi_ket }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold">
                                        {{ $m->tingkat }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-left text-gray-500">{{ $m->nm_kelompok }}</td>
                                <td class="px-4 py-3 text-left font-mono font-bold text-gray-900 dark:text-white">{{ $m->kode_mapel }}</td>
                                <td class="px-5 py-3 text-left font-semibold text-gray-800 dark:text-gray-200">{{ $m->nama_mapel }}</td>
                                <td class="px-5 py-3 text-left text-emerald-600 dark:text-emerald-400">
                                    @if(isset($mapel_ambil[$m->kode_mapel][$m->id_kel][$m->id_tahun][$m->id_satuan_waktu][$m->id_tingkatan_kelas][$m->id_prodi]))
                                        @foreach ($mapel_ambil[$m->kode_mapel][$m->id_kel][$m->id_tahun][$m->id_satuan_waktu][$m->id_tingkatan_kelas][$m->id_prodi] as $ma)
                                            <div class="flex items-center gap-1 font-bold">
                                                <span class="text-[10px] text-gray-400">●</span> {{ $ma->nama_mapel }}
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400 italic font-normal">- Tidak di-mapping -</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-400 italic">
                                    Belum ada mapping pengaturan mata pelajaran PDSS aktif pada sistem.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-common.component-card>
    </div>
@endsection