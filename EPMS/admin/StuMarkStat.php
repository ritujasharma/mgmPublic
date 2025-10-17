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
function print()
{
    document.Mrkstatfrm.action="StuMarkStatPdf.php";
		return true; 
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
<form name="Mrkstatfrm" id="Mrkstatfrm" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Student Marks Entry Statistic Report </strong>
			<input class="btn btn-primary btn-sm" type="submit" style="margin-left: 77%;" name="btn_print" id="btn_print" onclick="return print();" value="Pdf" formtarget="_blank" disabled  />
        
		</div>
        <div class="panel-body" style="background-color:#EEEEEE;">
        <div class="col-md-2 form-group" id="DivSession">
            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivExamination","",".body_overlay","Session")',"1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivExamination">
            <? select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivFaculty","",".body_overlay","Examination")',"","1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivFaculty">
            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivCourse","",".body_overlay","Faculty")',"","","","1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivCourse">
            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivCollege","",".body_overlay","Course")',"","","","1"); ?>
        </div>

        <? if($_SESSION['CgId']==''){ ?>
        <div class="col-md-4 form-group" id="DivCollege">
            <? select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivBranch","",".body_overlay","College")',$compl,"1","","1"); ?>
        </div>
        <? } ?>

        <div class="col-md-2 form-group" id="DivBranch">
            <? select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#DivExam","",".body_overlay","Branch")',"","1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivExam">
            <?select_exam("1","","","form-control input-sm","","",'ajax_combo3("StuMarksStatSave.php","#Mrkstatfrm","#ShowList","",".body_overlay","Exam")',"","","","1");?>
        </div>
		
		
        <?
            /* echo $SqlStudCnt="select count(ElgId) as Cnt from CtStuWrkFlwElgMaster where SnNo='1' and ExmId='1' and EmId='1' and WrkFlwId='5' and Extra1 LIKE '%1%'";  //exta1 esid (sub)
                echo "<br>";
            echo $SqlStuPresent="select  count(distinct (RgNo)) from CtStuMarksMaster where SnNo='1' and SnSrNo='1' and ExmId='1' and EmId='1' and EsId='1' and ObtMarks>0"; */

        ?>
    </div>
    </div>
</div>
<div id="ShowList" class="table-responsive abc"><?//require_once("StudPasssingReportTbl.php");?></div>
</form>
</body>
</html>