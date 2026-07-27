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
            font-size: 11pt;
            color: #000;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        /* Styling Kop Surat */
        .header-kop {
            text-align: center;
            width: 100%;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }
        .header-kop img {
            width: 100%;
            height: auto;
            max-height: 110px;
            object-fit: contain;
        }

        /* Styling Tabel Identitas Siswa */
        .table-identitas {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10pt;
            border-collapse: collapse;
        }
        .table-identitas td {
            padding: 2px 4px;
            vertical-align: top;
        }

        /* Judul Section */
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        /* Styling Tabel Utama Nilai */
        .table-nilai {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .table-nilai th, .table-nilai td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 9.5pt;
            vertical-align: middle;
        }
        .table-nilai th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .kelompok-mapel {
            background-color: #fafafa;
            font-weight: bold;
        }

        /* Styling Tabel Pendukung (Ekstrakurikuler & Absensi) */
        .table-pendukung {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .table-pendukung th, .table-pendukung td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 9.5pt;
        }
        .table-pendukung th {
            background-color: #f2f2f2;
            text-align: center;
        }

        /* Styling Tanda Tangan */
        .table-ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10pt;
            page-break-inside: avoid;
        }
        .table-ttd td {
            text-align: center;
            vertical-align: top;
            padding: 4px;
        }
        .ttd-space {
            height: 60px; /* Ruang kosong untuk tanda tangan fisik / tanda tangan digital */
        }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="header-kop">
        <img src="{{ public_path('images/kopsurat/Header_Raport.png') }}" alt="Kop Surat">
    </div>

    <!-- HEADER IDENTITAS SISWA -->
    <table class="table-identitas">
        <tr>
            <td width="18%">Nama Peserta Didik</td>
            <td width="2%">:</td>
            <td width="42%"><b>{{ $nm_siswa }}</b></td>
            <td width="18%">Program Keahlian</td>
            <td width="2%">:</td>
            <td width="18%">{{ $program_keahlian }}</td>
        </tr>
        <tr>
            <td>Nomor Induk Siswa</td>
            <td>:</td>
            <td>{{ $nis }}</td>
            <td>Kompetensi Keahlian</td>
            <td>:</td>
            <td>{{ $kompetensi_keahlian }}</td>
        </tr>
        <tr>
            <td>Kelas/Semester</td>
            <td>:</td>
            <td>{{ $nm_kelas }} / {{ $semesterName }}</td>
            <td>Tahun Pelajaran</td>
            <td>:</td>
            <td>{{ $thn_pelajaran }}</td>
        </tr>
    </table>

    <div class="section-title">Laporan Pencapaian Kompetensi</div>
    
    <!-- TABEL NILAI KURIKULUM MERDEKA -->
    <table class="table-nilai">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="32%">Mata Pelajaran</th>
                <th width="8%">Nilai</th>
                <th width="55%">Deskripsi Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($kel_mapel as $k)
                <tr class="kelompok-mapel">
                    <td colspan="4"><b>{{ $k->nm_kelompok }}</b></td>
                </tr>
                @foreach ($urutan_mapel[$k->id_kel] as $u)
                    <tr>
                        <td align="center">{{ $no++ }}</td>
                        <td>
                            {{ $u->nama_mapel }}
                            @if(isset($nm_guru[$u->id_mapel]) && $nm_guru[$u->id_mapel] != '-')
                                <br><span style="font-size: 8.5pt; color: #444;">({{ $nm_guru[$u->id_mapel] }})</span>
                            @endif
                        </td>
                        <td align="center"><b>{{ number_format($p_angka[$u->id_mapel] ?? 0) }}</b></td>
                        <td align="justify">{{ $n_desk[$u->id_mapel] ?? '-' }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <!-- BAGIAN PROYEK P5 -->
    <div class="section-title">Proyek Penguatan Profil Pelajar Pancasila (P5)</div>
    <table class="table-nilai" style="margin-bottom: 15px;">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Proyek</th>
                <th width="60%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td>-</td>
                <td>-</td>
            </tr>
        </tbody>
    </table>

   {{-- BAGIAN EKSTRAKURIKULER --}}
    <div class="section-title" style="font-size: 10pt; margin-top: 10px;">B. Kegiatan Ekstrakurikuler</div>
    <table class="table-pendukung" style="width: 55%; margin-bottom: 15px;">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="65%">Kegiatan Ekstrakurikuler</th>
                <th width="25%">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @php $no_eks = 1; @endphp
            @forelse($keg_ekskul as $eks)
                <tr>
                    <td align="center">{{ $no_eks++ }}</td>
                    <td>{{ $eks->ekskul }}</td>
                    <td align="center">{{ $eks->nilai_ekskul ?? '-' }}</td>
                </tr>
            @empty
                @for($i=1; $i<=3; $i++)
                    <tr>
                        <td align="center">{{ $i }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            @endforelse
        </tbody>
    </table>

    {{-- BAGIAN KETIDAKHADIRAN & PERINGKAT BERJAJAR --}}
    <table width="100%" style="border-collapse: collapse; margin-bottom: 15px;">
        <tr>
            <td width="48%" style="vertical-align: top; padding-right: 2%;">
                <div class="section-title" style="font-size: 10pt;">C. Ketidakhadiran</div>
                <table class="table-pendukung">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th width="50%">Keterangan</th>
                            <th width="40%">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td align="center">1</td>
                            <td>Sakit</td>
                            <td>: {{ $sakit }} hari</td>
                        </tr>
                        <tr>
                            <td align="center">2</td>
                            <td>Izin</td>
                            <td>: {{ $izin }} hari</td>
                        </tr>
                        <tr>
                            <td align="center">3</td>
                            <td>Tanpa Keterangan</td>
                            <td>: {{ $tk }} hari</td>
                        </tr>
                    </tbody>
                </table>
            </td>
            <td width="48%" style="vertical-align: top; padding-left: 2%;">
                <div class="section-title" style="font-size: 10pt;">D. Peringkat / Nilai Akhir</div>
                <table class="table-pendukung">
                    <tbody>
                        <tr>
                            <td width="50%">Jumlah Nilai</td>
                            <td width="5%" align="center">:</td>
                            <td width="45%"><b>{{ number_format($jml_nilai_siswa ?? 0) }}</b></td>
                        </tr>
                        <tr>
                            <td>Rata-rata Nilai</td>
                            <td align="center">:</td>
                            <td><b>{{ number_format($rata_nilai_siswa ?? 0, 2) }}</b></td>
                        </tr>
                        <tr>
                            <td>Peringkat Kelas</td>
                            <td align="center">:</td>
                            <td><b>{{ $rangking_siswa ?? '-' }} dari {{ $jml_siswa ?? 0 }} siswa</b></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    {{-- BAGIAN CATATAN WALI KELAS --}}
    <div class="section-title" style="font-size: 10pt;">E. Catatan Wali Kelas</div>
    <table class="table-pendukung" style="margin-bottom: 20px;">
        <tr>
            <td style="padding: 10px; height: 50px; vertical-align: top; text-align: justify;">
                @if(isset($catatan[0]) && $catatan[0]->catatan != "")
                    {{ $catatan[0]->catatan }}
                @else
                    <br><br>
                @endif
            </td>
        </tr>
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
            <td><b><u>{{ $nm_walikelas }}</u></b><br><span style="font-size: 9pt;">NIK. {{ $nrp_wakel ?? '-' }}</span></td>
            <td><b><u>{{ $nm_kepsek }}</u></b><br><span style="font-size: 9pt;">NIK. {{ $nrp_kepsek }}</span></td>
        </tr>
    </table>

</body>
</html>