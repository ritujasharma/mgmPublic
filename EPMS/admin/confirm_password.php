<?php
session_start();
require_once("../shared/config.php");
include("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
$sid=$_SESSION['FormNo'];
$login_id=$_SESSION['login_id'];
$new_pass=$_REQUEST['new_pass'];
$cnf_pass=$_REQUEST['cnf_pass'];
if($new_pass==$cnf_pass)
{
	
	if(PARAM_CONFIG_MODE=="MGM")
	{
		$enc_cnf_pass=PasswordEncryption($cnf_pass,PWDKEY);
	}
	else{
		$enc_cnf_pass=base64_encode($cnf_pass);
	}
	$sql_chng_pass="update icrregnforms set password='$enc_cnf_pass', CfFirstAttempt='Y' where FormNo='$sid' limit 1";
	$res=fexecute($sql_chng_pass);
	
	$UpdLogin="update CtLogin set upass='$enc_cnf_pass'  where login_id='$login_id' limit 1";
	$ResUpdLogin=fexecute($UpdLogin);
	
	alert_sucess("stu_home.php", "Password Changed Successfully...!");
}

elseif($new_pass!=$cnf_pass)
{
	alert_fail("stu_home.php", "Wrong Confirm Password...!");
}
else
{
	alert_fail("stu_home.php", "Something Went Wrong...!");
}
?>