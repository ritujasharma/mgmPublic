<?
//NSS & NCC Grace Rule
$NscNssGraceApplied="No";
if($IsStudFailed=="Yes" and sizeof($OrdinanceApplied)==0 and $NscNssMode=='Apply' and strpos($EfSpFlag, '|NCC|') !== false)
{
    unset($GraceGivenToMarksId);
    unset($GraceGivenToSubEsType);
    unset($GraceGivenToSubEsId);
    unset($GraceGivenToChildEsId);
    unset($GraceValueToChildEsIdNsc);
    unset($GraceValueToMarksObt);
    unset($GraceValueToEsPSubId);
    unset($GraceValuePassFailStat);
    //unset($GraceType);
    $GraceLimit=$OrdGraceLimit2; 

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
        $GraceOrdinanceMarkLimit[]=($RMarksMax*$OrdGraceLimit3)/100; //grace should not increase greater than 5% of head of passing
        $AllowedGraceAtHead=min($GraceOrdinanceMarkLimit);

        if($RMarksPasFailStat=='0')
        {
            foreach($GraceGivenToChildEsId as $MyIndex => $SingleGraceGivenChildEsId)
            {
                if($RMarksType!='G')
                {
                    if(strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false and $GraceGivenToSubEsType[$MyIndex]!='G')
                    {
                        $ReuseGrace=$ReuseGrace+$GraceValueToChildEsIdNsc[$MyIndex];
                    }

                    if($RMarksType=='S' and in_array('G',$GraceGivenToSubEsType) and strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false)
                    {
                        $ReuseGrace=$ReuseGrace+$GraceValueToChildEsIdNsc[$MyIndex];
                    }
                }
                elseif($RMarksType=='G')
                {
                    $ArrExplodeGroupHeads=array_filter(explode("&",$RMarksChildEsId));
                    foreach($ArrExplodeGroupHeads as $AbcIndex => $SingleExplodeGroupHeads)
                    {
                        if(strpos($SingleGraceGivenChildEsId, $SingleExplodeGroupHeads) !== false and $GraceGivenToSubEsType[$MyIndex]!='G')
                        {
                            $ReuseGrace=$ReuseGrace+$GraceValueToChildEsIdNsc[$MyIndex];
                        }
                    }
                }
            }
            $RMarksObt=$RMarksObt+$ReuseGrace;
        }

        if($RMarksPasFailStat=='0' and $RMarksObt>0 and $RMarksObt<$RMarksPas and $NotEligibleForGrace=='No' and $RMarksExmId==$ExmId and in_array($RMarksChildEsId,$ArrToChkAllMarksChildEsId))
        {
            $GraceNeeded=$RMarksPas-$RMarksObt;
            $PassFailStat='1';
            if($GraceNeeded>$AllowedGraceAtHead)
            {
                $GraceNeeded=$AllowedGraceAtHead;
                $PassFailStat='0';
            }

            if($GraceLimit>=$GraceNeeded and $AllowedGraceAtHead>=$GraceNeeded)
            {
                $GraceLimit=$GraceLimit-$GraceNeeded;
                $GraceGivenToMarksId[]=$RMarksId;
                $GraceGivenToSubEsType[]=$RMarksType;
                $GraceGivenToSubEsId[]=$RMarksEsId;
                $GraceGivenToChildEsId[]=$RMarksChildEsId;
                $GraceValueToChildEsIdNsc[]=$GraceNeeded;
                $GraceValueToMarksObt[]=$RMarksObt;
                $GraceValuePassFailStat[]=$PassFailStat;
                $GraceValueToEsPSubId[]=$RMarksEsPSubId;
                //$GraceType[]='G';
            }
        }
    }
    
    if($NotEligibleForGrace=="No")
    {
        foreach($GraceGivenToChildEsId as $UpdIndex => $SingleGivenToChildEsId)
        {
            $GMarksObt=$GraceValueToMarksObt[$UpdIndex];
            $GMarksPassFail=$GraceValuePassFailStat[$UpdIndex];
            $GMarksEsId=$GraceGivenToSubEsId[$UpdIndex];
            $GMarksGrc=$GraceValueToChildEsIdNsc[$UpdIndex];
            $GMarksIds=$GraceGivenToMarksId[$UpdIndex];
            $GEsPSubId=$GraceValueToEsPSubId[$UpdIndex];
            
            $NssObtMarks=$GMarksObt+$GMarksGrc;
            $ArrChildEsId=array_filter(explode("|",$SingleGivenToChildEsId));
            $SubId=$ArrChildEsId[sizeof($ArrChildEsId)];

            $SqlCtStuMarksMaster="update CtStuMarksMaster set ObtMarks='$NssObtMarks', TObtMarks='$NssObtMarks', SGrace='$GMarksGrc', PassFailStat='$GMarksPassFail', TPassFailStat='$GMarksPassFail' where MarksId='$GMarksIds' limit 1";
            $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);
            $NscNssGraceApplied="Yes";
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

    include("../shared/ResProNewPreMarksFetch.php");

}
elseif($NscNssMode=='Remove' and in_array('OR6',$OrdinanceApplied))
{
    foreach($ArrOfAfAdmEsId as $NssSingleEsId)
    {
        $NssPassFailStat=get_val("select PassFailStat from CtStuMarksMaster where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId' and EsId='$NssSingleEsId' and PassFailStat='0' limit 1","PassFailStat");
        if($NssPassFailStat=='0')
        {
            $UpdStuMarks="Update CtStuMarksMaster set ObtMarks=PObtMarks, PassFailStat=PPassFailStat, TObtMarks=PObtMarks, TPassFailStat=PPassFailStat, TGrace=0, Grace=0, SGrace=0,EarnedCredit=0, ThfMarks=0 where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId' and EsId='$NssSingleEsId' and EntryFlag='E'";
            $ResUpdStuMarks=fexecute($UpdStuMarks);
        }
    }
    
    $EfSubGrace=get_val("select sum(SGrace) as TotSGrace from CtStuMarksMaster where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId' and SGrace!='0' and EntryFlag='E'","TotSGrace");
    if($EfSubGrace<='0')
    {
        unset($OrdinanceApplied[array_search('OR6',$OrdinanceApplied)]);
    }
}
?>