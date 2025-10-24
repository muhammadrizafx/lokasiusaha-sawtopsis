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
	<title>About - Paint Republic Web Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
	<div id="header">
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
				<li >
					<a href="home.php">home</a>
				</li>
				<li>
					<a href="library.php">Ranking</a>
				</li>
				
						<li class="selected">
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
		<h2>About us</h2>
		<div class="content">
        <h3>Visi</h3>
			<p>
		Pelopor pemilihan lokasi usaha terbaik<br>
			</p>
			<h3>Misi</h3>
			<p>
				


1. Menyediakan data pemilihan lokasi usaha dengan akurat.<br>

2. Memperkuat sistem pendukung keputusan dengan menggunakan metode SAW dan Topsis<br>

3. Memberikan hasil keputusan sesuai dengan tingkat prioritas<br>
			</p>
		</div>
	</div>
 <?php 
	include "footer.php"
	?>