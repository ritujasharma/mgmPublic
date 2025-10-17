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

$PhpArray=['frgttchr_mob','frgttchr_email'];
$AlertArray=['Enter Mobile No.','Enter Email Id'];


if($frgttchr_mob=="" and $frgttchr_email=="")
{
    echo "<font color='red'>Please Enter Mobile No. or Email Id...!</font>";
    die();
}

if(mob_no_validation($frgttchr_mob)=='False' and $frgttchr_mob!='')
{
	echo "<font color='red'>Please Enter Valid Mobile Number...!</font>";
	die();
}

if($frgttchr_mob!="")
{
	$Condition="Mobile='$frgttchr_mob'";
	if($frgttchr_email!="")
	{
		$Condition=$Condition." and EmailId='$frgttchr_email'";
	}
	else
	{
		$frgttchr_email=get_val("select EmailId from TeacherProfile where Mobile='$frgttchr_mob' limit 1","EmailId");
	}
}
elseif($frgttchr_email!="")
{
	$Condition="EmailId='$frgttchr_email'";
	if($frgttchr_mob!="")
	{
		$Condition=$Condition." and Mobile='$frgttchr_mob'";
	}
	else
	{
		$frgttchr_mob=get_val("select Mobile from TeacherProfile where EmailId='$frgttchr_email' limit 1","Mobile");
	}
}

$GetTeacherId=get_val("Select TeacherId from TeacherProfile where $Condition limit 1","TeacherId");

$GetLoginId=get_val("Select LoginId from TeacherProfile where TeacherId='$GetTeacherId' limit 1","LoginId");

if($GetTeacherId!='' and $GetLoginId!="")
{
	$uname=get_val("select uname from CtLogin where login_id='$GetLoginId' limit 1","uname");
	$enc_pass=get_val("select upass from CtLogin where login_id='$GetLoginId' limit 1","upass");
	$dec_pass=base64_decode($enc_pass);

	$RecipientEmail=$frgttchr_email;
	//$SenderEmail=EMAIL_USERNAME;
	//$SenderName=EMAIL_SENDER;
	$Subject="Username & Password Recovery.";
	$Message=
	"Dear user,

	Greetings from ". UNIVERSITY_TITLE .".
	Your login id for teacher login is: ". $uname ." and password is: ". $dec_pass .".

	From,
	". EMAIL_SENDER .".";
	//Function To Send Email...
	EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
	
	//Format Of Text Message...
	//$Message=rawurlencode("Dear user, your login id for teacher login is: ". $uname ." and password is: ". $dec_pass .". From: ". MSG_SENDER .".");
	//Function To Send Text Message...
	
	TEXT_MSG_PASS($frgttchr_mob, $uname, $dec_pass);

	echo "SUCCESS";
	die();
}
else
{
	echo "<font color='red'>Information Provided Is Not Matching With Existing Information, Please Try Again...!</font>";
	die();
}
?>