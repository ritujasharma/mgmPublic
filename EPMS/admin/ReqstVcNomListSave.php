<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$DefTime=date('Y-m-d h:i:sa');
$WrkFlwId="1";
$RoleId=$_SESSION['UsrRoleId'];

if($_GET['spcl_value']=='Approve')
{
    //$VcNomStat=get_val("select VcNomStat from CtAdvtMaster where AdvtId='$AdvtId' limit 1","VcNomStat");
    $VcNomStat=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$RoleId' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
    $WrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwPId='$VcNomStat' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwOrder");
    $IncreaseOrder=$WrkFlwOrder+1;
    $WrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwOrder='$IncreaseOrder' and WrkFlwId='$WrkFlwId' limit 1","WrkFlwPId");
    $UpdCtAdvtMaster="update CtAdvtMaster set VcNomStat='$WrkFlwPId' where AdvtId='$AdvtId' limit 1";
    $ResCtAdvtMaster=fexecute($UpdCtAdvtMaster);

    if($ResCtAdvtMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Request For VC Nominee Approved Successfully..!', 'Green', 'close','ReqstVcNom.php');
    }
    else
    {

    }
}