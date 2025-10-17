<!-- StuWrkFlwStatusReportTbl.php -->
<?php

// echo "<pre>"; print_r($_POST);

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
elseif($sel_college!='')
{ 
	$AllColleges = array_filter(explode('|', $_POST['sel_college']));
	if (sizeof($AllColleges) > 1) 
	{
		$CollegeComboCondition=" and CgId IN ( '" . implode($AllColleges, "', '") . "' )"; 
	}
	else
	{
		$CollegeComboCondition=" and CgId='$sel_college' limit 1"; 
	}
}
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
	$ArrOfRg[] = $StuRgNo;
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
$SqlAcadDetail = "SELECT StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuAcadCoLvl='$sel_level' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";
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

		$HeadArr = ['Sr. No.','PR No.','Eligibility No.','Student Name','Course Code','DOB','Gender','Mobile No.','Email Id','Category','Fees Paid','Fees Receipt'];
		$HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-center','text-left','text-center','text-left','text-left','text-center','text-center'];
		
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
	$PROV_PRN_IDENTIFIER='';
	if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }

	$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and CoId='$SinStuId[Course]' and EmId='$SinStuId[Exam]' and StuId='$StuIndex' LIMIT 1";
	$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");

	?>
	<tr>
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
					<a href="stu_FeeRecieptPdf.php?A=<? echo base64_encode($StuData['UniqId']); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuIndex);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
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
} // while end
?>
</tbody>
</table>
<?
exit;
// Old Code
$SqlStudentList="SELECT a.StuId, a.StuUniqId, CONCAT(a.StuFirstNameEng,' ', a.StuMidNameEng,' ', a.StuLastNameEng) AS StudentName, a.StuGender, a.StuRgNo, a.StuEnrollNo, addr.StuMobNo, addr.StuEmailId, res.StuConstiCate,b.StuAcadFacId,b.StuAcadCoId,b.StuAcadEmId,b.StuAcadCgId,b.StuAcadBrId,b.StuAcadCoLvl FROM TabStuPersonal AS a INNER JOIN TabStuAcademic AS b INNER JOIN TabStuAddress AS addr INNER JOIN TabStuReservation AS res ON a.StuId=b.StuId AND a.StuId=addr.StuId AND a.StuId=res.StuId WHERE a.StuSnNo='$sel_session' AND b.StuAcadFacId='$FacId' AND b.StuAcadCoLvl='$sel_level' AND b.StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND b.StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND b.StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND b.StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND a.StuStat='1' AND b.StuStat='1' AND addr.StuStat='1' ORDER BY b.StuAcadCgId,b.StuAcadEmId";
$ResStudentList=fexecute($SqlStudentList);
while($GetStudentList=farray_fetch($ResStudentList))
{
    extract($GetStudentList);
	if($AlreadyVisitedComb[$StuAcadFacId."_".$StuAcadCoId."_".$StuAcadCoLvl."_".$StuAcadBrId."_".$StuAcadEmId."_".$StuAcadCgId]=='')
	{
 		$AlreadyVisitedComb[$StuAcadFacId."_".$StuAcadCoId."_".$StuAcadCoLvl."_".$StuAcadBrId."_".$StuAcadEmId."_".$StuAcadCgId]=$StuAcadCgId;
 		$SessionName = GetSnName($sel_session);
		$FacultyName = $ArrFaculty[$FacId];
		$CourseLevelName = $ArrCoLvl[$sel_level];
		$CourseName = $ArrOfCoIdCoName[$StuAcadCoId];
		$BranchName = $ArrOfBrIdBrName[$StuAcadBrId];
		$ExamName = $ArrOfEmIdEmName[$StuAcadEmId];
		// $CollegeName = GetMasterName("Colleges",$StuAcadCgId);
		$CollegeName = $ArrOfCgIdCgName[$StuAcadCgId];

    	?>
    	<table id="Header" class="table table-hover" width="100%">
		    <thead>
		    	<tr>
		    		<th colspan="3">Academic Year: <?php echo $SessionName;?></th>
		            <th colspan="3">Faculty: <?php echo $FacultyName;?></th>
		            <th colspan="3">Course Level: <?php echo $CourseLevelName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="3"><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
		            <th colspan="3">Branch - Pattern: <?php echo $BranchName;?></th>
		            <th colspan="3">Exam: <?php echo $ExamName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="9">College: <?php echo $CollegeName;?></th>
		    	</tr>
		        <tr>
		            <th class="text-center">Sr. No.</th>
		            <th class="text-center">PR No.</th>
		            <th class="text-center">Eligibility No.</th>
		            <th class="text-left">Student Name</th>
		            <th class="text-center">Mobile No.</th>
		            <th class="text-left">Email Id</th>
		            <th class="text-left">Category</th>
					<th class="text-center">Fees Paid</th>
					<th class="text-center">Fees Receipt</th>
		        </tr>
		</thead>
		<tbody>
		<?php
    	$Count = 0;
	}

	$CfIsProv=get_val("SELECT CfIsProv FROM icrregnforms WHERE RgNo='$StuRgNo' AND CfCoId='$StuAcadCoId' LIMIT 1","CfIsProv");
	$PROV_PRN_IDENTIFIER='';
	if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
	$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuId='$StuId' and StuAdmPayStuId='$StuId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and SnNo='$sel_session' and StuAdmPayCoId='$StuAcadCoId'  and StuAdmPayEmId='$StuAcadEmId' and EmId='$StuAcadEmId'";
	$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
	if ($StudPaidFees=="") { continue; }
	?>
	<tr>
		<td class="text-center"><? echo ++$Count; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuRgNo; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StuEnrollNo; ?></td>
		<td><? echo $StudentName; ?></td>
		<td class="text-center"><? echo $StuMobNo; ?></td>
		<td><? echo $StuEmailId; ?></td>
		<td><? echo $ArrCatName[$StuConstiCate]; ?></td>
		<td class="text-center"> <i class='fa fa-inr'></i><?php echo $StudPaidFees; ?> </td>
		<td class="text-center">
			<a href="stu_FeeRecieptPdf.php?A=<? echo base64_encode($StuUniqId); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuId);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
		</td>

	</tr>
	<?php
} // while end
?>
</tbody>
</table>


