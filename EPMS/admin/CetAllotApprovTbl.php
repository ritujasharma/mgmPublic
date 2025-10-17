<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Roll No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:left">Mother Name</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Quota Name</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Join Status</th>
            <th style="text-align:center">Fees Payment</th>
            <th style="text-align:center">View Profile</th>
        </tr>
    </thead>
    <tbody>
<?
$SqlCetAllotApprov="select * from CtCetAllotMaster where CgId='$sel_college' and CfCoId='$sel_course' and CfBrId='$sel_branch' and AllotStat='A' and AssignSeat='X' and AllotCapId='$CapRound'";
$ResCetAllotApprov=fexecute($SqlCetAllotApprov);
$Count=0;
while($GetCetAllotApprov=farray_fetch($ResCetAllotApprov))
{
    extract($GetCetAllotApprov);
    $QuotaName=get_val("select QuotaName from CtAdmsnQuota where QuotaId='$AllotQuotaId' limit 1","QuotaName");
    $AdmCate=get_val("select CandidateCateName from CtAdmsnQuotaChild where QuotaId='$AllotQuotaId' and CandidateCateId='$AllotQChildId' limit 1","CandidateCateName");
    $SqlPersDet="select * from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
    $ResPersDet=fexecute($SqlPersDet);
    $GetPersDet=farray_fetch($ResPersDet);
    extract($GetPersDet);

    $SqlPersContact="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
    $ResPersContact=fexecute($SqlPersContact);
    $GetPersContact=farray_fetch($ResPersContact);
    extract($GetPersContact);

    $ArrayOfJoinStat[]=$JoinStat;
    $ArrayOfAllotIds[]=$AllotId;
    $EntryStat='A';
    ?>
    <tr>
        <td style="text-align:center"><? echo ++$Count; ?></td>
        <td style="text-align:center"><? echo $StuRollNo; ?></td>
        <td style="text-align:left"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
        <td style="text-align:left"><? echo $StuMothNameEng; ?></td>
        <td style="text-align:center"><? echo $StuGender; ?></td>
        <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
        <td style="text-align:center"><? echo $QuotaName; ?></td>
        <td style="text-align:center"><? echo $AdmCate; ?></td>
        <td style="text-align:center"><? if($EntryStat=='A'){ ?><? SelectCodes("","","","JoinStat_$AllotId",$onclick,$compl,"","JOINSTAT"); } else {?> <font color='red'>Profile Approval Pending</font><? } ?></td>
        <td style="text-align:center;"><? if($JoinStat=='2'){?><a style="color:green; text-decoration:none;" href="PayAdmsnFeesOffline.php?A=<? echo base64_encode($AllotId); ?>">Pay Offline</a> | <a style="color:green; text-decoration:none;" href="PayAdmsnFeesOnline.php?A=<? echo base64_encode($AllotId); ?>">Pay Online</a><?} ?></td>
		<td style="text-align:center"><a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a></td>
    </tr>
    <input type="hidden" name="ArrAllotId[]" id="ArrAllotId[]" value="<? echo $AllotId; ?>">
    <input type="hidden" name="ArrStuMobNo[]" id="ArrStuMobNo[]" value="<? echo $StuMobNo; ?>">
    <input type="hidden" name="ArrStuEmailId[]" id="ArrStuEmailId[]" value="<? echo $StuEmailId; ?>">
    <input type="hidden" name="ArrJoinStat[]" id="ArrJoinStat[]" value="<? echo $JoinStat; ?>">
    <?
}
    if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
            </tr>
             <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
             
    <?
        }
        foreach($ArrayOfAllotIds as $AllotIndex => $OneAllotId)
        {
            $AllotJoinStat=$ArrayOfJoinStat[$AllotIndex];
            $Variable="JoinStat_".$OneAllotId;
            ?><script>$("#<? echo $Variable; ?>").val('<? echo $AllotJoinStat; ?>');</script><?
        }
?>
    </tbody>
</table>