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

<script>
    $(document).ready(function() {
        // Untuk sunting
        $('#edit-data').on('show.bs.modal', function (event) {
            var div   = $(event.relatedTarget) // Tombol dimana modal di tampilkan
            var modal = $(this)

            // Isi nilai pada field
            modal.find('#id_tingkatan_kelas').attr("value",div.data('id_tingkatan_kelas'));
            modal.find('#stt').attr("value",div.data('stt'));
            modal.find('#nama_jenjang').attr("value",div.data('nama_jenjang'));
            modal.find('#nama_tp').attr("value",div.data('nama_tp'));
            modal.find('#angka').attr("value",div.data('angka'));
        });
    });
</script>
<!-- Main content -->
<section class="content">    
   <form role="form" action="<?php echo base_url('kelas/input_tkelas'); ?>" method="post">
        <div class="form-group">
            <button type="submit" name="submit" id="submit" class="btn btn-primary">+ Tambah Data</button>
        </div>
   </form>

   
<!--Tab Kedua Untuk Lihat Data -->
 <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Data Tingkatan Kelas Per Jenjang</h3>
              <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
              </div>
            </div>
            <div class="box-body">
              <!--- Batas Atas Tab-->
				<div class="box-body">
					<table  class="table table-bordered table-striped table-hover" rules='all' id="datatablefull" >
				<thead>
                    <tr>
                      <th>Jenjang Pendidikan</th>
                      <th>Tingkatan Pendidikan</th>
                       <th>Tingkat / Kelas (Angka Romawi)</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                      <th>Detail</th>
                    </tr>
				</thead>
				<tbody>
                <?php
                     foreach ($tampil_tingkat as $r)
                      {  
                        echo"<tr>";
                              echo "<td>".$r->nama_jenjang."</td>";
                              echo "<td>".$r->nama_tp."</td>";
                              echo "<td>".$r->tingkat."</td>";
								  if($r->tingkat==$r->angka)
								  {
									 echo "<td>-</td>"; 
								  } else {
									echo "<td>".$r->angka."</td>";
								  }
							  echo"<td>";  
								if($r->stt=="Aktif")
								{
									echo"<button class='btn btn-success btn-xs'>".$r->stt."</button>";
								} else {
									echo"<button class='btn btn-danger btn-xs'>".$r->stt."</button>";
								}	  
							  echo"</td>";
						 ?>
						<td>
							<a class="btn btn-xs btn-primary" data-toggle="modal" data-target="#modal_edit<?php echo $r->id_tingkatan_kelas;?>">  <i class='fa fa-pencil-square-o'></i> Edit </a>
						</td>
					<?php
                        echo"</tr>";
                      }		
                ?> 
				 </tbody>
              </table>
         </div>
     </div>
</div>
<?php
		 foreach($tampil_tingkat as $i){
			$id_tingkatan_kelas=$i->id_tingkatan_kelas;
			$nama_jenjang=$i->nama_jenjang;
			$nama_tp=$i->nama_tp;
			$tingkat=$i->tingkat;
			$angka=$i->angka;
			$stt=$i->stt;
			//echo $angka."abc";
?>
	<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" class="modal fade" id="modal_edit<?php echo $id_tahun;?>">
	    <div class="modal-dialog">
	        <div class="modal-content">
	            <div class="modal-header">
	                <button aria-hidden="true" data-dismiss="modal" class="close" type="button">x</button>
	                 <h4 class="box-title"><b>Edit Status Tingkatan Kelas</b></h4>
	            </div>
	            <form class="form-horizontal" action="<?php echo base_url('kelas/simpan_edit_tingkatan_kelas'); ?>" method="post" enctype="multipart/form-data" role="form">
							<div class="form-group">
		                        <label class="col-sm-3 control-label col-md-3">Jenjang Pendidikan</label>
		                       <div class="col-sm-4 col-md-5">
		                            <input type="text" class="form-control" value="<?php echo $nama_jenjang;?>" name="nama_jenjang" readonly >
		                            <input type="hidden" class="form-control" value="<?php echo $id_tingkatan_kelas;?>" name="id_tingkatan_kelas">
		                        </div>
		                    </div>
							<div class="form-group">
		                        <label class="col-sm-3 control-label col-md-3">Tingkat Pendidikan</label>
		                       <div class="col-sm-4 col-md-5">
		                            <input type="text" class="form-control" value="<?php echo $nama_tp;?>" name="nama_tp" readonly>
		                        </div>
		                    </div>
							<div class="form-group">
		                        <label class="col-sm-3 control-label col-md-3">Tingkat / Kelas </label>
		                       <div class="col-sm-4 col-md-5">
		                             <input type="text" class="form-control" value="<?php echo $angka;  ?>" name="angka" readonly>	 
		                        </div>
		                    </div>
		                    <div class="form-group">
		                        <label class="col-sm-3 control-label col-md-3">Status</label>
		                        <div class="col-sm-4 col-md-3">
		                              <select class="form-control select2" name="stt" required="true">
										<option value="Aktif" <?php  if ($stt=="Aktif"){echo "selected"; } ?> >Aktif</option>
										<option value="Tidak Aktif" <?php  if ($stt=="Tidak Aktif"){echo "selected"; } ?>  >Tidak Aktif</option>
									   </select>
		                        </div>
		                    </div>
							
							
							
						
		             <div class="box-footer">
						<button type="reset" class="btn btn-danger">Reset</button>
						<button type="submit" class="btn btn-info pull-left" onclick="javascript: return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini  ?')">Simpan</button>
					</div>
	                </form>
	            </div>
	        </div>
		</div>
<?php }?>
	<!-- END Modal Tambah -->
		</div>
	</body>
   </html>
</div>