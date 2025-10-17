<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}

if($XLMode=='True')
{
    //header("Content-type: application/vnd.ms-excel; name='excel'");
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=Dashboard.xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");
    $AcadSesName=GetSnName($sel_session);
    $ExmName=GetExmName($ExmId);
    $FacName=GetMasterName('Faculty',$sel_faculty);
    $CoName=GetMasterName('Courses',$sel_course);
    $BrName=GetMasterName('branch',$sel_branch);
    $EmName=GetMasterName('Exams',$EmId);
    $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
}

$ExmSrNo=GetExmSrNo($ExmId);
//query to bring subjects
$GetRecentExmSrNo=get_val("select ExmSrNo from CtMarksDashSeq where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmSrNo");
$SqlMarksDash="select  EsId, Caption, MaxMarks, MinMarks, HeadId, MarkType from CtMarksDashSeq where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and DashSeqId!='0' order by DashSeqId";
$ResMarksDash=fexecute($SqlMarksDash);
while($GetMarksDash=farray_fetch($ResMarksDash))
{
    extract($GetMarksDash);
    $EsIdArray[]=$EsId;
    $EndOfSubHeaderNameArr[]=$Caption;
    $EndOfEsMaxMarks[]=$MaxMarks;
    $EndOfEsPassMarks[]=$MinMarks;
    $HeadIds=$ArrayOfHeadIds[]=$GetMarksDash['HeadId'];
    $ArrayMarksType[]=$MarkType;
    if($MarkType=='M')
    {
        $EndOfSubChildEsId=GetChildEsId($HeadIds);
        $ArrayOfChildEsId[]=$EndOfSubHeaderCodeArr[]=$EndOfSubChildEsId;
    }
    elseif($MarkType=='G')
    {
        $SqlGrpDetails="select HeadId from CtGroupDetails where GroupId='$HeadId'";
        $ResGrpDetails=fexecute($SqlGrpDetails);
        unset($ArrayOfHeadId);
        unset($GroupChildEsId);
        while($GetGrpDetails=farray_fetch($ResGrpDetails))
        {
            extract($GetGrpDetails);
            $GroupChildEsId[]=GetChildEsId($HeadId);
            $GetEsParentId[]=get_val("select EsPSubId from ExamSub where EsId='$HeadId' and EsEmId='$EmId' limit 1","EsPSubId");
        }
        $ArrayOfChildEsId[]=implode("*",$GroupChildEsId);
    }
    ++$TotalColumns;
}

$EsIdForGrandTots=array_unique($EsIdArray);
foreach($EsIdForGrandTots as $SingleSubName)
{
    $ArrayOfEsIdS[]=$EsIdForGrandTot[]=$SingleSubName;
}

$SubColSpan = array_count_values($EsIdArray);

foreach($EsIdForGrandTot as $SingleEsId)
{
    $ArrayOfEsName[]=get_val("select EsName from ExamSub where EsId='$SingleEsId' limit 1","EsName");
    $ArrayOfSubColSpan[]=$SubColSpan[$SingleEsId];
}

