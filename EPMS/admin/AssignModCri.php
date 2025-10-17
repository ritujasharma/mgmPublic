<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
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
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="AsignCriFrm" id="AsignCriFrm" method="POST" autocomplete="off" >
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assignment of Moderation Criteria</strong></div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="row">
                    <div class="col-md-2">
                        <? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#Exam","",".body_overlay","Exam")'); ?>
                    </div>
                    <div class="col-md-2" id="Exam">
                        <?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
                    'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#Faculty","",".body_overlay","Faculty")');?>
                    </div>
                    <div class="col-md-2" id="Faculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdCourse","",".body_overlay","Course")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdBranch","",".body_overlay","Branch")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdCrit","",".body_overlay","ModCriteria")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCrit">
                        <? 
                        SelectModCrit("",'1','','','form-control input-sm',$disabled,'ModCriId','ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable")',$compl);
                        ?>
                    </div>
                    <div class="row">
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#SaveMessage","",".body_overlay","ApprvCriteria")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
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