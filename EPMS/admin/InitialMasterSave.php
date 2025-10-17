<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveInitial')
{
	 $ValidArray=['IniName','IniSeq','IniStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("InitialMasterTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkSeq=get_val("select IniSeq from CtInitialMaster where IniSeq='$IniSeq' limit 1","IniSeq");
	 	if($chkSeq!='')
		 {
			$ValidArray=['IniSeq'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("InitialMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Sequence Number Already In Use...!', 'Red', 'close','','','','');
	        exit();
		 }
		 else
		 {
		 	 $SqlIni="INSERT INTO `CtInitialMaster`(`IniId`, `IniName`, `IniNameMar`, `IniSeq`, `IniStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$IniName','$IniNameMar','$IniSeq','$IniStat','E','$login_id','$TimeStamp')";
		 	 $ResIni=fexecute($SqlIni);
		 	 $ValidArray=['IniName','IniNameMar','IniSeq','IniStat'];
		 	 foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResIni)
			{
				include("InitialMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Initial Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("InitialMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Initial Details...!', 'Red', 'close','','','','');
				exit();
			}
		 }
	 }
}
if($_REQUEST['spcl_value']=='dlt_ini')
{
	$del_id=$_REQUEST['del_id'];
	$SqlIniId=get_val("select StuId from TabStuPersonal where StuTitleEng='$del_id' or StuTitleMar='$del_id'","StuId");
	if($SqlIniId=='')
	{
		$DeleteRel = "UPDATE `CtInitialMaster` SET IniStat='0' WHERE IniId='$del_id'";
		$ResDel=fexecute($DeleteRel);
		$ValidArray=['IniId','IniName','IniNameMar','IniSeq','IniStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("InitialMasterSave.php","#IniFrm","#Ini_display","",".body_overlay","SaveInitial");');
		</script><?
		if($ResDel)
	    {
	        include("InitialMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'Initial Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("InitialMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Initial Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("InitialMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_ini')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtInitialMaster where IniId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['IniId','IniName','IniNameMar','IniSeq','IniStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("InitialMasterSave.php","#IniFrm","#Ini_display","",".body_overlay","update_ini","<? echo $IniId; ?>");');
	</script><?
	include("InitialMasterTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='update_ini')
{
	$ValidArray=['IniName','IniSeq','IniStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("InitialMasterTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="update CtInitialMaster set IniName='$IniName', IniNameMar='$IniNameMar', IniSeq='$IniSeq', EntryBy='$login_id', EntryTime='$TimeStamp', IniStat='$IniStat' where IniId='$del_id' limit 1";
   	$ResUpdate=fexecute($SqlUpdate);
   	$ValidArray=['IniId','IniName','IniNameMar','IniSeq','IniStat'];
   	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("InitialMasterSave.php","#IniFrm","#Ini_display","",".body_overlay","SaveInitial");');
	</script><?
	if($ResUpdate)
    {
        include("InitialMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Initial Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("InitialMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Initial Details...!', 'Red', 'close','','','','');
        exit();
    }
}

?>