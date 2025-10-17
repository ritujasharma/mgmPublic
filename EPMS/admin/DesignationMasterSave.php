<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveDest')
{
	$ValidArray=['DesType','DesCode','DesName','DesShName','DesStat'];
		foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("DesignationMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkSh=get_val("select DesShName from CtDesigMaster where DesShName='$DesShName' limit 1","DesShName");
	 	$chkName=get_val("select DesName from CtDesigMaster where DesName='$DesName' limit 1","DesName");
	 	$chkCode=get_val("select DesCode from CtDesigMaster where DesCode='$DesCode' limit 1","DesCode");
	 	if($chkDup!='' or $chkName!='' or $chkCode!='')
	 	{
	 		$ValidArray=['DesType','DesCode','DesName','DesShName','DesStat'];
	 		foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("DesignationMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Designation Code or Name Already In Use...!', 'Red', 'close','','','','');
			exit();
	 	}
	 	else
	 	{
	 		$SqlDes="INSERT INTO `CtDesigMaster`(`DesId`, `DesCode`, `DesName`, `DesShName`, `DesType`, `DesStat`, `DesOrder`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$DesCode','$DesName','$DesShName','$DesType','$DesStat','','E','$login_id','$TimeStamp')";
	 		$ResDes=fexecute($SqlDes);
	 		$ValidArray=['DesType','DesCode','DesName','DesShName','DesStat'];
	 		foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResDes)
			{
				include("DesignationMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Designation Details Saved successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else
			{
				include("DesignationMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Designation Details...!', 'Red', 'close','','','','');
				exit();
			}
	 	}
	 }
}
if($_REQUEST['spcl_value']=='dlt_Dest')
{
	$del_id=$_REQUEST['del_id'];
	$DeleteDes="update `CtDesigMaster` set DesStat='0' WHERE DesId='$del_id'";
	$ResDel=fexecute($DeleteDes);
	$ValidArray=['DesId','DesType','DesCode','DesName','DesShName','DesStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DesignationMasterSave.php","#DestFrm","#Dest_display","",".body_overlay","SaveDest");');
	</script><?
	if($ResDel)
    {
        include("DesignationMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Designation Details Deleted successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("DesignationMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Designation Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='edit_Dest')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtDesigMaster where DesId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$DesType=$DesType;
	$ValidArray=['DesId','DesType','DesCode','DesName','DesShName','DesStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("DesignationMasterSave.php","#DestFrm","#Dest_display","",".body_overlay","Update_Des","<? echo $DesId; ?>");');
	</script><?
	include("DesignationMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='Update_Des')
{
	$ValidArray=['DesType','DesCode','DesName','DesShName','DesStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("DesignationMasterTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="update CtDesigMaster set DesName='$DesName', DesShName='$DesShName',DesCode='$DesCode', DesType='$DesType', DesStat='$DesStat' , EntryBy='$login_id' ,EntryTime='$TimeStamp' where DesId='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
    $ValidArray=['DesId','DesType','DesCode','DesName','DesShName','DesStat'];
    	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DesignationMasterSave.php","#DestFrm","#Dest_display","",".body_overlay","SaveDest");');
	</script><?
	if($ResUpdate)
    {
        include("DesignationMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Designation Details Updated successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("DesignationMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Designation Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>