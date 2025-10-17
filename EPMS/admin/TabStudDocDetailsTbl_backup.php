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
// print_r($_POST);

        // Query for Browse/checkbox value
        $DocMaster = "SELECT * from DocConfigMaster where DcmStat='1'";
        $QryDocMaster = fexecute($DocMaster);
        while ($ResDocMaster =farray_fetch($QryDocMaster)) {
            extract($ResDocMaster);
        }
        // Query for Browse/checkbox value
        $PERSONAL_EntrySTAT=get_val("SELECT  EntryStat from TabStuPersonal where StuUniqId='$StuUniqId'  and StuId='$ReqStuId' limit 1","EntryStat");
        $SqlCtListDoc="SELECT DocId, DocName,d.Extra1,DcmDocCondi,DcmIsComp FROM `DocConfigHead` as h join CtListDoc as d on h.DcmDocId=d.DocId where h.EntryStat=1 and `DocIsDel`='0'   ORDER BY `DocOrder`";
        $ResCtListDoc=fexecute($SqlCtListDoc);
        $Count=0;
        while($RowCtListDoc=farray_fetch($ResCtListDoc))
        {
            extract($RowCtListDoc);

            $ArrDcmDocCondi=array_filter(explode('|',$DcmDocCondi));
            
            $VarForOtherthnIndia='';
            if($StuNationality!='77')
            {
                $VarForOtherthnIndia='4';
            }


                // echo '<br>'.$DocName.' = '.$$Extra1;
                    if(in_array($$Extra1,$ArrDcmDocCondi))
                    {
                      
                       $docName[] =  $DocName;
                       $Did[] = $DocId;
                       $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                    }
                    
                    elseif(in_array('NA',$ArrDcmDocCondi) and !empty($$Extra1))
                    {
                     
                      $docName[] =  $DocName;
                      $Did[] = $DocId;
                      $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                    }
                    elseif(empty($Extra1))
                    {
                     
                       $docName[] = $DocName;
                       $Did[] = $DocId;
                       $ArrIsComp[] = array_filter(explode('|',$DcmIsComp));
                    }
        }

        // echo "<pre>";
        // print_r($docName);
          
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

        foreach ($Did as $key => $DocId) {
        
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

                    // For Compulsory mark
                    foreach ($ArrIsComp[$key] as $Markkey => $CompMark) { 
                        if ($CompMark == 1) { ?>
                            <span style="color: red;"> * </span>
                        <? }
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
                            }

                            // if (AUTO_FILE_UPLOAD != 'false')
                            if ($DcmSchUpd == 1)
                            { ?>
                                <input type="hidden" value="<? echo $StuDocRmk; ?>" name="HRmkTxt<? echo $DocId; ?>" id="HRmkTxt<? echo $DocId; ?>" />
                                <input type="text" value="<? echo $StuDocRmk; ?>" name="RmkTxt<? echo $DocId; ?>" id="RmkTxt<? echo $DocId; ?>" class="DRmkText" style="<? echo $RmkTxtWidth; ?>" onkeyup="<? echo $RmkTxtOnkeyup; ?>" autocomplete="none" <? echo $RmkTxtDisabled; ?> />
                                <input type="button" name="ClrRmk<? echo $DocId;?>" id="ClrRmk<? echo $DocId;?>" value="Clear" class="btn btn-danger btn-xs DRmkBtn" onclick="return ClearRemark(<? echo $DocId; ?>);" style="<? echo $RmkClrBtnStyle; ?>">
                            <?  }else{ 

                                if ($StuFileName!=0)
                                { ?>
                                    
                                    <input type="hidden" value="<? echo $StuDocRmk; ?>" name="HRmkTxt<? echo $DocId; ?>" id="HRmkTxt<? echo $DocId; ?>" />
                                    <input type="text" value="<? echo $StuDocRmk; ?>" name="RmkTxt<? echo $DocId; ?>" id="RmkTxt<? echo $DocId; ?>" class="DRmkText" style="<? echo $RmkTxtWidth; ?>" onkeyup="<? echo $RmkTxtOnkeyup; ?>" autocomplete="none" <? echo $RmkTxtDisabled; ?> />
                                    <input type="button" name="ClrRmk<? echo $DocId;?>" id="ClrRmk<? echo $DocId;?>" value="Clear" class="btn btn-danger btn-xs DRmkBtn" onclick="return ClearRemark(<? echo $DocId; ?>);" style="<? echo $RmkClrBtnStyle; ?>">
                                <?  }
                            
                            } 
                        }
                        ?>
                </td>

                <?php 
                // if (AUTO_FILE_UPLOAD != 'false')
                if ($DcmSchUpd == 1)
                { ?>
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
                    if ($StuFileName!='' && $StuFileName!=0) {
                         $Chked = 'checked';
                    }else{
                        $Chked ='';
                    }
                
                ?>
                    <td style="text-align:center; vertical-align:middle;">
                        <input type="checkbox" name="Doc<? echo $DocId; ?>" id="Doc<? echo $DocId; ?>" value="1" <?=$Chked;?>>
                    </td>
                <? } ?>
              

             
                <?php  
                // if (AUTO_FILE_UPLOAD != 'false') {
                if ($DcmSchUpd == 1) {
                ?>
                    <td style="text-align:center; vertical-align:middle;">
                    <?
                        if($StuFileName!='')
                        {
                    ?>
                            <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="<? echo $DocName; ?>" data-id="<? echo $FileNameFinal.$StuFileName; ?>" title="View Document">
                                View
                            </a>
                            
                            <?
                            if($PERSONAL_EntrySTAT== 6 )
                            { ?>
                                <b><? echo "|"; ?></b>
                                <a href="#" onclick='return ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelDoc","<? echo $StuDocId; ?>");' style="color:red; text-decoration:none;">
                                    Delete
                                </a><?
                            }?>
                    <?  
                        }
                    ?>
                    </td>

                <?php } 
                // echo "<pre>";
                // print_r($ArrIsComp);

                    // to get compulsory value
                    foreach ($ArrIsComp[$key] as $Comkey => $Comvalue) { ?>
                        <input type="hidden" name="ArrDocComp[]" id="ArrDocComp[]" 
                        value="<? echo $Comvalue; ?>" />
                    <? }
                ?>
                <!-- Document Id -->
                <input type="hidden" name="ArrAllDocId[]" id="ArrAllDocId[]" 
                value="<? echo $DocId; ?>" />
                <!-- Documnet Name -->
                <input type="hidden" name="ArrAllDocName[]" id="ArrAllDocName[]" 
                value="<? echo $docName[$key]; ?>" />
                </tr> 
                
             
                <? 
                if($StuDocId!="" and $StuFileName!='')
                {
                ?>
                    <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]" value="<? echo $DocId; ?>" />
                    <input type="hidden" name="ArrStuDocIdUploaded[]" id="ArrStuDocIdUploaded[]" value="<? echo $StuDocId; ?>" />
                <?
                }
        }
        ?>
            <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]" 
            value="BLANK" />
            <input type="hidden" name="ArrStuFileDocIdUploaded[]" id="ArrStuFileDocIdUploaded[]" 
            value="BLANK" />

            <!-- Uploading Documnet is type FILE OR CheckBox -->
            <input type="hidden" name="UploadType" value="<?=$DcmSchUpd;?>">
        <tr>
        </tr>
    </tbody>
</table>