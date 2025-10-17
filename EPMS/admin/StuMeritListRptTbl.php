<?
require_once("../shared/shared_files.php");
extract($_POST);
$specialval = $_REQUEST['spcl_value'];
if($specialval=='Session')
{
    $ArrBlank=["AdmModeId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($specialval=='AdmModeTyp' && $AdmModeId != '')
{?>

<table id="myTable" class="table table-hover" style="width: 100%; ">
	<thead>
		<tr>
			<?
            $Heading = array("Sr No.","Course Name","College Name","Count (Eligible to admit)","Count (Paid Student)","Count(Admitted)");
            foreach($Heading as $Index =>$Titles)
            {
                ?><th style="text-align:center"> <span title="<? echo $Heading[$Index];?> "><? echo $Titles;?></span></th><?
            }
            $colspan = count($Heading);
            ?>
		</tr>
	</thead>
	<tbody>
		<?
		$count=0;
		$AdmPreference="SELECT PrefAdmCoId,PrefAdmBrId,PrefAdmCgId FROM `AdmModePref` where PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefSnNo='$sel_session' and PrefAdmCgId!='2' and PrefAdmStat='1' and EntryStat='E'";
		$ResAdmPref=fexecute($AdmPreference);
		while($GetAdmPref=farray_fetch($ResAdmPref))
        {
            extract($GetAdmPref);
			$CourseName=get_val("SELECT CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
            $CollegeName=get_val("SELECT CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");

            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$PrefAdmBrId' and CfCoId='$PrefAdmCoId' and EntryStat='1' and EmSrNo='1' limit 1","EmId");

            $Payment="SELECT StuId from PaymentResponse as PR join StuAdmPaymentDetails as PD on PD.StuAdmPayStuId=PR.StuId WHERE PaymentStat='1' and PR.Module='AF' and PD.StuAdmPaySnNo='$sel_session' and PR.SnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$PrefAdmCgId' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
            $ResPayment=fexecute($Payment);
            unset($ArrPaidStud);
            while($GetPayment=farray_fetch($ResPayment))
            {
                extract($GetPayment);
                $ArrPaidStud[]=$StuId;
            }
           
            $SqlForCount="SELECT StuPrefAllotStat ,StudReqStuId FROM `PreAdmStudRequest` as Req join PreAdmStudPref as Prf join TabStuQualification as Qli join CtCourseLevel as l on Prf.StudPreStudId=Req.StudReqStuId and Prf.StudPrefUniqId=Req.StudReqUniqId and Req.StudReqAdmMode=Prf.StudPrefAdmMode and Req.StudReqAdmModeId=Prf.StudPrefAdmModeId and Req.StudReqUniqId=Qli.StuUniqId and Req.StudReqStuId=Qli.StuId and Qli.StuQualLvl=l.LevelId WHERE Req.StudReqSnNo='$sel_session' and Prf.StudPrefSnNo='$sel_session' and Req.StudReqStat='1' and StudPrefStat='1' and Req.StudReqAdmMode='2' and Qli.StuStat='1'  and StudReqAdmModeId='$AdmModeId' and StuQualClg='$PrefAdmCgId' and StudPrefCgId='$PrefAdmCgId' and StudPrefBrId='$PrefAdmBrId' and StudPrefCoId='$PrefAdmCoId'";
            $ResSqlForCount=fexecute($SqlForCount);
            $RejectedCount=0; $AdmittedCount=0;$EligibleToAdmCount=0;$PaidStuCount=0;
            while($DataForCount=farray_fetch($ResSqlForCount))
            {
                extract($DataForCount);
                if($StuPrefAllotStat=='1') {   $AdmittedCount++; }
                elseif($StuPrefAllotStat=='3') {   $RejectedCount++; }
                elseif($StuPrefAllotStat=='4') {   $EligibleToAdmCount++; }
                if(in_array($StudReqStuId,$ArrPaidStud) and $StuPrefAllotStat=='4')
                {
                    $PaidStuCount++;
                }
            }
            $EligibleToAdmit=$EligibleToAdmCount+$AdmittedCount;
            $Paid=$PaidStuCount+$AdmittedCount;
            $Admitted=$AdmittedCount;
			?>
			<tr>
				<td><?= ++$count;?></td>
				<td><?= $CourseName;?></td>
				<td><?= $CollegeName;?></td>
				<td style="text-align:center"><?= $EligibleToAdmit;?></td>
				<td style="text-align:center"><?= $Paid;?></td>
				<td style="text-align:center"><?= $Admitted;?></td>
			</tr>
            
			<?
            $TotalAppli[]=$EligibleToAdmit;
            $TotalPaid[]=$Paid;
            $TotalAdmitted[]=$Admitted;
        }
		?>
		<tr>
			<th colspan="3" style="text-align:center;">Total Application Count</th>
			<th style="text-align:center"><?= array_sum($TotalAppli);?></th>
			<th style="text-align:center"><?=array_sum($TotalPaid); ?></th>
			<th style="text-align:center"><?= array_sum($TotalAdmitted); ?></th>
		</tr>
	</tbody>
</table>
<?}?>