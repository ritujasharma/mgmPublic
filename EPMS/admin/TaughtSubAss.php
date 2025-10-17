<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$style="padding-top: 23px;";
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function do_this(){
    var checkboxes = document.getElementsByName('TeacherIdCkhArr[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('TeacherIdArr');

    if(button.value == 'Select All'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}

function ExmSub(){
    var checkboxes = document.getElementsByName('SubCkhArr[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}

</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="TaughtSub" id="TaughtSub" autocomplete="off" target="_blank" >
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Academic Subject Details</b><span style="float: right;">
                	
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                    	<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#FacId","",".body_overlay","Session");'); ?>
                   		</div>
                    	<? if (!$_SESSION['CgId']) { ?>
                        <div class="form-group col-md-2" id="FacId">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#courselevel","",".body_overlay","FacChange")','','AcadSelFaculty'); ?>
                        </div>
                        <? } ?>
                        <div class="form-group col-md-2" id="courselevel">
					        <?php
					        select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#td_course","",".body_overlay","DeptList");',"","","","","1");
					        ?>
				        </div>
                        <div class="form-group col-md-2" id="td_course">
                            <div id="TdCourse">
                                 <?select_course("where CfFcId='$AcadSelFaculty' and  IsAcadDept='1' and CoStat='1'","1",$required,$size," form-control input-sm chosen",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Sel_College","",".body_overlay","cts_course")',$label,'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);?>
                            </div>
                        </div>
                        <? if (!$_SESSION['CgId']) { ?>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 	unset($CfCgId);
							$sql_cg="select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level'";
							$res_sql=fexecute($sql_cg);
							while ($row=farray_fetch($res_sql)) {
								
								$CfCgId[]=$row['CfCgId'];
							}
						  select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Dept","",".body_overlay","college")'); ?>
							</div>
						<? }?>
                        <div class="form-group col-md-2" id="Dept">
                        <? 
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#sub","",".body_overlay","exp_dept")');
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#form_t","",".body_overlay","tlist")',"Academic Subject","sel_subject","sel_subject","");
                            //$condition="";
                        ?>
                        </div> 
                             
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Exam Subject Details</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#taughtcourse","",".body_overlay","TCourse")',"","TaughtFaculty","TaughtFaculty"); ?>
                        </div>
                        <div class="form-group col-md-4" id="taughtcourse">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#taughtbranch","",".body_overlay","TBranch")',"","TaughtCourse","TaughtCourse","","","","","1"); 
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="taughtbranch">
                            <?
                            select_branch("1",$required,$size,"form-control input-sm",$disabled," and CfCoId='$TaughtCourse' ",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#taughtExam","",".body_overlay","TExam")',$label,$compl,$IsLabel,$name);
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="taughtExam">
                            <?
                            select_exam("1",$required,$size,"form-control input-sm","","",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist")',$label,$value,$IsLabel,$compl,$multicheckbox);
                            ?>
                        </div>
                        <div class="form-group col-md-2" style="padding-top: 22px;" >
                            <input type="button" onclick='return ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#DivMessage","",".body_overlay","SaveTeacher");' name="Save" id="Save" value="Save" class="btn btn-primary btn-sm">&nbsp;&nbsp;&nbsp;
                            <a href="univ_home.php"><input type="button" class="btn btn-danger btn-sm" value="Back"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="DivMessage">
            
        </div>
        <div class="container-fluid">
            <div class="row" id="abc">
                <div class="col-md-8" id="teacherlist">
                </div>
                <div class="col-md-4" id="Sublist">
                </div>
            </div>
            
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>