<?php
//20-04-2021 customlog file
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$PG_Res_Time = date('Y-m-d H:i:s');
if($UpdApiPayTyp=="") 
{
	$UpdApiPayTyp = '1';
}
$rand_no_count = mt_rand(1111111,9999999);
$PG_Res_Addr = $_SERVER['REMOTE_ADDR'];
///$PG_Res_Host = $_SERVER['HTTP_HOST'];
$PG_Res_Referer = $_SERVER['HTTP_REFERER'];
$PG_Res_Req_Type = $_SERVER['REQUEST_METHOD'];
$payres_error_message = "\r\n"."[".$PG_Res_Time."] : ".$PG_Res_Addr." : ".$PG_Res_Referer." : ".$PG_Res_Req_Type." : message-> Type : ".$UpdApiPayTyp." - ".$rand_no_count." : ".$msg;
$payres_log_file = "../MOPG/payresponse.log"; 
error_log($payres_error_message, 3, $payres_log_file);

require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php"); 

if(PAYMENT_REDIRECT_DOMAIN=='PAYMENT_REDIRECT_DOMAIN' or PAYMENT_REDIRECT_DOMAIN=='')
{
	define('PAYMENT_REDIRECT_DOMAIN','http://192.168.1.188:81/dev/EDPS/');
}
$InsActivityLog = "INSERT INTO `CtChangeLog`(`user_id`, `activity_time`, `activity`, `activity_id`, `activity_for`) VALUES ('0','$CurrentTime','$msg','$rand_no_count','PayRes')";
$ResInsActivityLog=fexecute($InsActivityLog);
$ActivityLogAutoId = $conn->insert_id;

$ExplodeMsg = explode("|", $msg);

