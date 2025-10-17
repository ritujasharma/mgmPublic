<?
//distinction, first class, second class, higher second calss at examination level
if($IsCreditBased=='1')
{
    unset($GraceOrdinanceMarkLimit);
    $GraceOrdinanceMarkLimit[]=($EfMaxMark*$OrdGraceLimit1)/100; //1% of total aggregate marks
    $GraceOrdinanceMarkLimit[]=$OrdGraceLimit2; //only marks
    $GraceLimit=min($GraceOrdinanceMarkLimit); //whichever is less should be the grace limit
    $NotEligibleForGrace='No';
    if($IsStudFailed=="No" and $DontAllowForPassingGrace=="No" and (sizeof($OrdinanceApplied)==0 or in_array('OR6',$OrdinanceApplied)) and $FailSubCount==0)
    {
        unset($GraceValueToChildEsId);
        unset($GraceType);
        $TotMarksObt=array_sum($ArrOfSubMarksObt);
        foreach($ArrOfEfClassVar as $OrdClassIndex => $SingleClassVar)
        {
            $SingleClassVal=$ArrOfEfClassVal[$OrdClassIndex];
            $SingleClassMarks=($EfMaxMark*$SingleClassVal)/100;
            $GraceNeededToGetClass=$SingleClassMarks-$TotMarksObt;
            if($SingleClassMarks>$TotMarksObt and $GraceNeededToGetClass<=$GraceLimit and $SingleClassVal!=0 and $NotEligibleForGrace=='No' and (sizeof($OrdinanceApplied)==0 or in_array('OR6',$OrdinanceApplied)))
            {
                $OrdinanceApplied[]=$OrdinanceCode;
                $GraceValueToChildEsId[]=$GraceNeededToGetClass;
                $GraceType[]='G';
            }
        }
    }
}
elseif($IsCreditBased==2 and (PARAM_CONFIG_MODE=='HBSU' or PARAM_CONFIG_MODE=='BATU')){
    //ordinance 5043 : https://smbgroup.atlassian.net/browse/IUMSW-321
    $EmIdEligibleFor5043AtCgpa=false;
    if(array_search('OR2', array_column($OrdinanceMaster, 'OrdCode')) and $EmConv=='Y' and $EfCate=='R' and sizeof($OrdinanceApplied)==0){
        unset($ArrOfEfIdForFreshAttempt);
        $SqlExamFormsFresh="select EfId as FreshAttemptEfId from ExamForms where EfRgId='$EfRgId' and EfEmId IN ( '" . implode($ArrOfCGPAEmId, "', '") . "' ) and EfStatus='E' and EfEmId!=$EmId and EfResult='P' and EfCate='R' and EfRuleRem=''";
        $ResExamFormsFresh=fexecute($SqlExamFormsFresh);
        while($GetExamFormsFresh=farray_fetch($ResExamFormsFresh)){
            extract($GetExamFormsFresh);
            $ArrOfEfIdForFreshAttempt[]=$FreshAttemptEfId;
        }

        //if candodate is passed all the previous examinations in first attempt without benefits of any extra additional grace rules
        //further code is in ResProNewCreditCalc page
        if(sizeof($ArrOfEfIdForFreshAttempt)+1==sizeof($ArrOfCGPAEmId)){
            $EmIdEligibleFor5043AtCgpa=true;
            $OrdCodeEligibleFor5043AtCgpa=$OrdinanceCode;
        }
    }
}
?>