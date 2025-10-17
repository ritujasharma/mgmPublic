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
    document.getElementById("StudRegPaidUnPaidReport").target = "_blank";
    document.StudRegPaidUnPaidReport.action = "StudRegPaidUnpaidReportPdf.php";
    document.StudRegPaidUnPaidReport.submit();
}
function ToXsl()
{
    document.getElementById("StudRegPaidUnPaidReport").target = "_blank";
    document.StudRegPaidUnPaidReport.action = "StudRegPaidUnpaidReportXsl.php";
    document.StudRegPaidUnPaidReport.submit();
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
<form name="StudRegPaidUnPaidReport" id="StudRegPaidUnPaidReport" method="POST" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Student Paid Unpaid Report</strong>
                <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" >
                    <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                </button>
                <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToXsl();' style="float: right;background-color: #ececec; border: #ededed; margin-right: 30px;" >
                    <i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i>
                </button>
            </div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="col-md-2 form-group" id="DivSession">
                    <p><b>Academic Year</b>: 2020-2021 </p>
                    <?// select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StudRegPaidUnPaidReportSave.php","#StudRegPaidUnPaidReport","#DivAdmModeType","",".body_overlay","Session")',"1");
                    ?>
                </div>
                <div class="col-md-8 form-group" id="DivAdmModeType">
                    <p><b>Admission Mode</b>: All UG Courses Merit Based Admission 2020 [ B.Sc. / BCA / BCS ]</p>
                    <? //SelectAdmModeType("and  AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("StudRegPaidUnPaidReportSave.php","#StudRegPaidUnPaidReport","#ShowList","",".body_overlay","ShowList")','1',"Admission Mode"); ?>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowList" class="table-responsive ">
        <? require_once("StudRegPaidUnpaidReportTbl.php"); ?>
    </div>
</form>
</body>
</html>