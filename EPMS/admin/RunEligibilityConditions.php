<?php
foreach($ArrOfStudentData as $SingleStudentData)
{
    $PatchType=$SingleStudentData['PatchType'];
    if($PatchType=='All')
    {
        $AfId=$SingleStudentData['AfId'];
        $SnNo=$SingleStudentData['SnNo'];
        $ExmId=$SingleStudentData['ExmId'];
        $SnSrNo=$SingleStudentData['SnSrNo'];
        $ExmSrNo=$SingleStudentData['ExmSrNo'];
        $PRNo=$SingleStudentData['PRNo'];
        $CollegeId=$SingleStudentData['CollegeId'];
        $ExmEsId=$SingleStudentData['ExmEsId'];
        $ArrOfExmEsId=array_filter(explode('|',$ExmEsId));
        $Counter++;

        foreach($ArrOfElgCond as $SingleCondEachTime)
        {
            $CondId=$SingleCondEachTime['CondId'];
            $CondEmId=$SingleCondEachTime['CondEmId'];
            $CondEmSrNo=$SingleCondEachTime['CondEmSrNo'];
            $CondEmSrNo=$SingleCondEachTime['CondEmSrNo'];
            $CondCriteria=$SingleCondEachTime['CondCriteria'];
            $CondValue=$SingleCondEachTime['CondValue'];
            $AtKtOperator=get_val("select CdSpFlag from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdSpFlag");

            //unsetting array
            unset($ArrOfAttendDupComb);
            unset($ArrofEsIdEligible);
            unset($ArrofEsIdNotEligible);
            unset($ArrofEsIdEligibleForIA);
            unset($ArrofEsIdNotEligibleForIA);

            if(in_array(8,$ArrOfCondIds) and $CondId==8 and !in_array($CondId,$ArrAlreadyVisitedCondId)) //Tution fees approval
            {
                $SqlTutionFees="select RgNo, TutionFees from CtAdmsnForm where ExmSrNo<=$ExmSrNo and CfCoId='$sel_course' and EmSrNo=$CondEmSrNo and RgNo IN ( '" . implode($ArrOfStudentRgNo, "', '") . "' ) and EntryFlag='E'"; // and RgNo='$PRNo'
                $ResTutionFees=fexecute($SqlTutionFees);
                while($GetTutionFees=farray_fetch($ResTutionFees))
                {
                    extract($GetTutionFees);
                    $ArrAlreadyVisitedCondId[]=$CondId."".$CondEmSrNo;
                    if($TutionFees==1)
                    {
                        $ElgStat=1;
                    }
                    else
                    {
                        $ElgStat=0;
                    }

                    $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$RgNo, 'ElgSub'=>'NonSubCond', 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$RgNo."_".$CondId."_".$CondEmSrNo);
                }
            }

            if(in_array(9,$ArrOfCondIds) and $CondId==9 and !in_array($CondId,$ArrAlreadyVisitedCondId)) //Thesis approval
            {
                $SqlThesisStat="select RgNo, ThesisStat from CtAdmsnForm where ExmSrNo<=$ExmSrNo and CfCoId='$sel_course' and EmSrNo=$CondEmSrNo and RgNo IN ( '" . implode($ArrOfStudentRgNo, "', '") . "' ) and EntryFlag='E'"; // and RgNo='$PRNo'
                $ResThesisStat=fexecute($SqlThesisStat);
                while($GetThesisStat=farray_fetch($ResThesisStat))
                {
                    extract($GetThesisStat);
                    $ArrAlreadyVisitedCondId[]=$CondId."".$CondEmSrNo;
                    if($ThesisStat==1)
                    {
                        $ElgStat=1;
                    }
                    else
                    {
                        $ElgStat=0;
                    }

                    $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$RgNo, 'ElgSub'=>'NonSubCond', 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$RgNo."_".$CondId."_".$CondEmSrNo);
                }
            }
            
            if(in_array(7,$ArrOfCondIds) and $CondId==7 and !in_array($CondId,$ArrAlreadyVisitedCondId)) //Hallticket approval
            {
                $SqlHallTktApproval="select EfRgId, EfPayStat, EfHallTkt from ExamForms where ExmSrNo<=$ExmSrNo and EfEmSrNo=$CondEmSrNo and EfEmId IN ( '" . implode($ArrOfParallelEmId, "', '") . "' ) and EfRgId IN ( '" . implode($ArrOfStudentRgNo, "', '") . "' ) and EntryFlag='E'"; // and RgNo='$PRNo'
                $ResHallTktApproval=fexecute($SqlHallTktApproval);
                while($GetHallTktApproval=farray_fetch($ResHallTktApproval))
                {
                    extract($GetHallTktApproval);
                    $ArrAlreadyVisitedCondId[]=$CondId."".$CondEmSrNo;
                    if($EfPayStat==E and $EfHallTkt==1)
                    {
                        $ElgStat=1;
                    }
                    else
                    {
                        $ElgStat=0;
                    }

                    $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$RgNo, 'ElgSub'=>'NonSubCond', 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$RgNo."_".$CondId."_".$CondEmSrNo);
                }
            }

            if(($CondId==3 or $CondId==11) and !in_array($CondId,$ArrAlreadyVisitedCondId)) //Atkt
            {
                $ArrOfCondEmId=array_unique(array_filter(explode("|",$CondEmId)));
                $ArrOfCondEmSrNo=array_unique(array_filter(explode("|",$CondEmSrNo)));
                foreach($ArrOfCondEmSrNo as $AtKtCondEmSrNo)
                {
                    $SqlExamFormsAtkt="select EfFailEsCount, EfRgId, EfResult from ExamForms where ExmSrNo<=$ExmSrNo and EfEmSrNo=$AtKtCondEmSrNo and EfEmId IN ( '" . implode($ArrOfParallelEmId, "', '") . "' ) and EfRgId IN ( '" . implode($ArrOfStudentRgNo, "', '") . "' ) order by EfId desc";
                    $ResExamFormsAtkt=fexecute($SqlExamFormsAtkt);
                    while($GetExamFormsAtkt=farray_fetch($ResExamFormsAtkt))
                    {
                        extract($GetExamFormsAtkt);
                        if($ArrOfAtKtStudData[$EfRgId."_".$AtKtCondEmSrNo]=='')
                        {
                            if($EfResult=='P' or $EfResult=='F')
                            {
                                $ArrOfAtKtStudData[$EfRgId."_".$AtKtCondEmSrNo]=$EfFailEsCount;
                            }
                            else
                            {
                                $ArrOfAtKtStudData[$EfRgId."_".$AtKtCondEmSrNo]='NE';
                            }
                        }
                    }
                }

                foreach($ArrOfStudentRgNo as $SingleAtktRgNo)
                {
                    unset($ArrFailedSubjectCount);
                    $ExamFormNotFound=0;
                    foreach($ArrOfCondEmSrNo as $AtKtCondEmSrNo1)
                    {
                        $FailedSubjectCount=$ArrOfAtKtStudData[$SingleAtktRgNo."_".$AtKtCondEmSrNo1];
                        if($FailedSubjectCount=='' and $FailedSubjectCount=='NE')
                        {
                            $ExamFormNotFound=1;
                        }
                        elseif($FailedSubjectCount>=0 and $FailedSubjectCount!='NE')
                        {
                            $ArrFailedSubjectCount[]=$FailedSubjectCount;
                        }
                    }

                    if($ExamFormNotFound==1)
                    {
                        $ElgStat=0;
                    }
                    elseif($ExamFormNotFound==0)
                    {
                        $TotalFaliedSubjectCount=array_sum($ArrFailedSubjectCount);
                        $ConditionResult=eval('return ' . $TotalFaliedSubjectCount . $AtKtOperator . $CondValue . ';');
                        $ElgStat=0;
                        if($ConditionResult==1)
                        {
                            $ElgStat=1;
                        }
                    }

                    $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$SingleAtktRgNo, 'ElgSub'=>'NonSubCond', 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$SingleAtktRgNo."_".$CondId."_".$CondEmSrNo);
                }
            }

            if(in_array(12,$ArrOfCondIds) and $CondId==12 and !in_array($CondId,$ArrAlreadyVisitedCondId)) //Exam form pre approval
            {
                $SqlThesisStat="select RgNo, EfApprovStat from CtAdmsnForm where ExmSrNo<=$ExmSrNo and CfCoId='$sel_course' and EmSrNo=$CondEmSrNo and RgNo IN ( '" . implode($ArrOfStudentRgNo, "', '") . "' ) and EntryFlag='E'"; // and RgNo='$PRNo'
                $ResThesisStat=fexecute($SqlThesisStat);
                while($GetThesisStat=farray_fetch($ResThesisStat))
                {
                    extract($GetThesisStat);
                    $ArrAlreadyVisitedCondId[]=$CondId."".$CondEmSrNo;
                    if(strpos($EfApprovStat,'|'.$ExmId."=>1|")!==false)
                    {
                        $ElgStat=1;
                    }
                    else
                    {
                        $ElgStat=0;
                    }

                    $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$RgNo, 'ElgSub'=>'NonSubCond', 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$RgNo."_".$CondId."_".$CondEmSrNo);
                }
            }

            if(in_array(2,$ArrOfCondIds) and $CondId==2) //attendance criteria
            {
                $SqlFetchAttendance="select EsId, EsThPr, AtndPrcnt from CtStuAtendMaster where ExmSrNo<=$ExmSrNo and EmId=$CondEmId and RgNo='$PRNo' and EsId IN ( '" . implode($ArrOfExmEsId, "', '") . "' ) order by AtndId desc";
                $ResFetchAttendance=fexecute($SqlFetchAttendance);
                while($GetFetchAttendance=farray_fetch($ResFetchAttendance))
                {
                    extract($GetFetchAttendance);
                    if($ArrOfAttendDupComb[$EsId.'_'.$EsThPr.'_'.$PRNo]=='')
                    {
                        $ArrOfAttendDupComb[$EsId.'_'.$EsThPr.'_'.$PRNo]=$AtndPrcnt;
                        if($ArrOfAttendCritCombination[$EsId.'_'.$EsThPr]!='')
                        {
                            $Threshold=$ArrOfAttendCritCombination[$EsId.'_'.$EsThPr];
                            $Value=$ArrOfAttendDupComb[$EsId.'_'.$EsThPr.'_'.$PRNo];
                            if($Threshold>$Value)
                            {
                                $ArrofEsIdNotEligible[$EsId.'_'.$EsThPr]=$EsId;
                            }
                            elseif($Threshold<=$Value)
                            {
                                $ArrofEsIdEligible[$EsId.'_'.$EsThPr]=$EsId;
                            }
                        }
                    }
                }
                
                //this patch is written if Attendnace entry not found for particular student for particular head then make him Not Eligible for that combination
                foreach($ArrOfApplicableAttendnaceCrit as $IndexOfAttendEsId => $SingleApplicableCrit)
                {
                    $CheckThisEsIdForAttend=$ArrOfApplicableAttendnaceCritEsId[$IndexOfAttendEsId];
                    if($ArrofEsIdEligible[$SingleApplicableCrit]=='' and $ArrofEsIdNotEligible[$SingleApplicableCrit]=='' and in_array($CheckThisEsIdForAttend,$ArrOfExmEsId) and $ArrOfAttendCritCombination[$SingleApplicableCrit]!=0)
                    {
                        $ArrofEsIdNotEligible[$SingleApplicableCrit]=$CheckThisEsIdForAttend;
                    }
                }
               
                if(in_array(0,$ArrOfAttendCritCombination))
                {
                    foreach($ArrOfAttendCritCombination as $IndexOfCombination => $SingleAttendCritCombination)
                    {
                        if($SingleAttendCritCombination==0)
                        {
                            $ArrOfIndexOfCombination=explode("_",$IndexOfCombination);
                            $ArrofEsIdEligible[$IndexOfCombination]=$ArrOfIndexOfCombination[0];
                        }
                    }
                }

                //attendance eligible student subjects
                if(sizeof($ArrofEsIdNotEligible)>0)
                {
                    $FinalArrOfAttendElgStud=array_diff($ArrofEsIdEligible,$ArrofEsIdNotEligible);
                }
                else
                {
                    $FinalArrOfAttendElgStud=$ArrofEsIdEligible;
                }

                $FinalArrOfAttendElgStud=array_unique($FinalArrOfAttendElgStud);
                if(sizeof($FinalArrOfAttendElgStud)>0)
                {
                    $ElgStat=1;
                }
                else
                {
                    unset($FinalArrOfAttendElgStud);
                    $ElgStat=0;
                }

                $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$PRNo, 'ElgSub'=>$FinalArrOfAttendElgStud, 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$PRNo."_".$CondId."_".$CondEmSrNo);
            }
            
            if(in_array(4,$ArrOfCondIds) and $CondId==4) //IA criteria
            {
                $SqlIaAttendMaster="select EsId, ChildEsId, ObtMarks, MaxMarks from CtStuMarksMaster where ExmSrNo<=$ExmSrNo and EmId=$CondEmId and RgNo='$PRNo' and EsId IN ( '" . implode($ArrOfExmEsId, "', '") . "' ) and ChildEsId IN ('" . implode($ArrOfIACritChildEsId, "', '") . "') and EntryFlag='E' order by MarksId desc";
                $ResIaAttendMaster=fexecute($SqlIaAttendMaster);
                while($GetIaAttendMaster=farray_fetch($ResIaAttendMaster))
                {
                    extract($GetIaAttendMaster);
                    if($ArrOfIADupComb[$EsId.'_'.$ChildEsId.'_'.$PRNo]=='')
                    {
                        $ArrOfIADupComb[$EsId.'_'.$ChildEsId.'_'.$PRNo]=$ObtMarks;
                        $IndexOfEsIdAssesCrit=array_search($ChildEsId,$ArrOfIACritChildEsId);
                        $ThresholdValPercent=$ArrOfIACritCombination[$IndexOfEsIdAssesCrit];
                        $MarksObtPercent=round((100*$ObtMarks)/$MaxMarks);
                        if($ThresholdValPercent>$MarksObtPercent)
                        {
                            $ArrofEsIdNotEligibleForIA[$IndexOfEsIdAssesCrit]=$EsId;
                        }
                        elseif($ThresholdValPercent<=$MarksObtPercent)
                        {
                            $ArrofEsIdEligibleForIA[$IndexOfEsIdAssesCrit]=$EsId;
                        }
                    }
                }

                //this patch is written if IA entry not found for particular student for particular head then make him Not Eligible for that combination
                foreach($ArrOfApplicableIACrit as $IndexOfIaEsId => $SingleApplicableIaCrit)
                {
                    $CheckThisEsIdForIa=$ArrOfApplicableIACritEsId[$IndexOfIaEsId];
                    if($ArrofEsIdEligibleForIA[$SingleApplicableIaCrit]=='' and $ArrofEsIdNotEligibleForIA[$SingleApplicableIaCrit]=='' and in_array($CheckThisEsIdForIa,$ArrOfExmEsId) and $ArrOfIACritCombination[$SingleApplicableIaCrit]!=0)
                    {
                        $ArrofEsIdNotEligibleForIA[$SingleApplicableIaCrit]=$CheckThisEsIdForIa;
                    }
                }
                
                if(in_array(0,$ArrOfIACritCombination))
                {
                    foreach($ArrOfIACritCombination as $IndexOfCombination => $SingleIACritCombination)
                    {
                        if($SingleIACritCombination==0)
                        {
                            $ArrOfIndexOfCombination=explode("_",$IndexOfCombination);
                            $ArrofEsIdEligibleForIA[$IndexOfCombination]=$ArrOfIndexOfCombination[0];
                        }
                    }
                }

                //IA eligible student subjects
                if(sizeof($ArrofEsIdNotEligibleForIA)>0)
                {
                    $FinalArrOfIAElgStud=array_diff($ArrofEsIdEligibleForIA,$ArrofEsIdNotEligibleForIA);
                }
                else
                {
                    $FinalArrOfIAElgStud=$ArrofEsIdEligibleForIA;
                }

                $FinalArrOfIAElgStud=array_unique($FinalArrOfIAElgStud);
                if(sizeof($FinalArrOfIAElgStud)>0)
                {
                    $ElgStat=1;
                }
                else
                {
                    unset($FinalArrOfIAElgStud);
                    $ElgStat=0;
                }
                $ArrOfCondWiseStatus[]=array('CondId'=>$CondId, 'CondEmId'=>$CondEmId, 'PRNo'=>$PRNo, 'ElgSub'=>$FinalArrOfIAElgStud, 'ElgStat'=>$ElgStat, 'PrNo_CondId_CondEmSrNo'=>$PRNo."_".$CondId."_".$CondEmSrNo);
            }
        }
    }
}

