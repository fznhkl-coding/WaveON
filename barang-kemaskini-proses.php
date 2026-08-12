<?php
# Memulakan fungsi SESSION
session_start();

# Memanggil fail guard-staff
include('guard-staff.php');

# Menyemak kewujudan data POST
if(!empty($_POST))
{
	# Memanggil fail connection
	include('connection.php');
	
	# Pengesahan data (validation)
	if($_POST['harga'] <= 0)
	{
		die("<script>alert('Ralat pada maklumat');
		window.history.back();</script>");
	}
	
	# Arahan SQL (query) untuk kemaskini maklumat barang
	$arahan		=	"update barang set
	harga			=	'".$_POST['harga']."',
	nokp_staff		=	'".$_SESSION['nokp']."'
	where
	kod_barang		=	'".$_GET['kod_barang_lama']."' ";
	
	# melaksana dan menyemak proses kemaskini
	if(mysqli_query($condb,$arahan))
	{
		# Kemaskini berjaya
		echo "<script>alert('Kemaskini Berjaya!');
		window.location.href='senarai-barang.php';</script>";
	}
	else
	{
		# Kemaskini gagal
		echo "<script>alert('Kemaskini Gagal');
		window.history.back();</script>";
	}
}
else
{
	# Data POST empty
	die("<script>alert('Sila lengkapkan data');
	window.location.href='senarai-barang.php';</script>");
}
?>
