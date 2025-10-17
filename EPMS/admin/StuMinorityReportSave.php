<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($SpclValue=="Session")
{
    
    if ($sel_session != '')
    {
        ?><script>$(".abc").show();$("#Entpdf").show();</script><?
        include 'StuMinorityReportTbl.php';
    }
    else
    {
        ?><script>$(".abc").hide();$("#Entpdf").hide();</script><?
    }
}
?>