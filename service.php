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
  <!-- service section -->
  <section class="service_section layout_padding">
    <div class="service_container">
      <div class="container ">
        <div class="heading_container">
          <h2>
            Our Services
          </h2>
          <p> CV. Meltech Solusindo memberikan layanan terintergrasi dalam hal
            disain, pelaksanaan, perawatan dan perbaikan Mekanikal elektrikal
            yang meliputi:</p>
        </div>
        <div class="row">
          <div class="col-md-24 col-lg-12">
          <table border="0" width="100%" cellspacing="0" cellpadding="0" style="font-size: 10px;">
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>1.</h6></td>
                <td width="400"><h6>Ventilation & Air Conditioning (HVAC/Tata Udara)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>2.</h6></td>
                <td width="400"><h6> Plumbing</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sistem air bersih dingin</h6></td>
            </tr> 
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sistem air bersih panas</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sistem air kotor, Air bekas & Instalasi Pengolah Limbah (IPAL)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>3.</h6></td>
                <td width="400"><h6>Fire Fighting (Pemadam Kebakaran)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Pompa kebakaran dan pemipaannya</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Hydrant dan Sprinkle</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Pemadam api ringan/APAR (Fire Extinguisher)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>4.</h6></td>
                <td width="400"><h6>Vertical Transportation (Transportasi Dalam Gedung)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Pasanger Lift (lift Penumpang)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Bed Elevator</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Escalator (tangga berjalan)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>5.</h6></td>
                <td width="400"><h6>Electrical, meliputi</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sumber daya listrik PLN tegangan Menengah (15KV), Kubikal, Trafo.</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sumber daya listrik PLN tegangan rendah 400/230 V</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Sumber daya listrik cadangan diesel generating set  400/230 V/UPS System</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Panel utama tegangan rendah, LVMDP</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Distribusi daya ke beban listrik</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Penerangan umum (general lighting) dan penerangan darurat (emergency lighting dan exit light)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Penerangan luar bangunan</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Kotak-Kontak Biasa (KKB) dan power outlet</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Grounding</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Penangkal petir bangunan</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>6.</h6></td>
                <td width="400"><h6>Communication & Control (Electronic), meliputi:</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Deteksi Kebakaran (Fire Detection System)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Tata Suara (Sound System)</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Telepon/PABX</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• MATV</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• CCTV</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Nurse Call</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6>7.</h6></td>
                <td width="400"><h6> Medical Gas</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Central Gas oksigen,Nitrogen,Vacuum,Conpres air</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Pemipaan Central gas</h6></td>
            </tr>
            <tr>
                <td width="15">&nbsp;</td>
                <td width="10" align="center"><h6></h6></td>
                <td width="400"><h6>• Outlet Gas Medis</h6></td>
            </tr>
        </table>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end service section -->