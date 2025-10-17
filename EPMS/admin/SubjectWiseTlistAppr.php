<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$_SESSION['UserRole'];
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
    $(document).ready(function(){
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTableBody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

function do_this(){
    var checkboxes = document.getElementsByName('CheckTid[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All For Approve'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect All'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All For Approve';
    }
}
function do_Mail(){
    var checkboxes = document.getElementsByName('CheckEmailTid[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('togglemail');

    if(button.value == 'Select All For Bulk Mail'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect All'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All For Bulk Mail';
    }
}
function ToPdf()
{
    document.getElementById("SubTechList").target = "_blank";
    document.SubTechList.action = "SubjectWiseTlistStatusTbl.php?A=Actp";
    document.SubTechList.submit();
}
function ToPdfRe()
{
    document.getElementById("SubTechList").target = "_blank";
    document.SubTechList.action = "SubjectWiseTlistStatusTbl.php?A=Rj";
    document.SubTechList.submit();
}
function ToPdApprov()
{
    document.getElementById("SubTechList").target = "_blank";
    document.SubTechList.action = "SubjectWiseTlistStatusPdf.php";
    document.SubTechList.submit();
}
</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="SubTechList" id="SubTechList" autocomplete="off" target="_blank">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>SUBJECT-WISE TEACHER APPROVAL</b><span style="float: right;">
                	<a href="univ_home.php" class="btn btn-danger btn-xs">Back</a>
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                    	<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#FacId","",".body_overlay","Session");'); ?>
                   		</div>
                    	<? if (!$_SESSION['CgId']) { ?>
                        <div class="form-group col-md-2" id="FacId">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#courselevel","",".body_overlay","FacChange")'); ?>
                        </div>
                        <? } ?>
                        <div class="form-group col-md-2" id="courselevel">
					        <label>Course Level</label>
					        <?php sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#td_course","",".body_overlay","DeptList")');?>
				        </div>
                        <div class="form-group col-md-2" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#TdBranch","",".body_overlay","Branch")',"","","","","","","","1"); 
                            ?>
                        </div>
                        <div class="col-md-2 HideForMuhs" id="TdBranch">
                            <? select_branch("1","","","form-control input-sm",""," limit 0",'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#TdExam","",".body_overlay","ShowExams")',$label,'',$IsLabel,$name); ?>
                        </div>
                        <div class="col-md-2" id="TdExam">
                            <?
                            select_exam("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',$label,$value,$IsLabel,$compl,$multicheckbox,$CustomComboVal);?>
                        </div>
                    </div>
                    <div class="row">
                        <? if (!$_SESSION['CgId']) { ?>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 	unset($CfCgId);
							$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
							$res_sql=fexecute($sql_cg);
							while ($row=farray_fetch($res_sql)) {
								
								$CfCgId[]=$row['CfCgId'];
							}
						  select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#Dept","",".body_overlay","college")'); ?>
							</div>
						<? }?>
                        <div class="form-group col-md-2" id="Dept">
                        <? 
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#sub","",".body_overlay","exp_dept")');
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#form_t","",".body_overlay","tlist")',"Subject","sel_subject","sel_subject","");
                            //$condition="";
                        ?>
                        </div>
                        <? if ($_SESSION['UserRole']=='R26') {?>
                        <div class="form-group col-md-2">
                        	<label>From Date</label>
                        	<input type="date" name="FromDate" id="FromDate" class="form-control input-sm">
                        </div>
                        <div class="form-group col-md-2">
                        	<label>To Date</label>
                        	<input type="date" name="ToDate" id="ToDate" class="form-control input-sm">
                        </div>
                        <?} ?>
                        <div class="col-md-2" style="<? echo $style; ?>">
                            <!-- <input type="submit" name="print" id="btn_print" value="Export To Excel" class="btn btn-primary btn-sm"  disabled="disabled"> -->
                            <input type="button" name="Approval" id="btn_print" value="Approve" class="btn btn-primary btn-sm"  onclick='ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#SaveMSg","",".body_overlay","FacApproval")' disabled="disabled">
                            <? if ($_SESSION['UserRole']=='R26') {?>
                            <input type="button" name="BulkMail" id="BulkMail" value="BulkMail" class="btn btn-primary btn-sm"  onclick='ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#SaveMSg","",".body_overlay","BulkMailSend")' disabled="disabled" >
                            <?} ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMSg">
        	
        </div>
        <div class="container-fluid abc" id="teacherlist">
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>