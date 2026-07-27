@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Cetak Raport PAS" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Saringan Parameter Pencarian --}}
        <x-common.component-card title="Daftar Raport PAS">
            <form action="{{ route('raport.raport_pas') }}" method="POST" class="space-y-4 pt-2" id="formPas" onsubmit="return validateForm();">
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

                    {{-- Dropdown Pilihan Kelas (Target AJAX Opsi Terlindung) --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelas" id="loadDataKelas" required>
                           <option value="">---Kelas---</option>
                            @if(isset($kelas))
                                @foreach($kelas as $k)
                                    {{-- Pastikan value menggunakan id_kelas --}}
                                    <option value="{{ $k->id_kelas }}" {{ ($kelasPost ?? '') == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="smt" required>
                            <option value="">---Semester---</option>
                            @foreach($semester as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($smtPost ?? '') == $s->nama_satuan ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Tampilkan --}}
                    <div>
                        <button type="submit" name="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Tampilkan Data Siswa
                        </button>
                    </div>
                </div>
            </form>
          
        </x-common.component-card>

        {{-- Blok Output Hasil Pencarian Siswa --}}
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
                                <th class="px-4 py-3 text-center w-48">AKSI CETAK DOKUMEN</th>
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
                                        <div class="flex items-center justify-center gap-3">
                                            {{-- Cetak Format K13 --}}
                                            <a href="{{ route('raport.pdf.r_pas', [$s->id_siswa, $thnPost, $smtId]) }}" 
                                               target="_blank" 
                                               class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-950/30 dark:text-blue-400 rounded-md hover:bg-blue-100 transition-colors"
                                               title="Cetak Raport Kurikulum 2013">
                                                <span>K13</span>
                                            </a>
                                            
                                            {{-- Cetak Format Merdeka --}}
                                            <a href="{{ route('raport.pdf.r_pas_merdeka', [$s->id_siswa, $thnPost, $smtId]) }}" 
                                               target="_blank" 
                                               class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-md hover:bg-emerald-100 transition-colors"
                                               title="Cetak Raport Kurikulum Merdeka">
                                                <span>Merdeka</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>

    {{-- Script AJAX Dropdown Berantai Global --}}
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