
<?php
    include'config/koneksi.php';
    $tampil = mysqli_query($conn, "SELECT * from profil_perusahaan "); 
    $konten_query = mysqli_query($conn, "SELECT * FROM konten");
    $data = mysqli_fetch_array($tampil);
    ?>
<body class="sub_page">

  <div class="hero_area">
    <!-- header section strats -->

    <!-- end header section -->
  </div>

  
  <!-- service section -->

  <section class="service_section layout_padding">
    <div class="service_container">
      <div class="container ">
        <div class="heading_container" id='project'>
          <h2>
          Projects
          </h2>
          <p>
          CV. Meltech Solusindo bekerjasama dengan beberapa
          produsen/pabrikan dan telah ditunjuk sebagai authorized
          dealer antara lain:

          </p>
        </div>
        
        <div class="row">
          <?php  foreach ($konten_query as $konten) :  ?>

          <div class="col-md-6 col-lg-3">
            <div class="box ">
            <img src="./admin/img/<?php echo $konten['gambar'];?>" style="max-width: 250px; height: 300px; width: 100%; object-fit: contain; background-color: #ccc;">

         
              <div class="detail-box">
                <h5><?=$konten['judul']?></h5>
                    <a href="readmoreproject.php?id_konten=<?php echo $konten['id_konten']; ?>">
                  Read More
                </a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- end service section -->
