<?php	
	require_once("../../shared/config.php");
	require_once("../../shared/funclib/func_fetch.php");
	require_once("../../shared/funclib/func_alert.php");
	require_once("../../shared/CustomFunctions.php");
	require_once("../../shared/ParamConfig.php");
	extract($_POST);
	$udf4 = $_REQUEST['udf4'];
	$explodeudf4 = explode("|",$udf4);
	$EfId = $explodeudf4[4];
	$merchantOrderNo = $_REQUEST['merchantOrderNo'];
	$amount = $_REQUEST['amount'];
	$EncStrPayInfo=base64_decode($addField2);
	$FirstArray=explode("^",$EncStrPayInfo);
	$SecondArray=explode("*",$FirstArray[1]);
	// $EfId=$SecondArray[2];
	$SqlExamFormsDetails="select EfRgId, SnNo, ExmId, EfShId, EfEmId, AfId, EfCate, EfAprEsId from ExamForms where EfId='$EfId' limit 1";
	$ResExamFormsDetails=fexecute($SqlExamFormsDetails);
	$GetExamFormsDetails=farray_fetch($ResExamFormsDetails);
	extract($GetExamFormsDetails);
	// $SqlResultArray  = array(
	// 	$StrPayInfo, "EF", $SnNo, $ExmId, $EfEmId, $EfShId, $EfRgId, $AfId, $EfId, $EfCate, $EfAprEsId, $merchantTransactionId, $amount, 'INR', $TransRefNo, '1', 'ONLINE', '0', $PaymentMessage, $PaymentRcpt, $CurrentTime, $login_id
	// );
	// print_r($SqlResultArray);
	// (
	// 	[0] => 
	// 	[1] => EF
	// 	[2] => 26
	// 	[3] => 242
	// 	[4] => 679
	// 	[5] => 2131
	// 	[6] => 12210100150
	// 	[7] => 23472
	// 	[8] => 26826
	// 	[9] => X
	// 	[10] => |13907|13908|13909|
	// 	[11] => 
	// 	[12] => 10000.00
	// 	[13] => INR
	// 	[14] => 
	// 	[15] => 1
	// 	[16] => ONLINE
	// 	[17] => 0
	// 	[18] => 
	// 	[19] => 
	// 	[20] => 2024-01-12 05:53:53pm
	// 	[21] => 8015
	// )
	// die;
	// ($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$PaymentServiceId,$PaymentServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo,$PaymentTotAmnt)
	 $SqlResult=PaymentResponse($StrPayInfo, "EF", $SnNo, $ExmId, $EfEmId, $EfShId, $EfRgId, $AfId, $EfId, $EfCate, $EfAprEsId, $merchantTransactionId, $amount, 'INR', $TransRefNo, '1', 'ONLINE', '0',NULL, NULL, NULL, NULL, NULL,$CurrentTime,$login_id,'', '','','','','','','',NULL,'');

	 // $PaymentMessage, $PaymentRcpt, 
	// echo $SqlResult;die;
	/////////////////////////////////////////////// NEW Payment Gateway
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
	$all_req        = $_POST;
	$req_json       = json_encode($all_req);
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
	$result = $get_response_data->response;
	$original_plaintext = decryption($result);
	$action_url = $original_plaintext->paymentUrl;
	
		?>
			<h4 align="center">Redirecting To Payment Please Wait..</h4>
			<h4 align="center">Please Do Not Press Back Button OR Refresh Page</h4>
	<script  type="text/javascript">
		window.location.href = "<?php echo $action_url; ?>";
	</script>

