@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Cetak Raport Projek P5RA Santri" />

    <div class="w-full mx-auto space-y-6 px-2">

        {{-- Sesi Form Filter Pencarian Data Kelas --}}
        <x-common.component-card title="Filter Parameter Cetak Raport">
            <form action="{{ route('raport_P5.raport.dt_raport') }}" method="GET" class="pt-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
                    
                    {{-- Dropdown Pilihan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas Rombel</label>
                        <select name="kelas" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            <option value="">--- Kelas ---</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->nama_kelas }}" @selected($k->nama_kelas == ($nm_kelas ?? ''))>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="thn" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            <option value="">--- Tahun Akademik ---</option>
                            @foreach ($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" @selected($t->id_tahun == ($thn ?? $id_tahun))>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smt" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            <option value="">--- Semester ---</option>
                            @foreach ($semester as $s)
                                <option value="{{ $s->nama_satuan }}" @selected($s->nama_satuan == ($smt_input ?? ''))>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Filter Action --}}
                    <div>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors h-[38px] shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Tampilkan Daftar
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>

        {{-- Sesi Tabel Hasil List Santri Validasi Siap Cetak --}}
        <x-common.component-card title="Daftar Lembar Raport Santri Terbuka">
            <div class="overflow-x-auto w-full pt-2">
                <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatablefull">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-center width-12">NO</th>
                            <th scope="col" class="px-4 py-3 text-center width-28">NIS</th>
                            <th scope="col" class="px-6 py-3">NAMA LENGKAP SANTRI</th>
                            <th scope="col" class="px-4 py-3 text-center">KELAS</th>
                            <th scope="col" class="px-4 py-3 text-center width-20">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($tampilsiswa as $s)
                            <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-center font-mono text-xs tracking-wider">{{ $s->nis }}</td>
                                <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200 uppercase text-xs">{{ $s->nama_lengkap }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 bg-gray-100 dark:bg-gray-800 border text-gray-700 dark:text-gray-300 text-xs rounded font-bold">{{ $nm_kelas }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    {{-- Mengarah ke Engine Stream DomPDF --}}
                                    <a target="_blank" 
                                       href="{{ route('raport_P5.raport.r_raport', ['id_siswa' => $s->id_siswa, 'id_tahun' => $thn, 'smt' => $smt]) }}" 
                                       class="inline-flex items-center justify-center p-1.5 text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors"
                                       title="Cetak Berkas PDF Raport P5">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white dark:bg-gray-900">
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                    Silahkan tentukan parameter filter Kelas, Tahun, dan Semester di atas untuk memuat daftar santri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-common.component-card>
    </div>
@endsection