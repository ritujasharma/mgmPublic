<table class="table table-hover">
	<thead>
		<th class="text-center">Sr.No</th>
		<th class="text-center">Enroll No.</th>
		<th class="text-center">App No.</th>
		<th class="text-center">Rg No.</th>
		<th class="text-left">Name</th>
		<th class="text-left">Gender</th>
		<th class="text-center">Mobile</th>
		<th class="text-left">Email</th>
		<th class="text-center">Action</th>
	</thead>
	<tbody>
<?php
if(PARAM_CONFIG_MODE!='SSUHS')
{
	if ($payTyp == 1) 
	{
		$AdmFeeCond=" and p.StuId IN (select StuId from PaymentResponse where Module='AF' and SnNo='$sel_session' and EmId='$EmId' and PaymentStat='1')";
	}
	else{ $AdmFeeCond =""; }
	$ClgCondi = " AND StuAcadCgId=$CgSnId";
}
else 
{
	$ClgCondi = "";
}
$ArrSex = ['Male','Female'];
$SqlStuId = "SELECT p.StuId, p.EntryStat, p.StuEnrollNo, p.StuAppNo, p.StuRgNo, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuGender FROM TabStuPersonal AS p JOIN TabStuAcademic AS acad ON p.StuId=acad.StuId WHERE StuSnNo=$sel_session AND ( p.EntryStat > $WrkFlwPid OR p.EntryStat = 'A') AND p.StuStat=1 AND acad.StuStat=1 AND StuAcadFacId=$sel_faculty AND StuAcadCoId=$sel_course AND StuAcadBrId=$sel_branch AND StuAcadEmId=$EmId $ClgCondi AND acad.EntryStat='E' $AdmFeeCond";
$ResStuId=fexecute($SqlStuId);
while($GetStuId=farray_fetch($ResStuId))
{
	extract($GetStuId);
	$ArrStuIds[] = $StuId;
	$StuName = $StuFirstNameEng.' '.$StuMidNameEng.' '.$StuLastNameEng;
	if ($StuGender == 'F') { $Sex = $ArrSex[1]; }else{ $Sex = $ArrSex[0]; }
	$ArrStuData[$StuId] = array('StudentName' => $StuName, 'Sex' => $Sex, 'EnrollNo' => $StuEnrollNo, 'AppNo' => $StuAppNo, 'RgNo' => $StuRgNo);
}
$SqlAddrData = "SELECT StuId, StuMobNo, StuEmailId FROM TabStuAddress WHERE StuStat=1 AND StuId IN ('" . implode($ArrStuIds, "', '") . "') ";
$ResAddrData=fexecute($SqlAddrData);
while($GetAddrData=farray_fetch($ResAddrData))
{
	extract($GetAddrData);
	$ArrStuAdrr[$StuId] = array('Mobile' => $StuMobNo, 'Email' => $StuEmailId);
}
$count=0;
foreach ($ArrStuIds as $StuIndex => $SingleStu) 
{
	if ($payTyp == 0) 
	{
		$PaymentStatus = get_val("SELECT PaymentStat FROM `PaymentResponse` WHERE SnNo=$sel_session AND EmId=$EmId AND Module='AF' AND PaymentStat='1' AND StuId=$SingleStu","PaymentStat");
		if ($PaymentStatus == 1) { continue; }
	}
	?>
	<tr>
		<td  class="text-center"><?php echo ++$count; ?></td>
		<td  class="text-center"><?php echo $ArrStuData[$SingleStu]['EnrollNo']; ?></td>
		<td  class="text-center"><?php echo $ArrStuData[$SingleStu]['AppNo']; ?></td>
		<td  class="text-center"><?php echo $ArrStuData[$SingleStu]['RgNo']; ?></td>
		<td class="text-left"><?php echo $ArrStuData[$SingleStu]['StudentName']; ?></td>
		<td class="text-left"><?php echo $ArrStuData[$SingleStu]['Sex']; ?></td>
		<td  class="text-center"><?php echo $ArrStuAdrr[$SingleStu]['Mobile']; ?></td>
		<td class="text-left"><?php echo $ArrStuAdrr[$SingleStu]['Email']; ?></td>
		<td  class="text-center"><input type="checkbox" name="CancelAdm[]" id="CancelAdm_<?php echo $SingleStu; ?>" value="<?php echo $SingleStu; ?>"></td>
	</tr>
	<?php
}
if ($count == 0) 
{
	?><tr><td style="color: red; text-align: center;" colspan="9">No Data Found...!</td></tr><?php
}
?>
</tbody>
</table>