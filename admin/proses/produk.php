<?php 
include'../../config/koneksi.php';
    if(isset($_GET['hal']))
	{
		
		if($_GET['hal'] == "hapus")
		{
			$produk = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$_GET[id]'"));
			$hapus = mysqli_query($conn, "DELETE FROM produk WHERE id_produk = '$_GET[id]' ");
			if($hapus){
				unlink('../img/' . $produk['gambar']);
				echo "<script>
	  					alert('Hapus data sukses!');
	  					document.location='../produk.php';
					  </script>";
			}
		}
	}
 ?>

