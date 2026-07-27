<style>
    .borr {
        border-collapse: collapse;
        border: 1px solid black;
        padding: 3px;
        color: black;
        font-family: Times;
        font-size: 70%;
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
        font-size: 60%;
        margin: 0px;
        padding: 2px;
        padding-top: 0px;
    }
    .page_break { page-break-before: always; }
    body {  
        margin: 0px;
        padding-top: -10px;
        padding-bottom: 0px;
        padding-left: 0px;
        padding-right: 0px;    
    }   
    td {
        font-family: Times;
        font-size: 70%;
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
    
    <table width='100%'>
    <tr>
        <td colspan="7" align="center" style="font-size: 14px;">LAPORAN PENCAPAIAN KOMPETENSI PESERTA DIDIK</td>
    </tr>
    <tr>
        <td colspan="7" style="font-size: 7px;"><br></td>
    </tr>
    <tr>
        <td width="19%">Nama Peserta Didik </td>
        <td width="1%" align="center">:</td>
        <td width="40%">
            <?php 
                $ex = explode(" ", $nm_siswa ?? '');
                if(count($ex) >= 4) {
                    echo $ex[0]." ".$ex[1]." ".$ex[2]." ".substr($ex[3], 0, 1).".";
                } else {
                    echo $nm_siswa ?? '-'; 
                }
            ?>
        </td>
        <td width="3%"></td>        
        <td width="20%">Program Keahlian</td>
        <td width="1%" align="center">:</td>
        <td width="40%"><?php echo $program_keahlian ?? '-'; ?></td>
    </tr>
    <tr>
        <td>Nomor Induk Siswa</td>
        <td align="center">:</td>
        <td><?php echo $nis ?? '-'; ?></td>
        <td></td>
        <td>Kompetensi Keahlian</td>
        <td align="center">:</td>
        <td><?php echo $kompetensi_keahlian ?? '-'; ?></td>
    </tr>   
    <tr>
        <td>Kelas/Semester</td>
        <td align="center">:</td>
        <td><?php echo ($nm_kelas ?? '-')." / ".($semesterName ?? '-'); ?></td>
        <td></td>
        <td>Tahun Pelajaran</td>
        <td align="center">:</td>
        <td><?php echo $thn_pelajaran ?? '-'; ?></td>
    </tr>   
    </table>

    <table width="100%" class="borr">
        <thead>
        <tr>
            <td rowspan="2" align="center" class="borr" width="5%"><b>No</b></td>
            <td rowspan="2" align="center" class="borr" width="40%"><b>Mata Pelajaran</b></td>
            <td colspan="2" align="center" class="borr" width="10%"><b>Pengetahuan <br> (KI-3)</b></td>
            <td colspan="2" align="center" class="borr" width="10%"><b>Keterampilan <br> (KI-4)</b></td>
            <td colspan="2" align="center" class="borr" width="35%"><b>Sikap Sosial dan Spiritual <br> (KI-1 dan KI-2)</b></td>
        </tr>
        <tr>
            <td align="center" class="borr" width="5%"><b>Angka</b></td>
            <td align="center" class="borr" width="5%"><b>Predikat</b></td>
            <td align="center" class="borr" width="5%"><b>Angka</b></td>
            <td align="center" class="borr" width="5%"><b>Predikat</b></td>
            <td align="center" class="borr" width="5%"><b>SB/B/C/K</b></td>
            <td align="center" class="borr" width="30%"><b>Antar Mapel</b></td>
        </tr>
        </thead>
        <tbody>
        <?php 
        $no_a = 1; 
        $km = 1; 
        $r_tp = 0; 
        $r_tk = 0; 
        $t_p = 0;  
        $t_k = 0;
        
        if(isset($kel_mapel) && count($kel_mapel) > 0) {
            foreach ($kel_mapel as $k){ 
                ?>
                <tr>
                    <td colspan="7" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
                    <?php 
                    if ($km++ == 1){
                        ?>
                        <td class="borr1" align="center" rowspan="<?php echo (($jmlmapel ?? 0) + ($jkel_mapel ?? 0) + 1); ?>"><?php echo $deskripsi ?? '-'; ?></td>
                        <?php 
                    }
                    ?>
                </tr>
                <?php
                if(isset($urutan_mapel[$k->id_kel])) {
                    foreach ($urutan_mapel[$k->id_kel] as $u){ 
                        ?>
                        <tr>
                            <td align="center" class="borr1"><?php echo $no_a++; ?></td>
                            <td class="borr1"><?php echo $u->nama_mapel."<br>".($nm_guru[$u->id_mapel] ?? '-'); ?></td>
                            <td class="borr1" align="center"><?php echo number_format($p_angka[$u->id_mapel] ?? 0); ?></td>
                            <td class="borr1" align="center"><?php echo $p_huruf[$u->id_mapel] ?? '-'; ?></td>
                            <td class="borr1" align="center"><?php echo number_format($k_angka[$u->id_mapel] ?? 0); ?></td>
                            <td class="borr1" align="center"><?php echo $k_huruf[$u->id_mapel] ?? '-'; ?></td>
                            <td class="borr1" align="center"><?php echo $ss_huruf[$u->id_mapel] ?? '-'; ?></td>
                        </tr>
                        <?php 
                        $t_p += $p_angka[$u->id_mapel] ?? 0;
                        $t_k += $k_angka[$u->id_mapel] ?? 0;
                    } 
                }
            }
        }

        // Mencegah Division by Zero
        $div_mapel = (isset($jmlmapel) && $jmlmapel > 0) ? $jmlmapel : 1;
        $r_tp = $t_p / $div_mapel;
        $r_tk = $t_k / $div_mapel;
        ?>
        <tr>
            <td colspan="2" align="center" class="borr1"><b>Nilai Rata-Rata</b></td>
            <td align="center" class="borr1"><b><?php echo number_format($r_tp); ?></b></td>
            <td align="center" class="borr1"><b><?php echo function_exists('cekNilaiHuruf') ? cekNilaiHuruf($r_tp) : '-'; ?></b></td>
            <td align="center" class="borr1"><b><?php echo number_format($r_tk); ?></b></td>
            <td align="center" class="borr1"><b><?php echo function_exists('cekNilaiHuruf') ? cekNilaiHuruf($r_tk) : '-'; ?></b></td>
            <td colspan="2" class="borr1"></td>
        </tr>
        </tbody>
    </table>
    <br><div class="page_break"></div>

    <table width="100%" class='borr'>
        <tr>
            <td align="center" class="borr"><b>No</b></td>
            <td align="center" class="borr"><b>Kegiatan Ekstrakurikuler</b></td>
            <td align="center" class="borr"><b>Predikat</b></td>
        </tr>
        <?php 
        if (!isset($j_keg_ekskul) || $j_keg_ekskul == 0){
            for ($i=1; $i <= 3; $i++) { 
                echo "<tr>
                    <td class='borr'>$i</td>
                    <td class='borr'></td>
                    <td class='borr'></td>
                </tr>";
            }
        } else {
            $n_eks=1; 
            foreach ($keg_ekskul as $eks){ 
                ?>
                <tr>
                    <td class='borr'><?php echo $n_eks++; ?></td>
                    <td class='borr'><?php echo $eks->nama_ekskul ?? '-'; ?></td>
                    <td class='borr'><?php echo $eks->nilai_ekskul ?? '-'; ?></td>
                </tr>
            <?php 
            } 
        }
        ?>
    </table>
    <br>

    <table width="50%" class='borr'>
        <tr>
            <td width="5%" class='borr'><b>No</b></td>
            <td width="45%" class='borr' colspan="2"><b>Ketidakhadiran</b></td>
        </tr> 
        <tr>
            <td width="5%" class='borr' align="center">1</td>
            <td width="30%" class='borr'>Sakit</td>
            <td width="10%" class='borr' align="center"><?php echo $sakit ?? 0; ?></td>
        </tr>
        <tr>
            <td class='borr' align="center">2</td>
            <td class='borr'>Izin</td>
            <td class='borr' align="center"><?php echo $izin ?? 0; ?></td>
        </tr>
        <tr>
            <td class='borr' align="center">3</td>
            <td class='borr'>Tanpa Keterangan</td>
            <td class='borr' align="center"><?php echo $tk ?? 0; ?></td>
        </tr>
    </table>
    
    <br><br><br><br>
    <table width="100%">
        <tr>
            <td colspan="4" width='70%'></td>
            <td width='30%'><b>Bandung, <?php echo function_exists('tgl_indo') && function_exists('tanggal_raport') ? tgl_indo(tanggal_raport($id_tahun ?? 1, $id_satuan_waktu ?? 1, $id_tingkatan_kelas ?? 1, $id_kategori_ujian ?? 1)) : date('d-m-Y'); ?></b></td>
        </tr>
        <tr>
            <td width='28%'><b>Orang Tua/Wali*</b></td>
            <td width='2%'></td>
            <td width='40%'><b>Wali Kelas</b></td>
            <td width='2%'></td>
            <td width='33%'><b>Kepala SMK Daarut Tauhiid</b></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
            <td><b>Boarding School</b></td>
        </tr>
        <tr><td colspan="5"><br><br><br></td></tr>
        <tr>
            <td><b><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b></td>
            <td></td>
            <td><b><u><?php echo $nm_walikelas ?? '-'; ?></u></b></td>
            <td></td>
            <td><b><u><?php echo $nm_kepsek ?? '-'; ?></u></b></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><b>NIK. <?php echo $nrp_wakel ?? '-'; ?></b></td>
            <td></td>
            <td><b>NIK. <?php echo $nrp_kepsek ?? '-'; ?></b></td>
        </tr>
    </table>
</body>