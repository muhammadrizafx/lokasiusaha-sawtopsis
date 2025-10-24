<?php
	$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
	$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 50;
	$offset = ($page-1)*$rows;
	

	include 'koneksi.php';
	$qs = mysql_query("select SUM(datahasil) from tbl_keluarga");
	$e= mysql_fetch_array($qs);
	$pembagi =$e[0]; 
	


	$rs = mysql_query("select count(*) from tbl_keluarga");
	$row = mysql_fetch_row($rs);
	$result["total"] = $row[0];
	
		

		
	$sql=mysql_query("SELECT * FROM tbl_prediksi order by nilai_rangking DESC");
	while ($r=mysql_fetch_array($sql)){
	
	$items[]= array(
	
			'no_kk' => $r['nokk'],
			'nm_kepalakeluarga' => $r['nm_kepalakeluarga'],
			'jml_anggota' => $r['jml_anggota'],
			'alamat' => $r['alamat'],
			'hasil' => $r['nilai_rangking'],
			'tanggal' => $r['tanggal']
				
	);
		
		
	}
		
	$result = array();
	//$result["total"] = $row[0];
	$result['rows'] = $items;

	echo json_encode($result);

?>