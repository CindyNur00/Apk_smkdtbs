<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        /* Pengaturan Kertas & Margin Halaman */
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            color: #000;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        /* Styling Kop Surat */
        .header-kop {
            text-align: center;
            width: 100%;
            margin-bottom: 10px;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }
        .header-kop img {
            width: 100%;
            height: auto;
            max-height: 110px;
            object-fit: contain;
        }

        /* Styling Kelas Tabel & Border */
        .borr { border-collapse: collapse; border: 1px solid black; padding: 4px; font-family: 'Times New Roman', serif; font-size: 9pt; }
        .borr1 { border-collapse: collapse; border: 1px solid black; padding: 3px; font-family: 'Times New Roman', serif; font-size: 8.5pt; }
        .borr2 { border-collapse: collapse; border: 1px solid black; padding: 3px; font-family: 'Times New Roman', serif; font-size: 9pt; }
        
        .page_break { page-break-before: always; }

        /* Styling Tabel Identitas */
        .table-identitas {
            width: 100%;
            margin-bottom: 10px;
            font-size: 9.5pt;
            border-collapse: collapse;
        }
        .table-identitas td {
            padding: 2px 3px;
            vertical-align: top;
            font-family: 'Times New Roman', serif;
        }

        /* Styling Tanda Tangan */
        .table-ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 9.5pt;
            page-break-inside: avoid;
        }
        .table-ttd td {
            text-align: center;
            vertical-align: top;
            padding: 2px;
            font-family: 'Times New Roman', serif;
        }
        .ttd-space {
            height: 55px;
        }
    </style>
