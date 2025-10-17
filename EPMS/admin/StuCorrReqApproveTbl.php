<?php
//hbsu data base login : S7506261915 / 539B0K
//prn no  2019000211

session_start();
$login_id=$_SESSION['login_id'];
$CollegeId=$_SESSION['CgId'];
require_once("../shared/shared_files.php");
extract($_POST); 
// print_r($_SESSION);
$ChkCdCode = get_val("SELECT CdCode FROM codes WHERE CdType='CORR_REQ' AND CdId='$CorrReqMode'","CdCode");
if ($ChkCdCode == 'CHBR') 
{
	$DocPath = "../uploads/BranchChangeDoc/";
	// Approve/Reject/procced  code id
	$StatusCode = get_val("SELECT CdCode FROM codes WHERE CdType='BrChgAppr' AND CdId='$ApproveStatMode'","CdCode");
	if ($StatusCode == 'Procd') 
	{ 
		$procced = '1'; 
		$AppStatIn = " AND ApproveStat IN('IA')"; 
		$AppStatOther = " AND ApproveStat IN('OA')";
		$AppStatThis = " AND ApproveStat IN('A')";
	}
	else
	{ 
		$procced = '0';
		$AppStatIn = " AND ApproveStat IN('S')"; 
		$AppStatOther = " AND ApproveStat IN('S')"; 
		$AppStatThis = " AND ApproveStat IN('OA')";
	}
	?>

	
	<!-- In College Request Table -->
	<table id="myTable" class="table table-hover">
		<caption>Branch Change In College Request (Source -> Source) </caption>
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th>Student Name</th>	
				<th>Course</th>
				<th>Request From</th>
				<th>Request To</th>
				<th>Profile</th>
				<th>Document</th>
				<th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$SelBrRqst = "SELECT StuId,EsCoId,OldData,NewData,ReqChangeDoc,StuPRN,ReqMode FROM CorrectionRequest WHERE StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' $AppStatIn AND OldData LIKE '%$CollegeId%'";
				$ResBrRqst = fexecute($SelBrRqst);
				$cnt = 0;
				while ($RowBrRqst = farray_fetch($ResBrRqst)) 
				{
					extract($RowBrRqst);

					$SqlStuDetail = "SELECT CONCAT(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) AS StudentName, StuUniqId FROM TabStuPersonal WHERE StuSnNo='$sel_session' AND StuStat='1' AND StuId='$StuId' LIMIT 1";
					$ResStuDetail = fexecute($SqlStuDetail);
					$IsExistStuDetail = fnum_rows($ResStuDetail);

					if (empty($IsExistStuDetail)) 
					{
						$SqlStuDetail = "SELECT CONCAT(Name,' ',Father,' ',CfLastName) AS StudentName, FormNo, uniq_id AS StuUniqId from icrregnforms where StuId = '$StuId' LIMIT 1";
						$ResStuDetail = fexecute($SqlStuDetail);
					}
					while ($RowStuDetail = farray_fetch($ResStuDetail)) 
					{
						extract($RowStuDetail);
					}
					$Course =  GetMasterName('Courses',$EsCoId);
					$StuOldDataa = array_filter(explode('|', $OldData));
					$Branch = GetMasterName('branch',$StuOldDataa[1]);
					$Exam = GetMasterName('Exams',$StuOldDataa[2]);
					$College = GetMasterName('Colleges',$StuOldDataa[3]);

					$StuNewData = array_filter(explode('|', $NewData));
					$BranchNew = GetMasterName('branch',$StuNewData[1]);
					$ExamNew = GetMasterName('Exams',$StuNewData[2]);
					$CollegeNew = GetMasterName('Colleges',$StuNewData[3]);

					// When college finally approves student after change request and payment
					if ($procced == '1')
					{
						$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$sel_session' and CgId='$StuNewData[3]' and CoId='$EsCoId' and EmId='$StuNewData[2]' and StuId='$StuId' and PaymentStat='1'","PaymentStat");
						if ($PayStatus == 0 || empty($PayStatus)) { continue; }
					}
					else
					{
						if ($StuOldDataa[3] != $StuNewData[3]) { continue; }
					}
					?>
					<tr>
						<td style="text-align: center;"><?php echo ++$cnt; ?></td>
						<td><?php echo $StudentName; ?></td>
						<td><?php echo $Course; ?></td>

						<td>
							<?php echo '<b>College:</b> '.$College; ?><br>
							<?php echo '<b>Branch:</b> '.$Branch; ?><br>
							<?php echo '<b>Exam:</b> '.$Exam; ?>
						</td>
						<td>
							<?php echo '<b>College:</b> '.$CollegeNew; ?><br>
							<?php echo '<b>Branch:</b> '.$BranchNew; ?><br>
							<?php echo '<b>Exam:</b> '.$ExamNew; ?>
						</td>
						<td> 
							<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<?php echo base64_encode($StuUniqId); ?>&DD=<?php echo base64_encode($StuId); ?>" title="View Profile" target='_BLANK'>
							View Profile</a>
						</td>
						<td  style="text-align: center;">
							<a href="<?php echo $DocPath.$ReqChangeDoc; ?>" target="_blank">
                                <i class="fa fa-file" aria-hidden="true" style="color: grey;"></i>
                            </a>
                        </td>
						<td style="text-align: center;">
							<?php if ($procced != '1') { ?>
							<select name="StuApprRejIn[]" id="StuApprRejIn_<?php echo $StuId; ?>" class='ApprReject'>
								<option value="">Select</option>
								<option value="IA">Approve</option>
								<option value="-1">Reject</option>
							</select>
							<?php }else{ ?>
								<select name="StuApprRejIn[]" id="StuApprRejIn_<?php echo $StuId; ?>" class='ApprReject'>
									<option value="">Select</option>
									<option value="7">Procced</option>
								</select>
							<?php } ?>
							<input type="hidden" name="studentListIn[]" id="studentListIn<?php echo $StuId; ?>" value="<?php echo $StuId; ?>">
							<input type="hidden" name="studentListDataIn[]" id="studentListDataIn<?php echo $StuId; ?>" value="<?php echo $NewData; ?>">
							<input type="hidden" name="ArrStuBcReqDataIn[]" id="ArrStuBcReqDataIn<?php echo $StuId; ?>" value="<?php echo $OldData.'_'.$StuPRN.'_'.$ReqMode; ?>">
						</td>
					</tr>
					<?php
				}

				if ($cnt == 0)
				{
					?>
					<tr><td style="color: red;text-align: center;" colspan="8">No Record Found...!</td></tr>
					<?php
				}
			?>
		</tbody>
	</table>
	<!-- In College Request Table -->

	<!-- Other College Request Table -->
	<table id="myTable" class="table table-hover">
		<caption>Branch Change To Other College Request (Source -> Destination)</caption>
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th>Student Name</th>	
				<th>Course</th>
				<th>Request From</th>	
				<th>Tequest To</th>
				<th>Profile</th>
				<th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$SelBrRqst = "SELECT StuId,EsCoId,OldData,NewData,ReqMode FROM CorrectionRequest WHERE StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' $AppStatOther AND OldData LIKE '%$CollegeId%'";
				$ResBrRqst = fexecute($SelBrRqst);
				$cnt = 0;
				while ($RowBrRqst = farray_fetch($ResBrRqst)) 
				{
					extract($RowBrRqst);
					$SqlStuDetail = "SELECT CONCAT(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) AS StudentName, StuUniqId FROM TabStuPersonal WHERE StuSnNo='$sel_session' AND StuStat='1' AND StuId='$StuId' LIMIT 1";
					$ResStuDetail = fexecute($SqlStuDetail);
					$IsExistStuDetail = fnum_rows($ResStuDetail);

					if (empty($IsExistStuDetail)) 
					{
						$SqlStuDetail = "SELECT CONCAT(Name,' ',Father,' ',CfLastName) AS StudentName, FormNo, uniq_id AS StuUniqId from icrregnforms where StuId = '$StuId' LIMIT 1";
						$ResStuDetail = fexecute($SqlStuDetail);
					}
					while ($RowStuDetail = farray_fetch($ResStuDetail)) 
					{
						extract($RowStuDetail);
					}
					$Course =  GetMasterName('Courses',$EsCoId);
					$StuNewData = array_filter(explode('|', $NewData));
					$Branch = GetMasterName('branch',$StuNewData[1]);
					$Exam = GetMasterName('Exams',$StuNewData[2]);
					$College = GetMasterName('Colleges',$StuNewData[3]);

					$StuOldDataa = array_filter(explode('|', $OldData));
					$BranchOld = GetMasterName('branch',$StuOldDataa[1]);
					$ExamOld = GetMasterName('Exams',$StuOldDataa[2]);
					$CollegeOld = GetMasterName('Colleges',$StuOldDataa[3]);

					// When college finally approves student after change request payment
					if ($procced == '1')
					{
						$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$sel_session' and CgId='$StuNewData[3]' and CoId='$EsCoId' and EmId='$StuNewData[2]' and StuId='$StuId' and PaymentStat='1'","PaymentStat");
						if ($PayStatus == 0 || empty($PayStatus)) { continue; }
						
					}
					else
					{
						if ($StuOldDataa[3] == $StuNewData[3]) { continue; }
					}
					?>
					<tr>
						<td style="text-align: center;"><?php echo ++$cnt; ?></td>
						<td><?php echo $StudentName; ?></td>
						<td><?php echo $Course; ?></td>
						<td>
							<?php echo '<b>College:</b> '.$CollegeOld; ?><br>
							<?php echo '<b>Branch:</b> '.$BranchOld; ?><br>
							<?php echo '<b>Exam:</b> '.$ExamOld; ?>
						</td>
						<td>
							<?php echo '<b>College:</b> '.$College; ?><br>
							<?php echo '<b>Branch:</b> '.$Branch; ?><br>
							<?php echo '<b>Exam:</b> '.$Exam; ?>
						</td>
						<td> 
							<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<?php echo base64_encode($StuUniqId); ?>&DD=<?php echo base64_encode($StuId); ?>" title="View Profile" target='_BLANK'>
							View Profile</a>
						</td>
						<td style="text-align: center;">
							<?php if ($procced != '1') { ?>
							<select name="StuApprRejOther[]" id="StuApprRejOther_<?php echo $StuId; ?>" class='ApprReject'>
								<option value="">Select</option>
								<option value="OA">Approve</option>
								<option value="-2">Reject</option>
							</select>
							<?php }else{ ?>
								<select name="StuApprRejOther[]" id="StuApprRejOther_<?php echo $StuId; ?>" class='ApprReject'>
									<option value="">Select</option>
									<option value="8">Procced</option>
								</select>
							<?php } ?>
							
							<input type="hidden" name="studentListOther[]" id="studentListOther<?php echo $StuId; ?>" value="<?php echo $StuId; ?>">
							<!-- <input type="hidden" name="studentListDataOther[]" id="studentListDataOther<?php echo $StuId; ?>" value="<?php echo $NewData; ?>"> -->
						</td>
					</tr>
					<?php
				}

				if ($cnt == 0)
				{
					?>
					<tr><td style="color: red;text-align: center;" colspan="8">No Record Found...!</td></tr>
					<?php
				}
			?>
		</tbody>
	</table>
	<!-- Other College Request Table -->

	<!-- Other College student to this clg admission Request Table -->
	<table id="myTable" class="table table-hover">
		<caption>Branch Change From Other College Request (Destination <- Source)</caption>
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th>Student Name</th>	
				<th>Course</th>
				<th>Request From</th>	
				<th>Tequest To</th>
				<th>Profile</th>
				<th style="text-align: center;">Action</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$SelBrRqst = "SELECT StuId,EsCoId,OldData,NewData,StuPRN,ReqMode FROM CorrectionRequest WHERE StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' $AppStatThis AND NewData LIKE '%$CollegeId%'";
				$ResBrRqst = fexecute($SelBrRqst);
				$cnt = 0;
				while ($RowBrRqst = farray_fetch($ResBrRqst)) 
				{
					extract($RowBrRqst);
					$SqlStuDetail = "SELECT CONCAT(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) AS StudentName, StuUniqId FROM TabStuPersonal WHERE StuSnNo='$sel_session' AND StuStat='1' AND StuId='$StuId' LIMIT 1";
					$ResStuDetail = fexecute($SqlStuDetail);
					$IsExistStuDetail = fnum_rows($ResStuDetail);

					if (empty($IsExistStuDetail)) 
					{
						$SqlStuDetail = "SELECT CONCAT(Name,' ',Father,' ',CfLastName) AS StudentName, FormNo, uniq_id AS StuUniqId from icrregnforms where StuId = '$StuId' LIMIT 1";
						$ResStuDetail = fexecute($SqlStuDetail);
					}
					while ($RowStuDetail = farray_fetch($ResStuDetail)) 
					{
						extract($RowStuDetail);
					}
					$Course =  GetMasterName('Courses',$EsCoId);
					$StuNewData = array_filter(explode('|', $NewData));
					$Branch = GetMasterName('branch',$StuNewData[1]);
					$Exam = GetMasterName('Exams',$StuNewData[2]);
					$College = GetMasterName('Colleges',$StuNewData[3]);

					$StuOldDataa = array_filter(explode('|', $OldData));
					$BranchOld = GetMasterName('branch',$StuOldDataa[1]);
					$ExamOld = GetMasterName('Exams',$StuOldDataa[2]);
					$CollegeOld = GetMasterName('Colleges',$StuOldDataa[3]);

					// When college finally approves student after change request and after payment
					$ShowMesg = '';
					if ($procced == '1')
					{
						$PayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$sel_session' and CgId='$StuNewData[3]' and CoId='$EsCoId' and EmId='$StuNewData[2]' and StuId='$StuId' and PaymentStat='1'","PaymentStat");
						if ($PayStatus == 0 || empty($PayStatus)) 
						{ 
							// continue;
							$ShowMesg = "Payment Pending";
						}
					}
					else
					{
						if ($StuOldDataa[3] == $StuNewData[3]) { continue; }
					}
					?>
					<tr>
						<td style="text-align: center;"><?php echo ++$cnt; ?></td>
						<td><?php echo $StudentName; ?></td>
						<td><?php echo $Course; ?></td>
						<td>
							<?php echo '<b>College:</b> '.$CollegeOld; ?><br>
							<?php echo '<b>Branch:</b> '.$BranchOld; ?><br>
							<?php echo '<b>Exam:</b> '.$ExamOld; ?>
						</td>
						<td>
							<?php echo '<b>College:</b> '.$College; ?><br>
							<?php echo '<b>Branch:</b> '.$Branch; ?><br>
							<?php echo '<b>Exam:</b> '.$Exam; ?>
						</td>
						<td> 
							<a style="color:green; text-decoration:none;" href="TabStudRegForm.php?A=<?php echo base64_encode($StuUniqId); ?>&DD=<?php echo base64_encode($StuId); ?>" title="View Profile" target='_BLANK'>
							View Profile</a>
						</td>
						<td style="text-align: center;">
							<?php
							if ($ShowMesg!='') 
							{
								echo "<p style='color:red;'>".$ShowMesg."</p>";
							}
							elseif ($procced != '1') { ?>
							<select name="StuApprRej[]" id="StuApprRej_<?php echo $StuId; ?>" class='ApprReject'>
								<option value="">Select</option>
								<option value="A">Approve</option>
								<option value="-3">Reject</option>
							</select>
							<?php }else{ ?>
								<select name="StuApprRej[]" id="StuApprRej_<?php echo $StuId; ?>" class='ApprReject'>
									<option value="">Select</option>
									<option value="9">Procced</option>
								</select>
							<?php } ?>
							<input type="hidden" name="studentList[]" id="studentList<?php echo $StuId; ?>" value="<?php echo $StuId; ?>">
							<input type="hidden" name="studentListData[]" id="studentListData<?php echo $StuId; ?>" value="<?php echo $NewData; ?>">
							<input type="hidden" name="ArrStuBcReqData[]" id="ArrStuBcReqData<?php echo $StuId; ?>" value="<?php echo $OldData.'_'.$StuPRN.'_'.$ReqMode; ?>">
						</td>
					</tr>
					<?php
				}

				if ($cnt == 0)
				{
					?>
					<tr><td style="color: red;text-align: center;" colspan="8">No Record Found...!</td></tr>
					<?php
				}
			?>
		</tbody>
	</table>
	<!-- Other College student to this clg admission Request Table -->
	<?php
}
else
{
	?>
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align: center;">Sr.No.</th>
				<th>Student Name</th>	
				<th>PRNo</th>	
				<th>College Name</th>
				<th>Faculty</th>
				<th>Course</th>
				<th>Branch</th>
				<?php  if ($ApproveStatMode == 2 || $ApproveStatMode == 3) { ?>
					<th style="text-align: center;">Action</th>
				<?php } ?>
			</tr>
		</thead>
		<tbody>
			<?php 
			$Count=0;
			$WrkFlwId=get_val("select WrkFlwId from CtWrkFlwMaster where WrkFlwName='Approval For Profile Correction' limit 1","WrkFlwId");
			$SqlWrkFlwData="SELECT WrkFlwPId,WrkFlwOrder,WrkFlwStatus,WrkFlwRole From CtWrkFlwProcess where WrkFlwId='$WrkFlwId'";
			$ResWrkFlwData=fexecute($SqlWrkFlwData);
			while ($DataWrkFlwData=farray_fetch($ResWrkFlwData))
			{
				extract($DataWrkFlwData);
				$ArrWrkFlwPId[]=$WrkFlwPId;
				$ArrWrkFlwOrder[]=$WrkFlwOrder;
				$ArrWrkFlwStatus[]=$WrkFlwStatus;
				$ArrWrkFlwRole[]=$WrkFlwRole;
			}
			$UsrRoleId=$_SESSION['UsrRoleId'];
			$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
			foreach ($ArrWrkFlwRole as $key => $value) {
				$value."|".$UsrRoleAutoId;
				if ($value == $UsrRoleAutoId) {
					if ($ApproveStatMode == 1) {
						$SqlReqData="select * From CorrectionRequest where StuSnNo='$sel_session' and ReqType='$CorrReqMode' and PayStatus='Y' and (ApproveStat>'$ArrWrkFlwPId[$key]' or ApproveStat='A') and RejectRemark='-11' ";
					}
					elseif ($ApproveStatMode == 2) {
						$SqlReqData="select * From CorrectionRequest where StuSnNo='$sel_session' and ReqType='$CorrReqMode' and PayStatus='Y' and ApproveStat='$ArrWrkFlwPId[$key]' and RejectRemark='-11'";
					}
					elseif ($ApproveStatMode == 3) {
						$SqlReqData="select * From CorrectionRequest where StuSnNo='$sel_session' and ReqType='$CorrReqMode' and PayStatus='Y' and RejectRemark!='-11' ";
					}
					elseif ($ApproveStatMode == 4) {
						$SqlReqData="select * From CorrectionRequest where StuSnNo='$sel_session' and ReqType='$CorrReqMode' and ApproveStat<'$ArrWrkFlwPId[$key]'";
					}
				}
			}

			if ($CollegeId != '') {
				$conditionNew = " and acad.StuAcadCgId='$CollegeId'";
			}else{
				$conditionNew = '';
			}

			$ResReqData=fexecute($SqlReqData);
			while ($DataReqData=farray_fetch($ResReqData))
			{
				extract($DataReqData);
				if($StuPRN == ''){
					$condition = "per.StuEnrollNo='$StuEnrollNo' ";
				}else{
					$condition = " (per.StuEnrollNo='$StuEnrollNo' or per.StuRgNo ='$StuPRN')";
				}
				$CrrReqStuId = $StuId;
				$CrrReqStuPrn=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
				$SqlName="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadCgId from TabStuPersonal as per join TabStuAcademic as acad ON per.StuId = acad.StuId where $condition and acad.StuId='$CrrReqStuId' and per.StuStat='1' and acad.StuAcadCoId='$EsCoId' $conditionNew";// and acad.StuAcadEmId='$EsEmId' and acad.StuAcadBrId='$EsBrId'
				$ResName=fexecute($SqlName);
				while ($DataName=farray_fetch($ResName))
				{
					extract($DataName);
					$FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
					if ($CollegeId == '') {
						$ClgName=GetMasterName("Colleges",$StuAcadCgId);
					}else{
						$ClgName=GetMasterName("Colleges",$CollegeId);
					}
					$FacName=GetMasterName("Faculty",$StuAcadFacId);
					$CoName=GetMasterName("Courses",$StuAcadCoId);
					$BrName=GetMasterName("branch",$StuAcadBrId);

					$GetProfileChangePage=get_val("select CdSpFlag from codes where CdId='$CorrReqMode' and CdType='CORR_REQ' limit 1","CdSpFlag");
					?>
					<tr>
						<td style="text-align: center;"><?php echo ++$Count;?></td>
						<td><?php echo $FullName ?> </td>
						<td><?php echo $StuPRN; ?></td>
						<td><?php echo $ClgName ?> </td>
						<td><?php echo $FacName ?> </td>
						<td><?php echo $CoName ?> </td>
						<td><?php echo $BrName ?> </td>
						<?php  if ($ApproveStatMode == 2) { ?>
							<td style="text-align: center;"><a href="<?php echo $GetProfileChangePage; ?>?SID=<?php echo base64_encode($StuId);?>&RTY=<?php echo base64_encode($CorrReqMode);?>&RQI=<?php echo base64_encode($ReqId);?>&AMD=<?php echo base64_encode('Approve');?>">View</a></td>
						<?php  } ?>
						<?php  if ($ApproveStatMode == 3) { ?>
							<td style="text-align: center;"><a href="<?php echo $GetProfileChangePage; ?>?SID=<?php echo base64_encode($StuId);?>&RTY=<?php echo base64_encode($CorrReqMode);?>&RQI=<?php echo base64_encode($ReqId);?>&RJM=<?php echo base64_encode('Reject');?>">View</a></td>
						<?php  } ?>
					</tr>			
					<?php
				}
			}
			if ($Count == 0) {
				?>
				<tr>
					<td colspan="7" style="color: red; text-align: center;">No Record Found...!</td>
				</tr>
				<?php 
			}
			?>
		</tbody>
	</table>
	<?php 
} 
?>