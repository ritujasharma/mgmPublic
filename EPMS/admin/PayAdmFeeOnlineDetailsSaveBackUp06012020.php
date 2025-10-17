<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$StuUniqId=$_SESSION['uniq_id'];
extract($_POST);

/**/
$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId where  per.stuId='$StuId' and per.StuStat='1'";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);

$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuNationality");
$StuClgType = get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$sel_college' limit 1","CfCgStat");

$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");
$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

if ($StuQualLvl=="" AND PARAM_CONFIG_MODE=="HBSU" AND $PrevStuSnNo=="1") 
{
    $StuQualUni = get_val("SELECT UnivBoardId FROM `UnivBoardMaster` WHERE `UnivBoardIsHome` = '1' AND `UnivBoardCurrent` = '1' AND `UnivBoardStat`= '1' and `EntryStat`='E' limit 1","UnivBoardId");
}

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");

$ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$sel_faculty,$sel_course,$sel_branch,$EmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist);

$FeeSchmId = $ArrOfData['FeeSchmId'];
$FeeSchm = $ArrOfData['FeeSchm'];
$FeesFor = $ArrOfData['ParentFeesHead'];
$HeadArray = $ArrOfData['ChildFeesHead'];
$CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];

$ArrAdmFeeId = $ArrOfData['ArrFeeId'];
$ArrAdmFeesHeadId = $ArrOfData['ArrFeeHeadId'];
$ArrAdmFeesHeadType = $ArrOfData['ArrFeeHeadType'];
$ArrAdmFeeAmount = $ArrOfData['ArrFeeHeadAmount'];
$CombineHeadAmnt = $ArrOfData['ArrOfCombineHeadAmnt'];
$TotalAdmFees = $ArrOfData['TotalAdmFees'];
$MinInstAmount = $ArrOfData['MinInstAmount'];
/**/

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
    $SingleAdmFeesHeadId[] = $ArrAdmFeesHeadId[$SingleAdmFeeId];

 	$ExpldSingleAdmFeesHeadType = array_filter(explode('|', $ArrAdmFeesHeadType[$SingleAdmFeeId]));
    $SingleAdmFeesHeadType[] = implode($ExpldSingleAdmFeesHeadType,"*");

    ///$ExpldAdmFeeAmount = array_filter(explode('|', $ArrAdmFeeAmount[$SingleAdmFeeId]));
    $ExpldAdmFeeAmount = explode('|', $ArrAdmFeeAmount[$SingleAdmFeeId]);
  
	$SingleAdmUnivClgHeadFee[] = implode($ExpldAdmFeeAmount,"*");

 	////$SingleAdmUnivClgHeadFee[] =  $ArrAdmUniFee[$key]."*".$ArrAdmClgFee[$key];
 	$ArrEachHeadAmnt[$SingleAdmFeeId]=array_filter($ExpldAdmFeeAmount);
}

$AllAdmFeesHeadId = "|".implode("|",$SingleAdmFeesHeadId)."|";
$AllAdmFeesHeadType = "|".implode("|",$SingleAdmFeesHeadType)."|"; //HeadTypes(Univ/Colg)
$AllAdmUnivClgHeadFee = "|".implode("|",$SingleAdmUnivClgHeadFee)."|";//HeadTypeWise fees

/*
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
*/

foreach ($CompHeadIdArray as $ComHeadkey => $CompHeadId) 
{
    $SubAmnt[] = array_sum(array_column($ArrEachHeadAmnt, $ComHeadkey));
}
$StuAdmFeesTyp = "|".implode('|', $CompHeadIdArray)."|";//Getting Fees HeadTypes
$AllAdmFeesTot = "|".implode('|', $SubAmnt)."|";//HeadTypeWise total fees

