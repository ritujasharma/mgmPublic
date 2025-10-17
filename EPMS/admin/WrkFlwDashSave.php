<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    ?><script>$("#ShowList").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ShowList").hide();</script><?
    ?><script>ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#ShowList","",".body_overlay","ShowList");</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    ?><script>$("#ShowList").hide();</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ShowList").hide();</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','WrkFlwId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ShowList").hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#ShowList","",".body_overlay","ShowTbl")');
}

if($_GET['spcl_value']=='ShowTbl')
{
    ?><script>$("#ShowList").show();</script><?
    include("WrkFlwDashTbl.php");
}
?>