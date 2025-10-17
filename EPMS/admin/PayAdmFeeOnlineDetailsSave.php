<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$StuUniqId=$_SESSION['uniq_id'];
extract($_POST);
$EmSrNo=GetEmSrNo($EmId);

if ($sel_college!='') 
{
    if ($EmSrNo=="1" OR $StuTyp=="LAT")
    {
        $ColgCondi = " and acad.StuAcadCgId='$sel_college'";  
    }
    elseif($EmSrNo != "1")
    {
        $ColgCondi = " and CgId='$sel_college'"; 
    }
}

$SqlStudDetails="SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId where  per.stuId='$StuId' and per.StuStat='1'";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);

$FirstName = $RowStudDetails['StuFirstNameEng'];
$MidName = $RowStudDetails['StuMidNameEng'];
$LastName = $RowStudDetails['StuLastNameEng'];
$FullName = $FirstName." ".$MidName." ".$LastName;
$StuId = $RowStudDetails['StuId'];
$StuUniqId = $RowStudDetails['StuUniqId'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuAdmScheme = $RowStudDetails['StuAdmScheme'];
$StuNonCrmCert = $RowStudDetails['StuNonCrmCert'];
//$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuNationality");
$StuRgNo = $RowStudDetails['StuRgNo'];
$StuAppNo = $RowStudDetails['StuAppNo'];
$StuSnNo = $RowStudDetails['StuSnNo'];
$StuFormNo=get_val("select FormNo from icrregnforms where StuId='$StuId' and CfCoId='$sel_course' limit 1","FormNo");

$StuAddDetailSql = "SELECT StuMobNo,StuEmailId,StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1";
$StuAddDetailRes=fexecute($StuAddDetailSql);
$StuAddDetailRow=farray_fetch($StuAddDetailRes);
$StuNationality = $StuAddDetailRow['StuNationality'];
$StuMobNo = $StuAddDetailRow['StuMobNo'];
$StuEmailId = $StuAddDetailRow['StuEmailId'];

// Mamta
$RegStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'REG' LIMIT 1","CdId");
$LateStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'LAT' LIMIT 1","CdId");
$IsStuLateralOrRegular = get_val("SELECT StuAcadEmId AS AdmissionExamId from TabStuAcademic where StuStat='1' and StuId='$StuId' AND StuAcadEmId = $EmId AND StuAdmType = $LateStuCdId LIMIT 1","AdmissionExamId");

if ($IsStuLateralOrRegular) 
{
    $StudentAdmissionMode = $LateStuCdId; // Late Entry Student
}
else
{
    $StudentAdmissionMode = $RegStuCdId; // Fresh/Regular Students
}
// echo "<br>Reg / Rep -- > ".$StudentAdmissionMode;
// Mamta

if($StuTyp=="BR_CHNG") 
{
    $ApprvCondition = " and ApproveStat IN ('IA','A','7','8','9')";
    $RequestTyp = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'CORR_REQ' AND CdCode = 'CHBR' LIMIT 1","CdId");
    $SqlStudReqDetails = "SELECT * FROM `CorrectionRequest` where StuId ='$StuId' AND ReqType = '$RequestTyp'".$ApprvCondition;
    $ResStudReqDetails=fexecute($SqlStudReqDetails);
    $RowStudReqDetails=farray_fetch($ResStudReqDetails);

    $StuSnNo = $RowStudReqDetails['StuSnNo'];
    $StuCoId = $RowStudReqDetails['EsCoId'];
    $StuFacId = get_val("select CfFcId from Courses where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfFcId");

    $NewData = $RowStudReqDetails['NewData'];
    $ExplodeNewData = array_filter(explode('|', $NewData));
                                
    $StuReqBrId = $ExplodeNewData[1];
    $StuReqEmId = $ExplodeNewData[2];
    $StuReqCgId = $ExplodeNewData[3];

    $StuBrId = $StuReqBrId;
    $StuEmId = $StuReqEmId;
    $StuCgId = $StuReqCgId;
    $StuAdmScheme = get_val("SELECT QuotaId from CtQuotaType where QuotaCode='ACap' and QuotaStat='1' and EntryStat='E' limit 1","QuotaId");
}
elseif ($EmSrNo == "1" OR $StuTyp=="LAT") 
{
    $ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$StuId' and StuUniqId='$StuUniqId' limit 1","StuAdmMode");

    if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
    {   
        $TABLE_TABACAD = "TabStuAcademicTemp";
    }
    else
    {
        $TABLE_TABACAD = "TabStuAcademic";
    }

    $SqlStudAcadDetails = "select acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from $TABLE_TABACAD as acad where  acad.StuAcadEmId='$EmId' and acad.StuStat='1' and StuId='$StuId' $ColgCondi";
    $ResStudAcadDetails=fexecute($SqlStudAcadDetails);
    $RowStudAcadDetails=farray_fetch($ResStudAcadDetails);

    $StuSnNo = $StuSnNo;
    $StuFacId = $RowStudAcadDetails['StuAcadFacId'];
    $StuCoId = $RowStudAcadDetails['StuAcadCoId'];
    $StuBrId = $RowStudAcadDetails['StuAcadBrId'];
    $StuEmId = $RowStudAcadDetails['StuAcadEmId'];
    $StuCgId = $RowStudAcadDetails['StuAcadCgId'];
}
elseif($EmSrNo != "1")
{
    $ADM_MODE = 0;
    $SnCalForId = 0;
    /*
        ------------------- Mamta --------------------- 
        Data from CtStuWrkFlwElgMaster for another year/sem admission
    */
    $ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$StuId' limit 1","StuAdmMode");
    if ($ADM_MODE=="1") //direct mode 
    {
        $SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' and CdCode='ADMFS' limit 1","CdId");
    }
    else
    {
        $SnCalForId = "0";
    }
    $ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
    $ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
    $GetDataFromWrkElgMaster = "SELECT * FROM `CtStuWrkFlwElgMaster` WHERE ElgStat=1 and WrkFlwId = 2 AND RgNo IN ($ImplodeStuRgNo) AND EmId = '$EmId' $ColgCondi";
    $ResDataFromWrkElgMaster=fexecute($GetDataFromWrkElgMaster);
    $RowDataFromWrkElgMaster=farray_fetch($ResDataFromWrkElgMaster);
    $PrevStuSnNo = $PrevStuSnNo;
    $StuSnNo = $sel_session;
    $StuCoId = $sel_course;
    $StuFacId = $sel_faculty;
    $StuBrId = $sel_branch;
    $StuEmId = $EmId;
    $StuCgId = $sel_college;
    $ExmId = $RowDataFromWrkElgMaster['ExmId'];
    $ExmSrNo = GetExmSrNo($ExmId);

    /* ------------------- Mamta --------------------- */
    
    // $SqlStudAcadDetails = "select * from `CtAdmsnForm` where EmId ='$EmId' and FormNo='$StuFormNo' $ColgCondi";
    // $ResStudAcadDetails=fexecute($SqlStudAcadDetails);
    // $RowStudAcadDetails=farray_fetch($ResStudAcadDetails);

    // $PrevStuSnNo = $StuSnNo;
    // $StuSnNo = $RowStudAcadDetails['SnNo'];
    // $StuCoId = $RowStudAcadDetails['CfCoId'];
    // $StuFacId = get_val("select CfFcId from Courses where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfFcId");
    // $StuBrId = $RowStudAcadDetails['CfBrId'];
    // $StuEmId = $RowStudAcadDetails['EmId'];
    // $StuCgId = $RowStudAcadDetails['CgId'];
}

$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$CoName=GetMasterName("Courses",$StuCoId);
$EmName=GetEmName($StuEmId);
$BrName=GetMasterName("branch",$StuBrId);
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuCgId' limit 1","CfCgStat");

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

$SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
$ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
unset($ArrHeadMId); unset($ArrHeadMDesc);
while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
{
    extract($GetFeeHeadMaster);
    $ArrHeadMId[]=$CdId;
    $ArrHeadMDesc[]=$CdDesc;
}


// echo "<b>[<br> Session -> ".$SnSrNo.",<br> Faculty Id -> ".$StuFacId.",<br> Course -> ".$StuCoId.",<br> Branch -> ".$StuBrId.",<br> Exam -> ".$StuEmId.",<br> Gender -> ".$Gender.",<br> Category -> ".$StudentCategory.",<br> Handicap -> ".$IsHandicap.",<br> College Stat -> ".$StuClgStat.",<br> Social Resrvation -> ".$SocialReservation.",<br> college type -> ".$StuClgType.",<br> App No -> ".$StuAppNo.",<br> Nationality -> ".$StuNationality.",<br> Home University -> ".$IsHomeUniv.",<br> Home Stat -> ".$IsHomeState.",<br> Home district -> ".$IsHomeDist.",<br> (Reservation Table) Admission scheme -> ".$StuAdmScheme.",<br> Non Cremey Certi -> ".$StuNonCrmCert."<br>adm mode ->".$StudentAdmissionMode."<br>]</b> <br><br>";

$ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert,$StudentAdmissionMode);

