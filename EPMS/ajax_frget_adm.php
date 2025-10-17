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

if($adm_mob=="" and $adm_email=="")
{
    echo "<font color='red'>Please Enter Mobile No. or Email Id...!</font>";
    die();
}

$UserInfoId=get_val_new("Select Id from CtUserInfo where (MobNo='$adm_mob' or EmailId='$adm_email') limit 1","Id");

if($UserInfoId!='ERS')
{
	date_default_timezone_set('Asia/Kolkata');
    $pass=randomPassword();
    $enc_pass=base64_encode($pass);
    $UsrName=get_val("select UsrName from CtUserInfo where Id='$UserInfoId' limit 1","UsrName");
    $upd_CtUserInfo="update CtUserInfo set EncPass='$enc_pass' where Id='$UserInfoId' limit 1";
    $resupd_CtUserInfo=fexecute($upd_CtUserInfo);

    $upd_CtLogin="update CtLogin set upass='$enc_pass', upass_d='$pass' where uname='$UsrName' limit 1";
    $resupd_CtLogin=fexecute($upd_CtLogin);

    $cnt=0;
    if($adm_email!="")
    {
		$RecipientEmail=$adm_email;
		//$SenderEmail=EMAIL_USERNAME;
		//$SenderName=EMAIL_SENDER;
		$Subject="Administrative Username & Password Recovery.";
		$Message=
		"Dear user,

		Greetings from ". UNIVERSITY_TITLE .".
		Your username for administrative login is: ". $UsrName ." and password is: ". $pass .".

		From,
		". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		
        echo "EMAIL";
        $cnt=$cnt+1;
    }
    
    if($adm_mob!="")
    {
		//Format Of Text Message...
		//$Message=rawurlencode("Dear user, your username for administrative login is: ". $UsrName ." and password is: ". $pass ." From: ". MSG_SENDER .".");
		//Function To Send Text Message...
		TEXT_MSG_PASS($adm_mob, $UsrName, $pass);
		
        echo "MOBILE";
        $cnt=$cnt+1;
    }

    if($cnt==2)
    {
        echo "SUCCESS";
    }
    die();
}
else
{
	echo "<font color='red'>Information Provided Is Not Matching With Existing Information, Please Try Again...!</font>";
	die();
}
?>