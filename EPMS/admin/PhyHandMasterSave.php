<?
session_start();
$login_id=$_SESSION['login_id'];
$mode= $_REQUEST['mode'];
$PhyHandId=$_REQUEST['PhyHandId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SavePhyHand')
{
	 $ValidArray=['PhyHandName','PhyHandStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("PhyHandMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
		 $chkDup=get_val("select PhyHandName from PhyHandMaster where PhyHandName='$PhyHandName' limit 1","PhyHandName");
		 if($chkDup!='')
		 {
			 $ValidArray=['PhyHandName'];
			 foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            }
			include("PhyHandMasterTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Physical Handicap Code Already In Use...!', 'Red', 'close','','','','');
            exit();
		 }
		 else
		 {
			$SqlPhy="INSERT INTO `PhyHandMaster`(`PhyHandId`, `PhyHandName`, `PhyHandDesc`, `PhyHandStat`, `EntryBy`, `EntryTime`) VALUES ('','$PhyHandName','','$PhyHandStat','$login_id','$TimeStamp')";
			$ResPhy=fexecute($SqlPhy);
			$ValidArray=['PhyHandName','PhyHandStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResPhy)
			{
				include("PhyHandMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Physical Handicap Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("PhyHandMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Physical Handicap Details...!', 'Red', 'close','','','','');
				exit();
			}
		 }
	 }
}

if($_REQUEST['spcl_value']=='delete_PhyHand')
{
	$del_id=$_REQUEST['del_id'];
	$SqlPhyId=get_val("select StuResId from TabStuReservation where StuPhyHand='$del_id'","StuResId");
	if($SqlPhyId=='')
	{
		$DltPhy = "update `PhyHandMaster` set PhyHandStat='0' WHERE PhyHandId='$del_id'";
		$ResDel=fexecute($DltPhy);
		$ValidArray=['PhyHandId','PhyHandName','PhyHandStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("PhyHandMasterSave.php","#phyhand","#PhyHand_display","",".body_overlay","SavePhyHand");');
		</script><?	
		if($ResDel)
	    {
	        include("PhyHandMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'Physical Handicap Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("PhyHandMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Physical Handicap Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("PhyHandMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_PhyHand')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from PhyHandMaster where PhyHandId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['PhyHandId','PhyHandName','PhyHandStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("PhyHandMasterSave.php","#phyhand","#PhyHand_display","",".body_overlay","update_phy","<? echo $PhyHandId; ?>");');
	</script><?
	include("PhyHandMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='update_phy')
{
	$ValidArray=['PhyHandName','PhyHandStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("PhyHandMasterTbl.php");
			exit();
		}
    }
	$del_id=$_REQUEST['del_id'];
	$SqlUpdate="update PhyHandMaster set PhyHandName='$PhyHandName', PhyHandStat='$PhyHandStat' , EntryBy='$login_id' , EntryTime='$TimeStamp' where PhyHandId='$del_id' limit 1";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['PhyHandId','PhyHandName','PhyHandStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("PhyHandMasterSave.php","#phyhand","#PhyHand_display","",".body_overlay","SavePhyHand");');
	</script><?
	
	if($ResUpdate)
    {
        include("PhyHandMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Physical Handicap Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("PhyHandMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Physical Handicap Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>