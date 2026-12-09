
<?php
error_reporting(E_ALL);
ini_set('log_errors', 1);
include "config/koneksi.php";

$mod = $_GET['p']??'p1';

if ($mod=='p1'){
include "pusat.php";
}

elseif ($mod=='p2'){
include "project.php";
}

elseif ($mod=='p3'){
include "testimonial.php";
}

elseif ($mod=='p4'){
include "service.php";
}

elseif ($mod=='p5'){
include "legalitas.php";
}


elseif ($mod=='p6'){
include "contact.php";
}


elseif ($mod=='p7'){
include "about.php";
}

else{
echo "<h2>Maaf, halaman belum tersedia!</h2>";
}
?>