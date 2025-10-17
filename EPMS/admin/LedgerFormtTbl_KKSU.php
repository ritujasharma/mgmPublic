<table border="0" width="100%" style="border-collapse: collapse;margin-top:10px;font-size:Arial;font-size:10px;">
    <tbody>
        <?if(in_array($RgNo,$ArrRevalRgNo))
        {?>
            <tr>
                <td colspan="4" align="center"><h4><b>Revaluated</b></h4></td>
            </tr><?

        }?>
        <tr>
			<td ><b><?echo "Seat No. :"; echo $EfRollNo; ?></b></td>
			<td <?echo $ColspanPara; ?> align="left"><b>PRN : <?echo $PROV_PRN_IDENTIFIER.$RgNo;?></b></td>
			<td align="left" ><b>Sr.No :  <? echo $ArrEfStateNo[$LastIdOfEfStateNo];?></b></td>
			<td ><b><?echo "College Code :"; echo $ArrClgMasterCode[$EfCgId]; ?></b></td>   
		</tr>
		<tr>
			<td colspan="2" ><b>Name of the Candidate : <?echo $CandidateName ; echo "( M/N : ".$Mother .")";?></b></td>
			<td colspan="2" ><b>College Name : <?echo $ArrClgMasterName[$EfCgId] ; ?></b></td>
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

                <tr><?
                    foreach($TableHeadValue as $Key=> $headvalue)
                    {
                        foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
                        {   
                            $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                            
                            $MsWidth=$ArrMsWidth[$KeyArrMsHeadName1];
                            $MsHeight=$ArrMsHeight[$KeyArrMsHeadName1];
                            $MsAlign=$ArrMsAlign[$KeyArrMsHeadName1];
                            //if($ShowType=='SN'){ $Align="left";}else{ $Align="Center"; }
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
            $Arr=array('SC','M','CG');
            $Val=array($EfCredits,$EfObtMarks,$EfGP_CR);

            unset($ArrIsSummation);
            $Csummation=0;$CsummationToStop=0;
            if(in_array('ST',$ArrAllMsShowType))
            {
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
                        ?> <td  align="center" height="20px;"> <?echo $label;?> </td><?
                        $CounterForColspan++;
                    } ?>
                </tr><?
            }?>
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

    if($EfResult=='P')
    { 
        $EfResult='PASS';
        $EfResultMsg="PASS";
        if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
        { 
            $ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
            if(SHOW_MARKS_MODE=='INTEGER')
            {
                $EfGraceMarks=intval($EfGraceMarks);
            }
            $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
            $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
            $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
            $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .intval($EfGraceMarks)." mark/s)";
        }
        $SgpaString=$EfSGPI;
        $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark . "<sup>".$ordinanceSignForOR2."</sup>";
        $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
        $Perc=round(($EfObtMarks*100) / $EfMaxMark,2)."%";
        $EGP=array_sum($ArrObtCG);
        //$Result="".$EfResult." / ". $EfGrdPts ." Grade";
        $Result="".$EfResult;$FinalGrade='';
        $FinalGrade=$EfGrdPts ." Grade";
    } 
    elseif($EfResult=='F')
    { 
        $EfResult='FAIL';
        $FinalGrade='';
		$EfResultMsg="FAIL";		
		if($GetAtKtId!='' and $EfResult!='P')
		{
			$ConditionResult=eval('return ' . $EfFailEsCount . $ExmValOperator . $CondValue . ';');
			if($ConditionResult=='1')
			{
				$EfResultMsg="Failed ATKT";
			}
		}
		if($EfRemark>0)
		{
			$EfResultMsg="Absent";
		}
		
        $GrandTot="--";$Perc='--';
        $SgpaString='-'; 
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
        ?>
        <table border="1" width="100%" style="border-collapse: collapse;font-size:10px;margin-top:10px;">
            <tr>
                <td style="padding:5px;"><b><? echo $EmName;?></b></td>
                <td style="padding:5px;"><b>Total Credit :<? echo $EfCredits;?></b></td>
                <td style="padding:5px;"><b>EGP :<? echo $EfGP_CR;?></b></td>
				<? 

                if(in_array('SSGPA',$MarksheetWiseShowTyp))
                {?>
                    <td width="15%"><b>SGPA: </b><?echo $SgpaString;?></td><?
                }
               ?>
                <td> <b>Status:</b> <? echo $EfResultMsg; ?></td>
                <td> <b>Final Grade:</b> <? echo $FinalGrade; ?></td>
                <?
               
                
                ?> 
            </tr>
			<tr><?
				if(in_array('SGT',$MarksheetWiseShowTyp))
                {?>
                    <td  colspan="2"><b>Grand Total: </b><? echo $GrandTot ." (". $GrandTotTxt." )";?></td><?
                }?>
				 <td> <b>Percentage:</b> <? echo $Perc;?></td><?
                if(in_array('SORD',$MarksheetWiseShowTyp))
                {?>
                    <td><b>Ordinance: </b><? echo $Ordinance;?></td><?
                }

                if(in_array('SRES',$MarksheetWiseShowTyp))
                {?>
                    <td colspan="2"> <b>Result:</b> <? echo $Result; ?></td><?
                }?>
			</tr>
        </table><?
    }
    else
    {?>
        <table border="1"   style="border-collapse: collapse;font-size:10px;">
            <tr><?
                if(in_array('SGT',$MarksheetWiseShowTyp))
                {?>
                   <td colspan="2"> <b>Grand Total:</b> <? echo $GrandTot ." (" .$GrandTotTxt. ")"; ?> </td><?
                }
                
                if(in_array('SORD',$MarksheetWiseShowTyp))
                {?>
                    <td > <?echo "<b>Ordinance:</b> ".$Ordinance."";?></td><?
                }

                if(in_array('SRES',$MarksheetWiseShowTyp))
                {?>
                    <td> <b>Result:</b> <? echo "  ".$EfResult; ?></td><?
                }

                if(in_array('SPERC',$MarksheetWiseShowTyp))
                {?>
                    <td> <b>Percentage:</b> <? echo $Perc;?></td>  <?
                }?>
            </tr> <?

            if(!empty($MarkSheetAbbr))
            { ?>
                <tr>
                    <td colspan="4">
                        <span style="font-size:10px;">
                            <pre style='font-size: 10px; font-weight: normal; font-style: Arial;'> Abbreviations :- <? echo  $MarkSheetAbbr;?>
                            </pre>
                        </span>
                    </td>
                </tr> <?
            }?> 
        </table><br><br>

        <table width="100%">
            <tr><?
            
                if(in_array('SSRN',$MarksheetWiseShowTyp))
                {?>
                    <td > 
                        <font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">
                            Statement.No : <? echo $ArrEfStateNo[$LastIdOfEfStateNo];?>
                        </font>
                    </td><?
                }?>
                <td align="right"> <font style="margin-top: 0px;margin-bottom: 0px; font-size:10px; padding: 50%;"></font></td>
            </tr><?

            if(in_array('SRDD',$MarksheetWiseShowTyp))
            {?>
                <tr>
                    <td>
                        <font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;"> Date : <?
                            if(!empty($IsReval))
                            { 
                                echo " (RR) ";  echo $RevalDeclMonth." ".$RevalDeclYear;
                            } 
                            else 
                            {
                                //echo $DeclMonth." ".$DeclYear;
                                echo $month." ".$year;
                            }?>
                        </font>
                    </td>
                </tr><?
            }
            if(in_array('SPLACE',$MarksheetWiseShowTyp))
            {?>
                <tr>
                    <td><font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Place : <? echo PLACE_IN_MARKSHEET;?></font></td>
                </tr><?
            }
            ?>
        </table><?
    }?>