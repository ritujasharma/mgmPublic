<?
//specially abled
$PhyHandStat=get_val("select PhyHand from icrregnforms where RgNo='$EfRgId' and CfCoId='$CourseId' limit 1","PhyHand");
unset($GraceOrdinanceMarkLimit);
$GraceOrdinanceMarkLimit[]=($EfMaxMark*$OrdGraceLimit1)/100; //1% of total aggregate marks
$GraceLimit=min($GraceOrdinanceMarkLimit);
if($IsStudFailed=="Yes" and $PhyHandStat=='y' and $DontAllowForPassingGrace=="No" and (sizeof($OrdinanceApplied)==0 or in_array('OR6',$OrdinanceApplied))) // and $PhyHandStat=='y'
{
    unset($GraceGivenToMarksId);
    unset($GraceGivenToSubEsType);
    unset($GraceGivenToSubEsId);
    unset($GraceGivenToChildEsId);
    unset($GraceValueToChildEsId);
    unset($GraceValueToMarksObt);
    unset($GraceValueToEsPSubId);
    unset($GraceType);

    $NotEligibleForGrace='No';
    foreach($ArrOfAllMarks as $AllMarksGrace1)
    {
        $ArrOfAllMarksBunch=explode("*",$AllMarksGrace1);
        $RMarksType=$ArrOfAllMarksBunch[1];
        $RMarksId=$ArrOfAllMarksBunch[2];
        $RMarksEsId=$ArrOfAllMarksBunch[3];
        $RMarksChildEsId=$ArrOfAllMarksBunch[4];
        $RMarksOG=$RMarksObt=$ArrOfAllMarksBunch[5];
        $RMarksMax=$ArrOfAllMarksBunch[6];
        $RMarksPas=$ArrOfAllMarksBunch[7];
        $RMarksPasFailStat=$ArrOfAllMarksBunch[8];
        $RMarksExmId=$ArrOfAllMarksBunch[9];
        $RMarksEsThPr=$ArrOfAllMarksBunch[10];
        $RMarksChildEsThPr=$ArrOfAllMarksBunch[13];
        $RMarksChildSeq=$ArrOfAllMarksBunch[14];
        $RMarksEsPSubId=$ArrOfAllMarksBunch[15];
        $ReuseGrace=0;
        
        if($RMarksPasFailStat=='0')
        {
            foreach($GraceGivenToChildEsId as $MyIndex => $SingleGraceGivenChildEsId)
            {
                if($RMarksType!='G')
                {
                    if(strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false and $GraceGivenToSubEsType[$MyIndex]!='G')
                    {
                        $ReuseGrace=$ReuseGrace+$GraceValueToChildEsId[$MyIndex];
                    }

                    if($RMarksType=='S' and in_array('G',$GraceGivenToSubEsType)  and strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false)
                    {
                        $ReuseGrace=$ReuseGrace+$GraceValueToChildEsId[$MyIndex];
                    }
                }
                elseif($RMarksType=='G')
                {
                    $ArrExplodeGroupHeads=array_filter(explode("&",$RMarksChildEsId));
                    foreach($ArrExplodeGroupHeads as $AbcIndex => $SingleExplodeGroupHeads)
                    {
                        if(strpos($SingleGraceGivenChildEsId, $SingleExplodeGroupHeads) !== false and $GraceGivenToSubEsType[$MyIndex]!='G')
                        {
                            $ReuseGrace=$ReuseGrace+$GraceValueToChildEsId[$MyIndex];
                        }
                    }
                }
            }
            $RMarksObt=$RMarksObt+$ReuseGrace;
        }
        
        if($RMarksPasFailStat=='0' and $RMarksObt<$RMarksPas and $NotEligibleForGrace=='No' and $RMarksExmId==$ExmId)
        {
            $GraceNeeded=$RMarksPas-$RMarksObt;
            if($GraceLimit>=$GraceNeeded)
            {
                $GraceLimit=$GraceLimit-$GraceNeeded;
                $GraceGivenToMarksId[]=$RMarksId;
                $GraceGivenToSubEsType[]=$RMarksType;
                $GraceGivenToSubEsId[]=$RMarksEsId;
                $GraceGivenToChildEsId[]=$RMarksChildEsId;
                $GraceValueToChildEsId[]=$GraceNeeded;
                $GraceValueToMarksObt[]=$RMarksObt;
                $GraceValueToEsPSubId[]=$RMarksEsPSubId;
                $GraceType[]='G';
            }
            else
            {
                $NotEligibleForGrace="Yes";
                unset($GraceGivenToMarksId);
                unset($GraceGivenToSubEsType);
                unset($GraceGivenToSubEsId);
                unset($GraceGivenToChildEsId);
                unset($GraceValueToChildEsId);
                unset($GraceValueToMarksObt);
                unset($GraceValueToEsPSubId);
            }
        }
        elseif($RMarksPasFailStat=='0' and $RMarksExmId!=$ExmId)
        {
            $NotEligibleForGrace="Yes";
        }
    }

    if($NotEligibleForGrace=="No")
    {
        foreach($GraceGivenToChildEsId as $UpdIndex => $SingleGivenToChildEsId)
        {
            $GMarksObt=$GraceValueToMarksObt[$UpdIndex];
            $GMarksEsId=$GraceGivenToSubEsId[$UpdIndex];
            $GMarksGrc=$GraceValueToChildEsId[$UpdIndex];
            $GMarksIds=$GraceGivenToMarksId[$UpdIndex];
            $GEsPSubId=$GraceValueToEsPSubId[$UpdIndex];

            $ArrChildEsId=array_filter(explode("|",$SingleGivenToChildEsId));
            $SubId=$ArrChildEsId[sizeof($ArrChildEsId)];
            $SqlCtStuMarksMaster="update CtStuMarksMaster set ObtMarks='$GMarksObt', TObtMarks='$GMarksObt', Grace='$GMarksGrc', TGrace='$GMarksGrc', PassFailStat='1', TPassFailStat='1' where MarksId='$GMarksIds' limit 1";
            $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);

            if($GraceGivenToSubEsType[$UpdIndex]!='S' and $GraceGivenToSubEsType[$UpdIndex]!='G')
            {
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$GMarksEsId,$SubId,$SingleGivenToChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,$EntryUser,$ArrGroupMasters,'U');
            }
            elseif($GraceGivenToSubEsType[$UpdIndex]=='G' and $GEsPSubId!='')
            {

                //patch to get the marks of subject if grace is applied to group then we have to update the marks of subject also
                $SqlMarksOfSubject="select MarksId as SubEsIdMarksId, ObtMarks as SubEsIdObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$GEsPSubId' and ChildEsId='|$GEsPSubId|' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                $ResMarksOfSubject=fexecute($SqlMarksOfSubject);
                $GetMarksOfSubject=farray_fetch($ResMarksOfSubject);
                extract($GetMarksOfSubject);


                $ObtGrpSubMarks=round($SubEsIdObtMarks+$GMarksGrc);
                $SqlCtStuMarksMaster1="update CtStuMarksMaster set ObtMarks=$ObtGrpSubMarks, TObtMarks=$ObtGrpSubMarks, PassFailStat='1', TPassFailStat='1' where MarksId='$SubEsIdMarksId' limit 1";
                $ResCtStuMarksMaster1=fexecute($SqlCtStuMarksMaster1);
            }
        }
        $OrdinanceApplied[]=$OrdinanceCode;
    }
}
?>