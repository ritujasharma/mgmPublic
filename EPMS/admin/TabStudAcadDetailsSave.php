<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$sel_faculty=$StuAcadFacId;
$sel_level=$StuAcadCoLvl;
$m_sel_course=$StuAcadCoId;
$sel_branch=$StuAcadBrId;
$StuWrkFlwMode=$_SESSION['StuWrkFlwMode'];
$UsrRoleId=$_SESSION['UsrRoleId'];
$CounterFor='DENROLL';
// mamta
// Show only regular mode if international student
if($SpclValue=='Studymode')
{
    unset($CdCodeForEmLatEntry);$CdCodeForEmLatEntry=array();
    if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
    {
        $SqlTabCoursesElg="SELECT distinct AdmBrId,AdmEmSrNo FROM `CoursesElg` where ElgCoPId in  ('" . implode($QualifiedCoId, "', '") . "') ";
        $ResSqlTabCoursesElg=fexecute($SqlTabCoursesElg);
        while($FetchDataElg=farray_fetch($ResSqlTabCoursesElg))
        {
            extract($FetchDataElg);
            if(!in_array('LAT',$CdCodeForEmLatEntry) or !in_array('REG',$CdCodeForEmLatEntry) )
            {
                $EmLatEntry=get_val("SELECT EmLatEntry FROM `Exams` where EmSrNo='$AdmEmSrNo' and CfBrId='$AdmBrId' and EntryStat='1' limit 1","EmLatEntry");
                if($EmLatEntry=='Y')
                {
                    $CdCodeForEmLatEntry[]="LAT";
                }
                if($EmLatEntry=='N')
                {
                    $CdCodeForEmLatEntry[]="REG";
                }
            }
        }
    }
    
    if (IS_INTERNATIONAL_STUD == 'true') 
    {
        $HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
        if ($SpclId != $HomeCountry) 
        { 
            array_push($CdCodeForEmLatEntry,"REG"); 
        }
    }
   
    SelectCodes(" AND CdCode in  ('" . implode($CdCodeForEmLatEntry, "', '") . "')  ","1","form-control input-sm","StuAdmType",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","AdmType");',$compl,"","DAdmTyp");
    if(empty($StuAdmType) and $UsrRoleId!='R25')
    {
        $StuAdmType=1; // For Direct Admission - Admission Type Will Always Be Regular i.e., 1
        $EmLatEntry=get_val("SELECT EmLatEntry  FROM `Exams` where EntryStat='1' and EmId='$EmId' limit 1","EmLatEntry");
        if($EmLatEntry=='Y')
        {
            $StuAdmType=2;
        }
        ?> <script> $('#StuAdmType').val('<? echo $StuAdmType;?>'); </script> <?
    }
   
    
}

if($SpclValue=='CoLabel')
{
?>
    <script type="text/javascript">
        $('#CoLabel').html('<label style="padding-left:0;" class="control-label" id="LabelCourse" for="textinput">Qualification Stream</label><span style="color:red"> *</span>');
    </script>
<?
}
// mamta

if(SHOW_SUB_IN_TAB_FORM=='True' and $ApprovMode!='Approval' and $_SESSION['uniq_id']=='')
{
    ?>
    <script>//$("#BtnAcadDetsSave").attr("disabled",true);</script>
    <script>//$("#BtnAcadDetsSaveC").attr("disabled",true);</script>
    <?
}

if($SpclValue=='AdmType')
{
    ?><script>$("#DivSubjects").hide("");</script><?
    $HtmlArray=['StuAcadFacId','StuType','StuAcadCoLvl','StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($StuAdmType=='2') 
    {
        ?><script type="text/javascript">$("#StuType").attr("disabled",false); </script>  <?
    }
    else
    {
        ?><script type="text/javascript">$("#StuType").attr("disabled",true); </script>  <?
    }
}
elseif ($SpclValue=='StuTypeVal') 
{
    $HtmlArray=['StuAcadFacId','StuAcadCoLvl','StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
}
elseif($SpclValue=='Faculty')
{
    ?><script>$("#DivSubjects").hide("");</script><?
    $HtmlArray=['StuAcadFacId','StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($StuAcadCoLvl=='-111') 
    {
    	$HtmlArray=['StuAcadFacId','StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
	    foreach($HtmlArray as $HtmlEle)
	    {
	        ?><script>$("#<? echo $HtmlEle;?>").prop("disabled",true);</script><?
	    }
    }
    else
    {
    	$HtmlArray=['StuAcadFacId','StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
	    foreach($HtmlArray as $HtmlEle)
	    {
	        ?><script>$("#<? echo $HtmlEle;?>").prop("disabled",false);</script><?
	    }
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCourse","",".body_overlay","Course1");',"","StuAcadFacId","StuAcadFacId",$compl,"1");
}
elseif($SpclValue=='Course1')
{
    ?><script>$("#DivSubjects").hide("");</script><?
    if(!empty($SpclId) and  $SpclId!='undefined') 
    { 
        $ArrDelId=array_filter(explode('|',$SpclId));
        $StuAcadFacId=$ArrDelId[1];
    }
    else
    {
        $HtmlArray=['StuAcadCoId','StuAcadBrId','StuAcadEmId','StuAcadCgId'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
    }
    $CourseLvlCondi="  and LevelId='$StuAcadCoLvl' ";
    if (PARAM_CONFIG_MODE=='BATU') 
    {
        $CourseLvlCondi="";
        ?><script>$("#StuAcadCoLvl").val("");</script><?
    
    }
    if(empty($StuAcadId) and !empty($sel_faculty))
    {
        $Condition= " and CfCoId in (SELECT CoId FROM `CtCutoffDate` where SnNo='$sel_session' and FacId='$sel_faculty' $CourseLvlCondi and CutoffDate >= CURRENT_DATE order by CutOffDateType desc )";
    }
    
    if($StuAcadFacId!='')
    {
        //$Condition=$Condition."and CoAdmMode='1'";
    }
    $AdmCoIdCondi='';
    if($UsrRoleId=='R25' and !empty($sel_faculty))
    {
        $AdmCoIdCondi=" and CfCoId in (SELECT AdmCoId FROM `CoursesElg` WHERE `ElgCoPId` IN (select StuQualName  from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId') AND ElgCoSnNo='$sel_session' AND ElgCoAdmMode LIKE '%|$StuAdmMode|%' AND ElgCoStat='1' ) ";
    }
    if($_SESSION['CgId']!='')
    {
        $sel_college=$_SESSION['CgId'];
        $Condition=$Condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' AND EntryStat='1')";
    }
    select_course($Condition.$AdmCoIdCondi,"1","","","form-control input-sm",$disabled,'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivBranch","",".body_overlay","Course");',"","StuAcadCoId","StuAcadCoId",'1',$IsAcad,$IsExam,$IsBoth,"",$AllId,$AllLabel,"1","1",$selectAllActive);
    $Condition="";
}
elseif($SpclValue=='Course')
{ 
    $StuAcadCoLvl=get_val("select CfLevelId from Courses where CfCoId='$StuAcadCoId' limit 1","CfLevelId");?>
    <script>
    $("#DivSubjects").hide(""); $("#StuAcadCoLvl").val("<? echo $StuAcadCoLvl;?>");
    // Mamta
    ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCourseCat","",".body_overlay","GetCoCat");
    </script><?
    
    $ActiveBranchCond='';
    if(!empty($SpclId) and  $SpclId!='undefined')
    {
        $StuAcadBrId=$SpclId;
        $ActiveBranchCond=" and CfBrId='$StuAcadBrId'";
        ?><script>$('#StuAcadBrId').val('<? echo $StuAcadBrId;?>');</script><?
    }
    else
    {
        $HtmlArray=['StuAcadBrId','StuAcadEmId','StuAcadCgId'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
    }
    if($EntryStat=='6' or $EntryStat=='' or $StuAcadBrId=='' or $StuAcadBrId=='0')
    {
        $ActiveBranchCond=$ActiveBranchCond." and IsActive='1'";
    }
    $Condition='';
    if($_SESSION['CgId']!='')
    {
        $sel_college=$_SESSION['CgId'];
        $Condition=" and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and CfCoId='$sel_course' and EntryStat='1' )";
    }
    $AdmBrIdCondi='';
    if($UsrRoleId=='R25')
    {
        $AdmBrIdCondi=" and CfBrId in (SELECT AdmBrId FROM `CoursesElg` WHERE `ElgCoPId` IN (select StuQualName  from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId') AND ElgCoSnNo='$sel_session' AND ElgCoAdmMode LIKE '%|$StuAdmMode|%' AND ElgCoStat='1' ) ";
    }
    select_branch("1","","","form-control input-sm",$disabled,$ActiveBranchCond.$AdmBrIdCondi,'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivExam","",".body_overlay","Branch");',"",'1',"1","StuAcadBrId");
}
elseif($SpclValue=='Branch')
{
    ?><script>$("#DivSubjects").hide("");</script><? 
    $CustCond="EmLatEntry='Y' and ";
    if(empty($StuAdmType)){ $StuAdmType=1;}
    if($StuAdmType==1)
    {
        $CustCond="EmLatEntry='N' and EmSrNo='1' and ";
    }
    if(!empty($SpclId) and  $SpclId!='undefined')
    { 
        $ArrDelId=array_filter(explode('|',$SpclId));
        $StuAcadCoId=$m_sel_course=$ArrDelId[1];
        $StuAcadBrId=$sel_branch=$ArrDelId[2]; 
        $StuAcadEmId=$ArrDelId[3]; 
        ?><script> $('#StuAcadEmId').val('<? echo $StuAcadEmId;?>');</script><?
    }
    else
    {
        $HtmlArray=['StuAcadEmId','StuAcadCgId'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }    
    }
    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$StuAcadCoId' and $CustCond CfBrId='$StuAcadBrId' and EntryStat='1')",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivCollege","",".body_overlay","ShowCollege");',$label,"StuAcadEmId","1");
    ?>
    <script type="text/javascript">
    	ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivSubjects","",".body_overlay","ShowSubjects");
    </script><?
}
elseif($SpclValue=='ShowSubjects' and SHOW_SUB_IN_TAB_FORM=='True' and $StuAcadEmId!='' and ( $_SESSION['uniq_id']=='' OR PARAM_CONFIG_MODE == 'SSUHS'))
{
    ?><script>$("#DivSubjects").show("");</script><?
    include("TabStudAcadSubDetails.php");
}

if($SpclValue=='ShowCollege')
{
    if($_SESSION['CgId']=='')
    {
        $SnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
        if($sel_session!='')
        {
            $SnNo=$sel_session;
        }
        $SnSrNo=GetSnSrNo($SnNo);
        if(!empty($SpclId) and  $SpclId!='undefined')
        { 
            $ArrDelId=array_filter(explode('|',$SpclId));
            $StuAcadFacId=$ArrDelId[1];
            $sel_faculty=$ArrDelId[1];
            $StuAcadCoId=$ArrDelId[2]; 
            $StuAcadBrId=$ArrDelId[3]; 
            $StuAcadCoLvl=$ArrDelId[4]; 
            $StuAcadCgId=$ArrDelId[5]; 
            ?><script> $('#StuAcadCgId').val('<? echo $StuAcadCgId;?>');
            setTimeout(function(){$('#StuAcadCoLvl').val('<? echo $StuAcadCoLvl;?>')},1000);
            </script><?
        }
        else
        {
            $HtmlArray=['StuAcadCgId'];
            foreach($HtmlArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
        }
        $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$StuAcadCoId' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
        if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
        {
            $Condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$StuAcadCoId' and SnNo='$GetRecentSnNo')";
        }
        elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
        {
            
            $Condition=" where CfFcId like '%|$StuAcadFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$StuAcadCoId' and CfBrId='$StuAcadBrId' and CfLevelId='$StuAcadCoLvl')";
        }
        select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivSubjects","","","ShowSubjects","","","");','1',$AllId,$AllLabel,$IncludeCgCode,"StuAcadCgId","");
        $Condition="";
        ?><script>setTimeout(function(){ ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivSubjects","","","ShowSubjects","","",""); }, 1000);</script><?
    }
    else
    {
        ?><script>setTimeout(function(){ ajax_combo3("TabStudAcadDetailsSave.php","#FormTabMenu","#DivSubjects","","","ShowSubjects","","",""); }, 1000);</script><?
    }
}

if($SpclValue=='SaveAcademicDetails')
{
    $EduDetSeq=$ArrTabOrder[array_search('TabStudEduDetails',$ArrSpclVal)];
    $AcadDetSeq=$ArrTabOrder[array_search('TabStudAcadDetails',$ArrSpclVal)];
    if(SHOW_COURSE_FORMAT=='COMBO' and $EduDetSeq < $AcadDetSeq and $StuWrkFlwMode=='2')
    {
        $StuAcadEmSrNo=GetEmSrNo($StuAcadEmId);
        $ConditionCouElg="ElgCoSnNo='$sel_session' and AdmCoId='$StuAcadCoId' and AdmBrId='$StuAcadBrId' and AdmEmSrNo='$StuAcadEmSrNo' and ElgCoStat='1' and EntryStat='E' and ElgCoAdmMode like '%|$StuAdmMode|%' ";
        $SqlCoursesElg="select ElgCoGrpCode,ElgCoPId from `CoursesElg` where $ConditionCouElg  ";
        $ResCoursesElg=fexecute($SqlCoursesElg);
        $NumRowsCoursesElg=mysqli_num_rows($ResCoursesElg);
        if($NumRowsCoursesElg > 0)
        {
            $StuQualName=get_val("select group_concat(StuQualName) as StuQualName  from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId'","StuQualName");
            $StuQualName=explode(',',$StuQualName);
            while($GetCoursesElg=farray_fetch($ResCoursesElg))
            {
                extract($GetCoursesElg);
                $ElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
                foreach($ElgCoGrpCode as $GrpCode)
                {
                    $ArrGrpCode[]=$GrpCode;
                    $ArrGrpWiseCOId[]=$ElgCoPId;
                }
            }
            foreach($StuQualName as $Qual)
            {
                if(!in_array($Qual,$ArrGrpWiseCOId))
                {
                    new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Qualification Details', 'Red', 'close',$Location,'','',''); exit();
                }
            }
            $UniqGroups=array_unique($ArrGrpCode);
            $QualificationFlag='';
            foreach($UniqGroups as $UniqG)
            {
                $ElgCoId='';
                foreach($ArrGrpCode as $Index =>$GrpCode)
                {
                    if($UniqG==$GrpCode)
                    {
                        $ElgCoId[]=$ArrGrpWiseCOId[$Index];
                    }
                }
                $result=array_intersect($ElgCoId,$StuQualName);
                
                if(!empty($result))
                {
                    if(count($ElgCoId)==count($result))
                    {
                            $QualificationFlag=true;
                    }
                }
            }
            if($QualificationFlag!=true)
            {
                new_alert('fa fa-warning', 'Warning', 'Please Enter all Qualification Details', 'Red', 'close',$Location,'','',''); exit();
            }
        }
        else{
            new_alert('fa fa-warning', 'Warning', 'Qualfication Configuration Is Pending For This Enrollment...!', 'Red', 'close',$Location,'','',''); exit();
        }
    }
    
    ?><script>$("#DivSubjects").show("");</script><?
    if($_SESSION['CgId']!='' and $_SESSION['CgId']!='0')
    {
        $StuAcadCgId=$_SESSION['CgId'];
    }

    $HtmlValidArr=['StuAdmType', 'StuAcadFacId', 'StuAcadCoLvl', 'StuAcadCoId', 'StuAcadBrId', 'StuAcadEmId', 'StuAcadCgId'];

    if (PARAM_CONFIG_MODE=='RS') 
	{
        // Mamta
        $GetCourseCatType = get_val("SELECT CoCate FROM `Courses` WHERE CfCoId = '$StuAcadCoId' LIMIT 1","CoCate");
        if(!empty($GetCourseCatType))
        {
            array_push($HtmlValidArr,"StuAcadCoCat");
        }
    }
    if (PARAM_CONFIG_MODE=='BATU') 
    {
        if($StuAdmType==2)
        {
            array_push($HtmlValidArr,"StuType");
        }
    }

    foreach($HtmlValidArr as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    
    if((SHOW_SUB_IN_TAB_FORM=='True' and $_SESSION['uniq_id']=='') or PARAM_CONFIG_MODE=='SSUHS')
    {
        $CfCmpGrpCnt=get_val("select CfCmpGrpCnt from Exams where EmId='$StuAcadEmId' and EntryStat='1' limit 1","CfCmpGrpCnt");

        $SqlEditMode="select EsIdIf, EsIdMust, EsIdCant from ExamSubOffer where EmIdIf='$EmId' and EmIdThen='$EmId' and IsActive='1'";
        $ResEditMode=fexecute($SqlEditMode);
        while($GetEditMode=farray_fetch($ResEditMode))
        {
            extract($GetEditMode);
            $ArrExamSubOfferEsIdAuto[]=$EsIdIf;
            $ArrExamSubOfferEsIdMust[]=$EsIdMust;
            $ArrExamSubOfferEsIdCant[]=$EsIdCant;
        }

        unset($ArrFinalEsIdSave);
        unset($ArrOpCodeSelected);
        unset($FinArrOfOpCode);
        foreach($ArrOpCode as $SingleIndex => $SingleOpCode)
        {
            $SingleOpCode;
            $SingleOpCodeMin=$ArrOpMin[$SingleIndex];
            $SingleOpCodeMax=$ArrOpMax[$SingleIndex];
            $ArrEsId="Arr".$SingleOpCode."EsId";
            
            unset($ArrFinalEsId);
            foreach($$ArrEsId as $EsKey => $EsId)
            {
                $CbEsIdVal="CB_".$SingleOpCode."_".$EsId;
                if($$CbEsIdVal=="Y")
                {
                    $ArrOpCodeSelected[]=$SingleOpCode;
                    $ArrFinalEsIdSave[]=$EsId;
                    $ArrFinalEsId[]=$EsId;
                }
            }
        }

        if(sizeof(array_unique($ArrOpCodeSelected))>$CfCmpGrpCnt)
        {
            new_alert('fa fa-warning', 'WARNING', 'Only '.$CfCmpGrpCnt.' Groups Are Compulsory For Selection...!', 'Red', 'close');
            exit();
        }
        elseif(sizeof(array_unique($ArrOpCodeSelected))<$CfCmpGrpCnt)
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast '.$CfCmpGrpCnt.' Groups...!', 'Red', 'close');
            exit();
        }
        elseif(sizeof($ArrFinalEsIdSave)!=sizeof(array_unique($ArrFinalEsIdSave)))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Distinct Subjects Only', 'Red', 'close');
            exit();
        }

        $FinArrOfOpCode=array_unique($ArrOpCodeSelected);

        unset($ArrFinalEsIdSave);
        unset($ArrOpCodeSelected);
        unset($ArrFinalMustCantChooseComb);
        foreach($ArrOpCode as $SingleIndex => $SingleOpCode)
        {
            if(in_array($SingleOpCode,$FinArrOfOpCode))
            {
                $SingleOpCode;
                $SingleOpCodeMin=$ArrOpMin[$SingleIndex];
                $SingleOpCodeMax=$ArrOpMax[$SingleIndex];
                $ArrEsId="Arr".$SingleOpCode."EsId";
                
                unset($ArrFinalEsId);
                foreach($$ArrEsId as $EsKey => $EsId)
                {
                    $CbEsIdVal="CB_".$SingleOpCode."_".$EsId;
                    if($$CbEsIdVal=="Y")
                    {
                        $ArrOpCodeSelected[]=$SingleOpCode;
                        $ArrFinalEsIdSave[]=$EsId;
                        $ArrFinalEsId[]=$EsId;
                        $ArrFinalMustCantChooseComb[]=$SingleOpCode."-".$EsId;
                    }
                }

                if(sizeof($ArrFinalEsId)!=$SingleOpCodeMin)
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Select Exact '.$SingleOpCodeMin.' Subjects For Elective Group - '.$ArrOpGrpCode[$SingleIndex].'...!', 'Red', 'close');
                    exit();
                }
            }
        }
        
        //this code is written to validate must and cant choose subject selection
        if(sizeof($ArrExamSubOfferEsIdAuto)>0)
        {
            foreach($ArrFinalEsIdSave as $OfferIndex => $OfferSingleEsIdSave)
            {
                $OfferSingleOpCodeSave=$ArrOpCodeSelected[$OfferIndex]; //option code of selected subject
                $LookUpFor=$OfferSingleOpCodeSave."-".$OfferSingleEsIdSave; //lookup combination 
                if(in_array($LookUpFor,$ArrExamSubOfferEsIdAuto))
                {
                    unset($ArrOfMustSelectSubjects);
                    unset($ArrOfCantSelectSubjects);
                    $IndexOfLookUpFor=array_search($LookUpFor,$ArrExamSubOfferEsIdAuto); //index of selected subject in must & cant enter data master to fetch the data
                    $ArrOfMustSelectSubjects=array_filter(explode("|",$ArrExamSubOfferEsIdMust[$IndexOfLookUpFor])); //array of must choose subjects for selected subject
                    $ArrOfCantSelectSubjects=array_filter(explode("|",$ArrExamSubOfferEsIdCant[$IndexOfLookUpFor])); //array of cant choose subjects for selected subject
                    
                    //code to check whether student have selected must subjects or not?
                    foreach($ArrOfMustSelectSubjects as $SingleMustSubject)
                    {
                        $ArrOfMustChooseComb=explode('-',$SingleMustSubject);
                        $MustSelectOpCode=$ArrOfMustChooseComb[0];
                        $MustSelectEsId=$ArrOfMustChooseComb[1];
                        if(!in_array($SingleMustSubject,$ArrFinalMustCantChooseComb) and in_array($MustSelectOpCode,$ArrOpCodeSelected))
                        {
                            $SelectedSubjectName=$SubMasterEsNm[array_search($OfferSingleEsIdSave,$SubMasterEsId)];
                            $MustSelectSubjectName=$SubMasterEsNm[array_search($MustSelectEsId,$SubMasterEsId)];

                            new_alert('fa fa-warning', 'WARNING', 'Dear User, <br>Selection of <font color="red"><u>'.$MustSelectSubjectName.'</u></font> subject is compulosry with <font color="red"><u>'.$SelectedSubjectName.'</u></font> subject...!', 'Red', 'close');
                            exit();
                        }
                    }
                    
                    //code to check whether student have selected cant choose subject or not?
                    foreach($ArrOfCantSelectSubjects as $SingleCantSubject)
                    {
                        $ArrOfCantChooseComb=explode('-',$SingleCantSubject);
                        $CantSelectOpCode=$ArrOfCantChooseComb[0];
                        $CantSelectEsId=$ArrOfCantChooseComb[1];
                        if(in_array($SingleCantSubject,$ArrFinalMustCantChooseComb) and in_array($CantSelectOpCode,$ArrOpCodeSelected))
                        {
                            $SelectedSubjectName=$SubMasterEsNm[array_search($OfferSingleEsIdSave,$SubMasterEsId)];
                            $MustSelectSubjectName=$SubMasterEsNm[array_search($CantSelectEsId,$SubMasterEsId)];

                            new_alert('fa fa-warning', 'WARNING', 'Dear User, <br>Selection of <font color="red"><u>'.$MustSelectSubjectName.'</u></font> subject is not allowed  with <font color="red"><u>'.$SelectedSubjectName.'</u></font> subject...!', 'Red', 'close');
                            exit();
                        }
                    }
                }
            }
        }

        foreach($CompGroupCode as $CompIndex => $SingleComp)
        {
            if(in_array($SingleComp,$FinArrOfOpCode))
            {
                $ArrCompEsId[]=$CompGroupEsId[$CompIndex];
                $ArrCompOpCode[]=$SingleComp;
            }
        }

        if(!empty($ArrFinalEsIdSave))
        {
            $ArrElgEsId=array_merge($ArrElgEsId,$ArrFinalEsIdSave);
            $ArrElgEsIdOp=array_merge($ArrElgEsIdOp,$ArrOpCodeSelected);
        }

        if(!empty($ArrCompEsId))
        {
            $ArrElgEsId=array_merge($ArrElgEsId,$ArrCompEsId);
            $ArrElgEsIdOp=array_merge($ArrElgEsIdOp,$ArrCompOpCode);
        }
        
        $AdmEsId="|";
        $AtndEsId="|";
        $ExmEsId="|";
        $StuAcadOpCode="|";
        foreach($ArrElgEsId as $Index => $EsId)
        {
            $AdmEsId=$AdmEsId."".$EsId."|";
            $AtndEsId=$AtndEsId."".$EsId."|";
            $ExmEsId=$ExmEsId."".$EsId."|";
            $StuAcadOpCode=$StuAcadOpCode."".$ArrElgEsIdOp[$Index]."|";
        }
    }

    $StuAcadEsId=$AdmEsId;
    if(SHOW_SUB_IN_TAB_FORM=='True' and $StuAcadEmId!='' and ( $_SESSION['uniq_id']=='' OR PARAM_CONFIG_MODE == 'SSUHS'))
    {
        if($StuAcadEsId==''){
            new_alert('fa fa-warning', 'Warning', 'Subject Selection Compulsory...!', 'Red', 'close','','','','');
            exit(); 
        }
    }

    if($StuAcadId=='')
    {
        $ChkDuplicate=get_val("select StuAcadId from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadCoId='$StuAcadCoId' limit 1","StuAcadId");
        if(!empty($ChkDuplicate))
        {
            $FailureMessage="Admission Is Already Taken For Mentioned Course.Please Select Other Course...!";
        }
        else
        {
            if($StuWrkFlwMode=='2')
            {
                $VacantCount=ToChkIntakeCapacity($sel_session,$StuAcadFacId,$StuAcadCoLvl,$StuAcadCoId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId);
                
                if($VacantCount > 0)
                {
                    $SqlAcademicDetails="INSERT INTO `TabStuAcademic`(`StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuAcadEsId`, `StuAcadOpCode`,`StuType`,`StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`,`StuAcadCoCat`) VALUES ('$StuUniqId', '$StuRgNo', '$StuAdmType', '$StuAcadFacId', '$StuAcadCoLvl', '$StuAcadCoId', '$StuAcadBrId', '$StuAcadEmId', '$StuAcadCgId', '$StuAcadEsId', '$StuAcadOpCode','$StuType','1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId','$StuAcadCoCat')";
                    $ResAcademicDetails=fexecute($SqlAcademicDetails);
                    $LastInsId=$conn->insert_id;
                    ?>
                    <script>$("#StuAcadId").val("<? echo $LastInsId; ?>");$('.NextAcadTab').show();</script><?
                    $SuccessMessage="Student Academic Details Saved Successfully...!";
                    $FailureMessage="Unable To Save Student Academic Details...!";
                }
                else
                {
                    new_alert('fa fa-warning', 'Warning', 'Dear Student ,Course Intake Capacity Has Been Fulled...!', 'Red', 'close','','','','');exit();
                } 
            }
            else
            {
                $SqlAcademicDetails="INSERT INTO `TabStuAcademic`(`StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuAcadEsId`, `StuAcadOpCode`,`StuType`,`StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`,`StuAcadCoCat`) VALUES ('$StuUniqId', '$StuRgNo', '$StuAdmType', '$StuAcadFacId', '$StuAcadCoLvl', '$StuAcadCoId', '$StuAcadBrId', '$StuAcadEmId', '$StuAcadCgId', '$StuAcadEsId', '$StuAcadOpCode','$StuType', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId','$StuAcadCoCat')";
                $ResAcademicDetails=fexecute($SqlAcademicDetails);
                $LastInsId=$conn->insert_id;
                ?>
                <script>$("#StuAcadId").val("<? echo $LastInsId; ?>");$('.NextAcadTab').show();</script><?
                $SuccessMessage="Student Academic Details Saved Successfully...!";
                $FailureMessage="Unable To Save Student Academic Details...!";
            
            }

            
        } 
    }
    else
    {
        $ChkDuplicate=get_val("select StuAcadId from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadCoId='$StuAcadCoId' and StuId!='$StuId' limit 1","StuAcadId");
        if(!empty($ChkDuplicate))
        {
            $FailureMessage="Admission Is Already Taken For Mentioned Course.Please Select Other Course...!";
        }
        else
        {
            $SqlAcademicDetails="UPDATE `TabStuAcademic` SET `StuAdmType`='$StuAdmType', `StuAcadFacId`='$StuAcadFacId', `StuAcadCoLvl`='$StuAcadCoLvl', `StuAcadCoId`='$StuAcadCoId', `StuAcadBrId`='$StuAcadBrId', `StuAcadEmId`='$StuAcadEmId', `StuAcadCgId`='$StuAcadCgId', `StuAcadEsId`='$StuAcadEsId', `StuAcadOpCode`='$StuAcadOpCode',`StuType`='$StuType', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuAcadCoCat` = '$StuAcadCoCat' WHERE `StuAcadId`='$StuAcadId' LIMIT 1";
            $ResAcademicDetails=fexecute($SqlAcademicDetails);
            $SuccessMessage="Student Academic Details Updated Successfully...!";
            $FailureMessage="Unable To Update Student Academic Details...!";
            ?><script>$('.NextAcadTab').show();</script><?
        }
    }
    
    if($ResAcademicDetails)
    {
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabAcadDets; ?>');
            </script><?
        }
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
elseif($SpclValue=='GetCoCat')
{ 
    // Mamta
    unset($ArrCoAidedUnaided);
    unset($ArrCoAidedUnaidedName);
    $StuAcadCoCat = $GetCourseCatType = get_val("SELECT CoCate FROM `Courses` WHERE CfCoId = '$StuAcadCoId' LIMIT 1","CoCate");

    $CoCon = " AND CdCode IN ('A','U')";
    if(!empty($GetCourseCatType))
    {
        $CoCon .= " AND CdId = '$GetCourseCatType'";
    }
    $SqlAidedUnaidedCo = "SELECT CdDesc,CdId FROM `codes` WHERE `CdType` = 'CO_CATE' $CoCon";
    $ResAidedUnaidedCo = fexecute($SqlAidedUnaidedCo);
    while($GetAidedUnaidedCo = farray_fetch($ResAidedUnaidedCo))
    {
        extract($GetAidedUnaidedCo);
        $ArrCoAidedUnaided[] = $CdId;
    }

    if(in_array($GetCourseCatType,$ArrCoAidedUnaided))
    {
        SelectCodes($CoCon,"0","form-control input-sm","StuAcadCoCat",'','1',"Course Category","CO_CATE");
    }
    else 
    {
        //echo "Not Defined";
    }
}
?>