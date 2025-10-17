<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
foreach ($ArrAdmFeeId as $key => $SingleAdmFeeId) 
{
    $SingleAdmFeeId;
    $SingleAdmFeesHeadId[] = $ArrAdmFeesHeadId[$key];

 	$ExpldSingleAdmFeesHeadType = array_filter(explode('|', $ArrAdmFeesHeadType[$key]));
    $SingleAdmFeesHeadType[] = implode($ExpldSingleAdmFeesHeadType,"*");

    ///$ExpldAdmFeeAmount = array_filter(explode('|', $ArrAdmFeeAmount[$key]));
    $ExpldAdmFeeAmount = explode('|', $ArrAdmFeeAmount[$key]);
  
	$SingleAdmUnivClgHeadFee[] = implode($ExpldAdmFeeAmount,"*");

 	////$SingleAdmUnivClgHeadFee[] =  $ArrAdmUniFee[$key]."*".$ArrAdmClgFee[$key];
}

$AllAdmFeesHeadId = "|".implode("|",$SingleAdmFeesHeadId)."|";
$AllAdmFeesHeadType = "|".implode("|",$SingleAdmFeesHeadType)."|"; //HeadTypes(Univ/Colg)
$AllAdmUnivClgHeadFee = "|".implode("|",$SingleAdmUnivClgHeadFee)."|";//HeadTypeWise fees
?>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
    $("#Save").prop("disabled", true);
