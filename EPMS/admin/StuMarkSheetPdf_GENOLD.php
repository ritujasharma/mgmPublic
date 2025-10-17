
<?   
include 'StuMarkSheetSubHeader.php';
include('HeaderForLedMrkSheet.php');?>
    <tbody><? 
        $Counts=0;    
        foreach($ArrEsName  as $SingleIndex => $SingleEsName)
        {
            $StudentEsId=$ArrOfStudEsId[$SingleIndex];
            
            $TableHeadValue=array($ArrMsHeadName);?>
            <tr><?
                foreach($TableHeadValue as $Key=> $headvalue)
                {
                    foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
                    {   
                        $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                        $MsWidth=$ArrMsWidth[$KeyArrMsHeadName1];
                        $MsHeight=$ArrMsHeight[$KeyArrMsHeadName1];
                        $MsAlign=$ArrMsAlign[$KeyArrMsHeadName1];
                        $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
                        foreach($MsSubHeadArrays as $SingleSubHead)
                        { ?>
                            <td align="<? echo $MsAlign;?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? 
                                $MarksPassFailStat='';
                                $MarksPassFailStat=$FinalPassFail[$Counts];
                                $Marks=$Arr[$Counts++]; 

                                if($Marks < 0 )
                                {
                                    if(!empty($ArrMarksType[$Marks]))
                                    {
                                        echo $ArrMarksType[$Marks];
                                    }
                                    else
                                    {
                                        echo "AB";
                                    }
                                }
                                else
                                {
                                    $FailIndicator=""; 
                                    if($Marks=='NA')
                                    { 
                                        echo $ValuesFromCodes['SHEAD_NA_'.$JsonArrOfMarkSheetShowValue->SHEAD_NA];
                                    } 
                                    else
                                    {  
                                        if(!in_array($StudentEsId,$ArrOfEsIdFrmElgMaster) and !in_array($StudentEsId,$ArrEfPrevPasEsId) and in_array($StudentEsId,$ArrOfStudEsIds1) and $ShowType=="EXABFF_REM")
                                        {
                                            echo "NE";
                                        }
                                       
                                        echo $Marks;
                                        if(SHOW_F_FAIL_SUB_MARKS_DASH=='True' and  $ShowType=='M') 
                                        { 
                                            if(PARAM_CONFIG_MODE=='MGM'){ $FailIndicator=" FF";  }else{$FailIndicator=" U"; }
                                        }
                                        if($MarksPassFailStat=='0'){ echo $FailIndicator;}
                                    }
                                }?>
                            </td><?
                        }  
                    }  
                }?>
            </tr><?
        } 
			
        if(in_array('ST',$ArrAllMsShowType))
        {
            $Arr=array('SC','M','CG');
            $Val=array($EfCredits,$EfObtMarks,$EfGP_CR);
            unset($ArrIsSummation);
            $Csummation=0;$CsummationToStop=0;
            foreach($TableHeadValue as $Key=> $headvalue)
            { 
                foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
                { 
                    $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                    $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    {
                        if(in_array($ShowType,$Arr))
                        {
                            $CsummationToStop++;
                            $ArrIsSummation[]=$Val[array_search($ShowType,$Arr)];
                        }
                        else 
                        {
                            if($CsummationToStop=='0'){ $Csummation++;}
                            $ArrIsSummation[]='-';
                        }
                    }
                }
            }?>
            <tr  style="font-weight:bold;"><?
                $CounterForColspan=0;
                foreach ($ArrIsSummVal as $key => $SummVal) 
                {
                    if($CounterForColspan==0){ $label="Total";} else{ $label=$SummVal;}
                    ?> <td  align="center" height="20px;"> <?if($label=='-11'){ echo $ArrMarksType['-11'];}else{echo $label;}?> </td><?
                    $CounterForColspan++;
                } ?>
            </tr><?
		} ?>
    </tbody>
