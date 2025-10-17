<?php
require_once("../shared/shared_files.php");
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$end_time=date('Y-m-d h:i:sa');
if($_SESSION['CgId']!="")
{
	$CgId=$_SESSION['CgId'];
	$CgCode=get_val("select CgCode From Colleges where CgId='$CgId' limit 1","CgCode");
	$CgKeyCond=", `CgCode`, `CgId`";
	$CgValCond=", '".$CgCode."', '".$CgId."'";
}
else
{
	$CgId='';
	$CgCode='';
	$CgKeyCond='';
	$CgValCond='';
}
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

$PhpArray=['tchr_name','tchr_namel','sel_fac','tchr_dob','sel_gender','tchr_mob','tchr_email'];
//,'username','pass','cnf_pass' 'tchr_namem',
$AlertArray=['Enter First Name','Enter Last Name','Select Faculty','Enter Date Of Birth','Select Gender','Enter Mobile No.','Enter Email Id'];
//,'Enter Username','Enter Password','Confirm Password','Enter Middle Name'

$pass=randomPassword();

if(PARAM_CONFIG_MODE=="MGM")
{
	$enc_pass=PasswordEncryption($pass,PWDKEY);
}
else{
	$enc_pass=base64_encode($pass);
}
//$username="M".(rand());
$username="T".$tchr_mob;

foreach($PhpArray as $index => $PhpEle)
{
	if($$PhpEle=='')
	{
		echo "<font color='red'>Please ".$AlertArray[$index]."...!</font>";
		die();
	}
}

if(mob_no_validation($tchr_mob)=='False')
{
	echo "<font color='red'>Please Enter Valid Mobile Number...!</font>";
	die();
}
$CheckDup=get_val_new("Select TId from TeacherProfile where Mobile='$tchr_mob' or EmailId='$tchr_email' limit 1","TId");
if($CheckDup!='ERS')
{
	echo "<font color='red'>Mobile Number Or Email Id Already In Use. Please Try Again...!</font>";
	die();
}

$CheckDupUsr=get_val_new("Select login_id from CtLogin where uname='$username' limit 1","login_id");

if($CheckDup=='ERS' and $CheckDupUsr!='ERS')
{
	$DelLogin="delete from CtLogin where uname='$username' limit 1";
	$ResDelLogin=fexecute($DelLogin);
}

$sql_login="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`) VALUES ('','$username','$enc_pass','$end_time','','R5')";
$res_login=fexecute($sql_login);
if($res_login)
{
	$TeacherId=uniqid("T", true);
	$GetLoginId=get_val_new("select login_id from CtLogin where uname='$username' and upass='$enc_pass' limit 1","login_id");
	$tchr_name=strtoupper($tchr_name);
	$tchr_namem=strtoupper($tchr_namem);
	$tchr_namel=strtoupper($tchr_namel);
	
	$sql_register="INSERT INTO `TeacherProfile` (`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `LoginId` $CgKeyCond) 
	VALUES (NULL, '$TeacherId', NULL, NULL, NULL, '$tchr_name','$tchr_namem','$tchr_namel','$tchr_dob','$tchr_mob','$tchr_email', NULL, NULL,'$sel_gender', NULL, NULL, NULL, '$sel_fac', '$GetLoginId' $CgValCond)";
	$res_register=fexecute($sql_register);
	
	if($res_register)
	{
		$RecipientEmail=$tchr_email;
		//$SenderEmail=EMAIL_USERNAME;
		//$SenderName=EMAIL_SENDER;
		$Subject="Teacher Login Registration.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your login id for teacher login is: ". $username ." and password is: ". $pass .".

		From,
		". EMAIL_SENDER .".";
		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
		//Format Of Text Message...
		$Message="Dear user, your login id for teacher login is: ". $username ." and password is: ". $pass .". From: ". MSG_SENDER .".";
		//Function To Send Text Message...
		TEXT_MSG($tchr_mob, $Message);
			
		echo "SUCCESS";
		die();
	}
	else
	{
		echo "FAIL";
		die();
	}
}
else
{
	echo "FAIL";
	die();
}
?>