<?php 
// Faculty Array
// $SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
// $ResFac = fexecute($SqlFac);
// while ($GetFac = farray_fetch($ResFac))
// {
// 	extract($GetFac);$ArrFaculty[$CfFacId] = $FcDesc;
// }
// Course Array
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
// Course Year Array
$SqlCoYear = "SELECT CoId, CoYearName FROM CoursesYear WHERE CoYearSrNo='$sel_session' AND CoYearStat='1'";
$ResCoYear = fexecute($SqlCoYear);
while ($GetCoYear = farray_fetch($ResCoYear))
{
	extract($GetCoYear);$ArrCoYear[$CoId] = $CoYearName;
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
?>

<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr id="FirstTH">
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align: left;"><?php echo $CollegeCaption.' Name';?></th>
            <!-- <th style="text-align:left;">Faculty</th> -->
            <th style="text-align: left;"><?php echo $CourseCaption.' Name';?></th>
            <th style="text-align: left;">MoL</th>
            <th style="text-align: left;"><?php echo $CourseCaption.' Pattern';?></th>
            <th style="text-align: left;">Branch</th>
            <th style="text-align: left;"><?php echo $CourseCaption.' Part';?></th>
            <th style="text-align: left;"><?php echo $CourseCaption.' Part Term';?></th>
            <!-- <th style="text-align: left;"><?php echo $CourseCaption.' Type';?></th> -->
            <th style="text-align: left;"><?php echo $CourseCaption.' Level';?></th>
            <th style="text-align: center;">Intake Capacity</th>
            <!-- <th style="text-align: center;">Admissions</th> -->
            <th style="text-align: center;" colspan="2">Home State</th>
            <th style="text-align: center;" colspan="2">Other State</th>
            <th style="text-align: center;" colspan="<?php echo $TotalRow; ?>">Male</th>
            <th style="text-align: center;" colspan="<?php echo $TotalRow; ?>">Female</th>
            <th style="text-align: center;">Total</th>
        </tr>
        <tr id="SecondTH">
        	<th colspan="10"></th>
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

		// Getting the Home state ID
		$HomeState=get_val("SELECT StateId FROM `CtState` where StateHome='1' and StateStat='1' and EntryStat='E' limit 1","StateId");

		// AND b.CfFcId='$FacId'
		$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfBrId, a.CfCgId, a.Intake,a.SnNo, b.CfFcId, b.CfLevelId, b.CoRegDist FROM " .TABLE_COCOLLEGES. " AS a INNER JOIN " .TABLE_COURSES. " AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' AND b.EntryStat='1' ORDER BY a.CfCgId";
		$ResSelClg = fexecute($SqlSelClg);
		while ($GetSelClg = farray_fetch($ResSelClg))
		{
			extract($GetSelClg);
			$SqlExam = "SELECT EmId, EmName, EmSrNo FROM Exams WHERE CfCoId='$CfCoId' AND CfBrId= '$CfBrId' AND EntryStat=1";
			$ResExam = fexecute($SqlExam);
			while ($GetExam = farray_fetch($ResExam))
			{
				extract($GetExam);
				$HomeStateMaleCount=0;$OtherStateMaleCount=0;$HomeStateFemaleCount=0;$OtherStateFemaleCount=0;
				if ($EmSrNo == 1)
				{
					// Fetch data from Tab table if admission is First Year
					$SqlSexCount = "SELECT p.StuGender, r.StuStateC FROM TabStuPersonal AS p JOIN TabStuAddress AS r JOIN TabStuAcademic AS a ON r.StuId=p.StuId AND a.StuId=p.StuId WHERE p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadEmId='$EmId' AND p.StuStat=1 AND r.StuStat=1";
				}
				else
				{
					// Otherwise from Admsn Table
					$SqlSexCount = "SELECT p.StuGender, r.StuStateC FROM TabStuPersonal AS p JOIN TabStuAddress AS r JOIN CtAdmsnForm AS af ON af.RgNo=p.StuRgNo AND af.RgNo=r.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND p.StuStat=1 AND r.StuStat=1";
				}
				
				$ResSexCount = fexecute($SqlSexCount);
				$RowsSexCount = fnum_rows($ResSexCount);
				// Only Show Exams whoes admission is done
				if ($RowsSexCount > 0)
				{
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
					// $CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearSrNo='$sel_session' AND CoYearStat='1'","CoYearName");
					// if (array_key_exists($CfFcId,$ArrFaculty)){ $FacultyName = $ArrFaculty[$CfFcId]; }
					$CourseName = $ArrCourse[$CfCoId];
					$CourseType = $ArrCoTyp[$CoRegDist];
					$CourseYears = $ArrCoYear[$CfCoId];
					$CourseLevel = $ArrCourseLvl[$CfLevelId];
					$BranchName = $ArrBranch[$CfBrId];
					$PatternName = $ArrPattern[$CfBrId];
					$CollegeName = $ArrCollege[$CfCgId];
					$SessionName = GetSnName($sel_session);
					?>
					<tr>
						<td style="text-align: center;"><?php echo $count; ?></td>
						<td><?php echo $CollegeName; ?></td>
						<!-- <td><?php echo $FacultyName; ?></td> -->
						<td><?php echo $CourseName; ?></td>
						<td><?php echo $CourseType; ?></td>
						<td><?php echo $PatternName; ?></td>
						<td><?php echo $BranchName; ?></td>
						<td><?php echo $CourseYears; ?></td>
						<td><?php echo $EmName; ?></td>
						<!-- <td style="text-align: center;"><?php  ?></td> -->
						<td><?php echo $CourseLevel; ?></td>
						<td style="text-align: center;"><?php echo $Intake; ?></td>

						<!-- <td style="text-align: center;"><?php echo $StudIntake; ?></td> -->
						<td style="text-align: center;"><?php echo $HomeStateMaleCount; ?></td>
						<td style="text-align: center;"><?php echo $HomeStateFemaleCount; ?></td>

						<td style="text-align: center;"><?php echo $OtherStateMaleCount; ?></td>
						<td style="text-align: center;"><?php echo $OtherStateFemaleCount; ?></td>

						<?php
			            foreach ($ArrCatId as $keyCat => $StuCatId) 
			            {
			            	if ($EmSrNo == 1)
							{
								$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a JOIN TabStuReservation AS r ON p.StuId=a.StuId AND p.StuId=r.StuId WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND StuAcadEmId='$EmId' AND r.StuConstiCate='$StuCatId'";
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
			            	if ($EmSrNo == 1)
							{
								$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a JOIN TabStuReservation AS r ON p.StuId=a.StuId AND p.StuId=r.StuId WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND StuAcadEmId='$EmId' AND r.StuConstiCate='$StuCatId'";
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
<table id="header-fixed"></table>
