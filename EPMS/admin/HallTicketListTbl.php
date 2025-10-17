<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th>Academic Year</th>
            <th>Name Of Examination</th>
            <th><?php echo $CourseCaption; ?></th>
            <th>Banch</th>
            <th>Exam</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select a.* from ". TABLE_STUWRKFLWELGMASTER ." as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.EmId=b.EfEmId and a.ExmId=b.ExmId where a.WrkFlwId='$WrkFlwId' and a.RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and a.ElgStat='1' and b.EfRollNo!='' and b.EfCent!='0' and b.EfPayStat='E' order by a.ElgId desc";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $SnName=GetSnName($SnNo);
                $ExmName=GetExmName($ExmId);
                $EmName=GetEmName($EmId);
                $SqlAdmForms="select CfCoId as MyCoId, CfBrId as MyBrId from CtAdmsnForm where RgNo='$RgNo' and EmId='$EmId' limit 1";
                $ResAdmForms=fexecute($SqlAdmForms);
                $GetAdmForms=farray_fetch($ResAdmForms);
                extract($GetAdmForms);
                $CoName=GetMasterName('Courses',$MyCoId);
                $BrName=GetMasterName('branch',$MyBrId);
                $NewRecord='';

                unset($ArrExmDate);
                
                $HideViewBtn="False";
				
                if(EXM_TIME_TBL_MODE!='SrNo')
                {
                    $HideViewBtn="False";
                    $SqlCtExmTimeMaster="select ExmDate from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId'";
                    $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
                    while($DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster))
                    {
                        $ArrExmDate[]=$DataCtExmTimeMaster['ExmDate'];
                    }
    
                    if(sizeof($ArrExmDate)=='0')
                    {
                        $HideViewBtn="True";
                    }
                }
                

                $Exit='0';
                foreach ($ArrExmDate as $key => $SExmDate)
                {
                    if((strtotime($CurrentDate) < strtotime($SExmDate)) and $Exit=='0')
                    {
                        $NewRecord='<span class="blinking"><b><sup>  New </sup></b></span>';
                        $Exit='1';
                    }
                }
                
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:center"><?echo $RgNo;?></td>
                    <td><?echo $SnName;?></td>
                    <td><?echo $ExmName;?></td>
                    <td><?echo $CoName;?></td>
                    <td><?echo $BrName;?></td>
                    <td><?echo $EmName;?></td>
                    <td>
                        <? if($HideViewBtn=="False"){?>
                        <a href="BulkHalTkt.php?A=<?echo base64_encode($ElgId);?>" target="_blank">View</a> <? echo $NewRecord; ?>
                        <? }
                        elseif($HideViewBtn=="True"){?>
                        <a href="" target="_blank">Exam Time Table Not Defined</a>
                        <? } ?>
                    </td>
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>
<style>
.blinking
{
	animation:blinkingText 1.2s infinite;
}
@keyframes blinkingText
{
	0%{	color: red; }
	49%{ color: transparent; }
	50%{ color: transparent; }
	99%{ color:transparent; }
	100%{ color: red; }
}
</style>