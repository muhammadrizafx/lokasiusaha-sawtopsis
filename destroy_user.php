<?php

$nokk = intval($_REQUEST['no_kk']);

include 'conn.php';

$sql = "delete from tbl_keluarga where no_kk=$nokk";
$result = @mysql_query($sql);
if ($result){
	echo json_encode(array('success'=>true));
} else {
	echo json_encode(array('errorMsg'=>'Some errors occured.'));
}
?>