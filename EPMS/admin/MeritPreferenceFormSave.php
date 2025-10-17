<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuUniqId=$_SESSION['uniq_id'];
$loginId=$_SESSION['login_id'];

$SqlCetCourse="select distinct(CfCoId),CfBrId from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CoAdmMode='2') and SnSrNo='$SnSrNo'";
$ResCourse=fexecute($SqlCetCourse);
while($GetCourset=farray_fetch($ResCourse))
{
    extract($GetCourset);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfBrId[]=$CfBrId;
}
foreach($ArrCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrCfBrId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId;
}
$ArrOfCoBrApplied=explode('-',$ApplyCourse);
$AppliedCourse=$ArrOfCoBrApplied[0];
$AppliedBranch=$ArrOfCoBrApplied[1];

if ($_REQUEST['spcl_value']=='course') 
{
    $HtmlArray=['sel_course','DistrictId','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }?>
    <label>Select Course<font color='red'>*</font></label>
    <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#Dist","",".body_overlay","Dist");'>
    <option value="">Select</Option>
    <?
    foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
    {
    ?>
    <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
    <?
    }
    ?>
    </select>
    <?
}
elseif($_REQUEST['spcl_value']=='Dist')
{
    $HtmlArray=['DistrictId','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?>
    <label>District<font color='red'>*</font></label>
    <? select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#TdCollege","",".body_overlay","TdCollege");',"1","DistrictId","",'27',"0");
}
elseif($_REQUEST['spcl_value']=='TdCollege')
{
    $HtmlArray=['sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    select_college("0","","","form-control input-sm chosen",$disabled," where CfDsId='$DistrictId' and CgId in (select CfCgId from cocolleges where CfCoId='$AppliedCourse') ","",'',"1"); 
}
elseif($_REQUEST['spcl_value']=='SavePreference')
{
    $HtmlArray=['sel_faculty','ApplyCourse','DistrictId','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    $ChekDuplicate1=get_val("select MeritPrefId from CtMeritPrefMaster where SnNo='$StuSnNo' and StuId='$StuId' and CfCoId='$AppliedCourse' and CgId='$sel_college' and PrefStat='1' limit 1","MeritPrefId");
    if($ChekDuplicate1!='')
    {
        $HtmlArray=['sel_faculty','ApplyCourse','DistrictId','sel_college'];
        foreach($HtmlArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        new_alert('fa fa-warning', 'WARNING', 'Duplicate College Found...!', 'Red', 'close','','','');
        exit();
    }

    $DateOfBirth=get_val("select StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuBirthDate");
    $Tie1=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='2' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");
    $Tie2=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='-112' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");
    $Tie3=get_val("select StuQualPercent from TabStuQualification where StuQualLvl='-111' and StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E' order by StuQualId desc limit 1","StuQualPercent");


    $SqlInsertCetPref="insert into `CtMeritPrefMaster`(`MeritPrefId`, `SnNo`, `StuCetId`, `StuId`, `StuUniqId`, `StuRollNo`, `EntId`, `CfCoId`, `CfBrId`, `CgId`, `PrefNo`, `Tie1`, `Tie2`, `Tie3`, `Tie4`, `Tie5`, `DateOfBirth`,`PrefStat`, `EntryBy`, `EntryStat`, `EntryTime`,`PrefApprStat`,`JoinStat`) values ('','$StuSnNo','','$StuId','$StuUniqId','$StuRollNo','','$AppliedCourse','$AppliedBranch','$sel_college','','$Tie1','$Tie2','$Tie3','$Tie4','$Tie5','$DateOfBirth','1','$loginId','E','$CurrentTime','N','0')";
    $ResInsertCetPref=fexecute($SqlInsertCetPref);

    $HtmlArray=['sel_faculty','ApplyCourse','DistrictId','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResInsertCetPref)
    {
        new_alert('fa fa-check', 'SUCCESS', 'College Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save College...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowPrefList')
{
    include("MeritPreferenceFormList.php");
}
elseif($_REQUEST['spcl_value']=='DeleteRecord')
{
    $HtmlArray=['ApplyCourse','DistrictId','sel_college','CetPrefNo'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $DelId=$_REQUEST['del_id'];
    $SqlDelPref="update CtMeritPrefMaster set PrefStat='0' where MeritPrefId='$DelId' limit 1";
    $ResDelPref=fexecute($SqlDelPref);
    ?><script>ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#ShowPrefList","",".body_overlay","ShowPrefList");</script><?
    if($ResDelPref)
    {
        new_alert('fa fa-check', 'SUCCESS', 'College Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete College Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>