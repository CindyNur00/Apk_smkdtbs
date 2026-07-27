@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Edit Kelompok Ekstrakurikuler" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- MAIN CARD --}}
        <x-common.component-card title="Edit Ekskul">
            
            {{-- Tab Navigasi Sub-Menu --}}
            <div class="border-b border-gray-200 dark:border-gray-800 mb-6">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.nilai_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-edit mr-1"></i> Input Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.lihat_ekskul') }}" class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 transition-colors">
                            <i class="fa fa-eye mr-1"></i> Lihat Ekskul
                        </a>
                    </li>
                    <li class="me-2">
                        <a href="{{ route('raport.master.ekskul.edit_ekskul') }}" class="inline-block p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500 font-bold">
                            <i class="fa fa-edit mr-1"></i> Edit Ekskul
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Form Filter Saringan Data --}}
            <form action="{{ route('raport.master.ekskul.pelatih.pelatih_edit') }}" method="POST" class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end max-w-4xl">
                    
                    {{-- Dropdown Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_ta" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Tahun Academic---</option>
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

                    {{-- Tombol Filter Tampilkan --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan
                        </button>
                    </div>
                </div>
            </form>

            {{-- Tabel Rekap Daftar Kelompok Ekskul --}}
            @if(isset($ekskul) && count($ekskul) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3.5 text-center w-16">No</th>
                                <th scope="col" class="px-6 py-3.5">Nama Kelas</th>
                                <th scope="col" class="px-6 py-3.5">Nama Ekstrakurikuler</th>
                                <th scope="col" class="px-6 py-3.5 text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($ekskul as $e)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-6 py-4 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-medium">
                                        {{ $e->nama_kelas }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-gray-100 font-semibold">{{ $e->ekskul }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ url('/raport/ekskul/e_ekskul/' . $e->id_ekskul) }}" target="_blank" class="inline-flex items-center justify-center p-2 text-amber-600 hover:text-amber-700 bg-amber-50 dark:bg-amber-950/20 rounded-lg border border-amber-200 dark:border-amber-900/50 transition-colors shadow-sm" title="Edit Data">
                                            <i class="fa fa-edit text-sm"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-10 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <i class="fa fa-folder-open text-2xl mb-2 block text-gray-300"></i>
                    Belum ada data kelompok ekstrakurikuler yang dapat dimuat atau disaring.
                </div>
            @endif

        </x-common.component-card>
    </div>
@endsection