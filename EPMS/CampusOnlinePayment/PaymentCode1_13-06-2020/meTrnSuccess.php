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

///$url="http://campus-iums.com/EDPS/admin/ApplyForPgCet.php";	

$PaymentType='1';
$PaymentTime=$CurrentTime;
$PaymentBy=$login_id;
$PaymentOrdId=$paymentID;
$PaymentMsg=$respDescription;
$PaymentTxnId=$txnID;
$PaymentResCode=$responseCode;
$PaymentTxnNo=$merchantTxnNo;
$PaymentCrncy='INR';
if($respDescription=='Transaction successful')
{
	$PaymentStat='1';
}
else
{
	$PaymentStat='0';
}
//echo "responseCode".$responseCode."<br>";
// echo "txnStatus".$txnStatus."<br>";
// echo "paymentDateTime".$paymentDateTime."<br>";
// echo "secureHash".$secureHash."<br>";
// echo "addlParam1".$addlParam1."<br>";
// echo "addlParam2".$addlParam2."<br>";
$ArraddlParam2=explode("|",$addlParam2);
$Module=$ArraddlParam2[1];

if($Module=='CET')
{
	$SnNo=$ArraddlParam2[3];
	$RgNo=$ArraddlParam2[2];
	$UniqId=$addlParam1;
	$PaymentAmnt=$ArraddlParam2[4];
}

///if($responseCode!='020')
{
	///$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy,$UniqId,$PaymentTime);

	$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);
	
	if($SqlResult)
	{ 
		//if($respDescription=='Transaction successful')
		if($responseCode=='000' or $responseCode=='0000')
		{
			if($Module=='CET')
			{
				$SqlCtCetStuRequest="SELECT * FROM `CtCetStuRequest` where StuId='$StuId' and StuUniqId='$StuUniqId' and  StuCetId='$StuCetId' limit 1";
				$UpdCtCetStuRequest="update CtCetStuRequest set StuPayStat='S' where StuCetId='$RgNo' limit 1";
				$ResUpdCtCetStuRequest=fexecute($UpdCtCetStuRequest);
				
			}
			alert_sucess($url,"Transaction Successful");
		}
		else
		{
			alert_fail($url,"Transaction Rejected");
		}
	}
}
else
{
	header("Location:http://campus-iums.com/EDPS/admin/ExamFormList.php");
}
?>



