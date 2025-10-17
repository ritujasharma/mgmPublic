<?php 
// ********************************************************************************
	// ApproveStat = R ( Student requested )
	// ApproveStat = S ( Student request Submitted )
	// ApproveStat = IA, -1 ( Student request Approved By College ) (IN College) (Source -> Source)
	// ApproveStat = OA, -2 ( Student request Approved By College ) (OTHER College) (Source -> Destination)
	// ApproveStat = A, -3 ( Student request Approved By College ) (IN College) (Destination -> Source)
	// ApproveStat = -1 ( Student request Rejected )
// ********************************************************************************

session_start();
require_once("../shared/shared_files.php");
$loginId = $_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];
// print_r($_POST);
?><script>$('#BtnSave').hide();$('#BtnSubmit').hide();</script><?php
if ($SpclValue == 'ChangeType') 
{
		$phparray=array('#sel_college','#sel_branch','#EmId','#document');Valuesflush($phparray);
	    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	    {
	       $Condition=" where CfFcId='$faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where SnNo='$snno' and CfCoId='$course' and EntryStat='1')";
	    }
	    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
	    {
	       $Condition=" where CfFcId like '%|$faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$snno' and CfIntkLvl='2' and CfCoId='$course' and EntryStat='1')";
	    }
	    if ($BrChgClgTyp == '1') 
	    { 
	    	// Set Existing college ID
	    	$sel_college=$collegeid;$disabled = 'disabled'; 
	    	?> 
	    	<script>
	    		setTimeout(function () { $('#sel_college').val('<?php echo $sel_college;?>'); }, 100); 
	    		ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivBranch","",".body_overlay","College","<?php echo $sel_college;?>"); </script> 
	    	<?php
	    }
	    else { $disabled = '';$sel_college=""; }
	    if ($del_id != '' && $del_id != 'undefined') { $sel_college=$del_id; }
	    select_college("1","","","form-control input-sm",$disabled,$Condition,"Select College",'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivBranch","",".body_overlay","College")','1',"","","","sel_college");
}
elseif ($SpclValue == 'Branch')
{
	// If Previous And New Branch is Same
	if ($del_id != '' && $del_id != 'undefined') { $EditBranch=$del_id; }
	if ($EditBranch == '') 
	{
		if ($branch == $sel_branch)
		{
			$phparray=array('#sel_branch','#EmId','#document');Valuesflush($phparray);
			new_alert('fa fa-warning', 'WARNING', 'You Have Selected Same Branch...!', 'Red', 'close','','','','sel_branch');
			exit; 
		}
	}

	// Students Qualification Detail
	$SqlQualiDetail = "SELECT StuQualName FROM TabStuQualification WHERE StuId='$stuid' AND StuStat='1'";
	$ResQualiDetail = fexecute($SqlQualiDetail);
	while ($RowQualiDetail = farray_fetch($ResQualiDetail)) 
	{
		extract($RowQualiDetail); $ArrStuQliData[] = $StuQualName;
	}
	// Students Qualification Detail

	// Qualification configuration data
		// Get All Group of combination
		$SqlQliConf = "SELECT ElgCoGrpCode FROM CoursesElg WHERE ElgCoSnNo = '$snno' AND AdmCoId = '$course' AND AdmBrId = '$sel_branch' AND AdmEmSrNo = '$examsrno' AND ElgCoStat = '1' GROUP BY ElgCoGrpCode";
		$ResQliConf = fexecute($SqlQliConf);
		while ($RowQliConf = farray_fetch($ResQliConf))
		{
			extract($RowQliConf); $ArrQliConfigGroupId[] = $ElgCoGrpCode; // Make Array of Group Code

			// Get All Courses of That Group Code
			$SqlQliConfCoId = "SELECT ElgCoPId,ElgCoGrpCode FROM CoursesElg WHERE ElgCoSnNo = '$snno' AND AdmCoId = '$course' AND AdmBrId = '$sel_branch' AND AdmEmSrNo = '$examsrno' AND ElgCoStat = '1' AND ElgCoGrpCode LIKE '%$ElgCoGrpCode%'";
			$ResQliConfCoId = fexecute($SqlQliConfCoId);
			while ($RowQliConfCoId = farray_fetch($ResQliConfCoId))
			{
				extract($RowQliConfCoId); $ArrQliConfigCoId[$ElgCoGrpCode][] = $ElgCoPId; // Array of courses of particular group
			}
		}

		foreach ($ArrQliConfigGroupId as $GrpIndex => $GrpCode) 
		{
			/*  count if stu quali is lower that A particular group defined
				if all group has some difference means student qualification is not eligible
				If one of group satisfies stu qualification then student is eligible  */
			$CourseMatchCount = count(array_diff($ArrQliConfigCoId[$GrpCode],$ArrStuQliData));
			$ArrStatus[$GrpCode] = $CourseMatchCount;
		}

	    /*echo "<pre>";
		print_r($ArrStatus);
		print_r($ArrQliConfigGroupId);
	    print_r($ArrQliConfigCoId);
	    print_r($ArrStuQliData);*/

		// exit();
		if(!in_array('0',$ArrStatus))
		{
	        new_alert('fa fa-warning', 'Warning', 'Your Qualification Did Not Matched For This Branch...!', 'Red', 'close','','','','');
	        //$sel_branch=''; ?><script>$("#sel_branch").val("");</script><?
	        exit();
	    }
	// Qualification configuration data
	    
	$ExamCondi = " AND CfCoId='$course' AND EmSrNo='$examsrno'";
	select_exam("1","0","","form-control input-sm",$disabled,$ExamCondi,'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","Exam")',"","","","1",""); 
}
elseif ($SpclValue == 'College')
{
	$phparray=array('#sel_branch','#EmId','#document');Valuesflush($phparray);
	if ($del_id != '' && $del_id != 'undefined') { $Editcollege=$del_id; $sel_college=$del_id;}
	if ($Editcollege == '') 
	{
		if ($collegeid == $sel_college)
		{
			$sel_college='';
			?><script>$("#sel_college").val("");</script><?
			new_alert('fa fa-warning', 'WARNING', 'You Have Selected Same College...!', 'Red', 'close','','','','sel_college'); 
		}
	}
	$BranchCondi = " AND CfCoId='$course' AND CfBrId IN (SELECT CfBrId FROM cocolleges WHERE SnNo='$snno' AND CfCgId='$sel_college' AND EntryStat='1') ";
	select_branch("1","0","","form-control input-sm",$disabled,$BranchCondi,'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivExam","",".body_overlay","Branch")',"",'1',"",$name);
}
elseif ($SpclValue == 'Exam') 
{
	if ($sel_college != '') { $CollegeId = $sel_college; }else { $CollegeId = $collegeid; }
	$LevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$course' and CoStat='1' and EntryStat='1'","CfLevelId");
	if ($del_id != '' && $del_id != 'undefined') { $examId = $del_id; }
	else { $examId = $EmId; }
	// echo "sesion:$snno,<br>faculty:$faculty,<br>level : $LevelId,<br>course : $course,<br>branch : $sel_branch,<br>exam : $examId,<br>college : $CollegeId<br>";
	$VacantCount = ToChkIntakeCapacity($snno,$faculty,$LevelId,$course,$sel_branch,$examId,$CollegeId);

	if($VacantCount!="" and $VacantCount!=0) { $IsIntakeAvailable = "True"; }
	else { $IsIntakeAvailable = "False"; }
	if ($IsIntakeAvailable == "False") 
	{
		$phparray=array('#sel_branch','#EmId','#document');Valuesflush($phparray);
		new_alert('fa fa-warning', 'WARNING', 'Intake Capacity Is Full For This Branch...!', 'Red', 'close','','','','sel_branch');
		exit; 
	}
	if ($del_id != '' && $del_id != 'undefined') 
	{
		if ($AppStatus == 'R') { ?> <script>$('#BtnSave').show();$('#BtnSave').val('Update');</script> <?php }
		else { ?> <script>$('#BtnSave').hide();$('#BtnSubmit').show();</script> <?php }
	}
	else{ ?><script>$('#BtnSave').show();</script><?php }

	$ChkRqst = get_val("SELECT ReqId FROM CorrectionRequest WHERE StuId='$stuid' AND StuSnNo = '$snno' AND ReqType = '$requestTyp' LIMIT 1","ReqId");
	if ($ChkRqst != '') 
	{
		?>
		<script type="text/javascript">
			$('#BtnSave').val('Update');
			$("#BtnSave").attr('onclick','ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange","UpdateRqst");');
		</script>
		<?php
	}
}
elseif ($SpclValue == 'SaveBranchChange')
{
	$UploadPath = "../uploads/BranchChangeDoc/";

	// echo "<pre>"; print_r($_POST); print_r($_FILES);
	$DocName = $_FILES['document']['name'];
	$DocTempLocation = $_FILES['document']['tmp_name'];
	$DocSize = $_FILES['document']['size'];
	$DocExtension = pathinfo($DocName, PATHINFO_EXTENSION);

	if (!file_exists($UploadPath)){ mkdir($UploadPath, 0777 ,True); }
	// In Editing Mode
	if ($Doc == '' && $DocName == '')
	{
		if ($_FILES['document']['name'] == '') 
		{
			// new_alert('fa fa-warning', 'WARNING', 'Please Upload Document...!', 'Red', 'close','','','','document');
			?> 
			<!-- <script> $('#BtnSave').show(); </script>  -->
			<?php
			// exit;
		}
	}
	?>
	<script>
		// $('#BtnSave').show();$('#BtnSave').val('Update');
		$('#BtnSubmit').show();
	</script>
	<?php

	if ($DocName!='')
	{
		$ValidExtention = array("jpeg","jpg","JPEG","JPG","PNG","png","PDF","pdf");
		$AlertAllowedExt=implode(',', $ValidExtention);
		if (!in_array($DocExtension, $ValidExtention)) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Upload Valid Document. Only '.$AlertAllowedExt.' File Formats Are Allowed....!', 'Red', 'close','','','','');
			?> <script> $('#BtnSave').show(); </script> <?php
			exit();
		}
		if ($Doc != '')
		{
			unlink($UploadPath.$Doc);
		}

		$FileName="BranchChg_".$stuid."_".$collegeid.".".$DocExtension;
		$FileName_Final = $UploadPath.''.$FileName;
		move_uploaded_file($DocTempLocation, $FileName_Final);
		$FileCondi = ", ReqChangeDoc='$FileName'";
	}
	else
	{
		$FileCondi='';
	}
	$BranchChangeId = get_val("SELECT CdId FROM codes WHERE CdType='CORR_REQ' AND CdCode='CHBR' LIMIT 1","CdId");

	// if ($del_id != '' && $del_id != 'undefined') { $ApproveStat = 'S'; }else{ $ApproveStat = 'R'; }
	if ($BrChgClgTyp == '1') { $OldClgVal=$collegeid;$NewClgVal=$collegeid; }
	elseif ($BrChgClgTyp == '2') { $OldClgVal=$collegeid;$NewClgVal = $sel_college;}
	$oldData = "|".$branch."|".$exam."|".$OldClgVal."|".$IcrAutoId."|".$WrkFlwAutoId."|";
	$NewData = "|".$sel_branch."|".$EmId."|".$NewClgVal."|";
	$StuRgNo = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuId='$stuid'","StuRgNo");

	if ($del_id == 'submit')
	{
		$ApproveStat = 'S';
		$Message = "Branch Change Request Submitted Successfully...!";
		$BranchChangeData = "UPDATE `CorrectionRequest` SET `ReqMode`='$BrChgClgTyp',`NewData`='$NewData',`ApproveStat`='$ApproveStat',`EntryTime`='$CurrentTime' $FileCondi WHERE StuId='$stuid'";
	}
	elseif ($del_id == 'UpdateRqst')
	{
		$ApproveStat = 'R';
		$Message = "Branch Change Request Updated Successfully...!";
		$BranchChangeData = "UPDATE `CorrectionRequest` SET `ReqMode`='$BrChgClgTyp',`NewData`='$NewData',`ApproveStat`='$ApproveStat',`EntryTime`='$CurrentTime' $FileCondi WHERE StuId='$stuid'";
	}
	else
	{
		// ReqMode == Incollege/OtherCollege , ReqType = Branch change request
		$ApproveStat = 'R';
		$Message = "Branch Change Request Saved Successfully...!";
		$BranchChangeData = "INSERT INTO `CorrectionRequest`(`ReqId`, `StuSnNo`, `ReqMode`, `StuId`, `StuPRN`, `ReqType`, `EsCoId`, `EsEmId`, `EsBrId`, `OldData`, `NewData`, `ReqChangeDoc`, `ReasonForCorr`, `PayStatus`, `PayTransId`, `ApproveStat`, `RejectRemark`, `ApproveBy`, `ApproveTime`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('', '$snno', '$BrChgClgTyp', '$stuid', '$StuRgNo', '$BranchChangeId', '$course', '$exam', '$branch', '$oldData', '$NewData', '$FileName', '', '0', '0', '$ApproveStat', '', '', '', 'E', '$loginId', '$CurrentTime')";
	}
	$ResInsertBranchChange = fexecute($BranchChangeData);
	if ($ResInsertBranchChange)
	{
		if ($ApproveStat == 'R') 
		{
			new_alert('fa fa-check', 'SUCCESS', $Message, 'Green', 'close');
		}
		if ($_GET['Edit'] != '') {
		?>
			<script type="text/javascript">
				setTimeout(function () {  ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","EditRequest","<?php echo $stuid; ?>");}, 1000);
			</script>
		<?php
		}
		if ($ApproveStat == 'S') 
		{ 
			new_alert('fa fa-check', 'SUCCESS', $Message, 'Green', 'close');
			?>
			<script type="text/javascript">
				setTimeout(function () {  window.location.replace("StuCorrReq.php");}, 1500);
			</script>
			<?php
		}
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close','','','','');
	}

}
elseif ($SpclValue == 'SubmitBranchChange')
{
	// If student submits request then they are not allowed to edit
	//$func = 'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange","submit");';
	//confirm_alert('Note: After Submission You Can Not Edit Your Request...! Are You Sure To Submit Your Request?','red',$func);
	?>
	<script>
	$.confirm({
	    title: 'Confirm!',
	    content: 'Note: After Submission You Can Not Edit Your Request...! Are You Sure To Submit Your Request?',
		type: 'red',
	    buttons: 
		{
	        Yes: function () {
				<?php
				$func = 'SaveBranchChangeRqst("submit")';
				// $func = 'ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange","submit");';
				 echo $func; ?>
	        },
	        No: function () {
	        	$("#BtnSubmit").show();
				// window.location.assign("StuCorrReq.php");
				// $.alert('Canceled!');
	        }
	    }
	});
	</script>
	<?php
}
elseif ($SpclValue == 'EditRequest')
{
	$StuId = $del_id;
	$SqlEditRqst = "SELECT ReqMode,NewData,ReqChangeDoc FROM CorrectionRequest WHERE StuId='$StuId' AND ApproveStat='R'";
	$ResEditRqst = fexecute($SqlEditRqst);
	while ($RowEditRqst = farray_fetch($ResEditRqst)) 
	{ 
		extract($RowEditRqst); 
		$NewData = array_filter(explode('|', $NewData));
		$Newbranch = $NewData[1];
		$Newexam = $NewData[2];
		$Newcollege = $NewData[3];
		$collegeTyp = $ReqMode;
	}
	?>
	<script>
		$("#BrChgClgTyp").val('<?php echo $collegeTyp; ?>');
		setTimeout(function () { ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivCollege","",".body_overlay","ChangeType","<?php echo $Newcollege; ?>"); }, 500);

		setTimeout(function () { $("#sel_college").val('<?php echo $Newcollege; ?>'); }, 900);
		setTimeout(function () { ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivBranch","",".body_overlay","College","<?php echo $Newcollege; ?>");}, 1100);

		setTimeout(function () { $("#sel_branch").val('<?php echo $Newbranch; ?>'); }, 1500);
		setTimeout(function () { ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#DivExam","",".body_overlay","Branch","<?php echo $Newbranch; ?>");}, 1700);
		setTimeout(function () { ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","Exam","<?php echo $Newexam; ?>");}, 1900);
		setTimeout(function () { $("#EmId").val('<?php echo $Newexam; ?>'); }, 2200);
		// setTimeout(function () {  $("#BtnSave").attr('onclick','ajax_combo3("BranchChangeRqstSave.php","#BranchChange","#ajax_response","",".body_overlay","SaveBranchChange","UpdateRqst");'); },5500);
		setTimeout(function () {  $("#BtnSave").attr('onclick','SaveBranchChangeRqst("UpdateRqst");'); },5500);
	</script>
	<?php
}
?>