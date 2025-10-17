<?php 

// define('EMAIL_HOST','smtp.sendgrid.net');
// define('EMAIL_USERNAME','apikey');
// define('EMAIL_SETFROM','iums.noreply@gmail.com');
// define('EMAIL_PASSWORD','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');
// define('EMAIL_PORT','587');
// define('EMAIL_SMTP','tls');
// define('UNIVERSITY_NAME','CRON_TEST');

// $RecipientEmail = "malvimamta5598@gmail.com";
// $Subject="Update payment crone 188 machine";
// $Message="Setting Windows CronJob for payment status update.";

// if(file_exists("../mail/mail.php"))
// {
//     require_once('../mail/mail.php');
// }
// elseif(file_exists("./mail/mail.php"))
// {
//     require_once('./mail/mail.php');
// }

// $SentMail = smtpmailer($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
// if ($SentMail) 
// {
// 	echo "Mail Sent";
// }
// else
// {
// 	echo $SentMail;
// }

$mysql_hostname = "p:localhost";
$mysql_user = "root";
$mysql_password = "";
$mysql_database="EDPS_BATU";
define('PARAM_CONFIG_MODE','BATU');

$conn = new mysqli($mysql_hostname,$mysql_user,$mysql_password,$mysql_database) or die("Oops connect went wrong");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");


	$ServiceID = "3681";
	// $ServiceID = PAYMENT_SERVICE_ID;
	$MerchantID = "IUMS@2006047302";
	$RequestUrlLive = "https://molpg.mahaonline.gov.in/PGWAY/";//LIVE KIT PG URL
	$RequestUrlTest = "http://testpg.mahaonlinegov.in/PGWAY/";//TEST KIT PG URL
	$PasswordTest = "d5HqSxp8eNeJw7P";//TEST KIT PASSWORD
	$PasswordLive = "sK3H2nqOzTdKtbx";//LIVE KIT PASSWORD

$TimeCondi = "  `InitiateTime` LIKE '%2021-01-13%'";

echo $PendingRecordPagi ="SELECT StuId, PaymentId, PaymentTxnNo, PaymentAmnt, DATE_FORMAT(DATE(InitiateTime), '%Y-%m-%d') AS InitiateTimeS, Msg, PaymentStat from PaymentResponse where Module='AF' AND PaymentStat='0' AND $TimeCondi";
$PendingRecordRes = fexecute($PendingRecordPagi);

while($PendingRecordRow = farray_fetch($PendingRecordRes))
{
	extract($PendingRecordRow);
		CreateErrorLog("LogPayTable","PaymentUpdate",$PendingRecordRow);

	$cnt = "0"; 
	$UpdateCount = "0";
	$PendingUpdateCount = "0";
	$CurrentDate=date('d-m-Y');
	// to track by which mathod payment response table is updated ( track in changelog ).
	/* 
		1 -- Normal Response from payment gateway / 
		2 -- Status updated through Status Api / 
		3 -- Excel Imported data and then  Status updated through Api / 
		4 -- Rupali's student home page
	*/
	$UpdApiPayTyp = 2;

	$PaymentDate = $InitiateTimeS;

	//$ApiUrl = $RequestUrlTest.'TranPortalXmlRequest.aspx'; /// Test URL
	$ApiUrl = $RequestUrlLive.'TranPortalXmlRequest.aspx'; /// Live URL
	$GetData=curl_init();
	curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
	curl_setopt($GetData, CURLOPT_POST, 1);
	$POST_DATA = 'SID='.$ServiceID.'&ID='.$MerchantID.'&Password='.$PasswordLive.'&AppTranID='.$PaymentTxnNo.'&Amt='.$PaymentAmnt.'&TDate='.$PaymentDate;
	// print_r($POST_DATA);
	curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($GetData, CURLOPT_POSTFIELDS, $POST_DATA);
	$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
	$CurlError=curl_error($GetData);
	$XmlDataString=curl_exec($GetData);
	$xml=simplexml_load_string($XmlDataString);
	// echo "<pre>"; print_r($xml);
	curl_close($GetData);

	$AppTranID = $xml->Transaction->AppTranID;
	$Status = $xml->Transaction->Status;
	$TransactionID = $xml->Transaction->TransactionID;
	$BankTransactionNo = $xml->Transaction->BankTransactionNo;
	$BankRefNo = $xml->Transaction->BankRefNo;
	$BankID = $xml->Transaction->BankID;
	$TransactionDate = $xml->Transaction->TransactionDate;
	$Amount = $xml->Transaction->Amount;
	$PortalFee = $xml->Transaction->PortalFee;
	$TotalAmount = $xml->Transaction->TotalAmount;
	$Mobile = $xml->Transaction->Mobile;
	$Email = $xml->Transaction->Email;
	$Name = $xml->Transaction->Name;
	$ud1 = $xml->Transaction->ud1;
	$ud2 = $xml->Transaction->ud2;
	$ud3 = $xml->Transaction->ud3;
	$ud4 = $xml->Transaction->ud4;
	$ud5 = $xml->Transaction->ud5;
	$TransErrorMsg = $xml->Transaction->TransErrorMsg;
	$TxnUniqueNo='';
	// When transaction not found from api
	$ErrorMsgTranNotFound=$xml->Transaction->ErrorMsg;

	$msg = $Status.'|'.$AppTranID.'|'.$BankTransactionNo.'|'.$BankRefNo.'|'.$BankID.'|'.$Amount.'|'.$ud1.'|'.$ud2.'|'.$ud3.'|'.$ud4.'|'.$ud5.'|'.$TransactionID.'|'.$Name.'|'.$TotalAmount.'|'.$PortalFee.'|'.$TransErrorMsg.'|'.$TxnUniqueNo;

	if ($AppTranID != '')
	{
		CreateErrorLog("CronUpdatePaymentStatus","PaymentUpdate",$msg);
		$DonotRedirect = '1';
		include("../MOPG/PayResponse.php");
		$cnt++;
		if ($ResUpdActivityLog) 
		{ 
			$UpdateCount++;  
			if ($Status == 'Success') { $ApiSuccTran++; }
			else { $ApiFailTran++; }

			$ShowUpdatedRecord[] = array('tran_no'=>$AppTranID,'amount'=>$Amount,'pay_date'=>$PaymentDate,'status'=>$Status);
		}
	}
	else
	{
		$PendingUpdateCount++;
		$ArrFailId[] = $id;
		if ($ErrorMsgTranNotFound == '!Error!- Transaction data not found.' OR $ErrorMsgTranNotFound != '') 
		{
			$TranNotFound++;
			$ArrTranNotFound[] = $PaymentTxnNo;
		}
	}
}

?>