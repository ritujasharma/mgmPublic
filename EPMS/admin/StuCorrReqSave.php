<?php
//ReqMode  1=college login; 2=student login
//ReqType  1=name; 2=address; 3=subject

session_start();
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
require_once("../shared/shared_files.php");

extract($_POST); 

if($_SESSION['uniq_id']=="")
{
	$UniqId=get_val("select StuUniqId from TabStuPersonal where StuRgNo='$StuPRN' or StuEnrollNo='$StuPRN' and StuStat='1'","StuUniqId");
	$ReqMode='1';
    $condi="$StuPRN != '' && $CorrReqMode != ''";
}
else
{
	$UniqId=$_SESSION['uniq_id'];
	$ReqMode='2';
    $condi="$CorrReqMode != ''";
}

if($_REQUEST['spcl_value']=="ShowCoList")
{
    if($condi)
    {
        if($UniqId == '')
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Correct PRNo....!', 'Red', 'close','','','','');
            exit();
        }else{
            include 'StuCorrReqTbl.php';
        }
        
    }else
    {
        new_alert('fa fa-warning', 'Warning', 'Please Select / Enter All Fields...!', 'Red', 'close','','','','');
        exit();  
    }
}

?>