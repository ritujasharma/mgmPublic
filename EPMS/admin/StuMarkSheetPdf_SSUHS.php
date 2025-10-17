

<table border="0" width="100%" style="margin-top:10px;font-size:10px;font-style:Arial">
    
    <tr>
        <? 
        if(in_array('SCN',$MarksheetWiseShowTyp))
        {?>
            <td width="15%" ><b>Name of the Candidate :</b></td> <td  colspan="1"><? echo $CandidateName ; ?> </td><?
        }else{?><td width="15%" ></td><td  colspan="1"></td><?}

        if(in_array('SMN',$MarksheetWiseShowTyp)) 
        {?>
            <td width="10%" ><b>Mother's Name:</b></td> <td><? echo $Mother ; ?></td><?
        }else{?><td width="10%" ></td><td></td><?}
        
        if(in_array('SSRN',$MarksheetWiseShowTyp)) 
        { ?>
             <td align="left" width="10%"><b>Sr.No :</b></td>  <td><? echo $ArrEfStateNo[$LastIdOfEfStateNo];?> </td><?
        }else{?><td width="10%" ></td><td></td><?}

        if(in_array('SCPHOTO',$MarksheetWiseShowTyp)) 
        {?>
            <td rowspan="4" style="text-align:right;" align="center">
                <img style="vertical-align:top;" src="<? echo $ProfilePath;?> " width="120px" height="80px" />
            </td><?
        }?>
    </tr>
    <tr><?
        $Blank2='';
        if(in_array('SPC',$MarksheetWiseShowTyp)) 
        {?>
             <td><b> Program :</b></td> <td  ><? echo $CoName;?> </td><?
        }else{$Blank2='<td></td><td></td>';}

        if(in_array('SPRN',$MarksheetWiseShowTyp))
        {?>
            <td align="left"><b>PRN : </b></td>
            <td><? if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount)){ echo "*";} echo $PROV_PRN_IDENTIFIER.$RgNo;?> </td> <?
        }else{ $Blank2='<td></td><td></td>';}

        if(in_array('SSEN',$MarksheetWiseShowTyp)) 
        {?>
             <td ><b><?echo "Seat No. :"; ?></b></td> <td><?  echo $EfRollNo;?> </td><?
        }else{ $Blank2='<td></td><td></td>';}
        echo $Blank2;?>
    </tr>
    
    <tr> <?
        if(in_array('SCLGNAME',$MarksheetWiseShowTyp))
        {?>
            <td><b> College Name :</b></td><td><? echo $ArrClgMasterName[$EfCgId] ." (".$ArrClgMasterCode[$EfCgId].")";?></td><?
        }else{?><td></td><td></td><?}

        if(in_array('SEXMCENTER',$MarksheetWiseShowTyp))
        {?>
            <td  align="left" ><b>Exam Center : </b></td><td><? echo $ArrClgMasterName[$EfCent] . " (".$ArrClgMasterCode[$EfCent].")";?></td> <?
        }else{?><td></td><td></td><?}?>
    </tr> 
</tbody>
</table><br>
<? include('HeaderForLedMrkSheet.php');?>
    <tbody><?
        unset($ArrObtCG);  
        $Counts=0;    
        foreach($ArrEsName  as $SingleIndex => $SingleEsName)
        {
            unset($MarksId);
            $EsId=$ArrOfStudEsId[$SingleIndex];
            if(in_array('|'.$EsId.'|',$ArrStuMarksChildEsId))
            {
                $IndexOfChild=array_search('|'.$EsId.'|',$ArrStuMarksChildEsId);
                $MarksId=$ArrStuMarksMarksId[$IndexOfChild];
                if($MarksId!='')
                {
                    $ObtCG=$ArrStuMarksObtCG[$IndexOfChild];
                    $ArrObtCG[]=$ObtCG;
                }
                elseif($MarksId=='')
                {
                    $ObtCG='-';
                } 
            }
            $TableHeadValue=array($ArrMsHeadName);?>

            <tr ><?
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
                                    echo "-";
                                } 
                                else
                                {  
                                    echo $Marks;
                                    if(SHOW_F_FAIL_SUB_MARKS_DASH=='True' and  $ShowType=='M') 
                                    { 
                                        $FailIndicator=" U"; 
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
                            $ArrIsSummation[]=$Val[array_search($ShowType,$Arr)];
                        }
                        else 
                        {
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
                    ?> <td  align="center" height="20px;"> <?echo $label;?> </td><?
                    $CounterForColspan++;
                } ?>
            </tr><?
        }
        ?>
    </tbody>
