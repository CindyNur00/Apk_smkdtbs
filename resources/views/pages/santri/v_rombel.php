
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
           
              
              <h3 class="box-title">Data Rombongan Belajar </h3>
              <div class="box-tools pull-right">
                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
            </div>

<form role="form" action="<?php echo base_url('kelas/rombongan_belajar'); ?>" method="post">
   <div class="box-body">
              <div class="form-group">
                    <label class="col-sm-2" >Tahun Akademik</label>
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


                  <table class="table table-bordered" id="datatablefull">
				<thead>
                    <tr>
                     <th>No.</th>
                      <th>NIS</th>
                      <th>Nama</th>
                       <th>Jenis Kelamin</th>
                       <th>Usia</th>
                      <th>Kelas</th>
                      <th>TA</th>
                      <!--<th>Aksi</th>-->
                    </tr>
                </thead>
				<tbody>
                <?php
                     foreach ($tampilrombel as $r)
                      {
                        $no++;
                        echo"<tr>";
                  ?>

                  <?php
						echo "<td>$no</td>";
						echo "<td>".$r->nis."</td>";
						echo "<td>".strtoupper($r->nama_lengkap)."</td>";
						echo "<td>".$r->jk."</td>";
						//Menghitung Usia
						$lahir = new DateTime($r->tanggal_lahir);
						$today = new DateTime();
						$umur = $today->diff($lahir);
                      echo "<td>".$umur->y." Tahun, ".$umur->m." Bulan</td>"; 
					  
						echo "<td>".$r->nama_kelas."</td>";
						echo "<td>".$r->tahun1."/".$r->tahun2."</td>";
						//echo "<td>";
                       // echo"<a href='".base_url()."kelas/#'><i class='fa fa-pencil-square-o' aria-hidden='true'></i></a>&nbsp;&nbsp;

                      //echo" </td>";
                    
                        echo"</tr>";
                      } 
                      
                ?> 
            </tbody>
                  </table>
                </div>

             
           </div>

      