///print_r($ExplodeMsg);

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

		$EmId = $Udf2;
		/*$ExplodeUdf2 = explode("_", $Udf2);//$EmId_$DueAmount
		$EmId = $ExplodeUdf2[0];
		$DueAmount = $ExplodeUdf2[1];*/
	}
	elseif($MasterType=="Invoice" OR $MasterType=="Mandate" OR $MasterType=="TCLC")
	{
		$MasterId = $Udf1;
	}
	//$SnNo = $Udf3;
	$PaymentServiceId = $Udf3;
	$PaymentId = $Udf4;//PaymentResponse AutoId
}
elseif($Module == "MA") 
{
	$MasterId = $Udf1;
	$StuId = $Udf2;
	$PaymentServiceId = $Udf3;
	$PaymentId = $Udf4;
}
elseif($Module == "EF") 
{
	$Mode=1;
	$PaymentType=3;
	$ElgId = $Udf2;
	$RgNo=get_val("SELECT RgNo FROM `CtStuWrkFlwElgMaster` where ElgId='$ElgId' limit 1","RgNo");
	$MasterId = $Udf1;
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

if ($Module == "AF" AND $MasterType=="AdmissionFees") 
{
	$StuId =$StuIdForAdmFees= get_val("select StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesId='$SingleParentId' and EntryStat='E' limit 1","StuAdmFeesStuId");
}

//$SqlTabBasedForm="select a.StuLoginId,a.StuId from TabStuPersonal as a where (a.StuId='$StuId' or a.StuRgNo='$RgNo')  and a.StuStat='1' limit 1";commented by anuja 25-11-2021
$SqlTabBasedForm="select a.StuLoginId,a.StuId from TabStuPersonal as a where (a.StuId='$StuId' and a.StuRgNo='$RgNo')  and a.StuStat='1' limit 1";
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
///$PaymentServiceName=$PayeeName;
$StudPayeeName=$PayeeName;
$BankTranNo=$BnkTranID;

$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;

// if (PAYMENT_REDIRECT_DOMAIN == 'http://192.168.1.188:81/dev/EDPS/') 
// {
// 	// test on local
// 	$Status="Success";
// }

if ($Status!="") 
{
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
			///$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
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

	if($DonotRedirect=="1")
	{
		$Usr_Id_Status = $UpdApiPayTyp;// Mamta if status is update using status api
	}
	else
	{
		$Usr_Id_Status ="1";
	}
	
	if ($IsDataTamper=="True") 
	{	
		$PaymentResCode = "999";
		$PaymentMsg = "Data is Tampered";
		$PaymentStat="0";
		$PaymentReconcileStat="0";
		$PaymentReconcileTime="";

		/*New Version*/
		$SqlUpdRes = "UPDATE PaymentResponse set BankTranNo='$BankTranNo', Msg='$msg',PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo'";
		
		$SqlUpdResResult =fexecute($SqlUpdRes);

		$UpdActivityLog = "UPDATE CtChangeLog set user_id='$Usr_Id_Status' where id='$ActivityLogAutoId' limit 1";
		$ResUpdActivityLog=fexecute($UpdActivityLog);

		if($DonotRedirect!="1")
		{
			alert_sucess($url,"Data Is Tampered");
			exit();
		}
	}
	elseif ($IsDataTamper=="False") 
	{	
		/*New Version*/
		$SqlUpdRes = "UPDATE PaymentResponse set BankTranNo='$BankTranNo', Msg='$msg',PaymentTotAmnt='$PaymentTotAmnt',PaymentPortalFee='$PaymentPortalFee',PaymentUniqueNo='$PaymentUniqueNo',PaymentRefId='$PaymentRefId',PaymentOrdId='$PaymentOrdId',PaymentTxnId='$PaymentTxnId',PaymentResCode='$PaymentResCode',PaymentType='$PaymentType',PaymentMode='$PaymentMode',PaymentStat='$PaymentStat',PaymentMsg='$PaymentMsg',PaymentTime='$PaymentTime',PaymentBy='$PaymentBy',PaymentDate='$PaymentDate',PaymentReconcileStat='$PaymentReconcileStat',PaymentReconcileTime='$PaymentReconcileTime' where PaymentTxnNo='$PaymentTxnNo' and PaymentId='$PaymentId'";
		
		$SqlUpdResResult =fexecute($SqlUpdRes);

		if($SqlUpdResResult)
		{
			$UpdActivityLog = "UPDATE CtChangeLog set user_id='$Usr_Id_Status' where id='$ActivityLogAutoId' limit 1";
			$ResUpdActivityLog=fexecute($UpdActivityLog);

			if ($Status=="Success" AND $PaymentStat=="1") 
			{
				if($Module == "EF") 
				{
					include '../admin/ExamFormReceipt.php';
				}
				if($Module=="AF")
				{
					if ($MasterType=="AdmissionFees") 
					{
						///$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
						$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
						///Update Parent Table
						$PreviousPaidAmount = get_val("SELECT StuAdmFeesPaid FROM `StuAdmFeesParent` where  StuAdmFeesId='$SingleParentId'  and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");

						$PreviousDueAmount = get_val("SELECT StuAdmFeesDue FROM `StuAdmFeesParent` where  StuAdmFeesId='$SingleParentId'  and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesDue");
					
						if($PreviousDueAmount!="0" and $PreviousDueAmount!="")
						{
							$DueAmount = $PreviousDueAmount-$PaymentAmnt;
						}
						else
						{
							$StuAdmFeesTot = get_val("SELECT StuAdmFeesTot FROM `StuAdmFeesParent` where  StuAdmFeesId='$SingleParentId'  and StuAdmFeesStat='0' and EntryStat='E' limit 1","StuAdmFeesTot");
							$ExStuAdmFeesTot = array_filter(explode("|", $StuAdmFeesTot));
							$TotAmount = array_sum($ExStuAdmFeesTot);

							$DueAmount = $TotAmount-$PaymentAmnt;
						}

						if($PreviousPaidAmount!="0" and $PreviousPaidAmount!="")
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
						
						if(PARAM_CONFIG_MODE=="BATU")
						{
							$sqlTABLE_ICRREGN="select BatchNo,CfCoId,Branch,EmId,CfIsProv,FormNo,CgId,CfProvPrnRmk,RgNo from icrregnforms where StuId='$StuIdForAdmFees' limit 1";
							$RessqlTABLE_ICRREGN=fexecute($sqlTABLE_ICRREGN);
							$DataRessqlTABLE_ICRREGN=farray_fetch($RessqlTABLE_ICRREGN);
							$BatchNo=$DataRessqlTABLE_ICRREGN['BatchNo'];
							$CfCoId=$DataRessqlTABLE_ICRREGN['CfCoId'];
							$Branch=$DataRessqlTABLE_ICRREGN['Branch'];
							$EmId=$DataRessqlTABLE_ICRREGN['EmId'];
							$CfIsProv=$DataRessqlTABLE_ICRREGN['CfIsProv'];
							$FormNo=$DataRessqlTABLE_ICRREGN['FormNo'];
							$CgId=$DataRessqlTABLE_ICRREGN['CgId'];
							$CfProvPrnRmk=$DataRessqlTABLE_ICRREGN['CfProvPrnRmk'];
							$RgNo=$DataRessqlTABLE_ICRREGN['RgNo'];

							if(empty($RgNo))
							{
								$CfBrId=get_val("SELECT CfBrId FROM `branch` WHERE branch_code='$Branch' limit 1","CfBrId");
								$CfLevelId=get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$CfCoId' limit 1","CfLevelId");
	
								unset($PrnInfoDet);unset($Approve);unset($ClgWiseStudent);$StudentList=$ArrRemk=array();
								$PrnInfoDet=array("SnNO"=>$BatchNo,"CoId"=>$CfCoId,"BrId"=>$CfBrId,"CoLvl"=>$CfLevelId,"EmId"=>$EmId,"is_provi"=>$CfIsProv);
								$Approve=array($FormNo);
								$ClgWiseStudent[]=$FormNo;
								$StudentList[$CgId]= implode('|',$ClgWiseStudent);
								$ArrRemk[$FormNo]=$CfProvPrnRmk;
								$response=GenratePRNNew($PrnInfoDet,$Approve,$StudentList,$ArrRemk);
							}
							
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
					$UpdPreAdmStudRequest="update  `PreAdmStudRequest` set StudReqPayStat='1' where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqStat='1'  and StudReqAdmMode='3'";
					$ResUpdPreAdmStudRequest = fexecute($UpdPreAdmStudRequest);
					
				}
				elseif($Module == "EF")
				{
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
					$UpdExamForms="update `ExamForms` set EfPayStat='S' WHERE `EfId` = '$MasterId' limit 1";
					$ResUpdExamForms = fexecute($UpdExamForms);
					$AffectRows=mysqli_affected_rows($conn);
					if($AffectRows=='0' or empty($MasterId))
					{
						change_log($StuLoginId,$UpdExamForms,"|".$RgNo."|".$MasterId."|","EF_FAIL");
					}
					EMAIL_MSG($EMail,$EMail,$SenderName,'Exam Form Notification '.$RgNo,$html,$Path,$FileName);
				}
				// mamta
				if ($DonotRedirect != '1') 
				{
					alert_sucess($url,"Transaction Successful");
				}
			}
			
			else
			{
				if($Module=="AF" OR $Module == "TC" OR $Module == "LC" OR $Module == "MC"  OR $Module == "CET")
				{
					if ($MasterType=="AdmissionFees") 
					{
						$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
						//$url=PAYMENT_REDIRECT_DOMAIN."admin/PayAdmFeeOnline.php";
						/*$DelAdmFeeParent = "DELETE FROM `StuAdmFeesParent` where StuAdmFeesId='$SingleParentId' and StuAdmFeesStat='0' limit 1";
						$ResDelAdmFeeParent=fexecute($DelAdmFeeParent);*/

						/*$DelAdmFeeChild = "DELETE FROM `StuAdmFeesChild` where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResDelAdmFeeChild=fexecute($DelAdmFeeChild);*/
				    	
				    	/*$DelAdmPayDetails = "DELETE FROM `StuAdmPaymentDetails` where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResDelAdmPayDetails=fexecute($DelAdmPayDetails);*/

				    	$UpdAdmFeeChild = "UPDATE `StuAdmFeesChild` set StuAdmFeesHeadStat='0' , EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResUpdAdmFeeChild=fexecute($UpdAdmFeeChild);

				    	$UpdAdmPayDetails = "UPDATE StuAdmPaymentDetails set StuAdmPayStat='0' ,EntryTime='$CurrentTime' where StuAdmFeesChId='$SingleChildId' limit 1";
				    	$ResUpdAdmPayDetails=fexecute($UpdAdmPayDetails);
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
					$UpdPreAdmStudRequest="update  `PreAdmStudRequest` set StudReqPayStat='0' where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqStat='1' and StudReqAdmMode='3'";
					$ResUpdPreAdmStudRequest = fexecute($UpdPreAdmStudRequest);
				}
				elseif($Module == "EF")
				{
					$url=PAYMENT_REDIRECT_DOMAIN."/stu_login_chk.php?StuLoginId=".$StuLoginId;
					$UpdExamForms="update `ExamForms` set EfPayStat='N' WHERE `EfId` = '$MasterId' and EfPayStat='N' limit 1";
					$ResUpdExamForms = fexecute($UpdExamForms);
					$AffectRows=mysqli_affected_rows($conn);
					if($AffectRows=='0' or empty($MasterId))
					{
						change_log($StuLoginId,$UpdExamForms,"|".$RgNo."|".$MasterId."|","EF_FAIL");
					}
					//EMAIL_MSG($EMail,$EMail,$SenderName,'Exam Form Notification '.$RgNo,$html,$Path,$FileName);
				}
				// mamta
				if ($DonotRedirect != '1') 
				{
					alert_fail($url,"Transaction Rejected");
				}
			}
		}
	}
}
?>