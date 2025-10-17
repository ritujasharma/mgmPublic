<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$EntryBy=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$EntryTime=date('Y-m-d h:i:sa');

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrFlush=['CapConfigAdmModeType','CapConfigAdmModeLevel'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='DeleteCap')
{
    $CapConfigId=$_GET['del_id'];
	//$CheckDependency[]=ReferentialIntegrity("ExamSub","EsId","EsEmId","$del_id","1"," and EntryStat='1'");
    $SqlCapConfDelete="UPDATE PreAdmCapConfig set CapConfigStat='0' where CapConfigId='$CapConfigId' limit 1";
    $ResCapConfDelete=fexecute($SqlCapConfDelete);

    ?><script>ajax_combo3("PreAdmCapListViewSave.php","#CapConfigList","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    if($ResCapConfDelete)
    {
        new_alert('fa fa-success', 'Success', 'CAP Details Deleted Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Cap Details...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
elseif($_GET['spcl_value']=='ShowDefExam')
{
    include("PreAdmCapListViewTbl.php");
}
?>