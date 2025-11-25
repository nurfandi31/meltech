<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $more = $_GET['id_produk']??'id_produk';
    $product_query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk=$more");
  
    $produk = mysqli_fetch_array($product_query);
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
              <h2>• <?=$produk['judul']?></h2>
                </div>
                  <p><?=$produk['deskripsi']?></p>
                    <a href="index.php#produk">
                     Kembali
                    </a>
                    </div>
                  </div>
                <div class="col-md-6 col-lg-3">
              <div class="box ">
            <img src="./admin/img/<?php echo $produk['gambar'];?>" style="width:345px">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end about section -->
  <?php include "footer.php"?>