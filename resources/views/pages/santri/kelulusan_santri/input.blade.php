@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Proses Input Kelulusan Siswa Massal" />

    <div class="w-full mx-auto space-y-6 px-2">

        {{-- Sesi Notifikasi Flash Message Laravel --}}
        @if (session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 rounded-xl border border-emerald-200" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div><span class="font-bold">Berhasil!</span> {{ session('sukses') }}</div>
            </div>
        @endif

        {{-- FORM FILTER PARAMETER PENCARIAN SISWA --}}
        <x-common.component-card title="Filter Parameter Pencarian Kelas">
            <form action="{{ route('santri.kelulusan_santri.input') }}" method="GET" class="space-y-4 pt-2">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    
                    {{-- Dropdown Pilihan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas Rombel Terakhir</label>
                        <select name="idkelas" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($tkelas as $pr)
                                <option value="{{ $pr->id_kelas }}" @selected(request('idkelas') == $pr->id_kelas)>
                                    {{ $pr->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Informasi Parameter Tahun Akademik Berjalan (Read-Only) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik Kelulusan</label>
                        <input type="text" 
                               class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm outline-none dark:bg-gray-800 dark:border-gray-700 font-medium" 
                               value="{{ $periode_aktif }}" 
                               readonly>
                    </div>

                    {{-- Tombol Cari Parameter --}}
                    <div>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors h-[38px] shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Cari Daftar Siswa
                        </button>
                    </div>

                </div>
            </form>
            <p class="text-xs text-gray-400 italic mt-2">*) Klik Cari Untuk Menampilkan Data Anggota Rombel Siswa Aktif.</p>
        </x-common.component-card>

        {{-- MATRIKS FORM EKSEKUSI DATA KELULUSAN --}}
        @if(request()->has('idkelas') && !empty(request('idkelas')))
            <x-common.component-card title="Daftar Siswa Calon Lulus">
                <form action="{{ route('santri.kelulusan_santri.store') }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Akan Menyimpan Data Kelulusan Untuk Siswa Yang Dipilih?');">
                    @csrf
                    
                    {{-- Hidden metadata tracker parameter payload --}}
                    <input type="hidden" name="id_kelas_asal" value="{{ request('idkelas') }}">

                    <div class="overflow-x-auto w-full pt-2">
                        <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-center width-12">No.</th>
                                    <th scope="col" class="px-4 py-3 text-center width-36">
                                        <div class="flex items-center justify-center gap-2">
                                            <input type="checkbox" id="check-all" class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500">
                                            <label for="check-all" class="cursor-pointer select-none">Pilih Semua</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-4 py-3">NIS</th>
                                    <th scope="col" class="px-6 py-3">Nama Lengkap Siswa</th>
                                    <th scope="col" class="px-4 py-3 text-center">Jenis Kelamin</th>
                                    <th scope="col" class="px-6 py-3">Usia Saat Ini</th>
                                    <th scope="col" class="px-4 py-3 text-center">Kelas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                                @forelse ($tampilsiswa as $r)
                                    @php
                                        $lahir = \Carbon\Carbon::parse($r->tanggal_lahir);
                                        $umur = $lahir->diff(\Carbon\Carbon::now());
                                    @endphp
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" name="check[]" value="{{ $r->id_siswa }}" class="siswa-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                        </td>
                                        <td class="px-4 py-3 font-mono text-gray-600 dark:text-gray-400">{{ $r->nis }}</td>
                                        <td class="px-6 py-3 font-bold text-gray-800 dark:text-gray-200 uppercase">{{ $r->nama_lengkap }}</td>
                                        <td class="px-4 py-3 text-center font-semibold">{{ $r->jk }}</td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-400 font-medium">
                                            {{ $umur->y }} Tahun, {{ $umur->m }} Bulan
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-0.5 bg-gray-100 dark:bg-gray-800 border text-gray-700 dark:text-gray-300 rounded font-bold">{{ $r->nama_kelas }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white dark:bg-gray-900">
                                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                            Tidak ada data siswa aktif ditemukan di dalam kelas rombel ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Tombol Eksekusi Submit --}}
                   @if($tampilsiswa->isNotEmpty())
                        <div class="flex items-center gap-2 pt-4 border-t border-gray-100 dark:border-gray-800 mt-4">
                            <button type="submit" class="rounded-lg bg-red-600 hover:bg-red-700 px-6 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                                Simpan Kelulusan
                            </button>
                            <button type="reset" id="btn-reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-5 py-2 text-sm font-semibold transition-colors">
                                Reset Pilihan
                            </button>
                        </div>
                    @endif
                </form>
            </x-common.component-card>
        @endif
    </div>
@endsection

@push('scripts')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const checkAll = document.getElementById('check-all');
        const checkboxes = document.querySelectorAll('.siswa-checkbox');
        const btnReset = document.getElementById('btn-reset');

        if (checkAll) {
            // Logika Toggle Pilih Semua / Uncheck All Modern JavaScript
            checkAll.addEventListener('change', function() {
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
            });
        }

        if(btnReset) {
            btnReset.addEventListener('click', function() {
                if(checkAll) checkAll.checked = false;
                checkboxes.forEach(cb => cb.checked = false);
            });
        }
    });
</script>
@endpush