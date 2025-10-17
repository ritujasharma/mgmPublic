<?php
ob_start();
$ExlTblSty = "border=1";
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
$_Mode = $_GET['mode'];
if($_Mode == 'excel')
{
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=StudentCountReport.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0");
	$GetSnYear = GetSnName($sel_session);
	$Faculty = GetMasterName('Faculty',$FacId);
	$CourseLevel = GetMasterName('CtCourseLevel',$sel_level);
	echo $header='
		<table border="1" width="100%" style="border-collapse: collapse;">
		<tbody>
			<tr>
				<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
				<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
				<h3>Admission Count Report</h3><b>Academic Year: </b>'.$GetSnYear.'</td>
			</tr>
			<tr>
				<td><b>Faculty: </b>'.$Faculty.'</td>
				<td colspan="2"><b>Course Level: </b>'.$CourseLevel.'</td>
			</tr>
		</tbody>
		</table>
	';
	include 'AdmCountReportTbl.php';
}
exit;
// Previous Code
$GetSnYear = GetSnName($sel_session);
$Faculty = GetMasterName('Faculty',$FacId);
$CourseLevel = GetMasterName('CtCourseLevel',$sel_level);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentCountReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
if ($sel_level != '') { $LevelCondi = " AND StuAcadCoLvl = '$sel_level'"; }
if ($FacId != '') { $FacCondi = " AND CfFacId = '$FacId'"; }
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1' $FacCondi";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFaculty[$CfFacId] = $FcDesc;$ArrFacultyId[] = $CfFacId;
}
// Course Array
$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1' AND CfFcId IN ( '" . implode($ArrFacultyId, "', '") . "' ) ";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
	extract($GetCourse);$ArrCourse[$CfCoId] = $CoName;$ArrCourseId[] = $CfCoId;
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

    $SqlCollegeMaster="select id, CfCgId, Intake from cocolleges where EntryStat='1' and SnNo='$sel_session' and CfCoId='$CfCoId' and CfBrId='$CfBrId' $ClgCondi";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
	    extract($GetCollegeMaster);
	    $ArrOfCgId[$CfCgId]=$CfCgId;

		// Total student admitted/applied
		$GetIntake = get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN TabStuAcademic AS b on a.StuId=b.StuId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$FacId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadEmId='$EmId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0' $LevelCondi","IntakeCnt");
		if ($GetIntake>0)
		{ 
			$StudIntake[$id.'|'.$EmId] = $GetIntake;
	    	$ArrOfCoAssignClg[$CfBrId.'|'.$CfCoId.'|'.$FacId.'|'.$CfCgId.'|'.$EmId.'|'.$id]=$CfCgId; 
			// Students who paid fees count
			$PaidStuCount[$id.'|'.$EmId] = get_val("SELECT COUNT(DISTINCT(StuId)) AS PaidStuCount from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$sel_session' and EmId='$EmId' and CoId = '$CfCoId' and CgId='$CfCgId'","PaidStuCount");
	    }
	}
}

// College Array
$SqlClg = "SELECT CgId, CgName FROM ".TABLE_COLLEGE." WHERE EntryStat='1' AND CgId  IN ( '" . implode($ArrOfCgId, "', '") . "' ) ";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
	extract($GetClg);
	$ArrCollege[$CgId] = $CgName;
}

?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
		.xltable{ border-collapse: collapse; width: 100%; }
	</style>
</head>
<body>
<?php
echo $header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td colspan="3">
				<h3>Admission Count Report</h3><b>Academic Year: </b>'.$GetSnYear.'
			</td>
		</tr>
		<tr>
			<td><b>Faculty: </b>'.$Faculty.'</td>
			<td colspan="2"><b>Course Level: </b>'.$CourseLevel.'</td>
		</tr>
    </tbody>
</table><br>
';

