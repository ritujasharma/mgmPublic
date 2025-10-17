<!-- RegFeesOfflineTbl.php -->

<?php
$SessionName = GetSnName($sel_session);

// $SqlCatList = "SELECT CatCode,CatId FROM CtCatMaster WHERE IsActive = 1";
// $ResCatList=fexecute($SqlCatList);
// $Count=0;
// while($GetCatList=farray_fetch($ResCatList))
// {
// 	extract($GetCatList);
// 	$ArrCatName[$CatId] = $CatCode;
// }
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
$SqlPerStuId = "SELECT CONCAT(StuFirstNameEng , ' ' , StuMidNameEng , ' ' , StuLastNameEng) AS FullStuName, StuId,StuUniqId,StuEnrollNo,StuRgNo,StuBirthDate,StuGender FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session'";
$ResPerStuId=fexecute($SqlPerStuId);
while($RowPerStuId=farray_fetch($ResPerStuId))
{
	extract($RowPerStuId);
	if ($StuGender == 'F') { $StuGender='Female'; }elseif ($StuGender == 'M') { $StuGender='Male'; }
	$ArrOfStuId[] = $StuId;
	$ArrOfPersonal[$StuId] = array('StuName' => $FullStuName,'EnrollNo' => $StuEnrollNo, 'RgNo' => $StuRgNo,'UniqId' => $StuUniqId,'DOB' => $StuBirthDate,'Sex' => $StuGender);
	$ArrOfRg[] = $StuRgNo;
	$ArrEnrollNo[$StuId] = $StuEnrollNo;
}
// Student Address Data

// $SqlAddrData = "SELECT StuId,StuMobNo,StuEmailId FROM TabStuAddress WHERE StuStat='1' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' )";
// $ResAddrData=fexecute($SqlAddrData);
// while($RowAddrData=farray_fetch($ResAddrData))
// {
// 	extract($RowAddrData);
// 	$ArrOfAddress[$StuId] = array($StuMobNo,$StuEmailId);
// }

// Student Reservation Data
// $SqlReservationData = "SELECT StuId,StuConstiCate FROM TabStuReservation WHERE StuStat='1' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' )";
// $ResReservationData=fexecute($SqlReservationData);
// while($RowReservationData=farray_fetch($ResReservationData))
// {
// 	extract($RowReservationData);
// 	$ArrOfReserv[$StuId] = $ArrCatName[$StuConstiCate];
// }

// Student Academic Data
$SqlAcadDetail = "SELECT StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuAcadCoLvl='$sel_level' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId,StuId";
$ResAcadDetail=fexecute($SqlAcadDetail);
while($RowAcadDetail=farray_fetch($ResAcadDetail))
{
	extract($RowAcadDetail);
	$StuBranchCode = $ArrOfBrCode[$StuAcadBrId];
	$ArrStuAcad[$StuId] = array('Faculty' => $StuAcadFacId,'Course' => $StuAcadCoId,'Level' => $StuAcadCoLvl,'Branch' => $StuAcadBrId,'Exam' => $StuAcadEmId,'College' => $StuAcadCgId,'BrCode' => $StuBranchCode);
	$ArrOfStuCourse[] = $StuAcadCoId;
}

// Student Icrregi Data
$IcrData = "SELECT CfIsProv,StuId FROM icrregnforms WHERE RgNo IN ( '" . implode($ArrOfRg, "', '") . "' ) AND CfCoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' )";
$ResIcrData=fexecute($IcrData);
while($RowIcrData=farray_fetch($ResIcrData))
{
	extract($RowIcrData);
	$ArrIsProv[$StuId] = $CfIsProv;
}

