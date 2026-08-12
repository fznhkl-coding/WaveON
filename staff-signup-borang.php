<?php
# memulakan fungsi SESION
session_start();

#Memanggil fail header.php dan guard-staff.php
include('header.php');
include('guard-staff.php');
?>

<!-- Tajuk antaramuka-->
<h2> Daftar Masuk Staff Baru</h2>

<!-- Borang pendaftaran staff baru-->
<form action = 'staff-signup-proses.php' method= 'POST'>

	Nama staff	   <input type ='text'		name='nama'		required> <br>
	NoKP staff	   <input type ='text'		name='nokp'		required> <br>
	Katalaluan	   <input type ='password'	name='katalaluan'	required> <br>
				   <input type ='submit'	value='Daftar Masuk'>
</form>
<?php include ('footer.php'); ?>
