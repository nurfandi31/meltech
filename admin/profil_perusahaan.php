
<?php
include'../config/koneksi.php';
include'header.php';
include'sidebar.php';
    if(isset($_POST['bsimpan']))
    {
		$tnama			= mysqli_real_escape_string($conn, $_POST['tnama']); 
		$talamat		= mysqli_real_escape_string($conn, $_POST['talamat']);
		$ttelepon		= mysqli_real_escape_string($conn, $_POST['ttelepon']);
		$tweb		= mysqli_real_escape_string($conn, $_POST['tweb']);
		$temail			= mysqli_real_escape_string($conn, $_POST['temail']);
    $takte_pendirian			= mysqli_real_escape_string($conn, $_POST['takte_pendirian']);
    $tbadan_usaha			= mysqli_real_escape_string($conn, $_POST['tbadan_usaha']);
		$tsurat_keterangan			= mysqli_real_escape_string($conn, $_POST['tsurat_keterangan']);
		$tnomor_induk			= mysqli_real_escape_string($conn, $_POST['tnomor_induk']);
		$tijin_usaha_jasa_kontruksi			= mysqli_real_escape_string($conn, $_POST['tijin_usaha_jasa_kontruksi']);
		$tijin_usaha_perdagangan			= mysqli_real_escape_string($conn, $_POST['tijin_usaha_perdagangan']);
		$ttanda_daftar			= mysqli_real_escape_string($conn, $_POST['ttanda_daftar']);
		$tbank			= mysqli_real_escape_string($conn, $_POST['tbank']);

		$profil = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM profil_perusahaan WHERE id_profil='$_POST[id]'"));

        if($_GET['hal'] == "edit")
        {
            $edit = mysqli_query($conn, "UPDATE profil_perusahaan set
            nama 	= '$tnama',
			      alamat	= '$talamat',
			      telepon = '$ttelepon',
            gambar 	= '$nama_baru',
            akte_pendirian 	= '$takte_pendirian',
            badan_usaha 	= '$tbadan_usaha',
            surat_keterangan 	= '$tsurat_keterangan',
            nomor_induk 	= '$tnomor_induk',
            ijin_usaha_jasa_kontruksi 	= '$tijin_usaha_jasa_kontruksi',
            ijin_usaha_perdagangan 	= '$tijin_usaha_perdagangan',
            tanda_daftar 	= '$ttanda_daftar',
            bank 	= '$tbank',
            web 	= '$tweb',
			      email 	= '$temail'
            WHERE id_profil = '$_POST[id]'
            ");
            if($edit)
            {
                echo "<script>
                alert('Edit data sukses!');
                document.location='profil_perusahaan.php';
                </script>";
            }
            else
            {
                echo "<script>
                alert('Edit data gagal!');
                document.location='edit_profil.php';
                </script>";
            }
        } 
    }  
    


    $tampil = mysqli_query($conn, "SELECT * FROM profil_perusahaan ");
    $data = mysqli_fetch_array($tampil);
    if($data)
    {
    
      
      $vnama 		= $data['nama'];
      $valamat 	= $data['alamat'];
      $vtelepon 	= $data['telepon'];
      $vgambar	= $data['gambar'];
      $vweb	= $data['web'];
      $vemail 	= $data['email'];
      $vakte_pendirian 	= $data['akte_pendirian'];
      $vbadan_usaha 	= $data['badan_usaha'];
      $vsurat_keterangan 	= $data['surat_keterangan'];
      $vnomor_induk 	= $data['nomor_induk'];
      $vijin_usaha_jasa_kontruksi 	= $data['ijin_usaha_jasa_kontruksi'];
      $vijin_usaha_perdagangan 	= $data['ijin_usaha_perdagangan'];
      $vtanda_daftar 	= $data['tanda_daftar'];
      $vbank 	= $data['bank'];

    }
 ?>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="" align="center">DATA PERUSAHAAN</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
			       <form method="post" action="?hal=edit" enctype="multipart/form-data">
                <input type="hidden" name="id" id="id" value="<?= $data['id_profil']; ?>">
                <div class="card-body">
                  <div class="form-group">
                    <label for="">Nama Perusahaan</label>
                    <input type="text" name="tnama" value="<?=@$vnama?>"class="form-control" id="" required>
                  </div>    	
                  <div class="form-group">
                    <label for="">Alamat Perusahaan</label>
                    <input type="text" name="talamat"value="<?=@$valamat?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Nomor Teleon Perusahaan</label>
                    <input type="text" name="ttelepon"value="<?=@$vtelepon?>"class="form-control" id=""  required>
                  </div>
                    <div class="form-group">
                    <label for="">Nama Web Perusahaan</label>
                    <input type="text" name="tweb"value="<?=@$vweb?>"class="form-control" id="" required>
                  </div>
                  <div class="form-group">
                    <label for="">E-mail Perusahaan</label>
                    <input type="text" name="temail"value="<?=@$vemail?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Akte Pendirian</label>
                    <input type="text" name="takte_pendirian"value="<?=@$vakte_pendirian?>"class="form-control" id="" required>
                  </div>
                  <div class="form-group">
                    <label for="">NPWP Badan Usaha</label>
                    <input type="text" name="tbadan_usaha"value="<?=@$vbadan_usaha?>"class="form-control" id="" required>
                  </div>
                  <div class="form-group">
                    <label for="">Surat Keterangan terdaftar</label>
                    <input type="text" name="tsurat_keterangan"value="<?=@$vsurat_keterangan?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Nomor Induk Berusaha</label>
                    <input type="text" name="tnomor_induk"value="<?=@$vnomor_induk?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Ijin Usaha Jasa kontruksi</label>
                    <input type="text" name="tijin_usaha_jasa_kontruksi"value="<?=@$vijin_usaha_jasa_kontruksi?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Ijin Usaha Perdagangan</label>
                    <input type="text" name="tijin_usaha_perdagangan"value="<?=@$vijin_usaha_perdagangan?>"class="form-control" id=""  required>
                  </div>
                  <div class="form-group">
                    <label for="">Tanda Daftar Perusahaan</label>
                    <input type="text" name="ttanda_daftar"value="<?=@$vtanda_daftar?>"class="form-control" id="" required>
                  </div>
                  <div class="form-group">
                    <label for="">Bank</label>
                    <input type="text" name="tbank"value="<?=@$vbank?>"class="form-control" id="" required>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit"  class="btn btn-success" name="bsimpan">Update Profile</button>
                </div>
              </form>
            </div>
            <!-- /.card --> 
            <!-- /.card -->

          </div>
          <!--/.col (left) -->
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include"footer.php"?>


  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- bs-custom-file-input -->
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
</body>
</html>
