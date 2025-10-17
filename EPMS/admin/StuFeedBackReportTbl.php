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
height: 40px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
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
}
?>
<div class="col-md-8 col-md-offset-2">
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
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
        </tr>
    </thead>
    <tbody>
        <?
            $CdSpFlag = get_val("select CdCode from codes where CdType='GR_HTYPE' and CdId='$Gri_HType' limit 1","CdCode");
            $UId = get_val("select AutoId from codes where CdType='GR_SHTYPE' and CdSpFlag='$CdSpFlag' and CdId='$Gri_SHType' limit 1","AutoId");
            /*$FeedbackHeads="SELECT * from CtFeedbackHeads where ParticularsStat='1' order by FhOrder";
            $ResFeedbackHeads=fexecute($FeedbackHeads);
            ///unset($ArrFhId); unset($ArrParticulars);
            $Count=0;
            while($GetFeedbackHeads=farray_fetch($ResFeedbackHeads))*/

            $AssFeedbackHeads="select * from CtAssignFeedbackHeads where FHeadTyp='$Gri_HType' and FSubHTyp='$Gri_SHType' order by AssFhId";
            $ResAssFeedbackHeads=fexecute($AssFeedbackHeads);
            $Count=0;
            while($GetAssFeedbackHeads=farray_fetch($ResAssFeedbackHeads))
            {
                ++$Count;
                extract($GetAssFeedbackHeads);
                $Particulars = get_val("select Particulars from CtFeedbackHeads where FhId='$FhId' and ParticularsStat='1' and EntryStat='E' limit 1","Particulars");
                ///$ArrFhId[]=$FhId;///$ArrParticulars[]=$Particulars;
        ?>
            <tr>
                <td style="text-align: center;vertical-align: middle;"><? echo $Count; ?></td>
                <td style="text-align: left;vertical-align: middle;"><? echo $Particulars; ?></td>
                <td style="text-align: center;vertical-align: middle;">
                    <?
                    $StatisSql = "SELECT count(*) as cnt FROM `CtFeedbackMasterChild` where `FmId`IN (SELECT FmId FROM `CtFeedbackMaster` WHERE `FeedHeadTyp`='$Gri_HType' and `FeedSubHTyp`='$Gri_SHType') and FhId='$FhId' and FbPoint='1' and FbStat='1'";
                    echo $StatisCnt = get_val($StatisSql,"cnt");
                    ?>
                </td>
                <td style="text-align: center;vertical-align: middle;">
                    <?
                    $UnStatisSql = "SELECT count(*) as cnt FROM `CtFeedbackMasterChild` where `FmId`IN (SELECT FmId FROM `CtFeedbackMaster` WHERE `FeedHeadTyp`='$Gri_HType' and `FeedSubHTyp`='$Gri_SHType') and FhId='$FhId' and FbPoint='2' and FbStat='1'";
                    echo $UnStatisCnt = get_val($UnStatisSql,"cnt");
                    ?>
                </td>
            </tr>
        <?
            }
            if ($Count==0) 
            {
                ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
                <script>$("#Entpdf").prop("disabled", true);</script>
                <?
            }
        ?>
    </tbody>
    </table>
</div>