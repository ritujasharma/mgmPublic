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
$m_mode=$_REQUEST['mode'];
$today_date = date("Y-m-d");
$sel_batch=$_REQUEST['sel_batch'];	
$start_date=$_REQUEST['sdate'];
$auto_id=$_REQUEST['id'];
$sel_teacher=$_REQUEST['sel_teacher'];
$m_sel_session=$_REQUEST['sel_session'];
$sel_subject=$_REQUEST['sel_pracsubject'];
if ($m_mode=="edit") 
{
	$query="select * from ". TABLE_SCHEDULE_BATCH ." where id='$auto_id' limit 1";
	$result = fexecute($query);unset($sel_batch);
	while ($rows=farray_fetch($result)) 
	{
		$m_sel_session=$rows['SnNo'];
		$sel_session=$rows['SnNo'];
		$ExmId=$rows['ExmId'];
		$sel_faculty=$rows['FcId'];
		$m_sel_course=$rows['CoId'];
		$sel_branch=$rows['BrId'];
		$EmId=$rows['EmId'];
		$sel_subject=$rows['EsId'];
		$sel_center=$rows['CentreId'];
		$sel_batch[]=$rows['Batch'];
		$sel_role=$rows['Role'];
		$start_date=$rows['Date'];
		$sel_teacher=$rows['TId'];
		$sel_pracsubject=$sel_subject;
	}
}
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

}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 400px;
    overflow-y: auto;
}
</style>
<script type="text/javascript">
function save() 
{
	var html_elements = ['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','sel_role','sel_teacher'];
	var html_captions = ['Session','Examination','Faculty','Course','Branch','Exam','Subject','Centre','Role','Teacher'];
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

	document.schedule_batch.action="batch_schedule_pr_save.php?mode=add";
	return true;
}
function updatedata()
{
	document.schedule_batch.action="batch_schedule_pr_save.php?mode=edit&id=<? echo $auto_id; ?>";
	return true;
}
</script>
</head>
<body>
<form name="schedule_batch" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Schedule Batch For Practical Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="col-md-12">
				<div class="col-md-2 form-group">
					<? select_session("1","0","","form-control input-sm",$disabled,'','','1'); ?>
				</div>
				 <div class="col-md-2 form-group">	
					<? select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1');?>
				</div>
				<div class="col-md-3 form-group">
					<? select_faculty("","1","","","form-control input-sm",$disabled,'','','','','1'); ?>
				</div>
				<div class="col-md-3 form-group">
					<? select_course("","1","0","","form-control input-sm",$disabled,'','','','','1');?>
				</div>
				<div class="col-md-2 form-group">
					<? select_branch("1","","0","form-control input-sm","",$disabled,'','','1');?>
				</div>
			</div>
			<div class="col-md-12">
				<div class="col-md-3 form-group">
					<? select_exam("1","","","form-control input-sm",$disabled,'','','','','','1'); ?>
				</div>
				<div class="col-md-3 form-group">
					<?
					select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'','');
					?>
				</div>
				<div class="col-md-3 form-group">
					<? select_center("1","0","","form-control input-sm",$disabled,"  where CgId IN(SELECT CentreId from ". TABLE_ASSIGN_BATCH ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' )",'','1'); 
							?>
				</div>
				<div class="col-md-3 form-group">
					<?
						 //   select_role("1","0","","form-control input-sm",$disabled," where role_id IN(select RoleId from ". TABLE_ASSIGN_ROLE ." where FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$sel_center' and  Centre_type='PR')");
						 
					select_role("1","0","","form-control input-sm",$disabled," where role_id IN(select RoleId from ". TABLE_ASSIGN_ROLE ." where FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CntId='$sel_center' and  Centre_type='PR' and Batch='1')");
						
					?>
				</div>
			</div>
			<div class="col-md-12">
				<div class="col-md-3 form-group">
					<label>Batch <span style="color:red">*</span></label>
						<? 
							$sql="select distinct Batch from ". TABLE_ASSIGN_BATCH ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' ";
							sel_property("sel_batch",$sql,"Batch","Batch",$sel_batch,"1","1","","form-control input-sm","","","","","1");
						?>
				</div>
				<div class="col-md-3 form-group">
					<label>Teacher <span style="color:red">*</span></label>
						<?
						$sql="select r.TeId,concat (t.FullName,' ',t.MiddleName,' ',t.LastName) as FullName,t.TId,r.RoleId from ". TABLE_ASSIGN_ROLE ." as r join ". TABLE_TPROFILE ." as t where r.FcId='$sel_faculty' and r.CoId='$m_sel_course'and r.BrId='$sel_branch' and r.EmId='$EmId' and r.EsId='$sel_subject' and r.CntId='$sel_center' and r.Centre_type='PR' and r.RoleId='$sel_role' and  r.TeId=t.TId and r.AcptStat='Y' and r.Batch='1' and r.ExmId='$ExmId'";
							sel_property("sel_teacher",$sql,"TId","FullName",$sel_teacher,"0","1","","form-control input-sm");
						
						?>
				</div>
				<div class="col-md-3 form-group">
					<label>Date Of Selected Batch</label>
						<select class="form-control" readonly multiple="select" name="start_date[]">
							<?
							foreach ($sel_batch as $key => $value) 
							{
								
							$To_date=get_val("select To_date from BatchMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and Batch_name='$value' ","To_date");
							
						
							?>
							<option value="<?echo $To_date;?>"><?echo $new_date=date("d-m-Y", strtotime($To_date));?></option>
							<?}?>
						</select>
				</div>
				<div class="col-md-3 form-group">
					<div style="margin-top:22px;">
						<?php if($m_mode=="edit"){ ?>
								<button type="submit" class="btn btn-primary btn-sm" onclick="return updatedata()" name="update">Update</button>
							<?} else {?>   
							<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()">Save</button>		
							<?}?>		
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>								
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<? if ( $sel_session!="" and $sel_faculty!="" and $sel_course!="" and $sel_branch!="" and $EmId!="" and $sel_subject!="" and $sel_center!="") { ?>
<div class="col-md-10 col-md-offset-1">
	<div class="row">
		<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="05%" style="padding-left:10px;">No.</th>
					<th width="20%" style="padding-left:10px;">Name of Teacher</th>			
					<th width="25%" style="padding-left:10px;">Role</th>	
					<th width="10%" style="padding-left:10px;">Batch</th>			
					<th width="15%" style="padding-left:10px;">Date</th>
					<th width="10%" style="padding-left:10px;">Time</th>
					<th width="15%" style="padding-left:40px;">Action</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
					<?php 
					
					$query="select * from ". TABLE_SCHEDULE_BATCH ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' and EntryStat='1'";			
					$result = fexecute($query);
					$m_count=0;
				 	while($rows=farray_fetch($result))
					{
						$t_id = $rows['TId'];
						$auto_id=$rows['id'];
						$tchr_name=get_val("select FullName from ". TABLE_TPROFILE ." where TId='$t_id'","FullName");
						$MiddleName=get_val("select MiddleName from ". TABLE_TPROFILE ." where TId='$t_id'","MiddleName");
						$LastName=get_val("select LastName from ". TABLE_TPROFILE ." where TId='$t_id'","LastName");
						$date = $rows['Date'];
						$new_date=date("d-m-Y", strtotime($date));
						$batch=$rows['Batch'];
						$TimeBatch=get_val("select Time from BatchMaster where Batch_name='$batch' limit 1","Time");
						$role=$rows['Role'];
						$role_name=get_val("select role_description from ". TABLE_ROLEMASTER ." where role_id='$role'","role_description");
						$m_count++;   ?>
						
						<tr>
							<td width="05%" style="padding-left:10px;"><? echo $m_count; ?></td>
							<td width="20%" style="padding-left:10px;"><? echo $tchr_name." ".$MiddleName." ".$LastName; ?></td>
							<td width="25%" style="padding-left:10px;"><? echo $role_name; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $batch; ?></td>
							<td width="15%" style="padding-left:10px;"><? echo $new_date; ?></td>
							<td width="10%" style="padding-left:10px;"><? echo $TimeBatch; ?></td>
							
							<td width="15%" style="text-align:center;">
							<a href="batch_schedule_pr.php?mode=edit&id=<? echo $auto_id;?>" class="btn btn-primary btn-xs">Edit</a>&nbsp;
							<a href="batch_schedule_pr_save.php?mode=delete&id=<? echo $auto_id;?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<?echo $ExmId; ?>&sel_faculty=<? echo $sel_faculty; ?>&sel_course=<? echo $m_sel_course; ?>&sel_branch=<? echo $sel_branch; ?>&EmId=<? echo $EmId;?>&sel_pracsubject=<?echo $sel_subject;?>&sel_center=<?echo $sel_center;?>&sel_batch=<? echo $sel_batch;?>&sel_role=<? echo $sel_role;?>&sdate=<?echo $start_date;?>&sel_teacher=<?echo $sel_teacher;?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a>
						</td>
						</tr>
					<?php } ?>
					
				</table>	
			</div>
			
		</div>
	</div>
</div>
<? }
 ?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>