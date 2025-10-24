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
	<?php include "add.php";
	?>
   
    <br>
     <input type='button' value='Process' onClick='top.location="konsul.php"'>
    
	</div></center>
    <center>
    <table width="500" border="0">
  <tr>
    <td>
    

    </td>
  </tr>
</table>
</center>

	 <?php 
	include "footer.php"
	?>