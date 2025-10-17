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
		$NotUsedArrayOfPaymentDetails=["PayUrl", "ResponseUrl","RgNo","AfId", "EfCate", "SnNo", "ExmId", "EmId", "ShId" , "PayEsId", "ElgId"];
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
		
		$SqlExam="SELECT  `Mobile`, `EMail`,`Name` FROM `icrregnforms` WHERE RgNo='$RgNo' limit 1";
		$ResExam=fexecute($SqlExam);
		while($data=farray_fetch($ResExam))
		{
			extract($data);
			$email=$EMail;
			$mobile=$Mobile;
			$StudName=$Name;
		}
			
		//$StuPayAmount=get_val("select StuPayAmount from CtCetStuRequest where StuCetId='$StuCetId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuPayAmount");
		$amount=$FeesAmount;
		$Chk1=$SnNo.",".$ExmId.",".$EmId.",".$ShId.",".$RgNo.",".$AfId.",".$EfId.",".$EfCate.",".$PayEsId.",".$FeesAmount.",".$login_id.",".$ElgId;
		
	}
}
$algo="SHA256";
$randnum = rand(111111111,999999999);
$EncStrPayInfo=base64_encode($StrPayInfo);
$ExpStrPayInfo=explode("*",$StrPayInfo);
$FeesType=explode("^",$ExpStrPayInfo[2]);
$BirthDate=get_val("select BirthDate from  icrregnforms where RgNo='$RgNo' limit 1","BirthDate");
$EfCgId=get_val("select EfCgId from ExamForms where EfId='$ExpStrPayInfo[4]'  and EfRgId='$RgNo' limit 1","EfCgId");
$EfEmId=get_val("select EfEmId from ExamForms where EfId='$ExpStrPayInfo[4]'  and EfRgId='$RgNo' limit 1","EfEmId");
$CgName=get_val("select CgName from Colleges where CgId='$EfCgId'  limit 1","CgName");
$StuName=get_val("select Name from  icrregnforms where RgNo='$RgNo'  limit 1","Name");

$SqlExamMaster="select CfCoId, EmName from  Exams where EmId='$EfEmId'  limit 1";
$ResExamMaster=fexecute($SqlExamMaster);
$GetExamMaster=farray_fetch($ResExamMaster);
extract($GetExamMaster);

$CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");

if($BirthDate!='0000-00-00')
{
	$dob=date("d-m-Y", strtotime($BirthDate));
}
else
{
	$dob='00-00-0000';
}
//$amount=1;
//MYvariables(rituja)
$Href=base64_encode($ElgId);
$req_StrPayInfo = $_REQUEST['StrPayInfo'];
$explodeStrPayInfo = explode("^",$req_StrPayInfo);
$strpaykeys = explode("*",$explodeStrPayInfo[0]);
$strpayvals = explode("*",$explodeStrPayInfo[1]);
$PayInfoCombinedArray = array_combine($strpaykeys, $strpayvals );
$PayInfoExmId = $PayInfoCombinedArray['ExmId'];
$PayInfoSnNo = $PayInfoCombinedArray['SnNo'];
$PayInfoEfId = $PayInfoCombinedArray['EfId'];
// print_r($PayInfoCombinedArray);die;
$ExmName=GetExmName($PayInfoExmId);
$SnName=GetSnName($PayInfoSnNo);
$addField5 = ($CoName." - ".$EmName);
$transactionDate = date("l jS \of F Y h:i:s A");
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Normal Transaction</title>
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
	<script type="text/javascript">
		function getData()
		{
			var d = new Date();
			var n = d.getTime();
			var merchantTransactionId = n +  '' +randomFromTo(0,1000);
			
			document.getElementById("merchantTransactionId").value = merchantTransactionId;
			return true;
		}

		function randomFromTo(from, to){
			return Math.floor(Math.random() * (to - from + 1) + from);
		}

		window.onload = getData(); //rituja
	</script>
</head>
<body onload="getData();">
<div class="wrapper">
	<form  action='<? echo "../".$PayUrl; ?>' method="post" name="TrnReqFrm" id="TrnReqFrm">
		<table>
			<tr>
                <td><input type="hidden" value="1052902" id="mid" name="mid" ></td> 
                <td><input type="hidden" id="amount" value="<?  echo $amount; ?>" name="amount" ></td>
                <td><input type="hidden" value="" id="merchantTransactionId" name="merchantTransactionId" ></td> 
                <td><input type="hidden" value="<? echo $transactionDate; ?>" id="transactionDate" name="transactionDate"  ></td>
            </tr>
            <tr>
                <td><input type="hidden" value="Getepay.idbibank374798@icici" id="terminalId" name="terminalId"  ></td>
                <td><input type = "hidden" value="<? echo $mobile;?>" id = "udf1" name ="udf1" ></td>
                <td><input type = "hidden" value="<? echo $FeesType[1];?> " id = "udf2" name ="udf2" ></td>
                <td><input type = "hidden" value="<? echo $StudName;?>" id = "udf3" name ="udf3" ></td>
            </tr>
			<tr>
                <td><input type = "hidden" value="<?php echo $BirthDate."|".$RgNo."|".$ExmName."|".$EncStrPayInfo."|".$PayInfoEfId."|".$EfEmId."|".$PayInfoExmId; ?>" id ="udf4" name ="udf4" ></td>
                <td><input type = "hidden" value="" id ="udf5" name ="udf5" ></td>
                <td><input type = "hidden" value="" id = "udf6" name ="udf6" ></td>
                <td><input type = "hidden" value="<? echo $PayInfoEfId;?>" id = "udf7" name ="udf7" ></td>
            </tr>
			<tr>
				<td><input type = "hidden" value ="<? echo $SnName;?>" id = "udf8" name="udf8" ></td>
                <td><input type = "hidden" value ="<? echo $CgName;?>" id = "udf9" name="udf9" ></td>
                <td><input type = "hidden" value ="<? echo $CoName." - ".$EmName;?>" id = "udf10" name="udf10" ></td>
                <td><input type = "hidden" value ="https://epms.mgmuhsonline.in/OnlinePayment/PaymentCode/meTrnSuccess.php" id = "ru" name="ru"  ></td>
			</tr>
			<tr>
				<td><input type = "hidden" value ="<?php echo "https://epms.mgmuhsonline.in/admin/stu_home.php#"; ?>" id = "callbackUrl" name="callbackUrl"  ></td> 
                <td><input type = "hidden" value ="INR" id = "currency" name="currency" ></td>
                <td><input type="hidden" value ="ALL" id = "paymentMode" name="paymentMode"  ></td>
                <td><input type="hidden" value ="" id = "bankId" name="bankId"  ></td>
			</tr>
			<tr>
                <td><input type="hidden" value ="single" id = "txnType" name="txnType"  ></td>
                <td><input type="hidden" value ="IPG" id = "productType" name="productType"  ></td>
                <td><input type="hidden" value ="Colony world Txn" id = "txnNote" name="txnNote"  ></td>
                <td><input type="hidden" value ="Getepay.idbibank374798@icici" id = "vpa" name="vpa"  ></td>
            </tr>

		</table>
	</form>
</div>

</body>
<script type="text/javascript">
	//submit the form to the worldline
	//document.TrnReqFrm.action="meTrnPay.php";
	$("#btn_pay").attr("disabled",true);
	// getData();
	setTimeout(function(){ document.TrnReqFrm.submit(); }, 3000);
</script>
</html>


