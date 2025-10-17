<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
// if($_SESSION['CgId']!='')
// {
//     $sel_college=$_SESSION['CgId']; // For College Login...
// }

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
    
    require("CatWiseAdmReportTbl.php");
}

?>