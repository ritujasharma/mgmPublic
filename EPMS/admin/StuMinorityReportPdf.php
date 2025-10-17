<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);
$Faculty = GetMasterName('Faculty',$FacId);
$CourseLevel = GetMasterName('CtCourseLevel',$sel_level);
$Course = GetMasterName('Courses',$sel_course);
$Branch = GetMasterName('branch',$sel_branch);
$Exam = GetMasterName('Exams',$EmId);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,40,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Minority Student Report</h3><h3>Academic Year: '.$GetSnYear.'</h3>
			</td>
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
<?php 
// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFaculty[$CfFacId] = $FcDesc;
}
// Course Array
$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1'";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
	extract($GetCourse);$ArrCourse[$CfCoId] = $CoName;
}
// Branch Array
$SqlBranch = "SELECT CfBrId, branch_name, pattern_name FROM ".TABLE_BRANCH." WHERE EntryStat='1'";
$ResBranch = fexecute($SqlBranch);
while ($GetBranch = farray_fetch($ResBranch))
{
	extract($GetBranch);$ArrBranch[$CfBrId] = $branch_name;$ArrPattern[$CfBrId] = $pattern_name;
}
// College Array
$SqlClg = "SELECT CgId, CgName FROM ".TABLE_COLLEGE." WHERE EntryStat='1'";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
	extract($GetClg);$ArrCollege[$CgId] = $CgName;
}
$SqlCat = "SELECT CatId, CatCode FROM `CtCatMaster` WHERE IsActive=1 ORDER BY CatSeq";
$ResCat = fexecute($SqlCat);
$TotalRow = fnum_rows($ResCat);
while($GetCat = farray_fetch($ResCat))
{
	extract($GetCat);
	$ArrCatId[] = $CatId;
	$ArrCatCode[] = $CatCode;
}
// Minority
$SqlCode = "SELECT * FROM `codes` WHERE `CdType`='MIN_TYP'";
$ResCode=fexecute($SqlCode);
$MinoCount = 1;
while($GetCode=farray_fetch($ResCode))
{
	extract($GetCode);
	$ArrMinoTyp[] = $CdDesc;
	$ArrMinoTypId[] = $CdId;
	$SqlMinority = "SELECT * FROM MinorityMaster WHERE MinorityStat=1 AND MinorityTypeId='$CdId' ORDER BY MinorityId";
	$ResSqlMinority=fexecute($SqlMinority);

    while($GetMinority=farray_fetch($ResSqlMinority))
	{
        extract($GetMinority);
        $ArrMinoName[$CdId][] = $MinorityName;
        $ArrMinId[$CdId][] = $MinorityId;
    }
}
?>

<table width="100%" style="border-collapse: collapse;" border="1">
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
            <th style="text-align: center;">Minority</th>
        </tr>
    </thead>
    <tbody>
    <?
    	$TotalMinoCnt = 0;
	   	$Count=1;
	   	$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfLevelId, a.CfBrId, a.CfCgId, a.Intake, b.CfFcId FROM cocolleges AS a INNER JOIN Courses AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' AND b.EntryStat='1' ORDER BY a.CfCgId";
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
				$StuAdmCount=0;
				while ($GetPaidStu = farray_fetch($ResPaidStu))
				{
					extract($GetPaidStu);
					$FessTotal += $StuAdmPayAmnt;
					$StuAdmCount++;
				}
			}
			else
			{
				// Total student admitted
				$StuAdmCount=get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuUniqId=b.StuUniqId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0'","IntakeCnt");
			}
			if ($StuAdmCount != 0)
			{
				?>
				<tr>
					<td style="text-align: center;"><?php echo $Count; ?></td>
					<td><?php echo $FacultyName; ?></td>
					<td><?php echo $CourseName; ?></td>
					<td><?php echo $BranchName; ?></td>
					<td><?php echo $CourseYears; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td style="text-align: center;"><?php echo $Intake; ?></td>
					<td style="text-align: center;"><?php echo $StuAdmCount; ?></td>
					<td style="text-align: center;width: 30%">
						<table width="100%" border="1">
						<?php 
						$MinoCount = 1;
				        foreach($ArrMinoTypId AS $TypKey => $TypeVal)
				    	{
				    		?>
								<tr>
									<th style="text-align:center; vertical-align:middle;font-weight: bolder;font-size: 15px;" colspan="3"><? echo $ArrMinoTyp[$TypKey]; ?></th>
								</tr>
								<?php
						        foreach($ArrMinId[$TypeVal] AS $MinKey => $MinorityVal)
						    	{
						    		?>
						    		<tr>
										<td style="text-align:center;"><? echo $MinoCount; ?></td>

										<td style="text-align:left;" ><? echo $ArrMinoName[$TypeVal][$MinKey]; ?></td>
							    		<?php
										$SqlStudentList="SELECT distinct(a.StuId), a.StuUniqId, r.StuMinority FROM TabStuPersonal AS a INNER JOIN TabStuAcademic AS b INNER JOIN TabStuReservation AS r ON a.StuId=b.StuId AND a.StuUniqId=b.StuUniqId AND a.StuId=r.StuId AND a.StuUniqId=r.StuUniqId AND a.StuStat=b.StuStat AND a.StuStat=r.StuStat AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoLvl='$CfLevelId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadBrId='$CfBrId' AND a.StuStat='1'  AND r.StuStat='1' AND b.StuStat='1' AND r.StuMinority='$MinorityVal'";
							        	$ResStudentList=fexecute($SqlStudentList);
							        	$CntMinority = 0;
							        	while($GetStudentList=farray_fetch($ResStudentList))
								        {
								            extract($GetStudentList);
								            $CntMinority++;
							   		 	}
							   		 	?>
										<td style="text-align:center;"><? echo $CntMinority;?></td>
									</tr>
						   		 	<?php

						   		 	$TotalMinoCnt += $CntMinority;
					   				$MinoCount++;
						        }
						        ?>
					        	</tr>
					        	<?
				    	}
						?>
						<tr>
							<td colspan="2" style="text-align: right;"><b>Total: </b></td>
							<td style="text-align: center;"><?php echo $TotalMinoCnt; ?></td>
						</tr>
						</table>
					</td>
				</tr>
				<?php
				$Count++;
				$TotalIntakeCount += $Intake;
				$TotalAdmCount += $StuAdmCount;
				$TotalMinority += $TotalMinoCnt;
			}
		}
        ?>
        <tr>
        	<td colspan="6" style="text-align: right;font-weight: bold;"><b>Total: </b></td>
        	<td style="text-align: center;font-weight: bold;"><?php echo $TotalIntakeCount; ?></td>
        	<td style="text-align: center;font-weight: bold;"><?php echo $TotalAdmCount; ?></td>
        	<td style="text-align: right;font-weight: bold;padding-right: 28px !important;"><?php echo $TotalMinority; ?></td>
        </tr>
        <?php
        if($Count==1)
        {
    	?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="7">No Records Found...!</td>
            </tr>
	    <?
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