if($XLMode=='True'){   
$HeaderColspan=7+$TotalColumns;
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
</table>
<br><br><br>
<? } ?>
<div style="margin-left:30px;">
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Sr No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Student Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>PR No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Seat No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Gender</th></th>
            <th nowrap style="text-align:right;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" >Subject Name: </th>
            <? foreach($ArrayOfEsName as $PartKey => $SubjectNames) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87)" colspan='<? echo $ArrayOfSubColSpan[$PartKey]; ?>'> <? echo $SubjectNames; ?> </th> <?}?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>NSS / NCC Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Ordinance</th>
            <th nowrap style="text-align:right;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Result </th>
            <th nowrap style="text-align:right;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='3'>Percentage </th>
        </tr>
        <tr>
        <th nowrap style="text-align:right;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" >Head Of Marks: </th>
        <? for($i=0; $i<$TotalColumns; $i++) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87)"><? echo $EndOfSubHeaderNameArr[$i]; ?></th><?}?>
        </tr>
        <th nowrap style="text-align:right;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" >Passing / Total: </th>
        <? for($i=0; $i<$TotalColumns; $i++) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87)"><? echo $EndOfEsPassMarks[$i]." / ".$EndOfEsMaxMarks[$i]; ?></th><?}?>
        </tr>
    </thead>
    <tbody>
    <?
    //echo "<font color='red'><b>Dear User, We Are Working On This Report. Please Wait For Some Time. Sorry For Inconvinience...!</b></font>";
    $ChkRspStat=get_val("select Id from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$EmId' limit 1","Id");
    echo $SqlStudList="select a.RgNo, a.AfId, a.Extra1, b.EfId, b.EfRollNo, b.EfObtMarks, b.EfGraceMarks, b.EfThfMarks, b.EfRuleRem, b.EfResult, b.EfPC, b.EfAprEsId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on  a.RgNo=b.EfRgId where a.ElgStat=1 and a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId order by EfRollNo";
    $ResStudList=fexecute($SqlStudList);
    unset($FailedEsId);
    while($DataStudList=farray_fetch($ResStudList))
    {
        extract($DataStudList);
        $CheckCate=get_val("select Cate from icrregnforms where RgNo='$RgNo' and EmId='$EmId' limit 1","Cate");
        $StudentName=get_val("select concat(CfLastName, ' ', Name, ' ', Father) as Name from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","Name");
        $Sex=get_val("select Sex from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","Sex");
        $EfAprEsId1=get_val("select AdmEsId from CtAdmsnForm where EmId='$EmId' and ExmSrNo <='$ExmSrNo' and RgNo='$RgNo' limit 1","AdmEsId");
        $EfExmEsId=get_val("select ExmEsId from CtAdmsnForm where EmId='$EmId' and ExmSrNo <='$ExmSrNo' and RgNo='$RgNo' limit 1","ExmEsId");
        $CurrentSubjects=$Extra1;
        $ArrOfCurntSub=array_filter(explode("|",$CurrentSubjects));
        $ArrExmEfAprEsId=array_filter(explode("|",$EfAprEsId));
        
        $Extra11=get_val("select Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and EmId='$EmId' and RgNo='$RgNo' and WrkFlwId='2' limit 1","Extra1");
        $Extra211=get_val("select Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and EmId='$EmId' and RgNo='$RgNo' and WrkFlwId='2'  and ExmId='$ExmId' limit 1","Extra1");
        $EfAprEsIdArr=array_filter(explode("|",$EfAprEsId1));
        $EfExmEsIdArr1=array_filter(explode("|",$EfExmEsId));
        $EfElgEsIdArr=array_filter(explode("|",$Extra11));
        $EfElgEsIdArr211=array_filter(explode("|",$Extra211));
        $FailedSubCount=0;
        if(sizeof($EfExmEsIdArr1)!='0')
        {
            $EfExmEsIdArr=array_diff($EfAprEsIdArr,$EfExmEsIdArr1);
        }

        foreach($EsIdForGrandTot as $SingleGrandEsId)
        {
            $SqlGetDetails="select ObtMarks, PassFailStat from CtStuMarksMaster where EmId='$EmId' and AfId='$AfId' and ChildEsId='|$SingleGrandEsId|' and EntryFlag='E' and ExmSrNo <='$ExmSrNo' order by MarksId desc limit 1";
            $ResGetDetails=fexecute($SqlGetDetails);
            $FetchDetails=farray_fetch($ResGetDetails);
            $GetPassFailStat[]=$PassFailStatus=$FetchDetails['PassFailStat'];
            $ObtMarkss=$FetchDetails['ObtMarks'];
            if($PassFailStatus=='0' or ($PassFailStatus=='' and $ObtMarkss=='')){ $FailedEsId[]=$SingleGrandEsId; $FailedSubCount++;}
        }
        $ArrayOfFailedSubCount[]=$FailedSubCount;
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;" ><? echo "<font color='blue'><b>".++$Counter."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$StudentName."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$RgNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$EfRollNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$Sex."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;">-</td>
            <? 
            unset($MarkOfAllHead);
            for($i=0; $i<$TotalColumns; $i++) {
            
            $TooltipValue=$RgNo." : ".$TooltipCaption[$i];
            $Identifier=$ArrayMarksType[$i];
            $GetEsId=$EsIdArray[$i];
            $GetIAMarks='';
            $Background='';
            $SeachKey=$EsIdArray[$i];
            $PassFailStat='';
            $EntryExmId='';
            $AppearExmSrNo='';
            
            if($Identifier=='M')
            {
                $CombId=$ArrayOfChildEsId[$i];
                $SqlGetMarksDetails="select ObtMarks, PassFailStat, Grace, ExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and EmId='$EmId' and ChildEsId='$CombId' and EntryFlag='E' and RgNo='$RgNo' order by MarksId desc limit 1";
                $ResGetMarksDetails=fexecute($SqlGetMarksDetails);
                $FetchDetails=farray_fetch($ResGetMarksDetails);
                $GetIAMarks=$FetchDetails['ObtMarks'];
                $GetGrace=$FetchDetails['Grace'];
                $PassFailStat=$FetchDetails['PassFailStat'];
                $EntryExmId=$FetchDetails['ExmId'];
                $AppearExmSrNo=GetExmSrNo($EntryExmId);
                //echo "<br>".$RgNo."----->".$SeachKey."---->".$GetIAMarks."---->".$EntryExmId."---->".$ExmId;
                if(!in_array($SeachKey,$ArrOfCurntSub) and !in_array($SeachKey,$EfElgEsIdArr211))
                {
                    $GetIAMarks='EX'; //Last time cleared subjects
                }
                elseif(in_array($SeachKey,$EfElgEsIdArr) and $GetIAMarks!='')
                {
                    if($PassFailStat=='0')
                    {
                        $Background='bgcolor="yellow"';
                    }

                    //for absent students
                    if($GetIAMarks=='-11.11' or $GetIAMarks=='-11.00'){ $GetIAMarks="<font color='red'><b>AB</b></font>";}
                    elseif($GetGrace!='0' and $GetGrace!='') { $GetIAMarks=$GetIAMarks." + ".$GetGrace; }
                }
                else
                {
                    $GetIAMarks='NE'; //Attendance or IA failure
                }
            }
            elseif($Identifier=='G')
            {
                //for subject level groups
                $GetGrpGrace='';
                $HeadsIdsss=$ArrayOfHeadIds[$i];
                $SqlCtStuMarksMaster="select ObtMarks, Grace, PassFailStat, MaxMarks, ExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$HeadsIdsss' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc limit 1";
                $ResCtStuMarkMaster=fexecute($SqlCtStuMarksMaster);
                $GetCtStuMarkMaster=farray_fetch($ResCtStuMarkMaster);
                $GetIAMarks=$GetCtStuMarkMaster['ObtMarks'];
                $GetGrpGrace=$GetCtStuMarkMaster['Grace'];
                $GetGrpMaxMarks=$GetCtStuMarkMaster['MaxMarks'];
                $EntryExmId=$GetCtStuMarkMaster['ExmId'];
                $PassFailStat=$GetCtStuMarkMaster['PassFailStat'];
                $AppearExmSrNo=GetExmSrNo($EntryExmId);
                //echo "<br>".$RgNo."----->".$SeachKey."---->".$GetIAMarks."---->".$EntryExmId."---->".$ExmId;
                
                if(!in_array($SeachKey,$ArrOfCurntSub) and !in_array($SeachKey,$EfElgEsIdArr211))
                {
                    $GetIAMarks='EX'; //Last time cleared subjects
                }
                elseif(in_array($SeachKey,$EfElgEsIdArr) and $GetIAMarks!='')
                {    
                    if($GetIAMarks=='-11.11'  or $GetIAMarks=='-11.00')
                    { 
                        $GetIAMarks="<font color='red'><b>AB</b></font>"; $Background='bgcolor="yellow"'; 
                    }
                    elseif($GetGrpGrace!='0' and $GetGrpGrace!='')
                    {
                        $GetIAMarks=$GetIAMarks." + ".$GetGrpGrace;
                        $ChkForThreshold=$GetIAMarks+$GetGrpGrace;
                    }
                    else 
                    {
                        $ChkForThreshold=$GetIAMarks+$GetGrpGrace;
                    }

                    if($ChkForThreshold=='0'){ $ChkForThreshold=''; }
                    $ThresholdValue=($ChkForThreshold*100)/$GetGrpMaxMarks;

                    if((($ThresholdValue>=75 or ($ThresholdValue<50 and $ThresholdValue>=40)) or $PassFailStat=='0') and $ChkRspStat=='')
                    {
                        $GetIAMarks="<font color=''>".$GetIAMarks."</font>";
                        $Background='bgcolor="yellow"';
                    }
                    elseif($PassFailStat=='0' and $ChkRspStat!='')
                    {
                        $GetIAMarks="<font color=''>".$GetIAMarks."</font>";
                        $Background='bgcolor="yellow"';
                    }
                }
                else
                {
                    $GetIAMarks='NE'; //Attendance or IA failure
                }
            }
            ob_flush();
            ?> 
            <td data-toggle="tooltip" <? echo $Background;?> style="text-align:center;"><? echo $GetIAMarks; ?></td><?} ob_flush(); ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfGraceMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfThfMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfRuleRem; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfResult; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfPC; ?></td>
        </tr>
    <?
    }
    ob_flush();
    ?>
    </tbody>
