<?php
$StringGrandTotTxt='';
unset($FooterDetailForGrade);
if(!empty($GrandTotTxt))
{ 
    $StringGrandTotTxt=" (" .$GrandTotTxt. ")";
}
// echo $EfRgId;

// 882  722 29-03-2024
$sql_EfID_array = "select EfId,EfEmSrNo From ExamForms where EfRgId = $EfRgId and EfEmSrNo in (3,4)";
$res_EfID_array = fexecute($sql_EfID_array);
$efIds = array();
unset($efIds_array);

while($EfID_array_data = farray_fetch($res_EfID_array)){
    $efIds_array[] = $EfID_array_data["EfId"];
    if (!isset($efIds[$EfID_array_data["EfEmSrNo"]])) {
        $efIds[$EfID_array_data["EfEmSrNo"]] = array();
    }
    array_push($efIds[$EfID_array_data["EfEmSrNo"]], $EfID_array_data["EfId"]);
}
$sql_EfID_3 = get_val("select EfId from ExamForms where EfRgId = $EfRgId and EfEmSrNo=3 order by EfId  ASC limit 1","EfId");
$sql_EfID_4 = get_val("select EfId from ExamForms where EfRgId = $EfRgId and EfEmSrNo=4 order by EfId  ASC limit 1","EfId");
$array_882_722 = array($sql_EfID_3,$sql_EfID_4);
unset($EfPartMaxMarks);
unset($EfPartObtMarks);
    $SqlExamFormsChild = "select EfId, MarksType, MarksInfo from ExamFormsChild where EfId in ('" . implode($efIds_array, "', '") . "') and MarksType=4";
    $ResExamFormsChild = fexecute($SqlExamFormsChild);
    while ($GetExamFormsChild = farray_fetch($ResExamFormsChild)) {
        extract($GetExamFormsChild);
        $ArrOfMarksInfo[$EfId . "_" . $MarksType] = $MarksInfo;
    }
    foreach($efIds_array as $EfId_news){ // for obt marks
        $PartLevelMarks = $ArrOfMarksInfo[$EfId_news . '_4'];
        $PartLevelMarks = json_decode($PartLevelMarks, true);
        $EfPartObtMarks[] = $PartLevelMarks['MarksObt'];
    }
    foreach($efIds_array as $EfId_news){ // for grand total
        $PartLevelMarks = $ArrOfMarksInfo[$EfId_news . '_4'];
        $PartLevelMarks = json_decode($PartLevelMarks, true);
        $EfPartMaxMarks[] = $PartLevelMarks['MarksTot'];
    }
//
if(in_array('SAGGMKS',$MarksheetWiseShowTyp))
{?>
    <table class="table table-bordered" border="1" width="100%" style="border-collapse: collapse;font-size:10px;margin-top:10px;">
        <tr>
            <td rowspan="2" align="center" width="10%"> <b> Result </b></td>  <?
            foreach($ArrCfTotLvlEmId as $TotLvlEmId)
            {?>
                <td align="center"><b><? echo $ExamMaster[$TotLvlEmId];?> </b></td> <?
            } ?>
            <td width="12%" style="padding:5px;" align="center"> <b>Grand Total <?php 
             if($EmId == 882){
                echo "<br>".array_sum($EfPartMaxMarks);
            }else{echo "<br>".$EfAMaxMarks;}
            ?></b></td>
            <?if($EmId == 882){?>
                <td align="center" width="10%"><b> <? echo array_sum($EfPartObtMarks);?> </b></td>
            <?}else{?>
                <td align="center" width="10%"><b> <? echo $EfAObtMarks;?> </b></td>
            <?}?>
        </tr>
        <tr> <?
            foreach($ArrCfTotLvlEmId as $TotLvlEmId)
            { ?>
                <td align="center"><b><?
                    if($TotLvlEmId==$EmId)
                    {
                        echo $EfResultStatus;
                    } 
                    else 
                    {
                        $TotLvlWiseEfResult=get_val("select EfResult from ExamForms where EfRgId='$RgNo' and EfEmSrNo < $EfEmSrNo   and ResProStat='1' and EfEmId='$TotLvlEmId' order by ExmId desc Limit 1","EfResult");
                        if($TotLvlWiseEfResult=='P')
                        {
                            echo $ValuesFromCodes['PASS_VAL_'.$JsonArrOfMarkSheetShowValue->PASS_VAL];
                        }
                        else {
                            echo $ValuesFromCodes['FAIL_VAL_'.$JsonArrOfMarkSheetShowValue->FAIL_VAL];
                        }
                    }?></b>
                </td> <?
            } ?>
            <td style="padding:5px;"> <b>Final Remark </b></td>
            <td align="center"> <b><? 
                if($EfAResult=='P')
                {
                    echo $ValuesFromCodes['PASS_VAL_'.$JsonArrOfMarkSheetShowValue->PASS_VAL];
                }
                else {
                    echo $ValuesFromCodes['FAIL_VAL_'.$JsonArrOfMarkSheetShowValue->FAIL_VAL];
                }?></b> 
             </td>
        </tr>
    </table><?
}

