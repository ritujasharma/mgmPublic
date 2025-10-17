<?
unset($TableHead);
$TableHead=array($ArrMsHeadName);
unset($CopyOfArrMsGroupName);
unset($ArrMsGroupNameNew);
foreach($ArrMsGroupName as $key => $value)
{
  if($value=='G')
  {
        $ArrMsGroupNameNew[]='NG';
  }
  else{
    $ArrMsGroupNameNew[]=$value;
  }
}
$ArrMsGroupName=$ArrMsGroupNameNew;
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
    unset($PaperLevlMarks);
    foreach($ArrMsHeadCode as $HeadCode)
    {
        $ArrForNonPaperEntry=explode("|",$HeadCode);
        $ArrOfCombination=explode("-",$HeadCode);
        if(sizeof($ArrOfCombination)=='3' and sizeof($ArrForNonPaperEntry)=='1')
        {
            $PaperLevlMarks[]='true';
        }else
        {
            $PaperLevlMarks[]='false';
        }
    }
    
$CopyOfArrMsGroupName=array_unique($CopyOfArrMsGroupName);

?>
<table border="1" style="border-collapse: collapse;font-style:Arial;" class="MarksContentTbl" width="100%">
        <thead>
                <? echo "<br>CopyOfArrMsGroupName";print_r($CopyOfArrMsGroupName);
                echo "<br>ArrMsHeadName";print_r($ArrMsHeadName);
                echo "<br>ArrMsGroupName";print_r($ArrMsGroupName);
          
                    echo "<tr> ";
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
                             echo $Colspan=sizeof($ArrMsHeadName)*sizeof($ArrOfMEsId);
                            unset($GrpWiseMInMaxCount);
                            foreach($ArrMsGroupName as $index2=> $MsGrp)
                            {
                                if($MsGrp!='NG' and $MsGrp==$GrpName){ $GrpWiseMInMaxCount[]=count(array_filter(explode('|',$ArrMsOrder[$index2]))); }
                            }
                           // $colspan= array_sum($GrpWiseMInMaxCount); 
                          // echo $Colspan=sizeof($ArrMsHeadName)*sizeof($ArrOfMEsId);?>
                            <th colspan='<?echo $colspan; ?>' style="text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $GrpName; ?></th><? 
                        }
                    } echo "</tr> ";?>
                
                <?
                echo "<tr> ";
                foreach($ArrOfMEsId as $EsId)
                {
                    
              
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
                            if($PprFlag=='true'){ $colspan=$colspan*$TotalNoOfPapers[$HeadCode];}
                           ?>
                            <th colspan='<?echo $colspan; ?>' rowspan='<?echo $RowSpanForShowMks; ?>' style="text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? echo $ArrMsHeadName[$key]; ?></th><? 
                        }
                    }
                }echo "</tr> ";?>
             
               
               
              
             
        