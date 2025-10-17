<!-- <center><h4>Statement of <? echo $StatementLabel; ?> For <?echo $CoName;?></h4></center> -->
<table border="0" width="100%" style="border-collapse: collapse;margin-top:10px;font-size:Arial;font-size:10px;">
    <tbody>
        <tr>
            <td width="15%" ><b>Name of the Candidate :</b></td><td  colspan="1"><?echo $CandidateName ; ?></td>
            <td width="8%" ><b>Mother's Name:</b></td> <td><?echo $Mother;?></td>
            <td align="left" width="5%"><b>Sr.No :</b></td> <td><? echo $ArrEfStateNo[1];?></td>
            <!-- from here -->
            <!-- <td rowspan="3" style="text-align:right; ">
                <img style="vertical-align:top;" src="<? //echo $ProfilePath;?> " width="100px" height="80px" />
            </td> -->
        </tr>
        <tr><?
            $CoMediums=get_val("select CoMediums from Courses where CfCoId='$CfCoId' and EntryStat='1' and CfFcId='$sel_faculty' limit 1 ","CoMediums");
            $ExpMed=explode("|", $CoMediums);?>
            <!-- <td <?echo $ColspanPara; ?>>PRN :</td>
            <td ><?echo " <b>".$RgNo."</b>";?></td> -->
            <td <?echo $ColspanPara; ?> ><b> Program :</b></td>
            <td ><?echo $CoName;?></td>
            <td ></td>
            <td></td> 
            <td <?echo $ColspanPara; ?> align="left"><b>PRN : </b></td>
            <td ><?echo $RgNo;?></td>
            
        </tr>
        <tr>
            <td ><b><?echo "Seat No. :"; ?></b></td>
            <td colspan="5"><?echo $EfRollNo;?></td>
           <!--  <td >College Name :</td> <td><b><?echo $CgName ." (".$CgCode.")";?></b></td>
            <td >Exam Centre :</td><td><b><?echo $CenterName . " (".$CenterCode.")";?></b></td> -->
        </tr> 
    </tbody>
</table><br>
<?
$LabelForCredit="Cr";
unset($TableHead);
$TableHead=array($ArrMsHeadName);
unset($CopyOfArrMsGroupName);
foreach ($ArrMsGroupName as $key => $GpName) 
{
    if($GpName=='NG')
    {
        $CopyOfArrMsGroupName[]=rand();
    }
    else 
    {
        $CopyOfArrMsGroupName[]=$GpName;
    }
}
$CopyOfArrMsGroupName=array_unique($CopyOfArrMsGroupName);
//$Abbrevation="Abbrevation: Gr: Grade, SGPA: Semester Grade Point Average, CGPA: Cumulative Grade Point Average, EGP: Earned Grade Points, E: Exempted, C: Current Appearance, X: Past Performance, N: Not Exempted, UM: Unfair Means, G: By Grace, C: Pass By Condonation, AB: Absent, CA: College Assessment, UA: University Assessment, AM: Assessment Method, Sts: Result Status, Rmk: Remark/s, P: Pass, F: Fail, RR: Result Reserved, X: Past Appearance, T/ATKT: Allowed To Keep Term, M: Performance Cancelled, D: Detained, PNO: Paper Not Opted, EHB: Explicity Hold Back, NP: No Punishment, £: Exemption Claimed and approved, SPH: Special Passing Head ". implode(',',$OrdinanceAbbre)."";
$Abbrevation="<pre style='font-size: 10px; font-weight: normal; font-style: Arial;'>Abbreviations :-  #-0.229,   @ - 0.5042,   @ - 0.5044,   * - 0.5045,   U - UNSUCCESSFUL,  AB - ABSENT,   SGPA - Semester Grade Point Average, G - Grade,   GP -Grade Point,   
C - Credits Earned, -  Not applicable, CG - Total Credits Earned, SGPA = Total Obtained in CG / Total Subject Credits, IA - Internal Assesment, TH - Theory, PR - Practical </pre>";

