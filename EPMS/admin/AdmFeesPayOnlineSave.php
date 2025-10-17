<?
session_start();
$login_id=$_SESSION['login_id'];
$UniqId=$_SESSION['uniq_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='PayOnlineFees')
{
	if ($MasterType=='Mandate') 
	{
		///$PayModule="ADMFEE_MND";
		$PaymentBillNo=$InvNo;
	}
	elseif ($MasterType=='Invoice') 
	{
		///$PayModule="ADMFEE_INV";
		$PaymentBillNo=$InvNo;
	}
	if ($MasterType=='TCLC') 
	{
		
		$StuDestCgId=get_val("SELECT StuDestCgId from TcLcMaster where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'","StuDestCgId");
		/*$TcLcMode=get_val("SELECT TcLcMode from TcLcMaster where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'","TcLcMode");
		$PayModule=get_val("select CdCode from codes where CdId='$TcLcMode' and CdType='TcLc' limit 1","CdCode");*/
		$SnNo=$StuSnNo;
	    $EmId=$StuEmId;
	    $ShId=$StuDestCgId;
	}

	$Module=$PayModule;
	$PaymentRes ="";
	$PaymentMode="ONLINE";
    $PaymentCrncy="INR";
    $PaymentRcpt="";
    $PaymentBy=$login_id;
	$PaymentType='1';//online
    $PaymentStat='1';
    $PaymentDate = date('Y-m-d');
    $PaymentTime=$TimeStamp;
   	$PaymentAmnt =$InvAmnt;

    $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $StuUniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);
   
    if($SqlResult)
	{
		if($MasterType=='Mandate')
		{
			$UpdMandateMaster = "UPDATE `AdmFeesMandate` SET `AdmFeesMandatePayType`='1' ,`AdmFeesMandatePayStat`='1' ,`AdmFeesMandateReconcileStat`='1'  where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
			$ResUpdMandateMaster = fexecute($UpdMandateMaster);

			$UpdPaymntResSql = "UPDATE `PaymentResponse` SET PaymentReconcileStat='1' , PaymentReconcileBy='$login_id' ,PaymentReconcileTime ='$TimeStamp' where Module='$Module' and PaymentBillNo='$InvNo' limit 1";
			$UpdPaymntRes = fexecute($UpdPaymntResSql);
		}
		elseif($MasterType=='Invoice')
		{
			$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayType`='1',`AdmFeesInvPayStat`='1' ,`AdmFeesInvReconcileStat`='1' where AdmFeesInvMId='$MasterId' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
			$ResUpdInvMaster = fexecute($UpdInvMaster);

			$UpdPaymntResSql = "UPDATE `PaymentResponse` SET PaymentReconcileStat='1' , PaymentReconcileBy='$login_id' ,PaymentReconcileTime ='$TimeStamp' where Module='$Module' and PaymentBillNo='$InvNo' limit 1";
			$UpdPaymntRes = fexecute($UpdPaymntResSql);
		}
		elseif ($MasterType=='TCLC') 
		{
			$UpdTcLcMaster = "UPDATE `TcLcMaster` SET `StuPayStat`='3' where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'";
			$ResUpdTcLcMaster = fexecute($UpdTcLcMaster);
		}
		$PayOnlineUrl = "../CampusOnlinePayment/PaymentCode1/dataFrom_old.php?A=".base64_encode($StuAppNo)."&B=".base64_encode($StuUniqId)."&C=".base64_encode($StuId)."&Module=".base64_encode('AdmissionFeeModule')."&StuAdmFeesId=".base64_encode($AdmFeeParentId);
		if ($ResUpdMandateMaster OR $ResUpdInvMaster OR $ResUpdTcLcMaster) 
		{
			if($MasterType=='Mandate')
			{
				$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='1' ,`AdmFeesInvReconcileStat`='1' where `AdmFeesInvNo` IN($MandateInv) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
				$ResUpdInvMaster = fexecute($UpdInvMaster);
			}
			?>
				<script type="text/javascript">
					$("#btn_pay_fees").val("Paid");
					$("#btn_pay_fees").prop("disabled",true);
					window.location.href ="<?php echo $PayOnlineUrl;?>";
				</script>
			<?
		}
		//new_alert('fa fa-check', 'SUCCESS', 'Payment Done Successfully...!', 'Green', 'close', 'ApplyTcLc.php');
		//exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Transaction Failed..!', 'Red', 'close', 'ApplyTcLc.php');
		exit();
	}
}
?>