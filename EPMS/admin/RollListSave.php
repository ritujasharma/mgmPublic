<?php
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);
$SpclValue = $_REQUEST['spcl_value'];
?><script>$(".abc").hide();</script><?

if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'", 'ajax_combo3("RollListSave.php","#RollListForm","#Faculty","",".body_overlay","Faculty")');
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch', 'ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    //select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#ShowList","",".body_overlay","ShowTable")');

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#DivCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
    $Condition = " AND CfFcId='$sel_faculty'";
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("RollListSave.php","#RollListForm","#DivBranch","",".body_overlay","branch")',"","","","1");
}
elseif($SpclValue=="branch")
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition = " AND CfCoId='$sel_course'";
    select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("RollListSave.php","#RollListForm","#DivExam","",".body_overlay","exams");',"",'1',"1","");
}
elseif($SpclValue=="exams")
{
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=$Condition." AND CfCoId='$sel_course' AND CfBrId='$sel_branch'";
    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("RollListSave.php","#RollListForm","#ShowList","",".body_overlay","ShowTable");',$label,"","1");
}
elseif($_GET['spcl_value']=='ShowTable')
{
    ?><script>$(".abc").show();</script><?
    //include 'AssignModCriTbl.php';
}
?>
