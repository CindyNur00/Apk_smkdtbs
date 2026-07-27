@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Jadwal Pelajaran" />

    <div class="max-w-6xl mx-auto">
        <form action="{{ url('jadwal/simpanjadwal') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Card Utama Form --}}
            <x-common.component-card title="Manajemen Plotting Jadwal Mingguan">
                <div class="space-y-6">
                    
                    {{-- Navigasi Tab (Gaya Modern) --}}
                    <div class="border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                            <li class="mr-2">
                                <a href="#" class="inline-block p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg active dark:text-blue-500 dark:border-blue-500" aria-current="page">
                                    Jadwal Pelajaran
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Baris Filter Atas (Hari, Kelas, Periode Semester) --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-500 uppercase">Hari</label>
                            <select name="hari" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">--Pilih Hari--</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="idkelas" id="idkelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-500 uppercase">Periode Semester</label>
                            <select name="periode" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" required>
                                <option value="">--Pilih Periode--</option>
                                @foreach($semester as $smt)
                                    <option value="{{ $smt->id_satuan_waktu }}">{{ $smt->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Tabel Input Dinamis Baris Jam --}}
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                                <tr>
                                    <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700 w-16">No</th>
                                    <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700 w-64">Jam Ke / Durasi</th>
                                    <th colspan="2" class="px-4 py-2 border-b border-gray-200 dark:border-gray-700">Konfigurasi Plotting KBM</th>
                                </tr>
                                <tr class="bg-gray-50 dark:bg-gray-800/50">
                                    <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 font-medium">Mata Pelajaran</th>
                                    <th class="px-4 py-2 font-medium">Guru Pengajar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                                @for ($no = 1; $no <= $jmlh; $no++)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60 transition-colors">
                                        {{-- Kolom Nomor --}}
                                        <td class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/50 dark:bg-gray-800/20">
                                            {{ $no }}
                                        </td>

                                        {{-- Kolom Pilihan Dropdown Jam --}}
                                        <td class="px-3 py-2 border-r border-gray-200 dark:border-gray-700">
                                            <select name="jam{{ $no }}" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-900 font-mono">
                                                <option value="">--Tidak Ada Jam--</option>
                                                @foreach ($jam as $jm)
                                                    @php
                                                        // Mengamankan logika pencarian id jam aktif dari array multi-dimensi internal
                                                        $id_jm = $jamke[$jm->jam_mulai][$no] ?? null;
                                                        
                                                        // Helper custom format waktu jika di Laravel Anda tidak memakai fungsi global time_minute()
                                                        // Anda bisa menggunakan \Carbon\Carbon::parse($jm->jam_mulai)->format('H:i')
                                                        $waktuMulai = function_exists('time_minute') ? time_minute($jm->jam_mulai) : substr($jm->jam_mulai, 0, 5);
                                                        $waktuSelesai = function_exists('time_minute') ? time_minute($jm->jam_selesai) : substr($jm->jam_selesai, 0, 5);
                                                    @endphp
                                                    <option value="{{ $jm->id_jam }}" {{ $id_jm == $jm->id_jam ? 'selected' : '' }}>
                                                        {{ $waktuMulai }} - {{ $waktuSelesai }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Kolom Pilihan Mapel --}}
                                        <td class="px-3 py-2 border-r border-gray-200 dark:border-gray-700">
                                            <select name="mapel{{ $no }}" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-900 select2">
                                                <option value="">--Pilih Mata Pelajaran--</option>
                                                @foreach ($mapel as $pr)
                                                    <option value="{{ $pr->id_mapel }}">{{ $pr->nama_mapel }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Kolom Pilihan Guru --}}
                                        <td class="px-3 py-2">
                                            <select name="nrp{{ $no }}" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-900 select2">
                                                <option value="">--Pilih Guru--</option>
                                                @foreach ($guru as $pr)
                                                    <option value="{{ $pr->nrp }}">{{ $pr->nama }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Hidden input pengganti ruangan yang dinonaktifkan di kode asal --}}
                                        <input type="hidden" name="ruangan{{ $no }}">
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    {{-- Tombol Aksi Simpan & Reset --}}
                    <div class="flex gap-3 pt-2 border-t border-gray-100 dark:border-gray-800">
                        <button type="submit" 
                                name="submit" 
                                class="rounded-lg px-6 py-2.5 text-sm font-medium shadow-sm transition-colors
                                    /* Mode Terang & Gelap: Paksa background merah solid dan teks putih bersih */
                                    !bg-red-600 !text-white hover:!bg-red-700 active:!bg-red-800
                                    /* Penyesuaian opsional khusus mode gelap agar warna merah sedikit lebih nyaman di mata */
                                    dark:!bg-red-500 dark:hover:!bg-red-600" 
                                onclick="return confirm('Apakah Anda Yakin Akan Menyimpan Data Jadwal Ini?')">
                            {{-- Teks di dalam span dipaksa tetap putih --}}
                            <span class="!text-white font-semibold">Simpan Struktur Jadwal</span>
                        </button>
                        <button type="reset" class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-6 py-2.5 text-sm font-medium hover:bg-gray-200 transition-colors">
                            Reset Form
                        </button>
                    </div>

                </div>
            </x-common.component-card>
        </form>
    </div>
@endsection