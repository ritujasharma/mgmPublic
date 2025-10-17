<?   
// Insert three hyphens after index 3
if($EmId == 882){
    array_splice($ArrIsSummVal, 4, 0, array('-', '-', '-')); // 28-03-24 for issue 882
    for ($i = 22; $i <= 24; $i++) {
        $ArrIsSummVal[$i] = '-';
    }
}
include 'StuMarkSheetSubHeader.php';?>
<br>
<div width="100%" style="float: left;">
    <?include('HeaderForLedMrkSheet.php');?>
    <tbody>
       
        <? 

        if($MarksPattern=='2')
        {?>
            <tr>
                <?foreach($MarkStatementDetails  as $SingleEsId => $SingleMarkDetails)
                {
                    foreach($SingleMarkDetails['MarkDetails']  as $Index => $Marks)
                    {?>
                        <td align="<? echo $SingleMarkDetails['MsAlign'][$Index];?>" width="<? echo $SingleMarkDetails['Width'][$Index]."%";?>" height="<? echo $SingleMarkDetails['Height'][$Index]."px";?>">
                            <?php echo $Marks;?>
                        </td><? 
                    }
                }?>
            </tr>
            <?
        }
        else
        {
            $ForHorizontalDesign=array(0);
            foreach($MarkStatementDetails  as $SingleEsId => $SingleMarkDetails)
            {?>
                <tr> <?
                   
                    foreach($SingleMarkDetails['MarkDetails']  as $Index => $Marks)
                    {?>
                        <td align="<? echo $SingleMarkDetails['MsAlign'][$Index];?>" width="<? echo $SingleMarkDetails['Width'][$Index]."%";?>" height="<? echo $SingleMarkDetails['Height'][$Index]."px";?>">
                            <?php echo $Marks;?>
                        </td><? 
                    }?>
                </tr><?
            }
            if(in_array('ST',$ArrAllMsShowType))
            {
                unset($IntFormat);
                $IntFormat=json_decode($ArrCustomAllMsShowType[array_search('ST',$ArrAllMsShowType)],true);
                
                ?>
                <tr  style="font-weight:bold;"><?
                    $CounterForColspan=0;
                    foreach ($ArrIsSummVal as $key => $SummVal) 
                    {
                        if($CounterForColspan==0){ $label="Total";} else{ $label=$SummVal;}
                        ?> <td  align="center" height="20px;"> 
                            <?if($label=='-11')
                            { 
                                echo $ArrMarksType['-11'];
                            }
                            else
                            {
                                if($IntFormat['MarksMode']=='INT' and $label > 0)
                                {
                                    echo intval($label);
                                }
                                else {
                                    echo ($label);
                                }
                                
                            }?> 
                        </td><?
                        $CounterForColspan++;
                    } ?>
                </tr><?
            } 
        }?>
    </tbody>
</table>
</div>
<?
include 'StuMarkSheetFooter.php';