<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").hide();</script><?
if($_REQUEST['spcl_value']=='Country')
{
	$ValidArray=['sel_state','sel_division','sel_district','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><label>State<span style="color:red">*</span></label><?
	$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
	sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("TownMasterSave.php","#TownFrm","#DivDivision","",".body_overlay","Division")');
}

if($_REQUEST['spcl_value']=='Division')
{
	$ValidArray=['sel_division','sel_district','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	$condition= " where StateId='$sel_state'";
	select_division("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("TownMasterSave.php","#TownFrm","#DivDistrict","",".body_overlay","District")',$name,"Division","1");
}

if($_REQUEST['spcl_value']=='District')
{
	$ValidArray=['sel_district','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	
	?><label>District<span style="color:red">*</span></label><?
	$sql="select CfDsId, DsName from Districts where CfDivId='$sel_division'" ;
	sel_property("sel_district",$sql,"CfDsId","DsName",$sel_district,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","TownDisp")');
}

if($_REQUEST['spcl_value']=='TownDisp')
{
	$ValidArray=['TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","SaveTown");');
	</script><?
	include("TownMasterTbl.php");
	exit();
}
if($_REQUEST['spcl_value']=='SaveTown')
{
	$ValidArray=['sel_cntry','sel_state','sel_division','sel_district','TnName','TnCode','TnStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("TownMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select TnCode from Towns where TnCode='$TnCode' limit 1","TnCode");
		 if($chkDup!='')
		 {
		    $ValidArray=['TnName','TnCode'];
		    foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("TownMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Town Code Already In Use...!', 'Red', 'close','','','','');
			exit();
		 }
		 else
		 {
		 	$SqlTown="INSERT INTO `Towns`(`CfTnId`, `TnCode`, `TnName`, `TnDscode`, `CfTnDsId`, `TnStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$TnCode','$TnName','','$sel_district','$TnStat','E','$login_id','$TimeStamp')";
		 	$ResTown=fexecute($SqlTown);
		 	$ValidArray=['TnName','TnCode','TnStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			if($ResTown)
			{
				include("TownMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Town Details Saved successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("TownMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Town Details...!', 'Red', 'close','','','','');
				exit();
			}
		 }
	 }
}
 if($_REQUEST['spcl_value']=='delete_town')
 {
 	$del_id=$_REQUEST['del_id'];
 	$SqlTownId=get_val("select StuAddrId from TabStuAddress where StuTehsilC='$del_id' or StuTehsilP='$del_id'","StuAddrId");
 	if($SqlTownId=='')
 	{
		$DelTown="update Towns set TnStat='0' where CfTnId='$del_id' limit 1";
		$ResDel=fexecute($DelTown);
		$ValidArray=['TnName','TnCode','TnStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","SaveTown");');
		</script><?
		if($ResDel)
	    {
	        include("TownMasterTbl.php");
	        new_alert('fa fa-success', 'WARNING', 'Town Details Deleted successfully...!', 'Red', 'close','','','','');
	        exit();
	    }
	    else {
	        include("TownMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Town Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("TownMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
 }
  if($_REQUEST['spcl_value']=='edit_town')
  {
  	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from Towns where CfTnId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$sel_district=$CfTnDsId;
	$ValidArray=['CfTnId','sel_district','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","update_town","<? echo $CfTnId; ?>");');
	</script><?
	include("TownMasterTbl.php");
    exit();
  }

 if($_REQUEST['spcl_value']=='update_town')
 {
 	$ValidArray=['sel_cntry','sel_state','sel_division','sel_district','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("TownMasterTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="update Towns set TnName='$TnName', CfTnDsId='$sel_district',TnCode='$TnCode', TnStat='$TnStat' , EntryBy='$login_id' ,EntryTime='$TimeStamp' where CfTnId='$del_id' limit 1";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['CfTnId','TnName','TnCode','TnStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","SaveTown");');
	</script><?
	if($ResUpdate)
    {
        include("TownMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Town Details Updated successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("TownMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Town Details...!', 'Red', 'close','','','','');
        exit();
    }
 }
?>