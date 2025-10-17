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
    $GetBufferValue=get_val("select BufferValue from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$ChildSubId'  and QpAnsStat='1' and EntryStat='E' limit 1","BufferValue");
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
            <!-- <input type="text" class="BunddleSzInput" id="BffStudentCount_<?echo $EsPprId;?>" name="BffStudentCount_<?echo $EsPprId;?>" value="<? echo $GetBufferValue; ?>" readonly/> -->
            <span><? echo $GetBufferValue; ?></span>
        </td>
    <?
    foreach($ArrCdId as $Key=>$SingleVal)
    {
        $Size=$ArrCdDesc[$Key];
        $Value=$ArrBundleSizeVal[$Key];
        $InpBunddleSize = "B_".$Size."_".$EsId."_".$Paper;
        if($StudentCount==0){$Value = "-";}
    ?>
        <td style="text-align: center">
            <span><? echo $Value; ?></span>
            <!-- <input type="text" class="BunddleInput" name="<?//echo $InpBunddleSize;?>" value="<? //echo $Value; ?>"/> -->
        </td>
    <?
    }
    if($StudentCount==0 && $QpAnsBundSrFrm=='' && $QpAnsBundSrTo=='')
    {
        $Value = "-";
        $QpAnsBundSrFrm = "-";
        $QpAnsBundSrTo = "-";
    }
    ?>
    <td style="text-align: center">
        <!-- <input type="text" class="BunddleInput" id="FrmSrNo_<?echo $EsPprId;?>" name="FrmSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrFrm; ?>"/> -->
        <span><? echo $QpAnsBundSrFrm; ?></span>
    </td>
    <td style="text-align: center">
        <!-- <input type="text" class="BunddleInput" id="ToSrNo_<?echo $EsPprId;?>" name="ToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>"/> -->
        <span><? echo $QpAnsBundSrTo; ?></span>
    </td>
</tr>
<?
}
if($Count==0)
{
?> 
    <tr>
        <td style="text-align:center;color:red" colspan="14">No Records Found...!</td> 
    </tr>
    <script>$("#Entpdf").prop("disabled", true);</script>
<?
}
?>