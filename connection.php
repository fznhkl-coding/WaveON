<?php
# nama ost. localhost merupakan default
$nama_host = "localhost";

# username bagi SQL. root merupakan default
$nama_sql = "root";

# password bagi SQL. masukkan password anda.
$pass_sql = "";

# nama pangkalan data yang anda telah bangunkan sebelum ini.
$nama_db = "waveon";

# membuka hubungan antara pangkalan data dan sistem
$condb = mysqli_connect($nama_host, $nama_sql, $pass_sql, $nama_db);

# menguji adakah hubungan berjaya dibuka
if (!$condb)
{
	die("sambungan ke pangkalan data gagal");
}
else
{
	#echo "Sambungan ke pangkalan data berjaya";
}
?>
