<div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Edit Data Kelas</h3>
              <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
              </div> 
			  
			  
			    <form action="" method="post" class="form-horizontal">
					<div class="form-group">
						<div class="col-sm-1 col-md-2">
							<select class="form-control select2" name='id_tahun'>
								<option value="">-Tahun Masuk-</option>
                              <?php
                                  foreach($ta as $thn)
                                  {
									  echo"<option value='".$thn->id_tahun."'";
									  foreach($taktif as $tk)
									 {
											if($thn->id_tahun=="$tk->id_tahun")
											{
												echo"selected"; 
											}
									  }
									  echo">".$thn->periode."";
                                  }
                              ?>
							</select>
						</div>
						<div class="col-sm-1 col-md-2">
							<select class="form-control select2" name='id_sekolah'>
								<option value="">-Sekolah-</option>
                              <?php
                                  foreach($sekolah as $skl)
                                  {
                                        echo"<option value='".$skl->id_sekolah."'>".$skl->nama."";
                                  }
                              ?>
							</select>
						</div> 
							<div class="col-sm-1 col-md-2">
								<button type="submit" class="btn btn-info pull-left">Tampilkan</button>&nbsp;&nbsp;
							</div>
			            </div>	
		          </form>
            </div>
				
            <div class="box-body">
              <!--- Batas Atas Tab-->
	<?php
		$ids = $this->input->post('id_sekolah');
		$namasekolah = all("sekolah","id_sekolah",$ids,"nama");
		$idt = $this->input->post('id_tahun');
		$perio = all("tahun_akademik","id_tahun",$idt,"periode");
	?>
              
<center><b>DATA MASTER KELAS <br><?php echo strtoupper($namasekolah);  ?><br>TAHUN AKADEMIK <?php  echo $perio;  ?></b></center>
<div class="box-body table-responsive no-padding">
<div class="box-body">      
		</div>		
                  <table class="table table-bordered table-hover" id="datatablefull">
				   <thead>
						<tr>
						 <th>No</th>
						  <th>Tingkatan Kelas</th>
						  <th>Nama Kelas</th>
						  <th>Wali Kelas</th>
						  <th>Musyrifah 1</th>
						  <th>Musyrifah 2</th>
						  <th>Kapasitas Siswa<br>Per Kelas</th>
						  <th>Kurikulum</th>
						  <th>Aksi</th>
                       </tr>
						</thead>
						
						<tbody>
							 <?php
								 foreach ($tampilkelas as $r)
								  {
									  $no++;
								    echo"<tr>";
										echo "<td>".$no."</td>";
											echo "<td>".$r->angka."</td>";
											if(($r->ktr=="") || ($r->ktr==""))
											{
												echo "<td>".$r->nama_kelas."</td>";
											} else {
												echo "<td>".$r->nama_kelas." (".$r->ktr.")</td>";
											}
												$walas = all("pegawai","nrp",$r->nrp,"nama");
												$musyrif1 = all("pegawai","nrp",$r->nrp_musyrif,"nama");
												$musyrif2 = all("pegawai","nrp",$r->nrp_musyrif2,"nama");
											echo "<td>".$walas."</td>";
											echo "<td>".$musyrif1."</td>";
											echo "<td>".$musyrif2."</td>";
											echo "<td>".$r->kapasitas_kelas."</td>";

											$kur = all("sekolah_kurikulum","id_kurikulum",$r->id_kurikulum,"nama_kurikulum");
											echo "<td>".$kur."</td>";
										echo "<td> 
										<a href='".base_url()."kelas/form_edit_kelas/".$r->id_kelas."'><button class='btn btn-block btn-primary btn-xs'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Edit </button></a>&nbsp;&nbsp;";
										echo"  </td>";
								  echo"</tr>";
								  } 
							?> 
							
						</tbody>
				  </table>
	</div>
</div>