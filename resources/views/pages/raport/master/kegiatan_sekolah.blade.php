@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Manajemen Rekapitulasi Kegiatan Sekolah & Siswa" />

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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            {{-- 1. FORM INPUT REKAP KEGIATAN BARU --}}
            <div class="lg:col-span-1">
                <x-common.component-card title="Input Kegiatan Baru">
                    <form action="{{ route('raport.master.kegiatan_sekolah') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        
                        {{-- Pilihan Semester --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                            <select name="semester" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                                <option value="">--- Pilih Semester ---</option>
                                @foreach ($smster as $s)
                                    <option value="{{ $s->id_satuan_waktu }}">{{ $s->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis Kegiatan --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Jenis Kegiatan</label>
                            <input type="text" name="jenis_keg" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: LDKS, Kemah Bakti">
                        </div>

                        {{-- Input Rentang Tanggal Kegiatan --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Selesai</label>
                                <input type="date" name="tgl_selesai" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            </div>
                        </div>

                        {{-- Keterangan Kegiatan --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Keterangan / Catatan</label>
                            <textarea name="ket" rows="3" required class="w-full rounded-lg border border-gray-300 bg-white p-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" placeholder="Tuliskan deskripsi ringkas pelaksanaan kegiatan..."></textarea>
                        </div>

                        {{-- Pilihan Banyak Siswa (Ganti Select Multiple lama jadi Checkbox List Scannable) --}}
                        <div>
                            <label class="block mb-1 text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Anggota Siswa Terlibat</label>
                            <span class="block mb-2 text-[10px] text-gray-400 italic">*Anda dapat mencentang lebih dari satu siswa</span>
                            <div class="w-full max-h-48 overflow-y-auto rounded-lg border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 p-2.5 space-y-2">
                                @forelse($tampilsiswa as $sis)
                                    <label class="flex items-start gap-2.5 cursor-pointer p-1 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-md transition-colors">
                                        <input type="checkbox" name="id_siswa[]" value="{{ $sis->id_siswa }}" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-xs font-medium text-gray-800 dark:text-gray-200">{{ $sis->nama_lengkap }}</span>
                                    </label>
                                @empty
                                    <span class="text-xs text-gray-400 italic block py-1 text-center">Tidak ada data siswa aktif.</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- Tombol Submit Form --}}
                        <div class="flex items-center gap-2 pt-2">
                            <button type="submit" class="flex-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 py-2 text-sm font-semibold text-white transition-colors shadow-sm text-center">
                                Simpan Kegiatan
                            </button>
                            <button type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-4 py-2 text-sm font-semibold transition-colors">
                                Reset
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- 2. TABEL MONITORING & REKAP HISTORI KEGIATAN --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Form Saringan / Filter View Data --}}
                <x-common.component-card title="Saring Histori Catatan">
                    <form action="{{ route('raport.master.kegiatan_sekolah') }}" method="POST" class="space-y-4 pt-1">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end max-w-3xl">
                            <div>
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="thn" required>
                                    <option value="">--- Tahun Akademik ---</option>
                                    @foreach($thn_akademik as $t)
                                        <option value="{{ $t->id_tahun }}" {{ ($ta ?? '') == $t->id_tahun ? 'selected' : '' }}>{{ $t->periode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name="smt" required>
                                    <option value="">--- Semester ---</option>
                                    @foreach($smster as $s)
                                        <option value="{{ $s->id_satuan_waktu }}" {{ ($sa ?? '') == $s->id_satuan_waktu ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                    Tampilkan Rekap
                                </button>
                            </div>
                        </div>
                    </form>
                </x-common.component-card>

                {{-- Tabel Data Output Realisasi --}}
                <x-common.component-card title="Daftar Histori Kegiatan Siswa">
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm mt-2">
                        <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatable">
                            <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                                <tr>
                                    <th class="px-4 py-3 w-14">No</th>
                                    <th class="px-4 py-3 w-28">NIS</th>
                                    <th class="px-5 py-3 text-left">Nama Lengkap Siswa</th>
                                    <th class="px-5 py-3 text-left">Jenis Kegiatan</th>
                                    <th class="px-4 py-3 w-32">Tanggal Pelaksanaan</th>
                                    <th class="px-5 py-3 text-left">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                                @forelse ($keg_sekolah as $index => $k)
                                    <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 text-center font-mono text-gray-700 dark:text-gray-300">{{ $k->nis }}</td>
                                        <td class="px-5 py-3 font-bold text-gray-900 dark:text-white text-left">{{ $k->nama_lengkap }}</td>
                                        <td class="px-5 py-3 text-left text-gray-800 dark:text-gray-200 font-semibold">{{ $k->jenis_kegiatan }}</td>
                                        <td class="px-4 py-3 text-center font-medium text-gray-500 whitespace-normal">
                                            {{-- Penanganan konversi format tanggal terstandar Carbon di Laravel Blade --}}
                                            <span class="block text-[11px] font-bold text-gray-700 dark:text-gray-300">
                                                {{ \Carbon\Carbon::parse($k->tgl_mulai)->translatedFormat('d M Y') }}
                                            </span>
                                            <span class="text-[10px] text-gray-400 block">s.d</span>
                                            <span class="block text-[11px] font-bold text-gray-700 dark:text-gray-300">
                                                {{ \Carbon\Carbon::parse($k->tgl_selesai)->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 text-left text-gray-600 dark:text-gray-400 max-w-xs whitespace-normal break-words">
                                            {{ $k->keterangan }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-400 italic">
                                            Tidak ada data rekaman riwayat kegiatan siswa untuk filter periode akademik terpilih.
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