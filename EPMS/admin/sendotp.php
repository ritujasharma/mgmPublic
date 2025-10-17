<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
date_default_timezone_set('Asia/Kolkata');

$mode=$_REQUEST['mode'];
$TeacherId=$_REQUEST['TeacherId'];
$TId=$_REQUEST['TId'];

function randomOtp(){
    $number = '1234567890';
    $otp = array(); //remember to declare $pass as an array
    $alphaLength = strlen($number) - 1; //put the length -1 in cache
    for ($i = 0; $i < 6; $i++) {
        $n = rand(0, $alphaLength);
        $otp[] = $number[$n];
    }
    return implode($otp); //turn the array into a string
}

if($mode=="mobile")
{
    $Mobile=$_REQUEST['Mobile'];
    $otp = randomOtp();
    $chk_dupli=get_val("select Id from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","Id");
    if($chk_dupli=="")
    {
        $ins_TeacherVerifiy="insert into TeacherVerifiy (`TId`, `TeacherId`, `MobileOtp`,) values ('$TId', '$TeacherId', '$otp')";
        $resins_TeacherVerifiy=fexecute($ins_TeacherVerifiy);
    }
    elseif($chk_dupli!="")
    {
        $upd_TeacherVerifiy="update TeacherVerifiy set MobileOtp='$otp' where TId='$TId' and TeacherId='$TeacherId' limit 1";
        $resupd_TeacherVerifiy=fexecute($upd_TeacherVerifiy);
    }
    if($resins_TeacherVerifiy or $resupd_TeacherVerifiy)
    {
        alert_sucess("teacher_dashboard.php", "OTP Sent To ".$Mobile." Successfully...!");
        $message = "Dear%20User,%20Your%20OTP%20for%20mobile%20number%20verification%20is%20".$otp.".%20From:%20MUHS%20Nasik.";
        $encodedMessage = $message;
        //$url = "http://control.msg91.com/sendhttp.php?authkey=115487ASLXYRme3U5757b138&mobiles=".$Mobile."&message=".$encodedMessage."&sender=OnlReg&route=4";
        //$api = file_get_contents($url);
    }
}
elseif($mode="email")
{
    $EmailId=$_REQUEST['EmailId'];
}
?>