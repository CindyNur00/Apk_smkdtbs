<div class="col-xs-12 col-sm-2">
	<select class="form-control select2 " name='kelas' required='true'>                            
		<option value=''>---Halaqah---</option>
		<option value='all'>All</option>
		<?php
		foreach($halaqah as $h){
			echo "<option value='".$h->nrp."'>".$h->kelompok."</option>";
		}
		?>
	</select>
</div>