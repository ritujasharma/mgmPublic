<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
    <tr>
        <th style="text-align:center;" rowspan="2">Paper Code</th>
        <th style="text-align:left;" rowspan="2">Paper Name</th>
        <th style="text-align:center;" rowspan="2">AM</th>
        <th style="text-align:center;" rowspan="2" width="5%">Subject Credit</th><?
        foreach($ArrMsHeadName as $SingleHeadName)
        { ?>
            <th colspan='3'><? echo $SingleHeadName; ?></th> <?
        }?> 
        <th style="text-align:center;" rowspan="2" width="6%" >Credit Earned (C)</th>
        <th style="text-align:center;" rowspan="2">Grade</th>
        <th style="text-align:center;" rowspan="2" width="5%">Grade Points (G)</th><? 
        if(SHOW_C_MULTIPLY_G=='1')
        {
            if(PARAM_CONFIG_MODE=='KKSU')
            {   
                $CGLabel="EGP";
            }
            else{
                $CGLabel="CG=C*G";
            }
            ?>
            <th style="text-align:center;" rowspan="2"><? echo $CGLabel;?></th><? 
        }?>
    </tr>
    <tr> <?$c=0;
        foreach($ArrMsHeadName as $SingleHeadName)
        {
            foreach($SubHeadArrays as $SingleSubHead)
            { $c++?>
                <th><? echo $SingleSubHead; ?></th><?
            }
        }?>
    </tr>

</thead>
<tbody>
<?$Counts=0; 
$QueryExamSub="select EsId,EsCredit,EsCode from ExamSub where EsEmId='$EfEmId' ";
$ResQueryExamSub=fexecute($QueryExamSub); unset($ArrExamSubEsId); unset($ArrExamSubEsCredit);
while($GetExamSub=farray_fetch($ResQueryExamSub))
{
    $ArrExamSubEsId[]=$GetExamSub['EsId'];
    $ArrExamSubEsCredit[]=$GetExamSub['EsCredit'];
}

