<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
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
    $("#abc1").hide();
    $("#abc2").hide();
    $("#Entpdf").prop("disabled", true);
</script>
<?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if ($ExmId=="0") 
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#DivExamination","",".body_overlay","Session")',"1");
    }
    else
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","ShowList")',"1");
    }
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#DivCollege","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","ShowList");
        </script>
    <?
    /*$condition = " where CfFcId ='$sel_faculty'";*/
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
    select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","ShowList");',"",$AllId,$AllLabel,$IncludeCgCode,"","");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    if ($ExmId!='') 
    {
        ?>
        <script>
            $("#abc1").show();
            $("#abc2").show();
            $("#Entpdf").prop("disabled", false);
        </script>
        <?
    }
	require_once("AdmFeesPaymentListTbl.php");

}
elseif($_GET['spcl_value']=='BtnSearch')
{
    
    $ValidArray=["InvoiceNumberSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($InvoiceNumberSearch!="") 
    {
        ?>
            <script>
                $("#abc1").show();
                $("#abc2").show();
            </script>
        <?
        require("AdmFeesPaymentListTbl.php");
    }
    
}
?>