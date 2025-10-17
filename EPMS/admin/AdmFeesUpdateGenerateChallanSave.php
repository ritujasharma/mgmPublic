<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);

if($_REQUEST['spcl_value']=='UpdateChallan')
{
	$ValidArray=["ChallanUtr"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $ChallanAckFilePath="../uploads/".$ChallanType;

    if(!file_exists($ChallanAckFilePath))
    {
        mkdir($ChallanAckFilePath,0777);
    }

    $DocChallanAckFile=$_FILES['ChallanAckFile']['name'];
    if($DocChallanAckFile!="")
    {
        $ext=pathinfo($DocChallanAckFile, PATHINFO_EXTENSION);
        if($ext!='')
        {
            $FileName=$ChallanNo.".".$ext;
            $FileName_Path="../uploads/".$ChallanType."/".$FileName;
            move_uploaded_file($_FILES['ChallanAckFile']['tmp_name'], $FileName_Path);
        }
        else
        {
            $FileName='';
        }
        $ChallanAckFile=$FileName;
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload Acknowledgement Reciept..!', 'Red', 'close','','','','ChallanAckFile');
        exit();
    }

    $ChkDupliRefNo=get_val("SELECT PaymentOrdId  from PaymentResponse where PaymentOrdId='$ChallanNo' and PaymentStat='1' limit 1","PaymentOrdId"); 
    
    if($ChkDupliRefNo!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Challan Number Found...!', 'Red', 'close','','','',"PaymentOrdId");
        exit();
    }

    if ($ChallanType=='Mandate') 
    {
        ///$PayModule="ADMFEE_MND";
    }
    elseif ($ChallanType=='Invoice') 
    {
        ///$PayModule="ADMFEE_INV";
    }

    $PaymentRes ="";
    $PaymentMode="OFFLINE";
    $PaymentCrncy="INR";
    $PaymentRcpt=$ChallanAckFile;
    $PaymentBy=$login_id;
    $PaymentType='2';//offline
    $PaymentStat='1';
    $PaymentDate = date('Y-m-d');
    $PaymentTime=$TimeStamp;
    $Module=$PayModule;
    $PaymentOrdId =$ChallanNo;
    $PaymentRefId =$ChallanUtr;
    $PaymentBillNo =$InvNo;
    $PaymentAmnt =$GenChallanUnivFeesAmnt;

    $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $StuUniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);

    if($SqlResult)
    {
        if ($ChallanType=='Invoice') 
    	{
    		$UpdChallanDetailsSql = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='1',AdmFeesInvChallanUtr='$ChallanUtr',AdmFeesInvChallanAckFile='$ChallanAckFile' where AdmFeesInvMId='$MasterId'  and AdmFeesInvGenStat='1' and AdmFeesInvChallanGenStat='1' and AdmFeesInvPayType='2' and AdmFeesInvStat='1' and EntryStat='E'";
            $ResUpdChallanDetails = fexecute($UpdChallanDetailsSql);  
    	}
    	elseif($ChallanType=='Mandate')
    	{
    		$UpdChallanDetailsSql = "UPDATE `AdmFeesMandate` SET `AdmFeesMandatePayStat`='1' ,AdmFeesMandateChallanUtr='$ChallanUtr',	AdmFeesMandateChallanAckFile='$ChallanAckFile' where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and  AdmFeesMandateChallanGenStat='1' and AdmFeesMandatePayType='2' and AdmFeesMandateStat='1' and EntryStat='E'";
            $ResUpdChallanDetails = fexecute($UpdChallanDetailsSql);
    	}
    	
    	$PayOnlineUrl = "AdmFeesUpdateGenerateChallan.php?A=".base64_encode($MasterId)."&B=".base64_encode($ChallanType);
        
    	if ($ResUpdChallanDetails) 
    	{
            if($ChallanType=='Mandate')
            {
                $UpdInvMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvPayStat`='1' where `AdmFeesInvNo` IN($MandateInv) and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
                $ResUpdInvMaster = fexecute($UpdInvMaster);
            }
    		?>
    			<script type="text/javascript">
    				window.location.href ="<?php echo $PayOnlineUrl;?>";
    			</script>
    		<?
    		new_alert('fa fa-check', 'Success', $ChallanType.' Challan Details Updated Successfully...!', 'Green', 'close','','','','');
    	}
    }
}
