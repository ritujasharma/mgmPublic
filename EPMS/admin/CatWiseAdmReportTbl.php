<?php 
if ($_SESSION['CgId'] != '') { $Condi = " and CfCgId = '".$_SESSION['CgId']."'"; }
// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFcId[] = $CfFacId; $ArrFaculty[$CfFacId] = $FcDesc;
}
$SqlCourseMaster="select CfCoId, CoName, CfFcId from Courses where CfFcId IN ( '" . implode($ArrFcId, "', '") . "' ) and EntryStat='1'";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
    $ArrCoIndexFcId[$CfCoId] = $CfFcId;
}

$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1'";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrIdCoId[$CfBrId]=$ArrOfCoIdCoName[$CfCoId];
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}

$SqlExamMaster="select EmId, EmName, EmSrNo, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' ORDER BY CfCoId,CfBrId,EmId";
//  order by CfCoId,CfBrId,EmId
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfExamId[]=$EmId;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    // $ArrOfEmIdEmSrNo[$EmId]=$EmSrNo;
    // $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    // $ArrOfEmIdCoName[$EmId]=$ArrOfCoIdCoName[$CfCoId];

    $SqlCollegeMaster="select CfCgId, Intake from cocolleges where EntryStat='1' and SnNo='$sel_session' and CfCoId='$CfCoId' and CfBrId='$CfBrId' $Condi";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
	    extract($GetCollegeMaster);
	    $ArrOfCgId[$CfCgId]=$CfCgId;
	    $FacId = $ArrCoIndexFcId[$CfCoId];
	    // $ArrOfCoAssignClg[$FacId.'|'.$CfCoId.'|'.$CfBrId.'|'.$EmId.'|'.$CfCgId.'|'.$Intake]=$CfCgId;
	    $ArrOfCoAssignClg[$CfCgId][] = $FacId.'|'.$CfCoId.'|'.$CfBrId.'|'.$EmId.'|'.$CfCgId.'|'.$Intake.'|'.$EmSrNo;
	}
}
$SqlCollegeMaster="select CgId,CgCode, CgName from Colleges where EntryStat='1' AND CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
}

$SqlCat = "SELECT CatId, CatCode FROM `CtCatMaster` WHERE IsActive=1 ORDER BY CatSeq";
$ResCat = fexecute($SqlCat);
while($GetCat = farray_fetch($ResCat))
{
	extract($GetCat);
	$ArrCatId[] = $CatId;
	$ArrCatCode[] = $CatCode;
}

