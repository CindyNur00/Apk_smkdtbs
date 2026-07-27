<table border="1">
    <thead>
        <tr style="background-color: #e5e7eb; font-weight: bold; text-align: center;">
            <th style="vertical-align: middle;">NIS</th>
            <th style="vertical-align: middle;">Nama Lengkap</th>
            <th>Shalat Fardu</th>
            <th>Shalat Sunnah Rawatib</th>
            <th>Tahajud</th>
            <th>Duha</th>
            <th>Dzikir</th>
            <th>Sedekah</th>
            <th>Tilawah</th>
            <th>Kajian MQ Pagi</th>
            <th>Kajian Ma'rifatullah</th>
            <th>Shaum Senin/Kamis</th>
            <th>TSP</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rombel as $k)
            <tr>
                {{-- Mengunci format string teks agar NIS panjang tidak rusak/berubah menjadi format eksponensial di Excel --}}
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
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>