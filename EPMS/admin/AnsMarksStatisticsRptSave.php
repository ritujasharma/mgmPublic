<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
}
?>
<script>
$("#BtnGenData").prop("disabled",true);
$("#BtnShowData").prop("disabled",true);
</script><?

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","Exminr","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdFaculty","",".body_overlay","Faculty")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_college","Exminr","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdCourse","",".body_overlay","Course")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_course","sel_branch","EmId","sel_college","Exminr","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","chosen form-control input-sm",$disabled,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdBranch","",".body_overlay","branch")','','','','1'); 
}
elseif($_REQUEST['spcl_value']=='branch')
{
    $ArrBlank=["sel_branch","EmId","sel_college","Exminr","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdExam","",".body_overlay","Exam")','','1'); 
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=["EmId","sel_college","Exminr","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdSub","",".body_overlay","Subject")',$label,$value,$IsLabel,"1",""); 
}
elseif($_REQUEST['spcl_value']=='Subject')
{
    $ArrBlank=["sel_college","sel_subject","Exminr"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_subject("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsMarksStatisticsRptSave.php","#AnsStat","#TdCollege","",".body_overlay","Center")',$multicheckbox); 
}
elseif($_REQUEST['spcl_value']=='Center')
{
    $ArrBlank=["sel_college","Exminr"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_college("","1",$size," form-control input-sm",$disabled," where CgId IN (select CapCentId from  BundleMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and BundleStat='1' and EntryStat='1') and CfFcId='$sel_faculty'","CAP Center",'','1',$AllId,$AllLabel,$IncludeCgCode,$name,"2",$NonAff_CgId);
}
elseif($_REQUEST['spcl_value']=='ShowData')
{
    if($sel_session=='' or $ExmId=='' or $sel_faculty=='' or $Exminr=='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year, Examination, Faculty & Examiner...!', 'Red', 'close');
        exit();
    }
    $EvalType='E'.$Exminr;
    include("AnsMarksStatisticsRptTbl.php");
}
?>