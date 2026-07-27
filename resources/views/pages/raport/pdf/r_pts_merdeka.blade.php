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
        padding-top: 0px;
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
            <td colspan="7" align="center" style="font-size: 14px;"><b>LAPORAN PENCAPAIAN KOMPETENSI PESERTA DIDIK</b></td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 7px;"><br></td>
        </tr>
        <tr>
            <td width="19%">Nama Peserta Didik</td>
            <td width="1%" align="center">:</td>
            <td width="40%">
                <?php 
                    $ex = explode(" ", $nm_siswa);
                    echo (count($ex) >= 4) ? $ex[0]." ".$ex[1]." ".$ex[2]." ".substr($ex[3], 0, 1)."." : $nm_siswa; 
                ?>
            </td>
            <td width="3%"></td>        
            <td width="20%">Program Keahlian</td>
            <td width="1%" align="center">:</td>
            <td width="40%"><?php echo $program_keahlian; ?></td>
        </tr>
        <tr>
            <td>Nomor Induk Siswa</td>
            <td align="center">:</td>
            <td><?php echo $nis ?? '-'; ?></td>
            <td></td>
            <td>Kompetensi Keahlian</td>
            <td align="center">:</td>
            <td><?php echo $kompetensi_keahlian; ?></td>
        </tr>   
        <tr>
            <td>Kelas/Semester</td>
            <td align="center">:</td>
            <td><?php echo $nm_kelas." / ".$semesterName; ?></td>
            <td></td>
            <td>Tahun Pelajaran</td>
            <td align="center">:</td>
            <td><?php echo $thn_pelajaran; ?></td>
        </tr>   
        <tr><td colspan="7" align="center"><br></td></tr>
        <tr>
            <td colspan="7"><b>CAPAIAN HASIL BELAJAR</b></td>
        </tr>
        <tr>
            <td colspan="7"><b>A. SIKAP</b></td>
        </tr>
        <tr>
            <td colspan="7"><b>1. Sikap Spiritual</b></td>
        </tr>
        <tr>
            <td colspan="7">
                <table width="100%" class="borr">
                    <tr>
                        <td colspan="2" align="center" class="borr"><b>Predikat</b></td>
                        <td colspan="5" align="center" class="borr"><b>Deskripsi</b></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center" class="borr"><?php echo $predikat_spiritual; ?><br></td>
                        <td colspan="5" class="borr"><?php echo $deskripsi_spiritual; ?></td>
                    </tr>
                </table>
            </td>
        </tr>         

        <!-- SOSIAL -->
        <tr>
            <td colspan="7"><br></td>
        </tr>
        <tr>
            <td colspan="7"><b>2. Sikap Sosial</b></td>
        </tr>
        <tr>
            <td colspan="7">
                <table width="100%" class="borr">
                    <tr class="borr">
                        <td colspan="2" align="center" class="borr"><b>Predikat</b></td>
                        <td colspan="5" align="center" class="borr"><b>Deskripsi</b></td>
                    </tr>
                    <tr class="borr">
                        <td colspan="2" align="center" class="borr"><?php echo $predikat_sosial; ?><br></td>
                        <td colspan="5" class="borr"><?php echo $deskripsi_sosial; ?></td>
                    </tr>
                </table>
            </td>
        </tr>   
    </table><br>

    <b style="font-size: 70%;">&nbsp; &nbsp; B. Capaian Pembelajaran</b>
    <table width="100%" class="borr">
        <thead>
            <tr>
                <td align="center" class="borr" width="3%"><b>No</b></td>
                <td align="center" class="borr" width="36%"><b>Mata Pelajaran</b></td>
                <td align="center" class="borr" width="9%"><b>Nilai</b></td>
                <td align="center" class="borr" width="9%"><b>Predikat</b></td>
                <td align="center" class="borr" width="43%"><b>Capaian Kompetensi</b></td>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no_a = 1; 
            $t_p = 0;
            foreach ($kel_mapel as $k){ 
            ?>
                <tr>
                    <td colspan="5" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
                </tr>
                <?php 
                foreach ($urutan_mapel[$k->id_kel] as $u){ 
                ?>
                    <tr>
                        <td align="center" class="borr1"><?php echo $no_a++; ?></td>
                        <td class="borr1"><?php echo $u->nama_mapel."<br>".($nm_guru[$u->id_mapel] ?? '-'); ?></td>
                        <td class="borr1" align="center"><?php echo number_format($p_angka[$u->id_mapel] ?? 0); ?></td>
                        <td class="borr1" align="center"><?php echo $p_huruf[$u->id_mapel] ?? '-'; ?></td>
                        <td class="borr1" align="justify"><?php echo $n_desk[$u->id_mapel] ?? '-'; ?></td>
                    </tr>
                    <?php 
                    $t_p += $p_angka[$u->id_mapel] ?? 0;
                } 
            } 
            $r_tp = ($jmlmapel > 0) ? $t_p / $jmlmapel : 0;
            $jml_nilai = $t_p;
            $rata = $r_tp;
            ?>
        </tbody>
    </table>
    <br>

    <b style="font-size: 70%;">&nbsp; &nbsp;C. Ekstra Kurikuler</b>
    <table width="55%" class='borr'>
        <tr>
            <td align="center" class="borr" width="3%"><b>No</b></td>
            <td align="center" class="borr" width="41%"><b>Kegiatan Ekstrakurikuler</b></td>
            <td align="center" class="borr" width="12%"><b>Predikat</b></td>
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
                    <td class='borr'><?php echo $eks->ekskul ?? '-'; ?></td>
                    <td class='borr' align="center"><?php echo $eks->predikat ?? $eks->nilai_ekskul ?? '-'; ?></td>
                </tr>
        <?php 
            } 
        }
        ?>
    </table>
    <br>

    <table width="100%">
        <tr>
            <td width="50%" valign="top">
                <b style="font-size: 70%;">&nbsp; &nbsp;D. Ketidakhadiran</b>
                <table width="100%" class='borr'>
                    <tr>
                        <td width="10%" class='borr' align="center">1</td>
                        <td width="50%" class='borr'>Sakit</td>
                        <td width="40%" class='borr'>: <?php echo $sakit ?? 0; ?> hari</td>
                    </tr>
                    <tr>
                        <td class='borr' align="center">2</td>
                        <td class='borr'>Izin</td>
                        <td class='borr'>: <?php echo $izin ?? 0; ?> hari</td>
                    </tr>
                    <tr>
                        <td class='borr' align="center">3</td>
                        <td class='borr'>Tanpa Keterangan</td>
                        <td class='borr'>: <?php echo $tk ?? 0; ?> hari</td>
                    </tr>
                </table>
            </td>
            <td width="50%" valign="top">
                <b style="font-size: 70%;">&nbsp; &nbsp;E. Peringkat</b>
                <table width="100%" class='borr'>
                    <tr>
                        <td width="40%" class='borr'>Jumlah Nilai</td>
                        <td width="5%" class='borr'>:</td>
                        <td width="55%" class='borr'><?php echo number_format($jml_nilai ?? 0); ?></td>
                    </tr>
                    <tr>
                        <td class='borr'>Rata-rata Nilai</td>
                        <td class='borr'>:</td>
                        <td class='borr'><?php echo number_format($rata ?? 0, 2); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table><br>

    <b style="font-size: 70%;">&nbsp; &nbsp;F. Catatan Wali Kelas</b>
    <table width="100%" class="borr" border="1">
        <?php if (!isset($catatan[0]) || empty($catatan[0]->catatan)){ ?>
            <tr>
                <td class="borr"><br><br><br><br></td>
            </tr>
        <?php } else { ?> 
            <tr>
                <td align="justify" class="borr"><?php echo $catatan[0]->catatan; ?></td>
            </tr>
        <?php } ?>
    </table><br>

    <br><br>
    <table width="100%">
        <tr>
            <td colspan="4" width='70%'></td>
            <td width='30%'><b>Bandung, <?php echo function_exists('tgl_indo') ? tgl_indo(date('Y-m-d')) : date('d-m-Y'); ?></b></td>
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