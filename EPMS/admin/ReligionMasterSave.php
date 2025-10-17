<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveReligion')
{
	//echo "string";
	 $ValidArray=['ReligionName','ReligionStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("ReligionMasterTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select ReligionName from ReligionMaster where ReligionName='$ReligionName' limit 1","ReligionName");
	 	if($chkDup!='')
		 {
			$ValidArray=['ReligionName','ReligionNameM'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("ReligionMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Religion Code Already In Use...!', 'Red', 'close','','','','');
	        exit();
		 }
		else
		{
		 	if (sizeof($Category) > 0) 
		    {
		    	$PipeCat = "|".implode("|", $Category)."|";
		    }
			$SqlRel="INSERT INTO `ReligionMaster`(`ReligionId`, `ReligionName`, `ReligionNameM`, `ReligionStat`, `EntryStat`, `EntryBy`, `EntryTime`, `Category`) VALUES ('','$ReligionName','$ReligionNameM','$ReligionStat','E','$login_id','$TimeStamp', '$PipeCat')";
			$ResRel=fexecute($SqlRel);
			$ValidArray=['ReligionName','ReligionNameM','ReligionStat','Category'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
		   if($ResRel)
			{
				include("ReligionMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Religion Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   	include("ReligionMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Religion Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	 } 
}
if($_REQUEST['spcl_value']=='delete_Rel')
{
	//echo "delete";
	$del_id=$_REQUEST['del_id'];
	if(PARAM_CONFIG_MODE!='MUHS')
	{
		 $SqlStuId=get_val("select StuId from TabStuPersonal where StuReligion='$del_id'","StuId"); 
	}
	else
	{
		 $SqlStuId=get_val("select uniq_id from icrregnforms where Reli='$del_id'","uniq_id"); 
	}
	//$SqlStuId=get_val("select StuId from TabStuPersonal where StuReligion='$del_id'","StuId");
	if($SqlStuId=='')
	{
		$DeleteRel = "update `ReligionMaster` set ReligionStat='0' WHERE ReligionId='$del_id'"; 
		$ResDel=fexecute($DeleteRel);
		$ValidArray=['ReligionId','ReligionName','ReligionNameM','ReligionStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","SaveReligion");');
		</script><?
		if($ResDel)
	    {
	        include("ReligionMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Religion Details Deleted Successfully...!', 'Red', 'close','','','','');
	        exit();
	    }
	    else {
	        include("ReligionMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Religion Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		  include("ReligionMasterTbl.php");
		  new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
		  exit();
	}
}
if($_REQUEST['spcl_value']=='edit_Rel')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select ReligionId,ReligionName, ReligionNameM, ReligionStat, Category from ReligionMaster where ReligionId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
    ?>
    <script type="text/javascript">
    var values= "<?php echo $Category?>";
	$.each(values.split("|"), function(i,e){
	    $("#Category option[value='" + e + "']").prop("selected", true);
	});
	</script>
	<?php

	$ValidArray=['ReligionId','ReligionName','ReligionNameM','ReligionStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","update_Rel","<? echo $ReligionId; ?>");');
	</script><?
	include("ReligionMasterTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='update_Rel')
{
	$ValidArray=['ReligionName','ReligionStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("ReligionMasterTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];

    if (sizeof($Category) > 0) 
    {
    	$PipeCat = "|".implode("|", $Category)."|";
    }
	
   	$SqlUpdate="update ReligionMaster set ReligionName='$ReligionName', ReligionNameM='$ReligionNameM', ReligionStat='$ReligionStat', EntryBy='$login_id' ,EntryTime='$TimeStamp', Category = '$PipeCat' where ReligionId='$del_id' limit 1";
   $ResUpdate=fexecute($SqlUpdate);
   $ValidArray=['ReligionId','ReligionName','ReligionNameM','ReligionStat','Category'];
   foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","SaveReligion");');
	</script><?
	if($ResUpdate)
    {
        include("ReligionMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Religion Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("ReligionMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Religion Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>