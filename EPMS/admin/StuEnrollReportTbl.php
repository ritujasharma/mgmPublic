
<?php
$SessionName = GetSnName($sel_session);

$SqlCatList = "SELECT CatCode,CatId FROM CtCatMaster WHERE IsActive = 1";
$ResCatList=fexecute($SqlCatList);
$Count=0;
while($GetCatList=farray_fetch($ResCatList))
{
	extract($GetCatList);
	$ArrCatName[$CatId] = $CatCode;
}
$SqlColvl = "SELECT LevelName,LevelId FROM `CtCourseLevel` WHERE EntryStat='E'";
$ResColvl = fexecute($SqlColvl);
$TotalColvl = fnum_rows($ResColvl);
while($GetColvl = farray_fetch($ResColvl))
{
	extract($GetColvl);
	$ArrCoLvl[$LevelId] = $LevelName;
}
// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFacId[] = $CfFacId; $ArrFaculty[$CfFacId] = $FcDesc;
}
if($sel_course!=''){ $CourseComboCondition=" and CfCoId='$sel_course' limit 1"; }
//query to get all the courses if course selection is empty
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$FacId' and EntryStat='1' $CourseComboCondition";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoName[]=$CoName;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
}
if($sel_branch!=''){ $BranchComboCondition=" and CfBrId='$sel_branch' limit 1"; }
//query to get all the branches if branch selection is empty
$SqlBranchMaster="select CfBrId, branch_code, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $BranchComboCondition";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrName[]=$branch_name;
    $ArrOfBrCode[$CfBrId]=$branch_code;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}

if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
//query to get all the exams if exam selection is empty
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmName[]=$EmName;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    $ArrOfEmIdCrName[$EmId]=$ArrOfCoIdCoName[$CfCoId];
}
if($_SESSION['CgId']!='')
{ 
	$sel_college=$_SESSION['CgId']; // For College Login...
	$CollegeComboCondition = " and CgId='$sel_college' limit 1";
}
elseif($sel_college!=''){ $CollegeComboCondition=" and CgId='$sel_college' limit 1"; }
//query to get all the colleges if college selection is empty
$SqlCollegeMaster="select CgCode, CgName, CgId from Colleges where EntryStat='1' $CollegeComboCondition";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgId[]=$CgId;
    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
}

// Student Personal Data
$SqlPerStuId = "SELECT StuId,StuUniqId,StuFullNameEng,StuEnrollNo,StuRgNo,StuBirthDate,StuGender FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session'";
$ResPerStuId=fexecute($SqlPerStuId);
while($RowPerStuId=farray_fetch($ResPerStuId))
{
	extract($RowPerStuId);
	if ($StuGender == 'F') { $StuGender='Female'; }elseif ($StuGender == 'M') { $StuGender='Male'; }
	$ArrOfStuId[] = $StuId;
	$ArrOfPersonal[$StuId] = array('StuName' => $StuFullNameEng,'EnrollNo' => $StuEnrollNo, 'RgNo' => $StuRgNo,'UniqId' => $StuUniqId,'DOB' => $StuBirthDate,'Sex' => $StuGender);
	
}
// Student Address Data
$SqlAddrData = "SELECT StuId,StuMobNo,StuEmailId FROM TabStuAddress WHERE StuStat='1' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' )";
$ResAddrData=fexecute($SqlAddrData);
while($RowAddrData=farray_fetch($ResAddrData))
{
	extract($RowAddrData);
	$ArrOfAddress[$StuId] = array($StuMobNo,$StuEmailId);
}
// Student Reservation Data
$SqlReservationData = "SELECT StuId,StuConstiCate FROM TabStuReservation WHERE StuStat='1' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' )";
$ResReservationData=fexecute($SqlReservationData);
while($RowReservationData=farray_fetch($ResReservationData))
{
	extract($RowReservationData);
	$ArrOfReserv[$StuId] = $ArrCatName[$StuConstiCate];
}
// Student Academic Data
//$SqlAcadDetail = "SELECT StuRgNo,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuAcadCoLvl='$sel_level' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";

$SqlAcadDetail = "SELECT StuRgNo,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuAcadCoLvl='$sel_level' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";

