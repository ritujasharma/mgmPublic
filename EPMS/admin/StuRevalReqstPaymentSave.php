<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
extract($_POST);

$ExmId=get_val("select ExmId from CtStuRevalRequest where RgNo='$RgNo' and EntryStat='1'" ,"ExmId");
$EmId=get_val("select EmId from CtStuRevalRequest where RgNo='$RgNo' and EntryStat='1'" ,"EmId");

if($_REQUEST['spcl_value']=='SaveRevaluationPayment')
{
    $path="../uploads/".$uniq_id;
	if(!file_exists($path))
	{
		mkdir($path,0777);
    }
    
    $document=$_FILES['RevalPayFile']['name'];
    if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
			//$FileName="CHLNCET_".$StuCetId."_".$uniq_id.".".$ext;
			$FileName="Reval_".$uniq_id."_".$ExmId."_".$EmId.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../uploads/".$uniq_id."/".$FileName;
		move_uploaded_file($_FILES['RevalPayFile']['tmp_name'], $FileName_Final);

		$RevalPayFile=$FileName;
    }

    $SqlUpdatePayStat="update CtStuRevalRequest set RevalPayStat='S', RevalPayMode='$RevalPayMode', RevalPayDate='$CurrentTime', RevalPayDetails='$RevalPayDetails', RevalPayFile='$RevalPayFile', RevalPayNo='$RevalPayNo' where RgNo='$RgNo' order by RevalId desc limit 1 ";
    $ResUpdatePayStat=fexecute($SqlUpdatePayStat);
    if($ResUpdatePayStat)
    {
		$StuMobNo=get_val("select Mobile from  icrregnforms where RgNo='$RgNo' limit 1","Mobile");
		$StuEmailId=get_val("select EMail from  icrregnforms where RgNo='$RgNo' limit 1","EMail");
		$StuPassword=get_val("select password from  icrregnforms where RgNo='$RgNo' limit 1","password");
		$DecPassword=base64_decode($StuPassword);
		$TextMessage=rawurlencode("Dear Candidate You Have Successfully Applied for Revaluation From Gondwana University . ");
		
		$Subject="Acknowledgement Of Revaluation Process";
        $EmailMessages=
		"Dear Candidate,

		Greetings from ". UNIVERSITY_TITLE .".
		You Have Successfully  Applied For Revaluation Process.

		From,
		". EMAIL_SENDER .".";
		
		TEXT_MSG($StuMobNo, $TextMessage);
        EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessages,$Path,$FileName);
        new_alert('fa fa-check', 'SUCCESS', 'CET Exam Payment Details Saved Successfully...!', 'Green', 'close', 'StuRevalReqst.php');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'StuRevalReqst.php');
		exit();
    }
}
?>