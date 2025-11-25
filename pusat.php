<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $product_query = mysqli_query($conn, "SELECT * FROM produk");
    $tampil_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='1' ");
    $Pelaksanaan_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='2' ");

    $data = mysqli_fetch_array($tampil);
?>
<body>
  <div class="hero_area">
  <!-- slider section -->
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="detail-box">
                    <h1>
                      DESAIN <br>
                      MAINTENANCE & REPAIR <br>
                      INSTALLATION
                     </h1>
                      <div class="btn-box">
                         <a href="contact.php" class="btn1">
                         Contact Us
                         </a>
                         <a href="about.php" class="btn2">
                          About Us
                       </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="detail-box">
                    <h1>
                      DESAIN <br>
                      MAINTENANCE & REPAIR <br>
                      INSTALLATION
                    </h1>
                   <div class="btn-box">
                      <a href="contact.php" class="btn1">
                        Contact Us
                      </a>
                      <a href="about.php" class="btn2">
                        About Us
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="detail-box">
                    <h1>
                      DESAIN <br>
                      MAINTENANCE & REPAIR <br>
                      INSTALLATION
                    </h1>
                    <div class="btn-box">
                      <a href="contact.php" class="btn1">
                        Contact Us
                      </a>
                      <a href="about.php" class="btn2">
                        About Us
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="detail-box">
                    <h1>
                      DESAIN <br>
                      MAINTENANCE & REPAIR <br>
                      INSTALLATION
                    </h1>
                   <div class="btn-box">
                      <a href="contact.php" class="btn1">
                        Contact Us
                      </a>
                      <a href="about.php" class="btn2">
                        About Us
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="detail-box">
                    <h1>
                      DESAIN <br>
                      MAINTENANCE & REPAIR <br>
                      INSTALLATION
                    </h1>
                    <div class="btn-box">
                      <a href="contact.php" class="btn1">
                        Contact Us
                      </a>
                      <a href="about.php" class="btn2">
                        About Us
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
          <li data-target="#customCarousel1" data-slide-to="1"></li>
          <li data-target="#customCarousel1" data-slide-to="2"></li>
          <li data-target="#customCarousel1" data-slide-to="3"></li>
          <li data-target="#customCarousel1" data-slide-to="4"></li>
        </ol>
      </div>
    </section>
<!-- end slider section -->
  </div>
<!-- service section -->
 <section class="service_section layout_padding">
  <div class="service_container">
    <div class="container" align="center">
         <p style="text-align:justify color: black;">
        <?=$data['alamat']?><br>
        Tlp. <?=$data['telepon']?> &nbsp;<br>
        E-mail. <?=$data['email']?><br>
        Website. <?=$data['web']?>
        </p>
    </div>
  </div>
</section>
 <!-- end service section -->
 <!-- about section -->
  <section class="about_section">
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
  </section><br>
  <!-- end about section -->
   <div class="col-md-12 d-flex align-items-center justify-content-center text-center">
    <div>
        <h1 class="display-4">Struktur Organisasi</h1>
        <img src="images/struktur1.png" alt="" class="img-fluid">
    </div>
