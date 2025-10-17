<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveSpclRes')
{
	 $ValidArray=['SocialResvCode','SocialResvName','SocialResvSequ','SocialResvStat'];
	  foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("SocialResvMasterTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
		 // if(filter_var($SocialResvSequ, FILTER_VALIDATE_INT))
		 // {
	        // new_alert('fa fa-warning', 'WARNING', 'Sequence Number shoulb be an integer...!', 'Red', 'close','','','','');
	        // exit();
		 // }
		 $chkDup=get_val("select SocialResvCode from SocialResvMaster where SocialResvCode='$SocialResvCode' limit 1","SocialResvCode");
		 $ChkSqc=get_val("select SocialResvSequ from SocialResvMaster where SocialResvSequ='$SocialResvSequ' limit 1","SocialResvSequ");
		 if($chkDup!='' or $ChkSqc!='')
		 {
			 $ValidArray=['SocialResvSequ'];
			 foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("SocialResvMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Reservation Code or Sequence Number Already In Use...!', 'Red', 'close','','','','');
	        exit();
		 }
		 else
		 {
			 $SqlRes="INSERT INTO `SocialResvMaster`(`SocialResvId`, `SocialResvCode`, `SocialResvName`, `SocialResvNameM`, `SocialResvType`, `SocialResvSequ`, `SocialResvStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$SocialResvCode','$SocialResvName','$SocialResvNameM','$SocialResvType','$SocialResvSequ','$SocialResvStat','E','$login_id','$TimeStamp')";
			 $ResRes=fexecute($SqlRes);
			 $ValidArray=['SocialResvCode','SocialResvName','SocialResvNameM','SocialResvSequ','SocialResvStat'];
			 foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			if($ResRes)
			{
				include("SocialResvMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Reservation Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("SocialResvMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Reservation Details...!', 'Red', 'close','','','','');
				exit();
			}
		 }
	 }
}
if($_REQUEST['spcl_value']=='dlt_splRes')
{
	$del_id=$_REQUEST['del_id'];
	$SqlSpclrId=get_val("SELECT StuResId FROM `TabStuReservation` WHERE `StuSocialRes` LIKE '%|$del_id|%'","StuResId");
	if($SqlSpclrId=='')
	{
		$DelRes="update `SocialResvMaster` set SocialResvStat='0' WHERE SocialResvId='$del_id'";
		$ResDel=fexecute($DelRes);
		$ValidArray=['SocialResvId','SocialResvCode','SocialResvName','SocialResvNameM','SocialResvSequ','SocialResvStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("SocialResvMasterSave.php","#SpclResFrm","#SpclRes_display","",".body_overlay","SaveSpclRes");');
		</script><?
		if($ResDel)
	    {
	        include("SocialResvMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'Reservation Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("SocialResvMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Reservation Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("SocialResvMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
	        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_splRes')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from SocialResvMaster where SocialResvId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['SocialResvId','SocialResvCode','SocialResvName','SocialResvNameM','SocialResvSequ','SocialResvStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("SocialResvMasterSave.php","#SpclResFrm","#SpclRes_display","",".body_overlay","Update_Res","<? echo $SocialResvId; ?>");');
	</script><?
	include("SocialResvMasterTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='Update_Res')
{
	$ValidArray=['SocialResvCode','SocialResvName','SocialResvSequ','SocialResvStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("SocialResvMasterTbl.php");
			exit();
		}
    }
	 $del_id=$_REQUEST['del_id'];
	 $SqlUpdate="UPDATE `SocialResvMaster` SET `SocialResvCode`='$SocialResvCode',`SocialResvName`='$SocialResvName',`SocialResvNameM`='$SocialResvNameM',`SocialResvSequ`='$SocialResvSequ',`SocialResvStat`='$SocialResvStat',`EntryBy`='$login_id',`EntryTime`='$TimeStamp' WHERE SocialResvId='$del_id'";
	 $ResUpdate=fexecute($SqlUpdate);
	 $ValidArray=['SocialResvId','SocialResvCode','SocialResvName','SocialResvNameM','SocialResvSequ','SocialResvStat'];
	 foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("SocialResvMasterSave.php","#SpclResFrm","#SpclRes_display","",".body_overlay","SaveSpclRes");');
	</script><?
	if($ResUpdate)
    {
        include("SocialResvMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Reservation Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("SocialResvMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Reservation Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>