<?php
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>
    $(".myTable").hide();
</script>
<?php
if($_GET['spcl_value']=='Session')
{
	$ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
	$ArrBlank=["sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm","#DivCollege","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
	$ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']!='')
    { 
    	$CgId = $_SESSION['CgId'];
    	$ColgCondition=" and CfCgId='$CgId'";
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' $ColgCondition)";
    select_college("1","","","form-control input-sm",$ColgDisabled,$Condition,"",'ajax_combo3("PayAdmFeeOnlineByClgSave.php","#PayAdmFeeOnlnByClgForm", "#ShowList", "", ".body_overlay", "ShowList")',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    if ($sel_college!="") 
    {
        ?>
        <script>
            $(".myTable").show();
        </script>
        <?
        include("PayAdmFeeOnlineByClgTbl.php");
    }
}