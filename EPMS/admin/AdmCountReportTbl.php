<style>
	.text-center{ text-align: center; }
	.text-left{ text-align: left; }
	table tr td { padding: 5px 2px;}
	table tr th { padding: 15px 12px;}
</style>
<?php
$TblSty = "table table-hover";
if ($sel_level != '') { $LevelCondi = " AND StuAcadCoLvl = '$sel_level'"; }
if ($FacId != '') { $FacCondi = " AND CfFacId = '$FacId'"; }
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1' $FacCondi";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);
	$ArrFaculty[$CfFacId] = $FcDesc;
	$ArrFacultyId[] = $CfFacId;
}
$SqlColvl = "SELECT LevelName,LevelId FROM `CtCourseLevel` WHERE EntryStat='E'";
$ResColvl = fexecute($SqlColvl);
$TotalColvl = fnum_rows($ResColvl);
while($GetColvl = farray_fetch($ResColvl))
{
	extract($GetColvl);
	$ArrCoLvl[$LevelId] = $LevelName;
}
// Course Array
$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1' AND CfFcId IN ( '" . implode($ArrFacultyId, "', '") . "' ) ";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
	extract($GetCourse);
	$ArrCourse[$CfCoId] = $CoName;
	$ArrCourseId[] = $CfCoId;
}
// Branch Array
$SqlBranch = "SELECT CfBrId, branch_name, pattern_name FROM ".TABLE_BRANCH." WHERE EntryStat='1' AND CfCoId IN ( '" . implode($ArrCourseId, "', '") . "' ) ";
$ResBranch = fexecute($SqlBranch);
while ($GetBranch = farray_fetch($ResBranch))
{
	extract($GetBranch);
	$ArrBranchId[] = $CfBrId;
	$ArrBranch[$CfBrId] = $branch_name;
	$ArrPattern[$CfBrId] = $pattern_name;
}

$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrCourseId, "', '") . "' ) and EntryStat='1' ORDER BY EmId";
//  order by CfCoId,CfBrId,EmId
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfExamId[]=$EmId;
    $ArrOfEmIdEmName[$EmId]=$EmName;

    $SqlCollegeMaster="select id, CfCgId, Intake, CfCoId, CfBrId from cocolleges where EntryStat='1' and SnNo='$sel_session' and CfCoId='$CfCoId' and CfBrId='$CfBrId'";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
	    extract($GetCollegeMaster);
	    $ArrOfCgId[$CfCgId]=$CfCgId;
	    $ArrOfCgIntake[$CfCgId][$CfBrId]=$Intake;
	}
}

// College Array
$SqlClg = "SELECT CgId, CgName, CgCode FROM ".TABLE_COLLEGE." WHERE EntryStat='1' AND CgId  IN ( '" . implode($ArrOfCgId, "', '") . "' ) ";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
	extract($GetClg);
	$ArrCollege[$CgId] = $CgCode." - ".$CgName;
}

// Mamta
// Student Personal Data
$SqlPerStuId = "SELECT StuId FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session'";

