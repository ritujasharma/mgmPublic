<?php
//26-08-2020
// CheckSessCal(<Admission Mode:1,2,3>,<Merit Admission Stage : Registration Form,Fee Payment>)
function CheckSessCal($StuAdmMode,$SnCalForId)
{   $CurrentDate=date('Y-m-d');
	if($StuAdmMode=='1')
	{
		$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");						        
	}
	elseif($StuAdmMode=='2' or $StuAdmMode=='3')
	{
		//echo "SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1";
	    $StuSnNo=get_val("SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1","SnCalSnNo");
	}
	else
	{
		$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
	}
	return $StuSnNo;
}
?>

<?php
/*New Version*/
function CheckSessionForPayment($StuAdmMode=-1,$SnCalForId=0,$StuSnNo=0,$StuAcadCoId=0,$StuClgType=0,$StuAcadCgId=0,$CfLevelId=0,$StuAcadEmId=0)
{
	$CurrentDate=date('Y-m-d');
	if($StuAdmMode=='1')
	{
		if($SnCalForId=="0")
		{
			///$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
			$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId' and CTypeId='0' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
			///$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

	        //college type level cut off date
	        $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
	        if($ClgTypCutOffDate!='')
	        {
	            ///$CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
				$CutOffDate =$ClgTypCutOffDate;
	        }

	        //college level cut off date
	        $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='$StuAcadCgId' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
	        if($ClgCutOffDate!='')
	        {
	            ///$CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
				$CutOffDate = $ClgCutOffDate;
	        }
	        if($CutOffDate!="" and $CurrentDate<=$CutOffDate)
	        {
	        	$IsSessionActive = "True";
	        }
	        else
	        {
	        	$IsSessionActive = "False";
	        }	
		}
		else
		{
			$CutOffDate=get_val("SELECT Id  FROM `CtSessionCalendar` WHERE `EmId` = '$StuAcadEmId' AND `SnCalType` = '$SnCalForId' and StartDate <='$CurrentDate'  and EndDate >='$CurrentDate'and EntryStat='1' limit 1","Id");
			if($CutOffDate!="")
		    {
		    	$IsSessionActive = "True";
	        }
	        else
	        {
	        	$IsSessionActive = "False";
	        }
		}					        
	}
	elseif($StuAdmMode=='0')
	{
		//echo "SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1";
	    $StuSnNo=get_val("SELECT SnCalSnNo FROM `PreAdmSnCalChild` WHERE `SnCalForId` = '$SnCalForId' and SnCalAdmModeId in (SELECT AdmModeId FROM `AdmModeConfig` where AdmModeType='$StuAdmMode' and AdmModeStat='1') and SnCalAdmFrmDt <='$CurrentDate'  and SnCalAdmEndDt >='$CurrentDate' and SnCalAdmStat='1' limit 1","SnCalSnNo");
	    if($StuSnNo!="")
	    {
	    	$IsSessionActive = "True";
        }
        else
        {
        	$IsSessionActive = "False";
        }
	}
	else
	{
		$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
		if($StuSnNo!="")
	    {
	    	$IsSessionActive = "True";
        }
        else
        {
        	$IsSessionActive = "False";
        }
	}
	return $IsSessionActive;
}

