<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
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
	$sql_login="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`) VALUES ('','$username','$enc_pass','$end_time','','R5')";
	$res_login=fexecute($sql_login);
	if($res_login)
	{
		$TeacherId="M".(rand());
		$GetLoginId=get_val_new("select login_id from CtLogin where uname='$username' and upass='$enc_pass' limit 1","login_id");
		$sql_register="INSERT INTO `muhs_edps`.`TeacherProfile` (`TId`, `TeacherId`, `TeacherNo`, `OldCgCode`, `Initial`, `FullName`, `MiddleName`, `LastName`, `Dob`, `Mobile`, `EmailId`, `PhotoPath`, `Category`, `Gender`, `Address`, `Pincode`, `Aadhaar`, `CfFacId`, `CgCode`, `CgId`, `LoginId`) 
		VALUES (NULL, '$TeacherId', NULL, NULL, NULL, '$tchr_name','$tchr_namem','$tchr_namel','$tchr_dob','$tchr_mob','$tchr_email', NULL, NULL,'$sel_gender', NULL, NULL, NULL, $sel_fac, NULL, NULL, '$GetLoginId')";
		$res_register=fexecute($sql_register);
$m_content=
"Dear User,

Grretings from MUHS. Your Login Id for MUHS Teacher Login is: ".$username." and Password is: ".$pass.". Keep this in mind for further reference. Thank you for connecting with us.

From,
MUHS, Nashik.";
include('mail/mail.php');
$sentmail= smtpmailer($tchr_email,"qipmp4efmj@muhs.edu.in",$from_name,"Teacher Login Registration",$m_content,"","");
$encodedMessage = "Dear User, Your Login Id for MUHS Teacher Login is: ".$username." and Password is: ".$pass.". Keep this in mind for further reference. From: MUHS, Nashik.";
//$url = "http://control.msg91.com/sendhttp.php?authkey=115487ASLXYRme3U5757b138&mobiles=".$tchr_mob."&message=".$encodedMessage."&sender=OnlReg&route=4";
$url = "http://49.50.67.32/smsapi/httpapi.jsp?username=muhsnktr&password=muhsnktr&from=MUHSNK&to=".$tchr_mob."&text=".$encodedMessage."&coding=0";
$api = file_get_contents($url);
echo "SUCCESS";
die();
	}
}
else
{
	echo "<font color='red'>Password And Confirm Password Mismatch...!</font>";
}
?>