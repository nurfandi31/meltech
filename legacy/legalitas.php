<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $konten_query = mysqli_query($conn, "SELECT * FROM konten");
    $data = mysqli_fetch_array($tampil);
    ?>
<body class="sub_page">

  <div class="hero_area">
    <!-- header section strats -->

   <?php include "header.php"?>
    <!-- end header section -->
  </div>

  
  <!-- service section -->

  <section class="service_section layout_padding">
    <div class="service_container">
      <div class="container ">
        <div class="heading_container">
          <h2>
            LEGALITAS
          </h2>
          <p>MELTECH SOLUSINDO merupakan perusahaan jasa yang memberikan pelayanan terintegrasi dalam bidang Mekanikal Elektrikal, Mulai dari disain/perancangan, pelaksanaan/instalasi, pemeliharaan dan perawatan</p>
        </div>
        <div class="row">
          <div class="col-md-6 col-lg-3">
            <div class="box ">
            <img src="images/s5.png" style="width:200px">
              <div class="detail-box">
                <h5>NIB  </h5>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="box ">
            <img src="images/s2.png" style="width:200px">

              <div class="detail-box">
                <h5>izin usaha</h5>
                <p>( Surat Izin Perdagangan ) </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="box ">
            <img src="images/s3.png" style="width:200px">

              <div class="detail-box">
                <h5>izin usaha </h5>
                <p>( Izin Usaha Kontruksi ) </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="box ">
                 <img src="images/s4.png" style="width:200px">

              <div class="detail-box">
                   <h5>IZIN Lokasi</h5>
              </div>
            </div>
          </div>
           <div class="col-md-6 col-lg-3">
            <div class="box ">
                 <img src="images/s1.png" style="width:200px">

              <div class="detail-box">
                    <p><b>Pencatatan Pendaftaran </b></p>
                   
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="box ">
                 <img src="images/s6.png" style="width:200px">

              <div class="detail-box">
                    <p><b>Pajak </b></p>
                   
              </div>
            </div>
          </div>
            <div class="col-md-8">
            <div class="info_form">
              <form action="">
                <button>
                  <a href="index.php" class="quote_btn">
                  KEMBALI
                </a>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end service section -->
<?php include"footer.php"?>
