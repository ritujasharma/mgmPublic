


<?
$PRNNO='';
if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount))
{ 
    $PRNNO=$ValuesFromCodes['PRVEXM_IDE_'.$JsonArrOfMarkSheetShowValue->PRVEXM_IDE];
} 
$PRNNO=$PRNNO.$PROV_PRN_IDENTIFIER.$RgNo;
$ParameterWisedStudentInfo=array("SCN"=>$CandidateName,"SMN"=>$Mother,"SSRN"=>$ArrEfStateNo[$LastIdOfEfStateNo],"SFN"=>$Father,"SEXAM"=>$ExamMaster[$EmId],"SPC"=>$CoName,"SPRN"=>$PRNNO,"SSEN"=>$EfRollNo,"SCLGNAME"=>$ArrClgMasterName[$EfCgId] ." (".$ArrClgMasterCode[$EfCgId].")","SEXMCENTER"=>$ArrClgMasterName[$EfCent] . " (".$ArrClgMasterCode[$EfCent].")","SBRANCH"=>$BrName);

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

<table width="100%">
    <tr><?
        if($LeftCustomColumn!='NA' and !empty($LeftCustomColumn))
        {?>
            <td>
                <table class="table table-bordered" style="height: 116px;" >
                    <tr>
                        <td rowspan="3" style="vertical-align: middle !important;">
                            <?
                            echo '<img width="100px" height="80px" style="vertical-align:top;" src="'.$ParameterWisedStudentInfo[$LeftCustomColumn].'" />';?>
                        </td>
                    </tr>
                </table>
            </td><?
        } ?>
        <td><?
            foreach($ArrForSubHeaderConfig as $SubHeaderConfig)
            {
                $ArrForColList=$SubHeaderConfig[ColumnName];
                $ArrForColumnLabel=$SubHeaderConfig[ColumnLabel];
                $ArrForCustomBoldField=$SubHeaderConfig[CustomBoldField];
                $ArrForColumnWidth=$SubHeaderConfig[ColumnWidth]; ?> 
                <table border="0" width="100%" style="font-style:Arial;font-size:10px;">
                    <tbody>
                        <tr> <?
                            foreach($ArrForColList as $Index => $ArrForColList)
                            { 
                                $CusBoldField=$ArrForCustomBoldField[$Index];?>    
                                <td width="<? echo $ArrForColumnWidth[$Index]."%"; ?>">
                                <? 
                                if($CusBoldField=='BFVN'){ echo "<b>";}
                                    if($CusBoldField=='BFN'){ echo "<b>";}
                                        echo $ArrForColumnLabel[$Index]." : ";
                                    if($CusBoldField=='BFN'){ echo "</b>";}
                                    if($CusBoldField=='BFV'){ echo "<b>";}
                                        echo  $ParameterWisedStudentInfo[$ArrForColList]; 
                                    if($CusBoldField=='BFV'){ echo "</b>";}
                                if($CusBoldField=='BFVN'){ echo "</b>";}
                                ?> </td> <?
                            } ?>
                        </tr>
                    </tbody>
                </table><?
            }?>
        </td>
        <td><?
            if($RightCustomColumn!='NA' and !empty($RightCustomColumn))
            {?>
                <table class="table table-bordered" style="height: 116px;" >
                    <tr>
                        <td rowspan="3" style="vertical-align: middle !important;"><?
                            echo '<img width="100px" height="80px" style="vertical-align:top;" src="'.$ParameterWisedStudentInfo[$RightCustomColumn].'" />';?>
                        </td>
                    </tr>
                </table> <?
            }?>
        </td>
    </tr>
</table> <?
   
