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
    ?>
    <input type="hidden" name="HidArrayOfFormFillingTypeId[]" id="HidArrayOfFormFillingTypeId[]" value="<? echo $CdId; ?>">
    <?
}

$SqlStudType="select CdId, CdDesc from codes where CdType='StudType'";
$ResStudType=fexecute($SqlStudType);
while($GetStudType=farray_fetch($ResStudType))
{
    extract($GetStudType);
    $StudTypeDscArr[]=$CdDesc;
    $StudTypeIdsArr[]=$CdId;
    ?>
    <input type="hidden" name="HidArrayOfStudTypeId[]" id="HidArrayOfStudTypeId[]" value="<? echo $CdId; ?>">
    <?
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
        <input type="hidden" name="HidArrayOfBrId[]" id="HidArrayOfBrId[]" value="<? echo $CfBrId; ?>">
        <?
    }
}

foreach($ArrayOfEmId as $Index1 => $SingleEmId)
{
    $EsEmId=$ArrayOfEmId[$Index1];
    echo "<div class='fluid-container'>
    <b>
    <div class='row' style='padding-bottom:10px;'>
        <div class='col-md-6'>Branch Name : ".$ArrayOfBrName[$Index1]." </div>
        <div class='col-md-6'>Exam Name : ".$ArrayOfEmName[$Index1]."</div>
    </div>
    </b>";

    ?>
    <table class="table responsive">
    <thead>
        <tr>
            <th rowspan='0' width='55%'>Subject Name</th>
            <th rowspan='0'>Action</th>
            <? foreach($FormFillingTypesArr as $SingleIndex => $SingleFormType){?><th colspan='2' width='15%' style='text-align:center;'><? echo $SingleFormType; ?></th> <? } ?>
        </tr>
        <tr>
        <? 
        foreach($FormFillingTypesArr as $SingleIndex => $SingleFormType){
        foreach($StudTypeDscArr as $SingleDescIndex => $SingleDescType){
        ?>
            <th style='text-align:center;'><? echo $SingleDescType; ?></th>
        <? }  } ?>
        </tr>
    </thead>
    <?
    $SqlExamSub="select EsName, EsId from ExamSub where EsEmId='$EsEmId' and EsType='S'";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);
        $ComboName='OPRTR_'.$EsId;
        $onclick='ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","ShowOnChangeOfOperator");';
       ?>
        <tbody>
            <tr>
                <td><? echo $EsName; ?></td>
                <td>
                <? sel_property($ComboName,"select CdId, CdDesc from codes where CdType='OPRTR' and CdCode!='NA' and CdId in ('7') $condition","CdId","CdDesc",$CondCriteria,'1',$required,'150',$m_bootstrap_css,$disabled,$onclick); ?>
                </td>
                <? 
                foreach($FormFillingTypIdArr as $SingleIndex => $SingleFormFillingTyp){
                foreach($StudTypeIdsArr as $SingleId => $SingleStudTypeIds){
                    $VariableName='Text_'.$EsId."_".$SingleFormFillingTyp."_".$SingleStudTypeIds;
                ?>
                <td style='text-align:center;'><input type='number' id='<? echo $VariableName; ?>' name='<? echo $VariableName; ?>' style='width:100px;'></td>
                <? }  } ?>
            </tr>
        </tbody>
       <?
    }
    ?>
    </table>
    </div>
    <?
}
?>
<br><br>
<script>
ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","ShowFees");
</script>