if (PARAM_CONFIG_MODE=='HBSU') 
{ 
	?>
	<table border="1" class="<?php echo $TblSty; echo $ExlTblSty?>">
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
	$count=1;
	$TotalAdmCount = 0;
	foreach ($ArrCollege as $ClgIndex => $ClgId) 
	{
		if (!in_array($ClgIndex, $ArrOfCoAssignClg)) { continue; }
		?>
		<table border="1" class="<?php echo $TblSty; echo $ExlTblSty?>" width="100%">
			<thead>
				<tr>
        			<th style="text-align: left;" colspan="7">College Name: <?php echo $ClgId; ?></th>
        		</tr>
        		 <tr>
		            <th style="text-align:center;" width="10%">Sr. No</th>
		            <th style="text-align: left;" width="20%">Course Name</th>
		            <th style="text-align: left;" width="20%">Branch</th>
		            <th style="text-align: left;" width="20%">Exam</th>
		            <th style="text-align: center;" width="10%">Registered student Count</th>
		            <th style="text-align: center;" width="10%">Paid Student count </th>
		            <th style="text-align: center;" width="10%">Unpaid Student count</th>
		        </tr>
			</thead>
			<tbody>
				<?php
				$count = 1;
				foreach ($ArrOfCoAssignClg as $Index => $id) 
				{
					if ($id == $ClgIndex) 
					{
						$SingleCombo = explode('|', $Index);
						$SingleBranch = $SingleCombo[0];
						$SingleCourse = $SingleCombo[1];
						$SingleFaculty = $SingleCombo[2];
						$SingleCollege = $SingleCombo[3];
						$SingleExam = $SingleCombo[4];
						$SingleAutoId = $SingleCombo[5];
						// $SessionName = GetSnName($sel_session);
						$CourseName = $ArrCourse[$SingleCourse];
						$BranchName = $ArrBranch[$SingleBranch];
						$ExamName = $ArrOfEmIdEmName[$SingleExam];
						$CollegeName = $ArrCollege[$SingleCollege];
						$TotalStudIntake = $StudIntake[$SingleAutoId.'|'.$SingleExam];
						$TotalPaidStuCount = $PaidStuCount[$SingleAutoId.'|'.$SingleExam];
						$UnPaidStuCount = $TotalStudIntake - $TotalPaidStuCount;
						// exit;
						?>
						<tr>
							<td style="text-align: center;"><?php echo $count; ?></td>
							<td><?php echo $CourseName; ?></td>
							<td><?php echo $BranchName; ?></td>
							<td><?php echo $ExamName; ?></td>
							<td style="text-align: center;"><?php echo $TotalStudIntake; ?></td>
							<td style="text-align: center;"><?php echo $TotalPaidStuCount; ?></td>
							<td style="text-align: center;"><?php echo $UnPaidStuCount; ?></td>
						</tr>
						<?php
						$count++;
						$TotalAdmCount += $TotalStudIntake;
						$TotalPaidCount += $TotalPaidStuCount;
						$TotalUnPaidCount += $UnPaidStuCount;
					}
				}
				?>
			</tbody>
		</table>
		<?php
	} // foreach end

	?>
	<table border="1" class="<?php echo $TblSty; echo $ExlTblSty?>">
	<?php
	if ($count==1)
	{
		?><script>$("#Entpdf").hide();</script>
		<tr><td colspan="12" style="text-align: center;color: red;">No Record Found...!</td></tr>
		<?php
	}
	else
	{
		if ($CgSnId == '') { $colspan = '4'; }
		else{ $colspan = '4'; }
		?>
		<tr>
			<td colspan="<?php echo $colspan; ?>" style="text-align: right;font-weight: bolder;" width="70%">Total: </td>
			<td style="text-align: center;" width="10%"><?php echo $TotalAdmCount;?></td>
			<td style="text-align: center;" width="10%"><?php echo $TotalPaidCount;?></td>
			<td style="text-align: center;" width="10%"><?php echo $TotalUnPaidCount;?></td>
		</tr>
		<?php
	}
	?>
	</table>
<?php } ?>
</body>
</html>