<?php
# memulakan fungsi SESSION
session_start();

# memanggil fail guard-staff
include('guard-staff.php');

# Menyemak kewujudan data GET kod barang
if(!empty($_GET))
{
	# Memanggil fail connection
	include('connection.php');
	
	# Arahan untuk memadam data barang berdasarkan kod yang dihantar
	$arahan		=	"delete from barang where kod_barang='".$_GET['kod']."'";
	
	# Melaksanakan arahan dan menguji proses padam rekod
	if(mysqli_query($condb,$arahan))
	{
		# Jika data berjaya dipadam
		echo "<script>alert('Data berjaya dipadam!');
		window.location.href='senarai-barang.php';</script>";
	}
	else
	{
		# Jika data gagal dipadam
		echo "<script>alert('Data gagal dipadam');
		window.location.href='senarai-barang.php';</script>";
	}
}
else
{
	# Jika data GET tidak wujud (empty)
	die("<script>alert('Ralat! Akses secara terus');
	window.location.href='senarai-barang.php';</script>");
}
?>
