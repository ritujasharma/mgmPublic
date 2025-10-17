<?php
$ShowHeader=1;
require("../shared/shared_files.php");

$sem_date=$_REQUEST['sem_date'];
$from_date=$_REQUEST['from_date'];
$to_date=$_REQUEST['to_date'];
$start_time=$_REQUEST['start_time'];
$m_mode=$_REQUEST['mode'];
$id=$_REQUEST['id'];
if ($m_mode=='edit') 
{
	$sql="select * from ".TABLE_ASSIGN_ROLE ." where TeId='$id' and Centre_type='CAP'";
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{
		//$id=$data['id'];
		$sel_session=$data['SnNo'];
		$m_sel_session=$sel_session;
		$sel_role=$data['RoleId'];
		$sem_date=$data['sem_date'];
		$sel_capcenter=$data['CntId'];
		$from_date=$data['from_date'];
		$to_date=$data['to_date'];
		$sel_division=$data['Div_id'];
		$sel_district=$data['Dis_id'];
		$start_time=$data['sem_time'];
		$ExmId=$data['ExmId'];
	}
	
}

?>

<!DOCTYPE html>
<html>
<head>
	<script type="text/javascript" src="../js/jquery.min.js"></script>
	<script type="text/javascript" src="../js/datetimepicker.js"></script>
	<link rel="stylesheet" type="text/css" href="../css/daterangepicker1.css" />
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
    height: 350px;
    overflow-y: auto;
}
label {}
</style>
<script type="text/javascript">
function save() 
{
	var html_elements = ['sel_session','ExmId','sem_date','start_time','sel_division','sel_district','sel_capcenter','sel_role','from_date','to_date'];
	var html_captions = ['Session','Exam','Seminar Date','Select Time','Division','District','sel_capcenter','Role','Correct Date From','Correct Date To'];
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
	document.assign_role_cap.action="assign_cap_role_save.php";
	return true;
}
function update() 
{
	document.assign_role_cap.action="assign_cap_role_save.php?mode=edit&id=<? echo $id;?>";
	return true;
}

