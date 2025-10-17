<html>
<head>
	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
	<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
	<script src="../bootstrap/js/bootstrap.min.js"></script>
	<script src="../js/jquery.min.js"></script>
	<style type="text/css">
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	</style>
</head>
<?php
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_security.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");


if(PAYMENT_REDIRECT_DOMAIN=='PAYMENT_REDIRECT_DOMAIN' or  PAYMENT_REDIRECT_DOMAIN=='')
{
	define('PAYMENT_REDIRECT_DOMAIN','http://192.168.1.188:81/dev/EDPS/');
}

///$StrPayInfo="Module*PaymentAmnt*SnNo*ExmId*EmId*UniqId*StuId*MasterType*MasterId*DueAmount^AF*260*1**2*{557C3827-B396-BF05-53CD-D72667C41640}*12*AdmissionFees*21_26*0";
$StrPayInfo=base64_decode($_REQUEST['A']);
$ArrPayInfo=explode("^", $StrPayInfo);
$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
{
    $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
}
if($Module=="AF" OR $Module=="TC" OR $Module=="LC" OR $Module=="MC"  OR $Module=="EF")
{
	if ($MasterType=="AdmissionFees") 
	{
		$url="../admin/PayAdmFeeOnline.php";
		$ArrForSInjectionMsg = ['Payment Module','Payment Amount','Session','Examination','Exam','UniqId','StuId','MasterType','MasterId','DueAmount'];
		/*To Generate Fees Payment Reciept No*/
    	/*$ChkExsPayRcptSrNo=get_val("select CId from counter where CSnNo='-11' and CounterFor='PayRcptSrNo' limit 1","CId");
	    if($ChkExsPayRcptSrNo=='')
	    {
	        $InsPayRcptSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'PayRcptSrNo', '0', '0')";
	        $ResPayRcptSrNoCounter=fexecute($InsPayRcptSrNoCounter);
	    }    
	    $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='PayRcptSrNo'","Counter");
	    $NewCounter = $OldCounter+1;

	    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
        $A= substr($SnYear,2,2);
        $B= substr($SnYear,7,9);
        $AcdYear = $A.$B;

        $RcptNo = sprintf("%06d", $NewCounter);

	    $PayFeesRcptNo = "AF".$AcdYear.$RcptNo;
	    $PaymentBillNo=$PayFeesRcptNo;*/
	    /*To Generate Fees Payment Reciept No*/
	}
	elseif ($MasterType=="Invoice") 
	{
		$url="../admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
	}
	elseif($MasterType=="Mandate")
	{
		$url="../admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
	}
	elseif ($MasterType=="TCLC") 
	{
		$url="../admin/ApplyTcLcReq.php";
	}
	elseif ($MasterType=="ExamForm") 
	{
		$url="../admin/ExamFormViewHBSU.php";
	}
}
elseif($Module=="MA")
{
	$url="../admin/MeritCourseColgPreference.php";
	$ArrForSInjectionMsg = ['Payment Module','Payment Amount','Session','UniqId','StuId','MasterId'];
	$EsId = $MasterId;
}
elseif($Module=="CET")
{
	$url="../admin/ApplyForPgCet.php";
	$ArrForSInjectionMsg = ['Payment Module','Payment Amount','Session','UniqId','StuId','MasterId'];
}
elseif ($Module == 'CC') 
{
	// CC Convocation Certficate application
	$url="../admin/StuConvoCerti.php";
	$ArrForSInjectionMsg = ['Payment Module','Payment Amount','Session','Examination','Exam'];
}
else
{
	$url = PAYMENT_REDIRECT_DOMAIN;
}

