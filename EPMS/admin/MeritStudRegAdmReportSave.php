<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

?>
<script>$("#Entpdf").prop("disabled", true);</script>
<?
if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["AdmModeId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType("and  AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritStudRegAdmReportSave.php","#MeritStudRegAdmReport","#ShowList","",".body_overlay","ShowList")','1',"Admission Mode");
}
elseif($_GET['spcl_value']=='ShowList')
{
    ?>
    <script>$("#Entpdf").prop("disabled", false);</script>
    <?
    require_once("MeritStudRegAdmReportTbl.php");
    //require_once("StudRegPaidUnpaidReportTbl.php");
}

?>