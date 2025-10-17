<?php
$SqlEsOptions="select OpCode, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId'";
$ResEsOptions=fexecute($SqlEsOptions);
while($GetEsOptions=farray_fetch($ResEsOptions))
{
    extract($GetEsOptions);
    $ArrOfOpCodeCantOffer[]=$OpCode;
    $ArrOfOpGrpCodeCantOffer[]=$OpGrpCode;
    $ArrOfOpGrpNameCantOffer[]=$OpGrpName;
    $ArrOfOpSpFlagCantOffer[]=$OpSpFlag;
    if($OpSpFlag=='NA' or $OpSpFlag=='')
    {
        $ArrOpSpecialCantOffer[]="Not Applicable";
    }
    elseif($OpSpFlag!='NA' and $OpSpFlag!='')
    {
        $ArrOpSpecialCantOffer[]=get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
    }
}

foreach($ArrOfOpGrpCodeCantOffer as $IndexCant1 => $SingleOpCodeCant)
{
    $EsOpCode="like '%|$ArrOfOpCodeCantOffer[$IndexCant1]|%'";
    $SqlSubMaster1="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode $EsOpCode and EntryStat='1'";
    $ResSubMaster1=fexecute($SqlSubMaster1);
    while($GetSubMaster1=farray_fetch($ResSubMaster1))
    {
        extract($GetSubMaster1);
        if($SubMasterId!=$ArrOfOpCodeCantOffer[$IndexCant1]."-".$EsId)
        {
            $ArrFrontCantSubMaster[]=$ArrOfOpGrpNameCantOffer[$IndexCant1]." - ".$EsName;
            $ArrFrontCantBackMaster[]=$ArrOfOpCodeCantOffer[$IndexCant1]."-".$EsId;
        }
    }
}
?>
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Cant Choose Subject Details</strong></div>
<div class="row">
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align: center;">No.</th>
            <th>Group Name - Subject Name</th>
            <th style="text-align: center;">Cant Choose <br> <input type="button" style="width:100px;" id="CheckCantAll" value="Select All" class="btn btn-primary btn-xs" onClick="CheckAllCant()" /></th>
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($ArrFrontCantSubMaster as $IndexCant2 => $CantSubName)
    {
        ?>
        <tr>
            <td style="text-align: center;"><?php echo ++$Counts; ?></td>
            <td><?php echo $CantSubName; ?></td>
            <td style="text-align: center;"><input type="checkbox" name="ArrOfCantOffer[]" id="ArrOfCantOffer_<?php echo $ArrFrontCantBackMaster[$IndexCant2]; ?>" value="<?php echo $ArrFrontCantBackMaster[$IndexCant2]; ?>" onclick='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#SaveMsg","",".body_overlay","CantChooseDisable","<?php echo $ArrFrontCantBackMaster[$IndexCant2]; ?>");'></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</div>
</div>