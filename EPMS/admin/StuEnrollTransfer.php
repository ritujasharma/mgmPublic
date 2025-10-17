<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");

$SessionName = GetSnName($sel_session);
$FacultyName = GetMasterName('Faculty',$FacId);
$CourseLevelName = GetMasterName('CtCourseLevel',$sel_level);
$CourseName = GetMasterName('Courses',$sel_course);
$BranchName = GetMasterName('branch',$sel_branch);
$ExamName = GetMasterName('Exams',$EmId);
$CollegeName = GetMasterName('Colleges',$sel_college);

$SqlChngLog = "SELECT * FROM `CtChangeLog` WHERE activity_for = 'CHANGE_STU_ACAD_INTERNAL'";
$ResChngLog=fexecute($SqlChngLog);
while($RowChngLog=farray_fetch($ResChngLog))
{
	extract($RowChngLog);
	$ArrOldDetail[] = json_decode($activity,true); // Old Registration JSON
	$ArrNewDetail[] = json_decode($activity_id,true); // Transferd Record JSON
}
foreach ($ArrOldDetail as $Index => $ArrayVal) 
{
	$OldAcadDetail = $ArrayVal['Old Academic Detail'];
	$NewAcadDetail = $ArrNewDetail[$Index]['New Academic Detail'];
	$OldRg = $ArrayVal['OldRg'];
	$Sn = $OldAcadDetail['session'];
	$Fac = $OldAcadDetail['faculty'];
	$Lvl = $OldAcadDetail['level'];
	$Co = $OldAcadDetail['course'];
	$Br = $OldAcadDetail['branch'];
	$Em = $OldAcadDetail['exam'];
	$Clg = $OldAcadDetail['college'];

	if ($Sn == $sel_session AND $Fac == $FacId AND $Lvl == $sel_level AND $Co == $sel_course AND $Br == $sel_branch AND $Em == $EmId AND $Clg == $sel_college) 
	{
		$StudentIdSingle = $ArrayVal['StudentId'];
		$ArrayStudentIds[] = $StudentIdSingle;
		$ArrayStudentOldRg[$StudentIdSingle] = $OldRg;
		$ArrStuNewDetail[$StudentIdSingle] = $NewAcadDetail;
	}
}

// echo "<pre>"; 
// print_r($_POST);
// print_r($ArrStuNewDetail);
// Student Personal Data
$SqlPerStuId = "SELECT StuId,StuUniqId,StuFullNameEng,StuEnrollNo,StuRgNo,StuGender FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session' AND StuId IN (  '" . implode($ArrayStudentIds, "', '") . "' ) ORDER BY StuId";
$ResPerStuId=fexecute($SqlPerStuId);
while($RowPerStuId=farray_fetch($ResPerStuId))
{
	extract($RowPerStuId);
	if ($StuGender == 'F') { $StuGender='Female'; }elseif ($StuGender == 'M') { $StuGender='Male'; }
	$ArrOfStuId[] = $StuId;
	
	$NewBranch = GetMasterName('branch',$ArrStuNewDetail[$StuId]['branch']);
	$NewExam = GetMasterName('Exams',$ArrStuNewDetail[$StuId]['exam']);
	$NewCollege = GetMasterName('Colleges',$ArrStuNewDetail[$StuId]['college']);
	$StuOldRgNo = $ArrayStudentOldRg[$StuId];

	$ArrOfPersonal[$StuId] = array('StuName' => $StuFullNameEng,'EnrollNo' => $StuEnrollNo,'UniqId' => $StuUniqId,'Sex' => $StuGender, 'NewBr' =>$NewBranch, 'NewEm' =>$NewExam, 'NewClg' =>$NewCollege, 'OldRg' => $StuOldRgNo, 'NewRg' => $StuRgNo);
}

// Student Address Data
$SqlAddrData = "SELECT StuId,StuMobNo,StuEmailId FROM TabStuAddress WHERE StuStat='1' AND StuId != 0 AND StuId IN (  '" . implode($ArrayStudentIds, "', '") . "' )";
$ResAddrData=fexecute($SqlAddrData);
while($RowAddrData=farray_fetch($ResAddrData))
{
	extract($RowAddrData);
	$ArrOfPersonal[$StuId]['Mobile'] = $StuMobNo;
	$ArrOfPersonal[$StuId]['Email'] = $StuEmailId;
}
// echo "<pre>"; print_r($_POST); print_r($ArrOfPersonal); echo "</pre>";
?>

<!DOCTYPE html>
<html>
    <head>
		<style type="text/css">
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
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
    </head>
	<body>
	<div class="container-fluid">
		<div id="StudList" class="table-responsive">
			<?php
			$HeadArr = ['Sr. No.','Old PRN','Eligibility No.','Student Name','Mobile No.','Email Id','PRN','New Branch','New Exam','New College'];
			$HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-center','text-center','text-left'];
			?>
			<table class="table table-hover" width="100%">
			    <thead>
			    	<caption>Transfered From</caption>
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
					<?
					$CntStu = 0;
					foreach ($ArrOfPersonal as $keyStuId => $StuArrVals) 
					{
						?>
						<tr>
							<td class="text-center"><?php echo ++$CntStu; ?></td>
							<td class="text-center"><?php echo $StuArrVals['OldRg']; ?></td>
							<td class="text-center"><?php echo $StuArrVals['EnrollNo']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['StuName']; ?></td>
							<td class="text-center"><?php echo $StuArrVals['Mobile']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['Email']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['NewRg']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['NewBr']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['NewEm']; ?></td>
							<td class="text-left"><?php echo $StuArrVals['NewClg']; ?></td>
						</tr>
						<?
					}
					if ($CntStu == 0) 
					{
						?><tr><td colspan="5" style="color:red;" align="center">No Record Found...!</td></tr><?php
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
	</body>
</html>
