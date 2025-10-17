<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");

$teach_login=$_SESSION['UsrRoleId'];
?>

<!DOCTYPE html>
<html>
<head>
<style>
.tableFixHead {
  overflow-y: auto;
  height: 250px;
}

.tableFixHead table {
  border-collapse: collapse;
  width: 100%;
}

.tableFixHead th,
.tableFixHead td {
  padding: 8px 16px;
}

.tableFixHead th {
  position: sticky;
  top: 0;
  background: #eee;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}

table thead tr th {font-size: 12px;}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function save() 
{
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center'];
	var html_captions = ['Academic Year','Name of Examination','Super Faculty','Faculty','Course','Branch','Exam','Subject','Centre'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}

	document.assign_batch.action="assign_batch_pr_save.php";
	return true;
}

function savepdf()
{
	document.assign_batch.action="assign_batch_pr_list.php";
	/*document.getElementById("assign_batch").submit();*/
	return true;

}

function assign()
{
	var html_elements = ['sel_session','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_subject','sel_center','batch_opt','batch_input'];
	var html_captions = ['Session','Super Faculty','Faculty','Course','Branch','Exam','Subject','Centre','Batch Break By','Enter Input'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
} 

</script>
</head>
<body>
<form name="assign_batch" method="POST" autocomplete="off" id="assign_batch">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Student To Batches</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
		
			<div class="row">
				<div class="col-md-12 form-group"> 
						 <div class="col-md-3">	
								<?
								select_session("1","","","form-control input-sm","","",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_exam","",".body_overlay","Td_Exam")','1');
								?>
						 </div>
						 
						  <div class="col-md-3 form-group" id="td_exam">	
								<? select_exm_def("1",0,"","form-control input-sm","","where ExmStat='1' and SnNo='$sel_session'",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_fac","",".body_overlay","Td_Fac")','','1'); ?>
						  </div>
							
						 <div class="col-md-3 form-group" id="td_fac">	
								<? //select_faculty("","1","","","form-control input-sm");
								select_faculty("","1","","","form-control input-sm","",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_course","",".body_overlay","Td_Course")','','','','1');
								?>
						 </div>
						 <div class="col-md-3 form-group">
							<div id="td_course">	
								<?
								select_course($condition,"1","","","form-control input-sm",'','ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1'); 
								?>
							</div>
						</div>
					 
				</div> 
				<div class="col-md-12"> 	 	
						<div class="col-md-3 form-group" id="td_branch">	
								<? select_branch("1","","0","form-control input-sm","","","","","1");?>
						</div>
						
						<div class="col-md-3 form-group">	
							<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
							<div id="td_semister">
							<? 
							select_exam("1","","","form-control input-sm",""," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_batch_pr_save.php","#assign_batch","#td_subject","",".body_overlay","Subject");',$label,"","1");
							?>
							</div>
						</div>
						
						<div class="col-md-3 form-group" id="td_subject">	
							<? //select_subject("1","","","form-control input-sm"); 
							select_practicalsubject("1",$required,$size,"form-control input-sm",'',$condition,'','');
							?>
						</div>
						<div class="col-md-3 form-group" id="Td_Center">	
							<?
							if (PARAM_CONFIG_MODE=='MGM') 
							{
							 	$FacCond="CfFcId='$sel_faculty' and";
							} 
							select_center("1","0","","form-control input-sm","","  where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1')",'',"1"); ?>
						</div>
				</div> 		
				<div class="col-md-12 form-group"> 	
						
						<div class="col-md-3 form-group">
							<div style="margin-top:22px;">
								<?
								if ($teach_login=='R99' or PARAM_CONFIG_MODE=='MGM' or $teach_login=='R3') 
								{?>
								<button name="btn_assign" type="button" value="assign" class="btn btn-primary btn-sm" onclick='return ajax_combo3("assign_batch_pr_save.php","#assign_batch","#Td_List","",".body_overlay","StuList","1");'>Assign</button> 
								<button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='return ajax_combo3("assign_batch_pr_save.php","#assign_batch","#msg","",".body_overlay","AssignBatch","1");'>Save</button>
								<?}?>
								<button class="btn btn-primary btn-sm" type="submit"  name="btn_print" id="btn_print" formtarget="_blank" disabled onclick="return savepdf()"  >Download List</button>
								<input type="hidden" name="selected_opt" value="<? echo $batch_opt?>">
							</div>
						</div>				
				</div>
			</div>
		</div>
	</div>
</div>
<div id="Td_List">
	
</div>
<div id="msg">
	
</div>
</div>

</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>