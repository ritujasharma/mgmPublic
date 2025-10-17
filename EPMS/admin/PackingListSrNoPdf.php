<?php
$SqlTimeTbl="select * from CtTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and Date_sr_no='$sel_exam_date'";
$ResTimeTbl=fexecute($SqlTimeTbl);
$Count=0;
unset($$ArrBundlSize);
while($GetTimeTbl=farray_fetch($ResTimeTbl))
{
    extract($GetTimeTbl);
    $GetCtDate=get_val("select date_of_exam from CtDateMaster where SnNo='$SnNo' and ExmId='$ExmId' and sr_no='$Date_sr_no'","date_of_exam");
    $GetDate=date("d/m/Y", strtotime($GetCtDate));
  
    $SqlTime="select * from CtTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and SrNo='$Time_sr_no'";
    $ResTime=fexecute($SqlTime);
    $GetTime=farray_fetch( $ResTime);
    extract($GetTime);

    $ExmSession=get_val("select CdDesc from codes where CdType='Exm_Sessn' and CdCode='$Exm_session' limit 1","CdDesc"); // Morning | Evening
    
    $EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
    $EsCode=get_val("select EsCode from ExamSub where EsId='$EsId' limit 1","EsCode");

    $paper_name=get_val("select EsName from ExamSub where EsId='$Paper'","EsName");
    $paper_code=get_val("select EsThPr from ExamSub where EsId='$Paper'","EsThPr");

    ///$StudCountSql = "select count(*) as No_of_students from ExamForms where SnNo='$sel_session' and EfCent='$sel_center' and ExmId='$ExmId' and EfAprEsId like '%$EsId%'";

    /*To Get CenterWise Students Count Based On Registration*/
    $StudCountSql = "SELECT No_of_students FROM `CtAssign_student_th` WHERE SnNo='$sel_session' and ExmId='$ExmId' and CenterId='$sel_center' and EntryStat ='1'";

    $StudentCount=get_val($StudCountSql,"No_of_students");

    $QpAnsBundSrFrm=get_val("select QpAnsBundSrFrm from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrFrm");
    $QpAnsBundSrTo=get_val("select QpAnsBundSrTo from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrTo");
    $QpAnsBundCount=get_val("select QpAnsBundCount from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper'  and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundCount");
    $ArrBundleSizeVal1=array_filter(explode("|",$QpAnsBundCount),'is_numeric');
    
    unset($ArrBundleSizeVal);
    foreach($ArrBundleSizeVal1 as $Val)
    {
        $ArrBundleSizeVal[]=$Val; //set array from 1 index
    }

    ///$BufferValueSql = "select BufferValue from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper'  and QpAnsStat='1' and EntryStat='E' limit 1";

    /*To Get CenterWise Students BufferCount Based On Registration*/
    $BufferValueSql = "select BufferValue from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and QpAnsStat='1' and EntryStat='E' limit 1";

    $GetBufferValue=get_val($BufferValueSql,"BufferValue");
    $EsPprId = $EsId."_".$Paper;
?>
<tr>
    <td  style="text-align: center"><?echo ++$Count;?></td>
    <td><?echo $GetDate." (".date("l", strtotime($GetCtDate)).")" ;?></td>
    <td style="text-align: center"><?echo $Stime ." To " .$Etime ;?></td>
    <td><?echo $ExmSession;?></td>
    <td><?echo $EsName;?></td>
    <td style="text-align: center"><?echo $paper_name;?></td>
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
<?}
if($Count==0)
{
?> <tr><td style="text-align:center;color:red" colspan="14">No Records Found...!</td> </tr>
<script>$("#Entpdf").prop("disabled", true);</script><?
}
?>