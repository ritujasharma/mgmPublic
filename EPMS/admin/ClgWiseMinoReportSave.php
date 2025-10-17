<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$CgId=$_SESSION['CgId'];
$CgCode=$_SESSION['CgCode'];
if($SpclValue=="Session")
{
    
    if ($sel_session != '')
    {
        ?><script>$(".abc").show();$("#Entpdf").show();</script><?
        include 'ClgWiseMinoReportTbl.php';
    }
    else
    {
        ?><script>$(".abc").hide();$("#Entpdf").hide();</script><?
    }
}
?>