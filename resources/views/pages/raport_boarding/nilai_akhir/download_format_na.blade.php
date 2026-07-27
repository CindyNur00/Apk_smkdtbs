<table border="1">
    <tr>
        <th>NIS</th>
        <th>Nama Lengkap</th>
        <th>Nilai</th>
    </tr>
    @foreach ($rombel as $k)
    <tr>
        <td style="mso-number-format:'\@';">{{ $k->nis }}</td>
        <td style="text-transform: uppercase;">{{ $k->nama_lengkap }}</td>
        <td></td>
    </tr>
    @endforeach
</table>