if($CoMarkList=='2')
{
   
    unset($AllPrevArrInfoDetailsVal);  unset($ArrTotEGP); unset($ArrTotCredit); unset($ArrEfObtMarks); unset($ArrMaxMarks);

    foreach($ArrPrevExams as $KeyPrevExm => $PrevExamsData )
    {
        unset($PrevExamMarkStatmentDetails);
        $ArrPrevExamsData=explode('|',$PrevExamsData);
        $IsPassInAllExams[]=$ArrPrevExamsData[5]; $PrevAppeared_subSgpa='';
        if($ArrPrevExamsData[5]=='P')
        { 
            $PrevExmResult=$ValuesFromCodes['PASS_VAL_'.$JsonArrOfMarkSheetShowValue->PASS_VAL];
            $PrevSgpa=$ArrPrevExamsData[2];
            $PrevAppeared_subSgpa=$ArrPrevExamsData[12];
        } 
        else
        { 
            $PrevExmResult=$ValuesFromCodes['FAIL_VAL_'.$JsonArrOfMarkSheetShowValue->FAIL_VAL];
            $PrevExmResultArr=GetResultStatus($ArrPrevExamsData[9],$ArrPrevExamsData[10]);
            $FAILSTAT=$PrevExmResultArr[2];
            $PrevExmResult=$ValuesFromCodes[$FAILSTAT.'_'.$JsonArrOfMarkSheetShowValue->$FAILSTAT];
            $PrevAppeared_subSgpa=$PrevSgpa=$ValuesFromCodes['SGPA_FAIL_'.$JsonArrOfMarkSheetShowValue->SGPA_FAIL];
        }

        
        $PrevExamMarkStatmentDetails=array("PrevEXMNAME"=>$ArrPrevExamsData[1],"PrevSGPA"=>$PrevSgpa,"Prev_EXMNAME_SEAT_EVENT"=>$ArrPrevExamsData[1].' ( Seat No : '.$ArrPrevExamsData[6]. '   Exam Event : '.$ArrPrevExamsData[7].')',"PrevTotCrd"=>intval($ArrPrevExamsData[3]),"PrevTotEGP"=>$ArrPrevExamsData[4],"Prev_SSGPA_APPEARED_SUB"=>$PrevAppeared_subSgpa,"PrevResStatus"=>$PrevExmResult,"PreTotAttempt"=>$ArrPrevExamsData[12],"PrevTotCrdDecimal"=>$ArrPrevExamsData[3] );

        $ArrTotEGP[]=$ArrPrevExamsData[4];
        $ArrTotCredit[]=$ArrPrevExamsData[3];
        $ArrMaxMarks[]=$ArrPrevExamsData[8];
        if($ArrPrevExamsData[9] > 0)
        {
            $ArrEfObtMarks[]=$ArrPrevExamsData[9];
        }
        $AllPrevArrInfoDetailsVal[]=$PrevExamMarkStatmentDetails;
    }
    
    $CummuGrandTotal='';
    if($CoPattern!='M' and in_array('SCUMMU',$MarksheetWiseShowTyp))
    {
        $IsPassInAllExams=array_filter(array_unique($IsPassInAllExams));
        if(in_array('P',$IsPassInAllExams) and count($IsPassInAllExams)=='1') { }
        else
        { 
            $GradeValue=$ValuesFromCodes['SGRD_FAIL_'.$JsonArrOfMarkSheetShowValue->SGRD_FAIL];
        }
        
        if($CurrentEfObtMarks > 0)
        {
            $CummuGrandTotal= array_sum($ArrEfObtMarks) +$CurrentEfObtMarks;
        }
        else
        {
            $CummuGrandTotal=$EfObtMarks;
        }   
        $CummuGrandTotal=$CummuGrandTotal." / ";
        $CummuGrandTotal1= array_sum($ArrMaxMarks)+$EfMaxMark;
    }


    $ExamMarkStatmentDetails=array('EXMNAME'=>$EmName,'SSGPA'=>$SgpaString,'SSGPA_APPEARED_SUB'=>$AppearedSubjectSGPI,'SGT'=>$GrandTot,'SORD'=>$Ordinance,'SRES'=>$EfResultStatus,'SPERC'=>$Perc,'STOTCREDIT'=>intval($EfCredits),'SEGP'=>$EGP,'SCGPA'=>$EfCGPA,"SGTITEXT"=>$GrandTotTxt,"SGTNTEXT"=>$GrandTot.$StringGrandTotTxt,'SGRADE'=>$GradeValue,"PrevEXMNAME"=>$ArrPrevExamsData[1],"PrevSGPA"=>$PrevSgpa,"Prev_EXMNAME_SEAT_EVENT"=>$ArrPrevExamsData[1].' ( Seat No : '.$ArrPrevExamsData[6]. '   Exam Event : '.$ArrPrevExamsData[7].')',"PrevTotCrd"=>intval($ArrPrevExamsData[3]),"PrevTotEGP"=>$ArrPrevExamsData[4],"Prev_SSGPA_APPEARED_SUB"=>$PrevAppeared_subSgpa,"CummuResStatus"=>$EfResultMsg,"CummuTotCrd"=>array_sum($ArrTotCredit)+$EfCredits,"CummuTotEGP"=>array_sum($ArrTotEGP)+$TotEGP,"PrevResStatus"=>$PrevExmResult,"CummuGrdTot"=>$CummuGrandTotal.$CummuGrandTotal1,"CummuOrdinance"=>$Ordinance,"TotAttempt"=>$EfSrNo,'SGRADEONLY'=>$GradeValueWithoutDescrip,'SCGPAG' => $GradeCGPA,'CumulativeSubCredit'=>array_sum($ArrForCummuLativeEfCredits),'CumulativePrevEfGP_CR'=>array_sum($ArrForCummuLativePrevEfGP_CR),'SGT_APPEARED_SUB'=>$GrandTotalOfAppearedSubject,'SGTITEXT_APPEARED_SUB'=>$GrandTotalToTextOfAppearedSubject,'SGTNTEXT_APPEARED_SUB'=>$GrandTotalOfAppearedSubject." ".$GrandTotalToTextOfAppearedSubject,'STOTCREDIT_DECIMAL'=>$EfCredits,"SPERC_APPEARED_SUB"=>$EfPC2,"SCLASS_APPEARED_SUB"=>$SCLASS_APPEARED_SUB,"PrevTotCrdDecimal"=>$ArrPrevExamsData[3],"SHOW_FAIL_SUBNAME"=>$FailSubjectnameList,"SHOW_DISTINCT_PART_SUBNAME"=> implode(',',$ArrForDistinctSubjectname));
}
else
{ 
    if($EfResult!='P')
    {
        $F_CLS_VALId=$JsonArrOfMarkSheetShowValue->F_CLS_VAL;
        $AppearedClass=$Class=$ValuesFromCodes['F_CLS_VAL_'.$F_CLS_VALId];
    }
    if(in_array('OR2',$ArrOfOrdinance) and $KeyForClass=='FC' and para)
    { 
        $Class=$Class." ( G )";
    } 
    if(in_array('OR2',$ArrOfOrdinance) and $AppearedKeyForClass=='FC' and para)
    { 
        $AppearedClass=$AppearedClass." ( G )";
    }
    $ExamMarkStatmentDetails=array('EXMNAME'=>$EmName,'SCLASS'=>$Class,'SGT'=>$GrandTot,'SORD'=>$Ordinance,'SRES'=>$EfResultStatus,'SPERC'=>$Perc,"SGTITEXT"=>$GrandTotTxt,"SGTNTEXT"=>$GrandTot.$StringGrandTotTxt,"TotAttempt"=>$EfSrNo,'SGT_APPEARED_SUB'=>$GrandTotalOfAppearedSubject,'SGTITEXT_APPEARED_SUB'=>$GrandTotalToTextOfAppearedSubject,'SGTNTEXT_APPEARED_SUB'=>$GrandTotalOfAppearedSubject." ".$GrandTotalToTextOfAppearedSubject,"SCLASS_APPEARED_SUB"=>$AppearedClass,"SHOW_FAIL_SUBNAME"=>$FailSubjectnameList,"SHOW_DISTINCT_PART_SUBNAME"=>implode(',',$ArrForDistinctSubjectname));
}

