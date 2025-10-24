<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="keywords" content="jquery,ui,easy,easyui,web">
	<meta name="description" content="easyui help you build your web page easily!">
	<title>DataGrid Virtual Scrolling - jQuery EasyUI Demo</title>
	<link rel="stylesheet" type="text/css" href="http://www.w3cschool.cc/try/jeasyui/themes/default/easyui.css">
	<link rel="stylesheet" type="text/css" href="http://www.w3cschool.cc/try/jeasyui/themes/icon.css">
	<link rel="stylesheet" type="text/css" href="http://www.w3cschool.cc/try/jeasyui/demo/demo.css">
	<style type="text/css">
		.datagrid-header-rownumber,.datagrid-cell-rownumber{
			width:40px;
		}
	</style>
	<script type="text/javascript" src="http://code.jquery.com/jquery-1.7.1.min.js"></script>
	<script type="text/javascript" src="http://www.w3cschool.cc/try/jeasyui/jquery.easyui.min.js"></script>
	<script type="text/javascript" src="http://www.w3cschool.cc/try/jeasyui/datagrid-scrollview.js"></script>
	
</head>
<body>
	<h2 align="center">Riwayat Data Ranking Keluarga</h2>
	<div class="demo-info" style="margin-bottom:10px">
		<div class="demo-tip icon-tip">&nbsp;</div>
		<div>Drag the vertical scroll and release it to navigate to the desired page.</div>
	</div>
	
	<div style="margin-bottom:10px">
		
	</div>
	
	<table id="dg" title="My Users" class="easyui-datagrid" style="width:1100px;height:750px"
			url="getdatahistori.php"
			toolbar="#toolbar" pagination="true"
			rownumbers="true" fitColumns="true" singleSelect="true">
		<thead>
			<tr>
				  <th field="no_kk" width="100">No KK</th>
            <th field="nm_kepalakeluarga" width="150">Nama Kepala Keluarga</th>
            <th field="jml_anggota" width="50">Jumlah Anggota</th>
            <th field="alamat" width="50">alamat</th>
               <th field="hasil" width="50" align="center">Hasil Ranking </th>
                 <th field="tanggal" width="50" align="center">Tanggal </th>
                                                      
			</tr>
		</thead>
	</table>
</body>
</html>