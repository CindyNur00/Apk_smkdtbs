
<script type="text/javascript">
  var bb="<?php echo base_URL()?>kelas/";
  function cek_ta(id, tampil) {
    var id;
    var tampil; 

    var key = $("#" + id).val();
    var val = $("#" + id).attr("val");
    var ajx = $.ajax
        ({
          url: bb + "pilihankelas", 
          data: "idta=" + key,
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



      
<!--Tab Kedua Untuk Lihat Data -->
 <div class="box">
            <div class="box-header with-border">
           
              
              <h3 class="box-title">Edit Data Rombongan Belajar </h3>
	<form role="form" action="<?php echo base_url('kelas/edit_rombongan_belajar'); ?>" method="post">
			<div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2">Tahun Akademik</label>
                    <div class="col-xs-3">
                              <select name = "idta" class="form-control select2" id="idta" onchange="cek_ta('idta','loadData1');";>
                                <option value="">--Pilih Tahun Akademik--</option>
                               <?php
                               foreach ($tampilta as $pr)
                              {
                                  echo"<option value ='".$pr->id_tahun."'>".$pr->tahun1."/".$pr->tahun2;
                              }
                               ?>
                              </select>
                  </div>   
          </div>
  </div>
   <div id="loadData1"></div>
  <div class="box-body">
        <div class="form-group">
            <div>
                <button type="submit" name="submit" id="submit" class="btn btn-danger">Cari</button>
            </div>
      </div>   
     </form>
<div class="box-body">
 <!--- Batas Atas Tab-->
<div class="box-body table-responsive no-padding">
<form role="form" action="<?php echo base_url('kelas/simpan_edit_rombongan_belajar'); ?>" method="post">
		
                  <table class="table table-bordered" >
				<thead>
                    <tr>
                     <th>No.</th>
                     <th>#</th>
                      <th>NIS</th>
                      <th>Nama</th>
                       <th>Jenis Kelamin</th>
                      <th>Kelas</th>
                      <th>TA</th>
                     <th>Kelas Tujuan</th> 
                    </tr>
                </thead>
				<tbody>
		
                <?php
                     foreach ($tampilrombel as $r)
                      {
                        $no++;
                        echo"<tr>";
 						echo "<td>$no</td>";
						echo "<td><input type=checkbox name='rombel[]' value='".$r->id_siswa."'></td>";
						echo "<td>".$r->nis."</td>";
						echo "<td>".strtoupper($r->nama_lengkap)."</td>";
						echo "<td>".$r->jk."</td>";
						echo "<td>".$r->nama_kelas."</td>";
						echo "<td>".$r->tahun1."/".$r->tahun2."</td>";
						echo "<td>";
				?>
							<select name="id_kelas<?php echo $r->id_siswa;  ?>">
								<option value="">--Pilih Kelas--</option>
								<?php
									 foreach($kelas_tujuan as $kls)
									 {
										echo"<option value=$kls->id_kelas>$kls->nama_kelas</option>"; 
									 }
								?>
							</select>
						<?php
						echo" </td>";
                        echo"</tr>";
                      } 
                ?> 
			
            </tbody>
                  </table> 
                </div>
<br><b>*) Ceklis dan Pilih Kelas Tujuan Data Yang Ingin Di Ubah Kelasnya</b><br>
 <div class="form-group">
            <button type="submit" name="submit" id="submit" class="btn btn-danger" onclick="javascript: return confirm('Apakah Anda Yakin Akan Menyimpan Data Ini?')">Simpan</button>
            &nbsp;&nbsp;<button type="reset" name="reset" class="btn btn-primary">Reset</button>
           </div>
                </div>
		</form>
    </div>