</div>
  <section class="about_section">
    <div class="container  ">
      <div class="row">

 <style>
        table {
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 0px solid #ccc;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        /* Responsive styles for smaller screens (e.g., mobile devices) */
        @media (max-width: 768px) {
            th, td {
                padding: 5px;
                display: block;
            }

            th {
                font-weight: bold;
            }

            tr {
                border-bottom: 1px solid #ccc;
                margin-bottom: 10px;
            }
        }
    </style>
    
    <div class="col-md-12" align="center">
        <div class="detail-box">
            <br>
            <h2>Data Perusahaan</h2><br>
            <table >
              <tr>
                    <th>- Nama Perusahaan &nbsp; </th>
                    <td>: <?=$data['nama']?></td>
                </tr>
                <tr>
                    <th>- Alamat Perusahaan</th>
                    <td>: <?=$data['alamat']?></td>
                </tr>
            <tr>
                <th>- Nomor Telepon Perusahaan&nbsp;</th>
                <td>:  <?=$data['telepon']?></td>
            </tr>
            <tr>
                <th>- E-mail Perusahaan&nbsp;</th>
                <td>:  <?=$data['email']?></td>
            </tr>
            <tr>
                <th>- Website Perusahaan&nbsp;</th>
                <td>:  <?=$data['web']?></td>
            </tr>
            <tr>
                <th>- Akte Pendirian&nbsp;</th>
                <td>: <?=$data['akte_pendirian']?></td>
            </tr>
            <tr>
                <th>- NPWP badan Usaha&nbsp;</th>
                <td>: <?=$data['badan_usaha']?></td>
            </tr>
            <tr>
                <th>- Surat Keterangan terdaftar&nbsp;</th>
                <td>: <?=$data['surat_keterangan']?></td>
            </tr>
            <tr>
                <th>- Nomor Induk Berusaha&nbsp;</th>
                <td>:  <?=$data['nomor_induk']?></td>
            </tr>
            <tr>
                <th>- Ijin Usaha Jasa Kontruksi&nbsp;</th>
                <td>: <?=$data['ijin_usaha_jasa_kontruksi']?></td>
            </tr>
            <tr>
                <th>- Ijin Usaha Perdagangan &nbsp;</th>
                <td>: <?=$data['ijin_usaha_perdagangan']?></td>
            </tr>
            <tr>
                <th>- Tanda Daftar Perusahaan &nbsp;</th>
                <td>:<?=$data['tanda_daftar']?></td>
            </tr>
            <tr>
                <th>- Bank Perusahaan &nbsp; </th>
                <td>:<?=$data['bank']?></td>
            </tr>
                <!-- Add more table rows as needed -->
            </table>
          </div>
        </div>
        </div>
      </div>
    </div>
  <br>
  <!-- client section -->
  <section class="client_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          VISI & MISI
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
                          Our Vision
                        </h5>
                      </div>
                      <i class="fa fa-quote-left" aria-hidden="true"></i>
                    </div>
                    <p>
                        Menjadi perusahaan yang tangguh dan unggul yang memberikan
                        pelayanan teritegrasi dalam bidang mekanikal elektrikal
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
                          Our Mision
                        </h5>
                      </div>
                      <i class="fa fa-quote-left" aria-hidden="true"></i>
                    </div>
                    <p>
                      Memberikan pelayanan terintegrasi dalam bidang mekanikal
                      elektrikal mulai dari disain, instalasi, perawatan dan perbaikan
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
      </ol>
    </div>
  </section><br>
  <!-- end client section -->
  <section class="service_section layout_padding">
    <div class="service_container">
      <div class="container " id='produk'>
        <div class="heading_container">
          <h2>
            PRODUCT DIELER
          </h2>
          <p>
            CV. Meltech Solusindo bekerjasama dengan beberapa
            produsen/pabrikan dan telah ditunjuk sebagai authorized
            dealer antara lain:
          </p>
        </div>
        
        <div class="row">
          <?php  foreach ($product_query as $produk) :  ?>

          <div class="col-md-6 col-lg-3">
            <div class="box ">
              <img src="./admin/img/<?php echo $produk['gambar'];?>" style="width:200px">
         
              <div class="detail-box">
                <h5><?=$produk['judul']?></h5>
                <a href="readmorehome.php?id_produk=<?php echo $produk['id_produk']; ?>">
                  Read More
                </a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div><br>
    <div class="service_container">
      <div class="container ">
        <div class="heading_container">
          <h2>
            Portofolio
          </h2>
          <p width="50"><b>DESAIN ME</b>:</p>
        </div>
        <?php foreach($tampil_query as $p1):?>
        <div class="row">
          <div class="col-md-24 col-lg-12">
          <table>
            <tr>
                <td><h6>• <?=$p1['deskripsi']?></h6></td>
            </tr>
            <?php endforeach; ?>
        </table>
          </div>
        </div>
      </div>
    </div><br>
    <div class="service_container">
      <div class="container ">
        <div class="heading_container">
          <h2>
            Portofolio
          </h2>
          <p><b>PELAKSANAAN ME:</b></p>
        </div>
        <div class="row">
        <?php foreach($Pelaksanaan_query as $p2):?>
          <div class="col-md-24 col-lg-12">
          <table>
          <tr>
                <td><h6>• <?=$p2['deskripsi']?></h6></td>
            </tr>
            <?php endforeach; ?>

        </table>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end service section -->
   <!-- contact section -->
  <section class="contact_section layout_padding-bottom">
    <div class="container-fluid">
      <div class="col-lg-4 col-md-5 offset-md-1">
        <div class="heading_container">
          <h2>
            Contact Us
          </h2>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-5 offset-md-1">
          <div class="form_container">
            <form action="">
              <div>
                <input type="text" placeholder="Your Name" />
              </div>
              <div>
                <input type="text" placeholder="Phone Number" />
              </div>
              <div>
                <input type="email" placeholder="Email" />
              </div>
              <div>
                <input type="text" class="message-box" placeholder="Message" />
              </div>
              <div class="btn_box">
                <button>
                  SEND
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-lg-7 col-md-6 px-0">
          <div class="map_container">
            <div class="map">
              <div id="googleMap"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end contact section -->