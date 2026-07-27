<style>
	.borr {
		border-collapse: collapse;
		border: 1px solid black;
		padding: 3px;
		font-color: black;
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
		font-color: black;
		font-family: Times;
		font-size: 60%;
		margin: 0px;
		padding: 2px;
		padding-top: 0px;
	}
	.borr2 {
		border-collapse: collapse;
		border: 1px solid black;
		padding: 2px;
		font-color: black;
		font-family: Times;
		font-size: 80%;
		margin: 0px;
		padding: 2px;
		padding-top: 0px;
	}
	.page_break { page-break-before: always; }
	body {  margin: 0px;
		padding-top: 0px;
		padding-bottom: 0px;
		padding-left: 0px;
		padding-right: 0px;     
	}  
	td {
		font-family: Times;
		font-size: 70%;
	}
</style>
<body>
	<?php if (count($kel_mapel) != 0){ ?>
		<!-- <img src="<?php echo $_SERVER['DOCUMENT_ROOT']."/images/kop_dt.jpg"; ?>" width='98%' height='80%'><br> -->
		<table width='100%'>
			<tr>
				<td colspan="7" align="center" style="font-size: 14px;"></td>
			</tr>
			<tr>
				<td colspan="7"style="font-size: 7px;"><br></td>
			</tr>
			<tr>
				<td width="24%">Nama Sekolah </td>
				<td width="1%" align="center">:</td>
				<td width="40%">SMK Daarut Tauhiid Boarding School</td>
				<td width="3%"></td>		
				<td width="20%">Nomor Induk / NISN </td>
				<td width="1%" align="center">:</td>
				<td width="35%"><?php echo $nis; ?></td>
			</tr>
			<tr>
				<td>Program Keahlian</td>
				<td align="center">:</td>
				<td><?php echo $program_keahlian; ?></td>
				<td></td>
				<td>Nama Siswa</td>
				<td align="center">:</td>
				<td><?php $ex=explode(" ", $nm_siswa); echo $ex[0]." ".$ex[1]." ".$ex[2]." ".substr($ex[3], 0,1)."."; ?></td>
			</tr>
			<tr>
				<td>Kompetensi Keahlian</td>
				<td align="center">:</td>
				<td><?php echo $kompetensi_keahlian; ?></td>
				<td></td>
				<td>Semester</td>
				<td align="center">:</td>
				<td><?php $ex=explode(" ", $semester); echo $ex[1]; if ($ex[1]=="I"){ echo " (Satu) / Ganjil"; } else { echo " (Dua) / Genap"; } ?></td>
			</tr>	
			<tr>
				<td>Kelas</td>
				<td align="center">:</td>
				<td><?php echo $nm_kelas; ?></td>
				<td></td>
				<td>Tahun Pelajaran</td>
				<td align="center">:</td>
				<td><?php echo $thn_pelajaran; ?></td>
			</tr>
			<tr><td colspan="7" align="center"><br></td></tr>
			<tr>
				<td colspan="7"><b>CAPAIAN HASIL BELAJAR</b></td>
			</tr>
		</table>

		<b style="font-size: 70%;">&nbsp; &nbsp; Capaian Pembelajaran</b>
		<table width="100%" class="borr">
			<thead>
				<tr>
					<td align="center" class="borr" width="3%"><b>No</b></td>
					<td align="center" class="borr" width="36%"><b>Mata Pelajaran</b></td>
					<td align="center" class="borr" width="9%"><b>Nilai</b></td>
					<!-- <td align="center" class="borr" width="9%"><b>Predikat</b></td> -->
					<td align="center" class="borr" width="43%"><b>Capaian Kompetensi</b></td>
				</tr>
			</thead>
			<?php 
			$no_a=1; 
			$km=1;
			$r_tp=0;
			$r_tk=0;
			foreach ($kel_mapel as $k){ 
				?>
				<tr>
					<td colspan="4" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
				</tr>
				<?php
				foreach ($urutan_mapel[$k->id_kel] as $u){ 
					?>
					<tr>
						<td align="center" class="borr1"><?php echo $no_a++; ?></td>
						<td class="borr1"><?php echo $u->nama_mapel."<br>".$nm_guru[$u->id_mapel]; ?></td>
						<!-- <td class="borr1" align="center"><?php echo number_format($kkm[$u->id_mapel]); ?></td> -->
						<td class="borr1" align="center"><?php echo number_format($p_angka[$u->id_mapel]); ?></td>
						<!-- <td class="borr1" align="center"><?php echo $p_huruf[$u->id_mapel]; ?></td> -->
						<td class="borr1" align="justify"><?php echo $n_desk[$u->id_mapel]; ?></td>
						<!-- <td class="borr1" align="center"><?php echo number_format($kkm[$u->id_mapel]); ?></td>
						<td class="borr1" align="center"><?php echo number_format($k_angka[$u->id_mapel]); ?></td>
						<td class="borr1" align="center"><?php echo $k_huruf[$u->id_mapel]; ?></td> -->
					</tr>
					<?php 

					$t_p += $p_angka[$u->id_mapel];
					$t_k += $k_angka[$u->id_mapel];
				} 
			} 
			$r_tp=$t_p/$jmlmapel;
			//$r_tk=$t_k/$jmlmapel;
			//$jml_nilai = $t_p + $t_k;
			$jml_nilai = $t_p;
			//$rata=($r_tp+$r_tk)/2;
			$rata=($r_tp);

			?>
		</table>
		<br><!-- <div class="page_break"></div>  -->
		<b style="font-size: '70%'; ">&nbsp; &nbsp;B. Ekstra Kurikuler</b>
		<table width="55%"  class='borr'>
			<tr>
				<td align="center" class="borr" width="3%"><b>No</b></td>
				<td align="center" class="borr" width="41%"><b>Kegiatan Ektrakurikuler</b></td>
				<td align="center" class="borr" width="12%"><b>Predikat</b></td>
			</tr>
			<?php 
			if ($j_keg_ekskul==0){
				for ($i=1; $i <= 3; $i++) { 
					echo "<tr>
					<td class='borr'>$i</td>
					<td class='borr'></td>
					<td class='borr'></td>
					</tr>";
				}
			} else {
				$n_eks=1; foreach ($keg_ekskul as $eks){ ?>
					<tr>
						<td class='borr'><?php echo $n_eks++; ?></td>
						<td class='borr'><?php echo $eks->ekskul; ?></td>
						<td class='borr'><?php echo $eks->nilai_ekskul; ?></td>
					</tr>
				<?php } 
			}?>
		</table>

		
			<?php 
				$j_keg_ekskul = count($keg_ekskul);
				if ($j_keg_ekskul == 0){
					for ($i=1; $i <= 3; $i++) { 
						echo "<tr>
						<td class='borr'>$i</td>
						<td class='borr'></td>
						<td class='borr'></td>
						</tr>";
					}
				} else {
					$n_eks=1; foreach ($keg_ekskul as $eks){ ?>
						<tr>
							<td class='borr'><?php echo $n_eks++; ?></td>
							<td class='borr'><?php echo $eks->ekskul; ?></td>
							<!-- Sesuaikan predikat atau nilai berdasarkan kolom aslinya di database -->
							<td class='borr' align="center"><?php echo $eks->predikat ?? $eks->nilai ?? '-'; ?></td>
						</tr>
					<?php } 
				}?>
		
		<table width="100%">
			<tr>
				<td width="50%" valign="top">
					<b style="font-size: '70%'; ">&nbsp; &nbsp;D. Ketidakhadiran</b>
					<table width="100%" class='borr'>
						<tr>
							<td width="10%" class='borr' align="center">1</td>
							<td width="50%" class='borr'>Sakit</td>
							<td width="40%" class='borr'>: <?php echo $sakit; ?> hari</td>
						</tr>
						<tr>
							<td class='borr' align="center">2</td>
							<td class='borr'>Izin</td>
							<td class='borr'>: <?php echo $izin; ?> hari</td>
						</tr>
						<tr>
							<td class='borr' align="center">3</td>
							<td class='borr'>Tanpa Keterangan</td>
							<td class='borr'>: <?php echo $tk; ?> hari</td>
						</tr>
					</table>
				</td>
				<td width="50%">
					<b style="font-size: '70%'; ">&nbsp; &nbsp;E. Peringkat</b>
					<table width="100%" class='borr'>
						<tr>
							<td width="40%" class='borr'>Jumlah Nilai</td>
							<td width="5%" class='borr'>:</td>
							<td width="20%" class='borr'><?php echo number_format($jml_nilai); ?></td>
							<td width="30%" class='borr'></td>
						</tr>
						<tr>
							<td class='borr'>Rata-rata Nilai	</td>
							<td class='borr'>:</td>
							<td class='borr'><?php echo number_format($rata,2); ?></td>
							<td class='borr'></td>
						</tr>
						<tr>
							<td class='borr'><br><!-- Indeks Komulatif --></td>
							<td class='borr'></td>
							<td class='borr'><?php //echo $rangking[$id_siswa]; ?></td>
							<td class='borr'><!-- dari <?php echo $jml_siswa; ?>  siswa --></td>
						</tr>
					</table>
				</td>
			</tr>
		</table><br>

		<b style="font-size: '70%'; ">&nbsp; &nbsp;F. Catatan Wali Kelas</b>
		<table width="100%" class="borr" border="1">
			<?php if ($catatan[0]->catatan==""){ ?>
				<tr>
					<td class="borr"><br><br><br><br><br><br><br></td>
				</tr>
			<?php } else { ?> 
				<tr>
					<td align="justify" class="borr"><?php echo $catatan[0]->catatan; ?></td>
				</tr>
			<?php } ?>
		</table><br>

		<!-- <b style="font-size: '70%'; ">&nbsp; &nbsp;H. Tanggapan Orangtua/ wali</b>
		<table width="100%">
			<tr>
				<td colspan="7" rowspan="7" class="borr"><br></td>
			</tr>
		</table> -->
		
		<br><br>
		<table width="100%">
			<tr>
				<td colspan="4" width='70%'></td>
				<td width='30%'><b>Bandung, <?php echo tgl_indo(tanggal_raport($id_tahun, $id_satuan_waktu, $id_tingkatan_kelas, $id_kategori_ujian)); ?></b></td>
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
			<tr>
				<td colspan="5"><br></td>
			</tr>
			<tr>
				<td colspan="5"><br></td>
			</tr>
			<tr>
				<td colspan="5"><br></td>
			</tr>
			<tr>
				<td><b><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></b></td>
				<td></td>
				<td><b><u><?php echo $nm_walikelas; ?></u></b></td>
				<td></td>
				<td><b><u><?php echo $nm_kepsek; ?></u></b></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td><b>NIK. <?php echo $nrp_wakel; ?></b></td>
				<td></td>
				<td><b>NIK. <?php echo $nrp_kepsek; ?></b></td>
			</tr>
		</table>
	<?php } else {
		echo "Maaf Urutan Mapel belum disetting. Silahkan setting terlebih dahulu !!!";
	}?>

</body>