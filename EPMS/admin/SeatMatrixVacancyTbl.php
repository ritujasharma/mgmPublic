<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
$ChkMinority=get_val("select CgId from Colleges where CgId='$sel_college' and CfCgType like '%|6|%' limit 1","CgId");

$SqlQuotaDetails="select QuotaName, QuotaId, QuotaCode, QuotaPercent from CtAdmsnQuota where QuotaClgType='6'";
$ResQuotaDetails=fexecute($SqlQuotaDetails);
while($GetQuotaDetails=farray_fetch($ResQuotaDetails))
{
    extract($GetQuotaDetails);
    $ArrQuotaName[]=$QuotaName;
    $ArrQuotaIdss[]=$QuotaId;
    $ArrQuotaCode[]=$QuotaCode;
    $ArrQuotaPerc[]=$QuotaPercent;
}

$SqlQChildMaster="select distinct(CandidateCateId), CandidateCateName from CtAdmsnQuotaChild where EntryStat='1' and QuotaId IN ( '" . implode($ArrQuotaIdss, "', '") . "' ) order by QChildSrNo";
$ResQChildMaster=fexecute($SqlQChildMaster);
while($GetQChildMaster=farray_fetch($ResQChildMaster))
{
    extract($GetQChildMaster);
    $ArrOfCandidateCateIdss[]=$CandidateCateId;
    $ArrOfCandidateCateName[]=$CandidateCateName;
}

$SqlCoColleges="select CgCoBrKey, CfCoId, CfBrId, CfIntkLvl, Intake, CfLevelId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId IN (select CfCoId from Courses where CfFCId='$sel_faculty')";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges))
{
    extract($GetCoColleges);
    $CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BranchName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $IntakeForMinority=$Intake;
    ?>
    <div id="abcd">
    <div class="container-fluid">
        <div class="col-md-12" style="font-weight:bold;">
            <div class='col-md-8'>Course Name: <? echo $CourseName."  ".$BranchName; ?></div><div class='col-md-2'>CAP Intake: <? echo $Intake; ?></div><div class='col-md-2'>Institute Level Intake: 0</div>
        </div>
    </div>
    <div class="col-md-12" style="margin-bottom:20px;">
    <table id="myTable1" class="table table-hover" style="margin-top:10px; margin-bottom:10px;">
    <thead>
        <tr>
            <th>Quota Name</th>
            <?
            foreach($ArrOfCandidateCateName as $SingleCandidateCateName)
            {
            ?>
            <th style="text-align:center;"><? echo $SingleCandidateCateName; ?></th>
            <?
            }
            ?>
        </tr>
    </thead>
    <tbody>
    <?
    foreach($ArrQuotaName as $QuotaIndex => $SingleQuotaName)
    {
        $QuotaAutoIds=$ArrQuotaIdss[$QuotaIndex];
        ?>
        <tr>
            <td><? echo $SingleQuotaName; ?></td>
            <?
            foreach($ArrOfCandidateCateIdss as $ChildQuotaIndex => $SingleCandidateCateIdss)
            {
                $SqlIntake="select ApprvIntake, VacIntake from CtAdmsnSeatMaster where SnNo='$sel_session' and CgId='$sel_college' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and QuotaId='$QuotaAutoIds' and QChildId='$SingleCandidateCateIdss' limit 1";
                $ResIntake=fexecute($SqlIntake);
                $GetIntake=farray_fetch($ResIntake);
                extract($GetIntake);
            ?>
            <td style="text-align:center;"><? echo "<b><font color='green'>".$ApprvIntake."</font> | <font color='red'>".$VacIntake."</font></b>"; ?></td>
            <?
            }
            ?>
        </tr>
        <?
    }
    ?>
    </tbody>
    </table>
    </div>
    </div>
    <?
}
?>