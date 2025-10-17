<?php
$SqlTimeTbl="select * from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and ExmDate='$sel_exam_date'";

$ResTimeTbl=fexecute($SqlTimeTbl);
$Count=0;
unset($$ArrBundlSize);
while($GetTimeTbl=farray_fetch($ResTimeTbl))
{
    extract($GetTimeTbl);

    $EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
    $EsCode=get_val("select EsCode from ExamSub where EsId='$EsId' limit 1","EsCode");

    $ArrChildSub = array_filter(explode("|", $ChildEsId));
    $ArrCnt = count($ArrChildSub);
    $ChildSubId = $ArrChildSub[$ArrCnt];
    $ChildSubjectName = get_val("select EsName from ExamSub where EsId='$ChildSubId'  and EntryStat='1' limit 1","EsName");

    $StudentCount=get_val("select count(*) as No_of_students from ExamForms where SnNo='$sel_session' and EfCent='$sel_center' and ExmId='$ExmId' and EfAprEsId like '%$EsId%'","No_of_students");
   
    $QpAnsBundSrFrm=get_val("select QpAnsBundSrFrm from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$ChildSubId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrFrm");
    $QpAnsBundSrTo=get_val("select QpAnsBundSrTo from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$ChildSubId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrTo");
    $QpAnsBundCount=get_val("select QpAnsBundCount from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$ChildSubId'  and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundCount");
    $ArrBundleSizeVal1=array_filter(explode("|",$QpAnsBundCount),'is_numeric');
                
    if($QpAnsBundSrFrm=='' and $QpAnsBundSrTo=='' and $QpAnsBundCount=='')
    {
        ?><script>$("#Entpdf").prop("disabled", true);</script><?
    }

    unset($ArrBundleSizeVal);
    foreach($ArrBundleSizeVal1 as $Val)
    {
        $ArrBundleSizeVal[]=$Val;
    }
    /*$GetBufferValue=get_val("select BufferValue from ExmQpAnsMaster where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and EmId='$EmId'","BufferValue");*/
    $EsPprId = $EsId."_".$ChildSubId;
    ?>
        <tr>
            <td style="text-align: center"><?echo ++$Count;?></td>
            <td><?echo $ExmDate." (".date("l", strtotime($ExmDate)).")" ;?></td>
            <td style="text-align: center"><?echo $ExmFrmTime ." To " .$ExmToTime ;?></td>
            <td style="text-align: center"><?if ($ExmSession==''){echo $ExmSession='-';}else{echo $ExmSession;}?></td>
            <td><?echo $EsName;?></td>
            <td><?echo $ChildSubjectName;?></td>
            <td style="text-align: center"><?echo $StudentCount;?></td>
            <td style="text-align: center">
                <? $Actcnt = CalBuffVal($QpAnsMBuffer,$StudentCount); ?>
                <input type="hidden" class="BunddleSzInput" id="BffStudentCount_<?echo $EsPprId;?>" name="BffStudentCount_<?echo $EsPprId;?>" value="<? echo $Actcnt; ?>" readonly/>
            </td>
        <?
            if($QpAnsMType=="1")
            {
                $disabled = "disabled";
            }
            elseif($StudentCount==0)
            {
                $disabled = "disabled";
            }
            elseif($StudentCount>0)
            {
                $disabled= "enabled" ;
            }
        ?>
        <?CalculateBunddle($Actcnt,$ArrCdDesc,$EsId,$Paper);?>
        <?
           /* foreach($ArrCdId as $Key=>$SingleVal)
            {
                $Size=$ArrCdDesc[$Key];
                $Value=$ArrBundleSizeVal[$Key];
                $InpBunddleSize = "B_".$Size."_".$EsId."_".$ChildSubId;
                $OldInpBunddleSize = "OldB_".$Size."_".$EsId."_".$ChildSubId;
        ?>
                <td style="text-align: center">
                    <input type="text" class="BunddleInput" name="<?echo $InpBunddleSize;?>" value="<? echo $Value; ?>" <?echo $disabled;?> />
                </td>
                <input type="hidden" name="<?echo $OldInpBunddleSize;?>" value="<? echo $Value; ?>" />
        <?
            }*/
        ?>
            <td style="text-align: center">
                <input type="text" class="TxtInp BunddleInput" id="FrmSrNo_<?echo $EsPprId;?>" name="FrmSrNo_<?echo $EsPprId;?>" onkeyup="CalToSrNo('BunddleBffStudentCount_<?echo $EsPprId;?>',this.value,'ToSrNo_<?echo $EsPprId;?>');" value="<? echo $QpAnsBundSrFrm; ?>"  <?echo $disabled;?> />
            </td>
            <td style="text-align: center">
                <input type="text" class="BunddleInput" id="ToSrNo_<?echo $EsPprId;?>" name="ToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>"  <?echo $disabled;?> />
            </td>

            <input type="hidden" name="OldFrmSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrFrm; ?>" />
            <input type="hidden" name="OldToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>" />
        </tr>
        <input type="hidden" name="ArrEsId[]" value="<? echo $EsId; ?>" />
        <input type="hidden" name="ArrPaper[]" value="<? echo $ChildSubId; ?>" />
        <input type="hidden" name="StuCnt_<?echo $EsPprId;?>" value="<? echo $StudentCount; ?>" />
        <input type="hidden" name="ArrEmId[]" value="<? echo $EmId; ?>" />
        <?
}
if($Count==0)
{
?>  
<tr>
    <td style="text-align:center;color:red" colspan="13">No Records Found...!</td>
</tr>
<script>$("#Entpdf").prop("disabled", true);</script>
<?
}