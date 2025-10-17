<?php
require_once("../../shared/config.php");
require_once("../../shared/funclib/func_fetch.php");
require_once("../../shared/CustomFunctions.php");
function encryption($req_json)
{
	$key = base64_decode('4/RLVRE9GPkz6F7eScoQecl80ilMjuGnT998QX3O2DU=');       
	$iv = base64_decode('s4SbHViZv9/r/EaxTaHuLQ==');

	// Encryption Code //
	$ciphertext_raw = openssl_encrypt($req_json, "AES-256-CBC", $key, $options = OPENSSL_RAW_DATA, $iv);
	$ciphertext = bin2hex($ciphertext_raw);
	$newCipher = strtoupper($ciphertext);
	return $newCipher;
}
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
// echo "<pre>";
// print_r($_POST);
// echo "working on payment clearance";
die;
// $obj = new AWLMEAPI();
// foreach($AllStudData as $IndexRgNo => $SingleEfId)
$combined_array =array_combine($AllStudData,$AllStudRgId);
foreach($ApprovStud as $IndexRgNo => $SingleEfId)
{
	$SingleRgNo			= $combined_array[$SingleEfId];
	$SqlPaymentResponse	="select PaymentOrdId as merchantTransactionId, PaymentId, EfId, PaymentTime as transactionDate, PaymentAmnt  from PaymentResponse where EfId=$SingleEfId and RgNo=$SingleRgNo and Module='EF'";
	$ResPaymentResponse =fexecute($SqlPaymentResponse);
	while($GetPaymentResponse=farray_fetch($ResPaymentResponse))
	{
		$merchantTransactionId = $GetPaymentResponse['merchantTransactionId'];
		$EfId = $GetPaymentResponse['EfId'];
		$transactionDate = $GetPaymentResponse['transactionDate'];
		$PaymentAmnt = $GetPaymentResponse['PaymentAmnt'];
		$Mobile = $GetPaymentResponse['Mobile'];
		$req = array(
			"mid" => 1052902,
			"amount" => $PaymentAmnt,
			"merchantTransactionId" => $merchantTransactionId,
			"transactionDate" => $transactionDate,
			"terminalId" => "Getepay.idbibank374798@icici",
			"udf1" => "",
			"udf2" => "",
			"udf3" => "", 
			"udf4" => "",
			"udf5" => "",
			"udf6" => "",
			"udf7" => $SingleRgNo,
			"udf8" => "",
			"udf9" => "",
			"udf10" => "",
			"ru" => "http://192.168.1.38/Dev/EPMS/OnlinePayment/PaymentCode/MgmCheckPayStat.php",
			"callbackUrl" => "",
			"currency" => "INR",
			"paymentMode" => "ALL",
			"bankId" => "",
			"txnType" => "single",
			"productType" => "IPG",
			"txnNote" => "Colony world Txn",
			"vpa" => "Getepay.idbibank374798@icici"
		);

	// print_r($req);
	$req_json       = json_encode($req);
	$ecrypted_req   = encryption($req_json);
	// curl post 
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://portal.getepay.in:8443/getepayPortal/pg/generateInvoice',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS =>'{"mid":"1052902","terminalId":"Getepay.idbibank374798@icici","req":'.$ecrypted_req.'}',
	CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json'
	),
	));

	$curl_data = curl_exec($curl);
	curl_close($curl);
	//curl close
	$get_response_data = json_decode($curl_data);
	// print_r($get_response_data);
	$result = $get_response_data->response;
	$original_plaintext = decryption($result);
	print_r($get_response_data);
	print_r($result);
	print_r($original_plaintext);
	$test = $original_plaintext->udf4;
	$explodeudf4 = explode("|",$test);
	echo $EfId = $explodeudf4[4];
	echo $paymentStatus = $original_plaintext->paymentStatus;
	echo $getepayTxnId = $original_plaintext->getepayTxnId;
	echo $paymentMode = $original_plaintext->paymentMode;
	echo $txnAmount = $original_plaintext->txnAmount;
	echo $merchantOrderNo = $original_plaintext->merchantOrderNo;
	// 	unset($response);
	// 	//echo "<br>".$mId."-->".$enc_key."-->".$orderId."-->".$pgMeTrnRefNo;
	// 	$response = $obj->getTransactionStatus($mId,$orderId,$pgMeTrnRefNo,$enc_key);
	// 	//print_r($response); die();
	// 	$TransRefNo=$response->getAddField8();
	// 	$StatusCode=$response->getStatusCode();
	// 	$PaymentMessage=$response->getStatusDesc();
	// 	$amou=$response->getTrnAmt();
	// 	$amou=$amou/100;
		
	// 	$DataArray[]=$LogString=array("Table"=>"PaymentResponse",'RgNo'=>$SingleRgNo,"EfId"=>$SingleEfId,"StatusCode"=>$StatusCode,"PaymentMessage"=>$PaymentMessage,"TransRefNo"=>$TransRefNo,"PaymentOrdId"=>$orderId,"response"=>$response);
	// 	$LogFileName="PaymentGeatewayApiLogs.txt";
	// 	$Module="MgmWorldLinePG";
	// 	CreateErrorLog($LogFileName,$Module,$LogString);

	// 	if($StatusCode=='S')
	// 	{
	// 		$SqlUpdatePaymentResponse="update PaymentResponse set PaymentRefId='$TransRefNo', PaymentStat='1', PaymentMsg='$PaymentMessage', PaymentRcpt='$PaymentRcpt',  PaymentAmnt='$amou', PaymentTime='$CurrentTime', PaymentBy='$login_id' where PaymentId='$PaymentId' limit 1";
	// 		$ResUpdatePaymentResponse=fexecute($SqlUpdatePaymentResponse);

	// 		$SqlUpdatePayment="update ExamForms set EfPayStat='S' where EfId='$SingleEfId' limit 1";
	// 		$ResUpdatePayment=fexecute($SqlUpdatePayment);
	// 	}
	}
}

