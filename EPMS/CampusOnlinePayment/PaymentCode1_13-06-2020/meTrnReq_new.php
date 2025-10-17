<?
require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");

extract($_POST);

$StuUniqId=base64_decode($_REQUEST['B']);
//below is used for the revaluation form payment///
$RevalPayStat=base64_decode($_REQUEST['A']);
if($RevalPayStat=='N')
{
	$RgNo=base64_decode($_REQUEST['R']);
}
//below is used for the examform payment///


if($StuUniqId)
{
	$StuCetId=base64_decode($_REQUEST['A']);
	$Sql="SELECT  `StuMobNo`, `StuEmailId` FROM `TabStuAddress` WHERE StuUniqId='$StuUniqId' limit 1";
	$ResStuAddress=fexecute($Sql);
	while($data=farray_fetch($ResStuAddress))
	{
		
		extract($data);
		$email=$StuEmailId;
		$mobile=$StuMobNo;
	}
	$StuPayAmount=get_val("select StuPayAmount from CtCetStuRequest where StuCetId='$StuCetId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuPayAmount");
	$amount=$StuPayAmount;
	$href="http://campus-iums.com/EDPS/admin/ApplyForPgCet.php";
	
} 
elseif($RgNo)
{
	if($RevalPayStat=='N')
	{
		$EfEmId=base64_decode($_REQUEST['C']);
		$ExmId=base64_decode($_REQUEST['D']);
		$SqlReval="select RevalAmount from CtStuRevalRequest where RgNo='$RgNo' and EmId='$EfEmId' and ExmId='$ExmId' and EntryStat='1' order by RevalId desc limit 1";
		$ResReval=fexecute($SqlReval);
		while($data=farray_fetch($ResReval))
		{
			extract($data);
			$amount=$RevalAmount;
		}
		$href="http://campus-iums.com/EDPS/admin/StuRevalReqst.php";
	}
	else
	{
		$ArrPayInfo=explode("^", $StrPayInfo);
		$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
		$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

		//$ArrayOfPaymentDetails=["PayUrl", "ResponseUrl", "FeesAmount", "EfId", "RgNo","AfId", "EfCate", "SnNo", "ExmId", "EmId", "ShId" , "PayEsId"];
		$ArrayOfPaymentDetails=["PayUrl", "ResponseUrl", "FeesAmount"];
		foreach($ArrayOfPaymentDetails as $Key => $Value)
		{
			$Position='';
			if(in_array($Value, $ArrPayInfoHeaders))
			{
				$Position=array_search($Value, $ArrPayInfoHeaders);
				$$Value=$ArrPayInfoValues[$Position];
			}
		}
		$NotUsedArrayOfPaymentDetails=["PayUrl", "ResponseUrl","RgNo","AfId", "EfCate", "SnNo", "ExmId", "EmId", "ShId" , "PayEsId"];
		foreach($NotUsedArrayOfPaymentDetails as $Key => $Value)
		{
			$Position='';
			if(in_array($Value, $ArrPayInfoHeaders))
			{
				$Position=array_search($Value, $ArrPayInfoHeaders);
				unset($ArrPayInfoHeaders[$Position]);
				unset($ArrPayInfoValues[$Position]);
			}
		}
		unset($ArrPayInfo);
		$ArrPayInfo[]=implode("*",$ArrPayInfoHeaders);
		$ArrPayInfo[]=implode("*",$ArrPayInfoValues);
		
		$StrPayInfo=implode("^",$ArrPayInfo);
		
		$SqlExam="SELECT  `Mobile`, `EMail` FROM `icrregnforms` WHERE RgNo='$RgNo' limit 1";
		$ResExam=fexecute($SqlExam);
		while($data=farray_fetch($ResExam))
		{
			extract($data);
			$email=$EMail;
			$mobile=$Mobile;
		}
			
		//$StuPayAmount=get_val("select StuPayAmount from CtCetStuRequest where StuCetId='$StuCetId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuPayAmount");
		$amount=$FeesAmount;
		$Chk1=$SnNo.",".$ExmId.",".$EmId.",".$ShId.",".$RgNo.",".$AfId.",".$EfId.",".$EfCate.",".$PayEsId.",".$FeesAmount.",".$login_id.",".$ElgId;
		
	}
}
$algo="SHA256";
$randnum = rand(111111111,999999999);
$EncStrPayInfo=base64_encode($StrPayInfo);
$msg=$EncStrPayInfo.$amount.'356'.$email.$mobile.'T_00117'.$randnum.'0'.$ResponseUrl.'SALE'.'20160803101010';
$key="c84b2f015d854e7c9ad523986ef86c79";
$raw_opt="false";
$a= hash_hmac($algo,$msg,$key);//below all filleds are used to generate a hash///
?>
<html>
<head>
</head>
<body>
<div id="form" style="display:none;"><!--form url form post is coming from paramconfig $payUrl(PAYMENT_PAY_URL_1)-->
    <form id='myForm' name='myForm' action='<?echo $PayUrl;?>' method='post' enctype="application/x-www-form-urlencoded"> 
		<table width="40%" height="100" border='1' align="center"><caption><font size="4" color="blue"><b>Integration Kit</b></font></caption></table>
			<table width="40%" height="100" border='1' align="center">
				<tr>
					<td>Parameter Name:</td><td>Parameter Value:</td>
				</tr>
				<tr>
					<td colspan="2"> Compulsory information</td>
				</tr>
				<tr> 
					<td>Merchant Id	:</td><td><input type="hidden" name="merchantID" value="T_00117" /> </td>
				</tr>
				<tr>
					<td>Merchant TxnNo:</td><td><input type="text" name="merchantTxnNo" value="<? ECHO $randnum;?>" /> </td>
				</tr>
				<tr>
					<td>Amount	:</td><td><input type="text" name="amount" value="<? echo $amount;?>" /> </td>
				</tr>
				<tr>
					<td>Currency:</td><td><input type="text" name="currencyCode" value="356" /> </td>
				</tr>
				<tr>
					<td>payType:</td><td><input type="text" name="payType" value="0" /> </td>
				</tr>
				<tr>
					<td>CustomerEmailId:</td><td><input type="text" name="customerEmailId" value="<? echo $email;?>" />  </td>
				</tr>
				<tr>
					<td>TransactionType:</td><td><input type="text" name="transactionType" value="SALE" />  </td>
				</tr>
				<tr>
					<td>Date:</td><td><input type="text" name="txnDate" value="20160803101010" /> </td>
				</tr>
				<tr>
					<td>Mobile:</td><td><input type="text" name="customerMobileNo" value="<? echo $mobile;?>" /> </td>
				</tr>
				<tr>
					<td>Hash:</td><td><input type="hidden" name="secureHash" value="<? echo $a;?>" />  </td>
				</tr>
				<tr>
					<td>addlParam1 :</td><td><input type="text" name="addlParam1 " value="<?echo $EncStrPayInfo;?>" />  </td>
				</tr>
				<tr>
					<td>Redirect URL	:</td><td><input type="hidden" name="returnURL" value="<?echo $ResponseUrl?>" /> </td>
				</tr>
				<tr>
		        	<td></td><td><INPUT TYPE="submit" value="CheckOut"></td>
		        </tr>
	      	</table>
	</form>
</div>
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
	setTimeout(function(){ document.myForm.submit(); }, 1000);	
</script>
</html>


