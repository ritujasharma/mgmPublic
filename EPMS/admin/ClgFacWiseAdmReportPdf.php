<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);
$CgId=$_SESSION['CgId'];
$CgCode=$_SESSION['CgCode'];
$CgName = GetMasterName(TABLE_COLLEGE,$CgId);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,45,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h2 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h2>
			<h3>College Wise Faculty Wise Admission Report</h3></td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$GetSnYear.'</td>
			<td colspan="2"><b>College: </b>'.$CgName.'</td>
		</tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

//Query to get wrkflworder of college
// I will get 7 here
$WrkFlwOrderOfCollege=get_val("SELECT WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwRole='1' limit 1","WrkFlwOrder");

//query to get wrkflworder greater that college wrk flw order
// i will get 8 here
$SqlFlagOfColgApproval="SELECT WrkFlwPid FROM CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder>$WrkFlwOrderOfCollege";
$ResFlagOfColgApproval=fexecute($SqlFlagOfColgApproval);
while($GetFlagOfColgApproval = farray_fetch($ResFlagOfColgApproval))
{
	extract($GetFlagOfColgApproval);
	$ArrOfWrkFlwPid[]=$WrkFlwPid;
	?>
	<?php
}
$ArrOfWrkFlwPid[]='A';

?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		table tr td{padding: 5px; font-size:12px;}
		table tr th{padding: 5px; font-size:14px;}
	</style>
</head>
<body>

