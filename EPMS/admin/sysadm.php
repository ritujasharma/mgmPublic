<!-- Check Single Transaction -->
<!DOCTYPE html>
<html>
<head>
	<title>Maintenance</title>
	<style type="text/css">
	table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:14px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
	.astric { color: red; }
	.btn-sty { margin-top: 25px; width: 100%; }
	.text-center{text-align: center;}
	.text-left{ text-align: left; }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.css">
</head>
<body>
<?php
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
?>
<div class="container-fluid">
	<!-- Panel Start -->
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="col-md-6">
					<strong><h4>Maintenance</h4></strong>
				</div>
			</div>
		</div>
		<div class="panel-body" >
			<div class="row">
				<div class="col-md-12 col-sm-12">
					<a href="payment_test.php?data=StatusApi" target="_BLANK">Single Status API</a> 
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 col-sm-12">
					<a href="payment_test.php?data=examformstatupdate" target="_BLANK">Exam Form Status Update</a> 
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 col-sm-12">
					<a href="PayResLogReport.php" target="_BLANK">Change Log Report (Payment Data)</a>
				</div>
			</div>

			<!-- <div class="row">
				<div class="col-md-12 col-sm-12">
					<a href="payment_test.php?data=icrUpdateBrIdToBrCode" target="_BLANK">HBSU ICRREG Branch Id To Code</a>
				</div>
			</div> -->
		</div>
	</div>
</div>
			<!-- <a href="PerformActivity.php" target="_BLANK">Auto Perform Task</a> -->
</body>
</html>