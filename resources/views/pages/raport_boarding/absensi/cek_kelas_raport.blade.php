<div class="col-xs-12 col-sm-2">
	<select class="form-control select2 " name='kelas' required='true'>                            
		<option value=''>---Kelas---</option>
		<option value='all'>All</option>
		<?php
		foreach($kelas as $k){
			echo "<option value='".$k->nama_kelas."'>".$k->nama_kelas."</option>";
		}
		?>
	</select>
</div>