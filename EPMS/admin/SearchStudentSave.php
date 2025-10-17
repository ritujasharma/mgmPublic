<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
// print_r($_POST);

$del_id=$_REQUEST['del_id'];


if ($_REQUEST['spcl_value'] == 'AllowEdit')
{
	$del_id=explode('|',base64_decode($del_id) );
	// print_r($del_id);
	$StuId=$del_id[1];
	$GetPayStatus=$del_id[2];
	$GetPayStatusPR=$del_id[3];
	$StuWrkFlwMode=$del_id[4];
	$StuUniqId=$del_id[5];
	$EntryStat=$del_id[6];
	$StuStat=$del_id[7];
	if($StuStat=='1' and $GetPayStatus != 1 and  $GetPayStatusPR != 1 )
	{
		$WrkFlwPId=get_val("SELECT WrkFlwPId FROM `CtWrkFlwProcess` WHERE `WrkFlwId`='$StuWrkFlwMode' and WrkFlwOrder='1' and WrkFlwStatus='F'","WrkFlwPId");
		if($WrkFlwPId!=$EntryStat)
		{
			$UpdaPersonal="Update TabStuPersonal set EntryStat='$WrkFlwPId' where StuId='$StuId' and StuUniqId='$StuUniqId' and $StuStat='1' limit 1";
			$ResPersonal=fexecute($UpdaPersonal);
			if($ResPersonal)
			{
				new_alert('fa fa-sucess', 'sucess', 'Application Unlocked Successfully..!', 'green', 'close','','','');exit();
			}
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Application is Already Unlocked..!', 'Red', 'close','','','');exit();
		}
		
	}
	elseif($StuStat=='1' and $GetPayStatus == 1)
	{
		$UpdaPersonal="Update TabStuPersonal set EntryStat='-22' where StuId='$StuId' and StuUniqId='$StuUniqId' and $StuStat='1' limit 1";
		$ResPersonal=fexecute($UpdaPersonal);
		if($ResPersonal)
		{
			new_alert('fa fa-sucess', 'sucess', 'Document Tab Unlocked Successfully..!', 'green', 'close','','','');exit();
		}
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Try Again..!', 'Red', 'close','','','');exit();
	}
}

if ($_REQUEST['spcl_value'] == 'viewForm')
{
	if($StudentData=='')
 	{
	 	new_alert('fa fa-warning', 'WARNING', 'Please Enter Email Id, Mobile No., User Name..!', 'Red', 'close','','','');
		exit();
	}
	else
	{
		include 'SearchStudentTbl.php';
	}
} // if Request