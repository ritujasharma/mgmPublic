<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script src="../js/choosen.js"></script>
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
<script>
function ToPdf()
{
    document.getElementById("FailStudSub").target = "_blank";
    document.FailStudSub.action = "FailStudSubReportWithoutHeadListPdf.php";
    document.FailStudSub.submit();
}

function ToExcel(type)
{
    document.getElementById("FailStudSub").target = "_blank";
    document.FailStudSub.action = "FailStudSubReportWithoutHeadListXls.php?mode="+type;
}
</script>
</head>
<body>
<form method="post" name="FailStudSub" id="FailStudSub" autocomplete="off" class="form-group" action="FailStudSubReportWithoutHeadListPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Failed Student List</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdReportStat","",".body_overlay","ExamName")'); ?>
                    </div>

                    <!-- <div class="form-group col-md-2" id="TdReportStat">
                        <? SelectCodes($condition,"1","form-control input-sm","ReportStat",'ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#StudentMarksList","",".body_overlay","ShowResult")',"1","Report Type","ResultType",$disabled);
                        ?>
                    </div> -->

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course(" and CfCoId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#TdSub","",".body_overlay","Exam")'); ?>
                    </div>

                    <!-- <div class="form-group col-md-2" id="TdSub">
                        <? select_subject("1","0","","form-control input-sm",$disabled,'','ajax_combo3("FailStudSubReportWithoutHeadListSave.php","#FailStudSub","#StudentMarksList","",".body_overlay","Subject")'); ?>
                    </div> -->
					<div class="col-md-1">
						<input class="btn btn-primary btn-sm exlbtn" type="submit" name="btn_save3" id="btn_save3" value="Excel"  style="margin-top:25px; width:100%;" onclick='ToExcel("single");' disabled/>
					</div>
                    <div class="form-group col-md-2" id="AllExcel" style="display:none;">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="submit" name="AllExcel" id="AllExcel" value="All College Excel"  onclick='ToExcel("all");' style="width:100%;">
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;"/></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="StudentMarksList" class="table_responsive abc"> </div>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<?php 
$user = $_SESSION['UsrRoleId'];
if ($user == 'R2') 
{
    ?>
    <script type="text/javascript">$('#AllExcel').show();</script>
    <?php
}
?>