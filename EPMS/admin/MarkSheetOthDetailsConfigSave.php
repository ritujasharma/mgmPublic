<?
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
//MarkSheetOthDetailsConfigSave.php

if($_REQUEST['spcl_value']=='ShowCummuConfig')
{
    if(!empty($RowNoForCType) and !empty($ColumNoForCType) and !empty($TypeOfConfig))
    {
        $MarkSheetExtraJsonDecoded=json_decode($MarkSheetExtra,true); ?>
        <table  class="table table-bordered" >
            <tbody>
                <tr>
                    <?for($NoCol=1;$NoCol<=$ColumNoForCType;$NoCol++)
                    {  
                        ?> <td Width="15%"  align="center">Field <? echo $NoCol;?></td><?
                    }?>
                </tr>
                <tr>
                    <?for($NoCol=1;$NoCol<=$ColumNoForCType;$NoCol++)
                    {  ?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <select id="CustomCummuColumn<? echo $NoCol;?>" name="CustomCummuColumn[<? echo $NoCol;?>]" onchange='return ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","ChngFieldValuBasedOnConfigTpe","<? echo $NoCol;?>");' style="width: 150px;">
                                <option value="" >Select</option> <?
                                foreach($ArrForCustomCummuColumn as $IndexForCummuCol => $CummuColVal)
                                {
                                    ?><option value="<? echo $IndexForCummuCol;?>" ><? echo $CummuColVal;?></option><?
                                }?>
                            </select> <font style="color:red;"> * </font> 
                            <input type="number" name="CummuColumnValueWidth[<? echo $NoCol;?>]" id="CummuColumnValueWidth<? echo $NoCol;?>" placeholder="Width (%)" min="0" style="width:30%;" >
                        </td><?
                    }?>  
                </tr>
                <tr>
                    <?for($NoCol=1;$NoCol<=$ColumNoForCType;$NoCol++)
                    {?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <input type="text" name="CummuColumnLabel[<? echo $NoCol;?>]" id="CummuColumnLabel<? echo $NoCol;?>"  placeholder="Enter Label" style="width:150px;">  <font style="color:red;"> * </font>
                            <!-- <input type="number" name="CummuColumnWidth[<? echo $NoCol;?>]" id="CummuColumnWidth<? echo $NoCol;?>" placeholder="Width (%)" style="width:30%"  min="0"> -->
                        </td><?
                    }?>
                </tr>
                <tr> <?
                    for($NoCol=1;$NoCol<=$ColumNoForCType;$NoCol++)
                    {  ?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <select id="CummuCustomBoldField<? echo $NoCol;?>" name="CummuCustomBoldField[<? echo $NoCol;?>]" >
                                <option value="" >Select</option><?php
                                foreach($ArrForBoldVal as $IndexBold => $BoldVal){?>
                                    <option value="<?php echo $IndexBold; ?>" > <?php echo $BoldVal; ?></option><?php
                                }?>
                            </select>
                        </td><?
                    }?>
                </tr>
            </tbody>
        </table><? 
          foreach ($MarkSheetExtraJsonDecoded as $key => $ExtraDecodeData) 
          {
            if($ExtraDecodeData[RowNo]==$RowNoForCType and $ExtraDecodeData[ColumnNo]==$ColumNoForCType and $ExtraDecodeData[ConfigType]==$TypeOfConfig)
            {
                $ArrExtraColumnName=$ExtraDecodeData[ColumnName];
                $ArrExtraColumnWidth=$ExtraDecodeData[ColumnWidth];
                $ArrExtraColumnLabel=$ExtraDecodeData[ColumnLabel];
                $ArrExtraCustomBoldField=$ExtraDecodeData[CustomBoldField];
                $ArrExtraColumnValueWidth=$ExtraDecodeData[ColumnValueWidth];
                for($NoCol=1;$NoCol<=$ColumNoForCType;$NoCol++)
                {
                    ?><script> 
                        $('#CustomCummuColumn<? echo $NoCol;?>').val('<? echo $ArrExtraColumnName[$NoCol];?>');
                        $('#CummuColumnWidth<? echo $NoCol;?>').val('<? echo $ArrExtraColumnWidth[$NoCol];?>');
                        $('#CummuColumnLabel<? echo $NoCol;?>').val("<? echo $ArrExtraColumnLabel[$NoCol];?>");
                        $('#CummuCustomBoldField<? echo $NoCol;?>').val('<? echo $ArrExtraCustomBoldField[$NoCol];?>');
                        $('#CummuColumnValueWidth<? echo $NoCol;?>').val('<? echo $ArrExtraColumnValueWidth[$NoCol];?>');
                    </script><?
                }
            }
          }
    }
}
elseif($_REQUEST['spcl_value']=='ShowCummuConfigTbl')
{
    $JsonArrForMarkSheetExtra=json_decode($MarkSheetExtra,true);
    unset($JsondecodedExtra);
    unset($JsondecodedFooterExtra);
    foreach($JsonArrForMarkSheetExtra as $ExtraIndex => $ArrOfMarkSheetExtra)
	{
		$RowNo=$ArrOfMarkSheetExtra[RowNo];
        $ArrToChkMaxColTypeWise[]=$ArrOfMarkSheetExtra[ColumnNo];
        $JsondecodedCummuExtra[$RowNo.'_'.$ArrOfMarkSheetExtra[ConfigType]]=$ArrOfMarkSheetExtra;
	}
    ksort($JsondecodedCummuExtra);
    if(!empty($MarkSheetExtra))
    {
        foreach ($JsondecodedCummuExtra as $key => $SingleCummuExtra) 
        {
            $TotColNo=$SingleCummuExtra[ColumnNo];
            $ConfigType=$SingleCummuExtra[ConfigType];
            $ConfigTypeColumnName=$SingleCummuExtra[ColumnName];
            $ConfigTypeColumnLabel=$SingleCummuExtra[ColumnLabel];
            $ConfigTypeCustomBoldField=$SingleCummuExtra[CustomBoldField];
            $DeletionPara=$SingleCummuExtra[RowNo].'|'.$TotColNo.'|'.$ConfigType;
            ?>
            <table width="100%" class="table table-bordered">
                <thead>
                    <tr>
                        <th width="10%">Configuration Type</th>
                        <th></th><th></th> <?
                        for($i=1;$i<=$TotColNo;$i++) { echo '<th> Column '.$i.'</th>'; } ?>
                        <th style="text-align:center">Action</th>
                    </tr>
                </thead> 
                <tbody>
                    <tr>
                        <td rowspan="3"> <?if($ConfigType=='1'){ echo "Cumulative  Details";}elseif($ConfigType=='2'){ echo "Current Exam Marks Details";}elseif($ConfigType=='3'){ echo "Previous Exam Marks Details";}elseif($ConfigType=='4'){ echo "Marks Sheet Footer Details";} ?></td>
                        <td rowspan="3" width="8%"> Row <? echo $SingleCummuExtra[RowNo];?></td>
                        <td width="8%">Field Name</td>
                        <?
                        foreach($ConfigTypeColumnName as $Index => $ColName)
                        {
                            echo '<td>'.$AllCustomCummuColumn[$ColName].' (Width :' . $SingleCummuExtra[ColumnValueWidth][$Index].' )</td>';
                        } ?>
                        <td rowspan="3" width="8%" align="center">
                            <a href="#" onclick='ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","DeleteExtraRow","<? echo $DeletionPara;?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i> </a>
                        </td>
                    </tr>
                    <tr>
                        <td>Label</td><?
                        foreach($ConfigTypeColumnLabel as $Index => $ColLabelName)
                        {
                            echo '<td>'.$ColLabelName.' </td>';
                        } ?>
                    </tr>
                    <tr>
                        <td>Bold</td> <?
                        for($i=1;$i<=$TotColNo;$i++)
                        {
                            $ColBoldName=$ConfigTypeCustomBoldField[$i];
                            echo '<td>';
                            if(empty($ColBoldName)) {  echo "NA"; } else { echo $ArrForBoldVal[$ColBoldName];  }
                            echo '</td>';
                        }  ?>
                    </tr>
                </tbody>
            </table><?
            }
    }
}
elseif($_REQUEST['spcl_value']=='ChngFieldValuBasedOnConfigTpe')
{
    $CustomColumn=$CustomCummuColumn[$del_id];
    $CummuColumnWidth=$CummuCustomBoldField=$CummuColumnValueWidth='';
    if($CustomColumn=='NA')
    {
        $CummuColumnLabel="NA";
        $CummuColumnLabelBgColr="#eee";
        $CummuColumnLabelRead=true;
    }
    else
    {
        $CummuColumnLabel="";
        $CummuColumnLabelBgColr="";
        $CummuColumnLabelRead=false;
    }  
    ?><script> 
        $('#CummuColumnLabel<? echo $del_id;?>').val('<? echo $CummuColumnLabel;?>'); 
        $('#CummuColumnLabel<? echo $del_id;?>').css('background-color','<? echo $CummuColumnLabelBgColr;?>'); 
        $('#CummuColumnLabel<? echo $del_id;?>').prop('readonly','<? echo $CummuColumnLabelBgColr;?>'); 
        $('#CummuColumnWidth<? echo $del_id;?>').val('<? echo $CummuColumnWidth;?>');  
        $('#CummuCustomBoldField<? echo $del_id;?>').val('<? echo $CummuCustomBoldField;?>'); 
        $('#CummuColumnValueWidth<? echo $del_id;?>').val('<? echo $CummuColumnValueWidth;?>');
    </script><?
}
elseif($_REQUEST['spcl_value']=='ChangeTypeOfConfig')
{
    ?><script>  $('#RowNoForCType').val(''); $('#ColumNoForCType').val(''); </script><?
    if($TypeOfConfig=='1')
    {
        $ArrForCustomCummuColumn=$ArrForCustomCummuColumn1;    
    }
    elseif($TypeOfConfig=='2')
    {
        $ArrForCustomCummuColumn=$ArrForCustomCummuColumn2;  
    } elseif($TypeOfConfig=='3')
    {
        $ArrForCustomCummuColumn=$ArrForCustomCummuColumn3;  
    } elseif($TypeOfConfig=='4')
    {
        $ArrForCustomCummuColumn=$ArrForCustomCummuColumn4;  
    }
   
    foreach($ArrForCustomCummuColumn as $IndexForCummuCol => $CummuColVal)
    {?>
        <input type="hidden" name="ArrForCustomCummuColumn[<? echo $IndexForCummuCol;?>]" value="<? echo $CummuColVal;?>"><?
    }
}
elseif($_REQUEST['spcl_value']=='DeleteExtraRow')
{
    $Arrdel_id=array_filter(explode('|',$del_id));
    $MarkSheetExtraJsonDecode=json_decode($MarkSheetExtra,true);   
   
    foreach($MarkSheetExtraJsonDecode as $ExtraIndex => $ExtraInfo)
    {
        if($ExtraInfo[RowNo]==$Arrdel_id[0] and $ExtraInfo[ColumnNo]==$Arrdel_id[1] and $ExtraInfo[ConfigType]==$Arrdel_id[2])
        {
            unset($MarkSheetExtraJsonDecode[$ExtraIndex]);
        }
    }
    if(!empty($MarkSheetExtraJsonDecode))
    {
        $JsonEncodeExtra=json_encode($MarkSheetExtraJsonDecode);
    }
    else
    {
        $JsonEncodeExtra='';
    }
    $JsonEncodeExtra = mysqli_real_escape_string($conn, $JsonEncodeExtra);
    $UpdateMarkSheetMaster="update `MarkSheetMaster` set MarkSheetExtra='$JsonEncodeExtra'  where MarkSheetId='$MarkSheetId' limit 1";
    $ResUpdateMarkSheetMaster=fexecute($UpdateMarkSheetMaster);
    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetExtra","UpdateQuery"=>$MarkSheetExtraJsonDecode,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetOthDetailsConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","DEL_CONFIG_TYP_SCH");
    ?><script> 
        $('#TypeOfConfig').val(''); $('#RowNoForCType').val('');$('#ColumNoForCType').val('');
        $("#ResOfConfigType").empty();
        $('#MarkSheetExtra').val('<? echo $JsonEncodeExtra?>');  
        ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigTypeTbl","",".body_overlay","ShowCummuConfigTbl");
    </script><?
    if($ResUpdateMarkSheetMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Configuration Details Deleted Successfully...!', 'green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Marksheet Configuration Details...!', 'Red', 'close','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='CopyConfigTypeSchema')
{
    if(empty($ConfigTypSchemaId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Marksheet Schema To Copy Configuration Type Details...!', 'Red', 'close','','',''); exit();
    }
    $JsonArrOfMarkSheetExtra=get_val("select MarkSheetExtra from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$ConfigTypSchemaId' limit 1","MarkSheetExtra");
    $UpdateQuery=json_decode($JsonArrOfMarkSheetExtra,true);
    $JsonArrOfMarkSheetExtra = mysqli_real_escape_string($conn, $JsonArrOfMarkSheetExtra);

    $Update="update MarkSheetMaster set MarkSheetExtra='$JsonArrOfMarkSheetExtra' where MarkSheetStat='1' and MarkSheetId='$MarkSheetId' limit 1";
    $ResUpdate=fexecute($Update);
    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetExtra","UpdateQuery"=>$UpdateQuery,"MarkSheetId"=>$MarkSheetId,"CopyMarkSheetId"=>$ConfigTypSchemaId,"login_id"=>$login_id,"Page"=>"MarkSheetOthDetailsConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","COPY_CONFIG_TYP_SCH");
    ?><script> 
        $('#TypeOfConfig').val(''); $('#RowNoForCType').val('');$('#ColumNoForCType').val('');$('#ConfigTypSchemaId').val('');
        $("#ResOfConfigType").empty();
        $('#MarkSheetExtra').val('<? echo $JsonArrOfMarkSheetExtra?>');  
        ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigTypeTbl","",".body_overlay","ShowCummuConfigTbl");
    </script><?
    if($ResUpdate)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Configuration Type Copied Successfully...!', 'green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Copy Marksheet Configuration Type...!', 'Red', 'close','','',''); exit();
    }
}
