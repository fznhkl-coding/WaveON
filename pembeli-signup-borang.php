<?php
# Memulakan fungsi SESSION
session_start();

# Memanggil fail header
include('header.php');

?>

<!-- Tajuk antaramuka -->
<h2>Daftar Masuk Pembeli Baru</h2>

<!-- Borang pendaftaran pembeli baru -->
<form action = 'pembeli-signup-proses.php' method = 'POST'>

	Nama pembeli	<input type ='text' name ='nama' required> <br>
	NoKP pembeli	<input type ='text' name ='nokp' required> <br>
	Katalaluan		<input type ='password' name ='katalaluan' required> <br>
					<input type ='submit' value ='Daftar Masuk'>
</form>
<?php include ('footer.php');?>
