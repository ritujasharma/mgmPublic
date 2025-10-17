<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<!-- <script src="../js/jquery.min.js"></script> -->
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("StatRpt").target = "_blank";
    document.StatRpt.action = "StatReportPdf.php";
    document.StatRpt.submit();
}
function ToEcxel()
{
    document.getElementById("StatRpt").target = "_blank";
    document.StatRpt.action = "StatReportExcel.php";
    document.StatRpt.submit();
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
<form name="StatRpt" id="StatRpt" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <strong>Statistical Report</strong>
            <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled>
                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
            </button>
            <button name="EntExcel" id="EntExcel" title="Excel"  onclick='ToEcxel();' style="float: right;background-color: #ececec; border: #ededed;" >
                <i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i>
            </button>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StatReportSave.php","#StatRpt","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                </div>
                <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StatReportSave.php","#StatRpt","#ShowList","",".body_overlay","Examination")',"","1");
                    ?>
                </div>
            </div>
        </div>
</div>
</div>
<div id="ShowList" class="table-responsive abc">
<?//require_once("StatReportTbl.php");?>
</div>
</div>

</form>
</body>
</html>