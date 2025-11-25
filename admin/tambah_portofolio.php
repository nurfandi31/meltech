
<?php include'header.php'?>
<?php include'sidebar.php'?>

<?php
include'../config/koneksi.php';
if(isset($_POST['bsimpan']))
    {
        {
            $simpan = mysqli_query($conn, "INSERT INTO portofolio (deskripsi, id_kat)
            VALUES ('$_POST[tdeskripsi]',
                    '$_POST[id_kat]') ");
            if($simpan) 
            {
                echo "<script>
                        alert('Simpan data sukses!');
                        document.location='desain.php';
                    </script>";
            }
            else
            { 
                echo "<script>
                        alert('Simpan data gagal!!');
                        document.location='tambah_desain.php';
                    </script>";
            }
        }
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
                <h3 class="card-title">Input Data</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post" action="" enctype="multipart/form-data">

                <div class="card-body">
                  <div class="form-group">
	    		        <label>deskripsi</label>
	    		        <input type="text" name="tdeskripsi" value="<?=@$vdeskripsi?>" class="form-control" placeholder="Input deskripsi Anda Disini" required>
                </div>
                <div class="form-group">
                    <label>kategori</label>
                      <select class="form-control" name="id_kat" placeholder="Input deskripsi Anda Disini" required>
                      <?php
                      $kategori = mysqli_query($conn,"SELECT * FROM kategori");
                      foreach ($kategori as $kat) {
                    echo " <option value='$kat[id_kat]'>$kat[nama]</option>"; } ?>
                  </select>
                   </div>
                    </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <a href="desain.php" class="btn btn-warning" >Cancel</a>
                  <button type="submit"  class="btn btn-success" name="bsimpan">Save & Submit</button>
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
