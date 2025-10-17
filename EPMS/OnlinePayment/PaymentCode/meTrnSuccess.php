<?php
function decryption($res_json)
{
	$key = base64_decode('4/RLVRE9GPkz6F7eScoQecl80ilMjuGnT998QX3O2DU=');       
	$iv = base64_decode('s4SbHViZv9/r/EaxTaHuLQ==');

	// $result = $_POST['response'];
	//Decryption Code //
	$ciphertext_raw = hex2bin($res_json);
	$original_plaintext = openssl_decrypt($ciphertext_raw, "AES-256-CBC", $key, $options=OPENSSL_RAW_DATA, $iv);
	$original_plaintext_array = json_decode($original_plaintext);
	return $original_plaintext_array;
}
extract($_POST);
$postData = $_POST;
$get_response_data = $postData['response'];
$original_plaintext = decryption($get_response_data);
$original_plaintext_array = json_decode($original_plaintext);
// paymentStatus
?>
<style>
	body{
	font-family:Verdana, sans-serif	;
	font-size::12px;
	}
	.wrapper{
	width:980px;
	margin:0 auto;	
	}
	table{

	}
	tr{
		padding:5px
	}
	td{
	padding:5px;	
	}
	input{
	padding:5px;	
}
</style>
<?
// $amou=$amou/100;
require_once("../../shared/config.php");
require_once("../../shared/funclib/func_fetch.php");
require_once("../../shared/funclib/func_alert.php");
require_once("../../shared/CustomFunctions.php");
require_once("../../shared/ParamConfig.php");

// extract($_POST);
//payment responses 
$udf4 = $original_plaintext_array->udf4;
$explodeudf4 = explode("|",$udf4);
$EfId = $explodeudf4[4];
$paymentStatus = $original_plaintext_array->paymentStatus;
$getepayTxnId = $original_plaintext_array->getepayTxnId;
$paymentMode = $original_plaintext_array->paymentMode;
$txnAmount = $original_plaintext_array->txnAmount;
$merchantOrderNo = $original_plaintext_array->merchantOrderNo;
if($paymentStatus == "SUCCESS")
{
	$StatusCode = 'S';
}else{
	$StatusCode = 'F';
}
//
$EncStrPayInfo=base64_decode($getAddField2);
$FirstArray=explode("^",$EncStrPayInfo);
$SecondArray=explode("*",$FirstArray[1]);
// $EfId=$SecondArray[2];
$SqlExamFormsDetails="select EfRgId, SnNo, ExmId, EfShId, EfEmId, AfId, EfCate, EfAprEsId from ExamForms where EfId='$EfId' limit 1";
$ResExamFormsDetails=fexecute($SqlExamFormsDetails);
$GetExamFormsDetails=farray_fetch($ResExamFormsDetails);
extract($GetExamFormsDetails);
if($StatusCode=='S')
{
	$SqlUpdatePaymentResponse="update PaymentResponse set PaymentRefId='$getepayTxnId', PaymentStat='1', PaymentMsg='$paymentStatus', PaymentRcpt='$paymentMode',  PaymentAmnt='$txnAmount', PaymentTime='$CurrentTime' where Module='EF' and ExmId='$ExmId' and EmId='$EfEmId' and RgNo='$EfRgId' and PaymentOrdId='$merchantOrderNo' order by PaymentId desc limit 1"; 
	$ResUpdatePaymentResponse=fexecute($SqlUpdatePaymentResponse);

	$SqlUpdatePayment="update ExamForms set EfPayStat='S' where EfId='$EfId' limit 1";
	$ResUpdatePayment=fexecute($SqlUpdatePayment);
	?><script>
	alert("Online Payment Successful Kindly Login Again...!");
	window.location.href="https://epms.mgmuhsonline.in/admin/stu_home.php#";
	
	</script><?
	exit();
}
else
{
	$SqlUpdatePayment="update ExamForms set EfPayStat='N' where EfId='$EfId' limit 1";
	$ResUpdatePayment=fexecute($SqlUpdatePayment);

	$SqlUpdatePaymentResponse="update PaymentResponse set PaymentOrdId='$merchantOrderNo', PaymentRefId='$getepayTxnId', PaymentStat='0', PaymentMsg='$paymentStatus', PaymentRcpt='$paymentMode', PaymentAmnt='$txnAmount', PaymentTime='$CurrentTime' where Module='EF' and ExmId='$ExmId' and EmId='$EfEmId' and RgNo='$EfRgId' order by PaymentId desc limit 1";
	$ResUpdatePaymentResponse=fexecute($SqlUpdatePaymentResponse);

	?><script>
	alert("Online Payment Failed Due To Some Technical Reasons : <?php echo $PaymentMessage; ?>");
	window.location.href="https://epms.mgmuhsonline.in/admin/stu_home.php#";
	</script><?
	exit();
}
?>