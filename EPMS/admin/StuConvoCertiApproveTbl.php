<?php
if ($StuType != 'standalone') 
{
	if($_SESSION['CgId']!='')
	{
		// for college login 
		$College = $_SESSION['CgId'];
		$SingleClg = " and CgId='$College'"; 
	}

	if ($sel_college != '') { $ClgCondi = " AND CgId = '$sel_college'"; }
	$SqlConvoApp = "SELECT * FROM CertForms WHERE CertId = '$del_id' AND EntryStatus = '0' AND EntryFlag = 'S' $SingleClg AND SnNo = '$sel_session' AND ExmId = '$ExmId' $ClgCondi";
	$ResConvoApp = fexecute($SqlConvoApp);
	while ($ResConvoApp = farray_fetch($ResConvoApp))
	{
		extract($ResConvoApp);
		$DecodeJson = json_decode($CertInfo,true);
		extract($DecodeJson);
		$ArrSn[] = $SnNo;
		$ArrExm[] = $ExmId;
		$ArrEmId[] = $EmId;
		$ArrClg[] = $CgId;
		$ArrRgNo[] = $RgNo;
		$ArrCertInfoJson[$RgNo] = $CertInfo;
		$ArrCertInfo[] = $DecodeJson;
		$ArrIds[] = $Id;
	}
	foreach ($ArrCertInfo as $CertIndex => $SingleCertData) 
	{
		$ArrIcrId[] = $SingleCertData['IcrId'];
	}
	$SqlIcrData = "SELECT CfCoId, Mobile, EMail, RgNo FROM icrregnforms WHERE FormNo IN ( '" . implode($ArrIcrId, "', '") . "' )";
	$ResIcrData=fexecute($SqlIcrData);
	while($GetIcrData=farray_fetch($ResIcrData))
	{
	    extract($GetIcrData);
	    $ArrOfCoId[$RgNo] = $CfCoId;
	    $ArrIcrTable[$RgNo] = array('course' => $CfCoId, 'mobile' => $Mobile, 'email' => $EMail);
	}

	$SqlCourseMaster="SELECT CfCoId, CoName FROM Courses WHERE CfCoId IN ( '" . implode($ArrOfCoId, "', '") . "' )";
	$ResCourseMaster=fexecute($SqlCourseMaster);
	while($GetCourseMaster=farray_fetch($ResCourseMaster))
	{
	    extract($GetCourseMaster);
	    $ArrOfCoIdCoName[$CfCoId]=$CoName;
	}

	$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where EmId IN ( '" . implode($ArrEmId, "', '") . "' )";
	$ResExamMaster=fexecute($SqlExamMaster);
	while($GetExamMaster=farray_fetch($ResExamMaster))
	{
	    extract($GetExamMaster);
	    $ArrOfEmIdEmName[$EmId]=$EmName;
	}

	if($_SESSION['CgId']!='')
	{ 
		$CollegeComboCond = " and CgId='$College' limit 1"; 
	}
	else
	{
		$CollegeComboCond = " and CgId IN ( '" . implode($ArrClg, "', '") . "' )";
	}
	//query to get all the colleges if college selection is empty
	$SqlCollegeMaster="select CgCode, CgName, CgId from Colleges where EntryStat='1' $CollegeComboCond";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
	    extract($GetCollegeMaster);
	    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
	}

	?>
	<table class="table table-hover">
		<thead>
			<th class="text-center">Sr.No.</th>
			<th class="text-center">RG No.</th>
			<th>College</th>
			<th>Course</th>
			<th class="text-center">Mobile</th>
			<th>Email</th>
			<th class="text-center">Action</th>
		</thead>
	<?php
	$i = 0;
	// CertForm Auto ids
	foreach ($ArrIds as $Index => $AutoId) 
	{
		$SingleRgNo = $ArrRgNo[$Index];
		$SingleCollege = $ArrOfCgIdCgName[$ArrClg[$Index]];
		$SingleCourse = $ArrOfCoIdCoName[$ArrOfCoId[$SingleRgNo]];
		$Mobile = $ArrIcrTable[$SingleRgNo]['mobile'];
		$Email = $ArrIcrTable[$SingleRgNo]['email'];
		?>
		<tr>
			<td class="text-center"><?php echo ++$i; ?></td>
			<td class="text-center"><?php echo $SingleRgNo; ?></td>
			<td><?php echo $SingleCollege; ?></td>
			<td><?php echo $SingleCourse; ?></td>
			<td class="text-center"><?php echo $Mobile; ?></td>
			<td><?php echo $Email; ?></td>
			<td class="text-center">
				<input type="checkbox" name="Approve[]" id="Approve[]" value="<?php echo $AutoId; ?>">
				<input type="hidden" name="CertInfo[]" id="CertInfo[]" value='<?php echo $ArrCertInfoJson[$SingleRgNo]; ?>'>
			</td>
		</tr>
		<?php
	}
	?>
	</table>