foreach ($ArrStuAcad as $StuIndex => $SinStuId) 
{
	if($AlreadyVisitedComb[$SinStuId['Faculty']."_".$SinStuId['Course']."_".$SinStuId['Level']."_".$SinStuId['Branch']."_".$SinStuId['Exam']."_".$SinStuId['College']]=='')
	{
		$AlreadyVisitedComb[$SinStuId['Faculty']."_".$SinStuId['Course']."_".$SinStuId['Level']."_".$SinStuId['Branch']."_".$SinStuId['Exam']."_".$SinStuId['College']]=$SinStuId['College'];
		$FacultyName = $ArrFaculty[$SinStuId['Faculty']];
		$CourseLevelName = $ArrCoLvl[$SinStuId['Level']];
		$CourseName = $ArrOfCoIdCoName[$SinStuId['Course']];
		$BranchName = $ArrOfBrIdBrName[$SinStuId['Branch']];
		$ExamName = $ArrOfEmIdEmName[$SinStuId['Exam']];
		$CollegeName = $ArrOfCgIdCgName[$SinStuId['College']];

		$HeadArr = ['Sr. No.','Student Name','DOB','Gender', 'Enroll No.', 'Registration Fees','Late Fees','Transaction No.','Transaction Date'];
		$HeadPos = ['text-center','text-left','text-center','text-left','text-center','text-center','text-center','text-center','text-center'];

		unset($ArrStuDataForExl);
		$ArrFac[$SinStuId['Faculty']] = $FacultyName;
		$ArrCourse[$SinStuId['Course']] = $CourseName;
		$ArrBranch[$SinStuId['Branch']] = $BranchName;
		$ArrExam[$SinStuId['Exam']] = $ExamName;
		$ArrCollege[$SinStuId['College']] = $CollegeName;
		$ArrStuDataForExl = array('Faculty' => $ArrFac, 'Course' => $ArrCourse, 'Branch' => $ArrBranch, 'Exam' => $ArrExam, 'College' => $ArrCollege);
		$FinalDataExl = json_encode($ArrStuDataForExl);

		// payment response data
		$PayCoId = $SinStuId['Course'];$PayEmId = $SinStuId['Exam'];$PayCgId = $SinStuId['College'];
		$SqlPayRes = "SELECT PaymentAmnt,PaymentTotAmnt,PaymentTxnNo,PaymentDate,StuId FROM `PaymentResponse` WHERE SnNo = '$sel_session' AND CoId = '$PayCoId' AND EmId = '$PayEmId' AND CgId = '$PayCgId' AND PaymentMode = 'OFFLINE' AND StuId IN ( '" . implode($ArrOfStuId, "', '") . "' )";
		$ExePayRes = fexecute($SqlPayRes);
		while ($RowPayRes = farray_fetch($ExePayRes)) 
		{
			extract($RowPayRes);
			$ArrPayResTxnNo[$StuId] = $PaymentTxnNo;
			$ArrPayResDate[$StuId] = $PaymentDate;
			$ArrPaymentAmnt[$StuId] = $PaymentAmnt;
			$ArrLateFees[$StuId] = $PaymentTotAmnt;
		}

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
		            <th colspan="3">College: <?php echo $CollegeName;?></th>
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
	// To store in payment response
	unset($ArrStuPayData);
	$ArrStuPayData[$StuIndex] = $SinStuId;
	$ArrStuPayData[$StuIndex]['UniqId'] = $StuData['UniqId'];
	$ArrStuPayData[$StuIndex]['session'] = $sel_session;
	$ArrStuPayData[$StuIndex]['name'] = $StuData['StuName'];
	$ArrStuPayData[$StuIndex]['dob'] = $StuData['DOB'];
	$ArrStuPayData[$StuIndex]['sex'] = $StuData['Sex'];
	$ArrStuPayData[$StuIndex]['EnrollNo'] = $StuData['EnrollNo'];
	$FinalData = json_encode($ArrStuPayData);
	?>
	<tr>
		<td class="text-center text-middle"><? echo ++$Count; ?></td>
		<td class="text-middle"><? echo $StuData['StuName']; ?></td>
		<td class="text-center text-middle"><? echo $StuData['DOB']; ?></td>
		<td class="text-middle"><? echo $StuData['Sex']; ?></td>
		<td class="text-center text-middle" width="15%">
			<input class="text-center form-control" placeholder="Enroll No." type="text" name="EnrollNo[]" id="EnrollNo_<?php echo $StuIndex; ?>">
		</td>
		<td class="text-center text-middle" width="10%">
			<input class="text-center form-control" placeholder="Fees" type="number" name="Fees[]" id="Fees_<?php echo $StuIndex; ?>">
		</td>
		<td class="text-center text-middle" width="10%">
			<input class="text-center form-control" placeholder="Late Fees" type="number" name="LateFees[]" id="LateFees_<?php echo $StuIndex; ?>">
		</td>
		<td class="text-center text-middle" width="15%">
			<input class="form-control text-center" type="text" name="txnNo[]" id="txnNo_<?php echo $StuIndex; ?>" placeholder="Transaction No.">
		</td>
		<td class="text-center text-middle" width="10%">
			<input class="form-control" type="date" name="admDate[]" id="admDate_<?php echo $StuIndex; ?>">
		</td>
		<input type="hidden" name="StuId[]" id="StuId[]" value="<?php echo $StuIndex; ?>">
		<input type="hidden" name="StuData[]" id="StuData[]" value='<?php echo $FinalData; ?>'>
	</tr>
	<?php
} // foreach end
foreach ($ArrLateFees as $IndexStuId => $LateFees) 
{
	?><script>$("#LateFees_<?php echo $IndexStuId; ?>").val("<?php echo $LateFees; ?>");</script> <?php
}
foreach ($ArrPaymentAmnt as $IndexStuId => $Amount) 
{
	?><script>$("#Fees_<?php echo $IndexStuId; ?>").val("<?php echo $Amount; ?>");</script> <?php
}
foreach ($ArrPayResTxnNo as $IndexStuId => $PayTxnNo) 
{
	?><script>$("#txnNo_<?php echo $IndexStuId; ?>").val("<?php echo $PayTxnNo; ?>");</script> <?php
}
foreach ($ArrPayResDate as $IndexStuId => $PayTxnNo)
{
	?><script>$("#admDate_<?php echo $IndexStuId; ?>").val("<?php echo $PayTxnNo; ?>");</script> <?php
}
foreach ($ArrEnrollNo as $IndexStuId => $EnrollNo)
{
	?><script>$("#EnrollNo_<?php echo $IndexStuId; ?>").val("<?php echo $EnrollNo; ?>");</script> <?php
}
if ($Count>0) 
{
	?><script>$("#btnAdd").prop('disabled', false);</script> <?php
}
else
{
	?>
	<tr><td>No Data Found...!</td></tr>
	<script>$(".abc").show();$("#btnAdd").prop('disabled', true);</script>
	<?php
}
// echo "<pre>";print_r($ArrStuDataForExl);
?>
<input type="hidden" name="StuDataExl[]" id="StuDataExl" value='<?php echo $FinalDataExl; ?>'>

</tbody>
</table>
