<?
session_start();
$login_id=$_SESSION['login_id'];

require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='SaveAtKtReqSub')
{
	$ValidArray=["sel_subject", "AtKtReqReason"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $CgId = get_val("SELECT EfCgId from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EFEmId='$EmId' and EfRgId ='$RgNo' and EfFormNo='$FormNo' limit 1 ","EfCgId");
    $ExmEsId = "|".implode("|", $sel_subject)."|";
    $AtKtReqId = get_val("select count(AtKtReqId) as AtKtReqId from CtStuAtKtReq where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and StuId='$StuId' and RgNo ='$RgNo' and ExmEsId='$ExmEsId' and AtKtReqStat='1' and EntryStat='E' limit 1","AtKtReqId");

    if($AtKtReqId > 0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Already Exist...!', 'Red', 'close','','','');

        $ArrBlank=["sel_subject", "AtKtReqReason"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script type="text/javascript">
            ajax_combo3("ApplyAtKtReqSubSave.php", "#AtKtReqSubForm","#AtKtReqList","", ".body_overlay", "ShowAtKtReqList");
        </script>
        <?
        exit();
    }
    else
    {
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $CurrentWrkFlwStatus=get_val("select WrkFlwStatus from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='4' limit 1","WrkFlwStatus");
        if($CurrentWrkFlwStatus!='E')
        {
            $CurrentWrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwStatus!='E' and WrkFlwId='4' limit 1","WrkFlwOrder");
            $MoveToWrkFlwOrder=$CurrentWrkFlwOrder+1;
            $NextWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='4' and WrkFlwOrder='$MoveToWrkFlwOrder' limit 1","WrkFlwPId");
            
        }
        else 
        {
            $NextWrkFlwPId="A";
        }
    
        $InsAtKtReq="insert into CtStuAtKtReq (`WrkFlwPId`,`WrkFlwOrder`, `SnNo`, `ExmId`, `EmId`, `CgId`,`StuId`, `RgNo`, `ExmEsId`, `AtKtReqReason`, `AtKtReqDt`, `AtKtReqStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$NextWrkFlwPId','$MoveToWrkFlwOrder', '$SnNo','$ExmId', '$EmId', '$CgId', '$StuId','$RgNo', '$ExmEsId','$AtKtReqReason',curdate(),'1', 'E', '$login_id', '$CurrentTime')";
        $ResInsAtKtReq=fexecute($InsAtKtReq);

        if($ResInsAtKtReq)
        {
            $ArrBlank=["sel_subject", "AtKtReqReason"];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
        ?>
            <script>
                ajax_combo3("ApplyAtKtReqSubSave.php","#AtKtReqSubForm","#AtKtReqList","",".body_overlay","ShowAtKtReqList");
            </script>
        <?
            new_alert('fa fa-check', 'SUCCESS','ATKT Request Saved Successfully...!', 'green', 'close','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save ATKT Request...!', 'Red', 'close','','','');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='ShowAtKtReqList')
{
    if($RgNo!="" and $EmId!='')
	{
        ?><script>$(".abc2").show();</script><?
		require("ApplyAtKtReqList.php");
    }
}
elseif($_REQUEST['spcl_value']=='DeleteAtKtReq')
{
	$AtKtReqId = $del_id;
	$DelAtKtReq="update CtStuAtKtReq set AtKtReqStat='0' where AtKtReqId='$AtKtReqId' limit 1";
    $ResDelAtKtReq=fexecute($DelAtKtReq);
    if($ResDelAtKtReq)
    {
        ?>
        <script>
        	ajax_combo3("ApplyAtKtReqSubSave.php","#AtKtReqSubForm","#AtKtReqList","",".body_overlay","ShowAtKtReqList");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', ' ATKT Request Deleted Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete ATKT Request...!', 'Red', 'close','','','');
        exit();
    }
}
?>