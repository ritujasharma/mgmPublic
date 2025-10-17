<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

if($fact_login){
	check_faculty_logged();
}
elseif($scrut_login){
	check_scrutny_logged();
}
elseif($hod_login){
	check_hod_logged();
}
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$auto_id=$_REQUEST['id']; 
$todays_date=date('Y-m-d');
$start_date=$_REQUEST['sdate'];
$end_date=$_REQUEST['edate'];
$course_code=get_val("select CoCode from ". TABLE_COURSES ." where CfCoId='$m_sel_course'","CoCode");
$m_sel_course=$_REQUEST['sel_course'];
$semdate=$_REQUEST['semdate'];
/*if ($m_mode=="edit") 
{
	$query="select * from CtAppointTh where id='$auto_id' limit 1";
	$result = fexecute($query);
	while ($rows=farray_fetch($result)) 
	{
		$m_sel_session=$rows['SnNo'];
		$m_sel_course=$rows['CoId'];
		$sel_branch=$rows['BrId'];
		$EmId=$rows['EmId'];
		$sel_subject=$rows['EsId'];
		$sel_center=$rows['CntId'];
		$sel_role=$rows['RoleId'];
		$sel_teacher=$rows['TeId'];
		$start_date=$rows['FromDate'];
		$end_date=$rows['ToDate'];
		
	}
}*/
$sql="select * from CtAppointTh where SnNo='$sel_session' and CntId='$sel_center' and RoleId='$sel_role'";
$res=fexecute($sql);
$info=farray_fetch($res);
$start_date=$info['FromDate'];
$end_date=$info['ToDate'];
$semdate=$info['sem_date'];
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
	width: 1000px;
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
</style>
<script type="text/javascript">
function save() 
{
	var html_elements = ['sel_session','sel_center','sel_role','sdate','edate','semdate'];
	var html_captions = ['Session','Center','Role','From Date','To Date','Seminar Date'];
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
	
	document.appoint_letter.action="appoint_letter_th_save.php";
	return true;
}
function updatedata()
{
	document.appoint_letter.action="appoint_letter_th_save.php?mode=edit&id=<? echo $auto_id; ?>";
	return true;
}

function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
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
<body onload="changeHashOnLoad();">
<form name="appoint_letter" id="appoint_letter" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Generate Appointment Letter For Theory Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=100/7; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
					<td width="<? echo $width; ?>%" <?echo $style;?>> 
					<? select_session("1","0","","form-control input-sm",$disabled); ?>
					</td>
		
					<!-- <td width="<? //echo $width; ?>%" <?//echo $style;?>>
						<label>Course </label>
					<? //$sql="select CfCoId, CoName from Courses  where CoCode IN (select i.CoCode from icrregnforms as i join ExamForms as e where e.EfRgId=i.RgNo and e.CFCentTh)";
						//sel_property("sel_course",$sql,"CfCoId","CoName",$m_sel_course,'1','1',$size,"form-control input-sm");
					?>
					</td>
					<td width="<? //echo $width; ?>%" <?//echo $style;?>>
					 <? //select_branch("1","","","form-control input-sm",$disabled); ?>
					</td>
					<td width="<?// echo $width; ?>%" <?//echo $style;?>>
					 <? //select_exam("1","","","form-control input-sm",$disabled); ?>
					</td> -->

					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<? select_center("1","0","","form-control input-sm",$disabled,"  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH')"); ?>
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>> 
					<? select_role("1","0","","form-control input-sm",$disabled," where role_type='EXSQUAD'"); ?>
					</td>
					<!-- <td width="<? //echo $width; ?>%" <?//echo $style;?>> 
					<? //select_teacher("1","0","","form-control input-sm",$disabled," where TId IN ( select TeId from ". TABLE_ASSIGN_ROLE ." where Centre_type='TH' and RoleId='$sel_role')"); ?>
					</td> -->
					<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>From Date</label>
							<input type="date" name="sdate" min="<? echo $todays_date; ?>" id="sdate" value="<? echo $start_date; ?>" class="form-control input-sm">
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>To Date</label>
							<input type="date" name="edate" min="<? echo $todays_date; ?>" id="edate" value="<? echo $end_date; ?>" class="form-control input-sm">
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Seminar Date</label>
							<input type="date" name="semdate" min="<? echo $todays_date; ?>" id="semdate" value="<? echo $semdate; ?>" class="form-control input-sm">
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>> 
						<div style="margin-top:22px;">
						<?php if($m_mode=="edit"){ ?>
						<button type="submit" class="btn btn-primary btn-xs" onclick="return updatedata()" name="update">Update</button>
						<?} else {?>   
						<button class="btn btn-primary btn-xs" type="submit" name="btn_save" onclick="return save()">Save</button>
						<?}?>	
							<a href="univ_home.php"><input class="btn btn-danger btn-xs" type="button" name="btn_back" value="Back"/></a>
						</div>
					</td>
				</tr>
			</table>
		</div>
		</div>
	</div>
