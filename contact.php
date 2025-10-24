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
	<title>Contact Us - Paint Republic Website Template</title>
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

						<li>
					<a href="about.php">about us</a>
				</li>
				<li class="selected">
					<a href="contact.php">contact us</a>
                  
				</li>
                 <li>
                					<a href="logout.php">Logout</a>
                </li>
			</ul>
		</div>
	</div>
	<div id="body">
		<h2>Contact us</h2>
		<div class="contact">
		
			<h4>Contact and Service</h4>
			<span>E-mail: </span> <span>Call or e-mail us for help with any aspect of your purchase, online or offline.</span>
			<ul>
				<li>
					Call phone : 0853 7623 xxxx
				</li>
				<li>
					Call email : xxx@gmail.com
				</li>
				<li>
					
				</li>
			</ul>
			
		</div>
	</div>
 <?php 
	include "footer.php"
	?>