function remark1()
{
	document.assign_role_cap.action="assign_cap_remark.php";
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
function validation()
{
	var len=document.querySelectorAll('input[type="checkbox"]:checked').length;
	if(len > 1)
	{
		alert("Only One Teacher Can Be Assigned...!");
		return false;
	}
}
</script>
</head>
<body>
<form name="assign_role_cap" id="assign_role_cap" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Appointment of CAP Custodian</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12 form-group">
					<div class="col-md-2">
					<? select_session("1","0","","form-control input-sm",$disabled); ?>
					</div>
					<div class="col-md-4">
					<?	select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick)?>
					</div>
					<div class="col-md-2">
					<label>Seminar Date</label>
					<? 
					
					if($sel_role=='R11' or $sel_role=='R12' or $sel_role=='R45')
					{
						$sem_date1=get_val("select sem_date from CtAssignRole where RoleId in('R11','R12') and ExmId='$ExmId' and CntId='$sel_capcenter' and Batch='1'","sem_date");
						if($sem_date=="" or $sem_date1!="")
						{
							$sem_date=get_val("select sem_date from CtAssignRole where RoleId in('R11','R12') and ExmId='$ExmId' and CntId='$sel_capcenter' and Batch='1'","sem_date");
						}
					}
					?>
					
					<input type="date" name="sem_date" id="sem_date" class="form-control input-sm" value="<? echo $sem_date; ?>">
					</div>
					<div class="col-md-2">
					<label>Time</label>
					<?
					if($sel_role=='R11' or $sel_role=='R12' or $sel_role=='R45')
					{
						$start_time1=get_val("select sem_time from CtAssignRole where RoleId in('R11','R12') and ExmId='$ExmId' and Batch='1' ","sem_time");
						if($start_time=="" or $start_time1!="")
						{
							$start_time=get_val("select sem_time from CtAssignRole where RoleId in('R11','R12') and ExmId='$ExmId' and Batch='1'","sem_time");
						}
					}
					?>
					<input type="text" id="start_time" name="start_time" value="<? echo $start_time;?>" class="form-control input-sm">
					</div>
					<div class="col-md-2">
					<? select_division("1","0","","form-control input-sm",$disabled); ?>
					</div>
				</div>
				<div class="col-md-12 form-group">
					<div class="col-md-2">
					<? select_district("1","0","","form-control input-sm",$disabled); ?>
					</div>
					<div class="col-md-2">
					<?select_capcenter("1","0","","form-control input-sm",$disabled," where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='CAP' and `Dis_id`='$sel_district')");
					 ?>
					</div>
					<div class="col-md-2">
					<? select_role("1","0","","form-control input-sm",$disabled,"where role_type='CAP'"); ?>
					</div>
					<div class="col-md-2">
					<label>Date From</label>
						<input type="date" name="from_date" class="form-control input-sm" value="<? echo $from_date; ?>">
					</div>
					<div class="col-md-2">
					<label>Date To</label>
						<input type="date" name="to_date" class="form-control input-sm" value="<? echo $to_date; ?>">
					</div>
					<div class="col-md-2">
						<div style="margin-top:26px;">
					<? if($m_mode!='edit'){ ?>
						<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()" title="Click here to assign...!" >Save</button>
					<?} else { ?>
					<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return update()" title="Click here to assign...!" >Update</button>
					<? } ?>
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
					</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?if($m_sel_session!="" and $sel_division!="" and $sel_district!="" and $sel_capcenter!="" and $sel_role!=""){?>
	<div class="col-md-10 col-md-offset-1">
		<div class="row">
				<?php
					$m_query="select * from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and CntId='$sel_capcenter' and Centre_type='CAP' and RoleId='$sel_role' and Batch='1'"; 
					$res = fexecute($m_query);
					while($info=farray_fetch($res))
					{
						$old_te_id[]=$info['TeId'];
					} 

					$query1="select TeId from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and CntId='$sel_capcenter' and RoleId!='' and CgId='-1' and Centre_type='CAP' and Batch='1'"; 
					$res1 = fexecute($query1);
					while($info1=farray_fetch($res1))
					{
						$all_te_id[]=$info1['TeId'];
					}
				?>
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px; width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="07%" style="padding-left:10px;">No.</th>
						<th width="40%" style="padding-left:10px;">Name of Teacher</th>
						<th width="20%" style="padding-left:10px;">Mobile</th>
						<th width="20%" style="padding-left:10px;">Email</th>
						<th width="13%" style="text-align:center;">Assign<br>
							<!-- <input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" /> -->
						</th>
					</tr>
				</table>
				<div class="inner_table">
					<table class="table mytable table-hover table-bordered table-inverse" style="width: 100%;">
					<?php
					$count=get_val("select count(*) as cnt from CtAssignRole where RoleId='$sel_role' and CntId='$sel_capcenter' and SnNo='$sel_session' and ExmId='$ExmId' and Batch='1' limit 1","cnt");

					if ($m_mode=='edit') 
					{
						$query="select TId,FullName,Mobile,MiddleName,LastName,EmailID from " . TABLE_TPROFILE . " where TId='$id' ";
					}elseif ($count=='0') 
					{
						if ($sel_role=='R11' or $sel_role=='R12' or $sel_role=='R45' or $sel_role=='R46' or $sel_role=='R47') 
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID from " . TABLE_TPROFILE . " where CgId='$sel_capcenter' and TId not in ( '" . implode($all_te_id, "', '") . "')";
						}
					}
					/*elseif($sel_role=='R11' or $sel_role=='R12'){
						$query="select TId,FullName,Mobile,EmailID from " . TABLE_TPROFILE . " where CgCode='$cap_center_code' and TId not in ( '" . implode($all_te_id, "', '") . "')";
					}*/
					$result = fexecute($query);
					$cnt=fnum_rows($result);
					$m_count=0;
					while($rows=farray_fetch($result))
					{
						$m_id = $rows['TId'];
						$m_name = $rows['FullName'];
						$MiddleName = $rows['MiddleName'];
						$LastName = $rows['LastName'];
						$mobile = $rows['Mobile'];
						$email = $rows['EmailID'];
						$cap_center_code = $rows['CgCode'];
						$t_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgCode='$cap_center_code'","CgName");
						$m_count++; 
						$count=get_val("select count(*) as cnt from CtAssignRole where TeId='$m_id' and Div_id='$sel_division' and Dis_id='$sel_district' and SnNo='$sel_session' and ExmId='$ExmId' and CntId='$sel_capcenter' and centre_type='CAP' and Batch='1'","cnt"); 
						
						$disabled="";
						if ($count>0)
						{
							$disabled="disabled";
							?>
							<input type="hidden" name="disabled_arr[]" value="<? echo $m_id; ?>">
						<?	}
						?>

						<tr>
							<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<!-- <?if($t_name!=""){?>
								<td width="43%" style="padding-left:10px;"><?php echo $t_name; ?></td>	<?}?> -->
							<td width="40%" style="padding-left:10px;"><?php echo $m_name." ".$MiddleName." ".$LastName; ?></td>
							<td width="20%" style="padding-left:10px;"><?php echo $mobile; ?></td>
							<td width="20%" style="padding-left:10px;"><?php echo $email; ?></td>
							<td width="13%" style="text-align:center;">
								<input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$old_te_id)){ echo "checked"; }?> <? echo $disabled;?> onClick="return validation();" />
							</td>
						</tr>
					<? }
						flush();
						ob_flush();?>
					</table>
					<?if($cnt==0){
						$role=get_val("select role_description from RoleMaster where role_type='CAP' and role_id='$sel_role' ","role_description");
						?>
					<div style="text-align:center; color:red; margin-top:20px;">
						<b>No Records Found. OR <? echo $role; ?> Allready Assigned ..!</b>
					</div>
				<? }?>
				</div>
			</div>
		</div>
	</div>
