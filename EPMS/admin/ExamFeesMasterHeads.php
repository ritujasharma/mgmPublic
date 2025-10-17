<?
$SqlFeeHeads="select HeadId, HeadName from ExamFeesHead where HeadStat='1' and HeadFormType like '%|2|%' order by HeadOrder";
$ResFeeHeads=fexecute($SqlFeeHeads);
while($GetFeeHeads=farray_fetch($ResFeeHeads))
{
    extract($GetFeeHeads);
    $ArrHeadName[]=$HeadName;
    $ArrHeadId[]=$HeadId;
}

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

$TotalHtmlName=-1;
foreach($FormFillingTypesArr as $Index => $FormFillingType)
{

$FormTypeVar=$FormFillingTypIdArr[$Index];
?>
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong><? echo $FormFillingType; ?></strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="wrap">
    <table class="table responsive">
        <thead>
            <tr>
                <th>Student Type</th>
                <th style="text-align:center;">Subject Count</th>
                <th>Opearator</th>
                <? foreach($ArrHeadName as $HeadingName){?>
                <th style="text-align:center;"><? echo $HeadingName; ?></th>
                <? } ?>
                <th style="text-align:center;">Total</th>
            </tr>
        </thead>
        <?
        $ArrStudType[]=$StudentType="1";
        $Name=$FormTypeVar."_".$StudentType."_".$GetCount;
        $ComboNameArr[]=$ComboName=$Name."_OPRTR";
        ?>
        <tbody>
            <tr>
                <td>Fresh</td><input type="hidden" name="StudType[]" id="StudType[]" value="1">
                <td style="text-align:center;"><? echo $GetCount; ?></td>
                <td><? sel_property($ComboName,"select CdId, CdDesc from codes where CdType='OPRTR' and CdCode!='NA' and CdId in ('5','7') $condition","CdId","CdDesc",$CondCriteria,$refresh,$required,'150',$m_bootstrap_css,$disabled,$onclick); ?></td>
                <? foreach($ArrHeadName as $HeadIndex => $HeadingName){
                    $TextBoxName=$Name."_".$ArrHeadId[$HeadIndex];
                ?>
                <input type="hidden" name="TextBoxArray[]" id="TextBoxArray[]" value="<? echo $TextBoxName; ?>">
                <td style="text-align:center;"><input type="text" name="<? echo $TextBoxName; ?>" id="<? echo $TextBoxName; ?>" size="10"></td>
                <? } ?>
                <td style="text-align:center;"><input type="text" name="<? echo ++$TotalHtmlName; ?>" id="<? echo "A_".$TotalHtmlName; ?>" size="10" disabled></td>
            </tr>
        <?

        for($SubCount=1;$SubCount<=$GetCount;$SubCount++)
        {
            $ArrStudType[]=$StudentType="2";
            $Name=$FormTypeVar."_".$StudentType."_".$SubCount;
            $ComboNameArr[]=$ComboName=$Name."_OPRTR";
            if($SubCount<$GetCount){ $cond=" and CdId='5'"; }
            elseif($SubCount==$GetCount){ $cond=" and CdId='4'"; }
            ?>
            <tr>
                <td>Repeater</td><input type="hidden" name="StudType[]" id="StudType[]" value="2">
                <td style="text-align:center;"><? echo $SubCount; ?></td>
                <td><? sel_property($ComboName,"select CdId, CdDesc from codes where CdType='OPRTR' and CdCode!='NA' $cond $condition","CdId","CdDesc",$CondCriteria,$refresh,$required,'150',$m_bootstrap_css,$disabled,$onclick); ?></td>
                <? foreach($ArrHeadName as $HeadIndex => $HeadingName){
                    $TextBoxName=$Name."_".$ArrHeadId[$HeadIndex];
                ?>
                <input type="hidden" name="TextBoxArray[]" id="TextBoxArray[]" value="<? echo $TextBoxName; ?>">
                <td style="text-align:center;"><input type="text" name="<? echo $TextBoxName; ?>" id="<? echo $TextBoxName; ?>" size="10"></td>
                <? } ?>
                <td style="text-align:center;"><input type="text" name="<? echo ++$TotalHtmlName; ?>" id="<? echo "A_".$TotalHtmlName; ?>" size="10" disabled></td>
            </tr>
            <?
        }?>
        </tbody>
    </table>
</div>
</div>
</div>
<?
}

foreach($ComboNameArr as $SingleComboName)
{
    ?><input type="hidden" name="HidArrOprtrComboName[]" id="HidArrOprtrComboName[]" value="<? echo $SingleComboName; ?>"><?
}

//form types array ---> Without late fees, with late fees, with additional late fees
foreach($FormFillingTypIdArr as $SingleFormEleId)
{
    ?><input type="hidden" name="HidArrFormTypeId[]" id="HidArrFormTypeId[]" value="<? echo $SingleFormEleId; ?>"><?
}
?>

    <input type="hidden" name="HidArrSubCnt[]" id="HidArrSubCnt[]" value="<? echo $GetCount; ?>">
    <input type="hidden" name="HidArrStudType[]" id="HidArrStudType[]" value="1">

<?
for($SubCount=1;$SubCount<=$GetCount;$SubCount++)
{
    ?>
    <input type="hidden" name="HidArrSubCnt[]" id="HidArrSubCnt[]" value="<? echo $SubCount; ?>">
    <input type="hidden" name="HidArrStudType[]" id="HidArrStudType[]" value="2">
    <?
}

foreach($ArrHeadId as $HeadIndex => $HeadingId)
{
    ?><input type="hidden" name="HidArrHeadId[]" id="HidArrHeadId[]" value="<? echo $HeadingId; ?>"><?
}
?>
<br><br>
<script>
ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","ShowFees");
</script><?