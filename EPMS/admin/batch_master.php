<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];


require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
 
$batch_size=$_REQUEST['batch_size'];

?>

<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 600px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 320px;
    overflow-y: auto;
}
label{
	font-size:12px;
}
</style>
<script type="text/javascript">
function save() 
{
	
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_subject','batch_size'];
	var html_captions = ['Academic Year','Name Of Examination','Super Faculty','Faculty','Course','Branch','Exam','Subject','Batch Size'];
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
		
	document.batch_master.action="batch_master_save.php";
	return true;
}
</script>
</head>
<body>
<form name="batch_master" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Create Batch Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12"> 
				
						<div class="col-md-3">	
							<? select_session("1","0","","form-control input-sm",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick) ?>
						</div>
						
						
						<div class="col-md-3">	
							<? select_Sfaculty("1","0","","form-control input-sm",$disabled); ?>
						</div>
						
						<div class="col-md-3">	
							<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</div>	
				</div>
				
				<div class="col-md-12"> 
				
						<div class="col-md-3">	
							<? select_course("","1","0","","form-control input-sm",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_branch("1","","0","form-control input-sm","",$disabled);?>
						</div>
						
						<div class="col-md-3">	
							<? select_exam("1","","","form-control input-sm",$disabled); ?>
						</div>
						
						<div class="col-md-3">	
							<? select_subject("1","","","form-control input-sm",$disabled); ?>
						</div>			
						
				</div>

				<div class="col-md-12">	 
				<div class="col-md-3">	
					<label>Batch Size</label>				
					<input type="text" name="batch_size" id="batch_size" class="form-control input-sm" value="<? echo $stu_count; ?>">
				</div>	
					   
						<div class="col-md-3">	
							<div style="margin-top:21px;">
								<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()">Create Batch</button>
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
							</div>
						</div>
				</div></div>
    </div></div></div>
<?	if($m_sel_session!="" and $ExmId!="" and $sel_sup_fact!="" and $sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!="")
{
?>
<div class="container-fluid">
  <div class="col-md-12">
  
  <h4>List Of Batch Size </h4>
  
  	<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="10%" style="padding-left:10px;">Name Of Exam</th>
						<th width="10%" style="text-align:center;">Course</th>
						<th width="10%" style="text-align:center;">Branch</th>
						<th width="10%" style="text-align:center;">Exam</th>
						<th width="10%" style="text-align:center;">Subject</th>
						<th width="10%" style="text-align:center;">Batch Size</th>
					</tr>
				
						<?
					$query="select * from BatchMaster where `SnNo`='$m_sel_session' and `ExmId`='$ExmId' and  `FacId`='$sel_faculty' and  `CoId`='$m_sel_course' and  `BrId`='$sel_branch'  and  `EmId`='$EmId'";
					
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$ExmId1=$data['ExmId'];
						$sn_name=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId1' ","ExmFullName"); 
						
						$course=$data['CoId'];
						$course_name=get_val("select CoName from ". TABLE_COURSES ." where CfCoId='$course'","CoName");
						
						$BrId=$data['BrId'];
						
						$branch_name=get_val("select branch_name from branch where CfBrId='$BrId'","branch_name");
						
						$Exam=$data['EmId'];
						$Exam_name=get_val("select EmName from ". TABLE_EXAMS ." where EmId='$Exam'","EmName");
						
						$subject=$data['EsId'];
						$subject_code=get_val("select EsCode from ExamSub where EsId='$subject'","EsCode");
						$subject_name=get_val("select EsName from ExamSub where EsId='$subject'","EsName");
						
						$btch_size=$data['Batch_size'];

				 ?>
						<tr>
							<td width="10%" style="padding-left:10px;"><? echo $sn_name;?></td>
							<td width="10%" style="padding-left:10px;"><? echo $course_name;?></td>
							
							<td width="10%" style="padding-left:10px;text-align:center"><? echo $branch_name;?></td>

							<td width="10%" style="padding-left:10px;"><? echo $Exam_name;?></td>
							<td width="10%" style="padding-left:10px;"><? echo $subject_code.'-'.' '.$subject_name; ?></td>	
							<td width="10%" style="padding-left:10px;text-align:center"><? echo $btch_size; ?></td>
						</tr>
						
						<? } ?>
				</table>
			</div>
		</div>
 
  </div>
</div>
<?}?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>