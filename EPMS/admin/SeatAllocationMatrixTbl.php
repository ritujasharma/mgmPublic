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
<?php
$ChkMinority=get_val("select CgId from Colleges where CgId='$sel_college' and CfCgType like '%|6|%' limit 1","CgId");
$SqlQuotaDetails="select QuotaName, QuotaId, QuotaCode, QuotaPercent from CtAdmsnQuota where QuotaClgType='6' and QuotaStat='1'";
$ResQuotaDetails=fexecute($SqlQuotaDetails);
while($GetQuotaDetails=farray_fetch($ResQuotaDetails))
{
    extract($GetQuotaDetails);
    $ArrQuotaName[]=$QuotaName;
    $ArrQuotaIdss[]=$QuotaId;
    $ArrQuotaCode[]=$QuotaCode;
    $ArrQuotaPerc[]=$QuotaPercent;

    unset($ArrayOfQChildIdsssssss);
    unset($ArrayOfQChildPercentag);
    unset($ArrayOfCandidateCateNm);
    unset($ArrayOfQChildOverAbove);
    unset($ArrayOfCandidateCateId);
    unset($ArrayOfQAllocateSeqnce);

    //query to fetch categories of seat sharing under the main quota such as HU, OHU, AI, Minority
    $SqlQChildDetails="select QChildId, QChildPercent, CandidateCateId, CandidateCateName, QChildOvrAbove, QAllocSeq from CtAdmsnQuotaChild where EntryStat='1' and QuotaId='$QuotaId' order by QChildSrNo";
    $ResQChildDetails=fexecute($SqlQChildDetails);
    while($GetQChildDetails=farray_fetch($ResQChildDetails))
    {
        extract($GetQChildDetails);
        $ArrayOfQChildIdsssssss[]=$QChildId;
        $ArrayOfQChildPercentag[]=$QChildPercent;
        $ArrayOfQChildOverAbove[]=$QChildOvrAbove;
        $ArrayOfQAllocateSeqnce[]=$QAllocSeq;
        $ArrayOfCandidateCateId[]=$CandidateCateId;
        $ArrayOfCandidateCateNm[]=$CandidateCateName;
    }

    //All sub categories are stored in pipe separated manner in array due to 1 as to many relation
    $ArrQuotaChildIdssssssss[]=implode('|',$ArrayOfQChildIdsssssss);
    $ArrQuotaChildPercentage[]=implode('|',$ArrayOfQChildPercentag);
    $ArrQuotaChildOverNAbove[]=implode('|',$ArrayOfQChildOverAbove);
    $ArrQuotaChildAllocSeque[]=implode('|',$ArrayOfQAllocateSeqnce);
    $ArrQuotaChildCandCateId[]=implode('|',$ArrayOfCandidateCateId);
    $ArrQuotaChildCandCateNm[]=implode('|',$ArrayOfCandidateCateNm);
}

$SqlQChildMaster="select distinct(CandidateCateId), CandidateCateName from CtAdmsnQuotaChild where EntryStat='1' and QuotaId IN ( '" . implode($ArrQuotaIdss, "', '") . "' ) order by QChildSrNo";
$ResQChildMaster=fexecute($SqlQChildMaster);
while($GetQChildMaster=farray_fetch($ResQChildMaster))
{
    extract($GetQChildMaster);
    $ArrOfCandidateCateIdss[]=$CandidateCateId;
    $ArrOfCandidateCateName[]=$CandidateCateName;
}

