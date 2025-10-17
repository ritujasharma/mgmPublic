<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveFees')
{
	 $ValidArray=['HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
		 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("FeeHeadMasterTbl.php");
			exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select HeadName from ExamFeesHead where HeadName='$HeadName' and HeadStat='1' limit 1","HeadName");
	 	//$chkSq=get_val("select HeadOrder from ExamFeesHead where HeadOrder='$HeadOrder' limit 1","HeadOrder");
	 	if($chkDup!='')
		 {
			$ValidArray=['HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("FeeHeadMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Head Code  Already In Use...!', 'Red', 'close','','','','');
	        exit();
		 }
		 else
		 {
		 	$PipeHeadType="|".implode("|",$HeadType)."|";
		 	$PipeHeadFormType="|".implode("|",$HeadFormType)."|";
		 	$SqlFeesHead="INSERT INTO `ExamFeesHead`(`HeadId`, `HeadName`, `HeadCode`, `HeadType`, `HeadFormType`, `HeadOrder`, `HeadStat`, `HeadFfdType`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$HeadName','$HeadCode','$PipeHeadType','$PipeHeadFormType','$HeadOrder','$HeadStat','','E','$login_id','$TimeStamp')";
		 	$ResFeesHead=fexecute($SqlFeesHead);
		 	$ValidArray=['HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
		 	 if($ResFeesHead)
		 	 {
		 	 	include("FeeHeadMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Fees Head Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
		 	 }
		 	 else
		 	 {
		 	 	include("FeeHeadMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Fees Head Details...!', 'Red', 'close','','','','');
				exit();
		 	 }

		 }
	 }
}
if($_REQUEST['spcl_value']=='edit_Fees')
{
	 $del_id=$_REQUEST['del_id'];
	 $SqlEdit="select * from ExamFeesHead where HeadId='$del_id'";
	 $ResEdit=fexecute($SqlEdit);
	 $DataEdit=farray_fetch($ResEdit);
	 extract($DataEdit);
	 $ValidArray=['HeadId','HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
	 foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
   ?> <script>
   	ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#DivHeadType","",".body_overlay","EditHeadType",<? echo $HeadId;?>);
   	ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#HeadFor","",".body_overlay","EditHeadFor",<? echo $HeadId;?>);
   	$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","update_Fees","<? echo $HeadId; ?>");');
   </script><?  
   include("FeeHeadMasterTbl.php");
   exit();
}
if($_REQUEST['spcl_value']=='EditHeadType')
{
	$del_id=$_REQUEST['del_id'];
	$GetFeesHead=get_val("select HeadType from ExamFeesHead where HeadId='$del_id'","HeadType");
	$GetFeesHead=array_filter(explode('|', $GetFeesHead));
	$SqlHeadTyp="select CdId,CdDesc from codes where CdType='HeadType'";
	?>
	<label>Head Type</label>
	<select name="HeadType[]" id="HeadType" class="form-control input-sm" multiple="multiple" required="">
		<?
		$ResHeadTyp=fexecute($SqlHeadTyp);
		while($GetHeadTyp=farray_fetch($ResHeadTyp))
		{
			//extract($GetHeadTyp);
			$aa1 = $GetHeadTyp['CdId'];
			$aa2 = $GetHeadTyp['CdDesc'];
			?><option <? if(in_array($aa1,$GetFeesHead)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
		}
		?>
	</select><?

	
}
if($_REQUEST['spcl_value']=='EditHeadFor')
{
	$del_id=$_REQUEST['del_id'];
	$HeadFormTyp=get_val("select HeadFormType from ExamFeesHead where HeadId='$del_id'","HeadFormType");
	$HeadFormTyp=array_filter(explode('|', $HeadFormTyp));
	$SqlHeadFor="select CdId,CdDesc from codes where CdType='FormType'";
	?>
	<label>Head For</label>
	<select name="HeadFormType[]" id="HeadFormType" class="form-control input-sm" multiple="multiple" required="">
		<?
		$ResHeadFor=fexecute($SqlHeadFor);
		while($GetHeadFor=farray_fetch($ResHeadFor))
		{
			$a1 = $GetHeadFor['CdId'];
			$a2 = $GetHeadFor['CdDesc'];
			?><option <? if(in_array($a1,$HeadFormTyp)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option><?
		}
		?>
	</select><?
}
if($_REQUEST['spcl_value']=='update_Fees')
{
	$ValidArray=['HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("FeeHeadMasterTbl.php");
			exit();
		}
	}
	$del_id=$_REQUEST['del_id'];
	$PipeHeadType="|".implode("|",$HeadType)."|";
	$PipeHeadFormType="|".implode("|",$HeadFormType)."|";
	$SqlUpdate="update ExamFeesHead set HeadName='$HeadName', HeadCode='$HeadCode' ,HeadOrder='$HeadOrder', HeadType='$PipeHeadType' , HeadFormType='$PipeHeadFormType', HeadStat='$HeadStat' , EntryBy='$login_id', EntryTime='$TimeStamp' where HeadId='$del_id'";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['HeadId','HeadName','HeadCode','HeadType','HeadFormType','HeadOrder','HeadStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","SaveFees");');
	</script><?	
	if($ResUpdate)
    {
        include("FeeHeadMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Fees Head Details Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("FeeHeadMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Fees Head Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='delete_Fees')
{
	$del_id=$_REQUEST['del_id'];
	$Delete="update ExamFeesHead set HeadStat='0' where HeadId='$del_id'";
	$ResDelete=fexecute($Delete);
	$ValidArray=['HeadId','HeadName','HeadCode','HeadOrder','HeadType','HeadFormType','HeadStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","SaveFees");');
	</script><?
	if($ResDelete)
    {
        include("FeeHeadMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Fees Head Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("FeeHeadMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Fees Head Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>