</table><?

    $ArrayForEmptyVal=array('EfResultStatus','EfResultMsg','Ordinance','CurrentEfObtMarks','ShowOrdWithTotalFlag','ShowOrdWithTotalText','GrandTot','OrdinanceName','ordinanceSignForOR2','SgpaString','TotEGP','GrandTotTxt','Result','Perc','GradeValue','AppearedSubjectSGPI');
    foreach($ArrayForEmptyVal as $EmptyVar)
    {
        $$EmptyVar='';
    }
    if(count($ArrNoGrace)==count($ArrAllGraceMarks) and $EfRuleRem=='|OR2|')
    {
        $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
    }	
    
    $CurrentEfObtMarks=$EfObtMarks;
    unset($IsPassInAllExams);
    $IsPassInAllExams[]=$EfResult;
    if($EfResult=='P')
    { 
        $EfResultMsg=$EfResultStatus=$ValuesFromCodes['PASS_VAL_'.$JsonArrOfMarkSheetShowValue->PASS_VAL];
        $SgpaString=$EfSGPI;
        $AppearedSubjectSGPI=$EfSGPI2;
        foreach($ArrOfOrdinance as $StuOrdinance)
        {
            if(!in_array($StuOrdinance,$ArrEfRuleRem))
            { 
                $ApplyOrdinanceName='|'.$StuOrdinance.'|';
                if(!empty($Ordinance)){ $Ordinance=$Ordinance." / ";}
                if(in_array($ApplyOrdinanceName,$ArrOrdinanceCode))
                {
                    $GraceMarks='';
                    if($ApplyOrdinanceName!='|OR6|' and $ApplyOrdinanceName!='|OR7|')
                    {
                        $GraceMarks=" (" .$EfGraceMarks." mark/s) ";
                    }
                    if($ApplyOrdinanceName=='|OR7|')
                    {
                        $SgpaString=$EfSGPI-0.1." + 0.1 =".$EfSGPI.'#';
                    }
                    $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
                    $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
                    $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
                    $Ordinance=$Ordinance.$ordinanceSignForOR2." ". $OrdinanceName.$GraceMarks ;
                }
            }
        }
       
        $ShowOrdWithTotalFlag=$ValuesFromCodes['ORD_W_TOT_'.$JsonArrOfMarkSheetShowValue->ORD_W_TOT];
        if(!empty($ShowOrdWithTotalFlag) and $ShowOrdWithTotalFlag=='Yes' and PARAM_CONFIG_MODE!='MGM')
        {
            
            $ShowOrdWithTotalText="<sup>".$ordinanceSignForOR2."</sup>";
        }
        if($EfGraceMarks > 0 and PARAM_CONFIG_MODE!='MGM')
        {  
            if(in_array('OR4',$ArrOfOrdinance))
            {
                $ObtWithGrace=($EfObtMarks-$EfGraceMarks); 
            }
			elseif(in_array('OR3',$ArrOfOrdinance))
            {
				  $ObtWithGrace=$EfObtMarks;
			}
            else
            {
                $ObtWithGrace="( ".($EfObtMarks-$EfGraceMarks)."+".intval($EfGraceMarks)." )"; 
            }
        } 
        else
        {
            $ObtWithGrace=$EfObtMarks;
        }
        $GrandTot="".$ObtWithGrace." ".$ShowOrdWithTotalText."/ ".$EfMaxMark ;
        $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
        $Perc=$EfPC."%";
        $TotEGP=$EGP=$EfGP_CR;
        $GradeValue=$EfGrdPts.'  ('.$GradePointMasterDetails[$EfGrdPts].' )';
        
        
    } 
    elseif($EfResult=='F')
    { 
        $EfResultStatus=$ValuesFromCodes['FAIL_VAL_'.$JsonArrOfMarkSheetShowValue->FAIL_VAL];
        $GradeValue=$ValuesFromCodes['SGRD_FAIL_'.$JsonArrOfMarkSheetShowValue->SGRD_FAIL];
        $TempEfCGPA=$ValuesFromCodes['CGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->CGPA_FAIL];
        $AppearedSubjectSGPI=$SgpaString=$ValuesFromCodes['SGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->SGPA_FAIL];
        
        $ResultArr=GetResultStatus($EfObtMarks,$EfRemark,$EfPress);
        $EfObtMarks=$ResultArr[0];
        $GrandTotTxt=$ResultArr[1];
        $ParaForResult=$ResultArr[2];
        $EfResultMsg=$ValuesFromCodes[$ParaForResult.'_'.$JsonArrOfMarkSheetShowValue->$ParaForResult];
        $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark ;
        $TotEGP=$Perc='-'; $TotEGP='';
        $EGP=$EfGP_CR;if(empty($EGP)){ $EGP=' - ';} 
    }
    elseif($EfResult=='H')
    {
        $GrandTot=$EfResult=$EfResultMsg=$EfResultStatus='-';
        $Perc='--';
        $GradeValue=$ValuesFromCodes['SGRD_FAIL_'.$JsonArrOfMarkSheetShowValue->SGRD_FAIL];
        $TempEfCGPA=$ValuesFromCodes['CGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->CGPA_FAIL];
        $AppearedSubjectSGPI=$SgpaString=$ValuesFromCodes['SGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->SGPA_FAIL];
    }
    if($SgpaString=='C')
    {
        $AppearedSubjectSGPI=$EfSGPI2;
        $SgpaString=$EfSGPI;
    }
    if($TempEfCGPA=='C')
    {
        $TempEfCGPA=$EfCGPA;
    }
    else{
        $EfCGPA=$TempEfCGPA;
    }
    if(empty($Ordinance)) 
    {  
        $Ordinance=$ValuesFromCodes['ORD_NA_'.$JsonArrOfMarkSheetShowValue->ORD_NA];
    }	
   
   
    include 'StuMarkSheetFooter.php';