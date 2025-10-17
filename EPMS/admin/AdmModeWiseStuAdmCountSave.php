<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="Session")
{
    ?><script>$(".abc").hide();$("#Entpdf").hide();</script><?
    $ArrHtmlEle = ['AdmModeType','AdmModeLevel'];
    foreach($ArrHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
if($SpclValue=="AdmissionMode")
{
    ?><script>$(".abc").hide();$("#Entpdf").hide();</script><?
    $ArrHtmlEle = ['AdmModeLevel'];
    foreach($ArrHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
if($SpclValue=="AdmLevel")
{
    ?><script>$(".abc").show();$("#Entpdf").show();</script><?
    $ArrHtmlEle = ['sel_session','AdmModeType'];
    foreach($ArrHtmlEle as $Element)
    {
    	if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            $SaveDetails="False";
            exit();
        }
    }
    require_once('AdmModeWiseStuAdmCountTbl.php');
}

?>