foreach($ArrEsName as $SingleIndex => $SingleEsName)
{
    unset($MarksId);
    $EsId=$ArrOfStudEsId[$SingleIndex];
    $EsCode=$ArrExamSubEsCode[$SingleIndex];
    $SubCredit='';
    if(!empty($EsId))
    {
        $SubCredit=$ArrExamSubEsCredit[array_search($EsId,$ArrExamSubEsId)];
    }
    $SqlMarks="select MarksId, ObtCG, GradePoints, GradeName, GradeDesc from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$EfRgId' and ChildEsId='|$EsId|' and EntryFlag='E' order by MarksId desc limit 1";
    $ResMarks=fexecute($SqlMarks);
    $GetMarks=farray_fetch($ResMarks);
    extract($GetMarks);
    if($MarksId!='')
    {
        $ArrCredEarned[]=$CredEarned=$ObtCG / $GradePoints;
        $ArrGradePoints[]=$GradePoints;
        $ArrObtCG[]=$ObtCG;
    }
    elseif($MarksId=='')
    {
        $CredEarned='NE <sup>*</sup>';
        $GradeName='NE <sup>*</sup>';
        $GradePoints='NE <sup>*</sup>';
        $ObtCG='NE <sup>*</sup>';
    }
    $ExThQ=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1' and EsThPr='EX' limit 1","EsId");
  	$GetEsThPr=get_val("select EsThPr from ExamSub where EsParent='$ExThQ' and EsType='H' and EntryStat='1' limit 1","EsThPr");
  	if($GetEsThPr=='TH'){$GetEsThPr='Th';}elseif ($GetEsThPr=='PR') {$GetEsThPr='Pr'; } ?>
    <tr>
        <td style="text-align:center;"><? echo $EsCode; ?></td>
        <td style="text-align:left;"><? echo $SingleEsName; ?></td>
        <td style="text-align:center;"><? echo $GetEsThPr; ?></td>
        <td style="text-align:center;"><?if(empty($SubCredit)){ echo "0";}else{echo $SubCredit; }?></td><?
        foreach($ArrMsHeadCode as $SingleHeadCode)
        {
            foreach($SubHeadArrays as $SingleSubHead)
            { ?>
                <th><?
                    $Marks=$FinalMarks[$Counts++]; 
                    if($Marks <'0' or $Marks=='')
                    {
                        echo "AB";
                    }
                    else
                    {
                        echo $Marks;
                    }?>
                </th> <?
            }
        }?>
            
        <td style="text-align:center;"><?if(empty($CredEarned)){ echo "0";}else{echo $CredEarned; }?></td>
        <td style="text-align:center;"><? echo $GradeName; ?></td>
        <td style="text-align:center;"><? if(empty($GradePoints)){ echo "0";}else{echo $GradePoints; } ?></td>
        <? if(SHOW_C_MULTIPLY_G=='1'){?> <td style="text-align:center;"><?if(empty($ObtCG)){ echo "0";}else{echo $ObtCG; }?></td><?}?>
    </tr><?
}?>
</tbody>
</table><br>
<? $ordinanceSignForOR2='';
$OrdinanceName='';
$Ordinance="--";
$SgpaString='';
$StatusString='';
if($EfResult=='P')
{ 
    $EfResult='PASS';
    if(!in_array($EfRuleRem,$ArrEfRuleRem))
    {
        $IndexOrdinance=array_search($EfRuleRem,$ArrOrdinanceCode);
        $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
        $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
        $Ordinance=$ordinanceSignForOR2." ". $OrdinanceName. "(" .$EfGraceMarks." mark/s)";
    }
    
    if(PARAM_CONFIG_MODE=="HBSU")
    {
        $SgpaString=array_sum($ArrObtCG)." / ".array_sum($ArrCredEarned)." = ".$EfSGPI;
        $StatusString=" / " .$EfGrdPts;
    }
    else
    {
        $SgpaString=$EfSGPI;
    }

} 
elseif($EfResult=='F')
{ 
    $EfResult='FAIL';
}
$colspan=6;
?>
<table border="1" width="100%" style="border-collapse: collapse;font-size:10px;">
    <tr>
        <td><b><? echo $EmName;?></b></td>
        <td width="15%"><b>Credit Earned: <? echo array_sum($ArrCredEarned);?></b></td>
        <td width="15%"><b>EGP: <? echo array_sum($ArrObtCG);?></b></td>
        <td width="15%"><b>SGPA: <? echo $SgpaString;?></b></td>
        <td width="15%"><b>Status: <? echo $EfResult. " ".$StatusString;?></b></td>
        <? $ArrShowGrandTot=array('KKSU','HBSU');
        $PARAM_CONFIG_MODE=PARAM_CONFIG_MODE;
        if(in_array($PARAM_CONFIG_MODE,$ArrShowGrandTot))
        {  
            $colspan=7;
           if($EfGraceMarks > 0)
           {  
               $ObtWithGrace=($EfObtMarks-$EfGraceMarks)."+".$EfGraceMarks; 
            } 
            else
            {
                $ObtWithGrace=$EfObtMarks;
            }
           $GrandTot="  ".$ObtWithGrace." / ".$EfMaxMark ;?>
            <td width="15%"><b>Grand Total: <? echo $GrandTot;?></b></td><?
        }?>
        <td><b>Ordinance: <? echo $Ordinance;?></b></td>
    </tr>
    <tr>
        <td colspan="<? echo $colspan;?>"><span style="font-size:10px;">Abbreviations Used: CA:College Assessment,UA:University Assessment,D:Descriptive,IA:Internal Assessment,Or:Oral,Pr:Practical,PS:Project,Seminar,Th:Theory,TW:Term Work,Vi:Viva,Cr:Credit,AM:Assessment Method,AB: Absent Abbreviation,<? echo implode(',',$OrdinanceAbbre); ?></span></td>
    </tr>
</table>

<?if(PARAM_CONFIG_MODE=="HBSU")
{?>
    <table width="100%" style="border-collapse: collapse;font-size:10px; margin-top:100px;font-weight:bold">
    <tr>
        <td align="center"> Date : <? echo $DeclDate;?> </td>
        <td align="center"> Checked By  </td>
        <td align="center"> ChairPerson (Result Committee) </td>
        <td align="center"> Principal </td>
    </tr>
    </table><?
}?>