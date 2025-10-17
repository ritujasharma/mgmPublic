<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center" width="10%">No.</th>
            <th style="text-align:center" width="20%">Subject Code</th>
            <th style="text-align:left" width="30%">Subject Name</th>
            <th style="text-align:left" width="30%">Answering Medium</th>
        </tr>
    </thead>
    <tbody>
<?php
$SqlMediums="select LangName, LangId from LanguageMaster where LangStat='1'";
$ResMediums=fexecute($SqlMediums);
while($GetMediums=farray_fetch($ResMediums))
{
    extract($GetMediums);
    $ArrOfLangId[]=$LangId;
    $ArrOfLangNm[]=$LangName;
}

$SqlExistingData="select es_id, es_medium_id from zone_center_subject_assign where exm_id='$ExmId' and em_id='$EmId' and zone_id='$zone_id' and center_id='$center_id' and is_active='1'";
$ResExistingData=fexecute($SqlExistingData);
while($GetExistingData=farray_fetch($ResExistingData))
{
    extract($GetExistingData);
    $ArrOfEsId[]=$es_id;
    $ArrOfEsMedId[]=$es_medium_id;
    ?>
    <input type='hidden' name='ArrOfExistingData[]' id='ArrOfExistingData[]' value='<? echo $es_id."_".$es_medium_id; ?>'>
    <?
}

$SqlExamSub="select EsId, EsCode, EsName, EsMediums from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ArrOfEsMediums=array_unique(array_filter(explode("|",$EsMediums)));
    ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;" width="10%"><?php echo ++$Counter; ?></td>
            <td style="text-align:center;vertical-align:middle;" width="20%"><?php echo $EsCode; ?></td>
            <td style="text-align:left;vertical-align:middle;" width="30%"><?php echo $EsName; ?></td>
            <td style="text-align:left" width="30%"><?php foreach($ArrOfEsMediums as $SingleMedium){ ?><input type='checkbox' name='ArrOfZonConfig[]' id='CheckBox_<? echo $EsId."_".$SingleMedium; ?>' value='<? echo $EsId."_".$SingleMedium; ?>'> <? echo " <b>:</b> ".$ArrOfLangNm[array_search($SingleMedium,$ArrOfLangId)]; ?> <br><? } ?></td>
        </tr>
    <?php
}
?>
    </tbody>
</table>
<?php
    foreach($ArrOfEsId as $MyIndex => $SingleEsId)
    {
        $SingleMediumId=$ArrOfEsMedId[$MyIndex];
        ?><script>$('#CheckBox_<? echo $SingleEsId."_".$SingleMediumId; ?>').prop('checked', true);</script><?
    }
?>