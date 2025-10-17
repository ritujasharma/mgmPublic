<?

//condonation rule
if($IsStudFailed=="Yes" and $DontAllowForPassingGrace=="No" and (sizeof($OrdinanceApplied)==0 or (sizeof($OrdinanceApplied)==1 and in_array('OR6',$OrdinanceApplied))))
{
    $GraceHeadCountLimit=$OrdHeadCount;
    $CountOfHeadsToWhichGraceIsGiven=1;
    unset($GraceGivenToMarksId);
    unset($GraceGivenToSubEsType);
    unset($GraceGivenToSubEsId);
    unset($GraceGivenToChildEsId);
    unset($GraceValueToChildEsId);
    unset($GraceValueToMarksObt);
    unset($GraceValueToEsPSubId);
    unset($GraceType);
    
    $GraceLimit=$OrdGraceLimit3; 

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

        unset($GraceOrdinanceMarkLimit);
        $GraceOrdinanceMarkLimit[]=($EfMaxMark*$OrdGraceLimit1)/100; //1% of total aggregate marks
        $GraceOrdinanceMarkLimit[]=($RMarksMax*$OrdGraceLimit2)/100; //10% of the head marks in which failed
        
        if(PARAM_CONFIG_MODE!="MUHS")
        {
            $AllowedGraceAtHead=min($GraceOrdinanceMarkLimit); //in campus lower figure we have to take
            $GraceHeadCountLimit=$OrdHeadCount;
        }
        elseif(PARAM_CONFIG_MODE=="MUHS")
        {
            $AllowedGraceAtHead=max($GraceOrdinanceMarkLimit); //in muhs higher figurre we have to take
        }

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

                    if($RMarksType=='S' and in_array('G',$GraceGivenToSubEsType) and strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false)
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
            $GraceNeeded=$RMarksPas-$RMarksObt; //10
            if($GraceLimit>=$GraceNeeded and $AllowedGraceAtHead>=$GraceNeeded and $FailSubCount<=$OrdSubCount)
            {
                if($GraceNeeded > 0 ) {
                    ++$CountOfHeadsToWhichGraceIsGiven;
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
                unset($GraceType);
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
            $GGraceType=$GraceType[$UpdIndex];
            $GMarksObt=$GraceValueToMarksObt[$UpdIndex];
            $GMarksEsId=$GraceGivenToSubEsId[$UpdIndex];
            //Condition added for Grace Rule 4: Condonation (DPharma) 
            $Grace_Rule_4 = $OrdinanceMaster[0]['OrdCode'];
            if($Grace_Rule_4 == 'OR4.4'){$maximum_grace_marks = 5;}elseif($Grace_Rule_4 == 'OR4.5'){$maximum_grace_marks = 6;}
            if(($Grace_Rule_4 == 'OR4.4' || $Grace_Rule_4 == 'OR4.5') and PARAM_CONFIG_MODE=='MGM'){
                if($GraceValueToChildEsId[$UpdIndex] <= $maximum_grace_marks ){
                    $GMarksGrc=$GraceValueToChildEsId[$UpdIndex];
                    $PassFailStat= 1;
                    $TPassFailStat= 1;
                }
                else{
                    $GMarksGrc= 0;
                    $PassFailStat= 0;
                    $TPassFailStat= 0;
                }
            }else{
                $GMarksGrc=$GraceValueToChildEsId[$UpdIndex];
                $PassFailStat= 1;
                $TPassFailStat= 1;
            }
            $GMarksIds=$GraceGivenToMarksId[$UpdIndex];
            $GEsPSubId=$GraceValueToEsPSubId[$UpdIndex];

            $ArrChildEsId=array_filter(explode("|",$SingleGivenToChildEsId));
            $SubId=$ArrChildEsId[sizeof($ArrChildEsId)];
            if($GGraceType=='G')
            {
                $SqlCtStuMarksMaster="update CtStuMarksMaster set Grace='$GMarksGrc', TGrace='$GMarksGrc', PassFailStat='$PassFailStat', TPassFailStat='$TPassFailStat' where MarksId='$GMarksIds' limit 1";
            }
            
            $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);

            if($GraceGivenToSubEsType[$UpdIndex]!='S' and $GraceGivenToSubEsType[$UpdIndex]!='G')
            {
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$GMarksEsId,$SubId,$SingleGivenToChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,$EntryUser,$ArrGroupMasters,'U');
            }
            elseif($GraceGivenToSubEsType[$UpdIndex]=='G' and $GEsPSubId!='')
            {
                //patch to get the marks of subject if grace is applied to group then we have to update the marks of subject also
                $SqlMarksOfSubject="select MarksId as SubEsIdMarksId, ObtMarks as SubEsIdObtMarks, MaxMarks as SubEsIdObtMaxMarks from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$GEsPSubId' and ChildEsId='|$GEsPSubId|' and RgNo='$EfRgId' and EntryFlag='E' order by MarksId desc limit 1";
                $ResMarksOfSubject=fexecute($SqlMarksOfSubject);
                $GetMarksOfSubject=farray_fetch($ResMarksOfSubject);
                extract($GetMarksOfSubject);

                $SubPassFailStat=1;
                $ObtGrpSubMarks=round($SubEsIdObtMarks+$GMarksGrc);
                $SqlCtStuMarksMaster1="update CtStuMarksMaster set ObtMarks=$ObtGrpSubMarks, TObtMarks=$ObtGrpSubMarks, PassFailStat=$SubPassFailStat, TPassFailStat=$SubPassFailStat where MarksId='$SubEsIdMarksId' limit 1";
                $ResCtStuMarksMaster1=fexecute($SqlCtStuMarksMaster1);
            }
        }

        $OrdinanceApplied[]=$OrdinanceCode;
    }
}
?>