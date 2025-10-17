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
	?><label>State<span style="color:red">*</span></label><?
	$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
	sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DistrictMasterSave.php","#DistFrm","#td_division","",".body_overlay","State")');
	$ValidArray=['sel_state','DivName','DivStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	 exit();
}
if($_REQUEST['spcl_value']=='State')
{
	$ValidArray=['sel_division','DsCode','DsName','DsHome','DsStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	
	 select_division("1","1",$size,'form-control input-sm chosen',$disabled,"where StateId='$sel_state'",'ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","Division")',"","","1");
	 //include("DistrictMasterTbl.php");
		//exit();
}
if($_REQUEST['spcl_value']=='Division')
{
	$ValidArray=['DsCode','DsName','DsHome','DsStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","SaveDist");');
		</script><?
		include("DistrictMasterTbl.php");
		exit();
}
if($_REQUEST['spcl_value']=='SaveDist')
{
	$ValidArray=['sel_state','sel_division','DsCode','DsName','DsHome','DsStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("DistrictMasterTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select DsCode from Districts where DsCode='$DsCode' and DsStat='1' limit 1","DsCode");
	 	if($chkDup!='')
	 	{
	 		$ValidArray=['DsCode'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
	        include("DistrictMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'District Code Already In Use...!', 'Red', 'close','','','','');
	        exit();
	 	}
	 	else
		{
			$SqlIsHome=get_val("select StateId from CtState where StateHome='1' and StateId='$sel_state' limit 1","StateId"); 
			if($SqlIsHome!=0 OR $SqlIsHome!='')
			{
				//echo "is home allow";
				$SqlDistrict="INSERT INTO `Districts`(`CfDsId`, `DsCode`, `DsName`, `DsHome`, `CfDivId`, `DsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$DsCode','$DsName','$DsHome','$sel_division','$DsStat','E','$login_id','$TimeStamp')"; 
				$ResDistrict=fexecute($SqlDistrict);
				$ValidArray=['DsCode','DsName','DsHome','DsStat'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				if($ResDistrict)
				{
					include("DistrictMasterTbl.php");
					new_alert('fa fa-success', 'Success', 'District Details Saved Successfully...!', 'Green', 'close','','','','');
					exit();
				}
				else 
				{
					include("DistrictMasterTbl.php");
					new_alert('fa fa-warning', 'WARNING', 'Unable To Save District Details...!', 'Red', 'close','','','','');
					exit();
				}
			}
			else
			{
				//echo "is home not allow";
				include("DistrictMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Please Define Respective State As Home State First...!', 'Red', 'close','','','','');
				exit();
			}
		 }
	 }
}
if($_REQUEST['spcl_value']=='dlt_dist')
{
	$del_id=$_REQUEST['del_id'];
	$SqlDisId=get_val("select StuAddrId from TabStuAddress where StuDistrictC='$del_id' or StuDistrictP='$del_id'","StuAddrId");
	if($SqlDisId=='')
	{
		$DeleteRel = "update `Districts` set DsStat='0' WHERE CfDsId='$del_id'";
		$ResDel=fexecute($DeleteRel);
		$ValidArray=['DsCode','DsName','DsHome','DsStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","SaveDist");');
		</script><?
		if($ResDel)
	    {
	        include("DistrictMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'District Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("DistrictMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete District Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("DistrictMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_dist')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from Districts where CfDsId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['CfDsId','DsCode','DsName','DsHome','DsStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
      ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","Update_Dist","<? echo $CfDsId; ?>");');
	</script><?
	include("DistrictMasterTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='Update_Dist')
{
	$ValidArray=['DsCode','DsName','DsStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("DistrictMasterTbl.php");
			exit();
		}
    }
    
	$del_id=$_REQUEST['del_id'];

	$chkDupCode=get_val("select CfDsId from Districts where DsCode='$DsCode' and CfDsId!='$del_id' and DsStat='1' limit 1","CfDsId");
	if($chkDupCode)
	{
	   $ValidArray=['DsCode'];
	   foreach($ValidArray as $HtmlEle)
	   {
		   ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	   } 
	   include("DistrictMasterTbl.php");
	   new_alert('fa fa-warning', 'WARNING', 'District Code Already In Use...!', 'Red', 'close','','','','');
	   exit();
	}
	else
	{
		$SqlIsHome=get_val("select StateId from CtState where StateHome='1' and StateId='$sel_state' limit 1","StateId"); 
		if($SqlIsHome!=0 OR $SqlIsHome!='')
		{
			
			$SqlUpdate="update Districts set DsCode='$DsCode', DsName='$DsName',DsHome='$DsHome', DsStat='$DsStat', EntryBy='$login_id' ,EntryTime='$TimeStamp' where CfDsId='$del_id' limit 1";
			$ResUpdate=fexecute($SqlUpdate);
			$ValidArray=['CfDsId','DsCode','DsName','DsHome','DsStat'];
			foreach($ValidArray as $HtmlEle)
			{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			?><script>$("#btn_save").val("Save");
			$('#btn_save').attr('onclick','return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","SaveDist");');
			</script><?
			if($ResUpdate)
			{
				include("DistrictMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'District Updated Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
				include("DistrictMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Update District Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
		else
		{
		
			include("DistrictMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Please Define Respective State As Home State First...!', 'Red', 'close','','','','');
			exit();
		}
	}
	
}
?>