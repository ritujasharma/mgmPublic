<table id="myTable" class="table table-hover">
 <thead>
	<tr>
		<th>Sr No.</th>
		<th>Student Name</th>
		<th>Form No</th>
		<th>Payment Status </th>
		<th>Payment Transaction ID</th>
		<th>Payment Date</th>
		<th>Application Fee (Rs.Ps) </th>
		<th>Payment Gateway Transaction ID</th>
	</tr>
</thead>
<tbody>
<?
$count=0;
$Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
$SqlFetch = "select * from PaymentResponse where SnNo='$sel_session' and EmId='$EmId' and Module='$Module'";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
	extract($GetFetch);
	$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId where per.StuId='$StuId' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' $ColgCondi limit 1";
	$ResStudDetails=fexecute($SqlStudDetails);
	while($RowStudDetails=farray_fetch($ResStudDetails))
	{
		extract($RowStudDetails);
		$FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
	?>
		<tr>
		<td style="text-align:center"><?echo ++$count;?></td>
			<td style="text-align:center"><?echo $FullName ?> </td>
			<td style="text-align:center"><?= $StuAppNo;?></td>
			<td style="text-align:center"><?= $PaymentMsg;?></td>
			<td style="text-align:center"><?= $PaymentTxnId;?></td>
			<td style="text-align:center"><?= date('d-m-Y', strtotime($PaymentTime)); ?></td>
			<td style="text-align:center"><?= $PaymentAmnt;?></td>
			<td style="text-align:center"><?= $PaymentTxnNo;?></td>
		</tr>
	<?
	}
}
if($count==0)
{
	?><tr><td style="text-align:center;color:red" colspan="8">No Records Found...!</td></tr><?
}
?>
</tbody>
</table>
<!-- </div>
</div> -->