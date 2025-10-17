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

if($_REQUEST['spcl_value']=='UpdateExamFormPayment')
{
	$ValidArray=['PaymentOrdId'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	$ChkDuNo=get_val("select PaymentOrdId from PaymentResponse where PaymentId!='$PaymentId' and PaymentOrdId='$PaymentOrdId'","PaymentOrdId");
	
	
	if($ChkDuNo!='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Duplicate DU Number Found...!', 'Red', 'close','','','',"PaymentOrdId");
        exit();
	}
	
	$SqlUpd="update PaymentResponse set PaymentOrdId='$PaymentOrdId' where PaymentId='$PaymentId' limit 1";
	$ResUpd=fexecute($SqlUpd);
	if($ResUpd)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Exam Form Payment Details Updated Successfully...!', 'Green', 'close','','','','','','1');
		exit();
	}
	else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Exam Form Payment Details...!', 'Red', 'close','','','','','','1');
		exit();
    }
}
elseif($_REQUEST['spcl_value']=='SaveExamFormPayment')
{
    $ValidArray=['PaymentTime','PaymentOrdId']; //,'amount'
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	$ChkDuNo=get_val("select PaymentOrdId from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' limit 1","PaymentOrdId");
	
    if($ChkDuNo!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate DU Number Found...!', 'Red', 'close','','','',"PaymentOrdId");
        exit();
    }

    $path="../uploads/".$uniq_id;
	if(!file_exists($path))
	{
		mkdir($path,0777);
    }
    
    $document=$_FILES['challan_photo']['name'];
    if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
			$FileName="CHLN_".$ShId."_".$uniq_id.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../uploads/".$uniq_id."/".$FileName;
		move_uploaded_file($_FILES['challan_photo']['tmp_name'], $FileName_Final);

		$DocFilePath=$FileName;
    }

    $payment_mode="CHALLAN";
    $currency="INR";
    $merchant_param3="M"; //Manual Entry...

    

 /* $InsPaymentResponse="insert into payment_response (`PaymentOrdId`, `tracking_id`, `bank_ref_no`, `order_status`, `failure_message`, `payment_mode`, `card_name`, `status_code`, `status_message`, `currency`, `amount`, `merchant_param1`, `merchant_param2`, `merchant_param3`, `merchant_param4`, `merchant_param5`, `retry`, `response_code`, `trans_date`, `EfAprEsId`, `challan_photo`) values ('$PaymentOrdId', '$RgNo', '$bank_ref_no', '0', '$failure_message', '$payment_mode', '$card_name', '$status_code', '$status_message', '$currency', '$amount', '$ShId', '$merchant_param2', '$merchant_param3', '$merchant_param4', '$merchant_param5', '$retry', '$response_code', '$trans_date', '$EfAprEsId', '$DocFilePath')";
    $ResPaymentResponse=fexecute($InsPaymentResponse); */
	/* 
	$SqlResult=PaymentResponse($StrPayInfo, "EF", $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EfAprEsId, $PaymentOrdId, $amount, $currency, $bank_ref_no, '2', $PaymentMode, '1', 'SUCCESS', $DocFilePath, $CurrentTime, $login_id); */
	$PaymentMode="CHALLAN";
    $PaymentCrncy="INR";
    //$merchant_param3="M"; //Manual Entry...
	$PaymentRcpt=$DocFilePath;
	//$PaymentTime=$trans_date;
	$PaymentBy=$login_id;
	$PaymentType='2';
	$PaymentStat='1';
	$SqlResult=PaymentResponse($StrPayInfo, "EF", $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $amount, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy); 
	
	if($SqlResult)
	{ 
		$UpdExamForms="update ExamForms set EfPayStat='S' where EfId='$EfId' limit 1";
        $ResUpdExamForms=fexecute($UpdExamForms);

        new_alert('fa fa-check', 'SUCCESS', 'Exam Form Payment Details Saved Successfully...!', 'Green', 'close', 'ExamFormList.php');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Payment Details...!', 'Red', 'close', 'ExamFormList.php');
		exit();
	}
}
?>