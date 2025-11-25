<?php 
include'../../config/koneksi.php';
    if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "hapus")
		{
			
			$hapus = mysqli_query($conn, "DELETE FROM user WHERE id = '$_GET[id]' ");
			if($hapus){
				echo "<script>
	  					alert('Hapus data sukses!');
	  					document.location='../user.php';
					  </script>";
			}
		}
	}
 ?>

