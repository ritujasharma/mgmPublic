<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$ReconcileDate = date("Y-m-d");
if($_REQUEST['spcl_value']=='ReconcilePayment')
{
	if ($Type=='Invoice') 
	{
		$UpdReconSql = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvReconcileStat`='1' where AdmFeesInvMId='$AdmFeesMasterId' and AdmFeesInvPayStat='1' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
		$UpdReconRes = fexecute($UpdReconSql);

		$UpdPaymntResSql = "UPDATE `PaymentResponse` SET PaymentReconcileStat='1' , PaymentReconcileBy='$login_id' ,PaymentReconcileTime ='$TimeStamp' where Module='$Module' and PaymentBillNo='$InvNo' and PaymentId='$PayResponseId' limit 1";
		$UpdPaymntRes = fexecute($UpdPaymntResSql);
	}
	elseif($Type=='Mandate')
	{
		$UpdReconSql = "UPDATE `AdmFeesMandate` SET `AdmFeesMandateReconcileStat`='1'  where AdmFeesMandatId='$AdmFeesMasterId' and AdmFeesMandatePayStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
		$UpdReconRes = fexecute($UpdReconSql);

		$UpdPaymntResSql = "UPDATE `PaymentResponse` SET PaymentReconcileStat='1' , PaymentReconcileBy='$login_id' ,PaymentReconcileTime ='$TimeStamp' where Module='$Module' and PaymentBillNo='$InvNo' and PaymentId='$PayResponseId' limit 1";
		$UpdPaymntRes = fexecute($UpdPaymntResSql);
	}
	elseif($Type=='OfflinePayment')
	{
		$UpdReconSql = "UPDATE `StuAdmPaymentDetails` SET `StuAdmPayReconcileStat`='1'  where StuAdmPayId='$AdmFeesMasterId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and EntryStat='E'";
		$UpdReconRes = fexecute($UpdReconSql);

		$UpdPaymntResSql = "UPDATE `PaymentResponse` SET PaymentReconcileStat='1' , PaymentReconcileBy='$login_id' ,PaymentReconcileTime ='$TimeStamp' where Module='$Module' and PaymentId='$PayResponseId' limit 1";
		$UpdPaymntRes = fexecute($UpdPaymntResSql);
	}
	if ($UpdReconRes) 
	{
		$PayOnlineUrl = "AdmFeesPaymentReconcile.php?A=".base64_encode($AdmFeesMasterId)."&B=".base64_encode($Type);
		
		if($Type=='Mandate')
			{
				$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvReconcileStat`='1' where `AdmFeesInvMId` IN($MandateInvId) and AdmFeesInvPayStat='1' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
				$ResUpdInvMaster = fexecute($UpdInvMaster);
			}
		?>
			<script type="text/javascript">
				window.location.href ="<?php echo $PayOnlineUrl;?>";
			</script>
		<?
		new_alert('fa fa-check', 'Success', $Type.' Payment Details Reconciled Successfully...!', 'Green', 'close','','','','');
	}
}
?>
