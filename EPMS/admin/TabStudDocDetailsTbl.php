<style type="text/css">
    #StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<?php 

    function ArrayItration($ArrayName,$FirstTym=0,$POSTDATA=0)
    {
       if($FirstTym=='1'){ $ResultArr=array();}
        //echo'<br>Arrayname :::'; print_r($ArrayName);  echo'<br>';
        $SubConditionType=$ArrayName['Type'];
        
        $SubConditionChild=$ArrayName['Children'];
        $SubConditionIndexedChild=$ArrayName[0]['Children'];
        if(empty($SubConditionChild))
        {
            $SubConditionChild=$SubConditionIndexedChild;
        }
       // echo '<br>children array exist ';print_r($SubConditionChild);
        if(is_array($SubConditionChild) )
        {
           // echo'<br>';echo'<br>';
            
            foreach($SubConditionChild as $SubChildValue)
            {
                if(is_array($SubChildValue))
                {
                    //echo'<br>ChildArrayArrayname :::';print_r($SubChildValue);
                    $CondionalResult[]=ArrayItration($SubChildValue,'0',$POSTDATA);
                }
                else
                {
                   // print_r($SubConditionChild);
                   // echo $SubChildValue;
                   // echo'<br>';
                   /// echo '--------------<br>-----------------';
                }

            }
        }
        else//if($SubConditionType=='Field')
        {
            // echo'<br>ElseCondition :::'; print_r($ArrayName);echo '<br><br><br><br>';
            extract($POSTDATA);
          // echo '==>'.$$ArrayName['FieldName'];
            if(in_array($$ArrayName['FieldName'],$ArrayName['FieldValue']) and $ArrayName['comparison']=='In')
               {
                    $CondionalResult='t';
               }
               elseif($$ArrayName['FieldName']==$ArrayName['FieldValue'] and $ArrayName['comparison']=='Equals')
               {
                    $CondionalResult='t';
               }
               else{
                   $CondionalResult='f';
               }
        }
       
      //  $ResultArr[]=$CondionalResult[0];
      //  if($SubConditionType!='Field'){
         // print_r($CondionalResult);
            // $NewCondionalResult='';
          
          
        //}
        if($SubConditionType!='Field')
        {
            $CondionalResult['Operator']=$SubConditionType;
        }
        
       // print_r($CondionalResult);
        return $CondionalResult;
    }
    $ApprovMode=$_SESSION['ApprovMode'];
    $ArrLockForStudLogin=$_SESSION['ArrLockForStudLogin'];
    $LogInWrkFlwPid=$_SESSION['LogInWrkFlwPid'];

    // Query for Browse/checkbox value
    $DocMaster = "SELECT DcmSchUpd,DcmId from DocConfigMaster where DcmStat='1' order by DcmId desc limit 1";
    $QryDocMaster = fexecute($DocMaster);
    $ResDocMaster =farray_fetch($QryDocMaster);
    extract($ResDocMaster);
    
    $PERSONAL_EntrySTAT=get_val("SELECT  EntryStat from TabStuPersonal where StuUniqId='$StuUniqId'  and StuId='$HidStuId' limit 1","EntryStat");
   // $SqlCtListDoc="SELECT DocId, DocName,d.Extra1,DcmDocCondi,DcmIsComp,DmcDocTyp FROM `DocConfigHead` as h join CtListDoc as d on h.DcmDocId=d.DocId where h.EntryStat=1 and `DocIsDel`='0'   ORDER BY `DocOrder`";
     $SqlCtListDoc="SELECT DocId, DocName,d.Extra1,DcmDocCondi,DcmIsComp,DmcDocTyp,h.Extra1 as ConfigExtra FROM `DocConfigHead` as h join CtListDoc as d on h.DcmDocId=d.DocId where h.EntryStat=1 and DcmId='$DcmId' ORDER BY `DocOrder`"; //and `DocIsDel`='0'
    $ResCtListDoc=fexecute($SqlCtListDoc);
    $Count=0;
    unset($Did);
    $i=0;
    while($RowCtListDoc=farray_fetch($ResCtListDoc))
    {
        extract($RowCtListDoc);
        if($DmcDocTyp=='OTH')
        {
            $JsonEncodeExtraInfo=json_decode($ConfigExtra,true);
           //print_r($JsonEncodeExtraInfo);
            $MainOperator=$JsonEncodeExtraInfo['Type'];
            $CompDoc=$JsonEncodeExtraInfo['IsComp'];
            $NewCondionalResult=array();

            foreach($JsonEncodeExtraInfo['Children'] as $ChildInfo)
            {
                $aa=ArrayItration($ChildInfo,'1',$_POST);
             
                if($aa['Operator']=='and' and !in_array('f',$aa) and sizeof($aa) > 0)
                {
                    $NewCondionalResult[]='t';
                }
                elseif($aa['Operator']=='and' and in_array('f',$aa))
                {
                    $NewCondionalResult[]='f';
                }
                elseif($aa['Operator']=='or' and in_array('t',$aa))
                {
                    $NewCondionalResult[]='t';
                }
                else{
                    $NewCondionalResult[]='f';
                }
            }
            //print_r($NewCondionalResult);
           
            if($MainOperator=='and' and !in_array('f',$NewCondionalResult) and sizeof($NewCondionalResult) > 0)
            {
                $docName[] =  $DocName;
                $Did[] = $DocId;
                $ArrIsComp[] =array($CompDoc);
            }
            elseif($MainOperator=='Or' and in_array('t',$NewCondionalResult))
            {
                $docName[] =  $DocName;
                $Did[] = $DocId;
                $ArrIsComp[] =array($CompDoc);
            }

           
        } 
        
        $ArrDcmDocCondi=array_filter(explode('|',$DcmDocCondi));
        $ArrExtra1=array_filter(explode('|',$Extra1));
        $VarForOtherthnIndia='';
        if($StuNationality!='77')
        {
            $VarForOtherthnIndia='4';
        }
        foreach($ArrExtra1 as $VarExtra1)
        {
            // echo "<br>".$DocId .' - ' . $VarExtra1 .' - '. $$VarExtra1;
            // print_r($ArrDcmDocCondi);
            if(in_array($$VarExtra1,$ArrDcmDocCondi))
            {
                $KeyPos = array_search($$VarExtra1,$ArrDcmDocCondi,true);
                $docName[] =  $DocName;
                $Did[] = $DocId;
                $ArrAllIsComp = array_filter(explode('|',$DcmIsComp));
                $ArrIsComp[] = array($ArrAllIsComp[$KeyPos]);
                $HideBtn[] = implode(',', $ArrIsComp[$i]);
                $i++;
            }
            elseif(in_array('NA',$ArrDcmDocCondi) and !empty($$VarExtra1))
            {
                $docName[] =  $DocName;
                $Did[] = $DocId;
                $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                $HideBtn[] = implode(',', $ArrIsComp[$i]);
                $i++;
            }
            elseif(empty($VarExtra1))
            {
                $docName[] = $DocName;
                $Did[] = $DocId;
                $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                $HideBtn[] = implode(',', $ArrIsComp[$i]);
                $i++;
            }
            elseif($VarExtra1=='NA')
            {
                $docName[] = $DocName;
                $Did[] = $DocId;
                $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                $HideBtn[] = implode(',', $ArrIsComp[$i]);
                $i++;
            }
        }

    }

	if (in_array(1, $HideBtn)) 
	{
		?><script>$('#BtnSubmitProf').hide();</script><?
	}
	else
	{
		?><script>$('#BtnSubmitProf').show();</script><?
	} 

 ?>
