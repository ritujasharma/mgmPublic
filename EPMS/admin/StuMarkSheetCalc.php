<?php
    unset($PaperLevlMarks);
  
    foreach($ArrMsHeadCode as $HeadCode)
    {
        $ArrOfCombination=explode("-",$HeadCode);
        $ArrForNonPaperEntry=explode("|",$HeadCode);
        if(sizeof($ArrOfCombination)=='3' and sizeof($ArrForNonPaperEntry)=='1')
        {
            $PaperLevlMarks[]='true';
        }else
        {
            $PaperLevlMarks[]='false';
        }
    }
    
    $GrpNametext=$DashTextDash=$DashText=$MsOrderText=$HeadNametext='';
    unset($SubDtlsorderLen);
    unset($TotShowTypWiseLen);
    if(PARAM_CONFIG_MODE=="MUHS")
    {
        $DefaultyMksLength="26";
    } 
    else
    {
        $DefaultyMksLength="50";
    }
   $ShowTypCodeLen['M']=max($DefaultyMksLength,strlen($ArrMsHeadName[array_search('M',$ArrMsShowType)])+strlen($ArrMsGroupName[array_search('M',$ArrMsShowType)])+6);
   
    foreach($ArrMsGroupName as $KeyGrp =>$GrpNameNew)
    {
        $ShowTyp=$ArrMsShowType[$KeyGrp];
        $PprLvl=$PaperLevlMarks[$KeyGrp];
        $HeadCode=$ArrMsHeadCode[$KeyGrp];
        if($PprLvl=='true')
        {
            $PprLoop=$TotalNoOfPapers[$HeadCode];
        }
        else 
        {
            $PprLoop=1;
        }

        $HeadNameLen='';
        $MsOrder=array_filter(explode('|',$ArrMsOrder[$KeyGrp]));
       
        for($i=1;$i<=$PprLoop;$i++)
        {
            $GrpName='';
           $HeadName=$ArrMsHeadName[$KeyGrp];
           $HeadName = htmlspecialchars(trim(strip_tags($HeadName)));
            if($GrpNameNew=='NG')
            {
                $GrpName=$HeadName;
                $HeadName='';
            }
            else{ $COunt++;}
            $GrpName=$GrpName." ".$PaperEsName[$HeadCode."_".$i];
            $GrpName = htmlspecialchars(trim(strip_tags($GrpName)));
            $ShowTypWiseLen=max($ShowTypCodeLen[$ShowTyp],strlen($GrpName));
            $orderLen='';
            $orderLen=($ShowTypWiseLen/count($MsOrder));
            $TotShowTypWiseLen[]=$ShowTypWiseLen=max(($orderLen*count($MsOrder)),$ShowTypWiseLen);
           

            $HeadNametext = $HeadNametext.str_pad($HeadName, $ShowTypWiseLen,chr(32))."|";
            $GrpNametext = $GrpNametext.str_pad($GrpName, $ShowTypWiseLen,chr(32))."|"; 
            $DashText=$DashText.str_pad('', $ShowTypWiseLen,'-')."|";
            $DashTextDash=$DashTextDash.str_pad('', $ShowTypWiseLen,'-')."-";
            foreach($MsOrder as $MsOrderIndex1=> $order)
            {
                $order = htmlspecialchars(trim(strip_tags($order)));
                if($ShowTyp!='M'){    $order='';    }
                $SubDtlsorderLen[]=$orderLen;
                $MsOrderText = $MsOrderText.str_pad($order,$orderLen,chr(32));
                $MsOrderText = $MsOrderText."|";
            }
        }
    } 

    $Counts=0;
    $TableHeadValue=array($ArrMsHeadName);   
    unset($MarkStatementDetails); 
    unset($OrderLenForSumTotal); 
    // ******************************************************
    $forissue   = 0; // loop for mgm issue
    $unset_ele  = 0; // unset element with loop for mgm issue
    unset($all_psh_arr);
    //
    foreach($ArrEsName  as $SingleIndex => $SingleEsName)
    {
        $StudentEsId=$ArrOfStudEsId[$SingleIndex];
        unset($test1);
        unset($MsWidth);
        unset($MsHeight);
        unset($MsAlign);
        unset($LenghtArr);
        unset($ExtraHeadField);
        $x=0;$BoldEnd=$BoldInitiate='';
        $forissue++;
        foreach($TableHeadValue as $Key=> $headvalue)
        {
          
            foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
            { 
                $ExtraHeadField=json_decode($ArrMsHeadExtra[$KeyArrMsHeadName1],true);
                if($ExtraHeadField['IsBold']=='1')
                {
                    $BoldInitiate="<b>";
                    $BoldEnd="</b>";
                }
                else{
                    $BoldEnd=$BoldInitiate='';
                }
                $HeadCode=$ArrMsHeadCode[$KeyArrMsHeadName1];
                $PprFlag=$PaperLevlMarks[$KeyArrMsHeadName1]; 
                $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                //$ShowTypWiseLen=$ShowTypCodeLen[$ShowType];
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
               // $orderLen='';
                if($PprFlag=='true')
                {
                    $PperLoop=$TotalNoOfPapers[$HeadCode];
                }
                else 
                {
                    $PperLoop=1;
                }
                for($i=1;$i<=$PperLoop;$i++)
                {
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    {  
                        // $orderLen='';
                        // $orderLen=max($SubDtlsorderLen[$x],$ShowTypWiseLen/count($MsSubHeadArrays));
                        // if(count($MsSubHeadArrays) > 1) { $orderLen=$ShowTypWiseLen/count($MsSubHeadArrays); }
                        //$OrderLenForSumTotal[]=$LenghtArr[]=$orderLen;
                        
                        $OrderLenForSumTotal[]=$LenghtArr[]=$SubDtlsorderLen[$x];
                        $x++;
                        $MarksText='';

                        $MsWidth[]=$ArrMsWidth[$KeyArrMsHeadName1];
                        $MsHeight[]=$ArrMsHeight[$KeyArrMsHeadName1];
                        $MsAlign[]=$ArrMsAlign[$KeyArrMsHeadName1];
                        $MarksPassFailStat='';
                        $MarksPassFailStat=$FinalPassFail[$Counts];
                        $Marks=$Arr[$Counts++]; 

                        $emIdarray = array(782,803,853);
                        // Subject Head Not Avaliable config 
                        $SubHeadNA = $ValuesFromCodes['SHEAD_NA_'.$JsonArrOfMarkSheetShowValue->SHEAD_NA];

                        if($Marks < 0 )
                        {
                            if(!empty($ArrMarksType[$Marks]))
                            {
                                $test1[]=$BoldInitiate.$ArrMarksType[$Marks].$BoldEnd;
                            }
                            else
                            {
                                $test1[]=$BoldInitiate."AB".$BoldEnd;
                            }
                        }
                        else
                        {
                            $FailIndicator=""; 
                            if($Marks=='NA')
                            {
                                $test1[]=$BoldInitiate.$SubHeadNA.$BoldEnd;
                            } 
                            else
                            {
                                // marksheet issue for mbbs-part I for not showing FF in fail Subject marks 05-05-23  YB 
                                if (PARAM_CONFIG_MODE=='MGM' and $EmId == 722) 
                                {
                                    if(SHOW_F_FAIL_SUB_MARKS_DASH=='True') 
                                    { 
                                        if(PARAM_CONFIG_MODE=='MGM'){ $FailIndicator=" FF";  }else{$FailIndicator=" U"; }
                                    }
                                } // end
                                else{
                                    if(SHOW_F_FAIL_SUB_MARKS_DASH=='True' and  $ShowType=='M') 
                                    { 
                                        if(PARAM_CONFIG_MODE=='MGM'){ 
                                            if(in_array($EmId,$emIdarray)) // in_array condition for marksheet issue 31-01-2024 
                                            {$FailIndicator="";}
                                            else{$FailIndicator=" FF";}
                                        }else{$FailIndicator=" U"; }
                                    }
                                }

                                if(!in_array($StudentEsId,$ArrOfEsIdFrmElgMaster) and !in_array($StudentEsId,$ArrEfPrevPasEsId) and in_array($StudentEsId,$ArrOfStudEsIds1) and $ShowType=="EXABFF_REM")
                                {
                                    $test1[]=$BoldInitiate."NE".$BoldEnd;
                                }
                                elseif($MarksPassFailStat=='0')
                                { 
                                    $test1[]=$BoldInitiate.$Marks.$FailIndicator.$BoldEnd;
                                }
                                else
                                {
                                    // if(!empty($SubHeadNA) AND $Marks== '0.00')
                                    // {
                                    //     // $test1[]=$BoldInitiate.$ValuesFromCodes['SubCrZero_'.$SingleSubCreditConfig].$BoldEnd;

                                    //      $test1[]=$BoldInitiate.$SubHeadNA.$BoldEnd;
                                    // }
                                    // else
                                    // {
                                        $test1[]=$BoldInitiate.$Marks.$BoldEnd;
                                    // }
                                }
                            }
                        }
                    } // foreach($MsSubHeadArrays as $SingleSubHead)
                }
            }  
        }
        //******************************************************************************************************************************
        // LOGIC FOR ISSUE IN MGM MARKSHEET(START)
        //******************************************************************************************************************************
        $array_emid = array(722,883); // for mksheetissue 21-02-2024 Paper -2 at start of subject
        // if($EmId == 722 && MRK_SHT_LGC == 'on' && PARAM_CONFIG_MODE=='MGM') // on MRK_SHT_LGC in shared\ParamConfig.php file.
        if(in_array($EmId,$array_emid) && MRK_SHT_LGC == 'on' && PARAM_CONFIG_MODE=='MGM') // on MRK_SHT_LGC in shared\ParamConfig.php file.
        {
            $slice_ele_count    = ($unset_ele++)*3;
            $sliced_ele         = array_slice($test1, -$slice_ele_count, $slice_ele_count, true);
            $unlink_keys        = (array_keys($sliced_ele));
            $count_push_ele     = 1;
            $psh_arr            = [];
            foreach($unlink_keys as $dltvalue)
            {
                $psh_arr[]  = $test1[$dltvalue];
                unset($test1[$dltvalue]); 
            }
            $all_psh_arr[]  = $psh_arr;
            $psh_arr_count  = count(array_filter($psh_arr));
            if($forissue == 3)
            {
                $reverse_psh_arr1 = array_reverse($all_psh_arr[1]);
                foreach($reverse_psh_arr1 as $psh_ele)
                {
                    array_unshift($test1,$psh_ele);
                }
            }
            if($forissue == 4)
            {
                $reverse_psh_arr2 = array_reverse($all_psh_arr[2]);
                foreach($reverse_psh_arr2 as $psh_ele)
                {
                    array_unshift($test1,$psh_ele);
                }
            }
            if(((!in_array("Community Medicine",$test1)) && $EmId == 722) || ((!in_array("Community Medicine",$test1)) && $EmId == 883))
            {
                $inserted = array( '-','-','-' ); // pushing dummy data for new case
                array_splice($test1, 4, 0, $inserted );
            }
          
       
        }
   
        // 21-03-2024 for 882
        if(($EmId == 882) && MRK_SHT_LGC == 'on' && PARAM_CONFIG_MODE=='MGM') // on MRK_SHT_LGC in shared\ParamConfig.php file.
        {
            if((in_array("Pediatrics",$test1)) && $EmId == 882)//For Paper -2 at the end of subject
            {
                $inserted = array( '-','-','-' ); // pushing dummy data for new case
                array_splice($test1, 4, 0, $inserted );
                if($forissue == 4)
                {
                    array_splice($test1, -3);
                }
            }
            
           
        }
        //******************************************************************************************************************************
        // LOGIC FOR ISSUE IN MGM MARKSHEET(END)
        //******************************************************************************************************************************
        $MarkStatementDetails[$StudentEsId]=array("MarkDetails"=>$test1,"Width"=>$MsWidth,"Height"=>$MsHeight,"MsAlign"=>$MsAlign,"Length"=>$LenghtArr);
    }
    $ArrayForEmptyVal=array('EfResultStatus','EfResultMsg','Ordinance','CurrentEfObtMarks','ShowOrdWithTotalFlag','ShowOrdWithTotalText','GrandTot','OrdinanceName','ordinanceSignForOR2','SgpaString','TotEGP','GrandTotTxt','Result','Perc','GradeValue','AppearedSubjectSGPI','GradeValueWithoutDescrip','GrandTotalOfAppearedSubject','GrandTotalToTextOfAppearedSubject');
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
    if(in_array('GR_TOT4',$MarksheetWiseShowTyp))
	{
        $MarksDetailsFromExamFormsChild=json_decode($ArrOfExamFormsChild[$EfId.'_4'],true);
        $EfSGPI=$MarksDetailsFromExamFormsChild['SGPI'];
        $CurrentEfObtMarks=$EfObtMarks=$MarksDetailsFromExamFormsChild['MarksObt'];
        $EfMaxMark=$MarksDetailsFromExamFormsChild['MarksTot'];
        $EfPC=$MarksDetailsFromExamFormsChild['Percent'];
         $EfResult=$MarksDetailsFromExamFormsChild['Result'];
    }

    $EfCreditsCumulative = ""; 
    $EGPCumu = "";
    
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
                    if($ApplyOrdinanceName=='|OR7|' and $EfSubGrace=='0.00')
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
        if(!empty($ShowOrdWithTotalFlag) and $ShowOrdWithTotalFlag=='Yes' and PARAM_CONFIG_MODE!='MGM' and !empty($ordinanceSignForOR2))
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
        if(in_array('GR_TOT2',$MarksheetWiseShowTyp) and PARAM_CONFIG_MODE=='MGM') // yogeeraj 15-10-2022
        {
            $GrandTotalOfAppearedSubject=$EfObtMarks2."/".$EfMaxMark2;
        }
        else{
            $GrandTotalOfAppearedSubject=$EfObtMarks2."/".$EfMaxMark;
        }
        $GrandTotalToTextOfAppearedSubject= ucwords(strtolower(numberToWords($EfObtMarks2))) ;
        $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
        $Perc=$EfPC."%";
        $TotEGP=$EGP=$EfGP_CR;
        $GradeValue=$EfGrdPts.'  ('.$GradePointMasterDetails[$EfGrdPts].' )';
        $GradeValueWithoutDescrip=$EfGrdPts;
        if(PARAM_CONFIG_MODE=='HBSU')
        {
            $EfResultStatus="".$EfResultStatus." / ". $EfGrdPts ." Grade";
        }
        $TempEfCGPA='';
       
        if($JsonArrOfMarkSheetShowValue->EX_IN_SUB=='1' and sizeof($ArrEfPrevPasEsId) > 0)
        {
            $Perc=$ValuesFromCodes['EX_IN_SUB_'.$JsonArrOfMarkSheetShowValue->EX_IN_SUB];
        }
    } 
    elseif($EfResult=='F')
    { 
        
        $EfResultStatus=$ValuesFromCodes['FAIL_VAL_'.$JsonArrOfMarkSheetShowValue->FAIL_VAL];
       
        $GradeValueWithoutDescrip=$GradeValue=$ValuesFromCodes['SGRD_FAIL_'.$JsonArrOfMarkSheetShowValue->SGRD_FAIL];
        $TempEfCGPA=$ValuesFromCodes['CGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->CGPA_FAIL];
        $AppearedSubjectSGPI=$SgpaString=$ValuesFromCodes['SGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->SGPA_FAIL];
        if($ValuesFromCodes['F_PERC_'.$JsonArrOfMarkSheetShowValue->F_PERC]=='C')//calculated Perc
        {
            $Perc=$EfPC."%";
        }
        elseif($JsonArrOfMarkSheetShowValue->F_PERC=='1')
        {
            $Perc=$ValuesFromCodes['F_PERC_'.$JsonArrOfMarkSheetShowValue->F_PERC];
        }
        else
        {
            $Perc='-';
        }
        $ResultArr=GetResultStatus($EfObtMarks,$EfRemark,$EfPress);
        $EfObtMarks=$ResultArr[0];
        $GrandTotTxt=$ResultArr[1];
        $ParaForResult=$ResultArr[2];
        $EfResultMsg=$ValuesFromCodes[$ParaForResult.'_'.$JsonArrOfMarkSheetShowValue->$ParaForResult];
        $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark ;
        $TotEGP='-'; $TotEGP='';
        $EGP=$EfGP_CR;if(empty($EGP)){ $EGP=' - ';}
        if(in_array('GR_TOT2',$MarksheetWiseShowTyp) and PARAM_CONFIG_MODE=='MGM') // yogeeraj 15-10-2022
        {
            $GrandTotalOfAppearedSubject=$EfObtMarks2."/".$EfMaxMark2;
        }
        else{ 
            $GrandTotalOfAppearedSubject=$EfObtMarks2."/".$EfMaxMark;
        }
        $GrandTotalToTextOfAppearedSubject= ucwords(strtolower(numberToWords($EfObtMarks2))) ;

        // Mamta
            $ShowCreditsIfFail = $JsonArrOfMarkSheetShowValue->F_CREDITS; // Current SEM Credits
            if($ShowCreditsIfFail!='3' and $ShowCreditsIfFail!='')//anuja17-01-2022
            {
                 $EfCredits = $ValuesFromCodes['F_CREDITS_'.$ShowCreditsIfFail];
            }
            $ShowCreditsIfFailCumu = $JsonArrOfMarkSheetShowValue->F_CUM_CRE; // Cumulative Credits
            $EfCreditsCumulative = $ValuesFromCodes['F_CUM_CRE_'.$ShowCreditsIfFailCumu];

            $ShowGradePointIfFail = $JsonArrOfMarkSheetShowValue->F_GRD_POIN; // Current SEM GP
            if($ShowGradePointIfFail!='')//anuja17-01-2022
            {
                $EGP = $ValuesFromCodes['F_GRD_POIN_'.$ShowGradePointIfFail];
            }

            $ShowGradePointIfFailCumu = $JsonArrOfMarkSheetShowValue->F_GP_CUM; // Cumulative GP
            $EGPCumu = $ValuesFromCodes['F_GP_CUM_'.$ShowGradePointIfFailCumu]; // GP Cumu
        // mamta

    }
    elseif($EfResult=='H')
    {
        $GrandTot=$EfResult=$EfResultMsg=$EfResultStatus='-';
        $Perc='--';
        $GradeValueWithoutDescrip=$GradeValue=$ValuesFromCodes['SGRD_FAIL_'.$JsonArrOfMarkSheetShowValue->SGRD_FAIL];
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
    }
    elseif($TempEfCGPA!='C' and !empty($TempEfCGPA))
    {
        $EfCGPA=$TempEfCGPA;
    }
 
    if(empty($Ordinance)) 
    {  
        $Ordinance=$ValuesFromCodes['ORD_NA_'.$JsonArrOfMarkSheetShowValue->ORD_NA];
    }
   
   
      
   
   