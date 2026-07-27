@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Leger Nilai Boarding Santri" />

    <div class="w-full mx-auto space-y-6 px-2">

        {{-- CARD 1: FORM FILTER PENCARIAN PENGERJAAN LEGER --}}
        <x-common.component-card title="Parameter Saringan Leger Nilai">
            <form action="{{ route('raport_boarding.leger.leger') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 items-end">
                    
                    {{-- Tahun Akademik --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select name="thn" id="thn" required onchange="cekKelompokHalaqah('thn', 'loadData1')" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500">
                            <option value="">---Tahun Akademik---</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}" {{ ($thn ?? $id_tahun) == $t->id_tahun ? 'selected' : '' }}>
                                    {{ $t->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kontainer Dropdown Kelompok Halaqah (AJAX) --}}
                    <div id="loadData1">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelompok Halaqah</label>
                        <select name="kelas" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">---Halaqah---</option>
                            @foreach($halaqah as $h)
                                <option value="{{ $h->nrp }}" {{ ($nm_kelas ?? '') == $h->nrp ? 'selected' : '' }}>
                                    {{ $h->kelompok }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Semester --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select name="smt" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500">
                            <option value="">---Semester---</option>
                            @foreach($semester as $s)
                                <option value="{{ $s->nama_satuan }}" {{ ($nm_semester ?? '') == $s->nama_satuan ? 'selected' : '' }}>
                                    {{ $s->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kategori Ujian --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                        <select name="id_kat_ujian" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-1 focus:ring-blue-500 select2">
                            <option value="">---Kategori Ujian---</option>
                            @foreach ($kategori_ujian as $kat)
                                <option value="{{ $kat->id_kategori_ujian }}" {{ ($id_kat_ujian ?? '') == $kat->id_kategori_ujian ? 'selected' : '' }}>
                                    {{ $kat->keterangan_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Tampilkan --}}
                    <div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm h-[38px]">
                            Tampilkan Leger
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>

        {{-- CARD 2: TAMPILAN MATRIKS TABEL LEGER SUPER LEBAR FULL-WIDTH --}}
        @if(isset($tampilsiswa) && count($tampilsiswa) > 0)
            <x-common.component-card title="Kompilasi Matriks Leger Nilai Santri">
                
                {{-- Bagian Header Ringkasan Leger --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-gray-100 dark:border-gray-800 gap-4 mb-4">
                    <div class="space-y-1">
                        <h2 class="text-xl font-black text-gray-900 dark:text-white tracking-tight">LEGER NILAI BOARDING</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">
                            Semester: <span class="text-gray-800 dark:text-gray-200 font-bold">{{ $nm_semester }}</span> | 
                            Tahun Pelajaran: <span class="text-gray-800 dark:text-gray-200 font-bold">{{ $thn_pelajaran }}</span> | 
                            Wali Asuh/Kelompok: <span class="text-gray-800 dark:text-gray-200 font-bold">{{ $nm_kelas }}</span>
                        </p>
                    </div>
                    
                    {{-- Tombol Cetak / Unduh Excel Berbantuan Parameter URL Segmen --}}
                    <a href="{{ url('raport_boarding/leger/download_leger_nilai/'.$nm_kelas.'/'.$thn.'/'.$id_kat_ujian.'/'.str_replace(' ', '-', $nm_semester)) }}" 
                       target="_blank" 
                       class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Download Cetak Leger
                    </a>
                </div>

                {{-- Kontainer Scroll Melebar Kepinggir Penuh --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 w-full shadow-sm">
                    <table class="w-full border-collapse text-left text-xs text-gray-600 dark:text-gray-400 table-auto">
                        
                        {{-- Pengaturan Lebar Kepala Kolom --}}
                        <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center uppercase tracking-wider">
                            <tr>
                                <th rowspan="2" class="px-3 py-4 w-12 border-r border-gray-200 dark:border-gray-800">No</th>
                                <th rowspan="2" class="px-4 py-4 w-52 text-left border-r border-gray-200 dark:border-gray-800">Nama Lengkap</th>
                                <th rowspan="2" class="px-4 py-4 w-32 border-r border-gray-200 dark:border-gray-800">NIS</th>
                                
                                {{-- Judul Mapel Dinamis --}}
                                <th colspan="{{ count($urutan_mapel) }}" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-blue-50/50 dark:bg-blue-950/20 text-blue-900 dark:text-blue-300">Nilai Akademik Al-Qur'an & Kitab</th>
                                
                                <th rowspan="2" class="px-3 py-4 w-24 border-r border-gray-200 dark:border-gray-800">Jumlah</th>
                                <th rowspan="2" class="px-3 py-4 w-24 border-r border-gray-200 dark:border-gray-800">Rata2</th>
                                
                                {{-- Header Bulan Amaliah Yaumiyah --}}
                                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                                    @php 
                                        $monthNum = (int) date('m', strtotime('+'.$tgl.' month', strtotime($bln_awal))); // Di-cast ke (int)
                                        $namaBulan = \Carbon\Carbon::create()->month($monthNum)->translatedFormat('F');
                                    @endphp
                                    <th colspan="{{ count($ar_d) }}" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-amber-50/40 dark:bg-amber-950/10 text-amber-800 dark:text-amber-400">{{ $namaBulan }}</th>
                                @endfor
                                
                                <th colspan="2" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-indigo-50/50 text-indigo-900">Hafalan Sblmnya</th>
                                <th colspan="2" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-purple-50/50 text-purple-900">Hafalan Smt Ini</th>
                                
                                @if(count($hafalan) != 0)
                                    <th colspan="{{ count($hafalan) * 6 }}" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-emerald-50 text-emerald-900">Capaian Tasmi</th>
                                @endif
                                
                                <th colspan="4" class="px-4 py-2 border-b border-r border-gray-200 dark:border-gray-800 bg-rose-50 text-rose-900">Kehadiran (Absensi)</th>
                                <th rowspan="2" class="px-6 py-4 w-64 text-left">Catatan Wali Asuh</th>
                            </tr>
                            <tr class="bg-gray-100 dark:bg-gray-800/60 text-[10px] border-b border-gray-200 dark:border-gray-800">
                                {{-- Sub-Header Nilai Mapel --}}
                                @foreach ($urutan_mapel as $m)
                                    <th class="px-2 py-2 w-20 border-r border-gray-200 dark:border-gray-800">{{ $m->mapel }}</th>
                                @endforeach
                                
                                {{-- Sub-Header Indikator MY bulanan --}}
                                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                                    @foreach ($ar as $indikator)
                                        <th class="px-2 py-2 w-16 border-r border-gray-200 dark:border-gray-800 font-medium text-[9px]">{{ $indikator }}</th>
                                    @endforeach
                                @endfor
                                
                                {{-- Sub-Header Capaian Qur'an --}}
                                <th class="px-2 py-2 w-32 border-r border-gray-200 dark:border-gray-800">Capaian</th>
                                <th class="px-2 py-2 w-20 border-r border-gray-200 dark:border-gray-800">Hal</th>
                                <th class="px-2 py-2 w-32 border-r border-gray-200 dark:border-gray-800">Capaian</th>
                                <th class="px-2 py-2 w-20 border-r border-gray-200 dark:border-gray-800">Hal</th>
                                
                                {{-- Sub-Header Tasmi --}}
                                @for ($i = 0; $i < count($hafalan); $i++)
                                    <th class="px-2 py-2 w-12 border-r border-gray-200 text-emerald-800">Juz</th>
                                    <th class="px-2 py-2 w-14 border-r border-gray-200 text-emerald-800">Lancar</th>
                                    <th class="px-2 py-2 w-14 border-r border-gray-200 text-emerald-800">Tajwid</th>
                                    <th class="px-2 py-2 w-12 border-r border-gray-200 text-emerald-800">Adab</th>
                                    <th class="px-2 py-2 w-14 border-r border-gray-200 text-emerald-800">Rata2</th>
                                    <th class="px-2 py-2 w-14 border-r border-gray-200 text-emerald-800">Pred</th>
                                @endfor
                                
                                {{-- Sub-Header Kehadiran --}}
                                <th class="px-2 py-2 w-14 border-r border-gray-200 text-rose-800">Hadir</th>
                                <th class="px-2 py-2 w-12 border-r border-gray-200 text-rose-800">Sakit</th>
                                <th class="px-2 py-2 w-12 border-r border-gray-200 text-rose-800">Izin</th>
                                <th class="px-2 py-2 w-14 border-r border-gray-200 text-rose-800">Alpa</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent text-center font-medium">
                            @foreach ($tampilsiswa as $s)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-3 py-3 border-r border-gray-200 dark:border-gray-800 text-gray-900 dark:text-white font-bold">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-left font-bold text-gray-900 dark:text-white uppercase text-[11px] border-r border-gray-200 dark:border-gray-800">{{ $s->nama_lengkap }}</td>
                                    <td class="px-4 py-3 font-mono text-gray-700 dark:text-gray-300 tracking-wider border-r border-gray-200 dark:border-gray-800">{{ $s->nis }}</td>
                                    
                                    {{-- Loop Nilai Mapel Akademik --}}
                                    @php $t_nilai_na = 0; @endphp
                                    @foreach ($urutan_mapel as $u)
                                        @php 
                                            $score = $p_angka[$s->id_siswa][$u->id_mapel] ?? 0;
                                            $t_nilai_na += $score;
                                        @endphp
                                        <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 font-semibold">{{ $score }}</td>
                                    @endforeach
                                    
                                    {{-- Kalkulasi Total & Rata-rata --}}
                                    @php $countMapel = count($urutan_mapel) > 0 ? count($urutan_mapel) : 1; @endphp
                                    <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 bg-blue-50/20 font-bold text-blue-600">{{ $t_nilai_na }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 bg-blue-50/20 font-bold text-blue-600">{{ number_format($t_nilai_na / $countMapel, 1) }}</td>
                                    
                                    {{-- Loop Nilai Ibadah Amaliah Yaumiyah (MY) --}}
                                    @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                                        @php $periode = date('Y-m', strtotime('+'.$tgl.' month', strtotime($bln_awal))); @endphp
                                        @foreach ($ar_d as $dtmy)
                                            <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 font-semibold text-amber-600">
                                                {{ $my[$periode][$dtmy][0]->jml ?? 0 }}
                                            </td>
                                        @endforeach
                                    @endfor
                                    
                                    {{-- Hafalan Al-Qur'an Kolektif --}}
                                    <td class="px-2 py-3 text-left text-[10px] border-r border-gray-200 dark:border-gray-800">{{ $hafalan[0]->capaian_sebelum ?? '-' }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 font-semibold">{{ $hafalan[0]->jml_sebelum ?? 0 }}</td>
                                    <td class="px-2 py-3 text-left text-[10px] border-r border-gray-200 dark:border-gray-800">{{ $hafalan[0]->capaian_smt ?? '-' }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 dark:border-gray-800 font-semibold">{{ $hafalan[0]->jml_smt ?? 0 }}</td>
                                    
                                    {{-- Capaian Nilai Tasmi --}}
                                    @foreach ($hafalan as $h)
                                        @php $t_hafal = (($h->kelancaran ?? 0) + ($h->tajwid ?? 0) + ($h->adab ?? 0)) / 3; @endphp
                                        <td class="px-2 py-3 border-r border-gray-200 text-emerald-700 font-bold">{{ $h->juz ?? '-' }}</td>
                                        <td class="px-2 py-3 border-r border-gray-200">{{ $h->kelancaran ?? 0 }}</td>
                                        <td class="px-2 py-3 border-r border-gray-200">{{ $h->tajwid ?? 0 }}</td>
                                        <td class="px-2 py-3 border-r border-gray-200">{{ $h->adab ?? 0 }}</td>
                                        <td class="px-2 py-3 border-r border-gray-200 font-bold text-emerald-600">{{ number_format($t_hafal, 1) }}</td>
                                        <td class="px-2 py-3 border-r border-gray-200 text-[10px] font-bold">
                                            {{ $t_hafal >= 90 ? 'A' : ($t_hafal >= 80 ? 'B' : ($t_hafal >= 70 ? 'C' : 'D')) }}
                                        </td>
                                    @endforeach
                                    
                                    {{-- Rekap Absensi Rekor --}}
                                    <td class="px-2 py-3 border-r border-gray-200 text-rose-600 font-semibold">{{ $absensi[0]->hadir ?? 0 }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 text-rose-600 font-semibold">{{ $absensi[0]->sakit ?? 0 }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 text-rose-600 font-semibold">{{ $absensi[0]->izin ?? 0 }}</td>
                                    <td class="px-2 py-3 border-r border-gray-200 text-rose-600 font-semibold">{{ $absensi[0]->tk ?? 0 }}</td>
                                    
                                    {{-- Catatan Wali --}}
                                    <td class="px-4 py-3 text-left text-[11px] text-gray-600 dark:text-gray-400 whitespace-normal break-words">{{ $catatan[0]->catatan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    /**
     * Engine Pemanggilan Anggota Rombel Halaqah via Fetch API
     */
    function cekKelompokHalaqah(elementId, targetContainerId) {
        const selectElement = document.getElementById(elementId);
        const targetContainer = document.getElementById(targetContainerId);
        
        if (!selectElement || !targetContainer) return;
        const key = selectElement.value;
        if (!key) return;

        const targetUrl = `{{ route('raport_boarding.absensi.cek_siswa') }}?kelas=${encodeURIComponent(key)}&id=${encodeURIComponent(elementId)}`;

        fetch(targetUrl, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            targetContainer.innerHTML = html;
        });
    }
</script>
@endpush