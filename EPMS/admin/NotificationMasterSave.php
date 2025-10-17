<?
$DisableSqlCheckInjection = 1; // disable sql injection function
require_once("../shared/shared_files.php");
extract($_POST);
$DisableSqlCheckInjection = 1;
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:s');
$upload_date=$CurrentTime;
$UserDpt='|'.implode("|",$UsrDeptId).'|';
$user_type='|'.implode("|",$user_type).'|';
$Id='';
$id=$_GET['del_id'];
$Id=$_GET['Id'];

if($_REQUEST['spcl_value']=='Notification')
{
	$ValidArray=['NotiFor','user_type','UsrDeptId','sel_faculty','sel_course','sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	SelectNotificationFor("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_usertype","",".body_overlay","UserType")',$label,"NotiFor",$Value);
	?>
	<script type="text/javascript">
		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
	</script>
	<?php
}
// common for levelmaster 1
$ArrDisableFalse = ['ExmId'];
$ArrDisableTrue = ['sel_course','sel_branch','EmId'];
$ArrRequire = ['sel_faculty'];
if ($LevelMaster == '2') 
{
	// remove from array
	if (($key = array_search('sel_course', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	array_push($ArrRequire,"sel_course");
	array_push($ArrDisableFalse,"sel_course");
}
if ($LevelMaster == '3') 
{
	// remove from array
	if (($key = array_search('sel_course', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	if (($key = array_search('sel_branch', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	array_push($ArrRequire,"sel_course","sel_branch");
	array_push($ArrDisableFalse,"sel_course","sel_branch");
}
if ($LevelMaster == '4') 
{
	// remove from array
	if (($key = array_search('sel_course', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	if (($key = array_search('sel_branch', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	if (($key = array_search('EmId', $ArrDisableTrue)) !== false) { unset($ArrDisableTrue[$key]); }
	array_push($ArrRequire,"sel_course","sel_branch","EmId");
	array_push($ArrDisableFalse,"sel_course","sel_branch","EmId");
}
foreach($ArrDisableFalse as $HtmlEle)
{
    ?><script>$("#<? echo $HtmlEle;?>").attr("disabled", false);</script><?php
}
foreach($ArrDisableTrue as $HtmlEle)
{
    ?><script>$("#<? echo $HtmlEle;?>").attr("disabled", true);</script><?php
}
foreach($ArrRequire as $HtmlEle)
{
    ?><script>$("#<? echo $HtmlEle;?>").attr("required", true);</script><?php
}

if($_REQUEST['spcl_value']=='UserType')
{
	$ValidArray=['user_type','UsrDeptId','sel_faculty','sel_course','sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_login_type('1',"1",$size,$m_bootstrap_css,"",$condition,'ajax_en_dis("","#change_cred","#res","")',"","","1");
	?>
	<script type="text/javascript">
		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
	</script>
	<?php
}
if($_REQUEST['spcl_value']=='cts_session')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exm_def("1","",$size,"form-control input-sm",$disabled,"",'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_faculty","",".body_overlay","ct_faculty")');
	?>
	<script type="text/javascript">
		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
	</script>
	<?php
}
if ($_REQUEST['spcl_value']=='ct_faculty') 
{
	$ValidArray=['sel_faculty','sel_course','sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_course","",".body_overlay","cts_faculty")');
	?>
	<script type="text/javascript">
		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
	</script>
	<?php
}
if ($_REQUEST['spcl_value']=='cts_faculty') 
{
	$ValidArray=['sel_course','sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_branch","",".body_overlay","cts_course")');	
	?>
		<script type="text/javascript">
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
		</script>
	<?
}
if ($_REQUEST['spcl_value']=='cts_course') 
{	
	$ValidArray=['sel_branch','EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_exam","",".body_overlay","cts_branch")');
	?>
		<script type="text/javascript">
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
		</script>
	<?
}
if ($_REQUEST['spcl_value']=='cts_branch') 
{
	$ValidArray=['EmId','NotiTitle'];
	foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList")');
	?>
		<script type="text/javascript">
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
		</script>
	<?
}
if ($_GET['spcl_value']=='EditUrole') 
{
	$Id=$_GET['del_id'];
	$GetUsrRole=get_val("select UsrRole from NotificationMaster where NotifyId='$Id'","UsrRole");
	$GetUsrRole = array_filter(explode('|', $GetUsrRole));

	// $conditionUser = " and role_id in ( '" . implode($GetUsrRole, "', '") . "' ) ";
	select_login_type('1',"1",$size,$m_bootstrap_css,"",$conditionUser,'ajax_en_dis("","#change_cred","#res","")',"","","1");
}
if($_GET['spcl_value']=='role_depttyp')
{
	$Id=$_GET['del_id'];
	$GetDeptTyp=get_val("select UsrDeptId from NotificationMaster where NotifyId='$Id'","UsrDeptId");
	$UsrDeptIdGet = array_filter(explode('|', $GetDeptTyp));
	$sql="select UsrDeptId, UsrDeptName from ". TABLE_USR_DEPT ." where UsrDeptType='U' and UsrDeptId in ( '" . implode($UsrDeptIdGet, "', '") . "' ) ";
	?>
	<label for="DeptType">Department</label>
	<select name="UsrDeptId[]" id="UsrDeptId" class="form-control input-sm" multiple="multiple">
		<?  
			global $conn;
			$result1 = $conn->query($sql);
			
			while($orow1 = $result1->fetch_assoc())
			{
				$a1 = $orow1['UsrDeptId'];
				$a2 = $orow1['UsrDeptName']; ?>
				<option <? if(in_array($a1,$UsrDeptId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
				<? 
			} 
		?>
	<select>
	<?
}
if($_GET['spcl_value']=='cte_faculty')
{
	$FacCondi = " AND CfFcId IN ( '$sel_faculty' )";
	select_course($FacCondi,"1","0","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_branch","",".body_overlay","cts_course")');
}
if($_GET['spcl_value']=='cte_course')
{
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_exam","",".body_overlay","cts_branch")');
}
if($_GET['spcl_value']=='cte_branch')
{
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList")');
}

// Save notification
if ($_REQUEST['spcl_value']=='BtnSave' and $Id=='') 
{
    $name = $_FILES['NotiFile']['name'];
	$type = $_FILES['NotiFile']['type'];
  	$tmpFileName = $_FILES['NotiFile']['tmp_name'];

	$check_pdf = ChkFileExt($tmpFileName,$ArrAllowedFile=array('application/pdf'));
	if($check_pdf != '1'){
		new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only pdf File is Allowed...!', 'Red', 'close','','','','');
		exit();
	}

    if (!empty($name)) 
    {
		$path="../"."NotificationMaster";
	    $ext = strtolower(end(explode('.', $name)));
	    if ($ext!='pdf') 
	    {
	    	new_alert('fa fa-warning', 'WARNING', 'Please Upload Only PDF File...!', 'Red', 'close');
	        exit();
		}
	}
	$SqlIns="INSERT INTO `NotificationMaster`(`NotifyFor`, `UsrRole`, `UsrDeptId`, `SnNo`, `ExmId`, `CfFcId`, `CfCoId`, `BrId`, `EmId`, `FromDate`, `ToDate`, `NotifyStat`, `EntryStat`, `EntryUser`, `EntryTime`,`NotifyFilePath`,`NotifyLevel`,`NotiTitle`) VALUES ('$NotiFor','$user_type','$UserDpt','$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','$FromDate','$ToDate','1','E','$login_id','$TimeStamp','$name','$LevelMaster','$NotiTitle')";
	$result=fexecute($SqlIns);
	if ($result) 
	{
		global $conn;
		$last_id = $conn->insert_id; // get last inserted id in table
		$FileNameFinal = "noti_".$last_id.".".$ext; // set custom file name
		$FinalTargetPath = $path."/".$FileNameFinal; // define file path
		// update new file name  
		if ($name!='') 
		{
			$SqlUpdateNoti="UPDATE `NotificationMaster` SET NotifyFilePath = '$FileNameFinal' WHERE NotifyId = '$last_id'";
			$ResUpdate = fexecute($SqlUpdateNoti);
			if (!file_exists($path)){mkdir($path, 0777, true);} 
			move_uploaded_file($tmpFileName,$FinalTargetPath);
		}
		?>
		<script type="text/javascript">
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#DelMsg","","","RefreshNoti");
		</script>
		<?php

		require_once('NotificationMasterTbl.php');
		new_alert('fa fa-check', 'SUCCESS', 'Notification Master Saved Successfully...!', 'Green', 'close');
		$ValidArray=['LevelMaster','NotiFor','user_type','UsrDeptId','sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','FromDate','ToDate','NotiTitle','NotiFile'];
		// exit;
		foreach($ValidArray as $HtmlEle)
	    {
	        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php
	    }
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Save Notification Master...!', 'Red', 'close');
    	exit();
	}
}
// edit notification
if ($_REQUEST['spcl_value']=='EditNot') 
{
	// echo "<pre>";print_r($_POST);echo "</pre>";
	$sqledit="select * from NotificationMaster where NotifyStat='1' and NotifyId='$id'";
	$resultedit=fexecute($sqledit);
	$data=farray_fetch($resultedit);
	extract($data); 

	$ArrSetValues = ['LevelMaster','NotiFor','sel_session', 'ExmId', 'NotiTitle','FromDate', 'ToDate','sel_faculty'];
	$ArrValues = [$NotifyLevel,$NotifyFor,$SnNo,$ExmId,$NotiTitle,$FromDate,$ToDate,$CfFcId];

	foreach ($ArrSetValues as $Index => $HtmlEleName) 
	{
		?>
		<script type="text/javascript">
			$("#<?php echo $HtmlEleName; ?>").val("<?php echo $ArrValues[$Index]; ?>");
		</script>
		<?php
	}

	if ($NotifyLevel == 2) { ?><script> $("#sel_course").prop('disabled', false);</script> <?php }
	if ($NotifyLevel == 3) { ?><script> $("#sel_branch").prop('disabled', false);</script> <?php }
	if ($NotifyLevel == 4) { ?><script> $("#EmId").prop('disabled', false);</script> <?php }
	?>
	<script>

    // ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_dept","",".body_overlay","role_depttyp",<? echo $NotifyId;?>);
   	// ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_usertype","",".body_overlay","EditUrole",<? echo $NotifyId; ?>);

	// course combo
	setTimeout(function() {
  		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_course","",".body_overlay","cte_faculty",<? echo $NotifyId; ?>);
  	}, 100);

  	setTimeout(function() {
		$("#sel_course").val("<?php echo $CfCoId; ?>");
	}, 300);
	  	// branch combo
  	setTimeout(function() {
  	 	ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_branch","",".body_overlay","cte_course",<? echo $NotifyId; ?>);
  	}, 500);

  	setTimeout(function() {
		$("#sel_branch").val("<?php echo $BrId; ?>");
	}, 700);

  	setTimeout(function() {
   		ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_exam","",".body_overlay","cte_branch",<? echo $NotifyId; ?>);
   	}, 900);

   	setTimeout(function() {
		$("#EmId").val("<?php echo $EmId; ?>");
	}, 1100);

   	$("#user_type").val("");
   	$("#UsrDeptId").val("");
  		/* set multi select box values */
  	setTimeout(function(){ 
		var values="<?php echo $UsrRole; ?>";
		$.each(values.split("|"), function(i,e){
		    $("#user_type option[value='" + e + "']").prop("selected", true);
		});
		var values="<?php echo $UsrDeptId; ?>";
		$.each(values.split("|"), function(i,e){
		    $("#UsrDeptId option[value='" + e + "']").prop("selected", true);
		});
  	}, 500);
	
    $("#btn_save").val("Update");
    $("#editid").val("<? echo $NotifyId;?>");
    $("#mod").val("edit");
    </script>
    <? 
    include("NotificationMasterTbl.php");
    exit();
}
// Update notification
if ($_REQUEST['spcl_value']=='BtnSave' and $Id!="") 
{
	$name = $_FILES['NotiFile']['name'];
	$type = $_FILES['NotiFile']['type'];
  	$tmpFileName = $_FILES['NotiFile']['tmp_name'];
	$check_pdf = ChkFileExt($tmpFileName,$ArrAllowedFile=array('application/pdf'));
	if($check_pdf != '1'){
		new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only pdf File is Allowed...!', 'Red', 'close','','','','');
		exit();
	}  
    if (!empty($name)) 
    {
		$path="../"."NotificationMaster";
	    $ext = strtolower(end(explode('.', $name)));
	    if ($ext!='pdf') 
	    {
	    	new_alert('fa fa-warning', 'WARNING', 'Please Upload Only PDF File...!', 'Red', 'close');
	        exit();
		}
		else
		{
			$FileNameFinal = "noti_".$Id.".".$ext; // set custom file name
			$FinalTargetPath = $path."/".$FileNameFinal; // define file path
			if (!file_exists($path)){mkdir($path, 0777, true);} 
			move_uploaded_file($tmpFileName,$FinalTargetPath);
		}
	}

	$sqlup="UPDATE `NotificationMaster` SET `NotifyFor` = '$NotiFor', `UsrRole` = '$user_type', `UsrDeptId` = '$UserDpt', `SnNo` = '$sel_session', `ExmId` = '$ExmId', `CfFcId` = '$sel_faculty', `CfCoId` = '$sel_course', `BrId` = '$sel_branch', `EmId` = '$EmId', `NotifyLevel` = '$LevelMaster', `NotiTitle` = '$NotiTitle', `NotifyFilePath` = '$FileNameFinal', `FromDate`='$FromDate',`ToDate`='$ToDate',`EntryUser`='$login_id',`EntryTime`='$TimeStamp' WHERE NotifyId='$Id'";
    $resultup=fexecute($sqlup);
	if ($resultup) 
	{
		new_alert('fa fa-check', 'SUCCESS', 'Notification Master Update Successfully...!', 'Green', 'close');
		?>
		<script type="text/javascript">
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#DelMsg","","","RefreshNoti");
		</script>
		<?php
		$ValidArray=['LevelMaster','NotiFor','user_type','UsrDeptId','sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','FromDate','ToDate','NotiTitle','NotiFile'];
		foreach($ValidArray as $HtmlEle)
	    {
	        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php
	    }
		?> 
		<script type="text/javascript">
	    	$("#btn_save").val("Save");
			ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList");
		</script> 
		<?
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Update Notification Master...!', 'Red', 'close');
    	exit();
	}
}
// delete notification
if ($_REQUEST['spcl_value']=='DeleteNot')
{
	$sqldel="UPDATE `NotificationMaster` SET  NotifyStat='0' WHERE NotifyId='$id'";
	$Resdel=fexecute($sqldel);
	?> 
		<script type="text/javascript">
			$("#btn_save").prop("value", "Save");
			$("#mod").val("delete");
		</script>
	<?
	if ($Resdel) 
	{
		if ($mod=='edit') 
		{
			$ValidArray=['LevelMaster','NotiFor','user_type','UsrDeptId','sel_session','ExmId','sel_faculty','CfCoId','BrId','EmId','NotiTitle','NotiFile'];
		
			foreach($ValidArray as $HtmlEle)
		    {
		        ?><script>$("#<? echo $HtmlEle;?>").val("");$("#<? echo $HtmlEle;?>").attr("disabled",false);</script><?
		    }
		}
		new_alert('fa fa-warning', 'WARNING', 'Record Deleted Successfully...!', 'Red', 'close','','','');
		include 'NotificationMasterTbl.php';
	    exit();
    }
}
// show table
if ($_REQUEST['spcl_value']=='ShowList') 
{
		?><script>$(".abc").show();</script><?
		include('NotificationMasterTbl.php');
}
// show new notification after adding and updating
if ($_REQUEST['spcl_value']=='RefreshNoti') 
{
	// Show new added notification
        $TodaysDate=date("Y-m-d");
		if (isset($_SESSION['UsrRoleId'])) { $RoleId = $_SESSION['UsrRoleId']; }
		elseif (isset($_SESSION['UserRole'])) { $RoleId = $_SESSION['UserRole']; }
		// update new added number for notification
		$NumCount = get_val("select COUNT(NotifyId) AS countNoti from NotificationMaster where NotifyStat='1' and UsrRole like '%|$RoleId|%' and ToDate >='$TodaysDate' and ReadStat IS NULL","countNoti");
		// craete list for notification
		$SqlFetch="select NotifyId, NotiTitle, ReadStat, NotifyFilePath from NotificationMaster where NotifyStat='1' and UsrRole like '%|$RoleId|%' and ToDate >='$TodaysDate' ORDER BY NotifyId DESC";
		$ResFetch=fexecute($SqlFetch);
		// $NumCount=fnum_rows($ResFetch);
		while($GetFetch=farray_fetch($ResFetch))
		{
		  extract($GetFetch);
		  $ArrNotiId[] = $NotifyId;
		  $ArrReadStat[] = $ReadStat;
		  $ArrTitle[] = $NotiTitle;
		}
		$NotiIds = implode(',', $ArrNotiId);
		$NotiDocPath = '../NotificationMaster/';
		if (!empty($NotifyFilePath)) { $DocPath = $NotiDocPath.$NotifyFilePath;$TargetLink = "_BLANK"; }
		else{ $DocPath = "javascript:void(0)"; $TargetLink = ""; }
		?>
		<script>
			$("#notiId").val("<?php echo $NotiIds; ?>"); // update notification form value to set readstat
			$("#notification111 ul").empty(); // remove li items
			<?php 
			    // add reamove blink animation based on read state
			    if ($NumCount > 0) 
			    { 
			        ?>$("#notificationspan").addClass("blink_me");<?php
			    }
			    else
			    {
			        ?>$("#notificationspan").removeClass("blink_me");<?php
			    }
			    foreach ($ArrTitle as $Index => $Title) 
			    {
			    	?>$("#notification111 ul").append("<li><a href='<?php echo $DocPath; ?>' target='<?php echo $TargetLink; ?>'><?php echo $Title; ?></li>");<?
			    }
			?>
		  $("#notificationspan").text("<?php echo $NumCount; ?>");
		</script>
		<?php
	// Show new added notification
}
?>