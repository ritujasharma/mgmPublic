<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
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
    document.getElementById("AdmissionFrm").target = "_blank";
    document.AdmissionFrm.action = "AdmtSubmtCountPdf.php";
    document.AdmissionFrm.submit();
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
<form name="AdmissionFrm" id="AdmissionFrm" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Admission Submitted Students Report</strong>
            <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" >
                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
            </button>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
        <div class="row">
            <div class="col-md-2 form-group" id="DivSession">
                <?
                    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmtSubmitCountSave.php","#AdmissionFrm","#ShowList","",".body_overlay","Session")',"1");
                ?>
            </div>
        </div>
    </div>
</div>
<div id="ShowList" class="table-responsive abc">
</form>
</body>
</html>