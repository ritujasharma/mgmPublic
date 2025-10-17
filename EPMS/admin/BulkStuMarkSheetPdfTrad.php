
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th rowspan='2'>Heads of Passing</th> <?
            foreach($ArrMsHeadName as $SingleHeadName)
            {?>
                <th colspan='3'><? echo $SingleHeadName; ?></th><?
            }?>
        </tr>
        <tr><?
            foreach($ArrMsHeadName as $SingleHeadName)
            {
                foreach($SubHeadArrays as $SingleSubHead)
                {?>
                    <th><? echo $SingleSubHead; ?></th><?
                }
            } ?>
        </tr>
    </thead>
    <tbody><?
            $Counts=0;
            foreach($ArrEsName as $SingleEsName)
            {?>
                <tr> <th style="text-align:left;"><? echo $SingleEsName; ?></th> </tr> <?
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
                            else{
                                echo $Marks;
                            }?>
                        </th> <?
                    }
                }
            } ?>
    </tbody>
</table><?
//if($EfRuleRem !='0')
//$ArrEfRuleRem=array('','0');
$OrdinanceName='';
if(!in_array($EfRuleRem,$ArrEfRuleRem))
{
    $IndexOrdinance=array_search($EfRuleRem,$ArrOrdinanceCode); 
    $OrdinanceName= $ArrOrdinanceName[$IndexOrdinance];
}

if(count($ArrNoGrace)==count($ArrAllGraceMarks) and $EfRuleRem=='|OR2|')
{
    $ordinanceSignForOR2= $ArrOrdinanceSymbol[$IndexOrdinance];
}

if($EfResult=='P')
{ 
    $EfResult='PASS'; 
    $GrandTot="  ".$EfObtMarks." / ".$EfMaxMark . "<sup>".$ordinanceSignForOR2."";
    $Perc=round(($EfObtMarks*100) / $EfMaxMark,2)."%";
} 
elseif($EfResult=='F')
{ 
    $EfResult='FAIL'; $GrandTot="--";$Perc='--';
}
?>
<table border="0"  width="100%" style="border-collapse: collapse;font-size:8px;">
    <tr>
        <td style="border-left:1px solid #000;" width="82%"> <b>Grand Total:</b> <? echo $GrandTot; ?>
        </td>
        <td align="left" style="border-right:1px solid #000;"> <?echo "<b>Ordinance:</b> ".$OrdinanceName."";?></td>
    </tr>
    <tr>
        <td style="border-left:1px solid #000;"> <b>Result:</b> <? echo "  ".$EfResult; ?></td>
        <td align="left" style="border-right:1px solid #000;" > <b>Percentage:</b> <? echo $Perc;?></td>  
    </tr>
</table>
<table border="1" width="100%" style="border-collapse: collapse;font-size:8px;">
            <tr>
                <td colspan="2"><span style="font-size:10px;">Abbreviations Used: CA:College Assessment,UA:University Assessment,D:Descriptive,IA:Internal Assessment,Or:Oral,Pr:Practical,PS:Project,Seminar,Th:Theory,TW:Term Work,Vi:Viva,Cr:Credit,AM:Assessment Method ,<? echo implode(',',$OrdinanceAbbre); ?></span></td>
            </tr>
</table>

<? 
$DeclareDt=get_val("select DeclDate  from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$EfEmId' and WrkFlwId='7' order by Id desc limit 1","DeclDate");
$DmyDeclareDt = date("d-m-Y", strtotime($DeclareDt));
?>
<table border="0" width="100%" style="margin-top: 2%;">
    <tr>
        <td  width="25%" style="font-size: 12px;" >Date : <? echo $DmyDeclareDt; ?> </td>
        <? if(PARAM_CONFIG_MODE!='MUHS')
        {?>
            <td width="50%" style="font-size: 12px;">(Subject to correction, if any)</td><?
        }?>
        <td align="center" width="20%"  style="font-size: 13px;"><b>Controller of Examination</b></td> 
    </tr>
  <!--   <tr>
        <td width="5%"></td>
        <td width="5%"></td>
        <td width="5%"></td>
        <td width="5%"></td>
        <td width="5%"></td>
        <td width="10%"></td>
        <td width="25%" style="font-size: 12px;">(Subject to correction, if any)</td>
        <td width="10%"></td>
        <td width="10%"></td>
        <td width="20%" style="font-size: 13px;"><b>Controller of Examination</b></td>
    </tr> -->
</table>



