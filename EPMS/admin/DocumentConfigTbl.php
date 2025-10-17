<?
unset($ArrForDispLabel); unset($ArrForLabelId);
if($DocType=='CRD')
{
    $LabelForCndiName="Caste Releated  Documents";
    $LabelForApplyCondi="List Of Constitutional Category";
    $LabelForCndiComp=" Is Compulsory";

    $SqlApp="SELECT CatId,CatName FROM `CtCatMaster` where IsActive='1' and CatType='1'";
    $SqlAppId='CatId';
    $SqlAppName='CatName';

}
elseif($DocType=='SRRD')
{
    $LabelForCndiName="Reservation Types";
    $LabelForCndiComp=" Is Compulsory";
    
}
elseif($DocType=='QRD')
{
    $LabelForCndiName="Quota Releated Documents ";
    $LabelForCndiComp=" Is Compulsory";
    $SqlApp="SELECT `QuotaId`, `QuotaDscName` FROM `CtAdmsnQuota` WHERE `QuotaStat`='1' ORDER BY `QuotaSrNo`";
    $SqlAppId='QuotaId';
    $SqlAppName='QuotaDscName';
}
elseif($DocType=='ARD')
{
    $LabelForCndiName="Address Releated Documents ";
    $LabelForCndiComp=" Is Compulsory";
    $SqlApp="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` in ('DO','NAT')";
    $SqlAppId='CdId';
    $SqlAppName='CdDesc';
}
elseif($DocType=='ERD')
{
    $LabelForCndiName="Qualification Releated Documents ";
    $LabelForCndiComp=" Is Compulsory";
    $SqlApp="SELECT LevelId,LevelDesc FROM `CtCourseLevel`";
    $SqlAppId='LevelId';
    $SqlAppName='LevelDesc';
}
elseif($DocType=='ASRD')
{
    $LabelForCndiName="Admission Scheme Releated Documents";
    $LabelForCndiComp=" Is Compulsory";
    $SqlApp="SELECT QuotaId, QuotaName from CtQuotaType where QuotaStat='1' and EntryStat='E' order by QuotaSeq";
    $SqlAppId='QuotaId';
    $SqlAppName='QuotaName';
}

 $SqlDocConfigHead="SELECT group_concat(DcmDocId) as ArrDcmDocId,group_concat(DcmIsComp) as ArrDcmIsComp,group_concat(DcmDocCondi) as ArrDcmDocCondi FROM `DocConfigHead` where DmcDocTyp='$DocType'  and EntryStat='1' and DcmId='$DocId' group by DmcDocTyp";
$ResSqlDocConfigHead=fexecute($SqlDocConfigHead);
$DataDocConfigHead=farray_fetch($ResSqlDocConfigHead);
unset($ArrDcmDocId); unset($ArrDcmIsComp); unset($ArrDcmDocCondi);
extract($DataDocConfigHead);
$ArrDcmDocId=array_filter(explode(',',$ArrDcmDocId));
$ArrDcmIsComp=array_filter(explode(',',$ArrDcmIsComp));
$ArrDcmDocCondi=array_filter(explode(',',$ArrDcmDocCondi));

