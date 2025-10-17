
<?php
$SessionName = GetSnName($sel_session);
$Examination = GetExmName($ExmId);

if($sel_level!=''){ $CoLvlCond=" AND LevelId='$sel_level' limit 1"; }
$SqlColvl = "SELECT LevelName,LevelId FROM `CtCourseLevel` WHERE EntryStat='E' $CoLvlCond";
$ResColvl = fexecute($SqlColvl);
$TotalColvl = fnum_rows($ResColvl);
while($GetColvl = farray_fetch($ResColvl))
{
	extract($GetColvl);
	$ArrCoLvl[$LevelId] = $LevelName;
}
// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1' AND CfFacId='$FacId'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
	extract($GetFac);$ArrFacId[] = $CfFacId; $ArrFaculty[$CfFacId] = $FcDesc;
}
if($sel_course!=''){ $CourseComboCondition=" and CfCoId='$sel_course' limit 1"; }
//query to get all the courses if course selection is empty
$SqlCourseMaster="select CfCoId, CoName, CfFcId, CfLevelId from Courses where CfFcId='$FacId' and EntryStat='1' $CourseComboCondition";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
    $ArrOfCoIdCoLvlName[$CfCoId]=$ArrCoLvl[$CfLevelId];
    $ArrOfCoIdFacName[$CfCoId]=$ArrFaculty[$CfFcId];
}
if($sel_branch!=''){ $BranchComboCondition=" and CfBrId='$sel_branch' limit 1"; }
//query to get all the branches if branch selection is empty
$SqlBranchMaster="select CfBrId, branch_code, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $BranchComboCondition";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrCode[$CfBrId]=$branch_code;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
    $ArrOfBrIdCoName[$CfBrId]=$ArrOfCoIdCoName[$CfCoId];
    $ArrOfBrIdCoLvlName[$CfBrId]=$ArrOfCoIdCoLvlName[$CfCoId];
    $ArrOfBrIdFacName[$CfBrId]=$ArrOfCoIdFacName[$CfCoId];
}

if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
//query to get all the exams if exam selection is empty
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmIdEmName[$EmId]=$EmName;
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

// Student Exam Form Data
$SqlStuExamForm = "SELECT EfId, EfRgId, EfFormNo, EfCgId, EfEmId, ExmId, EfStrId FROM ExamForms WHERE EfPayStat IN ('S','E') AND SnNo='$sel_session' AND ExmId = '$ExmId' AND EfStrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND EfEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND EfCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) ORDER BY EfCgId, EfEmId, EfStrId";
$ResStuExamForm=fexecute($SqlStuExamForm);
while($RowStuExamForm=farray_fetch($ResStuExamForm))
{
	extract($RowStuExamForm);
	$ArrOfRg[] = $EfRgId;
	$ArrStuRgNo[$EfId] = array('College' => $EfCgId, 'Examination' =>$ExmId, 'Exam' => $EfEmId, 'Branch' => $EfStrId, 'formno' => $EfFormNo, 'StuRgNo' => $EfRgId);
}
$ArrSex = ['F' => 'Female', 'M' => 'Male'];
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM'){ $NameColumns="Name"; }
else{ $NameColumns="concat(Name,' ',Father,' ',CfLastName)"; }
// Student Icrregi Data
$IcrData = "SELECT RgNo,CfIsProv,uniq_id,StuId,Sex,BirthDate,Mobile,EMail, $NameColumns as StudentName FROM icrregnforms WHERE RgNo IN ( '" . implode($ArrOfRg, "', '") . "' )";
$ResIcrData=fexecute($IcrData);
while($RowIcrData=farray_fetch($ResIcrData))
{
	extract($RowIcrData);
	$ArrOfStuData[$RgNo] = array('StuId' => $StuId, 'StuName' => $StudentName, 'RgNo' => $RgNo, 'UniqId' => $uniq_id, 'DOB' => $BirthDate, 'Sex' => $ArrSex[$Sex], 'Mobile' => $Mobile, 'Email' => $EMail, 'Prov'=> $CfIsProv);
}
// To get ElgId for view of exam form receipt
$SqlWrkFlwElgMaster = "SELECT ElgId,RgNo FROM CtStuWrkFlwElgMaster WHERE SnNo = '$sel_session' AND ExmId = '$ExmId' AND EmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND CgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND RgNo IN ( '" . implode($ArrOfRg, "', '") . "' ) and ElgStat='1'";

