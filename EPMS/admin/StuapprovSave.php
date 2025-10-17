<?php
session_start();
echo $CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("StuapprovSave.php","#myform","#TdCollege","",".body_overlay","Course1")';//admin
if($_SESSION['CgId']!="" or PARAM_CONFIG_MODE=='MUHS')//college
{
    $ShowStudListFunc='ajax_combo3("StuapprovSave.php","#myform","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");
        $("#sel_college").trigger("chosen:updated"); </script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuapprovSave.php","#myform","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); $("#sel_college").trigger("chosen:updated"); </script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";

    select_college("1","","","form-control input-sm chosen","",$condition,"College",'ajax_combo3("StuapprovSave.php","#myform","#TdBranch","",".body_overlay","Course2");');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuapprovSave.php","#myform","#TdExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuapprovSave.php","#myform","#StudentList","",".body_overlay","StuData")');
}
elseif($_REQUEST['spcl_value']=='StuData')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
    include("StudApprovTbl.php");
}
?>