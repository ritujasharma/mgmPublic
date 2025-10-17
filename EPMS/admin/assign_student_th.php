<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if (SHOW_DIV_DISTRICT=='False') 
{
	$AjaxCall='ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_college","",".body_overlay","College")';
	$DisplayDivDis="display:none;";
	$BranchDiv='col-md-4';
}
else
{
	$AjaxCall='ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_division","",".body_overlay","Division")';
	$DisplayDivDis="";
	$BranchDiv='col-md-2';
}
?>
<!DOCTYPE html>
<html>
<head>
	<script src="../js/jquery.min.js"></script>
	<script src="../js/ajax_js.js"></script>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
<script>
function del_sess(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","DeletId",Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
<form name="assign_student_th" id="assign_student_th" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Center To Students For Theory Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
			<div class="col-md-12">
				
				<div class="col-md-2 form-group" id="td_session">
					<?select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_exam","",".body_overlay","session")'); ?>
				</div>
				
				<div class="col-md-2 form-group" id="td_exam">
					<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_faculty","",".body_overlay","Faculty")'); ?>
				</div>
				
				<div class="col-md-2 form-group" id="td_faculty">
					<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_course","",".body_overlay","Course")'); ?>
				</div>
				
				<div class="<? echo $BranchDiv; ?> form-group" id="td_course">
					<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_branch","",".body_overlay","Branch")');?>
				</div>
				
				<div class="col-md-2 form-group" id="td_branch">
					<? select_branch("1","","0","form-control input-sm",$disabled,"",$AjaxCall);?>
				</div>
				
				<div class="col-md-2 form-group" id="td_division" style="<? echo $DisplayDivDis; ?>">
					<? select_division("1","0","","form-control input-sm chosen",$disabled,"",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_district","",".body_overlay","District")'); ?>
				</div>
			</div>
			<div class="col-md-12">
			
				<div class="col-md-2 form-group" id="td_district" style="<? echo $DisplayDivDis; ?>">
					<? select_district("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_college","",".body_overlay","College")');?>
				</div>
				
				<div class="col-md-2 form-group" id="td_college">
					<? 
						if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
						{
							$condition=" CfFcId='$sel_faculty' ";
						}
						elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
						{
							$condition=" CfFcId like '%|$sel_faculty|%' ";
						}
						//echo $spcl_value;
						select_college("1","0","","form-control input-sm chosen",$disabled," where `CfDsId`='$sel_district' and $condition","",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_examination","",".body_overlay","Examination")',"","","","1");?>
				</div>
				
				<div class="col-md-2 form-group" id="td_examination">
				 <? select_exam("1","","","form-control input-sm","","",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_center","",".body_overlay","Center")'); ?>
				</div>
				
				<div class="col-md-2">
					<label>No. Of Student</label>
					 <? 
					 	
						//echo "select count(*) as num from icrregnforms as i join ExamForms as e on i.RgNo=e.EfRgId where i.CoCode='$course_code' and e.EfStrId='$sel_branch' and e.EfEmId='$EmId' and e.EfCgCode='$college_code'";
						//$stu_count="502";
					 ?>
					 <input type="text" name="no_of_stu" id="no_of_stu" readonly class="form-control input-sm" value="">
					 <span id="Msg" style="color: red;"></span>
				</div>
				<div class="col-md-2 form-group" id="td_center">
					<? 
					select_center("1","0","","form-control input-sm chosen",""," where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and Div_id='$sel_division' and Dis_id='$sel_district' and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session')",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show")',"","","1"); ?>
					
				</div>
				<div class="col-md-1">
					<input  class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" onclick='return ajax_combo3("assign_student_th_save.php","#assign_student_th","#DelMsg","",".body_overlay","Save")' value="Save" title="Click Here To Assign Students...!" style="margin-top:22px; width:100%;" >
				</div>
				<div class="col-md-1">
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
				
			</div>
			</div>
		</div>
	</div>
</div>
<div id="DelMsg"></div>
<div id="td_showstud" class="abc">

</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>