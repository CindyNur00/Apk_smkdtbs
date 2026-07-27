<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor P5 - {{ $nm_siswa ?? 'Santri' }}</title>
    <style>
        .borr {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 5px;
            padding-top: 0px;
            color: black;
            font-family: Times, serif;
            font-size: 70%;
            margin: 0px;
        }
        .borr1 {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 2px;
            padding-top: 0px;
            color: black;
            font-family: Times, serif;
            font-size: 60%;
            margin: 0px;
        }
        .borr2 {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 2px;
            padding-top: 0px;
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
            padding-top: 0px;
            padding-bottom: -10px;
            padding-left: 0px;
            padding-right: 0px;    
        }  
        td {
            font-family: Times, serif;
            font-size: 90%;
        }
        .content {
            page-break-before: auto;
            page-break-inside: auto;
        }
        .table-container {
            page-break-before: auto;
            page-break-inside: auto;
        }
        #footer {
            font-size: 20%;
            position: fixed;
            width: 100%;
            bottom: 0;
            left: 0;
            right: 0;
        }
        .garis-atas {
            border-top: 1px solid #000;
        }
        .page-number:before {
            font-weight: bold;
            content: "Halaman " counter(page);
        }
    </style>
</head>
<body>

    <table width="100%">
        <tr>
            <td colspan="7" align="center" style="font-size: 20px;"><b>RAPOR PROJEK PENGUATAN PROFIL PELAJAR PANCASILA</b></td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 7px;"><br></td>
        </tr>
        <tr>
            <td width="20%">Nama Siswa</td>
            <td width="1%" align="center">:</td>
            <td width="44%">
                @php
                    $ex = explode(" ", $nm_siswa ?? '');
                    $formattedName = ($ex[0] ?? '') . " " . ($ex[1] ?? '') . " " . ($ex[2] ?? '') . " " . (isset($ex[3]) ? substr($ex[3], 0, 1) . "." : '');
                @endphp
                {{ trim($formattedName) }}
            </td>
            <td width="3%"></td>
            <td width="20%">Kelas</td>
            <td width="1%" align="center">:</td>
            <td width="35%">{{ $ket ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td align="center">:</td>
            <td>{{ ($nis ?? '-') . "/20272025" }}</td>
            <td></td>
            <td>Fase</td>
            <td align="center">:</td>
            <td>{{ $fase ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Sekolah</td>
            <td align="center">:</td>
            <td>SMK Daarut Tauhiid Boarding School</td>
            <td></td>
            <td>Tahun Pelajaran</td>
            <td align="center">:</td>
            <td>{{ $thn_pelajaran ?? '-' }}</td>
        </tr>
        <tr><td colspan="7" align="center"><hr></td></tr>
        <tr>
            <td colspan="7" align="justify">
                @php $no = 1; @endphp
                @foreach ($projek as $p)
                    <b>Projek {{ $no++ }} | {{ $p->projek }}</b><br>{!! $p->deskripsi !!}<br><br><br>
                @endforeach
            </td>
        </tr>
    </table>

    <div id="footer">
        <div class="garis-atas"></div>
        <table width="100%">
            <tr>
                <td align="left" width="40%" style="font-size:10px;"><b>{{ ($nm_kelas ?? '') . " | " . ($nm_siswa ?? '') . " | " . ($nis ?? '') }}</b></td>
                <td align="right" width="40%"></td>
                <td align="center" class="page-number" width="20%" style="font-size:10px;"></td>
            </tr>
        </table>
    </div>

    <div class="page_break"></div>

    <table width="100%">
        <tr>
            <td width="20%">Nama Siswa</td>
            <td width="1%" align="center">:</td>
            <td width="44%">{{ trim($formattedName) }}</td>
            <td width="3%"></td>
            <td width="20%">Kelas</td>
            <td width="1%" align="center">:</td>
            <td width="35%">{{ $ket ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td align="center">:</td>
            <td>{{ ($nis ?? '-') . "/20272025" }}</td>
            <td></td>
            <td>Fase</td>
            <td align="center">:</td>
            <td>{{ $fase ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Sekolah</td>
            <td align="center">:</td>
            <td>SMK Daarut Tauhiid Boarding School</td>
            <td></td>
            <td>Tahun Pelajaran</td>
            <td align="center">:</td>
            <td>{{ $thn_pelajaran ?? '-' }}</td>
        </tr>
        <tr><td colspan="7" align="center"><hr></td></tr>
    </table>

    <table class="borr" width="100%" border="1">
        @php $no = 1; @endphp
        @foreach ($projek as $p)
            <tr>
                <td width="50%" style="font-size: 14px;"><b>{{ $no++ . " " . $p->projek }}</b></td>
                @foreach ($kriteria as $k)
                    <td align="center" style="font-size: 14px;"><b>{{ $k->kriteria }}</b></td>
                @endforeach
            </tr>
            @foreach ($tema[$p->id_projek] as $t)
                <tr>
                    <td colspan="{{ count($kriteria) + 1 }}" style="background-color: #c8c8c8; font-size: 14px;">{{ $t->tema }}</td>
                </tr>
                @foreach ($subtema[$t->id_tema] as $s)
                    <tr>
                        <td style="font-size: 12px;">
                            <table width="100%">
                                <tr>
                                    <td width="8%" valign="top" style="font-size: 12px;">- </td>
                                    <td align="justify" width="92%" style="font-size: 12px;">{{ $s->subtema }}</td>
                                </tr>
                            </table>
                        </td>
                        @foreach ($kriteria as $k)
                            <td align="center">
                                @if (isset($penilaian[$s->id_subtema][0]) && $k->kriteria == $penilaian[$s->id_subtema][0]->nilai)
                                    <img src="{{ public_path('images/check.png') }}" width="25px" height="10px"><br>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <td colspan="{{ count($kriteria) + 1 }}" align="justify" style="font-size: 12px;">
                    <b>Catatan Proses</b><br>
                    <i>Dalam mengerjakan projek ini, {{ ucwords(strtolower($nm_siswa ?? '')) }} {{ $catatan[$p->id_projek][0]->catatan ?? '' }}</i>
                </td>
            </tr>
            <tr>
                <td colspan="{{ count($kriteria) + 1 }}"><br></td>
            </tr>
        @endforeach
    </table>

    @php 
        $gnjil = count($projek) % 2;
    @endphp
    @if ($gnjil != 1)
        <div class="page_break"></div>
    @endif
    
    <table width="100%">    
        <table width="100%">    
        <tr>
            <td width="35%">Mengetahui,</td>
            <td width="3%"></td>
            <td width="35%"><b></b></td>
            <td width="3%"></td>
            <td width="40%">Bandung, {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td width="35%">Orang Tua/Wali</td>
            <td width="3%"></td>
            <td width="35%"><b></b></td>
            <td width="3%"></td>
            <td width="40%">Wali Kelas</td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td><b><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b></td>
            <td></td>
            <td><b><u></u></b></td>
            <td></td>
            <td><b><u>{{ $nm_walikelas ?? '-' }}</u></b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><b></b></td>
            <td></td>
            <td>{{ $nrp_wakel ?? '-' }}</td>
        </tr>
        <tr>
            <td width="35%"><b></b></td>
            <td width="3%"></td>
            <td width="35%" style="text-align: center;">Mengetahui,</td>
            <td width="3%"></td>
            <td width="40%"><b></b></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
        <tr>
            <td><b></b></td>
            <td></td>
            <td style="text-align: center;"><b><u>{{ $nm_kepsek ?? '-' }}</u></b></td>
            <td></td>
            <td><b><u></u></b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td style="text-align: center;">{{ $nrp_kepsek ?? '-' }}</td>
            <td></td>
            <td><b></b></td>
        </tr>
        <tr>
            <td colspan="5"><br></td>
        </tr>
    </table>

</body>
</html>