</head>
<body>
    @if(isset($kel_mapel[0]) && $kel_mapel[0]->nm_kelompok != "")

        {{-- KOP SURAT --}}
        <div class="header-kop">
            <img src="{{ public_path('images/kopsurat/Header_Raport.png') }}" alt="Kop Surat">
        </div>

        {{-- BAGIAN IDENTITAS --}}
        <table class="table-identitas">
            <tr>
                <td width="20%">Nama Sekolah</td><td width="1%">:</td><td width="39%">SMK Daarut Tauhiid Boarding School</td>
                <td width="3%"></td>
                <td width="18%">Nomor Induk / NISN</td><td width="1%">:</td><td width="18%">{{ $nis ?? '-' }}</td>
            </tr>
            <tr>
                <td>Program Keahlian</td><td>:</td><td>{{ $program_keahlian }}</td>
                <td></td>
                <td>Nama Siswa</td><td>:</td><td><b>{{ $nm_siswa }}</b></td>
            </tr>
            <tr>
                <td>Kompetensi Keahlian</td><td>:</td><td>{{ $kompetensi_keahlian }}</td>
                <td></td>
                <td>Semester</td><td>:</td><td>{{ isset($semesterName) && str_contains($semesterName, ' ') ? explode(" ", $semesterName)[1] : ($semesterName ?? '-') }} ({{ (isset($semesterName) && str_contains($semesterName, 'I') && !str_contains($semesterName, 'II')) ? 'Ganjil' : 'Genap' }})</td>
            </tr>
            <tr>
                <td>Kelas</td><td>:</td><td>{{ $nm_kelas }}</td>
                <td></td>
                <td>Tahun Pelajaran</td><td>:</td><td>{{ $thn_pelajaran }}</td>
            </tr>
        </table>

        <b style="font-size: 10.5pt;">CAPAIAN HASIL BELAJAR</b>
        
        {{-- TABEL NILAI --}}
        <table width="100%" class="borr" style="margin-top: 5px;">
            <thead>
                <tr>
                    <td align="center" class="borr" width="4%"><b>No</b></td>
                    <td align="center" class="borr" width="34%"><b>Mata Pelajaran</b></td>
                    <td align="center" class="borr" width="8%"><b>Nilai</b></td>
                    <td align="center" class="borr" width="54%"><b>Capaian Kompetensi</b></td>
                </tr>
            </thead>
            <tbody>
                @php $no_a = 1; $t_p = 0; @endphp
                @foreach ($kel_mapel as $k)
                    <tr><td colspan="4" class="borr" style="background-color: #f2f2f2;"><b>{{ $k->nm_kelompok }}</b></td></tr>
                    @foreach ($urutan_mapel[$k->id_kel] as $u)
                        <tr>
                            <td align="center" class="borr1">{{ $no_a++ }}</td>
                            <td class="borr1">
                                {{ $u->nama_mapel }}
                                @if(isset($nm_guru[$u->id_mapel]) && $nm_guru[$u->id_mapel] != '-')
                                    <br><span style="font-size: 7.5pt; color: #444;">({{ $nm_guru[$u->id_mapel] }})</span>
                                @endif
                            </td>
                            <td class="borr1" align="center"><b>{{ number_format($p_angka[$u->id_mapel] ?? 0) }}</b></td>
                            <td class="borr1" align="justify">{{ $n_desk[$u->id_mapel] ?? '-' }}</td>
                        </tr>
                        @php $t_p += $p_angka[$u->id_mapel] ?? 0; @endphp
                    @endforeach
                @endforeach
            </tbody>
        </table>

        {{-- HALAMAN BERIKUTNYA (EKSTRAKURIKULER & ABSENSI) --}}
        <div class="page_break"></div>

        {{-- KOP SURAT HALAMAN KEDUA (Opsional agar halaman 2 tetap ada kopnya) --}}
        <div class="header-kop">
            <img src="{{ public_path('images/kopsurat/Header_Raport.png') }}" alt="Kop Surat">
        </div>

        <b style="font-size: 10.5pt;">B. Kegiatan Ekstrakurikuler</b>
        <table width="60%" class="borr" style="margin-top: 5px; margin-bottom: 15px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <td align="center" class="borr" width="10%"><b>No</b></td>
                    <td align="center" class="borr" width="65%"><b>Kegiatan</b></td>
                    <td align="center" class="borr" width="25%"><b>Predikat</b></td>
                </tr>
            </thead>
            <tbody>
                @forelse ($keg_ekskul as $index => $eks)
                    <tr>
                        <td align="center" class="borr2">{{ $index + 1 }}</td>
                        <td class="borr2">{{ $eks->ekskul }}</td>
                        <td align="center" class="borr2">{{ $eks->nilai_ekskul ?? '-' }}</td>
                    </tr>
                @empty
                    @for($i=1; $i<=3; $i++) 
                        <tr>
                            <td align="center" class="borr2">{{ $i }}</td>
                            <td class="borr2"></td>
                            <td class="borr2"></td>
                        </tr> 
                    @endfor
                @endforelse
            </tbody>
        </table>

        {{-- BAGIAN ABSENSI --}}
        <b style="font-size: 10.5pt;">C. Ketidakhadiran</b>
        <table width="50%" class="borr" style="margin-top: 5px; margin-bottom: 20px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <td align="center" class="borr" width="10%"><b>No</b></td>
                    <td align="center" class="borr" width="55%"><b>Keterangan</b></td>
                    <td align="center" class="borr" width="35%"><b>Jumlah</b></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" class="borr2">1</td>
                    <td class="borr2">Sakit</td>
                    <td class="borr2" align="center">{{ $sakit }} hari</td>
                </tr>
                <tr>
                    <td align="center" class="borr2">2</td>
                    <td class="borr2">Izin</td>
                    <td class="borr2" align="center">{{ $izin }} hari</td>
                </tr>
                <tr>
                    <td align="center" class="borr2">3</td>
                    <td class="borr2">Tanpa Keterangan</td>
                    <td class="borr2" align="center">{{ $tk }} hari</td>
                </tr>
            </tbody>
        </table>
        
        {{-- TANDA TANGAN --}}
        <table class="table-ttd">
            <tr>
                <td width="33%">Orang Tua / Wali Peserta Didik</td>
                <td width="33%">Wali Kelas</td>
                <td width="33%">Kepala SMK Daarut Tauhiid<br>Boarding School</td>
            </tr>
            <tr>
                <td class="ttd-space"></td>
                <td class="ttd-space"></td>
                <td class="ttd-space"></td>
            </tr>
            <tr>
                <td><b><u>( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )</u></b></td>
                <td><b><u>{{ $nm_walikelas }}</u></b><br><span style="font-size: 8.5pt;">NIK. {{ $nrp_wakel ?? '-' }}</span></td>
                <td><b><u>{{ $nm_kepsek }}</u></b><br><span style="font-size: 8.5pt;">NIK. {{ $nrp_kepsek ?? '-' }}</span></td>
            </tr>
        </table>

    @else
        <p style="text-align: center; font-style: italic; margin-top: 50px;">Maaf, Urutan Mapel belum disetting.</p>
    @endif
</body>
</html>