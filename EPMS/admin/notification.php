<?
session_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
date_default_timezone_set('Asia/Kolkata');
$CgCode=$_SESSION['CgCode'];
$teach_login=$_SESSION['troleid'];
$TId=$_SESSION['TId'];
$ArrOfAutoId=$_REQUEST['ArrOfAutoId'];
$GetTeacherData="select FullName as t_name,MiddleName,LastName from " . TABLE_TPROFILE ." where TId='$TId'";
$ResTe=fexecute($GetTeacherData);
$TData=farray_fetch($ResTe);
extract($TData);
$role=get_val("select RoleId from CtAssignRole where TeId='$TId' and Batch='1' order by id desc limit 1","RoleId");
if($role=='R11' or $role=='R12' or $role=='R45' or $role=='R46' or $role=='R47') // For Cap Custodian
{

	$sent_date=get_val("select SentDate from CtAssignRole where TeId='$TId' and Centre_type='CAP' and Batch='1' limit 1","SentDate");
	$role_name=get_val("select role_description from RoleMaster where role_id='$role' and role_type='CAP'","role_description");
	$acpt_status=get_val("select AcptStat from CtAssignRole where TeId='$TId' and Centre_type='CAP' and Batch='1' limit 1","AcptStat");
	if($acpt_status!='N')
	{
	$link="<a href='letter_appointment_cap.php?id=$TId&Tlog=Tlog' target='_blank'>Click Here For Order</a>";
	$link2="letter_appointment_cap.php";
	}
	$CapCond=" and Centre_type='CAP'";
	?><script type="text/javascript">$("#AllDetails").show(); </script> <?
}
elseif($role=='R5' or $role=='R6' or $role=='R7' or $role=='R15' or $role=='R16' or $role=='R17' or $role=='R18' or $role=='R19' or $role=='R20' or $roleid=='R50' or $roleid=='R44' or $roleid=='R47' or $roleid=='R46' or $roleid=='R49' or $roleid=='R53' or $roleid=='R45' or $roleid=='R48' or $roleid=='R52')
{
	$sent_date=get_val("select SentDate from CtAssignRole where TeId='$TId' and Centre_type='TH' and Batch='1' limit 1 ","SentDate");
	$acpt_status=get_val("select AcptStat from CtAssignRole where TeId='$TId' and Centre_type='TH' and Batch='1' limit 1","AcptStat");
	$role_name=get_val("select role_description from RoleMaster where role_id='$role' and role_type='EXSQUAD'","role_description");
	if($acpt_status!='N')
	{
	$link1="<a href='letter_appointment_th.php?id=$TId&Tlog=Tlog' target='_blank'>Click Here For Order</a>";
	$link2="letter_appointment_th.php";
	
	}
	$CapCond=" and Centre_type='TH'";
}
else
{
	$CapCond=" and Centre_type='TH'";
}

//$acpt_status=get_val("select AcptStat from CtAssignRole where TeId='$TId'","AcptStat");
$disabled="disabled";
if (PARAM_CONFIG_MODE=='KIMS_KARAD') 
{
	$sent_date=get_val("select SentMailDate from TeacherApprovalDetails where TeId='$TId' and EntryStat='1' order by Id desc limit 1 ","SentMailDate");
	$acpt_status=get_val("select AcptStat from TeacherApprovalDetails where TeId='$TId' and EntryStat='1' order by Id desc limit 1 ","AcptStat");
	$teachertaughtsubsql="select CfExamId,CfCoId,CfSubId from teachertaughtsub where TeacherId='$TId' and ApproveStat='COE' order by Id desc limit 1";
	$ResTaught=fexecute($teachertaughtsubsql);
	$TechData=farray_fetch($ResTaught);
	extract($TechData);
	$CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId' and CoStat='1' limit 1","CoName");
	$SubName=get_val("select EsName from CtAcadSub where Id='$CfSubId' and IsActive='1' limit 1","EsName");
	$ExamName=get_val("select EmName from Exams where EmId='$CfExamId' and EntryStat='1' limit 1","EmName");
	$link1="<a href='letter_appointment_th_kims.php?id=$TId&Tlog=Tlog' target='_blank'>Click Here For Order</a>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style type="text/css">
  	.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 5px;
	font-size:14px!important;
	}
	/*.wrap table {
		width: 600px;
	}*/
	table tr td {
	    border: 1px solid #eee;
		font-size:12px!important;
	}
	table.head tr td {
	    background: #eee;
	}
  </style>
