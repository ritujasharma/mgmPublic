<script>
    $(".abc").show();
</script>
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="6%" style="text-align:center">Sr No.</th>
                    <th width="6%" style="text-align:center"> 
                        <input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="CheckboxSelectDeselect('CkhArr[]')" style="padding-top:0px;padding-bottom:0px;"/>
                    </th>
                    <th width="50%">Subject Name</th>
                    <? if(PARAM_CONFIG_MODE=='MUHS'){?>               
                    <th width="10%">Action</th>
                    <? } ?>    
                </tr>
            </thead>
            <tbody>
            <?
                $SqlCtAcadtoExmAsgn="select ExmSubId from AcadExmSubAsgn  where AcdSubId='$AcadSubId' and AcadSubStat='1'";
                $resCtAcadtoExmAsgn=fexecute($SqlCtAcadtoExmAsgn); unset($ArrExmEsId);
                while($Asgndata=farray_fetch($resCtAcadtoExmAsgn))
                {
                    $ArrExmEsId[]=$Asgndata['ExmSubId'];
                }


                $sql="SELECT * FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EntryStat='1' and EsParent='0' and EsThPr='S' order by EsId asc ";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    $EsId=$data['EsId'];
                    $EsName=$data['EsName'];
                    $EsParent=$data['EsParent'];
                    $ExternalParId=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId' and EsType='E' and EsName='External'  and EntryStat='1' limit 1","EsId");

                    $ExTheoryParId=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$ExternalParId' and EsType='H' and EsName='Theory'  and EntryStat='1' limit 1","EsId");
                    if (($ExTheoryParId=='' and PARAM_CONFIG_MODE=='MUHS') or PARAM_CONFIG_MODE!='MUHS') 
                    {
                        ?>
                        <tr>
                            <td style="text-align:center"><?echo ++$count;?></td>
                            <td align="center"><input type="checkbox" value="<? echo $EsId; ?>" name="CkhArr[]" <? if(in_array($EsId, $ArrExmEsId)){?> checked  <? }?> id="CkhArr"></td>
                            <td><?echo $EsName;?></td>
                            <? if(PARAM_CONFIG_MODE=='MUHS'){?>      
                            <td><a href="AcadToExmSubMasterSubWisePdf.php?EsId=<? echo $EsId;?>" target="_BLANK">Print</a></td>
                            <? } ?>                 
                        </tr>
                         <input type="hidden" name="ArrEsId[]" id="ArrEsId" value="<? echo $EsId; ?>">
                        <?
                    }
                    if(PARAM_CONFIG_MODE=='MUHS')
                    {     
                        $sqlPaper="SELECT * FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$ExTheoryParId' and EntryStat='1' order by EsId asc ";
                        $resPaper=fexecute($sqlPaper);//$count=0;
                        while($datapaper=farray_fetch($resPaper))
                        {
                            $EsIdPaper=$datapaper['EsId'];
                            $EsNamePaper=$datapaper['EsName']; 
                            $EsCode=$datapaper['EsCode'];
                            if ($EsCode=='NA') 
                            {
                                $EsNamePaper="";
                            } 
                            ?>
                            <tr>
                                <td style="text-align:center"><?echo ++$count;?></td>
                                <td align="center"><input type="checkbox" value="<? echo $EsIdPaper; ?>" name="CkhArr[]" <? if(in_array($EsIdPaper, $ArrExmEsId)){?> checked  <? }?>></td>
                                <td><?echo $EsName. " ". $EsNamePaper;?></td>  
                                <td><a href="AcadToExmSubMasterSubWisePdf.php?EsId=<? echo $EsIdPaper;?>" target="_BLANK">Print</a></td>         
                            </tr>
                            <input type="hidden" name="ArrEsId[]" id="ArrEsId" value="<? echo $EsIdPaper; ?>">
                            <?
                        }
                    }  
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
            </tbody>
        </table>