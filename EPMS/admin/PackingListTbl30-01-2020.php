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
<script type="text/javascript">
    $(function()
    {
        $('input[class^="TxtInp"]').change(function() 
        {
            var $current = $(this);
            $('input[class^="TxtInp"]').each(function() 
            {   
                if ($current.val()!='') 
                {
                    if ($(this).val() == $current.val() && $(this).attr('id') != $current.attr('id'))
                    {
                        $current.val('');
                        $current.css('outline','red');
                        alert('Duplicate serial no found!');
                        return false;
                    }
                }
            });
        });
    });
    function CalToSrNo(id,val,res_id) 
    {
        var BffStuCnt = document.getElementById(id).value;
        if(val=='')
        {
            document.getElementById(res_id).value ='';
        }
        else if(BffStuCnt!='' && val!='')
        {
            var result = parseInt(BffStuCnt) + parseInt(val);
            if (!isNaN(result)) 
            {
                document.getElementById(res_id).value = result;
            }
        }
        else
        {}
    }
</script>
<?
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq";
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
?>
    <input type="hidden" name="ArrCdId[]" value="<? echo $CdId; ?>" />
    <input type="hidden" name="ArrCdDesc[]" value="<? echo $CdDesc; ?>" />
<?
}
?>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th  style="text-align: center">Sr No</th>
            <th>Date</th>
            <th style="text-align: center">Time</th>
            <th>Session</th>
            <th>Subject Name</th>
            <th>Paper Name</th>
            <th style="text-align: center">Student Count</th>
            <th style="text-align: center">#</th>
        <?
            foreach($ArrCdId as $Key=>$SingleVal)
            {
                $Size=$ArrCdDesc[$Key];
        ?>
                <th style="text-align: center"><?echo $Size;?></th>
        <?
            }
        ?>
            <th style="text-align: center">From SrNo</th>
            <th style="text-align: center">To SrNo</th>
        </tr>
    </thead>
    <tbody>
    <?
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
                <input type="text" class="BunddleSzInput" id="BffStudentCount_<?echo $EsPprId;?>" name="BffStudentCount_<?echo $EsPprId;?>" value="<? echo $StudentCount; ?>" readonly/>
            </td>
            <script type="text/javascript">
                CalBuffVal('<?echo $StudentCount;?>','BffStudentCount_<?echo $EsPprId;?>','<?echo $QpAnsMBuffer;?>');
            </script>
            <?if($StudentCount==0)
            {$disabled = "disabled";}elseif($StudentCount>0){$disabled= "enabled" ;}?>
    <?
            foreach($ArrCdId as $Key=>$SingleVal)
            {
				$Size=$ArrCdDesc[$Key];
                $Value=$ArrBundleSizeVal[$Key];
                $InpBunddleSize = "B_".$Size."_".$EsId."_".$Paper;
                $OldInpBunddleSize = "OldB_".$Size."_".$EsId."_".$Paper;
    ?>
                <td style="text-align: center">
                    <input type="text" class="BunddleInput" name="<?echo $InpBunddleSize;?>" value="<? echo $Value; ?>" <?echo $disabled;?> />
                </td>
                <input type="hidden" name="<?echo $OldInpBunddleSize;?>" value="<? echo $Value; ?>" />
    <?
            }
    ?>
            <td style="text-align: center">
                <input type="text" class="TxtInp BunddleInput" id="FrmSrNo_<?echo $EsPprId;?>" name="FrmSrNo_<?echo $EsPprId;?>" onkeyup="CalToSrNo('BffStudentCount_<?echo $EsPprId;?>',this.value,'ToSrNo_<?echo $EsPprId;?>');" value="<? echo $QpAnsBundSrFrm; ?>"  <?echo $disabled;?> />
            </td>
            <td style="text-align: center">
                <input type="text" class="BunddleInput" id="ToSrNo_<?echo $EsPprId;?>" name="ToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>"  <?echo $disabled;?> />
            </td>

            <input type="hidden" name="OldFrmSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrFrm; ?>" />
            <input type="hidden" name="OldToSrNo_<?echo $EsPprId;?>" value="<? echo $QpAnsBundSrTo; ?>" />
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
            <script>$("#Entpdf").prop("disabled", true);</script><?
        }
    ?>
    </tbody>
</table>