$ResWrkFlwElgMaster=fexecute($SqlWrkFlwElgMaster);
while($RowWrkFlwElgMaster=farray_fetch($ResWrkFlwElgMaster))
{
	extract($RowWrkFlwElgMaster);
	$ArrOfElgId[$RgNo] = $ElgId;
}
// echo "<pre>"; print_r($ArrOfElgId); exit;
foreach ($ArrStuRgNo as $StuRgNo => $SingleStuData) 
{
	if($AlreadyVisitedComb[$SingleStuData['Branch']."_".$SingleStuData['Exam']."_".$SingleStuData['College']]=='')
	{
		$AlreadyVisitedComb[$SingleStuData['Branch']."_".$SingleStuData['Exam']."_".$SingleStuData['College']]=$SingleStuData['College'];
		$FacultyName = $ArrOfBrIdFacName[$SingleStuData['Branch']];
		$CourseName = $ArrOfBrIdCoName[$SingleStuData['Branch']];
		$CourseLevelName = $ArrOfBrIdCoLvlName[$SingleStuData['Branch']];
		$BranchName = $ArrOfBrIdBrName[$SingleStuData['Branch']];
		$ExamName = $ArrOfEmIdEmName[$SingleStuData['Exam']];
		$CollegeName = $ArrOfCgIdCgName[$SingleStuData['College']];

		$HeadArr = ['Sr. No.', 'PRN No.', 'Form Number', 'Student Name', 'Birth Date', 'Gender', 'Mobile', 'Email ID', 'Fees Paid', 'Payment receipt'];
		$HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-left','text-center','text-left','text-center','text-center'];
		
    	?>
    	<table class="table table-hover" width="100%">
    		<caption style="font-weight: bold;">
    			Total Students: 
    			<span id="stu_count_<?php echo $SingleStuData['Exam'].'_'.$SingleStuData['College']; ?>">
    			</span> | 
    			Total Fees:
    			<span id="Fees_<?php echo $SingleStuData['Exam'].'_'.$SingleStuData['College']; ?>">
    			</span>
    		</caption>
		    <thead>
		    	<tr>
		    		<th colspan="3">Academic Year: <?php echo $SessionName;?></th>
		            <th colspan="3">Examination: <?php echo $Examination;?></th>
		            <th colspan="4">Faculty: <?php echo $FacultyName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="3">Course Level: <?php echo $CourseLevelName;?></th>
		            <th colspan="3"><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
		            <th colspan="4">Branch - Pattern: <?php echo $BranchName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="5">Exam: <?php echo $ExamName;?></th>
		            <th colspan="5">College: <?php echo $CollegeName;?></th>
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

	$StuData = $ArrOfStuData[$SingleStuData[StuRgNo]];
	$StuElgId = $ArrOfElgId[$SingleStuData[StuRgNo]];
	$PROV_PRN_IDENTIFIER='';
	if(SHOW_PROV_PRN_IDENTIFIER=='True' and $StuData['Prove']=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }

	//echo "<br><br>SELECT PaymentAmnt AS EmFeeTotal FROM PaymentResponse WHERE Module='EF' AND SnNo='$sel_session' AND ExmId = '$SingleStuData[Examination]' AND EmId='$SingleStuData[Exam]' AND CgId='$SingleStuData[College]' AND StuId = '$StuData[StuId]' AND RgNo = '$StuData[RgNo]' AND PaymentStat=1";
	if(PARAM_CONFIG_MODE=="MGM") {
		$EmFeesPaid = get_val("SELECT PaymentAmnt AS EmFeeTotal FROM PaymentResponse WHERE Module='EF' AND SnNo='$sel_session' AND ExmId = '$SingleStuData[Examination]' AND EmId='$SingleStuData[Exam]' AND StuId = '$StuData[StuId]' AND RgNo = '$SingleStuData[StuRgNo]' AND PaymentStat=1","EmFeeTotal");
	} else {
		$EmFeesPaid = get_val("SELECT PaymentAmnt AS EmFeeTotal FROM PaymentResponse WHERE Module='EF' AND SnNo='$sel_session' AND ExmId = '$SingleStuData[Examination]' AND EmId='$SingleStuData[Exam]' AND CgId='$SingleStuData[College]' AND StuId = '$StuData[StuId]' AND RgNo = '$SingleStuData[StuRgNo]' AND PaymentStat=1","EmFeeTotal");
	}
	$ArrTotalFees[] = $EmFeesPaid;
	?>
	<tr>
		<td class="text-center"><? echo ++$Count; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$SingleStuData[StuRgNo]; ?></td>
		<td class="text-center" style="mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$SingleStuData['formno']; ?></td>
		<td><? echo $StuData['StuName']; ?></td>
		<td class="text-center"><? echo $StuData['DOB']; ?></td>
		<td><? echo $StuData['Sex']; ?></td>
		<td class="text-center"><? echo $StuData['Mobile']; ?></td>
		<td><? echo $StuData['Email']; ?></td>
		<?php 
			if ($EmFeesPaid != '' || $EmFeesPaid != 0)
			{ 
				?>
				<td class="text-center"><i class='fa fa-inr'></i><?php echo $EmFeesPaid; ?></td>
				<td class="text-center">
					<a href="ExamFormReceipt.php?A=<?php echo base64_encode($StuElgId);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
				</td>
				<?php
			} 
			else
			{ 
				?><td class="text-center">-</td><td class="text-center">-</td><?php
			}
		?>
		<td></td>
	</tr>
	<?php
	$ArrStuCount["stu_count_".$SingleStuData['Exam'].'_'.$SingleStuData['College']] = $Count;
	$ArrFeeCount["Fees_".$SingleStuData['Exam'].'_'.$SingleStuData['College']] += $EmFeesPaid;
} // foreach end

foreach ($ArrStuCount as $CountIndex => $StuCount) 
{
	?>
	<script>
		$("#<?php echo $CountIndex; ?>").text("<?php echo $StuCount; ?>");
	</script>
	<?php
}
foreach ($ArrFeeCount as $FeesIndex => $FeesCount) 
{
	?>
	<script>
		$("#<?php echo $FeesIndex; ?>").text("<?php echo $FeesCount; ?>");
	</script>
	<?php
}
?>
<tr>
	<td colspan="8" class="text-right"> Total Fees: </td>
	<td class="text-center"><i class='fa fa-inr'></i><?php echo array_sum($ArrTotalFees); ?></td>
</tr>
</tbody>
</table>