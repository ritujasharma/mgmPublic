<?php
// echo "Testing";
// die;
ob_start();
$JqueryInclude=1;
error_reporting(E_ALL);
ini_set("memory_limit", "-1");
set_time_limit(0);

// These functions moved to CustomFuncions.php
// function custom_encrypt($string)
// {
// 	$key = 'exx0n#smb.co.in@202O';
//   	return $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key),$string, MCRYPT_MODE_CBC, md5(md5($key))));
// }

// function GetResultStatus($EfObtMarks,$EfRemark,$EfPress)
// {
//     $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
// 	$CurrentEfObtMarks=''; $CurrentEfObtMarks=$EfObtMarks;
// 	$EfResultMsg='FAIL_VAL';
// 	if($EfObtMarks=='-11')
// 	{
// 	   $EfObtMarks='AB'; 
// 	   $GrandTotTxt="Absent";
// 	}
// 	if(empty($EfObtMarks))
// 	{
// 		$EfObtMarks='-';$GrandTotTxt="-";
// 	}
// 	if($EfRemark>0 and $CurrentEfObtMarks=='-11')//if student AB in all subject
// 	{
// 		$EfResultMsg="F_AB_INALL";
// 	}
// 	if($EfPress=='ATKT' and $CurrentEfObtMarks!='-11') //Fail with atkt
// 	{
// 		$EfResultMsg="F_ATKT_VAL";
// 	}

// 	$ResultArr=array($EfObtMarks,$GrandTotTxt,$EfResultMsg);
// 	return $ResultArr;
// } 
if(!isset($Mode)){ $Mode='defaultBulk';}
if($Mode!='Bulk')
{

	$ShowFooter=$ShowHeader='0';
	require_once("../shared/shared_files.php");
	include("numtoword.php");
}
	require_once "../QrCode/qrlib.php"; 
	$PNG_WEB_DIR = '../uploads/QRCode/';
	if (!file_exists($PNG_WEB_DIR))
	{
		mkdir($PNG_WEB_DIR);
	}

	$ArrMarksType=array("-11"=>"AB","-12"=>"NA","-13"=>"UF","-13.00"=>"UF","-11.11"=>"AB");
	$login_id=$_SESSION['login_id'];
	$sturoleid=$_SESSION['sturoleid'];
	$uniq_id=$_SESSION['uniq_id'];
	$RgNo=$_SESSION['RgNo'];
	$UsrRoleId=$_SESSION['UsrRoleId'];
	
	date_default_timezone_set('Asia/Kolkata');
	$TimeStamp=date('d-m-Y h:i:s A');
	$EfId=base64_decode($_REQUEST['A']);
	// echo $EfId;
	// die;
	$mode=base64_decode($_REQUEST['V']);
	$ModeType=($_REQUEST['ModeType']);
	$ExpTyp=($_REQUEST['ExpTyp']);
	$LedgTyp=($_REQUEST['LedgTyp']);
	$X=($_REQUEST['X']);
	$ArrEfRuleRem=array('','0');

	if(empty($UsrRoleId))
	{
		if($X!='X')//to access direct marksheet from viwResult url
		{
			header('location:../shared/logout.php'); die();
		}
	}

	if($mode=='Reval')
	{
		$ExamFormsTbl="ExamFormsPreReval";
		$CtStuMarksMasterTbl="CtStuMarksMasterPreReval";
	}
	else 
	{
		$ExamFormsTbl="ExamForms";
		$CtStuMarksMasterTbl="CtStuMarksMaster";
	}
	$ApplyForCondi=" and MsApplyFor in('1','3')";
	if(!empty($EfId))
	{
		$AllStudData[]=$EfId;
		$SqlGetDeatils="select SnNo, SnSrNo, ExmSrNo, ExmId, EfCgId,EfEmId,EfRgId from $ExamFormsTbl where EfId='$EfId' LIMIT 1";
		$ResSqlGetDeatils=fexecute($SqlGetDeatils);
		$GetResSqlGetDeatils=farray_fetch($ResSqlGetDeatils);
		$sel_session=$GetResSqlGetDeatils['SnNo'];
		$ExmId=$GetResSqlGetDeatils['ExmId'];
		$EmId=$GetResSqlGetDeatils['EfEmId'];
		$sel_branch=GetCfBrId($EmId);
		$sel_course=GetCfCoId($EmId);
		$sel_college=$GetResSqlGetDeatils['EfCgId'];
		$AllStudDataRgId[]=$GetResSqlGetDeatils['EfRgId'];
	}
	elseif($ModeType=='L')
	{
		$SqlExmForm="select EfId,EfRgId from $ExamFormsTbl where ExmId='$ExmId' and EfEmId='$EmId' and EfStatus='E' ORDER BY EfRollNo ";
		$ResSqlExmForm=fexecute($SqlExmForm);
		unset($AllStudData); unset($AllStudDataRgId);
		while($DataResExmForm=farray_fetch($ResSqlExmForm))
		{
			$AllStudData[]=$DataResExmForm['EfId'];
			$AllStudDataRgId[]=$DataResExmForm['EfRgId'];
		}
		$ApplyForCondi=" and MsApplyFor in('2','3')";	
	}
	else
	{
		$ModeType='B';//for bulk marksheet
		$AllStudData;
		$AllStudDataRgId=$AllStudRgId;
	}
	$SqlGender="select CdDesc,CdCode from codes where CdType in ('SX')";
	$ResSqlGender=fexecute($SqlGender);
	unset($ArrGenderCdDesc);unset($ArrGenderCdCode);
	while($DataResSqlGender=farray_fetch($ResSqlGender))
	{
		$ArrGenderCdCode[]=$DataResSqlGender['CdCode'];
		$ArrGenderCdDesc[]=$DataResSqlGender['CdDesc'];
	}

	$SnName=GetSnName($sel_session);
	$SqlSessions="select ExmName as DbExmName,ExmId as DbExmId,ExmSrNo as DbExmSrNo,ExmShName as DbExmShName from CtDefExam" ;
	$ResSessions=fexecute($SqlSessions);
	$SessionMaster=array();$ArrExmSrNo=array(); $ArrExmShName=array();
	while($GetSessions=farray_fetch($ResSessions))
	{
		extract($GetSessions);
		$SessionMaster[$DbExmId]=$DbExmName;
		$ArrExmSrNo[$DbExmId]=$DbExmSrNo;
		$ArrExmShName[$DbExmId]=$DbExmShName;
	}
	$ExmName=$SessionMaster[$ExmId];
	$ExmSrNo=$ArrExmSrNo[$ExmId];
	$ExmShrtName=$ArrExmShName[$ExmId];
	
	$CfCoId=$sel_course;
	$EfEmId=$EmId;

	$ExamsMaster="select EmName,EmId,CfBrId,EmSrNo  from Exams where EntryStat='1' and CfCoId='$CfCoId'";
	$ResExamsMaster=fexecute($ExamsMaster);
	$ExamMaster = array();
	$ArrExamMaster = array();
	while($GetResExamsMaster=farray_fetch($ResExamsMaster))
	{
		$ExamMaster[$GetResExamsMaster['EmId']] = $GetResExamsMaster['EmName'];
		$ArrExamMaster[]=array(
			"BrId"=>$GetResExamsMaster['CfBrId'],
			"EmSrNo"=>$GetResExamsMaster['EmSrNo'],
			"EmId"=>$GetResExamsMaster['EmId']
		);
	}
	$JsonEncodeArrExam=json_encode($ArrExamMaster);
	$JsonDecodeExamArr=json_decode($JsonEncodeArrExam);

	$ClassMaster=Array ( "SC" => "Third Division" ,"HSC" => " Second Division" ,"FC" => "First Division"  );//,"DIST"=> "Distinction "
	if(PARAM_CONFIG_MODE=="MGM")
	{
		$ClassMaster=Array ( "SC" => "Third Class" ,"HSC" => " Second Class" ,"FC" => "First Class","DIST"=> "Distinction");
	}
	$QueryForExams="select EmName,EmMaxTot,EfClassVar,EfClassVal,CfTotLvl from Exams where EmId='$EfEmId' and EntryStat='1' limit 1";
	$ResQueryForExams=fexecute($QueryForExams);
	$GetResQueryForExams=farray_fetch($ResQueryForExams);
	extract($GetResQueryForExams);
	$ArrEfClassVal=(explode('|',$EfClassVal));
	$ArrEfClassVar=(explode('|',$EfClassVar));
	$ArrCfTotLvl=array_filter(explode(',',$CfTotLvl));
	$CombineClass=array_combine($ArrEfClassVar,$ArrEfClassVal); 
	
	asort($CombineClass);
	if($ModeType!='L' and PARAM_CONFIG_MODE=="MGM" )
	{
		$ExmDate=get_val("select ExmDate from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'  order by ExmDate asc limit 1","ExmDate");  //05-01-2024 changing due to marksheet issue
		if ($ExmDate=='')
		{
		$ExmDate=get_val("select EfExmHeldDt as ExmDate from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' order by EfExmHeldDt asc limit 1","ExmDate");//18-01-2024 changing due to other mark sheet not showing month and year (SD)
		}
		if ($ExmDate!='0000-00-00' and !empty($ExmDate)) 
		{
			$ExmDatetime=strtotime($ExmDate);
			$Exmmonth=date("F",$ExmDatetime);
			$Exmyear=date("Y",$ExmDatetime);
		}
		else
		{
			//echo "<span style='color:red;'>Please Define Exam Time Table...! </span>";$ExmDate="";exit();
			//code blocked by ashutosh on 07/04/2021 as per discussion with Dinesh Sir.
			?><script>alert("Exam time table is not defined. If there is any field dependent on it, it will get affected.");</script><?php
		}
	}
	elseif($ModeType!='L' and PARAM_CONFIG_MODE=="HBSU" )
	{
		$ExmHeldDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EfEmId' and WrkFlwId='1' order by Id desc limit 1","DeclDate");
		if ($ExmHeldDate!='0000-00-00'  and !empty($ExmHeldDate)) 
		{
			$time=strtotime($ExmHeldDate);
			$month=date("F",$time);
			$year=date("Y",$time);
		}
		else
		{
			//echo "<span style='color:red;'>Please Define Examination Held Date...! </span>";$ExmHeldDate="";exit();
		}
		$DmyExmDeclareDt = date("d-m-Y", strtotime($ExmHeldDate));
	}
	
	$CfBrId=$sel_branch;
	
	$SqlToFetchBranch="SELECT pattern_name as PatternName,branch_name as BrName FROM `branch` where CfBrId='$CfBrId' and EntryStat='1' limit 1";
	$resSqlToFetchBranch=fexecute($SqlToFetchBranch);
	$DataSqlToFetchBranch=farray_fetch($resSqlToFetchBranch);
	extract($DataSqlToFetchBranch);
	//$PatternName=get_val("SELECT pattern_name FROM `branch` where CfBrId='$CfBrId' and EntryStat='1' limit 1","pattern_name");$BrName=GetMasterName("branch",$CfBrId);17-08-2021
	$ShId=GetShId($sel_session,$ExmId,$EmId);

	unset($ArrCfTotLvlEmId);
	foreach($ArrCfTotLvl as $TotLvl)
	{
		foreach($JsonDecodeExamArr as $DecodeExamArr)
		{
			if($DecodeExamArr->BrId==$CfBrId and $DecodeExamArr->EmSrNo==$TotLvl)
			{
				$ArrCfTotLvlEmId[]=$DecodeExamArr->EmId;
			}
		}
	}

	$SqlCourse="select CoMarkList,CoName, CfFcId,CfLevelId,CoCode,CoPattern from Courses where CfCoId='$CfCoId' limit 1";
	$ResSqlCourse=fexecute($SqlCourse);
	$GetResSqlCourse=farray_fetch($ResSqlCourse);
	extract($GetResSqlCourse);
	
	$FacName=GetMasterName("Faculty", $CfFcId);
	
	$SqlCollegeMaster="SELECT distinct CgId,CgName,CgCode FROM `Colleges` as c  join cocolleges as co on c.CgId=co.CfCgId where CfCoId='$CfCoId' and co.EntryStat='1'";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	$ArrClgMasterName=array();	$ArrClgMasterCode=array();
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
		extract($GetCollegeMaster);
		$ArrClgMasterCode[$CgId]=$CgCode;
		$ArrClgMasterName[$CgId]=$CgName;
	}

	$GradePointMasterDetails=array();
	if($CoMarkList=='2')
	{
		$ArrGradePointMaster=GradePointMaster($CfFcId,$CfCoId,$CfBrId,$EmId);
		foreach($ArrGradePointMaster as $GradePointMaster)
		{
			$GradePointMasterDetails[$GradePointMaster['GradeName']]=$GradePointMaster['GradeDesc'];
		}
	}

	$UnsetArr=array('ArrMsHeadName','ArrMsHeadCode','ArrMsHeadGroup','ArrMsOrder','ArrMsGroupName','ArrMsShowType','ArrMsWidth','ArrMsAlign','ArrMsSummation','ArrAllMsShowType','ArrOpSpecial','ArrToCheckMaxColumnNo','ArrForSubHeaderConfig','ArrToCheckColumnNameWiseQuery','ArrOrdinanceCode','ArrOrdinanceName','ArrOrdinanceSymbol','OrdinanceAbbre','OrderByCurrentSemesterDetails','OrderByCummulativeDetails','ArrMsHeadExtra');
	foreach($UnsetArr as $VarName)
	{
		unset($$VarName);
	}
	$RecentExmId=get_val("select ExmId from OrdinanceAssign where ExmSrNo<='$ExmSrNo' and MasterId='|$CfFcId|$CfLevelId|$CfCoId|$CfBrId|$EmId|' and OrAsStat='1' and EntryStat='E' order by OrAsId desc limit 1","ExmId");

	$SqlAssignOrdinance="select group_concat(OrAsSymbol) as GroupOfOrAsSymbol,group_concat(concat('|',OrdinanceCode,'|')) as GroupOfOrdinanceCode,group_concat(OrdinanceName) as GroupOfOrdinanceName from OrdinanceAssign as a join OrdinanceMaster as m on m.OrdinanceId=a.OrAsOrdId where a.ExmId='$RecentExmId' and a.MasterId='|$CfFcId|$CfLevelId|$CfCoId|$CfBrId|$EmId|' and a.OrAsStat='1' and a.EntryStat='E' order by OrAsSeq";
	$ResAssignOrdinance=fexecute($SqlAssignOrdinance);
	$DataOrdinanceMaster=farray_fetch($ResAssignOrdinance);
	extract($DataOrdinanceMaster);
	$ArrOrdinanceSymbol=explode(',',$GroupOfOrAsSymbol);
	$ArrOrdinanceCode=explode(',',$GroupOfOrdinanceCode);
	$ArrOrdinanceName=explode(',',$GroupOfOrdinanceName);
