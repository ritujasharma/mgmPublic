<?
require_once ("../../shared/config.php");
require_once ("../../shared/funclib/func_fetch.php");
require_once ("../../shared/funclib/func_combobox.php");
require_once ("../../shared/funclib/func_alert.php");
require_once ("../../shared/combo.php");
require_once ("../../shared/ParamConfig.php");
require_once ("../../shared/CustomFunctions.php");
require_once ("../../shared/ApiFunctions.php");

function CheckTamperData($TransactionLookUpCol,$ResponseLookUpValue,$ResponseAmount,$ResponseTxnNo)
{
	//$TransactionLookUpCol ---- To find record on lookupcolumn from PaymentResponse Tbl
	//$ResponseLookUpValue  ---- Its lookupcolumn value which comes in response 
	//$ResponseAmount       ---- Its amount which comes in response 
	//$ResponseLookUpValue  ---- Its transaction number which comes in response 
	$SqlCheckRecord = "SELECT ".$TransactionLookUpCol.",PaymentAmnt from PaymentResponse where PaymentTxnNo='$ResponseTxnNo' limit 1";
	$ResCheckRecord = fexecute($SqlCheckRecord);
	$RowCheckRecord = farray_fetch($ResCheckRecord);

	$TransactionLookUpValue = $RowCheckRecord[$TransactionLookUpCol];
	$TransactionAmount = $RowCheckRecord['PaymentAmnt'];

	if($ResponseLookUpValue == $TransactionLookUpValue AND $ResponseAmount == $TransactionAmount)
	{
		$IsTamper = "False";
	}
	else
	{
		$IsTamper = "True"; // Its Tamper Data
	}
	return $IsTamper;
}

define('PAYMENT_REDIRECT_DOMAIN','');
extract($_POST);

$PaymentType='1';
$PaymentMode="ONLINE";
$PaymentTime=$CurrentTime;
$PaymentDate=date("Y-m-d");
$PaymentBy=$login_id;
$PaymentOrdId=$paymentID;
$PaymentMsg=$respDescription;
$PaymentTxnId=$txnID;
$PaymentResCode=$responseCode;
$PaymentTxnNo=$merchantTxnNo;
$PaymentCrncy='INR';

///if($respDescription=='Transaction successful')
if($responseCode=='000' or $responseCode=='0000')
{
	$PaymentStat='1';
	if (ONLINE_PAYMENT_AUTO_RECON=="True") 
	{
		$PaymentReconcileStat="1";
	}
	else
	{
		$PaymentReconcileStat="0";
	}
	$PaymentReconcileTime=$CurrentTime;
}
else
{
	$PaymentStat='0';
	$PaymentReconcileStat="0";
	$PaymentReconcileTime=$CurrentTime;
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
	$url="http://campus-iums.com/EDPS/admin/ApplyForPgCet.php";	
	$SnNo=$ArraddlParam2[3];
	$RgNo=$ArraddlParam2[2];
	$UniqId=$addlParam1;
	$PaymentAmnt=$ArraddlParam2[4];
}
else
{
	$StrPayInfo=$addlParam2;
	$ArrPayInfo=explode("^", $StrPayInfo);
	$ArrPayInfoHeaders=explode("*", $ArrPayInfo[0]);
	$ArrPayInfoValues=explode("*", $ArrPayInfo[1]);

	foreach($ArrPayInfoHeaders as $SinglePayInfoKey => $SinglePayInfoHeader)
	{
	    $$SinglePayInfoHeader=$ArrPayInfoValues[$SinglePayInfoKey];
	}

	$ArrFeesParentId = array_filter(explode("|",$MultiStuAdmFeesId));	
	$ArrFeesChildId = array_filter(explode("|",$MultiStuAdmFeesChId));	
}

