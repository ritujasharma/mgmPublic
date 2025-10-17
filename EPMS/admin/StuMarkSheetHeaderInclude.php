
<?php

  
        if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
        {
            if ($DoNotShowSubHead == 1) 
            {
                ?>
                <tr>
                    <?php
                    foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
                    {
                        $GrpName=$ArrMsGroupName[$key];
                        $PprFlag=$PaperLevlMarks[$key];
                        $HeadCode=$ArrMsHeadCode[$key];
                        $MsWidth='';
                        $MsAlign='';
                        $MsWidth=$ArrMsWidth[$key];
                        $MsHeight=$ArrMsHeight[$key];
                        $MsAlign=$ArrMsAlign[$key];
                        
                        $colspan=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        if($colspan=='1' and count(array_unique($ArrMsOrder))=='1')
                        {  
                            $RowSpanForShowMks='1';
                        }elseif($colspan=='1')
                        {  
                            $RowSpanForShowMks='2';
                        }
                        else
                        { 
                            $RowSpanForShowMks='1';
                        }
                        if($PprFlag=='false' and in_array('true',$PaperLevlMarks) ){ $RowSpanForShowMks=$RowSpanForShowMks+1;} 
                        if($PprFlag=='true'){ $colspan=$colspan*$TotalNoOfPapers[$HeadCode];} 
                        ?>
                        <th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><? 
                    }
                    ?>
    	        </tr>
                <?php            
            }
            if(in_array('true',$PaperLevlMarks))
            {
                ?>
                <tr>
                <?php
                    //pper level
                    foreach($ArrMsGroupName as $key => $GrpName)
                    {
                        $PprFlag=$PaperLevlMarks[$key]; 
                        $HeadCode=$ArrMsHeadCode[$key];
                        $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        if($PprFlag=='true')
                        {
                            for($i=1;$i<=$TotalNoOfPapers[$HeadCode];$i++)
                            {
                                ?> <td colspan="<?echo $CountArrMsOrder; ?>" align="center"> <? echo $PaperEsName[$HeadCode."_".$i];?></td><?  
                            }
                        }
                    }
                ?>
                </tr>
                <?php
            }
           
            if(count(array_unique($ArrMsOrder))!='1')
            { 
                ?>
                <tr>
                    <?php
                    foreach($CopyOfArrMsGroupName as $key => $GrpName1)
                    {
                        $GrpName=$ArrMsGroupName[$key];
                        $PprFlag=$PaperLevlMarks[$key];
                        $HeadCode=$ArrMsHeadCode[$key];
                        $MsAlign=$MsWidth='';
                        
                        $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                        $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        $MsWidth=$ArrMsWidth[$key];
                        $MsHeight=$ArrMsHeight[$key];
                        $MsAlign=$ArrMsAlign[$key];
                        if($CountArrMsOrder!='1')
                        {
                            if($PprFlag=='true')
                            {
                                $PprLoop=$TotalNoOfPapers[$HeadCode];
                            }
                            else 
                            {
                                $PprLoop=1; 
                            }
                            for($i=1;$i<=$PprLoop;$i++)
                            {
                                foreach($MsSubHeadArrays as $SingleSubHead)
                                { $c++?>
                                    <th style="text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
                                } 
                            }
                        }
                    }?>
                </tr>
                <?
            }
        }
        else
        {
            ?>
            <tr>
                <?
                foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
                {
                    $GrpName=$ArrMsGroupName[$key];
                    $PprFlag=$PaperLevlMarks[$key];
                    $HeadCode=$ArrMsHeadCode[$key];
                    $MsAlign=$MsWidth='';
                    $MsWidth=$ArrMsWidth[$key];
                    $MsHeight=$ArrMsHeight[$key];
                    $MsAlign=$ArrMsAlign[$key];
                    if($GrpName=='NG')
                    {
                        $colspan=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        if($colspan=='1' and count(array_unique($ArrMsOrder))=='1')
                        {  
                            $RowSpanForShowMks='2';
                        }
                        elseif($colspan=='1')
                        {
                            $RowSpanForShowMks='3';
                        }
                        else
                        { 
                            $RowSpanForShowMks='2';
                        } 
                        if($PprFlag=='false' and in_array('true',$PaperLevlMarks)){ $RowSpanForShowMks=$RowSpanForShowMks+1;} 
                        if($PprFlag=='true'){ $colspan=$colspan*$TotalNoOfPapers[$HeadCode];} ?>
                        <th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><? 
                    }
                    else
                    {
                        unset($GrpWiseMInMaxCount);
                        foreach($ArrMsGroupName as $index2=> $MsGrp)
                        {
                            if($MsGrp!='NG' and $MsGrp==$GrpName){ $GrpWiseMInMaxCount[]=count(array_filter(explode('|',$ArrMsOrder[$index2]))); }
                        }
                        //$ArrCountOfValOccurence=array_count_values($ArrMsGroupName);
                        //$colspan= $ArrCountOfValOccurence[$GrpName]*count(array_filter(explode('|',$ArrMsOrder[$key])));
                        $colspan= array_sum($GrpWiseMInMaxCount); ?>
                        <th colspan='<?echo $colspan; ?>' style="text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $GrpName; ?></th><? 
                    }
                }?>
            </tr>
            <tr><?
                foreach($ArrMsGroupName as $key => $GrpName)
                { 
                    if($GrpName!='NG')
                    {
                        $PprFlag=$PaperLevlMarks[$key];
                        $HeadCode=$ArrMsHeadCode[$key];
                        $RowSpanCondiForShowMks=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        $RowSpanForShowMks=$MsWidth=$MsAlign='';
                        $MsWidth=$ArrMsWidth[$key];
                        $MsHeight=$ArrMsHeight[$key];
                        $MsAlign=$ArrMsAlign[$key];
                        $colspan='';
                        if(count(array_unique($ArrMsOrder))=='1' and $RowSpanCondiForShowMks=='1')
                        {
                            $RowSpanForShowMks='1';
                        }
                        elseif(count(array_unique($ArrMsOrder))!='1' and $RowSpanCondiForShowMks!='1')
                        {
                            $RowSpanForShowMks='1';
                            $colspan=$RowSpanCondiForShowMks;
                        }
                        elseif($RowSpanCondiForShowMks=='1')
                        { 
                            $RowSpanForShowMks='2';
                        }
                        if($PprFlag=='false' and in_array('true',$PaperLevlMarks) ){ $RowSpanForShowMks=$RowSpanForShowMks+1;} 
                        if($PprFlag=='true'){ $colspan=$colspan*$TotalNoOfPapers[$HeadCode];}?>
                        <th colspan='<?echo $colspan; ?>' rowspan='<?echo $RowSpanForShowMks; ?>' style="text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? echo $ArrMsHeadName[$key]; ?></th><? 
                    }
                }?>
            </tr><?php
            if(in_array('true',$PaperLevlMarks))
            {?>
                <tr><?//pper level
                    foreach($ArrMsGroupName as $key => $GrpName)
                    {
                        $PprFlag=$PaperLevlMarks[$key]; 
                        $HeadCode=$ArrMsHeadCode[$key];
                        $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        if($PprFlag=='true')
                        {
                            for($i=1;$i<=$TotalNoOfPapers[$HeadCode];$i++)
                            {
                                ?> <td colspan="<?echo $CountArrMsOrder; ?>" align="center"> <? echo $PaperEsName[$HeadCode."_".$i];?></td><?  
                            }
                        }
                    }?>
                </tr><?
            }
           
            if(count(array_unique($ArrMsOrder))!='1')
            { ?>
                <tr><?
                    foreach($ArrMsGroupName as $key => $GrpName)
                    {
                        $MsWidth='';
                        $MsAlign='';
                        $PprFlag=$PaperLevlMarks[$key];
                        $HeadCode=$ArrMsHeadCode[$key];
                        $PprLoop='';
                        if($PprFlag=='true')
                        {
                            $PprLoop=$TotalNoOfPapers[$HeadCode];
                        }
                        else 
                        {
                            $PprLoop=1;
                        }
                      
                        $MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
                        $CountArrMsOrder=count(array_filter(explode('|',$ArrMsOrder[$key])));
                        $MsWidth=$ArrMsWidth[$key];
                        $MsHeight=$ArrMsHeight[$key];
                        $MsAlign=$ArrMsAlign[$key];
                        if($CountArrMsOrder!='1')
                        {
                            for($i=1;$i<=$PprLoop;$i++)
                            {
                                foreach($MsSubHeadArrays as $SingleSubHead)
                                { $c++?>
                                    <th style="text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
                                }  
                            }
                        }
                        
                    }?>
                </tr>
            <?
            }  
        }            
        ?>