<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $more = $_GET['id_konten']??'id_konten';
    $konten_query = mysqli_query($conn, "SELECT * FROM konten WHERE id_konten=$more");
    $konten = mysqli_fetch_array($konten_query);
    $data = mysqli_fetch_array($tampil);
?>
<body class="sub_page">
<?php include"header.php"?>
  <div class="hero_area">
    <!-- header section strats -->
    <!-- end header section -->
  </div>
  <!-- about section -->
  <section class="about_section layout_padding">
    <div class="container  ">
      <div class="row">
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>• <?=$konten['judul']?></h2>
                  </div>
                    <p><?=$konten['deskripsi']?></p>
                      <a href="https://www.meltechsolusindo.com/meltech/index.php?p=p2#project">
                       Kembali
                      </a>
                    </div>
                  </div>
                <div class="col-md-6 col-lg-3">
              <div class="box ">
            <img src="./admin/img/<?php echo $konten['gambar'];?>" style="width:345px">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end about section -->
  <?php include "footer.php"?>