<? } if ($sel_session!="" and $ExmId!="" and $m_mode!='edit') {?>

<div class="container-fluid">
<div class="col-md-12">
	<h4>All Center Details</h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="7%" style="padding-left:10px;">CAP Center No</th>
						<th width="7%" style="padding-left:10px;">College Code</th>
						<th width="11%" style="padding-left:10px;">CAP Center Name</th>
						<th width="7%" style="padding-left:10px;">Role</th>
						<th width="9%" style="text-align:center;">Name Of Teacher
						</th>
						<th width="9%" style="text-align:center;">Mobile</th>
						<th width="9%" style="text-align:center;">Email</th>
						<th width="5%" style="text-align:center;">Seminar Date</th>
						<th width="5%" style="text-align:center;">From Date</th>
						<th width="5%" style="text-align:center;">To Date</th>
						<th width="9%" style="text-align:center;">Verify</th>
						<th width="9%" style="text-align:center;">Action</th>
						<th width="9%" style="text-align:center;">Genrate PDF</th>
						<th>Accept Status</th>
						<th>Accept or Reject By Admin</th>
						<th>Remark </th>
					</tr>
				
					<?
					$query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='CAP' and ExmId='$ExmId' and SnNo='$sel_session' and RoleId='$sel_role' and Batch='1'";
					$res=fexecute($query);
					while ($data=farray_fetch($res)) 
					{
						$id=$data['id'];
						$TeId = $data['TeId'];
						$session=$data['SnNo'];
						$Centre_type=$data['Centre_type'];
						$RoleId=$data['RoleId'];
						$role=get_val("select role_description from RoleMaster where role_type='CAP' and role_id='$RoleId' ","role_description");
						$TeId=$data['TeId'];
						$SqlTech="select FullName,MiddleName,LastName,Mobile,EmailID from " . TABLE_TPROFILE ." where TId='$TeId'";
						$ResTech=fexecute($SqlTech);
						$TecData=farray_fetch($ResTech);
						extract($TecData);
						$t_name=$FullName;
						$t_mono=$Mobile;
						$t_email=$EmailID;
						
						$CntId=$data['CntId'];
						$cap_sr_no=get_val("select cap_sr_no from CtAssiColgThEx where CgId='$CntId' and SnNo='$sel_session' and ExmId='$ExmId' and Centre_type='CAP' limit 1","cap_sr_no");
						if($cap_sr_no=='0'){$cap_sr_no=""; }
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CntId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CntId'","CgName");
						//$count=get_val("select count(*) as num from ". TABLE_ASSIGN_STU ." where CenterId='$sel_capcenter'","num");
						$stu_count=$data['No_of_students'];
						$sem_d=$data['sem_date'];
						$sem_date = date("d/m/Y", strtotime($sem_d));
						$from_d=$data['from_date'];
						$from_date = date("d/m/Y", strtotime($from_d));
						$to_d=$data['to_date'];
						$to_date = date("d/m/Y", strtotime($to_d));
						$AcptStat=$data['AcptStat'];
						$SentDate=$data['SentDate'];
						$Remark=$data['Remark'];
						
				 ?>
						<tr>
							<td width="7%" style="padding-left:10px;"><? echo $cap_sr_no;?></td>
							<td width="7%" style="padding-left:10px;"><? echo $center_code;?></td>
							<td width="11%" style="padding-left:10px;"><? echo $center_name;?></td>
							<td width="7%" style="padding-left:10px;"><? echo $role;?></td>
							<td width="9%" style="padding-left: 10px;"><? echo $t_name." ".$MiddleName." ".$LastName; ?></td>
							<td width="9%" style="padding-left: 10px;"><? echo $t_mono; ?></td>
							<td width="9%" style="padding-left: 10px;"><? echo $t_email; ?></td>
							<td width="5%" style="padding-left: 10px;"><? echo $sem_date; ?></td>
							<td width="5%" style="padding-left: 10px;"><? echo $from_date; ?></td>
							<td width="5%" style="padding-left: 10px;"><? echo $to_date; ?></td>
							<td width="9%" style="padding-left:10px; text-align: center;">
								<a href="sent_mail_cap.php?id=<? echo $TeId;?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>" class="btn btn-success btn-xs">Verify</a><br>
								<? if($SentDate!=''){?><span style="color:red;">Mail Sent</span><? }?></td>
							<td width="9%"><a href="assign_cap_role.php?mode=edit&id=<? echo $TeId; ?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>" class="btn btn-success btn-xs">Edit</a> &nbsp;&nbsp;<a href="assign_cap_role_save.php?mode=delete&id=<? echo $TeId; ?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to delete ?')">Delete</a></td>
							<td width="9%" style="text-align: center;">
								<? //if ($AcptStat!='N') FOR accept status 
								//{ ?>
								<a href="letter_appointment_cap.php?id=<? echo $TeId;?>&ExmId=<?echo $ExmId;?>&sel_session=<?echo $m_sel_session;?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>&nbsp;&nbsp;
								<? //}?>
							</td>
							<td><? if($AcptStat=='Y'){ echo "Accepted";}elseif($AcptStat=='N'){ echo "Rejectd";} ?></td>
							<td><? if($SentDate!=''){?>
								<a href="assign_cap_remark.php?mode=accept&id=<? echo $TeId; ?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>" class="btn btn-primary btn-xs" onclick="return confirm('Do You want to Acccept The Request ?')">Acccept</a>
								<a href="assign_cap_remark.php?mode=reject&id=<? echo $TeId; ?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Do You want to Reject The Request ?')" >Reject</a>
							<? } ?>
							</td>
							<td><!--<input type="text" name="remark_<? //echo $TeId; ?>" id="remark" value="">-->
							<input type="text" name="remark[]" id="remark" value="">
							<span><? echo $Remark;?></span> <input type="hidden" name="Tid[]" id="TId[]" value="<? echo $TeId;?>"> </td>
						</tr>
						
						<? } ?>
						<tr>
							<td colspan="15" align="center"><a href="assign_cap_role_print.php?SnNo=<?echo $m_sel_session?>&ExmId=<?echo $ExmId?>&role=<?echo $sel_role?>" target="_blank" class="btn btn-success btn-sm">Print</a>
								<input type="submit" name="remark_save" value="Remark Save" class="btn btn-primary btn-sm" onclick="return remark1();" >
							</td>
						</tr>
						<input type="hidden" name="m_view" value="<? echo $m_view; ?>">
						<input type="hidden" name="m_mode" value="<? echo $m_mode; ?>">
					</table>
				</div><br><br>
			</div>
		</div>
	</div>
</div><? } ?>
</form>
<link rel="stylesheet" href="../css/jquery.timepicker.min.css">
<script src="../js/jquery.timepicker.min.js"></script>
<script type="text/javascript">
$("#start_time").timepicker();
</script>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>