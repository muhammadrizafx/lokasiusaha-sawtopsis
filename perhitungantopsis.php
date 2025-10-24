
	<?php
	include "koneksi.php";
mysql_query("Delete from tbl_prediksi");
mysql_query("Delete from tbl_rangking");
mysql_query("Delete from tbl_ranktopsis");
	$i=0;
	
	$query = "SELECT * from tbl_alternatif";
	$hasil = mysql_query($query);
	while ($data = mysql_fetch_row($hasil)){
	$id[$i]= $data[0];
	$nama[$i]= $data[1];
	$c1[$i]= $data[2];
//	echo $c1[$i];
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
	
	

for($i=0; $i<count($c1); $i++){
$nilaip1[$i]=$c1[$i]/(sqrt(array_sum($pc1)));
echo "Nilai Inisialisai Jumlah Pesaing = $nilaip1[$i]<br></br>";
};

for($i=0; $i<count($c2); $i++){
$nilaip2[$i]=$c2[$i]/(sqrt(array_sum($pc2)));
echo "Nilai Inisialisai Tingkat Keramaian Penduduk = $nilaip2[$i]<br></br>";

};
for($i=0; $i<count($c3); $i++){
$nilaip3[$i]=$c3[$i]/(sqrt(array_sum($pc3)));
echo "Nilai Inisialisai Jumlah usaha pendukung = $nilaip3[$i]<br></br>";

};
for($i=0; $i<count($c4); $i++){
$nilaip4[$i]=$c4[$i]/(sqrt(array_sum($pc4)));
echo "Nilai Inisialisai Perizinan Lokasi Usaha = $nilaip4[$i]<br></br>";

};

for($i=0; $i<count($c5); $i++){
$nilaip5[$i]=$c5[$i]/(sqrt(array_sum($pc5)));
echo "Nilai Inisialisai Posisi Usaha = $nilaip5[$i]<br></br>";

};
for($i=0; $i<count($c6); $i++){
$nilaip6[$i]=$c6[$i]/(sqrt(array_sum($pc6)));
echo "Nilai Inisialisai Akses Lalu Lintas = $nilaip1[$i]<br></br>";

};
echo "<br></br>";
for($i=0; $i<count($nilaip1); $i++){
$nilaib1[$i]=$nilaip1[$i]*0.16;
echo " $nilaip1[$i] x 0.16 = $nilaib1[$i] <br></br> ";

};
echo "<br></br>";

for($i=0; $i<count($nilaip2); $i++){
$nilaib2[$i]=$nilaip2[$i]*0.2;
echo " $nilaip2[$i] x 0.2 = $nilaib2[$i] <br></br> ";

};
echo "<br></br>";

for($i=0; $i<count($nilaip3); $i++){
$nilaib3[$i]=$nilaip3[$i]*0.16;
echo " $nilaip3[$i] x 0.16 = $nilaib3[$i] <br></br> ";

};
echo "<br></br>";

for($i=0; $i<count($nilaip4); $i++){
$nilaib4[$i]=$nilaip4[$i]*0.2;
echo " $nilaip4[$i] x 0.1 = $nilaib4[$i] <br></br> ";

};
echo "<br></br>";

for($i=0; $i<count($nilaip5); $i++){
$nilaib5[$i]=$nilaip5[$i]*0.12;
echo " $nilaip5[$i] x 0.12 = $nilaib5[$i] <br></br> ";

};
echo "<br></br>";

for($i=0; $i<count($nilaip6); $i++){
$nilaib6[$i]=$nilaip6[$i]*0.16;
echo " $nilaip6[$i] x 0.16 = $nilaib6[$i] <br></br> ";

};
echo "<br></br>";


echo "Nilai Ideal Positif <br></br>";
$ymax1 = max($nilaib1);
$ymax2 = max($nilaib2);
$ymax3 = max($nilaib3);
$ymax4 = max($nilaib4);
$ymax5 = max($nilaib5);
$ymax6 = max($nilaib6);
echo "$ymax1<br></br>";
echo "$ymax2<br></br>";
echo "$ymax3<br></br>";
echo "$ymax4<br></br>";
echo "$ymax5<br></br>";
echo "$ymax6<br></br>";

echo "<br></br>";
echo "Nilai Ideal Negatif <br></br>";
$ymin1 = min($nilaib1);
$ymin2 = min($nilaib2);
$ymin3 = min($nilaib3);
$ymin4 = min($nilaib4);
$ymin5 = min($nilaib5);
$ymin6 = min($nilaib6);
echo "$ymin1<br></br>";
echo "$ymin2<br></br>";
echo "$ymin3<br></br>";
echo "$ymin4<br></br>";
echo "$ymin5<br></br>";
echo "$ymin6<br></br>";

echo "<br></br>";

echo "Matriks Ideal Positif 	<br></br>";

for($i=0; $i<count($nilaib1); $i++){
	$dp[$i]=sqrt((pow(($ymax1-$nilaib1[$i]),2))+(pow(($ymax2-$nilaib2[$i]),2))+(pow(($ymax3-$nilaib3[$i]),2))+(pow(($ymax4-$nilaib4[$i]),2))+(pow(($ymax5-$nilaib5[$i]),2))+(pow(($ymax6-$nilaib6[$i]),2)));
	echo "sqrt((pow(($ymax1-$nilaib1[$i]),2))+(pow(($ymax2-$nilaib2[$i]),2))+(pow(($ymax3-$nilaib3[$i]),2))+(pow(($ymax4-$nilaib4[$i]),2))+(pow(($ymax5-$nilaib5[$i]),2))+(pow(($ymax6-$nilaib6[$i]),2)))= $dp[$i]<br></br>";
};
echo "Matriks Ideal Negatif 	<br></br>";

for($i=0; $i<count($nilaib2); $i++){
	$dm[$i]=sqrt((pow(($nilaib1[$i]-$ymin1),2))+(pow(($nilaib2[$i]-$ymin2),2))+(pow(($nilaib3[$i]-$ymin3),2))+(pow(($nilaib4[$i]-$ymin4),2))+(pow(($nilaib5[$i]-$ymin5),2))+(pow(($nilaib6[$i]-$ymin6),2)));
	echo "sqrt((pow(($nilaib1[$i]-$ymin1),2))+(pow(($nilaib2[$i]-$ymin2),2))+(pow(($nilaib3[$i]-$ymin3),2))+(pow(($nilaib4[$i]-$ymin4),2))+(pow(($nilaib5[$i]-$ymin5),2))+(pow(($nilaib6[$i]-$ymin6),2)))<br></br>";
};

echo "Nilai Ideal<br></br>";
for($i=0; $i<count($nilaip1); $i++){
$nilaia[$i]=number_format($dm[$i]/($dp[$i]+$dm[$i]),4);
echo "$dm[$i] / ($dp[$i] + $dm[$i] = $nilaia[$i] <br></br>";
mysql_query("INSERT INTO tbl_ranktopsis VALUES('$id[$i]','$nama[$i]','$nilaia[$i]')");
};

//header("location:konsul.php");



