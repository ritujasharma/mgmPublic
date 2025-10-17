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
    $ValidArray=["StuPayMode", "StuPayDate", "StuPayNo", "StuPayAmount"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
	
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
			$FileName="CHLN_ADMSN_".$StuEmId."_".$uniq_id.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../uploads/".$uniq_id."/".$FileName;
		move_uploaded_file($_FILES['StuPayFile']['tmp_name'], $FileName_Final);

		$StuPayFile=$FileName;
	}
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'ApplyForPgCet.php');
		exit();
	}
	
	PaymentResponse($StrPayInfo, 'AF', $StuSnNo, $ExmId, $StuEmId, $ShId, $RgNo, $AfId, $EfId, "R", $EsId, $StuPayNo, $StuPayAmount, "INR", $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, "0", $StuPayMode, "S", "SUCCESS", $FileName, $CurrentTime, $login_id, $uniq_id, $StuPayDate);
	$SqlUpdatePayInfo="update CtCetAllotMaster set PaySTat='S' where AllotId='$AllotId' limit 1";
	$ResUpdatePayInfo=fexecute($SqlUpdatePayInfo);
    
    if($ResUpdatePayInfo)
    {
        new_alert('fa fa-check', 'SUCCESS', 'CET Exam Payment Details Saved Successfully...!', 'Green', 'close', 'PayAdmsnFeesOffline.php');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'PayAdmsnFeesOffline.php');
		exit();
    }
}
?>