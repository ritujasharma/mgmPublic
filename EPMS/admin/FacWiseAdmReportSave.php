<?
require_once("../shared/shared_files.php");
extract($_POST);
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="Session")
{
    ?><script>$("#Entpdf").show();</script><?
    $ArrBlank=["FacId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $FacId = '';
    include("FacWiseAdmReportTbl.php");
}
elseif($SpclValue=="Faculty")
{
    ?><script>$(".abc").hide(); $(".abc").show(); $("#Entpdf").show(); </script><?
    include("FacWiseAdmReportTbl.php");
}
?>