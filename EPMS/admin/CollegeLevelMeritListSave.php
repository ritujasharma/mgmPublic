<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$SnSrNo=GetSnSrNo($sel_session);
?><script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script><?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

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

if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty", "ApplyCourse"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#DivCourse","",".body_overlay","Faculty")');
}
elseif($SpclValue=="Faculty")
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApplyCourse"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <label>Course</label>
        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#SaveMessage","","","Course");'>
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
elseif($SpclValue=="Course")
{
    if($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
    else
    {
        $ArrBlank=["sel_college"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    select_college("1","","","form-control input-sm",$disabled," where CgId in (select CfCgId from cocolleges where CfCoId='$AppliedCourse') ","",'ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#ShowStudList","",".body_overlay","ShowStudList");');
}
elseif($SpclValue=="ShowStudList")
{
    ?><script>$(".abc").hide();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
    if($sel_session!='' and $sel_faculty!='' and $ApplyCourse!='' and $sel_college!='')
    {
        ?><script>$(".abc").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
        require("CollegeLevelMeritListTbl.php");
    }
    $Condition='';
}
elseif($SpclValue=="GenerateMeritList")
{
    $HtmlArray=["sel_session", "sel_faculty", "ApplyCourse", "sel_college"];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $MeritNo=0;
    $SqlGenerateMerit="select MeritPrefId from `CtMeritPrefMaster` where SnNo='$sel_session' and CfCoId='$AppliedCourse' and CfBrId='$AppliedBranch' and CgId='$sel_college' and PrefStat='1' order by Tie1 desc,Tie2 desc,Tie3 desc,Tie4 desc,Tie5 desc, DateOfBirth asc";
    $ResGenerateMerit=fexecute($SqlGenerateMerit);
    while($GetGenerateMerit=farray_fetch($ResGenerateMerit))
    {
        extract($GetGenerateMerit);
        $MeritNo++;
        $SqlUpdMeritNo="update CtMeritPrefMaster set MeritNo='$MeritNo' where MeritPrefId='$MeritPrefId' limit 1";
        $ResUpdMeritNo=fexecute($SqlUpdMeritNo);
    }
	
    ?><script>ajax_combo3("CollegeLevelMeritListSave.php","#CollegeLevelMeritList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    if($ResUpdMeritNo)
    {
        new_alert('fa fa-check', 'SUCCESS', 'College Level Merit List Generated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Generate College Level Merit List...!', 'Red', 'close','','','');
        exit();
    }
}
?>