// rituja
	$MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and EntryStat='1' order by Id desc limit 1","MarkSheetId");
	$SqlMarkSheetMaster="select MarkSheetOrient,MarkSheetAbbr,MarkSheetShowTyp,MarkSheetTitle,MarkSheetFontSize,MarkSheetShowValue,MarkSheetHeader,MarkSheetExtra from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1";
	$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
	$GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
	extract($GetMarkSheetMaster);
	$MarksheetWiseShowTyp=array_filter(explode('|',$MarkSheetShowTyp));
	//print_r($MarksheetWiseShowTyp);die();
	
	$StatementLabel=$MarkSheetTitle;
	$PdfOrientation=get_val("select CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");
	$JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
	
    $FontSizeCumuDetails=$JsonArrOfMarkSheetShowValue->FontSizeCumuDetails;
    $FontSizeCurrentExam=$JsonArrOfMarkSheetShowValue->FontSizeCurrentExam;
    $FontSizePreviousExam=$JsonArrOfMarkSheetShowValue->FontSizePreviousExam;
    $FontSizefooter=$JsonArrOfMarkSheetShowValue->FontSizefooter;
    $MarksPattern=$JsonArrOfMarkSheetShowValue->MarksPattern;
	if(empty($FontSizeCumuDetails)){ $FontSizeCumuDetails='10'; }
	if(empty($FontSizeCurrentExam)){ $FontSizeCurrentExam='10'; }
	if(empty($FontSizePreviousExam)){ $FontSizePreviousExam='10'; }
	if(empty($FontSizefooter)){ $FontSizefooter='10'; }

	$OrderForConfigurationType=array("CumuDetails"=>$JsonArrOfMarkSheetShowValue->CumuDetails,"CurrentExam"=>$JsonArrOfMarkSheetShowValue->CurrentExam,"PreviousExam"=>$JsonArrOfMarkSheetShowValue->PreviousExam);
	asort($OrderForConfigurationType);
	$JsonArrOfMarkSheetHeader=json_decode($MarkSheetHeader,true);
	$JsonArrOfMarkSheetExtra=json_decode($MarkSheetExtra,true);
	$OrderByCurrentSemesterDetails=$OrderByCummulativeDetails=$OrderByPrevSemesterDetails=$OrderByFooterDetails=array();
	$FooterShowTyeVaue=array("NA");
	foreach($JsonArrOfMarkSheetExtra as $ExtraDetails)
    {
		extract($ExtraDetails);
		if($ConfigType=='2')
        {
			$OrderByCurrentSemesterDetails[$RowNo]=$ExtraDetails;
        }
		elseif($ConfigType=='1')
		{
			$OrderByCummulativeDetails[$RowNo]=$ExtraDetails;
		}
		elseif($ConfigType=='3')
		{
			$OrderByPrevSemesterDetails[$RowNo]=$ExtraDetails;
		}
		elseif($ConfigType=='4')
		{
			$OrderByFooterDetails[$RowNo]=$ExtraDetails;
			$FooterShowTyeVaue=array_merge($FooterShowTyeVaue,$ColumnName);
		}
	}
	
	ksort($OrderByCurrentSemesterDetails);
	ksort($OrderByCummulativeDetails);
	ksort($OrderByPrevSemesterDetails);
	ksort($OrderByFooterDetails);
	
	$LisOfColumnName='';
	foreach($JsonArrOfMarkSheetHeader as $ConfigIndex => $ArrOfMarkSheetHeader)
	{
		// print_r($ArrOfMarkSheetHeader);
		// die;
		$RowNo=$ArrOfMarkSheetHeader[RowNo];
		$ArrToCheckMaxColumnNo[]=$ArrOfMarkSheetHeader[ColumnNo];
		$LisOfColumnName=$LisOfColumnName.'|'.implode('|',$ArrOfMarkSheetHeader[ColumnName]).'|';
		if(!empty($RowNo))
		{	
			$ArrForSubHeaderConfig[$RowNo]=$ArrOfMarkSheetHeader;
		}
		else
		{
			if(empty($LeftCustomColumn)){$LeftCustomColumn=$ArrOfMarkSheetHeader['LeftCustomColumn']; }
			if(empty($RightCustomColumn)){$RightCustomColumn=$ArrOfMarkSheetHeader['RightCustomColumn'];}
		}
		
	}
	$ArrToCheckColumnNameWiseQuery=explode('|',$LisOfColumnName);
	
	
	$ArrOpSpecial=array();
	if(in_array('SSPECIALIZATION',$ArrToCheckColumnNameWiseQuery))
	{
		$SqlOpCode="select OpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
		$ResOpCode=fexecute($SqlOpCode);
		while($GetOpCode=farray_fetch($ResOpCode))
		{
			extract($GetOpCode);
			$SplName='';
			$SplName=$OpGrpName;
			if($OpSpFlag!='NA' and $OpSpFlag!='')
			{
				$SplName=$SplName." ( ".get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName")." ) "; 
			}
			$ArrOpSpecial[$OpCode]=$SplName;
		}
	}
	ksort($ArrForSubHeaderConfig);
	unset($ArrCustomAllMsShowType);
	// rituja prac Fetch HEADS
	$SqlMarkSheetHead="select MsHeadName, MsHeadCode, MsHeadGroup,MsOrder,MsGroupName,MsShowType,MsWidth,MsAlign,MsSummation,MsHeight,MsHeadExtra from MarkSheetHead where MarkSheetId='$MarkSheetId' and MsHeadStat='1' and MsHeadCode!='HED-HED'  and MsHeadActive='on' $ApplyForCondi ORDER BY MsSeqNo ASC";
	$ResMarkSheetHead=fexecute($SqlMarkSheetHead);
	while($GetMarkSheetHead=farray_fetch($ResMarkSheetHead))
	{
		extract($GetMarkSheetHead);
		$CreditBasedArr=array('C','GP','G','CG','EXM','CM');
		if(in_array($MsShowType,$CreditBasedArr) and $CoMarkList=='2' and $MsShowType!='ST')
		{
			$ArrMsHeadName[]=$MsHeadName;
			$ArrMsHeadCode[]=$MsHeadCode;
			$ArrMsHeadGroup[]=$MsHeadGroup;
			$ArrMsOrder[]=$MsOrder;
			$ArrMsGroupName[]=$MsGroupName;
			$ArrMsShowType[]=$MsShowType;
			$ArrMsWidth[]=$MsWidth;
			$ArrMsHeight[]=$MsHeight;
			$ArrMsAlign[]=$MsAlign;
			$ArrMsSummation[]=$MsSummation;
			$ArrMsHeadExtra[]=$MsHeadExtra;
		}
		elseif(!in_array($MsShowType,$CreditBasedArr) and $MsShowType!='ST')
		{
			$ArrMsHeadName[]=$MsHeadName;
			$ArrMsHeadCode[]=$MsHeadCode;
			$ArrMsHeadGroup[]=$MsHeadGroup;
			$ArrMsOrder[]=$MsOrder;
			$ArrMsGroupName[]=$MsGroupName;
			$ArrMsShowType[]=$MsShowType;
			$ArrMsWidth[]=$MsWidth;
			$ArrMsHeight[]=$MsHeight;
			$ArrMsAlign[]=$MsAlign;
			$ArrMsSummation[]=$MsSummation;
			$ArrMsHeadExtra[]=$MsHeadExtra;
		}
		$ArrAllMsShowType[]=$MsShowType;
		$ArrCustomAllMsShowType[]=$MsHeadExtra;
	}
	//print_r($ArrCustomAllMsShowType);
	$implodeMarksheetWiseShowTyp='"'.implode('","',$MarksheetWiseShowTyp).'"';

	if(in_array('SRDD',$FooterShowTyeVaue) or in_array('SRDDN',$FooterShowTyeVaue) )
    {
		 $DeclDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='7' order by Id desc limit 1","DeclDate");;
		$RevalDeclDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='10' order by Id desc limit 1","DeclDate");
		if ($DeclDate!='0000-00-00' and !empty($DeclDate)) 
		{
			$DeclTime=strtotime($DeclDate);
			$DeclMonth=date("F",$DeclTime);
			$DeclYear=date("Y",$DeclTime);
		}

		if ($RevalDeclDate!='0000-00-00' and !empty($RevalDeclDate)) 
		{
			$RevalDeclTime=strtotime($RevalDeclDate);
			$RevalDeclMonth=date("F",$RevalDeclTime);
			$RevalDeclYear=date("Y",$RevalDeclTime);
		}
		$DmyDeclareDt = date("d-m-Y", strtotime($DeclDate));
		$DmyRevalDeclareDt = date("d-m-Y", strtotime($RevalDeclDate));
	}
	$QueryFromCodes="SELECT CdType,CdDesc,CdId,CdSpFlag FROM `codes` WHERE `CdType` in (SELECT `CdCode` FROM `codes` WHERE `CdType`='MKS_CONFIG')";
	$ResQueryFromCodes=fexecute($QueryFromCodes);
	$ValuesFromCodes=array();
	$ByDefaultValuesFromCodes=array();
	while($DataQueryFromCodes=farray_fetch($ResQueryFromCodes))
	{
		extract($DataQueryFromCodes);
		$KeyForCodes=$CdType.'_'.$CdId;
		
		if($CdSpFlag=='D')
		{
			$ByDefaultValuesFromCodes[$CdType]=$CdDesc;
		}
		if($CdSpFlag=='C')
		{
			$ValuesFromCodes[$KeyForCodes]='C';
		}
		else
		{
			$ValuesFromCodes[$KeyForCodes]=$CdDesc;
		}
	}
	
	$ShowCandiName=get_val("select CdCode from codes where CdType='NAMEFORMAT' and CdCode in ($implodeMarksheetWiseShowTyp)","CdCode");
	$MarkSheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
	$MarksContentSize=$JsonArrOfMarkSheetShowValue->MarksContentSize;
	if($MarkSheetType=='2')//subject Group wise Marksheet
	{
		$RecentExmIdForGPmaster=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and StrId='$sel_branch' and EntryStat='1' order by Id desc limit 1","ExmId");
		$SqlGrp="SELECT EsMinMarks,EsMaxMarks ,Id,EsId,EsCredit FROM `CtGroupMaster` where  ExmId='$RecentExmIdForGPmaster' and EmId='$EfEmId' and StrId='$sel_branch' and EntryStat='1'";///
		$ResGrp=fexecute($SqlGrp);
		$GroupsCredit=array();$GroupsAutoId=array();$GroupsChildEsId=array();$GroupsSubEsId=array();//$GroupsMinMks=array();$GroupsMaxMks=array();
		while($DataGrp=farray_fetch($ResGrp))
		{
			extract($DataGrp);
			$HeadSql="SELECT HeadId FROM `CtGroupDetails` WHERE `GroupId` ='$Id' and EntryStat='1'";
			$ResHead=fexecute($HeadSql);
			unset($GrpChildEsId);
			while($DataHead=farray_fetch($ResHead))
			{
				extract($DataHead);
				$GrpChildEsId[]=GetChildEsId($HeadId);
			}
			$ImplGrpChildEsId='';
			$ImplGrpChildEsId=implode(',',$GrpChildEsId);
			$GroupsMinMks[$Id]=$EsMinMarks;
			$GroupsMaxMks[$Id]=$EsMaxMarks;
			$GroupsCredit[$Id]=$EsCredit;
			$GroupsSubEsId[$Id]=$EsId;
			$GroupsChildEsId[$Id]=$ImplGrpChildEsId;
			$GroupsAutoId[$ImplGrpChildEsId]=$Id;
		}
	}
	
	$UnsetExamSub=array('ArrOfMEsName','ArrOfMEsCode','ArrOfMEsId','ArrExamSubEsCredit','ArrOfOMRCode','ArrSubjeForMsOrder','ArrSubjeForMsShowType','ArrGetHeadLvlEsId','ArrSubjectGrpNameForMaster','ArrEsPassMarks','ArrSubjeForMsSummation','ArrOfEsDistMarks');//ArrSubjeForMinMax
	foreach($UnsetExamSub as $UnsetExamSubName)
	{
		unset($$UnsetExamSubName);
	}
	$ArrEsOpCode=array();
	include 'ApprovMarkStatementCalc.php';
	if($ModeType!='L')
	{?>
		<html>
		<head>
		</head>
		<body> 
		<??>
			<style type="text/css">
				
				.MiddleTbl {
					font-size:<?php echo $MarkSheetFontSize;?>px;
					font-style: Arial;
					border-collapse: collapse;
					padding:2px !important;
				}
				.MarksContentTbl{
					font-size:<?php echo $MarksContentSize;?>px;
					font-style: Arial;
					border-collapse: collapse;
					padding:2px !important;
				}
			</style> <?
			if($Mode!="Bulk")
			{
				include('../MPDF/mpdf.php');
				$margin_left=$JsonArrOfMarkSheetShowValue->LFM;
				$margin_right=$JsonArrOfMarkSheetShowValue->RHM;
				$margin_top=$JsonArrOfMarkSheetShowValue->TPM;
				$margin_bottom=$JsonArrOfMarkSheetShowValue->BOM;
				$margin_header=$JsonArrOfMarkSheetShowValue->HDM;
				$margin_footer=$JsonArrOfMarkSheetShowValue->FTM;
				if(PARAM_CONFIG_MODE=="KKSU" or PARAM_CONFIG_MODE=="KKSU-ODL" )
				{
					$mpdf=new mPDF('win-1252',$PdfOrientation,'','',10,10,44,10,10,10,'L');
				}
				elseif(PARAM_CONFIG_MODE=="HBSU")
				{ 
					$mpdf=new mPDF('win-1252',$PdfOrientation,'','',15,15,25,10,10,10,'L');
				}
				else
				{
					$mpdf=new mPDF('win-1252',$PdfOrientation,'','',$margin_left,$margin_right,$margin_top,$margin_bottom,$margin_header,$margin_footer,'L');
				}
			
				$mpdf->SetDisplayMode('fullpage');
				$mpdf->useSubstitutions = false; 
				$mpdf->simpleTables = true;
				$mpdf->debug = False;
			}
	}
	elseif($ExpTyp=='T')
	{ 
		include 'LedgerFormtTxt.php';
	}
	else 
	{?>
		<style>
		table >tr >td
		{
			border:1px solid!important;
			width: 100%
		}
		table thead tr {
			background-color:#d8d6d4;
		}
		table thead th {
			font-size:12px;
			padding:3px !important;
			padding-left:05px !important;
		}
		table tbody td {
			font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
		}
		</style><?
		include 'LedgerFormtTbl.php';
	}
	if(in_array('SAGGMKS',$MarksheetWiseShowTyp) and empty($CfTotLvl))
	{
		echo "<span style='color:red;'>Please Define Grand Total Exam Sr No. in Exam Master To Show Aggregate Marks...! </span>";exit();
	}

	if(PARAM_CONFIG_MODE=='MUHS' and $ModeType=='L')
	{
		$SqlAnsExmPrintMaster="SELECT EsId as ExmPrintEsId,EfRgId as ExmPrintRgId,group_concat(AnsExmBarcode) as AnsExmBarcode FROM `AnsExmPrintMaster` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and AnsStat='1' and EntryStat='1' and EfRgId in ('" . implode($AllStudDataRgId, "', '") . "') group by EfRgId,EsId";
		$ResSqlAnsExmPrintMaster=fexecute($SqlAnsExmPrintMaster);
		$AnsExmPrintBarCode=array();
		while($GetAnsExmPrintMaster=farray_fetch($ResSqlAnsExmPrintMaster))
		{
			extract($GetAnsExmPrintMaster);
			$AnsExmPrintBarCode[$ExmPrintRgId.'_'.$ExmPrintEsId]=array_filter(explode(',',$AnsExmBarcode));	
		}
	}

	unset($ArrRevalRgNo);

	$SqlCtStuRevalRequest="SELECT RgNo FROM `CtStuRevalRequest` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId  In (select CfCgId from cocolleges where CfCoId='$sel_course') and EntryFlag='E' and  RgNo in ('" . implode($AllStudDataRgId, "', '") . "')";
	$ResCtStuRevalRequest=fexecute($SqlCtStuRevalRequest);
	while($GetRevalData=farray_fetch($ResCtStuRevalRequest))
	{
		$ArrRevalRgNo[]=$GetRevalData['RgNo'];
	}

	$SqlCtStuWrkFlwElgMaster="SELECT RgNo,Extra1 FROM `CtStuWrkFlwElgMaster` WHERE ElgStat=1 and  `WrkFlwId` = 5 and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and  RgNo in ('" . implode($AllStudDataRgId, "', '") . "')";
	$ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster); unset($ArrOfRgNoFrmElgMaster);
	while($GetCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
	{
		$ArrOfRgNoFrmElgMaster[$GetCtStuWrkFlwElgMaster['RgNo']]=$GetCtStuWrkFlwElgMaster['Extra1'];
	}


	$GetDataFromAdmsn="select AdmEsId,RgNo as AdmsnRgNo,AdmEsOpCode from CtAdmsnForm where EmId='$EmId' and RgNo in ('" . implode($AllStudDataRgId, "', '") . "')";
	$ResGetDataFromAdmsn=fexecute($GetDataFromAdmsn); 
	$ListOfAdmEsId=array();$ListOfAdmEsOpCode=array();
	while($DataFromAdmsn=farray_fetch($ResGetDataFromAdmsn))
	{
		extract($DataFromAdmsn);
		$ListOfAdmEsId[$AdmsnRgNo]=$AdmEsId;
		$ListOfAdmEsOpCode[$AdmsnRgNo]=$AdmEsOpCode;
		$AdmsnRgNo_test[] = $AdmsnRgNo;
	}
	$ArrOfFullName=array();
	if($ShowCandiName=='TABNAME')///to get student full name from tabform
	{
		$AllStudDataInCondi="'".implode("','",$AllStudData)."'";
		$SqlFetchFromPersonal="SELECT StuFullNameEng,StuRgNo as PerStuRgNo  FROM `TabStuPersonal` WHERE `StuRgNo` in ('" . implode($AllStudDataRgId, "', '") . "')";
		$ResFetchFromPersonal=fexecute($SqlFetchFromPersonal);
		while($DataFetchFromPersonal=farray_fetch($ResFetchFromPersonal))
		{
			extract($DataFetchFromPersonal);
			$ArrOfFullName[$PerStuRgNo]=$StuFullNameEng;
		}
	}
	
	if(in_array('GR_TOT4',$MarksheetWiseShowTyp) or in_array('GR_TOT2',$MarksheetWiseShowTyp) or in_array('GR_TOT2_OBT',$MarksheetWiseShowTyp))
	{
		$SqlExamFormsChild="SELECT EfId,MarksInfo,MarksType FROM `ExamFormsChild` where `EfId` in ('" . implode($AllStudData, "', '") . "') and MarksType in('4','2')";
		$ResExamFormsChild=fexecute($SqlExamFormsChild); $ArrOfExamFormsChild=array();
		while($DataExamFormsChild=farray_fetch($ResExamFormsChild))
		{
			extract($DataExamFormsChild);
			$ArrOfExamFormsChild[$EfId.'_'.$MarksType]=$MarksInfo;
		}
	}
	$IcrregnformStudentInfo=array();
	$SqlIcrregnforms="select CfLastName,Name,Father,Sex, uniq_id, ProfImg, SignImg, Mother,CfIsProv,FullName,RgNo from icrregnforms where CfCoId='$sel_course' and `RgNo` in ('" . implode($AllStudDataRgId, "', '") . "') ";
	$Resicrregnforms=fexecute($SqlIcrregnforms);
	while($DataIcr=farray_fetch($Resicrregnforms))
	{
		extract($DataIcr);
		$IcrregnformStudentInfo[$RgNo]=array("CfLastName"=>$CfLastName,"Name"=>$Name,"Father"=>$Father,"Sex"=>$Sex,"uniq_id"=>$uniq_id,"ProfImg"=>$ProfImg,"SignImg"=>$SignImg,"Mother"=>$Mother,"CfIsProv"=>$CfIsProv,"FullName"=>$FullName);
	}
	$CounterForPageBreak=0;
	$ritu = 0;
	// print_r($ListOfAdmEsId);
	foreach($AllStudData as $Key => $EfId)
	{
		unset($StuAdmEsOpCode);
		unset($Manual_subjectCredit);
		$RgIdForLed=$AllStudDataRgId[$Key];
		if($ModeType=='L')
		{
			if(in_array($RgIdForLed,$ArrRevalRgNo) and  $mode!='Reval')
			{
				$ExamFormsTbl="ExamFormsPreReval";
				$CtStuMarksMasterTbl="CtStuMarksMasterPreReval";
			}
			else
			{
				$ExamFormsTbl="ExamForms";
				$CtStuMarksMasterTbl="CtStuMarksMaster";
			}
		}
		if($ModeType=='B')
		{
			if(in_array($RgIdForLed,$ArrRevalRgNo))
			{
				$mode='';
				$ExamFormsTbl="ExamFormsPreReval";
				$CtStuMarksMasterTbl="CtStuMarksMasterPreReval";
				$mode='Reval';
			}
			else
			{
				$mode='';
				$ExamFormsTbl="ExamForms";
				$CtStuMarksMasterTbl="CtStuMarksMaster";
			}
		}
		$SqlExmForm="select SnSrNo,EfRollNo, EfCgId, EfMaxMark, EfObtMarks, EfResult, AfId, EfGP_CR, EfSGPI, EfCate,EfRuleRem,EfRgId,EfCent,EfGraceMarks,EfGrdPts,EfStateNo,EfCredits,EfFailEsCount,EfRemark,EfCgCode,EfPrevPasEsId,EfEmSrNo,ExmSrNo,EfCGPA,EfGrdPtsCgpa,EfPC ,EfSubGrace,EfPress,EfAObtMarks,EfAResult,EfResDeclDt,EfExmHeldDt,EfSGPI2,EfAMaxMarks,EfSrNo,EfObtMarks2,EfMaxMark2,EfPC2,EfAprEsId,EfPasEsId from $ExamFormsTbl where EfId='$EfId' and ResProStat='1' and EfRollNo!='' order by EfRollNo asc limit 1";

		$ResExmForm=fexecute($SqlExmForm);
		$NumRowsExm=mysqli_num_rows($ResExmForm);
		$GetExmForm=farray_fetch($ResExmForm);
		extract($GetExmForm); 

		unset($ArrForEfPasEsId);unset($ArrForEfAprEsId);unset($ArrForFailedSubjectId);unset($ArrForFailSubjectname);
		if($NumRowsExm > 0)
		{
			//if($Key!='0' and $ModeType!='L'){ ?><?//}

			$CounterForPageBreak++;
			$Class=$AppearedClass='';
			$KeyForClass=$AppearedKeyForClass='';
			
			
			if($EfResult=='P')
			{
				foreach($CombineClass as $KeyClass=>$EfClassVal)
				{
					if($EfClassVal<=round($EfPC))
					{
						$Class=$ClassMaster[$KeyClass];
						$KeyForClass=$KeyClass;
					}
					if($EfClassVal<=round($EfPC2))
					{
						$AppearedClass=$ClassMaster[$KeyClass];
						$AppearedKeyForClass=$KeyClass;
					}
				}
			}
			else{
				$Class=$AppearedClass='-';
				$KeyForClass=$AppearedKeyForClass='-';
				$ArrForEfPasEsId=array_filter(explode('|',$EfPasEsId));
				$ArrForEfAprEsId=array_filter(explode('|',$EfAprEsId));
				$ArrForFailedSubjectId=array_diff($ArrForEfAprEsId,$ArrForEfPasEsId);

				foreach($ArrForFailedSubjectId as $FailId)
				{
					if(in_array($FailId,$ArrOfMEsId) and !empty($EfResult))
					{
						$ArrForFailSubjectname[]=$ArrOfMEsName[array_search($FailId,$ArrOfMEsId)];
					} 
				}
				$FailSubjectnameList='';
				$FailSubjectnameList=implode(',',$ArrForFailSubjectname);
			}
			$ArrEfPrevPasEsId=array_filter(explode("|",$EfPrevPasEsId));
			$ArrEfStateNo=array_filter(explode("|",$EfStateNo));
			
			$LastIdOfEfStateNo=count($ArrEfStateNo);
			$ArrOfOrdinance=array_filter(explode("|",$EfRuleRem));
			if(empty($_SESSION['RgNo'])){ $RgNo=$EfRgId; } else{ $RgNo=$RgNo; }
			
			//cgpa value and cgpa grade value
			if($JsonArrOfMarkSheetShowValue->F_ANY_SEM=='1' OR $JsonArrOfMarkSheetShowValue->F_CGPA_GRD=='1')
			{
				$SqlToChkFailExam="SELECT EfEmId as CgPaaEfEmId,EfResult as CgPaResult FROM `ExamForms` WHERE `EfRgId`='$EfRgId' order by EfId asc";
				$ResSqlToChkFailExam=fexecute($SqlToChkFailExam); $ArrToChkFailExams=array();
				while($DataResSqlToChkFailExam=farray_fetch($ResSqlToChkFailExam))
				{
					extract($DataResSqlToChkFailExam);
					$ArrToChkFailExams[$CgPaaEfEmId]=$CgPaResult;
				}
			
				if(in_array('F',$ArrToChkFailExams) or in_array('',$ArrToChkFailExams))
				{
					$EfCGPA=$ValuesFromCodes['F_ANY_SEM_'.$JsonArrOfMarkSheetShowValue->F_ANY_SEM];
				}
				/*  mamta  if configured as (-) and fail in any exam then do not show grade */
				if(in_array('F',$ArrToChkFailExams) or in_array('',$ArrToChkFailExams))
				{
					$GradeCGPA=$ValuesFromCodes['F_CGPA_GRD_'.$JsonArrOfMarkSheetShowValue->F_CGPA_GRD];
				}
			    else
			    {
			    	/* if configured as (-) and pass in all exam then show grade */
			        $GradeCGPA = $EfGrdPtsCgpa;
			    }
			}

		    if ($JsonArrOfMarkSheetShowValue->F_CGPA_GRD=='2')
		    {
		        // fail or pass show cgpa grade
		        $GradeCGPA = $EfGrdPtsCgpa;
		    }
			
			//if(PARAM_CONFIG_MODE=='MU' or PARAM_CONFIG_MODE=='HBSU' or PARAM_CONFIG_MODE=='KKSU' or PARAM_CONFIG_MODE=="KKSU-ODL")
			
			if(!empty(array_filter($OrderByPrevSemesterDetails)) or !empty(array_filter($OrderByCummulativeDetails)) or !empty($OrderByFooterDetails))
			{
				$PrevExmEfFailEsCount=get_val("SELECT EfFailEsCount FROM `ExamForms` WHERE `EfRgId`='$EfRgId' and EfEmSrNo < '$EfEmSrNo' and SnSrNo<='$SnSrNo'  order by EfId desc limit 1 ","EfFailEsCount");//and ExmSrNo<='$ExmSrNo'
				
				unset($ArrPrevExams);unset($ArrForCummuLativeEfCredits);unset($ArrForCummuLativePrevEfGP_CR);
				for($Sem=1;$Sem<$EfEmSrNo;$Sem++)
				{
					$SqlPevExmForm="select EfEmId as PrevEmId ,EfSGPI as PrevEfSGPI,EfResult as PrevEfResult,EfCGPA as PrevEfCGPA ,EfGP_CR as PrevEfGP_CR,EfRollNo as PrevEfRollNo,ExmId as PrevSnNo,EfMaxMark as PrevEfMaxMark,EfObtMarks as PrevEfObtMarks,EfRemark as PrevEfRemark,EfCredits as PrevEfCredits,EfSGPI2,EfSrNo as PrevEfSrNo  from ExamForms where EfRgId='$RgNo' and EfEmSrNo < $EfEmSrNo  and ResProStat='1' and EfEmSrNo='$Sem' order by EfEmSrNo  asc,ExmId desc Limit 1 ";
					$ResSqlPevExmForm=fexecute($SqlPevExmForm);
					
					while($GetPevExmForm=farray_fetch($ResSqlPevExmForm))
					{
						extract($GetPevExmForm);
						$ArrPrevExams[]='|'.$ExamMaster[$PrevEmId].'|'.$PrevEfSGPI.'|'.$PrevEfCredits.'|'.$PrevEfGP_CR.'|'.$PrevEfResult.'|'.$PrevEfRollNo.'|'.$SessionMaster[$PrevSnNo].'|'.$PrevEfMaxMark.'|'.$PrevEfObtMarks.'|'.$PrevEfRemark.'|'.$EfSGPI2.'|'.$PrevEfSrNo.'|';
						$ArrForCummuLativeEfCredits[]=$PrevEfCredits;
						$ArrForCummuLativePrevEfGP_CR[]=$PrevEfGP_CR;
					}
				}
				$ArrForCummuLativeEfCredits[]=$EfCredits;
				$ArrForCummuLativePrevEfGP_CR[]=$EfGP_CR;
			}
			
			$IsReval='';
			if(in_array($RgNo,$ArrRevalRgNo) and $mode!='Reval')
			{	
				$IsReval=$RgNo; 
			}
			if($ModeType != "B"){ // 05-12-23  After change code
				$ListOfAdmEsId = array_values($ListOfAdmEsId); //for empty marksheet issue 18-10-2023
				// $StudentEsId=$ListOfAdmEsId[0]; // 05-12-23 change previous code
			}
			if($ModeType == "B"){
				$StudentEsId=$ListOfAdmEsId[$RgNo];
				// $StudentEsId=$ListOfAdmEsId[0];
			}
			else
			{$StudentEsId=$ListOfAdmEsId[0];}// 05-12-23 change After code
			//$StudentEsId=$ListOfAdmEsId[$RgNo]; 
			$StuAdmEsOpCode=array_filter(explode('|',$ListOfAdmEsOpCode[$RgNo]));
			$StuAdmEsOpCode=array_unique($StuAdmEsOpCode);
			unset($StuAdmEsOpCode[array_search('-11',$StuAdmEsOpCode)]);
			$OpCode=implode('',$StuAdmEsOpCode);
			
			$ArrOfStudEsIds1=array_filter(explode("|",$StudentEsId));
			
			unset($ArrOfEsIdFrmElgMaster);
			$ArrOfEsIdFrmElgMaster=array_filter(explode("|",$ArrOfRgNoFrmElgMaster[$RgNo]));

			
			unset($ArrEsName);unset($ArrExamSubEsCode);unset($ArrOfStudEsId);unset($ArrOfStudEsIds);
		
			foreach($ArrOfMEsId as $MEsId)
			{
				if(in_array($MEsId,$ArrOfStudEsIds1))
				{
					$ArrOfStudEsIds[]=$MEsId;
				}
			}
			foreach($ArrOfStudEsIds as $SingleEsId)
			{
				if(in_array($SingleEsId,$ArrOfMEsId))
				{
					$ArrEsName[]=$ArrOfMEsName[array_search($SingleEsId,$ArrOfMEsId)];
					$ArrExamSubEsCode[]=$ArrOfMEsCode[array_search($SingleEsId,$ArrOfMEsId)];
					$ArrOfStudEsId[]=$SingleEsId;
				}
			}
		
			extract($IcrregnformStudentInfo[$RgNo]);
			$Gender=$PROV_PRN_IDENTIFIER='';
			if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
			{
				$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
			}
			$EmIdArrCheckPrtclrIdExst = array(882);
		
			if(in_array('GR_TOT2',$MarksheetWiseShowTyp) or in_array('GR_TOT2_OBT',$MarksheetWiseShowTyp) )
			{
				if(in_array($EmId,$EmIdArrCheckPrtclrIdExst)){ 
					$MarkdetailsForAppearedSubject=json_decode($ArrOfExamFormsChild[$EfId.'_4'],true);
				}else{
					$MarkdetailsForAppearedSubject=json_decode($ArrOfExamFormsChild[$EfId.'_2'],true);
				}
				$ObtMarksOfApperasubj=$MarkdetailsForAppearedSubject[MarksObt];
				if(in_array('GR_TOT2',$MarksheetWiseShowTyp))
				{
					$EmMaxTot=$MarkdetailsForAppearedSubject[MarksTot];	
				}
										
			}
			
			$CandidateNameFormat=array("LFM"=> $CfLastName.' '.$Name.' '.$Father,"FML"=>$Name.' '.$Father.' '.$CfLastName,"LFMMO"=>$CfLastName.' '.$Name.' '.$Father.' ('.$Mother.' ) ',"FMLMO"=>$Name.' '.$Father.' '.$CfLastName.' ('.$Mother.' ) ',"TABNAME"=>$ArrOfFullName[$RgNo],"FNAME"=>$Name,"ICRFNAME"=>$FullName);
			
			if(!empty($ShowCandiName))
			{
				$CandidateName=$CandidateNameFormat[$ShowCandiName]; 
			}
			else
			{
				$CandidateName=$CandidateNameFormat['LFM']; 
			}
 
			if(in_array($Sex,$ArrGenderCdCode)){$Gender=$ArrGenderCdDesc[array_search($Sex,$ArrGenderCdCode)];}
			if ($ProfImg=='' and in_array('SCPHOTO',$MarksheetWiseShowTyp)) 
			{
				$ProfImg=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' and StuStat='1' and EntryStat='E' limit 1","StuProfFile");
			}
			$ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
			$SignPath="../uploads/".$uniq_id."/".$SignImg;
			
			if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
            {
				//$ProfilePath="../uploads/".$RgNo."/".$ProfImg;
                $ProfilePath="../uploads/".$uniq_id."/".$ProfImg; // $RgNo replaced by $uniq_id because application number updation 11-04-23 
			}
			if(!file_exists($ProfilePath))
			{
				$ProfilePath="../uploads/NoImgProf.jpg";
			}
			if(!file_exists($SignPath))
			{
				$SignPath="../uploads/NoImgProf.jpg";
			}
          
			if($EfCate=='R'){ $StudType='1';}
			if($EfCate=='X'){ $StudType='0';}
			///added 25-11-2020
			$UnsetCtStuMarksMasterTbl=array('ArrStuMarksMarksId','ArrStuMarksObtMarks','ArrStuMarksGrace','ArrStuMarksChildEsId','ArrStuMarksChildSeq','ArrStuMarksPassFailStat','ArrStuMarksObtCG','ArrStuMarksGradePoints','ArrStuMarksGradeName','ArrStuMarksEarnedCredit','ArrStuMarksGradeDesc','ArrChildEsIdForGrace','ArrEsIdForGrace','ArrForGrace','ArrStuSubWisePassFailStat','ArrOfGraceChildSeq','ArrForChidWiseMinMarks','ArrForChidWiseMaxMarks');
			foreach($UnsetCtStuMarksMasterTbl as $UnsetCtStuMarksMasterTblName)
			{
				unset($$UnsetCtStuMarksMasterTblName);
			}
			$ArrStuSubWisePassFailStat=array();
			$ArrForChidWiseObtMarks=array();
			$QueryCtStuMarksMaster="select MarksId, ObtMarks, Grace,ChildEsId,ChildSeq,ObtCG, GradePoints, GradeName, GradeDesc,EsId,EarnedCredit,PassFailStat,SGrace,PassMarks,MaxMarks  from $CtStuMarksMasterTbl where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc";

			$ResCtStuMarksMaster=fexecute($QueryCtStuMarksMaster);
			while($GetCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
			{ 
				extract($GetCtStuMarksMaster);
				$ArrStuMarksMarksId[]=$MarksId;
				$ArrStuMarksObtMarks[]=$ObtMarks;
				$ArrForChidWiseObtMarks[$ChildEsId]=$ObtMarks;
				$ArrForChidWiseMinMarks[]=$PassMarks;
				$ArrForChidWiseMaxMarks[]=$MaxMarks;

				///rituja new variable 04-12-2023
				$MaxMarksVariable[$ChildEsId] = $MaxMarks;
				$MinMarksVariable[$ChildEsId] = $PassMarks;
				///
				$ArrStuMarksGrace[]=$Grace;
				$SLvlEsId='|'.$EsId.'|';
				
				if($Grace!='0.00' )
				{
					if($ChildEsId=='G')
					{
						$ArrChildEsIdForGrace[]=$GroupsChildEsId[$ChildSeq];
						$ArrEsIdForGrace[]=$GroupsSubEsId[$ChildSeq];
					}
					else
					{
						$ArrChildEsIdForGrace[]=$ChildEsId;
				
						$ArrEsIdForGrace[]=$EsId;
					}
					$ArrOfGraceChildSeq[]=$ChildSeq;
					$ArrForGrace[]=$Grace;
					$ArrForSGrace[]=$SGrace;
				}
		
				$ArrStuMarksChildEsId[]=$ChildEsId;
				$ArrStuMarksChildSeq[]=$ChildSeq;
				
				if($ChildEsId!=$SLvlEsId)
				{
					$PassFailStat;
				}
				else
				{
					if($PassFailStat=='1' and !in_array($EsId,$ArrEfPrevPasEsId)){ $PassFailRemk='E,C';}
					elseif($PassFailStat=='1' and in_array($EsId,$ArrEfPrevPasEsId) ){ $PassFailRemk='E,X';}else{$PassFailRemk='N,C';}
					if (!array_key_exists($EsId, $ArrStuSubWisePassFailStat)) 
					{
						$ArrStuSubWisePassFailStat[$EsId]=$PassFailRemk;
					}
					
					$PassFailStat='';
				}

				// echo 'Pass Fail status..........'.$PassFailStat;

				$ArrStuMarksPassFailStat[]=$PassFailStat;
				$ArrStuMarksObtCG[]=$ObtCG;
				$ArrStuMarksGradePoints[]=$GradePoints;
				$ArrStuMarksEarnedCredit[]=$EarnedCredit;
				$ArrStuMarksGradeName[]=$GradeName; //AVG
				$ArrStuMarksGradeDesc[]=$GradeDesc;
			}
			
			unset($FinalMarks);unset($FinalPassFail);unset($SubjectWiseChildArr);unset($Arr);unset($SubjectWiseHeadLvlEsId);unset($SubjectWiseMsHeadExtraField); unset($ArrForDistinctSubjectname);unset($ArrForDistinctSubjects);
			$SrNo=0; unset($ArrForSumEarnedCredit);

			// Mamta Show Single Subject Grade Point If Subject Credit is 0 defined in master
			$SingleSubCreditConfig = $JsonArrOfMarkSheetShowValue->SubCrZero;
			// print_r($ArrOfStudEsId); // 05-12-2023 
			foreach($ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId)
			{
			
				$SrNo++;
				$IndexOfEsId=array_search($SingleSubjectEsId,$ArrOfMEsId);
				$SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
				$SubjectWiseHeadLvlEsId=$ArrGetHeadLvlEsId[$IndexOfEsId];
				$SubjectWiseMsHeadExtraField=$ArrSubjectMsHeadExtra[$IndexOfEsId];
				$SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
				$SubjectWiseMsSummation=$ArrSubjeForMsSummation[$IndexOfEsId];
				$SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
				$SubjectWiseGrpName=$ArrSubjectGrpNameForMaster[$IndexOfEsId];
				$EsName='';$EsCode='';$OMREsCode='';
				$SubjectWiseMsShowType=$ArrSubjeForMsShowType[$IndexOfEsId];
				$EsThPr=$ArrGetEsThPr[$IndexOfEsId];
				$EsName=$ArrOfMEsName[$IndexOfEsId];
				$EsCode=$ArrOfMEsCode[$IndexOfEsId];
				$OMREsCode=$ArrOfOMRCode[$IndexOfEsId];
				$EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
				unset($ArrIsSummVal); 
				////////////////////////////////////////////////
					
					// print_r($SubjectWiseChildArr);
					// echo "<br>";
					// echo "minmax";
					// print_r($SubjectWiseMinMax);
					// echo "<br>";
					// print_r($ArrSubjeForMinMax[$IndexOfEsId]);
					// echo "<br>";

				////////////////////////////////////////////////
				foreach($SubjectWiseChildArr as $KeyForChildId => $ChildEsId)
				{ 
					// echo($ChildEsId);
					// echo '<br>';
					unset($ArrChildEsIdForHeadLvlTot);
					unset($ArrForMsOrder); 
					$MarksMode='';
					extract(json_decode($SubjectWiseMsHeadExtraField[$KeyForChildId],true)); //markmode
					$ArrForMsOrder=explode('|',$SubjectWiseMsOrder[$KeyForChildId]);
					$PprFlag=$PaperLevlMarks[$KeyForChildId];
					$ArrForMsSummation=explode('|',$SubjectWiseMsSummation[$KeyForChildId]);
					$ArrForMsMinMax=explode('|',$SubjectWiseMinMax[$KeyForChildId]); 
					$GrpName='';
					$GrpName=$SubjectWiseGrpName[$KeyForChildId];
					// echo $GrpName."";
					if($GrpName!='G')
					{
						$ArrChildEsIdForHeadLvlTot=explode(',',$ChildEsId);
						//rituja
						// print_r($ArrChildEsIdForHeadLvlTot); echo "<br>";
					}
					else{
						
						$ArrChildEsIdForHeadLvlTot=$ChildEsId;
					}
					
					$MsShowType=$SubjectWiseMsShowType[$KeyForChildId];
					
					$IndexOfStuMarkReco=$ObtMarks=$Grace=$MarksId=$EarnedCredit=$Grade=$GradePoints=$Max=$Min=$PassFailStat='';
				
					if($ChildEsId!="||" and count($ArrChildEsIdForHeadLvlTot)=='1' )
					{ 
						$IndexOfStuMarkReco='';
						if($GrpName!='G')
						{
							$IndexOfStuMarkReco=array_search($ChildEsId, $ArrStuMarksChildEsId);
							if(!in_array($ChildEsId, $ArrStuMarksChildEsId))
							{
								$IndexOfStuMarkReco='-999';
							}
						}
						else
						{
							$CtGroupMasterId=$GroupsAutoId[$ChildEsId];
							if(!empty($CtGroupMasterId))
							{
								$IndexOfStuMarkReco=array_search($CtGroupMasterId,$ArrStuMarksChildSeq);
								if(!in_array($CtGroupMasterId,$ArrStuMarksChildSeq))
								{
									$IndexOfStuMarkReco='-999';
								}
								$ArrForMsMinMax[1]=$GroupsMaxMks[$CtGroupMasterId];
								$ArrForMsMinMax[2]=$GroupsMinMks[$CtGroupMasterId];
								//ArrOfGraceChildSeq
							}
							
						}
						
						$ObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
						$Min=$ArrForChidWiseMinMarks[$IndexOfStuMarkReco];
						$Max=$ArrForChidWiseMaxMarks[$IndexOfStuMarkReco];
						$Grade=$ArrStuMarksGradeName[$IndexOfStuMarkReco];
						$EarnedCredit=$ArrStuMarksEarnedCredit[$IndexOfStuMarkReco];
						$Grace=$ArrStuMarksGrace[$IndexOfStuMarkReco];
						$MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
						$GradePoints=$ArrStuMarksGradePoints[$IndexOfStuMarkReco];
						$ObtCG=$ArrStuMarksObtCG[$IndexOfStuMarkReco];
						$PassFailStat=$ArrStuMarksPassFailStat[$IndexOfStuMarkReco];
					
					
					}
					elseif($ChildEsId!="||" and count($ArrChildEsIdForHeadLvlTot) > '1' )
					{
						$HeadWiseObtMarks=''; unset($ArrTocheckAllAbStatus);$HeadWiseEarnedCredit='';$HeadWiseGradePoints=''; $HeadWiseObtCG='';
						$HeadWiseMin=$HeadWiseMax=$StuMin=$StuMax='';
						foreach ($ArrChildEsIdForHeadLvlTot as $key => $ChildEsIdForHeadLvlTot) 
						{
							if($ChildEsIdForHeadLvlTot!="||")
							{ 
								$StuEarnedCredit='';
								$IndexOfStuMarkReco=array_search($ChildEsIdForHeadLvlTot, $ArrStuMarksChildEsId);
								if(!in_array($ChildEsIdForHeadLvlTot, $ArrStuMarksChildEsId))
								{
									$IndexOfStuMarkReco='-999';
								}
								$StuMarksObtMarks=$ArrStuMarksObtMarks[$IndexOfStuMarkReco];
								$StuEarnedCredit=$ArrStuMarksEarnedCredit[$IndexOfStuMarkReco];
								$StuGradePoints=$ArrStuMarksGradePoints[$IndexOfStuMarkReco];
								$StuObtCG=$ArrStuMarksObtCG[$IndexOfStuMarkReco];
								$ArrTocheckAllAbStatus[]=$StuMarksObtMarks;
								$StuMin=$ArrForChidWiseMinMarks[$IndexOfStuMarkReco];
								$StuMax=$ArrForChidWiseMaxMarks[$IndexOfStuMarkReco];
								if($StuMarksObtMarks!='-11.11')//21022020
								{
									$HeadWiseObtMarks=$HeadWiseObtMarks+$StuMarksObtMarks; 
									$HeadWiseEarnedCredit=$HeadWiseEarnedCredit+$StuEarnedCredit;
									$HeadWiseGradePoints=$HeadWiseGradePoints+$StuGradePoints;
									$HeadWiseObtCG=$HeadWiseObtCG+$StuObtCG;
									// $HeadWiseMin=$StuMin+$StuMin;
									// $HeadWiseMax=$StuMax+$StuMax;
									if($EmId == 484 and PARAM_CONFIG_MODE == 'MGM'){ //30-01-2023 Name of Examination : Winter Phase - 15 PG Nursing Examination September 2022
										$HeadWiseMax=$StuMax;
									}else{
										// $HeadWiseMax=$StuMax+$StuMax;
										$HeadWiseMax = $MaxMarksVariable[$ChildEsIdForHeadLvlTot]; 
										$HeadWiseMin = $MinMarksVariable[$ChildEsIdForHeadLvlTot];
									}
								}
								
								$MarksId=$ArrStuMarksMarksId[$IndexOfStuMarkReco];
							}
						}
						
						if(count(array_unique($ArrTocheckAllAbStatus))=='1' and in_array('-11.11',$ArrTocheckAllAbStatus))
						{ 
							$ObtMarks="-11.11";
							$EarnedCredit=$HeadWiseEarnedCredit;
						}
						else
						{
							$ObtMarks=$HeadWiseObtMarks;
							$EarnedCredit=$HeadWiseEarnedCredit;
							$GradePoints=$HeadWiseGradePoints;
							$ObtCG=$HeadWiseObtCG;
							$Min=$HeadWiseMin;
							$Max=$HeadWiseMax;
						}
					}
					else
					{ 
						$ObtMarks='NA';
						$Grace='NA';
						$MarksId='NA';
						$Grade='NA';
						$EarnedCredit='NA';$GradePoints="NA";$ObtCG="NA";$PassFailStat='NA';
					}
				
					if($ObtMarks=='0.00')
					{
						$ObtMarks=$ValuesFromCodes['OBT_ZERO_'.$JsonArrOfMarkSheetShowValue->OBT_ZERO];
					}
					
					if($JsonArrOfMarkSheetShowValue->SHOW_CRD=='1' and !empty($EarnedCredit))
					{
						$EarnedCredit=intval($EarnedCredit);
					}
					if($JsonArrOfMarkSheetShowValue->SHOW_GP=='1' and !empty($GradePoints))
					{
						$GradePoints=intval($GradePoints);
					}
					if($JsonArrOfMarkSheetShowValue->SHOW_SUBCR=='1' and !empty($EsCredit))
					{
						$EsCredit=intval($EsCredit);
					}
					if($JsonArrOfMarkSheetShowValue->SHOW_CG=='1' and !empty($ObtCG))
					{
						$ObtCG=intval($ObtCG);
					}
					
					if($MarksMode=='INT')
					{
						if(!empty($ObtMarks) and $ObtMarks!='NA'){$ObtMarks=intval($ObtMarks); } 
					}
				
					$SumOfObt=$ObtMarks;
					$SLvlGrace=$ordinanceSign2=$ordinanceSign1=$ordinanceSign=$MarksFormat='';//dont change position
				
					$SLvlGrace=$ArrStuMarksGrace[array_search($ChildEsId,$ArrStuMarksChildEsId)];
					
					if($MsShowType=='M')
					{
						if($ArrStuSubWisePassFailStat[$SingleSubjectEsId]=='E,X' and $JsonArrOfMarkSheetShowValue->SHOW_EXM=='1' and !empty($ObtMarks) and $ObtMarks!='NA')
						{
							$SumOfObt=$ObtMarks="EX";
						}
						if($ObtMarks!='NA')
						{
							//check grace is applied or not applied for current subject
							if(in_array($SingleSubjectEsId,$ArrEsIdForGrace))
							{
								$GraceApplyEsIdIndex=array_search($ChildEsId,$ArrChildEsIdForGrace);//09-10-2020
								if(empty($GraceApplyEsIdIndex) and $GraceApplyEsIdIndex!='0'){ $GraceApplyEsIdIndex='-9999';}
								$GraceApplyChildId=explode('|',$ArrChildEsIdForGrace[$GraceApplyEsIdIndex]);
							
								$ValOfApplyGrace=$ArrForGrace[$GraceApplyEsIdIndex];//grace value
							
								$ValOfApplySGrace=$ArrForSGrace[$GraceApplyEsIdIndex];//grace value
								if($JsonArrOfMarkSheetShowValue->SHOW_GRACE=='1')
								{
									$ValOfApplyGrace=intval($ValOfApplyGrace);
								}
								$ApplyOrdinanceName='';
								if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
								{
									
									$ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
									$ApplyOrdinanceNameTwo='|'.$ArrOfOrdinance[2].'|';
									if(!in_array($ApplyOrdinanceName,$ArrEfRuleRem))
									{
										$IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
										$IndexOrdinance2=array_search($ApplyOrdinanceNameTwo,$ArrOrdinanceCode);
										if(empty($IndexOrdinance) and $IndexOrdinance!='0'){ $IndexOrdinance='-9999';}
										if(empty($IndexOrdinance2) and $IndexOrdinance!='0'){ $IndexOrdinance2='-9999';}
										
										// $ordinanceSign1= $ArrOrdinanceSymbol[$IndexOrdinance]; //commented for removing * from obtained marks 14-12-2023 rituja *
										if(!in_array($ApplyOrdinanceNameTwo,$ArrEfRuleRem) and !empty($ArrOfOrdinance[2]) )
										{
											$ordinanceSign2= $ArrOrdinanceSymbol[$IndexOrdinance2];
										}
									}
								}
								
								if(count($ArrChildEsIdForHeadLvlTot)=='1')
								{ 
									$ArrOfChildEsId=array_filter(explode('|',$ChildEsId));
									$ArrOfChildEsIdCount=count($ArrOfChildEsId);
									$EndOfChildEsId=$ArrOfChildEsId[$ArrOfChildEsIdCount];
									
									if(!in_array($EndOfChildEsId,$GraceApplyChildId) and  $ChildEsId!='|'.$SingleSubjectEsId.'|')//09-10-2020
									{
										$ordinanceSign1=''; 
									}
									///
									// echo "ApplyOrdinanceName--".$ApplyOrdinanceName;echo "<br>";
									// echo "ArrChildEsIdForGrace---".$ArrChildEsIdForGrace[$GraceApplyEsIdIndex];echo "<br>";
									// echo "ChildEsId-----".$ChildEsId;echo "<br>";
									///

									if($ApplyOrdinanceName=='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]!=$ChildEsId and in_array($EndOfChildEsId,$GraceApplyChildId))
									{
										if(PARAM_CONFIG_MODE=="MU")
										{ 
											$SumOfObt=$ObtMarks;
											$ordinanceSign1='';$ValOfApplyGrace='';
										}
										else
										{
											$SumOfObt=$ObtMarks-$ValOfApplyGrace;
											$ValOfApplyGrace='';
										}
									}
									elseif($ApplyOrdinanceName!='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]==$ChildEsId)
									{
										if(PARAM_CONFIG_MODE=="MU")
										{ 
											$SumOfObt=$ObtMarks; 
										}
										else
										{
											if(in_array('OR3',$ArrOfOrdinance) and PARAM_CONFIG_MODE=='KKSU')//kksu
											{
												$ordinanceSign1='';
												$SumOfObt=$ObtMarks."+".$ValOfApplyGrace;
												$ValOfApplyGrace='';
											}
											elseif(PARAM_CONFIG_MODE=='MGM')
											{
												if($EmId == '856'){
													$SumOfObt=$ObtMarks."+".$ValOfApplyGrace.$ArrOrdinanceSymbol[$IndexOrdinance]; // added this code for adding * in obt marks with grace marks and symbol 31-07-2024
													$ValOfApplyGrace='';
												}
												else{
													$SumOfObt=$ObtMarks."+".$ValOfApplyGrace;
													$ValOfApplyGrace='';
												}
											}
											else
											{
												$SumOfObt=$ObtMarks+$ValOfApplyGrace;
												$ValOfApplyGrace='';
											}	
										}
									}
									else
									{
										if(PARAM_CONFIG_MODE=="MU")
										{ 
											$ValOfApplyGrace='';$ordinanceSign1='';
										}
										else
										{
											$ValOfApplyGrace='';
											if(PARAM_CONFIG_MODE=="MGM")
											{
												$ordinanceSign1='';
											}
										}
									}
									$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign1,$ValOfApplyGrace);
									
								}
								elseif(count($ArrChildEsIdForHeadLvlTot) >'1')
								{
									unset($IsGracApply);
									
									foreach($ArrChildEsIdForHeadLvlTot As $ChildEsIdForHeadLvlTot)
									{
										$GraceApplyEsIdIndex=array_search($ChildEsIdForHeadLvlTot,$ArrChildEsIdForGrace);//30-03-2021
										if(empty($GraceApplyEsIdIndex) and $GraceApplyEsIdIndex!='0'){ $GraceApplyEsIdIndex='-9999';}//30-03-2021
										
										$ArrOfChildEsId=array_filter(explode('|',$ChildEsIdForHeadLvlTot));
										$ArrOfChildEsIdCount=count($ArrOfChildEsId);
										$EndOfChildEsId=$ArrOfChildEsId[$ArrOfChildEsIdCount];
										if(in_array($EndOfChildEsId,$GraceApplyChildId))
										{
											$IsGracApply[]='true';
											
										}
										else{
											$IsGracApply[]='false';
										}
									}
									
									if(!in_array('true',$IsGracApply))
									{
										$ordinanceSign1='';
									}
									if($ApplyOrdinanceName=='|OR4|' and $ArrChildEsIdForGrace[$GraceApplyEsIdIndex]!=$ChildEsId and !in_array('true',$IsGracApply))
									{
										$SumOfObt=$ObtMarks-$ValOfApplyGrace;
									}
									elseif($ApplyOrdinanceName!='|OR4|' and !in_array($ArrChildEsIdForGrace[$GraceApplyEsIdIndex],$ArrChildEsIdForHeadLvlTot) )//26-11-2020 grace mark alreaddy added in the total marks
									{
										// $SumOfObt=$ObtMarks;
										if($MarksMode == "DECI"){ // to show decimal values in marksheet 06-12-2023 rituja
											if($SumOfObt == "EX"){$SumOfObt=$ObtMarks;}else{ // to show EX in obt marks for repeated studs 30-01-2024
											$SumOfObt=number_format($ObtMarks, 2);
											}
										}else{
											$SumOfObt=$ObtMarks;
										}
									}
									elseif($ApplyOrdinanceName!='|OR4|')//02-03-2020 TO SHOW GRACE MARKS IN TOTAL
									{
										// $SumOfObt=$ObtMarks+$ValOfApplyGrace; 27-11-2023
										if($EmId == '803'){ //14-12-2023 for removing * from obtained marks
											if($MarksMode == "DECI"){ // to show decimal values in marksheet 06-12-2023 rituja
												if($SumOfObt == "EX"){$SumOfObt=$ObtMarks;}else{ // to show EX in obt marks for repeated studs 30-01-2024
												$SumOfObt=number_format($ObtMarks, 2)."+".$ValOfApplyGrace." ".$ArrOrdinanceSymbol[$IndexOrdinance];
												}
											}else{
												$SumOfObt=$ObtMarks."+".$ValOfApplyGrace;
											}
										}else{
											if($MarksMode == "DECI"){ // to show decimal values in marksheet 06-12-2023 rituja
												if($SumOfObt == "EX"){$SumOfObt=$ObtMarks;}else{ // to show EX in obt marks for repeated studs 30-01-2024
												$SumOfObt=number_format($ObtMarks, 2)."+".$ValOfApplyGrace;
												}
											}else{
												$SumOfObt=$ObtMarks."+".$ValOfApplyGrace;
											}
										}
									
									}
									
									$ValOfApplyGrace=''; 
									$MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign1,$HeadWiseGrace);
								}
							}
							else///if(in_array($SingleSubjectEsId,$ArrEsIdForGrace)) not applied
							{ 
								// $MarksFormat=$SumOfObt;
								if($MarksMode == "DECI"){ // to show decimal values in marksheet 06-12-2023 rituja
									if($SumOfObt == "EX"){$MarksFormat=$SumOfObt;}else{ // to show EX in obt marks for repeated studs 30-01-2024
									$MarksFormat=number_format($SumOfObt, 2);
									}
								}else{
									$MarksFormat=$SumOfObt;
								}
							}

							if(!in_array($SingleSubjectEsId,$ArrOfEsIdFrmElgMaster) and !in_array($SingleSubjectEsId,$ArrEfPrevPasEsId) and in_array($SingleSubjectEsId,$ArrOfStudEsIds1) )///TO SHOW OBT MARKS AS NE for not eligible students
							{
								$MarksFormat='NE';
							}
							
						}//if($ObtMarks!='NA')
						else
						{
							if(!in_array($SingleSubjectEsId,$ArrOfEsIdFrmElgMaster) and !in_array($SingleSubjectEsId,$ArrEfPrevPasEsId) and in_array($SingleSubjectEsId,$ArrOfStudEsIds1) )///TO SHOW OBT MARKS AS NE for not eligible students
							{
								$MarksFormat='NE';
							}else{
								$MarksFormat=$ObtMarks;
							}
							
						}
						if(in_array($SingleSubjectEsId,$ArrEfPrevPasEsId) and  $ChildEsId=="|".$SingleSubjectEsId."|" and PARAM_CONFIG_MODE=='HBSU')
						{
							$MarksFormat=$MarksFormat."+";
						}
					}
					elseif($MsShowType=='G')
					{
						$MarksFormat='';
						$MarksFormat=$Grade;

						if(empty($Grade))
						{
							$MarksFormat=$ValuesFromCodes['GRD_ZERO_'.$JsonArrOfMarkSheetShowValue->GRD_ZERO];
						}

						// If Sub Credit Is 0 defined Then show Grade as defined Mamta
						$CheckSubCredit=$EsCredit;
						if ($CheckSubCredit == '0.00') 
						{
							$MarksFormat = $ValuesFromCodes['SubCrZero_'.$SingleSubCreditConfig];
						}
					}
					elseif($MsShowType=='REMARK')
					{
						$MarksFormat='';$MarksFormat=$ArrStuSubWisePassFailStat[$SingleSubjectEsId];
					}
					elseif($MsShowType=='EXABFF_REM')
					{
						$MarksFormat='';
						$ArrStuSubWisePassFailStat[$SingleSubjectEsId];
						$PipeSepratedEsId="|".$SingleSubjectEsId."|"; 

						 $ArrForChidWiseObtMarks[$PipeSepratedEsId];
						 $ArrOfEsDistMarks[$SingleSubjectEsId];
						if($ArrStuSubWisePassFailStat[$SingleSubjectEsId]=='N,C')
						{
							$MarksFormat="F";//for mgm 
						}
						elseif($ChildEsId==$PipeSepratedEsId and $EfCate=='R' AND $ArrForChidWiseObtMarks[$PipeSepratedEsId] > $ArrOfEsDistMarks[$SingleSubjectEsId] and  $ArrOfEsDistMarks[$SingleSubjectEsId] >0 )
						{
							$MarksFormat=$ValuesFromCodes['SHOW_DISTI_'.$JsonArrOfMarkSheetShowValue->SHOW_DISTI];
						}
						//rituja changed For MGM 30-09-2022
						// elseif($ArrStuSubWisePassFailStat[$SingleSubjectEsId]=='E,C')
						if($ArrStuSubWisePassFailStat[$SingleSubjectEsId]=='E,C')
						{
							$MarksFormat="P";
						}
						elseif($ArrStuSubWisePassFailStat[$SingleSubjectEsId]=='E,X')
						{
							$MarksFormat="EX";
						}
						
					}                                   
					elseif($MsShowType=='C')
					{
						$MarksFormat=''; $MarksFormat=$EarnedCredit;
					}
					elseif($MsShowType=='GP')
					{
						$IdentifierForGrade='';
						if(in_array($SingleSubjectEsId,$ArrEsIdForGrace))
						{
							$IdentifierForGrade=$ValuesFromCodes['SYM_GRACE_'.$JsonArrOfMarkSheetShowValue->SYM_GRACE];
						}	
						$MarksFormat=''; $MarksFormat=$GradePoints.$IdentifierForGrade;
						if(empty($GradePoints))
						{
							$MarksFormat=$ValuesFromCodes['GP_ZERO_'.$JsonArrOfMarkSheetShowValue->GP_ZERO];
						}
						
						if(in_array($SingleSubjectEsId,$ArrEsIdForGrace) and in_array('ORDSYM_WITHGP',$MarksheetWiseShowTyp))
						{ 
							$ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
							$ApplyOrdinanceNameTwo='|'.$ArrOfOrdinance[2].'|';
							if(!in_array($ApplyOrdinanceName,$ArrEfRuleRem)  and !empty($ArrOfOrdinance[1]))
							{
								$IndexOrdinance='';$IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
								if(empty($IndexOrdinance) and $IndexOrdinance!='0'){ $IndexOrdinance='-9999';}
								$ordinanceSignFirst= $ArrOrdinanceSymbol[$IndexOrdinance];
							}
							if(!in_array($ApplyOrdinanceNameTwo,$ArrEfRuleRem) and !empty($ArrOfOrdinance[2]))
							{
								$IndexOrdinance2=array_search($ApplyOrdinanceNameTwo,$ArrOrdinanceCode);
								if(empty($IndexOrdinance2) and $IndexOrdinance2!='0' ){ $IndexOrdinance2='-9999';}
								$ordinanceSignSecond= $ArrOrdinanceSymbol[$IndexOrdinance2];
							}
							$MarksFormat=$MarksFormat."".$ordinanceSignFirst.$ordinanceSignSecond; 
						}
					}
					elseif($MsShowType=='CG')
					{
						$MarksFormat='';$MarksFormat=$ObtCG;
						if(empty($ObtCG))
						{
							$MarksFormat=$ValuesFromCodes['EGP_ZERO_'.$JsonArrOfMarkSheetShowValue->EGP_ZERO];
						}
					}
					elseif($MsShowType=='EC')
					{
						$MarksFormat='';  $MarksFormat=$EsCode;
					}
					elseif($MsShowType=='ECOMR')
					{
						$MarksFormat='';  $MarksFormat=$OMREsCode;
					}
					elseif($MsShowType=='ECANSEXMBC')
					{
						$MarksFormat='';  
						$MarksFormat=$EsCode." ".implode('  ',$AnsExmPrintBarCode[$RgIdForLed.'_'.$SingleSubjectEsId]);
					}
					elseif($MsShowType=='SN')
					{
						$MarksFormat='';$MarksFormat=$EsName;
					}
					elseif($MsShowType=='SC')
					{
						$MarksFormat='';
						$MarksFormat=$EsCredit;
						if ($MarksFormat == '0.00') 
						{
							$MarksFormat = $ValuesFromCodes['SHEAD_NA_'.$JsonArrOfMarkSheetShowValue->SHEAD_NA];
						}
						if(in_array('TOTSUBCREDIT_MANUAL',$MarksheetWiseShowTyp))
						{
							$Manual_subjectCredit[]=$EsCredit;
						}
					}
					elseif($MsShowType=='AM')
					{
						$MarksFormat='';$MarksFormat=$EsThPr;
					}
					elseif($MsShowType=='NO')
					{
						$MarksFormat='';$MarksFormat=$SrNo;
					}
					elseif($MsShowType=='CM')
					{
						$MarksFormat='';
						$EarnedCredit=$ObtCG / $GradePoints;
						if(empty($EarnedCredit))
						{ 
							$EarnedCredit=$ValuesFromCodes['CRD_ZERO_'.$JsonArrOfMarkSheetShowValue->CRD_ZERO];
						}
						else
						{ 
							$EarnedCredit=$EarnedCredit; 
							if($JsonArrOfMarkSheetShowValue->SHOW_CRD=='1' and !empty($EarnedCredit))
							{
								$EarnedCredit=intval($EarnedCredit);
							}
						}
						$MarksFormat=$EarnedCredit;
						if($ArrMsHeadCode[$KeyForChildId]=="TOT-TOT"){ $ArrForSumEarnedCredit[]=$MarksFormat;}
					}
					elseif($MsShowType=='EXM')
					{
						if(in_array($SingleSubjectEsId,$ArrEfPrevPasEsId))
						{
							$MarksFormat=''; $MarksFormat='EX';
						}
					}

					
					
					
					if($Min!='0.00' and !empty($Min))
					{
						if($MarksMode=='INT'){	$Min=intval($Min);}
					}
					else
					{
						if(!in_array($SingleSubjectEsId,$ArrOfEsIdFrmElgMaster) and !in_array($SingleSubjectEsId,$ArrEfPrevPasEsId) and in_array($SingleSubjectEsId,$ArrOfStudEsIds1))
						{
							$Min=$ArrForMsMinMax[2]; 
							if($Min!='0.00' and !empty($Min))
							{
								if($MarksMode=='INT'){	$Min=intval($Min);}
							}else
							{
								$Min=$ValuesFromCodes['MINPAS_VAL_'.$JsonArrOfMarkSheetShowValue->MINPAS_VAL];
							}
									
						}
						else
						{
							$Min=$ValuesFromCodes['MINPAS_VAL_'.$JsonArrOfMarkSheetShowValue->MINPAS_VAL];
						}
						
					}
					
					if($Max!='0.00' and !empty($Max))
					{ 
						if($MarksMode=='INT'){ $Max=intval($Max);	}
					}
					else
					{
						if(!in_array($SingleSubjectEsId,$ArrOfEsIdFrmElgMaster) and !in_array($SingleSubjectEsId,$ArrEfPrevPasEsId) and in_array($SingleSubjectEsId,$ArrOfStudEsIds1))
						{
							$Max=$ArrForMsMinMax[1]; 
							if($Max!='0.00' and !empty($Max))
							{ 
								if($MarksMode=='INT'){ $Max=intval($Max);	}
							}else
							{
								$Max='-';
							}
						}
						else
						{
							$Max='-';
						}
						
					}
					$AssociativArrForMksOrderWise=array("Min"=>$Min, "Max"=>$Max, "Obt"=>$MarksFormat);
					$AssociativArrForFailStatOrderWise=array("Min"=>'', "Max"=>'', "Obt"=>$PassFailStat);
					$CommonSummation=array('EC','NO','SN','AM','C','G','GP');
					$ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
					
					foreach ($ArrForMsOrder as $KeyOrder => $MsOrder) 
					{
						$IsSummation=$ArrForMsSummation[$KeyOrder];
						if(!empty($MsOrder))
						{
							$Arr[]=$AssociativArrForMksOrderWise[$MsOrder];
							$FinalPassFail[]=$AssociativArrForFailStatOrderWise[$MsOrder];
							/// Show Summation of Total Marks 
							if($IsSummation=='1')
							{
								if(in_array($MsShowType,$CommonSummation))
								{ 
									$ArrIsSummVal[]='-';
								}
								elseif($MsShowType=='SC')
								{
									if(in_array('TOTSUBCREDIT_MANUAL',$MarksheetWiseShowTyp))
									{
										$ArrIsSummVal[]=array_sum($Manual_subjectCredit);
									}
									else {
										$ArrIsSummVal[]=$EfCredits;
									}
									
								}
								elseif($MsShowType=='M')
								{
									if($MsOrder=='Min'){ $ArrIsSummVal[]=array_sum($ArrEsPassMarks); }
									if($MsOrder=='Max'){ $ArrIsSummVal[]=$EmMaxTot;}
									if($MsOrder=='Obt')
									{ 
										$EfObtMarks1='';
										if($ApplyOrdinanceName=='|OR4|')
										{
											$EfObtMarks1=$EfObtMarks-$EfGraceMarks;
										}
										elseif(in_array('OR7',$ArrOfOrdinance) and $EfSubGrace!='0.00' )
										{
											$IndexOrdinance=array_search('|OR7|',$ArrOrdinanceCode);
											if(empty($IndexOrdinance) and $IndexOrdinance!='0'){ $IndexOrdinance='-9999';}
											$EfObtMarks1=$EfObtMarks-$EfSubGrace."+".$EfSubGrace.$ArrOrdinanceSymbol[$IndexOrdinance];
										}
										elseif(in_array('GR_TOT2',$MarksheetWiseShowTyp) or in_array('GR_TOT2_OBT',$MarksheetWiseShowTyp))
										{
											$EfObtMarks1=$ObtMarksOfApperasubj;
										}
										else
										{
											$EfObtMarks1=$EfObtMarks;
										}
										$ArrIsSummVal[]=$EfObtMarks1;
									}
								}
								elseif($MsShowType=='CM')
								{
									if($MsOrder=='Obt'  and $ArrMsHeadCode[$KeyForChildId]=="TOT-TOT" )
									{ 
										$ArrIsSummVal[]=array_sum($ArrForSumEarnedCredit); 
									}
									else
									{ 	
										$ArrIsSummVal[]='-';
									}
								}
								elseif($MsShowType=='CG')
								{
									if($MsOrder=='Obt'){ $ArrIsSummVal[]=$EfGP_CR; }
								}
							}
							else 
							{
								$ArrIsSummVal[]='-';
							}
						}
					}

					//print_r($AssociativArrForMksOrderWise);
					
				}//foreach($SubjectWiseChildArr as $KeyForChildId => $ChildEsId)
			
			}//end of $ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId
// rituja
// die;
			///To Show Part Level  Distinction Subjects
			foreach($PartLevelDistinctMarks as $DistinctEsIFromMAster => $DisitnctMarksFromMaster)
			{
				if($ArrForChidWiseObtMarks[$DistinctEsIFromMAster] > $DisitnctMarksFromMaster and  $DisitnctMarksFromMaster >0  )
				{
					$SepratedTheChildEsId=explode('|',$DistinctEsIFromMAster);
					$ArrForDistinctSubjects[]=$SepratedTheChildEsId[1];
				}
			}
			foreach($ArrForDistinctSubjects as $DistEsId)
			{
				if(in_array($DistEsId,$ArrOfMEsId))
				{
					$ArrForDistinctSubjectname[]=$ArrOfMEsName[array_search($DistEsId,$ArrOfMEsId)];
				} 
			}

			//To Show Distinction Subjects End
			
			include 'StuMarkSheetTopHeader.php';
			
			if($CounterForPageBreak!='0' and $ModeType!='L')
			{ 
				?>
				<pagebreak></pagebreak>
				<?php
				// Mamta To set Dynamic Content in footer
				$html=ob_get_contents();
				ob_end_clean();

				$mpdf->WriteHTML(utf8_encode($html)); //flush
				ob_start();
				//Mamta To set Dynamic Content in footer
			}
		}
	}//end of foreach($AllStudData as $Key => $EfId)

	if($ModeType!='L')
	{
		if($Mode!="Bulk")
		{
			$html=ob_get_contents();
			ob_end_clean();
			$mpdf->WriteHTML(utf8_encode($html));
			
			$blankpage = $mpdf->page + 1;
			$mpdf->DeletePages($blankpage);
			$mpdf->Output();
		}
	}
	elseif($ExpTyp=='T')
	{
		fclose($fp); 
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename='.basename('LedgerFormatTxt.txt'));
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		header('Content-Length: ' . filesize('LedgerFormatTxt.txt'));
		ob_end_clean();
		readfile('LedgerFormatTxt.txt');
		exit;
	}
	foreach($AllStudData as $Key => $EfId)
	{
		unlink("../uploads/QRCode/QR_Marksheet_".$EfId.".png");
	}?>
	</body>
	</html>