<?php
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

$ReportType = $_GET['ReportType'];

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
    $ArrOfCfCoId[$CfCoId]=$CfCoId;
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

if ($ReportType != 'all') 
{
	if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
}
else
{
	$OddEmSrNo = array(1,3,5,7);
	$ExamExtraCondi = "and EmSrNo IN ( '" . implode($OddEmSrNo, "', '") . "' )";
}
//query to get all the exams if exam selection is empty
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $ExamComboCondition $ExamExtraCondi";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[$EmId]=$EmId;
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
$StudPaidFeesSql = "SELECT PaymentAmnt, StuId AS PayStuId, CgId AS PayCgId, CoId AS PayCoId, EmId AS PayEmId from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )";
$ResPaidFeesSql=fexecute($StudPaidFeesSql);
while($RowPaidFeesSql=farray_fetch($ResPaidFeesSql))
{
	extract($RowPaidFeesSql);
	$ArrStudPaidFees[$PayCgId][$PayEmId][$PayStuId] = $PaymentAmnt;
}

if ($ReportType == 'all') 
{
	unset($ArrOfSubName);
	$SqlSubjectMaster = "SELECT EsName, EsId FROM `ExamSub` WHERE EsType = 'S' AND EsEmId IN ( '" . implode($ArrOfEmId, "', '") . "' )";
	$ResSubjectMaster = fexecute($SqlSubjectMaster);
	while($GesSubjectMaster = farray_fetch($ResSubjectMaster))
	{
		extract($GesSubjectMaster);
		$ArrOfSubName[$EsId]=$EsName;
	}
	$ArrStuType['R'] = 'Regular';
	$ArrStuType['X'] = 'Repeater';
	$SqlWrkFlwElgMast="SELECT SnNo AS ElgSnNo, ExmId AS ElgExmId, EmId AS ElgEmId, CgId AS ElgCgId, RgNo AS ElgRgNo, Extra1, StudCate AS ElgStudCate FROM CtStuWrkFlwElgMaster WHERE SnNo = '$sel_session' AND CgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND WrkFlwId = 2 and ElgStat='1' AND EmId IN ( '" . implode($ArrOfEmId, "', '") . "' )"; 
	$ResWrkFlwElgMast=fexecute($SqlWrkFlwElgMast);
	while($RowWrkFlwElgMast=farray_fetch($ResWrkFlwElgMast))
	{
		extract($RowWrkFlwElgMast);
		$CourseName = $ArrOfEmIdCrName[$ElgEmId];
		$BrName = $ArrOfEmIdBrName[$ElgEmId];
		$CgName = $ArrOfCgIdCgName[$ElgCgId];
		$ElgStudCate = $ArrStuType[$ElgStudCate];
		$ArrOfPaidStuList[$ElgCgId][$ElgEmId][] = array('StuSnNo'=>$ElgSnNo, 'RgNo'=>$ElgRgNo, 'ElgStudCate'=>$ElgStudCate, 'Extra1'=>$Extra1);
		$ArrOfRg[$ElgRgNo] = $ElgRgNo;
	}
	// echo "<pre>"; print_r($ArrOfPaidStuList); exit;
	// Student Icrregi Data
	$IcrData = "SELECT Batch, RgNo AS IcrRgNo, CfIsProv, StuId AS IcrStuId, CONCAT(Name,' ',Father,' ', CfLastName) AS StuFullName, CgId AS IcrCgId FROM icrregnforms WHERE RgNo IN ( '" . implode($ArrOfRg, "', '") . "' )";
	$ResIcrData=fexecute($IcrData);
	while($RowIcrData=farray_fetch($ResIcrData))
	{
		extract($RowIcrData);
		$ArrayStuIcrData[$IcrRgNo] = array("StuName"=>$StuFullName);
		$ArrIcrStuId[] = $IcrStuId;
		if ($Batch == 'BR_CHG') { $Changed = 1; }else{ $Changed = 0; }
		$ArrBranchChangedStu[$IcrRgNo] = $Changed;
	}

	// Student Personal Data
	$SqlPerStuId = "SELECT StuId AS PerStuId, StuUniqId,StuFullNameEng,StuEnrollNo,StuRgNo,StuBirthDate,StuGender FROM TabStuPersonal WHERE StuStat='1' AND StuId IN ( '" . implode($ArrIcrStuId, "', '") . "' )";
	$ResPerStuId=fexecute($SqlPerStuId);
	while($RowPerStuId=farray_fetch($ResPerStuId))
	{
		extract($RowPerStuId);
		if ($StuGender == 'F') { $StuGender='Female'; }elseif ($StuGender == 'M') { $StuGender='Male'; }
		$ArrOfPersonal[$StuRgNo] = array('PerStuId'=>$PerStuId, 'StuName' => $StuFullNameEng,'EnrollNo' => $StuEnrollNo, 'RgNo' => $StuRgNo,'UniqId' => $StuUniqId,'DOB' => $StuBirthDate,'Sex' => $StuGender);
	}
	// Student Address Data
	$SqlAddrData = "SELECT StuRgNo,StuMobNo,StuEmailId,StuAddrP FROM TabStuAddress WHERE StuStat='1' AND StuId IN (  '" . implode($ArrIcrStuId, "', '") . "' )";
	$ResAddrData=fexecute($SqlAddrData);
	while($RowAddrData=farray_fetch($ResAddrData))
	{
		extract($RowAddrData);
		$ArrOfAddress[$StuRgNo] = array($StuMobNo,$StuEmailId,$StuAddrP);
	}
	// Student Reservation Data
	$SqlReservationData = "SELECT StuRgNo,StuConstiCate FROM TabStuReservation WHERE StuStat='1' AND StuId IN (  '" . implode($ArrIcrStuId, "', '") . "' )";
	$ResReservationData=fexecute($SqlReservationData);
	while($RowReservationData=farray_fetch($ResReservationData))
	{
		extract($RowReservationData);
		$ArrOfReserv[$StuRgNo] = $ArrCatName[$StuConstiCate];
	}
	?>
	<html>
	<head>
		<style>
			.text-center{ text-align: center; }
			.text-left{ text-align: left; }
			.text-middle{ vertical-align: middle; }
		</style>
	</head>
		<body>
		<h1>Academic Session: <?php echo $SessionName; ?></h1><?php
		foreach ($ArrOfPaidStuList as $IndexCgId => $ArrOfEmId) 
		{
			foreach ($ArrOfEmId as $IndexEmId => $ArrSingleStuData) 
			{
				$FacultyName = $ArrFaculty[$FacId];
				$CourseName = $ArrOfEmIdCrName[$IndexEmId];
				$BranchName = $ArrOfEmIdBrName[$IndexEmId];
				$ExamName = $ArrOfEmIdEmName[$IndexEmId];
				$CollegeName = $ArrOfCgIdCgName[$IndexCgId];
				?>
				<br>
				<table border="1" width="100%">
				<tbody>
					<thead>
						<tr>
							<th colspan="9" class="text-left"><h4>College: <?php echo $CollegeName; ?></h4>
							</th>
						</tr>
						<tr>
							<th colspan="3" class="text-left"><h4>Faculty: <?php echo $FacultyName; ?></h4>
							</th>
							<th colspan="3" class="text-left"><h4>Course: <?php echo $CourseName; ?></h4>
							</th>
							<th colspan="3" class="text-left"><h4>Branch: <?php echo $BranchName; ?></h4>
							</th>
						</tr>
						<tr>
							<th colspan="9" class="text-left"><h4>Exam: <?php echo $ExamName; ?></h4>
							</th>
						</tr>
					</thead>
				</tbody>
				</table>
				<br>
				<table border="1" width="100%">
					<tbody>
						<thead>
						<tr>
							<th class="text-center">Sr. No.</th>
							<th class="text-left">Student Name</th>
							<th class="text-left">Student Address</th>
							<th class="text-center">PRN</th>
							<th class="text-center">Eligibility No</th>
							<th class="text-left">DOB</th>
							<th class="text-left">Gender</th>
							<th class="text-center">Mobile</th>
							<th class="text-left">Email</th>
							<th class="text-left">Category</th>
							<th class="text-center">Fees</th>
							<th class="text-left">Student Type</th>
							<th class="text-left">Subject Detail</th>
						</tr>
						</thead>
					<?php
					$Count = 0;
					foreach ($ArrSingleStuData as $IndexStuData => $SingleStuData) 
					{
						$StudentSnNo = $SingleStuData['StuSnNo'];
						$StudentRgNo = $SingleStuData['RgNo'];
						$StudentSubjects = $SingleStuData['Extra1'];
						$StudentType = $SingleStuData['ElgStudCate'];
						$StudentName = $ArrayStuIcrData[$StudentRgNo]['StuName'];
						$StudentId = $ArrOfPersonal[$StudentRgNo]['PerStuId'];
						$DOB = $ArrOfPersonal[$StudentRgNo]['DOB'];
						$Sex = $ArrOfPersonal[$StudentRgNo]['Sex'];
						$EnrollNo = $ArrOfPersonal[$StudentRgNo]['EnrollNo'];
						$Address = $ArrOfAddress[$StudentRgNo];
						
						$StudentFee = $ArrStudPaidFees[$IndexCgId][$IndexEmId][$StudentId];
						//$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CgId = $IndexCgId and EmId = $IndexEmId and StuId = $StudentId LIMIT 1";
						//$StudentFee = get_val($StudPaidFeesSql,"PaymentAmnt");
						if ($StudentFee==""){ $StudentFee = 'Unpaid'; }
						$IsBrChanged = $ArrBranchChangedStu[$StudentRgNo];
						if ($IsBrChanged == 1) { $TrStyle = "style='background:#adc;font-weight: bold;'"; }else{ $TrStyle=""; }
						?>
						<tr <?php echo $TrStyle; ?> >
							<td class="text-center"><?php echo ++$Count; ?></td>
							<td class="text-left"><?php echo $StudentName; ?></td>
							<td class="text-left"><?php echo $Address[2]; ?></td>
							<td class="text-center" style="mso-number-format:'@';">
								<?php echo $StudentRgNo; ?>
							</td>
							<td class="text-center" style="mso-number-format:'@';">
								<?php echo $EnrollNo; ?>
							</td>
							<td class="text-left"><? echo $DOB; ?></td>
							<td class="text-left"><? echo $Sex; ?></td>
							<td class="text-center"><? echo $Address[0]; ?></td>
							<td class="text-left"><? echo $Address[1]; ?></td>
							<td class="text-left"><? echo $ArrOfReserv[$StudentRgNo]; ?></td>
							<td class="text-center"><?php echo $StudentFee; ?></td>
							<td class="text-left"><?php echo $StudentType; ?></td>
							<td class="text-left">
								<?php 
								$SubList = '';
								if (!empty($StudentSubjects)) 
								{
									$Subjects = array_filter(explode('|',$StudentSubjects));
									foreach ($Subjects as $key => $value) 
									{
										$SubList .= $key.') '.$ArrOfSubName[$value]."<br>";
									}
								}
								echo $SubList;
								?>
							</td>
						</tr>
						<?php
					}
					?>
					</tbody>
				</table>
				<?php
			}
		}	
		?>
		</body>
	</html>
	<?php	
}
else
{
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
	$SqlAcadDetail = "SELECT StuRgNo,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuAcadCoLvl='$sel_level' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";
	$ResAcadDetail=fexecute($SqlAcadDetail);
	while($RowAcadDetail=farray_fetch($ResAcadDetail))
	{
		extract($RowAcadDetail);
		$StuBranchCode = $ArrOfBrCode[$StuAcadBrId];
		// $ArrStuAcad[$StuId] = array($StuAcadFacId,$StuAcadCoId,$StuAcadCoLvl,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId,$StuBranchCode);
		$ArrStuAcad[$StuId] = array('Faculty' => $StuAcadFacId,'Course' => $StuAcadCoId,'Level' => $StuAcadCoLvl,'Branch' => $StuAcadBrId,'Exam' => $StuAcadEmId,'College' => $StuAcadCgId,'BrCode' => $StuBranchCode);
		$ArrOfStuCourse[] = $StuAcadCoId;
		$ArrOfRg[] = $StuRgNo;
	}
	$ArrOfRg = array_unique($ArrOfRg);
	$ArrOfStuCourse = array_unique($ArrOfStuCourse);
	// Student Icrregi Data
	$IcrData = "SELECT Batch,CfIsProv,StuId FROM icrregnforms WHERE RgNo IN ( '" . implode($ArrOfRg, "', '") . "' ) AND CfCoId IN ( '" . implode($ArrOfStuCourse, "', '") . "' )";
	$ResIcrData=fexecute($IcrData);
	while($RowIcrData=farray_fetch($ResIcrData))
	{
		extract($RowIcrData);
		$ArrIsProv[$StuId] = $CfIsProv;
		if ($Batch == 'BR_CHG') { $Changed = 1; }else{ $Changed = 0; }
		$ArrBranchChangedStu[$StuId] = $Changed;
	}
	// $StuAcadFacId,$StuAcadCoId,$StuAcadCoLvl,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId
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

			$HeadArr = ['Sr. No.','PR No.','Eligibility No.','Student Name','Course Code','DOB','Gender','Mobile No.','Email Id','Category','Fees Paid'];
			$HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-center','text-left','text-center','text-left','text-left','text-center'];
			
	    	?>
	    	<table border="1" width="100%">
			    <thead>
			    	<tr>
			    		<th colspan="4">Academic Year: <?php echo $SessionName;?></th>
			            <th colspan="4">Faculty: <?php echo $FacultyName;?></th>
			            <th colspan="4">Course Level: <?php echo $CourseLevelName;?></th>
			    	</tr>
			    	<tr>
			            <th colspan="4"><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
			            <th colspan="4">Branch - Pattern: <?php echo $BranchName;?></th>
			            <th colspan="4">Exam: <?php echo $ExamName;?></th>
			    	</tr>
			    	<tr>
			            <th colspan="12">College: <?php echo $CollegeName;?></th>
			    	</tr>
			    </thead>
			</table>
			<br>
			<table border="1" width="100%">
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
		$IndexEmId = $SinStuId['Exam'];
		$IndexCgId = $SinStuId['College'];
		$StudPaidFees = $ArrStudPaidFees[$IndexCgId][$IndexEmId][$StuIndex];

		// $StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId='$SinStuId[Course]' and EmId='$SinStuId[Exam]' and StuId='$StuIndex' LIMIT 1";
		// $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
		// if ($StudPaidFees=="") { continue; }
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
						<a href="stu_FeeRecieptPdf.php?A=<? echo base64_encode($StuData[3]); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuIndex);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
					<?php
				} 
				else
				{ 
					?><td class="text-center">-</td><td class="text-center">-</td><?php
				}
			?>
		</tr>
		<?php
	} // Foreach end
	?>
	</tbody>
	</table>
	<?php 
}

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentEnrollmentReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
?>