$ResAcadDetail=fexecute($SqlAcadDetail);
while($RowAcadDetail=farray_fetch($ResAcadDetail))
{
	extract($RowAcadDetail);
	//$StuBranchCode = $ArrOfBrCode[$StuAcadBrId];
	//$ArrStuAcad[$StuId] = array('Faculty' => $StuAcadFacId,'Course' => $StuAcadCoId,'Level' => $StuAcadCoLvl,'Branch' => $StuAcadBrId,'Exam' => $StuAcadEmId,'College' => $StuAcadCgId,'BrCode' => $StuBranchCode);
	$ArrOfStuCourse[$StuAcadCoId] = $StuAcadCoId;
	// $ArrOfRg[$StuRgNo] = $StuRgNo;

	$ArrOfCombination[$StuAcadCgId][$StuAcadCoId][$StuAcadBrId][] = $StuAcadEmId;
	$ArrOfStudentsEmWise[$StuAcadCgId][$StuAcadEmId][] = $StuId;
}
// echo "<pre>";
// print_r($ArrOfStudentsEmWise);die();
// Student Icrregi Data
// $IcrData = "SELECT Batch,CfIsProv,StuId FROM icrregnforms WHERE RgNo IN ( '" . implode($ArrOfRg, "', '") . "' ) AND CfCoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' )";
$IcrData = "SELECT Batch,CfIsProv,StuId FROM icrregnforms WHERE CfCoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' )";
$ResIcrData=fexecute($IcrData);
while($RowIcrData=farray_fetch($ResIcrData))
{
	extract($RowIcrData);
	$ArrIsProv[$StuId] = $CfIsProv;
	if ($Batch == 'BR_CHG') { $Changed = 1; }else{ $Changed = 0; }
	$ArrBranchChangedStu[$StuId] = $Changed;
}
// Payment Info
$StudPaidFeesSql = "SELECT PaymentAmnt, StuId AS PayStuId, CgId AS PayCgId, CoId AS PayCoId, EmId AS PayEmId from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' ) and EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )";
$ResPaidFeesSql=fexecute($StudPaidFeesSql);
while($RowPaidFeesSql=farray_fetch($ResPaidFeesSql))
{
	extract($RowPaidFeesSql);
	$ArrStudPaidFees[$PayCgId][$PayEmId][$PayStuId] = $PaymentAmnt;
}
// echo "<pre>";print_r($ArrStudPaidFees);die();
// $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");

$HeadArr = ['Sr. No.','PR No.','Eligibility No.','Student Name','Course Code','DOB','Gender','Mobile No.','Email Id','Category','Fees Paid','Fees Receipt'];

$HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-center','text-left','text-center','text-left','text-left','text-center','text-center'];

if ($Mode == 'transfer')
{ 
	array_push($HeadArr,'Transfer <br><input type="button" style="width:70px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="SelectAllStu()" />'); 
	array_push($HeadPos,'text-center');
}
// if (empty($ArrStuAcad)) { echo "No Data Found...!"; exit; }
if (empty($ArrOfStudentsEmWise)) { echo "No Data Found...!"; exit; }

