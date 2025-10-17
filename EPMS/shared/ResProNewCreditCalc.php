<?php
//credit point calculation patch
$TotalObtCG=0;
$FinalTotalCredits=0;
$FinalTotalCredits2=0;
$TotalCreditAdmEsId=0;
$EfGrdPtsCgpa=0;
$EfGrdPts=0;
unset($ArrObtCGForSgpi);
unset($ArrTotCGForSgpi);
unset($ArrObtEfCredits);
if($IsCreditBased=='2' and $EmRejImpr!=3)
{
    foreach($ArrOfAllMarks as $CreditPointIndex => $SingleMarksBunch)
    {
        $ArrCreditOfAllMarksBunch=explode("*",$SingleMarksBunch);
        $RxMarksType=$ArrCreditOfAllMarksBunch[1];
        $RxMarksId=$ArrCreditOfAllMarksBunch[2];
        $RxMarksEsIdId=$ArrCreditOfAllMarksBunch[3];
        $RxMarksOG=$RxMarksObt=$ArrCreditOfAllMarksBunch[5];
        $RxMarksMax=$ArrCreditOfAllMarksBunch[6];
        $RxMarksPasFailStat=$ArrCreditOfAllMarksBunch[8];
        $RxMarksExmId=$ArrCreditOfAllMarksBunch[9];
        $RxMarksEsThPr=$ArrCreditOfAllMarksBunch[10];
        $RxMarksEsCredit=$ArrCreditOfAllMarksBunch[12];
        $RxGracesss=$ArrCreditOfAllMarksBunch[16];
        $RxSGracess=$ArrCreditOfAllMarksBunch[17];
        $RxThfMarks=$ArrCreditOfAllMarksBunch[18];
        
        if($RxMarksEsCredit!=0 or $RxMarksEsThPr=='S')
        {   
            
            $AObtMarks=$RxMarksObt+$RxGracesss+$RxSGracess+$RxThfMarks; //Temp storage for credit calculation
            if($RxMarksPasFailStat=='0')
            {
                $AObtMarks='0';
            }
            
            $AObtMarks=round(($AObtMarks*100)/$RxMarksMax);
            if($RxMarksType=='S' and $RxMarksEsThPr=='S')
            {
                //echo "<br>".$RxMarksExmId."--->".$EfRgId."--->".$RxMarksEsIdId."--->".$RxMarksEsCredit;
                $TotalCreditAdmEsId=$TotalCreditAdmEsId+$RxMarksEsCredit;
            }
            
            foreach($ArrGradePointMaster as $SingleElement)
            {
                $MarksFrom=$SingleElement["MarksFrom"];
                $MarksTo=$SingleElement["MarksTo"];
                $ObtCG=0;
                if($AObtMarks>=$MarksFrom and $AObtMarks<=$MarksTo)
                {
                    $GradePoints=$SingleElement["GradePoints"];
                    $GradeName=$SingleElement["GradeName"];
                    $GradeDesc=$SingleElement["GradeDesc"];
                    $ObtCG=$RxMarksEsCredit*$GradePoints;

                    //!in_array($RxMarksEsIdId,$ArrOfSubDontCountInGrandTotal) --> if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
                    if($RxMarksType=='S' and $RxMarksEsThPr=='S' and !in_array($RxMarksEsIdId,$ArrOfSubDontCountInGrandTotal))
                    {
                        $TotalObtCG=$TotalObtCG+$ObtCG;
                        if($RxMarksPasFailStat==1){
                            $ArrObtEfCredits[]=$RxMarksEsCredit;
                        }
                    }
                    
                    if($RxMarksExmId==$ExmId)
                    {
                        //!in_array($RxMarksEsIdId,$ArrOfSubDontCountInGrandTotal) --> if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
                        if($RxMarksType=='S' and $RxMarksEsThPr=='S' and $RxMarksPasFailStat==1 and !in_array($RxMarksEsIdId,$ArrOfSubDontCountInGrandTotal))
                        {
                            $ArrObtCGForSgpi[]=$ObtCG;
                            $ArrTotCGForSgpi[]=$ArrOfAutoEsIdEsCredit[$RxMarksEsIdId];
                        }
                        $UpdCtStuMarksMaster="update CtStuMarksMaster set GradePoints='$GradePoints', GradeName='$GradeName', GradeDesc='$GradeDesc', ObtCG='$ObtCG' where MarksId='$RxMarksId' limit 1";
                        $ResUpd=fexecute($UpdCtStuMarksMaster);
                    }
                }
            }
        }
    }

    foreach($ArrOfAfAdmEsId as $SingleAdmEsIdForCredit)
    {
        //if subject is not under flag --> Not Count In Grand Total? then dont take it for grand total --> Subject master
        if(!in_array($SingleAdmEsIdForCredit,$ArrOfSubDontCountInGrandTotal)){
            //$ArrOfAutoEsIdEsCredit[$EsId]=$EsCredit;
            $FinalTotalCredits=$FinalTotalCredits+$ArrOfAutoEsIdEsCredit[$SingleAdmEsIdForCredit];
        }
    }
    
    unset($ArrOfPrevEfSGPI);
    unset($ArrOfPrevGpa);
    unset($ArrOfPrevCredits);

    $EfSGPI=0;$EfCGPA=0;$EfSGPI2=0;$EfObtCredits=0;

	$EfObtCredits=array_sum($ArrObtEfCredits);
	$FinalTotalCredits2=array_sum($ArrTotCGForSgpi);
    $EfSGPI=number_format($TotalObtCG/$FinalTotalCredits,'2');
    $EfSGPI2=number_format(array_sum($ArrObtCGForSgpi)/array_sum($ArrTotCGForSgpi),'2');
	
    $ArrOfPrevGpa[]=$TotalObtCG;
    $ArrOfPrevCredits[]=$FinalTotalCredits;

	if(PARAM_CONFIG_MODE!='BATU'){
		$TotalObtCG=round($TotalObtCG);
	}
    
    $AddNscNssMarksInGrandTotal=0;
	foreach($OrdinanceMaster as $SingleOrdinanceMaster)
	{
		if($EfCate=='R'){ $TempEfCate='|1|'; }
		if($EfCate=='X'){ $TempEfCate='|2|'; }
		$OrdinanceCode=$SingleOrdinanceMaster['OrdCode']; //ordinance code
		
		//if candidate is NSC / NSS candidate and passed all subjects without grace then add 0.1 in SGPI
		if((sizeof($OrdinanceApplied)==0 or in_array('OR3',$OrdinanceApplied)) and strpos($EfSpFlag, '|NCC|') !== false and $FailSubCount==0 and $OrdinanceCode=='OR7')
		{
			$EfSGPIOld=$EfSGPI;
			$EfSGPI=$EfSGPI+$OrdGraceLimit3;
			if($EfSGPI<=10)
			{
				$OrdinanceApplied[]='OR7';
			}
			elseif($EfSGPI>10)
			{
				$EfSGPI=$EfSGPIOld;
				$OrdinanceApplied[]='OR7';
				$AddNscNssMarksInGrandTotal=$OrdGraceLimit2;
			}
		}
	}
	
    //patch to calculate CGPA
    $GetCate=get_val("select Cate from icrregnforms where RgNo='$EfRgId' limit 1","Cate");// check student lateral entry  05-11-2024(Rituja)
    if($GetCate == 'L'){ // added the condition for Lateral entry student 05-11-2024
       $SqlPrevExamSGPA="select EfGP_CR as PrevGpa, EfCredits as PrevCredits, EfSGPI as PrevSGPI from ExamForms where EfResult='P' and EfRgId='$EfRgId' and ExmSrNo<='$ExmSrNo' order by EfId desc";
        $ResPrevExamSGPA=fexecute($SqlPrevExamSGPA);
        while($GetPrevExamSGPA=farray_fetch($ResPrevExamSGPA)){
            extract($GetPrevExamSGPA);
            $ArrOfPrevEfSGPI[]=$PrevSGPI;
            $ArrOfPrevGpa[]=$PrevGpa;
            $ArrOfPrevCredits[]=$PrevCredits;
        }
    }
    else{
        foreach($ArrOfCGPAEmId as $SingleIndex => $SingleCGPAEmId)
        {
            $SingleCGPAEmSrNo=$ArrOfCGPAEmSrNo[$SingleIndex];
            if($SingleCGPAEmSrNo<$EfEmSrNo)
            {
                // remove EfEmId for Branch changed student 05-11-2024
                // $SqlPrevExamSGPA="select EfGP_CR as PrevGpa, EfCredits as PrevCredits, EfSGPI as PrevSGPI from ExamForms where EfEmId='$SingleCGPAEmId' and EfEmSrNo='$SingleCGPAEmSrNo' and EfRgId='$EfRgId' and ExmSrNo<='$ExmSrNo' order by EfId desc limit 1";
                $SqlPrevExamSGPA="select EfGP_CR as PrevGpa, EfCredits as PrevCredits, EfSGPI as PrevSGPI from ExamForms where EfEmSrNo='$SingleCGPAEmSrNo' and EfRgId='$EfRgId' and ExmSrNo<='$ExmSrNo' order by EfId desc limit 1";
                $ResPrevExamSGPA=fexecute($SqlPrevExamSGPA);
                $GetPrevExamSGPA=farray_fetch($ResPrevExamSGPA);
                extract($GetPrevExamSGPA);
                $ArrOfPrevEfSGPI[]=$PrevSGPI;
                $ArrOfPrevGpa[]=$PrevGpa;
                $ArrOfPrevCredits[]=$PrevCredits;
            }
        }
    }
    $ArrOfPrevEfSGPI[]=$EfSGPI;
    $EfCGPA=number_format(array_sum($ArrOfPrevEfSGPI)/sizeof($ArrOfPrevEfSGPI),'2');

    if(PARAM_CONFIG_MODE=='MGM'){
        $EfCGPA=bcadd(sprintf('%F', array_sum($ArrOfPrevGpa)/array_sum($ArrOfPrevCredits)), '0', 2);
        //$EfCGPA=sprintf('%F', array_sum($ArrOfPrevGpa)/array_sum($ArrOfPrevCredits));
    }

    foreach($CgpaGradePointMaster as $SingleElement)
    {
        if($SingleElement['MarksFrom']<=$EfSGPI and  $EfSGPI <=$SingleElement['MarksTo'])
        {
            $EfGrdPts=$SingleElement['GradeName'];
        }
    }

    $EligibleForGradeUpgration=false;
    if($EmIdEligibleFor5043AtCgpa==true and sizeof($OrdinanceApplied)==0 and $IsStudFailed!='Yes'){
        $NewCgpa=0.1+$EfCGPA;
        $EligibleForGradeUpgration=true;
    }
    
    //if instance is HBUS or BATU & exam is of final year then grade points should be calculated on the basis of CGPA
    if($EmConv=='Y' and (PARAM_CONFIG_MODE=='HBSU' or PARAM_CONFIG_MODE=='BATU')){
        foreach($CgpaGradePointMaster as $SingleElement)
        {
            if($SingleElement['MarksFrom']<=$EfCGPA and  $EfCGPA<=$SingleElement['MarksTo'])
            {
                $EfGrdPtsCgpa=$SingleElement['GradeName'];
            }

            if($SingleElement['MarksFrom']<=$NewCgpa and  $NewCgpa<=$SingleElement['MarksTo'] and $EligibleForGradeUpgration==true)
            {
                $EfGrdPtsCgpaWith5043=$SingleElement['GradeName'];
            }
        }

        if($EfGrdPtsCgpaWith5043!=$EfGrdPtsCgpa and $NewCgpa<=10 and $EligibleForGradeUpgration==true){
            $EfCGPA=$NewCgpa;
            $EfGrdPtsCgpa=$EfGrdPtsCgpaWith5043;
            $OrdinanceApplied[]=$OrdCodeEligibleFor5043AtCgpa;
        }
    }
    
    //custom earned credit calculation
    if($CoCalEC=='1')
    {
        foreach($ArrOfAfAdmEsId as $SingleAdmittedEsId)
        {
            unset($ArrEarnedCreditOf);
            unset($ArrEarnedCreditVal);
            unset($ArrEarnedCreditPF);
            unset($AllEarnedCredAtSubLvl);
            unset($MySetting);
            $WeHaveToCheck=['|S|IN|AS|','|S|EX|TH|','|S|EX|PR|','|S|'];
            foreach($WeHaveToCheck as $SingleWeHaveToCheck)
            {
                foreach($ArrOfAllMarks as $AllMarksSingle)
                {
                    $EarnedCredit='0';
                    if(strpos($AllMarksSingle, '*'.$SingleAdmittedEsId.'*') !== false and strpos($AllMarksSingle, '*'.$SingleWeHaveToCheck.'*') !== false)
                    {
                        $ArrCreditOfAllMarksBunch1=explode("*",$AllMarksSingle);
                        
                        $RxzMarksId=$ArrCreditOfAllMarksBunch1[2];
                        $RxzMarksEsId=$ArrCreditOfAllMarksBunch1[3];
                        $RxzMarksPasFailStat=$ArrCreditOfAllMarksBunch1[8];
                        $RxzMarksExmId=$ArrCreditOfAllMarksBunch1[9];
                        $RxzMarksEsCredit=$ArrCreditOfAllMarksBunch1[12];
                        $RxzMarksChEsIdThPr=$ArrCreditOfAllMarksBunch1[13];
                        $MySetting[]=$RxzMarksChEsIdThPr;
                        
                        if($SingleWeHaveToCheck=='|S|IN|AS|' and $RxzMarksChEsIdThPr=='|S|IN|AS|' and $RxzMarksEsId==$SingleAdmittedEsId)
                        {
                            if($RxzMarksPasFailStat=='1')
                            {
                                $EarnedCredit=$RxzMarksEsCredit;
                                $ArrEarnedCreditOf[]=$SingleWeHaveToCheck;
                                $ArrEarnedCreditVal[]=$EarnedCredit;
                                $ArrEarnedCreditPF[]=$RxzMarksPasFailStat;
                            }
                            elseif($RxzMarksPasFailStat=='0')
                            {
                                $EarnedCredit='0';
								$AllEarnedCredAtSubLvl[]=$EarnedCredit;
                            }
                        }
                        elseif($SingleWeHaveToCheck=='|S|EX|TH|' and $RxzMarksChEsIdThPr=='|S|EX|TH|' and $RxzMarksEsId==$SingleAdmittedEsId)
                        {
                            if($RxzMarksPasFailStat=='1' and $ArrEarnedCreditPF[array_search('|S|IN|AS|',$ArrEarnedCreditOf)]=='1')
                            {
                                $EarnedCredit=$RxzMarksEsCredit;
                                $ArrEarnedCreditOf[]=$SingleWeHaveToCheck;
                                $ArrEarnedCreditVal[]=$EarnedCredit;
                                $ArrEarnedCreditPF[]=$RxzMarksPasFailStat;
                            }
                            elseif($RxzMarksPasFailStat=='0')
                            {
                                $EarnedCredit='0';
								$AllEarnedCredAtSubLvl[]=$EarnedCredit;
                            }
                        }
                        elseif($SingleWeHaveToCheck=='|S|EX|PR|' and $RxzMarksChEsIdThPr=='|S|EX|PR|' and $RxzMarksEsId==$SingleAdmittedEsId)
                        {
                            if($RxzMarksPasFailStat=='1')
                            {
                                $EarnedCredit=$RxzMarksEsCredit;
                                $ArrEarnedCreditOf[]=$SingleWeHaveToCheck;
                                $ArrEarnedCreditVal[]=$EarnedCredit;
                                $ArrEarnedCreditPF[]=$RxzMarksPasFailStat;
                            }
                            elseif($RxzMarksPasFailStat=='0')
                            {
                                $EarnedCredit='0';
								$AllEarnedCredAtSubLvl[]=$EarnedCredit;
                            }
                        }
                        elseif($SingleWeHaveToCheck=='|S|' and $RxzMarksChEsIdThPr=='|S|' and $RxzMarksEsId==$SingleAdmittedEsId)
                        {
                            unset($SubLvlArrOfEarnedCredit);
                            if($ArrEarnedCreditPF[array_search('|S|IN|AS|',$ArrEarnedCreditOf)]=='1' and $ArrEarnedCreditPF[array_search('|S|EX|TH|',$ArrEarnedCreditOf)]=='1' and in_array('|S|EX|TH|',$MySetting))
                            {
                                $SubLvlArrOfEarnedCredit[]=$ArrEarnedCreditVal[array_search('|S|IN|AS|',$ArrEarnedCreditOf)];
                                $SubLvlArrOfEarnedCredit[]=$ArrEarnedCreditVal[array_search('|S|EX|TH|',$ArrEarnedCreditOf)];
                            }

                            if($ArrEarnedCreditPF[array_search('|S|EX|PR|',$ArrEarnedCreditOf)]=='1' and in_array('|S|EX|PR|',$MySetting))
                            {
                                $SubLvlArrOfEarnedCredit[]=$ArrEarnedCreditVal[array_search('|S|EX|PR|',$ArrEarnedCreditOf)];
                            }
							
							if(in_array('0',$AllEarnedCredAtSubLvl))
							{
								$EarnedCredit=0;
							}
							else
							{
								$EarnedCredit=array_sum($SubLvlArrOfEarnedCredit);
							}
                        }

                        $UpdateExtThEarnCredit="update CtStuMarksMaster set EarnedCredit='$EarnedCredit' where MarksId='$RxzMarksId' limit 1";
                        $ResultExtThEarnCredit=fexecute($UpdateExtThEarnCredit);
                    }
                }
            }
        }
    }
}

unset($ArrOfSubMarksTotal);
unset($ArrOfSubMarksObt);
unset($ArrOfSubPassFailStat);
unset($ArrOfSubPassFailEsId);
foreach($ArrOfAllMarks as $SingleMarks)
{
    if(strpos($SingleMarks, '*S*') !== false)
    {
        $ArrBunchOfSingleRecord=explode("*",$SingleMarks);
        $ArrOfSubMarksTotal[]=$ArrBunchOfSingleRecord[6];
        $ArrOfSubMarksObt[]=$ArrBunchOfSingleRecord[5];
        $ArrOfSubPassFailStat[]=$ArrBunchOfSingleRecord[8];
        $ArrOfSubPassFailEsId[]=$ArrBunchOfSingleRecord[3];
    }
}
?>