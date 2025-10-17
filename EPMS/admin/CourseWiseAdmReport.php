
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
<head>
<style>
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
.text-center{
	text-align: center;
}
.bold-font{
	font-weight: 900;
}
.icon{
	background: none;
	border:none;
	float: right;cursor: pointer;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function PrintPdf()
{
	document.getElementById("intake_report").target = "_blank";
    document.intake_report.action="CourseWiseAdmReportPdf.php";
    document.intake_report.submit();
    return true;
}
function PrintExcel()
{
    document.intake_report.action="CourseWiseAdmReportExl.php";
    return true;
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="intake_report" id="intake_report" method="POST" autocomplete="off" action="">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<strong>College Wise Course Wise Admission Count Report</strong>
			<!-- <button onclick="PrintPdf()" id="pdf" disabled class="icon">
				<i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 22px;"></i>
			</button> -->
			<button type="submit" onclick="return PrintExcel();" title="Excel" class="icon" id="excel" disabled>
				<i class="fa fa-file-excel-o" style="font-size: 22px;"></i>
			</button>
		</div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
					<?
					select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CourseWiseAdmReportSave.php","#intake_report","#ajax_response","",".body_overlay","showintake")');
					?>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php">
						<input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px;width: 100%;" />
					</a>
				</div>
			</div>
		</div>
	</div>
	<div id="ajax_response"></div>
</div>
</form>
</body>
</html>