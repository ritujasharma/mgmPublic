<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$StuUniqId=$_SESSION['uniq_id'];
extract($_POST);
/*if ($_SESSION['RgNo']!='') 
{
	$RgNo=$_SESSION['RgNo'];
}
else
{
	$RgNo=$StuRgNo;
}*/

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

$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
$ResHeadTyp=fexecute($SqlHeadTyp);
unset($ArrHeadId); unset($ArrCdDesc);
while($GetHeadTyp=farray_fetch($ResHeadTyp))
{
    extract($GetHeadTyp);
    $ArrHeadId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}

$StuAdmFeesTyp = "|".implode('|', $ArrHeadId)."|";//Getting Fees HeadTypes
$AllAdmFeesTot = "|".$StuAdmFeesTotUnivAmnt."|".$StuAdmFeesTotColgAmnt."|";//HeadTypeWise total fees
///$StuAdmFeesPaid = $AllAdmFeesTot;$StuAdmFeesDue=0;

$StuAdmFeesDue = $StuAdmFeesTotUnivAmnt + $StuAdmFeesTotColgAmnt;
$StuAdmFeesPaid=0;

if($_REQUEST['spcl_value']=='SaveAdmFees')//online payment
{
	$AdmFeeParentId=get_val("select StuAdmFeesId from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='' and EntryStat='E' limit 1","StuAdmFeesId");
   
    if ($AdmFeeParentId=='')
    {
    	$InsAdmFeeParent="INSERT INTO `StuAdmFeesParent`(`StuAdmFeesSnNo`, `StuAdmFeesSnSrNo`, `StuAdmFeesExmId`, `StuAdmFeesExmSrNo`,`StuAdmFeesCoId`, `StuAdmFeesEmId`, `StuAdmFeesStuId`,`StuAdmFeesAppNo`, `StuAdmFeesCgId`, `StuAdmFeesTyp`,`StuAdmFeesTot`,`StuAdmFeesPaid`,`StuAdmFeesDue`,`StuAdmFeesCurr` ,`StuAdmFeesStat`, `StuAdmFeesRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$SnSrNo', '$ExmId', '$ExmSrNo','$sel_course', '$EmId','$StuId', '$StuAppNo', '$sel_college', '$StuAdmFeesTyp','$AllAdmFeesTot','$StuAdmFeesPaid','$StuAdmFeesDue','$AdmCurId','1','', 'E', '$login_id', '$CurrentTime')";
        $ResAdmFeeParent=fexecute($InsAdmFeeParent);
        $AdmFeeParentId = $conn->insert_id;

        if ($ResAdmFeeParent) 
	    { 
			new_alert('fa fa-check', 'Success', 'Master Details Saved Successfully...!', 'Green', 'close','','','','');
		}
    }

    if ($AdmFeeParentId!='') 
    {
    	////$StuAdmFeesHeadPaid = $AllAdmUnivClgHeadFee;$StuAdmFeesHeadUnPaid = '0';

    	$StuAdmFeesHeadPaid = $StuAdmFeesDue;
    	$StuAdmFeesHeadUnPaid = '0';

		$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`, `StuAdmFeesHeadPayType`,`StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','1','1','1','', 'E', '$login_id', '$CurrentTime')"; 

		$ResAdmFeeChild=fexecute($InsAdmFeeChild);
		if($ResAdmFeeChild)
	    {
	    	$StuAdmFeesPaid = $StuAdmFeesDue;
	    	$StuAdmFeesDue = "0";
	    	$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesTot='$AllAdmFeesTot',StuAdmFeesPaid='$StuAdmFeesPaid' ,StuAdmFeesDue='$StuAdmFeesDue' where StuAdmFeesId='$AdmFeeParentId'";
	    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);

	    	//$StrPayInfo = "PaymentAmnt*";
	    	$Module ="AF";
            $SnNo = $sel_session;
            $PaymentAmnt = $StuAdmFeesPaid;
            $PaymentOrdId = $RefNo;
            $PaymentDate = date('Y-m-d');
            $PaymentTime=$TimeStamp;
            $PaymentBy=$login_id;
            $PaymentReconcileStat="1";
            $PaymentType = "1";
            $PaymentMode = "ONLINE";
            $PaymentStat = "1";
            $UniqId = $StuUniqId;

            $SqlResult=PaymentResponse($StrPayInfo, $Module, $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, $PaymentCrncy, $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, 'SUCCESS', $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$StuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo);


	    	$PayOnlineUrl = "../CampusOnlinePayment/PaymentCode1/dataFrom_old.php?A=".base64_encode($StuAppNo)."&B=".base64_encode($StuUniqId)."&C=".base64_encode($StuId)."&Module=".base64_encode('AdmissionFeeModule')."&StuAdmFeesId=".base64_encode($AdmFeeParentId);
	    	?>
	    	<script type="text/javascript">
	    		$("#btn_payonline").val("Paid");
				$("#btn_payonline").prop("disabled",true);
				$("#btn_payoffline").attr("style","display:none;");
	    		///window.location.href ="<?php echo $PayOnlineUrl;?>";
	    		window.open('<?php echo $PayOnlineUrl;?>','_blank');
	    	</script>
	    	<?
	        new_alert('fa fa-check', 'Success', 'Details Saved Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else
	    {
	        new_alert('fa fa-warning', 'Warning', 'Unable To Save  Details...!', 'Red', 'close','','','','');
	        exit();
		}
	}
}

elseif($_REQUEST['spcl_value']=='PayMode')
{
	if ($PayMode=="4") 
	{
		?>
		<script type="text/javascript">
	    	$("#btn_payoffline").val("Generate Challan");
	    </script>
		<?
	}
	else
	{
		?>
		<script type="text/javascript">
	    	$("#btn_payoffline").val("Pay Offline");
	    </script>
		<?
	}
}

elseif($_REQUEST['spcl_value']=='SaveAdmFeesOffline')//Offline Payment
{
	/*if ($PayMode=="4") 
	{
		$ChkDupBankChlnNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='BankChallan' limit 1","CId");
	    if($ChkDupBankChlnNo=='')
	    {
	        $InsBankChallanCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'BankChallan', '1', '0')";
	        $ResBankChallanCounter=fexecute($InsBankChallanCounter);
	    }
		$OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='BankChallan'","Counter");
	    $NewCounter = $OldCounter+1;
	    $StuAdmFeesHeadChallanNo = "BNKCHLN5000".$NewCounter;
	    $StuAdmFeesHeadChallanGenStat = "1";
	    $StuAdmFeesHeadChallanDate = $CurrentTime;
	}

	$StuAdmFeesHeadPayMode = $PayMode;*/
	
	$AdmFeeParentId=get_val("select StuAdmFeesId from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='' and EntryStat='E' limit 1","StuAdmFeesId");
   
    if ($AdmFeeParentId=='')
    {
    	$InsAdmFeeParent="INSERT INTO `StuAdmFeesParent`(`StuAdmFeesSnNo`, `StuAdmFeesSnSrNo`, `StuAdmFeesExmId`, `StuAdmFeesExmSrNo`,`StuAdmFeesCoId`, `StuAdmFeesEmId`,`StuAdmFeesStuId`, `StuAdmFeesAppNo`, `StuAdmFeesCgId`, `StuAdmFeesTyp`,`StuAdmFeesTot`,`StuAdmFeesPaid`,`StuAdmFeesDue`,`StuAdmFeesCurr`,`StuAdmFeesStat`, `StuAdmFeesRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$SnSrNo', '$ExmId', '$ExmSrNo','$sel_course', '$EmId','$StuId', '$StuAppNo', '$sel_college', '$StuAdmFeesTyp','$AllAdmFeesTot','$StuAdmFeesPaid','$StuAdmFeesDue','$AdmCurId','1','', 'E', '$login_id', '$CurrentTime')";
    	
        $ResAdmFeeParent=fexecute($InsAdmFeeParent);
        $AdmFeeParentId = $conn->insert_id;

        $StuAdmFeesHeadPaid = "0";
        $StuAdmFeesHeadUnPaid = "0";

        if ($ResAdmFeeParent) 
	    { 
	    	/*$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`,`StuAdmFeesHeadPayType`,`StuAdmFeesHeadPayMode`,`StuAdmFeesHeadChallanGenStat`,`StuAdmFeesHeadChallanNo`,`StuAdmFeesHeadChallanDate`, `StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','0','2','$StuAdmFeesHeadPayMode','$StuAdmFeesHeadChallanGenStat','$StuAdmFeesHeadChallanNo','$StuAdmFeesHeadChallanDate','1','', 'E', '$login_id', '$CurrentTime')";

	    	$ResAdmFeeChild=fexecute($InsAdmFeeChild);
            $FeesChildId=$conn->insert_id;
            if($ResAdmFeeChild)
			{ */
				if ($PayMode=="4") 
				{
			    	?>
		            <script type="text/javascript">
		            	window.location.href = ('AdmFeesChallanPdf.php?A=<?php echo base64_encode($StuAdmFeesId);?>&B=<?php echo base64_encode('BankChallan')?>&C=<?php echo base64_encode($Module)?>');
		            </script>
		        	<?
	        	}
		    	?>
		    	<script type="text/javascript">
		    		$("#btn_payoffline").val("Paid");
					$("#btn_payoffline").prop("disabled",true);
					$("#btn_payonline").attr("style","display:none;");
		    	</script>
		    	<?
				new_alert('fa fa-check', 'Success', 'Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			/*}*/
		}
    }
    /*$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`,`StuAdmFeesHeadPayType`,`StuAdmFeesHeadPayMode`,`StuAdmFeesHeadChallanGenStat`,`StuAdmFeesHeadChallanNo`,`StuAdmFeesHeadChallanDate`, `StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','0','2','$StuAdmFeesHeadPayMode','$StuAdmFeesHeadChallanGenStat','$StuAdmFeesHeadChallanNo','$StuAdmFeesHeadChallanDate','1','', 'E', '$login_id', '$CurrentTime')";

	$ResAdmFeeChild=fexecute($InsAdmFeeChild);
    $FeesChildId=$conn->insert_id;
    if($ResAdmFeeChild)
	{ 
    	if ($PayMode=="4") 
		{
	    	?>
            <script type="text/javascript">
            	window.location.href = ('AdmFeesChallanPdf.php?A=<?php echo base64_encode($StuAdmFeesId);?>&B=<?php echo base64_encode('BankChallan')?>&C=<?php echo base64_encode($Module)?>');
            </script>
        	<?
    	}
    	?>
    	<script type="text/javascript">
    		$("#btn_payoffline").val("Paid");
			$("#btn_payoffline").prop("disabled",true);
			$("#btn_payonline").attr("style","display:none;");
    	</script>
    	<?
		new_alert('fa fa-check', 'Success', 'Master Details Saved Successfully...!', 'Green', 'close','','','','');
	}*/
}
?>