if(PARAM_CONFIG_MODE=='HBSU1')
{

}
elseif(PARAM_CONFIG_MODE!='MGM')
{?>
    <table border="0" width="100%" style="margin-top:10px;font-style:Arial;font-size:10px;">
    <tbody>
        <tr>
            <? 
            if(in_array('SCN',$MarksheetWiseShowTyp))
            {?>
                <td width="12%" >Name of the Candidate :</td> <td  colspan="1"><b><? echo $CandidateName; ?> </b></td><?
            }else{?><td width="15%" ></td><td  colspan="1"></td><?}

            if(in_array('SMN',$MarksheetWiseShowTyp)) 
            {?>
                <td width="9%" >Mother's Name :</td> <td><b><? echo $Mother ; ?></b></td><?
            }else{?><td width="9%" ></td><td></td><?}
            
            if(in_array('SSRN',$MarksheetWiseShowTyp)) 
            { ?>
                 <td align="left" width="10%">Sr.No. :</td>  <td><b><? echo $ArrEfStateNo[$LastIdOfEfStateNo];?> </b></td><?
            }else{?><td width="10%" ></td><td></td><?}

            if(in_array('SCPHOTO',$MarksheetWiseShowTyp)) 
            {?>
                <td rowspan="4" style="text-align:right;" align="center">
                    <img style="vertical-align:top;" src="<? echo $ProfilePath;?> " width="120px" height="80px" />
                </td><?
            }?>
        </tr>
        
        <tr>
            <?if(in_array('SFN',$MarksheetWiseShowTyp))
            {?>
                <td width="15%" >Father Name :</td> <td  colspan="1"><b><? echo $Father; ?> </b></td><?
            }else{  $Blank21='<td  colspan="2"></td>';}?>
            <?if(in_array('SEXAM',$MarksheetWiseShowTyp))
            {?>
                <td width="15%" >Semester / Year :</td> <td  colspan="1"><b><? echo $ExamMaster[$EmId]; ?> </b></td><?
            }else{$Blank21='<td  colspan="2"></td>'; }
            echo $Blank2;?>
        </tr>
        <tr>
           <?
            $Blank2='';
            if(in_array('SPC',$MarksheetWiseShowTyp)) 
            {?>
                 <td> <? echo $CourseCaption;?> :</td> <td  ><b><? echo $CoName;?></b> </td><?
            }else{$Blank2='<td></td><td></td>';}

            if(in_array('SPRN',$MarksheetWiseShowTyp))
            {?>
                <td align="left">PRN :</td>
                <td><b><? 
                    if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount))
                    { 
                        echo $ValuesFromCodes['PRVEXM_IDE_'.$JsonArrOfMarkSheetShowValue->PRVEXM_IDE];
                    } 
                    echo $PROV_PRN_IDENTIFIER.$RgNo;?> </b>
                </td> <?
            }else{ $Blank2='<td></td><td></td>';}

            if(in_array('SSEN',$MarksheetWiseShowTyp)) 
            {?>
                 <td width="8%" ><?echo "Seat No. :";?></td> <td><b><?  echo $EfRollNo;?></b> </td><?
            }else{ $Blank2='<td></td><td></td>';}
            echo $Blank2;?>
        </tr>
        
        <tr><?
            if(in_array('SCLGNAME',$MarksheetWiseShowTyp))
            {?>
                <td> <? echo $CollegeCaption;?> Name :</td><td> <b><? echo $ArrClgMasterName[$EfCgId] ." (".$ArrClgMasterCode[$EfCgId].")";?></b> </td><?
            }else{?><td></td><td></td><?}

            if(in_array('SEXMCENTER',$MarksheetWiseShowTyp))
            {?>
                <td  align="left" >Exam Center :</td><td><b><? echo $ArrClgMasterName[$EfCent] . " (".$ArrClgMasterCode[$EfCent].")";?></b></td> <?
            }else{?><td></td><td></td><?}?>
        </tr> 
        </tbody>
    </table><?
}
else
{
    if(empty($EfRollNo) and in_array('SQRCODE',$MarksheetWiseShowTyp))
    {
        echo "<span style='color:red;'>Please Genrate Seat Number...! </span>";exit();
    }
    $CounterForRowSpan=1;?>
    <table border="0" width="100%" style="margin-top:10px;font-style:Arial;font-size:10px;">
    <tbody>
        <tr>
            <?if(in_array('SCPHOTO',$MarksheetWiseShowTyp)) 
            {?>
                <td rowspan="6" style="text-align:left;" width="12%" >
                    <img style="vertical-align:top;" src="<? echo $ProfilePath;?> " width="120px" height="80px" />
                </td><?
            }
            else
            {
                echo '<td rowspan="6" style="text-align:left;" width="12%" ></td>';
            }
            echo "<td  colspan='4'></td>";
            if(in_array('SQRCODE',$MarksheetWiseShowTyp)) 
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
                ?>
                <td rowspan="6" style="text-align:right;v-align:top" width="10%" >
                    <? echo '<img width="100px" height="80px" style="vertical-align:top;" src="'.$filename.'" />';?>
                </td><?
            }
            else
            {
                echo '<td rowspan="6" style="text-align:left;" width="12%" ></td>';
            }
            $CounterForRowSpan++;?>
        </tr>
        <?
            if(in_array('SSEN',$MarksheetWiseShowTyp) or in_array('SCN',$MarksheetWiseShowTyp))
            {
                echo "<tr>";
                if(in_array('SCN',$MarksheetWiseShowTyp))
                {?>
                    <td width="11%">Name of the Candidate </td> <td><b><? echo $CandidateName; ?> </b></td><?
                }
                else
                {
                    echo "<td colspan='2'></td>";
                }

                if(in_array('SSEN',$MarksheetWiseShowTyp)) 
                {?>
                    <td ><?echo "Seat No. "; ?></td> <td ><b><?  echo $EfRollNo;?></b> </td><?
                }
                else
                { 
                    $Blank21='<td colspan="2"></td>';
                }

                echo "</tr>";
                $CounterForRowSpan++;
            }
            
           
            if( in_array('SFN',$MarksheetWiseShowTyp)) 
            {?>
                <tr>
                    <? $CounterForRowSpan++;
                    if($CounterForRowSpan > 6){  echo '<td></td>';}
                    
                    if(in_array('SFN',$MarksheetWiseShowTyp))
                    {?>
                        <td >Father Name </td> <td colspan="3"><b><? echo $Father; ?> </b></td><?
                    }
                    else
                    {  
                        $Blank21='<td  colspan="4"></td>';
                    }
                    echo $Blank21;?>
                </tr><?
            } 
            if(in_array('SMN',$MarksheetWiseShowTyp) or in_array('SPRN',$MarksheetWiseShowTyp)) 
            {
                $Blank31='';
                echo "<tr>";
                if(in_array('SMN',$MarksheetWiseShowTyp)) 
                {?>
                    <td>Mother's Name</td> <td><b><? echo $Mother ; ?></b></td><?
                }
                else
                { 
                    $Blank31='<td  colspan="2"></td>'; 
                }
                if(in_array('SPRN',$MarksheetWiseShowTyp))
                {?>
                    <td align="left" width="8%">PRN  </td>
                    <td><b><? 
                        if($PrevExmEfFailEsCount!='0' and !empty($PrevExmEfFailEsCount))
                        { 
                            echo $ValuesFromCodes['PRVEXM_IDE_'.$JsonArrOfMarkSheetShowValue->PRVEXM_IDE];
                        } 
                        echo $PROV_PRN_IDENTIFIER.$RgNo;?> </b>
                    </td> <?
                }
                else
                { 
                    $Blank31=$Blank31.'<td colspan="2"></td>';
                }
                echo $Blank31;echo "</tr>";
            }
            if(in_array('SPC',$MarksheetWiseShowTyp) or in_array('SSRN',$MarksheetWiseShowTyp)) 
            {?>
                <tr>
                    <?if(in_array('SPC',$MarksheetWiseShowTyp)) 
                    {?>
                        <td> Program : </td> <td><b><? echo $CoName;?></b> </td><?
                    }
                    else
                    {
                        $Blank2='<td colspan="2"></td>';
                    }
                    
                    if(in_array('SSRN',$MarksheetWiseShowTyp)) 
                    { ?>
                        <td align="left">Sr.No :</td>  <td><b><? echo $ArrEfStateNo[$LastIdOfEfStateNo];?> </b></td><?
                    }
                    else
                    {
                        $Blank2='<td colspan="2"></td>';
                    }
                    echo $Blank2;$CounterForRowSpan++;?>
                </tr><?
            }
            if(in_array('SEXAM',$MarksheetWiseShowTyp)) 
            {?>
                <tr><td>Semester / Year</td> <td><b><? echo $ExamMaster[$EmId]; ?> </b></td></tr><? $CounterForRowSpan++;
            }
            if(in_array('SBRANCH',$MarksheetWiseShowTyp))
            {?>
                <tr><? 
                    $CounterForRowSpan++;
                    if($CounterForRowSpan > '6')
                    {
                        echo '<td></td>';
                    }?>
                    <td> Branch :</td><td colspan="3"> <b><? echo $BrName;?></b> </td>
                </tr><?
            } 
            if(in_array('SCLGNAME',$MarksheetWiseShowTyp))
            { ?>
                <tr><? 
                    $CounterForRowSpan++;
                    if($CounterForRowSpan > '6')
                    {
                        echo '<td></td>';
                    }?>
                    <td> College Name :</td><td colspan="3"> <b><? echo $ArrClgMasterName[$EfCgId];?></b></td>
                </tr><?
            }
        
            if(in_array('SEXMCENTER',$MarksheetWiseShowTyp))
            {?>
                <tr><?   $CounterForRowSpan++;
                if($CounterForRowSpan > '6')
                {
                    echo '<td></td>';
                }?>
                <td align="left" >Exam Center : </td><td colspan="3"><b><? echo $ArrClgMasterName[$EfCent];?></b></td> </tr> <?
            }
        
        ?>
        </tbody>
    </table><?
} 
?>
<br>