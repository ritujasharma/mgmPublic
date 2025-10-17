<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#abc").hide();$("#Entpdf").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='td_faculty')
{
    $HtmlArray=['sel_faculty','EntId','District','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_CetType","",".body_overlay","td_CetType")');
}
elseif($_REQUEST['spcl_value']=='td_CetType')
{
    $HtmlArray=['EntId','District','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectCetType(" FacId='$sel_faculty'","1","form-control input-sm","EntId",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_District","",".body_overlay","td_District")',$compl,"CET Type");
}
elseif($_REQUEST['spcl_value']=='td_District')
{
    $HtmlArray=['District','sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_College","",".body_overlay","td_College")',"1","District","","27","District");
}
elseif($_REQUEST['spcl_value']=='td_College')
{
    $HtmlArray=['sel_college'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $condition=" where CfDsId='$District'";
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#ShowStudList","",".body_overlay","ShowStudList")');
}
elseif($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$("#abc").show();$("#Entpdf").prop("disabled", false);</script><?
    include("CetStudMarkListTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>