$CounterOfInsertion=0;
$CounterOfFinalInsertion=0;
foreach($ArrOfStudentData as $SingleStudentData)
{
    unset($ArrOfCondWiseElgStat);
    unset($ArrOfCondWiseElgSub);

    $PatchType=$SingleStudentData['PatchType'];
    if($PatchType=='All')
    {
        $StudentCondCount=0;
        $AfId=$SingleStudentData['AfId'];
        $EfId=$SingleStudentData['EfId'];
        $SnNo=$SingleStudentData['SnNo'];
        $ExmId=$SingleStudentData['ExmId'];
        $SnSrNo=$SingleStudentData['SnSrNo'];
        $ExmSrNo=$SingleStudentData['ExmSrNo'];
        $PRNo=$SingleStudentData['PRNo'];
        $CollegeId=$SingleStudentData['CollegeId'];
        $ExmEsId=$SingleStudentData['ExmEsId'];
        $ArrOfEsIdStudentAppearing=array_unique(array_filter(explode("|",$ExmEsId)));
        
        foreach($ArrOfElgCond as $SingleCondEachTime)
        {
            $CondId=$SingleCondEachTime['CondId'];
            $CondEmId=$SingleCondEachTime['CondEmId'];
            $CondEmSrNo=$SingleCondEachTime['CondEmSrNo'];

            //finding record in array for respective PRN, Condition & EmSrNo
            if(in_array($PRNo."_".$CondId."_".$CondEmSrNo, array_column($ArrOfCondWiseStatus, 'PrNo_CondId_CondEmSrNo')))
            {
                $key = array_search($PRNo."_".$CondId."_".$CondEmSrNo, array_column($ArrOfCondWiseStatus, 'PrNo_CondId_CondEmSrNo'));
                $StudentCondCount++;
                $DataElgStat=$ArrOfCondWiseStatus[$key]['ElgStat'];
                if($DataElgStat==1)
                {
                    $ArrDataElgSub=$ArrOfCondWiseStatus[$key]['ElgSub'];
                    if($ArrDataElgSub=='NonSubCond')
                    {
                        $DataElgSub=$ExmEsId;
                    }
                    else
                    {
                        $DataElgSub="|".implode("|",$ArrDataElgSub)."|";
                    }
                }
                else
                {
                    $DataElgSub='';
                }
            }
            else
            {
                $DataElgStat='0';
                $DataElgSub='';
            }

            $ArrOfCondWiseElgStat[$CondId."_".$CondEmSrNo]=$DataElgStat;
            $ArrOfCondWiseElgSub[$CondId."_".$CondEmSrNo]=$DataElgSub;

            if($CounterOfInsertion==0)
            {
                $InsertIntoElgTable="INSERT INTO `CtStuCondElgEntry`(`Id`, `ElgId`, `CondId`, `CondEmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `ElgStat`, `Extra1`) VALUES ('', '$ElgId', '$CondId', '$CondEmId', '$CollegeId', '$AfId', '$EfId', '$PRNo', '$DataElgStat', '$DataElgSub')";
            }
            else
            {
                $InsertIntoElgTable=$InsertIntoElgTable.", ('', '$ElgId', '$CondId', '$CondEmId', '$CollegeId', '$AfId', '$EfId', '$PRNo', '$DataElgStat', '$DataElgSub')";
            }
            $CounterOfInsertion++;
            
        }

        //this array is used to store eligible subjects for that specific workflow...
        unset($ArrOfEligibleSubjectsForWorkFlow);
        unset($WorkFlowElgSubjects);
        if($StudentCondCount==sizeof($ArrOfElgCond) and !in_array(0,$ArrOfCondWiseElgStat))
        {   
            if($WrkFlwId!=2)
            {
                $AllElgSubForAllCond=implode("|",$ArrOfCondWiseElgSub);
                $FinalArrOfAllElgSub=array_filter(explode("|",$AllElgSubForAllCond));
                $SubjectCount = array_count_values($FinalArrOfAllElgSub);
                foreach($ArrOfEsIdStudentAppearing as $AppearingEsId)
                {
                    if($SubjectCount[$AppearingEsId]==$StudentCondCount)
                    {
                        $ArrOfEligibleSubjectsForWorkFlow[]=$AppearingEsId;
                    }
                }
                
                //must pass esid patch
                if(sizeof($ArrOfMustPassEsId)>0)
                {
                    foreach($ArrOfEligibleSubjectsForWorkFlow as $ElgIndex => $SingleEligibleSubjectForWorkFlow)
                    {
                        if($ArrOfMustPassEsId[$SingleEligibleSubjectForWorkFlow]!='')
                        {
                            $MustEligible=$ArrOfMustPassEsId[$SingleEligibleSubjectForWorkFlow];
                            $ArrOfMustEligible=array_filter(explode("|",$MustEligible));
                            foreach($ArrOfMustEligible as $CheckMustPassIsEligibleOrNot)
                            {
                                if(!in_array($CheckMustPassIsEligibleOrNot,$ArrOfEligibleSubjectsForWorkFlow))
                                {
                                    unset($ArrOfEligibleSubjectsForWorkFlow[$ElgIndex]);
                                }
                            }
                        }
                    }
                }
                
                $WorkFlowElgSubjects="|".implode("|",$ArrOfEligibleSubjectsForWorkFlow)."|";
            }
            
            $ElgStat=1;
            if($CounterOfFinalInsertion==0)
            {
                $SqlFinalWrkFlwInsert="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','$EfId','$PRNo','R','$ElgStat','$WorkFlowElgSubjects','0')";
            }
            else
            {
                $SqlFinalWrkFlwInsert=$SqlFinalWrkFlwInsert.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','$EfId','$PRNo','R','$ElgStat','$WorkFlowElgSubjects','0')";
            }
            $CounterOfFinalInsertion++;
        }
        else
        {
            //echo "<br>Candidate Is Not Eligible";
        }
    }
}
$ResultIntoElgTable=fexecute($InsertIntoElgTable);
$SqlFinalWrkFlwInsert=fexecute($SqlFinalWrkFlwInsert);
?>