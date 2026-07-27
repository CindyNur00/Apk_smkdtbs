
<!--Tab Kedua Untuk Lihat Data -->
 <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Data Pembagian Kelas Siswa</h3>
              <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
              </div>
            </div>


              <form role="form" action="<?php echo base_url('kelas/pembagian_kelas'); ?>" method="post">

     <!--<div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2">Jenis Kelamin</label>
                    <div class="col-xs-2">
                              <select name = "jk" id="jk" class="form-control select2">
                                  <option value="">Semua</option>
                                  <option value="Laki-laki">Laki-laki</option>
                                  <option value="Perempuan">Perempuan</option>
                              </select>  
						</div>   
				</div>
		</div>-->
  <div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2" >Tingkatan Kelas</label>
                    <div class="col-xs-2">
                              <select name ="tkelas" class="form-control select2" >
                                  <?php
									foreach($jkelas as $kls)
									{
									?>
									<option value="<?php echo $kls->id_tingkatan_kelas;   ?>"><?php echo $kls->keterangan;     ?></option>
									<?php
									}
									?>
                              </select>  
                  </div>   
          </div>
  </div>
    <div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2">Tahun Akademik</label>
                    <div class="col-xs-2">
						<?php
						foreach($tampilta as $ta)
						{
						?>
						<input type="text" class="form-control" value="<?php echo $ta->periode;  ?>" readonly>
						<input type="hidden"  value="<?php echo $ta->id_tahun;  ?>"  name='tahun_akademik'>
						<?php
						}
						?>
					</div>
          </div>
  </div>
  
  
  
  


  <div class="box-body">
        <div class="form-group">
            <div>
                <button type="submit" name="submit" id="submit" class="btn btn-danger">Cari</button>
            </div>
  </div>   
  </form>

<br><b>*) Klik Tombol Cari Untuk Menampilkan Data Dengan Lengkap</b><br>


           
              <!--- Batas Atas Tab-->
 <form role="form" action="<?php echo base_url('kelas/simpanbagikelas'); ?>" method="post">
              

<?php

     foreach($tampilta as $th) 
        {


$jrow = $this->m_models->getRows("kelas where id_tahun='".$th->id_tahun."'"); 
}
?>
			<div class="box-body table-responsive no-padding">
                  <table class="table table-stripped table-hover" rules='all' id="datatableall"   width="100%">
				 <thead>
                    <tr>
                      <th rowspan="2">No</th>
                      <th rowspan="2">NIS</th>
                      <th rowspan="2">Nama</th>
                       <th rowspan="2">Jenis Kelamin</th>
                       <th rowspan="2">Usia</th>
                      <th colspan="<?php echo $jrow;     ?>">Nama Kelas</th>
                    </tr>
                    <tr>
                      <?php
                          foreach($tampilkelas as $tk)
                          {
                          echo "<th>".$tk->nama_kelas."</th>";
                        }

                  ?>

                    </tr>
				</thead>
				<tbody>
                   
                <?php

                     foreach ($tampilsiswa as $r)
                      {
                        $ht++;
                        echo"<tr>";
                  ?>

                  <?php
                     echo "<td>$ht</td>";
                    echo "<td>".$r->nis."</td>";
                    echo "<td>".$r->nama_lengkap."</td>";
                    echo "<td>".$r->jk."</td>";
					//Menghitung Usia
						$lahir = new DateTime($r->tanggal_lahir);
						$today = new DateTime();
						$umur = $today->diff($lahir);
                    echo "<td>".$umur->y." Tahun, ".$umur->m." Bulan</td>"; 
                    ?>
                   
                      <?php
                      $no=0;
                          foreach($tampilkelas as $tk)
                          {
							  
							  $ids = str_replace(".","",$r->id_siswa);
                            $no++;
                      ?>
                        <td><input type="radio" name="kelas<?php echo $ids;  ?>"  value="<?php echo $r->id_siswa."-".$tk->id_kelas;       ?>"></td>

                      <?php
                        }
                      ?>

                 
                         

                    <?php
                        echo"</tr>";
                      } 
                      
                ?> 
                    
				
                  </table>
				  <?= $link; ?>
		
                </div>

              <div class="form-group">
            <button type="submit" name="submit" id="submit" class="btn btn-danger" onclick="javascript: return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan</button>
            &nbsp;&nbsp;<button type="reset" name="reset" class="btn btn-primary">Reset</button>
           </div>
	</div>

</form>
</tbody>

