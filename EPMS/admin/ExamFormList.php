<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];

$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
//Workflow Id Of ExamForm Eligibilty...
$EfWrkFlwId="3";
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
    function StuExmFormPrint()
    {
        document.ExamFormList.action="AllExamFormPrint.php";
        document.getElementById("ExamFormList").submit();
    }
</script>
</head>
<body>
<form method="post" name="ExamFormList" id="ExamFormList" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="col-md-6"><legend>Exam Form List</legend></div>
        <!-- <div class="col-md-6"><span style="float: right;"><input class="btn btn-primary btn-sm" onclick="return StuExmFormPrint();" type="button" name="btn_print" id="btn_print" value="Print All Exam Form"  disabled="" /></span></div> -->
        <div id="StudentExamFormList" class="table_responsive">
            <? require("ExamFormListTbl.php"); ?>
        </div>
        <div class="row">
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stu_home.php');">Back</button>
                </div>
            </div>
        </div>
    </div>
</form>
</body>
</html>
<?php
if(FOOTER_MODE=='SMB')
{
	?><script>$("#btn_print").hide();</script><?php
}
?>