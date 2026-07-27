<table>
    <tr><td colspan="15"><h2>Pangkalan Data Sekolah dan Siswa<br>SMK Kurikulum 2013</h2></td></tr>
    <tr><td width="25%">Sekolah</td><td width="5%">:</td><td>SMKS DAARUT TAUHIID</td></tr>
    <tr><td>Kurikulum</td><td>:</td><td>2013</td></tr>
    <tr><td>Jurusan</td><td>:</td><td>{{ $kompetensi_keahlian . "/" . $program_keahlian }}</td></tr>
    <tr><td>Tingkat</td><td>:</td><td>{{ $tingkat }}</td></tr>
    <tr><td>Kelas</td><td>:</td><td>{{ $nm_kelas }}</td></tr>
    <tr><td>Semester</td><td>:</td><td>{{ $nm_semester }}</td></tr>
    <tr><td>Tahun Akademik</td><td>:</td><td>{{ $thn_periode }}</td></tr>
</table>

<br>
<table border="1" rules="all">
    <thead>
        <tr>
            <th rowspan="3">No</th>
            <th rowspan="3">NISN</th>
            <th rowspan="3">Nama Siswa</th>
            @foreach ($kel_mapel as $k)
                <th colspan="{{ count($mapel[$k->id_kel]) }}">{{ $k->nm_kelompok }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach ($kel_mapel as $k)
                @foreach ($mapel[$k->id_kel] as $m)
                    <th>{{ $m->kode_mapel }}</th>
                @endforeach
            @endforeach
        </tr>
        <tr>
            @foreach ($kel_mapel as $k)
                @foreach ($mapel[$k->id_kel] as $m)
                    <th>{{ $m->nama_mapel }}</th>
                @endforeach
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($tampilsiswa as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama_lengkap }}</td>
                @foreach ($kel_mapel as $k)
                    @foreach ($mapel[$k->id_kel] as $m)
                        <td align="center">
                            {{ number_format($na[$s->id_siswa][$m->id_mapel] ?? 0) }}
                        </td>
                    @endforeach
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>