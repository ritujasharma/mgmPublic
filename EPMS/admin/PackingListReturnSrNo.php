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

    $StudentCount=get_val("select count(*) as No_of_students from ExamForms where SnNo='$sel_session' and EfCent='$sel_center' and ExmId='$ExmId' and EfAprEsId like '%$EsId%'","No_of_students");
                

    $QpAnsBundSrFrm=get_val("select QpAnsBundSrFrm from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrFrm");
    $QpAnsBundSrTo=get_val("select QpAnsBundSrTo from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundSrTo");
    $QpAnsBundCount=get_val("select QpAnsBundCount from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper'  and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundCount");

    $BufferValue=get_val("select BufferValue from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper'  and QpAnsStat='1' and EntryStat='E' limit 1","BufferValue");

    $QpAnsBundUsed=get_val("select QpAnsBundUsed from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundUsed");

    $QpAnsBundUnUsed=get_val("select QpAnsBundUnUsed from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and EsId='$EsId' and Paper='$Paper' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsBundUnUsed");

    $ArrBundleSizeVal1=array_filter(explode("|",$QpAnsBundCount),'is_numeric');
    
    unset($ArrBundleSizeVal);
    foreach($ArrBundleSizeVal1 as $Val)
    {
        $ArrBundleSizeVal[]=$Val;
    }
    /*$GetBufferValue=get_val("select BufferValue from ExmQpAnsMaster where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and EmId='$EmId'","BufferValue");*/
    $EsPprId = $EsId."_".$Paper;
?>
    <tr>
        <td  style="text-align: center"><?echo ++$Count;?></td>
        <td><?echo $GetDate." (".date("l", strtotime($GetCtDate)).")" ;?></td>
        <td style="text-align: center"><?echo $Stime ." To " .$Etime ;?></td>
        <td><?echo $ExmSession;?></td>
        <td><?echo $EsName;?></td>
        <td><?echo $paper_name;?></td>
        <td style="text-align: center"><?echo $StudentCount;?></td>
        <td style="text-align: center">
            <input type="text" class="BunddleSzInput" id="BffStudentCount_<?echo $EsPprId;?>" name="BffStudentCount_<?echo $EsPprId;?>" value="<? echo $BufferValue; ?>" readonly/>
        </td>
        <!--  <script type="text/javascript">
            CalBuffVal('<?echo $StudentCount;?>','BffStudentCount_<?echo $EsPprId;?>','<?echo $QpAnsMBuffer;?>');
        </script> -->
        <?
        if($QpAnsBundSrFrm=="" and $QpAnsBundSrTo=="")
        {
            $disabled = "disabled";
        }
        elseif($QpAnsBundSrFrm!="" and $QpAnsBundSrTo!="")
        {
            $disabled= "enabled" ;
        }
    ?>
        <td style="text-align: center">
            <input type="text" class="BunddleInput" name="BunddleUsed_<?echo $EsPprId;?>" id="BunddleUsed_<?echo $EsPprId;?>" value="<? echo $QpAnsBundUsed; ?>" />
        </td>   
        <td style="text-align: center">
            <input type="text" class="BunddleInput" name="BunddleUnUsed_<?echo $EsPprId;?>"  id="BunddleUnUsed_<?echo $EsPprId;?>" value="<? echo $QpAnsBundUnUsed; ?>" />
        </td>
        <td style="text-align: center">
            <input type="text" class="BunddleInput" id="FrmSrNo_<?echo $EsPprId;?>" name="FrmSrNo_<?echo $EsPprId;?>" onkeyup="CalToSrNo('BffStudentCount_<?echo $EsPprId;?>',this.value,'ToSrNo_<?echo $EsPprId;?>');" value="<? echo $QpAnsBundSrFrm; ?>"  readonly />
        </td>
        <td style="text-align: center">
            <input type="text" class="BunddleInput" id="ToSrNo_<?echo $EsPprId;?>" name="ToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>"  readonly />
        </td>

        <input type="hidden" name="OldUsed_<?echo $EsPprId;?>" value="<? echo $QpAnsBundUsed; ?>" />
        <input type="hidden" name="OldUnused_<?echo $EsPprId;?>" value="<? echo $QpAnsBundUnUsed; ?>" />
    </tr>
    <input type="hidden" name="ArrEsId[]" value="<? echo $EsId; ?>" />
    <input type="hidden" name="ArrPaper[]" value="<? echo $Paper; ?>" />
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
?>