?>
<!-- <script src="../../js/jquery.min.js"></script>
<script src="../../js/ajax_js.js"></script>
<table id="myTable" class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center;">Sr No.</th>
			<th style="text-align:left;">PR No.</th>
			<th style="text-align:left;">Exam Form Id</th>
			<th style="text-align:center;">Status</th>
			<th style="text-align:center;">Payment Message</th>
			<th style="text-align:center;">TransRefNo</th>
			<th style="text-align:center;">PaymentOrdId</th>
			<th style="text-align:center;">Response</th>
		</tr>
	</thead>
	<tbody>
<?php

// if($PayClearanceMode=='Bulk')
// {
// 	$Counts=1;
// 	echo "<h2>Find Synchronization Details : -> </h2>";
// 	foreach($DataArray as $OneElelement){
		?>
		<tr>
			<td style="text-align:center;"><?php echo $Counts++; ?></td>
			<td style="text-align:left;"><?php echo $OneElelement['RgNo']; ?></td>
			<td style="text-align:left;"><?php echo $OneElelement['EfId']; ?></td>
			<td style="text-align:center;"><?php echo $OneElelement['StatusCode']; ?></td>
			<td style="text-align:center;"><?php echo $OneElelement['PaymentMessage']; ?></td>
			<td style="text-align:center;"><?php echo $OneElelement['TransRefNo']; ?></td>
			<td style="text-align:center;"><?php echo $OneElelement['PaymentOrdId']; ?></td>
			<td style="text-align:center;"><?php print_r($OneElelement['response']); ?></td>
		</tr>
	</tbody>
	<?php
	// }
	?>
	<script>
		alert("Synchronization Completed...!");
		ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuDataBulk");
	</script>
	<?php
// }
// else{
	?>
	<script>
		alert("Synchronization Completed...!");
		ajax_combo3("./../admin/PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuData");
	</script>-->
	<?php 
// }

