
<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $product_query = mysqli_query($conn, "SELECT * FROM produk");
    $tampil_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='1' ");
    $Pelaksanaan_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='2' ");



    $data = mysqli_fetch_array($tampil);
?>
<body class="sub_page">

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
              <h2>
                About Us
              </h2>
            </div>
             <p style="text-align:justify;">
            MELTECH SOLUSINDO merupakan perusahaan jasa yang memberikan
            pelayanan terintegrasi dalam bidang Mekanikal Elektrikal, Mulai dari
            disain/perancangan, pelaksanaan/instalasi, pemeliharaan dan perawatan.
            Meltech Solusindo mulai dirintis pada tahun 2002. Meltech Solusindo
            mempunyai tenaga ahli dan staf yang berpengalaman dan berkualitas
            dalam bidang mekanikal elektrikal untuk berbagai macam gedung
            perkantoran, perguruan tinggi, rumah sakit, hotel, Laboratorium, Pusat
            perbelanjaan dan lain lain. Perusahaan kami juga melakukan kerjasama
            dengan beberapa Konsultan dalam rangka menyempurnakan dan
            mengembangkan kemampuan, keahlian dan alih teknologi
            </p>
            <a href="legalitas.php">
              Legalitas
            </a>
          </div>
        </div>
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="images/about-img.jpg" alt="">
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- end about section -->