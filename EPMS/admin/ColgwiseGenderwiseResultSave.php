<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

?><script>$(".abc").hide();</script><?

if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId", "sel_faculty", "sel_course","sel_college","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course","sel_college","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_college","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#DivCollage","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_college","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span><?
    $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    select_college("1","","","form-control input-sm chosen","",$condition,"",'ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#Divbranch","",".body_overlay","Collage");',$compl,"1","",$IncludeCgCode,"","1"); 
}
elseif($_GET['spcl_value']=='Collage')
{
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#DivExam","",".body_overlay","Branch")'); 
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ColgwiseGenderwiseResultSave.php","#StudPassRpt","#ShowList","",".body_overlay","Exam")');
}
elseif($_GET['spcl_value']=='Exam')
{
    if($EmId!='')
    {
        ?> <script>$(".abc").show();</script><?
        require_once("ColgwiseGenderwiseResultTblKKSU.php");
    }
    
}
?>
