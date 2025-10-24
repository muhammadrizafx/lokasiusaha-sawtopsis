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
				<li  class="selected">
					<a href="histori.php">History</a>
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
		</div>
	</div>
	<div id="body">
		<?php
		include "datahistori.php";
		?>
        
	</div>
	<div id="footer">
		<div>
			<ul class="contact">
				<li>
					Paint Republic
				</li>
				<li>
					250 Lorem Ipsum Street
				</li>
				<li>
					Joafanr, Caknan 109935
				</li>
				<li>
					Kiangab
				</li>
			</ul>
			<ul class="connect">
				<li class="googleplus">
					<a href="http://freewebsitetemplates.com/go/googleplus/">googleplus</a>
				</li>
				<li class="mail">
					<a href="http://www.freewebsitetemplates.com/misc/contact">mail</a>
				</li>
				<li class="facebook">
					<a href="http://freewebsitetemplates.com/go/facebook/">facebook</a>
				</li>
				<li class="twitter">
					<a href="http://freewebsitetemplates.com/go/twitter/">twitter</a>
				</li>
			</ul>
		</div>
		<p>
			Copyright © 2011. All Rights Reserved
		</p>
	</div>
</body>
</html>