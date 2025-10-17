<?php
// echo "<pre>";
// print_r($_POST);die;
$mid = $_POST['mid'];
$paymentId = $_POST['paymentId'];
$referenceNo = $_POST['referenceNo'];
$status = $_POST['status'];
$terminalId = $_POST['terminalId'];
$request = array(
    'mid'         => $mid,
    'paymentId'   => $paymentId,
    'referenceNo' => "",
    'status'      => "",
    'terminalId'  => $terminalId
);

$json_requset = json_encode($request);
$key = base64_decode('JoYPd+qso9s7T+Ebj8pi4Wl8i+AHLv+5UNJxA3JkDgY=');
$iv = base64_decode('hlnuyA9b4YxDq6oJSZFl8g==');

// Encryption Code
$ciphertext_raw = openssl_encrypt($json_requset, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
$ciphertext = bin2hex($ciphertext_raw);
$newCipher = strtoupper($ciphertext);

$request = array(
    "mid" => $mid,
    "terminalId" => $terminalId,
    "req" => $newCipher
);
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://pay1.getepay.in:8443/getepayPortal/pg/invoiceStatus',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($request), // ✅ Correct way to send JSON
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false
));

$result = curl_exec($curl);
curl_close($curl);

$jsonDecode = json_decode($result);
$jsonResult = $jsonDecode->response;

// Decrypt the response
$ciphertext_raw = hex2bin($jsonResult);
$original_plaintext = openssl_decrypt($ciphertext_raw, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);

// Decode the decrypted JSON
$data = json_decode($original_plaintext);

// Print the decoded JSON in a simple format
print_r($data);
print_r($data->txnStatus);
?>