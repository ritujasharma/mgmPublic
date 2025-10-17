<?php
unset($ArrPassedEsId);
unset($ArrFailedEsId);
unset($ArrEsIdObtMarks);
unset($ArrEfEsIdObtMarks);
unset($ArrEfEsIdMaxMarks);
$AbsentSubCount=0;
$FailedSubCountAfterRp=0;
$PassedSubCountAfterRp=0;
$NASubCount=0;
unset($ArrOfEsTotMarks);
unset($ArrEfEsIdMaxMarksAdmSubjects);
$NotAbsentInAll='False';
foreach($ArrOfAfAdmEsId as $SingleAdmEsId)
{
    $SqlFetchMarksOfEsId="select MarksId, ObtMarks, MaxMarks, Grace, PassFailStat, SGrace, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo='$EfRgId' and EsId='$SingleAdmEsId' and ChildEsId='|$SingleAdmEsId|' and EntryFlag='E' order by MarksId desc limit 1 ";
    $ResFetchMarksOfEsId=fexecute($SqlFetchMarksOfEsId);
    while($GetFetchMarksOfEsId=farray_fetch($ResFetchMarksOfEsId))
    {
        extract($GetFetchMarksOfEsId);

        //if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
        if(!in_array($SingleAdmEsId,$ArrOfSubDontCountInGrandTotal)){
            $ArrEfEsIdMaxMarksAdmSubjects[]=$MaxMarks;
        }

        if($PassFailStat=='1')
        {
            ++$PassedSubCountAfterRp;
            $ArrPassedEsId[]=$SingleAdmEsId;

            //if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
            if(!in_array($SingleAdmEsId,$ArrOfSubDontCountInGrandTotal)){
                $ArrEsIdObtMarks[]=$ObtMarks+$Grace+$SGrace;
                $SubTotExmForm=$ObtMarks+$Grace+$SGrace;
            }
            
            $NotAbsentInAll='True';
        }
        elseif($PassFailStat=='0')
        {
            ++$FailedSubCountAfterRp;
            $ArrFailedEsId[]=$SingleAdmEsId;
            if($ObtMarks=='-11' or $ObtMarks=='-11.11')
            {
                ++$AbsentSubCount;
                $ArrEsIdObtMarks[]=0;
                $SubTotExmForm=0;
            }
            elseif($ObtMarks=='-12')
            {
                ++$NASubCount;
                $ArrEsIdObtMarks[]=0;
                $SubTotExmForm=0;
            }
            elseif($StudObtMarks=="-13")
            {
                ++$UfSubCount;
                $ArrEsIdObtMarks[]=0;
                $SubTotExmForm=0;
            }
            else
            {
                $NotAbsentInAll='True';

                //if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
                if(!in_array($SingleAdmEsId,$ArrOfSubDontCountInGrandTotal)){
                    $ArrEsIdObtMarks[]=$ObtMarks+$Grace+$SGrace;
                    $SubTotExmForm=$ObtMarks+$Grace+$SGrace;
                }
            }
        }

        //code to get the marks of exam form appearing subjects --> for total calculation of MGM
        //MGM shows only appearing subjects total on the marks statement...
        if(in_array($SingleAdmEsId,$ArrOfEfExmEsId) and $MarksExmId==$ExmId)
        {
            //if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
            if(!in_array($SingleAdmEsId,$ArrOfSubDontCountInGrandTotal)){
                $ArrEfEsIdObtMarks[]=$SubTotExmForm;
                $ArrEfEsIdMaxMarks[]=$MaxMarks;
            }
        }

        //array to fail all subject if passing percentage is given in exam master and Appear all subject if failed flag set to Y
        $ArrOfMarsIdToMarkFailAuto[]=$MarksId;
        $ArrOfMarsIdToMarkFailEsId[]=$SingleAdmEsId;
    }

    if(!in_array($SingleAdmEsId,$ArrPassedEsId) and !in_array($SingleAdmEsId,$ArrFailedEsId))
    {
        ++$FailedSubCountAfterRp;
        $ArrFailedEsId[]=$SingleAdmEsId;
    }
    
    $EfMaxMark=array_sum($ArrEfEsIdMaxMarksAdmSubjects);
}

