<!DOCTYPE HTML>
<html>
    <head>
        <title>WaveON</title>
        <style>
            *{
                margin:0;
                padding:0;
                font-family:"Arial";
            }

            body{
                background-color : white;
            }
    
            header{
                background-color: white;
                color: black;
                text-align:center;
            }
            
            footer{
                background-color: #5ce1e6;
                color: white;
                #text-align:center;
                font-size:100%;
                padding:30px;
                align-content:flex-end;
            }
 
            article{
                padding:5px;
                #text-align:center;
            }
            
            h2{
                color: black;
            }
            
            table{
                background-color: white;
                text-align: center;
                width: 100%;
                border-collapse:collapse;
                border: 3px solid #5ce1e6;
            }
            
            td{
                padding: 10px;
            }
            
            tr:hover{
                background-color: #5ce1e6;
                color: white;
            }
            
            nav{
                background-color: #5ce1e6;
                padding: 0px;
                font-size:large;
            }
            
            a{
                background-color: #38b6ff;
                color: white;
                padding: 10px;
                text-decoration: none;
                display: inline-block;
                border-radius: 8px;
            }
            
            a:hover{
                background-color: #5ce1e6;
                color: white;
            }
            
            .link{
                background-color: #5ce1e6;
                color: white;
                padding: 10px;
                text-decoration: none;
                display: inline-block;
                border-radius: 8px;
            }

            .link:hover{
                background-color: #38b6ff;
                color: white;
            }
            
            input, select, button{
                padding: 6px;
                margin-top:8px;
                border-radius: 8px;
            }
            
            input[type=submit]{
                background-color:black;
                color: white;
            }
            
            input[type=submit]:hover{
                background-color:white;
                color: black;
            }
            
            input[type=button]{
                background-color:black;
                color: white;
            }
            
            .banner{
                width:100%;
                height: auto;
            }
            
            
        </style>
    </head>
    <body>
    
    
    
    
    
<header>
<!-- tajuk sistem. Akan dipaparkan di sebelah atas -->


<img class='banner' src='img/banner.png'>
</header>

        
        
<nav>
<!-- Bahagian Menu Asas.
	 Menu terbahagi kepada 3 jenis iaitu
	 1. Menu staff dimana staff dapat akses semua perkara
	 2. menu pembeli dimana pembeli hanya boleh memilih
		barangan tanpa login ddahulu.
	 3. Menu di laman utama - bagi pelawat yang tidak login
		pelawat tidak dapat memilih barangan
-->
<?PHP
# Menu staff: dipaparkan sekiranya staff telah login
if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "staff")
{
	echo "
	 <a class='link' href='index.php'>Laman Utama</a>
	 <a class='link' href='senarai-pembeli.php'>Senarai pembeli</a>
	 <a class='link' href='senarai-staff.php'>Senarai Staff</a>
	 <a class='link' href='senarai-barang.php'>Senarai barang</a>
	 <a class='link' href='logout.php'>Logout</a>
	";
}
# Menu pembeli: dipaparkan sekiranya pembeli telah login
else if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "pembeli")
{
	echo "
	 <a class='link' href='index.php'>Laman Utama</a>
	 <a class='link' href='pembeli-pilih.php'>Perbandingan barang</a>
	 <a class='link' href='logout.php'>Logout</a>
    ";
	
} else {
	
	# Menu Laman Utama: dipaparkan sekiranya staff atau pembeli tidak login.
	echo "
	 <a class='link' href='index.php'>Laman Utama</a>
	 <a class='link' href='pembeli-signup-borang.php'>Pengguna Baru</a>
	 <a class='link' href='pembeli-login-borang.php'>Login Pengguna</a>
	 <a class='link' href='staff-login-borang.php'>Login Staff</a>
	";
}
?>

</nav>

<article>

