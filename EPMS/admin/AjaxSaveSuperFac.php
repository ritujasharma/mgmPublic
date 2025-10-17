<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='save_sfac')
{
	$SFacName=trim($SFacName);
	$SFacName = mysqli_real_escape_string($conn, $SFacName);
	$SFacCode=trim($SFacCode);
	$SFacCode = mysqli_real_escape_string($conn, $SFacCode);
	
	$ValidArray=['SFacCode','SFacName'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			$SaveDetails="False";
			include("AjaxSuperFacTbl.php");
			exit();
		}
	}
	
	if($SaveDetails!="False")
	{
		$ChkDuplicate=get_val("select SFacId from CtSuperFaculty where SFacCode='$SFacCode' and EntryStat='1' limit 1","SFacId");
		if($ChkDuplicate!='')
		{
			$msg="Super Faculty Code Already In Use...!";
			include("AjaxSuperFacTbl.php");
		}
		else
		{
			$SqlSFac="insert into CtSuperFaculty (`SFacId`, `SFacCode`, `SFacName`,`EntryBy`,`EntryTime`,`EntryStat`) values ('', '$SFacCode', '$SFacName','$login_id','$CurrentTime','1')";
			$ResSFac=fexecute($SqlSFac);
			$msg="Super Faculty Details Added Successfully...!";
			include("AjaxSuperFacTbl.php");
		}
	}
}

if($_REQUEST['spcl_value']=='edit_sfac')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEditFac="select `SFacId`, `SFacCode`, `SFacName` from CtSuperFaculty where SFacId='$del_id' limit 1";
	$ResEditFac=fexecute($SqlEditFac);
	$DataEditFac=farray_fetch($ResEditFac);
	extract($DataEditFac);

	$ValidArray=['SFacCode', 'SFacName'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}

	$ValidArray1=['SFacCode'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
	}
	?>
	<script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","update_sfac","<? echo $SFacId;?>")');
	</script><?
	include("AjaxSuperFacTbl.php");
	exit();
}

if($_REQUEST['spcl_value']=='update_sfac')
{
	$SFacName=trim($SFacName);
	$SFacName = mysqli_real_escape_string($conn, $SFacName);
	
	$ValidArray=['SFacName'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			$SaveDetails="False";
			include("AjaxSuperFacTbl.php");
			exit();
		}
	}

	$ValidArray1=['SFacCode'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}

	$del_id=$_REQUEST['del_id'];
	$SqlFacUpdate="update CtSuperFaculty Set SFacName='$SFacName' where SFacId='$del_id' limit 1";
	$ResFacUpdate=fexecute($SqlFacUpdate);
	?>
	<script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","save_sfac");');
	</script><?
	include("AjaxSuperFacTbl.php");
	$msg="Super Faculty Details Updated Successfully...!";
}

if($_REQUEST['spcl_value']=='delete_sfac')
{
	$del_id=$_REQUEST['del_id'];
	$ChkDependency=get_val("select CfFacId from Faculty where SFacId='$del_id' and EntryStat='1' limit 1","CfFacId");
	if($ChkDependency!='')
	{
		$msg="Please Delete Dependent Childs First...!";
	}
	else
	{
		$SqlDelFac="update CtSuperFaculty set EntryStat='0' where SFacId='$del_id' limit 1";
		$ResDelFac=fexecute($SqlDelFac);
		$msg="Super Faculty Details Deleted Successfully...!";
	}

	$ValidArray1=['SFacCode'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
	}
	?>
	<script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","save_sfac");');
	</script><?
	//$msg="Super Faculty Details Deleted Successfully...!";
	include("AjaxSuperFacTbl.php");
}

if($ChkDuplicate!='')
{
	?> <script>$('#fc_master').trigger("reset"); </script> <?
	new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close', $location);
	exit();
}
else
{
	?> <script>$('#fc_master').trigger("reset"); </script> <?
	new_alert('fa fa-check', 'SUCCESS', $msg, 'Green', 'close', $location);
	exit();
}
?>