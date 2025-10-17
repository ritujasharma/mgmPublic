<?session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgCoStatReoprtSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgCoStatReoprtSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")');
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ClgCoStatReoprtSave.php","#MyForm","#TdBranch","",".body_overlay","Course")');
}

elseif($_REQUEST['spcl_value']=='Course')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgCoStatReoprtSave.php","#MyForm","#TdExam","",".body_overlay","Branch")');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
   /*  ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    } */
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgCoStatReoprtSave.php","#MyForm","#ShowList","",".body_overlay","ShowList")');
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    include("ClgCoStatReoprtTbl.php");
}


?>