<?

    if(PARAM_CONFIG_MODE=="KKSU"){ $PROV_PRN_IDENTIFIER='';}
    if(PARAM_CONFIG_MODE=="BATU"){ $LabelForSeatNo='Unique No. :';}else{$LabelForSeatNo='Seat No. : '; }
    if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount)){ echo $SignStar="*";}
    fwrite($fp,"\r\n"); fwrite($fp,"\r\n");
    /* Student Personal  Info*/
    $StudentDetText=str_pad($LabelForSeatNo.$EfRollNo,'30',chr(32))."".str_pad('PRN : '.$PROV_PRN_IDENTIFIER.$RgNo,'30',chr(32))."".str_pad('Sr.No :  '.$ArrEfStateNo[$LastIdOfEfStateNo],'30',chr(32))."".str_pad('College Code : '.$EfCgCode,'30',chr(32))."";

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); //string padding
    fwrite($fp, $StudentDetText); fwrite($fp,"\r\n");

    $Name=$CandidateName . " ( M/N : ".$Mother .")";
    $StudentDetText=str_pad("Name of the Candidate : ".$Name,'100',chr(32))."";

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); //string padding
    fwrite($fp,$StudentDetText); fwrite($fp,"\r\n");
    $StudentDetText=str_pad("College Name : ".$ArrClgMasterName[$EfCgId],'5',chr(32))."";

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); //string padding
    fwrite($fp,$StudentDetText); fwrite($fp,"\r\n");

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); //string padding  
    fwrite($fp, "|");fwrite($fp, $DashText);fwrite($fp,"\r\n");
    /* Student Marks Header*/
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp, "|");  //string padding  
    fwrite($fp, $GrpNametext);fwrite($fp,"\r\n");  
      
    if($COunt > 0)
    {
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp, "|"); //string padding  
        fwrite($fp, $HeadNametext);
        fwrite($fp,"\r\n");
    } 

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|");  //string padding
    fwrite($fp, $MsOrderText);fwrite($fp,"\r\n"); 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
    fwrite($fp, $DashText); fwrite($fp,"\r\n"); 
    $TotDashText=$DashText;

/* Showing Subjectwise Marks */
foreach($MarkStatementDetails  as $SingleEsId => $SingleMarkDetails)
{
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
    foreach($SingleMarkDetails['MarkDetails']  as $Index => $Marks)
    {
        $ShowMarksText = str_pad($Marks,$SingleMarkDetails['Length'][$Index],chr(32))."|";
        fwrite($fp, $ShowMarksText); //
    }
    fwrite($fp,"\r\n");
}

fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
fwrite($fp, $TotDashText); fwrite($fp,"\r\n"); 

/* Showing Total Subject Marks */
if(in_array('ST',$ArrAllMsShowType))
{
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
    $DashText=''; $SummText='';$ShowSummText='';

    $CounterForColspan=0;
    foreach ($ArrIsSummVal as $key => $SummVal) 
    {
        if($CounterForColspan==0){ $SummText="Total";} else{ $SummText=$SummVal;}
        if($SummText=='-11'){ $SummText=$ArrMarksType['-11'];}else{ $SummText=$SummText;}
        $ShowSummText = str_pad($SummText,$SingleMarkDetails['Length'][$key],chr(32))."|";
        fwrite($fp, $ShowSummText);
        $CounterForColspan++;
    } 
    fwrite($fp,"\r\n"); 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding
    fwrite($fp, $TotDashText); fwrite($fp,"\r\n");
} 
    if($CoMarkList=='2')
    {
        //$ArrConfigShowTyp=array(array('EmName','STOTCREDIT','SEGP','SSGPA','SRES','SPERC'),array('SCGPA','SGT','SORD','SGTITEXT'));
        //$ArrConfigValu=array(array($EmName,'Total Credit: '. $EfCredits,'EGP : '.$EGP,'SGPA: '.$SgpaString,'Result: '.$EfResultStatus,'Percentage: '.$Perc),array('CGPA: '.$EfCGPA.'','Grand Total: '.$GrandTot,'Ordinance: '.$Ordinance,'Grand Total in Text: '.$GrandTotTxt));

        $ExamMarkStatmentDetails=array('EXMNAME'=>$EmName,'SSGPA'=>$SgpaString,'SSGPA_APPEARED_SUB'=>$AppearedSubjectSGPI,'SGT'=>$GrandTot,'SORD'=>$Ordinance,'SRES'=>$EfResultStatus,'SPERC'=>$Perc,'STOTCREDIT'=>$EfCredits,'SEGP'=>$EGP,'SCGPA'=>$EfCGPA,"SGTITEXT"=>$GrandTotTxt,"SGTNTEXT"=>$GrandTot.$StringGrandTotTxt,'SGRADE'=>$GradeValue,"PrevEXMNAME"=>$ArrPrevExamsData[1],"PrevSGPA"=>$PrevSgpa,"Prev_EXMNAME_SEAT_EVENT"=>$ArrPrevExamsData[1].' ( Seat No : '.$ArrPrevExamsData[6]. '   Exam Event : '.$ArrPrevExamsData[7].')',"PrevTotCrd"=>$ArrPrevExamsData[3],"PrevTotEGP"=>$ArrPrevExamsData[4],"Prev_SSGPA_APPEARED_SUB"=>$PrevAppeared_subSgpa,"CummuResStatus"=>$EfResultMsg,"CummuTotCrd"=>array_sum($ArrTotCredit)+$EfCredits,"CummuTotEGP"=>array_sum($ArrTotEGP)+$TotEGP,"PrevResStatus"=>$PrevExmResult,"CummuGrdTot"=>$CummuGrandTotal.$CummuGrandTotal1,"CummuOrdinance"=>$Ordinance,"TotAttempt"=>$EfSrNo,'SGRADEONLY'=>$GradeValueWithoutDescrip);
    }
    else
    {
        $GStat='';
        if(in_array('OR2',$ArrOfOrdinance) and $KeyForClass=='FC') { $GStat=" ( G )";}
       // $ArrConfigShowTyp=array(array('SGT','SGTITEXT','SORD'),array('SPERC','SRES','SCLASS'));
        //$ArrConfigValu=array(array('Grand Total: '.$GrandTot,'Grand Total in Text: '.$GrandTotTxt,'Ordinance: '.$Ordinance),array('Percentage : '.$Perc,'Result :'.$EfResultStatus,'Division :'.$Class.$GStat));

        $ExamMarkStatmentDetails=array('EXMNAME'=>$EmName,'SCLASS'=>$Class.$GStat,'SGT'=>$GrandTot,'SORD'=>$Ordinance,'SRES'=>$EfResultStatus,'SPERC'=>$Perc,"SGTITEXT"=>$GrandTotTxt,"SGTNTEXT"=>$GrandTot.$StringGrandTotTxt,"TotAttempt"=>$EfSrNo);
    }
   
    foreach($OrderByCurrentSemesterDetails as $semesterDet)
    {
        extract($semesterDet);
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
        foreach ($ColumnName as $key => $ColSplVal) 
        {
            $SingleExamDetails=$ColumnLabel[$key].':'.$ExamMarkStatmentDetails[$ColSplVal]."";
            $Len=(strlen($SingleExamDetails)+5);
            $textSingleExamDetails =str_pad($SingleExamDetails,$Len,chr(32)).""; fwrite($fp, $textSingleExamDetails);
        }
       fwrite($fp,"\r\n");
    }
 ?> 