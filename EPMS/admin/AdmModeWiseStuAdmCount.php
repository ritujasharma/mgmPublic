<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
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
    .text-center{
    	text-align: center;
    }
    .red{
    	color: red;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function ToPdf()
{
	document.getElementById("AdmModeWiseStuAdmCount").target = "_blank";
	document.AdmModeWiseStuAdmCount.action = "AdmModeWiseStuAdmCountPdf.php";
	document.AdmModeWiseStuAdmCount.submit();
}
</script>
</head>
<body>
<form method="post" name="AdmModeWiseStuAdmCount" id="AdmModeWiseStuAdmCount" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="col-md-6">
					<strong>PG-CET Registration/Paid Report</strong>
				</div>
				<div class="col-md-6">
					<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #FFF; border: #FFF; display:none;"><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
				</div>
			</div>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
				<div class="form-group col-md-2 col-sm-12" id="DivSession">
					<? select_session("1","","","","form-control input-sm","",'ajax_combo3("AdmModeWiseStuAdmCountSave.php","#AdmModeWiseStuAdmCount","#SaveMessage","",".body_overlay","Session")',"1"); ?>
				</div>
				<div class="form-group col-md-2">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("AdmModeWiseStuAdmCountSave.php","#AdmModeWiseStuAdmCount","#SaveMessage","",".body_overlay","AdmissionMode")',"","Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
                <div class="col-md-2 form-group" style="margin-bottom: 0px;" id="DivEntrName">
                    <? select_level("","1","","","form-control input-sm","",'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("AdmModeWiseStuAdmCountSave.php","#AdmModeWiseStuAdmCount","#ShowStudList","",".body_overlay","AdmLevel")','1'); ?>
                </div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="ShowStudList" class="table-responsive abc"></div>
	<div id="SaveMessage"></div>
</div>
</form>
</body>
</html>