function CheckEligibilityForPayment($ADM_MODE=-1,$StuUniqId=0,$StuId=0,$StuAcadCoId=0,$StuAcadBrId=0,$StuAcadCgId=0)
{
	if($ADM_MODE=="1")
	{
		$WrkFlwId='2';//Workflow Id Of Post Admission Approval
		$UsrRoleId='R1';//College Login Role
		$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
		$WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
		///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

		$SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
		$ResNextWrkFlwPId=fexecute($SqlNextWrkFlwPId);
		
		while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
		{
			$ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
		}
		$StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

		if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
		{
			$IsEligible = "True";
		}
		else
		{
			$IsEligible = "False";
		}

		// If we check for EmSrno=3 and EmYrSrno=2 clgstatus=1 or 4 then we set $IsEligible=false
		/*$IsUnivDept = in_array("1", $ExplodeStuClgStat);
		$IsAffilate = in_array("4", $ExplodeStuClgStat);

		if($EmSrNo=="3" and $EmYrSrNo=="2" and ($IsUnivDept or $IsAffilate))
		{
			$IsEligible = "False";
			$ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
		}*/
	}
	elseif($ADM_MODE=="0")//Merit Admission
	{
		/*Old eligibility condition
		$MeritList = "2";
		$MeritListCondition = " and pref.StudPreStudId IN (SELECT StuId from TempAllotMaster where MeritListNo='$MeritList')";
		$GetStuPrefAllotStat = get_val("SELECT count(*) as Cnt FROM `PreAdmStudRequest` as req join `PreAdmStudPref` as pref on req.StudReqStuId = pref.StudPreStudId where req.StudReqUniqId='$StuUniqId' and pref.StuPrefAllotStat ='4' and req.StudReqPayStat ='1' and req.StudReqStat='1' and req.EntryStat='E' and pref.StudPrefStat='1' and pref.EntryStat='E' $MeritListCondition ","Cnt");
		if ($GetStuPrefAllotStat>"0") 
		{
			$StuAlloted = "True";
		}
		else
		{
			$StuAlloted = "False";
			$AlertMessage="Your Eligibility Is Not Proceed Yet.";
		}
		Old eligibility condition*/
		$MeritList = "2";
		$CheckMeritWiseAllotment = get_val("SELECT count(StuId) as StuIdCnt from TempAllotMaster where MeritListNo='$MeritList' and CoId='$StuAcadCoId' and BrId='$StuAcadBrId' and CgId='$StuAcadCgId' and StuId='$StuId'","StuIdCnt");
		if ($CheckMeritWiseAllotment>0) 
		{
			$IsEligible = "True"; //Student Is Alloted
		}
		else
		{
			$IsEligible = "False";
		}
	}
	else
	{
		$IsEligible = "False";
	}
	return $IsEligible;
}

function CheckIntakeForPayment($ADM_MODE=0,$StuSnNo=0,$StuAcadFacId=0,$StuAcadCoId=0,$LevelId=0,$StuAcadBrId=0,$EmId=0,$CgId=0,$StuId=0)
{
	///if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")//Merit Admission
	if($ADM_MODE=="0")//Merit Admission
	{
		$GetAdmModeId = get_val("SELECT StudPrefAdmModeId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPreStudId='$StuId' and StudPrefStat='1' limit 1","StudPrefAdmModeId");

		$PrefAdmIntake=get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='2' and PrefAdmModeId='$GetAdmModeId' and PrefAdmFacId='$StuAcadFacId' and PrefAdmCoId='$StuAcadCoId' and PrefAdmBrId='$StuAcadBrId' and PrefAdmCgId='$CgId' and PrefAdmEmSrNo='1' and PrefAdmStat='1' limit 1","PrefAdmIntake");
		$CancelAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPrefStat='1' and StuPrefAllotStat='6'";

		//$ConfirmAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

		///$StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)","PaidCnt");

		$NotSameCoCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId!='$StuAcadCoId' and StudPrefBrId!='$StuAcadBrId' and StudPrefCgId!='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

		$NotSameCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId!='$CgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

		$StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)and StuId NOT IN($NotSameCoCgIdStud)and StuId NOT IN($NotSameCgIdStud)","PaidCnt");

		if($PrefAdmIntake > $StuPaidCount)
		{
			$IsIntakeAvailable = "True";
		}
		else
		{
			$IsIntakeAvailable = "False";
		}
	}
	elseif($ADM_MODE=="1")
	{
		////$VacantCount = ToChkIntakeCapacity($StuSnNo,$StuAcadFacId,$LevelId,$StuAcadCoId,$StuAcadBrId,$EmId,$CgId);

		$TotalCount=get_val("select Intake from cocolleges where SnNo='$StuSnNo' and CfCgId='$CgId' and CfCoId='$StuAcadCoId' and CfBrId='$StuAcadBrId' and CfIntkLvl='2' order by id desc limit 1","Intake");
        if($TotalCount=='')
        {
            $TotalCount=get_val("select Intake from cocolleges where SnNo='$StuSnNo' and CfCgId='$CgId' and CfCoId='$StuAcadCoId' and CfIntkLvl='1' order by id desc limit 1","Intake");
        }

		///$PaidCount = get_val("SELECT count(PaymentId) as Cnt from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and EmId='$EmId'  and CoId='$StuAcadCoId' and CgId='$CgId' and  PaymentStat='1'","Cnt");
		
		$PaidCount = get_val("SELECT count(DISTINCT(StuId)) as PayCount from PaymentResponse join StuAdmPaymentDetails ON StuId = StuAdmPayStuId and Module=StuAdmPayModule and SnNo=StuAdmPaySnNo and CoId= StuAdmPayCoId and EmId=StuAdmPayEmId and CgId=StuAdmPayCgId where Module='AF' and SnNo='$StuSnNo' and EmId='$EmId' and CoId='$StuAcadCoId' and CgId='$CgId' and PaymentStat='1' and StuAdmPayModule = 'AF' and StuAdmPaySnNo = '$StuSnNo' and StuAdmPayCoId = '$StuAcadCoId' and StuAdmPayEmId = '$EmId' and StuAdmPayCgId = '$CgId' and StuAdmPayStat = '1'","PayCount");

		$VacantCount=$TotalCount-$PaidCount;

		if($VacantCount!="" and $VacantCount!=0)
		{
			$IsIntakeAvailable = "True";
		}
		else
		{
			$IsIntakeAvailable = "False";
		}
	}
	else
	{
		$IsIntakeAvailable = "False";
	}
	return $IsIntakeAvailable;
}

