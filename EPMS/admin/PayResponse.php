<?php
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");

function CheckTamperData_MOPG($TransactionLookUpCol,$ResponseLookUpId,$ResponseAmount,$ResponseTxnNo,$Module,$MasterType)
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

	if($Module=="AF")
	{
		if ($MasterType=="AdmissionFees") 
		{
			$ResponseLookUpValue = get_val("SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesId='$ResponseLookUpId' and EntryStat='E' order by StuAdmFeesId DESC limit 1","StuAdmFeesStuId");
		}
		elseif ($MasterType=="Invoice") 
		{
			$ResponseLookUpValue = get_val("SELECT AdmFeesInvNo  from StuAdmFeesParent where AdmFeesInvMId='$ResponseLookUpId' and AdmFeesInvStat ='1' and EntryStat='E' limit 1","AdmFeesInvNo");
		}
		elseif ($MasterType=="Mandate") 
		{
			$ResponseLookUpValue = get_val("SELECT AdmFeesMandateNo from AdmFeesMandate where AdmFeesMandatId='$ResponseLookUpId'and AdmFeesMandateStat='1' and EntryStat='E' limit 1","AdmFeesMandateNo");
		}
	}
	else
	{
		$ResponseLookUpValue=$ResponseLookUpId;
	}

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

define('PAYMENT_REDIRECT_DOMAIN','http://uom.campus-iums.com/SEDPS/');
//define('PAYMENT_REDIRECT_DOMAIN','http://192.168.1.188:81/dev/EDPS/');

extract($_POST);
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
	$EmId = $Udf2;
	if ($MasterType=="AdmissionFees") 
	{
		$ExplodeUdf1 = explode("_", $Udf1);//$FeesPId_$FeesChId
		$SingleParentId = $ExplodeUdf1[0];
		$SingleChildId = $ExplodeUdf1[1];

		$ExplodeUdf2 = explode("_", $Udf2);//$EmId_$DueAmount
		$EmId = $ExplodeUdf2[0];
		$DueAmount = $ExplodeUdf2[1];
	}
	elseif($MasterType=="Invoice" OR $MasterType=="Mandate" OR $MasterType=="TCLC")
	{
		$MasterId = $Udf1;
	}
	
	//$SnNo = $Udf3;
	$PaymentServiceId = $Udf3;
	$PaymentId = $Udf4;//PaymentResponse AutoId
}
elseif ($Module == "MA") 
{
	$MasterId = $Udf1;
	$StuId = $Udf2;
	$PaymentServiceId = $Udf3;
	$PaymentId = $Udf4;
}
else
{
	$MasterId = $Udf1;
	$StuId = $Udf2;
	$PaymentServiceId = $Udf3;
	$PaymentId = $Udf4;
}

$SqlTabBasedForm="select a.StuLoginId from TabStuPersonal as a where a.StuId='$StuId' and a.StuStat='1' limit 1";
$ResTabBasedForm=fexecute($SqlTabBasedForm);
while($GetTabBasedForm=farray_fetch($ResTabBasedForm))
{
	extract($GetTabBasedForm);
}

