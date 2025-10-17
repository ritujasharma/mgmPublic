<?
function getCustomHeader(){
	$header = array();
	foreach($_SERVER as $index=>$server){
	if(strpos($index, 'HTTP_')!==false){
		$header[str_replace('HTTP_', '',$index)] = $server;
	}
	}
	return $header;
}

$getCustomHeader = getCustomHeader();

$UserName=$getCustomHeader['USERNAME'];
$Pwd=$getCustomHeader['PWD'];
$PrnNo=$getCustomHeader['PRNNO'];
$LoginId=$getCustomHeader['LOGINID'];
$StuAppNo=$getCustomHeader['STUAPPNO'];
$Module=$getCustomHeader['MODULE'];
$AcademicYearId=$getCustomHeader['ACADEMICYEARID'];
//print_r($_SERVER);
if($UserName=='IUMSAPI' and $Pwd=='CQVPS0814C')
{
    $XLMode="True";
    require_once("../shared/config.php");
    require_once("../shared/funclib/func_fetch.php");
    require_once("../shared/CustomFunctions.php");
    require_once("../shared/ResProFunctions.php");
    require_once("../shared/BarcodeFunctions.php");
    $RequestFor= $getCustomHeader['REQUESTFOR'];
    $PART= $getCustomHeader['PART'];
    
    if($RequestFor=='MinorityMaster')
    {
    	$SqlMinorityMaster="select MinorityId,MinorityCode,MinorityName,MinorityTypeId,MinorityStat from MinorityMaster where MinorityStat='1' and EntryStat='E'";
    	$ResMinorityMaster=fexecute($SqlMinorityMaster);
    	while ($GetMinoritymaster=farray_fetch($ResMinorityMaster)) 
    	{
    		extract($GetMinoritymaster);
    		$Data=array(
                "SmbId"=>$MinorityId,
                "MinorityCode"=>$MinorityCode,
                "MinorityName"=>$MinorityName,
                "MinorityType"=>$MinorityTypeId,
                "MinorityStat"=>$MinorityStat);
            $ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='LanguageMaster')
    {
    	$SqlLangMaster="select LangId,StateId,LangName,LangStat from LanguageMaster where LangStat='1'";
    	$Reslangmaster=fexecute($SqlLangMaster);
    	while($GetLangMaster=farray_fetch($Reslangmaster))
    	{
    		extract($GetLangMaster);
    		$Data=array(
    			"SmbId"=>$LangId,
                "StateId"=>$StateId,
                "LangName"=>$LangName,
                "LangStat"=>$LangStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='PhysicalHandicapMaster')
    {
    	$SqlPhyhandmaster="select PhyHandId,PhyHandName,PhyHandDesc,PhyHandStat from PhyHandMaster where PhyHandStat='1'";
    	$ResphyHandMaster=fexecute($SqlPhyhandmaster);
    	while($GetPhyHandMaster=farray_fetch($ResphyHandMaster))
    	{
    		extract($GetPhyHandMaster);
    		$Data=array(
    			"SmbId"=>$PhyHandId,
                "PhyHandName"=>$PhyHandName,
                "PhyHandDesc"=>$PhyHandDesc,
                "PhyHandStat"=>$PhyHandStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='ReligionMaster')
    {
    	$SqlReligionMaster="select ReligionId,ReligionName,ReligionStat from ReligionMaster where ReligionStat='1' and EntryStat='E'";
    	$ResReligionMster=fexecute($SqlReligionMaster);
    	while($GetReligionMaster=farray_fetch($ResReligionMster))
    	{
    		extract($GetReligionMaster);
    		$Data=array(
    			"SmbId"=>$ReligionId,
                "ReligionName"=>$ReligionName,
                "ReligionStat"=>$ReligionStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='InitialMaster')
    {
    	$SqlInitialMaster="select IniId,IniName,IniSeq,IniStat from CtInitialMaster where IniStat='1' and EntryStat='E'";
    	$ResInitialMaster=fexecute($SqlInitialMaster);
    	while($GetInitialMaster=farray_fetch($ResInitialMaster))
    	{
    		extract($GetInitialMaster);
    		$Data=array(
    			"SmbId"=>$IniId,
                "InitialName"=>$IniName,
                "PrintSequence"=>$IniSeq,
                "IniStat"=>$IniStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='CountryMaster')
    {
    	$SqlCountryMaster="select CountryId,CountryCode,CountryName,CountryStat from CtCountryMaster where CountryStat='1' and EntryStat='E'";
    	$ResCountryMaster=fexecute($SqlCountryMaster);
    	while($GetCountryMaster=farray_fetch($ResCountryMaster))
    	{
    		extract($GetCountryMaster);
    		$Data=array(
    			"SmbId"=>$CountryId,
                "CountryCode"=>$CountryCode,
                "CountryName"=>$CountryName,
                "CountryStat"=>$CountryStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='StateMaster')
    {
    	$SqlStateMaster="select StateId,StateCode,StateName,CountryId,StateStat from CtState where StateStat='1' and EntryStat='E'";
    	$ResStateMaster=fexecute($SqlStateMaster);
    	while($GetStateMaster=farray_fetch($ResStateMaster))
    	{
    		extract($GetStateMaster);
    		$Data=array(
    			"SmbId"=>$StateId,
                "StateCode"=>$StateCode,
                "StateName"=>$StateName,
                "CountryId"=>$CountryId,
                "StateStat"=>$StateStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='DistrictMaster')
    {
    	$SqlDistMaster="select CfDsId,DsCode,DsName,CfDivId,DsStat from Districts where DsStat='1' and EntryStat='E'";
    	$ResDistMaster=fexecute($SqlDistMaster);
    	while($GetDistMaster=farray_fetch($ResDistMaster))
    	{
    		extract($GetDistMaster);
    		$Data=array(
    			"SmbId"=>$CfDsId,
                "DistrictCode"=>$DsCode,
                "DistrictName"=>$DsName,
                "DivisionId"=>$CfDivId,
                "StateId"=>get_val("select StateId from CfDivision where DivId='$CfDivId' limit 1","StateId"),
                "DistrictStat"=>$DsStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='CollegeMaster') 
    {
        $SqlClgMaster="select CgId, CgCode, CgName from Colleges where EntryStat='1'";
        $ResClgMaster=fexecute($SqlClgMaster);
        while($GetClgMaster=farray_fetch($ResClgMaster))
        {
            extract($GetClgMaster);
            $Data=array(
    			"SmbId"=>$CgId,
                "CgCode"=>$CgCode,
                "CgName"=>$CgName);
    		$ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='CasteMaster')
    {
    	$SqlCasteMaster="select CasteId,CasteCode,CasteName,CategoryId,CasteStat from CasteMaster where CasteStat='1' and EntryStat='E'";
    	$ResCasteMaster=fexecute($SqlCasteMaster);
    	while($GetCasteMaster=farray_fetch($ResCasteMaster))
    	{
    		extract($GetCasteMaster);
    		$Data=array(
    			"SmbId"=>$CasteId,
                "CasteCode"=>$CasteCode,
                "CasteName"=>$CasteName,
                "CategoryId"=>$CategoryId,
                "CasteStat"=>$CasteStat);
    		$ArrayOfData[]=$Data;
    	}
    }
	elseif($RequestFor=='CategoryMaster')
    {
    	$SqlCatMaster="select CatId,CatCode,CatName,CatSeq,PCatCode,CatType from CtCatMaster where IsActive='1'";
    	$ResCatMaster=fexecute($SqlCatMaster);
    	while($GetCatMaster=farray_fetch($ResCatMaster))
    	{
    		extract($GetCatMaster);
    		$Data=array(
    			"SmbId"=>$CatId,
                "CatCode"=>$CatCode,
                "CatName"=>$CatName,
                "PrintSequence"=>$CatSeq,
                "SubCatId"=>$PCatCode,
                "CatType"=>$CatType);
    		$ArrayOfData[]=$Data;
    	}
    }
	elseif($RequestFor=='BoardUnivMaster')
    {
    	$SqlBoardMaster="select UnivBoardId,UnivBoardCode,UnivBoardShName,UnivBoardName,UnivBoardNameM,UnivBoardAddr,UnivBoardWeb,UnivBoardEmail,UnivBoradContact,UnivBoardCountry,UnivBoardState,UnivBoardDist,UnivBoardStat from UnivBoardMaster where UnivBoardStat='1' and EntryStat='E'";
    	$ResBoardMaster=fexecute($SqlBoardMaster);
    	while($GetBoardMaster=farray_fetch($ResBoardMaster))
    	{
    		extract($GetBoardMaster);
    		$Data=array(
    			"SmbId"=>$UnivBoardId,
    			"UnivBoardType"=>$UnivBoardType,
                "UnivBoardCode"=>$UnivBoardCode,
                "UnivBoardShName"=>$UnivBoardShName,
                "UnivBoardName"=>$UnivBoardName,
                "UnivBoardNameM"=>$UnivBoardNameM,
                "UnivBoardAddr"=>$UnivBoardAddr,
                "UnivBoardWeb"=>$UnivBoardWeb,
                "UnivBoardEmail"=>$UnivBoardEmail,
                "UnivBoradContact"=>$UnivBoradContact,
                "UnivBoardCountry"=>$UnivBoardCountry,
                "UnivBoardState"=>$UnivBoardState,
                "UnivBoardDist"=>$UnivBoardDist,
                "UnivBoardStat"=>$UnivBoardStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='TownMaster')
    {
    	$SqlTownMaster="select CfTnId,TnCode,TnName,TnDscode,CfTnDsId,TnStat  from Towns where TnStat='1' and EntryStat='E'";
    	$ResTownMaster=fexecute($SqlTownMaster);
    	while($GetTownMaster=farray_fetch($ResTownMaster))
    	{
    		extract($GetTownMaster);
    		$Data=array(
    			"SmbId"=>$CfTnId,
                "TownCode"=>$TnCode,
                "TownName"=>$TnName,
                "TnDscode"=>$TnDscode,
                "CfTnDsId"=>$CfTnDsId,
                "TnStat"=>$TnStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='SocialReservationsMaster')
    {
    	$SqlSclResvMaster="select SocialResvId,SocialResvCode,SocialResvName,SocialResvType,SocialResvSequ,SocialResvStat from SocialResvMaster where SocialResvStat='1' and EntryStat='E'";
    	$ResSclResvMaster=fexecute($SqlSclResvMaster);
    	while($GetSclResvMaster=farray_fetch($ResSclResvMaster))
    	{
    		extract($GetSclResvMaster);
    		$Data=array(
    			"SmbId"=>$SocialResvId,
                "SocialResvCode"=>$SocialResvCode,
                "SocialResvName"=>$SocialResvName,
                "SocialResvType"=>$SocialResvType,
                "PrintSequence"=>$SocialResvSequ,
                "SocialResvStat"=>$SocialResvStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='SuperFacultyMaster')
    {
    	$SqlSuperFacultyMaster="select SFacId,SFacCode,SFacName from CtSuperFaculty where EntryStat='1'";
    	$ResSuperFacultyMaster=fexecute($SqlSuperFacultyMaster);
    	while($GetSuperFacultyMaster=farray_fetch($ResSuperFacultyMaster))
    	{
    		extract($GetSuperFacultyMaster);
    		$Data=array(
    			"SmbId"=>$SFacId,
                "SuperFacultyCode"=>$SFacCode,
                "SuperFacultyName"=>$SFacName);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='CollegeTypeMaster')
    {
    	$SqlCoTypeMaster="select CTypeId,CoTypeName,PrintSequence,CoTypeStat from CtCoType where CoTypeStat='1' and EntryStat='E'";
    	$ResCoTypeMaster=fexecute($SqlCoTypeMaster);
    	while($GetCoTypeMaster=farray_fetch($ResCoTypeMaster))
    	{
    		extract($GetCoTypeMaster);
    		$Data=array(
    			"SmbId"=>$CTypeId,
                "CoTypeName"=>$CoType,
                "PrintSequence"=>$CoSeq,
                "CoTypeStat"=>$CoTypeStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='DesignationMaster')
    {
    	$SqlDesiMaster="select DesId,DesCode,DesName,DesType,DesOrder,DesStat from CtDesigMaster where DesStat='1' and EntryStat='E'";
    	$ResDesiMaster=fexecute($SqlDesiMaster);
    	while($GetDesiMaster=farray_fetch($ResDesiMaster))
    	{
    		extract($GetDesiMaster);
    		$Data=array(
    			"SmbId"=>$DesId,
                "DesCode"=>$DesCode,
                "DesName"=>$DesName,
                "DesType"=>$DesType,
                "PrintSequence"=>$DesOrder,
                "DesStat"=>$DesStat);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='CourseLevelMaster')
    {
    	$SqlCoLevel="select LevelId,LevelCode,LevelName,LevelSeq from CtCourseLevel where EntryStat='E'";
    	$ResCoLevel=fexecute($SqlCoLevel);
    	while($GetCoLevel=farray_fetch($ResCoLevel))
    	{
    		extract($GetCoLevel);
    		$Data=array(
    			"SmbId"=>$LevelId,
                "LevelCode"=>$LevelCode,
                "LevelName"=>$LevelName,
                "PrintSequence"=>$LevelSeq);
    		$ArrayOfData[]=$Data;
    	}
    }
    elseif($RequestFor=='SessionMaster')
    {
        $SqlFaculty="select SnNo,SnYear,SnStatus from Sessions";
        $ResFaculty=fexecute($SqlFaculty);
        while($GetFaculty=farray_fetch($ResFaculty))
        {
            extract($GetFaculty);
            $Data=array(
                "SmbId"=>$SnNo,
                "SessionYear"=>$SnYear,
                "SessionStatus"=>$SnStatus);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='ExaminationSessionMaster')
    {
        $SqlExaminationSession="select ExmId,SnNo,ExmFullName from CtDefExam where ExmStat='1' ";
        $ResExaminationSession=fexecute($SqlExaminationSession);
        while($GetExaminationSession=farray_fetch($ResExaminationSession))
        {
            extract($GetExaminationSession);
            $Data=array(
                "SmbId"=>$ExmId,
                "SessionId"=>$SnNo,
                "ExamName"=>$ExmFullName);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='FacultyMaster')
    {
        $SqlFaculty="select CfFacId, FcCode, FcDesc from Faculty where EntryStat='1'";
        $ResFaculty=fexecute($SqlFaculty);
        while($GetFaculty=farray_fetch($ResFaculty))
        {
            extract($GetFaculty);
            $Data=array(
                "SmbId"=>$CfFacId,
                "FacultyCode"=>$FcCode,
                "FacultyName"=>$FcDesc);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='DepartmentMaster')
    {
        $SqlDeptMaster="select DeptId, DeptName, DeptFac, DeptUgPg from CtDeptMaster where EntryStat='1'";
        $ResDeptMaster=fexecute($SqlDeptMaster);
        while($GetDeptMaster=farray_fetch($ResDeptMaster))
        {
            extract($GetDeptMaster);
            $Data=array(
                "SmbId"=>$DeptId,
                "DeptName"=>$DeptName,
                "DeptFaculty"=>$DeptFac,
                "DeptLevel"=>$DeptUgPg,
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='AssignAcadToExmSub')
    {
        $SqlAcadExmSubAsgn="select Id,AcdSubId,ExmSubId from AcadExmSubAsgn where AcadSubStat='1' and EntryStat='E'";
        $ResAcadExmSubAsgn=fexecute($SqlAcadExmSubAsgn);
        while($GetAcadExmSubAsgn=farray_fetch($ResAcadExmSubAsgn))
        {
            extract($GetAcadExmSubAsgn);
            $Data=array(
                "SmbId"=>$Id,
                "AcadSubId"=>$AcdSubId,
                "ExmSubId"=>$ExmSubId
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='AcadSubMaster')
    {
        $SqlAcadSub="SELECT Id,CfFacId,FcCode,CfCoId,CoCode,CfBrId,DeptId,EsName FROM `CtAcadSub` where EntryStat='1' and IsActive='1'";
        $ResAcadSub=fexecute($SqlAcadSub);
        while($GetAcadSub=farray_fetch($ResAcadSub))
        {
            extract($GetAcadSub);
            $Data=array(
                "SmbId"=>$Id,
                "FacultyId"=>$CfFacId,
                "FacultyCode"=>$FcCode,
                "CourseId"=>$CfCoId,
                "CourseCode"=>$CoCode,
                "BranchId"=>$CfBrId,
                "DepartmentId"=>$DeptId,
                "SubjectName"=>$EsName
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='CourseMaster')
    {
        $SqlCourse="select CfCoId, CoCode, CoName, CfFcId, CfLevelId, CfCoShName, CoPattern, CoYears, CoMediums, CoCate from Courses where CoStat='1' and EntryStat='1'";
        $ResCourse=fexecute($SqlCourse);
        while($GetCourse=farray_fetch($ResCourse))
        {
            extract($GetCourse);
            $Data=array(
                "SmbId"=>$CfCoId,
                "FacultyId"=>$CfFcId,
                "CourseCode"=>$CoCode,
                "CourseShortName"=>$CfCoShName,
                "CourseName"=>$CoName,
                "CourseLevel"=>$CfLevelId,
                "CoursePattern"=>$CoPattern,
                "CourseDuration"=>$CoYears,
                "CourseMediumId"=>$CoMediums,
                "CourseCategory"=>$CoCate
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='BranchMaster')
    {
        $SqlCodes="SELECT CdCode,CdDesc FROM `codes` where CdType='BrType'";
        $ResCodes=fexecute($SqlCodes);
        $ArrBrCodees=array();
        while($GetCodes=farray_fetch($ResCodes))
        {
            extract($GetCodes); $ArrBrCodees[$CdCode]=$CdDesc;
        }

        $SqlBranch="select CfBrId, branch_code, branch_name, CfCoId, IsActive,PBrId,pattern_code,pattern_name from branch where EntryStat='1'";
        $ResBranch=fexecute($SqlBranch);
        while($GetBranch=farray_fetch($ResBranch))
        {
            extract($GetBranch);
            if($PBrId=='0'){$EntryTyp=$ArrBrCodees[1];}else{$EntryTyp=$ArrBrCodees[2];}
            $Data=array(
                "SmbId"=>$CfBrId,
                "CourseId"=>$CfCoId,
                "BranchCode"=>$branch_code,
                "BranchName"=>$branch_name,
                "BranchStatus"=>$IsActive,
                "PatternCode"=>$pattern_code,
                "PatternName"=>$pattern_name,
                "BranchStatusDescription"=>$EntryTyp,
                "PatternBranchId"=>$PBrId );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='ExamMaster')
    {
        $SqlExam="select EmId, EmSrNo, EmCode, EmName, CfBrId from Exams where EntryStat='1'";
        $ResExam=fexecute($SqlExam);
        while($GetExam=farray_fetch($ResExam))
        {
            extract($GetExam);
            $Data=array(
                "SmbId"=>$EmId,
                "BranchId"=>$CfBrId,
                "ExamSrNo"=>$EmSrNo,
                "ExamCode"=>$EmCode,
                "ExamName"=>$EmName);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='SubjectMaster')
    {
        $SqlSubject="select EsEmId, EsId, EsCode, EsName, EsType, EsName, EsMaxMarks, EsPassMarks, EsCredit, CfIsLms, EsOmrCode from ExamSub where EsTYpe='S' and EntryStat='1'";
        $ResSubject=fexecute($SqlSubject);
        while($GetSubject=farray_fetch($ResSubject))
        {
            extract($GetSubject);
            $Data=array(
                "SmbId"=>$EsId,
                "ExamId"=>$EsEmId,
                "SubjectCode"=>$EsCode,
                "SubjectOmrCode"=>$EsOmrCode,
                "SubjectName"=>$EsName,
                "SubjectPassMarks"=>$EsPassMarks,
                "SubjectMaxMarks"=>$EsMaxMarks,
                "SubjectCredit"=>$EsCredit,
                "SubjectLms"=>$CfIsLms,
                "SubjectType"=>$EsType);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='SubjectPartMaster')
    {
        $SqlSubject="select EsEmId, EsId, EsPSubId, EsCode, EsName, EsType, EsThPr, EsName, EsMaxMarks, EsPassMarks, EsCredit, EsParent, CfIsLms from ExamSub where EsTYpe='E' and EntryStat='1'";
        $ResSubject=fexecute($SqlSubject);
        while($GetSubject=farray_fetch($ResSubject))
        {
            extract($GetSubject);
            $Data=array(
                "SmbId"=>$EsId,
                "ExamId"=>$EsEmId,
                "ParentId"=>$EsParent,
                "PartCode"=>$EsThPr,
                "PartName"=>$EsName,
                "PartPassMarks"=>$EsPassMarks,
                "PartMaxMarks"=>$EsMaxMarks,
                "PartCredit"=>$EsCredit,
                "PartType"=>$EsType);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='SubjectHeadMaster')
    {
        $SqlSubject="select EsEmId, EsId, EsPSubId, EsCode, EsName, EsType, EsThPr, EsName, EsMaxMarks, EsPassMarks, EsCredit, EsParent, CfIsLms from ExamSub where EsTYpe='H' and EntryStat='1'";
        $ResSubject=fexecute($SqlSubject);
        while($GetSubject=farray_fetch($ResSubject))
        {
            extract($GetSubject);
            $Data=array(
                "SmbId"=>$EsId,
                "ExamId"=>$EsEmId,
                "ParentId"=>$EsParent,
                "HeadCode"=>$EsThPr,
                "HeadName"=>$EsName,
                "HeadPassMarks"=>$EsPassMarks,
                "HeadMaxMarks"=>$EsMaxMarks,
                "HeadCredit"=>$EsCredit,
                "HeadType"=>$EsType);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='SubjectPaperMaster')
    {
        $SqlSubject="select EsEmId, EsId, EsPSubId, EsCode, EsName, EsType, EsThPr, EsName, EsMaxMarks, EsPassMarks, EsCredit, EsParent, CfIsLms from ExamSub where EsTYpe='P' and EntryStat='1'";
        $ResSubject=fexecute($SqlSubject);
        while($GetSubject=farray_fetch($ResSubject))
        {
            extract($GetSubject);
            $Data=array(
                "SmbId"=>$EsId,
                "ExamId"=>$EsEmId,
                "ParentId"=>$EsParent,
                "PaperCode"=>$EsThPr,
                "PaperName"=>$EsName,
                "PaperPassMarks"=>$EsPassMarks,
                "PaperMaxMarks"=>$EsMaxMarks,
                "PaperCredit"=>$EsCredit,
                "PaperType"=>$EsType);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='BulkStudent')
    {
        $SqlIcrRegnForms="select * from icrregnforms";
        $ResIcrRegnForms=fexecute($SqlIcrRegnForms);
        while($GetIcrRegnForms=farray_fetch($ResIcrRegnForms))
        {
        extract($GetIcrRegnForms);
        //$SqlQualDetails="select QualPasYr, QualMarkObt, QualMarkTot from CtStuQualification where UniqId='$Mobile' AND (QualLevel='HSC' or QualLevel='SSC') order by QualId desc limit 1";
        
        $StuProfFile=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' limit 1","StuProfFile");

        $SqlLoginId="select uname from CtLogin where login_id=(select StuLoginId from TabStuPersonal where StuUniqId='$uniq_id') limit 1";
        $ResLoginId=fexecute($SqlLoginId);
        while($GetLoginId=farray_fetch($ResLoginId))
        {
            $StuLoginId=$GetLoginId['uname'];
        }

        $SqlQualDetails="select StuQualPassYr, StuQualMarksObt, StuQualMarksTot from TabStuQualification where StuUniqId='$uniq_id' order by StuQualId desc limit 1";
        $ResQualDetails=fexecute($SqlQualDetails);
        $GetQualDetails=farray_fetch($ResQualDetails);
        extract($GetQualDetails);
        $SessionName=get_val("select SnYear from Sessions where  SnNo='$BatchNo' limit 1","SnYear");
        $CourseName=get_val("select CoName from Courses where  CfCoId='$CfCoId' limit 1","CoName");
        $CountryName=get_val("select CountryName from CtCountryMaster where  CountryId='$CountryP' limit 1","CountryName");
        $LangName=get_val("select LangName from LanguageMaster where  LangId='$LangId' limit 1","LangName");
        $MaritalName=get_val("select CdDesc from codes where  CdType='RL' and CdId='$Marital' limit 1","CdDesc");
        $DistrictName=get_val("select DsName from Districts where  CfDsId='$Addr2P' limit 1","DsName");
        $TehsilName=get_val("select TnName from Towns where  CfTnId='$Addr2P' limit 1","TnName");
        $EmName=get_val("select EmName from Exams where  EmId='$EmId' limit 1","EmName");
        $PhyHandTypNm=get_val("select PhyHandName from PhyHandMaster where  PhyHandId='$PhyHandTyp' limit 1","PhyHandName");
        $BldGrpName=get_val("select CdDesc from codes where  CdType='BLD_GRP' and CdId='$BldGrp' limit 1","CdDesc");
        $CfDomicileName=get_val("select CdDesc from codes where  CdType='DO' and CdCode='$CfDomicile' limit 1","CdDesc");
        $CasteName=get_val("select CatName from CtCatMaster where  CatId='$Caste' limit 1","CatName");
        $StateName=get_val("select StateName from CtState where  StateId='$CfState' limit 1","StateName");
        $Data=array(
            "CandidateID"=>$FormNo, 
            "UniqId"=>$uniq_id, 
            "PrnNo"=>$RgNo, 
            "AcademicYearId"=>$BatchNo,
            "AcademicYearName"=>$SessionName,
            "FirstName"=> $Name,
            "MiddleName"=>$Father,
            "MotherName"=>$Mother,
            "LastName"=>$CfLastName,
            "Sex"=>$Sex,
            "BloodGroupId"=>$BldGrp,
            "BloodGroupName"=>$BldGrpName,
            "CateegoryOfAdmissionType"=>$Cate,
            "CategoryId"=>$Caste,
            "CategoryName"=>$CasteName,
            "MotherTongueId"=>$LangId,
            "MotherTongueName"=>$LangName,
            "VotingId"=>$CfVoterId,
            "MaritalStatusId"=>$Marital,
            "MaritalStatusName"=>$MaritalName,
            "NationalityId"=>$Nation,
            "StateId"=>$CfState,
            "StateName"=>$StateName,
            "DomicileStateCode"=>$CfDomicile,
            "DomicileStateName"=>$CfDomicileName,
            "CountryId"=>$CountryP,
            "CountryName"=>$CountryName,
            "BirthDate"=>$BirthDate,
            "BirthPlace"=>$BirthPlace,
            "CollegeCode"=>$CgCode,
            "CollegeId"=>$CgId,
            "CourseId"=>$CfCoId,
            "CourseName"=>$CourseName,
            "ExamId"=>$EmId,
            "ExamName"=>$EmName,
            "Mobile"=>$Mobile,
            "EMail"=>$EMail,
            "LoginId"=>$StuLoginId,
            "StuProfFile"=>$StuProfFile,
            "Address_Permanent"=>$Addr1P,
            "District_Permanent"=>$DistrictName,
            "Tehsil_Permanent"=>$TehsilName,
            "CityVillageName_Permanent"=>$PlaceP,
            "PinCode_Permanent"=>$PinP,
            "PhysicalHandicapTypeId"=>$PhyHandTyp,
            "PhysicalHandicapTypeName"=>$PhyHandTypNm,
            "SocialReservations"=>$CfSpclRes,
            "QualificationPassingYear"=>$StuQualPassYr,
            "QualificationMarksObtained"=>$StuQualMarksObt,
            "QualificationMarksTotal"=>$StuQualMarksTot);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='PrnBasedStudent')
    {
        $SqlIcrRegnForms="select * from icrregnforms  where RgNo='$PrnNo' limit 1";
        $ResIcrRegnForms=fexecute($SqlIcrRegnForms);
        while($GetIcrRegnForms=farray_fetch($ResIcrRegnForms))
        {
        extract($GetIcrRegnForms);

        $SqlLoginId="select uname from CtLogin where login_id=(select StuLoginId from TabStuPersonal where StuUniqId='$uniq_id') limit 1";
        $ResLoginId=fexecute($SqlLoginId);
        while($GetLoginId=farray_fetch($ResLoginId))
        {
            $StuLoginId=$GetLoginId['uname'];
        }

        $StuProfFile=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' limit 1","StuProfFile");

       // $SqlQualDetails="select QualPasYr, QualMarkObt, QualMarkTot from CtStuQualification where UniqId='$Mobile' AND (QualLevel='HSC' or QualLevel='SSC') order by QualId desc limit 1";
        $SqlQualDetails="select StuQualPassYr, StuQualMarksObt, StuQualMarksTot from TabStuQualification where StuUniqId='$uniq_id'  order by StuQualId desc limit 1";
        $ResQualDetails=fexecute($SqlQualDetails);
        $GetQualDetails=farray_fetch($ResQualDetails);
        extract($GetQualDetails);
        $SessionName=get_val("select SnYear from Sessions where  SnNo='$BatchNo' limit 1","SnYear");
        $CourseName=get_val("select CoName from Courses where  CfCoId='$CfCoId' limit 1","CoName");
        $CountryName=get_val("select CountryName from CtCountryMaster where  CountryId='$CountryP' limit 1","CountryName");
        $LangName=get_val("select LangName from LanguageMaster where  LangId='$LangId' limit 1","LangName");
        $MaritalName=get_val("select CdDesc from codes where  CdType='RL' and CdId='$Marital' limit 1","CdDesc");
        $DistrictName=get_val("select DsName from Districts where  CfDsId='$Addr2P' limit 1","DsName");
        $TehsilName=get_val("select TnName from Towns where  CfTnId='$Addr2P' limit 1","TnName");
        $EmName=get_val("select EmName from Exams where  EmId='$EmId' limit 1","EmName");
        $PhyHandTypNm=get_val("select PhyHandName from PhyHandMaster where  PhyHandId='$PhyHandTyp' limit 1","PhyHandName");
        $BldGrpName=get_val("select CdDesc from codes where  CdType='BLD_GRP' and CdId='$BldGrp' limit 1","CdDesc");
        $CfDomicileName=get_val("select CdDesc from codes where  CdType='DO' and CdCode='$CfDomicile' limit 1","CdDesc");
        $CasteName=get_val("select CatName from CtCatMaster where  CatId='$Caste' limit 1","CatName");
        $StateName=get_val("select StateName from CtState where  StateId='$CfState' limit 1","StateName");
        $Data=array(
            "CandidateID"=>$FormNo, 
            "UniqId"=>$uniq_id, 
            "PrnNo"=>$RgNo, 
            "AcademicYearId"=>$BatchNo,
            "AcademicYearName"=>$SessionName,
            "FirstName"=> $Name,
            "MiddleName"=>$Father,
            "MotherName"=>$Mother,
            "LastName"=>$CfLastName,
            "Sex"=>$Sex,
            "BloodGroupId"=>$BldGrp,
            "BloodGroupName"=>$BldGrpName,
            "CateegoryOfAdmissionType"=>$Cate,
            "CategoryId"=>$Caste,
            "CategoryName"=>$CasteName,
            "MotherTongueId"=>$LangId,
            "MotherTongueName"=>$LangName,
            "VotingId"=>$CfVoterId,
            "MaritalStatusId"=>$Marital,
            "MaritalStatusName"=>$MaritalName,
            "NationalityId"=>$Nation,
            "StateId"=>$CfState,
            "StateName"=>$StateName,
            "DomicileStateCode"=>$CfDomicile,
            "DomicileStateName"=>$CfDomicileName,
            "CountryId"=>$CountryP,
            "CountryName"=>$CountryName,
            "BirthDate"=>$BirthDate,
            "BirthPlace"=>$BirthPlace,
            "CollegeCode"=>$CgCode,
            "CollegeId"=>$CgId,
            "CourseId"=>$CfCoId,
            "CourseName"=>$CourseName,
            "ExamId"=>$EmId,
            "ExamName"=>$EmName,
            "Mobile"=>$Mobile,
            "EMail"=>$EMail,
            "LoginId"=>$StuLoginId,
            "StuProfFile"=>$StuProfFile,
            "Address_Permanent"=>$Addr1P,
            "District_Permanent"=>$DistrictName,
            "Tehsil_Permanent"=>$TehsilName,
            "CityVillageName_Permanent"=>$PlaceP,
            "PinCode_Permanent"=>$PinP,
            "PhysicalHandicapTypeId"=>$PhyHandTyp,
            "PhysicalHandicapTypeName"=>$PhyHandTypNm,
            "SocialReservations"=>$CfSpclRes,
            "QualificationPassingYear"=>$StuQualPassYr,
            "QualificationMarksObtained"=>$StuQualMarksObt,
            "QualificationMarksTotal"=>$StuQualMarksTot);
            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='LoginIdBasedStudent')
    {
        $StuLoginId=$GetLoginId=get_val("select login_id from CtLogin where uname='$LoginId' and role_id='R25' limit 1","login_id");
        if($StuLoginId=='')
        {
            echo "Invalid Login Id";
            die();
        }
        $StuUniqId=get_val("select StuUniqId from TabStuPersonal where StuLoginId='$GetLoginId' limit 1","StuUniqId");

        $StuProfFile=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' limit 1","StuProfFile");
        
        $SqlIcrRegnForms="select * from icrregnforms  where uniq_id='$StuUniqId' limit 1";
        $ResIcrRegnForms=fexecute($SqlIcrRegnForms);
        while($GetIcrRegnForms=farray_fetch($ResIcrRegnForms))
        {
        extract($GetIcrRegnForms);

        // $SqlLoginId="select uname from CtLogin where login_id=(select StuLoginId from TabStuPersonal where StuUniqId='$uniq_id') limit 1";
        // $ResLoginId=fexecute($SqlLoginId);
        // while($GetLoginId=farray_fetch($ResLoginId))
        // {
        //     $StuLoginId=$GetLoginId['uname'];
        // }
        
       // $SqlQualDetails="select QualPasYr, QualMarkObt, QualMarkTot from CtStuQualification where UniqId='$Mobile' AND (QualLevel='HSC' or QualLevel='SSC') order by QualId desc limit 1";
        $SqlQualDetails="select StuQualPassYr, StuQualMarksObt, StuQualMarksTot from TabStuQualification where StuUniqId='$uniq_id' and StuStat='1' and EntryStat='E'  order by StuQualId desc limit 1";
        $ResQualDetails=fexecute($SqlQualDetails);
        $GetQualDetails=farray_fetch($ResQualDetails);
        extract($GetQualDetails);
        $SessionName=get_val("select SnYear from Sessions where  SnNo='$BatchNo' limit 1","SnYear");
        $CourseName=get_val("select CoName from Courses where  CfCoId='$CfCoId' limit 1","CoName");
        $CountryName=get_val("select CountryName from CtCountryMaster where  CountryId='$CountryP' limit 1","CountryName");
        $LangName=get_val("select LangName from LanguageMaster where  LangId='$LangId' limit 1","LangName");
        $MaritalName=get_val("select CdDesc from codes where  CdType='RL' and CdId='$Marital' limit 1","CdDesc");
        $DistrictName=get_val("select DsName from Districts where  CfDsId='$Addr2P' limit 1","DsName");
        $TehsilName=get_val("select TnName from Towns where  CfTnId='$Addr2P' limit 1","TnName");
        $EmName=get_val("select EmName from Exams where  EmId='$EmId' limit 1","EmName");
        $PhyHandTypNm=get_val("select PhyHandName from PhyHandMaster where  PhyHandId='$PhyHandTyp' limit 1","PhyHandName");
        $BldGrpName=get_val("select CdDesc from codes where  CdType='BLD_GRP' and CdId='$BldGrp' limit 1","CdDesc");
        $CfDomicileName=get_val("select CdDesc from codes where  CdType='DO' and CdCode='$CfDomicile' limit 1","CdDesc");
        $CasteName=get_val("select CatName from CtCatMaster where  CatId='$Caste' limit 1","CatName");
        $StateName=get_val("select StateName from CtState where  StateId='$CfState' limit 1","StateName");
        $Data=array(
            "CandidateID"=>$FormNo, 
            "UniqId"=>$uniq_id, 
            "PrnNo"=>$RgNo, 
            "AcademicYearId"=>$BatchNo,
            "AcademicYearName"=>$SessionName,
            "FirstName"=> $Name,
            "MiddleName"=>$Father,
            "MotherName"=>$Mother,
            "LastName"=>$CfLastName,
            "Sex"=>$Sex,
            "BloodGroupId"=>$BldGrp,
            "BloodGroupName"=>$BldGrpName,
            "CateegoryOfAdmissionType"=>$Cate,
            "CategoryId"=>$Caste,
            "CategoryName"=>$CasteName,
            "MotherTongueId"=>$LangId,
            "MotherTongueName"=>$LangName,
            "VotingId"=>$CfVoterId,
            "MaritalStatusId"=>$Marital,
            "MaritalStatusName"=>$MaritalName,
            "NationalityId"=>$Nation,
            "StateId"=>$CfState,
            "StateName"=>$StateName,
            "DomicileStateCode"=>$CfDomicile,
            "DomicileStateName"=>$CfDomicileName,
            "CountryId"=>$CountryP,
            "CountryName"=>$CountryName,
            "BirthDate"=>$BirthDate,
            "BirthPlace"=>$BirthPlace,
            "CollegeCode"=>$CgCode,
            "CollegeId"=>$CgId,
            "CourseId"=>$CfCoId,
            "CourseName"=>$CourseName,
            "ExamId"=>$EmId,
            "ExamName"=>$EmName,
            "Mobile"=>$Mobile,
            "EMail"=>$EMail,
            "LoginId"=>$LoginId,
            "StuProfFile"=>$StuProfFile,
            "Address_Permanent"=>$Addr1P,
            "District_Permanent"=>$DistrictName,
            "Tehsil_Permanent"=>$TehsilName,
            "CityVillageName_Permanent"=>$PlaceP,
            "PinCode_Permanent"=>$PinP,
            "PhysicalHandicapTypeId"=>$PhyHandTyp,
            "PhysicalHandicapTypeName"=>$PhyHandTypNm,
            "SocialReservations"=>$CfSpclRes,
            "QualificationPassingYear"=>$StuQualPassYr,
            "QualificationMarksObtained"=>$StuQualMarksObt,
            "QualificationMarksTotal"=>$StuQualMarksTot);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='StudentWiseSubject')
    {
        $SqlExamForm="select * from ExamForms where EfRollNo!='' and EntryFlag='E' order by EfRollNo";
        $ResExamForm=fexecute($SqlExamForm);
        while($GetExamForm=farray_fetch($ResExamForm))
        {
            extract($GetExamForm);
            $CourseId=get_val("select CfCoId from Exams where EmId='$EfEmId' limit 1","CfCoId");
            $BranchId=get_val("select CfBrId from Exams where EmId='$EfEmId' limit 1","CfBrId");
            $Data=array(
                "SmbId"=>$EfId,
                "AcademicYearId"=>$SnNo,
                "ExaminationSessionId"=>$ExmId,
                "CollegeId"=>$EfCgId,
                "CourseId"=>$CourseId,
                "BranchId"=>$BranchId,
                "ExamId"=>$EfEmId,
                "CandidateID"=>$EfFormNo,
                "PrnNo"=>$EfRgId,
                "RollNo"=>$EfRollNo,
                "AdmEsId"=>$EfAprEsId);

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='AlumniStudent')
    {
        $SqlExamForms="select * from ExamForms where EfResult='P' and EntryFlag='E'";
        $ResExamForms=fexecute($SqlExamForms);
        while($GetExamForms=farray_fetch($ResExamForms))
        {
            extract($GetExamForms);
            $Data=array(
                "SmbId"=>$EfId,
                "AcademicYearId"=>$SnNo,
                "ExaminationSessionId"=>$ExmId,
                "CollegeId"=>$EfCgId,
                "ExamId"=>$EfEmId,
                "CandidateID"=>$EfFormNo,
                "PrnNo"=>$EfRgId,
                "TotalMarks"=>$EfMaxMark,
                "ObtainedMarks"=>$EfObtMarks,
                "Precentage"=>$EfPC,
                "TotalCredits"=>$EfCredits,
                "TotalSgpi"=>$EfSGPI,
                "TotalCgpa"=>$EfCGPA,
                "ResultDate"=>$CurrentDate
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='ExamTimeTable')
    {
        $SqlExmTimeTbl="select * from CtExmTimeMaster where EntryFlag='E'";
        $ResExmTimeTbl=fexecute($SqlExmTimeTbl);
        while($GetExmTimeTbl=farray_fetch($ResExmTimeTbl))
        {
            extract($GetExmTimeTbl);
            $CourseId=get_val("select CfCoId from Exams where EmId='$EmId' limit 1","CfCoId");
            $Data=array(
                "SmbId"=>$ExmTimeId,
                "AcademicYearId"=>$SnNo,
                "ExaminationSessionId"=>$ExmId,
                "ExaminationSessionName"=>get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' limit 1","ExmFullName"),
                "CourseId"=>$CourseId,
                "ExamId"=>$EmId,
                "MainSubjectId"=>$EsId,
                "ChildSubjectId"=>$ChildEsId,
                "ExamDate"=>$ExmDate,
                "ExmFrmTime"=>$ExmFrmTime,
                "ExmToTime"=>$ExmToTime,
            );

            $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='ExamCenter')
    {
        $SqlDistEmId="select Distinct(EfCent) from ExamForms where EntryFlag='E'";
        $ResDistEmId=fexecute($SqlDistEmId);
        while($GetDistEmId=farray_fetch($ResDistEmId))
        {
            extract($GetDistEmId);
            $SqlExams="select distinct(EfEmId) from ExamForms where EfCent='$EfCent' and EntryFlag='E'";
            $ResExams=fexecute($SqlExams);
            while($GetExams=farray_fetch($ResExams))
            {
                extract($GetExams);
                $ArrOfEmIdss[]=$EfEmId;
                $ArrOfCenter[]=$EfCent;
            }
        }

        foreach($ArrOfEmIdss as $EmIdIndex => $SingleEmId)
        {
            $SingleCentId=$ArrOfCenter[$EmIdIndex];
            $CourseId=get_val("select CfCoId from Exams where EmId='$SingleEmId' limit 1","CfCoId");
            $SqlQpExamDetails="select EfAprEsId, ExmId, SnNo, EfCent from ExamForms where EfEmId='$SingleEmId' and EfCent='$SingleCentId' and EfCate='R' and EntryFlag='E' limit 1";
            $ResQpExamDetails=fexecute($SqlQpExamDetails);
            $GetQpExamDetails=farray_fetch($ResQpExamDetails);
            extract($GetQpExamDetails);
            $ArrOfSubjects=array_filter(explode("|",$EfAprEsId));

            foreach($ArrOfSubjects as $SubjectIndex => $SingleSubject)
            {
                $Data=array(
                    "AcademicYearId"=>$SnNo,
                    "ExaminationSessionId"=>$ExmId,
                    "CenterId"=>$SingleCentId,
                    "CourseId"=>$CourseId,
                    "ExamId"=>$SingleEmId,
                    "SubjectId"=>$SingleSubject
                );
    
                $ArrayOfData[]=$Data;
            }
        }
    }
    elseif($RequestFor=='TheoryCenter') 
    {
        $SqlThCent="select * from CtAssiColgThEx where EntryStat='1' and Centre_type='TH'";
        $ResThCent=fexecute($SqlThCent);
        while ($DataThCent=farray_fetch($ResThCent)) 
        {
            extract($DataThCent);
            $CgCode=get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
            $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
                $Data=array(
                    "SmbId"=>$id,
                    "DivisionId"=>$Div_id,
                    "DistrictId"=>$Dis_id,
                    "AcademicYearId"=>$SnNo,
                    "ExmId"=>$ExmId,
                    "CenterCode"=>$CgCode,
                    "CenterName"=>$CgName,
                    "CentrId"=>$CgId,
                    "CentreNo"=>$th_sr_no,
                    "CenterSession"=>$CenterSession,
                    "CenterCapacity"=>$IntekCp
                );
    
                $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='TeacherData') 
    {
    	if ($PART=='1' and $PART!='') 
    	{
    		$WherCond="Limit 1, 50";
    	}
    	elseif ($PART=='2' and $PART!='') 
    	{
    		$WherCond="Limit 10000, 20000";
    	}
    	elseif ($PART=='3' and $PART!='') 
    	{
    		$WherCond="Limit 20000, 30000";
    	}
    	elseif ($PART=='4' and $PART!='') 
    	{
    		$WherCond="Limit 30000, 44000";
    	}
        $SqlTecher="select TId,TeacherId,FullName,MiddleName,LastName,Mobile,EmailId,Dob,CgId from TeacherProfile $WherCond";
        $ResTeacher=fexecute($SqlTecher);
        while ($DataTeacher=farray_fetch($ResTeacher)) 
        {
            extract($DataTeacher);
            $CgCode=get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
            $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
            $TeacherDesig="SELECT DesigId,DtOfJoin FROM `TeacherAcadDesig` where TeacherId='$TeacherId'";
            $ResTDesig=fexecute($TeacherDesig);unset($DesigName);unset($UgArrOfCurDesig);unset($UgArrOfCurDtOfJoin);unset($PgArrOfCurDesig);unset($PgArrOfCurDtOfJoin);
            while ($DataTDesig=farray_fetch($ResTDesig)) 
            {
                extract($DataTDesig);
                $DesigName[]=get_val("select DesName from CtDesigMaster where DesId='$DesigId' ","DesName");
                if ($LevelId==2) 
                {
                    $UgArrOfCurDesig[]=$DesigId;
                    $UgArrOfCurDtOfJoin[]=$DtOfJoin;
                }
                elseif ($LevelId==3) 
                {
                    $PgArrOfCurDesig[]=$DesigId;
                    $PgArrOfCurDtOfJoin[]=$DtOfJoin;
                }

            }
            $SqlTeacherAcad="SELECT CrntPost,AcadCourse,AcadDeptLvl,CurrAcadTeachSub,AppointStat,ApprovTill,ApprovStat FROM `TeacherAcad` where TeacherId='$TeacherId' limit 1";
            $ResTeacherAcad=fexecute($SqlTeacherAcad);
            $DataTeacherAcad=farray_fetch($ResTeacherAcad);
            extract($DataTeacherAcad);
            $PostHeald=get_val("SELECT PostName FROM `CtPostMaster` where PostId='$CrntPost' limit 1","PostName");
            $CourseLevel=get_val("SELECT LevelDesc FROM `CtCourseLevel` where LevelId='$AcadDeptLvl' and EntryStat='E' limit 1","LevelDesc");
            $CtAcadSubName=get_val("SELECT EsName FROM `CtAcadSub` where Id='$CurrAcadTeachSub' and EntryStat='1'","EsName");
            $AcadAppointmentType=get_val("SELECT AptName FROM `CtAppointMaster` where AptId='$AppointStat' limit 1","AptName");
            $ArrOFTillDate=['1','6','15','16'];
            $SqlTExp="SELECT ExpSub,ExpDesig,ExpIsAppr,ExpAppoint,ExpTill FROM `TeacherExp` WHERE `TeacherId` ='$TeacherId' and ExpLvl='2'";
            $ResTExp=fexecute($SqlTExp);unset($UgArrOfSubAcadName);unset($UgArrOfSubAcadCode);unset($UgArrExpDEsigF);unset($UgArrExpType);unset($UGArr_EExpAppoint);unset($UGArrOfTilldates);
            while ($DataTExp=farray_fetch($ResTExp)) 
            {
                extract($DataTExp);
                $AcadSubSql="SELECT EsCode,EsName,CoCode,CfCoId  FROM `CtAcadSub` WHERE `Id` = '$ExpSub' and EntryStat='1'";
                $AcadSubRes=fexecute($AcadSubSql);
                $AcadSubDAta=farray_fetch($AcadSubRes);
                extract($AcadSubDAta);
                $UgArrOfSubAcadName[]=$EsCode." - ".$EsName;
                $ExpcoName=get_val("SELECT CoName FROM `Courses` where CfCoId='$CfCoId' and EntryStat='1'","CoName");
                $UgArrOfCoCode[]=$CoCode." - ".$ExpcoName;
                $UgArrExpDEsigF[]=$ExpDesig;
                $UgArrExpType[]=$ExpIsAppr;
                $UGArr_EExpAppoint[]=$AcadAppointmentType=get_val("SELECT AptName FROM `CtAppointMaster` where AptId='$ExpAppoint' limit 1","AptName");
                if (in_array($ExpAppoint, $ArrOFTillDate)) 
                {
                    $UGArrOfTilldates[]=$ExpTill;
                }

            }
            $UgArrExpLvlF=['2'];
            $UgTotalExp = CalculateExperience($TeacherId,$UgArrExpLvlF,$UgArrExpDEsigF,$UgArrExpType,$UgArrOfCurDesig,$UgArrOfCurDtOfJoin,$A);

            $SqlTExpPG="SELECT ExpSub,ExpDesig,ExpIsAppr,ExpAppoint,ExpTill FROM `TeacherExp` WHERE `TeacherId` ='$TeacherId' and ExpLvl='3'";
            $ResTExpPG=fexecute($SqlTExpPG);unset($PgArrOfSubAcadName);unset($PgArrOfCoCode);unset($PgArrExpDEsigF);unset($PgArrExpType);unset($Arr_EExpAppoint);unset($ArrOfTilldates);
            
            while ($DataTExpPG=farray_fetch($ResTExpPG)) 
            {
                extract($DataTExpPG);
                $AcadSubSqlPG="SELECT EsCode,EsName,CoCode,CfCoId  FROM `CtAcadSub` WHERE `Id` = '$ExpSub' and EntryStat='1'";
                $AcadSubResPG=fexecute($AcadSubSqlPG);
                $AcadSubDAtaPG=farray_fetch($AcadSubResPG);
                extract($AcadSubDAtaPG);
                $PgArrOfSubAcadName[]=$EsCode." - ".$EsName;
                $ExpcoNamepg=get_val("SELECT CoName FROM `Courses` where CfCoId='$CfCoId' and EntryStat='1'","CoName");
                $PgArrOfCoCode[]=$CoCode." - ".$ExpcoNamepg;
                $PgArrExpDEsigF[]=$ExpDesig;
                $PgArrExpType[]=$ExpIsAppr;
                $Arr_EExpAppoint[]=$AcadAppointmentType=get_val("SELECT AptName FROM `CtAppointMaster` where AptId='$ExpAppoint' limit 1","AptName");
                if (in_array($ExpAppoint, $ArrOFTillDate)) 
                {
                    $ArrOfTilldates[]=$ExpTill;
                }
            }
            $PgArrExpLvlF=['3'];
            $PgTotalExp = CalculateExperience($TeacherId,$PgArrExpLvlF,$PgArrExpDEsigF,$PgArrExpType,$PgArrOfCurDesig,$PgArrOfCurDtOfJoin,$A);

            if ($ApprovStat==1) {$ApStat="University Approved";}elseif($ApprovStat=='2'){$ApStat="NON University";}elseif($ApprovStat==3){$ApStat="Deemed / University";}elseif($ApprovStat==4){$ApStat="Experience Validated";}elseif($ApprovStat==0){$ApStat="NOT Approved";}

            $SqlCourses="SELECT CoCode,CoName FROM `Courses` where CfCoId='$AcadCourse' and EntryStat='1'";
            $ResCourses=fexecute($SqlCourses);
            $DataCourses=farray_fetch($ResCourses);
            extract($DataCourses);
        
            $TeacherName=$FullName." ".$MiddleName." ".$LastName;
                $Data=array(
                    "AutoId"=>$TId,
                    "TeacherName"=>$TeacherName,
                    "Mobile"=>$Mobile,
                    "Email"=>$EmailId,
                    "Date_Of_Birth"=>$Dob,
                    "CollegeCode"=>$CgCode,
                    "CollegeName"=>$CgName,
                    "Designation"=>$DesigName,
                    "PostHeald"=>$PostHeald,
                    "Academic Course Level "=>$CourseLevel,
                    "Academic Course Code - Name"=>$CoCode." - ".$CoName,
                    "Academic Subject "=>$CtAcadSubName,
                    "Academic Type Of Appointment"=>$AcadAppointmentType,
                    "Academic Approval Till Date"=>$ApprovTill,
                    "Academic University Approval Status"=>$ApStat,
                    "UG Course Code - Name"=>$UgArrOfCoCode,
                    "UG Teaching Subject - Code"=>$UgArrOfSubAcadName,
                    "UG Total Teaching Experience"=>$UgTotalExp,
                    "UG Appointment Type"=>$UGArr_EExpAppoint,
                    "UG Approval Given Till Date (if temporary)"=>$UGArrOfTilldates,
                    "PG Course Code - Name"=>$PgArrOfCoCode,
                    "PG Teaching Subject - Code"=>$PgArrOfSubAcadName,
                    "PG Total Teaching Experience"=>$PgTotalExp,
                    "PG Teacher Recognition Status (Recognized / Not Recognized)"=>'',
                    "PG Appointment Type"=>$Arr_EExpAppoint,
                    "PG Approval Given Till Date (if temporary)"=>$ArrOfTilldates
                );
    
                $ArrayOfData[]=$Data;
        }
    }
    elseif($RequestFor=='ExamStudentData')
    {
        $ExmId=$getCustomHeader['EXMID'];
        $SqlHallTktProEmId="select distinct(EmId) from CtExmWrkFlwTrack where ExmId='$ExmId'";
        $ResHallTktProEmId=fexecute($SqlHallTktProEmId);
        while($GetHallTktProEmId=farray_fetch($ResHallTktProEmId))
        {
            extract($GetHallTktProEmId);
            $ArrOfEmId[]=$EmId;
        }

        $SnNo=get_val("select SnNo from CtDefExam where ExmId='$ExmId' limit 1","SnNo");
        
        foreach($ArrOfEmId as $SingleEmId)
        {
            $EmId=$SingleEmId;
            $SqlExamSub="select EsId, EsMaxMarks, EsPassMarks from ExamSub where EsEmId='$SingleEmId' and CfIsAns='1' and EntryStat='1'";
            $ResExamSub=fexecute($SqlExamSub);
            while($GetExamSub=farray_fetch($ResExamSub))
            {
                extract($GetExamSub);
                $ChildEsId=GetChildEsId($EsId);
                $ArrChildEsId=array_filter(array_unique(explode("|",$ChildEsId)));
                $sel_subject=$ArrChildEsId[1];
                $ChildEsName="|".implode("|",GetHeaderName($ChildEsId,'0','1'))."|";
               

                $GetInsStuMarksParentId=GetInsStuMarksParentId($SnNo, $ExmId, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
                //$GetPlTemplate=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$ChildEsId' and EmId='$EmId' limit 1","ChkAppId");
                $SqlBarcodeSheet="select b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b where  a.ExmId='$ExmId' and b.ExmId='$ExmId' and a.WrkFlwId='5' and b.EfAprEsId like '%|$sel_subject|%' and a.ElgStat=1 and a.AfId=b.AfId order by b.EfRollNo";
                $ResBarcodeSheet=fexecute($SqlBarcodeSheet);
                while($GetBarcodeSheet=farray_fetch($ResBarcodeSheet))
                {
                    extract($GetBarcodeSheet);
                    $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' limit 1";
                    $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                    $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                    $StudName=$DataQueryicrregnforms['FullName'];
                    $CfIsProv=$DataQueryicrregnforms['CfIsProv'];

                    $Key=encode('0', $GetInsStuMarksParentId, $EfFormNo, '1');

                    $Data=array(
                        "ExmId"=>$SingleEmId,
                        "EmId"=>$SingleEmId,
                        "SubjectId"=>$sel_subject,
                        "ChildEsId"=>$ChildEsId,
                        "ChildEsName"=>$ChildEsName,
                        "StudentName"=>$StudName,
                        "PrNo"=>$EfRgId,
                        "RollNo"=>$EfRollNo,
                        "Barcode"=>$Key,
                        "MaxMarks"=>$EsMaxMarks,
                        "MinMarks"=>$EsPassMarks
                        );
                    $ArrayOfData[]=$Data;
                }
            }
        }
    }
    elseif($RequestFor=='PaymentDetailsApi')
    {
        if($StuAppNo=="")
        {
            $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"Invalid Request"
            ); 
            $ArrayOfData[]=$Data;
            $RequestFor="Please Enter StuAppNo"; 
        }
        elseif($Module=="")
        {
            $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"Invalid Request"
            ); 
            $ArrayOfData[]=$Data;
            $RequestFor="Please Enter Module Code as AF : Admission Form Fees,EF : Examination Form Fees,RF : Revaluation Form Fees,CET : Entrance Based Admission Fees,MA : Merit Based Admission Fees,TC : Transfer Certificate Fees,LC : Leaving Certificate Fees,MC : Migration Certificate Fees";
        }
        else
        {
            $TabPersonalSql = "SELECT StuId from TabStuPersonal where StuAppNo='$StuAppNo' and StuStat='1' limit 1"; 
            $TabPersonalRes = fexecute($TabPersonalSql);
            $TabPersonalRow = farray_fetch($TabPersonalRes);
            $StuId = $TabPersonalRow['StuId'];
            
            $PaymentDetailSql = "SELECT * from PaymentResponse where Module='$Module' and StuId='$StuId' and PaymentStat='1'";
            $PaymentDetailRes = fexecute($PaymentDetailSql);
            $NumOfRows = mysqli_num_rows($PaymentDetailRes);

            if($NumOfRows>0)
            {
                while($PaymentDetailRow = farray_fetch($PaymentDetailRes))
                {
                    extract($PaymentDetailRow);

                    $Data = array('StuAppNo' => $StuAppNo, 
                       'PaymentId'=>$PaymentId,
                        'Module'=>$Module,
                        'SnNo'=>$SnNo,
                        'ExmId'=>$ExmId,
                        'EmId'=>$EmId,
                        'ShId'=>$ShId,
                        'UniqId'=>$UniqId,
                        'RgNo'=>$RgNo,
                        'StuCate'=>$StuCate,
                        'EsId'=>$EsId,
                        'StuId'=>$StuId,
                        'PaymentReconcileStat'=>$PaymentReconcileStat,
                        'PaymentReconcileBy'=>$PaymentReconcileBy,
                        'PaymentReconcileTime'=>$PaymentReconcileTime,
                        'PaymentBillNo'=>$PaymentBillNo,
                        'PaymentOrdId'=>$PaymentOrdId,
                        'PaymentAmnt'=>$PaymentAmnt,
                        'PaymentTotAmnt'=>$PaymentTotAmnt,
                        'PaymentPortalFee'=>$PaymentPortalFee,
                        'PaymentUniqueNo'=>$PaymentUniqueNo,
                        'PaymentCrncy'=>$PaymentCrncy,
                        'PaymentDate'=>$PaymentDate,
                        'PaymentRefId'=>$PaymentRefId,
                        'PaymentTxnId'=>$PaymentTxnId,
                        'PaymentTxnNo'=>$PaymentTxnNo,
                        'PaymentResCode'=>$PaymentResCode,
                        'PaymentType'=>$PaymentType,
                        'PaymentMode'=>$PaymentMode,
                        'PaymentStat'=>$PaymentStat,
                        'PaymentMsg'=>$PaymentMsg,
                        'PaymentRcpt'=>$PaymentRcpt,
                        'PaymentServiceId'=>$PaymentServiceId,
                        'PaymentServiceName'=>$PaymentServiceName,
                        'PaymentTime'=>$PaymentTime,
                        'PaymentBy'=>$PaymentBy,
                        'CoId'=>$CoId,
                        'CgId'=>$CgId,
                        'MeritListNo'=>$MeritListNo,
                        'Msg'=>$Msg,
                        'InitiateTime'=>$InitiateTime,
                        'BankTranNo'=>$BankTranNo
                    );
                $ArrayOfData[]=$Data;
                }
            }
            else
            {
                $Data=array(
                    "Error Code"=>"400",
                    "Error Type"=>"Data Not Found"
                );
                $ArrayOfData[]=$Data;
                $RequestFor="Payment Details Doesn't Exist";
            }
        }
    }
	elseif($RequestFor=='AdmissionData')
    {
		if($AcademicYearId=='')
		{
			echo "Please Provide AcademiYearId In Request Parameters. Call API --> SessionMaster. SmbId Parameter Indicates AcademiYearId.";
			exit();
		}
	
        $SqlAdmissionForm="select a.AfId, a.CgId, a.CfCoId, a.CfBrId, a.EmId, a.FormNo, a.RgNo, b.Name, b.Father, b.Mother, b.Sex, b.BirthDate, b.Mobile, b.EMail from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$AcademicYearId'";
		$ResAdmissionForm=fexecute($SqlAdmissionForm);
		while($GetAdmissionForm=farray_fetch($ResAdmissionForm))
		{
			extract($GetAdmissionForm);
			
			if($ArrOfCourses[$CfCoId]=='')
			{
				$SqlCourseMaster="select CoName, CoCode from Courses where CfCoId='$CfCoId' limit 1";
				$ResCourseMaster=fexecute($SqlCourseMaster);
				$GetCourseMaster=farray_fetch($ResCourseMaster);
				extract($GetCourseMaster);
				$ArrOfCourseName[$CfCoId]=$CoName;
				$ArrOfCourseCode[$CfCoId]=$CoCode;
			}
			
			if($ArrOfBranch[$CfBrId]=='')
			{
				$SqlBranchMaster="select branch_code, branch_name, pattern_code, pattern_name from branch where CfBrId='$CfBrId' limit 1";
				$ResBranchMaster=fexecute($SqlBranchMaster);
				$GetBranchMaster=farray_fetch($ResBranchMaster);
				extract($GetBranchMaster);
				$ArrOfBranchCode[$CfBrId]=$branch_code;
				$ArrOfBranchName[$CfBrId]=$branch_name;
				$ArrOfPatternCode[$CfBrId]=$pattern_code;
				$ArrOfPatternName[$CfBrId]=$pattern_name;
			}
			
			if($ArrOfExams[$EmId]=='')
			{
				$SqlExamMaster="select EmCode, EmName from Exams where EmId='$EmId' limit 1";
				$ResExamMaster=fexecute($SqlExamMaster);
				$GetExamMaster=farray_fetch($ResExamMaster);
				extract($GetExamMaster);
				$ArrOfExamCode[$EmId]=$EmCode;
				$ArrOfExamName[$EmId]=$EmName;
			}
			
			if($ArrOfCollege[$CgId]=='')
			{
				$SqlCollegeMaster="select CgName, CgCode from Colleges where CgId='$CgId' limit 1";
				$ResCollegeMaster=fexecute($SqlCollegeMaster);
				$GetCollegeMaster=farray_fetch($ResCollegeMaster);
				extract($GetCollegeMaster);
				$ArrOfCollegeName[$CgId]=$CgName;
				$ArrOfCollegeCode[$CgId]=$CgCode;
			}
			
			$Data=array(
				"Prn_No"=>$RgNo,
				"Icr_Form_No"=>$FormNo,
				"Admission_Form_Id"=>$AfId,
				"Candidate_Name"=>$Name,
				"Father_Name"=>$Father,
				"Mother_Name"=>$Mother,
				"Gender"=>$Sex,
				"Date_Of_Birth"=>$BirthDate,
				"Mobile_No"=>$Mobile,
				"Email_Id"=>$EMail,
				"College_Id"=>$CgId,
				"College_Code"=>$ArrOfCollegeCode[$CgId],
				"College_Name"=>$ArrOfCollegeName[$CgId],
				"Course_Id"=>$CfCoId,
				"Course_Code"=>$ArrOfCourseCode[$CfCoId],
				"Course_Name"=>$ArrOfCourseName[$CfCoId],
				"Branch_Id"=>$CfBrId,
				"Branch_Code"=>$ArrOfBranchCode[$CfBrId],
				"Branch_Name"=>$ArrOfBranchName[$CfBrId],
				"Pattern_Code"=>$ArrOfPatternCode[$CfBrId],
				"Pattern_Name"=>$ArrOfPatternName[$CfBrId],
				"Exam_Id"=>$EmId,
				"Exam_Code"=>$ArrOfExamCode[$EmId],
				"Exam_Name"=>$ArrOfExamName[$EmId],
				);
			$ArrayOfData[]=$Data;
			
		}
    }
    elseif($RequestFor=='BulkStudentPaymentDetails')
    {
        if($AcademicYearId=="")
        {
            $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"Invalid Request"
            ); 
            $ArrayOfData[]=$Data;
            $RequestFor="Please Enter AcademicYearId"; 
        }
        elseif($Module=="")
        {
            $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"Invalid Request"
            ); 
            $ArrayOfData[]=$Data;
            $RequestFor="Please Enter Module Code as AF : Admission Form Fees,EF : Examination Form Fees,RF : Revaluation Form Fees,CET : Entrance Based Admission Fees,MA : Merit Based Admission Fees,TC : Transfer Certificate Fees,LC : Leaving Certificate Fees,MC : Migration Certificate Fees";
        }
        else
        {   
            $BulkStuPaymentDetailSql = "SELECT * from PaymentResponse where Module='$Module' and SnNo='$AcademicYearId' and PaymentStat='1'";
            $BulkStuPaymentDetailRes = fexecute($BulkStuPaymentDetailSql);
            $NumOfRows = mysqli_num_rows($BulkStuPaymentDetailRes);
            if($NumOfRows>0)
            {
                while($BulkStuPaymentDetailRow = farray_fetch($BulkStuPaymentDetailRes))
                {
                    extract($BulkStuPaymentDetailRow);
                    $BulkStuPersonalDetailSql = "SELECT a.StuUniqId,a.StuRgNo,a.StuFirstNameEng,a.StuMidNameEng,a.StuMothNameEng,a.StuLastNameEng ,b.StuAcadCoId ,b.StuAcadBrId,b.StuAcadEmId,b.StuAcadCgId from TabStuPersonal as a join TabStuAcademic as b on a.StuId=b.StuId where a.StuId='$StuId' and a.StuSnNo='$AcademicYearId' and a.StuStat='1' and b.StuId='$StuId' and b.StuStat='1'";
                    $BulkStuPersonalDetailRes = fexecute($BulkStuPersonalDetailSql);
                    while($BulkStuPersonalDetailRow = farray_fetch($BulkStuPersonalDetailRes))
                    {
                        extract($BulkStuPersonalDetailRow);

                        $CourseSql ="SELECT CoCode,CoName from Courses where CfCoId='$StuAcadCoId' and CoStat='1' and EntryStat='1'";
                        $CourseRes = fexecute($CourseSql);
                        $CourseRow = farray_fetch($CourseRes);
                        $CourseCode = $CourseRow['CoCode'];
                        $CourseName = $CourseRow['CoName'];

                        $BranchSql ="SELECT branch_code,branch_name,pattern_code,pattern_name from branch where CfBrId='$StuAcadBrId' and IsActive='1' and EntryStat='1'";
                        $BranchRes = fexecute($BranchSql);
                        $BranchRow = farray_fetch($BranchRes);
                        $BranchCode = $BranchRow['branch_code'];
                        $BranchName = $BranchRow['branch_name'];
                        $PatternCode = $BranchRow['pattern_code'];
                        $PatternName = $BranchRow['pattern_name'];

                        $ExamSql ="SELECT EmCode,EmName from Exams where EmId='$StuAcadEmId' and EntryStat='1'";
                        $ExamRes = fexecute($ExamSql);
                        $ExamRow = farray_fetch($ExamRes);
                        $ExamCode = $ExamRow['EmCode'];
                        $ExamName = $ExamRow['EmName'];

                        $CollegeSql ="SELECT CgCode,CgName from Colleges where CgId='$StuAcadCgId' and EntryStat='1'";
                        $CollegeRes = fexecute($CollegeSql);
                        $CollegeRow = farray_fetch($CollegeRes);
                        $CollegeCode = $CollegeRow['CgCode'];
                        $CollegeName = $CollegeRow['CgName'];

                        if($Module=="AF")
                        {
                            $GetFeesParentId = get_val("SELECT StuAdmFeesId from StuAdmFeesParent where StuAdmFeesStuId='$StuId' and StuAdmFeesSnNo='$SnNo' and StuAdmFeesCoId='$StuAcadCoId' and StuAdmFeesEmId='$StuAcadEmId' and StuAdmFeesCgId='$StuAcadCgId' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesId");
     
                            $FeesHeadSql = "SELECT StuAdmFeesHeadId,StuAdmFeesHeadType,StuAdmFeesHeadAmt FROM `StuAdmFeesChild` where StuAdmFeesId='$GetFeesParentId' and StuAdmFeesHeadStat='1' and EntryStat='E'";
                            $FeesHeadRes = fexecute($FeesHeadSql);
                            $FeesHeadRow = farray_fetch($FeesHeadRes);
                            $StuAdmFeesHeadId = $FeesHeadRow['StuAdmFeesHeadId'];
                            // For testing purpose
                            //$StuAdmFeesHeadId = "|28|31|34|35|37|38|39|40|41|42|43|44|45|46|47|48|49|69|72|"; 
                            $ArrOfFeesHeadId = array_filter(explode("|", $StuAdmFeesHeadId));
                            $StuAdmFeesHeadType = $FeesHeadRow['StuAdmFeesHeadType'];
                            // For testing purpose
                            //$StuAdmFeesHeadType = "|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|1*2|";
                            $ArrOfFeesHeadType = array_filter(explode("|", $StuAdmFeesHeadType));
                            $StuAdmFeesHeadAmt = $FeesHeadRow['StuAdmFeesHeadAmt'];
                            // For testing purpose
                            // $StuAdmFeesHeadAmt = "|*0*7000*|*150*0*|*200*0*|*50*0*|*20*0*|*50*0*|*10*0*|*0*100*|*0*100*|*0*100*|*0*100*|*0*50*|*0*30*|*0*100*|*0*10*|*0*125*|*0*50*|*0*100*|*1500*0*|";
                            $ArrOfFeesHeadAmnt = array_filter(explode("|", $StuAdmFeesHeadAmt));

                            unset($ArrOfFeeHeads);
                            foreach ($ArrOfFeesHeadId as $key => $HeadId) 
                            {
                                $HeadName = get_val("SELECT HeadName from ExamFeesHead where HeadId='$HeadId' and HeadStat='1' and EntryStat='E' limit 1","HeadName");
                                $HeadType = explode("*", $ArrOfFeesHeadType[$key]);
                                $HeadAmnt = explode("*", $ArrOfFeesHeadAmnt[$key]);
                                unset($tempHeadTypeName);unset($tempHeadAmnt);
                                foreach ($HeadType as $key => $EachHeadTypId) 
                                {
                                    $tempHeadTypeName[] = $EachHeadTypeName = get_val("SELECT CdDesc from codes where CdId ='$EachHeadTypId' and CdType='HeadType' limit 1","CdDesc");
                                    $tempHeadAmnt[$EachHeadTypeName] = $HeadAmnt[$EachHeadTypId];
                                }
                                $ArrOfFeeHeads[] = array('FeeType' => $tempHeadTypeName, 'HeadName'=> $HeadName, 'Amount'=> $tempHeadAmnt);
                            }
                        }
                        else
                        {
                            $ArrOfFeeHeads="";
                        }

                        $Data = array('CandidateID' => $StuId, 
                            'UniqId'=>$StuUniqId,
                            'PrnNo'=>$StuRgNo,
                            'FirstName'=>$StuFirstNameEng,
                            'MiddleName'=>$StuMidNameEng,
                            'MotherName'=>$StuMothNameEng,
                            'LastName'=>$StuLastNameEng,
                            'CourseId'=>$StuAcadCoId,
                            'CourseCode'=>$CourseCode,
                            'CourseName'=>$CourseName,
                            'BranchId'=>$StuAcadBrId,
                            'BranchCode'=>$BranchCode,
                            'BranchName'=>$BranchName,
                            'PatternCode'=>$PatternCode,
                            'PatternName'=>$PatternName,
                            'ExamId'=>$StuAcadEmId,
                            'ExamCode'=>$ExamCode,
                            'ExamName'=>$ExamName,
                            'CollegeId'=>$StuAcadCgId,
                            'CollegeCode'=>$CollegeCode,
                            'CollegeName'=>$CollegeName,
                            'AmountPaid'=>$PaymentAmnt,
                            'ArrOfFeeHeads'=>$ArrOfFeeHeads
                        );
                        $ArrayOfData[]=$Data;
                    }
                }
            }
            else
            {
                $Data=array(
                    "Error Code"=>"400",
                    "Error Type"=>"Data Not Found"
                );
                $ArrayOfData[]=$Data;
                $RequestFor="Payment Details Doesn't Exist";
            }
        }
    }
    elseif($RequestFor=="") 
    {
        $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"RequestFor Parameter Is Not Specified."
        );
        $ArrayOfData[]=$Data;
        $RequestFor="Not Specified RequestFor Parameter ";
    }
    else 
    {
        $Data=array(
            "Error Code"=>"400",
            "Error Type"=>"Invalid Request"
        );
        $ArrayOfData[]=$Data;
        $RequestFor="Invalid RequestFor Parameter";
    }
    echo json_encode(array($RequestFor => $ArrayOfData), JSON_PRETTY_PRINT);
}
else 
{
    echo "Authorization Error";
}
?>