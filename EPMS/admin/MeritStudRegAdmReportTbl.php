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
			<th style="text-align:center">Count (Admitted)</th>
		</tr>
	</thead>
	<tbody>
		<?
		$count=0;
		$SqlFetch="SELECT PrefAdmCoId, PrefAdmCgId, PrefAdmBrId FROM `AdmModePref` where PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefSnSrNo='$sel_session' and PrefAdmCgId!='2' and PrefAdmStat='1' and EntryStat='E'";//and StudPrefCoId='$sel_course' and StudPrefCgId='$sel_college'
		$ResFetch=fexecute($SqlFetch);
		while($GetFetch=farray_fetch($ResFetch))
        {
            extract($GetFetch);
			$CourseName=get_val("select CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
			$CollegeName=get_val("select CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");

			$Condition = "select a.StudReqId, a.StudReqUniqId, a.StudReqStuId from PreAdmStudRequest as a inner join PreAdmStudPref as b on a.StudReqStuId=b.StudPreStudId and a.StudReqUniqId=b.StudPrefUniqId where b.StudPrefAdmMode='2' and b.StudPrefAdmModeId='$AdmModeId' and b.StudPrefSnNo='$sel_session' and b.StudPrefCoId='$PrefAdmCoId' and b.StudPrefCgId='$PrefAdmCgId' and b.StudPrefBrId='$PrefAdmBrId' and a.StudReqStat='1' and b.StudPrefStat='1'";
			$ResCond=fexecute($Condition);

			$SqlEligiblCountFetch=$Condition." and a.StudReqPayStat='1' and b.StuPrefAllotStat='4'";
			$ResEligiblCountFetch=fexecute($SqlEligiblCountFetch);
			$GetEligiblCountFetch=fnum_rows($ResEligiblCountFetch);
			
			$SqlAdmittedCountFetch=$Condition." and b.StuPrefAllotStat='1'";
			$ResAdmittedCountFetch=fexecute($SqlAdmittedCountFetch);
			$GetAdmittedCountFetch=fnum_rows($ResAdmittedCountFetch);

			/*$SqlPayCountFetch=$Condition."  and c.PaymentStat='1' and c.Module='AF' and d.StuAdmPaySnNo='$sel_session' and d.StuAdmPayStat='1' and d.StuAdmPaidStat='1'";
			$ResPayCountFetch=fexecute($SqlPayCountFetch);
			$GetPayCountFetch=fnum_rows($ResPayCountFetch);*/

			//$TotalCount += $GetEligiblCountFetch;
			//$TotalPaidCount += $GetPaidCountFetch;
			//$TotalUnpaidCount += $GetUnPaidCountFetch;
			
			//while($EligiblCountFetch=farray_fetch($ResEligiblCountFetch))
	        //{
	            //extract($EligiblCountFetch);
			$SqlPayCountFetch="SELECT a.PaymentId from PaymentResponse as a inner join StuAdmPaymentDetails as b on a.StuId=b.StuAdmPayStuId where a.PaymentStat='1' and a.Module='AF' and a.SnNo='$sel_session' and b.StuAdmPayCgId='$PrefAdmCgId' and b.StuAdmPayStat='1' and b.StuAdmPaidStat='1' and b.StuAdmPayCoId='$PrefAdmCoId'";
			$ResPayCountFetch=fexecute($SqlPayCountFetch);
			$GetPayCountFetch=fnum_rows($ResPayCountFetch);
			//}
			?>
			<tr>
				<td><?= ++$count;?></td>
				<td><?= $CourseName;?></td>
				<td><?= $CollegeName;?></td>
				<td style="text-align:center"><?= $GetEligiblCountFetch;?></td>
				<td style="text-align:center"><?= $GetPayCountFetch;?></td>
				<td style="text-align:center"><?= $GetAdmittedCountFetch;?></td>
			</tr>
			<?
        } 
		?>
		<!-- <tr>
			<th colspan="3" style="text-align:right;">Total Application</th>
			<th style="text-align:center"><?= $TotalCount; ?></th>
			<th style="text-align:center"><?= $TotalPaidCount; ?></th>
			<th style="text-align:center"><?= $TotalUnpaidCount; ?></th>
		</tr> -->
	</tbody>
</table>