<?php 
    if ($this->session->flashdata('sukses')) { ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h6><i class="icon fa fa-check"></i><b>BERHASIL</b></h6>
            <?php echo $this->session->flashdata('sukses');?>
        </div>
    <?php
    }elseif ($this->session->flashdata('gagal')) { ?>
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h6><i class="icon fa fa-check"></i>GAGAL</h6>
            <?php echo $this->session->flashdata('gagal');?>
        </div>
    <?php
    }
    ?>
		
	
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><b>Edit Master Kelas</b></h3>
            <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <form action="<?php echo base_url('kelas/simpan_edit_kelas'); ?>" method="post" class="form-horizontal">
			
			<?php  
			foreach ($kelas as $kl)
			{
			?>
			
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tingkat / Grade Kelas</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='tingkatkelas' required>
								<option value=''>---Pilih---</option>
								<?php
									foreach ($tampiltkelas as $pr)
									  {
										  echo"<option value ='".$pr->id_tingkatan_kelas."'";
										  if($kl->id_tingkatan_kelas==$pr->id_tingkatan_kelas)
										  {
											  
											  echo"selected";
										  }
										  echo">".$pr->tingkat."";
									  }
								?>
								<input type="hidden" name="id_kelas" value="<?php echo $kl->id_kelas;   ?>">
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Kurikulum</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='id_kurikulum' >
								<option value=''>---Pilih---</option>
								<?php
								   foreach ($kurikulum as $kur)
								{
									echo"<option value ='".$kur->id_kurikulum."'";
									  if($kl->id_kurikulum==$kur->id_kurikulum)
									  {
										  echo "selected";
									  }
									echo">".$kur->nama_kurikulum."";
								}
								?>
							</select>
						</div>
					</div>
					<!--<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tahun Pelajaran</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='tahun_pelajaran' required>
								<?php
								   foreach ($tampilta as $pr)
								{
									echo"<option value ='".$pr->id_tahun."'";
									  if($pr->id_tahun==$kl->id_tahun)
									  {
										  echo "selected";
									  }
									
									echo">".$pr->tahun1." / ".$pr->tahun2."";
								}
								?>
							</select>
						</div>
					</div>-->

					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tahun Pelajaran</label>
						<div class="col-sm-2 col-md-2">
						<?php $periode = all("tahun_akademik","id_tahun",$kl->id_tahun,"periode");  ?>

							<input type="text" class="form-control"  maxlength="50"  value="<?php  echo $periode;   ?>" readonly> 
							<input type="hidden" class="form-control" name="tahun_pelajaran" maxlength="50"  value="<?php  echo $kl->id_tahun;   ?>" >
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Program Studi</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='prodi' required>
                           <?php

                           foreach ($tampilprodi as $pr)
                          {
                              echo"<option value ='".$pr->id_prodi."'";
								if($kl->id_prodi==$pr->id_prodi)
								{
									echo "selected";
								}
							  
							  echo">".$pr->nama_prodi."";
                          }
                           ?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Wali Kelas</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='walikelas' required>
								<option value=''>---Pilih---</option>
								<?php
								foreach($tampilpegawai as $peg){ 
									echo "<option value='".$peg->nrp."'";
										if($kl->nrp==$peg->nrp)
										{
											echo "selected";
										}
									echo">$peg->nrp - $peg->nama</option>";
								}
								?>
							</select>
						</div>
					</div>
					
						<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Musyrif / Musyrifah 1</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='musyrif' >
								<option value=''>---Pilih---</option>
								<?php
								foreach($tampilpegawai as $peg){ 
									echo "<option value='".$peg->nrp."'";
										if($kl->musyrif==$peg->nrp)
										{
											echo "selected";
										}
									echo">$peg->nrp - $peg->nama</option>";
								}
								?>
							</select>
						</div><b>*) Kosongkan Jika Tidak Ada</b>
					</div> 


					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Musyrif / Musyrifah 2</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='musyrif2' >
								<option value=''>---Pilih---</option>
								<?php
								foreach($tampilpegawai as $pg){ 
									echo "<option value='".$pg->nrp."'";
										if($kl->musyrif2==$pg->nrp)
										{
											echo "selected";
										}
									echo">$pg->nrp - $pg->nama</option>";
								}
								?>
							</select>
						</div><b>*) Kosongkan Jika Tidak Ada</b>
					</div> 
					
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Nama Kelas</label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name="nama_kelas" maxlength="50"  value="<?php  echo $kl->nama_kelas;   ?>" required></div>
						<b>*) Isi Dengan Nama Kelas. Contoh : X1, XI IPA 1</b>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Kapasitas Siswa Per Kelas</label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name='kapasitas' value="<?php  echo $kl->kapasitas_kelas;   ?>"   maxlength='10' required></div>
					</div> 
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Nama Lain Kelas</label>
						<div class="col-sm-2 col-md-3"><input type="text" class="form-control" name='keterangan'  value="<?php  echo $kl->keterangan;   ?>" maxlength='30' required></div>
					</div><b>*) Contoh : Kelas Umar Bin Khottob, Bilal Bin Rabbah,dll</b>
					
					<?php
						foreach ($id_thn as $th)
						{
					?>
						<input type="hidden" value="<?php echo $th->id_tahun; ?>" name="id_tahun">
					<?php	
						}
					
					}		
			?>
					<div class="box-footer">
						 <button type="submit" name="submit" id="submit" class="btn btn-danger" onclick="javascript: return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan</button>&nbsp;&nbsp;
						 <button type="reset" name="reset" class="btn btn-primary">Reset</button>
					</div>
				</div>
			</form>
        </div>
    </div>
  </div>
</section>