?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:Arial;font-size:10px;">
    <thead>
	<?
	if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
	{?>
		<tr><?
	
			foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
			{
				$GrpName=$ArrMsGroupName[$key];
				$MsWidth='';
				$MsAlign='';
				$MsWidth=$ArrMsWidth[$key];
				$MsHeight=$ArrMsHeight[$key];
				$MsAlign=$ArrMsAlign[$key];
				
					$colspan=count(array_filter(explode('|',$ArrMsOrder[$key])));
					if($colspan=='1'){  $RowSpanForShowMks='2';}else{ $RowSpanForShowMks='1';} ?>
					<th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><? 
				
			}?>
		</tr>
		<tr><?
            foreach($CopyOfArrMsGroupName as $key => $GrpName1)
            {
               $GrpName=$ArrMsGroupName[$key];
			   $MsWidth='';
                $MsAlign='';
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                $MsWidth=$ArrMsWidth[$key];
                $MsHeight=$ArrMsHeight[$key];
                $MsAlign=$ArrMsAlign[$key];
                if($CountArrMsOrder!='1')
                {
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    { $c++?>
                        <th style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
                    } 
                }
                
            }?>
        </tr>
		
		<?
	}
	else
	{?>
		<tr><?
			
            foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
            {
                $GrpName=$ArrMsGroupName[$key];
                $MsWidth='';
                $MsAlign='';
                $MsWidth=$ArrMsWidth[$key];
                $MsHeight=$ArrMsHeight[$key];
                $MsAlign=$ArrMsAlign[$key];
                if($GrpName=='NG')
                {
                    $colspan=count(array_filter(explode('|',$ArrMsOrder[$key])));
                    if($colspan=='1'){  $RowSpanForShowMks='3';}else{ $RowSpanForShowMks='2';} ?>
                    <th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><? 
                }
                else
                {

                    $ArrCountOfValOccurence=array_count_values($ArrMsGroupName);
                    $colspan= $ArrCountOfValOccurence[$GrpName]*count(array_filter(explode('|',$ArrMsOrder[$key])));?>
                    <th colspan='<?echo $colspan; ?>' style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $GrpName; ?></th><? 
                }
            }?>
        </tr>
        <tr><?
            foreach($ArrMsGroupName as $key => $GrpName)
            {
                if($GrpName!='NG')
                {
                   $RowSpanCondiForShowMks=count(array_filter(explode('|',$ArrMsOrder[$key])));
                   $RowSpanForShowMks='';
                   $MsWidth='';
                   $MsAlign='';
                   $MsWidth=$ArrMsWidth[$key];
                   $MsHeight=$ArrMsHeight[$key];
                   $MsAlign=$ArrMsAlign[$key];
                   if($RowSpanCondiForShowMks=='1'){  $RowSpanForShowMks='2';}?>
                    <th colspan='<?echo $colspan; ?>' rowspan='<?echo $RowSpanForShowMks; ?>' style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? echo $ArrMsHeadName[$key]; ?></th><? 
                }
            }?>
        </tr>
        <tr><?
            foreach($ArrMsGroupName as $key => $GrpName)
            {
                $MsWidth='';
                $MsAlign='';
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                $MsWidth=$ArrMsWidth[$key];
                $MsHeight=$ArrMsHeight[$key];
                $MsAlign=$ArrMsAlign[$key];
                if($CountArrMsOrder!='1')
                {
                    foreach($MsSubHeadArrays as $SingleSubHead)
                    { $c++?>
                        <th style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
                    } 
                }
                
            }?>
        </tr><?
	}
	?>
        
    
    </thead>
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
        $TableHeadValue=array($ArrMsHeadName);
 ?>
    
         
        <tr><?
        foreach($TableHeadValue as $Key=> $headvalue)
        {
            foreach($headvalue as $KeyArrMsHeadName1 => $SingleHeadName)
            {   
                $ShowType=$ArrMsShowType[$KeyArrMsHeadName1];
                
                $MsWidth=$ArrMsWidth[$KeyArrMsHeadName1];
                $MsHeight=$ArrMsHeight[$KeyArrMsHeadName1];
                $MsAlign=$ArrMsAlign[$KeyArrMsHeadName1];
                if($ShowType=='SN'){ $Align="left";}else{ $Align="Center"; }
                $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$KeyArrMsHeadName1]));
                foreach($MsSubHeadArrays as $SingleSubHead)
                { ?>
                    <td align="<? echo $MsAlign;?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? 
                    $MarksPassFailStat='';
                    $MarksPassFailStat=$FinalPassFail[$Counts];
                    $Marks=$Arr[$Counts++]; 

                    if($Marks < 0 )
                    {
                        echo "AB";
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
        </tr>
          
        
        <?
    } 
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
    }
