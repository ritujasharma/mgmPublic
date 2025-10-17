<?php
/* 
	--------------------------------------------------------------------------
	1	Atrn	SBIePay Reference ID -  5877309384731	Varchar 20 ( optional )
	2	merchantId						1000003			Varchar 20	1000003
	3	MerchantOrderNo									Varchar100	12345 ( PaymentTxnNo in table )
	4	ReturnURL	Merchant website URL				Varchar 200
	--------------------------------------------------------------------------
*/
// include('../SBIEPAY/Crypt_mcrypt/CryptAES.php');
include('../SBIEPAY/Crypt/AES.php');
include('../SBIEPAY/constants.php');

$key = ENCRYPTION_KEY;
$MerchantId = PAYMENT_MERCHANT_ID;
$ReturnUrl = PAYMENT_REDIRECT_DOMAIN.DOUBLE_VERI_RETURN_URL;
$RequestUrl = DOUBLE_VERI_REQ_URL;

$requestParameter = "|$MerchantId|375401803|$ReturnUrl";

/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data ( mcrypt lib )
    ----------------------------------------------------------------------------
*/
// $aes = new CryptAES();
// $aes->set_key(base64_decode($key));
// $aes->require_pkcs5();

// $EncryptTrans = $aes->encrypt($requestParameter);


/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data
    ----------------------------------------------------------------------------
*/

$aes = new Crypt_AES();
$secret=base64_decode($key);
$aes->setKey($secret);

$EncryptTrans =base64_encode($aes->encrypt($requestParameter));

?>
<html>
<head>
	<meta charset="utf-8">
</head>
<body>
	<form name="DoubleVeri" id="DoubleVeri" method="post" action="<?php echo $RequestUrl; ?>">
	    <input type="hidden" name="encryptQuery" value="<?php echo $EncryptTrans; ?>">
	    <input type="hidden" name="merchIdVal" value ="<?php echo $MerchantId; ?>"/>
	    <input type="hidden" name="aggIdVal" value ="SBIEPAY"/>
	</form>
	<script type="text/javascript">
		document.addEventListener("DOMContentLoaded", function(event) { 
		  	document.getElementById("DoubleVeri").submit();
		});
	</script>
</body>
</html>
<?php
exit;

/*
	---- 
	CURL
	---- 
*/ 

$mysql_hostname = "localhost";
$mysql_user = "root";
$mysql_password = "";
$mysql_database = "EDPS_RegToConv";
$conn = new mysqli($mysql_hostname,$mysql_user,$mysql_password,$mysql_database) or die("Oops connect went wrong");
// include('../SBIEPAY/Crypt_mcrypt/CryptAES.php');
require_once ("../shared/funclib/func_fetch.php");

include('../SBIEPAY/Crypt/AES.php');
include('../SBIEPAY/constants.php');

$key = ENCRYPTION_KEY;
$MerchantId = PAYMENT_MERCHANT_ID;
$ReturnUrl = PAYMENT_REDIRECT_DOMAIN.DOUBLE_VERI_RETURN_URL;
$RequestUrl = DOUBLE_VERI_REQ_URL;

// $requestParameter = "|$MerchantId|375401803|$ReturnUrl";

$aes = new Crypt_AES();
$secret=base64_decode($key);
$aes->setKey($secret);
$SqlPendingRecord = "SELECT PaymentTxnNo FROM $PayResTable WHERE Msg IS NULL AND PaymentStat='0' AND Module = 'TestSbi' LIMIT 1";
$ResPendingRecord = fexecute($SqlPendingRecord);
while ($RowPendingRecord = farray_fetch($ResPendingRecord)) 
{
	extract($RowPendingRecord);

		$POST_DATA = "|$MerchantId|$PaymentTxnNo|".$RedirectDomainURL.'SBIEPAY/DoubleVeri.php';
		$EncryptTrans =base64_encode($aes->encrypt($POST_DATA));
		$SendData = array(
          	'encryptQuery' => $EncryptTrans,
          	'merchIdVal' => $MerchantId,
          	'aggIdVal' => 'SBIEPAY'
       	);
		// $SendData = "encryptQuery=".$EncryptTrans."&merchIdVal=".$MerchantId."&aggIdVal=SBIEPAY";

		$ApiUrl = $RequestUrl;
		$GetData=curl_init();
		curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
		curl_setopt($GetData, CURLOPT_POST, 1);
		// print_r($SendData);
		curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($GetData, CURLOPT_POSTFIELDS, http_build_query($SendData));
		$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
		$CurlError=curl_error($GetData);
		$ResponseData=curl_exec($GetData);
		$ArrOfResponse=explode(":http",$ResponseData);
		echo $FormMethodTyp = $_SERVER['REQUEST_METHOD'];
		echo "<pre>";
		var_dump($ArrOfResponse['encStatusData'])."<br>";
		var_dump($ResponseData);die();
		if(!$ResponseData){
            die('Error: "' . curl_error($GetData) . '" - Code: ' . curl_errno($GetData));
        }

		curl_close($GetData);
		echo $DecryptTrans = $aes->decrypt(base64_decode($DataToDecr));

		$ExploArr = explode('|', $DecryptTrans);
		print_r($ExploArr);
}
die();
