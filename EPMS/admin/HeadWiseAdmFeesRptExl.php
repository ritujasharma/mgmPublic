<?php
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AdmissionFeesReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

$SessionSrNo = GetSnSrNo($sel_session);

$SqlCourseList = "SELECT CfCoId, CoCode, CoName FROM `Courses` WHERE CfFcId='$sel_faculty' AND CoStat=1 AND EntryStat = 1";
$ResCourseList = fexecute($SqlCourseList);
while($RowCourseList = farray_fetch($ResCourseList))
{
	extract($RowCourseList);
	$ArrCourseId[] = $CfCoId;
	$ArrCourseName[$CfCoId] = $CoName;
}
$SqlBranchList = "SELECT CfBrId, branch_code, branch_name FROM `branch` WHERE CfCoId IN ( '".implode($ArrCourseId, "', '" )."' ) AND IsActive = 1";
$ResBranchList = fexecute($SqlBranchList);
while($RowBranchList = farray_fetch($ResBranchList))
{
	extract($RowBranchList);
	$ArrBranchId[] = $CfBrId;
	$ArrBranchName[$CfBrId] = $branch_name;
}
$SqlExamList = "SELECT EmId, EmCode, EmName, EmLatEntry, CfBrId, CfCoId FROM `Exams` WHERE CfCoId IN ( '".implode($ArrCourseId, "', '" )."' ) AND CfBrId IN ( '".implode($ArrBranchId, "', '")."' ) AND EntryStat = 1";
$ResExamList = fexecute($SqlExamList);
while($RowExamList = farray_fetch($ResExamList))
{
	extract($RowExamList);
	$ArrExamId[] = $EmId;
	$ArrExamName[$EmId] = $EmName;
	$ArrExamLatEnt[$EmId] = $EmLatEntry;
	$ArrBrIndexExamId[$CfBrId][] = $EmId; // Get exams if that branch
}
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

$SqlCollege = "SELECT clg.CgId,clg.CgName,clg.CgCode,clg.CfCgStat,coclg.SnNo,coclg.CfCoId,coclg.CfBrId FROM `cocolleges` AS coclg JOIN Colleges AS clg ON coclg.CfCgId=clg.CgId WHERE SnNo='$sel_session' AND CfFcId LIKE '%$sel_faculty%' AND coclg.CfCoId IN ( '".implode($ArrCourseId, "', '" )."' ) AND CfBrId IN ( '".implode($ArrBranchId, "', '" )."' ) AND clg.EntryStat=1 AND coclg.EntryStat= 1";
$ResCollege = fexecute($SqlCollege);
while($RowCollege = farray_fetch($ResCollege))
{
	extract($RowCollege);
	$ArrClgNameClgId[$CgId] = $CgName;
	$ArrClgCodeClgId[$CgId] = $CgCode;
	if($CfCgStat!="")
    {
        $ExpldClgStat = array_filter(explode("|", $CfCgStat));
        $ColgStatus = $ExpldClgStat[1];
        $ClgStatCondi = " and ClgStat='$ColgStatus'";
    }
	foreach ($ArrBrIndexExamId[$CfBrId] as $Index => $ExamIds)
	{
		$SqlSchemeId = "SELECT FcId, CfCoId, CfBrId, EmId, FeeSchmId FROM `AdmFeeMaster` where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and EmId='$ExamIds' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi";
		$ResSchemeId = fexecute($SqlSchemeId);
		while($RowSchemeId = farray_fetch($ResSchemeId))
		{	
			extract($RowSchemeId);
			$ArrFcCoBrEm[$FcId.'|'.$CfCoId.'|'.$CfBrId.'|'.$EmId.'|'.$CgId] = $FeeSchmId;
		}
	}    
}
?>
<table border="1" style="width: 100%;border-collapse: collapse;">
	<tr>
		<td colspan="3"><b>Academic Year : </b><?php echo GetSnName($sel_session); ?></td>
		<td colspan="3"><b>Name of Examination : </b><?php echo GetExmName($ExmId); ?></td>
		<td colspan="3"><b>Faculty : </b><?php echo GetMasterName("Faculty",$sel_faculty); ?></td>
	</tr>
