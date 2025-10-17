<?session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").hide();</script><?
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    /* ?><label style="padding-left:0;" class="control-label" for="textinput">Course</label><? */
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdBranch","",".body_overlay","Course");',"","","","","","","","","1","");

    //select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdBranch","",".body_overlay","ShowList")'); 
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    ?><script>$(".abc").show();</script><?
    include("SemWiseSubListTbl.php");
  // include("SemWiseSubListTbl2.php");
}


?>