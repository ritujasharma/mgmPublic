<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SateDisplay')
{
	//echo "hi";
	$ValidArray=['StateCode','StateName','StateHome','StateStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","SaveSate");');
	</script><?
	include("StateMasterTbl.php");
	exit();
}
 if($_REQUEST['spcl_value']=='SaveSate')
{
	 $ValidArray=['sel_cntry','StateCode','StateName','StateHome','StateStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("StateMasterTbl.php");
			 exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
		 $chkDup=get_val("select StateCode from CtState where StateCode='$StateCode' and  StateStat='1' limit 1","StateCode");
		 if($chkDup!='')
		 {
		   $ValidArray=['StateCode'];
		   foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("StateMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'State Code Already In Use...!', 'Red', 'close','','','','');
			exit();
		 }
		 else
		 {
			$IsHome=get_val("select StateHome from CtState where StateHome='$StateHome' and StateStat='1' limit 1","StateHome");
			if($IsHome==1)
			 {
				$ValidArray=['StateHome'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				} 
				include("StateMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Home State Is Already Defined...!', 'Red', 'close','','','','');
				exit();
			 }
			 else
			 {
				$SqlState="INSERT INTO `CtState`(`StateId`, `StateCode`, `StateName`, `StateHome`, `CountryId`, `StateStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$StateCode','$StateName','$StateHome','$sel_cntry','$StateStat','E','$login_id','$TimeStamp')";
				$ResState=fexecute($SqlState);
				$ValidArray=['StateName','StateCode','StateHome','StateStat'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				if($ResState)
				{
					include("StateMasterTbl.php");
					new_alert('fa fa-success', 'Success', 'State Details Saved successfully...!', 'Green', 'close','','','','');
					exit();
				}
				else {
				include("StateMasterTbl.php");
					new_alert('fa fa-warning', 'WARNING', 'Unable To Save State Details...!', 'Red', 'close','','','','');
					exit();
				}
			 }
			
		 }
	 } 
} 
 if($_REQUEST['spcl_value']=='delete_state')
 {
	$del_id=$_REQUEST['del_id'];
	if(PARAM_CONFIG_MODE!='MUHS')
	{
		$SqlStuSate=get_val("select StuAddrId from TabStuAddress where StuStateC='$del_id' or StuStateP='$del_id'","StuAddrId"); 
	}
	else
	{
		 $SqlStuSate=get_val("select uniq_id from icrregnforms where CfState='$del_id' ","uniq_id"); 
	}

	//$SqlStuSate=get_val("select StuAddrId from TabStuAddress where StuStateC='$del_id' or StuStateP='$del_id'","StuAddrId");
	if($SqlStuSate=='')
	{
		$DelState="update CtState set StateStat='0' where StateId='$del_id' limit 1";
		$ResDel=fexecute($DelState);
		$ValidArray=['StateName','StateCode','StateHome','StateStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","SaveSate");');
		</script><?
		if($ResDel)
		{
		    include("StateMasterTbl.php");
		    new_alert('fa fa-success', 'Success', 'State Details Deleted successfully...!', 'Green', 'close','','','','');
		    exit();
		}
		else {
		    include("StateMasterTbl.php");
		    new_alert('fa fa-warning', 'WARNING', 'Unable To Delete State Details...!', 'Red', 'close','','','','');
		    exit();
		}
	}
	else
	{
		include("StateMasterTbl.php");
	    new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
	    exit();
	}
 }
if($_REQUEST['spcl_value']=='edit_state')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtState where StateId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$sel_cntry=$CountryId;
	$ValidArray=['StateId','sel_cntry','StateName','StateCode','StateHome','StateStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","update_state","<? echo $StateId; ?>");');
	</script><?
	include("StateMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='update_state')
{
	$ValidArray=['sel_cntry','StateName','StateCode','StateHome','StateStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("StateMasterTbl.php");
			exit();
		}
    }
	$del_id=$_REQUEST['del_id'];

	$chkDupCode=get_val("select StateId from CtState where StateCode='$StateCode' and StateId!='$del_id' and StateStat='1' limit 1","StateId");
	if($chkDupCode)
	{
	   $ValidArray=['StateCode'];
	   foreach($ValidArray as $HtmlEle)
	   {
		   ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	   } 
	   include("StateMasterTbl.php");
	   new_alert('fa fa-warning', 'WARNING', 'State Code Already In Use...!', 'Red', 'close','','','','');
	   exit();
	}
	else
	{
		
		$IsHome=get_val("select StateHome from CtState where StateHome='$StateHome'  and StateId!='$del_id' and StateStat='1' limit 1","StateHome");
		if($IsHome==1)
		{
			$ValidArray=['StateHome'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			} 
			include("StateMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Home State Is Already Defined...!', 'Red', 'close','','','','');
			exit();
		}
		else
		{
			$SqlUpdate="update CtState set StateName='$StateName', CountryId='$sel_cntry',StateCode='$StateCode',StateHome='$StateHome', StateStat='$StateStat' ,  EntryBy='$login_id' ,EntryTime='$TimeStamp' where StateId='$del_id' limit 1";
			$ResUpdate=fexecute($SqlUpdate);
			$ValidArray=['StateId','StateName','StateCode','StateHome','StateStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			?><script>$("#btn_save").val("Save");
			$('#btn_save').attr('onclick','return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","SaveSate");');
			</script><?
			if($ResUpdate)
			{
				include("StateMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'State Updated successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
				include("StateMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Update State Details...!', 'Red', 'close','','','','');
				exit();
			}
		}

	}
	
}
?>