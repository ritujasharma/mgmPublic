<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$CgId=$_SESSION['CgId'];
extract($_POST);

if($_REQUEST['spcl_value']=='GenerateChallan')
{
	$AdmFeesChallanDate = date('Y-m-d'); 
	if ($HidMasterType=='Mandate') 
	{
		$ChkDupMandateChallan=get_val("select CId from counter where CSnNo='-11' and CounterFor='MandateChallan' limit 1","CId");
	    if($ChkDupMandateChallan=='')
	    {
	        $InsMandateChallanCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'MandateChallan', '1', '0')";
	        $ResMandateChallanCounter=fexecute($InsMandateChallanCounter);
	    } 
		$OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='MandateChallan'","Counter");
    	$NewCounter = $OldCounter+1;
    	$AdmFeesChallanNo = "MNDCHLN4000".$NewCounter;

    	$UpdMandateMaster = "UPDATE `AdmFeesMandate` SET AdmFeesMandateChallanGenStat='1',AdmFeesMandateChallanDate='$AdmFeesChallanDate' , AdmFeesMandateChallanNo ='$AdmFeesChallanNo' , AdmFeesMandatePayType='2' where AdmFeesMandatId='$HidMasterId' and  AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
		$ResUpdMandateMaster = fexecute($UpdMandateMaster);
	}
	elseif ($HidMasterType=='Invoice') 
	{
		$ChkDupInvoiceChallan=get_val("select CId from counter where CSnNo='-11' and CounterFor='InvoiceChallan' limit 1","CId");
	    if($ChkDupInvoiceChallan=='')
	    {
	        $InsInvoiceChallanCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'InvoiceChallan', '1', '0')";
	        $ResInvoiceChallanCounter=fexecute($InsInvoiceChallanCounter);
	    } 
		$OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='InvoiceChallan'","Counter");
    	$NewCounter = $OldCounter+1;
    	$AdmFeesChallanNo = "INVCHLN3000".$NewCounter;

    	$UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET AdmFeesInvChallanGenStat='1',AdmFeesInvChallanDate='$AdmFeesChallanDate' , AdmFeesInvChallanNo ='$AdmFeesChallanNo' , AdmFeesInvPayType='2' where AdmFeesInvMId='$HidMasterId' and  AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
		$ResUpdInvMaster = fexecute($UpdInvMaster);
	}

	$PayOnlineUrl ="AdmFeesPayOffline.php?A=".base64_encode($HidMasterId)."&B=".base64_encode($HidMasterType);
	if ($ResUpdMandateMaster OR $ResUpdInvMaster) 
	{
		if ($HidMasterType=='Mandate') 
		{
			$UpdCounter = "UPDATE counter set Counter ='$NewCounter' where `CounterFor`='MandateChallan'";
	        $ResUpdCounter=fexecute($UpdCounter);
        }
		elseif ($HidMasterType=='Invoice') 
		{
			$UpdCounter = "UPDATE counter set Counter ='$NewCounter' where `CounterFor`='InvoiceChallan'";
        	$ResUpdCounter=fexecute($UpdCounter);
		}

		?>
			<script type="text/javascript">
				$("#btn_generate_challan").prop("disabled",true);
				window.location.href ="<?php echo $PayOnlineUrl;?>";
			</script>
		<?
		new_alert('fa fa-check', 'Success', $HidMasterType.' Challan Generated Successfully...!', 'Green', 'close','','','','');
	}
}
?>