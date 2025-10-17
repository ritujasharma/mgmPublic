<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($_SESSION['CgId']!='')
{ 
	$sel_college=$_SESSION['CgId']; // For College Login...
}
?><script>$("#Entpdf").hide();$(".abc").hide();</script><?php

if($SpclValue=="Session")
{
    $ArrBlank=["FacId", "ExmId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#DivFaculty","",".body_overlay","ExamName")','','1');
    exit;
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["FacId","sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("input[name='ExmType']").prop('checked', false);</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#SaveMessage","",".body_overlay","Faculty")',"","FacId","FacId","1");
    exit;
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    if($_SESSION['CgId']!='')
    {
       $condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
    }
    if($_SESSION['CgId']=='')
    { 
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#DivCollege","",".body_overlay","ShowCollege");',"","","","","","","","1","","","1","1");
        $condition="";
    }
    else
    {
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#DivBranch","",".body_overlay","College");',"","","","","","","","1","","","1","1");
    }
   
}
elseif($SpclValue=="College")
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    select_branch("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#DivExam","",".body_overlay","Branch");',"",'',"1","");
}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    // $Condition=$Condition." and (EmSrNo='1' or EmLatEntry='Y')";
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#SaveMessage","",".body_overlay","Exam");',"","","0","");
}
elseif($SpclValue=="Exam")
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    $ArrBlank=["sel_college","sel_branch", "EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("SELECT SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (SELECT CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (SELECT CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfLevelId='$sel_level' and EntryStat='1')";
    }
    select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("EmFormStuListSave.php","#StuEmFormList","#DivBranch","",".body_overlay","College");');
    $Condition="";
}
elseif($SpclValue=="ShowStudList")
{
    if ($sel_session == '' OR $ExmId == '' OR $FacId == '') 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year, Faculty, Name of Examination & Course Level...!', 'Red', 'close');
        exit();
    }
    ?><script>$("#Entpdf").show(); $(".abc").show(); </script> <?php require("EmFormStuListTbl.php"); 
}
?>
<script type="text/javascript">
$(".chosen").chosen();
</script>
