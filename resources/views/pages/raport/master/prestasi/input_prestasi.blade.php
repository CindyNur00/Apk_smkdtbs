@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Tambah Prestasi Mandiri Siswa" />

    <div class="max-w-4xl mx-auto space-y-6">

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

        {{-- MAIN CARD FORM --}}
        <x-common.component-card title="Input Prestasi">
            <form action="{{ route('raport.master.prestasi.input_prestasi') }}" method="POST" class="space-y-5 pt-2" onsubmit="return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    {{-- Dropdown Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_tahun" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">--Pilih Tahun--</option>
                            @foreach($tahun as $th)
                                <option value="{{ $th->id_tahun }}" {{ ($id_tahun_aktif ?? '') == $th->id_tahun ? 'selected' : '' }}>
                                    {{ $th->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Input Nama Event Prestasi --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Nama Event Prestasi</label>
                        <input type="text" name="nama_event" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: Penilaian Tengah Semester">
                    </div>

                    {{-- Input Hasil Prestasi --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Hasil Prestasi</label>
                        <input type="text" name="hasil_lomba" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: Peringkat 1">
                    </div>

                    {{-- Input Tempat Pelaksanaan --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tempat</label>
                        <input type="text" name="tempat" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: SMP Daarut Tauhiid">
                    </div>

                    {{-- Dropdown Jenis Prestasi --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Jenis Prestasi</label>
                        <select name="jenis_prestasi" id="jenis_prestasi" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Pilih---</option> 
                            <option value="Kelas">Kelas</option>
                            <option value="Non Kelas">Non Kelas</option>
                        </select>
                    </div>

                    {{-- Dropdown Tingkat Lomba --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tingkat</label>
                        <select name="tingkat_lomba" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Pilih---</option> 
                            <option value="Sekolah">Sekolah</option>
                            <option value="Kecamatan">Kecamatan</option>
                            <option value="Kabupaten">Kabupaten</option>
                            <option value="Wilayah 3">Wilayah 3</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Regional">Regional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>

                    {{-- Input Tanggal Mulai Pelaksanaan (Menggunakan HTML5 Kalender Instan) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_mulai" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                    </div>

                    {{-- Dropdown Pilihan Nama Siswa --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Nama Siswa</label>
                        <select name="id_siswa" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Pilih---</option> 
                            @foreach($siswa as $d)
                                <option value="{{ $d->id_siswa }}">{{ strtoupper($d->nama_lengkap) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input Area Uraian Keterangan Tambahan --}}
                <div>
                    <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="3" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Tambahkan catatan kelulusan atau detail piagam jika ada..."></textarea>
                </div>

                {{-- Tombol Submit Form --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">
                        Reset
                    </button>
                    <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                        Simpan Data
                    </button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection