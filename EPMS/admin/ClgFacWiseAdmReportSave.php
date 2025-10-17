<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$CgId=$_SESSION['CgId'];
$CgCode=$_SESSION['CgCode'];
if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();$("#Entpdf").hide();</script><?
    if ($sel_session == '')
    {
        ?><script>$(".abc").hide(); $("#Entpdf").hide(); </script><?
    }
    else
    {
        ?><script>$(".abc").hide(); $(".abc").show(); $("#Entpdf").show(); </script><?
    }
    require("ClgFacWiseAdmReportTbl.php");
}

?>