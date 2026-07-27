<style>
    .borr {
        border-collapse: collapse;
        border: 1px solid black;
        padding: 3px;
        color: black;
        font-family: Times;
        font-size: 80%;
        margin: 0px;
        padding: 5px;
        padding-top: 0px;
    }
    .borr1 {
        border-collapse: collapse;
        border: 1px solid black;
        padding: 2px;
        color: black;
        font-family: Times;
        font-size: 65%;
        margin: 0px;
        padding: 2px;
        padding-top: 0px;
    }
    .page_break { page-break-before: always; }
    body {  
        margin: 0px;
        padding-top: 20px;
        padding-bottom: 20px;
        padding-left: 20px;
        padding-right: 20px;    
    }   
    td {
        font-family: Times;
        font-size: 90%;
    }
    .header-kop {
        text-align: center;
        width: 100%;
        margin-bottom: 10px;
    }
    .header-kop img {
        width: 95%;
        height: auto;
        max-height: 100px;
        object-fit: contain;
    }
</style>
<body>
    {{-- KOP SURAT --}}
    <div class="header-kop">
        <img src="{{ public_path('images/kopsurat/Header_Raport.png') }}" alt="Kop Surat">
    </div>

    <center><h3>TRANSKRIP NILAI</h3></center>
    
    <table width="70%">
        <tr>
            <td width="30%"><b>Nomor Induk Siswa</b></td>
            <td width="3%"><b>:</b></td>
            <td width="67%"><b><?php echo $nis ?? '-'; ?></b></td>
        </tr>
        <tr>
            <td><b>NISN</b></td>
            <td><b>:</b></td>
            <td><b><?php echo $nisn ?? '-'; ?></b></td>
        </tr>
        <tr>
            <td><b>Nama Siswa</b></td>
            <td><b>:</b></td>
            <td><b><?php echo $nm_siswa ?? '-'; ?></b></td>
        </tr>
        <tr>
            <td><b>Program Keahlian</b></td>
            <td><b>:</b></td>
            <td><b><?php echo $program_keahlian ?? '-'; ?></b></td>
        </tr>
        <tr>
            <td><b>Kompetensi Keahlian</b></td>
            <td><b>:</b></td>
            <td><b><?php echo $kompetensi_keahlian ?? '-'; ?></b></td>
        </tr>
    </table>
    <br>

    <table class="borr" width="100%">
        <thead>
            <tr>
                <th rowspan="2" class="borr" style="vertical-align:middle; text-align: center" width="5%">No</th>
                <th rowspan="2" class="borr" style="vertical-align:middle; text-align: center" width="45%">Mata Pelajaran</th>
                <th colspan="6" class="borr" style="vertical-align:middle; text-align: center">Nilai Perolehan</th>
            </tr>
            <tr>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt I</th>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt II</th>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt III</th>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt IV</th>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt V</th>
                <th class="borr" style="vertical-align:middle; text-align: center" width="8%">Smt VI</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no_a = 1;
            
            if(isset($kel_mapel) && count($kel_mapel) > 0) {
                foreach ($kel_mapel as $k){ 
                    ?>
                    <tr>
                        <td colspan="8" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
                    </tr>
                    <?php
                    if(isset($urutan_mapel[$k->id_kel])) {
                        foreach ($urutan_mapel[$k->id_kel] as $u){
                            ?>
                            <tr>
                                <td align="center" class="borr1"><?php echo $no_a++; ?></td>
                                <td class="borr1"><?php echo $u->nama_mapel ?? '-'; ?></td>
                                <?php
                                // Array penampung untuk memastikan 6 kolom semester selalu tercetak penuh
                                $total_kolom_tercetak = 0;

                                if(isset($id_ta_masuk) && isset($satuan_waktu)) {
                                    for ($i = 0; $i <= 2; $i++){
                                        $id_ta_m = $id_ta_masuk + $i; 
                                        if(isset($satuan_waktu[$id_ta_m])) {
                                            foreach ($satuan_waktu[$id_ta_m] as $sw){
                                                $p_val = $p_angka[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] ?? 0;
                                                $p_hur = $p_huruf[$id_ta_m][$sw->id_satuan_waktu][$u->id_mapel] ?? '-';
                                                $total_kolom_tercetak++;
                                                ?>
                                                <td class="borr1" align="center">
                                                    <?php echo ($p_val > 0) ? number_format($p_val)." (".$p_hur.")" : "-"; ?>
                                                </td>
                                                <?php 
                                            }
                                        }
                                    }
                                }

                                // Jika kolom semester kurang dari 6 (misal baru sampai Smt II), 
                                // tambahkan kolom kosong (-) agar tabel tidak bolong/berantakan
                                while ($total_kolom_tercetak < 6) {
                                    $total_kolom_tercetak++;
                                    echo '<td class="borr1" align="center">-</td>';
                                }
                                ?>
                            </tr>
                            <?php 
                        } 
                    }
                }
            }
            ?>
        </tbody>
    </table>
    <br><br>

    <table width="100%">
        <tr>
            <td colspan="4" width='70%'></td>
            <td width='30%'><b>Bandung, <?php echo function_exists('tgl_indo') ? tgl_indo(date("Y-m-d")) : date("d-m-Y"); ?></b></td>
        </tr>
        <tr>
            <td width='28%'><b></b></td>
            <td width='2%'></td>
            <td width='30%'><b></b></td>
            <td width='2%'></td>
            <td width='53%'><b>Kepala SMK Daarut Tauhiid Boarding School</b></td>
        </tr>
        <tr>
            <td colspan="5"><br><br><br></td>
        </tr>
        <tr>
            <td><b>&nbsp;</b></td>
            <td></td>
            <td><b></b></td>
            <td></td>
            <td><b><u><?php echo $nm_kepsek ?? '-'; ?></u></b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><b></b></td>
            <td></td>
            <td><b>NIK. <?php echo $nrp_kepsek ?? '-'; ?></b></td>
        </tr>
    </table>
</body>