/* ******************Practice Code MAmta******************** */
	$FacultyName = $ArrFaculty[$FacId];
	$CourseLevelName = $ArrCoLvl[$sel_level];
	foreach ($ArrOfCombination as $IndexCgId => $ArrCourseMaster) 
	{
		$CollegeName = $ArrOfCgIdCgName[$IndexCgId];
		foreach ($ArrCourseMaster as $IndexCourseId => $ArrBranchMaster) 
		{
			$CourseName = $ArrOfCoIdCoName[$IndexCourseId];
			foreach ($ArrBranchMaster as $IndexBranchId => $ArrExamMaster) 
			{
				$BranchName = $ArrOfBrIdBrName[$IndexBranchId];
				$ArrUniqueExam = array_unique($ArrExamMaster);

				foreach ($ArrUniqueExam as $Index => $ExamId) 
				{
					$ExamName = $ArrOfEmIdEmName[$ExamId];
					?>
					<table class="table table-hover" width="100%">
						<thead>
							<tr>
								<th>Academic Year: <?php echo $SessionName;?></th>
								<th>Faculty: <?php echo $FacultyName;?></th>
								<th>Course Level: <?php echo $CourseLevelName;?></th>
							</tr>
							<tr>
								<th><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
								<th>Branch - Pattern: <?php echo $BranchName;?></th>
								<th>Exam: <?php echo $ExamName;?></th>
							</tr>
							<tr>
								<th colspan="12">College: <?php echo $CollegeName;?></th>
							</tr>
						</thead>
					</table>
					<table class="table table-hover" width="100%" style="margin-top: -18px;">
						<thead>
							<?php
							foreach ($HeadArr as $HeadIndex => $HeadVal) 
							{
								?>
								<th class="<?php echo $HeadPos[$HeadIndex]; ?>"><?php echo $HeadVal; ?></th>
								<?php
							}
							?>
						</thead>
					<tbody>
					<?php
					$ArrOfStudents = $ArrOfStudentsEmWise[$IndexCgId][$ExamId];
					$ListPaidFees = $ArrStudPaidFees[$IndexCgId][$ExamId];
					// print_r($ListPaidFees);
					$Count = 0;
					foreach ($ArrOfStudents as $Index => $SinStuId) 
					{
						$StuData = $ArrOfPersonal[$SinStuId];
						$CfIsProv=$ArrIsProv[$SinStuId];
						$IsBrChanged = $ArrBranchChangedStu[$SinStuId];
						$StuBranchCode = $ArrOfBrCode[$IndexBranchId];
						$PROV_PRN_IDENTIFIER='';
						if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
						//$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId='$IndexCourseId' and EmId='$ExamId' and CgId='$IndexCgId' and StuId='$SinStuId' LIMIT 1";
						// $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
						$StudPaidFees = $ListPaidFees[$SinStuId];

						//if ($StudPaidFees=="") { continue; }
						if ($IsBrChanged == 1) { $TrStyle = "style='background:#adc;font-weight: bold;'"; }else{ $TrStyle=""; }
						?>
						<tr <?php echo $TrStyle; ?> >
							<td class="text-center"><? echo ++$Count; ?></td>
							<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuData['RgNo']; ?></td>
							<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuData['EnrollNo']; ?></td>
							<td><? echo $StuData['StuName']; ?></td>
							<td class="text-center"><? echo $StuBranchCode; ?></td>
							<td><? echo $StuData['DOB']; ?></td>
							<td><? echo $StuData['Sex']; ?></td>
							<td class="text-center"><? echo $ArrOfAddress[$SinStuId][0]; ?></td>
							<td><? echo $ArrOfAddress[$SinStuId][1]; ?></td>
							<td><? echo $ArrOfReserv[$SinStuId]; ?></td>
							<?php 
								if ($StudPaidFees != '' || $StudPaidFees != 0)
								{ 
									?>
									<td class="text-center"><i class='fa fa-inr'></i><?php echo $StudPaidFees; ?></td>
									<td class="text-center">
                                        <a href="stu_FeeRecieptPdf.php?A=<? echo base64_encode($StuData['UniqId']); ?>&S=<? echo base64_encode($sel_session); ?>&F=<?=base64_encode($SinStuId);?>&PRN=<?=base64_encode($StuData['RgNo']);?>&B=<?=base64_encode($FacultyId);?>&C=<?=base64_encode($IndexCourseId);?>&D=<?=base64_encode($IndexBranchId);?>&E=<?=base64_encode($ExamId);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
									</td>
									<?php
								} 
								else
								{ 
									?><td class="text-center">-</td><td class="text-center">-</td><?php
								}

								// To transfer wrongly admitted students ( for internal use only )
								if ($Mode == 'transfer') 
								{
									if ($StudPaidFees != '' || $StudPaidFees != 0)
									{ 
										?>
										<td class="text-center">
											<input type="checkbox" name="Transfer[]" id="Transfer[]" value="<?php echo $StuIndex; ?>">
										</td>
										<?php
									}
								}
							?>
						</tr>
						<?php
					}
					
				} // Exam
			} // Branch
		} // Course
	} // College
/* ******************Practice Code******************** */

