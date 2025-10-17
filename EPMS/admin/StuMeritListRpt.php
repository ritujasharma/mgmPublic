<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("MeritListCount").target = "_blank";
    document.MeritListCount.action = "StuMeritListRptPdf.php";
    document.MeritListCount.submit();
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:16px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:13px;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>
</head>
<body>
<form name="MeritListCount" id="MeritListCount" method="POST" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Merit List Report</strong>
                <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" >
                    <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                </button>
            </div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="col-md-2 form-group" id="DivSession">
                    <? 
                    select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("StuMeritListRptTbl.php","#MeritListCount","#ShowList","",".body_overlay","Session");',"1");
                    ?>
                </div>
                <div class="col-md-4 form-group" id="DivAdmModeType">
                   
                    <? 
                    SelectAdmModeType(" and AdmModeType='2'",'1',"form-control input-sm","AdmModeId",'return ajax_combo3("StuMeritListRptTbl.php","#MeritListCount","#ShowList","",".body_overlay","AdmModeTyp");','1',"Admission Mode Child")
                    ?>
                 
                </div>
            </div>
        </div>
    </div>
    <div id="ShowList" class="table-responsive "></div>
</form>
</body>
</html>