function CheckExmLevelSessionForPayment($ArrOfCollegeStatus=X,$EmSrNo=0,$EmYrSrNo=0)
//function CheckExmLevelSessionForPayment($array of college types to stop payment,Exam for which to stop payment,Year for which to stop payment)
{
	global $ExplodeStuClgStat,$StuAcadEmId;
	foreach ($ArrOfCollegeStatus as $Key => $ClgStat) 
	{
		$IsExistElgStat = in_array($ClgStat, $ExplodeStuClgStat);
	}

	$StuEmSrNo=GetEmSrNo($StuAcadEmId);
	$StuEmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$StuAcadEmId' and EntryStat='1'","EmYrSrNo");

	if($StuEmSrNo==$EmSrNo and $StuEmYrSrNo==$EmYrSrNo and $IsExistElgStat) /// (EmSrNo : Semester, EmYrSrNo : Year)
	{
		$IsExmLvlSessActive = "False";	
	}
	else
	{
		$IsExmLvlSessActive = "True";	
	}
	return $IsExmLvlSessActive;
}

function GetPartPaymentData($Module=X,$SnNo=0,$CoId=0,$EmId=0,$CgId=0,$StuId=0)
{
	/*$PartPaySql = "SELECT PaymentId,PaymentAmnt from PaymentResponse where Module='$Module' and SnNo='$SnNo' and EmId='$EmId' and  StuId='$StuId' and CoId='$CoId' and CgId='$CgId' and  PaymentStat='1'";
	$PartPayRes=fexecute($PartPaySql);
		
	while($GetPartPayDetail=mysqli_fetch_array($PartPayRes))
	{
		$ArrOfStuPartAmnt[] = $GetPartPayDetail['PaymentAmnt'];
	}
	return $ArrOfStuPartAmnt;*/
	
	$PartPaySql = "SELECT PaymentId,PaymentAmnt,InitiateTime,Msg from PaymentResponse where Module='$Module' and SnNo='$SnNo' and EmId='$EmId' and  StuId='$StuId' and CoId='$CoId' and CgId='$CgId' and  PaymentStat='1'";
	$PartPayRes=fexecute($PartPaySql);
	$PartPayNoOfRw = mysqli_num_rows($PartPayRes);
		
	if($PartPayNoOfRw>0)
	{
		while($GetPartPayDetail=mysqli_fetch_array($PartPayRes))
		{
			$PaymentId = $GetPartPayDetail['PaymentId'];
			$ArrOfStuPartAmnt[$PaymentId] = $GetPartPayDetail['PaymentAmnt'];
			$ArrOfInitiateTime[$PaymentId] = $GetPartPayDetail['InitiateTime'];
			$ArrOfMsg[$PaymentId] = $GetPartPayDetail['Msg'];
		}

		$ArrStuPartPayDetails = array('ArrOfStuPartAmnt' => $ArrOfStuPartAmnt,
			'ArrOfInitiateTime' => $ArrOfInitiateTime,
			'ArrOfMsg' => $ArrOfMsg);
	}
	return $ArrStuPartPayDetails;
}
/*New Version*/
?>