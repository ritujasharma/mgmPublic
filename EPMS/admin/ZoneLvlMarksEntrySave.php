<?
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
session_start();
$ZoneId=$_SESSION['ZoneId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ZoneLvlMarksEntrySave.php","#ZoneLvlMarksEntry","#MarksEntryData","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='FetchMarksData')
{
    ?><script>$(".abc").show();</script><?
    if($sel_session!='' and $ExmId!='')
    {
        include("ZoneLvlMarksEntryTbl.php");
    }
    else
    {
        echo "<font style='color:red;'><h5><center>Please Select Entire Combination...!</center></h5></font>";
    }
    
}
?>