$FeeSchmId = $ArrOfData['FeeSchmId'];
$FeeSchm = $ArrOfData['FeeSchm'];

$FeesFor = $ArrOfData['ParentFeesHead'];
$HeadArray = $ArrOfData['ChildFeesHead'];
$CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];

$FeeIdArray = $ArrOfData['ArrFeeId'];
$HeadIdArray = $ArrOfData['ArrFeeHeadId'];
$HeadTypeArray = $ArrOfData['ArrFeeHeadType'];
$HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];

$CombineHeadAmnt = $ArrOfData['ArrOfCombineHeadAmnt'];
$TotalAdmFees = $ArrOfData['TotalAdmFees'];
$MinInstAmount = $ArrOfData['MinInstAmount'];

foreach ($HeadIdArray as $key => $EachHeadIdArray) 
{
    foreach ($EachHeadIdArray as $key1 => $HeadId) 
    { 
        $All_HeadId[] = $HeadId;
    }
}

foreach ($HeadTypeArray as $key => $EachHeadTypeArray) 
{
    foreach ($EachHeadTypeArray as $key1 => $HeadType) 
    { 
    	$ExplodeHeadType = array_filter(explode("|", $HeadType));
        $All_HeadType[] = implode("*", $ExplodeHeadType);
    }
}