<table border="1" style="border-collapse: collapse;width: 100%">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align:left;">Faculty</th>
            <th style="text-align: left;">Course Name</th>
            <th style="text-align: left;">Branch</th>
            <!-- <th style="text-align: left;">Exam</th> -->
            <th style="text-align: left;">Program Year</th>
            <th style="text-align: center;">Intake</th>
            <th style="text-align: center;">Admissions</th>
            <th style="text-align: center;">Male</th>
            <th style="text-align: center;">Female</th>
            <th style="text-align: center;">Other</th>
            <?php if ($sel_session != '1') { ?>  <th style="text-align: center;">Total Fee Collected </th> <?php } ?>
        </tr>
    </thead>
    <tbody>
	<?php 
		// Condition that shows student profile approved by college
		if (PARAM_CONFIG_MODE=='HBSU')
		{
			$condition = '';
		}
		else
		{
			$condition = " AND p.EntryStat IN (  '" . implode($ArrOfWrkFlwPid, "', '") . "' )";
		}
		$count=1;
		$FessTotal=0;

		$TotalIntakeCount = 0;
		$TotalAdmCount = 0;
		$TotalMaleAdmCount = 0;
		$TotalFemaleAdmCount = 0;
		$TotalOtherAdmCount = 0;
		$TotalFeesCount = 0;
		// AND b.CfFcId='$FacId'
		$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfBrId, a.CfCgId, a.Intake, b.CfFcId FROM cocolleges AS a INNER JOIN Courses AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' AND a.CfCgId='$CgId' AND b.EntryStat='1' ORDER BY a.CfCoId";
		$ResSelClg = fexecute($SqlSelClg);
		while ($GetSelClg = farray_fetch($ResSelClg))
		{
			extract($GetSelClg);
			// $SqlExam = "SELECT EmId, EmName FROM Exams WHERE CfCoId='$CfCoId' AND CfBrId= '$CfBrId' AND EntryStat=1";
			// $ResExam = fexecute($SqlExam);
			// while ($GetExam = farray_fetch($ResExam))
			// {
				// extract($GetExam);

				$CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearSrNo='1' AND CoYearStat='1'","CoYearName");
				$FacultyName = GetMasterName("Faculty",$CfFcId);
				$CourseName = GetMasterName("Courses",$CfCoId);
				$BranchName = GetMasterName("branch",$CfBrId);
				$SessionName = GetSnName($sel_session);

				$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a ON p.StuUniqId=a.StuUniqId  WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadFacId='$CfFcId' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0'";

				$MaleCount = get_val("SELECT COUNT(p.StuGender) AS Male $CommonCondi AND StuGender='M' $condition","Male");

				$FemaleCount = get_val("SELECT COUNT(p.StuGender) AS Female $CommonCondi AND StuGender='F' $condition","Female");
				$TransGenCount = get_val("SELECT COUNT(p.StuGender) AS Other $CommonCondi AND StuGender='T' $condition","Other");
				if ($TransGenCount == ''){ $TransGenCount = 0; }
				
				// if year is 19-20 dont show payment details
				if ($sel_session != '1')
				{
					// Students who paid fess and count
					$PaidStuSql = "SELECT StuAdmPayAmnt from PaymentResponse as payres  JOIN StuAdmPaymentDetails JOIN TabStuAcademic as a ON payres.StuId = StuAdmPayStuId and payres.PaymentId = StuAdmPayResId and payres.StuId=a.StuId  where Module='AF' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and payres.SnNo='$sel_session' and a.StuAcadFacId='$CfFcId' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' and a.StuStat='1' GROUP BY payres.StuId";
					$ResPaidStu = fexecute($PaidStuSql);
					$PaidStuCount=0;
					while ($GetPaidStu = farray_fetch($ResPaidStu))
					{
						extract($GetPaidStu);
						$FessTotal += $StuAdmPayAmnt;
						$PaidStuCount++;
					}

					if ($FessTotal != '' || $FessTotal != 0) 
					{	?>
						<tr>
							<td style="text-align: center;"><?php echo $count; ?></td>
							<td><?php echo $FacultyName; ?></td>
							<td><?php echo $CourseName; ?></td>
							<td><?php echo $BranchName; ?></td>
							<!-- <td><?php echo $EmName; ?></td> -->
							<td><?php echo $CourseYears; ?></td>
							<td style="text-align: center;"><?php echo $Intake; ?></td>
							<td style="text-align: center;"><?php echo $PaidStuCount; ?></td>
							<td style="text-align: center;"><?php echo $MaleCount; ?></td>
							<td style="text-align: center;"><?php echo $FemaleCount; ?></td>
							<td style="text-align: center;"><?php echo $TransGenCount; ?></td>
							<td style="text-align: center;"><?php echo $FessTotal; ?></td>
						</tr>
						<?php
						$count++;
						$TotalIntakeCount += $Intake;
						$TotalAdmCount += $PaidStuCount;
						$TotalMaleAdmCount += $MaleCount;
						$TotalFemaleAdmCount += $FemaleCount;
						$TotalOtherAdmCount += $TransGenCount;
						$TotalFeesCount += $FessTotal;

						$FessTotal=0;
					}
				}
				else
				{
					// Total student admitted
					$StudIntake=get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuUniqId=b.StuUniqId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0' $condition","IntakeCnt");
					?>
					<tr>
						<td style="text-align: center;"><?php echo $count; ?></td>
						<td><?php echo $FacultyName; ?></td>
						<td><?php echo $CourseName; ?></td>
						<td><?php echo $BranchName; ?></td>
						<!-- <td><?php echo $EmName; ?></td> -->
						<td><?php echo $CourseYears; ?></td>
						<td style="text-align: center;"><?php echo $Intake; ?></td>
						<td style="text-align: center;"><?php echo $StudIntake; ?></td>
						<td style="text-align: center;"><?php echo $MaleCount; ?></td>
						<td style="text-align: center;"><?php echo $FemaleCount; ?></td>
						<td style="text-align: center;"><?php echo $TransGenCount; ?></td>
					</tr>
					<?php
					$count++;
					$TotalIntakeCount += $Intake;
					$TotalAdmCount += $StudIntake;
					$TotalMaleAdmCount += $MaleCount;
					$TotalFemaleAdmCount += $FemaleCount;
					$TotalOtherAdmCount += $TransGenCount;
				}
			// }
		}
		if ($count==1)
		{
			?>
			<tr><td colspan="11" style="text-align: center;color: red;">No Record Found...!</td></tr>
			<?php
		}
		else
		{
			?>
			<tr>
				<td colspan="5" style="text-align: right;font-weight: bolder;">Total: </td>
				<td style="text-align: center;"><?php echo $TotalIntakeCount;?></td>
				<td style="text-align: center;"><?php echo $TotalAdmCount;?></td>
				<td style="text-align: center;"><?php echo $TotalMaleAdmCount;?></td>
				<td style="text-align: center;"><?php echo $TotalFemaleAdmCount;?></td>
				<td style="text-align: center;"><?php echo $TotalOtherAdmCount;?></td>
				<?php if ($sel_session != '1') { ?>  
					<td style="text-align: center;"><?php echo $TotalFeesCount;?></td> <?php } ?>
			</tr>
			<?php
		}
	?>
	</tbody>
</table>


</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>