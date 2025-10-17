<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveQuota')
{
	$ValidArray=['QuotaCode','QuotaName','QuotaSeq','QuotaStat'];
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            include("QuotaTbl.php");exit();
        }
	}

   /// $chkDupli=get_val("select QuotaName from ".TABLE_QUOTA." where QuotaName='$QuotaName' limit 1","QuotaName");
    $chkDupli=get_val("select QuotaCode from ".TABLE_QUOTA." where QuotaCode='$QuotaCode' limit 1","QuotaCode");
    if(!empty($chkDupli))
    {?>
        <script type="text/javascript">$('#QuotaCode').val('');</script><?
        new_alert('fa fa-check', 'WARNING', 'Duplicate Entry Found...!', 'Red', 'close','','','',$Element);
        include("QuotaTbl.php"); exit();
    }

	//$sql="INSERT INTO ".TABLE_QUOTA." VALUES ('','$QuotaName','G')";
    $sql="INSERT INTO `CtQuotaType`(`QuotaId`, `QuotaCode`, `QuotaName`, `QuotaType`, `QuotaSeq` ,`QuotaStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$QuotaCode','$QuotaName','G','$QuotaSeq','$QuotaStat','E','$login_id','$TimeStamp')";
	$Res=fexecute($sql);
    $ValidArray=['QuotaCode','QuotaName','QuotaSeq','QuotaStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if($Res)
    {
    	include("QuotaTbl.php");?> <script type="text/javascript">$('#QuotaName').val('');</script><?
       	new_alert('fa fa-success', 'Success', 'Quota Added Succsessfully...!', 'Green', 'close','','','','');exit();
    }
    else 
    {
       include("QuotaTbl.php");
       new_alert('fa fa-warning', 'WARNING', 'Unable To Save Quota Details...!', 'Red', 'close','','','','');exit();
 
    }
}

if($_REQUEST['spcl_value']=='delete_subcate')
{
	$del_id=$_REQUEST['del_id'];
    $chkQuotaAssigned=get_val("select FormNo from ".TABLE_ICRREGN." where CfQuotaId='$del_id' limit 1","FormNo");
    if(!empty($chkQuotaAssigned))
    {
        new_alert('fa fa-check','WARNING','Quota Is In Used.Unable to Delete...!', 'red', 'close','','','');
        include 'QuotaTbl.php';exit();
    }
	
    $sqldel=" update CtQuotaType set QuotaStat='0' where  QuotaId='$del_id'";
	$Resdel=fexecute($sqldel);
    if($Resdel)
    {
    	include("QuotaTbl.php");
       	new_alert('fa fa-success', 'Success', 'Quota Deleted Succsessfully...!', 'Green', 'close','','','','');exit();
    }
    else 
    {
       include("QuotaTbl.php");
       new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Quota Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='edit_quota')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from CtQuotaType where QuotaId='$del_id'";
    $ResEdit=fexecute($SqlEdit);
    $DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
     $ValidArray=['QuotaCode','QuotaName','QuotaSeq','QuotaStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

    ?><script>$("#Save").val("Update");
    $('#Save').attr('onclick','return ajax_combo3("QuotaSave.php","#Quota","#QuotaList","",".body_overlay","Update_quota","<? echo $QuotaId; ?>");');
    </script><?
    include("QuotaTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='Update_quota')
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['QuotaCode','QuotaName','QuotaSeq','QuotaStat'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            include("QuotaTbl.php");
            exit();
        }
    }  
    $chkDup=get_val("select QuotaId from CtQuotaType where QuotaId!='$del_id' and QuotaCode='$QuotaCode' limit 1","QuotaId");
    if($chkDup and $QuotaCode!='')
    {
        $ValidArray=['QuotaCode'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        include("QuotaTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Quota Code Already In Use...!', 'Red', 'close','','','','');
        exit();
    }
    else
    {
        $SqlUpdate="update CtQuotaType  set QuotaName='$QuotaName',QuotaType='G' ,QuotaCode='$QuotaCode', QuotaSeq='$QuotaSeq',QuotaStat='$QuotaStat' , EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp' where QuotaId='$del_id' limit 1"; 
        $ResUpdate=fexecute($SqlUpdate);
        $ValidArray=['QuotaCode','QuotaName','QuotaSeq','QuotaStat'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>$("#Save").val("Save");
        $('#Save').attr('onclick','return ajax_combo3("QuotaSave.php","#Quota","#QuotaList","",".body_overlay","SaveQuota");');
        </script><?
        if($ResUpdate)
        {
           include("QuotaTbl.php");
            new_alert('fa fa-success', 'Success', 'Quota Details Updated successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else {
            include("QuotaTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Unable To Update Quota Details ...!', 'Red', 'close','','','','');
            exit();
        }
    }
}