<?php
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AdmissionFeesReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
// Category array
$SqlCat = "SELECT CatId, CatName FROM `CtCatMaster` WHERE IsActive= 1";
$ResCat = fexecute($SqlCat);
while($RowCat = farray_fetch($ResCat))
{
	extract($RowCat);
	$ArrCatId[] = $CatId;
	$ArrCatName[$CatId] = $CatName;
}
// Admission scheam array 
$SqlSchm = "SELECT FeeSchmId, FeeSchmDesc FROM `AdmFeeSchmMaster` WHERE FeeSchmStat=1 AND EntryStat='E'";
$ResSchm = fexecute($SqlSchm);
while($RowSchm = farray_fetch($ResSchm))
{
	extract($RowSchm);
	$ArrSchId[] = $FeeSchmId;
	$ArrSchName[$FeeSchmId] = $FeeSchmDesc;
}
$Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdCode='AF' limit 1","CdCode");

// Branch Loop
$SqlBranch = "SELECT CfBrId FROM `branch` WHERE CfCoId='$sel_course' AND IsActive= 1 AND EntryStat = 1";
$ResBranch = fexecute($SqlBranch);
while($RowBranch = farray_fetch($ResBranch))
{
	extract($RowBranch);
	// Exam Loop
	$SqlExam = "SELECT EmId FROM `Exams` WHERE CfCoId='$sel_course' AND CfBrId='$CfBrId' AND EntryStat= 1";
	$ResExam = fexecute($SqlExam);
	while($RowExam = farray_fetch($ResExam))
	{
		extract($RowExam);
		// College Loop
		$SqlCollege = "SELECT * FROM `cocolleges` AS coclg JOIN Colleges AS clg ON coclg.CfCgId=clg.CgId WHERE SnNo='$sel_session' AND CfFcId LIKE '%$sel_faculty%' AND CfCoId='$sel_course' AND CfBrId='$CfBrId' AND clg.EntryStat=1 AND coclg.EntryStat= 1 limit 1";

		$ResCollege = fexecute($SqlCollege);
		while($RowCollege = farray_fetch($ResCollege))
		{
			extract($RowCollege);
			if($CollegeStatus!="")
		    {
		        $ExpldClgStat = array_filter(explode("|", $CollegeStatus));
		        $ColgStatus = $ExpldClgStat[1];
		        $ClgStatCondi = " and ClgStat='$ColgStatus'";
		    }
			$SessionSrNo = GetSnSrNo($sel_session);
			$EmSrNo = GetEmSrNo($EmId);
			// Schm Id of combination
			$GetSchemeId = get_val("SELECT FeeSchmId FROM `AdmFeeMaster` where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$CfBrId' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi","FeeSchmId");

			$FeesHeadSql = "SELECT * FROM `AdmFeeStructure` where FeeSchmId='$GetSchemeId' and AdmFeeStat='1' and EntryStat='E'";
			$ResFeesHead = fexecute($FeesHeadSql);
			unset($ArrHeadId);unset($ArrHeadName);
			while($RowFeesHead = farray_fetch($ResFeesHead))
			{
				extract($RowFeesHead);
			    $ArrHeadId[] = $AdmFeeHead; // Head Id
			}
			$ArrHeadId = array_unique($ArrHeadId);
			foreach ($ArrHeadId as $key => $value)
			{
				$ArrHeadName[] = get_val("SELECT HeadName from ExamFeesHead where HeadId='$value' and HeadStat='1' limit 1","HeadName");
			}
			$GetPaidStu = get_val("SELECT COUNT(StuAdmPayStuId) AS stu FROM StuAdmPaymentDetails WHERE StuAdmPaidStat='1' AND StuAdmPayStat='1' AND EntryStat='E' AND StuAdmPayModule='AF' AND StuAdmPaySnNo='$sel_session' AND StuAdmPaySnSrNo='$SessionSrNo' AND StuAdmPayCoId='$sel_course' AND StuAdmPayEmId='$EmId' AND StuAdmPayCgId='$CgId'","stu");
			if ($GetSchemeId!='' AND $GetPaidStu != '0')
			{
				// echo $GetPaidStu;
				// echo "<br> Em -- $EmId -- Sr -- $EmSrNo";
		    	?>
		    	<table border="1" style="width: 100%;border-collapse: collapse;">
					<tr>
						<td colspan="3"><b>Academic Year : </b><?php echo GetSnName($sel_session); ?></td>
						<td colspan="3"><b>Name of Examination : </b><?php echo GetExmName($ExmId); ?></td>
						<td colspan="3"><b>Faculty : </b><?php echo GetMasterName("Faculty",$sel_faculty); ?></td>
					</tr>
					<tr>
						<td colspan="3"><b>Course : </b><?php echo GetMasterName("Courses",$sel_course); ?></td>
						<td colspan="3"><b>Branch - Pattern : </b><?php echo GetMasterName("branch",$CfBrId); ?></td>
						<td colspan="3"><b>Exam : </b><?php echo GetMasterName("Exams",$EmId); ?></td>
					</tr>
					<tr>
						<td colspan="6"><b>College : </b><?php echo GetMasterName("Colleges",$CgId); ?></td>
					</tr>
				</table>
				<table border="1" style="border-collapse: collapse;">
					<caption style="text-align: left;"><h3><?php echo $ArrSchName[$GetSchemeId]; ?></h3></caption>
					<thead>
						<tr>
							<th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
				            <th style="text-align:left;vertical-align: middle;">Student Name</th>
				            <th>College Code</th>
				            <th>College Name</th>
				            <th>Faculty</th>
				            <th>Program/Course</th>
				            <th>Branch</th>
				            <th>Mobile </th>
				            <th>Email</th>
				            <th>Category</th>
				            <th>Total Fee </th>
				            <th>Transaction Date</th>
				            <th>Mode of transaction</th>
				            <th>Unique transaction ID </th>
				            <th>Payment Status</th>
							<?php foreach ($ArrHeadName as $HeadIndex => $HeadName){ ?><th colspan="2"><?php echo $HeadName; ?></th><?php } ?>
						</tr>
					</thead>
					<tbody>
						<?php
						// Get Fees Paid Students
						unset($ArrStuIds);
						$SqlPaidStu = "SELECT StuAdmPayStuId FROM StuAdmPaymentDetails WHERE StuAdmPaidStat='1' AND StuAdmPayStat='1' AND EntryStat='E' AND StuAdmPayModule='AF' AND StuAdmPaySnNo='$sel_session' AND StuAdmPaySnSrNo='$SessionSrNo' AND StuAdmPayCoId='$sel_course' AND StuAdmPayEmId='$EmId' AND StuAdmPayCgId='$CgId'";
						$ResPaidStu = fexecute($SqlPaidStu);
						$TotalStu = fnum_rows($ResPaidStu);
						while($RowPaidStu = farray_fetch($ResPaidStu))
						{
							extract($RowPaidStu); $ArrStuIds[] = $StuAdmPayStuId; 
						}
						//print_r($ArrStuIds);
						// If Fy then get data from tab tables els get data from admission table

						// Query to get late entry students count if count is not empty then data fetch from tab table
						$SqlChkLateEntry = get_val("SELECT COUNT(StuId) LateEntStu FROM TabStuAcademic WHERE StuId IN ( '" .implode($ArrStuIds, "', '"). "' )", "LateEntStu");
						if ($SqlChkLateEntry != '')
						{
							
							if ($EmSrNo == "1") 
					        {
					            $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId,addr.StuMobNo,addr.StuEmailId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId join TabStuAddress AS addr ON per.StuId = addr.StuId where per.StuId IN ( '" .implode($ArrStuIds, "', '"). "' )";
					        }
						}
						else
						{
					        if($EmSrNo != "1")
					        {
					            $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,adm.CfCoId,adm.CfBrId,adm.EmId,adm.CgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join CtAdmsnForm as adm ON per.StuRgNo = adm.RgNo where per.StuId IN ( '" .implode($ArrStuIds, "', '"). "' )";

					        }
				    	}
						$ResIcrStudDetails = fexecute($SqlIcrStudDetails);
						$StuCount=0;unset($VerticalSummation);
					    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
					    {
					        extract($RowIcrStudDetails);
					        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
					        // Parent Fees Table
					        $SqlAdmFeeParent = "SELECT StuAdmFeesId, StuAdmFeesDue FROM `StuAdmFeesParent` WHERE `StuAdmFeesStat` = 1 AND `EntryStat` = 'E' AND StuAdmFeesStuId='$StuId'";
					        $ResAdmFeeParent = fexecute($SqlAdmFeeParent);
						    while($RowAdmFeeParent = farray_fetch($ResAdmFeeParent))
						    {
					        	extract($RowAdmFeeParent);
					        	// Child fees loop
					        	$SqlAdmFeeChild = "SELECT StuAdmFeesId, StuAdmFeesHeadId, StuAdmFeesHeadType, StuAdmFeesHeadAmt FROM `StuAdmFeesChild` WHERE `StuAdmFeesHeadStat` = 1 AND `StuAdmFeesHeadPayStat` = 1 AND `EntryStat` = 'E' AND StuAdmFeesId='$StuAdmFeesId'";
							    $ResAdmFeeChild = fexecute($SqlAdmFeeChild);
							    unset($HeadAmtArr);
							    while($RowAdmFeeChild = farray_fetch($ResAdmFeeChild))
							    {
							        extract($RowAdmFeeChild);
							        $HeadIdArray = array_filter(explode('|', $StuAdmFeesHeadId));
							        $HeadAmtArray = array_filter(explode('|', $StuAdmFeesHeadAmt));
							        foreach ($HeadAmtArray as $Index => $HeadAmt)
							        {
							        	$HeadAmtArr[$HeadIdArray[$Index]] = array_sum(array_filter(explode('*', $HeadAmt)));
							        }
							        $SqlTranDetail = "SELECT PaymentDate, PaymentMode, PaymentTxnId, PaymentStat FROM `PaymentResponse` WHERE StuId='$StuId' AND Module='AF' AND SnNo='$sel_session' AND EmId='$EmId' AND CoId='$sel_course' AND PaymentStat='1'";
							        $ResTranDetail = fexecute($SqlTranDetail);
								    while($RowTranDetail = farray_fetch($ResTranDetail))
								    {
								    	extract($RowTranDetail);
								    }
							       	?>
								
							        <tr>
							            <td align="center"><?php echo ++$StuCount;?></td>
							            <td align="left"><?php echo $FullName;?></td>
							            <td><?php echo $CgCode; ?></td>
							            <td><?php echo GetMasterName("Colleges",$CgId); ?></td>
							            <td><?php echo GetMasterName("Faculty",$sel_faculty); ?></td>
							            <td><?php echo GetMasterName("Courses",$sel_course); ?></td>
							            <td><?php echo GetMasterName("branch",$CfBrId); ?></td>
							            <td><?php echo $StuMobNo; ?></td>
							            <td><?php echo $StuEmailId; ?></td>
							            <td><?php echo $ArrCatName[$StuConstiCate]; ?></td>
							            <td><?php echo $StuAdmFeesDue; ?></td>
							            <td><?php echo $PaymentDate; ?></td>
							            <td><?php echo $PaymentMode; ?></td>
							            <td><?php echo $PaymentTxnId; ?></td>
							            <td><?php if($PaymentStat == '1'){ echo 'SUCCESS'; }else{ echo 'FAIL'; } ?></td>
							            <?php
							            $TotalEachHeadAmnt="";$EachHeadAmnt="";
							            unset($ArrAmount);
							            foreach($ArrHeadId as $Key => $EachHeadId)
							            {
							                if(in_array($EachHeadId,$HeadIdArray))
							                {
							                    $EachHeadAmnt = $HeadAmtArr[$EachHeadId];
							                    ?>
							                    <td colspan="2" style="vertical-align: middle;text-align: center;">
							                    	<i class='fa fa-inr'></i><?php echo $EachHeadAmnt;?>
							                    </td>
							                	<?php
							                }
							                else
							                {
							                	$EachHeadAmnt='';
							                    ?>
							                    <td colspan="2" style="vertical-align: middle;text-align: center;">
							                    	<?php echo '-';?>
							                    </td>
							                	<?php
							                }
							            	$VerticalSummation[$EachHeadId] += $EachHeadAmnt;
							            }
							            ?>
							        </tr>
							        <?php
							    } // Child fees loop
						    } // Parent fees loop
					    }
					    // echo "<pre>";
					    // print_r($VerticalSummation);
					    // print_r($ArrHeadId);
							if ($TotalStu == 0)
							{
					        	$HeadCount = count($ArrHeadName)*2+15;
					    		?><script type="text/javascript"> $('#excel').prop('disabled',true);</script>
					    		<tr><td style="color: red;text-align: center;" colspan="<?php echo $HeadCount; ?>">No Record Found...!</td></tr><?php
					    	}
					    	else
					    	{ 
					    		?>
						        <tr>
						        	<td colspan="15" align="center"><b>Total: </b></td>
						        	<?php 
						        		foreach ($VerticalSummation as $Index => $VertiTotal)
						        		{
						        			?> 
						        			<td colspan="2" align="center">
						        				<?php  if ($VertiTotal != 0) { ?><i class='fa fa-inr'></i><?php } echo $VertiTotal; ?>
						        			</td> 
						        			<?php
						        		}
						        	?>
						        </tr>
					    		<?php
					    	}
		      			?>
		        	</tbody>
				</table>
			    <?php
			}// Get schm id close
		} // College Close
	} // Exam Close
} // Branch Close