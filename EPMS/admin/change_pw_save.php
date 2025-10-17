<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/CustomFunctions.php");
require_once("form_post.php");
$sid=$_SESSION['FormNo']; 
$old_pw=$_REQUEST['opassword']; 
$new_pw=$_REQUEST['password']; 
$con_new_pw=$_REQUEST['cpassword'];

$db_pass=get_val("select password from icrregnforms where FormNo='$sid'","password");

if(strlen($new_pw) > 15 or strlen($con_new_pw) > 15){
	alert_fail("change_password.php", "Password Length must be less than or equal to 15 Charcter ...!");
	exit();
}
if(PARAM_CONFIG_MODE=="MGM")
{
	$decrypt_db_pass=PasswordDecryption($db_pass,PWDKEY);
}
else{
	$decrypt_db_pass=base64_decode($db_pass);
}
if($old_pw!=$decrypt_db_pass)
{
	alert_fail("change_password.php", "Entered Wrong Old Password...!");
	exit();
}
elseif($old_pw==$decrypt_db_pass)
{
	if($new_pw!=$con_new_pw)
	{
		alert_fail("change_password.php", "New Password Must Match With Confirm Password...!");
		exit();
	}
	elseif($new_pw==$con_new_pw)
	{
		if($old_pw==$new_pw)
		{
			alert_fail("change_password.php", "New Password Must Be Different From Old Password...!");
			exit();
		}
		elseif($old_pw!=$new_pw)
		{
			
			if(PARAM_CONFIG_MODE=="MGM")
			{
				$enc_pass=PasswordEncryption($new_pw,PWDKEY);
			}
			else{
				$enc_pass=base64_encode($new_pw);
			}
			$sql_chng_pass="update icrregnforms set password='$enc_pass' where FormNo='$sid' limit 1";
			$res=fexecute($sql_chng_pass);
			$EMail=get_val("select EMail from icrregnforms where FormNo='$sid' limit 1","EMail");
			$SqlCtLogin="update CtLogin set upass='$enc_pass' where uname='$EMail' limit 1";
			$ResCtLogin=fexecute($SqlCtLogin);
			
			alert_sucess("../stud_login.php", "Password Changed Successfully...!");
		}
	}	
}
?>