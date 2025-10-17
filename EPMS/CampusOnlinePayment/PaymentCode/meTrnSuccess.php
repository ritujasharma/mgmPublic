<?
require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");
extract($_POST);

$StrPayInfo=base64_decode($addlParam1);
$data=(explode("*",$StrPayInfo));
$EfId=$data[4];
$url="http://campus-iums.com/EDPS/admin/ExamFormList.php";	

$PaymentType='1';
$PaymentTime=$CurrentTime;
$PaymentBy=$login_id;
$PaymentOrdId=$paymentID;
$PaymentMsg=$respDescription;
$PaymentTxnId=$txnID;
$PaymentResCode=$responseCode;
$PaymentTxnNo=$merchantTxnNo;
$PaymentCrncy='INR';
if($respDescription=='Transaction successful')
{
	$PaymentStat='1';
}
else
{
	$PaymentStat='0';
}
if($responseCode!='020')
{
	$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy);

	
	if($SqlResult)
	{ 
		if($respDescription=='Transaction successful')
		{
			$UpdExamForms="update ExamForms set EfPayStat='S' where EfId='$EfId' limit 1";
			$ResUpdExamForms=fexecute($UpdExamForms);

			//new_alert('fa fa-check', 'SUCCESS', 'Exam Form Payment Details Saved Successfully...!', 'Green', 'close', 'http://campus-iums.com/EDPS/admin/ExamFormList.php');
			//exit();
			alert_sucess($url,"Transaction Successful");
		}
		else
		{
			/* new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'ExamFormList.php');
			exit(); */
			alert_fail($url,"Transaction Rejected");
		}
	}
}
else
{
	
	header("Location:http://campus-iums.com/EDPS/admin/ExamFormList.php");
}
?>



