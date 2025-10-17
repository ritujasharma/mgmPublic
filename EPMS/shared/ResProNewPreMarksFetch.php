<?
unset($CustomFailEsId);
unset($ArrOfAllMarks);
unset($ArrToCheckEsId);
unset($ArrToCheckExmId);
unset($ArrToCheckComb);
unset($MyArrofChildEsId);
unset($MyArrofChildSeq);
unset($ArrOfAutoMarksId);
unset($PartLevelMarksObt);
unset($PartLevelMarksTot);
$IsStudFailed="No";

//code to get currently appeared subjects marks
$SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId IN ( '" . implode($ArrOfEfExmEsId, "', '") . "') and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "')  and EntryFlag='E' and ChildEsId!=concat('|',EsId,'|') order by MarksId Asc";
$ResFetchAllMarks=fexecute($SqlFetchAllMarks);
while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
{
    extract($GetFetchAllMarks);
    if(in_array($EsId,$ArrOfEfExmEsId) and $MarksExmId==$ExmId and !in_array($ChildEsId,$MyArrofChildEsId))
    {
        $ArrOfAutoMarksId[]=$MarksId;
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
        if(in_array('Y',$ArrOfEsEsExclTot))
        {
            if($ArrOfEsEsExclTot[$ChildEsId]=='Y')
            {
                $PartLevelMarksObt[]=$ObtMarks+$Grace+$SGrace;
                $PartLevelMarksTot[]=$MaxMarks;
            }
        }
    }
}

//code to get the previously passed head marks. This code will execute only if MARKS_FAIL_LEVEL --> HEAD
//in traditional universities if student is passed in few heads and failed in few heads, then in ATKT examination they will appear only failed head. Hence to fetch previously passed head marks this code is written.
if(MARKS_FAIL_LEVEL=='HEAD')
{
    $SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId IN ( '" . implode($ArrOfEfExmEsId, "', '") . "') and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "') and ChildEsId NOT IN ( '" . implode($MyArrofChildEsId, "', '") . "') and EntryFlag='E' and ChildEsId!=concat('|',EsId,'|') and PassFailStat='1' order by MarksId Asc";
    $ResFetchAllMarks=fexecute($SqlFetchAllMarks);
    while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
    {
        extract($GetFetchAllMarks);
        if(in_array($EsId,$ArrOfEfExmEsId) and $MarksExmId!=$ExmId and !in_array($ChildEsId,$MyArrofChildEsId))
        {
            $ArrOfAutoMarksId[]=$MarksId;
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
        }
    }
}

//code to get previously appeared subjects marks
$SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId IN ( '" . implode($ArrOfAfAdmEsId, "', '") . "') and EsId NOT IN ( '" . implode($ArrOfEfExmEsId, "', '") . "') and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "')  and EntryFlag='E' and ChildEsId!=concat('|',EsId,'|') order by MarksId desc";
$ResFetchAllMarks=fexecute($SqlFetchAllMarks);
while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
{
    extract($GetFetchAllMarks);
    if(!in_array($EsId,$ArrOfEfExmEsId) and $MarksExmId!=$ExmId and !in_array($ChildEsId,$MyArrofChildEsId))
    {
        $ArrOfAutoMarksId[]=$MarksId;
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
    }
}

//group marks
if($GroupPresent=='True')
{
    $SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId='-11' and ChildEsId='G' and EntryFlag='E' and ChildEsId!=concat('|',EsId,'|') and ChildSeq IN ( '" . implode($ArrOfGrpIdToGetGroupMarks, "', '") . "' ) order by MarksId desc";
    $ResFetchAllMarks=fexecute($SqlFetchAllMarks);
    while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
    {
        extract($GetFetchAllMarks);
        if(!in_array($ChildSeq,$MyArrofChildSeq))
        {
            $ArrOfAutoMarksId[]=$MarksId;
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
        }
    }
}

