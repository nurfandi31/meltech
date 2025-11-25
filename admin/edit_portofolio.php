<?php include'header.php'?>
<?php include'sidebar.php'?>
<?php 
include'../config/koneksi.php';
    if(isset($_POST['bsimpan']))
    {
        if($_GET['hal'] == "edit")
        {
            $edit = mysqli_query($conn, "UPDATE portofolio set
            deskripsi = '$_POST[tdeskripsi]',
            id_kat = '$_POST[tid_kat]'
            WHERE id_portofolio = '$_GET[id]'
            ");
            if($edit)
            {
                echo "<script>
                alert('Edit data sukses!');
                document.location='desain.php';
                </script>";
            }
            else
            {
                echo "<script>
                alert('Edit data gagal!');
                document.location='edit_portofolio.php';
                </script>";
            }
        } 
    }  
    
 

        if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "edit")
		{
			
			$tampil = mysqli_query($conn, "SELECT * FROM portofolio WHERE id_portofolio = '$_GET[id]' ");
			$data = mysqli_fetch_array($tampil);
			if($data)
			{
			
        $vdeskripsi = $data['deskripsi'];
        $vid_kat = $data['id_kat'];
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
                          <select type="text" class="form-control" name="tid_kat" value="<?=@$vid_kat?>" placeholder="Input kategori Anda Disini" required>
                          <?php
                              $kategori = mysqli_query($conn,"SELECT * FROM kategori");
                              foreach ($kategori as $kat) {
                                if($kat['id_kat'] == $por['id_kat']) $select = "selected";
                            echo " <option value='$kat[id_kat]' $select>$kat[nama]</option>"; } ?>
                      </select>
                      </div>
                    </div>
                      <!-- /.card-body -->
                      <div class="card-footer">
                        <a href="desain.php" class="btn btn-warning" >Cancel</a>
                        <button type="submit"  class="btn btn-success" name="bsimpan">Save & Submit</button>
                      </div>
                    </form>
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
