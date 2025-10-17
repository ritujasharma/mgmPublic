<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").show();$("#Entpdf").prop("disabled", true);$("#Excel").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='UnivTypeDisp')
{
	$ValidArray=['sel_cntry','sel_state','sel_district','UnivBoardCode','UnivBoardShName','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
	</script><?

	$ArrEleID=['UBShortName','UBCode','UBName','UBNameM','UBAdd','UBWeb','UBContact','UBEmail','DivCate'];
	$ArrEleCap=['Short Name', 'Code' , 'Name', 'Marathi Name','Address', 'Website Address' , 'Contact No.' , 'Email Address','Category'];
	if($UnivBoardType=='1'){ $Caption="University"; }
	if($UnivBoardType=='2'){ $Caption="Board"; }
	foreach($ArrEleID as $Index => $ElemId)
	{
		$EleCap=$ArrEleCap[$Index];
		?><script>$("#<?echo $ElemId;?>").html("<?echo $Caption." ".$EleCap;?>");</script><?
	}
	?><script>$("#UBStat").html("Is Home <?echo $Caption;?><font color='red'>*</font>");</script><?
	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='CntryDisp')
{
	$ValidArray=['sel_state','sel_district','UnivBoardCode','UnivBoardShName','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 
	?><label>State<span style="color:red">*</span></label><?
	$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
	sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Dist_Div","",".body_overlay","StateDisp")');

	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
	</script><?
	
	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='StateDisp')
{
	$ValidArray=['sel_district','UnivBoardCode','UnivBoardShName','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 
	?><label>District<span style="color:red">*</span></label><?
	$SqlDivision="select * from CfDivision where StateId='$sel_state'";
	$ResDiv=fexecute($SqlDivision);
	while ($GetDivision=farray_fetch($ResDiv)) 
	{
		extract($GetDivision);
	}
	$SqlDist="select CfDsId, DsName from Districts where CfDivId in (select DivId from CfDivision where StateId='$sel_state')";
	sel_property("sel_district",$SqlDist,"CfDsId","DsName",$sel_district,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","DistDisp")');

	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
	</script><?
	
	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='DistDisp')
{
	$ValidArray=['UnivBoardCode','UnivBoardShName','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 

	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
	</script><?

	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
	
}
elseif($_REQUEST['spcl_value']=='Save_Btn')
{
	$ValidArray=['UnivBoardType','sel_cntry','sel_state','sel_district','UnivBoardName','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		 {
			 new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			 $SaveDetails="False";
			 include("UnivBoardMasterTbl.php");
			 exit();
		 }
	} 
	 if($SaveDetails!="False")
	 {
	 	if($UnivBoardEmail!='')
	 	{
		 	if (email_validation($UnivBoardEmail)=='False')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','UnivBoardEmail');
				exit();
			}
		}
		if($UnivBoradContact!='')
		{
			if(mob_no_validation($UnivBoradContact)=='False')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','UnivBoradContact');
				exit();
			}
		}
	 	$chkDup=get_val("select UnivBoardCode from UnivBoardMaster where UnivBoardCode='$UnivBoardCode' limit 1","UnivBoardCode");
	 	$UnivBoardDisIdchkDup=get_val("select UnivBoardDisId from UnivBoardMaster where UnivBoardDisId='$UnivBoardDisId' limit 1","UnivBoardDisId");
	 	$IsHome=get_val("select UnivBoardIsHome from UnivBoardMaster where UnivBoardIsHome='$UnivBoardIsHome' limit 1","UnivBoardIsHome");
		 //echo "select UnivBoardIsHome from UnivBoardMaster where UnivBoardIsHome='$UnivBoardIsHome' limit 1";
		 
		$IsCurrentIntnc=get_val("select UnivBoardCurrent from UnivBoardMaster where  UnivBoardCurrent='$UnivBoardCurrent' limit 1","UnivBoardCurrent");

	 	if($chkDup!='')
	 	{
	 		$ValidArray=['UnivBoardCode'];
	 		foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("UnivBoardMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'University / Board Code Already In Use...!', 'Red', 'close','','','','');
			exit();
		}
		elseif($UnivBoardDisIdchkDup!='')
	 	{
	 		$ValidArray=['UnivBoardDisId'];
	 		foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("UnivBoardMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'University / Board Id Already In Use...!', 'Red', 'close','','','','');
			exit();
	 	}
	 	else
	 	{
			 if($IsHome==1 and 1==2)
			 {
				$ValidArray=['UnivBoardIsHome'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				include("UnivBoardMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Home University is already defined...!', 'Red', 'close','','','','');
				exit();
			 }
			 elseif($IsCurrentIntnc==1)
			 {
				$ValidArray=['UnivBoardCurrent'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				include("UnivBoardMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Current Instance is already defined...!', 'Red', 'close','','','','');
				exit();
			 }
			 else
			 {
				$SqlUnivBrd="INSERT INTO `UnivBoardMaster`(`UnivBoardId`, `UnivBoardType`, `UnivBoardCode`, `UnivBoardShName`, `UnivBoardName`, `UnivBoardNameM`, `UnivBoardCate`,`UnivBoardAddr`, `UnivBoardWeb`, `UnivBoardEmail`, `UnivBoradContact`, `UnivBoardCountry`, `UnivBoardState`, `UnivBoardDist`, `UnivBoardStat`,`UnivBoardIsHome`,`UnivBoardCurrent`, `EntryStat`, `EntryTime`, `EntryBy`,`UnivBoardDisId`) VALUES('','$UnivBoardType','$UnivBoardCode','$UnivBoardShName','$UnivBoardName','$UnivBoardNameM','$UnivBoardCate','$UnivBoardAddr','$UnivBoardWeb','$UnivBoardEmail','$UnivBoradContact','$sel_cntry','$sel_state','$sel_district','$UnivBoardStat','$UnivBoardIsHome','$UnivBoardCurrent','E','$TimeStamp','$login_id','$UnivBoardDisId')";
				$ResUnivBrd=fexecute($SqlUnivBrd);
				
				$ValidArray=['UnivBoardShName','UnivBoardCode','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate','UnivBoardDisId'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				if($ResUnivBrd)
				{
					include("UnivBoardMasterTbl.php");
					new_alert('fa fa-success', 'Success', 'University / Board Details Saved successfully...!', 'Green', 'close','','','','');
					exit();
				}
				else
				{
					include("UnivBoardMasterTbl.php");
					new_alert('fa fa-warning', 'WARNING', 'Unable To Save University / Board Details...!', 'Red', 'close','','','','');
					exit();
				}
			}
	 	}
	 }
}
elseif($_REQUEST['spcl_value']=='edit_univ')
{
	$Id=$_REQUEST['del_id'];
	$SqlEdit="select * from UnivBoardMaster where UnivBoardId='$Id'";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$UnivBoardType=$UnivBoardType;
	$sel_cntry=$UnivBoardCountry;
	$sel_state=$UnivBoardState;
	$sel_district=$UnivBoardDist;
	$ValidArray=['UnivBoardType','sel_cntry','sel_district','UnivBoardShName','UnivBoardCode','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate','UnivBoardDisId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }


    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Update_univ","<? echo $UnivBoardId; ?>");');
	</script>
	<script>
		ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#State_Div","",".body_overlay","StateDisp1","","#sel_state","<? echo $sel_state; ?>");
		function TimeOut(){
			 ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Dist_Div","",".body_overlay","DistDisp1","","#sel_district","<? echo $sel_district; ?>");
		}
		setTimeout(TimeOut, 1000);
	</script>
	
	<?
	include("UnivBoardMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='StateDisp1')
{
	?><label>State<span style="color:red">*</span></label><?
	$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
	sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Dist_Div","",".body_overlay","StateDisp")');
	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
}
if($_REQUEST['spcl_value']=='DistDisp1')
{
	?><label>District<span style="color:red">*</span></label><?
	$SqlDist="select CfDsId, DsName from Districts where CfDivId in (select DivId from CfDivision where StateId='$sel_state')";
	sel_property("sel_district",$SqlDist,"CfDsId","DsName",$sel_district,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","DistDisp")');
	?>
		<script>
			ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","ShowTable");
		</script>
	<?
}
if($_REQUEST['spcl_value']=='Update_univ')
{
	$Id=$_REQUEST['del_id']; 
	$ValidArray=['UnivBoardType','sel_cntry','sel_state','sel_district','UnivBoardName','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("UnivBoardMasterTbl.php");
			exit();
		}
    }
	$chkDup=get_val("select UnivBoardId from UnivBoardMaster where UnivBoardId!='$Id' and UnivBoardCode='$UnivBoardCode' and UnivBoardType='$UnivBoardType'  limit 1","UnivBoardId");

	$UnivBoardDisIdchkDup=get_val("select UnivBoardDisId from UnivBoardMaster where UnivBoardId!='$Id' and UnivBoardDisId='$UnivBoardDisId' and UnivBoardType='$UnivBoardType'  limit 1","UnivBoardDisId");

	$IsHomeUniv=get_val("select UnivBoardIsHome from UnivBoardMaster where UnivBoardId!='$Id' and  UnivBoardIsHome='$UnivBoardIsHome' limit 1","UnivBoardIsHome"); 

	$IsCurrentIntnc=get_val("select UnivBoardCurrent from UnivBoardMaster where UnivBoardId!='$Id' and UnivBoardCurrent='$UnivBoardCurrent' limit 1","UnivBoardCurrent");

 	if($chkDup and $UnivBoardCode!='')
 	{
 		$ValidArray=['UnivBoardCode'];
 		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		include("UnivBoardMasterTbl.php");
		new_alert('fa fa-warning', 'WARNING', 'University / Board Code Already In Use...!', 'Red', 'close','','','','');
		exit();
	}
	elseif($UnivBoardDisIdchkDup and $UnivBoardDisId!='')
 	{
 		$ValidArray=['UnivBoardDisId'];
 		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		include("UnivBoardMasterTbl.php");
		new_alert('fa fa-warning', 'WARNING', 'University / Board Id Already In Use...!', 'Red', 'close','','','','');
		exit();
 	}
 	else
 	{
	 
		if($IsHomeUniv==1 and 1==2)
		{
		
			$ValidArray=['UnivBoardIsHome'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("UnivBoardMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Home University is already defined...!', 'Red', 'close','','','','');
			exit();
		}
		elseif($IsCurrentIntnc==1)
		{
			$ValidArray=['UnivBoardCurrent'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			include("UnivBoardMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Current Instance is already defined...!', 'Red', 'close','','','','');
			exit();
		}
		else
		{
			$SqlUpdate="update UnivBoardMaster  set UnivBoardType='$UnivBoardType', UnivBoardCode='$UnivBoardCode', UnivBoardShName='$UnivBoardShName',UnivBoardName='$UnivBoardName',UnivBoardNameM='$UnivBoardNameM', UnivBoardCate='$UnivBoardCate',UnivBoardAddr='$UnivBoardAddr',UnivBoardWeb='$UnivBoardWeb',UnivBoardEmail='$UnivBoardEmail' , UnivBoradContact='$UnivBoradContact',UnivBoardCountry='$sel_cntry',UnivBoardState='$sel_state',UnivBoardDist='$sel_district',UnivBoardStat='$UnivBoardStat',UnivBoardIsHome='$UnivBoardIsHome', UnivBoardCurrent='$UnivBoardCurrent' ,EntryStat='E', EntryBy='$login_id' ,EntryTime='$TimeStamp',UnivBoardDisId='$UnivBoardDisId' where UnivBoardId='$Id' limit 1"; 
			$ResUpdate=fexecute($SqlUpdate);
			$ValidArray=['UnivBoardShName','UnivBoardCode','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate','UnivBoardDisId'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			?><script>$("#btn_save").val("Save");
			$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
			</script><?
			if($ResUpdate)
			{
			include("UnivBoardMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'University / Board Updated successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
				include("UnivBoardMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Update University / Board Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	}
}

if($_REQUEST['spcl_value']=='del_univ')
{
	$Id=$_REQUEST['del_id']; 
	$DelUniv="update UnivBoardMaster set UnivBoardStat='0' where UnivBoardId='$Id' limit 1";
	$ResDel=fexecute($DelUniv);
	$ValidArray=['UnivBoardShName','UnivBoardCode','UnivBoardName','UnivBoardNameM','UnivBoardAddr','UnivBoardWeb','UnivBoardEmail','UnivBoradContact','UnivBoardIsHome','UnivBoardCurrent','UnivBoardStat','UnivBoardCate','UnivBoardDisId'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");');
	</script><?
	if($ResDel)
    {
        include("UnivBoardMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'University / Board Details Deleted successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("UnivBoardMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete University / Board Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='ShowTable')
{
	?><script>$("#Entpdf").prop("disabled", false);$("#Excel").prop("disabled", false);</script><?
	include("UnivBoardMasterTbl.php");
}


?>
