<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
	table thead tr {
		background-color:#d8d6d4;
	}
	table  th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="changeHashOnLoad();">
	<form method="post" name="myform" id="myform">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12">
					<div class="col-md-2">
						<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("DisplaySave.php","#myform","#Session_name","",".body_overlay","Session_name")'); ?>
					</div>
					<div class="col-md-2" id="Session_name">
						<? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("DisplaySave.php","#myform","#show","",".body_overlay","show")'); ?>
					</div>
				</div>
			</div>
			<div id="show">
			</div>
		</div>
	</form>
</body>
</html>