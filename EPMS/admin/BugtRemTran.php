<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
define("Bunddle1", 30);
define("Bunddle2", 15);
?>
<!DOCTYPE html>
<html>
<head>
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>

<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form name="BdgtRemFrm" id="BdgtRemFrm" method="POST" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Budget Allocation / Expenditure Statement Transaction</strong></div>
            <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-12">

                    <div class="col-md-2 form-group" id="td_session">
                        <?//select_session("","","","","form-control input-sm",$disabled); ?>
                        <?select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_exam","",".body_overlay","session")'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <? SelectCodes($condition,$refresh,"form-control input-sm","RenumTyp",$onclick,$compl,"Remuneration For","BUDG",$disabled); ?>
                    </div>
                    <div class="col-md-2 form-group" id="td_exam">
                        <?select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_faculty","",".body_overlay","Faculty")');  
                        ///select_exm_def("",$required,$size,"form-control input-sm",$disabled,$condition); ?>
                    </div>

                    
                    
                    <div class="col-md-2 form-group" id="td_faculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_course","",".body_overlay","Course")'); ?>
                    </div>
                
                    <div class="col-md-2 form-group" id="td_course">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_branch","",".body_overlay","Branch")');?>
                    </div>
                    
                    <div class="col-md-2 form-group" id="td_branch">
                        <? select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_sem","",".body_overlay","Semester")');?>
                    </div>
                    <div class="col-md-2 form-group" id="td_sem">
                        <? select_exam("1","","","form-control input-sm","","",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_center","",".body_overlay","Center")'); ?>
                    </div>
                    <div class="col-md-2 form-group" id="td_center">
                        <?select_center("1","0","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' )",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","ShowTbl")'); ?>
                    </div>
                    
                    <div class="form-group col-md-2" id="NoExmDys">
                        <label>No Of Non Exam Days</label>
                        <input type="text" name="NoOfNonExmDays" maxlength="3" id="NoOfNonExmDays" class="form-control input-sm">
                    </div>
                    
                    <div class="col-md-2" style="margin-top:22px;">
                        <input  class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" onclick='return ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","Save")' value="Save" title="Click Here To Assign Students...!" >
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div id="DelMsg"></div>
    <div id="ShowData" class="abc">
    </div>
</form>
</body>
</html>