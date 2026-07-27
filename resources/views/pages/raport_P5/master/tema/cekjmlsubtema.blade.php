<table class="table table-borderred table-hover table-responsive" rules='all' width="50%">
	<tr>
		<th>No</th>
		<th>Nama Sub Tema</th>
	</tr>
	<?php 
	$no=1;
	for ($i=0; $i < $jml; $i++) { 
	?>
	<tr>
		<td><?php echo $no++; ?></td><input type="hidden" name="id[]" value="<?php echo $i; ?>">
		<td><input type="text" class="form-control" name="subtema<?php echo $i; ?>" required></td>
	</tr>
	<?php 
	}
	?>
</table>