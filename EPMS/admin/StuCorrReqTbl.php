<?php
session_start();
// echo "<pre>"; print_r($_SESSION); echo "</pre>";
$TodaysDateChk = date('Y-m-d');
$CollegeId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");

$ArrOfStuId = $_SESSION['ArrOfStuId'];
$ArrOfStuUniqId = $_SESSION['ArrOfStuUniqId'];
$ArrOfStuFacId = $_SESSION['ArrOfStuAcadFacId'];
$ArrOfStuClgId = $_SESSION['ArrOfStuAcadCgId'];
$ArrOfStuCourseId = $_SESSION['ArrOfStuAcadCoId'];
$ArrOfStuAcadBrId=$_SESSION['ArrOfStuAcadBrId'];
$ArrOfStuExamId = $_SESSION['ArrOfStuAcadEmId'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";

extract($_POST);
$ChkCdCode = get_val("SELECT CdCode FROM codes WHERE CdType = 'CORR_REQ' AND CdId='$CorrReqMode'","CdCode");

if ($ChkCdCode == 'CHBR') 
{
	// Batu Branch Change
	$CdIdForBrChng = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'SNCAL' AND CdCode = 'BRCHG' LIMIT 1","CdId");
	?>
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th style="text-align: center;">Academic Session</th>
				<th>College Name</th>
				<th>Course</th>
				<th>Branch</th>
				<th>Exam</th>
				<th>Form No.</th>
				<th>Paid Status</th>
				<th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$ArrProfileStatus = ['A','IA','OA','7','8','9'];
				$GetProfileChangePage=get_val("select CdSpFlag from codes where CdId='$CorrReqMode' and CdType='CORR_REQ' limit 1","CdSpFlag");
			$coun = 0;

			/* NEW TEST */
				$ArrOddSem = array(1,3,5,7);
				// Exam Master
				$ImplodeBranchId= "'".implode("','",$ArrOfStuAcadBrId)."'";
				$ImplodeCourseId= "'".implode("','",$ArrOfStuCourseId)."'";
				$SqlExamMast="SELECT EmId AS ExamMastEmId from Exams where CfBrId IN ($ImplodeBranchId) AND CfCoId IN ($ImplodeCourseId) AND EntryStat = 1";
			    $ResExamMast=fexecute($SqlExamMast);
			    while($GetExamMast=farray_fetch($ResExamMast))
			    {
			        extract($GetExamMast);
			        $ArrAllExamId[] = $ExamMastEmId;
			        $ExamSrNo = GetEmSrNo($ExamMastEmId);
			        if (in_array($ExamSrNo,$ArrOddSem)) 
			        {
			        	// All Odd semester ExamId array for admission
			        	$ArrOfExamMstIds[$ExamSrNo] = $ExamMastEmId;
			        }
			    }

			    // echo "<pre>";print_r($ArrOfExamMstIds);echo "</pre>";
			    foreach ($ArrOfStuId as $StuIndex => $SingleStuId)
				{
					$CollegeId = $ArrOfStuClgId[$StuIndex];
					$CourseId = $ArrOfStuCourseId[$StuIndex];
					$BranchId = $ArrOfStuAcadBrId[$StuIndex];
					$FacultyId = $ArrOfStuFacId[$StuIndex];

			        foreach ($ArrOfExamMstIds as $IndexEmSrNo => $SingleEmId)
			        {

						$title = "";
						$ApprovMessage = "";
						$RejectTitle = "";
						$PayStatus = "";
						
						$BrChgRqstState = get_val("SELECT ApproveStat FROM CorrectionRequest WHERE StuId='$SingleStuId' AND EsEmId = $SingleEmId AND ReqType='$CorrReqMode'","ApproveStat");
						$BrChgRqstId = get_val("SELECT ReqId FROM CorrectionRequest WHERE StuId='$SingleStuId' AND EsEmId = $SingleEmId AND ReqType='$CorrReqMode'","ReqId");
						if ($BrChgRqstState == 'R') // Requested and edits request
						{
							// ReqMode ==  In college/Other college
							$SqlEditRqst = "SELECT ReqMode,NewData FROM CorrectionRequest WHERE StuId='$SingleStuId' AND ReqType='$CorrReqMode'";
							$ResEditRqst = fexecute($SqlEditRqst);
							while ($RowEditRqst = farray_fetch($ResEditRqst)) 
							{ 
								extract($RowEditRqst); 
								$NewData = array_filter(explode('|', $NewData));
								$Newbranch = $NewData[1]; $Newexam = $NewData[2]; $Newcollege = $NewData[3];
							}
						}

						if ($IndexEmSrNo == 1) 
						{
							$StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuSnNo");
						}
						else
						{

						    /* Check if student is pass in previous exams if fail student can not change branch */
						    $ChkIsEmPassed = "SELECT AfId,PassFailStat FROM `CtAdmsnForm` WHERE `RgNo` IN ($ImplodeStuRgNo) AND EntryFlag = 'E'";
						    $ResChkIsEmPassed=fexecute($ChkIsEmPassed);
						    while($GetChkIsEmPassed=farray_fetch($ResChkIsEmPassed))
						    {
						    	extract($GetChkIsEmPassed);
						    	$ArrPassFailStat[$AfId] = $PassFailStat;
						    }
						    if (in_array('0', $ArrPassFailStat)) 
						    {
						    	$CanNotChBr = 1;
						    	goto ShowBrChgMsg;
						    }
						    /* Check if student is pass in previous exams if fail student can not change branch end */

						    // Check WrkFlw entry if afmission form is already generated then do not allow for branch change
							$SqlCtStuWrkFlwElgMaster = "SELECT ElgId AS ElgAutoId, EmId AS ElgEmId, SnNo AS ElgSnNo, RgNo AS ElgStuRg FROM `CtStuWrkFlwElgMaster` WHERE ElgStat=1 and WrkFlwId = 2 AND FormStat = 0 AND EmId = $SingleEmId AND RgNo IN ($ImplodeStuRgNo) LIMIT 1";
			            	$ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
				            $GetCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster);
				            $IsExistStuWrkFlwElgMast=fnum_rows($ResCtStuWrkFlwElgMaster);
				            extract($GetCtStuWrkFlwElgMaster);
				            if (empty($IsExistStuWrkFlwElgMast) OR $IsExistStuWrkFlwElgMast == 0) 
				            {
				            	continue;
				            	// If Data not Found skip that row
				            }
				            $StuSnNo = $ElgSnNo;
						}
						if(!empty($ElgAutoId)){ $ElgAutoId = $ElgAutoId; }
						else{ $ElgAutoId = 0; }

						$StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuAppNo");
						
			        	$ExamSrNo = GetEmSrNo($SingleEmId);
						if ($ExamSrNo == 1)
						{
							$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and CgId='$CollegeId' and CoId='$CourseId' and EmId='$SingleEmId' and StuId='$SingleStuId' and PaymentStat='1'","PaymentStat");
						}
						else
						{
							// For Other sem do not check payment status as student can change branch for proceding year/sem 
							$PayStatus = 1; // Setting Default value 1 for payment
							$OtherSemStatus = 1; // To set other conditions
						}

						$BrName=GetMasterName("branch",$BranchId);
						$EmName=GetEmName($SingleEmId);
						$CgName=GetMasterName("Colleges",$CollegeId);

						/*  -----------------------------------------
							check session is open for branch change
							-----------------------------------------
						*/
						$ChkSnForBrChng = "SELECT StartDate,EndDate FROM CtSessionCalendar WHERE SnNo='$StuSnNo' AND EmId = '$SingleEmId' AND SnCalType = '$CdIdForBrChng' AND EntryStat = 1";
						$ResSnForBrChng = fexecute($ChkSnForBrChng);
						$RowSnForBrChng = farray_fetch($ResSnForBrChng); 
						extract($RowSnForBrChng);
						$SnClosedMsg = '';
						
						if ($EndDate!='' AND $TodaysDateChk!='') 
						{
							if ($TodaysDateChk > $EndDate) 
							{
								$SnClosedMsg = "Session For Branch Change Is Closed...!";
							}
						}
						else
						{
							$SnClosedMsg = "Session Is Not Available For Branch Change";
						}
						/*  -----------------------------------------
							check session is open for branch change
							-----------------------------------------
						*/
						// If approved and If payment is done and branch changed then show changed data
						if (in_array($BrChgRqstState, $ArrProfileStatus)) 
						{
							$SqlEditRqstRej = "SELECT NewData FROM CorrectionRequest WHERE StuId='$SingleStuId' AND ReqType='$CorrReqMode'";
							$ResEditRqstRej = fexecute($SqlEditRqstRej);
							while ($RowEditRqstRej = farray_fetch($ResEditRqstRej)) 
							{ 
								extract($RowEditRqstRej); 
								$OldData = array_filter(explode('|', $OldData));
								$NewData = array_filter(explode('|', $NewData));
								$Newbranch = $NewData[1]; $Newexam = $NewData[2]; $Newcollege = $NewData[3];
								$BrName=GetMasterName("branch",$Newbranch);
								$EmName=GetEmName($Newexam);
								$CgName=GetMasterName("Colleges",$Newcollege);
							}
							$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and CgId='$Newcollege' and CoId='$CourseId' and EmId='$Newexam' and StuId='$SingleStuId' and PaymentStat='1'","PaymentStat");
							$OtherSemStatus = 0;
						}

						// Go To Statment
						ShowBrChgMsg : 
						if ($CanNotChBr == 1) 
						{
							?><tr><td colspan="9" class="text-red">You Can Not Change Branch, You Must Pass All Exam To Change Branch</td></tr><?php
							exit;
						}
						?>
						<tr>
							<td style="text-align: center;"><?php echo ++$coun?></td>
							<td style="text-align: center;"><?php echo $SnName=GetSnName($StuSnNo);?></td>
							<td><?php echo $CgName;?></td>
							<td><?php echo $CoName=GetMasterName("Courses",$CourseId);?></td>
							<td><?php echo $BrName;?></td>
							<td><?php echo $EmName;?></td>
							<td><?php echo $StuAppNo; ?></td>
							<td>
							<?php 
								if ($PayStatus == 1)
								{
									if ($OtherSemStatus == 1){ echo '-'; }
									else{ echo 'PAID'; } 
								}
								else
								{
									echo 'UNPAID';
								}
							?>
							</td>
							<td>
							<?php 

							
                                if ($BrChgRqstState == 'R') 
                                { 
                                    $title = 'Edit'; 
                                    $RqstTitle = 'EditRqst';
                                    $Pipe = '|';
                                }
                                elseif($BrChgRqstId == '')
                                { 
                                    $title = 'Change Branch'; $Pipe = '';
                                }

                                if ($title == 'Change Branch' AND $SnClosedMsg != '') 
                                { 
                                    echo $title = "<p style='color:red;'>".$SnClosedMsg."</p>";
                                }
                                else
                                {               
                                    ?>  
                                    <a href="<?php echo $GetProfileChangePage; ?>?Edit=<?php echo base64_encode($RqstTitle);?>&ClgTyp=<?php echo base64_encode($ReqMode); ?>&Stu=<?php echo base64_encode($SingleStuId);?>&RTY=<?php echo base64_encode($CorrReqMode);?>&SNO=<?php echo base64_encode($StuSnNo);?>&C=<?php echo base64_encode($CourseId);?>&B=<?php echo base64_encode($BranchId);?>&E=<?php echo base64_encode($SingleEmId);?>&F=<?php echo base64_encode($FacultyId);?>&Cl=<?php echo base64_encode($CollegeId);?>&AppStatus=<?php echo $BrChgRqstState; ?>&BcReqId=<?php echo base64_encode($BrChgRqstId); ?>&WrkFlwElgId=<?php echo base64_encode($ElgAutoId); ?>"><?php echo $title ?>
                                    </a> 
                                    <?php
                                }
                                echo $Pipe;
                                if ($BrChgRqstId != '') 
                                {
                                    ?>
                                    <a href="<?php echo $GetProfileChangePage; ?>?view=<?php echo base64_encode('yes');?>&BcReqId=<?php echo base64_encode($BrChgRqstId); ?>&RTY=<?php echo base64_encode($CorrReqMode);?>&PaymentStat=<?php echo base64_encode($PayStatus); ?>"><i class="fa fa-eye" aria-hidden="true" style="color:green;font-size:18px;"></i></a>
                                    <?php 
                                }
							?>
							</td>
						</tr>
						<?php
			        }
				}
			/* NEW TEST */
			?>
		</tbody>
	</table>
	<?
}
else
{
	?>
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th>Student Name</th>
				<th>College Name</th>
				<th>Faculty</th>
				<th>Course</th>
				<th>Branch</th>
				<th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$Count=0;
			if ($StuPRN != ''){
				$condition="per.StuRgNo='$StuPRN' or per.StuEnrollNo='$StuPRN'";
			}else{
				$uniqId = $_SESSION['uniq_id'];
				foreach ($ArrOfStuRgNo as $value) {
					$condition="per.StuRgNo='$value' and per.StuUniqId='$uniqId' ";
				}
			}
			if ($CollegeId != '') {
				$conditionNew = " and acad.StuAcadCgId='$CollegeId'";
			}else{
				$conditionNew = '';
			}
			$SqlRequest="SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadCgId from TabStuPersonal as per join TabStuAcademic as acad ON per.StuId = acad.StuId where $condition and acad.StuId=per.StuId and per.StuStat='1' $conditionNew";//StuUniqId
			$ResRequest=fexecute($SqlRequest);
			while($RowStudDetails=farray_fetch($ResRequest))
			{
				extract($RowStudDetails);
				$FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
				if ($CollegeId == '') {
					$ClgName=GetMasterName("Colleges",$StuAcadCgId);
				}else{
					$ClgName=GetMasterName("Colleges",$CollegeId);
				}
				$FacName=GetMasterName("Faculty",$StuAcadFacId);
				$CoName=GetMasterName("Courses",$StuAcadCoId);
				$BrName=GetMasterName("branch",$StuAcadBrId);

				$GetProfileChangePage=get_val("select CdSpFlag from codes where CdId='$CorrReqMode' and CdType='CORR_REQ' limit 1","CdSpFlag");
				$sel_session=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
				?>
				<tr>
					<td style="text-align: center;"><?php echo ++$Count;?></td>
					<td><?php echo $FullName ?> </td>
					<td><?php echo $ClgName ?> </td>
					<td><?php echo $FacName ?> </td>
					<td><?php echo $CoName ?> </td>
					<td><?php echo $BrName ?> </td>
					<td style="text-align: center;"><a href="<?php echo $GetProfileChangePage; ?>?SID=<?php
					echo base64_encode($StuId);?>&RTY=<?php echo base64_encode($CorrReqMode);?>&SNO=<?php echo base64_encode($sel_session);?>">Apply</a></td>
				</tr>
				<?php 
			}
			if ($Count == 0) {
				?>
				<tr>
					<td colspan="7" style="color: red; text-align: center;">No Record Found...!</td>
				</tr>
				<?php 
			}
			?>
		</tbody>
	</table>
	<?php 
} 
exit;
$MyOldCode = 0;
if ($MyOldCode == 1) 
{
	foreach ($ArrOfStuId as $StuIndex => $StuId)
	{
		$CollegeId = $ArrOfStuClgId[$StuIndex];
		$CourseId = $ArrOfStuCourseId[$StuIndex];
		$ExamId = $ArrOfStuExamId[$StuIndex];
		$FacultyId = $ArrOfStuFacId[$StuIndex];

		$BrChgRqstState = get_val("SELECT ApproveStat FROM CorrectionRequest WHERE StuId='$StuId' AND ReqType='$CorrReqMode'","ApproveStat");
		if ($BrChgRqstState == 'R') // Requested and edits request
		{
			// ReqMode ==  In college/Other college
			$SqlEditRqst = "SELECT ReqMode,NewData FROM CorrectionRequest WHERE StuId='$StuId' AND ReqType='$CorrReqMode'";
			$ResEditRqst = fexecute($SqlEditRqst);
			while ($RowEditRqst = farray_fetch($ResEditRqst)) 
			{ 
				extract($RowEditRqst); 
				$NewData = array_filter(explode('|', $NewData));
				$Newbranch = $NewData[1]; $Newexam = $NewData[2]; $Newcollege = $NewData[3];
			}
		}
		$StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuSnNo");

		$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and CgId='$CollegeId' and CoId='$CourseId' and EmId='$ExamId' and StuId='$StuId' and PaymentStat='1'","PaymentStat");

		$StuAcadBrId = get_val("SELECT StuAcadBrId FROM TabStuAcademic WHERE StuAcadFacId='$FacultyId' AND StuAcadCoId='$CourseId' AND StuAcadEmId='$ExamId' AND StuStat='1' AND StuId='$StuId'","StuAcadBrId");
		$BrName=GetMasterName("branch",$StuAcadBrId);
		$EmName=GetEmName($ExamId);
		$CgName=GetMasterName("Colleges",$CollegeId);

		/*  -----------------------------------------
			check session is open for branch change
			-----------------------------------------
		*/
		$ChkSnForBrChng = "SELECT StartDate,EndDate FROM CtSessionCalendar WHERE SnNo='$StuSnNo' AND EmId = '$ExamId' AND SnCalType = '$CdIdForBrChng' AND EntryStat = 1";
		$ResSnForBrChng = fexecute($ChkSnForBrChng);
		$RowSnForBrChng = farray_fetch($ResSnForBrChng); 
		extract($RowSnForBrChng);
		$SnClosedMsg = '';
		
		if ($EndDate!='' AND $TodaysDateChk!='') 
		{
			if ($TodaysDateChk > $EndDate) 
			{
				$SnClosedMsg = "Session For Branch Change Is Closed...!";
			}
		}
		else
		{
			$SnClosedMsg = "-";
		}
		/*  -----------------------------------------
			check session is open for branch change
			-----------------------------------------
		*/
		
		// If approved and If payment is done and branch changed then show changed data
		if (in_array($BrChgRqstState, $ArrProfileStatus)) 
		{
			$SqlEditRqstRej = "SELECT NewData FROM CorrectionRequest WHERE StuId='$StuId' AND ReqType='$CorrReqMode'";
			$ResEditRqstRej = fexecute($SqlEditRqstRej);
			while ($RowEditRqstRej = farray_fetch($ResEditRqstRej)) 
			{ 
				extract($RowEditRqstRej); 
				$OldData = array_filter(explode('|', $OldData));
				$NewData = array_filter(explode('|', $NewData));
				$Newbranch = $NewData[1]; $Newexam = $NewData[2]; $Newcollege = $NewData[3];
				$BrName=GetMasterName("branch",$Newbranch);
				$EmName=GetEmName($Newexam);
				$CgName=GetMasterName("Colleges",$Newcollege);
			}

			$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$StuSnNo' and CgId='$Newcollege' and CoId='$CourseId' and EmId='$Newexam' and StuId='$StuId' and PaymentStat='1'","PaymentStat");
		}
		?>
		<tr>
			<td style="text-align: center;"><?php echo ++$coun?></td>
			<td style="text-align: center;"><?php echo $SnName=GetSnName($StuSnNo);?></td>
			<td><?php echo $CgName;?></td>
			<td><?php echo $CoName=GetMasterName("Courses",$CourseId);?></td>
			<td><?php echo $BrName;?></td>
			<td><?php echo $EmName;?></td>
			<td><?php echo $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1","StuAppNo");?></td>
			<?php 
				if ($PayStatus == 1)
				{ 
					?>
					<td>PAID</td>
					<td style="text-align: center;">
						<?php
						if ($BrChgRqstState == 'A' || $BrChgRqstState == 'IA' || $BrChgRqstState == 'OA') 
						{ 
							$ApprovMessage = '<p class="text-green">Branch Change Request Approved By College.</p>'; 
						}
						elseif ($BrChgRqstState == '7' || $BrChgRqstState == '8' || $BrChgRqstState == '9')
						{ 
							$ApprovMessage = '<p class="text-green">Your Branch Has changed.</p>'; 
						}
						elseif ($BrChgRqstState == 'S') { echo 'Request Submitted.'; }
						elseif ($BrChgRqstState == 'R') { $title = 'Edit'; $RqstTitle = 'EditRqst'; }
						elseif ($BrChgRqstState == '-1' || $BrChgRqstState == '-2') 
						{ 
							$RejectTitle = '<p class="text-red">Your Branch Change Request Rejected By Your College.</p>';  $RqstTitle = ''; 
						}
						elseif ($BrChgRqstState == '-3') 
						{ 
							$RejectTitle = '<p class="text-red">Your Branch Change Request Rejected By Requested College.</p>';  
							$RqstTitle = ''; 
						}
						else
						{ 
							$title = 'Change Branch'; 
						}					
						if ($title == 'Change Branch' AND $SnClosedMsg != '') 
						{ 
							echo $title = "<p style='color:red;'>".$SnClosedMsg."</p>";
						}
						else
						{				
							?>	
							<a href="<?php echo $GetProfileChangePage; ?>?Edit=<?php echo base64_encode($RqstTitle);?>&ClgTyp=<?php echo base64_encode($ReqMode); ?>&Stu=<?php echo base64_encode($StuId);?>&RTY=<?php echo base64_encode($CorrReqMode);?>&SNO=<?php echo base64_encode($StuSnNo);?>&C=<?php echo base64_encode($CourseId);?>&B=<?php echo base64_encode($StuAcadBrId);?>&E=<?php echo base64_encode($ExamId);?>&F=<?php echo base64_encode($FacultyId);?>&Cl=<?php echo base64_encode($CollegeId);?>&AppStatus=<?php echo $BrChgRqstState; ?>"><?php echo $title ?></a>
							<?php echo $RejectTitle; echo $ApprovMessage; 
						}
						?>
					</td>
					<?php 
				}
				else
				{
					?>
					<td>UNPAID</td>
					<td>
						<?php 
							if ($BrChgRqstState == 'IA') 
							{
								echo "<p class='text-green'>Branch Change Request Approved By Your College.</p>";
								echo "<p class='text-red'>Please Pay Fees Of New Branch.</p>";
							}
							elseif ($BrChgRqstState == 'OA') 
							{
								echo "<p class='text-green'>Branch Change Request Approved By Your College.</p>";
								echo "<p class='text-red'>Branch Change Request Approval Pending From Requested College.</p>";
							}
							elseif ($BrChgRqstState == 'A') 
							{
								echo "<p class='text-green'>Branch Change Request Approved By Requested College.</p>";
							}
						?>
					</td>
					<?php
				}
			?>
		</tr>
		<?php
	}
}
?>