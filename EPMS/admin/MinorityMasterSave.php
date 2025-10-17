<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='MinTypeDisp')
{
	//echo "string";
	$ValidArray=['MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","SaveMin");');
	</script><?
	include("MinorityMasterTbl.php");
	exit();
}
if($_REQUEST['spcl_value']=='SaveMin')
{
	$ValidArray=['MinorityTypeId','MinorityCode','MinorityName','MinorityStat'];
	foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("MinorityMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select MinorityCode from MinorityMaster where MinorityCode='$MinorityCode' limit 1","MinorityCode");
	 	if($chkDup!='')
	 	{
	 		$ValidArray=['MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
	 		foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("MinorityMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Minority Code Already In Use...!', 'Red', 'close','','','','');
			exit();
	 	}
	 	else
	 	{
	 		$SqlMin="INSERT INTO `MinorityMaster`(`MinorityId`, `MinorityCode`, `MinorityName`, `MinorityNameM`, `MinorityTypeId`, `MinorityStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$MinorityCode','$MinorityName','$MinorityNameM','$MinorityTypeId','$MinorityStat','E','$login_id','$TimeStamp')";
	 		$ResMin=fexecute($SqlMin);
	 		$ValidArray=['MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResMin)
			{
				include("MinorityMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Minority Details Saved successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else
			{
				include("MinorityMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Minority Details...!', 'Red', 'close','','','','');
				exit();
			}

	 	}
	 }
}
if($_REQUEST['spcl_value']=='del_min')
{
	$del_id=$_REQUEST['del_id'];
	$SqlMinId=get_val("select StuResId from TabStuReservation where StuMinority='$del_id'","StuResId");
	if($SqlMinId=='')
	{
		$DeleteMin="update `MinorityMaster` set MinorityStat='0' WHERE MinorityId='$del_id'";
		$ResDel=fexecute($DeleteMin);
		$ValidArray=['MinorityId','MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","SaveMin");');
		</script><?
		if($ResDel)
	    {
	        include("MinorityMasterTbl.php");
	        new_alert('fa fa-warning', 'warning', 'Minority Details Deleted successfully...!', 'Red', 'close','','','','');
	        exit();
	    }
	    else {
	        include("MinorityMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Minority Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("MinorityMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_min')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from MinorityMaster where MinorityId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$MinorityTypeId=$MinorityTypeId;
	$ValidArray=['MinorityId','MinorityTypeId','MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","Update_Min","<? echo $MinorityId; ?>");');
	</script><?
	include("MinorityMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='Update_Min')
{
	$ValidArray=['MinorityTypeId','MinorityCode','MinorityName','MinorityStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("MinorityMasterTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="update MinorityMaster set MinorityName='$MinorityName', MinorityTypeId='$MinorityTypeId',MinorityCode='$MinorityCode', MinorityName='$MinorityName', MinorityNameM='$MinorityNameM' , MinorityStat='$MinorityStat', EntryBy='$login_id' ,EntryTime='$TimeStamp' where MinorityId='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
    $ValidArray=['MinorityId','MinorityCode','MinorityName','MinorityNameM','MinorityStat'];
    	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","SaveMin");');
	</script><?
	if($ResUpdate)
    {
        include("MinorityMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Minority Details Updated successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("MinorityMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Minority Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>