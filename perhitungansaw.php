
	<?php
	include "koneksi.php";

	$i=0;
	
$query = "SELECT * from tbl_alternatif";
	$hasil = mysql_query($query);
	while ($data = mysql_fetch_row($hasil)){
	$id[$i]= $data[0];
	$nama[$i]= $data[1];
	$c1[$i]= $data[2];
	$c2[$i]= $data[3];
	$c3[$i]= $data[4];
	$c4[$i]= $data[5];
	$c5[$i]= $data[6];
	$c6[$i]= $data[7];
	$pc1[$i]= pow($data[2],2);
	$pc2[$i]= pow($data[3],2);
	$pc3[$i]= pow($data[4],2);
	$pc4[$i]= pow($data[5],2);
	$pc5[$i]= pow($data[6],2);
	$pc6[$i]= pow($data[7],2);


	
	$i++;
	}
	
 
   
   	$w="delete from tbl_rangking";
	mysql_query($w)or die(mysql_error());
	
	
	$data=mysql_query("SELECT max(k1) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k1 = $d[0];
	$data=mysql_query("SELECT max(k2) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k2 = $d[0];
	$data=mysql_query("SELECT max(k3) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k3 = $d[0];
	$data=mysql_query("SELECT max(k4) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k4 = $d[0];
	$data=mysql_query("SELECT max(k5) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k5 = $d[0];
	$data=mysql_query("SELECT min(k6) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k6 = $d[0];
	
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($data = mysql_fetch_array($result)) {   
 $nama = $data[1];
 $s1 = $data[2];
 $s2 = $data[3];
 $s3 = $data[4];
 $s4 = $data[5];
 $s5 = $data[6];
 $s6 = $data[7];

 
$c1= $s1/$k1;
$c2 =$s2/$k2;
$c3= $s3/$k3;
$c4= $s4/$k4;
$c5= $s5/$k5;
$c6= $k6/$s6;

echo "$s1/$k1 = $c1<br></br>";
echo "$s2/$k2 = $c2<br></br>";
echo "$s3/$k3 = $c3<br></br>";
echo "$s4/$k4 = $c4<br></br>";
echo "$s5/$k5 = $c5<br></br>";
echo "$s6/$k6 = $c6<br></br>";


 
$nilaiakhir= ($c1*0.16)+($c2*0.2)+($c3*0.16)+($c4*0.2)+($c5*0.12)+($c6*0.16);
echo "$nama : ($c1*0.16)+($c2*0.2)+($c3*0.16)+($c4*0.2)+($c5*0.12)+($c6*0.16)=  $nilaiakhir <br></br>";


	$tampil=mysql_query("SELECT * FROM tbl_rangking");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "P000".$kodeid;
	}else{
		$autoid="P0001";
	}
	
	mysql_query("INSERT INTO tbl_rangking VALUES('$autoid','$nama','$nilaiakhir')");

 }
	







