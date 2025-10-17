<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveCoTyp')
{
	 $ValidArray=['CoType','CoSeq','CoTypeStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("CoTypeMasterTbl.php");
				exit();
		 }
	 }
	if($SaveDetails!="False")
	{
		$chkCoTyp=get_val("select CoType from CtCoType where CoType='$CoType' limit 1","CoType");
		$chkSeq=get_val("select CoSeq from CtCoType where CoSeq='$CoSeq' limit 1","CoSeq");
		if($chkCoTyp!='' or $chkSeq!='')
		{
			$ValidArray=['CoSeq'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
	        include("CoTypeMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'College Type or Sequence No. Already In Use...!', 'Red', 'close','','','','');
	        exit();
		}
		else
		{
			$SqlCoType="INSERT INTO `CtCoType`(`CTypeId`, `CoType`, `CoTypeStat`, `CoSeq`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$CoType','$CoTypeStat','$CoSeq','E','$login_id','$TimeStamp')";
			$ResCoTyp=fexecute($SqlCoType);
			$ValidArray=['CoType','CoSeq','CoTypeStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResCoTyp)
			{
				include("CoTypeMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'College Type Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("CoTypeMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save College Type Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	}
}
if($_REQUEST['spcl_value']=='dlt_cotyp')
{
	$del_id=$_REQUEST['del_id'];
	$DeleteRel = "update `CtCoType` set CoTypeStat='0' WHERE CTypeId='$del_id'";
	$ResDel=fexecute($DeleteRel);
	$ValidArray=['CoType','CoSeq','CoTypeStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","SaveCoTyp");');
	</script><?
	if($ResDel)
    {
        include("CoTypeMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'College Type  Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("CoTypeMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete College Type  Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='edit_cotyp')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtCoType where CTypeId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['CTypeId','CoType','CoSeq','CoTypeStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
      ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","Update_cotyp","<? echo $CTypeId; ?>");');
	</script><?
	include("CoTypeMasterTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='Update_cotyp')
{
		$ValidArray=['CoType','CoSeq','CoTypeStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("CoTypeMasterTbl.php");
			exit();
		}
    }
    
	$del_id=$_REQUEST['del_id'];
	$SqlUpdate="update CtCoType set CoType='$CoType', CoSeq='$CoSeq', CoTypeStat='$CoTypeStat', EntryBy='$login_id' ,EntryTime='$TimeStamp' where CTypeId='$del_id' limit 1";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['CTypeId','CoType','CoSeq','CoTypeStat'];
	foreach($ValidArray as $HtmlEle)
	{
	?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","SaveCoTyp");');
	</script><?
	if($ResUpdate)
    {
        include("CoTypeMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'College Type Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("CoTypeMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update College Type Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>