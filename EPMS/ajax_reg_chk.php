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
$PhpArray=['tchr_name','tchr_namem','tchr_namel','sel_fac','tchr_dob','sel_gender','tchr_mob','tchr_email','username','pass','cnf_pass'];
$AlertArray=['Enter First Name','Enter Middle Name','Enter Last Name','Select Faculty','Enter Date Of Birth','Select Gender','Enter Mobile No.','Enter Email Id','Enter Username','Enter Password','Confirm Password'];
foreach($PhpArray as $index => $PhpEle)
{
	if($$PhpEle=='')
	{
		echo "<font color='red'>Please ".$AlertArray[$index]."...!</font>";
		die();
	}
}

$CheckDup=get_val_new("Select TId from TeacherProfile where Mobile='$tchr_mob' or EmailId='$tchr_email' limit 1","TId");
if($CheckDup!='ERS')
{
	echo "<font color='red'>Mobile Number Or Email Id Already In Use. Please Try Again...!</font>";
	die();
}

$CheckDupUsr=get_val_new("Select login_id from CtLogin where uname='$username' limit 1","login_id");
if($CheckDupUsr!='ERS')
{
	echo "<font color='red'>Username Already In Use. Please Try Again...!</font>";
	die();
}

if($pass==$cnf_pass and !empty($pass) and !empty($cnf_pass))
{
	date_default_timezone_set('Asia/Kolkata');
	$end_time=date('Y-m-d h:i:sa');
	$enc_pass=base64_encode($pass);
	$sql_login="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `upass_d`, `role_id`) VALUES ('','$username','$enc_pass','$end_time','','$pass','R5')";
	$res_login=fexecute($sql_login);
	if($res_login)
	{
		$TeacherId="M".(rand());
		$GetLoginId=get_val_new("select login_id from CtLogin where uname='$username' and upass='$enc_pass' limit 1","login_id");
		$tchr_name=strtoupper($tchr_name);
		$tchr_namem=strtoupper($tchr_namem);
		$tchr_namel=strtoupper($tchr_namel);
		$sql_register="INSERT INTO `TeacherProfile` (`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`) 
		VALUES (NULL, '$TeacherId', NULL, NULL, NULL, '$tchr_name','$tchr_namem','$tchr_namel','$tchr_dob','$tchr_mob','$tchr_email', NULL, NULL,'$sel_gender', NULL, NULL, NULL, $sel_fac, NULL, NULL, '$GetLoginId')";
		$res_register=fexecute($sql_register);
		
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
		// $Message=rawurlencode("Dear user, your login id for teacher login is: ". $username ." and password is: ". $pass .". From: ". MSG_SENDER .".");
		// //Function To Send Text Message...

		TEXT_MSG_PASS($tchr_mob, $username, $pass);
		echo "SUCCESS";
		die();
	}
}
else
{
	echo "<font color='red'>Password And Confirm Password Mismatch...!</font>";
}
?>