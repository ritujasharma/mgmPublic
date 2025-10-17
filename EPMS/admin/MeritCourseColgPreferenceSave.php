<?
session_start();
$login_id=$_SESSION['login_id'];
$StuUniqId=$_SESSION['uniq_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
$SnSrNo=GetSnSrNo($StuSnNo);

if($_REQUEST['spcl_value']=='ShowAlert')
{
	$PayTrnAlertId = $_REQUEST['del_id'];
	if($PayTrnAlertId=="1")
	{
		new_alert('fa fa-check', 'SUCCESS', 'Thank You We Have Received Payment Successfully...!', 'green', 'close','','','',$Element);
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Registration Fees Payment Failed. Try Again...!', 'green', 'close','','','',$Element);
	}
}
if($_REQUEST['spcl_value']=='FetchFees')
{
	foreach ($ArrPref as $key => $EachPref) 
	{
		if($ArrPrefIdAmount[$key]!="")
		{
			$ArrOfPrefAmount[$key] = $ArrPrefIdAmount[$key];
		}
		else
		{
			?>
			<script>
				$('#ArrPref_<? echo $key;?>').prop('checked',false);
			</script>
			<?
            new_alert('fa fa-warning', 'WARNING', 'Session Date is Expired or Fee Is Not Defined ...!', 'Red', 'close','','','','',$Element); 
            exit();
		}
	}

	$Module=get_val("SELECT CdCode From codes where CdType='ADM_TYPE' and CdId='$AdmModeType' limit 1","CdCode");

    $GetTotalAmount = get_val("SELECT StudReqAmnt from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqAmnt");

	if ($GetTotalAmount!="") 
	{
		$GetPaidAmount = get_val("SELECT SUM(PaymentAmnt) as PaymentAmnt from PaymentResponse where Module='$Module' and UniqId='$StuUniqId' and StuId='$StuId' and PaymentStat='1' limit 1","PaymentAmnt");
	    if($GetPaidAmount!="")
	    {
	        $GetBalanceAmount = $GetTotalAmount - $GetPaidAmount;
	    }
	    else
	    {
	    	$GetBalanceAmount = $GetTotalAmount;
	    }
	}
    
	$PrefAmount = array_sum($ArrOfPrefAmount);
	$PrefTotalAmount = $GetTotalAmount + $PrefAmount;
	$GetBalanceAmount;
	if($GetBalanceAmount!="")
	{
		$PrefAmount = $PrefAmount + $GetBalanceAmount;
	}
	
	?>
		<script type="text/javascript">
			$("#PrefPayAmount").text('<?php echo $PrefAmount; ?>');
			$("#PrefTotalAmount").text('<?php echo $PrefTotalAmount; ?>');
			$("#PrefBalanceAmount").text('<?php echo $GetBalanceAmount; ?>');
			$("#PrefTotalAmountTxt").val('<?php echo $PrefTotalAmount; ?>');
		</script>
	<?php
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
	if ($AdmModeId!="") 
	{
		?>
	    <script type="text/javascript">
	        $('#btn_apply').attr('disabled',false);
	        $('#btn_apply').attr('onclick','return ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#SaveMsg","",".body_overlay","Apply")');
	    </script>
	    <?
		include('MeritCourseColgPreferenceTbl.php');
	}	
}
elseif($_REQUEST['spcl_value']=='Apply')
{
	//echo $AdmModeId;
	$ValidArray=["AdmModeId"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Admission Mode...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }   
	if ($AdmModeId!="") 
	{
		if ($MinPref=="" OR $MaxPref=="") 
		{
			new_alert('fa fa-warning', 'WARNING', 'Threshold Preference Value Not Set...!', 'Red', 'close','','','',$Element);
	        exit();
		}
		if (sizeof($ArrPref)>0) 
	    {
	        if (sizeof($ArrPref)<$MinPref) 
	        {
	            new_alert('fa fa-warning', 'WARNING', 'Please Select Minimum '.$MinPref.' Preferences...!', 'Red', 'close','','','',$Element);
	            exit();
	        }
	        if (sizeof($ArrPref)>$MaxPref) 
	        {
	            new_alert('fa fa-warning', 'WARNING', 'Please Select Maximum '.$MaxPref.' Preferences...!', 'Red', 'close','','','',$Element);
	            exit();
	        }
	    }
	    else
	    {
	        ?>
	        <script type="text/javascript">
	            $('#btn_apply').attr('disabled',false);
	            $('#btn_apply').attr('onclick','return ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#SaveMsg","",".body_overlay","Apply")');
	        </script>
	        <?  
	        new_alert('fa fa-warning', 'WARNING', 'Please Select Preferences...!', 'Red', 'close','','','',$Element);
	        exit();
	    }

	    $GetDateType = get_val("SELECT SnCalDtType  FROM `PreAdmSnCalChild` WHERE SnCalSnNo='$StuSnNo' and SnCalAdmModeId = '$AdmModeId' and SnCalForId='5' and ('$CurrentDate' between SnCalAdmFrmDt AND SnCalAdmEndDt) and SnCalAdmStat='1' and EntryStat='E' limit 1","SnCalDtType");

	    if ($GetDateType=="") 
		{
			new_alert('fa fa-warning', 'WARNING', 'Session Date is Expired...!', 'Red', 'close','','','','');
	        exit();
		}

	    /*$GetDateType = get_val("SELECT SnCalDtType  FROM `PreAdmSnCalChild` WHERE SnCalSnNo='$StuSnNo' and SnCalAdmModeId = '$AdmModeId' and SnCalForId='5' and ('$CurrentDate' between SnCalAdmFrmDt AND SnCalAdmEndDt) and SnCalAdmStat='1' and EntryStat='E' limit 1","SnCalDtType");

		$StuCast = get_val("SELECT StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuConstiCate");

		$GetAmount = get_val("SELECT FeeConfAmount1 FROM `PreAdmFeeConfig` WHERE FeeConfSnNo='$StuSnNo' and FeeConfAdmModeId = '$AdmModeId' and FeeConfDtType='$GetDateType' and FeeConfFor='$StuCast' and FeeConfStat='1' and EntryStat='E' limit 1","FeeConfAmount1");
		if ($GetAmount=="") 
		{
			new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close','','','','');
	        exit();
		}

		$StudReqId = get_val("SELECT StudReqId from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqAmnt='$GetAmount' and StudReqStat='1' and EntryStat='E' limit 1","StudReqId");*/   

		$StudReqId = get_val("SELECT StudReqId from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqId");    
	    if($StudReqId=="")
		{
			$InsPrefReq = "INSERT INTO `PreAdmStudRequest`(`StudReqSnNo`, `StudReqAdmMode`, `StudReqAdmModeId`, `StudReqStuId`, `StudReqUniqId`, `StudReqAmnt`, `StudReqRollNo`, `StudReqCent`, `StudReqPayStat`, `StudReqStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuSnNo','$AdmModeType','$AdmModeId','$StuId','$StuUniqId','$PrefTotalAmountTxt','','','0','1','E','$login_id','$CurrentTime')";
			$ResInsPrefReq = fexecute($InsPrefReq);
			$StudReqId = $conn->insert_id;
			$IsFirstTime = "True";
		}

		if($StudReqId!="")
		{
			foreach ($ArrPref as $key => $EachPref) 
			{
				$ExplodePref = explode("_", $EachPref);
				$CoId = $ExplodePref[0];
				$BrId = $ExplodePref[1];
				$CgId = $ExplodePref[2];
				$PrefId = $key;

				$CheckDupliPref = get_val("SELECT COUNT(*) as PrefCount from PreAdmStudPref where StudPreStudId='$StuId' and StudPrefUniqId='$StuUniqId' and StudPrefSnNo='$StuSnNo' and StudPrefAdmMode='$AdmModeType' and StudPrefAdmModeId='$AdmModeId' and StudPrefId='$PrefId' and StudPrefCoId='$CoId' and StudPrefBrId='$BrId' and StudPrefCgId='$CgId' and StudPrefStat='1' and EntryStat='E'","PrefCount");
				if ($CheckDupliPref>0) 
				{
					new_alert('fa fa-warning', 'WARNING', 'Duplicate Preferences Found...!', 'Red', 'close','','','','');
	        		exit();
				}
			}

			if($IsFirstTime!="True" and $GetAdmModeWiseAmount=="")//coursewise peferences fee
			{
				$GetPrevStudReqAmnt = get_val("SELECT StudReqAmnt from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqAmnt");
				if($GetPrevStudReqAmnt!="")
				{
					$UpdPrefReq = "UPDATE PreAdmStudRequest set StudReqAmnt='$PrefTotalAmountTxt' where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1";
					$ResUpdPrefReq = fexecute($UpdPrefReq);
				}
			}
			elseif($IsFirstTime=="True" and $GetAdmModeWiseAmount!="")// same fees for all preferences
			{
				$UpdPrefReq = "UPDATE PreAdmStudRequest set StudReqAmnt='$GetAdmModeWiseAmount' where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1";
				$ResUpdPrefReq = fexecute($UpdPrefReq);
			}

			$StudReqPayStat = get_val("SELECT StudReqPayStat from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqPayStat");


			foreach ($ArrPref as $key => $EachPref) 
			{
				$ExplodePref = explode("_", $EachPref);
				$CoId = $ExplodePref[0];
				$BrId = $ExplodePref[1];
				$CgId = $ExplodePref[2];
				$PrefId = $key;

				if($ArrPrefIdAmount[$key]!="")
				{
					$EachPrefAmount = $ArrPrefIdAmount[$key];
				}

				if($GetAdmModeWiseAmount!="" and  $StudReqPayStat=="1")
				{
					//After payment done preferences select by User will updated with payment status ='1'
					$StudPrefPayStat ='1';
				}
				else
				{
					$StudPrefPayStat ='0';
				}

				$InsPref = "INSERT INTO `PreAdmStudPref`(`StudPreStudId`, `StudPrefUniqId`, `StudPrefRollNo`, `StudPrefSnNo`, `StudPrefAdmMode`, `StudPrefAdmModeId`, `StudPrefCapId`, `StudPrefId`, `StudPrefCoId`, `StudPrefBrId`, `StudPrefCgId`, `StudPrefSeqNo`, `StudPrefStat`,`StudPrefAmnt`, `StudPrefPayStat`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('$StuId','$StuUniqId','','$StuSnNo','$AdmModeType','$AdmModeId','','$PrefId','$CoId','$BrId','$CgId','','1','$EachPrefAmount','$StudPrefPayStat','$login_id','E','$CurrentTime')";
				$ResInsPref = fexecute($InsPref);
			}
			if ($ResInsPref) 
			{
				new_alert('fa fa-check', 'SUCCESS', 'Preferences Saved Successfully...!', 'green', 'close','','','',$Element);
				?>
					<script type="text/javascript">
						ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#ShowList","",".body_overlay","ShowList");
					</script>
				<?
            	exit();
			}
		}
	}
}
?>