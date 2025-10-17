<?
unset($AllObtMarks);
unset($AllMarksIds);
unset($FailedSubEsIdArr);
$FailedSubCountAfterRp=0;
$AbsentSubCount=0;
//Query To Calculate Grand Total If Grace Is Applied (Marks Obtained + Grace Marks)...
foreach($ArrayOfAdmEsId as $SingleEsId)
{
    $ObtMarks=0;
    $Grace=0;
    $SqlGetMarks="select MarksId, ObtMarks, Grace, PassFailStat, MaxMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$SingleEsId' and ChildEsId like '|$SingleEsId|' and AfId='$AfId' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
    $ResGetMarks=fexecute($SqlGetMarks);
    $StuGetMarks=farray_fetch($ResGetMarks);
    extract($StuGetMarks);

    if($ObtMarks>=0)
    {
        $AllObtMarks[]=round($ObtMarks+$Grace);
        $AllMarksIds[]=$MarksId;
        $AllEsIdssss[]=$SingleEsId;
    }
    else
    {
        $AllObtMarks[]=0;
        $AllMarksIds[]=$MarksId;
        $AllEsIdssss[]=$SingleEsId;
    }

    if($ObtMarks=='-11.11' or $ObtMarks=='-11')
    {
        ++$AbsentSubCount;
    }
    
    if($PassFailStat=='0' or $ObtMarks=='0')
    {
        $FailedSubCountAfterRp++;
        $FailedSubEsIdArr[]=$SingleEsId;
    }
}

$EfObtMarks="";
$Percent="";
$EfPC="";
$EfObtMarks=array_sum($AllObtMarks);

$EfResult="";

// In case of partical student, previously passed subjects are not taken into the consideration (Specially for MGM--->Cate=P)
$CheckCate=get_val("select AdmCate from IcrAdmForms where RgNo='$EfRgId' and EmId='$EmId' limit 1","AdmCate");

if($CheckCate=='')
{
    $CheckCate=get_val("select Cate from icrregnforms where RgNo='$EfRgId' and EmId='$EmId' limit 1","Cate");
    //$CheckCate=get_val("select Cate from icrregnforms where RgNo='$EfRgId' limit 1","Cate");
}

if(($CheckCate=="P" or $CheckCate=="p") and $FailedSubCountAfterRp==0)
{
    $EfResult='P'; $AfResult=1;
}
elseif($PassingThreshold>$EfObtMarks or $FailedSubCountAfterRp!=0)
{ 
    $EfResult='F'; $AfResult=0; 
}
elseif($PassingThreshold<=$EfObtMarks and $FailedSubCountAfterRp==0) 
{ 
    $EfResult='P'; $AfResult=1; 
}

// If student is passed using grace then to store the total grace used in the student examform record
$GraceCondition="";
if($IsGrace=="1")
{
    $GraceCondition=", EfGraceMarks='$UsedBalance'";
}
?>