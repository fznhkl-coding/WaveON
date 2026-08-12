<?php
# memulakan fungsi SESSION
session_start();

# memanggil fail header dan guard-staff
include('header.php');
include('guard-staff.php');
?>

<!-- Tajuk antaramuka -->
<h2>Pendaftaran Jenama Baru</h2>

<!-- Borang pendaftaran jenama baru -->
<form action = 'barang-jenama-proses.php' method = 'POST'>

	Kod jenama		<input type ='text'	  name ='kod_jenama' required> <br>
	Jenama barang	<input type ='text'   name ='jenama_barang' required> <br>
					<input type ='submit' value='Daftar'>
</form>
<?php include('footer.php');?>
