<html>
<head>
	<title>Tambah</title>
</head>
 
<body>
	<br/><br/>
 
	<form action="add.php" method="post" name="form1">
		<table width="25%" border="0">
			<tr> 
				<td>Nama </td>
				<td><input type="text" name="nama"></td>
			</tr>
			
			<tr> 
			<td>Jumlah Pesaing</td>
				<td>
				<select name="jumlahpesaing">  
				 <option value="">Silahkan Pilih</option>  
				 <option value="1"><5 usaha</option>  
				 <option value="2">5 - 10 usaha</option>  
				 <option value="3">10 - 15 usaha</option>  
				 <option value="4">15 - 20 usaha</option>  
				 <option value="5">> 20 usaha</option>  
				
				 
				 
				 </select>  
				</td>
			</tr>
			<tr> 
			<td>Tingkat keramaian Penduduk</td>
				<td>
				<select name="tingkatkeramaian">  
				 <option value="">Silahkan Pilih</option>  
				 <option value="1">0 - 100</option>  
				 <option value="2">100 - 200</option>  
				 <option value="3">200 - 300</option>  
				 <option value="4">300 - 400</option>  
				 <option value="5">500 ></option>  
				
				 
				 
				 </select>  
				</td>
			</tr>
				<tr> 
			<td>Jumlah Usaha Pendukung</td>
				<td>
				<select name="jumlahusaha">  
				 <option value="">Silahkan Pilih</option>  
				 <option value="1"><10 usaha</option>  
				 <option value="2">15 - 20 usaha</option>  
				 <option value="3">20 - 25 usaha</option>  
				 <option value="4">25 - 30 usaha</option>  
				 <option value="5">> 30 usaha</option>  
				
				 
				 
				 </select>  
				</td>
			</tr>
			
		
			
		
			
		
		
		<tr>
			<td>perizinan lokasi usaha</td>
				<td>
				<select name="perizinanlokasiusaha">  
				 <option value="1">Non Sertifikat</option>   
				 <option value="2">Sertifikat</option>  
			

				 </select>  
				</td>
			</tr>
				<tr>
			<td>Posisi Usaha</td>
				<td>
				<select name="posisiusaha">  
				 <option value="1">Pinggir Jalan</option>  
				 <option value="2">Komplek</option>  
				 <option value="3">Pertokoan</option>  
				 <option value="4">Supermarket</option>  
							 </select>  
				</td>
			</tr>
			<tr>
			<td>Akses lalu lintas</td>
				<td>
				<select name="akseslalulintass">  
				 <option value="1">Jalan Raya</option>  
				 <option value="2">Jalan Gang</option>  
				 <option value="3">Jalan Komplek</option>  
				
				

				 </select>  
				</td>
			</tr>
		
			
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Add"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) {
		$jumlahpesaing = $_POST['jumlahpesaing'];
		$jumlahusaha = $_POST['jumlahusaha'];
		$tingkatkeramaian = $_POST['tingkatkeramaian'];
		$perizinanlokasiusaha = $_POST['perizinanlokasiusaha'];
		$akseslalulintass = $_POST['akseslalulintass'];
		$posisiusaha = $_POST['posisiusaha'];
		$nama = $_POST['nama'];

		
		
	include "koneksi.php";
				
	$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "A".$kodeid;
	}else{
		$autoid="A1";
	}
	
	mysql_query("INSERT INTO tbl_alternatif VALUES('$autoid','$nama','$jumlahpesaing','$tingkatkeramaian','$jumlahusaha','$perizinanlokasiusaha','$posisiusaha','$akseslalulintass')");
	
		include "koneksi.php";
		// Insert user data into table
	//	mysql_query("INSERT INTO tbl_lokasi VALUES('$autoid','$nama_lokasi','$jarak_lokasi','$jumlah_spot','$transportasi','$waktu','$biaya_lokasi','$tema')");
		
		// Show message when user added
		header("Location:library.php");
		//echo "User added successfully. <a href='library.php'>View Menu</a>";
	}
	?>
</body>
</html>