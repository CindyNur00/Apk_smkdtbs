@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Lihat Nilai Ekstrakurikuler Siswa" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- MAIN CARD --}}
        <x-common.component-card title="Lihat Ekskul">
            
            {{-- Tab Navigasi Sub-Menu --}}
            <div class="border-b border-gray-200 dark:border-gray-800 mb-6">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.nilai_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-edit mr-1"></i> Input Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.lihat_ekskul') }}" class="inline-block p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 font-bold">
                            <i class="fa fa-eye mr-1"></i> Lihat Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.edit_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-edit mr-1"></i> Edit Ekskul
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Form Filter Data --}}
            <form action="{{ route('raport.master.ekskul.lihat_ekskul') }}" method="POST" class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    
                    {{-- Dropdown Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select name="kelas" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Kelas---</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->nama_kelas }}" {{ request('kelas') == $k->nama_kelas ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_ta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($id_tahun_aktif ?? request('id_ta')) == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="I" {{ request('smt') == 'I' ? 'selected' : '' }}>Semester I</option>
                            <option value="II" {{ request('smt') == 'II' ? 'selected' : '' }}>Semester II</option>
                        </select>
                    </div>

                    {{-- Dropdown Jenis Raport --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Jenis Raport</label>
                        <select name="jenis" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="PAS" {{ request('jenis') == 'PAS' ? 'selected' : '' }}>PAS</option>
                            <option value="PAT" {{ request('jenis') == 'PAT' ? 'selected' : '' }}>PAT</option>
                            <option value="PTS" {{ request('jenis') == 'PTS' ? 'selected' : '' }}>PTS</option>
                        </select>
                    </div>

                    {{-- Tombol Submit --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            <i class="fa fa-search mr-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>

            {{-- Blok Tabel Konten Matriks --}}
            @if(isset($siswa) && count($siswa) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" rowspan="2" class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-800">No</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 border-r border-gray-200 dark:border-gray-800">NIS</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 border-r border-gray-200 dark:border-gray-800">NISN</th>
                                <th scope="col" rowspan="2" class="px-6 py-3 border-r border-gray-200 dark:border-gray-800">Nama Siswa</th>
                                <th scope="col" rowspan="2" class="px-3 py-3 text-center border-r border-gray-200 dark:border-gray-800">L/P</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 border-r border-gray-200 dark:border-gray-800">Kelas</th>
                                <th scope="col" colspan="{{ $jekskul * 2 }}" class="px-6 py-2 text-center border-b border-gray-200 dark:border-gray-800">Data Extrakurikuler</th>
                            </tr>
                            <tr class="bg-gray-100/50 dark:bg-gray-900/50">
                                @for ($i = 1; $i <= $jekskul; $i++)
                                    <th scope="col" class="px-4 py-2 border-r border-gray-200 dark:border-gray-800">Ekskul {{ $i }}</th>
                                    <th scope="col" class="px-4 py-2 {{ $i == $jekskul ? '' : 'border-r' }} border-gray-200 dark:border-gray-800">Predikat {{ $i }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($siswa as $s)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white border-r border-gray-200 dark:border-gray-800">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $s->nis }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $s->nisn }}</td>
                                    <td class="px-6 py-3 font-medium text-gray-900 dark:text-white border-r border-gray-200 dark:border-gray-800">{{ $s->nama }}</td>
                                    <td class="px-3 py-3 text-center text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $s->jk }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $nama_kelas ?? request('kelas') }}</td>
                                    
                                    {{-- Iterasi Kolom Data Ekskul Siswa --}}
                                    @if(isset($ekskul[$s->id_siswa]))
                                        @foreach ($ekskul[$s->id_siswa] as $index => $e)
                                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100 border-r border-gray-200 dark:border-gray-800">{{ $e->ekskul }}</td>
                                            <td class="px-4 py-3 text-center font-semibold text-blue-600 dark:text-blue-400 {{ $loop->last ? '' : 'border-r' }} border-gray-200 dark:border-gray-800">{{ $e->predikat }}</td>
                                        @endforeach
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    Silakan pilih parameter filter di atas untuk memunculkan matriks nilai ekstrakurikuler siswa.
                </div>
            @endif

        </x-common.component-card>
    </div>
@endsection