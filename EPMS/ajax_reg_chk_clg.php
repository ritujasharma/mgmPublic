<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
extract($_POST);
$PhpArray=['sel_fac','sel_college','fname','mname','lname','clg_prin_email','clg_prin_mob','sel_gender','username','pass','cnf_pass'];
$AlertArray=['Select Faculty','Select College','Enter First Name','Enter Middle Name','Enter Last Name','Enter Email Id','Enter Mobile No.','Select Gender','Enter Username','Enter Password','Confirm Password'];
foreach($PhpArray as $index => $PhpEle)
{
	if($$PhpEle=='')
	{
		echo "<font color='red'>Please ".$AlertArray[$index]."...!</font>";
		die();
	}
}

$CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
$CfCgRegStat=get_val("Select CfCgRegStat from Colleges where CgId='$sel_college' limit 1","CfCgRegStat");
if($CfCgRegStat=='R' or $CfCgRegStat=='A')
{
	echo "<font color='red'>You Have Already Registered, Please Login To Continue...!</font>";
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
	$sql_login="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `upass_d`, `role_id`,`CgRegStat`) VALUES ('','$username','$enc_pass','$end_time','$CgCode','$pass','R1','R')";
    $res_login=fexecute($sql_login);
    
    $SqlInsert="insert into CtUserInfo (`Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `UsrName`, `EncPass`, `FcId`, `CgId`, `FirstAtmpt`, `UsrRole`, `CreatedBy`) values('$fname','$mname','$lname','$sel_gender','$clg_prin_mob','$clg_prin_email','$username','$enc_pass','$sel_fac','$sel_college','N','R1','$sel_college')";
    $ResInsert=fexecute($SqlInsert);

	if($res_login)
	{
        $clg_prin_name=$fname." ".$mname." ".$lname;
        $UpdCollege="update Colleges set CfCgPrinName='$clg_prin_name', CfCgPrinContact='$clg_prin_mob', CfCgPrinEmail='$clg_prin_email', CfCgRegStat='R' where CgId='$sel_college' limit 1";
        $ResCollege=fexecute($UpdCollege);
        $m_content=
        "Dear User,

        Grretings from MUHS. Your Profile is Successfully Created and Sent to MUHS for Approval. Your Login Id is: ".$username." and Password is: ".$pass.". Keep this for further reference.

        From,
        MUHS, Nashik.";
        include('mail/mail.php');
        $sentmail= smtpmailer($clg_prin_email,"smb.exxon@gmail.com",$from_name,"College Login Registration",$m_content,"","");
        $encodedMessage = "Dear User, Your Profile is Successfully Created and Sent to MUHS for Approval. Your Login Id is: ".$username." and Password is: ".$pass.". Keep this for further reference. From: MUHS, Nashik.";
        //$url = "http://control.msg91.com/sendhttp.php?authkey=115487ASLXYRme3U5757b138&mobiles=".$clg_prin_mob."&message=".$encodedMessage."&sender=OnlReg&route=4";
        $url = "http://49.50.67.32/smsapi/httpapi.jsp?username=muhsnktr&password=muhsnktr&from=MUHSNK&to=".$clg_prin_mob."&text=".$encodedMessage."&coding=0";
        $api = file_get_contents($url);
        echo "COLLEGE";
        die();
	}
}
else
{
	echo "<font color='red'>Password And Confirm Password Mismatch...!</font>";
}
?>