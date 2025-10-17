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
    document.getElementById("PrefCountReport").target = "_blank";
    document.PrefCountReport.action = "MeritAdmRptTbl.php";
    document.PrefCountReport.submit();
}
function ToXsl()
{
    document.getElementById("PrefCountReport").target = "_blank";
    document.PrefCountReport.action = "PrefCountReportXsl.php";
    document.PrefCountReport.submit();
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.BunddleInput {
    width: 85px!important;
    height: 20px!important;
}
</style>
</head>
<body>
<form name="PrefCountReport" id="PrefCountReport" method="POST" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Preference Count Report</strong>
                <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" >
                    <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                </button>
                <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToXsl();' style="float: right;background-color: #ececec; border: #ededed; margin-right: 30px;" >
                    <i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i>
                </button>
            </div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="col-md-2 form-group" id="DivSession">
                    <? $m_sel_session=2;
                    select_session("1","","","","form-control input-sm",$disabled,'',"1");
                    ?>
                </div>
                <div class="col-md-4 form-group" id="DivAdmModeType">
                   
                    <? $AdmModeId='5';
                     SelectAdmModeType(" and AdmModeType='2'",'1',"form-control input-sm","AdmModeId",'','1',"Admission Type") ?>
                 
                </div>
            </div>
        </div>
    </div>
    <div id="ShowList" class="table-responsive ">
        <? require_once("MeritAdmRptTbl.php"); ?>
    </div>
</form>
</body>
</html>