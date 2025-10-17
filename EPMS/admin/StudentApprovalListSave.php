<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$SnSrNo=GetSnSrNo($sel_session);
//echo $FacName=GetMasterId($Faculty,$sel_faculty);
?><script>
$(".abc").hide();
$("#Entpdf").prop("disabled", true);
$("#Entexcl").prop("disabled", true);
$("#PrintPdf1").prop("disabled", true);
//$("#Excel1").prop("disabled", true);
</script><?


if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
if($SpclValue=="Session")
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId","ApproveStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId","ApproveStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","ApproveStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
        unset($ArrSplId);
        $ArrSplId=explode('|',$SpclId);
        $sel_faculty=$ArrSplId[1];
        $sel_level=$ArrSplId[2];
        $Condition=" and CfLevelId='$sel_level' and CfFcId='$sel_faculty'";
    }
    
    select_course($Condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivBranch","",".body_overlay","Course");',"","","","1",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive,'');
    
    
}
elseif($SpclValue=="Course")
{
    $ArrBlank=["sel_branch", "EmId","ApproveStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined')
    {
        $ArrSpclId=array_filter(explode('|',$SpclId));
         $Condition="and CfCoId='$ArrSpclId[0]' "; $sel_course=$ArrSpclId[0];$sel_session=$ArrSpclId[1];
    }

    if($_SESSION['CgId']!='')
    {
        $Condition=$Condition." and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and CfCoId='$sel_course')";
    }
    
    select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivExam","",".body_overlay","Branch");',"",'1',"1","");

}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId","ApproveStat"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(!empty($SpclId) and  $SpclId!='undefined'){ $Condition="and CfBrId='$SpclId' "; }
    $Condition=$Condition." and (EmSrNo='1' or EmLatEntry='Y')";

    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Exam");',$label,"","1");
}
elseif($SpclValue=="Exam")
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Exam1");</script><?
    }
}
elseif($SpclValue=="Exam1")
{
    if($ApproveStat=='')
    {
        ?><script>$("#PrintPdf1").prop("disabled", true);//$("#Excel1").prop("disabled", true);</script><?
    }
    $ArrBlank=["ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    $ArrBlank=["sel_college","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
    if($sel_session!='')
    {
        $SnNo=$sel_session;
    }
    unset($ArrSplId);
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
       $ArrSpclId=explode('|',$SpclId);
       $SnNo=$ArrSpclId[1];
       $sel_course=$ArrSpclId[2];
       $sel_branch=$ArrSpclId[3];
       $sel_faculty=$ArrSpclId[4];
    }

    $SnSrNo=GetSnSrNo($SnNo);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
    }
    
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Exam1");','1',$AllId,$AllLabel,$IncludeCgCode,"","");
    $Condition="";
}
elseif($SpclValue=="ShowStudList")
{
    ?><script>$("#BtnApproveAll").prop("disabled", true);</script><?
    if($ApproveStat=='2' or $ApproveStat=='3')
    {   
        ?><script>
            $("#CutoffErrMsg").html("");
            $("#TotalStudMsg").html("");
            $("#EnrollStudMsg").html("");
            $("#VacantStudMsg").html("");
            $("#BtnApproveAll").prop("disabled", false);
        </script><?
    }
    if($sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_course!='' and $sel_branch!='' and $EmId!='' and $sel_college!='' and $ApproveStat!='')
    {
        ?><script>setTimeout(function(){ ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","CheckCutOff"); }, 1000);</script><?
        ?><script>$(".abc").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
        require("StudentApprovalListTbl.php");
    }
}
elseif($SpclValue=="CheckCutOff")
{
    if($ApproveStat=='2')
    {   
        ?><script>
            $("#BtnApproveAll").prop("disabled", false);
        </script><?
    }
    
    if($ApproveStat=='1')
    {   
        ?><script>
           $("#PrintPdf1").prop("disabled", false);
          // $("#Excel1").prop("disabled", false);
        </script><?
    }
    ?><script>$(".abc").show();</script><?
    
    $CoCutoffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course' order by Id desc limit 1","CutoffDate");
    ?><script>$("#CutoffErrMsg").html("** Cutoff Date Is <? echo date("d-m-Y", strtotime($CoCutoffDate)); ?>."); $("#CutoffErrMsg").css("color","green");</script><?
       
}
elseif($SpclValue=="ApproveAll" and ($ApproveStat=='2' or $ApproveStat=='3'))
{
    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
    $CurrentWrkFlwStatus=get_val("select WrkFlwStatus from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='2' limit 1","WrkFlwStatus");
    if($CurrentWrkFlwStatus!='E')
    {
        $CurrentWrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwStatus!='E' and WrkFlwId='2' limit 1","WrkFlwOrder");
        $MoveToWrkFlwOrder=$CurrentWrkFlwOrder+1;
        $NextWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='$MoveToWrkFlwOrder' limit 1","WrkFlwPId");
        
    }
    else 
    {
        $NextWrkFlwPId="A";  
    }
    
    if($RejectStat!='N')
    {
        $RejectCondition=", RejectStat='N', EntryRemark=''";
    }

    $SnYear=GetSnName($sel_session); 
    $SqlUnivBoard= "select UnivBoardCode, UnivBoardDisId from UnivBoardMaster where UnivBoardIsHome='1'"; 
    $ResUnivBoard=fexecute($SqlUnivBoard);
    $GetResultUnivBoard=farray_fetch($ResUnivBoard);
    extract($GetResultUnivBoard);

    $SqlFaculty="select CfFacId,FcCode from Faculty where EntryStat='1'"; 
    $ResFaculty=fexecute($SqlFaculty);
    unset($ArrFcCode);
    while($GetResult=farray_fetch($ResFaculty))
    {
        extract($GetResult);
        $ArrFcCode[$CfFacId]=$FcCode;
    }

    $SqlCourse="select CfCoId,CoCode from Courses where EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    unset($ArrCoCode);
    while($GetResult=farray_fetch($ResCourse))
    {
        extract($GetResult);
        $ArrCoCode[$CfCoId]=$CoCode;
    }

    $SqlEmSrNo="select EmSrNo from Exams where EntryStat='1'";
    $ResEmSrNo=fexecute($SqlEmSrNo);
    unset($ArrEmSrNo);
    while($GetResult=farray_fetch($ResEmSrNo))
    {
        extract($GetResult);
        $ArrEmSrNo[$EmId]=$EmSrNo;
    } 
  
    
    foreach($StudentList as $SingleStudent)
    {
        $SqlTabStuPersonal="select distinct(a.StuUniqId), a.StuId, b.StuAcadFacId, b.StuAcadCoId, b.StuAcadCgId, b.StuAcadEmId from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' and a.StuId='$SingleStudent'";  
        $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
        $GetResult=farray_fetch($ResTabStuPersonal);
        extract($GetResult);  
        
        echo "<br>".$GetFacCode=$ArrFcCode[$StuAcadFacId]; 
        echo "<br>". $GetCoCode=$ArrCoCode[$StuAcadCoId];
        echo "<br>". $GetEmSrNo= $ArrEmSrNo[$StuAcadEmId];
        

        if($_SESSION['CgId']!='')
        {
            
            //GenerateEnrollNo($sel_session,$EmId,$sel_college,$SingleStudent);
            GenerateEnrollNo($sel_session,$EmId,$sel_college,$SingleStudent,$StuUniqId,$GetFacCode,$GetCoCode,$GetEmSrNo,$SnYear,$UnivBoardCode,$UnivBoardDisId);
        }
    
       // $GetEntryStat=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='' and WrkFlwId='2' limit 1","");
        $SqlUpdWrkFlwPId="update TabStuPersonal set EntryStat='$NextWrkFlwPId' $RejectCondition where StuId='$SingleStudent' limit 1";
        $ResUpdWrkFlwPId=fexecute($SqlUpdWrkFlwPId);

       

        if($ApproveStat=='3')
        {
            $Sqldoc="select StuFileDocId,StuDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuId='$SingleStudent' and StuStat='1' and EntryStat='E'";
            $ResDoc=fexecute($Sqldoc);
            while($DocData=farray_fetch($ResDoc))
            {
                extract($DocData);
                $UpdTabStuDocument="UPDATE `TabStuDocument` SET `StuDocRmk`='', `StuDocRmkStat`='0', `StuDocRmkBy`='', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuFileDocId`='$StuFileDocId' and StuId='$SingleStudent' and StuDocId='$StuDocId' and StuStat='1' LIMIT 1";
                $UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `EntryRemark`='' WHERE  StuId='$SingleStudent' and StuStat='1' LIMIT 1";
                $ResUpdTabStuDocument=fexecute($UpdTabStuDocument);
                $ResUpdTabStuPersonal=fexecute($UpdTabStuPersonal);
            }
            
        }

        
        if( ($NextWrkFlwPId=='A' or $CurrentWrkFlwStatus=='P') )
        {
           
            if(AUTO_PRN_FETCH=='true')
            {
                $CountNoOfForm=get_val("select count(StuId) as NoOfForm from TabStuPersonal where StuUniqId='$StuUniqId'","NoOfForm");
                if($CountNoOfForm > 1)
                {
                    $StuIdCondi="  and StuId!='$SingleStudent' ";
                }
                else{
                    $StuIdCondi="  and StuId='$SingleStudent' ";
                }
               
                $prn=get_val("select StuRgNo from TabStuPersonal where StuUniqId='$StuUniqId' $StuIdCondi  limit 1","StuRgNo");
                $ArrTbl=array("TabStuAcademic","TabStuAddress","TabStuBank","TabStuDocument","TabStuExtraInfo","TabStuGuardInfo","TabStuPersonal","TabStuProfSign","TabStuQualification","TabStuReservation");
                $ArrLimit=array("1","1","1","0","1","0","1","1","0","1");
                foreach($ArrTbl as $Index =>  $Tbl)
                {
                    $LimitCondi=" ";
                    if( $ArrLimit[$Index]=='1'){ $LimitCondi=" Limit 1";}
                    $sqlUpd="Update $Tbl set StuRgNo='$prn' where StuUniqId='$StuUniqId' and StuId='$SingleStudent' and StuRgNo='' $LimitCondi";
                    $RessqlUpd=fexecute($sqlUpd);
                }
            }
            
            if($AdmMode==2)
            {
                $MeritPrefId=get_val("select MeritPrefId from CtMeritPrefMaster where StuId='$StuId' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1","MeritPrefId");
				$MeritId=get_val("select MeritId from UnivDeptMeritMaster where SnNo='$StuSnNo' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1","MeritId");
                $AllotQuotaId='1';
                $AllotQChildId='1';
                
            }
            elseif($AdmMode==3)
            {
                $Sql="select AllotId, AllotQuotaId, AllotQChildId from CtCetAllotMaster where StuId='$StuId' and StuUniqId='$StuUniqId' and AllotIcr='2' limit 1";
                $Res=fexecute($Sql);
                $Row=farray_fetch($Res);
                $AllotId=$Row['AllotId'];
                $AllotQuotaId=$Row['AllotQuotaId'];
                $AllotQChildId=$Row['AllotQChildId'];
            }

            // Flush Variables For All Queries...
            $ArrFlush=['StuSnNo', 'StuFirstNameEng', 'StuMidNameEng', 'StuLastNameEng', 'StuMothNameEng', 'StuGender', 'StuBirthDate', 'StuMotherTongue', 'StuMaritalStat', 'StuBloodGroup', 'StuFirstNameMar', 'StuMidNameMar', 'StuLastNameMar', 'StuMothNameMar', 'StuBirthPlace', 'StuMobNo', 'StuLandNo', 'StuEmailId', 'StuNationality', 'StuDomicile', 'StuRegion', 'StuAddrC', 'StuCountryC', 'StuStateC', 'StuDistrictC', 'StuTehsilC', 'StuCityC', 'StuPinC', 'StuSameAddr', 'StuAddrP', 'StuCountryP', 'StuStateP', 'StuDistrictP', 'StuTehsilP', 'StuCityP', 'StuPinP', 'StuConstiCate', 'StuPhyHand','StuCasteCert','StuCasteValCert','StuNonCrmCert','StuNonCrmValDt','StuSocialRes','StuAadhaarNo','StuVoteId','StuOrgDonate','StuProfFile','StuSignFile', 'StuAdmType', 'StuAcadCoId', 'StuAcadBrId', 'StuAcadEmId', 'StuAcadCgId'];
            foreach($ArrFlush as $SingleElement)
            {
                $$SingleElement='';
            }
            
            $SqlAcadDet="select StuAdmType, StuAcadFacId, StuAcadCoId, StuAcadBrId, StuAcadEmId, StuAcadCgId from TabStuAcademic where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResAcadDet=fexecute($SqlAcadDet);
            $GetAcadDet=farray_fetch($ResAcadDet);
            extract($GetAcadDet);
            if($StuAdmType==1){ $Cate='R'; }
            elseif($StuAdmType==2){ $Cate='L'; }

            $SqlContactDet="select * from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResContactDet=fexecute($SqlContactDet);
            $GetContactDet=farray_fetch($ResContactDet);
            extract($GetContactDet);
            $CfDomicile=get_val("elect CdCode from codes where CdType='DO' and CdId='$StuDomicile' limit 1","CdCode");

            $SqlResvDet="select StuConstiCate, StuPhyHand, StuCasteCert, StuCasteValCert, StuNonCrmCert, StuNonCrmValDt, StuSocialRes from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResResvDet=fexecute($SqlResvDet);
            $GetResvDet=farray_fetch($ResResvDet);
            extract($GetResvDet);
            if($StuPhyHand=='-11')
            {
                $PhyHand='n';
                $PhyHandTyp='';
            }
            elseif($StuPhyHand!='')
            {
                $PhyHand='y';
                $PhyHandTyp=$StuPhyHand;
            }

            $SqlExtraDet="select StuAadhaarNo, StuVoteId, StuOrgDonate from TabStuExtraInfo where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResExtraDet=fexecute($SqlExtraDet);
            $GetExtraDet=farray_fetch($ResExtraDet);
            extract($GetExtraDet);

            $SqlProfDet="select StuProfFile, StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResProfDet=fexecute($SqlProfDet);
            $GetProfDet=farray_fetch($ResProfDet);
            extract($GetProfDet);

            $SqlPersDet="select StuId,StuSnNo, StuRgNo, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate, StuMotherTongue, StuMaritalStat, StuBloodGroup, StuFirstNameMar, StuMidNameMar, StuLastNameMar, StuMothNameMar, StuBirthPlace,StuFullNameEng  from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$SingleStudent' limit 1";
            $ResPersDet=fexecute($SqlPersDet);
            $GetPersDet=farray_fetch($ResPersDet);
            extract($GetPersDet);
            $CfSnSrNo=GetSnSrNo($StuSnNo);

            $CgCode=get_val("select CgCode from Colleges where CgId='$StuAcadCgId' limit 1","CgCode");
            $CoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode");
            $BrCode=get_val("select branch_code from branch where CfBrId='$StuAcadBrId' limit 1","branch_code");
            
            $T_PRN=""; $V_PRN="";
			if(PRN_TEXTBOX=="True" or AUTO_PRN_FETCH=='true')
			{
				$T_PRN=", `RgNo`";
				$V_PRN=", '$StuRgNo'";
			}

            $StuAddrC = mysqli_real_escape_string($conn, $StuAddrC);
            $StuAddrP = mysqli_real_escape_string($conn, $StuAddrP);
            $StuCityC = mysqli_real_escape_string($conn, $StuCityC);
            $StuCityP = mysqli_real_escape_string($conn, $StuCityP);
            $StuFirstNameEng = mysqli_real_escape_string($conn, $StuFirstNameEng);
            $StuMidNameEng = mysqli_real_escape_string($conn, $StuMidNameEng);
            $StuMothNameEng = mysqli_real_escape_string($conn, $StuMothNameEng);
            $StuFullNameEng = mysqli_real_escape_string($conn, $StuFullNameEng);

            $ChkForIcrEntry=get_val("SELECT StuId FROM `icrregnforms` WHERE `StuId` ='$StuId' limit 1","StuId");
            if(empty($ChkForIcrEntry))
            {
                $SqlIcr="INSERT INTO `icrregnforms`(`BatchNo` $T_PRN, `CfSnSrNo`, `Cate`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Name`, `Father`, `Mother`, `Sex`, `BirthDate`, `Caste`, `Nation`, `Country`, `CountryP`, `SameAddr`, `Addr1`, `Addr2`, `Addr3`, `Place`, `Pin`, `Addr1P`, `Addr2P`, `Addr3P`, `PlaceP`, `PinP`, `EmId`, `Mobile`, `EMail`, `Aadhar`, `PhyHand`, `PhyHandTyp`, `LangId`, `Marital`, `BldGrp`, `ProfImg`, `SignImg`, `stage1`, `stage2`, `stage3`, `stage4`, `uniq_id`, `app_date`, `CfVoterId`, `CfQuotaId`, `CfDomicile`, `CfState`, `CfAdmiDate`, `CfAdmiCate`, `CfLastName`, `CfFnameMar`, `CfMnameMar`, `CfLnameMar`, `CfMotherMar`,`CfFcId`, `CfCoId`, `CfApprovStat`, `CfIsProv`, `CfSpclRes`, `CfOrgDonate`, `CfCastCert`, `CfCastVal`, `CfCrmLayr`, `CfAdmForm`, `CfJoinDate`, `BirthPlace`, `CfCrmLayrDate`, `CfFirstAttempt`, `LastUpdate`,`StuId`,`FullName`) VALUES ('$StuSnNo' $V_PRN, '$CfSnSrNo', '$Cate', '$CgCode', '$StuAcadCgId', '$CoCode', '$BrCode', '$StuFirstNameEng', '$StuMidNameEng', '$StuMothNameEng', '$StuGender', '$StuBirthDate', '$StuConstiCate', '$StuNationality', '$StuCountryC', '$StuCountryP', '$StuSameAddr', '$StuAddrC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuAddrP', '$StuDistrictP', '$StuTehsilP', '$StuCityP', '$StuPinP', '$StuAcadEmId', '$StuMobNo', '$StuEmailId', '$StuAadhaarNo', '$PhyHand', '$PhyHandTyp', '$StuMotherTongue', '$StuMaritalStat', '$StuBloodGroup', '$StuProfFile', '$StuSignFile', 'yes', 'yes', 'yes', 'yes', '$StuUniqId', '$CurrentTime', '$StuVoteId', '$AllotQuotaId', '$CfDomicile', '$StuStateC', '$CurrentDate', '$AllotQChildId', '$StuLastNameEng', '$StuFirstNameMar', '$StuMidNameMar', '$StuLastNameMar', '$StuMothNameMar', '$StuAcadFacId', '$StuAcadCoId', 'H', '', '$StuSocialRes', '$StuOrgDonate', '$StuCasteCert', '$StuCasteValCert', '$StuNonCrmCert', '0', '$CurrentDate', '$StuBirthPlace', '$StuNonCrmValDt', 'N', '$CurrentTime','$StuId','$StuFullNameEng')";
            }
            else{
                $SqlIcr="update icrregnforms set Cate='$Cate',CgCode='$CgCode', CgId='$StuAcadCgId',CoCode='$CoCode', Branch='$BrCode',  Name='$StuFirstNameEng', Father='$StuMidNameEng', CfLastName='$StuLastNameEng' ,CfFnameMar='$StuFirstNameMar', CfMnameMar='$StuMidNameMar', CfLnameMar='$StuLastNameMar', CfMotherMar='$StuMothNameMar', Mother='$StuMothNameEng', Sex='$StuGender', BirthDate='$StuBirthDate', BirthPlace='$StuBirthPlace', Marital='$StuMaritalStat', BldGrp='$StuBloodGroup', LangId='$StuMotherTongue', Reli='$StuReligion',Caste='$StuConstiCate' ,Nation='$StuNationality' , `Country`='$StuCountryC', `CountryP`='$StuCountryP', `SameAddr`='$StuSameAddr', `Addr1`='$StuDistrictC', `Addr2`='$StuTehsilC', `Addr3`='$StuTehsilC', `Place`='$StuCityC', `Pin`='$StuPinC', `Addr1P`='$StuAddrP', `Addr2P`='$StuDistrictP', `Addr3P`='$StuTehsilP', `PlaceP`='$StuCityP', `PinP`='$StuPinP', `EmId`='$StuAcadEmId', `Mobile`='$StuMobNo', `EMail`='$StuEmailId', `Aadhar`='$StuAadhaarNo', `PhyHand`='$PhyHand', `PhyHandTyp`='$PhyHandTyp', `LangId`='$StuMotherTongue', `Marital`='$StuMaritalStat', `BldGrp`='$StuBloodGroup', `ProfImg`='$StuProfFile', `SignImg`='$StuSignFile', `CfVoterId`='$StuVoteId', `CfQuotaId`='$AllotQuotaId', `CfDomicile`='$CfDomicile', `CfState`='$StuStateC', `CfAdmiCate`='$AllotQChildId',`CfFcId`='$StuAcadFacId', `CfCoId`='$StuAcadCoId', `CfSpclRes`='$StuSocialRes', `CfOrgDonate`='$StuOrgDonate', `CfCastCert`='$StuCasteCert', `CfCastVal`='$StuCasteValCert', `CfCrmLayr`='$StuNonCrmCert', `CfCrmLayrDate`='$StuNonCrmValDt',FullName='$StuFullNameEng'  where uniq_id='$StuUniqId' and `StuId`='$StuId' LIMIT 1";
            }
           
            $ResIcr=fexecute($SqlIcr);

            if($ResIcr)
            {
                if($AdmMode==2)
                {
                    $Upd="update CtMeritPrefMaster set AllotIcr='1' where MeritPrefId='$MeritPrefId' limit 1";
					$Upd1="update UnivDeptMeritMaster set AllotIcr='1' where MeritId='$MeritId' limit 1";
					$ResUpd1=fexecute($Upd1);
                }
                elseif($AdmMode==3)
                {
                    $Upd="update CtCetAllotMaster set AllotIcr='1' where AllotId='$AllotId' limit 1";
                }
                $ResUpd=fexecute($Upd);
                if(STU_INTIMATE_PROF_STAT=='True')
                {
                    $Message="Dear student ,Your Profile Has Been Approved Successfully...! From ".MSG_SENDER;
                    TEXT_MSG($StuMobNo,$Message);
                    //Format Of Email Message...
                    $Subject="Profile Approve/Reject";
                    $EmailMessage=
                    "<b>Dear Candidate,

                    Greetings From ". UNIVERSITY_TITLE .".<br><br>
                    Your Profile Has Been Approved Successfully...!<br>

                    From,
                    ". EMAIL_SENDER .".</b>";
                    EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
                }
            }
        }
    }

    if(sizeof($StudentList)!=0)
    {
        new_alert('fa fa-check', 'Success', 'Bulk Profile Approval Done Successfully...!', 'Green', 'close',$Location,'','','');
    }
    elseif(sizeof($StudentList)==0)
    {
        new_alert('fa fa-warning', 'Warning', 'Please Select Atleast One Profile To Approve...!', 'Red', 'close',$Location,'','','');
    }
    ?><script>ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
}
?>