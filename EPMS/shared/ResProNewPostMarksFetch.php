<?php
if($NotEligibleForGrace=='No')
{
    unset($PartLevelMarksObt);
    unset($PartLevelMarksTot);
    unset($ArrOfAllMarks);
    //fetch student marks from CtStuMarksMaster table by using ArrOfAutoMarksId array. In this array we have stored marks autoincrment id which we have fetched in ResProNewPreMarksFetch.php page
    //we have remove subject id's etc conditions to fasten the speed and complexity as we have already done it in ResProNewPreMarksFetch.php page
    $SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where MarksId IN ( '" . implode($ArrOfAutoMarksId, "', '") . "')";
    $ResFetchAllMarks=fexecute($SqlFetchAllMarks);
    while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
    {
        extract($GetFetchAllMarks);
        $MarksEsType='N';
        if("|".$EsId."|"==$ChildEsId)
        {
            $MarksEsType='S';
        }
        
        unset($ArrOfChildEsIdThPr);
        $MyArrofChildEsId[]=$ChildEsId;
        $MyArrofChildSeq[]=$ChildSeq;
        $ArrChildEsIdCurrent=array_filter(explode("|",$ChildEsId));
        foreach($ArrChildEsIdCurrent as $SingleChildEsIdCurrent)
        {
            if(in_array($SingleChildEsIdCurrent,$ArrOfAutoEsId))
            {
                $LookUpIndex=array_search($SingleChildEsIdCurrent,$ArrOfAutoEsId);
                $ArrOfChildEsIdThPr[]=$ArrOfChildEsThPr[$LookUpIndex];
            }
        }

        $PipeChildEsThPr="|".implode("|",$ArrOfChildEsIdThPr)."|";
        $IndexOfChildEsId=array_search($ChildEsId,$ArrOfChildEsId);
        $MarksEsType=$ArrOfChildEsType[$IndexOfChildEsId];
        $MarksEsThPr=$ArrOfChildEsThPr[$IndexOfChildEsId];
        $MarksDist=$ArrOfDistMarks[$IndexOfChildEsId];
        $EsCredit=$ArrOfEsCredits[$IndexOfChildEsId];
        $EsPSubId=$ArrOfEsPSubId[$IndexOfChildEsId];

        //group patch
        if($ChildEsId=='G')
        {
            $MarksEsType='G';
            $PipeChildEsThPr='PipeChildEsThPr';
            $MarksEsThPr='MarksEsThPr';
            $GrpLookUpIndex=array_search("GRP-".$ChildSeq,$ArrOfAutoEsId);
            $PipeChildEsThPr=$ArrOfChildEsType[$GrpLookUpIndex];
            $ChildEsId=$ArrOfChildEsId[$GrpLookUpIndex];
            $EsCredit=$ArrOfEsCredits[$GrpLookUpIndex];
            $EsPSubId=$ArrOfEsPSubId[$GrpLookUpIndex];
        }
        else
        {
            $ChildSeq="ChildSeq";
        }

        $ArrOfAllMarks[]="*".$MarksEsType."*".$MarksId."*".$EsId."*".$ChildEsId."*".$ObtMarks."*".$MaxMarks."*".$PassMarks."*".$PassFailStat."*".$MarksExmId."*".$MarksEsThPr."*".$MarksDist."*".$EsCredit."*".$PipeChildEsThPr."*".$ChildSeq."*".$EsPSubId."*".$Grace."*".$SGrace."*".$ThfMarks."*";
        if($PassFailStat=='0' and $IsStudFailed!='Yes')
        {
            $IsStudFailed="Yes";
        }

        //patch to calculate grand total at part level MGM/MUHS
        if(in_array('Y',$ArrOfEsEsExclTot) and $MarksExmId==$ExmId)
        {
            if($ArrOfEsEsExclTot[$ChildEsId]=='Y')
            {
                $PartLevelMarksObt[]=$ObtMarks+$Grace+$SGrace+$ThfMarks;
                $PartLevelMarksTot[]=$MaxMarks;
            }
        }
    }
}
?>