/*date_default_timezone_set('Asia/Kolkata');
date_default_timezone_set('UTC');
$CurrentTime = date('Y-m-d H:i:s');*/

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
$PaymentServiceName=$PayeeName;
$BankTranNo=$BnkTranID;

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

	if ($Module=="AF") 
	{
		if ($MasterType=="AdmissionFees") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
			$TransactionLookUpCol = "StuId";
			$ResponseLookUpId = $SingleParentId;
		}
		if ($MasterType=="Invoice") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			$TransactionLookUpCol = "PaymentBillNo";
			$ResponseLookUpId = $MasterId;
		}
		if ($MasterType=="Mandate") 
		{
			$url=PAYMENT_REDIRECT_DOMAIN."admin/AdmFeesPayOnline.php?A=".base64_encode($MasterId)."&B=".base64_encode($MasterType);
			$TransactionLookUpCol = "PaymentBillNo";
			$ResponseLookUpId = $MasterId;
		}
	}
	elseif ($Module == "MA")
	{
		$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php?A=".base64_encode($MasterId);
		$TransactionLookUpCol = "StuId";
		$ResponseLookUpId = $StuId;
	}
	elseif($Module == "CET")
	{
		$url=PAYMENT_REDIRECT_DOMAIN."admin/ApplyForPgCet.php?DD=".base64_encode($StuId);
		$TransactionLookUpCol = "StuId";
		$ResponseLookUpId = $StuId;
	}
	else
	{
		$TransactionLookUpCol = "PaymentId";
		$ResponseLookUpId = $PaymentId;
	}
	
	$ResponseAmount = $PaymentAmnt;
	$ResponseTxnNo = $PaymentTxnNo;
	$IsDataTamper = CheckTamperData_MOPG($TransactionLookUpCol,$ResponseLookUpId,$ResponseAmount,$ResponseTxnNo,$Module,$MasterType);
	
	if ($IsDataTamper=="True") 
	{	
		$PaymentResCode = "999";
		$PaymentMsg = "Data is Tampered";
		$PaymentStat="0";
		$PaymentReconcileStat="0";
		$PaymentReconcileTime="";

		/*Old Version*/
		///$SqlUpdRes = "UPDATE PaymentResponse set PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo'";

		/*New Version*/
		$SqlUpdRes = "UPDATE PaymentResponse set BankTranNo='$BnkTranID', Msg='$msg',PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo'";
		

		$SqlUpdResResult =fexecute($SqlUpdRes);
		alert_sucess($url,"Data Is Tampered");
		exit();
	}
	elseif ($IsDataTamper=="False") 
	{
		/*Old Version*/
		///$SqlUpdRes = "UPDATE PaymentResponse set PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo' and PaymentId='$PaymentId'";
		
		/*New Version*/
		$SqlUpdRes = "UPDATE PaymentResponse set BankTranNo='$BnkTranID', Msg='$msg',PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo' and PaymentId='$PaymentId'";
		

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
					$PayTrnDone = "TD";
					$PayTrnAlertId = "1";
					///$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php?A=".base64_encode($MasterId)."&B=".base64_encode($PayTrnDone)."&C=".base64_encode($PayTrnAlertId);
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;

					$StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuSnNo");

					$UpdPreAdmReq = "UPDATE `PreAdmStudRequest` SET `StudReqPayStat`='1' where StudReqAdmModeId='$MasterId' and
					StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E'";
					$ResUpdPreAdmReq = fexecute($UpdPreAdmReq);

					$UpdPreAdmPref = "UPDATE PreAdmStudPref SET StudPrefPayStat='1' where StudPrefAdmModeId='$MasterId' and StudPrefSnNo='$StuSnNo' and StudPreStudId='$StuId' and StudPrefStat='1' and StudPrefPayStat='0' and EntryStat='E'";
					$ResUpdPreAdmPref = fexecute($UpdPreAdmPref);
					if ($ResUpdPreAdmPref) 
					{
						$LoginId = get_val("SELECT StuLoginId from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuLoginId");
						$UserName = get_val("SELECT uname from CtLogin where login_id='$LoginId' limit 1","uname");
						// New patch for Adding New Registered Students to Spot Adm List - 28/08/20
						if(PARAM_CONFIG_MODE=="HBSU")
						{
							$StuPrefSql = "SELECT StudPrefCoId,StudPrefBrId,StudPrefCgId FROM `PreAdmStudPref` WHERE `StudPreStudId` = '$StuId' and StudPrefStat='1'";
							$ResStuPref = fexecute($StuPrefSql);
							while($RowStuPref = farray_fetch($ResStuPref))
							{
								$PrefCoId = $RowStuPref['StudPrefCoId'];
								$PrefBrId = $RowStuPref['StudPrefBrId'];
								$PrefCgId = $RowStuPref['StudPrefCgId'];
								$AllotmentCategory = "Spot Admission";
								$MeritListNo = "3";

								$ChckAllotEntry = get_val("SELECT count(*) as cnt from TempAllotMaster where MeritListNo='$MeritListNo' and MeritNo='0' and RegistrationNo='$UserName' and AllotmentCategory='$AllotmentCategory' and CoId='$PrefCoId' and BrId='$PrefBrId' and CgId='$PrefCgId' and StuId='$StuId'","cnt");
								if($ChckAllotEntry==0)
								{
									$InsTempAllotMst = "INSERT INTO `TempAllotMaster`(`MeritListNo`, `MeritNo`, `RegistrationNo`, `AllotmentCategory`, `CoId`, `BrId`, `CgId`, `StuId`,`EntryTime`) VALUES ('$MeritListNo','0','$UserName','$AllotmentCategory','$PrefCoId','$PrefBrId','$PrefCgId','$StuId','$CurrentTime')"; 
									$ResInsTempAllotMst = fexecute($InsTempAllotMst);
								}
							}
						}
						// New patch for Adding New Registered Students to Spot Adm List Ends
						$StuContactSql ="SELECT StuMobNo, StuEmailId from TabStuAddress where StuId='$StuId' and StuStat='1' limit 1";
	                    $ResStuContactSql = fexecute($StuContactSql);
	                    $GetStuContactSql = farray_fetch($ResStuContactSql);
	                    //Format Of Text Message...
	                    $TextMessage=rawurlencode("Dear Candidate, Your Personal Profile Is Submitted Successfully. From: ". MSG_SENDER .".");
	                    //Format Of Email Message...
						$Subject="Personal Profile Submission - User ID: ".$UserName;
						$EmailMessage=
						"Dear Candidate,
						<br><br>
						Greetings From ". UNIVERSITY_TITLE .".
						Your Personal Profile With The User ID: ".$UserName." Is Submitted Successfully.
						<br><br>
				        ". EMAIL_SENDER .".";
	                    $StuMobNo = $GetStuContactSql['StuMobNo'];
	                    $StuEmailId = $GetStuContactSql['StuEmailId'];
						TEXT_MSG($StuMobNo, $TextMessage);
						EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
					}
				}
				elseif($Module == "CET")
				{
					//$url=PAYMENT_REDIRECT_DOMAIN."admin/ApplyForPgCet.php?DD=".base64_encode($StuId);uname, upass
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
					$StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuSnNo");
					$UpdPreAdmStudRequest="update  `PreAdmStudRequest` set StudReqPayStat='1' where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E' and StudReqAdmMode='3'";
					$ResUpdPreAdmStudRequest = fexecute($UpdPreAdmStudRequest);
					
				}
				alert_sucess($url,"Transaction Successful");
			}
			
			else
			{
				if($Module=="AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC"  OR $Module == "CET")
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
					$PayTrnDone = "TD";
					$PayTrnAlertId = "0";
					///$url=PAYMENT_REDIRECT_DOMAIN."admin/MeritCourseColgPreference.php?A=".base64_encode($MasterId)."&B=".base64_encode($PayTrnDone)."&C=".base64_encode($PayTrnAlertId);
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;

					$UpdPreAdmReq = "UPDATE `PreAdmStudRequest` SET `StudReqPayStat`='0' where StudReqAdmModeId='$MasterId' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E'";
					$ResUpdPreAdmReq = fexecute($UpdPreAdmReq);
				}
				elseif($Module == "CET") //ENTRANCE Based Admission
				{
					//$url=PAYMENT_REDIRECT_DOMAIN."admin/ApplyForPgCet.php?DD=".base64_encode($StuId);
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
					$StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuSnNo");
					$UpdPreAdmStudRequest="update  `PreAdmStudRequest` set StudReqPayStat='0' where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqStat='1' and EntryStat='E' and StudReqAdmMode='3'";
					$ResUpdPreAdmStudRequest = fexecute($UpdPreAdmStudRequest);
				}
				alert_fail($url,"Transaction Rejected");

			}
		}
	}
}
?>