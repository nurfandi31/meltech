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
      </div>
 <!-- client section -->
  <section class="client_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Testimonial
        </h2>
      </div>
    </div>
    <div id="customCarousel2" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="container">
            <div class="row">
              <div class="col-md-10 mx-auto">
                <div class="box">
                  <div class="detail-box">
                    <div class="client_info">
                      <div class="client_name">
                        <h5>
                          widodo
                        </h5>
                        <h6>
                          Customer
                        </h6>
                      </div>
                          <i class="fa fa-quote-left" aria-hidden="true"></i>
                    </div>
                    <p>MELTECH SOLUSINDO merupakan perusahaan jasa yang memberikan pelayanan terintegrasi dalam bidang Mekanikal Elektrikal, 
                      Mulai dari disain/perancangan, pelaksanaan/instalasi, pemeliharaan dan perawatan.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="container">
            <div class="row">
              <div class="col-md-10 mx-auto">
                <div class="box">
                  <div class="detail-box">
                    <div class="client_info">
                      <div class="client_name">
                        <h5>
                          widodo
                        </h5>
                        <h6>
                          Customer
                        </h6>
                      </div>
                      <i class="fa fa-quote-left" aria-hidden="true"></i>
                    </div>
                    <p>
                     Meltech Solusindo mulai dirintis pada tahun 2002 yang mempunyai
                     tenaga ahli dan staf yang berpengalaman dan berkualitas dalam bidang mekanikal elektrikal untuk berbagai macam gedung perkantoran,
                     perguruan tinggi, rumah sakit, hotel, Laboraturium, Pusat perbelanjaan dan lain lain
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="container">
            <div class="row">
              <div class="col-md-10 mx-auto">
                <div class="box">
                  <div class="detail-box">
                    <div class="client_info">
                      <div class="client_name">
                        <h5>
                          widodo
                        </h5>
                        <h6>
                          Customer
                        </h6>
                      </div>
                      <i class="fa fa-quote-left" aria-hidden="true"></i>
                    </div>
                    <p>
                       Perusahaan kami juga melakukan kerjasama dengan beberapa Konsultan
                       dalam rangka menyempurnakan dan mengembangkan kemampuan,
                       keahlian dan alih teknologi.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <ol class="carousel-indicators">
        <li data-target="#customCarousel2" data-slide-to="0" class="active"></li>
        <li data-target="#customCarousel2" data-slide-to="1"></li>
        <li data-target="#customCarousel2" data-slide-to="2"></li>
      </ol>
    </div>
  </section>
  <!-- end client section -->