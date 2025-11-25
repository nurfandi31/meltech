<?php 
include'header.php';
include'sidebar.php';
include'../config/koneksi.php';
    if(isset($_POST['bsimpan']))
    {
		$tjudul		= mysqli_real_escape_string($conn, $_POST['tjudul']); 
		$tdeskripsi		= mysqli_real_escape_string($conn, $_POST['tdeskripsi']);

		$produk = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$_GET[id]'"));

		if ($_FILES['tgambar']["name"] != '') {
			$file = $_FILES['tgambar'];
		
			$nama = $file['name'];
			$size = $file['size'];
			$tmp = $file['tmp_name'];

			$nama_gambar = explode('.', $nama);
			$ekstensi_gambar = strtolower(end($nama_gambar)); 

			$max_size = (1024 * 2) * 1000; // 2mb
			$filter_gambar =  ['png','jpg','jpeg'];

			if (in_array($ekstensi_gambar, $filter_gambar)) {
				if ($size <= $max_size) {
					$nama_baru = time() . '-' . $nama;

					unlink('./img/' . $produk['gambar']);
					move_uploaded_file($tmp, './img/' . $nama_baru);

				} else {
					// error
					die;
				}
			} else {
				// error
				echo 'file bukan gambar';
				die;
			}
		} else {
			$nama_baru = $produk['gambar'];
		}

        if($_GET['hal'] == "edit")
        {
            $edit = mysqli_query($conn, "UPDATE produk set
            judul = '$tjudul',
            gambar= '$nama_baru',
            deskripsi = '$tdeskripsi'
            WHERE id_produk = '$_GET[id]'
            ");
            if($edit)
            {
                echo "<script>
                alert('Edit data sukses!');
                document.location='produk.php';
                </script>";
            }
            else
            {
                echo "<script>
                alert('Edit data gagal!');
                document.location='edit_produk.php';
                </script>";
            }
        } 
    }  
    


        if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "edit")
		{
			$tampil = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$_GET[id]' ");
			$data = mysqli_fetch_array($tampil);
			if($data)
			{
			
				
				$vjudul = $data['judul'];
				$vgambar= $data['gambar'];
				$vdeskripsi = $data['deskripsi'];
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
                    <label for="">Judul</label>
                    <input type="text" name="tjudul" value="<?=@$vjudul?>"class="form-control" id="" placeholder="Input judul Anda Disini" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">Pilih Gambar</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" name="tgambar" value="<?=@$vgambar?>"class="custom-file-input" id="exampleInputFile">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                  </div>	    	
                  <div class="form-group">
                    <label for="">Deskripsi</label>
                    <input type="text" name="tdeskripsi"value="<?=@$vdeskripsi?>"class="form-control" id="" placeholder="Input judul Anda Disini" required>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <a href="produk.php" class="btn btn-warning" >Cancel</a>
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
