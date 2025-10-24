<?php
include "koneksi.php";


 echo "<h2>PERHITUNGAN SAW</h2>";
	
$result = mysql_query("SELECT * FROM tbl_rangking order by nilai_rangking desc");
?>


    <table width='50%' border=1>
 
    <tr>
        <th>No ID</th><th>Nama</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data['no_id']."</td>";
        echo "<td align=center>".$user_data['nama_lokasi']."</td>";
        echo "<td align=center>".$user_data['nilai_rangking']."</td>";    
	
    }
    ?>
    </table>
<?php


$result = mysql_query("SELECT * FROM tbl_ranktopsis order by nilai desc");
?>

<h2>PERHITUNGAN TOPSIS</h2>


    <table width='50%' border=1>
 
    <tr>
        <th>No ID</th><th>Nama</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data['no_id']."</td>";
        echo "<td align=center>".$user_data['nama']."</td>";
        echo "<td align=center>".$user_data['nilai']."</td>";    
	echo "</tr>";
    }
    ?>
    </table>