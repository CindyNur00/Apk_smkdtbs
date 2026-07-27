@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Jadwal Mata Pelajaran" />

    <div class="max-w-6xl mx-auto space-y-6">
        
        {{-- Card Utama Filter Pencarian --}}
        <x-common.component-card title="Filter Jadwal Pelajaran">
            <form action="{{ url('penilaian/nilai_akhir/data_nilai') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Dropdown Tahun Akademik --}}
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 select2" 
                                name="id_tahun" 
                                id="id_tahun" 
                                required 
                                onchange="cek_satuan('id_tahun', 'loadData1')">
                            <option value="">---Pilih Tahun Akademik---</option>
                            @foreach($tahun as $th)
                                <option value="{{ $th->id_tahun }}" 
                                    @foreach($ta as $ta2)
                                        {{ $ta2->id_tahun == $th->id_tahun ? 'selected' : '' }}
                                    @endforeach
                                >
                                    {{ $th->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kontainer Dropdown Satuan Waktu (Dinamis via AJAX) --}}
                    <div class="space-y-1.5" id="loadData1">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Satuan Waktu Pendidikan</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 select2" name="id_satuan_waktu" required>
                            <option value="">---Pilih Satuan---</option>
                            @foreach($satuan as $sat)
                                <option value="{{ $sat->id_satuan_waktu }}"
                                    @foreach($satuan2 as $sat2)
                                        {{ $sat2->id_satuan_waktu == $sat->id_satuan_waktu ? 'selected' : '' }}
                                    @endforeach
                                >
                                    {{ $sat->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Tingkatan Kelas --}}
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Tingkatan Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 select2" name="id_tingkatan_kelas" required>
                            <option value="">---Pilih Tingkatan---</option>
                            @foreach($tingkatan as $tk)
                                <option value="{{ $tk->id_tingkatan_kelas }}">
                                    {{ $tk->tingkat }} ({{ $tk->keterangan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                   <button type="submit" 
                            name="submit" 
                            value="simpan" 
                            class="rounded-lg px-5 py-2 text-sm font-medium shadow-sm transition-colors
                                /* Mode Terang & Gelap: Paksa background biru solid dan teks putih bersih */
                                !bg-blue-600 !text-white hover:!bg-blue-700 active:!bg-blue-800
                                /* Khusus Mode Gelap: Warna biru disesuaikan agar nyaman di mata */
                                dark:!bg-blue-500 dark:hover:!bg-blue-600"
                            onclick="javascript: return true;">
                        {{-- Membungkus teks dengan span !text-white agar tidak bisa diintervensi template --}}
                        <span class="!text-white font-semibold">Tampilkan Data</span>
                    </button>
                    <button type="reset" class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-5 py-2 text-sm font-medium hover:bg-gray-200 transition-colors">
                        Reset Filter
                    </button>
                </div>
            </form>
            <p class="text-xs text-gray-400 mt-3 italic">*) Klik Tampilkan Untuk Menampilkan Data Secara Keseluruhan</p>
        </x-common.component-card>

        {{-- Render Tabel Matriks Jadwal Jika Form Ter-submit (Method POST) --}}
        @if($id_satuan_waktu2)
            <x-common.component-card>
                <div class="space-y-6">
                    {{-- Judul Header Hasil Filter --}}
                    <div class="text-center space-y-1">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">Jadwal Mata Pelajaran</h4>
                        <p class="text-sm text-gray-500">
                            @php
                                $nama_satuan = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $id_satuan_waktu2)->value('nama_satuan');
                                $periode_ta = DB::table('tahun_akademik')->where('id_tahun', $id_tahun)->value('periode');
                            @endphp
                            {{ $nama_satuan }}, Tahun Akademik {{ $periode_ta }}
                        </p>
                    </div>

                    {{-- Tombol Unduh Format Excel --}}
                    <div class="flex justify-start">
                        <a href="{{ url('jadwal/download_jadwal_mapel/'.$id_satuan_waktu2.'/'.$id_tingkatan_kelas.'/'.$id_tahun) }}" 
                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download format Excel
                        </a>
                    </div>

                    {{-- Loop Menampilkan Matriks Berdasarkan Kumpulan Hari --}}
                    @foreach ($dk as $hari_nama)
                        <div class="space-y-2">
                            <span class="inline-flex items-center rounded-md bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10 dark:bg-blue-900/30 dark:text-blue-400">
                                Hari : {{ $hari_nama }}
                            </span>

                            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                                    <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                                        <tr>
                                            <th rowspan="2" class="px-4 py-3 border-r border-b border-gray-200 dark:border-gray-700 w-32">Jam</th>
                                            <th colspan="{{ count($tampilkelas) }}" class="px-4 py-2 border-b border-gray-200 dark:border-gray-700">Nama Kelas</th>
                                        </tr>
                                        <tr class="bg-gray-50 dark:bg-gray-800/50">
                                            @foreach($tampilkelas as $tk)
                                                <th class="px-4 py-2 border-r last:border-0 border-gray-200 dark:border-gray-700 font-medium min-w-[120px]">
                                                    {{ $tk->nama_kelas }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-center">
                                        @foreach($jam as $tk)
                                            <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                                {{-- Kolom Range Menit --}}
                                                <td class="px-4 py-2.5 border-r border-gray-200 dark:border-gray-700 font-mono text-xs bg-gray-50/30 text-gray-600 dark:text-gray-400">
                                                    {{ substr($tk->jam_mulai, 0, 5) }} - {{ substr($tk->jam_selesai, 0, 5) }}
                                                </td>

                                                {{-- Iterasi Pencocokan Data Sel Jadwal --}}
                                                @foreach ($tampilkelas as $ab)
                                                    <td class="px-4 py-2.5 border-r last:border-0 border-gray-200 dark:border-gray-700 text-xs">
                                                        @if(!empty($tmapel[$hari_nama][$ab->id_kelas][$tk->id_jam]))
                                                            <div class="font-medium text-gray-900 dark:text-gray-100">
                                                                {{ $tmapel[$hari_nama][$ab->id_kelas][$tk->id_jam] }}
                                                            </div>
                                                            @if(($tguru[$hari_nama][$ab->id_kelas][$tk->id_jam] ?? '') != $tmapel[$hari_nama][$ab->id_kelas][$tk->id_jam])
                                                                <div class="text-[10px] text-gray-400 mt-0.5 border-t border-gray-100 dark:border-gray-800 pt-0.5 italic">
                                                                    {{ $tguru[$hari_nama][$ab->id_kelas][$tk->id_jam] ?? '-' }}
                                                                </div>
                                                            @endif
                                                        @else
                                                            <span class="text-gray-300 dark:text-gray-700">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-common.component-card>
        @endif
    </div>

    {{-- KONTROL AJAX NATIVE SINKRONISASI DROPDOWN --}}
    <script type="text/javascript">
        function cek_satuan(id, tampil) {
            const key = document.getElementById(id).value;
            const targetContainer = document.getElementById(tampil);
            
            if (!key) return;

            // Efek Loading Ringan ala Tailwind
            targetContainer.innerHTML = `
                <label class="text-xs font-semibold text-gray-500 uppercase">Satuan Waktu Pendidikan</label>
                <div class="flex items-center gap-2 text-sm text-gray-400 py-2">
                    <svg class="animate-spin h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memuat data...</span>
                </div>`;

            // Hit Fetch API ke Endpoint Laravel
            fetch(`{{ url('penilaian/lht_pilihperiode2') }}?id_tahun=${key}`)
                .then(response => response.text())
                .then(html => {
                    targetContainer.innerHTML = html;
                })
                .catch(error => {
                    targetContainer.innerHTML = `<span class="text-xs text-red-500">Gagal memuat data satuan waktu.</span>`;
                    console.error('Error:', error);
                });
        }
    </script>
@endsection