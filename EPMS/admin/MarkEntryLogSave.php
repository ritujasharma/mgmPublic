<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($login_id=='')
{
    $login_id=$HidLoginId;
}

?><script>$("#rowcount").val('');</script><?

$ShowStudListFunc='ajax_combo3("MarkEntryLogSave.php","#StudMarksLog","#TdBranch","",".body_overlay","Course2")'; 
if($_REQUEST['spcl_value']=='Session')
{
    ?><script> $(".abc").hide(); </script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MarkEntryLogSave.php","#StudMarksLog","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script> $(".abc").hide(); </script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MarkEntryLogSave.php","#StudMarksLog","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script> $(".abc").hide(); </script><?
    $ArrBlank=["sel_course","sel_branch","EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>  $(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("MarkEntryLogSave.php","#StudMarksLog","#TdExam","",".body_overlay","Branch")','','1');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>  $(".abc").hide(); </script><?
    $ArrBlank=["EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($RevalMode=='Reval')
    {
        $CondEmId = " and CfIsReval='1'";
    }
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("MarkEntryLogSave.php","#StudMarksLog","#SaveMsg","",".body_overlay","Exam")','','','','1');
}

elseif($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=["RgNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ViewMarksList')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","RgNo"];
    foreach($ArrBlank as $Element)
    {
       if(empty($$Element))
       {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter / Select Fields...!', 'Red', 'close');exit();
       }
    }
   include 'MarkEntryLogTbl.php';
}
