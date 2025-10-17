<?
$OvareallFail=0;
unset($FailedSubEsIdArr);
//this loop is written to find out that in how many subjects student is failed, so that he is eligible for the grace or not
foreach($ArrayOfAdmEsId as $SingleEsId)
{
    $ObtMarks=0; $PassFailStat=0; $Grace=0; // To Reset Obtained Marks, Pass Fail Status And Grace Marks...
    $SqlGetMarks="select ObtMarks, PassFailStat, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$SingleEsId' and ChildEsId like '|$SingleEsId|' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
    $ResGetMarks=fexecute($SqlGetMarks);
    $StuGetMarks=farray_fetch($ResGetMarks);
    extract($StuGetMarks);
    if($ObtMarks>=0) // -11.11 indicates absent...
    {
        $AllObtMarks[]=round($ObtMarks+$Grace);
    }
    else
    {
        $AllObtMarks[]=0;
    }
    // If Student Is Absent Then He/She Is Not Eligible For Grace...
    if($PassFailStat==0)
    {
        $OvareallFail++;
        $FailedSubEsIdArr[]=$SingleEsId;
    }
    elseif($PassFailStat==0 and $ObtMarks<0)
    {
        $IsAbsent=1;
    }
} // End Of $ArrayOfAdmEsId i.e., Admission Subject Loop...
?>