</table>
<?php
/*
0 --> Faculty
1 --> Course
2 --> Branch
3 --> Exam
4 --> College
*/
// Faculty/Course/Branch/Exam/College
foreach ($ArrFcCoBrEm as $CombiKey => $SchId)
{
	$Combination = explode('|', $CombiKey);
	$FeesHeadSql = "SELECT * FROM `AdmFeeStructure` where FeeSchmId='$SchId' and AdmFeeStat='1' and EntryStat='E'";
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
	$GetPaidStu = get_val("SELECT COUNT(StuAdmPayStuId) AS stu FROM StuAdmPaymentDetails WHERE StuAdmPaidStat='1' AND StuAdmPayStat='1' AND EntryStat='E' AND StuAdmPayModule='AF' AND StuAdmPaySnNo='$sel_session' AND StuAdmPaySnSrNo='$SessionSrNo' AND StuAdmPayCoId='$Combination[1]' AND StuAdmPayEmId='$Combination[3]' AND StuAdmPayCgId='$Combination[4]'","stu");

	if ($GetPaidStu != '0')
	{
    	?>
		<table border="1" style="border-collapse: collapse;">
			<caption style="text-align: left;"><h3><?php echo $ArrSchName[$SchId]; ?></h3></caption>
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
				$SqlPaidStu = "SELECT StuAdmPayStuId FROM StuAdmPaymentDetails WHERE StuAdmPaidStat='1' AND StuAdmPayStat='1' AND EntryStat='E' AND StuAdmPayModule='AF' AND StuAdmPaySnNo='$sel_session' AND StuAdmPaySnSrNo='$SessionSrNo' AND StuAdmPayCoId='$Combination[1]' AND StuAdmPayEmId='$Combination[3]' AND StuAdmPayCgId='$Combination[4]'";
				$ResPaidStu = fexecute($SqlPaidStu);
				$TotalStu = fnum_rows($ResPaidStu);
				while($RowPaidStu = farray_fetch($ResPaidStu))
				{
					extract($RowPaidStu); $ArrStuIds[] = $StuAdmPayStuId; 
				}
				$EmSrNo = GetEmSrNo($Combination[3]);
				if ($EmSrNo == "1" || $ArrExamLatEnt[$Combination[3]] == 'Y') 
		        {
		        	// if first year admission and lateral entry is allowed condition
		            $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId,addr.StuMobNo,addr.StuEmailId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId join TabStuAddress AS addr ON per.StuId = addr.StuId where per.StuId IN ( '" .implode($ArrStuIds, "', '"). "' )";
		        }
				elseif($EmSrNo != "1")
		        {
		            $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,adm.CfCoId,adm.CfBrId,adm.EmId,adm.CgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join CtAdmsnForm as adm ON per.StuRgNo = adm.RgNo where per.StuId IN ( '" .implode($ArrStuIds, "', '"). "' )";

		        }

	        	$ResIcrStudDetails = fexecute($SqlIcrStudDetails);
				$StuCount=0;unset($VerticalSummation);
			    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
			    {
			        extract($RowIcrStudDetails);
			        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
			        // Parent Fees Table
			        $SqlAdmFeeParent = "SELECT StuAdmFeesId, StuAdmFeesPaid FROM `StuAdmFeesParent` WHERE `StuAdmFeesStat` = 1 AND `EntryStat` = 'E' AND StuAdmFeesStuId='$StuId'";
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
					        $SqlTranDetail = "SELECT PaymentDate, PaymentMode, PaymentTxnId, PaymentStat FROM `PaymentResponse` WHERE StuId='$StuId' AND Module='AF' AND SnNo='$sel_session' AND EmId='$Combination[3]' AND CoId='$Combination[1]' AND PaymentStat='1'";
					        $ResTranDetail = fexecute($SqlTranDetail);
						    while($RowTranDetail = farray_fetch($ResTranDetail))
						    {
						    	extract($RowTranDetail);
						    }
					       	?>
						
					        <tr>
					            <td style="text-align: center;"><?php echo ++$StuCount;?></td>
					            <td><?php echo $FullName;?></td>
					            <td style="text-align: center;"><?php echo $ArrClgCodeClgId[$Combination[4]]; ?></td>
					            <td><?php echo $ArrClgNameClgId[$Combination[4]]; ?></td>
					            <td><?php echo GetMasterName("Faculty",$sel_faculty); ?></td>
					            <td><?php echo $ArrCourseName[$Combination[1]]; ?></td>
					            <td><?php echo $ArrBranchName[$Combination[2]]; ?></td>
					            <td style="text-align: center;"><?php echo $StuMobNo; ?></td>
					            <td><?php echo $StuEmailId; ?></td>
					            <td><?php echo $ArrCatName[$StuConstiCate]; ?></td>
					            <td style="text-align: center;"><?php echo $StuAdmFeesPaid; ?></td>
					            <td style="text-align: center;"><?php echo $PaymentDate; ?></td>
					            <td><?php echo $PaymentMode; ?></td>
					            <td style="text-align: center;" style="mso-number-format:'@';"><?php echo $PaymentTxnId; ?></td>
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
	}
}