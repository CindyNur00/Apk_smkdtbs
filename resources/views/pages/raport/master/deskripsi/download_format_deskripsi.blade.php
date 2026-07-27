<table border="1">
    <thead>
        <tr>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Pengetahuan</th>
            <th>Keterampilan</th>
            <th>Sikap</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kelas as $k)
        <tr>
            <td>{{ $k->nis }}</td>
            <td>{{ $k->nama_lengkap }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        @endforeach
    </tbody>
</table>