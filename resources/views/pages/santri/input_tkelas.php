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
            <h3 class="box-title"><b>Input Master Tingkatan Kelas</b></h3>
            <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <form action="<?php echo base_url('kelas/simpan_tkelas'); ?>" method="post" class="form-horizontal">
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Jenjang Pendidikan</label>
						<div class="col-sm-2 col-md-2">
							<select class="form-control select2" name='jenjang_pendidikan' required>
								<option value=''>---Pilih---</option>
								<?php
									foreach ($jenjang as $jn)
									  {
										  echo"<option value ='".$jn->id_jenjang."'>".$jn->keterangan."";
									  }
								?>
							</select>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tingkat Pendidikan</label>
						<div class="col-sm-2 col-md-2">
							<select class="form-control select2" name='tingkat_pendidikan' required>
								<option value=''>---Pilih---</option>
								<?php
									foreach ($tingkat as $tk)
									  {
										  echo"<option value ='".$tk->id_tp."'>".$tk->nama_tp."";
									  }
								?>
							</select>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Tingkatan Kelas </label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name="nama_kelas" maxlength="50" required></div>
					
					</div>
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Nama Lain Tingkatan</label>
						<div class="col-sm-2 col-md-2"><input type="text" class="form-control" name='kapasitas'  maxlength='10' required></div>
					</div> 
					<div class="form-group">
						<label class="col-sm-1 control-label col-md-2">Status Aktif</label>
						<div class="col-sm-2 col-md-2">
							<select class="form-control select2" name='status_aktif' required>
								<option value='Aktif'>Aktif</option>
								<option value='Tidak Aktif'>Tidak Aktif</option>
							</select>
						</div>
					</div>
					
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