if($_REQUEST['spcl_value']=='SaveAdmFees')//online payment
{	
	$AdmFeeParentId=get_val("select StuAdmFeesId from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='' and EntryStat='E' limit 1","StuAdmFeesId");
   
    if ($AdmFeeParentId=='')
    {
    	///$StuAdmFeesDue = $StuAdmFeesTotUnivAmnt + $StuAdmFeesTotColgAmnt;
    	$StuAdmFeesDue = array_sum($SubAmnt);
		$StuAdmFeesPaid=0;
    	$InsAdmFeeParent="INSERT INTO `StuAdmFeesParent`(`StuAdmFeesSnNo`, `StuAdmFeesSnSrNo`, `StuAdmFeesExmId`, `StuAdmFeesExmSrNo`,`StuAdmFeesCoId`, `StuAdmFeesEmId`, `StuAdmFeesStuId`,`StuAdmFeesAppNo`, `StuAdmFeesCgId`, `StuAdmFeesTyp`,`StuAdmFeesTot`,`StuAdmFeesPaid`,`StuAdmFeesDue`,`StuAdmFeesCurr` ,`StuAdmFeesStat`, `StuAdmFeesRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$SnSrNo', '$ExmId', '$ExmSrNo','$sel_course', '$EmId','$StuId', '$StuAppNo', '$sel_college', '$StuAdmFeesTyp','$AllAdmFeesTot','$StuAdmFeesPaid','$StuAdmFeesDue','$AdmCurId','0','', 'E', '$login_id', '$CurrentTime')";
        $ResAdmFeeParent=fexecute($InsAdmFeeParent);
        $AdmFeeParentId = $conn->insert_id;

        if ($ResAdmFeeParent) 
	    { 
			///new_alert('fa fa-check', 'Success', 'Master Details Saved Successfully...!', 'Green', 'close','','','','');
		}
    }
    
    if ($AdmFeeParentId!='') 
    {
    	////$StuAdmFeesHeadPaid = $AllAdmUnivClgHeadFee;$StuAdmFeesHeadUnPaid = '0';
    	
    		////$StuAdmFeesHeadPaid = $StuAdmFeesDue;
    		////$StuAdmFeesHeadUnPaid = '0';
    		$StuAdmFeesHeadPaid = $InitialPayAmnt;
	    	$StuAdmFeesHeadUnPaid = $StuAdmFeesDue - $StuAdmFeesHeadPaid;

			$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`, `StuAdmFeesHeadPayType`,`StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','1','1','0','', 'E', '$login_id', '$CurrentTime')"; 

			$ResAdmFeeChild=fexecute($InsAdmFeeChild);
			$AdmFeeChildId = $conn->insert_id;

			if($ResAdmFeeChild)
		    {
		    	////$StuAdmFeesPaid = $StuAdmFeesDue;
		    	////$StuAdmFeesDue = "0";
		    	$StuAdmFeesPaid = $InitialPayAmnt;
		    	$StuAdmFeesDue = $StuAdmFeesDue - $StuAdmFeesPaid;
		    	$PayCurncy = "1"; //1:INR

		    	$InsPayDetails = "INSERT INTO `StuAdmPaymentDetails`(`StuAdmPayModule`,`StuAdmFeesId`, `StuAdmFeesChId`,`StuAdmPaySnNo`, `StuAdmPaySnSrNo`, `StuAdmPayExmId`,  `StuAdmPayCoId`,`StuAdmPayEmId`, `StuAdmPayCgId`,`StuAdmPayStuId`, `StuAdmPayAppNo`, `StuAdmPayAmnt`,`StuAdmPayCurncy`, `StuAdmPayDate`, `StuAdmPayType`, `StuAdmPayMode`, `StuAdmPayRefNo`,`StuAdmPayReconcileStat`, `StuAdmPaidStat`,`StuAdmPayStat`, `EntryStat`, `Entryby`, `EntryTime`) values ('AF','$AdmFeeParentId','$AdmFeeChildId','$sel_session','$SnSrNo','$ExmId','$sel_course','$EmId','$sel_college','$StuId','$StuAppNo','$StuAdmFeesPaid','$PayCurncy',CURDATE(),'1','0','0','0','1','0','E','$login_id','$CurrentTime')";
                $ResPayDetails =fexecute($InsPayDetails);
		    	/*$UpdAdmFeeParent = "UPDATE `StuAdmFeesParent` set StuAdmFeesTot='$AllAdmFeesTot',StuAdmFeesPaid='$StuAdmFeesPaid' ,StuAdmFeesDue='$StuAdmFeesDue' where StuAdmFeesId='$AdmFeeParentId'";
		    	$ResUpdAdmFeeParent=fexecute($UpdAdmFeeParent);*/

		    	/*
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
		    	*/

		    	$Module ="AF";
		    	$Amount=$StuAdmFeesPaid;
		    	$DueAmount=$StuAdmFeesDue;

		    	/*** PayPhi PG ***/
		    	///$MultiAdmFeeParentId ="|".$AdmFeeParentId."|";$MultiAdmFeeChildId ="|".$AdmFeeChildId."|";
		    	///$ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","MasterType","MultiStuAdmFeesId","MultiStuAdmFeesChId","DueAmount"];
		        ///$ArrPayInfoValues=[$Module, $Amount, $sel_session, $ExmId, $EmId,$StuUniqId,$StuId,"AdmissionFees",$MultiAdmFeeParentId,$MultiAdmFeeChildId,$DueAmount];

		    	/*** MahaOnline PG ***/
		    	$MasterId = $AdmFeeParentId."_".$AdmFeeChildId;
		    	$ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","MasterType","MasterId","DueAmount","CoId","CgId"];
		        $ArrPayInfoValues=[$Module, $Amount, $sel_session, $ExmId, $EmId,$StuUniqId,$StuId,"AdmissionFees",$MasterId,$DueAmount,$sel_course,$sel_college];

		        $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
		        $StrPayInfoValues=implode("*", $ArrPayInfoValues);

		        $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
		        $StrPayInfo=implode("^", $ArrPayInfo);
		        
		        //$salt="Rupali";$PayinfEnc=$salt.base64_encode($StrPayInfo);
		        ///$PayOnlineUrl = "../CampusOnlinePayment/PaymentCode1/dataFrom_old.php?A=".base64_encode($StrPayInfo);
		        $PayOnlineUrl = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);
		    	
		    	if(PARAM_CONFIG_MODE=="XHBSU" AND $ADM_MODE=="2")
				{
					$PaymentResCount = get_val("SELECT COUNT(*) as cnt from PaymentResponse where Module='AF' and StuId='$StuId' and PaymentStat='1'","cnt");
				    if ($PaymentResCount>0)  // A payment record exist
				    {   // To check if the payment exists for same Course+College from details table
				    	// select * from paymentresponse,StuAdmPayDetails => array of courses and colleges
				    	/*$CoColgPaySql = "SELECT StuAdmPayCoId,StuAdmPayCgId  FROM PaymentResponse join StuAdmPaymentDetails ON  PaymentId=StuAdmPayResId  WHERE Module = 'AF' AND PaymentStat = 1 and SnNo='$sel_session' and StuAdmPayModule='AF' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session'";
				    	$ResCoColgPay=fexecute($CoColgPaySql);
				    	while($CoColgPayRow=farray_fetch($ResCoColgPay))
				    	{
				    		$ArrOfCoId[] = $CoColgPayRow['StuAdmPayCoId'];
							$ArrOfColgId[] = $CoColgPayRow['StuAdmPayCgId'];
				    	}
				    	if(in_array($sel_course,$ArrOfCoId) AND in_array($sel_college,$ArrOfColgId))
				    	{
				    		$DupliCoColgPayment = "True"; 
				    	}*/
				    	
				    	$CoName=GetMasterName("Courses",$sel_course);
				    	new_alert('fa fa-warning', 'Warning', 'Your Payment Is Already Done For'.$CoName.' ...!', 'Red', 'close','','','','');
		        		exit();
				    }
				}
		    	?>
		    	<script type="text/javascript">
			    	window.open('<?php echo $PayOnlineUrl;?>','_blank');
			    </script>
		    	
		    	<!-- <script type="text/javascript">
		    		$("#btn_payonline").val("Paid");
					$("#btn_payonline").prop("disabled",true);
					$("#btn_payonline").attr("onclick","#");
					$("#btn_payoffline").attr("style","display:none;");
		    	</script> -->
		    	<?
		        ///new_alert('fa fa-check', 'Success', 'Details Saved Successfully...!', 'Green', 'close','','','','');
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
	if ($PayMode!="") 
    {
    	?>
    	<script type="text/javascript">
        	$("#btn_payoffline").prop("disabled",false);
        	$("#btn_payoffline").attr("onclick",'return ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","SaveAdmFeesOffline");');
        	$("#btn_payonline").prop("disabled",true);
        	$("#btn_payonline").attr("onclick","#");
    	</script>
    	<?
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
		    	$("#btn_payoffline").val("Pay Offline Payment");
		    </script>
			<?
		}
    }
    else
    {
    	?>
	    <script type="text/javascript">
	    	$("#btn_payoffline").val("Pay Offline Payment");
	        $("#btn_payoffline").prop("disabled",true);
	        $("#btn_payoffline").attr("onclick","#");
	        $("#btn_payonline").prop("disabled",false);
        	$("#btn_payonline").attr("onclick",'return ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","SaveAdmFees");');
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
    	$StuAdmFeesDue = $StuAdmFeesTotUnivAmnt + $StuAdmFeesTotColgAmnt;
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
			{ 
				new_alert('fa fa-check', 'Success', 'Details Saved Successfully...!', 'Green', 'close','','','','');
				///exit();
			}*/
		}
    }

    if ($PayMode=="4") 
	{
		$ChallanUrl ="AdmFeesChallanPdf.php?A=".base64_encode($StuAdmFeesId)."&B=".base64_encode('BankChallan')."&C=".base64_encode($Module);
		$Msg = "Challan Generated Successfully...!";
    	?>
        <script type="text/javascript">
        	//window.location.href = ('AdmFeesChallanPdf.php?A=<?php //echo base64_encode($StuAdmFeesId);?>&B=<?php //echo base64_encode('BankChallan')?>&C=<?php //echo base64_encode($Module)?>');
        	window.open('<?php echo $ChallanUrl;?>','_blank');
        </script>
    	<?
	}
	else
	{
		$Msg = "Details Saved Successfully...!";
	}
	new_alert('fa fa-check', 'Success', $Msg, 'Green', 'close','','','','');
	?>
	<!-- <script type="text/javascript">
		$("#btn_payoffline").val("Paid");
		$("#btn_payoffline").prop("disabled",true);
		$("#btn_payoffline").attr("onclick","#");
		$("#btn_payonline").attr("style","display:none;");
	</script> -->
	<?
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