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
$login_id=$_SESSION['login_id'];
$CgCode=$_SESSION['CgCode'];
$teach_login=$_SESSION['troleid'];
$TId=$_SESSION['TId'];
$t_namesql="select FullName,MiddleName,LastName from " . TABLE_TPROFILE ." where TId='$TId'";
$ResT=fexecute($t_namesql);
$TData=farray_fetch($ResT);
extract($TData);
$t_name=$FullName;

$ctassignsql="select id,SentDate,CntId,RoleId,EntryUser,AcptStat from CtAssignRole where TeId='$TId' and Centre_type='PR' and Batch='1'";
$Resctas=fexecute($ctassignsql);
while($ctassdata=farray_fetch($Resctas))
{
	extract($ctassdata);
	$ArrOfId[]=$id;
	$ArrOfsent_date[]=$SentDate;
	$role=$RoleId;
	$ArrOfrole[]=$RoleId;
	$ArrOfacpt_status[]=$AcptStat;
	$ArrOfCgName[]=get_val("select CgName from Colleges where CgId='$CntId' limit 1","CgName");
	$CtRoleId=get_val("select role_id from CtLogin where login_id='$EntryUser' limit 1","role_id");
	if($role=='R8' or $role=='R10' or $role=='R9') // For Internal Examinar and Convenior 
	{
		$ArrOfrole_name[]=get_val("select role_description from RoleMaster where role_id='$role' and role_type='SUPRVSR'","role_description");
		if($AcptStat!='N')
		{
			$ArrOflink[]="<a href='letter_appointment_pr.php?id=$id&Tlog=Tlog' target='_blank'>Click Here For Order</a>";
		}
	}
	
}

//$acpt_status=get_val("select AcptStat from CtAssignRole where TeId='$TId' and Centre_type='PR'","AcptStat");
if (sizeof($ArrOfId)==0 or !empty($ArrOfacpt_status) or sizeof($ArrOfacpt_status)!=0 ) 
{
	$disabled="disabled";
}
else
{
	$disabled="";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style type="text/css">
  	tr td{font-size: 13px;}
  </style>
</head>
<body>
 
<div class="container">
	<form name="noti" method="post">
    <div class="panel panel-default">
		<div class="panel-heading"><b>Notification Of Practical Assignment</b><span style="float:right">Welcome <b><? echo $t_name." ".$MiddleName." ".$LastName;?></span></b></div>
		<div class="panel-body">
		<table class="table mytable table-hover table-bordered table-inverse">
			<tr>
				<th>Sr.No</th>
				<th>Description</th>
				<th>Link</th>
				<th>Status</th>
			</tr>
		
		<? 
	$Count=0;
	foreach ($ArrOfId as $Skey => $SId) 
	{
		
		if($ArrOfsent_date[$Skey]) 
		{
			?>
			<tr>
				<td><?echo ++$Count;?></td>
				<td><h5>You are appointed as <? echo $ArrOfrole_name[$Skey];?> . for <? echo $ArrOfCgName[$Skey];?></td>
				<td>
					<?
					if($ArrOfrole[$Skey]=='R8' or $ArrOfrole[$Skey]=='R10' or $ArrOfrole[$Skey]=='R9')
					{
						echo $ArrOflink[$Skey];
					}
					
					?>
				</td>

				<td>
					<?if($ArrOfacpt_status[$Skey]=='Y'){ ?> <p style="color:red;"> Your Status is Accepted <? if ($CtRoleId=='R2') { echo"By Admin"; } ?>..!</p><? }
					elseif($ArrOfacpt_status[$Skey]=='N'){?><p style="color:red;"> Your Status is Rejected <? if ($CtRoleId=='R2') { echo"By Admin"; } ?>..!</p><?}
					else{?>
					<select name="AcptRej_<?echo $SId;?>" required >
					<option value="">Select</option>
					<option value="Y">Accept</option>
					<option value="N">Reject</option>
					</select>
					<?}?>
				</td>
			</tr>
			<input type="hidden" name="HidAutoId[]" value="<?echo $SId;?>">
			<?
		}
			
	}
	
	?>
	</table>
	<button type="submit" name="Save" class="btn btn-primary btn-sm" <?echo $disabled; ?> >Save</button>
	</div>
</div>
	</form>
	<?
		
		$AcptDate=date("Y-m-d");
		if (isset($_POST['Save'])) 
		{
			$HidAutoId=$_REQUEST['HidAutoId'];
			if (sizeof($HidAutoId)==0) 
			{
				alert_sucess("NotificationPrac.php","Please Select Status..!");
				exit();
			}
			foreach ($HidAutoId as $Skey => $ShId) 
			{
				$StatusSave=$_REQUEST['AcptRej_'.$ShId];
				if ($StatusSave!='') 
				{
				
					$sql="UPDATE CtAssignRole SET AcptStat='$StatusSave',AcptDate='$AcptDate',EntryUser='$login_id' where id='$ShId' and Centre_type='PR' and Batch='1'";
					$res=fexecute($sql);
				}
				else
				{
					alert_sucess("NotificationPrac.php","Please Select Status..!");
					exit();
				}
			}
			if($res)
			{
				alert_sucess("NotificationPrac.php","Your Status Save Successfully..!");
				exit();
			}
		}
		elseif(isset($_POST['reject']))
		{
			$sql="UPDATE CtAssignRole SET AcptStat='N',AcptDate='$AcptDate',EntryUser='$login_id' where TeId='$TId' and Centre_type='PR'";
			$res=fexecute($sql);
			if($res)
			{
				alert_sucess("NotificationPrac.php","Your Request For ".$role_name." has been rejected..!");
				exit();
			}
		}
		
	?>
</div>
<?
if (in_array('Y', $ArrOfacpt_status)) 
{
?>
<div class="container">
	<div class="panel panel-default">
		<div class="panel-heading"><b>Schedule Batch For Practical Exam</b></div>
		<div class="panel-body">
			<table class="table mytable table-hover table-bordered table-inverse">
				<tr>
					<th>Sr.No</th>
					<th>Center Name</th>
					<th>Exam Name </th>
					<th>Subject Name </th>
					<th>Batch Name </th>
					<th>Batch Date </th>
				</tr>
				<?	
				$GetTechData="select * from CtScheduleBatch where TId='$TId' and EntryStat='1' order by id desc";
				$ResGetTech=fexecute($GetTechData);$count=0;
				while ($GetData=farray_fetch($ResGetTech)) 
				{
					extract($GetData);
					$CgName=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CentreId'","CgName");
					$EmName=get_val("select EmName from Exams where EmId='$EmId'","EmName");
					$EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
					
				?>
				<tr>
					<td><?echo ++$count; ?></td>
					<td><? echo $CgName; ?></td>
					<td><? echo $EmName; ?></td>
					<td><? echo $EsName; ?></td>
					<td><? echo $Batch; ?></td>
					<td><? echo date("d-m-Y", strtotime($Date)); ?></td>
				</tr>
			<?  }?>
			</table>
		</div>
	</div>
</div>
<?php 
}
include ("../shared/footer.php");?>
</body>
</html>
