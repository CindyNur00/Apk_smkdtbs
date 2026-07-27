 <div class="form-group">
                <label class="col-sm-2">Mata Pelajaran</label>
               <div class="col-sm-2 col-md-3">
                  <select class="form-control select2" name="id_mapel" required="true">
								<option value=''>--Pilih Mata Pelajaran--</option>
								<?php
								foreach($mapel as $mpl){ 
									echo "<option value='".$mpl->id_mapel."'>".$mpl->mapel."</option>";
								}
								?>
							</select>
                </div>
              </div>