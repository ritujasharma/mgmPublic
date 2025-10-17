<?
$headers = getallheaders();
$requestHeaders = array(
    /*'Api-Id',
    'Requesting-Source-System-Id',
    'Requester-Identity',
    'Request-Datetime',
    'Last-Receive-Data-Datetime',
    'Request-Id',
    'Token'*/
    'Content-Type',
    'Authorization',
    'UserName',
    'Pwd'
);

foreach($requestHeaders as $headerkey)
{
    if (!array_key_exists($headerkey, $headers)) 
    {
        http_response_code(400);
        $response['failure_response']['code'] = '400';
        $response['failure_response']['message'] = "Bad Request - Your request is missing ".str_replace('-', ' ', $headerkey)." header.";
        die(json_encode($response));
    }
}
// verify the ip
/$whitelistedip = $this->getWhiteListedIp();
$myip = $_SERVER['REMOTE_ADDR'];
$apikey = $this->getAPIKey();
$key = $headers['Token'];
/* if(!in_array($myip, $whitelistedip) && empty($key)){
 die('You are not authorised to access this API - Please white list your IP.');
 } */
/
if($key !== $apikey)
{
    http_response_code(406);
    $response['authorization'] = $headers['Authorization'];
    $response['username'] = $headers['UserName'];
    $response['failure_response']['code'] = 406;
    $response['failure_response']['message'] = "not acceptable";
    die(json_encode($response));
}

$jsonDataString = file_get_contents('php://input'); 

$payload = (array) json_decode($jsonDataString);

$data = (array) $payload['Data'];

$data['data'] = $jsonDataString;

?>