//currently passed subject total marks
$SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo='$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId IN ( '" . implode($ArrOfEfExmEsId, "', '") . "') and EntryFlag='E' and ChildEsId=concat('|',EsId,'|') order by MarksId Asc";
$ResFetchAllMarks=fexecute($SqlFetchAllMarks);
while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
{
    extract($GetFetchAllMarks);
    if(in_array($EsId,$ArrOfEfExmEsId) and $MarksExmId==$ExmId and !in_array($ChildEsId,$MyArrofChildEsId))
    {
        $ArrOfAutoMarksId[]=$MarksId;
        $MarksEsType='N';
        if("|".$EsId."|"==$ChildEsId)
        {
            $MarksEsType='S';
        }
        
        unset($ArrOfChildEsIdThPr);
        $MyArrofChildEsId[]=$ChildEsId;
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

        if($PassFailStat=='0')
        {
            $CustomFailEsId[]=$EsId;
        }
    }

    $ArrToCheckEsId[]=$EsId;
    $ArrToCheckExmId[]=$MarksExmId;
    $ArrToCheckComb[]=$MarksExmId."-".$EsId;
}

//previously passed subject total marks
$SqlFetchAllMarks="select MarksId, EsId, ChildEsId, ChildSeq, ObtMarks, Grace, SGrace, ThfMarks, MaxMarks, PassMarks, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and RgNo='$EfRgId' and EmId='$EmId' and EsId IN ( '" . implode($ArrOfAfAdmEsId, "', '") . "') and EsId NOT IN ( '" . implode($ArrOfEfExmEsId, "', '") . "') and EntryFlag='E' and ChildEsId=concat('|',EsId,'|') order by MarksId desc";
$ResFetchAllMarks=fexecute($SqlFetchAllMarks);
while($GetFetchAllMarks=farray_fetch($ResFetchAllMarks))
{
    extract($GetFetchAllMarks);
    if(!in_array($EsId,$ArrOfEfExmEsId) and $MarksExmId!=$ExmId and !in_array($ChildEsId,$MyArrofChildEsId))
    {
        $ArrOfAutoMarksId[]=$MarksId;
        $MarksEsType='N';
        if("|".$EsId."|"==$ChildEsId)
        {
            $MarksEsType='S';
        }
        
        unset($ArrOfChildEsIdThPr);
        $MyArrofChildEsId[]=$ChildEsId;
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
    }

    $ArrToCheckEsId[]=$EsId;
    $ArrToCheckExmId[]=$MarksExmId;
    $ArrToCheckComb[]=$MarksExmId."-".$EsId;
}

$MyCustWrkFlwId='2';
if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS')
{
	$MyCustWrkFlwId='5';
}

$GetThisExmEsId=get_val("select Extra1 from CtStuWrkFlwElgMaster where WrkFlwId='$MyCustWrkFlwId' and EmId='$EmId' and ExmId='$ExmId' and RgNo='$EfRgId' and ElgStat='1' limit 1","Extra1");

$ArrOfThisExmEsId=array_filter(explode("|",$GetThisExmEsId));

$DoNotProcessResult="False";
$DoNotApplyGrace="False";
if(DO_NOT_PROCESS_RESULT_IF_MARK_ENTRY_MISSING=='True')
{
	foreach($ArrOfAfAdmEsId as $CheckForThisEsId)
	{
		if(in_array($CheckForThisEsId,$ArrOfThisExmEsId))
		{
			if(!in_array($ExmId."-".$CheckForThisEsId,$ArrToCheckComb))
			{
				$DoNotProcessResult="True";
			}
		}
		elseif(!in_array($CheckForThisEsId,$ArrOfThisExmEsId))
		{
			if(!in_array($CheckForThisEsId,$ArrToCheckEsId))
			{
				$DoNotProcessResult="True";
			}
		}
	}
}

