<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
    <head>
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
			#ShowStudList{
				height: 350px;
				overflow: auto;
			}
			/* For Fixed Header*/
			#myTable thead th{
				position: sticky;
				top: 0; /* Don't forget this, required for the stickiness */
				border: none !important;
			}
		</style>
		<script>
			function ToPdf()
			{
				document.getElementById("FacWiseAdmReport").target = "_blank";
				document.FacWiseAdmReport.action = "FacWiseAdmReportPdf.php";
				document.FacWiseAdmReport.submit();
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>

    </head>
	<body>
		<form id="FacWiseAdmReport" name="FacWiseAdmReport" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Faculty Wise Admission Report-Approved By College</strong>
							</div>
							<div class="col-md-6">
								<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #FFF; border: #FFF; display:none;"><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("FacWiseAdmReportSave.php","#FacWiseAdmReport","#ShowStudList","",".body_overlay","Session")'); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("FacWiseAdmReportSave.php","#FacWiseAdmReport","#ShowStudList","",".body_overlay","Faculty")',"","FacId"); ?>
							</div>

							<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
							</div>
						</div>
						<!-- Line One End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
				<div id="ShowStudList" class="table-responsive abc"></div>
			</div>
			<div id="SaveMessage"></div>
		</form>
	</body>
</html>
