<?
    
    $ArrExtra1EsId=explode("|",$Extra1);
    
    $ArrEsId=explode("|",$EfAprEsId);
    $ArrEsId=array_filter($ArrEsId); 
    $sqlTABLE_EXAMSUB="select EsId, EsName, EsMaxMarks,EsType,EsPSubId,EsThPr,EsParent,EsOmrCode,EsOpCode,EsCode from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$CfBrId' and EsType in ('S','E','H') and EntryStat='1' and EsPSubId IN ('" . implode($ArrExtra1EsId, "', '") . "') ";
    $RessqlTABLE_EXAMSUB=fexecute($sqlTABLE_EXAMSUB);
    $SubjectMasterInfo=array(); unset($ArrForPart); unset($ArrForHead); unset($ArrForGetChildEsId); unset($ArrMastersId); $ArrForOptionalSubject=array();
    while($dataRessqlTABLE_EXAMSUB=farray_fetch($RessqlTABLE_EXAMSUB))
    {
        extract($dataRessqlTABLE_EXAMSUB);
        if($EsType=='E')
        {
            $ArrForPart[]=$EsThPr;
            $ArrForEsParent[$EsId]=$EsThPr;
        }
        elseif($EsType=='H')
        {
            $HeadKey=$ArrForEsParent[$EsParent]."_".$EsThPr;
            $GetChildEsId=GetChildEsId($EsId);
            $JsonString=array("ChildId"=>$GetChildEsId);
            $ArrForHead[$HeadKey]=$EsThPr;
            $SubjectMasterInfo[$EsPSubId."_".$HeadKey]= json_encode($JsonString);
        }
        elseif($EsType=='S')
        {
            if(!empty($EsOpCode))
            {
                $EsName=$EsName." (Optional) ";
            }
            if(PARAM_CONFIG_MODE!='HBSU')
            {
                $EsOmrCode=$EsCode;
            }
            $JsonString=array($EsType."EsName"=>$EsName,$EsType."EsMaxMarks"=>$EsMaxMarks,$EsType."EsOmrCode"=>$EsOmrCode);
            $SubjectMasterInfo[$EsPSubId."_".$EsType]= json_encode($JsonString);
            $ArrMastersId[]=$EsId;
            $GetChildEsId=GetChildEsId($EsId);
            $ArrForOptionalSubject[$EsId]=$EsOpCode;
        }
        $ArrForGetChildEsId[]=$GetChildEsId; 
    }

    $Sqlcodes="SELECT CdCode,CdDesc FROM `codes` WHERE `CdType` in('part','EHIH')  and CdCode in ('" . implode($ArrForPart, "', '") . "','" . implode($ArrForHead, "', '") . "') ";
    $ResSqlcodes=fexecute($Sqlcodes);
    $ArrForPassFailStat=array();
    while($GetResSqlcodes=farray_fetch($ResSqlcodes))
    { 
        extract($GetResSqlcodes);
        $ArrForCodes[$CdCode]=$CdDesc;
    }
   
    $ArrForPart=array_unique($ArrForPart);
    $QueryCtStuMarksMaster="select ChildEsId,PassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo='$RgNo' and EntryFlag='E'  and ChildEsId IN ('" . implode($ArrForGetChildEsId, "', '") . "') order by MarksId desc";
    $ResCtStuMarksMaster=fexecute($QueryCtStuMarksMaster);
    $ArrForPassFailStat=array();
    while($GetCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
    { 
        extract($GetCtStuMarksMaster);
        $ArrForPassFailStat[$ChildEsId]=$PassFailStat;
    }
?>
<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center" rowspan="2">Sr No.</th>
            <th style="text-align:center" rowspan="2">Action</th>
            <th rowspan="2">Subject Name</th>
            <? 
            foreach($ArrForPart as $Part)
            {
                $PartCounter=0;
                foreach($ArrForHead as $Key => $Head)
                {
                    $ExplodePart=explode('_',$Key); 
                    if($ExplodePart[0]==$Part)
                    {
                        $PartCounter++;
                    }
                }
                ?><th colspan="<? echo $PartCounter;?>" style="text-align:center"> <?  echo $ArrForCodes[$Part];?></th><?
            } ?>
        </tr>
        <tr> <?
            foreach($ArrForPart as $Part)
            {
                $PartCounter=0;
                foreach($ArrForHead as $Key => $Head)
                {
                    $ExplodePart=explode('_',$Key);
                    if($ExplodePart[0]==$Part)
                    {
                        ?><th style="text-align:center"> <?  echo $ArrForCodes[$Head];?></th><?
                    }
                }
            }?>  
        </tr>
    </thead>
    <tbody>
        <?
            $count=0;
            foreach ($ArrMastersId as $key => $EsId) 
            {
                if(in_array($EsId,$ArrExtra1EsId)) 
                {
                    extract(json_decode($SubjectMasterInfo[$EsId."_S"],true)); ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center">
                            <?
                            //if( ($EfCate!='R' or ($EfCate=='R' and !empty($ArrForOptionalSubject[$EsId]) and PARAM_CONFIG_MODE=='HBSU' )) ) 
                            if( ($EfCate!='R'))
                            {
                                ?><input type="checkbox" name="ArrElgEsId[]" id="ArrElgEsId"  value="<?echo $EsId;?>"  <?if (strpos($EfAprEsId, '|'.$EsId.'|') !== false){ ?> checked  <? } ?>><?
                            }
                            elseif($EfCate=='R') 
                            {
                                ?><input type="hidden" name="ArrElgEsId[]" value="<?echo $EsId;?>"> <?
                            }?>
                        </td>
                        <td><?echo $SEsOmrCode." - ". $SEsName;?></td>
                        <?
                        foreach($ArrForPart as $Part)
                        {
                            foreach($ArrForHead as $Key => $Head)
                            {
                                $ExplodePart=explode('_',$Key);
                                $ChildId='';
                                if($ExplodePart[0]==$Part)
                                {
                                    extract(json_decode($SubjectMasterInfo[$EsId."_".$Key],true));
                                    ?><td align="center"><?  
                                    if($ArrForPassFailStat[$ChildId]=='1')
                                    { 
                                        echo "<span style='color:green'>P</span>";
                                    }
                                    elseif($ArrForPassFailStat[$ChildId]=='0')
                                    { 
                                        echo "<span style='color:red'>F</span>";
                                    }
                                    else
                                    { 
                                        echo "NA";
                                    }?></td><?
                                }
                            }
                        }?> 
                    </tr><?
                }
            }?>
    </tbody>
</table>
