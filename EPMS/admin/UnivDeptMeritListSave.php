<?
session_start();
$CgId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#abc").hide();</script><?
$ShowStudListFunc='ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $sel_college=$CgId;
    $ShowStudListFunc='ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#SaveMsg","",".body_overlay","Course2")','1');
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["QualUniType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$("#abc").show();</script><?
    include("UnivDeptMeritListTbl.php");
}
elseif($_REQUEST['spcl_value']=='Save')
{
    // Validation Starts...
    $ValidArray=["sel_session", "sel_faculty", "sel_course", "sel_college", "QualUniType"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    foreach($ArrMeritId as $Index => $MeritId)
    {
        $UpdUnivDeptMeritMaster="update UnivDeptMeritMaster set CfBrId='$BrId' where MeritId='$MeritId' limit 1";
        $ResUnivDeptMeritMaster=fexecute($UpdUnivDeptMeritMaster);
        //if(!in_array($MeritId, $ArrAdmConfirmMeritId))
        {
            $StuUniqId=$ArrStuUniqId[$Index];
            $StuMobNo=$ArrStuMobNo[$Index];
            $BrId=$_REQUEST['BrId_'.$MeritId];
            if($BrId!='')
            {
                $EmId=get_val("select EmId from Exams where CfBrId='$BrId' and CfCoId='$sel_course' and EmSrNo='1' limit 1","EmId");
                if($EmId==0 or $EmId=='')
                {
                    ?><script>ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
                    new_alert('fa fa-warning', 'WARNING', 'Please Define Exam Master...!', 'Red', 'close','','','');
                    exit();
                }

                $UpdUnivDeptMeritMaster="update UnivDeptMeritMaster set CfBrId='$BrId' where MeritId='$MeritId' limit 1";
                $ResUnivDeptMeritMaster=fexecute($UpdUnivDeptMeritMaster);

                $CfLevelId=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");

                $StuAcadId=get_val("select StuAcadId from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadFacId='$sel_faculty' and StuAcadCoLvl='$CfLevelId' and StuAcadCoId='$sel_course' and StuAcadCgId='$sel_college' and StuStat='1' limit 1","StuAcadId");
                if($StuAcadId=="")
                {
                    $SqlAcad="INSERT INTO `TabStuAcademic`(`StuUniqId`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuUniqId', '1', '$sel_faculty', '$CfLevelId', '$sel_course', '$BrId', '$EmId', '$sel_college', '1', 'E', '$login_id', '$CurrentTime')";
                    $ResAcad=fexecute($SqlAcad);
                }
                else
                {
                    $UpdAcad="UPDATE `TabStuAcademic` SET `StuAcadBrId` = '$BrId', `StuAcadEmId` = '$EmId' WHERE `StuAcadId` = '$StuAcadId' LIMIT 1";
                    $ResAcad=fexecute($UpdAcad);
                }

                $UWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='1' limit 1","WrkFlwPId");
                $UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `StuWrkFlwMode` = '1', `EntryRemark` = '', `EntryStat` = '$UWrkFlwPId', `RejectStat` = 'N' WHERE `StuUniqId` = '$StuUniqId' and StuWrkFlwMode!='1' LIMIT 1";
                $ResTabStuPersonal=fexecute($UpdTabStuPersonal);

                if($ResAcad)
                {
                    $Upd="update UnivDeptMeritMaster set AllotIcr='2' where MeritId='$MeritId' limit 1";
                    $ResUpd=fexecute($Upd);

                    $CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");

                    // Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, Your Admission Is Confirmed In ".$CgName." College. From: ". MSG_SENDER .".");
                    TEXT_MSG($StuMobNo, $TextMessage);
                }
            }
            else
            {
                $UpdUnivDeptMeritMaster="update UnivDeptMeritMaster set CfBrId='$BrId' where MeritId='$MeritId' limit 1";
                $ResUnivDeptMeritMaster=fexecute($UpdUnivDeptMeritMaster);

                $CfLevelId=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");
                $StuAcadId=get_val("select StuAcadId from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadFacId='$sel_faculty' and StuAcadCoLvl='$CfLevelId' and StuAcadCoId='$sel_course' and StuAcadCgId='$sel_college' and StuStat='1' limit 1","StuAcadId");
                if($StuAcadId!='')
                {
                    $UpdAcad="UPDATE `TabStuAcademic` SET `StuStat` = '0' WHERE `StuAcadId` = '$StuAcadId' LIMIT 1";
                    $ResAcad=fexecute($UpdAcad);
                }

                $UWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='1' limit 1","WrkFlwPId");
                $UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `StuWrkFlwMode` = '1', `EntryRemark` = '', `EntryStat` = '$UWrkFlwPId', `RejectStat` = 'N' WHERE `StuUniqId` = '$StuUniqId' and StuWrkFlwMode!='1' LIMIT 1";
                $ResTabStuPersonal=fexecute($UpdTabStuPersonal);

                if($ResAcad)
                {
                    $Upd="update UnivDeptMeritMaster set AllotIcr='0' where MeritId='$MeritId' limit 1";
                    $ResUpd=fexecute($Upd);

                    $CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");

                    // Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, Your Admission Is Cancelled In ".$CgName." College. From: ". MSG_SENDER .".");
                    TEXT_MSG($StuMobNo, $TextMessage);
                }
            }
        }
    }

    if($ResUnivDeptMeritMaster)
    {
        ?>
        <script>
            ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#ShowStudList","",".body_overlay","ShowStudList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Admission Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        ?>
        <script>
            ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#ShowStudList","",".body_overlay","ShowStudList");
        </script>
        <?
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Admission Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>