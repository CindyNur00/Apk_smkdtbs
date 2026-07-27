<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Belajar - {{ $nm_siswa ?? 'Santri' }}</title>
    <style>
        .borr {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 5px;
            color: black;
            font-family: Times, serif;
            font-size: 80%;
            margin: 0px;
        }
        .borr1 {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 2px;
            color: black;
            font-family: Times, serif;
            font-size: 65%;
            margin: 0px;
        }
        .borr2 {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 2px;
            color: black;
            font-family: Times, serif;
            font-size: 80%;
            margin: 0px;
        }
        .page_break { 
            page-break-before: always; 
        }
        body {  
            margin: 0px;
            padding: 0px;
            font-family: Times, serif;
            font-size: 80%; 
        }  
        td {
            font-family: Times, serif;
            font-size: 80%;
            vertical-align: top;
        }
        table {
            border-collapse: collapse;  
        }
    </style>
</head>
<body>

    @if(isset($urutan_mapel) && count($urutan_mapel) > 0)
        {{-- KOP SURAT --}}
        <img src="{{ public_path('images/kopsurat/Header_Raport.png') }}" style="width: 98%; height: auto;" alt="Kop Surat"><br><br>
        
        <table width="100%">
            <tr>
                <td colspan="7" align="center" style="font-size: 17px;"><b>LAPORAN HASIL BELAJAR SANTRI</b></td>
            </tr>
            <tr>
                <td colspan="7"><br></td>
            </tr>
            <tr>
                <td width="21%"><b>Nama Santri </b></td>
                <td width="1%" align="center"><b>:</b></td>
                <td width="40%"><b>
                    @php
                        $ex = explode(" ", $nm_siswa ?? '');
                        $fName = ($ex[0] ?? '') . " " . ($ex[1] ?? '') . " " . ($ex[2] ?? '');
                        if(isset($ex[3])) {
                            $fName .= " " . substr($ex[3], 0, 1) . ".";
                        }
                        echo strtoupper(trim($fName));
                    @endphp
                </b></td>
                <td width="4%"></td>        
                <td width="21%"><b>Program Keahlian</b></td>
                <td width="1%" align="center"><b>:</b></td>
                <td width="38%"><b>{{ $program_keahlian ?? '-' }}</b></td>
            </tr>
            <tr>
                <td><b>Nomor Induk Siswa</b></td>
                <td align="center"><b>:</b></td>
                <td><b>{{ $nis ?? '-' }}</b></td>
                <td></td>
                <td><b>Kompetensi Keahlian</b></td>
                <td align="center"><b>:</b></td>
                <td><b>{{ $kompetensi_keahlian ?? '-' }}</b></td>
            </tr>   
            <tr>
                <td><b>Kelas/Semester</b></td>
                <td align="center"><b>:</b></td>
                <td><b>{{ ($nm_kelas ?? '-') . '/' . ($semester_nama ?? $semester ?? '-') }}</b></td>
                <td></td>
                <td><b>Tahun Pelajaran</b></td>
                <td align="center"><b>:</b></td>
                <td><b>{{ $thn_pelajaran ?? '-' }}</b></td>
            </tr>   
        </table>
        <br>

        {{-- BAGIAN A: NILAI HASIL BELAJAR --}}
        <b>A. Nilai Hasil Belajar</b> <br>
        <table width="100%" class="borr">
            <thead>
                <tr>
                    <td rowspan="2" align="center" class="borr" width="5%"><b>No</b></td>
                    <td rowspan="2" align="center" class="borr" width="35%"><b>Mata Pelajaran</b></td>
                    <td rowspan="2" align="center" class="borr" width="10%"><b>KKM *)</b></td>
                    <td colspan="3" align="center" class="borr" width="50%"><b>Nilai</b></td>
                </tr>
                <tr>
                    <td align="center" class="borr" width="10%"><b>Angka</b></td>
                    <td align="center" class="borr" width="30%"><b>Huruf</b></td>
                    <td align="center" class="borr" width="10%"><b>Predikat</b></td>
                </tr>
            </thead>
            <tbody>
            @php 
                $no_a = 1; 
                $t_p = 0;
                $t_k = 0;
                $r_tp = 0;
            @endphp
            @foreach ($urutan_mapel as $u) 
                @php
                    $nilaiAngka = $p_angka[$u->id_mapel] ?? 0;
                    $nilaiKkm = $kkm[$u->id_mapel] ?? 80;

                    if($nilaiAngka == 0){
                        $predikat = "";
                    } else if($nilaiAngka > $nilaiKkm){
                        $predikat = "Terlampaui";
                    } else if($nilaiAngka == $nilaiKkm){
                        $predikat = "Tuntas";
                    } else {
                        $predikat = "Belum Tuntas";
                    }
                @endphp
                <tr>
                    <td align="center" class="borr">{{ $no_a++ }}</td>
                    <td class="borr">{{ $u->mapel }}</td>
                    <td class="borr" align="center">{{ $nilaiKkm }}</td>
                    <td class="borr" align="center">{{ number_format($nilaiAngka) }}</td>
                    <td class="borr" align="center">{{ number_format($nilaiAngka) }}</td>
                    <td class="borr" align="center">{{ $predikat }}</td>
                </tr>
                @php 
                    $t_p += $nilaiAngka;
                    $t_k += $k_angka[$u->id_mapel] ?? 0;
                @endphp
            @endforeach 
            
            @php 
                $r_tp = count($urutan_mapel) > 0 ? $t_p / count($urutan_mapel) : 0;
            @endphp
                <tr>
                    <td colspan="3" align="center" class="borr"><b>Jumlah Nilai</b></td>
                    <td align="center" class="borr"><b>{{ number_format($t_p) }}</b></td>
                    <td colspan="2" class="borr"></td>
                </tr>
                <tr>
                    <td colspan="3" align="center" class="borr"><b>Rata-Rata</b></td>
                    <td align="center" class="borr"><b>{{ number_format($r_tp, 2) }}</b></td>
                    <td colspan="2" class="borr"></td>
                </tr>
            </tbody>
        </table>
        <br><br>

        {{-- BAGIAN B: MUTABAAH YAUMIYAH --}}
        <b>B. Mutabaah Yaumiyah </b>
        <table width="100%" class="borr">
            <tr>
                <td align="center" class="borr"><b>No</b></td>
                <td align="center" class="borr"><b>Jenis Kegiatan</b></td>
                @php $jml = []; @endphp
                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                    @php 
                        $periodeBulan = date('m', strtotime('+'.$tgl.' month', strtotime($bln_awal)));
                    @endphp
                    <td align="center" class="borr"><b>{{ \Carbon\Carbon::create()->month((int)$periodeBulan)->translatedFormat('F') }}</b></td>
                @endfor
                <td align="center" class="borr"><b>Rata-rata</b></td>
            </tr>
            @php $no = 1; @endphp
            @foreach ($ar_d as $index => $dtmy)
                <tr>
                    <td align="center" class="borr">{{ $no++ }}</td>
                    <td class="borr">{{ $ar[$index] ?? '-' }}</td>
                    @php $t_nilai = 0; @endphp
                    @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                        @php 
                            $periodeKey = date('Y-m', strtotime('+'.$tgl.' month', strtotime($bln_awal)));
                            $scoreJml = $my[$periodeKey][$dtmy][0]->jml ?? 0;
                        @endphp
                        <td align="center" class="borr">{{ number_format($scoreJml) }}</td>
                        @php 
                            if ($scoreJml != ""){
                                $t_nilai += $scoreJml;
                                $jml[$periodeKey] = ($jml[$periodeKey] ?? 0) + $scoreJml;
                            }
                        @endphp
                    @endfor
                    @php $rata_rata = ($selisih + 1 > 0) ? ($t_nilai / ($selisih + 1)) : 0; @endphp
                    <td align="center" class="borr">{{ number_format($rata_rata, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td align="center" class="borr" colspan="2"><b>Rata-Rata</b></td>
                @for ($tgl = 0; $tgl <= $selisih; $tgl++)
                    @php 
                        $periodeKey = date('Y-m', strtotime('+'.$tgl.' month', strtotime($bln_awal)));
                        $totalBulan = $jml[$periodeKey] ?? 0;
                        $rata_b = count($ar_d) > 0 ? ($totalBulan / count($ar_d)) : 0;
                    @endphp
                    <td align="center" class="borr"><b>{{ number_format($rata_b, 2) }}</b></td>
                @endfor
                <td class="borr"></td>
            </tr>
        </table>

        <div class="page_break"></div> 

        {{-- BAGIAN C: CAPAIAN HAFALAN --}}
        <b>C. Capaian Hafalan</b><br>
        <table width="100%" class="borr">
            <tr>
                <td align="center" class="borr"><b>Hafalan Sebelumnya</b></td>
                <td align="center" class="borr"><b>Jumlah Halaman</b></td>
            </tr>
            <tr>
                <td align="center" class="borr">
                    @php 
                        $lastHafalan = count($hafalan2 ?? []) > 0 ? end($hafalan2) : null;
                        $capSebelum = ($hafalan[0]->capaian_sebelum ?? '-') . " sampai " . ($lastHafalan->capaian_sebelum ?? '-');
                        $capSmt = ($hafalan[0]->capaian_smt ?? '-') . " sampai " . ($lastHafalan->capaian_smt ?? '-');
                    @endphp
                    {{ $capSebelum }}
                </td>
                <td align="center" class="borr">{{ $hafalan[0]->jml_sebelum ?? 0 }}</td>
            </tr>
            <tr>
                <td align="center" class="borr"><b>Capaian Halaman Semester ini</b></td>
                <td align="center" class="borr"><b>Jumlah Halaman</b></td>
            </tr>
            <tr>
                <td align="center" class="borr">{{ $capSmt }}</td>
                <td align="center" class="borr">{{ $hafalan2[0]->jml_smt ?? ($hafalan[0]->jml_smt ?? 0) }}</td>
            </tr>
        </table>
        <br>

        <table width="100%" class="borr">
            <tr>
                <td align="center" class="borr" rowspan="2"><b>No</b></td>
                <td align="center" class="borr" rowspan="2"><b>Materi</b></td>
                <td align="center" class="borr" colspan="{{ count($hafalan) > 0 ? count($hafalan) : 1 }}"><b>Nilai</b></td>
            </tr>
            <tr>
                @forelse ($hafalan as $h)
                    <td align="center" class="borr"><b>{{ $h->juz }}</b></td>
                @empty
                    <td align="center" class="borr"><b>-</b></td>
                @endforelse
            </tr>
            <tr>
                <td align="center" class="borr">1</td>
                <td align="center" class="borr">Kelancaran</td>
                @forelse ($hafalan as $h)
                    <td align="center" class="borr">{{ $h->kelancaran }}</td>
                @empty
                    <td align="center" class="borr"></td>
                @endforelse
            </tr>
            <tr>
                <td align="center" class="borr">2</td>
                <td align="center" class="borr">Tajwid</td>
                @forelse ($hafalan as $h)
                    <td align="center" class="borr">{{ $h->tajwid }}</td>
                @empty
                    <td align="center" class="borr"></td>
                @endforelse
            </tr>
            <tr>
                <td align="center" class="borr">3</td>
                <td align="center" class="borr">Adab</td>
                @forelse ($hafalan as $h)
                    <td align="center" class="borr">{{ $h->adab }}</td>
                @empty
                    <td align="center" class="borr"></td>
                @endforelse
            </tr>
            <tr>
                <td align="center" class="borr" colspan="2"><b>Rata-rata</b></td>
                @forelse ($hafalan as $h)
                    @php $rata = (($h->kelancaran + $h->tajwid + $h->adab) / 3); @endphp
                    <td align="center" class="borr"><b>{{ number_format($rata, 2) }}</b></td>
                @empty
                    <td align="center" class="borr"></td>
                @endforelse
            </tr>
            <tr>
                <td align="center" class="borr" colspan="2"><b>Predikat</b></td>
                @forelse ($hafalan as $h)
                    @php 
                        $rata = (($h->kelancaran + $h->tajwid + $h->adab) / 3);
                        if ($rata <= 75){
                            $pred = "Naqish";
                        } else if ($rata > 75 && $rata <= 85){
                            $pred = "Maqbul";
                        } else if ($rata > 85 && $rata <= 90){
                            $pred = "Jayyid Jiddan";
                        } else {
                            $pred = "Mumtaz";
                        } 
                    @endphp
                    <td align="center" class="borr"><b>{{ $pred }}</b></td>
                @empty
                    <td align="center" class="borr"></td>
                @endforelse
            </tr>
        </table>
        <br><br>

        {{-- BAGIAN D: PRESENSI KEHADIRAN --}}
        <table style="width: 50%; margin-top: 5px;" class="borr">
            <tr>
                <td class="borr" colspan="3" align="center"><b>Halaqah</b></td>
            </tr> 
            <tr>
                <td style="width: 5%;" class="borr" align="center">1</td>
                <td style="width: 30%;" class="borr">Hadir</td>
                <td style="width: 10%;" class="borr" align="center">{{ $absensi->hadir ?? 0 }}</td>
            </tr>
            <tr>
                <td class="borr" align="center">2</td>
                <td class="borr">Sakit</td>
                <td class="borr" align="center">{{ $absensi->sakit ?? 0 }}</td>
            </tr>
            <tr>
                <td class="borr" align="center">3</td>
                <td class="borr">Izin</td>
                <td class="borr" align="center">{{ $absensi->izin ?? 0 }}</td>
            </tr>
            <tr>
                <td class="borr" align="center">4</td>
                <td class="borr">Tanpa Keterangan</td>
                <td class="borr" align="center">{{ $absensi->tk ?? 0 }}</td>
            </tr>
        </table>

        {{-- BAGIAN E: CATATAN MUSYRIF/AH --}}
        <b>E. Catatan Musyrif/ah</b><br>
        <table style="width: 100%; margin-top: 5px;" class="borr">
            <tr>
                <td class="borr" colspan="3" align="center"><b>Catatan Musyrif/ah</b></td>
            </tr> 
            <tr>
                <td class="borr" colspan="3" style="text-align: justify; padding-bottom: 20px;">
                    {{ $catatan->catatan ?? '-' }}
                </td>
            </tr> 
        </table>

        {{-- SKALA PENILAIAN --}}
        <table width="100%" class="borr">
            <tr>
                <td width="45%">91-95 : Mumtaz (Istimewa)</td>
                <td width="10%"></td>
                <td width="45%">75-85 : Maqbul (Cukup)</td>
            </tr> 
            <tr>
                <td>86-90 : Jayyid Jiddan (Baik Sekali)</td>
                <td></td>
                <td>0-75 &nbsp;&nbsp;: Naqish (Kurang)</td>
            </tr> 
        </table>
        
        <br>
        
        {{-- TANDA TANGAN --}}
        <table width="100%">
            <tr>
                <td colspan="4" width="70%"></td>
                <td width="30%"><b>Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</b></td>
            </tr>
            <tr>
                <td width="28%"><b>Orangtua/Wali **)</b></td>
                <td width="2%"></td>
                <td width="40%"><b>Wali Asuh</b></td>
                <td width="2%"></td>
                <td width="33%"><b>Kepala Sekolah</b></td>
            </tr>
            <tr>
                <td colspan="5"><br><br><br><br></td>
            </tr>
            <tr>
                <td><b><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b></td>
                <td></td>
                <td><b><u>{{ $nm_walikelas ?? '-' }}</u></b></td>
                <td></td>
                <td><b><u>{{ $nm_kepsek ?? '-' }}</u></b></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><b>NIK. {{ $nrp_wakel ?? '-' }}</b></td>
                <td></td>
                <td><b>NIK. {{ $nrp_kepsek ?? '-' }}</b></td>
            </tr>
        </table>
    @else
        <div style="padding: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
            Maaf Urutan Mapel belum disetting. Silahkan setting terlebih dahulu !!!
        </div>
    @endif

</body>
</html>