</script>
<?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if ($PayMode!='') 
{
	?>
	<script>
		$("#Save").prop("disabled", false);
	</script>
	<?
}
if($_GET['spcl_value']=='PayMode')
{
    $PayModeLable = get_val("SELECT CdDesc From codes where CdType='PayModeOf' and CdId='$PayMode' limit 1","CdDesc");
    ?><script> $("#RefNoLbl").html("Reference No");$("#PayDtLbl").html("Date"); $("#PayRcptLbl").html("Receipt");$("#PayRcpt").attr("disabled",true);</script><?

    $ArrBlank=["RefNo","BnkName","BrnName","PayDt","PayAmnt","PayRcpt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($PayMode=='2')  // Cash Payment
    {
    	?>
    	<script>
            $("#RefNoLbl").html("Reference No");
            $("#PayDtLbl").html("Date");
    		$("#RefNo").prop("readonly",true);
    		$("#BrnName").prop("readonly",true);
    		$("#BnkName").prop("readonly",true);
            $("#PayRcptLbl").html("Receipt");
            $("#PayRcpt").attr("disabled",true);
    	</script>
    	<?
    }
    elseif ($PayMode=='4') //Bank Challan Payment
    {
        ///$BankChallanNo = get_val("SELECT StuAdmFeesHeadChallanNo from StuAdmFeesChild where StuAdmFeesId='$FeesParentId' and StuAdmFeesHeadPayType='2' and StuAdmFeesHeadPayMode='$PayMode' and StuAdmFeesHeadChallanGenStat='1' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadChallanNo");
        ?>
        <script>
            $("#RefNoLbl").html("<?php echo $PayModeLable;?> No ");
            $("#PayDtLbl").html("<?php echo $PayModeLable;?> Date");
            /*$("#RefNo").prop("readonly",true); 
            $("#RefNo").val("<?echo $BankChallanNo;?>");*/
            $("#BrnName").prop("readonly",true);
            $("#BnkName").prop("readonly",true);
            $("#PayRcptLbl").html("<?php echo $PayModeLable;?> Receipt ");
            $("#PayRcpt").attr("disabled",false);
        </script>
        <?
    }
    elseif($PayMode!='') //DD / Cheque Payment
    {
        ?>
        <script>
            $("#RefNoLbl").html("<?php echo $PayModeLable;?> No ");
            $("#PayDtLbl").html("<?php echo $PayModeLable;?> Date");
            $("#RefNo").prop("readonly",false);
            $("#BrnName").prop("readonly",false);
            $("#BnkName").prop("readonly",false);
            $("#PayRcptLbl").html("<?php echo $PayModeLable;?> Receipt ");
            $("#PayRcpt").attr("disabled",false);
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='Save')
{
    $ExpodeTotFees = array_filter(explode('|', $HiddTotAmnt));
    foreach ($ExpodeTotFees as $key => $Fees) 
    {
        $TotFees+= $Fees;
    }

    $BalanceAmnt = $DueAmnt - $PayAmnt;
    $TotalPayAmnt = $HiddPaidAmnt + $PayAmnt;

	if ($PayMode=='2') 
    {
    	$ValidArray=["PayDt","PayAmnt"];
    	$StuAdmPayReconcileStat = '1';
    }
    elseif($PayMode=='4')
    {
        $ValidArray=["RefNo","PayDt","PayAmnt"];
        $StuAdmPayReconcileStat = '0';
    }
    else
    {
    	$ValidArray=["RefNo","BnkName","BrnName","PayDt","PayAmnt"];
    	$StuAdmPayReconcileStat = '0';
    }

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    if ($PayMode!='2') //other than cash payment mode
    {
        $PayRcptFilePath="../uploads/OfflinePaymentReciept";

        if(!file_exists($PayRcptFilePath))
        {
            mkdir($PayRcptFilePath,0777);
        }

        $DocPayRcptFile=$_FILES['PayRcpt']['name'];
        if($DocPayRcptFile!="")
        {
            $ext=pathinfo($DocPayRcptFile, PATHINFO_EXTENSION);
            if($ext!='')
            {
                /*if ($PayMode=="4") 
                {
                    $BankChallanNo = get_val("SELECT StuAdmFeesHeadChallanNo from StuAdmFeesChild where StuAdmFeesId='$FeesParentId' and StuAdmFeesHeadPayType='2' and StuAdmFeesHeadPayMode='$PayMode' and StuAdmFeesHeadChallanGenStat='1' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadChallanNo");

                    $RefNo=$BankChallanNo;
                }
                */
                $FileName="Rcp_".$RefNo.".".$ext; 
                $FileName_Path=$PayRcptFilePath."/".$FileName;
                move_uploaded_file($_FILES['PayRcpt']['tmp_name'], $FileName_Path);
            }
            else
            {
                $FileName='';
            }
            $PayRcpt=$FileName;
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Acknowledgement Reciept..!', 'Red', 'close','','','','PayRcpt');
            exit();
        }
    }

    $ChkDupliRefNo=get_val("SELECT StuAdmPayRefNo  from StuAdmPaymentDetails where StuAdmPayRefNo='$RefNo' and StuAdmPaidStat='1' and StuAdmPayStat='1' and EntryStat='E' limit 1","StuAdmPayRefNo"); 
    
    if($ChkDupliRefNo!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Cheque / DD Number Found...!', 'Red', 'close','','','',"PaymentOrdId");
        exit();
    }

	/*echo "<br>".$InsPayDetails = "INSERT INTO `StuAdmPaymentDetails`(`StuAdmFeesId`, `StuAdmFeesChId`,`StuAdmPaySnNo`, `StuAdmPaySnSrNo`, `StuAdmPayExmId`, `StuAdmPayEmId`, `StuAdmPayCgId`, `StuAdmPayAppNo`, `StuAdmPayAmnt`, `StuAdmPayDate`, `StuAdmPayType`, `StuAdmPayMode`, `StuAdmPayRefNo`, `StuAdmPayBankName`, `StuAdmPayBankBranch`, `StuAdmPayReconcileStat`, `StuAdmPaidStat`,`StuAdmPayStat`, `EntryStat`, `Entryby`, `EntryTime`) values ('$FeesParentId','$FeesChildId','$sel_session','$SnSrNo','$ExmId','$EmId','$sel_college','$StuAppNo','$PayAmnt','$PayDt','2','$PayMode','$RefNo','$BnkName','$BrnName','$StuAdmPayReconcileStat','1','1','E','$login_id','$CurrentTime')";
	$ResPayDetails =fexecute($InsPayDetails);
	if ($ResPayDetails) 
	{*/
        $PayCurncy = get_val("SELECT StuAdmFeesCurr from StuAdmFeesParent  where StuAdmFeesId='$FeesParentId' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesCurr");

		$UpdFeesParent = "UPDATE  StuAdmFeesParent SET StuAdmFeesPaid='$TotalPayAmnt',StuAdmFeesDue='$BalanceAmnt' where StuAdmFeesId='$FeesParentId' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
		$ResFeesParent =fexecute($UpdFeesParent);
		if ($ResFeesParent) 
		{
            $StuAdmFeesHeadPaid = $PayAmnt;
            $StuAdmFeesHeadUnPaid = $BalanceAmnt;

            /*if ($PayMode=="4") 
            {
                $UpdAdmFeeChild = "UPDATE StuAdmFeesChild SET  StuAdmFeesHeadPaid = '$StuAdmFeesHeadPaid', StuAdmFeesHeadUnPaid ='$StuAdmFeesHeadUnPaid', StuAdmFeesHeadPayStat='1',EntryBy='$login_id', EntryTime='$CurrentTime' where StuAdmFeesId ='$FeesParentId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1"; 
                $ResAdmFeeChild=fexecute($UpdAdmFeeChild);
            }
            else
            {*/
                if ($PayMode=="4") 
                {
                    $StuAdmFeesHeadChallanNo = $RefNo;
                    $StuAdmFeesHeadChallanGenStat = "1";
                    $StuAdmFeesHeadChallanDate = $CurrentTime;
                }
                $InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`,`StuAdmFeesHeadPayType`,`StuAdmFeesHeadPayMode`,`StuAdmFeesHeadChallanGenStat`,`StuAdmFeesHeadChallanNo`,`StuAdmFeesHeadChallanDate`, `StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$FeesParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','1','2','$PayMode','$StuAdmFeesHeadChallanGenStat','$StuAdmFeesHeadChallanNo','$StuAdmFeesHeadChallanDate','1','', 'E', '$login_id', '$CurrentTime')";
                $ResAdmFeeChild=fexecute($InsAdmFeeChild);
                $FeesChildId=$conn->insert_id;
            /*}*/
            
            if($ResAdmFeeChild)
			{
                $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
                $InsPayDetails = "INSERT INTO `StuAdmPaymentDetails`(`StuAdmPayModule`,`StuAdmFeesId`, `StuAdmFeesChId`,`StuAdmPaySnNo`, `StuAdmPaySnSrNo`, `StuAdmPayExmId`,  `StuAdmPayCoId`,`StuAdmPayEmId`, `StuAdmPayCgId`,`StuAdmPayStuId`, `StuAdmPayAppNo`, `StuAdmPayAmnt`,`StuAdmPayCurncy`, `StuAdmPayDate`, `StuAdmPayType`, `StuAdmPayMode`, `StuAdmPayRefNo`, `StuAdmPayBankName`, `StuAdmPayBankBranch`, `StuAdmPayRcpt`,`StuAdmPayReconcileStat`, `StuAdmPaidStat`,`StuAdmPayStat`, `EntryStat`, `Entryby`, `EntryTime`) values ('$Module','$FeesParentId','$FeesChildId','$sel_session','$SnSrNo','$ExmId','$sel_course','$EmId','$sel_college','$StuId','$StuAppNo','$PayAmnt','$PayCurncy','$PayDt','2','$PayMode','$RefNo','$BnkName','$BrnName','$PayRcpt','$StuAdmPayReconcileStat','1','1','E','$login_id','$CurrentTime')";
                $ResPayDetails =fexecute($InsPayDetails);
                $StuAdmPayId=$conn->insert_id;
                if ($ResPayDetails) 
                {
                    $SnNo = $sel_session;
                    $PaymentAmnt = $PayAmnt;
                    $PaymentType="2";
                    $PaymentMode= get_val("SELECT CdDesc from codes where CdId='$PayMode' and CdType='PayModeOf' limit 1","CdDesc");;
                    $PaymentRcpt = $PayRcpt;
                    $PaymentRefId = $RefNo;
                    $PaymentDate = date('Y-m-d');
                    $PaymentTime=$TimeStamp;
                    $PaymentBy=$login_id;

                    $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $StuUniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);

                    $PaymntResId=$conn->insert_id;
                    $UpdPayDetails = "UPDATE `StuAdmPaymentDetails` set StuAdmPayResId = '$PaymntResId' where StuAdmPayId='$StuAdmPayId' limit 1";
                    $ResUpdPayDetails =fexecute($UpdPayDetails);
              
                    if ($SqlResult) 
                    {
                        $ArrBlank=["RefNo","BnkName","BrnName","PayDt","PayAmnt"];
        			    foreach($ArrBlank as $Element)
        			    {
        			        ?><script>$("#<?echo $Element;?>").val("");</script><?
        			    }
        			    
        			    ?>
        		            <script type="text/javascript">
        		            	window.location.href = ('AdmFeesOfflinePaymentList.php?A=<?php echo base64_encode($sel_session)?>&B=<?echo base64_encode($ExmId)?>&C=<?echo base64_encode($sel_faculty)?>&D=<?echo base64_encode($sel_course)?>&E=<?echo base64_encode($FeeFormType)?>');
        		            </script>
        		        <?
        			    new_alert('fa fa-check', 'Success', 'Payment Details Saved Successfully...!', 'Green', 'close','','','','');
                        exit();
                    }
                }
                else
                {
                    //If Record not inserted in StuAdmPaymentDetails Table then update Fees Parent & Delete record from Fees Child Table
                    $BalanceAmnt = $DueAmnt;
                    $TotalPayAmnt = $HiddPaidAmnt;
                    $UpdFeesParent = "UPDATE  StuAdmFeesParent SET StuAdmFeesPaid='$TotalPayAmnt',StuAdmFeesDue='$BalanceAmnt' where StuAdmFeesId='$FeesParentId' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
                    $ResFeesParent =fexecute($UpdFeesParent);
                    if ($ResFeesParent) 
                    {
                        $DelFeesChild = "DELETE from StuAdmFeesChild where StuAdmFeesId='$FeesParentId' and  StuAdmFeesChId='$FeesChildId' limit 1";
                    }
                    new_alert('fa fa-warning', 'WARNING', 'Unable To Saved Payment Details...!', 'Red', 'close','','','','');
                    exit();
                }
			}
		}
/*	}*/
}
?>