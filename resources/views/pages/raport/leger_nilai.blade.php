@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Leger Nilai Raport Boarding" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Card Filter Parameter Leger Nilai --}}
        <x-common.component-card title="Leger Nilai">
            <form id="formLeger" action="{{ route('raport.leger_nilai') }}" method="POST" class="space-y-4 pt-2" id="formLeger" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 items-end">
                    
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" name="thn" id="thn" required onchange="cekKelompok('thn','loadDataKelas');">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thn ?? '') == $t->id_tahun ? 'selected' : '' }}>{{ $t->periode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" name="kelas" id="loadDataKelas" required>
                            <option value="">---Kelas---</option>
                            @if(isset($kelas) && $kelas->count() > 0)
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}" {{ ($id_kelas_input ?? '') == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700">Semester</label>
                        <select class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" name="smt" required>
                            <option value="">---Semester---</option>
                            @foreach($semester as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($smtr ?? '') == $s->nama_satuan ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700">Kategori Ujian</label>
                        <select class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" name="id_kat_ujian" required>
                            <option value="">---Kategori Ujian---</option>
                            @foreach ($kategori_ujian as $kat)
                                <option value="{{ $kat->id_kategori_ujian }}" {{ ($id_kat_ujian ?? '') == $kat->id_kategori_ujian ? 'selected' : '' }}>{{ $kat->keterangan_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
                    </div>
                </div>
            </form>
            <div id="hasilLeger"></div>
        </x-common.component-card>

         {{-- Letakkan di bawah tabel hasil leger --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)
            <div class="mt-4 flex justify-end">
                <form action="{{ route('raport.pdf.downloadlegernilai') }}" method="POST">
                    @csrf
                    {{-- Input hidden untuk membawa parameter yang sama --}}
                    <input type="hidden" name="kelas" value="{{ $id_kelas_input }}">
                    <input type="hidden" name="thn" value="{{ $thn }}">
                    <input type="hidden" name="smt" value="{{ $smtr }}">
                    <input type="hidden" name="id_kat_ujian" value="{{ $id_kat_ujian }}">
                    
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Leger (CSV)
                    </button>
                </form>
            </div>
        @endif

        {{-- Blok Tampilan Hasil Leger --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)

        <div class="bg-white p-6 rounded-lg shadow mb-6">
                <table class="w-full text-sm">
                    <tr>
                        <td class="font-bold py-1" style="width: 15%;">Kelas / Semester</td>
                        <td class="py-1" style="width: 2%;">:</td>
                       <td class="py-1" style="width: 33%;">{{ ($nm_kelas_tampil ?? '-') . ' / ' . ($smtr ?? '-') }}</td>
                        <td class="font-bold py-1" style="width: 15%;">Program Keahlian</td>
                        <td class="py-1" style="width: 2%;">:</td>
                        <td class="py-1" style="width: 33%;">{{ $program_keahlian ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-bold py-1">Tahun Pelajaran</td>
                        <td class="py-1">:</td>
                        <td class="py-1">{{ $thn_periode ?? '-' }}</td>
                        <td class="font-bold py-1">Kompetensi Keahlian</td>
                        <td class="py-1">:</td>
                        <td class="py-1">{{ $kompetensi_keahlian ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-bold py-1">Wali Kelas</td>
                        <td class="py-1">:</td>
                        <td class="py-1">{{ $nm_walikelas ?? '-' }}</td>
                        <td colspan="3"></td>
                    </tr>
                </table>
            </div>


            <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">NIS</th>
                            <th class="border p-2">Nama Siswa</th>
                            <th class="border p-2">Total (Rata)</th>
                            <th class="border p-2">Peringkat</th>
                            @foreach($kel_mapel as $k)
                                @foreach($urutan_mapel[$k->id_kel] as $u)
                                    <th class="border p-2 text-center">{{ $u->nama_mapel }}</th>
                                @endforeach
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tampilsiswa as $index => $s)
                        <tr>
                            <td class="border p-2 text-center">{{ $index + 1 }}</td>
                            <td class="border p-2">{{ $s->nis }}</td>
                            <td class="border p-2">{{ $s->nama_lengkap }}</td>
                            <td class="border p-2 text-center">{{ number_format($total_na[$s->id_siswa] ?? 0) }} ({{ number_format($rata[$s->id_siswa] ?? 0, 2) }})</td>
                            <td class="border p-2 text-center">{{ $peringkat[$s->id_siswa] ?? '-' }}</td>
                            @foreach($kel_mapel as $k)
                                @foreach($urutan_mapel[$k->id_kel] as $u)
                                    <td class="border p-2 text-center">
                                        {{ number_format($nilai_akhir[$s->id_siswa][$u->id_mapel] ?? 0) }}
                                    </td>
                                @endforeach
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
       @elseif(isset($tampilsiswa))
            <div class="max-w-7xl mx-auto mt-4 px-4">
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-r-lg shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" />
                    </svg>
                    <p class="text-sm font-medium">Data tidak ditemukan untuk kriteria yang dipilih.</p>
                </div>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            // Jika ada nilai id_kelas_input dari controller, panggil AJAX untuk mengisi dropdown
            var selectedKelas = "{{ $id_kelas_input ?? '' }}";
            var thn = $("#thn").val();

            if (thn && selectedKelas) {
                $.ajax({
                    url: "{{ route('raport.ajax.ceksiswa') }}",
                    type: "GET",
                    data: { thn: thn },
                    success: function (msg) {
                        $("#loadDataKelas").html(msg);
                        $("#loadDataKelas").val(selectedKelas); // Paksa select ke ID yang benar
                    }
                });
            }
        });

        window.cekKelompok = function(id, tampil) {
            var idta = $("#" + id).val(); // Mengambil ID Tahun dari dropdown tahun
            var targetSelect = $("#" + tampil); // Target ke ID dropdown kelas
            
            if (idta) {
                $.ajax({
                    url: "{{ route('raport.ajax.ceksiswa') }}", 
                    type: "GET",
                    data: { thn: idta },
                    beforeSend: function () { 
                        targetSelect.html('<option>Memuat...</option>'); 
                    },
                    success: function (msg) { 
                        targetSelect.html(msg); // Memasukkan HTML dari controller
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText); // Cek console F12 jika ada error server
                    }
                });
            }
        };
    </script> 
    
@endsection