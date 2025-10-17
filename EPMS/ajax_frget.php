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
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}

$PhpArray=['sel_faculty','ftchr_mob','ftchr_email'];
$AlertArray=['Select Faculty','Enter Mobile No.','Enter Email Id'];

foreach($PhpArray as $index => $PhpEle)
{
	if($$PhpEle=='')
	{
		echo "<font color='red'>Please ".$AlertArray[$index]."...!</font>";
		die();
	}
}

if(mob_no_validation($ftchr_mob)=='False')
{
	echo "<font color='red'>Please Enter Valid Mobile Number...!</font>";
	die();
}

$FacID=get_val("select CfFacId from TeacherProfile where Mobile='$ftchr_mob' and EmailId='$ftchr_email' limit 1","CfFacId");
$Condition="";
if($FacID!="")
{
	$Condition=" and CfFacId='$sel_faculty'";
}

$GetTeacherId=get_val_new("Select TeacherId from TeacherProfile where Mobile='$ftchr_mob' and EmailId='$ftchr_email' $Condition limit 1","TeacherId");

$TeacherTyp=get_val("Select TeacherTyp from TeacherProfile where TeacherId='$GetTeacherId' limit 1","TeacherTyp");

if($TeacherTyp=="N")
{
	echo "<font color='red'>You have already registered, Kindly login to continue...!</font>";
	die();
}

$GetLoginId=get_val("Select LoginId from TeacherProfile where TeacherId='$GetTeacherId' limit 1","LoginId");

if($GetTeacherId!='ERS')
{
	date_default_timezone_set('Asia/Kolkata');
	$pass=randomPassword();
	if(PARAM_CONFIG_MODE=="MGM")
	{
		 $enc_pass=PasswordEncryption($pass,PWDKEY);
	}
	else{
		$enc_pass=base64_encode($pass);
	}

//	$enc_pass=base64_encode($pass);
	$end_time=date('Y-m-d h:i:sa');
	if($GetLoginId==""){
		//$uname="M".rand('1000','100000000000000000');
		$uname="T".$ftchr_mob;
		if(PARAM_CONFIG_MODE=='MGM')
		{
			if($InternalOl=='I' || $InternalOl=='E'){$Intern='T';}elseif($InternalOl=='G'){$Intern=$InternalOl;}
			$role_id=get_val("select role_id from  RoleMaster where role_type='LOGIN' and role_flag='$Intern' limit 1","role_id");
		}
		else
		{
			$role_id='R5';
		}
		$sql_login="insert into `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `upass_d`, `role_id`) VALUES ('','$uname','$enc_pass','$end_time','','$pass','$role_id')";
		$res_login=fexecute($sql_login);
	}else{
		$uname=get_val("select uname from CtLogin where login_id='$GetLoginId' limit 1","uname");
		$upd_CtLogin="update CtLogin set upass='$enc_pass', upass_d='$pass' where login_id='$GetLoginId' limit 1";
		$res_login=fexecute($upd_CtLogin);
	}	
	
	if($res_login)
	{
		// $DelLoginId="delete from CtLogin where login_id='$GetLoginId' limit 1";
		// $ResDel=fexecute($DelLoginId);
		if($GetLoginId==""){
			$GetLoginId=get_val_new("select login_id from CtLogin where uname='$uname' and upass='$enc_pass' limit 1","login_id");
			$UpdateLogId="update TeacherProfile set LoginId='$GetLoginId', CfFacId='$sel_faculty',TechType='$InternalOl' where TeacherId='$GetTeacherId' limit 1";
			$res_update=fexecute($UpdateLogId);
		}	
	}

	$RecipientEmail=$ftchr_email;
	//$SenderEmail=EMAIL_USERNAME;
	//$SenderName=EMAIL_SENDER;
	$Subject="Old Teacher Registration.";
	$Message=
	"Dear user,

	Greetings from ". UNIVERSITY_TITLE .".
	Thank you for registration. Your login id for teacher login is: ". $uname ." and password is: ". $pass .".

	From,
	". EMAIL_SENDER .".";
	//Function To Send Email...
	EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
	
	//Format Of Text Message...
	// $Message=rawurlencode("Dear user, your login id for teacher login is: ". $uname ." and password is: ". $pass .". From: ". MSG_SENDER .".");
	// //Function To Send Text Message...
	TEXT_MSG_PASS($tchr_mob, $uname, $pass);

	echo "SUCCESS";
	die();
}
else
{
	echo "<font color='red'>Information Provided Is Not Matching With Existing Information, Please Try Again...!</font>";
	die();
}
?>