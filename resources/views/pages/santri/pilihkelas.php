
<!--Tab Kedua Untuk Lihat Data -->
  <div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2" >Kelas</label>
                    <div class="col-xs-3">
                              <select name = "idkelas" class="form-control select2">
                                <option value="">--Pilih Kelas--</option>
                                 <option value="Semua">Semua</option>
                               <?php
                               foreach ($tkelas as $pr)
                              {
                                  echo"<option value ='".$pr->id_kelas."'>".$pr->nama_kelas."";
                              }
                               ?>
                              </select>
                  </div>   
          </div>
    </div>