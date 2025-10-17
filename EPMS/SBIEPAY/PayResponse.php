<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php"); 

$MerchantID = $merchIdVal; // passed by SBIPG

// Normal Payment Response condition
if ($DoubleVeriTranStatus != 1) 
{
	//  If Normal Payment Request

	// include('../SBIEPAY/Crypt_mcrypt/CryptAES.php');

	include('../SBIEPAY/Crypt/AES.php');
	include('../SBIEPAY/constants.php');
	$key = ENCRYPTION_KEY;
	// $encData variable will be sent by SBIPG as response para


	/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data ( mcrypt lib )
    ----------------------------------------------------------------------------
	*/

	// $aes = new CryptAES();
	// $aes->set_key(base64_decode($key));
	// $aes->require_pkcs5();
	// $DecryptTrans = $aes->decrypt($encData);


	/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data
    ----------------------------------------------------------------------------
	*/
    // echo $encData;

	$aes = new Crypt_AES();
	$secret=base64_decode($key);
	$aes->setKey($secret);

	$DecryptTrans = $aes->decrypt(base64_decode($encData));

	$ExploArr = explode('|', $DecryptTrans);

	// Unique number generated at request time table column ( PaymentTxnNo )
	$MerchantOrderNo = $ExploArr[0];
	$SBIePayRefID = $ExploArr[1]; // SBIePay reference no. generated at aggregator ( PaymentTxnId )
	$Status = $ExploArr[2]; // SUCCESS / FAIL or PENDING
	$Amount = $ExploArr[3];
	$Currency = $ExploArr[4];
	$Paymode = $ExploArr[5];
	$OtherDetails = $ExploArr[6];

		$ArrOtherDetail = explode('^', $OtherDetails);
		$PaymentId = $ArrOtherDetail[0];
		$Data = $ArrOtherDetail[1];

	$Reason = $ExploArr[7];
	$BankCode = $ExploArr[8];
	$BankReferenceNumber = $ExploArr[9]; // ( PaymentRefId )
	$TransactionDate = $ExploArr[10]; // yyyy-mm-dd hh:mm:ss
	$Country = $ExploArr[11];

	/* 
		----------------------------------------------------------------------------------------------
		Challan Identification number.
		Format: MerchantID (7CHAR)+date YYYYMMDD (8 CHAR)+running number(5 CHAR).
		generated only for successful transactions. For failed transaction, its value would be “NA”
		----------------------------------------------------------------------------------------------
	*/
	$CIN = $ExploArr[12]; 
	$ref1 = $ExploArr[13]; 
	$ref2 = $ExploArr[14]; 
	$ref3 = $ExploArr[15]; 
	$ref4 = $ExploArr[16]; 
	$ref5 = $ExploArr[17]; 
	$ref6 = $ExploArr[18]; 
	$ref7 = $ExploArr[19]; 
	$ref8 = $ExploArr[20]; 
	$ref9 = $ExploArr[21];
}
else
{
	// If Double Verification

	// if mycrypt extension
	// echo "<Br> Decrypted data = ". $DecryptTrans = $aes->decrypt($StatusData);

	echo "Decrypted data = ". $DecryptTrans = $aes->decrypt(base64_decode($StatusData)).'<br><br>';

	$ExploArr = explode('|', $DecryptTrans);

	// echo "<pre>"; print_r($ExploArr); 

	$SBIePayRefID = $ExploArr[0]; // SBIePay reference no. generated at aggregator ( PaymentTxnId )
	$Status = $ExploArr[1]; // SUCCESS / FAIL or PENDING
	$Country = $ExploArr[2];
	$Currency = $ExploArr[3];
	$OtherDetails = $ExploArr[4];

		$ArrOtherDetail = explode('^', $OtherDetails);
		$PaymentId = $ArrOtherDetail[0];
		$Data = $ArrOtherDetail[1];

	$MerchantOrderNo = $ExploArr[5];
	$Amount = $ExploArr[6];
	$StatusDescription = $ExploArr[7];
	$BankCode = $ExploArr[8];
	$BankReferenceNumber = $ExploArr[9]; // ( PaymentRefId )
	$TransactionDate = $ExploArr[10]; // yyyy-mm-dd hh:mm:ss
	$Paymode = $ExploArr[11];
	$CIN = $ExploArr[12];
	$ref1 = $ExploArr[13]; 
	$ref2 = $ExploArr[14]; 
	$ref3 = $ExploArr[15]; 
	$ref4 = $ExploArr[16]; 
	$ref5 = $ExploArr[17]; 
	$ref6 = $ExploArr[18]; 
	$ref7 = $ExploArr[19]; 
	$ref8 = $ExploArr[20]; 
	$ref9 = $ExploArr[21]; 
}

// Other values to update response table
if ($Status == 'SUCCESS')
{ 
	$PaymentStat = 1;
	if (ONLINE_PAYMENT_AUTO_RECON=="True") 
	{
		$PaymentReconcileStat="1";
	}
	else
	{
		$PaymentReconcileStat="0";
	}
}
elseif($Status == 'FAIL')
{
	$PaymentStat = 0;
	$PaymentReconcileStat="0";
}
elseif($Status == 'PENDING')
{ 
	$PaymentStat = 2;
	$PaymentReconcileStat="0";
}
elseif($Status == 'BOOKED') 
{
	// Transaction just booked it may get fail of success depending on bank response.
	$PaymentStat = 3;
	$PaymentReconcileStat="0";
}
else
{
	// If none of above status keyword used then update -1
	$PaymentStat = -1;
	$PaymentReconcileStat="0";
}

$PaymentReconcileTime=$CurrentTime;
$PaymentDate=date("Y-m-d");


// Update table
$SqlUpdatePayRes = "UPDATE ".$PayResTable." set BankTranNo='$BankTranNo', Msg='$DecryptTrans',PaymentTotAmnt='$PaymentTotAmnt', PaymentRefId='$BankReferenceNumber', PaymentTxnId='$SBIePayRefID', PaymentMode='$Paymode', PaymentStat='$PaymentStat', PaymentMsg='$Status', PaymentTime='$TransactionDate', PaymentBy='$PaymentBy', PaymentDate='$PaymentDate', PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$MerchantOrderNo' and PaymentId='$PaymentId'";
$SqlUpdResResult =fexecute($SqlUpdatePayRes);

if ($DoubleVeriTranStatus != 1) 
{
	if ($SqlUpdResResult AND $PaymentStat == 1) 
	{
		$url="../admin/sbipg.php";
		alert_sucess($url,"Transaction Successful");
	}
	else
	{
		$url="../admin/sbipg.php";
		alert_fail($url,"Transaction Failed");
	}
}
