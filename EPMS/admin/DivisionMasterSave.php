<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").hide();</script><?
if($_REQUEST['spcl_value']=='CntryDisplay')
{
	?><label>State</label><?
	$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
	sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","Divdisplay")');
	$ValidArray=['sel_state','DivCode','DivName','DivStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	 exit();
}
if($_REQUEST['spcl_value']=='Divdisplay')
{
	 $ValidArray=['DivCode','DivName','DivStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","SaveDivision");');
	</script><?
	 include("DivisionMasterTbl.php");
	 exit(); 
	 
}

if($_REQUEST['spcl_value']=='SaveDivision')
{
	 $ValidArray=['sel_state','DivCode','DivName','DivStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("DivisionMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
		  $chkDup=get_val("select DivCode from CfDivision where DivCode='$DivCode' and DivStat='1' limit 1","DivCode");
		  if($chkDup!='')
		  {
			  $ValidArray=['DivCode'];
			   foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				include("DivisionMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Division Code Already In Use...!', 'Red', 'close','','','','');
				exit();
		  }
		  else
		  {
			 $SqlFetch="INSERT INTO `CfDivision`(`DivId`, `DivCode`, `DivName`, `StateId`, `DivStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$DivCode','$DivName','$sel_state','$DivStat','E','$login_id','$TimeStamp')";
			 $ResFetch=fexecute($SqlFetch);
			 $ValidArray=['DivCode','DivName','DivStat'];
			 foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResFetch)
			{
				include("DivisionMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Division Details Saved successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("DivisionMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Division Details...!', 'Red', 'close','','','','');
				exit();
			}
			
		  }
	 }
}
if($_REQUEST['spcl_value']=='delete_div')
{
	  $del_id=$_REQUEST['del_id'];
	  $DelDivision="update CfDivision set DivStat='0' where DivId='$del_id' limit 1";
	  $ResDel=fexecute($DelDivision);
	  $ValidArray=['DivCode','DivName','DivStat'];
	  foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","SaveDivision");');
	</script><?	
	if($ResDel)
    {
        include("DivisionMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Division Details Deleted successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("DivisionMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Division Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='edit_div')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CfDivision where DivId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$sel_state=$StateId;
	$ValidArray=['DivId','sel_cntry','sel_state','DivCode','DivName','DivStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","update_div","<? echo $DivId; ?>");');
	</script><?
	include("DivisionMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='update_div')
{
	$ValidArray=['sel_cntry','sel_state','DivCode','DivName','DivStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("DivisionMasterTbl.php");
			exit();
		}
    }
	$del_id=$_REQUEST['del_id'];

	$chkDupCode=get_val("select DivId from CfDivision where DivCode='$DivCode' and DivId!='$del_id' and DivStat='1' limit 1","DivId");
	if($chkDupCode)
	{
	   $ValidArray=['DivCode'];
	   foreach($ValidArray as $HtmlEle)
	   {
		   ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	   } 
	   include("DivisionMasterTbl.php");
	   new_alert('fa fa-warning', 'WARNING', 'Division Code Already In Use...!', 'Red', 'close','','','','');
	   exit();
	}
	else
	{
		$SqlUpdate="update CfDivision set DivName='$DivName', DivCode='$DivCode', StateId='$sel_state', DivStat='$DivStat', EntryBy='$login_id' ,EntryTime='$TimeStamp' where DivId='$del_id' limit 1";
		$ResUpdate=fexecute($SqlUpdate);
		$ValidArray=['DivId','DivCode','DivName','DivStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","SaveDivision");');
		</script><?
		if($ResUpdate)
		{
			include("DivisionMasterTbl.php");
			new_alert('fa fa-success', 'Success', 'Division Updated successfully...!', 'Green', 'close','','','','');
			exit();
		}
		else {
			include("DivisionMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Unable To Update Division Details...!', 'Red', 'close','','','','');
			exit();
		}
	}
	
} 	
?>