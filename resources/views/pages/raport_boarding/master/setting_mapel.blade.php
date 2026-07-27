@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Pengaturan Urutan Mata Pelajaran Raport" />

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
            
            {{-- SEKSI KIRI: FORM CONFIG URUTAN MAPEL --}}
            <div class="xl:col-span-1">
                <x-common.component-card title="Input Urutan Mata Pelajaran">
                    <form action="{{ route('raport_boarding.master.setting_mapel') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                            <select name="id_ta" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih --</option>
                                @foreach ($tahun_akademik as $ta)
                                    <option value="{{ $ta->id_tahun }}" @selected($ta->id_tahun == ($id_tahun_aktif ?? 0))>
                                        {{ $ta->periode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Program Studi (Prodi)</label>
                            <select name="prodi" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih --</option>
                                @foreach ($prodi as $p)
                                    <option value="{{ $p->id_prodi }}">{{ $p->keterangan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tingkatan Kelas</label>
                            <select name="ting_kelas" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih --</option>
                                @foreach ($tingkatan_kelas as $tk)
                                    <option value="{{ $tk->id_tingkatan_kelas }}">{{ $tk->tingkat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                            <select name="smestr" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                                <option value="">-- Pilih Semester --</option>
                                @foreach ($satuan_waktu as $s)
                                    <option value="{{ $s->nama_satuan }}">{{ $s->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                            <label class="block mb-2 text-xs font-bold text-gray-800 dark:text-gray-200">Matriks Penentuan Urutan:</label>
                            <div class="overflow-x-auto border border-gray-200 dark:border-gray-800 rounded-lg max-h-[350px] overflow-y-auto shadow-inner">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 sticky top-0 shadow-sm z-10">
                                        <tr>
                                            <th class="px-3 py-2 text-center width-16">Urutan</th>
                                            <th class="px-4 py-2">Pilih Mata Pelajaran</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                                        @php $indexNo = 1; @endphp
                                        @foreach ($mapel as $m)
                                            <tr class="hover:bg-gray-50/50">
                                                <td class="px-3 py-1.5 text-center font-bold text-gray-700 dark:text-gray-400 bg-gray-50/30">
                                                    <input type="hidden" name="no[]" value="{{ $indexNo }}">
                                                    {{ $indexNo }}
                                                </td>
                                                <td class="px-3 py-1.5">
                                                    <select name="id_mapel{{ $indexNo + 1 }}" class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs outline-none focus:border-blue-500">
                                                        <option value="">--- Pilih Mapel ---</option>
                                                        @foreach ($mapel as $ma)
                                                            <option value="{{ $ma->id_mapel }}">{{ $ma->mapel }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            @php $indexNo++; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <input type="hidden" name="jml_no" value="{{ $indexNo }}">
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                Simpan Urutan
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- SEKSI KANAN: FORM FILTER & VIEW LIST TABEL --}}
            <div class="xl:col-span-2 space-y-4">
                <x-common.component-card title="Filter Parameter Urutan Mapel">
                    <form action="{{ route('raport_boarding.master.setting_mapel') }}" method="GET" class="pt-2">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 items-end">
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-gray-600">Tahun Akademik</label>
                                <select name="idta" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs select2" required>
                                    <option value="">Tahun Akademik</option>
                                    @foreach ($tahun_akademik as $ta)
                                        <option value="{{ $ta->id_tahun }}" @selected($ta->id_tahun == ($filters['idta'] ?? $id_tahun_aktif))>
                                            {{ $ta->periode }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-gray-600">Program Studi</label>
                                <select name="idprodi" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs select2" required>
                                    <option value="">Prodi</option>
                                    @foreach ($prodi as $p)
                                        <option value="{{ $p->id_prodi }}" @selected($p->id_prodi == ($filters['idprodi'] ?? 0))>
                                            {{ $p->keterangan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-gray-600">Tingkat Kelas</label>
                                <select name="id_tk" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs select2" required>
                                    <option value="">Tingkatan Kelas</option>
                                    @foreach ($tingkatan_kelas as $tk)
                                        <option value="{{ $tk->id_tingkatan_kelas }}" @selected($tk->id_tingkatan_kelas == ($filters['id_tk'] ?? 0))>
                                            {{ $tk->tingkat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-xs font-semibold text-gray-600">Semester</label>
                                <select name="smt" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs select2" required>
                                    <option value="">Semester</option>
                                    @foreach ($satuan_waktu as $s)
                                        <option value="{{ $s->nama_satuan }}" @selected($s->nama_satuan == ($filters['smt'] ?? ''))>
                                            {{ $s->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end mt-3">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-xs font-semibold text-white transition-colors shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                Tampilkan Struktur Urutan
                            </button>
                        </div>
                    </form>
                </x-common.component-card>

                <x-common.component-card title="Matriks Data Urutan Aktif">
                    <div class="overflow-x-auto w-full pt-2">
                        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatable">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-center width-12">No</th>
                                    <th class="px-4 py-3">Tingkatan Kelas</th>
                                    <th class="px-4 py-3">Prodi</th>
                                    <th class="px-4 py-3">Semester</th>
                                    <th class="px-4 py-3 text-center width-16">Urutan</th>
                                    <th class="px-6 py-3">Mata Pelajaran</th>
                                    <th class="px-4 py-3 text-center width-16">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @forelse ($urutan_mapel as $u)
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-medium">{{ $u->nama_tingkat ?? '-' }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold text-gray-600">{{ $u->nama_prodi ?? '-' }}</td>
                                        <td class="px-4 py-3"><span class="px-2 py-0.5 bg-gray-100 text-gray-700 text-xs rounded-md border">{{ $u->nama_semester ?? '-' }}</span></td>
                                        <td class="px-4 py-3 text-center font-bold text-blue-600 bg-blue-50/20">{{ $u->urutan - 1 }}</td>
                                        <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200">{{ $u->mapel }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <form action="{{ route('raport_boarding.set_mapel.destroy', $u->id_urutan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus konfigurasi urutan mapel ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-900 p-1 rounded hover:bg-rose-50 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white dark:bg-gray-900">
                                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                            Gunakan filter di atas untuk menampilkan struktur data urutan mata pelajaran yang terkonfigurasi.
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