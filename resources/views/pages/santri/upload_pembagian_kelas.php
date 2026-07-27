<script type="text/javascript">
  var bb="<?php echo base_URL()?>ekstrakulikuler/";
  function cekpelatih(id, tampil) {
    var id;
    var tampil; 

    var key = $("#" + id).val();
    var val = $("#" + id).attr("val");
    var ajx = $.ajax
        ({
          url: bb + "cek_pelatih2", 
          data: "jenis_pelatih=" + key,
          cache: false,
          beforeSend: function (msg) {
            $("#" + tampil).html("<i class='fa fa-cog fa-spin'></i><small><br>memuat data...</small>");
          },
          success: function (msg) {
            $("#" + tampil).html(msg);
          }
        });
  }
</script>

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
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><b>Download Master Pembagian Kelas</b></h3>
            <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <form action="<?php echo base_url('kelas/download_format'); ?>" method="post" class="form-horizontal">
						<button type="submit" class="btn btn-info pull-left">Download</button>
					</div>
				</div>
			</form>
        
    
	<!--- Menampilkan data-->
	<div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><b>Upload Data Pembagian Kelas</b></h3>
            <div class="box-tools pull-right"> 
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div class="box">
				<!-- /.box-header -->
				<div class="box-body">
				 <form action="<?php echo base_url('kelas/upload_pembagian_kelas'); ?>" method="post" class="form-horizontal">
					 <input type="file" name="upload_master">
							<button type="submit" class="btn btn-info pull-left">Upload</button>
					</div>
				</div>
			</form>
					
				</div>
			</div>
		</div>
    </div>
</section>