foreach ($HeadAmountArray as $key => $EachHeadAmountArray) 
{
    foreach ($EachHeadAmountArray as $key1 => $HeadAmount) 
    { 
    	$ExplodeHeadAmount = explode("|", $HeadAmount);
    	$ArrEachHeadAmnt[]=array_filter($ExplodeHeadAmount);
        $All_HeadAmount[] = implode("*", $ExplodeHeadAmount);
    }
}

$AllAdmFeesHeadId = "|".implode("|",$All_HeadId)."|";
$AllAdmFeesHeadType = "|".implode("|",$All_HeadType)."|"; //HeadTypes(Univ/Colg)
$AllAdmUnivClgHeadFee = "|".implode("|",$All_HeadAmount)."|";//HeadTypeWise fees

$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
$ResHeadTyp=fexecute($SqlHeadTyp);
unset($ArrHeadId); unset($ArrCdDesc);
while($GetHeadTyp=farray_fetch($ResHeadTyp))
{
    extract($GetHeadTyp);
    $ArrHeadId[$CdId]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}

/*foreach($ArrEachHeadAmnt as $X)
{
	foreach ($ArrHeadId as $Headkey => $HeadsId) 
	{
		$ArrSubAmnt[] = $X[$HeadsId];
	}
}
$TotalFee=array_sum($ArrSubAmnt);*/

foreach ($ArrHeadId as $Headkey => $HId) 
{
	$SubAmnt[] = array_sum(array_column($ArrEachHeadAmnt,$Headkey));
}

$StuAdmFeesTyp = "|".implode('|', $ArrHeadId)."|";//Getting Fees HeadTypes
$AllAdmFeesTot = "|".implode('|', $SubAmnt)."|";//HeadTypeWise total fees

/////////////////////////////////////////////////////////////////////////////////////////////////////////////

