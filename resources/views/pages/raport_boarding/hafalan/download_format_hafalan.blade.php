<table border="1" style="border-collapse: collapse; width: 100%; font-family: Times, serif; font-size: 90%;">
    <thead>
        <tr style="background-color: #e5e7eb; font-weight: bold; text-align: center;">
            <th rowspan="2" style="vertical-align: middle;">NIS</th>
            <th rowspan="2" style="vertical-align: middle;">Nama Lengkap</th>
            <th colspan="2">Capaian Hafalan Sebelumnya</th>
            <th colspan="2">Capaian Hafalan Semester Ini</th>
            <th rowspan="2" style="vertical-align: middle;">Juz</th>
            <th rowspan="2" style="vertical-align: middle;">Kelancaran</th>
            <th rowspan="2" style="vertical-align: middle;">Tajwid</th>
            <th rowspan="2" style="vertical-align: middle;">Adab</th>
        </tr>
        <tr style="background-color: #e5e7eb; font-weight: bold; text-align: center;">
            <th>Capaian Hafalan Al-Qur'an</th>
            <th>Jumlah (Halaman)</th>
            <th>Capaian Hafalan Al-Qur'an</th>
            <th>Jumlah (Halaman)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rombel as $k)
            <tr>
                <td style="text-align: center; mso-number-format:'\@';">{{ $k->nis }}</td>
                <td style="text-transform: uppercase;">{{ $k->nama_lengkap }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>