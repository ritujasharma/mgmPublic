<?php
        
if ($ShowInPDF == 1) 
{ 
    $DocColSpan = "colspan='3'"; 
    $TableStyle = 'width="100%" style="font-size: 15px; border-collapse: collapse; margin: 10px 0px;" border="1"';
    $TdWdth='';
}
else
{ 
    $TableStyle = 'border="1" width=100% class="table table-bordered"'; 
    $DocColSpan=''; 
    $TdWdth = 'width="15%"';
}
$ViewMode='';
if($SpclId!='undefined')
{
    $ArrSpclId=array_filter(explode('|',$SpclId));
    $DecodedJsonQualMArks=base64_decode($ArrSpclId[1]);
    $ViewMode=$ArrSpclId[2];
    $ViewModeStuQualId=$ArrSpclId[3];//used only for view mode
    $AutoStuQualId=$ArrSpclId[4];//used only for view mode
    if($ViewMode=='ViewMode')
    {
        /*
            This page is included in  ( tab based form ) TabStudRegFormPdf.php 
            Do not show in Registration PDF
        */
        if ($ShowInPDF != 1) 
        {
            $ArrStuQualificationFields=['StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualCgpi','StuUniqId'];
            $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuQualId`='$AutoStuQualId' AND `StuStat`='1' AND `EntryStat`='E' limit 1 ";
            $ResTabStuQualification=fexecute($SqlTabStuQualification);
            $Count=0;
            $RowTabStuQualification=farray_fetch($ResTabStuQualification);
            
            extract($RowTabStuQualification);
            if(is_numeric($StuQualName))
            {
                if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
                {
                    $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
                }
                else{
                    $StuQualCoName=get_val("select CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
                }
            }
            else
            {
                $StuQualCoName=$StuQualName;
            }
            if(is_numeric($StuQualUni))
            {
                $StuQualUniName=get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
            }
            else
            {
                $StuQualUniName=$StuQualUni;
            }
            if(is_numeric($StuQualClg))
            {
                $StuQualClg=get_val("select CgName from Colleges where CgId='$StuQualClg' limit 1","CgName");
            }
            else
            {
                $StuQualClg=$StuQualClg;
            }
            $StuQualClass=get_val("select CdDesc from codes where CdId='$StuQualClass' and CdType='ClTTPE' limit 1","CdDesc");
            $StuQualGrade=get_val("select CdDesc from codes where CdId='$StuQualGrade' and CdType='GRD' limit 1","CdDesc");
            ?>
            <table <?php echo $TableStyle; ?> >
                <tr>
                    <td><b> <? echo $LabelForQualiName;?> </b> :   <? echo $StuQualCoName;?></td>
                    <td colspan="2"><b> Board / University :</b> <? echo $StuQualUniName; ?></td>
                    
                </tr>
                <tr>
                    <?php
                    if(SHOW_COLLEGE_NAME=='1')
                    {
                        ?><td colspan="3"><b> College / School Name  :</b> <? echo $StuQualClg; ?></td><?
                    }?>
                </tr>
                <tr>
                    <td><b> Year Of Passing </b> :   <? echo $StuQualPassYr;?></td>
                    <td><b> <? echo $LabelForRgNo;?>:</b> <? echo $StuQualRgNo; ?></td>
                    <td><b> Seat Number  :</b> <? echo $StuQualSeatNo; ?></td>
                </tr>
                <tr>
                    <td><b> Obtained Marks  </b> :   <? echo $StuQualMarksObt;?></td>
                    <td><b> Total Marks :</b> <? echo $StuQualMarksTot; ?></td>
                    <td><b> Percentage  :</b> <? echo $StuQualPercent; ?></td>
                </tr>
                <tr>
                    <td><b> Grade   </b> :   <? echo $StuQualGrade;?></td>
                    <td><b> CGPI :</b> <? echo $StuQualCgpi; ?></td>
                    <td><b> Class / Division   :</b> <? echo $StuQualClass; ?></td>
                </tr>
                <tr>
                    <td><b> Place   </b> :   <? echo $StuQualPlace;?></td>
                    <td colspan="2"><b> Attach Board / Degree Marksheet  :</b> <? 
                        $DocFile="../uploads/".$StuUniqId."/".$StuQualDoc;
            
                        if($StuQualDoc!='' and file_exists($DocFile))
                        {?>
                            <a href="<? echo  $DocFile;?>" target="_BLANK" style="color:green;"> View  </a><?
                        }?>
                    </td>
                    
                </tr>
            </table>
            <?php
        } //mamta
        // Do not show in Registration PDF ( tab based form ) TabStudRegFormPdf.php

        $ElgCoMustJson=get_val("select ElgCoMustJson from `CoursesElg` where $ConditionCouElg AND ElgCoPId='$ViewModeStuQualId' and ElgCoStat='1' and EntryStat='E' limit 1","ElgCoMustJson");

        }
        $DecodedQualMArksJson=json_decode($DecodedJsonQualMArks);
        
        // Mamta
        if ($ShowInPDF == 1) 
        {
            unset($ArrSummationOfVertiTot);
            unset($ArrSummationOfHorizTot);
            unset($DecodedArrResultStat);
            unset($DecodedArrExtraDetails);
            unset($ArrForVerticalTotKeysFromObject);
            unset($ArrForHorizTotKeysFromObject);
            unset($AssociArrForHorizontalTot);
            unset($AssociArrForVerticalTot);
            unset($ArrRowName);
            unset($ArrColName);
            unset($ArrRowValRand);
            unset($ArrColValRand);
            unset($ArrForVerticalTot);
            unset($ArrForHorizontalTot);
            unset($ArrForResultStat);
            unset($ArrForExtraDetails);
        }
        // Mamta
        foreach($DecodedQualMArksJson as $DecodeId=> $ArrDecQualMarks)
        { 
            
            if(empty($ArrSummationOfVertiTot)){ $ArrSummationOfVertiTot=$DecodedQualMArksJson[$DecodeId]->ArrSumOfVertiTot; }
            if(empty($ArrSummationOfHorizTot)){ $ArrSummationOfHorizTot=$DecodedQualMArksJson[$DecodeId]->ArrSumOfHorizTot; }
            if(empty($DecodedArrResultStat)){$DecodedArrResultStat=$DecodedQualMArksJson[$DecodeId]->ArrResultStat;}
            if(empty($DecodedArrExtraDetails)){$DecodedArrExtraDetails=$DecodedQualMArksJson[$DecodeId]->ArrExtraDetails;}
            $ArrPercentage=$DecodedQualMArksJson[$DecodeId]->Percentage;
        } 
        
        $JsonDecodedCoMust=json_decode($ElgCoMustJson);

        $RowCount=$JsonDecodedCoMust[0]->RowCount;
        $ColCount=$JsonDecodedCoMust[0]->ColCount;
        $ArrRowName=$JsonDecodedCoMust[1]->ArrRowName;
        $ArrColName=$JsonDecodedCoMust[1]->ArrColName;
        $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
        $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;
        $ArrForVerticalTot=$JsonDecodedCoMust[3]->ArrForVerticalTot;
        $ArrForHorizontalTot=$JsonDecodedCoMust[3]->ArrForHorizontalTot;
        $ArrForResultStat=$JsonDecodedCoMust[4]->ArrResultStat;
        $ArrForExtraDetails=$JsonDecodedCoMust[5]->ArrExtraDetails;
        
        unset($IsConfigureResStat);
        unset($QualiValOfResStat);
        unset($IsSeatNo);
        unset($IsPASSYR);
        for($r=0;$r<$RowCount;$r++)
        {
            $IsSeatNo[]=$ArrForExtraDetails->$ArrRowValRand[$r]->SEATNO;
            $IsPASSYR[]=$ArrForExtraDetails->$ArrRowValRand[$r]->PASSYR;
            $CheckReId='ResultStat_'.$ArrRowValRand[$r];
            $IsConfigureResStat[$ArrRowValRand[$r]]=$ArrForResultStat->$CheckReId;
            $QualiValOfResStat[$ArrRowValRand[$r]]=$DecodedArrResultStat->$CheckReId;
           
            ?>
            <input type="hidden" name="IsConfigureResStat[<? echo $ArrRowValRand[$r];?>]" value="<? echo $ArrForResultStat->$CheckReId;?>">
            <?
        }
        $IsSeatNo=array_filter($IsSeatNo);
        $IsPASSYR=array_filter($IsPASSYR);
       
       

        $ArrForVerticalTotKeysFromObject = array_keys(get_object_vars($ArrForVerticalTot));
        $ArrForHorizTotKeysFromObject = array_keys(get_object_vars($ArrForHorizontalTot));
        $AssociArrForHorizontalTot = (array) $ArrForHorizontalTot;
        $AssociArrForVerticalTot = (array) $ArrForVerticalTot;
        $CounterMIn=0;
        foreach($JsonDecodedCoMust as $Index => $ArrJsonMust)
        {
            $JsonDecodedRCCompData=$JsonDecodedCoMust[$Index]->Config;//compulsory patch
           
            if($JsonDecodedRCCompData->Min=='1') {$CounterMIn++;  }
        }
        if($CounterMIn ==0){unset($ArrForObtMinMax['Min']);}
        
    }
    if(!empty($RowCount) and !empty($ColCount))
    { 
        ?>
        <table <?php echo $TableStyle; ?> >
            <tr>
                <td> Head Name </td><?
                if(in_array('1',$IsConfigureResStat))
                {
                    echo '<td rowspan="2" align="center"> Result Status </td>';
                }
                
                for($c=0;$c<$ColCount;$c++)
                {
                    $RandForCol=$ArrColValRand[$c];
                    ?><td colspan='<? echo count($ArrForObtMinMax);?>' align="center">  <?echo $ArrColName[$c];?> </td><?
                }
                if(sizeOf(array_filter($AssociArrForHorizontalTot)) >'0')
                {
                    ?><td colspan="<? echo count($ArrForObtMinMax);?>" align="center">Total</td><?
                }
                $ParamForPassYr=0;
                $ParamForSeat=0;
                
                if(!empty($IsSeatNo))
                {
                    $ParamForSeat=1; echo '<td rowspan="2" align="center" $TdWdth> Seat Number</td>';
                }
                if(!empty($IsPASSYR))
                {
                    $ParamForPassYr=1; echo '<td rowspan="2" align="center" >Year Of Passing</td>';
                }
                ?>
                <td colspan="3" rowspan="2" align="center">Attachment</td><?
               ?>
            </tr>
            <tr>
                <td  > Year / Semester Name </td> <?
                for($c=0;$c<$ColCount;$c++){ foreach($ArrForObtMinMax as $ObtMinMax) {?><td align="center"><? echo $ObtMinMax;?></td><? }}
                if(sizeOf(array_filter($AssociArrForHorizontalTot)) >'0')
                {
                foreach($ArrForObtMinMax as $ObtMinMax) {?><td align="center"><? echo $ObtMinMax;?></td><? }}?>
            </tr>
            <?
            for($r=0;$r<$RowCount;$r++)
            {
                $RandForRow=$ArrRowValRand[$r];
                ?>
                <tr>
                    <td><?echo $ArrRowName[$r];?> </td>
                    <?
                    if(in_array('1',$IsConfigureResStat))
                    {
                        ?>
                        <td align="center"><?
                        if($IsConfigureResStat[$RandForRow]=='1')
                        {
                            if($ViewMode=='ViewMode')
                            {
                                echo get_val("SELECT CdDesc FROM `codes` where CdType='RESULTSTAT' and CdId='$QualiValOfResStat[$RandForRow]' limit 1","CdDesc");
                            }
                            else
                            {
                                SelectCodes($condition,'1',$m_bootstrap_css,"ResultStat_".$RandForRow,'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","DisabledRow","'.$RandForRow.'|1");',$compl,$label,'RESULTSTAT',$disabled,$multicheckbox,$CustomComboVal,$size);
                                $ResultStatVal=$QualiValOfResStat[$RandForRow];
                                if(empty($ResultStatVal))
                                {
                                    $ResultStatVal='1';
                                }
                                ?> <script> $('#ResultStat_<? echo $RandForRow;?>').val('<? echo $ResultStatVal;?>');
                                ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","DisabledRow","<? echo $RandForRow.'|0';?>");</script><?
                            }
                        }
                        ?></td><?
                    }
                    for($c=0;$c<$ColCount;$c++)
                    {
                        $RandForCol=$ArrColValRand[$c];
                        foreach($JsonDecodedCoMust as $Index => $ArrJsonMust)
                        {
                            if($JsonDecodedCoMust[$Index]->RowValRand==$RandForRow and $JsonDecodedCoMust[$Index]->ColValRand==$RandForCol AND $JsonDecodedCoMust[$Index]->RowId==$r and $JsonDecodedCoMust[$Index]->ColId==$c)
                            { 
                                $JsonDecodedRCCompData=$JsonDecodedCoMust[$Index]->Config;
                            }
                        }
                       
                        foreach($DecodedQualMArksJson as $DecodeId=> $ArrDecQualMarks)
                        {
                           
                            if($DecodedQualMArksJson[$DecodeId]->RowValRand==$RandForRow and $DecodedQualMArksJson[$DecodeId]->ColValRand==$RandForCol AND $DecodedQualMArksJson[$DecodeId]->RowId==$r and $DecodedQualMArksJson[$DecodeId]->ColId==$c)
                            {
                                $JsonDecodedQualMarks=$DecodedQualMArksJson[$DecodeId]->Config;
                            }
                        }
                       
                        foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
                        {
                            $RandForCol=$ArrColValRand[$c];
                            $ChkBoxName=$RandForRow.'_'.$RandForCol.'_'.$Index1;
                            $Comp=$JsonDecodedRCCompData->$Index1;
                            
                            $HidVertiTotName=$RandForCol.'_'.$Index1.'_TotalHid';
                            $HidVertiTotId=$RandForRow.'_'.$RandForCol.'_'.$Index1.'_TotalVHid';

                             $HidHorizTotName=$RandForRow.'_'.$Index1.'_TotalHid';
                            $HidHorizTotId=$RandForRow.'_'.$RandForCol.'_'.$Index1.'_TotalHHid';
                           
                            $VertiTotId=$RandForCol.'_'.$Index1.'_Total';
                            $HorizTotId=$RandForRow.'_'.$Index1.'_Total';

                           $InputFieldToSaveVertiTotMarks=$ArrForVerticalTotKeysFromObject[$c].'_'.$Index1;
                           $InputFieldToSaveHoriTotMarks=$ArrForHorizTotKeysFromObject[$r].'_'.$Index1;

                            
                            $SplPara=$ChkBoxName.'|'.$HidVertiTotId.'|'.$VertiTotId.'|'.$HidVertiTotName.'|'.$JsonDecodedRCCompData->VTOT."|".$HorizTotId."|".$JsonDecodedRCCompData->HTOT.'|'.$HidHorizTotName.'|'.$HidHorizTotId.'|'.$InputFieldToSaveVertiTotMarks.'|'.$InputFieldToSaveHoriTotMarks;
                            $GetValueOfEnteredMarks[$ChkBoxName]=$JsonDecodedQualMarks->$Index1;
                            ?>
                            <input type="hidden" name="ArrOfCompTextName[]" value="<? echo $ChkBoxName;?>" >
                            <input type="hidden" name="ArrOfCompValue[]" value="<? echo $Comp;?>" >
                            <td align="center" > 
                                <?
                                if($ViewMode=='ViewMode')
                                {
                                    echo $JsonDecodedQualMarks->$Index1;
                                    ?><script> 
                                     $('.<? echo $ChkBoxName.$ViewModeStuQualId; ?>').attr('type', 'hidden'); 
                                     $('.Attach<? echo $RandForRow.$ViewModeStuQualId; ?>').attr('type', 'hidden'); 
                                     $('.StarMarked<? echo $RandForRow.$ViewModeStuQualId;?>').css('display', 'none'); 
                                     </script><?
                                }
                                else
                                { ?>
                                    <input type="number" style="width:100%" name="<? echo $ChkBoxName; ?>" id="<? echo $ChkBoxName; ?>" value='<? echo $JsonDecodedQualMarks->$Index1;?>' onchange='ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowSummation","<? echo $SplPara ?>");' class="<? echo $ChkBoxName.$ViewModeStuQualId; ?>" > 
                                    
                                    <input type="hidden" name="HiddenObtMinMax[]" value="<? echo $Index1; ?>"> 
                                    
                                    <input type="hidden" name="<? echo $HidVertiTotName.'[]';?>" id="<? echo $HidVertiTotId;?>" value="<? if($JsonDecodedRCCompData->VTOT=='1'){ echo $JsonDecodedQualMarks->$Index1; }?>">
                                    
                                    <input type="hidden" name="<? echo $HidHorizTotName.'[]';?>" id="<? echo $HidHorizTotId;?>" value="<? if($JsonDecodedRCCompData->HTOT=='1'){ echo $JsonDecodedQualMarks->$Index1; }?>"><?

                                }?>
                            </td> <?
                        }
                    } 
                    $AttachmentPath='';
                    $AttachmentPath=$JsonDecodedQualMarks->Doc;
                    if(sizeOf(array_filter($AssociArrForHorizontalTot)) >'0')
                    {
                        foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
                        {
                            $ArrIsHorizTotId=$ArrForHorizTotKeysFromObject[$r].'_'.$Index1;
                            $ArrIsHorizTotValue=$ArrSummationOfHorizTot->$ArrIsHorizTotId;
                            ?><td align="center" > 
                                <span id="<? echo $RandForRow.'_'.$Index1.'_Total';?>"> <? echo $ArrIsHorizTotValue;?> </span>  
                                <?if($ViewMode!='ViewMode')
                                {  
                                    ?><input type="hidden"  name="ArrIsHorizTot[<? echo $ArrIsHorizTotId;?>]"  id="<? echo $ArrIsHorizTotId;?>"  value="<? echo $ArrIsHorizTotValue;?> "><?
                                }?>
                            </td><?
                        }
                    }
                    $SeatNumber=$DecodedArrExtraDetails->$RandForRow->SEATNO;
                    $PassYear=$DecodedArrExtraDetails->$RandForRow->PASSYR;
                    
                    if($ViewMode=='ViewMode')
                    {
                        if(!empty($IsSeatNo))
                        {
                            ?>
                            <td align="center" id="LblSEATNO<? echo $RandForRow;?>">
                                <?php 
                                    if ($ShowInPDF == 1) { echo $SeatNumber; }
                                ?>
                            </td>
                            <?
                        }
                        if(!empty($IsPASSYR))
                        {
                            $CustomEndYr=date("Y"); ?>
                            <td align="center" id="LblPASSYR<? echo $RandForRow;?>">
                                <?php 
                                    if ($ShowInPDF == 1) { echo $PassYear; }
                                ?>
                            </td>
                            <?
                        }?>
                        <script>
                            $('#LblSEATNO<? echo $RandForRow;?>').text('<? echo $SeatNumber;?>');
                            $('#LblPASSYR<? echo $RandForRow;?>').text('<? echo $PassYear;?>');
                        </script><?
                    }
                    else
                    {
                        if(!empty($IsSeatNo))
                        {?>
                            <td align="center"><? 
                                if(!empty($ArrForExtraDetails->$RandForRow->SEATNO))
                                {?>
                                    <input type="text" name="SEATNO<? echo $RandForRow;?>" id="SEATNO<? echo $RandForRow;?>" style="width:100%"> <?
                                }?>
                            </td><?
                        }
                        if(!empty($IsPASSYR))
                        {?>
                            <td align="center" ><?
                                if(!empty($ArrForExtraDetails->$RandForRow->PASSYR))
                                {
                                    $DefinedStrtYr=date("Y",strtotime($StuBirthDate));
                                    $CustomEndYr=date("Y");
                                    Select_PassYear('','PASSYR'.$RandForRow,$StuQualPassYr,$disabled,$session_start,'','',$required,'0', '',$CustomEndYr,$DefinedStrtYr,'1');
                                } 
                            echo '</td>';
                        }?>
                        <script>
                            $('#SEATNO<? echo $RandForRow;?>').val('<? echo $SeatNumber;?>');
                            $('#PASSYR<? echo $RandForRow;?>').val('<? echo $PassYear;?>');
                        </script><?
                    }
                     
                    if ($ShowInPDF != 1) 
                    { 
                        ?>
                        <td style="border-right-style: none;"> 
                            <?if($JsonDecodedRCCompData->Doc=='1')
                            { 
                                ?><span style='color:red;' class='StarMarked<? echo $RandForRow.$ViewModeStuQualId;?>' id="StarMarked<? echo $RandForRow; ?>">*</span><?
                            }?>
                        </td>
                        <td style="border-left-style: none;border-right-style: none;"> 
                            <input type="file" name="Attach<? echo $RandForRow; ?>" id="Attach<? echo $RandForRow; ?>" class="Attach<? echo $RandForRow.$ViewModeStuQualId; ?>"> 
                        </td>
                        <?php 
                    }
                    ?>
                    <td style="border-left-style: none;"<?php echo $DocColSpan; ?> > <? 
                        $DocFile="../uploads/".$StuUniqId."/".$AttachmentPath;
            
                        if($AttachmentPath!='' and file_exists($DocFile) )
                        {
                            if($ViewMode=='ViewMode')
                            {?>
                                <a href="<? echo $DocFile;?>"  title="View Document" target="_BLANK" style="color:green;text-decoration:none;">
                                View </a><?
                            }
                            else
                            {?>
                                <a href="#" class="ModalDocumentViewerEdu" style="text-decoration:none;text-color:green !important;" data-toggle="modal" data-target="#ModalViewEdu<? echo $StuQualId; ?>" data-prod-id="<? echo $AttachmentPath; ?>" data-id="<? echo $DocFile;?>" title="View Document" id="Attachment<? echo $RandForRow; ?>">
                                View </a> 
                                <input type="hidden" name="HidAttach<? echo $RandForRow; ?>" value="<? echo $AttachmentPath;?>"> <?
                            }
                        }?>
                    </td>
                </tr>
                <?
            }

            if(sizeOf(array_filter($AssociArrForVerticalTot)) >'0')
            {
              ?>
                <tr>
                    <td <? if(in_array('1',$IsConfigureResStat)){ ?>colspan="2" <? }?>>Total</td>
                    <? 
                    for($c=0;$c<$ColCount;$c++)
                    {
                        $RandForCol=$ArrColValRand[$c];
                        foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
                        {
                            $ArrIsVertiTotId=$ArrForVerticalTotKeysFromObject[$c].'_'.$Index1;
                            $ArrIsVertiTotValue=$ArrSummationOfVertiTot->$ArrIsVertiTotId;
                           ?><td  align="center">  

                            <span id="<? echo $RandForCol.'_'.$Index1.'_Total';?>"> <? echo $ArrIsVertiTotValue; ?> </span>
                            <?if($ViewMode!='ViewMode')
                            {?>
                                <input type="hidden"  name="ArrIsVertiTot[<? echo $ArrIsVertiTotId?>]"  id="<? echo $ArrIsVertiTotId;?>"  value="<? echo $ArrIsVertiTotValue; ?>"><?
                            }?>
                            </td><?
                        }
                    }?>
                    <td colspan="<? echo count($ArrForObtMinMax)+3+$ParamForPassYr+$ParamForSeat?>"></td>
                </tr>
                <tr>
                    <td <? if(in_array('1',$IsConfigureResStat)){ ?>colspan="2" <? }?>> Percentage</td><?php
                    for($c=0;$c<$ColCount;$c++)
                    {
                        $Percentage='';
                        $Percentage=$ArrPercentage->$ArrForVerticalTotKeysFromObject[$c];
                      
                        $PercentId=$ArrForVerticalTotKeysFromObject[$c];
                        ?><td  align="center" colspan="<? echo count($ArrForObtMinMax)?>"> 
                            <span  id="<?php echo $PercentId;?>" > <? echo $Percentage; ?> </span> 
                            <?if($ViewMode!='ViewMode')
                            {?>
                                <input type="hidden" name="ArrPercentage[<?php echo $PercentId;?>]" id="Hid<?php echo $PercentId;?>" value="<?php echo $Percentage;?>"><?
                            }?>
                        </td><?
                    }?>
                    <td colspan="<? echo count($ArrForObtMinMax)+3+$ParamForPassYr+$ParamForSeat;?>"></td>
                </tr>
                <?
            }
            ?>   
            </table> 
        <?
    }