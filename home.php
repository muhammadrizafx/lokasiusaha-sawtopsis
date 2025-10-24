<?php
session_start();
if($_SESSION['status']==''){
	header("location:index.php");
}
	?>
<!DOCTYPE HTML>
<!-- Website Template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Paint Republic Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
	<div id="header">
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
				<li class="selected">
					<a href="home.php">home</a>
				</li>
				<li>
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
	<div id="body">
		<div class="header">
			<img src="images/colors.jpg" alt="">
		</div>
		<div class="body">
			<h1>Lokasi</h1>
			<p>
				Pemilihan lokasi suatu organisasi atau perusahaan akan mempengaruhi risiko  dan keuntungan perusahaan tersebut secara keseluruhan, mengingat lokasi sangat mempengaruhi biaya tetap maupun biaya variabel, baik dalam jangka menengah maupun jangka panjang. Adanya perbedaan sukses organisasi-organisasi dan perbedaan kekuatan atau kelemahan organisasi, sering karena faktor- faktor lokasi. Dalam situasi persaingan, faktor- faktor lokasi dapat menjadi faktor-faktor kritis yang membuatnya sangat penting, agar usaha yang dijalankan dapat bersaing secara efektif, lokasi usaha haruslah strategis dan mudah dijangkau.
				</p>
			<p>
			
			</p>
		</div>

	</div>
    <?php 
	include "footer.php";
	?>