<div style="width: 100%;">
    <table>
        <tr>
            <td colspan="15"><b><h2>LEGER NILAI BOARDING SANTRI</h2></b></td>
        </tr>
        <tr>
            <td style="width: 15%;"><b>Kelas / Semester</b></td>
            <td style="width: 3%;"><b>:</b></td>
            <td style="width: 15%;"><b>{{ $nm_kelas . '/' . $nm_semester }}</b></td>
            <td style="width: 14%;"></td>
            <td style="width: 15%;" colspan="4"><b>Program Keahlian</b></td>
            <td style="width: 3%;"><b>:</b></td>
            <td style="width: 20%;" colspan="6"><b>{{ $program_keahlian ?? '-' }}</b></td>
        </tr>
        <tr>
            <td><b>Tahun Pelajaran</b></td>
            <td><b>:</b></td>
            <td><b>{{ $thn_pelajaran ?? '-' }}</b></td>
            <td></td>
            <td colspan="4"><b>Kompetensi Keahlian</b></td>
            <td><b>:</b></td>
            <td colspan="6"><b>{{ $kompetensi_keahlian ?? '-' }}</b></td>
        </tr>
        <tr>
            <td><b>Wali Kelas / Musyrif</b></td>
            <td><b>:</b></td>
            <td><b>{{ $nm_walikelas ?? '-' }}</b></td>
            <td colspan="5"></td>
        </tr>
    </table>
    <br>

    <table border="1" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background-color: #e5e7eb; font-weight: bold; text-align: center;">
                <th rowspan="2" style="vertical-align: middle;">No</th>
                <th rowspan="2" style="vertical-align: middle;">Nama Santri</th>
                <th rowspan="2" style="vertical-align: middle;">NIS</th>
                
                {{-- Loop Header Mata Pelajaran --}}
                @foreach ($urutan_mapel as $m)
                    <th style="vertical-align: middle;">{{ $m->mapel }}</th>
                @endforeach
                
                <th rowspan="2" style="vertical-align: middle;">Jumlah Nilai</th>
                <th rowspan="2" style="vertical-align: middle;">Rata-rata</th>
                
                {{-- Loop Header Bulan Mutabaah Yaumiyah --}}
                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                    @php 
                        $periodeNum = (int) date('m', strtotime('+'.$tgl.' month', strtotime($bln_awal))); 
                        $namaBulan = \Carbon\Carbon::create()->month($periodeNum)->translatedFormat('F');
                    @endphp
                    <th align="center" style="background-color: #f3f4f6;" colspan="{{ count($ar_d) }}">
                        <b>{{ $namaBulan }}</b>
                    </th>
                @endfor

                <th colspan="2" style="background-color: #fdf2e9;">Capaian Hafalan Sebelumnya</th>
                <th colspan="2" style="background-color: #fdf2e9;">Capaian Hafalan Semester Ini</th>
                
                @if(isset($hafalan) && count($hafalan) > 0)
                    <th colspan="{{ count($hafalan) * 6 }}" style="background-color: #ecfdf5;">Capaian Tasmi</th>
                @endif
                
                <th colspan="4" style="background-color: #f0fdf4;">Kehadiran / Presensi</th>
                <th rowspan="2" style="vertical-align: middle;">Catatan Evaluasi Musyrif</th>
            </tr>
            <tr style="background-color: #f3f4f6; font-weight: bold; text-align: center;">
                {{-- Sub-header Nilai Angka Mapel --}}
                @foreach ($urutan_mapel as $m)
                    <th>Angka</th>
                @endforeach
                
                {{-- Sub-header Indikator Ibadah Per Bulan --}}
                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                    @foreach ($ar_d as $itemD)
                        <th>{{ $itemD }}</th>
                    @endforeach
                @endfor
                
                {{-- Sub-header Komponen Tahfidz --}}
                <th style="background-color: #fff7ed;">Hafalan Al-Qur'an</th>
                <th style="background-color: #fff7ed;">Jumlah (Hlm)</th>
                <th style="background-color: #fff7ed;">Hafalan Al-Qur'an</th>
                <th style="background-color: #fff7ed;">Jumlah (Hlm)</th>
                
                {{-- Sub-header Tasmi Juz --}}
                @if(isset($hafalan))
                    @foreach ($hafalan as $h)
                        <th>Juz</th>
                        <th>Kelancaran</th>
                        <th>Tajwid</th>
                        <th>Adab</th>
                        <th>Rata-Rata</th>
                        <th>Predikat</th>
                    @endforeach
                @endif
                
                {{-- Sub-header Presensi --}}
                <th>Hadir</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alpa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tampilsiswa as $key => $s)
                @php
                    $t_nilai_na = 0;
                    foreach ($urutan_mapel as $u) {
                        $t_nilai_na += $p_angka[$s->id_siswa][$u->id_mapel] ?? 0;
                    }
                    $countMapel = count($urutan_mapel) > 0 ? count($urutan_mapel) : 1;
                    $rata_n = $t_nilai_na / $countMapel;
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-transform: uppercase;">{{ $s->nama_lengkap }}</td>
                    <td style="text-align: center; mso-number-format:'\@';">{{ $s->nis }}</td>
                    
                    {{-- Output Nilai Mapel Santri --}}
                    @foreach ($urutan_mapel as $u)
                        @php $scoreMapel = $p_angka[$s->id_siswa][$u->id_mapel] ?? 0; @endphp
                        <td style="text-align: center;">{{ number_format($scoreMapel) }}</td>
                    @endforeach
                    
                    <td style="text-align: center; font-weight: bold;">{{ number_format($t_nilai_na) }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ number_format($rata_n, 2) }}</td>
                    
                    {{-- Output Nilai Mutabaah Yaumiyah Bulanan --}}
                    @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                        @php 
                            $periode = date('Y-m', strtotime('+'.$tgl.' month', strtotime($bln_awal)));
                        @endphp
                        @foreach ($ar_d as $dtmy)
                            @php 
                                $scoreMY = $my[$periode][$dtmy][$key]->jml ?? 0;
                            @endphp
                            <td style="text-align: center;">{{ number_format($scoreMY) }}</td>
                        @endforeach
                    @endfor
                    
                    {{-- Komponen Rekap Riwayat Tahfidz Qur'an --}}
                    <td>{{ $hafalan[0]->capaian_sebelum ?? '-' }}</td>
                    <td style="text-align: center;">{{ $hafalan[0]->jml_sebelum ?? 0 }}</td>
                    <td>{{ $hafalan[0]->capaian_smt ?? '-' }}</td>
                    <td style="text-align: center;">{{ $hafalan[0]->jml_smt ?? 0 }}</td>
                    
                    {{-- Matriks Loop Tasmi --}}
                    @if(isset($hafalan))
                        @foreach ($hafalan as $h)
                            @php $t_hafal = (($h->kelancaran ?? 0) + ($h->tajwid ?? 0) + ($h->adab ?? 0)) / 3; @endphp
                            <td style="text-align: center;">{{ $h->juz ?? '-' }}</td>
                            <td style="text-align: center;">{{ $h->kelancaran ?? 0 }}</td>
                            <td style="text-align: center;">{{ $h->tajwid ?? 0 }}</td>
                            <td style="text-align: center;">{{ $h->adab ?? 0 }}</td>
                            <td style="text-align: center; font-weight: bold;">{{ number_format($t_hafal, 2) }}</td>
                            <td style="text-align: center; font-size: 10px;">
                                @if($t_hafal <= 75) Naqish
                                @elseif($t_hafal <= 85) Maqbul
                                @elseif($t_hafal <= 90) Jayyid Jiddan
                                @else Mumtaz @endif
                            </td>
                        @endforeach
                    @endif
                    
                    {{-- Rekapitulasi Presensi Kehadiran --}}
                    <td style="text-align: center;">{{ $absensi[0]->hadir ?? 0 }}</td>
                    <td style="text-align: center; color: #d97706;">{{ $absensi[0]->sakit ?? 0 }}</td>
                    <td style="text-align: center; color: #2563eb;">{{ $absensi[0]->izin ?? 0 }}</td>
                    <td style="text-align: center; color: #dc2626;">{{ $absensi[0]->tk ?? 0 }}</td>
                    
                    {{-- Catatan Karakter --}}
                    <td style="font-style: italic;">"{{ $catatan[0]->catatan ?? '-' }}"</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>