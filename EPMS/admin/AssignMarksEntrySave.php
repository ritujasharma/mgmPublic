<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdBranch","",".body_overlay","Course2")','','','','1');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#TdCollegeUser","",".body_overlay","CollegeUser")');
}

if($_REQUEST['spcl_value']=='CollegeUser' and $EmId!='')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["UserId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // a.UsrRole='R1' or 
    SelectUser(" and ( a.UsrRole='R77' ) and a.CgId='$sel_college'","1","form-control input-sm",'UserId','ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#StudentList","",".body_overlay","ShowSubjectMaster")',$compl,"User",$disabled);
}

if($_REQUEST['spcl_value']=='ShowSubjectMaster' and $UserId!='')
{
    ?><script>$(".abc").show();</script><?
    include("AssignMarksEntryTbl.php");
}

if($_REQUEST['spcl_value']=='SaveMarksAssignment')
{
    $ArrUserIdLogId=array_filter(explode("-",$UserId));
    $SqlUpdateMarksEntryUser="update MarksEntryUser set MeStat='0' where MeExmId='$ExmId' and MeEmId='$EmId' and MeUserId='$ArrUserIdLogId[0]' and MeLoginId='$ArrUserIdLogId[1]' and MeStat='1'";
    $ResUpdateMarksEntryUser=fexecute($SqlUpdateMarksEntryUser);

    foreach($ArrAssignSubHead as $SingleAssignHead)
    {
        $ArrOfSingleChildEsId=array_filter(explode("|",$SingleAssignHead));
        $SqlMarksEntryUser="INSERT INTO `MarksEntryUser`(`MeExmId`, `MeEmId`, `MeCgId`, `MeEsId`, `MeChildEsId`, `MeUserId`, `MeLoginId`, `MeStat`, `EntryStat`, `EntryTime`, `EntryBy`) VALUES ('$ExmId', '$EmId', '$sel_college', '$ArrOfSingleChildEsId[1]', '$SingleAssignHead', '$ArrUserIdLogId[0]', '$ArrUserIdLogId[1]', '1', 'E', '$CurrentTime', '$login_id')";
        $ResMarksEntryUser=fexecute($SqlMarksEntryUser);
    }

    ?><script>ajax_combo3("AssignMarksEntrySave.php","#AssignMarksEntry","#StudentList","",".body_overlay","ShowSubjectMaster");</script><?
    if($ResMarksEntryUser or $ResUpdateMarksEntryUser)
    {
        new_alert('fa fa-check', 'Success', 'Marks Entry User Assignement Done Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Marks Entry User Assignement Failed...!', 'Red', 'close','','','','');
        exit();
    }
}
?>