SqlInjectionChk($ArrPayInfoHeaders,$ArrForSInjectionMsg,'1',$url);
SqlInjectionChk($ArrPayInfoValues,$ArrForSInjectionMsg,'1',$url);

	$TxnDate = date("YmdHis");
	$AppTranID = uniqid();  //rand(10,100)  mt_rand(10,100)
	// $AppTranID = mt_rand(111111111,999999999);  //rand(10,100)  mt_rand(10,100)
	$ServiceName = PAYMENT_SERVICE_NAME;
	$ServiceID = PAYMENT_SERVICE_ID;

	// Mamta
	$ChkDupTxnNo = get_val("SELECT PaymentTxnNo FROM PaymentResponse WHERE PaymentTxnNo = '$AppTranID' LIMIT 1","PaymentTxnNo");
	while (true)
	{
		if ($AppTranID == $ChkDupTxnNo) { $AppTranID = uniqid(); }
		else { break; }
	}
	
	if(PAYMENT_MERCHANT_ID=='PAYMENT_MERCHANT_ID' or PAYMENT_MERCHANT_ID=='')
	{
		//$MerchantID = "IUMS@2006047302";
		alert_fail($url,'Please Configure the Merchant Id');//add MerchantID in Paramconfig
	}
	elseif(PAYMENT_MERCHANT_KEY=='PAYMENT_MERCHANT_KEY' or PAYMENT_MERCHANT_KEY=='')
	{
		//$Password = "d5HqSxp8eNeJw7P";//TEST KIT PASSWORD
		//$Password = "sK3H2nqOzTdKtbx";//LIVE KIT PASSWORD
		alert_fail($url,'Please Configure the Merchant Key');//add MerchantKey in Paramconfig
	}
	elseif(PAYMENT_RESP_URL_1=='PAYMENT_RESP_URL_1' or PAYMENT_RESP_URL_1=='')
	{
		//$ReturnUrl = PAYMENT_REDIRECT_DOMAIN."MOPG/PayResponse.php";
		alert_fail($url,'Please Configure the response url');
	}
	elseif(PAYMENT_PAY_URL_1=='PAYMENT_PAY_URL_1' or PAYMENT_PAY_URL_1=='')
	{
		//$RequestUrl = "http://testpg.mahaonlinegov.in/PGWAY/PaymentInitHTTPRequest.aspx";//OLDTEST KIT PG URL
		//$RequestUrl = "http://testpg.mahaitgov.in/PGWAY/PaymentInitHTTPRequest.aspx";//OLDTEST KIT PG URL
		//$RequestUrl = "https://molpg.mahaonline.gov.in/PGWAY/PaymentInitHTTPRequest.aspx";//LIVE KIT PG URL
		alert_fail($url,'Please Configure the Pay url');
	}
	$MerchantID = PAYMENT_MERCHANT_ID;
	$Password = PAYMENT_MERCHANT_KEY;
	$ReturnUrl = PAYMENT_REDIRECT_DOMAIN.PAYMENT_RESP_URL_1;
	$RequestUrl = PAYMENT_PAY_URL_1;

/*date_default_timezone_set('Asia/Kolkata');
date_default_timezone_set('UTC');
$CurrentTime = date('Y-m-d H:i:s');*/

$PaymentCrncy='INR';
$PaymentTxnNo=$AppTranID;
$PaymentType='1';
$PaymentMode="ONLINE";
//$PaymentTime=$CurrentTime;
$InitiateTime=$CurrentTime;
$PaymentDate=date("Y-m-d");
$PaymentBy=$login_id;

/*Old Version
///$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$ServiceID,$ServiceName);*/

/*New Version*/
$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$ServiceID,$ServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo);

$PaymentId = $conn->insert_id;

if (!$SqlResult) 
{
	alert_fail($url,"Something went wrong...!!");
	exit();
}

if ($Module == "AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC") 
{
	if ($MasterType=="AdmissionFees" OR $MasterType=="Invoice" OR $MasterType=="Mandate" OR $MasterType=="TCLC") 
	{
	    $amount=$PaymentAmnt;
		///echo $StrPayInfo="|".$Module."|".$StuUniqId."|".$StuId."|".$EmId."|".$amount."|".$MasterType."|";
		$Udf1 = $MasterId;
		$Udf2 = $EmId;
		if ($MasterType=="AdmissionFees") 
		{
			///echo $Udf2 = $EmId."_".$DueAmount;
			$Udf2 = $EmId;
			//To Update Counter Of Fees Payment Recipt Serial No.
			/*$UpdCounter = "UPDATE counter set `Counter` ='$NewCounter' where `CounterFor`='PayRcptSrNo'";
        	$ResUpdCounter=fexecute($UpdCounter);*/
		}
		
		//$Udf3 = $SnNo;
		$Udf3 = $ServiceID;
		$Udf4 = $PaymentId;
		$Udf5 = $Module."_".$MasterType;
	}	
}
elseif($Module == "MA")
{
    $amount=$PaymentAmnt;
	$Udf1 = $MasterId;
	$Udf2 = $StuId;
	$Udf3 = $ServiceID;  //ServiceId
	$Udf4 = $PaymentId;
	$Udf5 = $Module;
}
elseif($Module == "EF")
{
    $amount=$PaymentAmnt;
	$Udf1 = $EfId;
	//$Udf2 = $StuId."_".$ElgId;
	$Udf2 = $ElgId;
	$Udf3 = $ServiceID;  //ServiceId
	$Udf4 = $PaymentId;
	$Udf5 = $Module;
}
elseif($Module == "CC")
{
	// convocation application
    $amount=$PaymentAmnt;
	$Udf1 = $MasterId;
	$Udf2 = $RgNo;
	$Udf3 = $ServiceID;  //ServiceId
	$Udf4 = $PaymentId;
	$Udf5 = $Module;
}
else
{
	$amount=$PaymentAmnt;
	$Udf1 = $MasterId;
	$Udf2 = $StuId;
	$Udf3 = $ServiceID;  //ServiceId
	$Udf4 = $PaymentId;
	$Udf5 = $Module;
}