//for ATKT condition
unset($ArrOfEfFailEsCount);
if(in_array($EmId,$ArrAtKtCondEmId))
{
    $ArrOfEfFailEsCount[]=$FailedSubCountAfterRp;
}

unset($ArrPrevEfEmId);
unset($ArrPrevEfEmSrNo);
unset($ArrPrevEfFailEsCount);
unset($ArrPrevEfObtMarks);
unset($ArrPrevEfMaxMarks);
unset($ArrPrevEfGraceMarks);
unset($ArrPrevEfResult);

$TotalExamFormsAttempts=0;

//1 is added to count current attempt
$EfSrNo=0;
$SqlExamFormAtmpt="select count(EfId) as NoOfAttempts from ExamForms where EfEmId=$EmId and ExmSrNo<$ExmSrNo and EfRgId='$EfRgId' and AfId=$AfId and ResProStat=1";
$ResExamFormAtmpt=fexecute($SqlExamFormAtmpt);
$GetExamFormAtmpt=farray_fetch($ResExamFormAtmpt);
extract($GetExamFormAtmpt);
$EfSrNo=$NoOfAttempts+1;

//for atkt calculation
$SqlExamFormMasters="select EfEmId as PrevEfEmId, EfEmSrNo as PrevEfEmSrNo, EfFailEsCount as PrevEfFailEsCount, EfObtMarks as PrevEfObtMarks, EfMaxMark as PrevEfMaxMarks, EfGraceMarks as PrevEfGraceMarks, EfResult as PrevEfResult from ExamForms where EfEmSrNo<$EmSrNo and ExmSrNo<$ExmSrNo and EfRgId='$EfRgId' order by EfId desc";
$ResExamFormMasters=fexecute($SqlExamFormMasters);
while($GetExamFormMasters=farray_fetch($ResExamFormMasters))
{
    extract($GetExamFormMasters);
    //this patch is for atkt calculation
    if(!in_array($PrevEfEmSrNo,$ArrPrevEfEmSrNo))
    {
        $ArrPrevEfEmId[]=$PrevEfEmId;
        $ArrPrevEfEmSrNo[]=$PrevEfEmSrNo;
        $ArrPrevEfFailEsCount[]=$PrevEfFailEsCount;
        $ArrPrevEfObtMarks[]=$PrevEfObtMarks;
        $ArrPrevEfMaxMarks[]=$PrevEfMaxMarks;
        $ArrPrevEfGraceMarks[]=$PrevEfGraceMarks;
        $ArrPrevEfResult[]=$PrevEfResult;
    }
}

foreach($ArrPrevEfEmSrNo as $SingleAtktEmSrNo)
{
    if(in_array($SingleAtktEmSrNo,$ArrPrevEfEmSrNo))
    {
        $IndexOfEmSrNo=array_search($SingleAtktEmSrNo,$ArrPrevEfEmSrNo);
        $ArrOfEfFailEsCount[]=$ArrPrevEfFailEsCount[$IndexOfEmSrNo];
    }
}

$TotalAtkt=array_sum($ArrOfEfFailEsCount);

$EfPress="NA";
if(PARAM_CONFIG_MODE!='MGM'){
    $ConditionResult=eval('return ' . $TotalAtkt . $AtKtOperator . $CondValue . ';');
    if($ConditionResult=='1' and $TotalAtkt!=0)
    {
        $EfPress="ATKT";
    }
}

if($FailedSubCountAfterRp>0 and $BenefitOfMustPassFail==false){
    $UpdStuMarks="Update CtStuMarksMaster set ObtMarks=PObtMarks, PassFailStat=PPassFailStat, TObtMarks=PObtMarks, TPassFailStat=PPassFailStat, TGrace=0, Grace=0, SGrace=0, EarnedCredit=0, ThfMarks=0 where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId'";
    $ResUpdStuMarks=fexecute($UpdStuMarks);
}
?>