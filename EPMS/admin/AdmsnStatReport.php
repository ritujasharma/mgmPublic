<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function ClgLevAdmCount()
{
    document.getElementById("AdmsnStatRpt").target = "_blank";
    document.AdmsnStatRpt.action = "ClgLevAdmCountPdf.php";
    document.AdmsnStatRpt.submit();
}
</script>
</head>
<body>
<form method="post" name="AdmsnStatRpt" id="AdmsnStatRpt" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Count Statistics</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnStatReportSave.php","#AdmsnStatRpt","#ShowList","",".body_overlay","HideShowReport")'); ?>
            </div>
            <div class="col-md-2" id="ClgLevAdmCount" style="display:none; margin-top:25px;">
                <button class="btn btn-primary btn-sm" name="BtnClgLevAdmCount" id="BtnClgLevAdmCount" onclick="ClgLevAdmCount();">College Level Admission Count</button>
            </div>
            <!-- <div class="col-md-3" id="ClgLevAdmCountCtOfDtWise" style="display:none; margin-top:25px;">
                <button class="btn btn-primary btn-sm" name="BtnClgLevAdmCountCtOfDtWise" id="BtnClgLevAdmCountCtOfDtWise" onclick="ClgLevAdmCountCtOfDtWise();">College Level Admission Count (Cut Off Date Wise)</button>
            </div> -->
        </div>
		</div>
	</div>
	<div id="ShowList">
	</div>
</div>
</form>
</body>
</html>