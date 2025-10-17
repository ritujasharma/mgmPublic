<?php 
$SqlInitialMaster = "SELECT IniId, IniName FROM CtInitialMaster WHERE IniStat = 1";
$ResInitialMaster = fexecute($SqlInitialMaster);
while ($ResInitialMaster = farray_fetch($ResInitialMaster))
{
	extract($ResInitialMaster);
	$ArrPrefix[$IniId] = $IniName;
}
$CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='CONC' LIMIT 1","CdId");
if ($StuType == 'integrated') 
{
	// Get All exams Appeared
	$SqlExamForm = "SELECT EfRgId, SnNo, ExmId, EfStrId, EfEmId, EfCgId, EfFormNo, EfResult, EfResDeclDt FROM ExamForms WHERE EfRgId IN ('". implode("', '", $ArrOfStuRgNo). "') ";
	$ResExamForm = fexecute($SqlExamForm);
	while ($ResExamform = farray_fetch($ResExamForm))
	{
		extract($ResExamform);
		// Check Exam has convocation
		$SqlExamConv = get_val("SELECT EmConv FROM Exams WHERE EmId = '$EfEmId' LIMIT 1","EmConv");
		if ($SqlExamConv == 'Y' && $EfResult == 'P') 
		{
			// last year examination held date
			$ExamDate = get_val("SELECT ExmDate FROM `CtExmTimeMaster` WHERE `SnNo` = $SnNo AND `EmId` = $EfEmId and ExmId=$ExmId ORDER BY `ExmDate` ASC","ExmDate");
	        $ExamDate = date_create($ExamDate);$ExamDate = date_format($ExamDate,"d-F-Y");

			$ArrEmIds[] = $EfEmId;
			$ArrExmId[] = $ExmId;
			$ArrEfStrId[] = $EfStrId;
			$ArrEfCgId[] = $EfCgId;
			$ArrSnNo[] = $SnNo;
			$ArrRgNo[] = $EfRgId;
			// ExamDate OR EfResDeclDt will be used for now i have used resdecldt
			$ArrResultDate[] = $EfResDeclDt;
			$ArrFormNo[] = $EfFormNo; // Icr auto id
		}
	}
	?>
	<table class="table table-hover">
		<thead>
			<th class="text-center">Sr.No</th>
			<th class="text-center">Academic Year</th>
			<th class="text-center">PRN No.</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
			<th>Action</th>
		</thead>
		<tbody>
			<?php 
			$i = 0;
				foreach ($ArrEmIds as $EmIndex => $SingleEmId)
				{
					$RgNo = $ArrRgNo[$EmIndex];
					$Session = GetSnName($ArrSnNo[$EmIndex]);
					$CoId = GetMasterId("Courses",$ArrEfStrId[$EmIndex]);
					$CourseName = GetMasterName('Courses',$CoId);
					$BrName=GetMasterName('branch',$ArrEfStrId[$EmIndex]);
					$ExamName=GetMasterName('Exams',$SingleEmId);
					$IcrAutoId = $ArrFormNo[$EmIndex];
					$ResDate = $ArrResultDate[$EmIndex];
					$Examination = $ArrExmId[$EmIndex];
					$PassSession = $ArrSnNo[$EmIndex];
					$College = $ArrEfCgId[$EmIndex];
					$PassData = array('icrId' => $IcrAutoId, 'resDate' => $ResDate, 'examination' => $Examination, 'passYearSn' => $PassSession, 'LastExamId' => $SingleEmId);

					// To show Apply/view Link
					$ChkApplied = get_val("SELECT id FROM CertForms WHERE RgNo='$ArrRgNo[$EmIndex]' AND CertId = '$CertId' AND SnNo='$PassSession' AND EmId='$SingleEmId'","id");

					if ($ChkApplied != '') 
					{
						$PassData['ViewApp'] = 'yes';
						$PassData['CertFormId'] = $ChkApplied;
						$Link = base64_encode(urlencode(serialize($PassData)));
						$LinkTitle = "<span style='color:blue;'><b>View</b></span>";
					}
					else
					{

						$Link = base64_encode(urlencode(serialize($PassData)));
						$LinkTitle = "<span style='color:green;'><b>Apply</b></span>";
					}

					// to pdf link
					$ChkFeeStat = get_val("SELECT CertInfo FROM CertForms WHERE RgNo='$ArrRgNo[$EmIndex]' AND CertId = '$CertId' AND SnNo='$PassSession' AND EmId='$SingleEmId'","CertInfo");

					// To show pay link
					$ChkAppStat = get_val("SELECT EntryFlag FROM CertForms WHERE RgNo='$ArrRgNo[$EmIndex]' AND CertId = '$CertId' AND SnNo='$PassSession' AND EmId='$SingleEmId'","EntryFlag");

					$DecodeJson = json_decode($ChkFeeStat,true);
					extract($DecodeJson);

					if ($ChkAppStat == 'A' AND $DecodeJson['PaidStat'] === '0') 
					{
						$PBtnOnclick='ajax_combo3("StuConvoCertiSave.php","#ConvoApplication","#PaymentMsg","",".body_overlay","PayConvoFee",'.$SingleEmId.')';
						$PayBtn = " | <a href='#' onclick='".$PBtnOnclick."'><span style='color:green;'><b>Pay Fees</b></span></a>";
					}

					// set to 1 temp testing set to 0
					if ($DecodeJson['PaidStat'] === '0'  AND $ChkAppStat == 'A') 
					{
						$DataIcr = "SELECT * FROM icrregnforms WHERE FormNo = '$IcrAutoId' LIMIT 1";
						$ResDataIcr = fexecute($DataIcr);
						$RowDataIcr = farray_fetch($ResDataIcr);
						extract($RowDataIcr);

						$ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
						$SignPath="../uploads/".$uniq_id."/".$SignImg;

						if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
						{
						    $ProfilePath="../uploads/".$RgNo."/".$ProfImg;
						}
						if(!file_exists($ProfilePath))
						{
							$ProfilePath="../uploads/NoImgProf.jpg";
						}
						if(!file_exists($SignPath))
						{
							$SignPath="../uploads/NoImgProf.jpg";
						}
						$StuClgName = GetMasterName('Colleges',$CgId);
						$DataCerti = array('prefix' => $ArrPrefix[$Title], 'name' => $Name, 'father' => $Father, 'mother' => $Mother, 'RgNo' => $RgNo, 'dob' => $BirthDate, 'college' => $StuClgName, 'course' => $CourseName, 'photo' => $ProfilePath , 'sign' => $SignPath);
						$PdfLink = ' | <a style="color:red; text-decoration:none;" href="StuConvoCertiPdf.php?StuData='.base64_encode(urlencode(serialize($DataCerti))).'" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>';
					}
					?>
					<tr>
						<td class="text-center"><?php echo ++$i; ?></td>
						<td class="text-center"><?php echo $Session; ?></td>
						<td class="text-center"><?php echo $RgNo; ?></td>
						<td><?php echo $CourseName; ?></td>
	            		<td><?php echo $BrName; ?></td>
	            		<td><?php echo $ExamName; ?></td>
	            		<td>
	            			<a href="StuConvoCertiApply.php?StuData=<?php echo $Link; ?>">
	            			<?php echo $LinkTitle; ?>
	            			</a>
	            			<?php
		            			if ($PaidStat != 1) 
		            			{
		            				echo $PayBtn;
		            			}
	            			?>
	            			<?php echo $PdfLink; ?>
	            		</td>
				        <?php
				        $Arr=array("SnNo"=>$ArrSnNo[$EmIndex],"ExmId"=>$ArrExmId[$EmIndex],"EmId"=>$SingleEmId,"CgId"=>$College,"CoId"=>$CoId,"styTyp"=>$StuType);
				        $JsonArrr=json_encode($Arr);
				        ?>
				        <!-- Rg no -->
				        <input type="hidden" name="RgNo_<?php echo $SingleEmId?>" id="RgNo_<?php echo $SingleEmId?>" value="<?echo $RgNo;?>" />
				        <!-- fees -->
				        <input type="hidden" name="ConvoFees_<?php echo $SingleEmId?>" id="ConvoFees_<?php echo $SingleEmId?>" value="<?echo $ConvoFees;?>" />
				        <!-- extra info -->
				        <input type="hidden" name="ExtraInfo_<?php echo $SingleEmId?>" id="ExtraInfo_<?php echo $SingleEmId?>" value='<?echo $JsonArrr;?>' />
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
	$RgNo = $_SESSION['StuRgNo'];
	$SqlStuMaster = "SELECT * FROM ".TABLE_STUDENT_MASTER." WHERE RgNo='$RgNo' LIMIT 1";
	$ResStuMaster = fexecute($SqlStuMaster);
	?>
	<table class="table table-hover">
		<thead>
			<th class="text-center">Sr.No</th>
			<th class="text-center">PRN No.</th>
			<th>Course</th>
			<th>Action</th>
		</thead>
		<tbody>
		<?php
		$i = 0;
			while ($ResStuMaster = farray_fetch($ResStuMaster))
			{
				extract($ResStuMaster);

				$PassData = array('StuRgNo' => $RgNo);
				$ChkApplied = get_val("SELECT id FROM CertForms WHERE RgNo='$RgNo' AND CertId = '$CertId'","id");
				if ($ChkApplied != '') 
				{
					$PassData['ViewApp'] = 'yes';
					$PassData['CertFormId'] = $ChkApplied;
					$Link = base64_encode(urlencode(serialize($PassData)));
					$Title = "View";
				}
				else
				{

					$Link = base64_encode(urlencode(serialize($PassData)));
					$Title = "Apply";
				}
				// To show fees link
				$ChkAppStat = get_val("SELECT EntryFlag FROM CertForms WHERE RgNo='$RgNo' AND CertId = '$CertId'","EntryFlag");
				if ($ChkAppStat == 'A') 
				{
					$PayBtn = " | <a href='#'>Pay Fees</a>";
				}

				// to show pdf link
				$ChkFeeStat = get_val("SELECT CertInfo FROM CertForms WHERE RgNo='$RgNo' AND CertId = '$CertId'","CertInfo");

				$DecodeJson = json_decode($ChkFeeStat,true);
				extract($DecodeJson);
				if ($DecodeJson['PaidStat'] === '0' AND $ChkAppStat == 'A') 
				{
					$StuClgName = GetMasterName('Colleges',$CgId);
					$DataCerti = array('name' => $Name, 'father' => $Father, 'mother' => $Mother, 'RgNo' => $RgNo, 'dob' => $BirthDate, 'college' => $StuClgName, 'course' => $Course, 'photo' => $StuPhoto , 'sign' => $StuSign);
					$PdfLink = ' | <a style="color:red; text-decoration:none;" href="StuConvoCertiPdf.php?StuData='.base64_encode(urlencode(serialize($DataCerti))).'" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>';
				}
				?>
				<tr>
					<td class="text-center"><?php echo ++$i; ?></td>
					<td class="text-center"><?php echo $RgNo; ?></td>
					<td><?php echo $Course; ?></td>
					<td>
						<a href="StuConvoCertiApply.php?StuData=<?php echo $Link; ?>" target="_blank">
	            			<?php echo $Title; ?>
	            			<?php echo $PayBtn; ?>		
	            			<?php echo $PdfLink; ?>		
	            		</a>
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
