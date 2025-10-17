<?php
$PRNNO='';
if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount))
{ 
    $PRNNO=$ValuesFromCodes['PRVEXM_IDE_'.$JsonArrOfMarkSheetShowValue->PRVEXM_IDE];
}
$PRNNO=$PRNNO.$PROV_PRN_IDENTIFIER.$RgNo;

$ParameterWisedStudentInfo=array("SCN"=>$CandidateName,"SMN"=>$Mother,"SSRN"=>$ArrEfStateNo[$LastIdOfEfStateNo],"SFN"=>$Father,"SEXAM"=>$ExamMaster[$EmId],"SPC"=>$CoName,"SPRN"=>$PRNNO,"SSEN"=>$EfRollNo,"SCLGNAME"=>$ArrClgMasterName[$EfCgId] ." (".$ArrClgMasterCode[$EfCgId].")","SEXMCENTER"=>$ArrClgMasterName[$EfCent] . " (".$ArrClgMasterCode[$EfCent].")","SBRANCH"=>$BrName,"SSPECIALIZATION"=>$ArrOpSpecial[$OpCode],"SCLGNAMEONLY"=>$ArrClgMasterName[$EfCgId],"SFC"=>$FacName,"SEXMNAME"=>$ExmShrtName,"SCLGCODEONLY"=>$ArrClgMasterCode[$EfCgId]);

// Mamta
$HeaderContUpperOrLowerLetter = $JsonArrOfMarkSheetShowValue->HeadContLcUc;
// To show Header content in Upper/Lower case
if ($HeaderContUpperOrLowerLetter == 'UC') 
{
    foreach ($ParameterWisedStudentInfo as $HeadIn => $HeadVal) 
    {
        $ParameterWisedStudentInfo[$HeadIn] = strtoupper($HeadVal);
    }
}

if (PARAM_CONFIG_MODE == 'BATU') {$ShowColanWithValue = " : "; }
else{ $ShowColanWithValue = ""; }

$HeaderContLineHeight = $JsonArrOfMarkSheetShowValue->MarksContHeight;
if (!empty($HeaderContLineHeight)) { $CtsSty = "style='line-height:".$HeaderContLineHeight."'"; }
else{ $CtsSty = ""; }

if( $RightCustomColumn=='SQRCODE' or $LeftCustomColumn=='SQRCODE') 
{
    $errorCorrectionLevel ='L';   //array('L','M','Q','H')
    $matrixPointSize = 4;
    unset($QRData);
    $QRData=array("Name"=>$Name,"Father"=>$Father,"Mother"=>$Mother,"PRN"=>$RgNo,"Month"=>$Exmmonth,"Year"=>$Exmyear,"SeatNo"=>$EfRollNo);
    $QRData=json_encode($QRData);
    if($_SESSION['UsrRoleId']!='R2')
    {
        $QRData=custom_encrypt($QRData);
    }
    
    $filename='';
     $filename = $PNG_WEB_DIR.'QR_Marksheet_'.$EfId.'.png';
    QRcode::png($QRData, $filename, $errorCorrectionLevel, $matrixPointSize, 2);   
   
    $ParameterWisedStudentInfo['SQRCODE']=$filename;
}
$ParameterWisedStudentInfo['SCPHOTO']=$ProfilePath;
  
?>
    <div width="100%" style="float: left;">
        <?if($LeftCustomColumn!='NA' and !empty($LeftCustomColumn))
        {?>
            <div width="10%" style="float: left;" height="2%">
                <?echo '<img width="100px" height="80px" style="vertical-align:top;" src="'.$ParameterWisedStudentInfo[$LeftCustomColumn].'" />';?>
            </div> <?            
        } 
        if(($LeftCustomColumn=='NA' or empty($LeftCustomColumn)) and ($RightCustomColumn=='NA' or empty($RightCustomColumn)) ) 
        {
            $TableWidth="100%";
        }
        else 
        {
            $TableWidth="80%";  
        }?>
        <div width="<? echo $TableWidth;?>" style="float: left;" height="2%">
          <?php
            foreach($ArrForSubHeaderConfig as $SubHeaderConfig)
            {
                $ArrForColList=$SubHeaderConfig[ColumnName];
                $ArrForColumnLabel=$SubHeaderConfig[ColumnLabel];
                $ArrForCustomBoldField=$SubHeaderConfig[CustomBoldField];
                $ArrForColumnValueWidth=$SubHeaderConfig[ColumnValueWidth];
                $ArrForColumnWidth=$SubHeaderConfig[ColumnWidth]; 
                $ColspanValue=$NotDefinedValueWidth=$NotDefinedWidth='';
                
                if(sizeof($ArrForColList)!=max($ArrToCheckMaxColumnNo))
                {
                    $ColspanValue=((max($ArrToCheckMaxColumnNo)-sizeof($ArrForColList))*2 )+1;
                }?>
                <table border="0" style="border-collapse: collapse;font-style:Arial;" class="MiddleTbl" width="100%">
                    <tbody>
                        <tr> <?php
                            foreach($ArrForColList as $Index => $ArrForColList)
                            { 
                                $CusBoldField=$ArrForCustomBoldField[$Index];
                                $labelWidth=$labelValueWidth='';
                                $labelWidth=$ArrForColumnWidth[$Index]; 
                                $labelValueWidth=$ArrForColumnValueWidth[$Index];
                                ?>  
                                <td 
                                    <?php if(!empty($labelWidth)){ echo "width=".$labelWidth."%"; } ?>
                                    <?php echo $CtsSty; ?>  
                                > 
                                    <?php
                                    if($CusBoldField=='BFVN'){ echo "<b>";}
                                    if($CusBoldField=='BFN'){ echo "<b>";}
                                        
                                        if($ArrForColumnLabel[$Index]!='NA'){ echo $ArrForColumnLabel[$Index];}
                                    if($CusBoldField=='BFN'){ echo "</b>";}
                                    if($CusBoldField=='BFVN'){ echo "</br>";}
                                    ?>   
                                </td> 
                                <td <?php if(!empty($labelValueWidth)){ echo "width=".$labelValueWidth."%";} ?> colspan="<?php echo $ColspanValue;?>" > 
                                    <?php
                                    if($CusBoldField=='BFVN'){ echo "<b>";}
                                    if($CusBoldField=='BFV'){ echo "<b>";}
                                        if($ParameterWisedStudentInfo[$ArrForColList]!='NA')
                                        {
                                            if (!empty($ParameterWisedStudentInfo[$ArrForColList])) 
                                            {
                                                echo $ShowColanWithValue.$ParameterWisedStudentInfo[$ArrForColList];
                                            }
                                        }
                                    if($CusBoldField=='BFV'){ echo "</b>";}
                                    if($CusBoldField=='BFVN'){ echo "</b>";}?>
                                </td><?php
                            } ?>
                        </tr>
                    </tbody>
                </table><?php
            }
            ?>
        </div>
        <?php
        if($RightCustomColumn!='NA' and !empty($RightCustomColumn))
        {?>
            <div width="10%" style="float: left;" height="2%"> <?php
                echo '<img width="100px" height="80px" style="vertical-align:top;" src="'.$ParameterWisedStudentInfo[$RightCustomColumn].'" />'; ?>
            </div> <?php     
        }?>
    </div>       