</head>
<body>
 
<div class="container">
	<form name="noti" method="post">
    <div class="panel panel-default">
		<div class="panel-heading"><b>Notification Of Theroy / Cap Assignment</b><span style="float:right">Welcome <b><? echo $t_name." ".$MiddleName." ".$LastName;?></span></b></div>
		<?if($role=='R11' or $role=='R12' or $role=='R45' or PARAM_CONFIG_MODE=='KIMS_KARAD') // For Cap Custodian
{?>
		<div class="panel-body">
		<? if($sent_date) {?>
			<p><h5>You are appointed as<?if (PARAM_CONFIG_MODE=='KIMS_KARAD') {?> Examiner For <? echo $CourseName." ".$ExamName." ".$SubName; }else{ echo $role_name;}?> . </h5>
			<?
				if($role=='R11' or $role=='R12' or $role=='R45' or $role=='R46' or $role=='R47')
				{
					echo $link;
				}
				else{
					echo $link1;
				}
			?></p> 
			<? 
				if($acpt_status=='Y'){ ?> <p style="color:red;"> Your Status is Accepted..!</p><? }elseif($acpt_status=='N'){?><p style="color:red;"> Your Status is Rejected..!</p><?}
				if($acpt_status=="")
				{
				?>
				<button type="submit" name="accept" class="btn btn-primary btn-sm" onclick="return confirm('Do You want to Acccept The Request ?')">ACCEPT</button>
				<button type="submit" name="reject" class="btn btn-danger btn-sm" onclick="return confirm('Do You want to Reject The Request ?')" >REJECT</button>
			<?	}elseif($acpt_status=='Y'){		
			?>
				<button type="submit" name="accept" class="btn btn-primary btn-sm" onclick="return confirm('Do You want to Acccept The Request ?')" >ACCEPT</button>
				<button type="submit" name="reject" class="btn btn-danger btn-sm" disabled="<?echo $disabled; ?>">REJECT</button>
			<? }elseif($acpt_status=='N'){?>
			<button type="submit" name="accept" class="btn btn-primary btn-sm" disabled="<?echo $disabled; ?>">ACCEPT</button>
			<button type="submit" name="reject" class="btn btn-danger btn-sm" onclick="return confirm('Do You want to Reject The Request ?')" >REJECT</button>
		<? } 
		}else{?>
			<p style="color: red;font-size: 13px;">Notification Not found..!</p>
			<?} ?>
		</div>
		<?}else
		{?>
    </div>
     <?if (PARAM_CONFIG_MODE!='KIMS_KARAD') 
     {?>
    <div class="container-fluid" id="AllDetails" >
    	<div class="panel panel-default">
			<div class="panel-heading"><strong>All Appointment Details</strong></div>
			<div class="panel-body">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th>Sr.No</th>
						<th>Name of Examination</th>
						<th>Appointed as (Role)</th>
						<th>Order Details</th>
						<th>Status</th>
					</tr>
				<?
					
					$SqlAll="select * from CtAssignRole where TeId='$TId' and Batch='1' and SentDate!='' $CapCond order by id desc";
					$ResAll=fexecute($SqlAll);$SrNo=0;
					while ($AllData=farray_fetch($ResAll)) 
					{
						extract($AllData);
						$getsinglerec="select RoleId,AcptStat,SentDate from CtAssignRole where id='$id'";
						$ressingle=fexecute($getsinglerec);
						$singdata=farray_fetch($ressingle);
						$AcptStat=$singdata['AcptStat'];
						$SentDate=$singdata['SentDate'];
						$Remark=$singdata['Remark'];
						$role=$singdata['RoleId'];	
						$role_name=get_val("select role_description from RoleMaster where role_id='$role' and role_type='EXSQUAD'","role_description");
						$ExmName=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' and ExmStat='1' limit 1","ExmFullName");
						?>
						<tr>
							<td><?echo ++$SrNo;?></td>
							<td><?echo $ExmName;?></td>
							<td><?echo $role_name;?></td>
							<td><a href='letter_appointment_th.php?id=<? echo $TId;?>&sel_session=<?echo $SnNo;?>&ExmId=<?echo $ExmId;?>&AutoId=<?echo $id;?>' target='_blank'>Click Here For Order</a></td>
							<td>
								<?if($AcptStat==''){ ?>
								<select name="TStatus_<?echo $id;?>">
									<option value="">Select</option>
									<option value="Y" <?if ($AcptStat=='Y') {echo "selected";}?> >Accept</option>
									<option value="N" <?if ($AcptStat=='N') {echo "selected";}?>>Reject</option>
								</select>
								<?}elseif($AcptStat=='Y'){?> <p style="color:red;"> Your Status is Accepted..!</p><?}elseif($AcptStat=='N'){?> <p style="color:red;"> Your Status is Rejected..!</p><?}?> 
							</td>
							<input type="hidden" name="ArrOfAutoId[]" value="<?echo $id;?>">
						</tr>
						<?
					}
					if ($SrNo==0) 
					{?>
					<tr>
						<td colspan="4">
						<p style="color: red;font-size: 13px;">Notification Not found..!</p>
						</td>
					</tr>
				<?	}
				?>
				</table>

			</div>
		</div>
    </div>
    <div>
    	<button type="submit" name="SaveSt" class="btn btn-primary btn-sm">Save Status</button>
    </div>
    <?} 
}?>
	</form>
	<?

		if (isset($_POST['SaveSt'])) 
		{
			
			foreach ($ArrOfAutoId as $key => $value) 
			{
				$StatusT=$_REQUEST['TStatus_'.$value];
				if ($StatusT=='') 
				{
					alert_sucess("notification.php","Please Select Status..!");
					exit();
				}

				$sql="UPDATE CtAssignRole SET AcptStat='$StatusT' where id='$value' and Batch='1'";
				$res=fexecute($sql);
			}
			if($res)
			{
				alert_sucess("notification.php","Status Saved Successfully..!");
				exit();
			}
			else
			{
				alert_sucess("notification.php","Failed To Save Status..!");
				exit();
			}
		}

		if (isset($_POST['accept'])) 
		{
			if (PARAM_CONFIG_MODE=='KIMS_KARAD')
			{
				$sql="UPDATE TeacherApprovalDetails SET AcptStat='Y' where TeId='$TId' and EntryStat='1'";
			}
			else
			{ 
				$sql="UPDATE CtAssignRole SET AcptStat='Y' where TeId='$TId' and Batch='1' $CapCond ";
			}
			$res=fexecute($sql);
			if($res)
			{
				alert_sucess("notification.php","Your Request For ".$role_name." has been accepted..!");
				exit();
			}
		}
		elseif(isset($_POST['reject']))
		{
			if (PARAM_CONFIG_MODE=='KIMS_KARAD')
			{
				$sql="UPDATE TeacherApprovalDetails SET AcptStat='N' where TeId='$TId' and EntryStat='1'";
			}
			else
			{
				$sql="UPDATE CtAssignRole SET AcptStat='N' where TeId='$TId' and Batch='1' $CapCond ";
			}
			$res=fexecute($sql);
			if($res)
			{
				alert_sucess("notification.php","Your Request For ".$role_name." has been rejected..!");
				exit();
			}
		}
		
	?>
</div>
<?php include ("../shared/footer.php");?>
</body>
</html>
