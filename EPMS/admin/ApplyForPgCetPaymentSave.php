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

if($_REQUEST['spcl_value']=='SaveExamFormPayment')
{
    $path="../uploads/".$uniq_id;
	if(!file_exists($path))
	{
		mkdir($path,0777);
    }
    
    $document=$_FILES['StuPayFile']['name'];
    if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
			$FileName="CHLNCET_".$StuCetId."_".$uniq_id.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../uploads/".$uniq_id."/".$FileName;
		move_uploaded_file($_FILES['StuPayFile']['tmp_name'], $FileName_Final);

		$StuPayFile=$FileName;
    }

    $SqlUpdatePayStat="update CtCetStuRequest set StuPayStat='S', StuPayMode='$StuPayMode', StuPayDate='$CurrentTime', StuPayDetails='$StuPayDetails', StuPayFile='$StuPayFile' where StuCetId='$StuCetId' limit 1";
    $ResUpdatePayStat=fexecute($SqlUpdatePayStat);
    if($ResUpdatePayStat)
    {
        new_alert('fa fa-check', 'SUCCESS', 'CET Exam Payment Details Saved Successfully...!', 'Green', 'close', 'ApplyForPgCet.php');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'ApplyForPgCet.php');
		exit();
    }
}
?>