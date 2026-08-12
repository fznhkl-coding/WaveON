<?php
# Memulakan fungsi SESSION
session_start();

# Memanggil fsil header
include('header.php');
?>

<!-- Tajuk antaramuka -->
<h2>Login Pembeli</h2>

<!-- Borang daftar masuk (log in/sign in) pembeli -->
<form action='pembeli-login-proses.php' method='POST'>

	NoKP Pembeli	<input type='text' name='nokp' required><br>
	Katalaluan		<input type='password' name='katalaluan' required><br>
					<input type='submit' value='Login'>
</form>

<?php include ('footer.php'); ?>