$SqlAcadDetail = "SELECT StuRgNo,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' $LevelCondi AND StuId IN ($SqlPerStuId) AND StuAcadEmId IN ( '" . implode($ArrOfExamId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";
$ResAcadDetail=fexecute($SqlAcadDetail);
while($RowAcadDetail=farray_fetch($ResAcadDetail))
{
	extract($RowAcadDetail);
	$ArrOfStuCourse[$StuAcadCoId] = $StuAcadCoId;
	$ArrOfCombination[$StuAcadCgId][$StuAcadCoId][$StuAcadBrId][] = $StuAcadEmId;
	$ArrOfStudentsEmWise[$StuAcadCgId][$StuAcadEmId][] = $StuId;
}
// Approved Student Condition
$ApprovedCondi = " AND EntryStat = 'A'";
$ApprovedStudents = "SELECT CgId AS IcrCgId, EmId AS IcrEmId, FormNo FROM `icrregnforms` WHERE BatchNo = '$sel_session' AND StuId IN ($SqlPerStuId $ApprovedCondi)";
$ResApprovedStudents=fexecute($ApprovedStudents);
while($RowApprovedStudents=farray_fetch($ResApprovedStudents))
{
	extract($RowApprovedStudents);
	$ArrOfStudentsApproved[$IcrCgId][$IcrEmId][] = $FormNo;
}

// Payment Info
$StudPaidFeesSql = "SELECT PaymentAmnt, StuId AS PayStuId, CgId AS PayCgId, CoId AS PayCoId, EmId AS PayEmId from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' ) and EmId IN ( '" . implode($ArrOfExamId, "', '") . "' ) and CgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuId IN ($SqlPerStuId)";
$ResPaidFeesSql=fexecute($StudPaidFeesSql);
while($RowPaidFeesSql=farray_fetch($ResPaidFeesSql))
{
	extract($RowPaidFeesSql);
	// $ArrStudPaidFees[$PayCgId][$PayEmId][$PayStuId] = $PaymentAmnt;
	$ArrStudentsPaid[$PayCgId][$PayEmId][$PayStuId] = $PayStuId;
}
// echo "<pre>"; print_r($ArrStudPaidFees);exit;

if (PARAM_CONFIG_MODE=='HBSU') 
{ 
	?>
	<table border="1" class="<?php echo $TblSty;?>" <?php echo $ExlTblSty; ?>>
	    <thead>
	        <tr>
	            <th style="text-align:center;">Sr. No</th>
	            <th style="text-align:left;">Faculty</th>
	            <th style="text-align: left;">Course Name</th>
	            <th style="text-align: left;">Branch</th>
	            <th style="text-align: left;">Program Year</th>
	            <th style="text-align: left;">College Name</th>
	            <th style="text-align: center;">Intake</th>
	            <th style="text-align: center;">Admissions</th>
	            <?php if ($sel_session != '1') { ?>  <th style="text-align: center;">Total Fee Collected </th> <?php } ?>
	        </tr>
	    </thead>
	    <tbody>
		<?php 
			$count=1;
			$FessTotal=0;
			$TotalIntakeCount = 0;
			$TotalAdmCount = 0;
			$TotalFeesCount = 0;
			if ($FacId != '') { $con = " AND b.CfFcId='$FacId'"; }else{ $con=""; }
			$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfBrId, a.CfCgId, a.Intake, b.CfFcId FROM cocolleges AS a INNER JOIN Courses AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' $con AND b.EntryStat='1' AND a.EntryStat='1' ORDER BY a.CfCgId";
			$ResSelClg = fexecute($SqlSelClg);
			while ($GetSelClg = farray_fetch($ResSelClg))
			{
				extract($GetSelClg);
				$CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearSrNo='1' AND CoYearStat='1'","CoYearName");
				if (array_key_exists($CfFcId,$ArrFaculty)){ $FacultyName = $ArrFaculty[$CfFcId]; }
				if (array_key_exists($CfCoId,$ArrCourse)){ $CourseName = $ArrCourse[$CfCoId]; }
				if (array_key_exists($CfBrId,$ArrBranch)){ $BranchName = $ArrBranch[$CfBrId]; }
				if (array_key_exists($CfCgId,$ArrCollege)){ $CollegeName = $ArrCollege[$CfCgId]; }
				// if year is 19-20 dont show payment details
				if ($sel_session != '1')
				{
					// Students who paid fess and count
					$PaidStuSql = "SELECT StuAdmPayAmnt from PaymentResponse as payres  JOIN StuAdmPaymentDetails JOIN TabStuAcademic as a ON payres.StuId = StuAdmPayStuId and payres.PaymentId = StuAdmPayResId and payres.StuId=a.StuId  where Module='AF' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and payres.SnNo='$sel_session' and a.StuAcadFacId='$CfFcId' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' and a.StuStat='1' GROUP BY payres.StuId";
					$ResPaidStu = fexecute($PaidStuSql);
					$PaidStuCount=0;
					while ($GetPaidStu = farray_fetch($ResPaidStu))
					{
						extract($GetPaidStu);
						$FessTotal += $StuAdmPayAmnt;
						$PaidStuCount++;
					}
				}
				else
				{
					// Total student admitted
					$StudIntake=get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuUniqId=b.StuUniqId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0'","IntakeCnt");
				}
				// If no fees is collected then don't show that row
				if ($FessTotal == 0 && $sel_session != '1') { continue; }?>
				<tr>
					<td style="text-align: center;"><?php echo $count; ?></td>
					<td><?php echo $FacultyName; ?></td>
					<td><?php echo $CourseName; ?></td>
					<td><?php echo $BranchName; ?></td>
					<td><?php echo $CourseYears; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td style="text-align: center;"><?php echo $Intake; ?></td>
					<?php // if year is not 19-20
						if ($sel_session != '1') { ?>
						<td style="text-align: center;"><?php echo $PaidStuCount; ?></td>
						<td style="text-align: center;"><?php echo $FessTotal; ?></td>
						<?php }else{ ?>
						<td style="text-align: center;"><?php echo $StudIntake; ?></td>
					<?php } ?>
				</tr>
				<?php
				$count++;
				$TotalIntakeCount += $Intake;
				if ($sel_session != '1') { $TotalAdmCount += $PaidStuCount; }else{ $TotalAdmCount += $StudIntake; }
				if ($sel_session != '1') { $TotalFeesCount += $FessTotal; $FessTotal=0;}
			}
			if ($count==1)
			{
				?>
				<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
				<?php
			}
			else
			{
				?>
				<tr>
					<td colspan="6" style="text-align: right;font-weight: bolder;">Total: </td>
					<td style="text-align: center;"><?php echo $TotalIntakeCount;?></td>
					<td style="text-align: center;"><?php echo $TotalAdmCount;?></td>
					<?php if ($sel_session != '1') { ?>  
						<td style="text-align: center;"><?php echo $TotalFeesCount;?></td> <?php } ?>
				</tr>
				<?php
			}
		?>
		</tbody>
	</table>
	<?php 
}
else
{
	// Mamta
	if (empty($ArrOfCombination))
	{
		?>
		<script>$("#Entpdf").hide();$(".Print").hide();</script>
		<p style="text-align: center;color: red;">No Record Found...!</p>
		<?php
		exit;
	}
	if ($_Mode != 'pdf' AND $_Mode != 'excel') 
	{
		$FacultyName = $ArrFaculty[$FacId];
		$CourseLevelName = $ArrCoLvl[$sel_level];
		?>
		<p><b>Faculty: <?php echo $FacultyName;?></b></p>
		<p><b>Course Level: <?php echo $CourseLevelName;?></b></p>
		<?php
	}
	foreach ($ArrOfCombination as $IndexCgId => $ArrOfCourse) 
	{
		if (!in_array($IndexCgId, $ArrOfCgId)) { continue; }
		$CollegeName = $ArrCollege[$IndexCgId];
		foreach ($ArrOfCourse as $IndexCourse => $ArrOfBranch) 
		{
			$CourseName = $ArrCourse[$IndexCourse];
			?>
			<table class="<?php echo $TblSty;?>" width="100%" <?php echo $ExlTblSty; ?>>
				<thead>
					<tr>
						<th style="text-align: left;" colspan="7">
							College Name: <?php echo $CollegeName; ?>
						</th>
					</tr>
					<tr>
						<th width="25%" class="text-left">Branch</th>
						<th width="25%" class="text-left">Exam</th>
						<th width="10%" class="text-center"> Intake </th>
						<th width="10%" class="text-center"> Enrolled </th>
						<th width="10%" class="text-center"> Approved </th>
						<th width="10%" class="text-center"> Paid </th>
						<th width="10%" class="text-center"> Unpaid </th>
					</tr>
				</thead>
			</table>
			<table class="<?php echo $TblSty;?>" width="100%" <?php echo $ExlTblSty; ?>>
				<tbody>
				<?php
				foreach ($ArrOfBranch as $IndexBranch => $ArrOfExam) 
				{
					$BranchName = $ArrBranch[$IndexBranch]." - ".$ArrPattern[$IndexBranch];
					$ArrUniqueExam = array_unique($ArrOfExam);
					foreach ($ArrUniqueExam as $Index => $ExamId) 
					{
						$ImplodeUnPaidStuId = "";
						$GetUnPaidDiff = "";
						$StudentEnrolled = "";
						$StudentsApproved = "";
						$StudentFeesPaid = "";
						$StudentFeesUnPaid = "";

						$StudentsArray = $ArrOfStudentsEmWise[$IndexCgId][$ExamId];
						$StudentsApprovedArray = $ArrOfStudentsApproved[$IndexCgId][$ExamId];
						$StudentsPaidArray = $ArrStudentsPaid[$IndexCgId][$ExamId];
						
						$GetUnPaidDiff = array_filter(array_diff($StudentsArray,$StudentsPaidArray))	;
						$ImplodeUnPaidStuId = base64_encode(implode('|',$GetUnPaidDiff));
						// echo "<pre>";
						// print_r($StudentsArray);
						// print_r($GetUnPaidDiff);
						// print_r($ImplodeUnPaidStuId);
						// exit;
						$ExamName = $ArrOfEmIdEmName[$ExamId];
						$ClgIntakeCapacity = $ArrOfCgIntake[$IndexCgId][$IndexBranch];
						$StudentEnrolled = count($StudentsArray);
						$StudentsApproved = count($StudentsApprovedArray);
						$StudentFeesPaid = count($StudentsPaidArray);
						$StudentFeesUnPaid = $StudentEnrolled - $StudentFeesPaid;

						$ComboVal = $IndexCgId.'|'.$ExamId.'|'.$IndexBranch.'|'.$IndexCourse;
						$ComboValFocus = $IndexCgId.'_'.$ExamId.'_'.$IndexBranch.'_'.$IndexCourse;
						?>
							<tr>
								<td width="25%"><?php echo $BranchName; ?></td>
								<td width="25%"><?php echo $ExamName; ?></td>
								<td width="10%" class="text-center"><?php echo $ClgIntakeCapacity; ?></td>
								<td width="10%" class="text-center">
									<a href="#" onclick='ajax_combo3("AdmCountReportSave.php","#AdmCountReport","#SaveMessage","",".body_overlay","ShowDetailInformation|StudentEnrolled","<?php echo $ComboVal; ?>")' id="<?php echo $ComboValFocus; ?>">
										<?php echo $StudentEnrolled;?>
									</a>
								</td>
								<td width="10%" class="text-center">
									<a href="#" onclick='ajax_combo3("AdmCountReportSave.php","#AdmCountReport","#SaveMessage","",".body_overlay","ShowDetailInformation|StudentApproved","<?php echo $ComboVal; ?>")' id="<?php echo $ComboValFocus; ?>">
										<?php echo $StudentsApproved;?>
									</a>
								</td>
								<td width="10%" class="text-center">
									<a href="#" onclick='ajax_combo3("AdmCountReportSave.php","#AdmCountReport","#SaveMessage","",".body_overlay","ShowDetailInformation|StudentPaid","<?php echo $ComboVal; ?>")' id="<?php echo $ComboValFocus; ?>">
										<?php echo $StudentFeesPaid;?>
									</a>
								</td>
								<td width="10%" class="text-center">
									<?php 
									if(empty($StudentFeesUnPaid))
									{
										echo $StudentFeesUnPaid;
									}
									else
									{
										?>
										<input type="hidden" name="UnPaidStuArr<?php echo $ComboVal; ?>" id="UnPaidStuArr<?php echo $ComboVal; ?>" value="<?php echo $ImplodeUnPaidStuId; ?>">
										<a href="#" onclick='ajax_combo3("AdmCountReportSave.php","#AdmCountReport","#SaveMessage","",".body_overlay","ShowDetailInformation|StudentUnPaid","<?php echo $ComboVal; ?>")' id="<?php echo $ComboValFocus; ?>">
											<?php echo $StudentFeesUnPaid;?>
										</a>
										<?php 
									}
									?>
								</td>
							</tr>
						<?php
						$TotalStudentEnrolled += $StudentEnrolled;
						$TotalStudentsApproved += $StudentsApproved;
						$TotalPaidCount += $StudentFeesPaid;
						$TotalUnPaidCount += $StudentFeesUnPaid;
					}
				}
				?>
				</tbody>
			</table>
			<?php
		}
	}
	?>
	<table class="<?php echo $TblSty;?>" <?php echo $ExlTblSty; ?> width="100%">
	<?php
	if (empty($ArrOfCombination))
	{
		if ($_Mode != 'pdf' AND $_Mode != 'excel') 
		{
			?>
			<script>$("#Entpdf").hide();$(".Print").hide();</script>
			<?php
		}
		?>
		<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
		<?php
	}
	else
	{ 
		$colspan = '3';
		?>
		<tr>
			<td colspan="<?php echo $colspan; ?>" style="text-align: right;font-weight: bolder;" >Total: </td>
			<td width="10%" class="text-center"><?php echo $TotalStudentEnrolled;?></td>
			<td width="10%" class="text-center"><?php echo $TotalStudentsApproved;?></td>
			<td width="10%" class="text-center"><?php echo $TotalPaidCount;?></td>
			<td width="10%" class="text-center"><?php echo $TotalUnPaidCount;?></td>
		</tr>
		<?php
	}
	?>
	</table>
<?php } ?>
