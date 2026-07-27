<style>
	.borr {
		border-collapse: collapse;
		border: 1px solid black;
		padding: 3px;
		font-color: black;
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
		font-color: black;
		font-family: Times;
		font-size: 65%;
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
	body {  
		margin: 0px;
		padding-top: 0px;
		padding-bottom: 0px;
		padding-left: 0px;
		padding-right: 0px;     
	}  
	td {
		font-family: Times;
		font-size: 80%;
	}
	table {
		/*page-break-inside: auto;*/	
		border-collapse: collapse;	
	}
</style>

<body>
	<?php if (count($kel_mapel) != 0){ ?>
		<!-- <img src="<?php echo $_SERVER['DOCUMENT_ROOT']."/images/kop_dt.jpg"; ?>" width='98%' height='80%'><br><br> -->
		<table width='100%'>
			<tr>
				<td colspan="7" align="center" style="font-size: 17px;">LAPORAN PENCAPAIAN KOMPETENSI PESERTA DIDIK</td>
			</tr>
			<tr>
				<td colspan="7"><br></td>
			</tr>
			<tr>
				<td width="19%">Nama Peserta Didik </td>
				<td width="1%" align="center">:</td>
				<td width="21%"><?php $ex=explode(" ", $nm_siswa); echo $ex[0]." ".$ex[1]." ".$ex[2]." ".substr($ex[3], 0,1)."."; ?></td>
				<td width="17%"></td>		
				<td width="21%">Program Keahlian</td>
				<td width="1%" align="center">:</td>
				<td width="42%"><?php echo $program_keahlian; ?></td>
			</tr>
			<tr>
				<td>Nomor Induk Siswa</td>
				<td align="center">:</td>
				<td><?php echo $nis; ?></td>
				<td></td>
				<td>Kompetensi Keahlian</td>
				<td align="center">:</td>
				<td><?php echo $kompetensi_keahlian; ?></td>
			</tr>	
			<tr>
				<td>Kelas/Semester</td>
				<td align="center">:</td>
				<td><?php echo $nm_kelas."/".$semester; ?></td>
				<td></td>
				<td>Tahun Pelajaran</td>
				<td align="center">:</td>
				<td><?php echo $thn_pelajaran; ?></td>
			</tr>	
		</table>
		<br>
		<table width="100%" class="borr">
			<thead>
				<tr>
					<td rowspan="2" align="center" class="borr" width="5%"><b>No</b></td>
					<td rowspan="2" align="center" class="borr" width="40%"><b>Mata Pelajaran</b></td>
					<td colspan="2" align="center" class="borr" width="10%"><b>Pengetahuan <br> (KI-3)</b></td>
					<td colspan="2" align="center" class="borr" width="10%"><b>Keterampilan <br> (KI-4)</b></td>
					<td colspan="2" align="center" class="borr" width="35%"><b>Sikap Sosial dan Spiritual  <br> (KI-1 dan KI-2)</b></td>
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
			$no_a=1; 
			$km=1;
			$r_tp=0;
			$r_tk=0;
			foreach ($kel_mapel as $k){ 
				?>
				<tr>
					<td colspan="7" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
					<?php 
					if ($km++ == 1){
						?>
						<td class="borr1" align="center" rowspan="<?php echo $jmlmapel+$jkel_mapel+1; ?>"><?php echo $deskripsi; ?></td>
						<?php 
					}
					?>
				</tr>
				<?php
				foreach ($urutan_mapel[$k->id_kel] as $u){ 
					?>
					<tr>
						<td align="center" class="borr1"><?php echo $no_a++; ?></td>
						<td class="borr1"><?php echo $u->nama_mapel."<br>".$nm_guru[$u->id_mapel]; ?></td>
						<td class="borr1" align="center"><?php echo number_format($p_angka[$u->id_mapel]); ?></td>
						<td class="borr1" align="center"><?php echo $p_huruf[$u->id_mapel]; ?></td>
						<td class="borr1" align="center"><?php echo number_format($k_angka[$u->id_mapel]); ?></td>
						<td class="borr1" align="center"><?php echo $k_huruf[$u->id_mapel]; ?></td>
						<td class="borr1" align="center"><?php echo $ss_huruf[$u->id_mapel]; ?></td>
					</tr>
					<?php 

					$t_p += $p_angka[$u->id_mapel];
					$t_k += $k_angka[$u->id_mapel];
				} 
			} 
			$r_tp=$t_p/$jmlmapel;
			$r_tk=$t_k/$jmlmapel;

			?>
			
				<tr>
					<td colspan="2" align="center" class="borr1"><b>Nilai Rata-Rata</b></td>
					<td align="center" class="borr1"><b><?php echo number_format($r_tp); ?></b></td>
					<td align="center" class="borr1"><b><?php echo cekNilaiHuruf($r_tp); ?></b></td>
					<td align="center" class="borr1"><b><?php echo number_format($r_tk); ?></b></td>
					<td align="center" class="borr1"><b><?php echo cekNilaiHuruf($r_tk); ?></b></td>
					<td colspan="2" class="borr1"></td>
				</tr>
			</tbody>
		</table>
		<br><br>
		<div class="page_break"></div> 
		<table width="100%"  class='borr'>
			<tr>
				<td align="center" class="borr"><b>No</b></td>
				<td align="center" class="borr"><b>Kegiatan Ektrakurikuler</b></td>
				<td align="center" class="borr"><b>Predikat</b></td>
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
						<td class='borr' align="center"><?php echo $eks->nilai_ekskul; ?></td>
					</tr>
				<?php } 
			}?>
		</table><br>

		<!-- <br><br><div class="page_break"></div> -->
		<table width="50%" class='borr'>
			<tr>
				<td width="5%" class='borr'><b>No</b></td>
				<td width="45%" class='borr' colspan="2"><b>Ketidakhadiran</b></td>
			</tr> 
			<tr>
				<td width="5%" class='borr' align="center">1</td>
				<td width="30%" class='borr'>Sakit</td>
				<td width="10%" class='borr' align="center"><?php echo $sakit; ?></td>
			</tr>
			<tr>
				<td class='borr' align="center">2</td>
				<td class='borr'>Izin</td>
				<td class='borr' align="center"><?php echo $izin; ?></td>
			</tr>
			<tr>
				<td class='borr' align="center">3</td>
				<td class='borr'>Tanpa Keterangan</td>
				<td class='borr' align="center"><?php echo $tk; ?></td>
			</tr>
		</table>
		
		<br>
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
	<?php }  else {
		echo "Maaf Urutan Mapel belum disetting. Silahkan setting terlebih dahulu !!!";
	} ?>
	<!-- DATA DESKRIPSI -->
	<?php if(count($kel_mapel) != 0){ ?>
	<div class="page_break"></div>
	<img src="<?php echo $_SERVER['DOCUMENT_ROOT']."/images/kop_dt.jpg"; ?>" width='98%' height='80%'><br><br>
		<table width='100%'>
			<tr>
				<td colspan="7" align="center" style="font-size: 17px;">LAPORAN PENCAPAIAN KOMPETENSI PESERTA DIDIK</td>
			</tr>
			<tr>
				<td colspan="7"><br></td>
			</tr>
			<tr>
				<td width="19%">Nama Peserta Didik </td>
				<td width="1%" align="center">:</td>
				<td width="21%"><?php echo $nm_siswa; ?></td>
				<td width="17%"></td>		
				<td width="21%">Program Keahlian</td>
				<td width="1%" align="center">:</td>
				<td width="42%"><?php echo $program_keahlian; ?></td>
			</tr>
			<tr>
				<td>Nomor Induk Siswa</td>
				<td align="center">:</td>
				<td><?php echo $nis; ?></td>
				<td></td>
				<td>Kompetensi Keahlian</td>
				<td align="center">:</td>
				<td><?php echo $kompetensi_keahlian; ?></td>
			</tr>	
			<tr>
				<td>Kelas/Semester</td>
				<td align="center">:</td>
				<td><?php echo $nm_kelas."/".$semester; ?></td>
				<td></td>
				<td>Tahun Pelajaran</td>
				<td align="center">:</td>
				<td><?php echo $thn_pelajaran; ?></td>
			</tr>	
		</table>
		<br>
			<table width="100%" class="borr">
			<thead>
				<tr>
					<td align="center" class="borr" width="5%"><b>No</b></td>
					<td align="center" class="borr" width="35%"><b>MATA PELAJARAN</b></td>
					<td align="center" class="borr" width="10%"><b>KOMPETENSI</b></td>
					<td align="center" class="borr" width="50%"><b>CATATAN </b></td>
				</tr>
			</thead>
			<tbody>
			<?php 
			$no_a1=1; 
			foreach ($kel_mapel as $k){ 
				?>
				<tr>
					<td colspan="4" class="borr"><b><?php echo $k->nm_kelompok; ?></b></td>
				</tr>
				<?php
				foreach ($urutan_mapel[$k->id_kel] as $u){ 
					?>
					<tr>
						<td align="center" align="center" style="border-right: 1px solid black;"><?php echo $no_a1++; ?></td>
						<td align="left" rules="cols" style="border-right: 1px solid black;"><?php echo $u->nama_mapel."<br>".$nm_guru[$u->id_mapel]; ?></td>
						<td class="borr2">Pengetahuan</td>
						<td class="borr2"><?php echo $desk_pengetahuan[$u->id_mapel]; ?></td>
					</tr>
					<tr>
						<td rules="cols" style="border-right: 1px solid black;"></td>
						<td rules="cols" style="border-right: 1px solid black;"></td>
						<td class="borr2">Keterampilan</td>
						<td class="borr2"><?php echo $desk_keterampilan[$u->id_mapel]; ?></td>
					</tr>
					<tr>
						<td rules="cols" style="border-right: 1px solid black; border-bottom: 1px solid black;"></td>
						<td rules="cols" style="border-right: 1px solid black; border-bottom: 1px solid black;"></td>
						<td class="borr2">Sikap</td>
						<td class="borr2"><?php echo $desk_sikap[$u->id_mapel]; ?></td>
					</tr>
					<?php 
				} 
			} 
			?>
			</tbody>
		</table>
	<?php } ?>
</body>