$CatCount = count($ArrCatId);
// echo "<pre>"; print_r($ArrOfCoAssignClg); exit;
// echo "<pre>";
?>
<table id="myTable" class="table table-bordered" width="100%">
    <thead>
    	<tr>
    		<th colspan="10"></th>
    		<th colspan="<?php echo $CatCount; ?>" class="text-center">No. of Students Admitted</th>
    		<th colspan="<?php echo $CatCount; ?>" class="text-center">Fees Collected</th>
    	</tr>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align:left;">Faculty</th>
            <th style="text-align: left;">Course Name</th>
            <th style="text-align: left;">Branch</th>
            <th style="text-align: left;">Exam</th>
            <th style="text-align: left;">Program Year</th>
            <th style="text-align: left;">College Name</th>
            <th style="text-align: center;">Intake</th>
            <?php // if year is not 19-20
			if ($sel_session != '1') { ?>
            	<th style="text-align: center;">Admissions</th>
            <?php 
        	}
        	else
        	{
        		?><th style="text-align: center;">Admissions</th><?
        	}
            foreach ($ArrCatId as $key => $Category) { ?>
            	<th style="text-align: center;"><?php echo $ArrCatCode[$key]; ?></th>
            <?php }
            foreach ($ArrCatId as $key => $Category) { ?>
            	<th style="text-align: center;"><?php echo $ArrCatCode[$key]; ?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
	<?php 
		$count=1;
		$TotalIntakeCount = 0;
		$TotalAdmCount = 0;

		foreach ($ArrOfCoAssignClg as $CgId => $Combination) 
		{
			foreach ($Combination as $Index => $SingleCombo) 
			{
				$Data = explode('|', $SingleCombo);
				$CfFcId = $Data[0];
				$CfCoId = $Data[1];
				$CfBrId = $Data[2];
				$EmId = $Data[3];
				$CfCgId = $Data[4];
				$SingleColgIntake = $Data[5];
				$EmSrNo = $Data[6];

				$CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearSrNo='1' AND CoYearStat='1'","CoYearName");
				$FacultyName = $ArrFaculty[$CfFcId];
				$CourseName = $ArrOfCoIdCoName[$CfCoId];
				$BranchName = $ArrOfBrIdBrName[$CfBrId];
				$ExamName = $ArrOfEmIdEmName[$EmId];
				$CollegeName = $ArrOfCgIdCgName[$CfCgId];

				if ($EmSrNo == 1)
				{
					$SqlStudIntake="SELECT a.StuId FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuId=b.StuId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadEmId='$EmId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0'";
					$ResStudIntake = fexecute($SqlStudIntake);
					$StudIntake=0;
					unset($ArrStuId);
					while ($GetStudIntake = farray_fetch($ResStudIntake))
					{
						extract($GetStudIntake);
						$StudIntake++;
		            	$ArrStuId[$StuId] = $StuId;
					}
				}
				else
				{
					// Otherwise from Admsn Table
					$SqlStudIntake = "SELECT p.StuId,p.StuRgNo FROM TabStuPersonal AS p JOIN CtAdmsnForm AS af ON af.RgNo=p.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND p.StuStat=1 AND af.EntryFlag = 'E'";
					$ResStudIntake = fexecute($SqlStudIntake);
					$StudIntake=0;
					unset($ArrStuId);
					while ($GetStudIntake = farray_fetch($ResStudIntake))
					{
						extract($GetStudIntake);
						$StudIntake++;
		            	$ArrStuId[$StuId] = $StuId;
					}
				}
				// if year is 19-20 dont show payment details
				if ($sel_session != '1')
				{
					$PaidStuCount=0;$FessTotal=0;
					$PaidStuFeeTotal = "SELECT StuId, PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and StuAdmPaidStat='1' and PaymentStat='1'  and  SnNo='$sel_session' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$CfCoId' and StuAdmPayEmId='$EmId' and EmId='$EmId' and StuAdmPayCgId = '$CfCgId' and StuId IN  ( '" . implode($ArrStuId, "', '") . "' )";
					$ResPaidStu = fexecute($PaidStuFeeTotal);
					unset($ArrFessTotal);
					while ($GetPaidStu = farray_fetch($ResPaidStu))
					{
						extract($GetPaidStu);
						$ArrFessTotal[$StuId][] = $PaymentAmnt;
						if (count($ArrFessTotal[$StuId])>0)
						{ 
							$FessTotal += $PaymentAmnt;
							$ArrFessTotal[$StuId] = array_sum($ArrFessTotal[$StuId]);
						}
					}
					// echo "<br><br><pre><b>$count</b>";
					// print_r($ArrFessTotal);
					// Student count who paid fess
					$PaidStuCount = get_val("SELECT COUNT(DISTINCT(StuId)) AS FeesCount from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId = StuAdmPayStuId and PaymentId = StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and StuAdmPaidStat='1' and PaymentStat='1'  and  SnNo='$sel_session' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$CfCoId' and StuAdmPayEmId='$EmId' and EmId='$EmId' and StuAdmPayCgId = '$CfCgId' and StuId IN  ( '" . implode($ArrStuId, "', '") . "' )","FeesCount");
				}
				// If no fees is collected then don't show that row
				if ($FessTotal == 0 && $sel_session != '1') { continue; } ?>
				<tr>
					<td style="text-align: center;"><?php echo $count; ?></td>
					<td><?php echo $FacultyName; ?></td>
					<td><?php echo $CourseName; ?></td>
					<td><?php echo $BranchName; ?></td>
					<td><?php echo $ExamName; ?></td>
					<td><?php echo $CourseYears; ?></td>
					<td><?php echo $CollegeName; ?></td>
					<td style="text-align: center;"><?php echo $SingleColgIntake; ?></td>

					<?php // if year is not 19-20
						if ($sel_session != '1') { ?>
						<td style="text-align: center;"><?php echo $PaidStuCount; ?></td>
						<?php }
						else{
							?>
								<td style="text-align: center;"><?php echo $StudIntake; ?></td>
							<?php
						}
					foreach ($ArrCatId as $key => $StuCatId)
					{
		            	?>
		            	<td style="text-align: center;">
		            		<?php 
		            		if ($EmSrNo == 1)
							{
								$CommonCondi = " FROM TabStuPersonal AS p INNER JOIN TabStuAcademic AS a JOIN TabStuReservation AS r ON p.StuId=a.StuId AND p.StuId=r.StuId WHERE p.StuStat=1 AND a.StuStat=1 AND p.StuSnNo='$sel_session' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND StuAcadEmId='$EmId' AND r.StuConstiCate='$StuCatId' and p.StuId IN  ( '" . implode($ArrStuId, "', '") . "' ) ";
								$SqlStuCat = "SELECT p.StuId, r.StuConstiCate $CommonCondi";
			            	}
			            	else
			            	{
			            		$SqlStuCat = "SELECT p.StuId FROM CtAdmsnForm AS af JOIN TabStuReservation AS r JOIN TabStuPersonal AS p ON af.RgNo=p.StuRgNo AND af.RgNo=r.StuRgNo WHERE af.SnNo='$sel_session' AND af.CfCoId='$CfCoId' AND af.CfBrId='$CfBrId' AND af.CgId='$CfCgId' AND af.EmId='$EmId' AND r.StuConstiCate='$StuCatId' AND p.StuStat=1 AND r.StuStat=1 and p.StuId IN  ( '" . implode($ArrStuId, "', '") . "' )";
			            	}
							$ResStuCat = fexecute($SqlStuCat);
							$GetCatCnt=0;
							while ($GetStuCat = farray_fetch($ResStuCat))
							{
								extract($GetStuCat); $GetCatCnt++;

								$ArrCatWiseFee[$StuCatId][$CfCgId."_".$EmId."_".$CfBrId."_".$CfCoId."_".$CfFcId][] = $ArrFessTotal[$StuId];
							}
							echo $GetCatCnt;

		            		?>
		            	</td>
		            	<?php
		            	// category wise student count
		            	$ArrCatWiseCnt[$StuCatId][] = $GetCatCnt;
		            }
		            // echo "<br><br><pre> $count";
		            // print_r($ArrCatWiseFee);
		            // cat wise fees array
					foreach ($ArrCatId as $key => $CategoryId)
		            {
		            	$FeesTotal = array_sum($ArrCatWiseFee[$CategoryId][$CfCgId."_".$EmId."_".$CfBrId."_".$CfCoId."_".$CfFcId]);
		            	?>
		            	<td><?php echo $FeesTotal; ?></td>
		            	<?php
		            	$ArrVertiTotalCat[$CategoryId][] = $FeesTotal;
		            	unset($ArrCatWiseFee[$CategoryId][$CfCgId."_".$EmId."_".$CfBrId."_".$CfCoId."_".$CfFcId]);
			        }
		            ?>
				</tr>
				<?php
				$count++;
				$TotalIntakeCount += $SingleColgIntake;
				if ($sel_session != '1') 
				{ 
					$TotalPaidStuCount += $PaidStuCount; 
					$TotalAdmCount += $StudIntake; 
				}
				else
				{ 
					$TotalAdmCount += $StudIntake;
				}
			}
		}
		// echo "<pre>";
		// print_r($ArrCatWiseFee);
		if ($count==1)
		{
			$ColSpan = $CatCount + 10;
			?>
			<tr><td colspan="<?php echo $ColSpan; ?>" style="text-align: center;color: red;">No Record Found...!</td></tr>
			<?php
		}
		else
		{
			?>
			<tr>
				<td colspan="7" style="text-align: right;font-weight: bolder;">Total: </td>
				<td style="text-align: center;"><?php echo $TotalIntakeCount;?></td>
				<?php 
				if ($sel_session == '1') {
					?>
						<td style="text-align: center;"><?php echo $TotalAdmCount;?></td>
					<?
				}else{ ?>
				<td style="text-align: center;"><?php echo $TotalPaidStuCount;?></td>
				<?php 
				}
				foreach ($ArrCatWiseCnt as $key => $value)
				{
					?><td style="text-align: center;"><?php echo array_sum($value);?></td><?php
				}
				foreach ($ArrVertiTotalCat as $key => $value)
				{
					?><td style="text-align: center;"><?php echo array_sum($value); ?></td><?php
				}
				?>
			</tr>
			<?php
		}
	?>
	</tbody>
</table>
<?
// old code
exit;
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
$CatCount = count($ArrCatId);
?>
<table id="myTable" class="table table-bordered" width="100%">
    <thead>
    	<tr>
    		<th colspan="9"></th>
    		<th colspan="<?php echo $CatCount; ?>" class="text-center">No. of Students Admitted</th>
    		<th colspan="<?php echo $CatCount; ?>" class="text-center">Fees Collected</th>
    	</tr>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align:left;">Faculty</th>
            <th style="text-align: left;">Course Name</th>
            <th style="text-align: left;">Branch</th>
            <th style="text-align: left;">Program Year</th>
            <th style="text-align: left;">College Name</th>
            <th style="text-align: center;">Intake</th>
            <th style="text-align: center;">Admissions</th>
            <?php // if year is not 19-20
			if ($sel_session != '1') { ?>
            	<th style="text-align: center;">Paid Student</th>
            <?php 
        	}
            foreach ($ArrCatId as $key => $Category) { ?>
            	<th style="text-align: center;"><?php echo $ArrCatCode[$key]; ?></th>
            <?php }
            foreach ($ArrCatId as $key => $Category) { ?>
            	<th style="text-align: center;"><?php echo $ArrCatCode[$key]; ?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
	<?php 
		$count=1;
		$TotalIntakeCount = 0;
		$TotalAdmCount = 0;

		$SqlSelClg = "SELECT DISTINCT(a.CfCoId), a.CfBrId, a.CfCgId, a.Intake, b.CfFcId FROM cocolleges AS a INNER JOIN Courses AS b where a.CfCoId=b.CfCoId AND a.SnNo='$sel_session' AND b.EntryStat='1' ORDER BY a.CfCgId";
		$ResSelClg = fexecute($SqlSelClg);
		while ($GetSelClg = farray_fetch($ResSelClg))
		{
			extract($GetSelClg);
			$CourseYears = get_val("SELECT CoYearName FROM CoursesYear WHERE CoId='$CfCoId' AND CoYearSrNo='1' AND CoYearStat='1'","CoYearName");
			$FacultyName = $ArrFaculty[$CfFcId];
			$CourseName = $ArrCourse[$CfCoId];
			$BranchName = $ArrBranch[$CfBrId];
			$CollegeName = $ArrCollege[$CfCgId];

			// Total student admitted
			$StudIntake=get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuUniqId=b.StuUniqId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0'","IntakeCnt");

			// if year is 19-20 dont show payment details
			if ($sel_session != '1')
			{
				// Students who paid fess and count
				$PaidStuSql = "SELECT StuAdmPayAmnt, payres.StuId from PaymentResponse as payres  JOIN StuAdmPaymentDetails JOIN TabStuAcademic as a ON payres.StuId = StuAdmPayStuId and payres.PaymentId = StuAdmPayResId and payres.StuId=a.StuId  where Module='AF' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and payres.SnNo='$sel_session' and a.StuAcadFacId='$CfFcId' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadCgId='$CfCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and PaymentStat='1' and a.StuStat='1' GROUP BY payres.StuId";
				$ResPaidStu = fexecute($PaidStuSql);
				$PaidStuCount=0;
				while ($GetPaidStu = farray_fetch($ResPaidStu))
				{
					extract($GetPaidStu);
					$FessTotal += $StuAdmPayAmnt;
					$PaidStuCount++;
	            	$ArrStuId[$StuId] = $StuAdmPayAmnt;
				}
			}
			// else
			// {
			// 	// Total student admitted
			// 	$StudIntake=get_val("SELECT COUNT(a.StuId) AS IntakeCnt FROM `TabStuPersonal` AS a INNER JOIN `TabStuAcademic` AS b on a.StuUniqId=b.StuUniqId where a.StuStat='1' AND b.StuStat='1' AND a.StuSnNo='$sel_session' AND b.StuAcadFacId='$CfFcId' AND b.StuAcadCoId='$CfCoId' AND b.StuAcadCgId='$CfCgId' AND b.StuAcadBrId='$CfBrId' AND b.StuAcadBrId!='0' AND b.StuAcadEmId!='0'","IntakeCnt");
			// }
			// If no fees is collected then don't show that row
			if ($FessTotal == 0 && $sel_session != '1') { continue; } ?>
			<tr>
				<td style="text-align: center;"><?php echo $count; ?></td>
				<td><?php echo $FacultyName."_".$CfFcId; ?></td>
				<td><?php echo $CourseName."_".$CfCoId; ?></td>
				<td><?php echo $BranchName."_".$CfBrId; ?></td>
				<td><?php echo $CourseYears; ?></td>
				<td><?php echo $CollegeName."_".$CfCgId; ?></td>
				<td style="text-align: center;"><?php echo $Intake; ?></td>
				<td style="text-align: center;"><?php echo $StudIntake; ?></td>

				<?php // if year is not 19-20
					if ($sel_session != '1') { ?>
					<td style="text-align: center;"><?php echo $PaidStuCount; ?></td>
					<?php }
				foreach ($ArrCatId as $key => $CategoryId)
				{
	            	?>
	            	<td style="text-align: center;">
	            		<?php 
	            		// get student category wise count
						$SqlStuCat = "SELECT p.StuId, r.StuConstiCate FROM `TabStuPersonal` AS p INNER JOIN TabStuAcademic AS a INNER JOIN TabStuReservation AS r ON p.StuUniqId=a.StuUniqId AND p.StuUniqId=r.StuUniqId where p.StuStat='1' AND a.StuStat='1' AND r.StuStat='1' AND p.StuSnNo='$sel_session' AND a.StuAcadFacId='$CfFcId' AND a.StuAcadCoId='$CfCoId' AND a.StuAcadCgId='$CfCgId' AND a.StuAcadBrId='$CfBrId' AND a.StuAcadBrId!='0' AND a.StuAcadEmId!='0' AND r.StuConstiCate='$CategoryId'";
						$ResStuCat = fexecute($SqlStuCat);
						$GetCatCnt=0;
						while ($GetStuCat = farray_fetch($ResStuCat))
						{
							extract($GetStuCat);
							$GetCatCnt++;
							$ArrCatWiseFee[$CategoryId][$CfCgId."_".$CfBrId."_".$CfCoId."_".$CfFcId][] = $ArrStuId[$StuId];
						}
						echo $GetCatCnt;
	            		?>
	            	</td>
	            	<?php
	            	// category wise student count
	            	$ArrCatWiseCnt[$CategoryId][] = $GetCatCnt;
	            }
	            // cat wise fees array
				foreach ($ArrCatId as $key => $CategoryId)
	            {
	            	$FeesTotal = array_sum($ArrCatWiseFee[$CategoryId][$CfCgId."_".$CfBrId."_".$CfCoId."_".$CfFcId]);
	            	?>
	            	<td><?php echo $FeesTotal; ?></td>
	            	<?php
	            	$ArrVertiTotalCat[$CategoryId] = $FeesTotal;
		        }
	            ?>
			</tr>
			<?php
			$count++;
			$TotalIntakeCount += $Intake;
			if ($sel_session != '1') { $TotalAdmCount += $PaidStuCount; }else{ $TotalAdmCount += $StudIntake; }
			// if ($sel_session != '1') { $TotalFeesCount += $FessTotal; $FessTotal=0;}
		}

		// echo "<pre>";
		// print_r($ArrCatWiseFee);
		if ($count==1)
		{
			$ColSpan = $TotalRow + 8;
			?>
			<tr><td colspan="<?php echo $ColSpan; ?>" style="text-align: center;color: red;">No Record Found...!</td></tr>
			<?php
		}
		else
		{
			?>
			<tr>
				<td colspan="6" style="text-align: right;font-weight: bolder;">Total: </td>
				<td style="text-align: center;"><?php echo $TotalIntakeCount;?></td>
				<td style="text-align: center;"><?php echo $TotalAdmCount;?></td>
				<?php 
				foreach ($ArrCatWiseCnt as $key => $value)
				{
					?><td style="text-align: center;"><?=array_sum($value);?></td><?php
				}
				foreach ($ArrVertiTotalCat as $key => $value)
				{
					?><td style="text-align: center;"><?php echo $value; ?></td><?php
				}
				?>
			</tr>
			<?php
		}
	?>
	</tbody>
</table>