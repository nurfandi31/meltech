
<?php include'header.php'?>
<?php include'sidebar.php'?>

<?php
include'../config/koneksi.php';

if(isset($_POST['bsimpan']))
    {
        {
            $simpan = mysqli_query($conn, "INSERT INTO user (nama, username, password)
            VALUES ('$_POST[tnama]',
                    '$_POST[tusername]',
                    '$_POST[tpassword]') ");
            if($simpan) 
            {
                echo "<script>
                        alert('Simpan data sukses!');
                        document.location='user.php';
                    </script>";
            }
            else
            {
                echo "<script>
                        alert('Simpan data gagal!!');
                        document.location='tambah_user.php';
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
	    		<label>Nama</label>
	    		<input type="text" name="tnama" value="<?=@$vnama?>" class="form-control" placeholder="Input Nama Anda Disini" required>
                </div>
                <div class="form-group">
                    <label>username</label>
                    <input type="text" name="tusername" value="<?=@$vusername?>" class="form-control" placeholder="Input username Anda Disini" required>
                </div>
                <div class="form-group">
                    <label>password</label>
                    <input type="text" name="tpassword" value="<?=@$vpassword?>" class="form-control" placeholder="Input Nama password Disini" required>
                </div>
                    </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <a href="user.php" class="btn btn-warning" >Cancel</a>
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
