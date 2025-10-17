<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
}
</style>
<?
$FeedbackLable="select * from codes where CdType='FEEDBCK' order by CdSeq";
$ResFeedbackLable=fexecute($FeedbackLable);
unset($ArrCdId); unset($ArrCdDesc);
while($GetFeedBackLable=farray_fetch($ResFeedbackLable))
{
    extract($GetFeedBackLable);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
?>
    <input type="hidden" name="ArrCdId[]" value="<? echo $CdId; ?>" />
    <input type="hidden" name="ArrCdDesc[]" value="<? echo $CdDesc; ?>" />
<?
}
?>
<table id="abc" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th  style="text-align: center">Sr No</th>
            <th>Particulars</th>
        <?
            foreach($ArrCdId as $Key=>$SingleVal)
            {
                $FLable=$ArrCdDesc[$Key];
        ?>
                <th style="text-align: center"><?echo $FLable;?></th>
        <?
            }
        ?>
            <th style="text-align:center">If Unsatisfied give Reason</th>
        </tr>
    </thead>
    <tbody>
    <?
        $CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
		$UId = get_val("select AutoId from codes where CdType='GR_SHTYPE' and CdSpFlag='$CdSpFlag' and CdId='$Gri_SHType' limit 1","AutoId");
        ///echo $FeedbackHeads="select * from CtFeedbackHeads where UId='$UId' order by FhOrder";
        $AssFeedbackHeads="select * from CtAssignFeedbackHeads where FHeadTyp='$Gri_HType' and FSubHTyp='$Gri_SHType' order by AssFhId";
        $ResAssFeedbackHeads=fexecute($AssFeedbackHeads);
        ///unset($ArrFhId); unset($ArrParticulars);
        $Count=0;
        while($GetAssFeedbackHeads=farray_fetch($ResAssFeedbackHeads))
        {
            ++$Count;
            extract($GetAssFeedbackHeads);
            ///$ArrFhId[]=$FhId;///$ArrParticulars[]=$Particulars;
            $Particulars = get_val("select Particulars from CtFeedbackHeads where FhId='$FhId' and ParticularsStat='1' and EntryStat='E' limit 1","Particulars");
        ?>
            <tr>
                <td style="text-align: center;"><? echo $Count; ?></td>
                <td><? echo $Particulars; ?></td>
                <?
                    foreach($ArrCdId as $Key=>$SingleVal)  //array of FeedBackTypes
                    {
                        $FeedBackId=$ArrCdId[$Key];
                        $FLable=$ArrCdDesc[$Key];

                        $GetFmId = get_val("select FmId from `CtFeedbackMaster` where `GId`='$GId' and `EsId` = '$sel_subject' and `RgNo`='$RgNo' and `FeedHeadTyp` = '$Gri_HType' AND `FeedSubHTyp` = '$Gri_SHType' and FeedMStat='1' and EntryStat='E' limit 1","FmId");
                
                        $GetFbPoint = get_val("select FbPoint from CtFeedbackMasterChild where FmId='$GetFmId' and FhId='$FhId' and GId='$GId' and FbStat='1' and EntryStat='E' limit 1","FbPoint");

                        $GetFbReason = get_val("select FbReason from CtFeedbackMasterChild where FmId='$GetFmId' and FhId='$FhId' and GId='$GId' and FbStat='1' and EntryStat='E'limit 1","FbReason");

                        $FbPoint = $FeedBackId;
                    ?>
                        <td style="text-align: center">
                            <input type="radio" name="radio_<?echo $FhId;?>" value="<?echo $FeedBackId;?>" required <? if($GetFbPoint!="" and $GetFbPoint==$FbPoint){//if($GetFbPoint!=""){?> checked <?}?> onchange="return FeedBackReason(this.value,'<? echo $FhId;?>');">
                            <input type="hidden" name="Oldradio_<?echo $FhId;?>" value="<? echo $GetFbPoint; ?>" />
                        </td>
                    <?
                        if($FeedBackId=='2')
                        { //if Unsatisfied then show reason textfield
                    ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <input type="text" name="FeedBackReason_<?echo $FhId;?>" id="FeedBackReason_<?echo $FhId;?>" value="" <?echo $disabled;?> />
                            <input type="hidden" name="OldFeedBackReason_<?echo $FhId;?>" value="<? echo $GetFbReason; ?>" />
                        </td>
                        <script>
                            $("#FeedBackReason_<?echo $FhId;?>").attr('disabled',true);
                            $("#FeedBackReason_<?echo $FhId;?>").val("<?echo $GetFbReason;?>");
                        </script>
                    <?
                        }
                    }
                ?>
            </tr>
            <input type="hidden" name="ArrFhId[]" value="<? echo $FhId; ?>" />
            <input type="hidden" name="ArrParticulars[]" value="<? echo $Particulars; ?>" />
    <?
        }
        if($Count==0)
        {
    ?>  
            <tr>
                <td style="text-align:center;color:red" colspan="13">No Records Found...!</td>
            </tr>
            <script>$("#Entpdf").prop("disabled", true);</script><?
        }
    ?>
    </tbody>
</table>
<script type="text/javascript">

function FeedBackReason(FeedBackReasonval,FhId)
{
    if(FeedBackReasonval=='2')
    {
        $("#FeedBackReason_"+FhId).attr('disabled',false);
    }
    else
    {
        $("#FeedBackReason_"+FhId).attr('disabled',true);$("#FeedBackReason_"+FhId).val('');
    }
}
</script>