$Email = $StuEmailId;
$Mobile = $StuMobNo;
$StudPayeeName = get_val("SELECT concat(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) as StuName from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuName");
if ($StudPayeeName == '') 
{
	$StudPayeeName = get_val("SELECT Name as StuName from icrregnforms where FormNo='$MasterId'","StuName");
}
$StudPayeeName = RemoveSpecialChar($StudPayeeName);
?>
<body>
	<form id='myForm' name='myForm' action='<?php echo $RequestUrl;?>' method='post' enctype="application/x-www-form-urlencoded"> 
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<input type="hidden" name="SID" value="<?php echo $ServiceID;?>" />
		<input type="hidden" name="ID" value="<?php echo $MerchantID;?>" /> 
		<input type="hidden" name="Password" value="<?php echo $Password;?>" />
		<input type="hidden" name="AppTranID" value="<?php echo $AppTranID;?>" /> 
		<input type="hidden" name="Amt" value="<?echo $amount;?>" />
		<input type="hidden" name="IsReceipt" value="False" />
		<input type="hidden" name="Email" value="<?echo $Email;?>"/>
		<input type="hidden" name="Mobile" value="<?echo $Mobile;?>"/>
		<input type="hidden" name="Udf1"value="<?php echo $Udf1;?>" /> 
		<input type="hidden" name="Udf2" value="<?php echo $Udf2;?>" /> 
		<input type="hidden" name="Udf3" value="<?php echo $Udf3;?>"/> 
		<input type="hidden" name="Udf4" value="<?php echo $Udf4;?>"/>
		<input type="hidden" name="Udf5" value="<?php  echo $Udf5;?>"/>
		<input type="hidden" name="RU" value="<?php echo $ReturnUrl;?>" />
		<input type="hidden" name="Name" value="<?php echo $StudPayeeName;?>" />
	</form>
</body>
<script>
	function getData()
	{
		var d = new Date();
		var n = d.getTime();
		var merchantTxnNo = n +  '' +randomFromTo(0,1000);
		
		document.getElementById("merchantTxnNo").value = merchantTxnNo;
		return true;
	}
	function randomFromTo(from, to){
		return Math.floor(Math.random() * (to - from + 1) + from);
	}
	/*setTimeout(function(){ 
		$.ajax({
			type: "post",
			url: "<?php echo $RequestUrl;?>",
			data: $("#myForm").serialize(),
			// data:  new FormData($("#myForm")[0]),
			beforeSend: function() {
				//$(loader_class).show();
			},
			success: function(response) {
				console.log("response", response);
				var strArray = response.split(/:(.+)/);
				var pay_url = strArray[1]+"?payreq="+strArray[0];
				console.log("strArray", strArray);
				window.location.replace(pay_url);
				//$(loader_class).hide();
			}
		});
	}, 3000);*/	
</script>
<?
$ch = curl_init($RequestUrl);
////curl_setopt($ch, CURLOPT_HTTPHEADER, array('Access-Control-Allow-Origin:192.168.1.188:81'));For local
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"SID=$ServiceID&ID=$MerchantID&Password=$Password&AppTranID=$AppTranID&Amt=$amount&IsReceipt=False&Email=$Email&Mobile=$Mobile&Udf1=$Udf1&Udf2=$Udf2&Udf3=$Udf3&Udf4=$Udf4&Udf5=$Udf5&RU=$ReturnUrl&Name=$StudPayeeName");
$curl_scraped_page = curl_exec($ch);
if ($curl_scraped_page) 
{
	$ArrOfResponse=explode(":http",$curl_scraped_page);
	// save the ArrofResponse code in PaymentReponse table
	$UpdPayResSql = "UPDATE PaymentResponse SET PgId ='".$ArrOfResponse[0]."' where PaymentId ='".$PaymentId."' limit 1";
	$UpdPayRes=fexecute($UpdPayResSql);

	$RedirectPgUrl="http".$ArrOfResponse[1]."?payreq=".$ArrOfResponse[0];
	curl_close($ch);
	echo "<script>location='$RedirectPgUrl'</script>";
}
else
{
	alert_fail($url,"Error Occured...!!");
	exit();
}

/*header("Location:".$RedirectPgUrl);die();
$ch1 = curl_init($RedirectPgUrl);
curl_setopt($ch1, CURLOPT_HTTPHEADER, array('Access-Control-Allow-Origin:192.168.1.188:81'));
curl_setopt($ch1, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true); 
$curl_scraped_page1 = curl_exec($ch1); 
print_r($curl_scraped_page1);
curl_close($ch1);*/
?>
</html>