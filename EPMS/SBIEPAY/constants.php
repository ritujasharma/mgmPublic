<?php
/*
	-------------------
	  Constant vlues 
	-------------------
*/
$ServerAddress = $_SERVER['SERVER_ADDR'];
if ($ServerAddress == '192.168.1.188') 
{
	$RedirectDomainURL = "http://192.168.1.188:81/dev/EDPS/";  // Local testing
	$PayResTable = "PaymentResponse";
}
else
{
	$RedirectDomainURL = "https://campus-iums.com/EDPS/";
	$PayResTable = "PaymentResponseTest"; // for testing
}
define('PAYMENT_REDIRECT_DOMAIN',$RedirectDomainURL);
define('PAYMENT_REQ_URL',"https://test.sbiepay.sbi/secure/AggregatorHostedListener"); // Request URL
define('RESPONSE_SUCCESS_URL', 'SBIEPAY/PayResponse.php'); // Response URL
define('RESPONSE_FAIL_URL', 'SBIEPAY/PayResponse.php'); // failure URL
define('DOUBLE_VERI_RETURN_URL','SBIEPAY/QueryStatusResponse.php');
define('DOUBLE_VERI_REQ_URL','https://test.sbiepay.sbi/secure/AggMerchantStatusQueryAction');

define('ENCRYPTION_KEY', "FIwuuLTH6yXsS3OpXHb2jg==");
define('PAYMENT_MERCHANT_ID', '1000270');

date_default_timezone_set('Asia/Kolkata');
$CurrentTime = date('Y-m-d H:i:s');
?>