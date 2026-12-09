
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>MELTECH SOLUSINDO</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  
  	<link rel="shortcut icon" href="images/tumb.png" type="image/x-icon">
  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>
<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $product_query = mysqli_query($conn, "SELECT * FROM produk");
    $tampil_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='1' ");
    $Pelaksanaan_query = mysqli_query($conn, "SELECT * from portofolio JOIN kategori ON portofolio.id_kat=kategori.id_kat  WHERE kategori.id_kat='2' ");
    $data = mysqli_fetch_array($tampil);
?>
 <header class="header_section">
      <div class="header_top">
        <div class="container-fluid header_top_container">
          <div class="lang_box dropdown">
            <span>
              MELTECH SOLUSINDO
            </span>
          </div>
          <div class="contact_nav">
            <a href="">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>
                Call :<?=$data['telepon']?>
              </span>
            </a>
            <a href="">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>
                Email :<?=$data['email']?>
              </span>
            </a>
            <a href="">
              <i class="fa fa-map-marker" aria-hidden="true"></i>
              <span>
                Location
              </span>
            </a>
          </div>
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
      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container ">
            <a class="navbar-brand" href="index.html">
              <img src="./images/logo.png" alt="">
            </a>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
            </button>
            <?php
            $aktif=$_GET['p']??'p1';
            if($aktif=='p1'){
                $index="active";
                
            }elseif($aktif=='p2'){
                $project="active";
                
            }elseif($aktif=='p3'){
                $testimonial="active";
                
            }elseif($aktif=='p7'){
                $about="active";
                
            }elseif($aktif=='p4'){
                $service="active";
                
            }elseif($aktif=='p6'){
               $contact="active";
               
            }
            ?> 
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav  ">
                <li class="nav-item <?php echo $index; ?>">
                  <a class="nav-link" href="?p=p1">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item <?php echo $project; ?>">
                  <a class="nav-link" href="?p=p2">Project</a>
                </li>
                <li class="nav-item"<?php echo $testimonial; ?>>
                  <a class="nav-link" href="?p=p3">Testimonial</a>
                </li>
                <li class="nav-item"<?php echo $about; ?>>
                  <a class="nav-link" href="?p=p7"> About</a>
                </li>
                <li class="nav-item"<?php echo $service; ?>>
                  <a class="nav-link" href="?p=p4">Services</a>
                </li>
                <li class="nav-item"<?php echo $contact; ?>>
                  <a class="nav-link" href="?p=p6">Contact Us</a>
                </li>
              </ul>
              <div class="quote_btn-container">
                <a href="login/index.php" class="quote_btn">
                  Log in
                </a>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </header>