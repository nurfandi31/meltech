
 <?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $product_query = mysqli_query($conn, "SELECT * FROM produk");
    $tampil_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='1' ");
    $Pelaksanaan_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='2' ");
    $data = mysqli_fetch_array($tampil);
?>
  <!-- info section -->
  <section class="info_section ">

    <div class="container">
      <div class="contact_nav">
        <a href="">
          <i class="fa fa-phone" aria-hidden="true"></i>
          <span>
            Call :&nbsp;<?=$data['telepon']?>
          </span>
        </a>
        <a href="">
          <i class="fa fa-envelope" aria-hidden="true"></i>
          <span>
            Email :&nbsp; <?=$data['email'] ?>
          </span>
        </a>
        <a href="">
          <i class="fa fa-map-marker" aria-hidden="true"></i>
          <span>
            Location
          </span>
        </a>
      </div>

      <div class="info_top ">
        <div class="row info_main_row">
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="info_links">
              <h4>
                QUICK LINKS
              </h4>
              <div class="info_links_menu">
                <a class="" href="index.php">Home <span class="sr-only">(current)</span></a>
                <a class="" href="service.php">Services</a>
                <a class="" href="about.php"> About</a>
                <a class="" href="project.php">Project</a>
                <a class="" href="testimonial.php">Testimonial</a>
                <a class="" href="contact.php">Contact Us</a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4 col-lg-3 mx-auto">
            <div class="info_post">
              <h5>
                <?=$data['alamat']?>
              </h5>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info_form">
              <form action="">
                <h5>Silahkan klik tombol berikut untuk melanjutkan ke tampilan login</h5>
                <button>
                  <a href="login/index.php" class="quote_btn">
                  Log in
                </a>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="info_bottom">
        <div class="row">
          <div class="col-md-2">
            <div class="info_logo">
              <a href="">
                <img src="./images/logo2.png" alt="">
              </a>
            </div>
          </div>
          <div class="col-md-4 ml-auto">
            <div class="social_box">
              <a href="">
                <i class="fa fa-facebook" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-twitter" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-linkedin" aria-hidden="true"></i>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- end info_section -->


  <!-- footer section -->
  <footer class="footer_section">
    <div class="container">
      <p>
       Copyright ©2023 © company profil All rights reserved. PT. Asta Brata Teknologi
        <a href="https://html.design/"></a>
      </p>
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!--  OwlCarousel 2 - Filter -->
  <script src="https://huynhhuynh.github.io/owlcarousel2-filter/dist/owlcarousel2-filter.min.js"></script>
  <!-- custom js -->
  <script src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>

</html>