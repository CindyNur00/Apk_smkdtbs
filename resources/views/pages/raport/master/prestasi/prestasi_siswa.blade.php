@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Input Prestasi Siswa" />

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

        {{-- CARD FILTER UTAMA --}}
        <x-common.component-card title="Input Prestasi Siswa">
            
            {{-- Form Filter Penyaringan --}}
            <form action="{{ route('raport.master.prestasi.prestasi_siswa') }}" method="POST" class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end max-w-4xl">
                    
                    {{-- Dropdown Pilihan Tahun --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="id_tahun" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">--Pilih Tahun--</option>
                            @foreach($tahun as $th)
                                <option value="{{ $th->id_tahun }}" {{ ($id_tahun_aktif ?? request('id_tahun')) == $th->id_tahun ? 'selected' : '' }}>
                                    {{ $th->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Unit Sekolah --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Sekolah</label>
                        <select name="id_sekolah" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500">
                            <option value="">---Sekolah---</option>
                            @foreach($sekolah as $d)
                                <option value="{{ $d->id_sekolah }}" {{ request('id_sekolah') == $d->id_sekolah ? 'selected' : '' }}>
                                    {{ $d->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Filter --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan
                        </button>
                    </div>
                </div>
            </form>

            {{-- PANEL AKSI & INFORMASI --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-blue-50/50 dark:bg-blue-950/10 border border-blue-100 dark:border-blue-900/40 rounded-xl mb-6">
                <div class="text-xs text-blue-800 dark:text-blue-300 max-w-2xl leading-relaxed">
                    <span class="font-bold text-blue-600 dark:text-blue-400">*) Catatan Panduan:</span> Klik tombol <b>Tampilkan</b> terlebih dahulu untuk menyaring daftar lomba yang diikuti kelompok siswa. Jika data delegasi peserta lomba luar sekolah belum tercatat, silakan tambahkan isian baru secara manual melalui tombol tambah di samping.
                </div>
                <a href="{{ route('raport.master.prestasi.input_prestasi') }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition-colors shadow-sm shrink-0">
                    <i class="fa fa-plus text-xs"></i> Tambah Prestasi
                </a>
            </div>

            {{-- TOMBOL DOWNLOAD EXCEL --}}
            <div class="mb-4">
                <a href="{{ url('/siswa/download_excel_ikut_serta_lomba/'.(request('id_tahun') ?? 0).'/'.(request('id_sekolah') ?? 0)) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300">
                    <i class="fa fa-file-excel-o"></i> Download Excel Rekapitulasi
                </a>
            </div>

            {{-- 🟢 PERBAIKAN: TABEL REKAP LEBAR FULL KE PINGGIR --}}
            @if(isset($ikutserta) && count($ikutserta) > 0)
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th scope="col" rowspan="2" class="px-4 py-3 text-center border-r border-gray-200 dark:border-gray-800">No</th>
                                <th scope="col" rowspan="2" class="px-6 py-3 border-r border-gray-200 dark:border-gray-800">Nama Lomba / Event</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 border-r border-gray-200 dark:border-gray-800">Tingkat</th>
                                <th scope="col" colspan="2" class="px-6 py-2 text-center border-b border-gray-200 dark:border-gray-800">Pelaksanaan</th>
                                <th scope="col" rowspan="2" class="px-6 py-3 border-r border-gray-200 dark:border-gray-800">Tempat</th>
                                <th scope="col" rowspan="2" class="px-6 py-3 border-r border-gray-200 dark:border-gray-800">Anggota Peserta</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 border-r border-gray-200 dark:border-gray-800">Jenis Lomba</th>
                                <th scope="col" rowspan="2" class="px-6 py-3 border-r border-gray-200 dark:border-gray-800">Keterangan</th>
                                <th scope="col" rowspan="2" class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                            <tr class="bg-gray-100/50 dark:bg-gray-900/50">
                                <th scope="col" class="px-4 py-2 border-r border-gray-200 dark:border-gray-800">Tanggal Mulai</th>
                                <th scope="col" class="px-4 py-2 border-r border-gray-200 dark:border-gray-800">Tanggal Selesai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                            @foreach ($ikutserta as $ikut)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white border-r border-gray-200 dark:border-gray-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3 font-semibold text-gray-900 dark:text-white border-r border-gray-200 dark:border-gray-800">{{ $ikut->nama_event }}</td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $ikut->tingkat_lomba }}</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400 border-r border-gray-200 dark:border-gray-800">{{ \Carbon\Carbon::parse($ikut->tanggal_mulai)->translatedFormat('d F Y') }}</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400 border-r border-gray-200 dark:border-gray-800">{{ \Carbon\Carbon::parse($ikut->tanggal_selesai)->translatedFormat('d F Y') }}</td>
                                    <td class="px-6 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $ikut->tempat }}</td>
                                    
                                    {{-- Kolom Peserta Gabungan Rombel Lomba --}}
                                    <td class="px-6 py-3 border-r border-gray-200 dark:border-gray-800 text-xs leading-relaxed font-medium text-gray-800 dark:text-gray-200">
                                        @if(isset($peserta_grup[$ikut->id_event_lomba]))
                                            <ul class="list-disc pl-4 space-y-1">
                                                @foreach($peserta_grup[$ikut->id_event_lomba] as $p)
                                                    <li>{{ $p->nama_lengkap }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-gray-400 italic">Belum di-mapping</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">{{ $ikut->jenis_lomba }}</td>
                                    <td class="px-6 py-3 text-gray-600 dark:text-gray-400 border-r border-gray-200 dark:border-gray-800 text-xs">{{ $ikut->keterangan ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('raport.master.prestasi.input_prestasi', $ikut->id_event_lomba) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                                            <i class="fa fa-mail-forward"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-10 text-sm text-gray-500 dark:text-gray-400 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    Silakan pilih parameter filter tahun dan unit sekolah di atas untuk memuat data perlombaan siswa.
                </div>
            @endif

        </x-common.component-card>
    </div>
@endsection