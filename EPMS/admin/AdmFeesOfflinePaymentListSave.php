<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

extract($_POST);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);

?>
<script>
    $(".abc").hide();
    $(".abc1").hide();
    $("#Entpdf").prop("disabled", true);
</script>
<?
if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty", "sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#HiddFeeFormType").val("<?echo $FeeFormType;?>");</script><?
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivExamination","",".body_overlay","Session")',"1");
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$DisableExm,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowList","",".body_overlay","ShowList")',"","","","1");
}
elseif($_GET['spcl_value']=='ShowList')
{
    if ($sel_course!='') 
    {
        ?>
            <script>
                $(".abc").show();
                $(".abc1").show();
                $("#Entpdf").prop("disabled", false);
            </script>
            <script>
                ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowList","",".body_overlay","StuPaymentList");
            </script>
        <?
    }
    
}
elseif($_GET['spcl_value']=='StuPaymentList')
{
    ?>
    <script>
        $(".abc").show();
        $(".abc1").show();
        $("#Entpdf").prop("disabled", false);
    </script>
    <script>
        ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowPaidStudList","",".body_overlay","ShowPaidStudList");
    </script>
    <?
    require_once("AdmFeesOfflinePaymentListTbl.php");
}
elseif($_GET['spcl_value']=='ShowPaidStudList')
{
    ?>
        <script>
            $(".abc").show();
            $(".abc1").show();
        </script>
    <?
    require_once("AdmFeesOfflinePaidPaymentList.php");
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    $ValidArray=["AppNumberSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($AppNumberSearch!="") 
    {
        ?>
        <script>
            $(".abc").show();
            $(".abc1").show();
        </script>
        <?
        require("AdmFeesOfflinePaymentListTbl.php");
    } 
}
?>