?>
    <tr  style="font-weight:bold;"><?
           $CounterForColspan=0;
           foreach ($ArrIsSummVal as $key => $SummVal) 
            {
                if($CounterForColspan==0){ $label="Total";} else{ $label=$SummVal;}
               ?> <td  align="center" height="20px;"> <?echo $label;?> </td><?
               $CounterForColspan++;
            }
            ?>
        </tr>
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
    $EfResult='Successful';
   

    if(!in_array($ArrOfOrdinance[1],$ArrEfRuleRem))
    { 
        $ApplyOrdinanceName='|'.$ArrOfOrdinance[1].'|';
        if(SHOW_MARKS_MODE=='INTEGER')
        {
            $EfGraceMarks=intval($EfGraceMarks);
        }
        if(in_array($ApplyOrdinanceName,$ArrOrdinanceCode))
        {
            $IndexOrdinance=array_search($ApplyOrdinanceName,$ArrOrdinanceCode);
            $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
            $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
            $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .intval($EfGraceMarks)." mark/s)";
        }
    }
    $SgpaString=$EfSGPI;
    $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark . "<sup>".$ordinanceSignForOR2."</sup>";
    $GrandTotTxt=  ucwords(strtolower(numberToWords($EfObtMarks))) ;
    $Perc=round(($EfObtMarks*100) / $EfMaxMark,2)."%";
    $EGP=array_sum($ArrObtCG);
    $Result="".$EfResult." / ". $EfGrdPts ." Grade";
} 
elseif($EfResult=='F')
{ 
    $EfResult='Unsuccessful'; 
    $GrandTot="--";$Perc='--';
    $SgpaString='-'; 
    $EGP='-';  $Result="".$EfResult;

}
if($CoMarkList=='2')
{?>
    <table border="1" width="100%" style="border-collapse: collapse;font-size:10px;margin-top:10px;">
        <tr>
            <td style="padding:5px;"><b><? echo $EmName;?></b></td>
            <!-- <td width="15%"><b>Total Credits: </b><? echo $EmMaxCr;?></td> -->
            <!-- <td width="15%"><b>EGP: </b><? echo $EGP;?></td> -->
            <td width="15%"><b>SGPA: </b><? echo $SgpaString;?></td>
            <!-- <td width="15%"><b>Result: </b><? echo $EfResult. " ".$StatusString;?></td> --><? 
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
                    $ObtWithGrace=($EfObtMarks-$EfGraceMarks)."+".intval($EfGraceMarks); 
                    $ObtWithGracesum= ($EfObtMarks-$EfGraceMarks) + $EfGraceMarks;
                }
            } 
            else
            {
                $ObtWithGrace=$EfObtMarks;
                $ObtWithGracesum=$EfObtMarks;
            }
            $GrandTot="  ".$ObtWithGrace." / ".$EfMaxMark ;?>
            <td width="15%"><b>Grand Total: </b><? echo $GrandTot;?></td>
            <td><b>Ordinance: </b><? echo $Ordinance;?></td>
            <td> <b>Result:</b> <? echo $Result; ?></td>
        </tr>
       <!--  <tr>
            <td colspan="<? echo $colspan;?>"><b>Grand Total In Text :</b> <?//echo ucwords(strtolower(numberToWords($ObtWithGrace)));?></td>
        </tr> -->
        
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;font-size:10px;margin-top:10px;">
        <tr>
            <td colspan="<? echo $colspan;?>" style="padding:5px;"><span style="font-size:10px;"><? echo  $Abbrevation;?></span></td>
        </tr>
    </table>
    <br><br>
   
    <table width="100%" border="0">
        <tr>
            <td  > <font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Result Declared : <? echo $DeclMonth." ".$DeclYear;?></font></td>
            <!-- <td align="center" width="18%"> <font style="margin-top: 0px;margin-bottom: 0px; font-size:10px; padding: 25%;"><span align="center">Director,</span> </font></td> -->
        </tr>
        <!-- <tr>
            <td align="right"> <font style="margin-top: 0px;margin-bottom: 0px; font-size:10px; padding: 25%;"> Board Of Examination and Evaluation </font></td>
        </tr> -->
        <? if($UsrRoleId=='R25' or $UsrRoleId=='')
        {?>
            <tr>
                <td colspan="2" align="left"><font style="margin-top: 0px;margin-bottom: 0px;font-size:9px; <? echo $StyleForElecGen;?>">Electronically Generated Provisional Mark Sheet</font></td>
            </tr> <?
        }
        ?>
       
        <!-- <tr>
            <td > <font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Statement.No : <? echo $ArrEfStateNo[1];?></font></td>
            <td align="right"> <font style="margin-top: 0px;margin-bottom: 0px; font-size:10px; padding: 50%;"><!-- Controller of Examination -</font></td>
        </tr>
        <tr>
            <td><font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;"> Date : <? echo date("d-m-Y", strtotime($DeclDate));?></font></td>
        </tr>
        <tr>
            <td><font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Place : <? echo PLACE_IN_MARKSHEET;?></font></td>
        </tr> -->
    </table> <?

}
else
{?>
    <table border="1"  class="table table-bordered" width="100%" style="border-collapse: collapse;font-size:10px;">
        <tr>
            <td> <b>Grand Total:</b> <? echo $GrandTot ." (" .$GrandTotTxt. ")"; ?> </td>
            <td  > <?echo "<b>Ordinance:</b> ".$Ordinance."";?></td>
            <td> <b>Result:</b> <? echo "  ".$EfResult; ?></td>
            <td> <b>Percentage:</b> <? echo $Perc;?></td>  
        </tr>  
        <tr>
            <td colspan="4"><span style="font-size:10px;">Abbreviations Used: <? echo  $Abbrevation;?></span></td>
        </tr>  
    </table>
    <br><br>
    <table width="100%">
        <tr>
            <td > <font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Statement.No : <? echo $ArrEfStateNo[1];?></font></td>
            <td align="right"> <font style="margin-top: 0px;margin-bottom: 0px; font-size:10px; padding: 50%;"><!-- Controller of Examination --></font></td>
        </tr>
        <tr>
            <td><font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;"> Date : <? echo $month." ".$year;?></font></td>
        </tr>
        <tr>
            <td><font style="text-align:left;margin-top: 0px;margin-bottom: 0px;font-size:10px;">Place : <? echo PLACE_IN_MARKSHEET;?></font></td>
        </tr>
    </table><?

}
?>




