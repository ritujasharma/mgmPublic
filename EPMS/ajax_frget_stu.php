<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
require_once("shared/funclib/func_combobox.php");
require_once("shared/combo.php");
require_once("shared/table_config.php");
require_once("shared/CustomFunctions.php");
require_once("shared/ResProFunctions.php");
require_once("shared/ParamConfig.php");
require_once("shared/ApiFunctions.php");
extract($_POST);

function randomPassword()
{
	$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}

if($stud_mob=="" and $stud_email=="")
{
    echo "<font color='red'>Please Enter Mobile No. or Email Id...!</font>";
    die();
}
$FormNo=get_val_new("Select FormNo from icrregnforms where (Mobile='$stud_mob' or EMail='$stud_email') and Mobile!='' and EMail!='' limit 1","FormNo");

date_default_timezone_set('Asia/Kolkata');
$pass=randomPassword();

	if(PARAM_CONFIG_MODE=="MGM")
    {
        $enc_pass=PasswordEncryption($pass,PWDKEY);
    }
    else{
		$enc_pass=base64_encode($pass);
    }

if($FormNo!='ERS')
{
 	$uname=get_val("select EMail from icrregnforms where FormNo='$FormNo' limit 1","EMail");
    $upd_icr="update icrregnforms set password='$enc_pass' where FormNo='$FormNo' limit 1";
	$res_icr=fexecute($upd_icr);
	$UpdLogin="update CtLogin set upass='$enc_pass' where uname='$uname' limit 1";
    $ResLogin=fexecute($UpdLogin);
}

elseif($FormNo=='ERS')
{

	$StuId=get_val_new("Select StuId from TabStuAddress where (StuMobNo='$stud_mob' or StuEMailId='$stud_email') and StuMobNo!='' and StuEMailId!='' limit 1","StuId");
	$LoginId = get_val("select StuLoginId from TabStuPersonal where StuId='$StuId' limit 1","StuLoginId");
	//$uname=get_val("select uname from CtLogin where login_id='$LoginId' limit 1","uname");
	if(PARAM_CONFIG_MODE=="MGM")
	{
		$PassCond="uname='$stud_email'";
	}
	else
	{
		$PassCond="login_id='$LoginId'";
	}
	$SqlCtLogin="select uname,upass_d,upass from CtLogin where $PassCond limit 1";
	$ResLogin=fexecute($SqlCtLogin);
	$GetLogin=farray_fetch($ResLogin);
	$pass=$GetLogin['upass_d'];
	$passEnc=$GetLogin['upass'];
	if ($pass == '') 
	{
	
		if(PARAM_CONFIG_MODE=="MGM")
		{
			$pass=PasswordDecryption($passEnc,PWDKEY);
		}
		else{
			$pass=base64_decode($passEnc);
		}
	}
	
	$uname=$GetLogin['uname'];
}
else
{
	echo "<font color='red'>Information Provided Is Not Matching With Existing Information, Please Try Again...!</font>";
	die();
}	
    $cnt=0;
    if($stud_email!="")
    {
		$RecipientEmail=$stud_email;
		//$SenderEmail=EMAIL_USERNAME;
		//$SenderName=EMAIL_SENDER;
		$Subject="Student Username & Password Recovery.";
		$Message=
		"Dear Student,

		Greetings from ". UNIVERSITY_TITLE .".
		Your Username for Student Login is: ". $uname ." and Password is: ". $pass .".

		From,
		Controller of Examination,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		//echo "EMAIL";
		alert_sucess("stud_login.php", "Your Username & Password Is Sent To Your Registered Email Id.");
        $cnt=$cnt+1;
    }
    
    if($stud_mob!="")
    {
    	if(PARAM_CONFIG_MODE=='MUHS')
    	{
    		TEXT_MSG_PASS($stud_mob, $uname, $pass);
    	}
    	else
    	{
			//Format Of Text Message...
			 $Message=rawurlencode("Dear student, your username for student login is: ". $uname ." and password is: ". $pass ." From: Controller Of Examination, ". MSG_SENDER .".");
			//Function To Send Text Message...
			TEXT_MSG($stud_mob, $Message);
		}
		alert_sucess("stud_login.php", "Your Username & Password Is Sent To Your Registered Mobile No.");
        $cnt=$cnt+1;
    }

    if($cnt==2)
    {
        echo "SUCCESS";
    }
    die();


?>