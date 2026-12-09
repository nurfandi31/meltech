<?php 
include'../../config/koneksi.php';
    if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "hapus")
		{
			
			$hapus = mysqli_query($conn, "DELETE FROM portofolio WHERE id_portofolio = '$_GET[id]' ");
			if($hapus){
				echo "<script>
	  					alert('Hapus data sukses!');
	  					document.location='../desain.php';
					  </script>";
			}
		}
	}
 ?>

