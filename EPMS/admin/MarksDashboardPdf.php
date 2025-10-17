<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
//$mpdf=new mPDF('win-1252','A4-L','','',1,1,1,15,5,6);
$mpdf=new mPDF('win-1252','LEGAL-L','','',5,5,70,15,5,6);
$mpdf->SetDisplayMode('fullpage');

require_once("../shared/shared_files.php");
extract($_POST);

$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1",'CgName');

$ExmSrNo=GetExmSrNo($ExmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br>
    <h4>Mark Sheet</h4>
    </td>
</tr>
</tbody>
</table><br>
<table border="1" width="100%" style="border-collapse: collapse;">
     <tr>
            <td><b>Academic Year : </b>'.$AcadSesName.'</td>
            <td><b>Name of Examination : </b>'.$ExmName.'</td>
        </tr>
        <tr>
            <td><b>Faculty : </b>'.$FacName.'</td>
            <td><b>Course : </b>'.$CoName.'</td>
        </tr>
        <tr>
            <td><b>Branch : </b>'.$BrName.'</td>
            <td><b>Exam : </b>'.$EmName.'</td>
        </tr> 
         <tr>
            <td colspan="2"><b>College : </b>'.$CgName.'</td>
        </tr>
</table>
';
$mpdf->SetHTMLHeader($header);		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
?>
<!DOCTYPE html>
<html>
<head>
<style>
table, th, td {
border: 1px solid black;
border-collapse: collapse;
padding: 5px;
}
table tr td{font-size:12px;}
table thead tr td{font-size:14px;}
</style>
</head>
<body>
<?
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

$HeaderColspan=7+$TotalColumns;
?>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
    <tr>
        <td nowrap style="text-align:center;border:2px ;vertical-align:middle;" rowspan='3'><b>Sr No.</b></td>
            <td nowrap style="text-align:center;border:2px;vertical-align:middle;" rowspan='3'><b>Student Name</b></td>
            <td nowrap style="text-align:center;border:2px ;vertical-align:middle;" rowspan='3'><b>PR No.</b></td>
            <td nowrap style="text-align:center;border:2px ;vertical-align:middle;" rowspan='3'><b>Seat No.</b></td>
            <td nowrap style="text-align:center;border:2px ;vertical-align:middle;" rowspan='3'><b>Gender</b></td>
            <td nowrap style="text-align:right;border:2px ;vertical-align:middle;" ><b>Subject Name:</b> </td>
            <? foreach($ArrayOfEsName as $PartKey => $SubjectNames) {?> <td nowrap style="text-align:center;border:2px " colspan='<? echo $ArrayOfSubColSpan[$PartKey]; ?>'> <b><? echo $SubjectNames; ?></b> </td> <?}?>
            <td nowrap style="text-align:center;border:2px ;vertical-align:middle;" rowspan='3'><b>Grand Total</b></td>
            <td nowrap style="text-align:right;border:2px ;vertical-align:middle;" rowspan='3'><b>Result </b></td>
            <td nowrap style="text-align:right;border:2px ;vertical-align:middle;" rowspan='3'><b>Percentage </b></td>
    </tr>
    <tr>
        <td nowrap style="text-align:right;border:2px ;vertical-align:middle;" ><b>Head Of Marks: </b></td>
    <? for($i=0; $i<$TotalColumns; $i++) {?> <td nowrap style="text-align:center;border:2px"><? echo $EndOfSubHeaderNameArr[$i]; ?></td><?}?>
    </tr>
    <tr>
        <td nowrap style="text-align:right;border:2px ;vertical-align:middle;" >Passing / Total: </td>
        <? for($i=0; $i<$TotalColumns; $i++) {?> <td nowrap style="text-align:center;border:2px "><? echo $EndOfEsPassMarks[$i]." / ".$EndOfEsMaxMarks[$i]; ?></td><?}?>
    </tr>
 </thead>
 <tbody>
    <?
    $ChkRspStat=get_val("select Id from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$EmId' limit 1","Id");
    $SqlStudList="select a.RgNo, a.AfId, a.Extra1, b.EfId, b.EfRollNo, b.EfObtMarks, b.EfResult, b.EfPC, b.EfAprEsId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on  a.RgNo=b.EfRgId where a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId order by EfRollNo";
    $ResStudList=fexecute($SqlStudList);
    unset($FailedEsId);
    while($DataStudList=farray_fetch($ResStudList))
    {
        extract($DataStudList);
        $CheckCate=get_val("select Cate from icrregnforms where RgNo='$RgNo' and EmId='$EmId' limit 1","Cate");
        $StudentName=get_val("select concat(Name, ' ', Father, ' ', CfLastName) as Name from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","Name");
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
            $SqlGetDetails="select ObtMarks, PassFailStat from CtStuMarksMaster where EmId='$EmId' and ChildEsId='|$SingleGrandEsId|' and EntryFlag='E' and ExmSrNo <='$ExmSrNo' order by MarksId desc limit 1";
            $ResGetDetails=fexecute($SqlGetDetails);
            $FetchDetails=farray_fetch($ResGetDetails);
            $GetPassFailStat[]=$PassFailStatus=$FetchDetails['PassFailStat'];
            $ObtMarkss=$FetchDetails['ObtMarks'];
            if($PassFailStatus=='0' or ($PassFailStatus=='' and $ObtMarkss=='')){ $FailedEsId[]=$SingleGrandEsId; $FailedSubCount++;}
        }
        $ArrayOfFailedSubCount[]=$FailedSubCount;
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;" ><? echo "<font><b>".++$Counter."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font><b>".$StudentName."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font><b>".$RgNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font><b>".$EfRollNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font><b>".$Sex."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;">-</td>
            <? 
            unset($MarkOfAllHead);
            for($i=0; $i<$TotalColumns; $i++) {
            
            $TooltipValue=$RgNo." : ".$TooltipCaption[$i];
            $Identifier=$ArrayMarksType[$i];
            $GetIAMarks='';
            $Background='';
            $SeachKey=$EsIdArray[$i];
            $PassFailStat='';
            
            if($Identifier=='M')
            {
                $CombId=$ArrayOfChildEsId[$i];
                $SqlGetMarksDetails="select ObtMarks, PassFailStat, Grace, ExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and EmId='$EmId' and ChildEsId='$CombId' and EntryFlag='E' and RgNo='$RgNo' order by MarksId desc";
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
                $SqlCtStuMarksMaster="select ObtMarks, Grace, PassFailStat, MaxMarks, ExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and ChildSeq='$HeadsIdsss' and AfId='$AfId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc limit 1";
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

            ?> 
            <td data-toggle="tooltip" <? echo $Background;?> style="text-align:center;"><? echo $GetIAMarks; ?></td><?} ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfResult; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfPC; ?></td>
        </tr>
    <?
    }

    ?>
    </tbody>
 </table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>