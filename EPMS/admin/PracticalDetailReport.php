<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 600px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
<script type="text/javascript">
function PrintPdf()
{
	document.getElementById("PracDetail").target = "_blank";
	document.PracDetail.action="PracticalDetailReportPdf.php";
	document.PracDetail.submit();
	return true;
}
</script>
</head>
<body onload="changeHashOnLoad();">
<form name="PracDetail" id="PracDetail" method="POST" autocomplete="off" action="">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Practical Center Detail</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2">
				<?php
					select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("PracticalDetailReportSave.php","#PracDetail","#examination","",".body_overlay","Session")'); ?>
				</div>
				<div class="col-md-3" id="examination">
				<?	select_exm_def("1",0,"","form-control input-sm",$disabled,"")?>
				</div>
				<div class="col-md-4" id="centername">
					<?
					select_center("1","0","","form-control input-sm chosen",$disabled,$QryCondi,$onclick);
					?>
				</div>
				<div class="col-md-3" style="margin-top:22px;">
					<input class="btn btn-primary btn-sm" type="button" name="disabled"  id="pdf" disabled value="Generate Report" onclick="PrintPdf()">
					
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
				</div>
			</div>
			<div id="AjaxResponse"></div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>