<table id="StudDocDetailsTbl" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Document Name</th>
            <th style="text-align:center;">Remark</th>
            <th style="text-align:center;">Upload</th>
             <?php  
                if ($DcmSchUpd == 1) {
            ?>
            <th style="text-align:center;">Action</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
    <?
        $FileNameFinal="../uploads/".$StuUniqId."/";
        $ArrDocMasterFields=['DocId', 'DocName'];
           
        foreach ($Did as $key => $DocId) 
        {
        
            $StuDocId=''; 
            $StuFileName=''; 
            $StuDocRmk=''; 
            $StuDocRmkStat=''; 
            $StuDocRmkBy=''; 
            $StuStat='';
            // echo "<pre>";
            $SqlTabStuDocument="SELECT StuDocId, StuFileName, StuDocRmk, StuDocRmkStat, StuDocRmkBy, StuStat from TabStuDocument where StuUniqId='$StuUniqId' and StuFileDocId='$DocId' and EntryStat='E' and StuId='$HidStuId' order by StuDocId desc limit 1"; // and StuStat='1'
            $ResTabStuDocument=fexecute($SqlTabStuDocument);
            $DataTabStuDocument=farray_fetch($ResTabStuDocument);
            extract($DataTabStuDocument);
            // print_r($DataTabStuDocument);
            ?>
            <tr>
                <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                <td style="vertical-align:middle;">
                    <? echo $docName[$key];
                    foreach ($ArrIsComp[$key] as $Markkey => $CompMark) 
                    { 
                        if ($CompMark == 1) 
                        { 
                            ?><span style="color: red;"> * </span><?
                        }
                    }
                    // For Compulsory mark
                    ?>
               </td>

                <td style="text-align:center; vertical-align:middle;">
                        <?
                        if($_SESSION['uniq_id']!='' and $StuDocId!='' and ($StuStat==1 or $StuDocRmkStat==1))
                        {
                        ?>
                            <input type="text" value="<? echo $StuDocRmk; ?>" style="width:100%;" disabled />
                            
                        <?
                        }
                        elseif($_SESSION['uniq_id']=='' and ($StuFileName!='' or $StuDocRmk!=''))
                        {
                            $RmkTxtWidth="width:100%;";
                            $RmkTxtDisabled="disabled";
                            $RmkTxtOnkeyup="";
                            $RmkClrBtnStyle="display:none;";
                            if($EntryRemarkDisabled=="")
                            {
                                $RmkTxtWidth="width:80%;";
                                $RmkTxtDisabled="";
                                $RmkTxtOnkeyup="return IsRemark(this.value);";
                                $RmkClrBtnStyle="";
                            }?>
                            <input type="text" value="<? echo $StuDocRmk; ?>" name="RmkTxt<? echo $DocId; ?>" id="RmkTxt<? echo $DocId; ?>" class="DRmkText" style="<? echo $RmkTxtWidth; ?>" onkeyup="<? echo $RmkTxtOnkeyup; ?>" autocomplete="none" <? echo $RmkTxtDisabled; ?> /><?
                            if ($StuFileName!=0 and $ApprovMode=='Approval' and $ApprovMode!='') 
                            { ?>  
                                
                                <input type="button" name="ClrRmk<? echo $DocId;?>" id="ClrRmk<? echo $DocId;?>" value="Clear" class="btn btn-danger btn-xs DRmkBtn" onclick="return ClearRemark(<? echo $DocId; ?>);" style="<? echo $RmkClrBtnStyle; ?>"> <? 
                            }
                        }?>
                        <input type="hidden" value="<? echo $StuDocRmk; ?>" name="HRmkTxt<? echo $DocId; ?>" id="HRmkTxt<? echo $DocId; ?>" />
                        <input type="hidden" value="<? echo $StuDocRmkBy; ?>" name="StuDocRmkBy<? echo $DocId; ?>" id="StuDocRmkBy<? echo $DocId; ?>" />
                </td>

                <?php 
                if ($DcmSchUpd == 1)
                {
                    ?>
                    <td style="text-align:center; vertical-align:middle;">
                        <?if($StuFileName==''){?>
                            <label style="color:blue; margin:0px !important; cursor:pointer;" id="L<? echo $DocId; ?>">
                                <input type="file" style="display: none;" name="Doc<? echo $DocId; ?>" id="Doc<? echo $DocId; ?>" onchange="return CheckUploaded(this,'L<? echo $DocId; ?>');"/>Browse
                            </label>
                        <?}?>
                    </td>
                    <? 
                }
                else
                { 
                    if ($StuFileName!='' && $StuFileName!=0) 
                    {
                        $Chked = 'checked';
                        ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <input type="checkbox" name="Doc<? echo $DocId; ?>" id="Doc<? echo $DocId; ?>" 
                        value="1" <?=$Chked;?> onclick='return ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelDoc","<? echo $StuDocId; ?>");'>
                        </td>
                        <script>$('#BtnSubmitProf').show();</script>
                        <?
                    }
                    else
                    {
                        $Chked ='';
                        ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <input type="checkbox" name="Doc<? echo $DocId; ?>" id="Doc<? echo $DocId; ?>" 
                        value="1" <?=$Chked;?>>
                        </td>
                        <?
                    }
                
                    ?>
                   
            <?  }   ?>
              

             
                <?php  
                if ($DcmSchUpd == 1)
                {
                    ?>
                    <td style="text-align:center; vertical-align:middle;">
                        <?
                        if($StuFileName!='')
                        {
                            ?><script>$('#BtnSubmitProf').show();</script><?
                            ?>
                            <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="<? echo $docName[$key]; ?>" data-id="<? echo $FileNameFinal.$StuFileName; ?>" title="View Document">
                                View
                            </a>
                            
                            <?
                            //if($LogInWrkFlwPid==$PERSONAL_EntrySTAT)
                            if( ($LogInWrkFlwPid >=$PERSONAL_EntrySTAT  or $PERSONAL_EntrySTAT=='N' ) and $_SESSION['ApprovMode']!='Approval')
                            { 
                                ?>
                                <b><? echo "|"; ?></b>
                                <a href="#" onclick='return ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelDoc","<? echo $StuDocId; ?>");' style="color:red; text-decoration:none;">
                                    Delete
                                </a>
                                <?
                            }
                        }
                        ?>
                    </td>

                <? } 
                    // to get compulsory value
                    foreach ($ArrIsComp[$key] as $Comkey => $Comvalue)
                    {
                        ?><input type="hidden" name="ArrDocComp[]" id="ArrDocComp[]" 
                        value="<? echo $Comvalue; ?>" /><? 
                    }?>
                    <!-- Document Id -->
                    <input type="hidden" name="ArrAllDocId[]" id="ArrAllDocId[]"  value="<? echo $DocId; ?>" />
                    <!-- Documnet Name -->
                    <input type="hidden" name="ArrAllDocName[]" id="ArrAllDocName[]"  value="<? echo $docName[$key]; ?>" />
                    </tr> <?
                if($StuDocId!="" and $StuFileName!='')
                {?>
                    <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]" value="<? echo $DocId; ?>" />
                    <input type="hidden" name="ArrStuDocIdUploaded[]" id="ArrStuDocIdUploaded[]" value="<? echo $StuDocId; ?>" /> <?
                }
        }
        ?>
            <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]"   value="BLANK" />
            <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]"  value="BLANK" />
            <input type="hidden" name="UploadType" value="<?=$DcmSchUpd;?>">
        <tr>
        </tr>
    </tbody>
</table>