die();
// Old Code
foreach ($ArrStuAcad as $StuIndex => $SinStuId) 
{
	$FacultyId = $SinStuId['Faculty'];
	$CourseId = $SinStuId['Course'];
	$LevelId = $SinStuId['Level'];
	$BranchId = $SinStuId['Branch'];
	$ExamId = $SinStuId['Exam'];
	$CollegeId = $SinStuId['College'];

	if($AlreadyVisitedComb[$FacultyId."_".$CourseId."_".$LevelId."_".$BranchId."_".$ExamId."_".$CollegeId]=='')
	{
		$AlreadyVisitedComb[$FacultyId."_".$CourseId."_".$LevelId."_".$BranchId."_".$ExamId."_".$CollegeId]=$CollegeId;
		$FacultyName = $ArrFaculty[$FacultyId];
		$CourseLevelName = $ArrCoLvl[$LevelId];
		$CourseName = $ArrOfCoIdCoName[$CourseId];
		$BranchName = $ArrOfBrIdBrName[$SinStuId['Branch']];
		$ExamName = $ArrOfEmIdEmName[$SinStuId['Exam']];
		$CollegeName = $ArrOfCgIdCgName[$SinStuId['College']];
    	?>
    	<table class="table table-hover" width="100%">
		    <thead>
		    	<tr>
		    		<th>Academic Year: <?php echo $SessionName;?></th>
		            <th>Faculty: <?php echo $FacultyName;?></th>
		            <th>Course Level: <?php echo $CourseLevelName;?></th>
		    	</tr>
		    	<tr>
		            <th><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
		            <th>Branch - Pattern: <?php echo $BranchName;?></th>
		            <th>Exam: <?php echo $ExamName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="12">College: <?php echo $CollegeName;?></th>
		    	</tr>
		    </thead>
		</table>
		<table class="table table-hover" width="100%" style="margin-top: -18px;">
			<thead>
		        <?php
		        foreach ($HeadArr as $HeadIndex => $HeadVal) 
				{
					?>
					<th class="<?php echo $HeadPos[$HeadIndex]; ?>"><?php echo $HeadVal; ?></th>
					<?php
				}
				?>
			</thead>
		<tbody>
		<?php
    	$Count = 0;
	}
	$StuData = $ArrOfPersonal[$StuIndex];
	$CfIsProv=$ArrIsProv[$StuIndex];
	$IsBrChanged = $ArrBranchChangedStu[$StuIndex];
	$PROV_PRN_IDENTIFIER='';
	if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
	$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId='$SinStuId[Course]' and EmId='$SinStuId[Exam]' and CgId='$SinStuId[College]' and StuId='$StuIndex' LIMIT 1";
	$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
	//if ($StudPaidFees=="") { continue; }
	if ($IsBrChanged == 1) { $TrStyle = "style='background:#adc;font-weight: bold;'"; }else{ $TrStyle=""; }
	?>
	<tr <?php echo $TrStyle; ?> >
		<td class="text-center"><? echo ++$Count; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuData['RgNo']; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuData['EnrollNo']; ?></td>
		<td><? echo $StuData['StuName']; ?></td>
		<td class="text-center"><? echo $SinStuId['BrCode']; ?></td>
		<td><? echo $StuData['DOB']; ?></td>
		<td><? echo $StuData['Sex']; ?></td>
		<td class="text-center"><? echo $ArrOfAddress[$StuIndex][0]; ?></td>
		<td><? echo $ArrOfAddress[$StuIndex][1]; ?></td>
		<td><? echo $ArrOfReserv[$StuIndex]; ?></td>
		<?php 
			if ($StudPaidFees != '' || $StudPaidFees != 0)
			{ 
				?>
				<td class="text-center"><i class='fa fa-inr'></i><?php echo $StudPaidFees; ?></td>
				<td class="text-center">
                    <a href="stu_FeeRecieptPdf.php?A=<? echo base64_encode($StuData['UniqId']); ?>&S=<? echo base64_encode($sel_session); ?>&F=<?=base64_encode($StuIndex);?>&PRN=<?=base64_encode($StuData['RgNo']);?>&B=<?=base64_encode($FacultyId);?>&C=<?=base64_encode($CourseId);?>&D=<?=base64_encode($BranchId);?>&E=<?=base64_encode($ExamId);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
				</td>
				<?php
			} 
			else
			{ 
				?><td class="text-center">-</td><td class="text-center">-</td><?php
			}

			// To transfer wrongly admitted students ( for internal use only )
			if ($Mode == 'transfer') 
			{
				if ($StudPaidFees != '' || $StudPaidFees != 0)
				{ 
					?>
					<td class="text-center">
						<input type="checkbox" name="Transfer[]" id="Transfer[]" value="<?php echo $StuIndex; ?>">
					</td>
					<?php
				}
			}
		?>
	</tr>
	<?php
} // while end
?>
</tbody>
</table>