<?
    unset($ArrEsId);
    unset($ArrPSubEsId);
    unset($ArrChildEsId);
    unset($ArrEsName);
    $SqlExamSub1="select EsId, EsPSubId, EsType from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
    $ResExamSub1=fexecute($SqlExamSub1);
    while($DataExamSub1=farray_fetch($ResExamSub1))
    {
        extract($DataExamSub1);
        $EsPSubName="";
        if($EsType=='S' and $EsPSubId==0)
        {
            $EsPSubId=$EsId;
        }
        elseif($EsType!='S')
        {
            //$EsPSubName=get_val("select EsName from ExamSub where EsId='$EsPSubId' limit 1","EsName");
            //$EsPSubName=$EsPSubName." - ";
        }
        $ArrEsId[]=$EsId;
        $ArrPSubEsId[]=$EsPSubId;
        $ArrChildEsId[]=$ChildEsId=GetChildEsId($EsId);
        $CaptionArray=GetHeaderName($ChildEsId,'0','1');
        $ArrEsName[]=$EsPSubName."".implode(" - ",$CaptionArray);
    }
?>
<table id="myTable" class="table table-hover">
<thead>
    <tr>
        <th width="05%" style="text-align:center">Sr No.</th>
        <th width="40%">Subject</th>
        <th width="15%" style="text-align:center">Date</th>
        <th width="10%" style="text-align:center">Day</th>
        <th width="10%" style="text-align:center">Start Time</th>
        <th width="10%" style="text-align:center">End Time</th>
        <th width="6%" style="text-align:center">Serial No</th>
    </tr>
</thead>
<tbody>
<?
    $count=0;
    foreach($ArrPSubEsId as $Index => $SEsId)
    {
        $SEsName=$ArrEsName[$Index];
        $PEsId=$ArrEsId[$Index];
        $ChildEsId=$ArrChildEsId[$Index];
        $SqlCtExmTimeMaster="select ExmDate, ExmFrmTime, ExmToTime,EsSrNo from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SEsId' and ChildEsId='$ChildEsId' limit 1";
        $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
        $DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster);
        $EsSrNo='';
        $ETime='';
        $STime='';
        $ExmToTime='';
        $ExmFrmTime='';
        $ExmDate='';
        extract($DataCtExmTimeMaster);
        $STime="FrmTime_".$SEsId."_".$PEsId;
        $$STime=$ExmFrmTime;
        $ETime="ToTime_".$SEsId."_".$PEsId;
        $$ETime=$ExmToTime;

    ?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><?echo ++$count;?></td>
            <td style="vertical-align:middle;"><?echo $SEsName;?></td>
            <td style="text-align:center">
                <input class="form-control input-sm"  type="date" name="D_<?echo $SEsId."_".$PEsId;?>" id="D_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmDate;?>" onchange='ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#Day_<?echo $SEsId."_".$PEsId;?>","",".body_overlay","ShowDays",this.value);' />
                <input type="hidden" name="OldD_<?echo $SEsId."_".$PEsId;?>" id="OldD_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmDate;?>" />
            </td>
            <td style="text-align:center" id="Day_<?echo $SEsId."_".$PEsId;?>">
               <? echo date("l",strtotime($ExmDate));?>
            </td>
            <td style="text-align:center">
                <? SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$SEsId."_".$PEsId.", ToTime_".$SEsId."_".$PEsId.")","",$STime,$STime); ?>
                <input type="hidden" name="OldFrmTime_<?echo $SEsId."_".$PEsId;?>" id="OldFrmTime_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmFrmTime;?>" />
            </td>
            <td style="text-align:center">
                <? SelectTime("1","","form-control input-sm","",$disabled,$condition,"return ChkTime(FrmTime_".$SEsId."_".$PEsId.", ToTime_".$SEsId."_".$PEsId.")","",$ETime,$ETime); ?>
                <input type="hidden" name="OldToTime_<?echo $SEsId."_".$PEsId;?>" id="OldToTime_<?echo $SEsId."_".$PEsId;?>" value="<?echo $ExmToTime;?>" />
            </td>
            <td style="text-align:center">
                <input type="text"  name="SerialNo_<?echo $SEsId."_".$PEsId;?>" value="<? echo $EsSrNo;?>" 
                class="form-control input-sm"> 
                <input type="hidden" name="OldSerialNo_<?echo $SEsId."_".$PEsId;?>" id="OldSerialNo_<?echo $SEsId."_".$PEsId;?>" value="<?echo $EsSrNo;?>" />
            </td>

            <input type="hidden" name="ArrEsId[]" value="<?echo $SEsId;?>"/>
            <input type="hidden" name="ArrPprEsId[]" value="<?echo $PEsId;?>"/>
        </tr>
    <?
    }
?>
</tbody>
</table>