if(in_array('SUB_EXCLUDED_GRANT_TOTAL',$MarksheetWiseShowTyp) or in_array('SUB_EXCLUDED_GRANT_TOTAL_INTEGER',$MarksheetWiseShowTyp))
{
   ?><BR>
    <table  border="1"  class="table table-bordered" width="100%" style="font-size:<?echo $FontSizeCumuDetails;?>px;border-collapse: collapse;">
            <?
            foreach($ExcludedSubjectssFromGRandTotalMaster as $ExcludeEsId => $ExcludeDetails)
            {
                    if(in_array($ExcludeEsId,$ArrOfStudEsIds1))
                    {
                        $PipeEsIdForExcludedSub='';
                        $PipeEsIdForExcludedSub='|'.$ExcludeEsId.'|';
                        if(in_array('SUB_EXCLUDED_GRANT_TOTAL_INTEGER',$MarksheetWiseShowTyp))
                        {
                            $ExcludedSubMax=intval($ExcludeDetails['ExcludedSubMax']);
                            $ExcludedSubObt=intval($ArrForChidWiseObtMarks[$PipeEsIdForExcludedSub]);
                            $ExcludedSubMin=intval($ExcludeDetails['ExcludedSubMin']);
                        }
                        else{
                            $ExcludedSubMax=$ExcludeDetails['ExcludedSubMax'];
                            $ExcludedSubObt=$ArrForChidWiseObtMarks[$PipeEsIdForExcludedSub];
                            $ExcludedSubMin=$ExcludeDetails['ExcludedSubMin'];
                        }
                        ?>
                    <tr>
                        <td rowspan="2"  align="center"><? echo $ExcludeDetails['ExcludedSubName']?></td>
                        <td  align="center">Max</td>
                        <td  align="center"><? echo $ExcludedSubMax;?></td>
                        <td rowspan="2"  align="center"><? echo $ExcludedSubObt;?></td>
                        <td rowspan="2"  align="center">
                            <?  
                            if($ArrStuSubWisePassFailStat[$ExcludeEsId]=='E,C')
                            {
                                echo "P";
                            } 
                            elseif($ArrStuSubWisePassFailStat[$ExcludeEsId]=='N,C')
                            {
                                echo "F";
                            } 
                            elseif($ArrStuSubWisePassFailStat[$ExcludeEsId]=='E,X')
                            {
                                echo "EX";
                            }
                           
                            ?>
                        </td>

                    </tr>
                    <tr>
                            <td  align="center">Min</td>
                        <td  align="center"><? echo $ExcludedSubMin;?></td>
                    </tr><? 
                    }
            }
   ?></table><?php 
}
?>
    <br>
    <?
    foreach($OrderForConfigurationType as $OrderValue =>$orders)
    {
        if($OrderValue=='CumuDetails')
        {
            if($CoPattern!='M' and in_array('SCUMMU',$MarksheetWiseShowTyp))
            {
                ?>
                <table border="1"  class="table table-bordered" width="100%" style="font-size:<?echo $FontSizeCumuDetails;?>px;border-collapse: collapse;">
                    <?$CummuLativeCounter=1;
                    foreach($OrderByCummulativeDetails as $CummuDet)
                    {
                        extract($CummuDet);
                        ?>
                        <tr>
                            <?if($CummuLativeCounter=='1'){  ?> <td rowspan="<? echo sizeof($OrderByCummulativeDetails);?>" width="10%"> <b>Cumulative</b></td> <?}
                            foreach ($ColumnName as $key => $ColSplVal) 
                            {
                                $Label=$ColumnLabel[$key].":";
                                $Bold=$CustomBoldField[$key];
                                $Width=$ColumnValueWidth[$key];
                                if( $ColSplVal=='NA'){$Label=''; }  ?>
                                <td style="padding:5px;" width="<? echo $Width?>%">
                                    <? if($Bold=='BFVN') { echo  "<b>"; }
                                    if($Bold=='BFN') { echo  "<b>"; }
                                        echo $Label; 
                                    if($Bold=='BFN') { echo  "</b>"; }
                                    if($Bold=='BFV') { echo  "<b>"; }
                                        echo $ExamMarkStatmentDetails[$ColSplVal];
                                    if($Bold=='BFV') { echo  "</b>"; }
                                    if($Bold=='BFVN') { echo  "</b>"; }?>
                                </td> <?
                            }?>
                        </tr>
                        <?$CummuLativeCounter++;
                    }?>    
                </table> <?
            }
        }
        elseif($OrderValue=='CurrentExam')
        {
            foreach($OrderByCurrentSemesterDetails as $semesterDet)
            {
                extract($semesterDet);?>
                <table border="1"  class="table table-bordered" width="100%" style="font-size:<?echo $FontSizeCurrentExam;?>px;border-collapse: collapse;">
                    <?
                    if(!in_array('SHOW_DISTINCT_PART_SUBNAME',$ColumnName) and !in_array('SHOW_FAIL_SUBNAME',$ColumnName))
                    {?>
                        <tr><?
                            foreach ($ColumnName as $key => $ColSplVal) 
                            {
                                $Label=$ColumnLabel[$key].":";
                                $Bold=$CustomBoldField[$key];
                                $Width=$ColumnValueWidth[$key];
                                if($ColSplVal=='EXMNAME' or $ColSplVal=='NA'){$Label=''; }  ?>
                                <td style="padding:5px;" width="<? echo $Width?>%">
                                    <? if($Bold=='BFVN') { echo  "<b>"; }
                                    if($Bold=='BFN') { echo  "<b>"; }
                                        echo $Label; 
                                    if($Bold=='BFN') { echo  "</b>"; }
                                    if($Bold=='BFV') { echo  "<b>"; }
                                        echo $ExamMarkStatmentDetails[$ColSplVal];
                                    if($Bold=='BFV') { echo  "</b>"; }
                                    if($Bold=='BFVN') { echo  "</b>"; }?>
                                </td> <?
                            }?>
                        </tr><?
                    }
                    
                    if((in_array('SHOW_DISTINCT_PART_SUBNAME',$ColumnName) and sizeof($ArrForDistinctSubjectname) > 0)  or (in_array('SHOW_FAIL_SUBNAME',$ColumnName) and sizeof($ArrForFailSubjectname) > 0)) 
                    {?>
                        <tr><?
                            foreach ($ColumnName as $key => $ColSplVal) 
                            {
                                $Label=$ColumnLabel[$key].":";
                                $Bold=$CustomBoldField[$key];
                                $Width=$ColumnValueWidth[$key];
                                if($ColSplVal=='EXMNAME' or $ColSplVal=='NA'){$Label=''; }  ?>
                                <td style="padding:5px;" width="<? echo $Width?>%" >
                                    <? if($Bold=='BFVN') { echo  "<b>"; }
                                    if($Bold=='BFN') { echo  "<b>"; }
                                        echo $Label; 
                                    if($Bold=='BFN') { echo  "</b>"; }
                                    if($Bold=='BFV') { echo  "<b>"; }
                                        echo $ExamMarkStatmentDetails[$ColSplVal];
                                    if($Bold=='BFV') { echo  "</b>"; }
                                    if($Bold=='BFVN') { echo  "</b>"; }?>
                                </td> <?
                            }?>
                        </tr><?
                    }
                    ?>
                    
                </table><?
            }
        }
        elseif($OrderValue=='PreviousExam')
        {
            foreach($AllPrevArrInfoDetailsVal as $ArrPreviousDet)
            {
                foreach($OrderByPrevSemesterDetails as $PrevDet)
                {
                    extract($PrevDet);?>
                    <table border="1"  class="table table-bordered" width="100%" style="font-size:<?echo $FontSizePreviousExam;?>px;border-collapse: collapse;">
                        <tr><?
                            foreach ($ColumnName as $key => $ColSplVal) 
                            {
                                $Label=$ColumnLabel[$key].":";
                                $Bold=$CustomBoldField[$key];
                                $Width=$ColumnValueWidth[$key];
                                if($ColSplVal=='PrevEXMNAME' or $ColSplVal=='NA' or $ColSplVal=='Prev_EXMNAME_SEAT_EVENT'){$Label=''; }  ?>
                                <td style="padding:5px;" width="<? echo $Width?>%">
                                    <? if($Bold=='BFVN') { echo  "<b>"; }
                                    if($Bold=='BFN') { echo  "<b>"; }
                                        echo $Label; 
                                    if($Bold=='BFN') { echo  "</b>"; }
                                    if($Bold=='BFV') { echo  "<b>"; }
                                        echo $ArrPreviousDet[$ColSplVal];
                                    if($Bold=='BFV') { echo  "</b>"; }
                                    if($Bold=='BFVN') { echo  "</b>"; }?>
                                </td> <?
                            }?>
                        </tr>
                    </table><?
                }
            }
        }
    }
   
    if(!empty(trim($MarkSheetAbbr)))
    {?>
        <table border="1" width="100%" style="font-size:9px;margin-top:10px;font-style: Arial;border-collapse: collapse;" class="table table-bordered">
            <tr><td style="padding:5px;"><pre> Abbreviations : <? echo  $MarkSheetAbbr;?></pre> </td> </tr>
        </table><?
    }
    echo "<br>";
    
    $RevalResultDeclDateFormt_SRDDN=$RevalResultDeclDateFormt_SRDD=$ResultDeclDateFormt_SRDDN=$ResultDeclDateFormt_SRDD='';
    if(in_array('SRDD',$FooterShowTyeVaue))
    {
        $RevalResultDeclDateFormt_SRDD=$RevalDeclMonth." ".$RevalDeclYear; 
        if(!empty($EfResDeclDt) and $EfResDeclDt!='0000-00-00')
        {
            $DeclTime=strtotime($EfResDeclDt);
            $DeclMonth=date("F",$DeclTime);
            $DeclYear=date("Y",$DeclTime);
            $ResultDeclDateFormt_SRDD=$DeclMonth." ".$DeclYear;
        }
        else
        {
            $ResultDeclDateFormt_SRDD=$DeclMonth." ".$DeclYear;
        }
    }
    if(in_array('SRDDN',$FooterShowTyeVaue))
    {
        $RevalResultDeclDateFormt_SRDDN=$DmyRevalDeclareDt;  
        if(!empty($EfResDeclDt) and $EfResDeclDt!='0000-00-00')
        {
            $ResultDeclDateFormt_SRDDN = date("d-m-Y", strtotime($EfResDeclDt));
        }
        else
        {
            $ResultDeclDateFormt_SRDDN=$DmyDeclareDt;
        }
    }
    
    if(!empty($IsReval))
    { 
        $ShowResultDate_SRDDN=" (RR) ".$RevalResultDeclDateFormt_SRDDN;
        $ShowResultDate_SRDD=" (RR) ".$RevalResultDeclDateFormt_SRDD;
    } 
    else 
    {
        $ShowResultDate_SRDDN=$ResultDeclDateFormt_SRDDN;
        $ShowResultDate_SRDD=$ResultDeclDateFormt_SRDD;
    }


    $Footer='';
    $ArrToRemoveColan=array("COESIGN","DOESIGN","DEANSIGN");

    /* 
        ----------------------------------------
            Mamta Show Grade Detail in footer 
        ----------------------------------------
    */
    // Grade detail table border hide/show config value

    $ShowGradInFooter = $JsonArrOfMarkSheetShowValue->SHOW_FG;
    $ShowGradInTblFooter=$ValuesFromCodes['SHOW_FG_'.$ShowGradInFooter];
    if ($ShowGradInTblFooter == 'Yes'){ $ShowTblBorder = '1'; }
    else{ $ShowTblBorder = '0'; }

    $FinalCumulativePrevEfGP_CR=array_map(function($v){return round($v);}, $ArrForCummuLativePrevEfGP_CR);
    $CreditCumuPerformance = array_sum($ArrTotCredit)+$EfCredits;
    $GPCumuPerformanceInt = round(array_sum($FinalCumulativePrevEfGP_CR));
    $GPCumuPerformanceDec = number_format(array_sum($ArrForCummuLativePrevEfGP_CR),2); // show 2 decimal point

    // sem GP
    if (is_numeric($EGP)) { $SemGPInt = round($EGP); $SemGPDec = $EGP; }
    elseif ($EGP == 'NA') { $SemGPInt = ''; $SemGPDec = ''; }
    else{ $SemGPInt = $EGP; $SemGPDec = $EGP; }

    // Sem credit
    if (is_numeric($EfCredits)) { $CreditInt = round($EfCredits); $CreditDec = $EfCredits; }
    elseif ($EfCredits == 'NA') { $CreditInt = ''; $CreditDec = ''; }
    else{ $CreditInt = $EfCredits; $CreditDec = $EfCredits; }

    // cumulative credit
    if ($EfCreditsCumulative == '-') { $CreditCumuPerformance = $EfCreditsCumulative; }
    elseif ($EfCreditsCumulative == 'NA') { $CreditCumuPerformance = ''; }
    // Cumulative GP
    if ($EGPCumu == '-') { $GPCumuPerformanceInt = $EGPCumu; $GPCumuPerformanceDec = $EGPCumu; }
    elseif ($EGPCumu == 'NA') { $GPCumuPerformanceInt = ''; $GPCumuPerformanceDec = ''; }

    // Check if Fail in previous exams
    $DontShowCumuIfFailInAnySem = $JsonArrOfMarkSheetShowValue->SHOW_C_F;
    if (!empty($DontShowCumuIfFailInAnySem) AND in_array('F', $IsPassInAllExams))
    { 
        $ShowFailedCumuVal = $ValuesFromCodes['SHOW_C_F_'.$DontShowCumuIfFailInAnySem];
        $CreditCumuPerformance = $ShowFailedCumuVal;
        $GPCumuPerformanceInt = $ShowFailedCumuVal;
        $GPCumuPerformanceDec = $ShowFailedCumuVal; // show 2 decimal point
        $EfCGPA = $ShowFailedCumuVal;
    }

    // If prevoius exam detail not found and cumulative detail is configured then show configured value
    if (empty($ArrPrevExams)) 
    {
        $ShowFailedCumuVal = $ValuesFromCodes['SHOW_C_F_'.$DontShowCumuIfFailInAnySem];
        $CreditCumuPerformance = $ShowFailedCumuVal;
        $GPCumuPerformanceInt = $ShowFailedCumuVal;
        $GPCumuPerformanceDec = $ShowFailedCumuVal; // show 2 decimal point
        $EfCGPA = $ShowFailedCumuVal;
    }

    $FooterDetailForGrade = array(
        'SSGPA'=>$SgpaString,
        'SEGP'=>$SemGPInt,
        'SEGP_Decimal'=>$SemGPDec,
        'STOTCREDIT'=>$CreditInt,
        'STOTCREDIT_DECIMAL'=>$CreditDec,
        "CummuTotCrd"=>$CreditCumuPerformance,
        'CumulativePrevEfGP_CR'=>$GPCumuPerformanceInt,
        'CumulativePrevEfGP_CR_Decimal'=>$GPCumuPerformanceDec,
        'SCGPA'=>$EfCGPA);

    $ArrToShowFootDetForGradeOnly = array("SSGPA","SEGP","STOTCREDIT","STOTCREDIT_DECIMAL","CummuTotCrd","CumulativePrevEfGP_CR","CumulativePrevEfGP_CR_Decimal","SCGPA","SEGP_Decimal","Label_Only");
    

    // Loop to show grade detail in footer
    foreach ($OrderByFooterDetails as $key => $SingleFootDetail) 
    {
        extract($SingleFootDetail);
        $Footer=$Footer.'<table border="'.$ShowTblBorder.'" width="100%" style="font-size:'.$FontSizefooter.'px;border-collapse: collapse;">
            <tr>';
        foreach ($ColumnName as $key => $ColSplVal) 
        {
            $Label='';
            if (in_array($ColSplVal, $ArrToShowFootDetForGradeOnly)) 
            {
                // show only result related lable
                $Label=$ColumnLabel[$key];
                $Bold=$SingleFootDetail['CustomBoldField'][$key];
                $Width=$SingleFootDetail['ColumnValueWidth'][$key];
                $Footer=$Footer.'<td style="padding:5px;" align="center" width="'.$Width.'%">';
                if($Bold=="BFVN") {   $Footer=$Footer."<b>"; }
                if($Bold=="BFN") {   $Footer=$Footer."<b>"; }
                $Footer=$Footer. $Label; 
                if($Bold=="BFN") {   $Footer=$Footer."</b>"; }
                if($Bold=="BFV") {   $Footer=$Footer."<b>"; }
                    $Footer=$Footer.$FooterDetailForGrade[$ColSplVal];
                if($Bold=="BFV") {   $Footer=$Footer."</b>"; }
                if($Bold=="BFVN") {   $Footer=$Footer."</b>"; }
                $Footer=$Footer.'</td>';
            }
        }
        $Footer=$Footer.'</tr>
        </table>';
    }

    // echo $Footer; echo "<pre>"; print_r($OrderByFooterDetails);  exit;

    /* 
        -------------------------------------------
            Mamta Show Grade Detail in footer end 
        -------------------------------------------
    */
    if (PARAM_CONFIG_MODE == 'MGM') 
    {
        $CoeSignature = "";
    }
    elseif (PARAM_CONFIG_MODE == 'SSUHS') 
    {
        $CoeSignature = '<center><img src="../images/coe.jpg" height="60px" width="80px;"/></center>';
    }else
    {
        $CoeSignature = '<center><img src="../uploads/MarksheetSign/COE.png" height="60px" width="80px;"/></center>';
    }
    $FooterDetails=array("HELDDT_BOT"=>$ExaminationHeldDt,"SSRNB"=>$ArrEfStateNo[$LastIdOfEfStateNo],"SRDDN"=>$ShowResultDate_SRDDN,"SRDD"=>$ShowResultDate_SRDD,"SPLACE"=>PLACE_IN_MARKSHEET,"HELDDT_MNTYER"=>$ExaminationHeldDt,'SRES'=>$EfResultStatus,'COESIGN'=>$CoeSignature);

    foreach($OrderByFooterDetails as $FooterDet)
    {
        extract($FooterDet);
        $Footer=$Footer.'<table border="0"  class="table table-bordered" width="100%" style="font-size:'.$FontSizefooter.'px;border-collapse: collapse;">
            <tr>';
                foreach ($ColumnName as $key => $ColSplVal) 
                {
                    $Label='';
                    $Label=$ColumnLabel[$key];

                    if(!in_array($ColSplVal,$ArrToRemoveColan)){  $Label=$Label.":";}
                    if (in_array($ColSplVal, $ArrToShowFootDetForGradeOnly))
                    { 
                        $Label=''; 
                    }
                    if($Label=='NA' or $Label=='NA:'){  $Label='';  }
                    $Bold=$CustomBoldField[$key];
                    $Width=$ColumnValueWidth[$key];
                    if($ColSplVal=="EXMNAME" or $ColSplVal=="NA"){$Label=""; }  
                    $Footer=$Footer.'<td style="padding:5px;" width="'.$Width.'%">';
                            if($Bold=="BFVN") {   $Footer=$Footer."<b>"; }
                        if($Bold=="BFN") {   $Footer=$Footer."<b>"; }

                        if($ColSplVal=='COESIGN' and PARAM_CONFIG_MODE=='SSUHS')
                        {
                            $Footer=$Footer.$FooterDetails[$ColSplVal];
                        }
                        else{
                            $Footer=$Footer. $Label; 
                        }
                       
                       
                        if($Bold=="BFN") {   $Footer=$Footer."</b>"; }
                        if($Bold=="BFV") {   $Footer=$Footer."<b>"; }
                           
                            if($ColSplVal=='COESIGN' and PARAM_CONFIG_MODE=='SSUHS')
                            {
                                $Footer=$Footer. $Label; 
                            }
                            else{
                                $Footer=$Footer.$FooterDetails[$ColSplVal];
                            }
                        if($Bold=="BFV") {   $Footer=$Footer."</b>"; }
                        if($Bold=="BFVN") {   $Footer=$Footer."</b>"; }
                        $Footer=$Footer.'</td>';
                }
            $Footer=$Footer.'</tr>
        </table>';
    }
    
    if($ModeType!='L')
    {
        $mpdf->defaultfooterline = 0;
        $mpdf->setFooter($Footer);
    }
    ?>
   
    <table width="100%" border="0" style="font-size:10px;font-style: Arial;">
        <?
        if($UsrRoleId=='R25' OR $X=='X'){?><tr>  <td align="left" >Electronically Generated Provisional Mark Sheet</font></td> </tr> <?}?>
    </table>