<?php

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$perintah = mysql_query("SELECT * from tbl_user WHERE username = '$username'  and password = '$password'");
$hasil = mysql_num_rows($perintah);


	if($hasil>0){
		session_start();
		$_SESSION['username']= $username;
		$_SESSION['status']= 'login';
	header("location:home.php");
	}else{
		echo "<script>alert('Username/password anda salah') </script>";
	header("location:home.php");
	
	}
	
?>