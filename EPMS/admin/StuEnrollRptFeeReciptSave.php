<!-- StuEnrollRptFeeReciptSave.php -->

<?php 
require_once("../shared/shared_files.php");

$SqlModule = "SELECT CdDesc, CdCode FROM `codes` WHERE `CdType` = 'FormType'";
$ResModule=fexecute($SqlModule);
while($GetModule=farray_fetch($ResModule))
{
	extract($GetModule);
	$ArrModuleName[$CdCode] = $CdDesc;
}
$SqlStuCat = "SELECT CdDesc, CdCode FROM `codes` WHERE `CdType` = 'StudType'";
$ResStuCat=fexecute($SqlStuCat);
while($GetStuCat=farray_fetch($ResStuCat))
{
	extract($GetStuCat);
	$ArrStuCat[$CdCode] = $CdDesc;
}
extract($_POST);
$SpclValue = $_REQUEST['spcl_value'];
if($SpclValue=="ShowStudList")
{
	if ($mobile == '' && $email == '') 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Mobile/App Id/Email/Track Id...!', 'Red', 'close','','',''); exit();
	}
		$SqlCatList = "SELECT CatCode,CatId FROM CtCatMaster WHERE IsActive = 1";
		$ResCatList=fexecute($SqlCatList);
		$Count=0;
		while($GetCatList=farray_fetch($ResCatList))
		{
			extract($GetCatList);
			$ArrCatName[$CatId] = $CatCode;
		}

	    // Look for email/mobile
		$StuId = get_val("SELECT StuId FROM TabStuAddress WHERE StuMobNo != '' AND StuEmailId != '' AND ( StuMobNo='$mobile' OR StuEmailId='$email' )","StuId");
		// look for app id
	    if ($StuId=='') 
	    {
	    	$StuId = get_val("SELECT StuId FROM TabStuPersonal WHERE StuAppNo != '' AND StuAppNo='$mobile'","StuId");
		}
		// look for PaymentTxnId == Track Id
		if ($StuId=='') 
		{
	    	$StuId = get_val("SELECT StuId from PaymentResponse where PaymentStat='1' and PaymentTxnId='$email' and PaymentTxnId != ''","StuId");
		}

	    if ($StuId != '') 
	    {
	    	$SqlPersonal = "SELECT StuUniqId, StuGender, StuRgNo, StuEnrollNo, StuSnNo, CONCAT(StuFirstNameEng,' ', StuMidNameEng,' ', StuLastNameEng) AS StudentName FROM TabStuPersonal WHERE StuId=$StuId LIMIT 1";
	    	$ResPersonal=fexecute($SqlPersonal);
	        $GetPersonal=farray_fetch($ResPersonal); extract($GetPersonal);

	        $SqlAddr = "SELECT StuEmailId,StuMobNo FROM TabStuAddress WHERE StuId=$StuId LIMIT 1";
	        $ResAddr=fexecute($SqlAddr);
	        $GetAddr=farray_fetch($ResAddr); extract($GetAddr);

	        $SqlAcad = "SELECT StuAcadFacId,StuAcadCoLvl,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCgId FROM TabStuAcademic WHERE StuId=$StuId LIMIT 1";
	        $ResAcad=fexecute($SqlAcad);
	        $GetAcad=farray_fetch($ResAcad); extract($GetAcad);

	        $SqlCat = get_val("SELECT StuConstiCate FROM TabStuReservation WHERE StuId='$StuId'","StuConstiCate");
	    }
	    else
	    {
	    	?> 
	    	<p style="color: red;text-align: center;">No Data Found...!</p> 
	    	<?php
	    	exit;
	    }

	    $SessionName = GetSnName($StuSnNo);
		$FacultyName = GetMasterName("Faculty",$StuAcadFacId);
		$CourseLevelName = GetMasterName("CtCourseLevel",$StuAcadCoLvl);
		$CourseName = GetMasterName("Courses",$StuAcadCoId);
		$BranchName = GetMasterName("branch",$StuAcadBrId);
		$ExamName = GetMasterName("Exams",$StuAcadEmId);
		$CollegeName = GetMasterName("Colleges",$StuAcadCgId);
	
		$CfIsProv=get_val("SELECT CfIsProv FROM icrregnforms WHERE RgNo='$StuRgNo' AND CfCoId='$StuAcadCoId' LIMIT 1","CfIsProv");
		$PROV_PRN_IDENTIFIER='';
		if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
		?>
		<!-- Academic Data -->
		<table class="table table-hover">
			<caption>Academic Detail <?php //echo $StuId; ?></caption>
			<tbody>
				<tr>
		    		<th colspan="5"><b>Academic Year:</b> <?php echo $SessionName;?></th>
		            <th colspan="4"><b>Faculty:</b> <?php echo $FacultyName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="5"><b>Course Level:</b> <?php echo $CourseLevelName;?></th>
		            <th colspan="4"><b><?php echo COURSE_CAPTION; ?>:</b> <?php echo $CourseName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="5"><b>Branch - Pattern:</b> <?php echo $BranchName;?></th>
		            <th colspan="4"><b>Exam:</b> <?php echo $ExamName;?></th>
		    	</tr>
		    	<tr>
		            <th colspan="9"><b>College:</b> <?php echo $CollegeName;?></th>
		    	</tr>
			</tbody>
		</table>
		<!-- Academic Data -->

		<!-- Personal Data -->
		<table id="myTable" class="table table-hover" width="100%">
			<caption>Personal Detail</caption>
		    <thead>
		        <tr>
		            <th class="text-center">Sr. No.</th>
		            <th class="text-center">PR No.</th>
		            <th class="text-center">Eligibility No.</th>
		            <th class="text-left">Student Name</th>
		            <th class="text-center">Mobile No.</th>
		            <th class="text-left">Email Id</th>
		            <th class="text-left">Category</th>
		        </tr>
			</thead>
		    <tbody>
				<tr>
					<td class="text-center"><? echo ++$Count; ?></td>
					<td class="text-center"><? echo $PROV_PRN_IDENTIFIER.$StuRgNo; ?></td>
					<td class="text-center"><? echo $PROV_PRN_IDENTIFIER.$StuEnrollNo; ?></td>
					<td><? echo $StudentName; ?></td>
					<td class="text-center"><? echo $StuMobNo; ?></td>
					<td><? echo $StuEmailId; ?></td>
					<td><? echo $ArrCatName[$SqlCat]; ?></td>
					<?php } ?>
				</tr>
		    </tbody>
		</table>
		<!-- Personal data -->

		<!-- Admission Form -->
		<table class="table table-bordered">
			<caption><?php echo $ArrModuleName['AF']; ?></caption>
			<thead>
				<th class="text-center">Sr.No.</th>
				<th class="text-center">Fees</th>
				<th class="text-center">Fees Receipt</th>
			</thead>
			<tbody>
				<tr>
					<td width="20%" class="text-center">1</td>
					<td class="text-center" width="20%">
						<i class='fa fa-inr'></i>
						<?php
							$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$StuSnNo' and CoId='$StuAcadCoId' and EmId='$StuAcadEmId' and StuId='$StuId' LIMIT 1";
							echo $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
							if ($StudPaidFees=="") { echo $StudPaidFees = "0"; }
						?>
					</td>
					<?php if ($StudPaidFees != '' && $StudPaidFees != 0) { ?>
					<td class="text-center" width="60%">
						<a target="_BLANK" href="stu_FeeRecieptPdf.php?A=<?echo base64_encode($StuUniqId)?>&S=<?echo base64_encode($sel_session)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($StuId);?>&G=<?echo base64_encode($StuAcadCgId);?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
					<?php } ?>
				</tr>
			</tbody>
		</table>
		<!-- Admission Form -->

		<!-- Exam Forms -->
		<table class="table table-bordered">
			<thead>
				<th class="text-center">Sr.No.</th>
				<th>Student Type</th>
				<th>Academic Year</th>
				<th>Examination</th>
				<th>Exam</th>
				<th class="text-center">Exam Fees</th>
				<th class="text-center">Exam Fees Receipt</th>
			</thead>
			<tbody>
				<?php
				$StudPaidFeesSql = "SELECT * from PaymentResponse  where PaymentStat='1' and StuId='$StuId' and CoId='$StuAcadCoId' AND Module='EF'";
				$ResStudPaidFees=fexecute($StudPaidFeesSql);
		       	while($GetStudPaidFees=farray_fetch($ResStudPaidFees))
				{
					extract($GetStudPaidFees);
					$SqlElgId = get_val("SELECT ElgId FROM CtStuWrkFlwElgMaster WHERE WrkFlwId = 3 AND RgNo = '$RgNo' AND SnNo = '$SnNo' AND ExmId = '$ExmId' AND EmId = '$EmId' AND AfId = '$AfId' and ElgStat='1'","ElgId");
					$ArrPaymentData[] = array('PayId' => $PaymentId, 'stucat' => $StuCate, 'session'=> $SnNo, 'examination' => $ExmId, 'exam' => $EmId, 'feesamount' => $PaymentAmnt, 'elgid' => $SqlElgId);
				}
				// echo "<pre>"; print_r($ArrPaymentData); echo "</pre>";
				$cnt = 0;
				foreach ($ArrPaymentData as $PayIndex => $SinglePayData) 
				{
					?>
					<tr>
						<td class="text-center"><?php echo ++$cnt; ?></td>
						<td><?php echo $ArrStuCat[$SinglePayData['stucat']]; ?></td>
						<td><?php echo GetSnName($SinglePayData['session']); ?></td>
						<td><?php echo GetExmName($SinglePayData['examination']); ?></td>
						<td><?php echo GetMasterName("Exams",$SinglePayData['exam']); ?></td>
						<td class="text-center"><?php echo $SinglePayData['feesamount']; ?></td>
						<td class="text-center">
							<a href="ExamFormReceipt.php?A=<?php echo base64_encode($SinglePayData['elgid']);?>&B=<?php echo base64_encode($SinglePayData['PayId']);?>" target="_blank" style="color:green; text-decoration:none;" title="View Form"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
						</td>
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>
		<!-- Exam forms -->