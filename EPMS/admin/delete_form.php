<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");

$FormNo=base64_decode($_REQUEST['HidFormNo']);
$MobileOtp=$_REQUEST['MobileOtp'];
//$UniqId=$_REQUEST['UniqId'];
$CgCode=$_SESSION['CgCode'];



$sql="select CoCode,BatchNo,EMail,MobileOtp,uniq_id from icrregnforms where FormNo='$FormNo' limit 1";
//$sql="select CoCode,BatchNo,EMail,MobileOtp from icrregnforms where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
$res=fexecute($sql);
$fetch = farray_fetch($res);
$GetCoCode = $fetch['CoCode'];
$GetSnNo = $fetch['BatchNo'];
$EMail = $fetch['EMail'];
$UniqId = $fetch['uniq_id'];
echo $DbMobileOtp = $fetch['MobileOtp'];
//$otp = randomOtp();
die();
if($DbMobileOtp==$MobileOtp)
{
	$sql_delete="delete from icrregnforms where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
	$res_delete=fexecute($sql_delete);

	$sql_doc_del="delete from doc_upload where FormNo='$FormNo' and uniq_id='$UniqId'";
	$res_doc_del=fexecute($sql_doc_del);

	$sql_login_del="delete FROM `CtLogin` where uname='$EMail' and role_id='R25' ";$res_login_del=fexecute($sql_login_del);
	$sql_update="update counter set counter=counter-1 where CSnNo='$GetSnNo' and CgCode='$CgCode' and CoCode='$GetCoCode' limit 1";
	$res_update=fexecute($sql_update);

	if($res_delete and $res_doc_del)
	{
		alert_sucess("stu_enrollement.php", "Application of Student Deleted Successfully...!");
		exit();
	}
	else
	{
		alert_fail("stu_enrollement.php", "Failed to Delete. Please Try Again...!!");
		exit();
	}
}elseif($DbMobileOtp!=$MobileOtp)
{
	alert_fail("stu_enrollement.php", "OTP is Incorrect. Please Try Again...!!");
		exit();
}
die();


?>