<?php 
}
else
{
	$SqlConvoApp = "SELECT * FROM CertForms WHERE CertId = '$del_id' AND EntryStatus = '0' AND EntryFlag = 'S'";
	$ResConvoApp = fexecute($SqlConvoApp);
	while ($RowConvoApp = farray_fetch($ResConvoApp))
	{
		extract($RowConvoApp);
		$AutoId = $RowConvoApp['Id'];
		$DecodeJson = json_decode($CertInfo,true);
		extract($DecodeJson);
		$ArrRgNo[] = $RgNo;
		$ArrCertInfoJson[$RgNo] = $CertInfo;
		$ArrCertInfo[] = $DecodeJson;

		$StuMaster = "SELECT * FROM ".TABLE_STUDENT_MASTER." WHERE RgNo = '$RgNo' LIMIT 1";
		$ResStuMaster = fexecute($StuMaster);
		$ResStuMaster = farray_fetch($ResStuMaster);
		extract($ResStuMaster);
		$ArrStuData[$RgNo] = array("autoid" => $AutoId,"RgNo" => $RgNo, "college" => '', "course" => $Course, "name" => $Name, "father" => $StuFatherName, "mother" => $StuMotherName, "gender" => $Sex, "mobile" => $Mobile, "email" => $EMail, "admidate" => $CfAdmiDate, "passyear" => $PassYearDate, "photo" => $StuPhoto, "sign" => $StuSign, "certinfo" => $CertInfo);
	}
	?>
	<table class="table table-hover">
		<thead>
			<th class="text-center">Sr No.</th>
			<th class="text-center">RG NO.</th>
			<th>Course</th>
			<th>College</th>
			<th>Email</th>
			<th class="text-center">Mobile</th>
			<th class="text-center">Action</th>
		</thead>
		<tbody>
		<?php
			$i = 0;
			foreach ($ArrStuData as $Index => $SingleStu) 
			{
				$RgNo = $SingleStu['RgNo'];
				$course = $SingleStu['course'];
				$college = $SingleStu['college'];
				$email = $SingleStu['email'];
				$mobile = $SingleStu['mobile'];
				$AutoId = $SingleStu['autoid'];
				$JsonData = $SingleStu['certinfo'];
				?>
				<tr>
					<td class="text-center"><?php echo ++$i; ?></td>
					<td class="text-center"><?php echo $RgNo; ?></td>
					<td><?php echo $course; ?></td>
					<td><?php echo $college; ?></td>
					<td><?php echo $email; ?></td>
					<td class="text-center"><?php echo $mobile; ?></td>
					<td class="text-center">
						<input type="checkbox" name="Approve[]" id="Approve[]" value="<?php echo $AutoId; ?>">
						<input type="hidden" name="CertInfo[]" id="CertInfo[]" value='<?php echo $JsonData; ?>'>
					</td>
				</tr>
				<?php
			}
		?>
		</tbody>
	</table>
<?php
}
?>