</div>
<? //if($sel_session!="" and $sel_course!="" and $sel_branch!="" and $EmId!="" and $sel_center!="" and $sel_role!="" and $sel_teacher!=""){ ?>
	<div class="col-md-10 col-md-offset-1">
		<div class="row">
			<?
			$m_query="select * from ". TABLE_APPOINT_TH." where SnNo='$sel_session' and CntId='$sel_center' and RoleId='$sel_role'"; 
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_te_id[]=$info['TeId'];
					} 

			?>
			<div class="wrap">
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="06%" style="padding-left:10px;">Sn.No.</th>
					<th width="25%" style="padding-left:10px;">Name of Teacher</th>
					<th width="15%" style="padding-left:10px;">Role</th>
					<th width="10%" style="padding-left:10px;">From Date</th>
					<th width="10%" style="padding-left:10px;">To Date</th>
					<th width="10%" style="padding-left:10px;">Semester Date</th>
					<th width="12%" style="padding-left:10px;">Generate Pdf</th>
					<th width="15%" style="text-align:center;">Assign<br>
						<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
					</th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
				<?php
				$query="select * from ".TABLE_ASSIGN_ROLE." where Centre_type='TH' and RoleId='$sel_role' and CntId='$sel_center'";
				$result = fexecute($query);
				$m_count=0;
				while($rows=farray_fetch($result))
				{
					//$auto_id=$rows['id'];
					//$t_role=$rows['RoleId'];
					$FullName=$rows['FullName'];
					//$role_name=get_val("select role_description from ". TABLE_ROLEMASTER ." where role_id='$t_role' ","role_description");
					$TeId = $rows['TeId'];
					$role_name=get_val("select role_description from ".
						TABLE_ROLEMASTER." where role_id='$sel_role'","role_description");
					$FullName =get_val("select TId,FullName from " . TABLE_TPROFILE . " where TId='$TeId'","FullName");
					$FromDate =get_val("select FromDate from ". TABLE_APPOINT_TH." where TeId='$TeId'","FromDate");
					$ToDate =get_val("select ToDate from ". TABLE_APPOINT_TH." where TeId='$TeId'","ToDate");
					$sem_date =get_val("select sem_date from ". TABLE_APPOINT_TH." where TeId='$TeId'","sem_date");
					$m_count++; ?>
					<tr>
						<td width="06%" style="padding-left:10px;"><?php echo $m_count; ?></td>
						<td width="25%" style="padding-left:10px;"><?php echo $FullName; ?></td>
						<td width="15%" style="padding-left:10px;"><?php echo $role_name; ?></td>
						<?  
						     if($FromDate=='')
							 {
								 $new_start_date='Date Not Assigned';
							 }
							 else 
							 {
							 $new_start_date=date("d/m/Y", strtotime($FromDate));
							 }
							  if($ToDate=='')
							 {
								 $new_end_date='Date Not Assigned';
							 }
							 else 
							 {
								$new_end_date=date("d/m/Y", strtotime($ToDate)); 
							 }
							 
							  if($sem_date=='')
							 {
								 $new_sem_date='Date Not Assigned';
							 }
							 else 
							 {
								$new_sem_date=date("d/m/Y", strtotime($sem_date));
							 }
							 
							
						?>	
						
						<td width="10%" style="padding-left:10px;"><? echo $new_start_date; ?></td>
						<td width="10%" style="padding-left:10px;"><? echo $new_end_date; ?></td>
						<td width="10%" style="padding-left:10px;"><? echo $new_sem_date; ?></td>
						<td width="12%" style="padding-left:10px;">
						<a href="letter_appointment_th.php?id=<? echo $TeId;?>" target="_blank">generatepdf</a>
						</td>
						<td width="15%" style="text-align:center;">
							<input type="checkbox" name="assign[]" value="<?php echo $TeId;?>"<?php if (in_array ($TeId,$old_te_id)){ echo "checked"; }?>/>
								<input type="hidden" name="atid_arr[]" value="<?php echo $TeId;?>">
								
						</td>
					</tr>
				<?php } ?>
				</table>
			</div>
		</div>
		</div>
	</div>
<? //} ?>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>