///if($responseCode!='020')
if($responseCode!="")
{
	///$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy,$UniqId,$PaymentTime);

	$PaymentMsg='Transaction successful';
	$PaymentResCode='000';
	$PaymentStat ="1";
	$PaymentReconcileStat="0";
	$PaymentReconcileTime=$CurrentTime;

	if ($Module=="AF") 
	{
		if ($MasterType=="AdmissionFees") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
			$TransactionLookUpCol = "StuId";
			$ResponseLookUpValue = $StuId;
		}
		if ($MasterType=="Invoice") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			$TransactionLookUpCol = "PaymentBillNo";
			$ResponseLookUpValue = $PaymentBillNo;
		}
		if ($MasterType=="Mandate") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			$TransactionLookUpCol = "PaymentBillNo";
			$ResponseLookUpValue = $PaymentBillNo;
		}
		$ResponseAmount = $PaymentAmnt;
		$ResponseTxnNo = $PaymentTxnNo;
	}

	$IsDataTamper = CheckTamperData($TransactionLookUpCol,$ResponseLookUpValue,$ResponseAmount,$ResponseTxnNo);

	if ($IsDataTamper=="True") 
	{
		$PaymentResCode = "999";
		$PaymentMsg = "Data is Tamper";
		$SqlUpdRes = "UPDATE PaymentResponse set PaymentResCode='$PaymentResCode',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate' where PaymentTxnNo='$PaymentTxnNo'";
		$SqlUpdResResult =fexecute($SqlUpdRes);
		alert_sucess($url,"Data Is Tamper");
		exit();
	}
	elseif ($IsDataTamper=="False") 
	{
		///$SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);

		$SqlUpdRes = "UPDATE PaymentResponse set PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo'";
		$SqlUpdResResult =fexecute($SqlUpdRes);
	
		if($SqlUpdResResult)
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
				elseif($Module=="AF")
				{
					if ($MasterType=="AdmissionFees") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";

						foreach($ArrFeesParentId as $Index => $SingleParentId)
						{
							$PreviousPaidAmount = get_val("SELECT StuAdmFeesPaid FROM `StuAdmFeesParent` where  StuAdmFeesId='$SingleParentId'  and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");
							if($PreviousPaidAmount!="0")
							{
								$PaymentAmnt = $PreviousPaidAmount + $PaymentAmnt; 
							}

							$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesStat='1',StuAdmFeesPaid='$PaymentAmnt' ,StuAdmFeesDue='$DueAmount' where StuAdmFeesId='$SingleParentId' limit 1";
					    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);
				    	}

				    	foreach($ArrFeesChildId as $Index => $SingleChildId)
						{
							$UpdAdmFeeChild = "UPDATE `StuAdmFeesChild` set StuAdmFeesHeadStat='1' , EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
					    	$ResUpdAdmFeeChild=fexecute($UpdAdmFeeChild);

					    	$GetPayResId = get_val("SELECT PaymentId from PaymentResponse where PaymentTxnNo='$PaymentTxnNo' limit 1","PaymentId");
					    	$UpdAdmPayDetails = "UPDATE StuAdmPaymentDetails set StuAdmPayResId = '$GetPayResId' ,StuAdmPayStat='1' , StuAdmPayMode='$PaymentMode', StuAdmPayRefNo='$PaymentTxnNo' ,StuAdmPayReconcileStat='$PaymentReconcileStat', EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
					    	$ResUpdAdmPayDetails=fexecute($UpdAdmPayDetails);
					    }
					}
					elseif ($MasterType=="Invoice") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);

						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayType`='1',`AdmFeesInvPayStat`='1' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where AdmFeesInvMId='$MasterId' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
						$ResUpdInvMaster = fexecute($UpdInvMaster);
					}
					elseif($MasterType=="Mandate")
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);

						$UpdMandateMaster = "UPDATE `AdmFeesMandate` SET `AdmFeesMandatePayType`='1' ,`AdmFeesMandatePayStat`='1' ,`AdmFeesMandateReconcileStat`='$PaymentReconcileStat'  where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
						$ResUpdMandateMaster = fexecute($UpdMandateMaster);

						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='1' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where `AdmFeesInvNo` IN($MandateInv) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
						$ResUpdInvMaster = fexecute($UpdInvMaster);
					}
				}
				elseif($Module=="TC" OR $Module=="LC" OR $Module=="MC")
				{
					if ($MasterType=="TCLC") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/ApplyTcLcReq.php";

						$UpdTcLcMaster = "UPDATE `TcLcMaster` SET `StuPayStat`='3' where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'";
						$ResUpdTcLcMaster = fexecute($UpdTcLcMaster);
					}
				}

				alert_sucess($url,"Transaction Successful");
			}
			else
			{
				if($Module=="AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC")
				{
					if ($MasterType=="AdmissionFees") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
						foreach($ArrFeesParentId as $Index => $SingleParentId)
						{
							$DelAdmFeeParent = "DELETE FROM `StuAdmFeesParent` where StuAdmFeesId='$SingleParentId' and StuAdmFeesStat='0' limit 1";
					    	$ResDelAdmFeeParent=fexecute($DelAdmFeeParent);
					    	/*$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesStat='0' where StuAdmFeesId='$SingleParentId' limit 1";
					    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);*/
					    }

					    foreach($ArrFeesChildId as $Index => $SingleChildId)
						{
							$DelAdmFeeChild = "DELETE FROM `StuAdmFeesChild` where StuAdmFeesChId='$SingleChildId' limit 1";
					    	$ResDelAdmFeeChild=fexecute($DelAdmFeeChild);

					    	$DelAdmPayDetails = "DELETE FROM `StuAdmPaymentDetails` where StuAdmFeesChId='$SingleChildId' limit 1";
					    	$ResDelAdmPayDetails=fexecute($DelAdmPayDetails);
					    }
					}
					elseif ($MasterType=="Invoice") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayType`='0',`AdmFeesInvPayStat`='0' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where AdmFeesInvMId='$MasterId' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
						$ResUpdInvMaster = fexecute($UpdInvMaster);
					}
					elseif($MasterType=="Mandate")
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
						$UpdMandateMaster = "UPDATE `AdmFeesMandate` SET `AdmFeesMandatePayType`='0' ,`AdmFeesMandatePayStat`='0' ,`AdmFeesMandateReconcileStat`='$PaymentReconcileStat'  where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
						$ResUpdMandateMaster = fexecute($UpdMandateMaster);

						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='0' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where `AdmFeesInvNo` IN($MandateInv) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
						$ResUpdInvMaster = fexecute($UpdInvMaster);
					}
					elseif ($MasterType=="TCLC") 
					{	
						///StuPayStat = 1:Pending | 3:Paid
						$url=PAYMENT_REDIRECT_DOMAIN."admin/ApplyTcLcReq.php";
						$UpdTcLcMaster = "UPDATE `TcLcMaster` SET `StuPayStat`='1' where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'";
						$ResUpdTcLcMaster = fexecute($UpdTcLcMaster);
					}
				}
				alert_fail($url,"Transaction Rejected");
			}
		}
	}
}
else
{
	header("Location:http://campus-iums.com/EDPS/admin/ExamFormList.php");
}
?>



