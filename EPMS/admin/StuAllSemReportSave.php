<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();$("#excel").hide();</script><?
    if ($sel_session == '')
    {
        ?><script>$(".abc").hide(); $("#excel").hide(); </script><?
    }
    else
    {
        ?><script>$(".abc").hide(); $(".abc").show(); $("#excel").show(); </script><?
    }
    require("StuAllSemReportTbl.php");
}

?>