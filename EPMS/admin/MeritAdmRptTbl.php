<style>
	table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:16px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:15px;
		padding:2px !important;
		padding-left:05px !important;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
if ($AdmModeId == '') {
	$AdmModeId = '5';
}
if ($sel_session == '') {
	$sel_session ='2';
}
?>
<table id="myTable" class="table table-hover" style="width: 100%; ">
	<thead>
		<tr>
			<th>Sn No.</th>
			<th>Course Name</th>
			<th>College Name</th>
			<th style="text-align:center">Count (Eligible to admit)</th>
			<th style="text-align:center">Count (Paid Student)</th>
			<th style="text-align:center">Count(Admitted) </th>
		</tr>
	</thead>
	<tbody>
		<?
		$count=0;
		$SqlFetch="SELECT PrefAdmCoId,PrefAdmCgId, PrefAdmBrId FROM `AdmModePref` where PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefSnNo='$sel_session' and PrefAdmCgId!='2' and PrefAdmStat='1' and EntryStat='E'";
		$ResFetch=fexecute($SqlFetch);
		while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
			$CourseName=get_val("select CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
            $CollegeName=get_val("select CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");

            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$PrefAdmBrId' and CfCoId='$PrefAdmCoId' and EntryStat='1' and EmSrNo='1' limit 1","EmId");

            $PaymentSql="select StuId from PaymentResponse as r join StuAdmPaymentDetails as d on StuId=StuAdmPayStuId and SnNo=StuAdmPaySnNo and EmId=StuAdmPayEmId  and PaymentId=StuAdmPayResId where PaymentStat='1' and r.Module='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$PrefAdmCgId' and SnNo='$sel_session' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            $ResPayment=fexecute($PaymentSql); unset($ArrForPaidStudents);
            while($GetPayment=farray_fetch($ResPayment))
            {
                extract($GetPayment);
                $ArrForPaidStudents[]=$StuId;
            }
           
             $SqlForCount="SELECT StuPrefAllotStat ,StudReqStuId FROM 
            
            `PreAdmStudRequest` as r join PreAdmStudPref as p join TabStuQualification as q join CtCourseLevel as l 
            
             on p.StudPreStudId=r.StudReqStuId and p.StudPrefUniqId=r.StudReqUniqId and r.StudReqAdmMode=p.StudPrefAdmMode and r.StudReqAdmModeId=p.StudPrefAdmModeId  and r.StudReqUniqId=q.StuUniqId and  r.StudReqStuId=q.StuId and q.StuQualLvl=l.LevelId $OnCondition 
              
              where r.StudReqSnNo='$sel_session' and p.StudPrefSnNo='$sel_session' and r.StudReqStat='1' and StudPrefStat='1' and r.StudReqAdmMode='2' and q.StuStat='1'  and StudReqAdmModeId='$AdmModeId'  $WhereCondiForCount  and StuQualName in (SELECT distinct ElgCoPId FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$PrefAdmCoId' and AdmBrId='$PrefAdmBrId' and AdmEmSrNo='1' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1')  and StuQualClg='$PrefAdmCgId' and  StudPrefCgId='$PrefAdmCgId'  and  StudPrefBrId='$PrefAdmBrId' and  StudPrefCoId='$PrefAdmCoId'";
            $ResSqlForCount=fexecute($SqlForCount);
            $RejectedCount=0; $AdmittedCount=0;$EligibleToAdmCount=0;$PaidStuCount=0;
            while($DataForCount=farray_fetch($ResSqlForCount))
            {
                extract($DataForCount);
                if($StuPrefAllotStat=='1') {   $AdmittedCount++; }
                elseif($StuPrefAllotStat=='3') {   $RejectedCount++; }
                elseif($StuPrefAllotStat=='4') {   $EligibleToAdmCount++; }
                if(in_array($StudReqStuId,$ArrForPaidStudents) and $StuPrefAllotStat=='4')
                {
                    $PaidStuCount++;
                }
            }
            $EligibleToAdmit=$EligibleToAdmCount+$AdmittedCount;
            $EligiblePaid=$PaidStuCount+$AdmittedCount;
            $EligibleAdmitted=$AdmittedCount;
			?>
			<tr>
				<td><?= ++$count;?></td>
				<td><?= $CourseName;?></td>
				<td><?= $CollegeName;?></td>
				<td style="text-align:center"><?= $EligibleToAdmit;?></td>
				<td style="text-align:center"><?= $EligiblePaid;?></td>
				<td style="text-align:center"><?= $EligibleAdmitted;?></td>
			</tr>
            
			<?
            $TotalAppli[]=$EligibleToAdmit;
            $TotalPaid[]=$EligiblePaid;
            $TotalAdmitted[]=$EligibleAdmitted;
        } 
		?>
		<tr>
			<th colspan="3" style="text-align:right;">Total Application</th>
			<th style="text-align:center"><?= array_sum($TotalAppli); ?></th>
			<th style="text-align:center"><?=array_sum($TotalPaid); ?></th>
			<th style="text-align:center"><?= array_sum($TotalAdmitted); ?></th>
		</tr>
	</tbody>
</table>