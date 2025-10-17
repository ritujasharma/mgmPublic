<?php
$SqlEsOptions="select OpCode, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId'";
$ResEsOptions=fexecute($SqlEsOptions);
while($GetEsOptions=farray_fetch($ResEsOptions))
{
    extract($GetEsOptions);
    $ArrOfOpCodeMustOffer[]=$OpCode;
    $ArrOfOpGrpCodeMustOffer[]=$OpGrpCode;
    $ArrOfOpGrpNameMustOffer[]=$OpGrpName;
    $ArrOfOpSpFlagMustOffer[]=$OpSpFlag;
    if($OpSpFlag=='NA' or $OpSpFlag=='')
    {
        $ArrOpSpecialMustOffer[]="Not Applicable";
    }
    elseif($OpSpFlag!='NA' and $OpSpFlag!='')
    {
        $ArrOpSpecialMustOffer[]=get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
    }
}

foreach($ArrOfOpGrpCodeMustOffer as $IndexMust1 => $SingleOpCodeMust)
{
    $EsOpCode="like '%|$ArrOfOpCodeMustOffer[$IndexMust1]|%'";
    $SqlSubMaster1="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode $EsOpCode and EntryStat='1'";
    $ResSubMaster1=fexecute($SqlSubMaster1);
    while($GetSubMaster1=farray_fetch($ResSubMaster1))
    {
        extract($GetSubMaster1);
        if($SubMasterId!=$ArrOfOpCodeMustOffer[$IndexMust1]."-".$EsId)
        {
            $ArrFrontMustSubMaster[]=$ArrOfOpGrpNameMustOffer[$IndexMust1]." - ".$EsName;
            $ArrFrontMustBackMaster[]=$ArrOfOpCodeMustOffer[$IndexMust1]."-".$EsId;
        }
    }
}
?>
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Must Choose Subject Details</strong></div>
<div class="row">
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align: center;">No.</th>
            <th>Group Name - Subject Name</th>
            <th style="text-align: center;">Must Choose <br> <input type="button" style="width:100px;" id="CheckMustAll" value="Select All" class="btn btn-primary btn-xs" onClick="CheckAllMust()" />
            </th>
            
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($ArrFrontMustSubMaster as $IndexMust2 => $MustSubName)
    {
        ?>
        <tr>
            <td style="text-align: center;"><?php echo ++$Counts; ?></td>
            <td><?php echo $MustSubName; ?></td>
            <td style="text-align: center;"><input type="checkbox" name="ArrOfMustOffer[]" id="ArrOfMustOffer_<?php echo $ArrFrontMustBackMaster[$IndexMust2]; ?>" value="<?php echo $ArrFrontMustBackMaster[$IndexMust2]; ?>" onclick='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#SaveMsg","",".body_overlay","MustChooseDisable","<?php echo $ArrFrontMustBackMaster[$IndexMust2]; ?>");'></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</div>
</div>