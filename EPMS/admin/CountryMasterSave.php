<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveCountry')
{
	 $ValidArray=['CountryCode','CountryName','CountryHome','CountryStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("CountryMasterTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
		//$chkDup=get_val("select CountryName from CtCountryMaster where CountryName='$CountryName' limit 1","CountryName");
		$chkDupCode=get_val("select CountryCode from CtCountryMaster where CountryCode='$CountryCode' and CountryStat='1' limit 1","CountryCode");
		 if($chkDupCode!='')
		 {
			$ValidArray=['CountryCode'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("CountryMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Country Code Already In Use...!', 'Red', 'close','','','','');
	        exit();
		 }
		 else
		 {
			 $IsHome=get_val("select CountryHome from CtCountryMaster where CountryHome='$CountryHome' and CountryStat='1' limit 1","CountryHome");
			 if($IsHome==1)
			 {
				$ValidArray=['CountryHome'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				} 
				include("CountryMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Home Country Is Already Defined...!', 'Red', 'close','','','','');
				exit();
			 }
			 else
			 {
				$SqlCntry = "INSERT INTO `CtCountryMaster`(`CountryId`, `CountryCode`, `CountryName`,`CountryHome`, `CountryStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$CountryCode','$CountryName','$CountryHome','$CountryStat','E','$login_id','$TimeStamp')";
				$ResCntry=fexecute($SqlCntry);
				$LastInsId = $conn->insert_id;
				$ValidArray=['CountryName','CountryCode','CountryHome','CountryStat'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				if($ResCntry)
				{
					$Master="Country";
					$Data=array('Mode'=>'I', 'SmbId' =>$LastInsId, 'CountryCode'=>$CountryCode, 'CountryName'=>$CountryName,'CountryHome'=>$CountryHome, 'CountryStat'=>$CountryStat);
					WebApi(WEB_API_MODE, $Master, $Data);
					include("CountryMasterTbl.php");
					new_alert('fa fa-success', 'Success', 'Country Details Saved Successfully...!', 'Green', 'close','','','','');
					exit();
				}
				else {
					include("CountryMasterTbl.php");
					new_alert('fa fa-warning', 'WARNING', 'Unable To Save Country Details...!', 'Red', 'close','','','','');
					exit();
				}
			}
		 }
	 }
}
if($_REQUEST['spcl_value']=='delete_Cntry')
{
	$del_id=$_REQUEST['del_id'];
	$CheckDependency[]=ReferentialIntegrity("CtState","CountryId","CountryId","$del_id","1"," and StateStat='1'");
	$CheckDependency[]=ReferentialIntegrity("TabStuAddress","StuAddrId","StuNationality","$del_id","1"," and StateStat='1'");
	$CheckDependency[]=ReferentialIntegrity("TabStuAddress","StuAddrId","StuCountryC","$del_id","1"," and StateStat='1'");
	$CheckDependency[]=ReferentialIntegrity("TabStuAddress","StuAddrId","StuCountryP","$del_id","1"," and StateStat='1'");
	$CheckDependency[]=ReferentialIntegrity("icrregnforms","Nation","Nation","$del_id","1","");
	$CheckDependency[]=ReferentialIntegrity("icrregnforms","Country","Country","$del_id","1","");
	$CheckDependency[]=ReferentialIntegrity("icrregnforms","CountryP","CountryP","$del_id","1","");

	if(!in_array('True',$CheckDependency))
	{
		$DelCntry="update `CtCountryMaster` set CountryStat='0' WHERE `CountryId`='$del_id'";
		$ResDel=fexecute($DelCntry);
		$ValidArray=['CountryId','CountryName','CountryCode','CountryHome','CountryStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","SaveCountry");');
		</script><?
		if($ResDel)
	    {
			$Master="Country";
			$Data=array('Mode'=>'D', 'SmbId' =>$del_id);
			WebApi(WEB_API_MODE, $Master, $Data);
	        include("CountryMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'Country Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("CountryMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Country Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("CountryMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
}
if($_REQUEST['spcl_value']=='edit_Cntry')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select CountryId,CountryName, CountryCode, CountryHome, CountryStat from CtCountryMaster where CountryId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['CountryId','CountryName','CountryCode','CountryHome','CountryStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","update_Cntry","<? echo $CountryId; ?>");');
	</script><?
	include("CountryMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='update_Cntry')
{
	$del_id=$_REQUEST['del_id'];
	$ValidArray=['CountryName','CountryCode','CountryHome','CountryStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("CountryMasterTbl.php");
			exit();
		}
	}
	
	$chkDupCode=get_val("select CountryId from CtCountryMaster where CountryCode='$CountryCode' and CountryId!='$del_id' and CountryStat='1' limit 1","CountryId");
	if($chkDupCode)
	{
	   $ValidArray=['CountryCode'];
	   foreach($ValidArray as $HtmlEle)
	   {
		   ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	   } 
	   include("CountryMasterTbl.php");
	   new_alert('fa fa-warning', 'WARNING', 'Country Code Already In Use...!', 'Red', 'close','','','','');
	   exit();
	}
	else
	{
		$IsHome=get_val("select CountryHome from CtCountryMaster where CountryHome='1' and CountryId!='$del_id' and CountryStat='1' limit 1","CountryHome");
		if($IsHome==1)
		{
			$ValidArray=['CountryHome'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			} 
			include("CountryMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Home Country Is Already Defined...!', 'Red', 'close','','','','');
			exit();
		}
		else
		{
			$SqlUpdate="update CtCountryMaster set CountryName='$CountryName', CountryCode='$CountryCode', CountryHome='$CountryHome', CountryStat='$CountryStat', EntryBy='$login_id' ,EntryTime='$TimeStamp'  where CountryId='$del_id' limit 1";
			$ResUpdate=fexecute($SqlUpdate);
			$ValidArray=['CountryId','CountryName','CountryCode','CountryHome','CountryStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			?><script>$("#btn_save").val("Save");
			$('#btn_save').attr('onclick','return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","SaveCountry");');
			</script><?
			if($ResUpdate)
			{
				$Master="Country";
				$Data=array('Mode'=>'U', 'SmbId' =>$del_id, 'CountryCode'=>$CountryCode, 'CountryName'=>$CountryName, 'CountryHome'=>$CountryHome, 'CountryStat'=>$CountryStat);
				WebApi(WEB_API_MODE, $Master, $Data);
				
				include("CountryMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Country Updated Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else
			{
				include("CountryMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Update Country Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	}
}
?>