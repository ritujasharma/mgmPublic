<?
require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");

define('PAYMENT_REDIRECT_DOMAIN','');

$StrPayInfo=base64_decode($_REQUEST['A']);
$ArrPayInfo=explode("^", $StrPayInfo);
$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
{
    $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
}	

if ($Module == "AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC") 
{
	if ($MasterType=="AdmissionFees" OR $MasterType=="Invoice" OR $MasterType=="Mandate" OR $MasterType=="TCLC") 
	{
		$Module=$Module;
	    $amount=$PaymentAmnt;
		///echo $StrPayInfo="|".$Module."|".$StuUniqId."|".$StuId."|".$EmId."|".$amount."|".$MasterType."|";
	}	
}
else 
{
	$StuId=base64_decode($_REQUEST['C']);
	$StuCetId=base64_decode($_REQUEST['A']);
	$StuUniqId=base64_decode($_REQUEST['B']);
	$Sql="SELECT  `StuMobNo`, `StuEmailId` FROM `TabStuAddress` WHERE StuUniqId='$StuUniqId' limit 1";
	$ResStuAddress=fexecute($Sql);
	while($data=farray_fetch($ResStuAddress))
	{
		extract($data);
		$email=$StuEmailId;
		$mobile=$StuMobNo;
	}

	$SqlCtCetStuRequest="SELECT * FROM `CtCetStuRequest` where StuId='$StuId' and StuUniqId='$StuUniqId' and  StuCetId='$StuCetId' limit 1";
	$ResSqlCtCetStuRequest=fexecute($SqlCtCetStuRequest);
	$DataResSqlCtCetStuRequest=farray_fetch($ResSqlCtCetStuRequest);
	extract($DataResSqlCtCetStuRequest);
	$amount=$StuPayAmount;
	$Module="CET";
	$StrPayInfo="|".$Module."|".$StuCetId."|".$SnNo."|".$StuPayAmount."|";
}


$algo="SHA256";
$randnum = rand(111111111,999999999);
$txnDate = date("YmdHis");
$href=PAYMENT_REDIRECT_DOMAIN."CampusOnlinePayment/PaymentCode1/meTrnSuccess.php";
$msg=$StuUniqId.$StrPayInfo.$amount.'356'.$email.$mobile.PAYMENT_MERCHANT_ID.$randnum.'0'.$href.'SALE'.$txnDate;
$key= PAYMENT_MERCHANT_KEY;
$raw_opt="false";
$a= hash_hmac($algo,$msg,$key);
//below all filleds are used to generate a hash///

$PaymentType='1';
$PaymentMode="ONLINE";
$PaymentTime=$CurrentTime;
$PaymentDate=date("Y-m-d");
$PaymentBy=$login_id;
$PaymentCrncy='INR';
$PaymentTxnNo =$randnum;

$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);
if (!$SqlResult) 
{
	if($Module=="AF")
	{
		if ($MasterType=="AdmissionFees") 
		{
			$url="../../admin/PayAdmFeeOnline.php";
		}
		elseif ($MasterType=="Invoice") 
		{
			$url="../../admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
		}
		elseif($MasterType=="Mandate")
		{
			$url="../../admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
		}
	}
	elseif($Module=="TC" OR $Module=="LC" OR $Module=="MC")
	{
		if ($MasterType=="TCLC") 
		{
			$url="../../admin/ApplyTcLcReq.php";
		}
	}
	alert_fail($url,"Something went wrong...!!");
	exit();
}

?>
<html>
<head>
</head>
<body>
	<form id='myForm' name='myForm' action='https://qa.phicommerce.com/pg/api/sale' method='post' enctype="application/x-www-form-urlencoded"> 
		<input type="hidden" name="merchantID" value="<? echo PAYMENT_MERCHANT_ID;?>" /> 
		<input type="hidden" name="merchantTxnNo" value="<? ECHO $randnum;?>" />
		<input type="hidden" name="amount" value="<? echo $amount;?>" /> 
		<input type="hidden" name="currencyCode" value="356" />
		<input type="hidden" name="payType" value="0" />
		<input type="hidden" name="customerEmailId" value="<? echo $email;?>" />
		<input type="hidden" name="transactionType" value="SALE" />
		<input type="hidden" name="txnDate" value="<?echo $txnDate;?>" />
		<input type="hidden" name="customerMobileNo" value="<? echo $mobile;?>" />
		<input type="hidden" name="secureHash" value="<? echo $a;?>" /> 
		<input type="hidden" name="returnURL" value="<? echo $href?>" /> 
		<!-- <INPUT TYPE="submit" value="CheckOut"> -->
		<input type="hidden" name="addlParam1" id="addlParam1" value="<? echo $StuUniqId; ?>" />
		<input type="hidden" name="addlParam2" id="addlParam2" value="<? echo $StrPayInfo; ?>" />	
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
	setTimeout(function(){ document.myForm.submit(); }, 3000);	
</script>
</html>


