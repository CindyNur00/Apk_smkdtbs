@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Pangkalan Data Sekolah dan Siswa (PDSS)" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Saringan Parameter Pencarian --}}
        <x-common.component-card title="Analisis PDSS">
          
            <form id="formpdss" action="{{ route('raport.raport_pdss') }}" method="POST" class="space-y-4 pt-2" id="formPdss" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
                    
                    {{-- Dropdown Pilihan Tahun Akademik ( SUDAH DIPASANG PEMICU) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="thn" id="thn" required onchange="cekKelompok('thn','loadDataKelas');">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thnPost ?? $id_tahun_aktif) == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- Dropdown Pilihan Kelas --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelas" id="loadDataKelas" required>
                            <option value="">---Kelas---</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id_kelas }}" {{ ($kelasPost ?? '') == $k->id_kelas ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="smt" required>
                            <option value="">---Semester---</option>
                            @foreach($semester as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($nm_semester ?? '') == $s->nama_satuan ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Tampilkan --}}
                    <div>
                        <button type="submit" name="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan Data
                        </button>
                    </div>
                </div>
            </form>
            <div id="hasilpdss"></div>
        </x-common.component-card>

        {{-- Alert Data Kosong --}}
        @if (session('warning'))
            <div class="max-w-7xl mx-auto mt-4 px-4">
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-r-lg shadow-sm">
                    <div class="flex">
                        <div class="ml-3">
                            <p class="text-sm font-medium">{{ session('warning') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Blok Output Hasil Evaluasi Matriks PDSS --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)
            
            {{-- Tombol Aksi Download Unduhan Dokumen --}}
            <div class="flex justify-end">
                <a href="{{ route('raport.pdf.downloadpdss', ['kelas' => $kelasPost, 'semester' => str_replace(' ', '-', $nm_semester), 'thn' => $thnPost]) }}" 
                target="_blank" 
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
                    <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Unduh Dokumen PDSS</span>
                </a>
            </div>
            {{-- Informasi Atribut Header Mengajar --}}
            <x-common.component-card>
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm p-6 mb-6">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-100 dark:border-gray-800 pb-4">
                        <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h2 class="text-base font-bold text-gray-900 dark:text-white uppercase tracking-wider">Informasi Metadata Pangkalan Data</h2>
                    </div>

                    <div class="space-y-1">
                        @php
                            $metadata = [
                                ['label' => 'Nama Satuan Pendidikan', 'value' => 'SMKS DAARUT TAUHIID'],
                                ['label' => 'Tingkat Kelas', 'value' => 'Tingkat ' . ($tingkat ?? '-')],
                                ['label' => 'Acuan Regulasi Kurikulum', 'value' => 'Kurikulum 2013 / Merdeka'],
                                ['label' => 'Rombongan Belajar (Kelas)', 'value' => $nm_kelas],
                                ['label' => 'Program / Kompetensi Keahlian', 'value' => ($kompetensi_keahlian ?? '-') . ' / ' . ($program_keahlian ?? '-')],
                                ['label' => 'Periode Semester / Tahun', 'value' => $nm_semester . ' / ' . (DB::table('tahun_akademik')->where('id_tahun', $thnPost)->value('periode') ?? '-')]
                            ];
                        @endphp

                        @foreach($metadata as $item)
                        <div class="group flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $item['label'] }}</span>
                            <span class="text-sm font-bold text-gray-900 dark:text-white px-4 py-1 bg-gray-100 dark:bg-gray-800 rounded-md">{{ $item['value'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kotak Catatan Regulasi Pengisian Nilai --}}
                <div class="p-3 mb-6 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900/60 rounded-xl text-xs text-amber-800 dark:text-amber-400 space-y-1">
                    <p class="font-bold text-sm mb-1 text-amber-900 dark:text-amber-300">⚠️ Petunjuk Regulasi Transkripsi Nilai:</p>
                    <p>• Nilai yang dimasukkan adalah nilai kognitif (PPK) untuk SMA/MA atau nilai kompetensi dasar untuk SMK.</p>
                    <p>• Parameter nilai wajib berada di dalam rentang angka kuantitatif **11 s.d 100**.</p>
                    <p>• Batas toleransi desimal maksimal adalah **2 angka di belakang koma**.</p>
                </div>

                {{-- Matriks Tabel Utama Hasil Studi Nilai Kognitif --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatablefreeze" rules="all">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                            {{-- Baris Tingkat 1: Kelompok Mata Pelajaran --}}
                            <tr class="border-b border-gray-200 dark:border-gray-800">
                                <th class="px-3 py-2 border-r border-gray-200 dark:border-gray-700" rowspan="3">No</th>
                                <th class="px-3 py-2 border-r border-gray-200 dark:border-gray-700" rowspan="3">NISN / NIS</th>
                                <th class="px-4 py-2 border-r border-gray-200 dark:border-gray-700 text-left" rowspan="3">Nama Lengkap Siswa</th>
                                @foreach ($kel_mapel as $k)
                                    @php $colSpanCount = count($mapel[$k->id_kel] ?? []); @endphp
                                    <th class="px-2 py-2 border-r border-gray-200 dark:border-gray-800 bg-gray-100/50 dark:bg-gray-800/50" colspan="{{ $colSpanCount }}">
                                        {{ $k->nm_kelompok }}
                                    </th>
                                @endforeach
                            </tr>
                            {{-- Baris Tingkat 2: Kode Singkat Mapel --}}
                            <tr class="border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 font-mono text-blue-600 dark:text-blue-400">
                                @foreach ($kel_mapel as $k)
                                    @if(isset($mapel[$k->id_kel]))
                                        @foreach ($mapel[$k->id_kel] as $m)
                                            <th class="px-2 py-1.5 border-r border-gray-200 dark:border-gray-800 font-black tracking-wide">
                                                {{ $m->kode_mapel }}
                                            </th>
                                        @endforeach
                                    @endif
                                @endforeach
                            </tr>
                            {{-- Baris Tingkat 3: Nama Lengkap Mapel --}}
                            <tr class="bg-gray-50 dark:bg-gray-900 text-[10px] text-gray-500">
                                @foreach ($kel_mapel as $k)
                                    @if(isset($mapel[$k->id_kel]))
                                        @foreach ($mapel[$k->id_kel] as $m)
                                            <th class="px-2 py-1.5 border-r border-gray-200 dark:border-gray-800 font-medium max-w-[110px] truncate" title="{{ $m->nama_mapel }}">
                                                {{ $m->nama_mapel }}
                                            </th>
                                        @endforeach
                                    @endif
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium text-center">
                            @php $no = 1; @endphp
                            @foreach ($tampilsiswa as $s)
                                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-3 py-2 border-r border-gray-100 dark:border-gray-800/50 text-gray-400 font-mono">{{ $no++ }}</td>
                                    <td class="px-3 py-2 border-r border-gray-100 dark:border-gray-800/50 font-mono tracking-tight text-gray-700 dark:text-gray-300">{{ $s->nis }}</td>
                                    <td class="px-4 py-2 border-r border-gray-100 dark:border-gray-800/50 font-bold text-gray-950 dark:text-white text-left max-w-[200px] truncate">{{ $s->nama_lengkap }}</td>
                                    
                                    {{-- Loop Opsi Ambil Nilai --}}
                                    @foreach ($kel_mapel as $k)
                                        @if(isset($mapel[$k->id_kel]))
                                            @foreach ($mapel[$k->id_kel] as $m)
                                                @php $score = $na[$s->id_siswa][$m->id_mapel] ?? 0; @endphp
                                                <td class="px-2 py-2 border-r border-gray-100 dark:border-gray-800/50 font-mono font-bold {{ $score < 75 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-800 dark:text-gray-200' }}">
                                                    {{ $score > 0 ? number_format($score, 0) : '-' }}
                                                </td>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>

    {{-- Script AJAX Dropdown Berantai --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        window.cekKelompok = function(id, tampil) {
            var idta = $("#" + id).val();
            var targetSelect = $("#" + tampil);

            if (idta) {
                $.ajax({
                    url: "{{ route('raport.ajax.ceksiswa') }}", 
                    type: "GET",
                    data: { thn: idta },
                    cache: false,
                    beforeSend: function () {
                        targetSelect.html('<option value="">-- Memuat data kelas... --</option>');
                    },
                    success: function (msg) {
                        // Menyuntikkan hasil option HTML dari controller
                        targetSelect.html(msg);
                    },
                    error: function() {
                        targetSelect.html('<option value="">-- Gagal memuat data kelas --</option>');
                    }
                });
            } else {
                targetSelect.html('<option value="">---Kelas---</option>');
            }
        };
    </script>
@endsection