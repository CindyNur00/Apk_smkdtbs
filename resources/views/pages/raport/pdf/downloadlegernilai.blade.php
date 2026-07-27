<?php
$hariini=date("Y-m-d");
$nama_file = "Leger_Nilai_".$nm_kelas."_".$hariini.".xls";
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=$nama_file");
header("Pragma: no-cache");
header("Expires: 0");

?>

<div class="box-body" width='100%'>
	<table>
		<tr>
			<td colspan="15"><b><h2>LEGER NILAI</h2></b></td>
		</tr>
		<tr>
			<td width="15%"><b>Kelas / Semester</b></td>
			<td width="3%"><b>:</b></td>
			<td width="15%"><b><?php echo $nm_kelas."/".$nm_semester; ?></b></td>
			<td width="14%"></td>
			<td width="15%" colspan="4"><b>Program Keahlian</b></td>
			<td width="3%"><b>:</b></td>
			<td width="20%" colspan="6"><b><?php echo $program_keahlian; ?></b></td>
		</tr>
		<tr>
			<td><b>Tahun Pelajaran</b></td>
			<td><b>:</b></td>
			<td><b><?php echo all("tahun_akademik", "id_tahun", $id_tahun, "periode"); ?></b></td>
			<td></td>
			<td colspan="4"><b>Kompetensi Keahlian</b></td>
			<td><b>:</b></td>
			<td colspan="6"><b><?php echo $kompetensi_keahlian; ?></b></td>
		</tr>
		<tr>
			<td><b>Wali Kelas</b></td>
			<td><b>:</b></td>
			<td><b><?php echo $nm_walikelas; ?></b></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
	</table><br>


	<table class="table table-borderred table-hover table-responsive" border="1">
		<thead>
			<tr>
				<td colspan="5" align="center"><b>NOMOR URUT MATA PELAJARAN</b></td>
				<?php 
				$n=1;
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						echo "<td colspan='10' align='center'><b>".$n++."</b></td>";
					}
				}
				?>
			</tr>
			<tr>
				<td colspan="5" align="center"><b>MATA PELAJARAN</b></td>
				<?php 
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						echo "<td colspan='10' align='center'><b>".$u->nama_mapel."</b></td>";
					}
				}
				?>
			</tr>
			<tr>
				<td colspan="5" align="center"><b>GURU PENGAMPU</b></td>
				<?php 
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						echo "<td colspan='10' align='center'><b>".$nm_guru[$u->id_mapel]."</b></td>";
					}
				}
				?>
			</tr>
			<tr>
				<td colspan="5" align="center"><b>KBM</b></td>
				<?php 
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						echo "<td colspan='10' align='center'><b>".$kkm[$u->id_mapel]."</b></td>";
					}
				}
				?>
			</tr>
			<tr>
				<td rowspan="2" align="center"><b>No</b></td>
				<td rowspan="2" align="center"><b>NIS</b></td>
				<td rowspan="2" align="center"><b>Nama</b></td>
				<td rowspan="2" align="center"><b>Total Nilai</b></td>
				<td rowspan="2" align="center"><b>Peringkat</b></td>
				<?php 
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						?>
						<td colspan="5" align="center"><b>Pengetahuan</b></td>
						<td colspan="4" align="center"><b>Keterampilan</b></td>
						<td align="center"><b>Sikap</b></td>
						<?php 
					}
				}
				?>
			</tr>
			<tr>
				<?php 
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						?>
						<td><b>RUH</b></td>
						<td><b>UTS</b></td>
						<td><b>UAS</b></td>
						<td><b>NA</b></td>
						<td><b>PRE</b></td>

						<td><b>RT</b></td>
						<td><b>RUP</b></td>
						<td><b>NA</b></td>
						<td><b>PRE</b></td>

						<td><b>SB/B/C/K</b></td>
						<?php 
					}
				}
				?>
			</tr>
		</thead>
		<tbody>
			<?php 
			foreach ($tampilsiswa as $s) {
				$no++;
				echo "<tr>
				<td>$no</td>
				<td>".$s->nis."</td>
				<td>".$s->nama_lengkap."</td>
				<td>".number_format($total_na[$s->id_siswa])." (".number_format($rata[$s->id_siswa],2).")</td>
				<td>".number_format($peringkat[$s->id_siswa])."</td>";
				foreach ($kel_mapel as $k){ 
					foreach ($urutan_mapel[$k->id_kel] as $u){ 
						echo "<td>".number_format($ruh[$s->id_siswa][$u->id_mapel])."</td>
						<td>".number_format($uts[$s->id_siswa][$u->id_mapel])."</td>
						<td>".number_format($uas[$s->id_siswa][$u->id_mapel])."</td>
						<td>".number_format($nilai_akhir[$s->id_siswa][$u->id_mapel])."</td>
						<td>".$predikat[$s->id_siswa][$u->id_mapel]."</td>

						<td>".number_format($rt[$s->id_siswa][$u->id_mapel])."</td>
						<td>".number_format($rup[$s->id_siswa][$u->id_mapel])."</td>
						<td>".number_format($nilai_akhir_p[$s->id_siswa][$u->id_mapel])."</td>
						<td>".$predikat_p[$s->id_siswa][$u->id_mapel]."</td>

						<td>".$predikat_s[$s->id_siswa][$u->id_mapel]."</td>
						"; 
					}
				}
				?>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>