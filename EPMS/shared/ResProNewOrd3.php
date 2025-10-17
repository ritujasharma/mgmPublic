<?
//distinction at subject level
unset($GraceOrdinanceMarkLimit);
$GraceOrdinanceMarkLimit[]=$OrdGraceLimit2;
$GraceLimit=min($GraceOrdinanceMarkLimit);
$GraceLimitPercent=$OrdGraceLimit1;
$SubjectCount=$OrdSubCount;
$CountOfSubToApplied=1;
if($IsStudFailed=="No" and (sizeof($OrdinanceApplied)==0 or in_array('OR6',$OrdinanceApplied)) and $FailSubCount==0)
{
    unset($GraceGivenToMarksId);
    unset($GraceGivenToSubEsId);
    unset($GraceGivenToChildEsId);
    unset($GraceValueToChildEsId);
    unset($GraceValueToMarksObt);
    unset($GraceType);

    $NotEligibleForGrace='No';
    foreach($ArrOfAllMarks as $AllMarksGrace1)
    {
        $ArrOfAllMarksBunch=explode("*",$AllMarksGrace1);
        $RMarksType=$ArrOfAllMarksBunch[1];
        $RMarksDist=$ArrOfAllMarksBunch[11];
        if($RMarksType=='S' and $RMarksDist!=0)
        {
            $RMarksId=$ArrOfAllMarksBunch[2];
            $RMarksEsId=$ArrOfAllMarksBunch[3];
            $RMarksChildEsId=$ArrOfAllMarksBunch[4];
            $RMarksOG=$RMarksObt=$ArrOfAllMarksBunch[5];
            $RMarksMax=$ArrOfAllMarksBunch[6];
            $RMarksPas=$ArrOfAllMarksBunch[7];
            $RMarksPasFailStat=$ArrOfAllMarksBunch[8];
            $RMarksExmId=$ArrOfAllMarksBunch[9];
            $RMarksEsThPr=$ArrOfAllMarksBunch[10];
            $ReuseGrace=0;

            foreach($GraceGivenToChildEsId as $MyIndex => $SingleGraceGivenChildEsId)
            {
                if(strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false)
                {
                    $ReuseGrace=$ReuseGrace+$GraceValueToChildEsId[$MyIndex];
                }
            }

            $RMarksObt=$RMarksObt+$ReuseGrace;
            if($RMarksPasFailStat=='1' and $RMarksObt<$RMarksDist and $NotEligibleForGrace=='No' and $RMarksExmId==$ExmId and $CountOfSubToApplied<=$SubjectCount)
            {
                $GraceNeeded=$RMarksDist-$RMarksObt;
                if($GraceLimit>=$GraceNeeded)
                {
                    ++$CountOfSubToApplied;
                    $GraceLimit=$GraceLimit-$GraceNeeded;
                    $GraceGivenToMarksId[]=$RMarksId;
                    $GraceGivenToSubEsType[]=$RMarksType;
                    $GraceGivenToSubEsId[]=$RMarksEsId;
                    $GraceGivenToChildEsId[]=$RMarksChildEsId;
                    $GraceValueToChildEsId[]=$GraceNeeded;
                    $GraceValueToMarksObt[]=$RMarksObt;
                    $GraceType[]='G';
                }
            }
        }
    }

    if($NotEligibleForGrace=="No" and $CountOfSubToApplied!=1)
    {
        foreach($GraceGivenToChildEsId as $UpdIndex => $SingleGivenToChildEsId)
        {
            $GMarksObt=$GraceValueToMarksObt[$UpdIndex];
            $GMarksEsId=$GraceGivenToSubEsId[$UpdIndex];
            $GMarksGrc=$GraceValueToChildEsId[$UpdIndex];
            $GMarksIds=$GraceGivenToMarksId[$UpdIndex];

            $ArrChildEsId=array_filter(explode("|",$SingleGivenToChildEsId));
            $SubId=$ArrChildEsId[sizeof($ArrChildEsId)];
            $SqlCtStuMarksMaster="update CtStuMarksMaster set ObtMarks='$GMarksObt', TObtMarks='$GMarksObt', Grace='$GMarksGrc', TGrace='$GMarksGrc', PassFailStat='1', TPassFailStat='1' where MarksId='$GMarksIds' limit 1";
            $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);

            if($GraceGivenToSubEsType[$UpdIndex]!='S')
            {
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$GMarksEsId,$SubId,$SingleGivenToChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,$EntryUser,$ArrGroupMasters,'U');
            }
        }
        $OrdinanceApplied[]=$OrdinanceCode;
    }
}
?>