if($DocType=='OTH')
{
    $ArrDcmDocExtraDetails=array();
    $SqlDocConfigHead="SELECT Extra1,DcmDocId FROM `DocConfigHead` where DmcDocTyp='$DocType'  and EntryStat='1' and DcmId='$DocId'";
    $ResSqlDocConfigHead=fexecute($SqlDocConfigHead);
    while($DataDocConfigHead=farray_fetch($ResSqlDocConfigHead))
    {
        extract($DataDocConfigHead);
        $ArrDcmDocExtraDetails[$DcmDocId]=$Extra1;
    }
    
}
$SqlFetch='';
$SqlFetch="SELECT DocId,DocName,DocTypVal,Extra1 as DocListExtra FROM CtListDoc where DocTypCode='$DocType' and EntryStat='1'";
$ResFetch=fexecute($SqlFetch);
$ArrForDocListExtra=array();
while($Data=farray_fetch($ResFetch))
{
    extract($Data);
    $ArrForDispLabel[]=$DocName;
    $ArrForLabelId[]=$DocId;
    $ArrForLabelDocTypVal[]=$DocTypVal;
    $ArrForDocListExtra[$DocId]=$DocListExtra;
    ?> <input type="hidden" name="ArrForDocListExtra[<?php echo $DocId;?>]"  value="<?php echo $DocListExtra;?>">
    <?
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Action</th>
            <th width="50%"><? echo $LabelForCndiName;?></th><? if($DocType=='OTH')
                {?>
            <th style="text-align:center">Operator</th><?}?>
            <th>Applicable for </th>
        </tr>
    </thead>
    <tbody>
        <?$A=1;
            foreach($ArrForLabelId as $KeyId => $Id)
            {
                unset($EncodedArrDcmDocExtraDetails);unset($ListOfFieldNAmeArray);unset($ListOfFieldValueArray);
                if(in_array($Id,$ArrDcmDocId))
                { 
                    $Index=array_search($Id,$ArrDcmDocId);
                    $checked='checked';
                    unset($DocWiseCondi);
                    unset($DocWiseCompl);
                    $DocWiseCondi=array_filter(explode('|',$ArrDcmDocCondi[$Index]));
                    $DocWiseCompl=array_filter(explode('|',$ArrDcmIsComp[$Index]));
                    $EncodedArrDcmDocExtraDetails=json_decode($ArrDcmDocExtraDetails[$Id],true);
                    
                    $ListOfFieldNAmeArray=array_column($EncodedArrDcmDocExtraDetails['Children'][0]['Children'],'FieldName');
                    $ListOfFieldValueArray=array_column($EncodedArrDcmDocExtraDetails['Children'][0]['Children'],'FieldValue');
                    
                }
                else
                {
                    $checked='';
                    unset($DocWiseCondi);
                    unset($DocWiseCompl);
                }
            ?> <tr>
                <td style="text-align:center"><? echo $A++;?></td>
                <td style="text-align:center">
                    <input type="checkbox" name="ArrForChk[]" id="ArrForChk_<? echo $Id ?>" value="<? echo $Id ?>" <?php echo $checked;
                    if($SqlApp=='')
                    {
                        ?> 
                        onchange="EnableAllCompOpt('ArrForChk_<? echo $Id;?>','IsCompl_<? echo $Id; ?>')" <?php
                    }
                    ?>
                    >
                </td>
                <td><? echo $ArrForDispLabel[$KeyId];?></td>
                <? if($DocType=='OTH')
                {?>
                    <td>
                        <select name="Operator[<? echo $Id ?>]" id="Operator_<? echo $$SqlAppId[$MasterCondiValue].$Id; ?>" class="" <? echo $Childdisabled; ?>>
                            <option value="">Select</option>
                            <option value="1" <? if($EncodedArrDcmDocExtraDetails['Type']=='and'){?>selected <?}?> > And </option>
                            <option value="2" <?if($EncodedArrDcmDocExtraDetails['Type']=='or'){?>selected  <?}?> >Or </option>
                        </select>
                    </td><?
                }?>
                <td><?
                if($DocType=='OTH')
                {
                    
                    $SqlApp['StuConstiCate']="SELECT CatId,CatName FROM `CtCatMaster` where IsActive='1' and CatType='1'";
                    $SqlAppId['StuConstiCate']='CatId';
                    $SqlAppName['StuConstiCate']='CatName';
                    $SqlLabel['StuConstiCate']='Constitutional Category';

                    $SqlApp['StuAdmQuota']="SELECT `QuotaId`, `QuotaDscName` FROM `CtAdmsnQuota` WHERE `QuotaStat`='1' ORDER BY `QuotaSrNo`";
                    $SqlAppId['StuAdmQuota']='QuotaId';
                    $SqlAppName['StuAdmQuota']='QuotaDscName';
                    $SqlLabel['StuAdmQuota']='Admission Quota';

                    $SqlLabel['SpAbled']='Specially Abled?';
                    $SqlApp['SpAbled']="YesNo";

                    $ArrForYesNo=array("1"=>"Yes","0"=>"No");

                    $MasterCondi=array_filter(explode('|',$ArrForDocListExtra[$Id]));
                    
                    foreach($MasterCondi as $MasterCondiValue)
                    {
                        $FieldNAmeWiseKEy=array_search($MasterCondiValue,$ListOfFieldNAmeArray);
                        $FetchedFieldValue=$ListOfFieldValueArray[$FieldNAmeWiseKEy];
                       ?><table class="table">
                            <thead>
                                <TR>
                                    <th style='text-align:center'>Sr.No</th>
                                    <th><?echo $SqlLabel[$MasterCondiValue];?></th>
                                    <th><? echo $LabelForCndiComp;?></th>
                                    <th style='text-align:center'>Action</th>
                                </TR>
                            </thead>
                            <tbody>
                            <?
                           
                             //$ChildChecked='';$Childdisabled='disabled';$IsComp='';
                                if($SqlApp[$MasterCondiValue]=='YesNo')
                                {
                                    foreach($ArrForYesNo as $KeyYesNo => $ValueYesNo)
                                    {
                                        $CompComboId='IsCompl_'.$KeyYesNo.'_'.$Id.'_'.$MasterCondiValue;
                                        $CompComboName='IsCompl_'.$MasterCondiValue.'_'.$Id;
                                        $CheckboxName='ArrForApplyCondi_'.$MasterCondiValue.'_'.$Id;
                                        $CheckboxId='ArrForApplyCondi_'.$MasterCondiValue.'_'.$Id.'_'.$KeyYesNo;?>
                                        <tr>
                                            <td align="center"><? echo $S++;?></td><td><?php  echo $ValueYesNo; ?></td>
                                            <td> 
                                                <select name="<? echo $CompComboName ?>[]" id="<? echo $CompComboId;?>" <? echo $Childdisabled; ?>>
                                                    <option value="">Select</option>
                                                    <option value="1" <? if($IsComp=='1'){?>selected <?}?> >Compulsory </option>
                                                    <option value="2" <?if($IsComp=='2'){?>selected <?}elseif($IsComp==''){?> selected <?}?> >Optional </option>
                                                </select>
                                            </td>
                                            <td align="center">
                                                <input type="checkbox" name='<? echo $CheckboxName;?>[]' value="<? echo $KeyYesNo?>" id="<? echo $CheckboxId;?>" onchange="EnableAllCompOpt('<? echo $CheckboxId;?>','<? echo $CompComboId; ?>')" <? echo $ChildChecked;if(in_array($KeyYesNo,$FetchedFieldValue)){ ?> checked <?}?> >
                                            </td>
                                        </tr><?
                                    }
                                    
                                }
                                else
                                {
                                    $ResApp=fexecute($SqlApp[$MasterCondiValue]);$S=1;
                                    while($DateApp=farray_fetch($ResApp))
                                    {
                                        extract($DateApp);
                                        $CheckboxName='ArrForApplyCondi_'.$MasterCondiValue.'_'.$Id;
                                        $CheckboxId='ArrForApplyCondi_'.$MasterCondiValue.'_'.$Id.'_'.$$SqlAppId[$MasterCondiValue];
                                        $CompComboId='IsCompl_'.$$SqlAppId[$MasterCondiValue].'_'.$Id.'_'.$MasterCondiValue;
                                        $CompComboName='IsCompl_'.$MasterCondiValue.'_'.$Id;
                                        ?>
                                        <tr>
                                            <td align="center"><? echo $S++;?></td><td><? echo $$SqlAppName[$MasterCondiValue];?></td>
                                            <td> 
                                                <select name="<? echo $CompComboName ?>[]" id="<? echo $CompComboId; ?>"  <? echo $Childdisabled; ?> disabled>
                                                    <option value="">Select</option>
                                                    <option value="1" <? if($IsComp=='1'){?>selected <?}?> >Compulsory </option>
                                                    <option value="2" <?if($IsComp=='2'){?>selected <?}elseif($IsComp==''){?> selected <?}?> >Optional </option>
                                                </select>
                                            </td>
                                            
                                            <td align="center">
                                                <input type="checkbox" name='<? echo $CheckboxName;?>[]' value="<? echo $$SqlAppId[$MasterCondiValue];?>" id="<? echo $CheckboxId ;?>" onchange="EnableAllCompOpt('<? echo $CheckboxId;?>','<? echo $CompComboId; ?>')" <? echo $ChildChecked; if(in_array( $$SqlAppId[$MasterCondiValue],$FetchedFieldValue)){ ?> checked <?}?>  >
                                            </td>
                                        </tr><?  
                                    }
                                }
                               
                                ?>
                            </tbody>
                        </table><?
                    }
                   
                }
                elseif($SqlApp=='')
                {
                    $IsComp=$DocWiseCompl[1];$Childdisabled='';
                    if($IsComp==''){
                        $Childdisabled='disabled';
                    }else{
                        $Childdisabled='';
                    }
                    ?>
                    <select name="IsCompl_<? echo $Id ?>[]" id="IsCompl_<? echo $$SqlAppId.$Id; ?>" class="form-control input-sm " <? echo $Childdisabled; ?>>
                    <option value="">Select</option>
                    <option value="1" <? if($IsComp=='1'){?>selected <?}?> >Compulsory </option>
                    <option value="2" <?if($IsComp=='2'){?>selected <?}elseif($IsComp==''){?> selected <?}?> >Optional </option>
                    </select>
                    <input type="hidden" name="ArrForApplyCondi_<? echo $Id ?>[]" value="<? ECHO $ArrForLabelDocTypVal[$KeyId];?>">
                    <?
                }
                else 
                {
                    ?><table class="table">
                        <thead>
                            <TR>
                                <th style='text-align:center'>Sr.No</th>
                                <th><?echo $LabelForApplyCondi;?></th>
                                <th><? echo $LabelForCndiComp;?></th>
                                <th style='text-align:center'>Action</th>
                            </TR>
                        <thead>
                        <tbody><?
                            $ResApp=fexecute($SqlApp);$S=1;
                            while($DateApp=farray_fetch($ResApp))
                            {
                                extract($DateApp);
                                if(in_array($$SqlAppId,$DocWiseCondi))
                                {
                                    $ChildChecked='';$Childdisabled='';$IsComp='';
                                    $ChildChecked='checked';
                                    $ChildIndex=array_search($$SqlAppId,$DocWiseCondi);
                                    $IsComp=$DocWiseCompl[$ChildIndex];
                                }
                                else
                                {
                                    $ChildChecked='';$Childdisabled='disabled';$IsComp='';
                                }
                                ?>
                                <tr>
                                    <td align="center"><? echo $S++;?></td><td><? echo $$SqlAppName;?></td>
                                    <td> 
                                        <select name="IsCompl_<? echo $Id ?>[]" id="IsCompl_<? echo $$SqlAppId.$Id; ?>" class="form-control input-sm " <? echo $Childdisabled; ?>>
                                            <option value="">Select</option>
                                            <option value="1" <? if($IsComp=='1'){?>selected <?}?> >Compulsory </option>
                                            <option value="2" <?if($IsComp=='2'){?>selected <?}elseif($IsComp==''){?> selected <?}?> >Optional </option>
                                        </select>
                                    </td>
                                    <td align="center">
                                        <input type="checkbox" name='ArrForApplyCondi_<? echo $Id;?>[]' value="<? echo $$SqlAppId;?>" id="ArrForApplyCondi_<? echo $$SqlAppId.$Id;?>" onchange="EnableAllCompOpt('ArrForApplyCondi_<? echo $$SqlAppId.$Id;?>','IsCompl_<? echo $$SqlAppId.$Id; ?>')" <? echo $ChildChecked;?> >
                                    </td>
                                </tr><?  
                            }?>
                        </tbody>
                    </table><?
                }?>
                </td>
                
            </tr> <?
        }
        ?>
        
        
    </tbody>
</table>