</table>
</div>
<?if($XLMode=='True'){?>
<br><br>
<? } 
die();
?>
<div class='col-md-12' style='margin-top:30px;margin-bottom:30px;'>
<div class='col-md-4'>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" colspan='3'>Subject Failed Analysis</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Sr No.</th>
            <th nowrap style="text-align:left;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Subject Name Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Count</th>
        </tr>
    </thead>
    <tbody>
    <?
    $counts = array_count_values($FailedEsId);
    foreach($EsIdForGrandTot as $GrandTotKey => $SingleEsIdForPassFail)
    {
       ?>
       <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td style="text-align:left;"><? echo $ArrayOfEsName[$GrandTotKey]; ?></td>
            <td style="text-align:center;"><? echo $counts[$SingleEsIdForPassFail]; ?></td>
       </tr>
        <?
    }
    ?>
    </tbody>
</table>
</div>
<?if($XLMode=='True'){?>
<br><br>
<? } ?>
<div class='col-md-4'>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" colspan='3'>Subject Wise Failure</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Sr No.</th>
            <th nowrap style="text-align:left;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Number of Subjects</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Count</th>
        </tr>
    </thead>
    <tbody>
    <?
    $FailCount = array_count_values($ArrayOfFailedSubCount);
    foreach($EsIdForGrandTot as $GrandTotKey => $SingleEsIdForPassFail)
    {
       ?>
       <tr>
            <td style="text-align:center;"><? echo ++$Counts; ?></td>
            <td style="text-align:left;"><? echo "Failed In ".$Counts." Subjects"; ?></td>
            <td style="text-align:center;"><? echo $FailCount[$Counts]; ?></td>
       </tr>
        <?
    }
    ?>
    </tbody>
</table>
</div>
</div>