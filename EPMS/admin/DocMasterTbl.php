<?php
$ArrForCodeDesc=array("CRD"=>"Caste Releated Documents","SRRD"=>"Special Reservation Releated Documents","QRD"=>"Quota Releated Documents","PRD"=>"Personal Documents","ARD"=>"Address Releated Documents","ASRD"=>"Admission Scheme Releated Documents","OTH"=>"Other Documents");
$UnsetArrayElem=array('ArrStuFileDocId','ArrDocId','ArrIsCompl','ArrDocOrder','','','','','','','');
foreach($UnsetArrayElem as $Elem)
{
    unset($$Elem);
}
?>
<style type="text/css">
    input[type="checkbox"][readonly] 
    {
         pointer-events: none;
    }
    .thclass
    {
        vertical-align:top;
        text-align:center;
    }
</style>
<table id="myTable" class="table table-hover" style="font-size:10px !important">
    <thead>
        <tr>
            <th width="05%" class="thclass">No.</th>
            <th width="52%" class="thclass" style="text-align:left !important;">Document Name  </th>
            <th width="16%" class="thclass" style="text-align:left !important;">Document Type  </th>
               
            <?if($ActionTyp=='2')
            {?> 
                <th width="10%" class="thclass">
                   <input type="button" style="width:100px;" id="toggle" value="Assign All" class="btn btn-primary btn-xs" onClick="assn_doc_do_this()" />
                </th>
                <th width="5%" class="thclass">Compulsory</th>
                <th width="7%" class="thclass">Student Document Order</th>
                <th width="5%" class="thclass">Report</th>
                <th width="10%" class="thclass">Report Order</th>
                
                <th width="10%" class="thclass">Action</th>
            <? }
            else
            {?>
                <th width="25%" class="thclass">Document Condition </th>
                <th width="10%" class="thclass">Action </th><? 
            }?>		
        </tr>
    </thead><?
   
    if(PARAM_CONFIG_MODE!="MUHS")
    {	
        $SqlDocConfigHead="SELECT distinct DcmDocId FROM `DocConfigHead` WHERE EntryStat='1'";
        $ResSqlDocConfigHead=fexecute($SqlDocConfigHead);
        while($DataDocConfigHead=farray_fetch($ResSqlDocConfigHead))
        {
            $ArrStuFileDocId[]=$DataDocConfigHead['DcmDocId'];
        }
    }
    else
    {
        $ArrDocOrder=array(); $ArrIsReport=$ArrIsReportOrder=array();
        $sqlDocIsdel="SELECT DocId FROM `CtListDoc` where DocIsDel='0'";
        $resDocIsdel=fexecute($sqlDocIsdel);
        while($dataDocIsdel=farray_fetch($resDocIsdel))
        {
            $ArrDocId[]=$dataDocIsdel['DocId'];
        }
       
        if($ActionTyp=='2' and $ctof_lvl=='CO')//Assign Document course level wise 
        {
            $condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0'";  
            $IcrCondi=" and i.CfCoId in (SELECT CfCoId FROM `Courses` where  CfLevelId='$sel_level')";
        }
        if($ActionTyp=='2' and $ctof_lvl=='IC')//Assign Document individualcourse 
        {
            $condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course'";    
            $IcrCondi=" and i.CfCoId='$sel_course'";
        }

        $SqlIcr="select distinct d.DocId from doc_upload as d join icrregnforms as i on i.FormNo=d.FormNo where BatchNo='$sel_session' $IcrCondi ";
        $ResSqlIcr=fexecute($SqlIcr); unset($UploadedDocId);
        while($DataResIcr=farray_fetch($ResSqlIcr)) 
        {
            extract($DataResIcr);  
            $UploadedDocId[]=$DocId; 
        }
        
        $sqlAssi="SELECT DocId,IsCompl,DocOrder,IsReport,Id,Reportorder FROM ".TABLE_AsignDoc." where $condi";
        $resAssi=fexecute($sqlAssi);
        $NumRows=mysqli_num_rows($resAssi);
        if($NumRows> 0)
        {   
            unset($ArrDocId);
        }
        if($NumRows=='0')
        {
            $sel_level=get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$sel_course' limit 1","CfLevelId");
            $condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0'";   
            $sqlAssi="SELECT DocId,IsCompl,DocOrder,IsReport,Id,Reportorder FROM ".TABLE_AsignDoc." where $condi"; 
            $resAssi=fexecute($sqlAssi);
        }
     
        while($Assi=farray_fetch($resAssi)) 
        {
            extract($Assi);  
            $ArrDocId[]=$DocId; 
            $ArrIsCompl[$DocId]=$IsCompl; 
            $ArrDocOrder[$DocId]=$DocOrder; 
            $ArrIsReport[$DocId]=$IsReport; 
            $ArrIsReportOrder[$DocId]=$Reportorder; 
            $ArrAssignId[$DocId]=$Id; 
        }
    }?>
    <tbody id="myTableBody"><?
        $sql="select * from CtListDoc order by DocId desc";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data); 
            $DocOrder1=$ArrDocOrder[$DocId];
            $IsCompl=$ArrIsCompl[$DocId];
            $IsReport=$ArrIsReport[$DocId];
            $Id=$ArrAssignId[$DocId];

            if(in_array($DocId,$UploadedDocId) and in_array($DocId,$ArrDocId))
            {   
                $disabled="readonly"; //$disabled="disabled"; $ReadonlyText="readonly"; 
            }
            else
            {
                $disabled="";?> <!--<input type="text" name="EditableDoc[]" value="<? //echo $DocId;?>">--> <?
            }  ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $DocName; if($DocIsDel=='0') { echo "<font style='color:red;'> Conditional</font>";} echo ' [ '.$DocShName.' ] ';?></td>
                
                <td><?echo $ArrForCodeDesc[$DocTypCode];?></td>
                <?if($ActionTyp=='1')///document master
                {?> 
                    <td><?
                        $ArrExtra1=array_filter(explode('|',$Extra1)); 
                        foreach($ArrExtra1 as $index => $AExtr1)
                        {
                            echo $ArrForDocCondition[trim($AExtr1)]." ";
                            if($index>=1){ echo "|<Br>";}
                        }?>
                    </td><?
                }?>
                <td align="center"> <?
                    if($ActionTyp=='1')///document master
                    {
                        if($DocIsDel=='1' and !in_array($DocId,$ArrStuFileDocId))
                        {?>
                            <a href="#" onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DelDoc","<? echo $DocId; ?>");'><i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a> | 
                            <?
                        }
                        if( !in_array($DocId,$ArrStuFileDocId))
                        {?>
                            <a href="#" onclick='return ajax_combo3("DocMasterSave.php","#DocMaster","#DocEdit","",".body_overlay","edit_doc","<? echo $DocId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a><?php
                        }
                    }
                    if($ActionTyp=='2')///document master
                    {?>
                        <input type="checkbox" name="ChkDocId[]" id="<?echo "111".$DocId;?>" value="<? echo $DocId;?>" <? if(in_array($DocId, $ArrDocId)){ echo "checked";}?> onclick="return checkthis(<?echo '111'.$DocId;?>, <?echo $DocId;?>, <?echo $ChkDocAssigned;?>);" <? echo $disabled;?> >  
                        <input type="hidden" name="DocId" value="<? echo $DocId;?>">  
                         
                    <?}?>
                </td>
                <?if($ActionTyp=='2')
                {?>
                    <td align="center">  
                        <input type="checkbox" name="ISCompl_<?echo $DocId;?>" id="<?echo "222".$DocId;?>" value="<? echo $DocId;?>" <?if($IsCompl==$DocId){ echo "checked ";}?> > 
                    </td>
                    <td>
                        <input type="number" name="DocOrder[]" id="<?echo $DocId;?>" <? if($DocOrder1!=""){?>value="<?echo $DocOrder1;?>"<?}?> style="width:120%"> 
                        <input type="hidden" name="AllDocuments[]" value="<? echo $DocId;?>">  
                    </td>
                    <td align="center">
                        <input type="checkbox" name="Single_<? echo $DocId; ?>" id="Single_<? echo $DocId; ?>" value="Y" <? if($IsReport==$DocId){ echo "checked";}?> >
                    </td>
                    
                    <td align="center">
                            <input type="number" name="ReportDocOrder[<?echo $DocId;?>]" id="<?echo 'ReportDocOrder'.$DocId;?>"  style="width:120%" value="<?php echo $ArrIsReportOrder[$DocId]?>"> 
                    </td>
                    
                  <?

                    if(in_array($DocId,$UploadedDocId) and in_array($DocId,$ArrDocId))
                    { ?>
                        <td align="center">
                            <a href="#" onclick='ajax_combo3("DocMasterSave.php","#DocMaster","#DocList","",".body_overlay","DelDocAssignmentConfirmation","<? echo $Id; ?>");'><i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a>
                        </td><? 
                    }
                }?>
            </tr><?
        }
        if($count==0)
        {?>
            <tr>  <td style="text-align:center;color:red" colspan="3">No Records Found...!</td> </tr> <?
        }?>
    </tbody>
</table>