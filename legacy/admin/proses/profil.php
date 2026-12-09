<?php 
include'../../config/koneksi.php';
    if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "hapus")
		{
			$profil = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM profil_perusahaan WHERE id_profil='$_GET[id]'"));

			$hapus = mysqli_query($conn, "DELETE FROM profil_perusahaan WHERE id_profil = '$_GET[id]' ");
			if($hapus){
				unlink('../img/' . $profil['gambar']);

				echo "<script>
	  					alert('Hapus data sukses!');
	  					document.location='../profil_perusahaan.php';
					  </script>";
			}
		}
	}
 ?>


<?php 
include'../koneksi.php';
    if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "hapus")
		{
			$konten = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM konten WHERE id_konten='$_GET[id]'"));
			$hapus = mysqli_query($conn, "DELETE FROM konten WHERE id_konten = '$_GET[id]' ");
			if($hapus){
				unlink('../img/' . $konten['gambar']);
				echo "<script>
	  					alert('Hapus data sukses!');
	  					document.location='../konten.php';
					  </script>";
			}
		}
	}
 ?>

