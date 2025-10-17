<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
table thead tr {
        background-color:#d8d6d4;
    }
    table thead tr th {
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
function ToPrint()
{
    document.getElementById("RollListForm").target = "_blank";
    document.RollListForm.action = "RollListPdf.php";
    document.RollListForm.submit();
}
function ToExcel()
{
   // document.getElementById("RollListForm").target = "_blank";
    document.RollListForm.action = "RollListExcel.php";
    document.RollListForm.submit();
}

</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="RollListForm" id="RollListForm" method="POST" autocomplete="off">
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Roll List</strong></div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="row">
                <div class="col-md-2">
                        <? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("RollListSave.php","#RollListForm","#Exam","",".body_overlay","Exam")'); ?>
                </div>

                <div class="col-md-2" id="Exam">
                        <?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
                    'ajax_combo3("RollListSave.php","#RollListForm","#Faculty","",".body_overlay","Faculty")');?>
                </div>

                <div class="col-md-2" id="Faculty">
                        <? //select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#ShowList","",".body_overlay","ShowTable")'); ?>
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#DivCourse","",".body_overlay","Course")'); ?>
                </div>
                <div class="col-md-2 form-group" id="DivCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#DivBranch","",".body_overlay","branch")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-2 col-sm-12"  id="DivBranch">
                    <?php
                        select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("RollListSave.php","#RollListForm","#DivExam","",".body_overlay","exams");',"",'1',"1",""); 
                    ?>
                </div>

                <div class="form-group col-md-2 col-sm-12">
                    <label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
                    <div id="DivExam">
                        <? 
                            select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("RollListSave.php","#RollListForm","#ShowList","",".body_overlay","ShowTable");',$label,"","1");
                        ?>
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="Print" id="Print" value="Print"  onclick="ToPrint();">
						<input class="btn btn-primary btn-sm" type="button" name="Excel" id="Excel" value=" Excel"  onclick="ToExcel();">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"  /></a>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <div id="SaveMessage"></div>
        <div id="ShowList" class="table-responsive abc">
            <? //require("AssignModCriTbl.php"); ?>
        </div>
    </div>
</form>
</body>
</html>