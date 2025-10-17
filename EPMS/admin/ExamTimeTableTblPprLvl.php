<?
unset($ArrEsId);
unset($ArrEsName);
unset($ArrPprEsId);
unset($ArrPprEsName);
$SqlExamSub1="select EsId, EsCode, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and CfCoreSub='N' and EntryStat='1' order by EsPrint"; // Print order change by Swapnil 12/01/24
$ResExamSub1=fexecute($SqlExamSub1);
while($DataExamSub1=farray_fetch($ResExamSub1))
{
    extract($DataExamSub1);
    //Subject Level EsId (EsType => S)
    $SEsId=$EsId;
    $SEsName=$EsName;
    //Query To Fetch Part EsId...
    $SqlExamSub2="select EsId from ExamSub where EsType='E' and EsParent='$SEsId' and EsThPr='EX' and EntryStat='1'";
    $ResExamSub2=fexecute($SqlExamSub2);
    while($DataExamSub2=farray_fetch($ResExamSub2))
    {
        extract($DataExamSub2);
        $EEsId=$EsId;
        //Query To Fetch Head EsId...
        $SqlExamSub3="select EsId from ExamSub where EsType='H' and EsParent='$EEsId' and EsThPr='TH' and EntryStat='1'";
        $ResExamSub3=fexecute($SqlExamSub3);
        while($DataExamSub3=farray_fetch($ResExamSub3))
        {
            extract($DataExamSub3);
            $HEsId=$EsId;
            //Query To Fetch Paper EsId...
            $SqlExamSub4="select EsId, EsName, EsThPr from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1'";
            $ResExamSub4=fexecute($SqlExamSub4);
            while($DataExamSub4=farray_fetch($ResExamSub4))
            {
                extract($DataExamSub4);
                $ArrEsId[]=$SEsId;
                $ArrEsName[]=$SEsName;
                $ArrPprEsId[]=$EsId;
                $ArrPprEsName[]=$EsName;
                //$ArrPprEsThPr[]=$EsThPr;
            }
        }
    }
}
?>
<table id="myTable" class="table table-hover">
<thead>
    <tr>
        <th width="05%" style="text-align:center">Sr No.</th>
        <th width="30%">Subject</th>
        <th width="20%">Paper</th>
        <th width="15%" style="text-align:center">Date</th>
        <th width="15%" style="text-align:center">Start Time</th>
        <th width="15%" style="text-align:center">End Time</th>
    </tr>
</thead>
<tbody>
<?
    $count=0;
    foreach($ArrEsId as $Index => $SEsId)
    {
        $SEsName=$ArrEsName[$Index];
        $PEsId=$ArrPprEsId[$Index];
        $PEsName=$ArrPprEsName[$Index];
        $ChildEsId=GetChildEsId($PEsId);
        $SqlCtExmTimeMaster="select ExmDate, ExmFrmTime, ExmToTime from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SEsId' and ChildEsId='$ChildEsId' limit 1";
        $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
        $DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster);
        extract($DataCtExmTimeMaster);
        $STime="FrmTime_".$SEsId."_".$PEsId;
        $$STime=$ExmFrmTime;
        $ETime="ToTime_".$SEsId."_".$PEsId;
        $$ETime=$ExmToTime;
    ?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><?echo ++$count;?></td>
            <td style="vertical-align:middle;"><?echo $SEsName;?></td>
            <td style="vertical-align:middle;"><?echo $PEsName;?></td>
            <td style="text-align:center">
                <input class="form-control input-sm"  type="date" name="D_<?echo $SEsId."_".$PEsId;?>" id="D_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmDate;?>" />
                <input type="hidden" name="OldD_<?echo $SEsId."_".$PEsId;?>" id="OldD_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmDate;?>" />
            </td>
            <td style="text-align:center">
                <? SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$SEsId."_".$PEsId.", ToTime_".$SEsId."_".$PEsId.")","",$STime,$STime); ?>
                <input type="hidden" name="OldFrmTime_<?echo $SEsId."_".$PEsId;?>" id="OldFrmTime_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmFrmTime;?>" />
            </td>
            <td style="text-align:center">
                <? SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$SEsId."_".$PEsId.", ToTime_".$SEsId."_".$PEsId.")","",$ETime,$ETime); ?>
                <input type="hidden" name="OldToTime_<?echo $SEsId."_".$PEsId;?>" id="OldToTime_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmToTime;?>" />
            </td>

            <input type="hidden" name="ArrEsId[]" value="<?echo $SEsId;?>"/>
            <input type="hidden" name="ArrPprEsId[]" value="<?echo $PEsId;?>"/>
        </tr>
    <?
    }
?>
</tbody>
</table>