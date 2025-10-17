<?
$GetCount=get_val("select EmTotSub from Exams where EmId='$EmId' limit 1","EmTotSub");
$SqlCodes="select CdCode, CdId, CdDesc from codes where CdType='FFT'";
$ResCodes=fexecute($SqlCodes);
while($GetCodes=farray_fetch($ResCodes))
{
    extract($GetCodes);
    $FormFillingTypesArr[]=$CdDesc;
    $FormFillingTypCodeArr[]=$CdCode;
    $FormFillingTypIdArr[]=$CdId;
}

$SqlStudType="select CdId, CdDesc from codes where CdType='StudType'";
$ResStudType=fexecute($SqlStudType);
while($GetStudType=farray_fetch($ResStudType))
{
    extract($GetStudType);
    $StudTypeDscArr[]=$CdDesc;
    $StudTypeIdsArr[]=$CdId;
}

$SqlBranch="select CfBrId, branch_name from branch where CfCoId='$sel_course'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrayOfBrId[]=$CfBrId;
        $ArrayOfBrName[]=$branch_name;
        $ArrayOfEmId[]=$EmId;
        $ArrayOfEmName[]=$EmName;
        ?>
        <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>">
        <?
    }
}
?>
<table class="table responsive">
    <thead>
        <tr>
            <th>Branch</th>
            <th>Exam</th>
            <th>Student Type</th>
            <? foreach($FormFillingTypesArr as $Index => $FormFillingType){ echo "<th style='text-align:center;'>".$FormFillingType."</th>"; } ?>
        </tr>
    </thead>
    <tbody>
            <?
            foreach($ArrayOfEmId as $Index1 => $SingleEmId)
            {
                $FormFillingVar=$FormFillingTypIdArr[$Index1];

                foreach($StudTypeIdsArr as $Index2 => $StudType)
                {
                ?>
                    <tr>
                    <td><? echo $ArrayOfBrName[$Index1]; ?></td>
                    <td><? echo $ArrayOfEmName[$Index1]; ?></td>
                    <td><? echo $StudTypeDscArr[$Index2];?></td>
                    <? foreach($FormFillingTypesArr as $Index3 => $FormFillingType)
                    { 
                        $Variable="TextBox_".$ArrayOfBrId[$Index1]."_".$SingleEmId."_".$StudType."_".$FormFillingTypIdArr[$Index3]; ?><td style='text-align:center;'><input type="number" id="<? echo $Variable; ?>" name="<? echo $Variable; ?>" ></td>
                        <input type="hidden" id="HtmlVarArray[]" name="HtmlVarArray[]" value="<? echo $Variable; ?>">
                 <? } ?>
                    </tr>
                <?
                }
            }
            ?>
    </tbody>
</table>
<br><br>
<script>
ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","ShowFees");
</script>