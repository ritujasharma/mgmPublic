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
define("Bunddle1", 30); define("Bunddle2", 15);
$clg_name=get_val("select concat(CgCode ,' - ', CgName)as CgName from Colleges where CgId='$sel_center'","CgName");
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq ASC";
$ResBunsize=fexecute($BundleSize);
unset( $ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
//print_r($ArrCdDesc);
?>
<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;" width="100%">
    <tr>
        <td width="4%"><?echo $sel_center;?></td>
        <td><?echo $clg_name;?></td>
    </tr>
</table>
<br>
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th  style="text-align: center">Sr No</th>
            <th>Date</th>
            <th style="text-align: center">Time</th>
            <th>Session</th>
            <th>Subject Name</th>
            <th>Subject Code</th>
            <th>Student Count</th>
            <?foreach($ArrCdId as $Key=>$SingleVal)
            {
             $Size=$ArrCdDesc[$Key];
             ?>
             <th><?echo $Size;?></th>
             <?
            }?>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlTimeTbl="select * from CtTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId'";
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

            $GetSession=get_val("select CdDesc from codes where CdType='Exm_Sessn' and CdCode='$Exm_session' limit 1","CdDesc");
            $GetSub=get_val("select EsName from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$EsId'","EsName");
            $GetSubCode=get_val("select EsCode from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$EsId'","EsCode");
            $GetStuCnt=get_val("select No_of_students from CtAssign_student_th where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CenterId='$sel_center' and ExmId='$ExmId' limit 1","No_of_students");
            $GetBufferValue=get_val("select BufferValue from ExmQpAnsMaster where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId'","BufferValue");
            $ExtraStudCnt=round(($GetBufferValue/100)*$GetStuCnt);
            $StudCnt= $GetStuCnt+$ExtraStudCnt;  //actual count of sheets
            $Act_cnt=$StudCnt;
            $Rem_cnt= $Act_cnt;
            for($i=0 ; $i<=sizeof($ArrCdDesc) ; $i++)
            {
                //print_r($ArrCdDesc[$i]);
                $ArrBunSize[]=$ArrCdDesc[$i];
                while($Rem_cnt!=0)
                {
                    if(($Act_cnt %  $ArrCdDesc[0]) >1)
                    {
                        $Rem_cnt= $Rem_cnt-$Act_cnt;
                    }
                    
                }
            }// print_r($ArrBunSize);
           /*  foreach($ArrCdId as $Index=>$Value)
            {
                $ArrBSize= $ArrCdDesc[$Index];
                echo "<br>" .$Mod=($Act_cnt %  $ArrCdDesc[$Index]);

            } */  
        ?>
        <tr>
            <td  style="text-align: center"><?echo ++$Count;?></td>
            <td><?echo $GetDate." (".date("l", strtotime($GetCtDate)).")" ;?></td>
            <td style="text-align: center"><?echo $Stime ." To " .$Etime ;?></td>
            <td><?echo $GetSession;?></td>
            <td><?echo $GetSub;?></td>
            <td><?echo $GetSubCode;?></td>
            <td><?echo $StudCnt;?></td>
            <?
                 
                
            ?>
        </tr>
      <?}
      /* foreach($ArrNoOfPackets as $Index=>$singval)
      {
        $sum=$Count*$ArrNoOfPackets[$Index]. ",";
        $ArraySum[]=$sum;
      } */
      if($Count==0)
      {
        ?> <tr><td style="text-align:center;color:red" colspan="11">No Records Found...!</td> </tr>
        <script>$("#Entpdf").prop("disabled", true);</script><?
      }
      ?>
    </tbody>
</table>

 <?if($EmId!=''){?>
<div style="width:20%; float: right;">
<table  id="myTable" border="1" class="table table-hover">
    <thead>
    <tr>
        <th rowspan="2" width="2%">Packets</th>
        <?foreach($ArrCdId as $Key=>$SingleVal)
            {
             $Size=$ArrCdDesc[$Key];
             ?>
             <th style="text-align: center"><?echo $Size;?></th>
             <?
            }?>
        <!-- <th style="text-align: center">Total</th> -->
    </tr>
    </thead>
    <tbody>
    <tr>
        <th width="2%"> Summary</th>
        <?
        foreach($ArrNoOfPackets as $Index=>$singval)
        {
            $sum=$Count*$ArrNoOfPackets[$Index];
            $ArraySum[]=$sum;
            ?><td style="text-align: center"><?echo $sum;?></td><?
        }
        ?><td></td><?
           echo $colspn=sizeof($ArraySum);
        ?>
        
       <!--  <td style="text-align: center"><?echo array_sum($ArraySum);?></td> -->
    </tr>
    <tr>
        <th>Total</th>
        <td colspan="<?echo $colspn+1;?>" style="text-align: center"><?echo array_sum($ArraySum);?></td></tr>
    </tbody>
</table>
</div>
<? } ?> 