if($_REQUEST['spcl_value']=='SaveAdmFees')//online payment
{	
    if ($ExmId == '') { $ExmId=0; }
    if ($ExmSrNo == '') { $ExmSrNo=0; }
    ?>
	<script>$('#btn_payonline').hide();</script>
	<?php
    // AutoId of fees parent table
    $AdmFeeParentId=get_val("select StuAdmFeesId from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='' and EntryStat='E' limit 1","StuAdmFeesId");
   
    if ($AdmFeeParentId=='')
    {
    	///$StuAdmFeesDue = $StuAdmFeesTotUnivAmnt + $StuAdmFeesTotColgAmnt;
    	///$StuAdmFeesDue = array_sum($SubAmnt);

    	/*$StuAdmFeesDue = $TotalAdmFees;
    	$StuAdmFeesPaid=0;
    	*/
    	$StuAdmFeesDue = $TotalAdmFees-$InitialPayAmnt; 
    	$StuAdmFeesPaid = $InitialPayAmnt;
        
        $ChkParentCount = get_val("select count(StuAdmFeesId) as cnt from `StuAdmFeesParent` where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesStat='1' and StuAdmFeesRemark='' and EntryStat='E' limit 1","cnt");
		
        if($ChkParentCount==0)//check duplicate for parent id
        {
            $InsAdmFeeParent="INSERT INTO `StuAdmFeesParent`(`StuAdmFeesSnNo`, `StuAdmFeesSnSrNo`, `StuAdmFeesExmId`, `StuAdmFeesExmSrNo`,`StuAdmFeesCoId`, `StuAdmFeesEmId`, `StuAdmFeesStuId`,`StuAdmFeesAppNo`, `StuAdmFeesCgId`, `StuAdmFeesTyp`,`StuAdmFeesTot`,`StuAdmFeesPaid`,`StuAdmFeesDue`,`StuAdmFeesCurr` ,`StuAdmFeesStat`, `StuAdmFeesRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$SnSrNo', '$ExmId', '$ExmSrNo','$sel_course', '$EmId','$StuId', '$StuAppNo', '$sel_college', '$StuAdmFeesTyp','$AllAdmFeesTot','$StuAdmFeesPaid','$StuAdmFeesDue','$AdmCurId','0','', 'E', '$login_id', '$CurrentTime')";
            $ResAdmFeeParent=fexecute($InsAdmFeeParent);
            $AdmFeeParentId = $conn->insert_id;

            if ($ResAdmFeeParent) 
            { 
                ///new_alert('fa fa-check', 'Success', 'Master Details Saved Successfully...!', 'Green', 'close','','','','');
            }
        }
    }

    if ($AdmFeeParentId!='') 
    {
		/*$StuAdmFeesHeadPaid = $InitialPayAmnt;
    	$StuAdmFeesHeadUnPaid = $StuAdmFeesDue - $StuAdmFeesHeadPaid;*/
    	$PrevStuAdmFeesPaid = get_val("SELECT StuAdmFeesPaid from StuAdmFeesParent where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesPaid");

    	$PrevStuAdmFeesDue = get_val("SELECT StuAdmFeesDue from StuAdmFeesParent where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesDue");

    	if ($PrevStuAdmFeesPaid!="") 
    	{
    		$NxtStuAdmFeesDue = $PrevStuAdmFeesDue-$InitialPayAmnt;
    		$NxtStuAdmFeesPaid = $PrevStuAdmFeesPaid + $InitialPayAmnt;
			
			if ($NxtStuAdmFeesDue > 0) 
			{
    			$UpdAdmFeeParent = "UPDATE StuAdmFeesParent set StuAdmFeesPaid='$NxtStuAdmFeesPaid',StuAdmFeesDue='$NxtStuAdmFeesDue' where StuAdmFeesSnNo='$sel_session' and StuAdmFeesSnSrNo='$SnSrNo' and StuAdmFeesExmId='$ExmId' and StuAdmFeesExmSrNo='$ExmSrNo' and StuAdmFeesCoId='$sel_course' and StuAdmFeesEmId='$EmId' and StuAdmFeesStuId='$StuId' and StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesCgId='$sel_college' and StuAdmFeesTyp='$StuAdmFeesTyp' and StuAdmFeesTot='$AllAdmFeesTot' and StuAdmFeesStat='1' and EntryStat='E'";
				
    			$ResUpdAdmFeeParent = fexecute($UpdAdmFeeParent);
			
				///$StuAdmFeesHeadPaid = $NxtStuAdmFeesPaid;
				$StuAdmFeesHeadPaid = $InitialPayAmnt;
				$StuAdmFeesHeadUnPaid = $NxtStuAdmFeesDue;
			}
    	}
    	else
    	{
    		$StuAdmFeesHeadPaid = $InitialPayAmnt;
    		$StuAdmFeesHeadUnPaid = $TotalAdmFees - $StuAdmFeesHeadPaid;
    	}


		$InsAdmFeeChild = "INSERT INTO `StuAdmFeesChild`(`StuAdmFeesId`, `StuAdmFeesHeadId`, `StuAdmFeesHeadType`, `StuAdmFeesHeadAmt`, `StuAdmFeesHeadPerc`, `StuAdmFeesHeadPaid`, `StuAdmFeesHeadUnPaid`,`StuAdmFeesHeadPayStat`, `StuAdmFeesHeadPayType`,`StuAdmFeesHeadStat`, `StuAdmFeesHeadRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeeParentId','$AllAdmFeesHeadId','$AllAdmFeesHeadType','$AllAdmUnivClgHeadFee','','$StuAdmFeesHeadPaid','$StuAdmFeesHeadUnPaid','1','1','0','', 'E', '$login_id', '$CurrentTime')"; 

		$ResAdmFeeChild=fexecute($InsAdmFeeChild);
		$AdmFeeChildId = $conn->insert_id;

		if($ResAdmFeeChild)
	    {
	    	$StuAdmFeesPaid = $InitialPayAmnt;
	    	if ($PrevStuAdmFeesPaid!="") 
    		{
    			$StuAdmFeesDue = $PrevStuAdmFeesDue-$StuAdmFeesPaid;
    		}
    		else
    		{
				$StuAdmFeesDue = $TotalAdmFees - $StuAdmFeesPaid;
    		}
	    	
	    	$PayCurncy = "1"; //1:INR

	    	$InsPayDetails = "INSERT INTO `StuAdmPaymentDetails`(`StuAdmPayModule`,`StuAdmFeesId`, `StuAdmFeesChId`,`StuAdmPaySnNo`, `StuAdmPaySnSrNo`, `StuAdmPayExmId`,  `StuAdmPayCoId`,`StuAdmPayEmId`, `StuAdmPayCgId`,`StuAdmPayStuId`, `StuAdmPayAppNo`, `StuAdmPayAmnt`,`StuAdmPayCurncy`, `StuAdmPayDate`, `StuAdmPayType`, `StuAdmPayMode`, `StuAdmPayRefNo`,`StuAdmPayReconcileStat`, `StuAdmPaidStat`,`StuAdmPayStat`, `EntryStat`, `Entryby`, `EntryTime`) values ('AF','$AdmFeeParentId','$AdmFeeChildId','$sel_session','$SnSrNo','$ExmId','$sel_course','$EmId','$sel_college','$StuId','$StuAppNo','$StuAdmFeesPaid','$PayCurncy',CURDATE(),'1','0','0','0','1','0','E','$login_id','$CurrentTime')";
            $ResPayDetails =fexecute($InsPayDetails);

	    	$Module ="AF";
	    	$Amount=$StuAdmFeesPaid;
	    	$DueAmount=$StuAdmFeesDue;

	    	/*** PayPhi PG ***/
	    	///$MultiAdmFeeParentId ="|".$AdmFeeParentId."|";$MultiAdmFeeChildId ="|".$AdmFeeChildId."|";
	    	///$ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","MasterType","MultiStuAdmFeesId","MultiStuAdmFeesChId","DueAmount"];
	        ///$ArrPayInfoValues=[$Module, $Amount, $sel_session, $ExmId, $EmId,$StuUniqId,$StuId,"AdmissionFees",$MultiAdmFeeParentId,$MultiAdmFeeChildId,$DueAmount];

	    	/*** MahaOnline PG ***/
	    	$MasterId = $AdmFeeParentId."_".$AdmFeeChildId;
	    	$ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","MasterType","MasterId","DueAmount","CoId","CgId","StuEmailId","StuMobNo"];
	        $ArrPayInfoValues=[$Module, $Amount, $sel_session, $ExmId, $EmId,$StuUniqId,$StuId,"AdmissionFees",$MasterId,$DueAmount,$sel_course,$sel_college,$StuEmailId,$StuMobNo];

	        $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
	        $StrPayInfoValues=implode("*", $ArrPayInfoValues);

	        $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
	        $StrPayInfo=implode("^", $ArrPayInfo);
	       /* echo $StrPayInfo;die();*/
	        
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
		    	window.open('<?php echo $PayOnlineUrl;?>');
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
    	///$StuAdmFeesDue = $StuAdmFeesTotUnivAmnt + $StuAdmFeesTotColgAmnt;
    	$StuAdmFeesDue = $TotalAdmFees;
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