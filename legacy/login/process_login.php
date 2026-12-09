<?php
include'../config/koneksi.php';
// Periksa apakah data telah dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username		= mysqli_real_escape_string($conn, $_POST['username']);
    $password		= mysqli_real_escape_string($conn, $_POST['password']); 

    $login_users =mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password' ");
    $ketemu_users	=mysqli_num_rows($login_users);

    if ($ketemu_users > 0){
        session_start();
        $r = mysqli_fetch_array($login_users);

        $_SESSION['nama'] = $r['nama'];
        
        header('location:../admin/index.php?P3G=1');
        die;
    }

    echo "<script>
	    alert('Cek Username dan Passwornya!');
	    location.href = 'index.php';
    </script>";
}
?>