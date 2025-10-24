<!DOCTYPE HTML>
<!-- Website Template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Color Library - Paint Republic Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
    	<link rel="stylesheet" type="text/css" href="/easyui/themes/default/easyui.css">
	<link rel="stylesheet" type="text/css" href="http://www.jeasyui.com/easyui/themes/icon.css">
	<link rel="stylesheet" type="text/css" href="/easyui/themes/color.css">
	<link rel="stylesheet" type="text/css" href="/easyui/demo/demo.css">
	<script type="text/javascript" src="/easyui/jquery.min.js"></script>
	<script type="text/javascript" src="/easyui/jquery.easyui.min.js"></script>
</head>
<body>
	<div id="header">
    <!--LOAD file-file yang dibutuhkan-->  
   
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
					<li >
					<a href="home.php">home</a>
				</li >
				<li class="selected">
					<a href="library.php">Ranking</a>
				</li>
			
						<li>
					<a href="about.php">about us</a>
				</li>
				<li>
					<a href="contact.php">contact us</a>
				</li>
                <li>
              			<a href="logout.php">Logout</a>
                </li>
			</ul>
		</div>
	</div>
    <center>
	<?php
	
	include "koneksi.php";
	//$sl = "delete from tbl_prediksi";
	//mysql_query($sl);
	
	//include "datakonsul.php";
	include "perhitungantopsis.php";
	include "perhitungansaw.php";
	include "perhitungan.php";
		
		
	?>

    <br></br>
	berdasarkan hasil kesimpulan diatas terdapat perbedaan hasil pada metode SAW dan Topsis. Pada perhitungan SAW diatas Lokasi 10 menjadi peringkat pertama sedangkan pada perhitungan Topsis Lokasi 2 Menjadi Peringkat Pertama
		 <h4 align="center" >Silahkan cetak dibawah<br></h4>

    <input type='button' value='Cetak' onClick='top.location="report.php"'>
 
	</div></center>
	<?php 
	include "footer.php"
	?>