<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// include('../SBIEPAY/Crypt_mcrypt/CryptAES.php');
include('../SBIEPAY/Crypt/AES.php');

include('../SBIEPAY/constants.php');
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_security.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
/*
	----------------------------
	Passed values 
	----------------------------
*/
// Function For Payment Save...
function PaymentResponseTest($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$PaymentServiceId,$PaymentServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo)
{
    
    if($PaymentType==1)
    {
        $ArrPayInfo=explode("^", $StrPayInfo);
        $ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
        $ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

        foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
        {
            $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
        }

        $PaymentMode="ONLINE";
        $PaymentCrncy="INR";
        $PaymentType='1';//online
    }
    elseif($PaymentType==2)
    {
        //$PaymentMode="OFFLINE";
        $PaymentCrncy="INR";
        $PaymentType='2';//offline
        $PaymentStat='1';//payment successful
    }
        
    if($Module=="EF")
    {
        if($PaymentMode=="")
        {
            $PaymentAmnt=$FeesAmount;
        }
        $SqlExamForm="SELECT `EfId`, `SnNo`, `ExmId`,  `EfShId`,`EfEmId`, `EfRgId`, `AfId`, `EfCate`, `EfAprEsId` FROM `ExamForms` WHERE EfId='$EfId' limit 1";
        $ResultExamForm=fexecute($SqlExamForm);
        $DataExamForm=farray_fetch($ResultExamForm);
        extract($DataExamForm);
        $EmId=$EfEmId;
        $ShId=$EfShId;
        $StuCate=$EfCate;
        $EsId=$EfAprEsId;
        $RgNo=$EfRgId;
    }

    /*New Version*/
    $SqlInsert="INSERT INTO `PaymentResponseTest`(`Module`, `SnNo`, `ExmId`, `EmId`, `ShId`, `RgNo`, `AfId`, `EfId`, `StuCate`, `EsId`,`StuId`,`PaymentReconcileStat`,`PaymentReconcileBy`,`PaymentReconcileTime`, `PaymentBillNo`,`PaymentOrdId`, `PaymentAmnt`, `PaymentCrncy`, `PaymentRefId`,`PaymentTxnId`, `PaymentTxnNo`, `PaymentResCode`, `PaymentType`, `PaymentMode`, `PaymentStat`, `PaymentMsg`, `PaymentRcpt`, `PaymentTime`, `PaymentBy`, `UniqId`, `PaymentDate`,`PaymentServiceId`,`PaymentServiceName`,`CoId`,`CgId`,`MeritListNo`,`InitiateTime`,`BankTranNo`) VALUES ('$Module', '$SnNo', '$ExmId', '$EmId', '$ShId', '$RgNo', '$AfId', '$EfId', '$StuCate', '$EsId', '$StuId','$PaymentReconcileStat','$PaymentReconcileBy','$PaymentReconcileTime','$PaymentBillNo','$PaymentOrdId', '$PaymentAmnt', '$PaymentCrncy', '$PaymentRefId','$PaymentTxnId', '$PaymentTxnNo', '$PaymentResCode', '$PaymentType', '$PaymentMode', '$PaymentStat', '$PaymentMsg', '$PaymentRcpt', '$PaymentTime', '$PaymentBy', '$UniqId', '$PaymentDate','$PaymentServiceId','$PaymentServiceName','$CoId','$CgId','$MeritListNo','$InitiateTime',NULL)";
    
    $SqlResult=fexecute($SqlInsert);
    return $SqlResult;
}

$StrPayInfo=base64_decode($_REQUEST['A']);
$ArrPayInfo=explode("^", $StrPayInfo);
$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
{
    $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
}

/*
	------------------------------
	PG variable Values
	------------------------------
*/

$RequestUrl = PAYMENT_REQ_URL;

// Redirect to defined domain after success/faul of transaction
if(PAYMENT_REDIRECT_DOMAIN=='PAYMENT_REDIRECT_DOMAIN' or  PAYMENT_REDIRECT_DOMAIN=='')
{
	// define('PAYMENT_REDIRECT_DOMAIN','https://campus-iums.com/SRTMU/'); // On live env
	define('PAYMENT_REDIRECT_DOMAIN','http://192.168.1.188:81/dev/EDPS/'); // Local testing
}

