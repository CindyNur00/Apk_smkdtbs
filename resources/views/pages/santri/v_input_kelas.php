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
            <h3 class="box-title"><b>Input Master Kelas</b></h3>
            <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <form action="<?php echo base_url('kelas/tambahkelas'); ?>" method="post" class="form-horizontal">
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tingkat / Grade Kelas</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='tingkatkelas' required>
								<option value=''>---Pilih---</option>
								<?php
									foreach ($tampiltkelas as $pr)
									  {
										  echo"<option value ='".$pr->id_tingkatan_kelas."'>".$pr->tingkat."";
									  }
								?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Kurikulum</label>
						<div class="col-sm-2 col-md-3"> 
							<select class="form-control select2" name='id_kurikulum' required > 
								<option value=''>---Pilih---</option>
								<?php

                           foreach ($kurikulum as $kr)
                          {
                              echo"<option value ='".$kr->id_kurikulum."'>".$kr->nama_kurikulum."";
                          }
                           ?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Program Studi</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='prodi' >
                           <?php

                           foreach ($tampilprodi as $pr)
                          {
                              echo"<option value ='".$pr->id_prodi."'>".$pr->nama_prodi."";
                          }
                           ?>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tahun Pelajaran</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='tahun_pelajaran' required>
								<?php
								   foreach ($tampilta as $pr)
								{
									echo"<option value ='".$pr->id_tahun."'>".$pr->tahun1." / ".$pr->tahun2."";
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
									echo "<option value='".$peg->nrp."'>$peg->nrp - $peg->nama</option>";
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
									echo "<option value='".$peg->nrp."'>$peg->nrp - $peg->nama</option>";
								}
								?>
							</select>
						</div>
					</div> 

					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Musyrif / Musyrifah 2</label>
						<div class="col-sm-2 col-md-3">
							<select class="form-control select2" name='musyrif2' >
								<option value=''>---Pilih---</option>
								<?php
								foreach($tampilpegawai as $peg){ 
									echo "<option value='".$peg->nrp."'>$peg->nrp - $peg->nama</option>";
								}
								?>
							</select>
						</div>
					</div> 
					
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Nama Kelas</label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name="nama_kelas" maxlength="50" required></div>
						<b>*) Isi Dengan Nama Kelas. Contoh : X1, XI IPA 1</b>
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Kapasitas Siswa  Per Kelas</label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name='kapasitas'  maxlength='10' required></div>
					</div> 
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Nama Lain Kelas</label>
						<div class="col-sm-2 col-md-3"><input type="text" class="form-control" name='keterangan'  maxlength='30' required></div>
					</div><b>*) Contoh : Umar Bin Khottob, Bilal Bin Rabbah,dll</b>
					
					<?php
						foreach ($id_thn as $th)
						{
					?>
						<input type="hidden" value="<?php echo $th->id_tahun; ?>" name="id_tahun">
					<?php	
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