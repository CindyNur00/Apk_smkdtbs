@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Urutan Mata Pelajaran Raport" />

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

        {{-- CARD FORM 1: INPUT SETTING URUTAN MAPEL --}}
        <x-common.component-card title="Input Urutan Mata Pelajaran">
            <form action="{{ route('raport.master.setting_mapel') }}" method="POST" class="space-y-6 pt-2">
                @csrf
                
                {{-- Baris Parameter Pengaturan --}}
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    {{-- Dropdown Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_ta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($tahun_akademik as $ta)
                                <option value="{{ $ta->id_tahun }}" {{ ($id_tahun_aktif ?? '') == $ta->id_tahun ? 'selected' : '' }}>
                                    {{ $ta->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Program Studi --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Program Studi (Prodi)</label>
                        <select name="prodi" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($prodi as $p)
                                <option value="{{ $p->id_prodi }}">{{ $p->keterangan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Tingkatan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tingkatan Kelas</label>
                        <select name="ting_kelas" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($tingkatan_kelas as $tk)
                                <option value="{{ $tk->id_tingkatan_kelas }}">{{ $tk->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Kurikulum --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kurikulum Sekolah</label>
                        <select name="kurikulum" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Pilih</option>
                            @foreach ($kurikulum as $k)
                                <option value="{{ $k->id_kurikulum }}">{{ $k->nama_kurikulum }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smestr" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Semester</option>
                            @foreach ($satuan_waktu as $s)
                                <option value="{{ $s->nama_satuan }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tabel Penentuan Urutan Komponen --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-center w-24">Urutan No</th>
                                <th scope="col" class="px-6 py-3">Pilih Komponen Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-3 w-80">Kelompok Kelulusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($mapel as $index => $m)
                                @php $current_no = $index + 1; @endphp
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition-colors">
                                    <td class="px-6 py-3 text-center font-bold text-gray-900 dark:text-white">
                                        <input type="hidden" name="no[]" value="{{ $current_no }}">
                                        {{ $current_no }}
                                    </td>
                                    <td class="px-6 py-3">
                                        <select name="id_mapel{{ $current_no }}" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                            <option value="">---Pilih---</option>
                                            @foreach ($mapel as $ma)
                                                <option value="{{ $ma->id_mapel }}">{{ $ma->nama_mapel }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-6 py-3">
                                        <select name="kel_mapel{{ $current_no }}" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                            <option value="">---Pilih---</option>
                                            @foreach ($kelompok as $k)
                                                <option value="{{ $k->id_kel }}">{{ $k->nm_kelompok }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <input type="hidden" name="jml_no" value="{{ count($mapel) + 1 }}">

                {{-- Tombol Aksi Simpan --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Urutan
                    </button>
                </div>
            </form>
        </x-common.component-card>

        {{-- CARD FORM 2: FILTER & REKAP DAFTAR URUTAN MAPEL --}}
        <x-common.component-card title="Daftar Mapping Urutan Master Pelajaran">
            
            {{-- Form Penyaringan Data --}}
            <form action="{{ route('raport.master.setting_mapel') }}" method="POST" class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                    <div>
                        <select name="idta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Tahun Akademik</option>
                            @foreach ($tahun_akademik as $ta)
                                <option value="{{ $ta->id_tahun }}" {{ ($id_tahun_aktif ?? '') == $ta->id_tahun ? 'selected' : '' }}>
                                    {{ $ta->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="idprodi" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Prodi</option>
                            @foreach ($prodi as $p)
                                <option value="{{ $p->id_prodi }}">{{ $p->keterangan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="id_tk" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Tingkatan Kelas</option>
                            @foreach ($tingkatan_kelas as $tk)
                                <option value="{{ $tk->id_tingkatan_kelas }}">{{ $tk->tingkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="id_kurikulum" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Kurikulum</option>
                            @foreach ($kurikulum as $k)
                                <option value="{{ $k->id_kurikulum }}">{{ $k->nama_kurikulum }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">Semester</option>
                            @foreach ($satuan_waktu as $s)
                                <option value="{{ $s->nama_satuan }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end pt-3">
                    <button type="submit" name="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-xs font-semibold text-white transition-colors shadow-sm">
                        Tampilkan Hasil Mapping
                    </button>
                </div>
            </form>

            {{-- TABEL REKAP DATA (Melebar Luas Penuh ke Pinggir) --}}
            @if(isset($urutan_mapel) && count($urutan_mapel) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-14">No</th>
                                <th scope="col" class="px-6 py-3.5">Kurikulum</th>
                                <th scope="col" class="px-6 py-3.5">Tingkatan Kelas</th>
                                <th scope="col" class="px-6 py-3.5">Prodi</th>
                                <th scope="col" class="px-6 py-3.5">Semester</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-20">Urutan</th>
                                <th scope="col" class="px-6 py-3.5">Mata Pelajaran</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($urutan_mapel as $u)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3 font-semibold text-gray-900 dark:text-white">{{ $nm_kurikulum ?? '-' }}</td>
                                    <td class="px-6 py-3 font-medium text-gray-700 dark:text-gray-300">{{ $u->tingkat }}</td>
                                    <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $u->nama_prodi }}</td>
                                    <td class="px-6 py-3 text-gray-600 dark:text-gray-400">{{ $u->nama_satuan }}</td>
                                    <td class="px-4 py-3 text-center font-bold text-blue-600 dark:text-blue-400 bg-blue-50/20 dark:bg-blue-950/10">{{ $u->urutan - 1 }}</td>
                                    <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200">{{ $u->nama_mapel }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('raport.mapel.hsetmapel', $u->id_urutan) }}" title="Hapus Master Urutan" target="_blank" class="inline-flex items-center justify-center p-1.5 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-colors">
                                            <i class="fa fa-eraser text-base"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <i class="fa fa-folder-open text-3xl mb-2 block text-gray-300"></i>
                    Silakan tentukan parameter pencarian di atas lalu klik Tampilkan untuk memuat rekap master urutan raport.
                </div>
            @endif
        </x-common.component-card>

    </div>
@endsection