</table><?

$OrdinanceName='';
$ordinanceSignForOR2='';
$Ordinance="Not Applied";
$SgpaString='';
$StatusString='';

if(count($ArrNoGrace)==count($ArrAllGraceMarks) and $EfRuleRem=='|OR2|')
{
    $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
}
$Result='';$Perc='';
if($EfResult=='P')
{ 
    $EfResult='Successful';
    // if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
    // { 
    //     $ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
    //     if(SHOW_MARKS_MODE=='INTEGER')
    //     {
    //         $EfGraceMarks=intval($EfGraceMarks);
    //     }
    //     if(in_array($ApplyOrdinanceName,$ArrOrdinanceCode))
    //     {
    //         $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
    //         $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
    //         $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
    //         $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .intval($EfGraceMarks)." mark/s)";
    //     }
    // }
   
    $SgpaString=$EfSGPI;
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
    if(empty($Ordinance)){ $Ordinance="Not Applied";}
    
    $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark . "<sup>".$ordinanceSignForOR2."</sup>";
    $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
    $Perc=$EfPC."%";
    $EGP=array_sum($ArrObtCG);
    $Result="".$EfResult." / ". $EfGrdPts ." Grade";
} 
elseif($EfResult=='F')
{ 
    $EfResult='Unsuccessful'; 
    $GrandTot="--";$Perc='--';
    $SgpaString='-'; 
    $Ordinance="Not Applied";
    $EGP='-';  $Result="".$EfResult;
}

if($CoMarkList=='2')
{
    $colspan=5;
    if($EfGraceMarks > 0)
    {  
        if($EfRuleRem=='|OR4|')
        {
            $ObtWithGrace=($EfObtMarks-$EfGraceMarks); 
            $ObtWithGracesum= ($EfObtMarks-$EfGraceMarks);
        }
        else
        {
            $ObtWithGrace="( ".($EfObtMarks-$EfGraceMarks)."+".intval($EfGraceMarks)." )"; 
            $ObtWithGracesum= ($EfObtMarks-$EfGraceMarks) + $EfGraceMarks;
        }
    } 
    else
    {
        $ObtWithGrace=$EfObtMarks;
        $ObtWithGracesum=$EfObtMarks;
    }
    $GrandTot="".$ObtWithGrace."/ ".$EfMaxMark ;

    array_push($MarksheetWiseShowTyp,'EXMNAME');
    $ArrInfoDetails=array('EXMNAME','SSGPA','SGT','SORD','SRES','SPERC','STOTCREDIT','SEGP');
    $ArrInfoDetailsVal=array('<b>'.$EmName.'</b>','<b>SGPA: </b>'.$SgpaString,'<b>Grand Total: </b>'.$GrandTot,'<b>Ordinance: </b>'.$Ordinance,'<b>Result:</b>'.$Result,'<b>Percentage:</b>'.$Perc,'<b>Total Credit: </b>'.$EfCredits,'<b>EGP : </b>'.$EGP);
    if($EfEmSrNo!='1')
    {
        array_push($ArrInfoDetails,'SCGPA');
        array_push($ArrInfoDetailsVal,'<b>CGPA : </b>'.$EfCGPA);
    }
    unset($AllPrevArrInfoDetailsVal);
    foreach($ArrPrevExams as $KeyPrevExm => $PrevExamsData )
    {
        $ArrPrevExamsData=explode('|',$PrevExamsData);
        $PrevArrInfoDetails=array('EXMNAME','SSGPA');
        $PrevArrInfoDetailsVal=array('<b>'.$ArrPrevExamsData[1].'</b>','<b>SGPA: </b>'.$ArrPrevExamsData[2]);
        $AllPrevArrInfoDetailsVal[]=$PrevArrInfoDetailsVal;
    }
       
}
else
{
    array_push($MarksheetWiseShowTyp,'EXMNAME');
    $ArrInfoDetails=array('SGT','SORD','SRES','SPERC','SCLASS');
    $ArrInfoDetailsVal=array('<b>Grand Total: </b>'.$GrandTot.' ('.$GrandTotTxt.')' ,'<b>Ordinance: </b>'.$Ordinance,'<b>Result:</b>'.$EfResult,'<b>Percentage:</b>'.$Perc,'<b>Total Credit: </b>'.$EfCredits,'<b>EGP : </b>'.$EGP,'<b>CGPA : </b>'.$EfCGPA,'<b>Class :</b>'.$Class);
}
?><br>
<table border="1"  class="table table-bordered" width="100%" style="font-size:10px;border-collapse: collapse;">
    <?
    $D=1;
    foreach($AllPrevArrInfoDetailsVal as $KeyDet =>$InfoDeta)
    {
        if($D=='1'){?><tr><? }
        $D++; $D++;
        ?>
            <td style="padding:5px;" colspan="2"> <? echo $InfoDeta[0]. "  ". $InfoDeta[1]; ?> </td>
        
        <?
        if($D>'6'){ $D=1;?></tr><? }
       
    }
    $D=1;
    foreach($ArrInfoDetails as $KeyDet =>$InfoDeta)
    {
        if(in_array($InfoDeta,$MarksheetWiseShowTyp)) 
        {
            if($D=='1'){?><tr><? }
            $D++;
            ?> <td style="padding:5px;"> <? echo $ArrInfoDetailsVal[$KeyDet]; ?> </td><?
            if($D>'6'){ $D=1;?></tr><? }
        } 
    }
    if(in_array('SGTITEXT',$MarksheetWiseShowTyp)) {?><tr><td colspan="5"><b>Grand Total in Text: </b><? echo $GrandTotTxt;?></td></tr><? }?>
