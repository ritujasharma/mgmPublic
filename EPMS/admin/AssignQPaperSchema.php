<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE HTML>
<html>
<head>
<script>
function assn_prg_do_this(TogglBtn,CheckboxName)
{
    var checkboxes = document.getElementsByName(CheckboxName);
    var button = document.getElementById(TogglBtn);

    if(button.value == 'Select All'){
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
            var a=checkboxes[i].value;
        }
    }
    else{
        button.value = 'Select All';
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
</script>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<form method="post" name="AsignSchema" id="AsignSchema" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
    <div class="panel panel-default">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Q-Paper Schema</strong></div>
     <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
            	 <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdExmName","",".body_overlay","Session");',"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ExamName")',"","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","Faculty")',$label,$name,$value,"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="">
                       <?php select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdCourse","",".body_overlay","Course")',"1",$AllId,$multicheckbox,$IsLabel,$IsEduDets);?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc,$label,$name,$value,"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdExam","",".body_overlay","Branch")',"","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <?select_exam("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdSubject","",".body_overlay","Exam")',$label,$value,$IsLabel,"1");?>
                    </div>

                    <div class="form-group col-md-2" id="QSchema">
                        <? $condition=" and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'";
                        select_qpaperschem("1",$required,$size,"multiselect-ui form-control input-sm ",$disabled,$condition,$label,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList")',"1",$AllId,$AllLabel,"ArrForQpId",$IsLabel,$EmId,"1");?>
                    </div>
					<div class="form-group col-md-1" style="padding-top: 30px;">
						<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Assign" onclick='ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#res","",".body_overlay","AssignQPaper")' style="width:100%;">
					</div>
                    <div class="form-group col-md-2" style="padding-top: 30px;">
						<input class="btn btn-primary btn-sm" type="button" name="Mail" id="Mail" value="Resend Mail" onclick='ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#res","",".body_overlay","ResendTheMail")' style="width:100%;">
					</div>
					
					<div class="form-group col-md-1" style="padding-top: 30px;">
						<input class="btn btn-danger btn-sm" type="button" name="btn_cancel" id="btn_cancel" value="Cancel" onclick="window.location.href='univ_home.php'" style="width:100%;">
					</div>
            </div>
            <div class="col-md-12" id="ShowList"></div>
            <div class="col-md-12" id="res"></div>
    </div>
    </div>
    </div>
</form>
<? include '../shared/footer.php';?>