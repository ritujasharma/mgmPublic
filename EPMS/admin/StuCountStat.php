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
			/* #ShowStudList{
				height: 350px;
				overflow: auto;
			}
			#myTable thead th{
				position: sticky;
				top: 0;
				border: none !important;
			} */
			.xltable{ border-collapse: collapse; width: 100%; }
            .red { color: red;}
		</style>
		<script>
			function PrintRpt(RptTyp)
			{
				document.getElementById("StuCountStat").target = "_blank";
				document.StuCountStat.action = "StuCountStatTbl.php?ReportType="+RptTyp;
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
</head>
<body>
	<form id="StuCountStat" name="StuCountStat" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<!-- Panel Start -->
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="col-md-6">
							<strong>Student Count Statistics</strong>
						</div>
						<div class="col-md-6">
							<button name="Entpdf" id="Entpdf" onclick="return PrintRpt('pdf');" style="float: right;background-color: #FFF; border: #FFF;">
								<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px;"></i>
							<button onclick="return PrintRpt('excel');" style="float: right;background-color: #FFF; border: #FFF; "><i class="fa fa-file-excel-o" style=" height: 15px; font-size: 18px; float: right;"></i></button>
						</div>
					</div>
				</div>
				<!-- Panel Body Start -->
				<div class="panel-body" style="background-color:#eeeeee;">
					<!-- Line One Start -->
					<div class="row">
						<div class="form-group col-md-2 col-sm-12" id="DivSession">
							<?php 
                            select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuCountStatSave.php","#StuCountStat","#SaveMessage","",".body_overlay","Session")'); 
                            ?>
						</div>

						<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
							<?php 
                            select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuCountStatSave.php","#StuCountStat","#SaveMessage","",".body_overlay","Faculty")',"","","","1","","",'1'); 
                            ?>
						</div>

                        <div class="form-group col-md-2 col-sm-12" id="DivRepTyp">
                            <label>Count For <span class="red"><sup>*</sup></span><label>
                            <input type="radio" name="stuCntTyp" id="EnrollCnt" value="all"> All <br>
                            <input type="radio" name="stuCntTyp" id="EnrollCnt" value="EN"> Enrolled Students <br>
                            <input type="radio" name="stuCntTyp" id="AFilledCnt" value="AF"> Admission Form Filled <br>
                            <input type="radio" name="stuCntTyp" id="EFilledCnt" value="EF"> Exam Form Filled
                        </div>

                        <div class="form-group col-md-1 col-sm-12" style="margin-top: 25px;">
                            <input type="button" name="view" id="view" onclick='ajax_combo3("StuCountStatSave.php","#StuCountStat","#ShowStudList","",".body_overlay","StudStatistics")' value="View" class="form-control btn btn-info">
                            <input type="hidden" name="Mode" id="Mode" value="">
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
