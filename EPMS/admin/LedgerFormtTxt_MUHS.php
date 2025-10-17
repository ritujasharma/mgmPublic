<?
 if(PARAM_CONFIG_MODE=="KKSU"){ $PROV_PRN_IDENTIFIER='';}
 if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount)){ echo $SignStar="*";}
$DefaultSpace='40';
$SeatNumSpace='20';
$PrnSpace='20';
if($HeaderCounter=='1')
{
    /* Student Marks Header*/
    fwrite($fp,"\r\n"); 

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
    fwrite($fp, str_pad('',$DefaultSpace,'-')); fwrite($fp, "|");
    fwrite($fp, $DashText); fwrite($fp,"\r\n"); 
    
    $TotDashText=$DashText;

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp, "|");  //string padding 

    fwrite($fp, str_pad('Seat Number',$SeatNumSpace));fwrite($fp, str_pad('PRN Number',$PrnSpace)); fwrite($fp, "|");
    fwrite($fp, $GrpNametext);fwrite($fp,"\r\n");   
    //echo $COunt;die();  
    if($COunt > 0)
    {
        fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT));fwrite($fp, "|"); //string padding  
        fwrite($fp, str_pad('',$DefaultSpace,chr(32))); fwrite($fp, "|");
       fwrite($fp, $HeadNametext);
        fwrite($fp,"\r\n");
    } 

    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
    fwrite($fp, str_pad('Student Name',$DefaultSpace,chr(32))); fwrite($fp, "|"); //string padding

    fwrite($fp, $MsOrderText);fwrite($fp,"\r\n"); 


    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding 
    fwrite($fp, str_pad('',$DefaultSpace,'-')); fwrite($fp, "|");
    fwrite($fp, $DashText); fwrite($fp,"\r\n"); 
}


$HeaderCounter++;

/* Showing Subjectwise Marks */
$CounterForSubMks=1;
foreach($MarkStatementDetails  as $SingleEsId => $SingleMarkDetails)
{
    
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); //string padding
    if($CounterForSubMks=='1')
    {
        if($LedgTyp=='W')
        {
            fwrite($fp, str_pad("DDD".$EfRollNo,$SeatNumSpace));fwrite($fp, str_pad($PROV_PRN_IDENTIFIER.$RgNo,$PrnSpace));
        } 
        elseif($LedgTyp=='G')
        {
            fwrite($fp, str_pad($EfRollNo,$SeatNumSpace));fwrite($fp, str_pad($PROV_PRN_IDENTIFIER.$RgNo,$PrnSpace));
        }
        
    }
    elseif($CounterForSubMks=='2')
    {
        fwrite($fp, str_pad($Name,$DefaultSpace));
    }
    else {
        fwrite($fp, str_pad('',$DefaultSpace,chr(32)));
    }
   
    fwrite($fp, "|"); 
    foreach($SingleMarkDetails['MarkDetails']  as $Index => $Marks)
    {
        $ShowMarksText = str_pad($Marks,$SingleMarkDetails['Length'][$Index],chr(32))."|";
        fwrite($fp, $ShowMarksText); //
    }
    fwrite($fp,"\r\n");
    $CounterForSubMks++;
}
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
    fwrite($fp, str_pad('',$DefaultSpace,'-'));fwrite($fp, "|");//string padding 
    fwrite($fp, $TotDashText); fwrite($fp,"\r\n");
    if($CoMarkList=='2')
    {
        $ArrConfigShowTyp=array(array('EmName','STOTCREDIT','SEGP','SSGPA','SRES','SPERC'),array('SCGPA','SGT','SORD','SGTITEXT'));
        $ArrConfigValu=array(array($EmName,'Total Credit: '. $EfCredits,'EGP : '.$EGP,'SGPA: '.$SgpaString,'Result: '.$EfResultStatus,'Percentage: '.$Perc),array('CGPA: '.$EfCGPA.'','Grand Total: '.$GrandTot,'Ordinance: '.$Ordinance,'Grand Total in Text: '.$GrandTotTxt));
    }
    else
    {
        $GStat='';
        if(in_array('OR2',$ArrOfOrdinance) and $KeyForClass=='FC') { $GStat=" ( G )";}
        $ArrConfigShowTyp=array(array('SGT','SGTITEXT','SORD'),array('SPERC','SRES','SCLASS'));
        $ArrConfigValu=array(array('Grand Total: '.$GrandTot,'Grand Total in Text: '.$GrandTotTxt,'Ordinance: '.$Ordinance),array('Percentage : '.$Perc,'Result :'.$EfResultStatus,'Division :'.$Class.$GStat));
    }

     foreach($ArrConfigShowTyp as $KeyConfig =>$ConfigShowTyp)
    {
        $ConfigValu=$ArrConfigValu[$KeyConfig];
        foreach($ConfigShowTyp as $KeyConfig1 =>$ShowTYp)
        {
            if(in_array($ShowTYp,$MarksheetWiseShowTyp)) 
            {
                fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
                fwrite($fp, $ConfigValu[$KeyConfig1]);
            }
        }
    }
    fwrite($fp,"\r\n");
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
    fwrite($fp, str_pad('',$DefaultSpace,'-'));fwrite($fp, "|");//string padding 
    fwrite($fp, $TotDashText); fwrite($fp,"\r\n");

/* Showing Total Subject Marks */
if(in_array('ST',$ArrAllMsShowType))
{
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
    fwrite($fp, str_pad('Grand Total',$DefaultSpace,chr(32)));fwrite($fp, "|");//string padding 
    $DashText=''; $SummText='';$ShowSummText='';

    $CounterForColspan=0;
    foreach ($ArrIsSummVal as $key => $SummVal) 
    {
        if($CounterForColspan==0){ $SummText="-";} else{ $SummText=$SummVal;}
        if($SummText=='-11'){ $SummText=$ArrMarksType['-11'];}else{ $SummText=$SummText;}
        $ShowSummText = str_pad($SummText,$SingleMarkDetails['Length'][$key],chr(32))."|";
        fwrite($fp, $ShowSummText);
        $CounterForColspan++;
    } 
    fwrite($fp,"\r\n"); 
    fwrite($fp,str_pad('',$LeftPaddingLen,chr(32),STR_PAD_LEFT)); fwrite($fp, "|"); 
    fwrite($fp, str_pad('',$DefaultSpace,'-'));fwrite($fp, "|");//string padding 
    fwrite($fp, $TotDashText); fwrite($fp,"\r\n");
} 
  ?> 