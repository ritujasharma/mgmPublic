<?php
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");

function CheckTamperData($TransactionLookUpCol,$ResponseLookUpValue,$ResponseAmount,$ResponseTxnNo)
{
	//$TransactionLookUpCol ---- To find record on lookupcolumn from PaymentResponse Tbl
	//$ResponseLookUpValue  ---- Its lookupcolumn value which comes in response 
	//$ResponseAmount       ---- Its paid amount which comes in response 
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

define('PAYMENT_REDIRECT_DOMAIN','http://uom.campus-iums.com/');

extract($_POST);
echo $msg = " Failed|170993929|20200721111212800110168127702066866|||500.00|19|27|1|3|MA|200721366800716977||500.00|0.00|User has not completed transaction.|716977";
$ExplodeMsg = explode("|", $msg);
//print_r($ExplodeMsg);
$Status = $ExplodeMsg[0];
$AppTranID = $ExplodeMsg[1];
$BnkTranID = $ExplodeMsg[2];
$BnkTranRefNo = $ExplodeMsg[3];
$BnkId = $ExplodeMsg[4];
$Amt = $ExplodeMsg[5];
$Udf1 = $ExplodeMsg[6];
$Udf2 = $ExplodeMsg[7];
$Udf3 = $ExplodeMsg[8];
$Udf4 = $ExplodeMsg[9];
$Udf5 = $ExplodeMsg[10];
$TxnId = $ExplodeMsg[11];
$PayeeName = $ExplodeMsg[12];
$TotalAmt = $ExplodeMsg[13];
$PortalFee = $ExplodeMsg[14];
$TxnMsg = $ExplodeMsg[15];
$TxnUniqueNo = $ExplodeMsg[16];

$ExplodeUdf5 = array_values(array_filter(explode("_", $Udf5)));//$Module_$MasterType
$Module = $ExplodeUdf5[0];

$MasterType = "";
if ($ExplodeUdf5[1]!="") 
{
	$MasterType = $ExplodeUdf5[1];
}

if ($Module == "AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC") 
{
	if ($MasterType=="AdmissionFees") 
	{
		$ExplodeUdf1 = explode("_", $Udf1);//$FeesPId_$FeesChId
		$SingleParentId = $ExplodeUdf1[0];
		$SingleChildId = $ExplodeUdf1[1];
	}
	elseif($MasterType=="Invoice" OR $MasterType=="Mandate" OR $MasterType=="TCLC")
	{
		$MasterId = $Udf1;
	}
	$EmId = $Udf2;
	$SnNo = $Udf3;
	$PaymentId = $Udf4;//PaymentResponse AutoId
}
elseif ($Module == "MA") 
{
	$MasterId = $Udf1;
	$StuId = $Udf2;
	$SnNo = $Udf3;
	$PaymentId = $Udf4;
}

$PaymentCrncy='INR';
$PaymentType='1';
$PaymentMode="ONLINE";
$PaymentTime=$CurrentTime;
$PaymentDate=date("Y-m-d");
$PaymentBy=$login_id;

$PaymentTxnNo=$AppTranID;
$PaymentTxnId=$TxnId;
$PaymentRefId=$BnkTranRefNo;
$PaymentAmnt=$Amt;
$PaymentTotAmnt=$TotalAmt;
$PaymentPortalFee=$PortalFee;
$PaymentUniqueNo=$TxnUniqueNo;
$PaymentMsg=$TxnMsg;

if ($Status!="") 
{
	$Status ="Success";
	if ($Status=="Success") 
	{
		$PaymentStat="1";//Payment Successful..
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
		$PaymentStat="0";//Payment Failed..
		$PaymentReconcileStat="0";
		$PaymentReconcileTime=$CurrentTime;
	}

	$TransactionLookUpCol = "PaymentId";
	$ResponseLookUpValue = $PaymentId;
	$ResponseAmount = $PaymentAmnt;
	$ResponseTxnNo = $PaymentTxnNo;
	$IsDataTamper = CheckTamperData($TransactionLookUpCol,$ResponseLookUpValue,$ResponseAmount,$ResponseTxnNo);
	
	if ($IsDataTamper=="True") 
	{
		if ($Module=="AF") 
		{
			if ($MasterType=="AdmissionFees") 
			{
				$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
			}
			if ($MasterType=="Invoice") 
			{
				$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			}
			if ($MasterType=="Mandate") 
			{
				$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			}
		}
		elseif ($Module == "MA") 
		{
			//$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php";
			echo $url="../../admin/MeritCourseColgPreference.php";
		}
		
		$PaymentResCode = "999";
		$PaymentMsg = "Data is Tampered";
		$PaymentStat="0";
		$PaymentReconcileStat="0";
		$PaymentReconcileTime="";
		$SqlUpdRes = "UPDATE PaymentResponse set PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo'";
		$SqlUpdResResult =fexecute($SqlUpdRes);
		//alert_fail($url,"Data Is Tampered");
		exit();
	}
	elseif ($IsDataTamper=="False") 
	{
		$SqlUpdRes = "UPDATE PaymentResponse set PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo' and PaymentId='$PaymentId'";
		$SqlUpdResResult =fexecute($SqlUpdRes);

		if($SqlUpdResResult)
		{
			if ($Status=="Success" AND $PaymentStat=="1") 
			{
				if($Module=="AF")
				{
					if ($MasterType=="AdmissionFees") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
						///Update Parent Table
						$PreviousPaidAmount = get_val("SELECT StuAdmFeesPaid FROM `StuAdmFeesParent` where  StuAdmFeesId='$SingleParentId'  and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");
						if($PreviousPaidAmount!="0")
						{
							$PaymentAmnt = $PreviousPaidAmount + $PaymentAmnt; 
						}

						$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesStat='1',StuAdmFeesPaid='$PaymentAmnt' ,StuAdmFeesDue='$DueAmount' where StuAdmFeesId='$SingleParentId' limit 1";
				    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);

				    	///Update Child Table
				    	$UpdAdmFeeChild = "UPDATE `StuAdmFeesChild` set StuAdmFeesHeadStat='1' , EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResUpdAdmFeeChild=fexecute($UpdAdmFeeChild);

				    	///Update PaymentDetails Table
				    	$UpdAdmPayDetails = "UPDATE StuAdmPaymentDetails set StuAdmPayResId = '$PaymentId' ,StuAdmPayStat='1' , StuAdmPayMode='$PaymentMode', StuAdmPayRefNo='$PaymentTxnNo' ,StuAdmPayReconcileStat='$PaymentReconcileStat', EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResUpdAdmPayDetails=fexecute($UpdAdmPayDetails);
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

						$GetMandateInvId = get_val("SELECT AdmFeesMandateInvId from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' limit 1","AdmFeesMandateInvId");
						$ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandateInvId));
					    $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";
					    $MandateInvId= $ImplodeAdmFeesMandateInvId;

						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='1' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where `AdmFeesInvMId` IN($MandateInvId) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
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
				elseif ($Module == "MA") //Merit Based Admission
				{
					$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php";

					$UpdPreAdmReq = "UPDATE `PreAdmStudRequest` SET `StudReqPayStat`='1' where StudReqAdmModeId='$MasterId' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E'";
					$ResUpdPreAdmReq = fexecute($UpdPreAdmReq);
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
						$DelAdmFeeParent = "DELETE FROM `StuAdmFeesParent` where StuAdmFeesId='$SingleParentId' and StuAdmFeesStat='0' limit 1";
						$ResDelAdmFeeParent=fexecute($DelAdmFeeParent);

						$DelAdmFeeChild = "DELETE FROM `StuAdmFeesChild` where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResDelAdmFeeChild=fexecute($DelAdmFeeChild);

				    	$DelAdmPayDetails = "DELETE FROM `StuAdmPaymentDetails` where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResDelAdmPayDetails=fexecute($DelAdmPayDetails);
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

						$GetMandateInvId = get_val("SELECT AdmFeesMandateInvId from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' limit 1","AdmFeesMandateInvId");
						$ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandateInvId));
					    $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";
					    $MandateInvId= $ImplodeAdmFeesMandateInvId;

						$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='0' ,`AdmFeesInvReconcileStat`='$PaymentReconcileStat' where `AdmFeesInvMId` IN($MandateInvId) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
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
				elseif ($Module == "MA") //Merit Based Admission
				{
					$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php";

					$UpdPreAdmReq = "UPDATE `PreAdmStudRequest` SET `StudReqPayStat`='0' where StudReqAdmModeId='$MasterId' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E'";
					$ResUpdPreAdmReq = fexecute($UpdPreAdmReq);
				}
				alert_fail($url,"Transaction Rejected");
			}
		}
	}
}
?>