</table><?

if(!empty($MarkSheetAbbr))
{?>
    <table border="1" width="100%" style="font-size:10px;margin-top:10px;font-style: Arial;border-collapse: collapse;" class="table table-bordered">
        <tr>
            <td  style="padding:5px;">  <pre> Abbreviations :- <? echo  $MarkSheetAbbr;?> </pre> </td>
        </tr>
    </table><?
}?> <br>

<table width="100%" border="1" style="font-size:10px;padding:60px!important ;border-collapse: collapse;">
    <?
    if(in_array('SSRNB',$MarksheetWiseShowTyp)){?> <tr> <td> Statement.No : <? echo $ArrEfStateNo[$LastIdOfEfStateNo];?> </td> </tr><? }

    if(in_array('SRDD',$MarksheetWiseShowTyp) or in_array('SRDDN',$MarksheetWiseShowTyp))
    {
        if(in_array('SRDD',$MarksheetWiseShowTyp))
        { 
            $RevalResultDeclDateFormt=$RevalDeclMonth." ".$RevalDeclYear; 
            $ResultDeclDateFormt=$DeclMonth." ".$DeclYear; 
        }
        elseif(in_array('SRDDN',$MarksheetWiseShowTyp))
        {
            $RevalResultDeclDateFormt=$DmyRevalDeclareDt; 
            $ResultDeclDateFormt=$DmyDeclareDt; 
        }?>
        <tr>
            <td> 
                Result Declared : <?
                if(!empty($IsReval))
                { 
                    echo " (RR) ";  echo $RevalResultDeclDateFormt;
                } 
                else 
                {
                    echo $ResultDeclDateFormt;
                }?>
            </td>
        </tr><?
    }
    if(in_array('SPLACE',$MarksheetWiseShowTyp)) {?> <tr>  <td>Place : <? echo PLACE_IN_MARKSHEET;?></td>  </tr><? }

    if($UsrRoleId=='R25'){?><tr>  <td align="left" >Electronically Generated Provisional Mark Sheet</font></td> </tr> <?}?>
    </table>