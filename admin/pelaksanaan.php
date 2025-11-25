<?php include "header.php"?>
  <?php include 'sidebar.php'?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Portofolio <b>Desain & Pelaksanaan</b></h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                  <a href="tambah_portofolio.php" class="btn btn-primary">Tambah data</a>&nbsp;&nbsp;
                  <a href="desain.php" class="btn btn-outline-secondary">Desain</a>&nbsp;&nbsp;
                  <a href="pelaksanaan.php" class="btn btn-outline-success">Pelaksanaan</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                        <td align="center">No</td>
                        <td align="center">Deskripsi</td>
                        <td align="center">Kategori</td>
                        <td align="center"> Aksi</td>
                    </tr>
                  </thead>
                    
                  <?php
                        include'../config/koneksi.php';
                            $no = 1;
                            $tampil_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='2' ");
                            foreach($tampil_query as $p2) : ?>
                        <tr>
                            <td align="center"><?=$no++;?></td>
                            <td><?=$p2['deskripsi']?></td>
                            <td align="center"><?=$p2['nama']?></td>
                            <td align="center">
                                <a href="edit_portofolio.php?hal=edit&id=<?=$p2['id_portofolio']?>" class="btn btn-warning"> Edit </a>&nbsp;&nbsp;
                                <a href="proses/portofolio.php?hal=hapus&id=<?=$p2['id_portofolio']?>" onclick="return confirm('Apakah yakin ingin menghapus data ini?')" class="btn btn-danger"> Hapus </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </table>
                    <a class="h7"><code><span class="badge badge-secondary">P</span></code>&nbsp;Pelaksanaan ME &nbsp;</a><br>
                    <a class="h7"><code><span class="badge badge-warning">D</span></code>&nbsp;Desain ME &nbsp;</a>

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include 'footer.php'?>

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
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
