<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrOfFlush=['AdmModeType','AdmModeLevel','PreAdmWrkFlwId'];
    foreach($ArrOfFlush as $SingleFlushElement)
    {
        ?><script>$("#<? echo $SingleFlushElement;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='FlushTextBoxes1')
{
    ?><script>$(".abc").hide();</script><?
    $ArrOfFlush=['AdmModeLevel','PreAdmWrkFlwId'];
    foreach($ArrOfFlush as $SingleFlushElement)
    {
        ?><script>$("#<? echo $SingleFlushElement;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='PreAdmissionWrkFlw')
{
    ?><script>$(".abc").hide();</script><?
    $ArrOfFlush=['PreAdmWrkFlwId'];
    foreach($ArrOfFlush as $SingleFlushElement)
    {
        ?><script>$("#<? echo $SingleFlushElement;?>").val("");</script><?
    }
    SelectPreAdmWrkFlw($condition,'1',"form-control input-sm",'PreAdmWrkFlwId','return ajax_combo3("PreAdmWorkflowMgmtSave.php","#PreAdmWorkflowMgmt","#ShowList","",".body_overlay","ShowList");','1','Workflow Process',$CdType,$disabled,$multicheckbox);
}
elseif($_GET['spcl_value']=='ShowList')
{
	?><script>$(".abc").show();</script><?
    include('PreAdmWorkflowMgmtTbl.php');
}
elseif($_GET['spcl_value']=='SavePreAdmWrkFlw')
{
    if(sizeof($ArrAdmModeId)>1 or empty($ArrAdmModeId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Only One Admission Mode Child...!', 'Red', 'close','','','');
        exit();
    }
    else 
    {
        $SqlPreAdmWrkFlw="select PreAdmWrkFlwAction, PreAdmWrkFlwAlert from PreAdmWrkFlwMaster where PreAdmWrkFlwId='$PreAdmWrkFlwId' limit 1";
        $ResPreAdmWrkFlw=fexecute($SqlPreAdmWrkFlw);
        $GetPreAdmWrkFlw=farray_fetch($ResPreAdmWrkFlw);
        extract($GetPreAdmWrkFlw);

        foreach($ArrAdmModeId as $CShAdmModeId)
        {
            $CheckDuplicate=get_val("select CShId from CoSchedules where CShSnNo='$sel_session' and CShAdmModeId='$CShAdmModeId' limit 1","CShId");
            if($CheckDuplicate=='')
            {
                $SqlInsert="INSERT INTO CoSchedules (`CShId`, `CShSnNo`, `CShAdmModeId`, `CShCoCode`, `CShStatus`, `CShSpFlag`, `CShLockId`, `CShSnName`) VALUES ('','$sel_session','$CShAdmModeId','NA','$PreAdmWrkFlwId','NA','0','NA')";
                $ResInsert=fexecute($SqlInsert);
            }
            else 
            {
                $SqlUpdate="UPDATE CoSchedules set CShStatus='$PreAdmWrkFlwId' where CShId='$CheckDuplicate' limit 1";
                $ResUpdate=fexecute($SqlUpdate);
            }
            include($PreAdmWrkFlwAction);
        }
        ?><script>ajax_combo3("PreAdmWorkflowMgmtSave.php","#PreAdmWorkflowMgmt","#ShowList","",".body_overlay","ShowList");</script><?
        new_alert('fa fa-check', 'Success', $PreAdmWrkFlwAlert, 'Green', 'close','','','','');
        exit();
    }
}
?>