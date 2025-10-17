<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];

if($_GET['spcl_value']=='DeptList')
{
	?>
	<!-- <script>$(".abc").show();$("#btn_print").prop("disabled",false); </script> -->
	<?
    $ValidArray=['DeptName'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } ?>
	<script>
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","SaveDept");');
	</script><?
    include("DeptMasterTbl.php");
    exit();
}

if($_GET['spcl_value']=='FacChange')
{
	?>
	<!-- <script>$(".abc").hide();$("#btn_print").prop("disabled",true); </script> -->
	<?
    $ValidArray=['DeptUgPg','DeptName'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?>
	<script>
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","SaveDept");');
	</script><?
    exit();
}

if($_GET['spcl_value']=='delete_dept')
{
	$del_id=$_REQUEST['del_id'];
	$ChkForAssignment=get_val("SELECT DeptId FROM `CtAcadSub` where DeptId='$del_id' and IsActive='1' and EntryStat='1' limit 1","DeptId");
    if(!empty($ChkForAssignment))
    {?>
		<script>
		$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","SaveDept");');
		</script><?
		include("DeptMasterTbl.php");
		new_alert('fa fa-warning', 'WARNING', 'Unable to Delete the Mentioned Deparatment Because  Academic Subject are Defined For Selected Deparatment ...!', 'Red', 'close','','','');
        exit();
	}
	else
	{
		//$DelDept="delete from CtDeptMaster where DeptId='$del_id' limit 1";
		$DelDept="update " . CtDeptMaster . " set EntryStat='0' where DeptId='$del_id' limit 1";
		$ResDept=fexecute($DelDept);

		$ValidArray=['DeptName'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}?>
		<script>
		$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","SaveDept");');
		</script><?
		include("DeptMasterTbl.php");
		if($ResDept)
		{
			new_alert('fa fa-success', 'Success', 'Department Details Deleted Succsessfully...!', 'Green', 'close','','','','');
			exit();
		}
		else {
			new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Department Details...!', 'Red', 'close','','','','');
			exit();
		}
	}
	
}

if($_REQUEST['spcl_value']=='edit_dept')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select DeptId, DeptCode, DeptName from CtDeptMaster where DeptId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['DeptName'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}

	?>
	<script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","update_dept","<? echo $del_id;?>")');
	</script><?
	include("DeptMasterTbl.php");
	exit();
	
}

if($_GET['spcl_value']=='update_dept')
{
    $ValidArray=['DeptName'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("DeptMasterTbl.php");
			exit();
		}
	}

	$del_id=$_REQUEST['del_id'];
	$UpdDept="update CtDeptMaster set DeptName='$DeptName' where DeptId='$del_id' limit 1";
	$ResDept=fexecute($UpdDept);
	
	$ValidArray=['DeptName'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?>
	<script>
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DeptMasterAjaxSave.php","#DeptMast","#ShowDeptMaster","",".body_overlay","SaveDept");');
	</script><?

    include("DeptMasterTbl.php");
	if($ResDept)
	{
		new_alert('fa fa-success', 'Success', 'Department Details Updated Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
	else {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Department Details...!', 'Red', 'close','','','',$HtmlEle);
		exit();
	}
}

if($_GET['spcl_value']=='SaveDept')
{
    $ValidArray=['sel_faculty','DeptUgPg','DeptName'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("DeptMasterTbl.php");
			exit();
		}
    }
    
    if($SaveDetails!="False")
	{

		$SqlDept="insert into `CtDeptMaster`(`DeptId`, `DeptBos`, `DeptNum`, `DeptName`, `DeptFac`, `DeptUgPg`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('','','','$DeptName','$sel_faculty','$DeptUgPg','$login_id','1','$CurrentTime')";
		$ResDept=fexecute($SqlDept);

		if($ResDept)
		{
			$ValidArray=['DeptName'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}

			new_alert('fa fa-success', 'Success', 'Department Details Saved Succsessfully...!', 'Green', 'close','','','','');
			include("DeptMasterTbl.php");
			exit();
		}
		else 
		{
			new_alert('fa fa-warning', 'WARNING', 'Unable To Save Department Details...!', 'Red', 'close','','','','');
			exit();
		}
	}
}
?>