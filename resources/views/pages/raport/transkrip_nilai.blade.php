@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Monitoring Cetak Transkrip Nilai" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Saringan Parameter Pencarian --}}
        <x-common.component-card title="Saring Parameter Daftar Transkrip Nilai">
            <form action="{{ route('raport.transkrip_nilai') }}" method="POST" class="space-y-4 pt-2" id="formTranskrip" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
                    
                    {{-- Dropdown Pilihan Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="thn" id="thn" required onchange="cekKelompok('thn','loadDataKelas');">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thnPost ?? $id_tahun) == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Kelas (Target Sinkronisasi AJAX) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelas" id="loadDataKelas" required>
                            <option value="">---Kelas---</option>
                            @if(isset($kelas))
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}" {{ ($kelasPost ?? '') == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- Ruang Kosong Penyeimbang Grid --}}
                    <div class="hidden md:block"></div>

                    {{-- Tombol Tampilkan --}}
                    <div>
                        <button type="submit" name="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan Data Siswa
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>

        {{-- Blok Output Hasil Pencarian Daftar Siswa --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)
            <x-common.component-card>
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatablefull">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3 text-center w-16">NO</th>
                                <th class="px-4 py-3 text-center w-36">NIS / NISN</th>
                                <th class="px-6 py-3 text-left">NAMA LENGKAP SISWA</th>
                                <th class="px-4 py-3 text-center w-40">KELAS</th>
                                <th class="px-4 py-3 text-center w-36">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                            @php $no = 0; @endphp
                            @foreach ($tampilsiswa as $s)
                                @php $no++; @endphp
                                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $no }}</td>
                                    <td class="px-4 py-3 text-center font-mono tracking-tight text-gray-700 dark:text-gray-300">{{ $s->nis }}</td>
                                    <td class="px-6 py-3 font-bold text-gray-900 dark:text-white text-left">{{ $s->nama_lengkap }}</td>
                                    <td class="px-4 py-3 text-center text-gray-500">{{ $nm_kelas }}</td>
                                    <td class="px-4 py-3 text-center">
                                        {{-- Tombol Cetak Dokumen Transkrip --}}
                                       <a href="{{ route('raport.pdf.transkripnilai', ['id_siswa' => $s->id_siswa, 'id_tahun' => $thnPost]) }}"
                                        target="_blank" 
                                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-950/30 dark:text-blue-400 rounded-md hover:bg-blue-100 transition-colors"
                                        title="Cetak Transkrip Nilai Lengkap">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                            <span>Cetak</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>

    {{-- Script AJAX Dropdown Berantai Global Universal --}}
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

        function validateForm() {
            return true;
        }
    </script>
@endsection