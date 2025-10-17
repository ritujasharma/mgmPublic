<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="Post" name="app_list" id="app_list">
    <div class="container-fluid">
        <div class="panel panel-default">
			<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
				<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>Module for Student Record Search(PG)</b></div>
				<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
					<input style="height:22px;width:250px;" id="myInput" name="myInput" type="text" placeholder="Enter To Search..." onkeyup='ajax_combo3("StudentRecSearchSave.php","#app_list","#showtable","",".body_overlay","showtable")'>
				</div>
			</div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<div id="showtable">
				</div>
			</div>
		</div>
	</div>
</form>
</body>
</html>