<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1'";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
    extract($GetCourse);$ArrCourse[$CfCoId] = $CoName;
}
// Course Regular or distance Array
$SqlCoTyp = "SELECT CdDesc, CdId FROM ".TABLE_CODES." WHERE CdType='CO_TYPE'";
$ResCoTyp = fexecute($SqlCoTyp);
while ($GetCoTyp = farray_fetch($ResCoTyp))
{
    extract($GetCoTyp);$ArrCoTyp[$CdId] = $CdDesc;
}
// Course Level Array
$SqlCourseLvl = "SELECT LevelId, LevelDesc FROM ".TABLE_COURSE_LEVEL." WHERE EntryStat='E'";
$ResCourseLvl = fexecute($SqlCourseLvl);
while ($GetCourseLvl = farray_fetch($ResCourseLvl))
{
    extract($GetCourseLvl);$ArrCourseLvl[$LevelId] = $LevelDesc;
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
    extract($GetCat);$ArrCategory[] = $CatCode;$ArrCatId[] = $CatId;
}

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
?>
<!DOCTYPE html>
<html>

<body>
<table border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align: left;">College Name</th>
            <!-- <th style="text-align:left;">Faculty</th> -->
            <th style="text-align: left;">Course Name</th>
            <th style="text-align: left;">Course Type</th>
            <th style="text-align: left;">Program Pattern</th>
            <th style="text-align: left;">Branch</th>
            <th style="text-align: left;">Program Part Term</th>
            <th style="text-align: left;">Program Part</th>
            <th style="text-align: center;">Intake Capacity</th>
            <th style="text-align: left;">Program Type </th>
            <th style="text-align: left;">Program Level</th>
            <!-- <th style="text-align: center;">Admissions</th> -->
            <th style="text-align: center;" colspan="2">Home State</th>
            <th style="text-align: center;" colspan="2">Other State</th>
            <th style="text-align: center;" colspan="<?php echo $TotalRow; ?>">Male</th>
            <th style="text-align: center;" colspan="<?php echo $TotalRow; ?>">Female</th>
            <th style="text-align: center;">Total</th>
        </tr>
        <tr>
            <th colspan="11"></th>
            <th style="text-align: center;">Male</th>
            <th style="text-align: center;">Female</th>
            <th style="text-align: center;">Male</th>
            <th style="text-align: center;">Female</th>
            <?php 
            foreach ($ArrCategory as $key => $value) 
            {
                ?>
                <th style="text-align: center;"><?php echo $value; ?></th>
                <?php
            }
            foreach ($ArrCategory as $key => $value) 
            {
                if ($key == 0) {$sty = "border-left: 3px solid #fff !important;";}
                else{$sty = "";}
                ?>
                <th style="text-align: center;<?php echo $sty; ?>"><?php echo $value; ?></th>
                <?php
            }
            ?>
            <th></th>
        </tr>
    </thead>
    <tbody>
    <?php 
		$count=1;
		$TotalIntakeCount = 0;
		$TotalAdmCount = 0;
		$TotalMaleAdmCount = 0;
		$TotalFemaleAdmCount = 0;
		$TotalOtherAdmCount = 0;
		$HorizontalTotalStuCnt = 0;

		$HomeState=get_val("SELECT StateId FROM `CtState` where StateHome='1' and StateStat='1' and EntryStat='E' limit 1","StateId");

		// AND b.CfFcId='$FacId'
		$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfBrId, a.CfCgId, a.Intake, b.CfFcId, b.CfLevelId, b.CoRegDist FROM " .TABLE_COCOLLEGES. " AS a INNER JOIN " .TABLE_COURSES. " AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' AND b.EntryStat='1' ORDER BY a.CfCgId";
		$ResSelClg = fexecute($SqlSelClg);
		while ($GetSelClg = farray_fetch($ResSelClg))
		{
			extract($GetSelClg);
			$SqlExam = "SELECT DISTINCT(EmId) FROM CtAdmsnForm WHERE SnNo='$sel_session' AND CfCoId='$CfCoId' AND CfBrId='$CfBrId' AND CgId='$CfCgId' AND EntryFlag='E'";
			$ResExam = fexecute($SqlExam);
			$ExamNumRow = fnum_rows($ResExam);
			if ($ExamNumRow == 0)
			{
				$SqlExam = "SELECT DISTINCT(StuAcadEmId) FROM TabStuAcademic AS a JOIN TabStuPersonal AS p ON a.StuId=p.StuId WHERE StuSnNo='$sel_session' AND StuAcadCoId='$CfCoId' AND StuAcadCoLvl='$CfLevelId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId' AND a.StuStat='1' AND p.StuStat='1'";
				$ResExam = fexecute($SqlExam);
				$IsFirstYear = 1;
			}
			else
			{
				$IsFirstYear = 0;
			}
			while ($GetExam = farray_fetch($ResExam))
			{
				extract($GetExam);
				$CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearStat='1'","CoYearName");
				// if (array_key_exists($CfFcId,$ArrFaculty)){ $FacultyName = $ArrFaculty[$CfFcId]; }
				if (array_key_exists($CfCoId,$ArrCourse)){ $CourseName = $ArrCourse[$CfCoId]; }
				if (array_key_exists($CoRegDist,$ArrCoTyp)){ $CourseType = $ArrCoTyp[$CoRegDist]; }
				if (array_key_exists($CfBrId,$ArrBranch)){ $BranchName = $ArrBranch[$CfBrId]; }
				if (array_key_exists($CfBrId,$ArrPattern)){ $PatternName = $ArrPattern[$CfBrId]; }
				if (array_key_exists($CfLevelId,$ArrCourseLvl)){ $CourseLevel = $ArrCourseLvl[$CfLevelId]; }
				if (array_key_exists($CfCgId,$ArrCollege)){ $CollegeName = $ArrCollege[$CfCgId]; }
				$EmName = GetMasterName("Exams",$EmId);
				$SessionName = GetSnName($sel_session);

				
				$HomeStateMaleCount = 0;
				$OtherStateMaleCount = 0;
				$HomeStateFemaleCount = 0;
				$OtherStateFemaleCount = 0;

				if ($IsFirstYear == 1)
				{
					$SqlSexCount = "SELECT p.StuGender, r.StuStateC FROM TabStuPersonal AS p JOIN TabStuAddress AS r JOIN TabStuAcademic AS a ON r.StuId=p.StuId AND a.StuId=p.StuId WHERE p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadEmId='$StuAcadEmId' AND p.StuStat=1 AND r.StuStat=1";
				}
				else
				{
					$SqlSexCount = "SELECT p.StuGender, r.StuStateC FROM TabStuPersonal AS p JOIN TabStuAddress AS r JOIN CtAdmsnForm AS af ON af.RgNo=p.StuRgNo AND af.RgNo=r.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND p.StuStat=1 AND r.StuStat=1";
				}
				
				$ResSexCount = fexecute($SqlSexCount);
				while ($GetSexCount = farray_fetch($ResSexCount))
				{
					extract($GetSexCount);
					if ($StuGender=='F' && $HomeState==$StuStateC){$HomeStateFemaleCount++;}
					if ($StuGender=='M' && $HomeState==$StuStateC){$HomeStateMaleCount++;}

					if ($StuGender=='F' && $HomeState!=$StuStateC){$OtherStateFemaleCount++;}
					if ($StuGender=='M' && $HomeState!=$StuStateC){$OtherStateMaleCount++;}
				}
				// Total student admitted
				// $StudIntake=get_val("SELECT COUNT(af.AfId) AS IntakeCnt $CommonCondi","IntakeCnt");
				?>
				<tr>
					<td style="text-align: center;"><?php echo $count; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<!-- <td><?php echo $FacultyName; ?></td> -->
					<td><?php echo $CourseName; ?></td>
					<td><?php echo $CourseType; ?></td>
					<td><?php echo $PatternName; ?></td>
					<td><?php echo $BranchName; ?></td>
					<td><?php echo $EmName; ?></td>
					<td><?php echo $CourseYears; ?></td>
					<td style="text-align: center;"><?php echo $Intake; ?></td>

					<td style="text-align: center;"><?php  ?></td>
					<td><?php echo $CourseLevel; ?></td>

					<!-- <td style="text-align: center;"><?php echo $StudIntake; ?></td> -->
					<td style="text-align: center;"><?php echo $HomeStateMaleCount; ?></td>
					<td style="text-align: center;"><?php echo $HomeStateFemaleCount; ?></td>

					<td style="text-align: center;"><?php echo $OtherStateMaleCount; ?></td>
					<td style="text-align: center;"><?php echo $OtherStateFemaleCount; ?></td>

					<?php
		            foreach ($ArrCatId as $keyCat => $StuCatId) 
		            {
		            	if ($IsFirstYear == 1)
						{
							$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a JOIN TabStuReservation AS r ON p.StuId=a.StuId AND p.StuId=r.StuId WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND StuAcadEmId='$StuAcadEmId' AND r.StuConstiCate='$StuCatId'";
							$StuMaleCatCnt = get_val("SELECT COUNT(p.StuGender) AS Male $CommonCondi AND p.StuGender='M'","Male");
		            	}
		            	else
		            	{
		            		$StuMaleCatCnt = get_val("SELECT COUNT(af.AfId) AS StuCatCntMale FROM CtAdmsnForm AS af JOIN TabStuReservation AS r JOIN TabStuPersonal AS p ON af.RgNo=p.StuRgNo AND af.RgNo=r.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND r.StuConstiCate='$StuCatId' AND p.StuGender='M' AND p.StuStat=1 AND r.StuStat=1","StuCatCntMale");
		            	}
		            	?>
		            	<td style="text-align: center;"><?php echo $StuMaleCatCnt; ?></td>
		            	<?php
		            	$TotalMale += $StuMaleCatCnt;
		            	$ArrCatWiseCntMale[$StuCatId][] = $StuMaleCatCnt;
		            }
		            foreach ($ArrCatId as $keyCat => $StuCatId) 
		            {
		            	if ($IsFirstYear == 1)
						{
							$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a JOIN TabStuReservation AS r ON p.StuId=a.StuId AND p.StuId=r.StuId WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND StuAcadEmId='$StuAcadEmId' AND r.StuConstiCate='$StuCatId'";
							$StuFemaleCatCnt = get_val("SELECT COUNT(p.StuGender) AS Female $CommonCondi AND p.StuGender='F'","Female");
						}
						else
						{
							$StuFemaleCatCnt = get_val("SELECT COUNT(af.AfId) AS StuCatCntFemale FROM CtAdmsnForm AS af JOIN TabStuReservation AS r JOIN TabStuPersonal AS p ON af.RgNo=r.StuRgNo AND af.RgNo=p.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND r.StuConstiCate='$StuCatId' AND p.StuGender='F' AND p.StuStat=1 AND r.StuStat=1","StuCatCntFemale");
						}
		            	?>
		            	<td style="text-align: center;"><?php echo $StuFemaleCatCnt; ?></td>
		            	<?php
		            	$TotalFemale += $StuFemaleCatCnt;
		            	$ArrCatWiseCntFemale[$StuCatId][] = $StuFemaleCatCnt;
		            }
		            $HorizontalTotalStuCnt = $TotalMale+$TotalFemale;
		            $TotalFemale = 0;
		            $TotalMale = 0;
		            ?>
		            <td style="text-align: center;"><?php echo $HorizontalTotalStuCnt; ?></td>
				</tr>
				<?php
				$count++;
				// $TotalIntakeCount += $Intake;
				// $TotalAdmCount += $StudIntake;
				$TotalMaleAdmCountHome += $HomeStateMaleCount;
				$TotalFemaleAdmCountHome += $HomeStateFemaleCount;
				$TotalMaleAdmCountOther += $OtherStatemaleCount;
				$TotalFemaleAdmCountOther += $OtherStateFemaleCount;
				$VerticalTotalStuCnt += $HorizontalTotalStuCnt;
				$HorizontalTotalStuCnt = 0;
			}
		}
		if ($count==1)
		{
			$colspan = 15+$TotalRow+$TotalRow+1;
			?>
            <script>$("#excel").hide();</script>
			<tr><td colspan="<?php echo $colspan;?>" style="text-align: center;color: red;">No Record Found...!</td></tr>
			<?php
		}
		else
		{
			?>
			<tr>
				<td colspan="11" style="text-align: right;font-weight: bolder;">Total: </td>
				<!-- <td style="text-align: center;"><?php echo $TotalIntakeCount;?></td> -->
				<!-- <td style="text-align: center;"><?php echo $TotalAdmCount;?></td> -->
				<td style="text-align: center;"><?php echo $TotalMaleAdmCountHome;?></td>
				<td style="text-align: center;"><?php echo $TotalFemaleAdmCountHome;?></td>
				<td style="text-align: center;"><?php echo $TotalMaleAdmCountOther;?></td>
				<td style="text-align: center;"><?php echo $TotalFemaleAdmCountOther;?></td>
				<?php 
				foreach ($ArrCatWiseCntMale as $key => $value)
				{
					?><td style="text-align: center;"><?=array_sum($value);?></td><?php
				}
				?>
				<?php 
				foreach ($ArrCatWiseCntFemale as $key => $value)
				{
					?><td style="text-align: center;"><?=array_sum($value);?></td><?php
				}
				?>
				<td><?php echo $VerticalTotalStuCnt;?></td>
			</tr>
			<?php
		}
	?>
    </tbody>
</table>
</body>
</html>