if(DO_NOT_PROCESS_RESULT_IF_MARK_ENTRY_MISSING=='False')
{
	foreach($ArrOfAfAdmEsId as $CheckForThisEsId)
	{
		if(in_array($CheckForThisEsId,$ArrOfThisExmEsId))
		{
			if(!in_array($ExmId."-".$CheckForThisEsId,$ArrToCheckComb))
			{
				$DoNotApplyGrace="True";
			}
		}
		elseif(!in_array($CheckForThisEsId,$ArrOfThisExmEsId))
		{
			if(!in_array($CheckForThisEsId,$ArrToCheckEsId))
			{
				$DoNotApplyGrace="True";
			}
		}
	}
}

unset($ArrOfSubMarksTotal);
unset($ArrOfSubMarksObt);
unset($ArrOfSubPassFailStat);
unset($ArrOfSubPassFailEsId);
$FailSubCount=0;
$DontAllowForPassingGrace="No";
foreach($ArrOfAllMarks as $SingleMarks)
{
    if(strpos($SingleMarks, '*S*') !== false)
    {
        $ArrBunchOfSingleRecord=explode("*",$SingleMarks);
        $ArrOfSubMarksTotal[]=$ArrBunchOfSingleRecord[6];
        $ArrOfSubMarksObt[]=$ArrBunchOfSingleRecord[5];
        $ArrOfSubPassFailStat[]=$ArrBunchOfSingleRecord[8];
        $ArrOfSubPassFailEsId[]=$ChkClgUnivEsId=$ArrBunchOfSingleRecord[3];
        if($ArrBunchOfSingleRecord[8]=='0')
        {
            ++$FailSubCount;
            //If subject is college level then for MGM there should no grace applicable to that subject. 
            //If student is failed at college level subject then he will not pass the complete examination. 
            //Grace is given if candidate is passing complete examination. 
            //Hence no grace should be applicable for all subjects, hence we are checking if he is failed in college level subject or not.
            if($ArrOfAutoEsIdClgUniv[$ChkClgUnivEsId]=='C' and PARAM_CONFIG_MODE=='MGM')
            {
                $DontAllowForPassingGrace="Yes";
            }
        }

        if($ArrBunchOfSingleRecord[5]=='-11' or $ArrBunchOfSingleRecord[5]=='-11.11' or $ArrBunchOfSingleRecord[5]=='-12')
        {
            $DontAllowForPassingGrace="Yes";
        }
    }

    if($ArrBunchOfSingleRecord[5]=='-11' or $ArrBunchOfSingleRecord[5]=='-11.11' or $ArrBunchOfSingleRecord[5]=='-12')
    {
        $DontAllowForPassingGrace="Yes";
    }
}

unset($ArrOfEsTotMarks);
foreach($ArrOfAfAdmEsId as $SingleAdmEsId)
{
    foreach($ArrSubMaster as $SingleSubMaster1)
    {
        if(strpos($SingleSubMaster1, "*".$SingleAdmEsId."*") !== false and strpos($SingleSubMaster1, '*S*') !== false)
        {
            $ArrOfSubMasterBunch=explode('*',$SingleSubMaster1);
            $ArrOfEsTotMarks[]=$ArrOfSubMasterBunch[5];
        }
    }
}

unset($ArrOfEfEsTotMarks);
foreach($ArrOfEfExmEsId as $SingleAdmEfEsId)
{
    foreach($ArrSubMaster as $SingleSubMaster2)
    {
        if(strpos($SingleSubMaster2, "*".$SingleAdmEfEsId."*") !== false and strpos($SingleSubMaster2, '*S*') !== false)
        {
            $ArrOfSubMasterBunch=explode('*',$SingleSubMaster2);
            $ArrOfEfEsTotMarks[]=$ArrOfSubMasterBunch[5];
        }
    }
}

//Admission form appearing subject total
$EfMaxMark=array_sum($ArrOfEsTotMarks);

//Exam form appearing subject total
$EfEsMaxMark=array_sum($ArrOfEfEsTotMarks);
?>