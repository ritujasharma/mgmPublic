<?php
// include('../SBIEPAY/Crypt_mcrypt/CryptAES.php');
include('../SBIEPAY/Crypt/AES.php');
include('../SBIEPAY/constants.php');

$StatusData = $_REQUEST['encStatusData'];
$key = ENCRYPTION_KEY;

// $encStatusData variable will be sent by SBIPG as response para


/* 
    ----------------------------------------------------------------------------
    Encrypt data using given functions to encode data ( mcrypt lib )
    ----------------------------------------------------------------------------
*/

// $aes = new CryptAES();
// $aes->set_key(base64_decode($key));
// $aes->require_pkcs5();

$aes = new Crypt_AES();
$secret=base64_decode($key);
$aes->setKey($secret);

if ($StatusData)
{
	$DoubleVeriTranStatus = 1;
	include('PayResponse.php');
}
else
{
	die("Please try again...");
}