$SqlAdmModeColleges="select PrefAdmCoId, PrefAdmBrId, PrefAdmEmSrNo, PrefAdmIntake from AdmModePref where PrefSnNo='$sel_session' and PrefAdmModeId='$AdmModeId' and PrefAdmFacId='$sel_faculty' and PrefAdmCgId='$sel_college' and PrefAdmStat='1' and EntryStat='E'";
$ResAdmModeColleges=fexecute($SqlAdmModeColleges);
while($GetAdmModeColleges=farray_fetch($ResAdmModeColleges))
{
    extract($GetAdmModeColleges);
    $Intake=$PrefAdmIntake;
    $CfCoId=$PrefAdmCoId;
    $CfBrId=$PrefAdmBrId;
    ?>
    <table style="width:100%" id="myTable1" class="table table-hover">
        <thead>
            <tr><th style="width:50%"><?php echo "Course Name : ".GetMasterName('Courses',$PrefAdmCoId); ?></th><th style="width:50%"><?php echo "Branch Name : ".GetMasterName('branch',$PrefAdmBrId);?></th></tr>
            <tr><th style="width:50%"><?php echo "Exam Sr No. : ".$PrefAdmEmSrNo; ?></th><th style="width:50%"><?php echo "Total Intake : ".$PrefAdmIntake;?></th></tr>
        <thead>
    </table>

    <table id="myTable1" class="table table-hover" style="margin-top:5px; margin-bottom:0px;">
    <thead>
        <tr>
            <th>Quota Name</th>
            <?php
            foreach($ArrOfCandidateCateName as $SingleCandidateCateName)
            {
            ?>
            <th style="text-align:center;"><?php echo $SingleCandidateCateName; ?></th>
            <?php
            }
            ?>
            <th style="text-align:center;">Total Seats</th>
        </tr>
    </thead>
    <tbody>
    <?php
    unset($ArrOfTotalSeats);
    if($ChkMinority!='')
    {
        $Intake=$Intake-round(($Intake*50)/100);
    }

    foreach($ArrQuotaName as $QuotaIndex => $SingleQuotaName)
    {
        $QuotaAutoIds=$ArrQuotaIdss[$QuotaIndex];
        $PercentSeats=$ArrQuotaPerc[$QuotaIndex];
        $PendingSeats=$Intake-array_sum($ArrOfTotalSeats);
        $ArrOfTotalSeats[]=$TotalSeats=round(($Intake*$PercentSeats)/100);
        if($PendingSeats<$TotalSeats)
        {
            $TotalSeats=$PendingSeats;
        }
        ?>
        <tr>
            <td><?php echo $SingleQuotaName; ?></td>
            <?php
            unset($ArrExpQuotaChildIdssssssss);
            unset($ArrExpQuotaChildPercentage);
            unset($ArrExpQuotaChildOverNAbove);
            unset($ArrExpQuotaChildCandCateId);
            unset($ArrExpQuotaChildAllocSeque);
            unset($ArrExpQuotaChildCandCateNm);
            unset($ArrOfSeatIntake);

            $ArrExpQuotaChildIdssssssss=explode('|',$ArrQuotaChildIdssssssss[$QuotaIndex]);
            $ArrExpQuotaChildPercentage=explode('|',$ArrQuotaChildPercentage[$QuotaIndex]);
            $ArrExpQuotaChildOverNAbove=explode('|',$ArrQuotaChildOverNAbove[$QuotaIndex]);
            $ArrExpQuotaChildCandCateId=explode('|',$ArrQuotaChildCandCateId[$QuotaIndex]);
            $ArrExpQuotaChildAllocSeque=explode('|',$ArrQuotaChildAllocSeque[$QuotaIndex]);
            $ArrExpQuotaChildCandCateNm=explode('|',$ArrQuotaChildCandCateNm[$QuotaIndex]);
            foreach($ArrOfCandidateCateIdss as $ChildQuotaIndex => $SingleCandidateCateIdss)
            {
                $PercentShare=0;
                $SeatIntakes=$SeatIntake=0;
                if(in_array($ArrOfCandidateCateName[$ChildQuotaIndex],$ArrExpQuotaChildCandCateNm))
                {
                    $Position=array_search($ArrOfCandidateCateName[$ChildQuotaIndex],$ArrExpQuotaChildCandCateNm);
                    $PercentShare=$ArrExpQuotaChildPercentage[$Position];
                    $AllocatSeque=$ArrExpQuotaChildAllocSeque[$Position];
                    $SharingIntakeType=$ArrExpQuotaChildOverNAbove[$Position];
                    if($SharingIntakeType=='0')
                    {
                        $PendingSeatIntake=$TotalSeats-array_sum($ArrOfSeatIntake);
                        $SeatIntakes=$SeatIntake=round(($TotalSeats*$PercentShare)/100);
                    }
                    elseif($SharingIntakeType=='1')
                    {

                    }
                    elseif($SharingIntakeType=='2')
                    {
                        $SeatIntake=round(($IntakeForMinority*$PercentShare)/100);
                    }

                    if($ArrOfCandidateCateName[$ChildQuotaIndex]=='OPEN' and $PendingSeatIntake!=$SeatIntake)
                    {
                        $SeatIntakes=$SeatIntake=$PendingSeatIntake;
                    }

                    if($ChkMinority=='' and $ArrOfCandidateCateName[$ChildQuotaIndex]=='Minority')
                    {
                        $SeatIntakes=$SeatIntake=0;
                    }

                    $ArrOfSeatIntake[]=$SeatIntakes;
                }
                $HtmlVariableName1=$CfCoId."_".$CfBrId."_".$QuotaAutoIds."_".$SingleCandidateCateIdss."_Text";
                $HtmlVariableName2=$CfCoId."_".$CfBrId."_".$QuotaAutoIds."_".$SingleCandidateCateIdss."_Hidn";
                $SeatIntakeApproved=$SeatIntake;
                $SeatIntakeDb=get_val("select ApprvIntake from CtAdmsnSeatMatrix where SnNo='$sel_session' and CgId='$sel_college' and CoId='$CfCoId' and BrId='$CfBrId' and QuotaId='$QuotaAutoIds' and QChildId='$SingleCandidateCateIdss' and AdmModeId='$AdmModeId' and EmSrNo='$PrefAdmEmSrNo' and SMatrixStat='1' order by SMatrixId desc limit 1","ApprvIntake");
                if($SeatIntakeDb!='')
                {
                    $SeatIntakeApproved=$SeatIntakeDb;
                }
            ?>
            <td style="text-align:right;"><?php echo "<font color='red'>".$SeatIntake."</font> | "; ?><input type='text' size='4' name='<?php echo $HtmlVariableName1; ?>' id='<?php echo $HtmlVariableName1; ?>' value='<?php echo $SeatIntakeApproved; ?>'></td>
            <input type='hidden' name='<?php echo $HtmlVariableName2; ?>' id='<?php echo $HtmlVariableName2; ?>' value='<?php echo $SeatIntake; ?>'>
            <input type='hidden' name='ArrHtmlVariableName1[]' id='ArrHtmlVariableName1[]' value='<?php echo $HtmlVariableName1; ?>'>
            <input type='hidden' name='ArrHtmlVariableName2[]' id='ArrHtmlVariableName2[]' value='<?php echo $HtmlVariableName2; ?>'>
            <input type='hidden' name='ArrCgCoBrKey[]' id='ArrCgCoBrKey[]' value='<?php echo $CgCoBrKey; ?>'>
            <input type='hidden' name='ArrAllocatSeque[]' id='ArrAllocatSeque[]' value='<?php echo $AllocatSeque; ?>'>
            <input type='hidden' name='ArrEmSrNo[]' id='ArrEmSrNo[]' value='<?php echo $PrefAdmEmSrNo; ?>'>
            <?php
            }
            ?>
            <td style="text-align:center;"><?php echo $TotalSeats; ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
    </table>
    <div style="padding-bottom:20px;padding-top:20px;color:red;font-weight:bold" align="center">  --------------------------- : END OF COMBINATION : ---------------------------  </div>
<?php
}
?>