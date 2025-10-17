<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
extract($_POST);

if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}

?>
<script>
    $(".abc2").hide();
    $("#Entpdf").prop("disabled", true);
    $("#btn_generate_mandate").prop("disabled", true);
    $("#mode").val('Add');
</script>
<?
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["ChallanType","sel_session","ExmId","ChallanNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes($condition,"1","form-control input-sm","ChallanType",'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#DivSession","",".body_overlay","ChallanType")',"","Challan Type",'ChallanTyp');
}
elseif($_GET['spcl_value']=='ChallanType')
{
    $ArrBlank=["sel_session","ExmId","ChallanNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($ExmId=="0") 
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#ShowList","",".body_overlay","ShowList")',"1");
    }
    else
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#DivExamination","",".body_overlay","Session")',"1");
    }
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","ChallanNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#ShowList","",".body_overlay","ShowList")',"","1");
}
elseif($_GET['spcl_value']=='ShowList')
{
    $ArrBlank=["ChallanNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if ($ExmId!="") 
    {
        ?>
        <script>
            $(".abc2").show();
            $("#Entpdf").prop("disabled", false);
        </script>
        <?
        require_once("AdmFeesChallanListTbl.php");
    }
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    
    $ValidArray=["ChallanNumberSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    ?><script>$(".abc2").show();</script><?
    require("AdmFeesChallanListTbl.php");
}
?>