// Payment gateway para to be pass

$MerchantId = PAYMENT_MERCHANT_ID; // Given by PG
$OperatingMode = 'DOM'; // Given by PG
$MerchantCountry = 'IN';
$MerchantCurrency = 'INR';
$PostingAmount = $Amount;
$OtherDetails = $OtherDetails;
$SuccessURL = PAYMENT_REDIRECT_DOMAIN.RESPONSE_SUCCESS_URL; // If success
$FailURL = PAYMENT_REDIRECT_DOMAIN.RESPONSE_FAIL_URL; // If fail
$AggregatorId = 'SBIEPAY'; // Given by PG
$MerchantOrderNo = mt_rand(111111111,999999999);  // To uniqualy identify transaction
$MerchantCustomerID = 'NA';
$PayMode = 'NB'; // SBIPG has made NB mendatory for testing
$AccessMedium = 'ONLINE'; // Given by PG
$TranSource = 'ONLINE'; // Given by PG

$InitiateTime=$CurrentTime;
$PaymentDate=date("Y-m-d");
$PaymentBy=$login_id;

// Payment Response Entry 
$SqlResult=$PayResTable($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PostingAmount, $MerchantCurrency, $PaymentRefId, $PaymentTxnId, $MerchantOrderNo, $PaymentResCode, $PaymentType, $PayMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$MerchantId,$ServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo);

// Get latest inserted Auto Id
$PaymentId = $conn->insert_id;
if (!$SqlResult) 
{
	alert_fail($url,"Something went wrong...!!");
	exit();
}

/* 
	--------------------
		Payment code 
	--------------------
*/

// Encryption key provided by SBI PG
$key = ENCRYPTION_KEY;

// RequestParameter

// Send latest payment id in otherDetail para. ( required at the time of response to update  record )
$OtherDetails = $PaymentId.'^'.$OtherDetails;
$ArrPayReqPara = [$MerchantId,$OperatingMode,$MerchantCountry,$MerchantCurrency,$PostingAmount,$OtherDetails,$SuccessURL,$FailURL,$AggregatorId,$MerchantOrderNo,$MerchantCustomerID,$PayMode,$AccessMedium,$TranSource];


$requestParameter = implode('|',$ArrPayReqPara);

//$requestParameter = "1000270|DOM|IN|INR|300|Other|https://test.sbiepay.sbi/secure/sucess3.jsp|https://test.sbiepay.sbi/secure/fail3.jsp|SBIEPAY|ABD234|2|NB|ONLINE|ONLINE";
// If multi account then pass this para.
$multiAcPara = "100|$MerchantCurrency|NEFT||200|$MerchantCurrency|AAT";

/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data ( mcrypt lib )
    ----------------------------------------------------------------------------
*/

// $aes = new CryptAES();
// $aes->set_key(base64_decode($key));
// $aes->require_pkcs5();

// $EncryptTrans = $aes->encrypt($requestParameter);
// $EncMultiAcDetail = $aes->encrypt($multiAcPara);

/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data
    ----------------------------------------------------------------------------
*/

$aes = new Crypt_AES();
$secret=base64_decode($key);
$aes->setKey($secret);

$EncryptTrans =base64_encode($aes->encrypt($requestParameter));
$EncMultiAcDetail = base64_encode($aes->encrypt($multiAcPara));

// ***************** Encry/Dec func for php 5 and below ******************

//echo "<pre>"; print_r($ArrPayReqPara); echo "<br><br>"; print_r($EncryptTrans); print_r($EncMultiAcDetail) exit;
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
</head>
<body>
	<form name="ecom" id="ecom" method="post" action="<?php echo $RequestUrl; ?>">
		<input type="hidden" name="EncryptTrans" value="<?php echo $EncryptTrans; ?>">
		<input type="hidden" name="merchIdVal" value ="<?php echo $MerchantId; ?>"/>
        <input type="hidden" name="MultiAccountInstructionDtls" value="<?php echo $EncMultiAcDetail; ?>">
	</form>
	<script type="text/javascript">
		document.addEventListener("DOMContentLoaded", function(event) { 
		  	document.getElementById("ecom").submit();
		});
	</script>
</body>
</html>