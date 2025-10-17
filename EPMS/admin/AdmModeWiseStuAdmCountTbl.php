<?php 

$AdmTyp = "SELECT CdCode,CdId FROM codes WHERE CdType='ADM_TYPE'";
$ResAdmTyp = fexecute($AdmTyp);
while ($GetAdmTyp = farray_fetch($ResAdmTyp))
{
	extract($GetAdmTyp);
	$ArrAdmTypId[] = $CdId;
	$ArrAdmTypCode[$CdId] = $CdCode;
}
?>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align: left;">Name of PG-CET</th>
            <th style="text-align:center;">Total Application Received </th>
            <th style="text-align: center;">Paid Application Count</th>
            <th style="text-align: center;">Unpaid Application Count</th>
        </tr>
    </thead>
    <tbody>
	<?php
		$count = 0;
		$AllCetAppCount=0;
		$AllStuPaidAppCount=0;
		$AllStuUnPaidAppCount=0;
		$SqlAdmMode = "SELECT AdmModeId, AdmModeName FROM AdmModeConfig WHERE AdmModeType='$AdmModeType' AND AdmModeLevel='$AdmModeLevel' AND AdmModeStat='1'";
		$ResAdmMode = fexecute($SqlAdmMode);
		while ($GetAdmMode = farray_fetch($ResAdmMode))
		{
			extract($GetAdmMode);
			$TotalAppReceived = get_val("SELECT COUNT(DISTINCT(StudReqStuId)) AS StuCount FROM PreAdmStudRequest WHERE StudReqSnNo='$sel_session' AND StudReqAdmMode='$AdmModeType' AND StudReqAdmModeId='$AdmModeId' AND StudReqStat='1'","StuCount");
			$AdmMode = $ArrAdmTypCode[$AdmModeType];
			if ($AdmMode == 'DA') {
				$AdmMode = 'AF';
			}
			$TotalPaidApp = get_val("SELECT COUNT(DISTINCT(StudReqStuId)) AS StuCountPaid FROM PreAdmStudRequest AS par JOIN PaymentResponse AS pr ON pr.StuId=par.StudReqStuId WHERE pr.Module='$AdmMode' AND par.StudReqSnNo='$sel_session' AND par.StudReqAdmMode='$AdmModeType' AND par.StudReqAdmModeId='$AdmModeId' AND par.StudReqStat='1' AND pr.PaymentStat='1'","StuCountPaid");
			$UnpaidApp = $TotalAppReceived - $TotalPaidApp;
			?>
			<tr>
				<td class="text-center"><?php echo ++$count; ?></td>
				<td><?php echo $AdmModeName; ?></td>
				<td class="text-center"><?php echo $TotalAppReceived; ?></td>
				<td class="text-center"><?php echo $TotalPaidApp; ?></td>
				<td class="text-center"><?php echo $UnpaidApp; ?></td>
			</tr>
			<?php
			$AllStuAppCount += $TotalAppReceived;
			$AllStuPaidAppCount += $TotalPaidApp;
			$AllStuUnPaidAppCount += $UnpaidApp;
		}
		if ($count==0)
		{
			?><tr><td colspan="5" class="text-center red">No Record Found...!</td></tr>
			<script>$("#Entpdf").hide();</script><?php
		}
		else
		{
			?>
			<tr>
				<td colspan="2" style="text-align: right;"><b>Total: </b></td>
				<td class="text-center"><?php echo $AllStuAppCount; ?></td>
				<td class="text-center"><?php echo $AllStuPaidAppCount; ?></td>
				<td class="text-center"><?php echo $AllStuUnPaidAppCount; ?></td>
			</tr>
			<?php
		}
	?>
	</tbody>
</table>
