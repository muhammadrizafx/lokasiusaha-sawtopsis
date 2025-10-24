<?php
session_start();
if(!isset($_SESSION['username'])){
	
	echo "<script>alert('Silahkan Login Terlebih Dahulu')</script>";
	echo "<center><a href='login.php'>Back</a></center>";
die("<center>Silahkan Login kembali</center>");

}


if($_SESSION['username']!="admin"){

	die("anda bukan admin");
	
	}
?>
<?php
//koneksi ke database
include "koneksi.php";
//mengambil data dari tabel


//memanggil fpdf
require_once ("fpdf/fpdf.php");
$pdf = new FPDF();
$pdf->AddPage();


$sql=mysql_query("SELECT
@curRow:= @curRow + 1 as nomor_urut,
tbl_rangking.no_id,
tbl_rangking.nama_lokasi,
tbl_rangking.nilai_rangking
FROM
tbl_rangking JOIN (SELECT @curRow:=0) r
ORDER BY
tbl_rangking.nilai_rangking DESC");
$data = array();
while ($row = mysql_fetch_assoc($sql)) {
	array_push($data, $row);
}

//mengisi judul dan header tabel
$judul = "DATA RANGKING PEMILIHAN LOKASI USAHA";
$header = array(
array("label"=>"NO", "length"=>20, "align"=>"C"),
array("label"=>"NO ID", "length"=>50, "align"=>"C"),
array("label"=>"Nama Lokasi", "length"=>50, "align"=>"C"),
array("label"=>"Nilai Ranking", "length"=>50, "align"=>"C"),
);
//tampilan Judul Laporan
$pdf->SetFont('Arial','B','16'); //Font Arial, Tebal/Bold, ukuran font 16

$pdf->Cell(0,30, $judul, '0', 1, 'C');
$pdf->SetFont('Arial','B','12'); //Font Arial, Tebal/Bold, ukuran font 16

$pdf->Cell(0,5,'Perhitungan SAW', '0', 1, 'L');

 $pdf->setFont('Arial','',8);
	// $pdf->text(40,30,'Jl. Umar Baki, Kelurahan Paya Roba, Kecamatan Binjai Barat, Kota Binjai, Sumatera Utara 20718');
    $pdf->Line(10,33,198,33);
    $pdf->MultiCell(0,5,"");

//Header Table
$pdf->SetFont('Arial','','10');
$pdf->SetFillColor(139, 69, 19); //warna dalam kolom header
$pdf->SetTextColor(255); //warna tulisan putih
$pdf->SetDrawColor(222, 184, 135); //warna border
foreach ($header as $kolom) {
	$pdf->Cell($kolom['length'], 5, $kolom['label'], 1, '0', $kolom['align'], true);
}
$pdf->Ln();

//menampilkan data table
$pdf->SetFillColor(245, 222, 179); //warna dalam kolom data
$pdf->SetTextColor(0); //warna tulisan hitam
$pdf->SetFont('');
$fill=false;
foreach ($data as $baris) {
$i = 0;
foreach ($baris as $cell) {
$pdf->Cell($header[$i]['length'], 5, $cell, 1, '0', $kolom['align'], $fill);
$i++;
}
$fill = !$fill;
$pdf->Ln();
}


$sql=mysql_query("SELECT
@curRow:= @curRow + 1 as nomor_urut,
tbl_rangking.no_id,
tbl_rangking.nama_lokasi,
tbl_rangking.nilai_rangking
FROM
tbl_rangking JOIN (SELECT @curRow:=0) r
ORDER BY
tbl_rangking.nilai_rangking DESC");
$data = array();
while ($row = mysql_fetch_assoc($sql)) {
	array_push($data, $row);
}

//mengisi judul dan header tabel
$header = array(
array("label"=>"NO", "length"=>20, "align"=>"C"),
array("label"=>"NO ID", "length"=>50, "align"=>"C"),
array("label"=>"Nama Lokasi", "length"=>50, "align"=>"C"),
array("label"=>"Nilai Ranking", "length"=>50, "align"=>"C"),
);
 $pdf->MultiCell(0,5,"");

//tampilan Judul Laporan
$pdf->SetFont('Arial','B','12'); //Font Arial, Tebal/Bold, ukuran font 16
$pdf->Cell(0,5,'Perhitungan Topsis', '0', 1, 'L');
$pdf->setFont('Arial','',8);
$pdf->Line(10,33,198,33);
 $pdf->MultiCell(0,5,"");

//Header Table
$pdf->SetFont('Arial','','10');
$pdf->SetFillColor(139, 69, 19); //warna dalam kolom header
$pdf->SetTextColor(255); //warna tulisan putih
$pdf->SetDrawColor(222, 184, 135); //warna border
foreach ($header as $kolom) {
	$pdf->Cell($kolom['length'], 5, $kolom['label'], 1, '0', $kolom['align'], true);
}
$pdf->Ln();

//menampilkan data table
$pdf->SetFillColor(245, 222, 179); //warna dalam kolom data
$pdf->SetTextColor(0); //warna tulisan hitam
$pdf->SetFont('');
$fill=false;
foreach ($data as $baris) {
$i = 0;
foreach ($baris as $cell) {
$pdf->Cell($header[$i]['length'], 5, $cell, 1, '0', $kolom['align'], $fill);
$i++;
}
$fill = !$fill;
$pdf->Ln();
}	

$pdf->text(150,265,"Binjai , ". date('d M y'));
    $pdf->text(150,280,"Ir. Rumirisdoharta, M.Sc");
    $pdf->text(150,285,"Nip.197601292006041005");
	
//output file pdf
$pdf->Output();
?>