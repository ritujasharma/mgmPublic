<?
//MarkSheetHeaderConfigSave.
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='CopyHeaderConfigSchema')
{
    if(empty($HeaderSchemaId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Marksheet Schema To Copy Header Configuration...!', 'Red', 'close','','',''); exit();
    }
    $JsonArrOfMarkSheetHeader=get_val("select MarkSheetHeader from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$HeaderSchemaId' limit 1","MarkSheetHeader");
    $Decoded_JsonArrOfMarkSheetHeader=json_decode($JsonArrOfMarkSheetHeader,true);
    $JsonArrOfMarkSheetHeader = mysqli_real_escape_string($conn, $JsonArrOfMarkSheetHeader);
   
    $Update="update MarkSheetMaster set MarkSheetHeader='$JsonArrOfMarkSheetHeader' where MarkSheetStat='1' and MarkSheetId='$MarkSheetId' limit 1";
    $ResUpdate=fexecute($Update);
    ?><script> 
        $('#HeaderRowNo').val('');
        $('#HeaderColum').val('');
        $('#HeaderSchemaId').val('');
        $('#MarkSheetHeader').val('<? echo $JsonArrOfMarkSheetHeader?>');
        ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#HeaderConfigTbl","",".body_overlay","HeaderConfigTbl");  
    </script><?
    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetHeader","UpdateQuery"=>$Decoded_JsonArrOfMarkSheetHeader,"CopyMarksheetId"=>$HeaderSchemaId,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetHeaderConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","COPY_HEADER_CONFI_SCHEMA");
    if($ResUpdate)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Header Configuration Copied Successfully...!', 'green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Copy Marksheet Header Configuration...!', 'Red', 'close','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='DeleteHeaderConfig')
{
    $Arrdel_id=array_filter(explode('|',$del_id));
    $MarkSheetHeaderJsonDecode=json_decode($MarkSheetHeader,true);   
    $ArraySize=sizeof($MarkSheetHeaderJsonDecode); 
    foreach($MarkSheetHeaderJsonDecode as $HeaderIndex => $HeaderInfo)
    {
        if($HeaderInfo[RowNo]==$Arrdel_id[0] and $HeaderInfo[ColumnNo]==$Arrdel_id[1])
        {
            unset($MarkSheetHeaderJsonDecode[$HeaderIndex]);
        }
        if(!empty($HeaderInfo['LeftCustomColumn']) and $ArraySize=='3')//and $Arrdel_id[0]=='LeftCustomColumn'
        {
            unset($MarkSheetHeaderJsonDecode[$HeaderIndex]);
        }
        if(!empty($HeaderInfo['RightCustomColumn']) and $ArraySize=='3')//and $Arrdel_id[0]=='RightCustomColumn'
        {
            unset($MarkSheetHeaderJsonDecode[$HeaderIndex]);
        }
    } 
   
    if(!empty($MarkSheetHeaderJsonDecode))
    {
        $JsonEncodeHeader=json_encode($MarkSheetHeaderJsonDecode);
    }
    else
    {
        $JsonEncodeHeader='';
    }
   
    $JsonEncodeHeader = mysqli_real_escape_string($conn, $JsonEncodeHeader);
   
    $UpdateMarkSheetMaster="update `MarkSheetMaster` set MarkSheetHeader='$JsonEncodeHeader'  where MarkSheetId='$MarkSheetId' limit 1";
    $ResUpdateMarkSheetMaster=fexecute($UpdateMarkSheetMaster);
    ?><script> 
        $('#HeaderRowNo').val('');
        $('#HeaderColum').val('');
        $('#MarkSheetHeader').val('<? echo $JsonEncodeHeader?>');
        ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#HeaderConfigTbl","",".body_overlay","HeaderConfigTbl");
        ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#MarkHeader","",".body_overlay","ShowHeaderConfig");   
    </script><?

    $TrackString=array("Table"=>"MarkSheetMaster","EntryTime"=>$TimeStamp,"UpdateCol"=>"MarkSheetHeader","UpdateQuery"=>$MarkSheetHeaderJsonDecode,"MarkSheetId"=>$MarkSheetId,"login_id"=>$login_id,"Page"=>"MarkSheetHeaderConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","DELETE_HEADER_CONFI_SCHEMA");

    if($ResUpdateMarkSheetMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Header Deleted Successfully...!', 'green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Marksheet Header...!', 'Red', 'close','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowHeaderConfig')
{
    if(!empty($HeaderColum) and !empty($HeaderRowNo))
    {
        $MarkSheetHeaderJsonDecode=json_decode($MarkSheetHeader,true);
        ?><script> 
            $('#LeftCustomColumn').val('');
            $('#RightCustomColumn').val('');
        </script>
        
        <table  class="table table-bordered" >
            <tbody>
                <tr>
                    <td rowspan="5" style="vertical-align: middle !important;" width="10%" align="center">
                        <select id="LeftCustomColumn" name="LeftCustomColumn" class="form-control input-sm" style="width:150px;">
                            <option value="" >Select</option> <?
                            foreach($CorneredColumn as $IndexCornerCol => $CornerCol)
                            {?>
                                <option value="<? echo $IndexCornerCol;?>" ><? echo $CornerCol;?> </option><?
                            } ?>
                        </select>
                    </td>
                    <?for($HCol=1;$HCol<=$HeaderColum;$HCol++)
                    {  
                        ?> <td Width="15%"  align="center">Field <? echo $HCol;?></td><?
                    }?>
                   
                    <td rowspan="5" style="vertical-align: middle !important;" width="10%" align="center">
                        <select id="RightCustomColumn" name="RightCustomColumn" class="form-control input-sm" style="width:150px;">
                            <option value="" >Select</option><?
                                foreach($CorneredColumn as $IndexCornerCol => $CornerCol)
                                {?>
                                    <option value="<? echo $IndexCornerCol;?>" ><? echo $CornerCol;?> </option><?
                                }?>
                        </select>
                    </td> 
                </tr>
                <tr>
                    <?for($HCol=1;$HCol<=$HeaderColum;$HCol++)
                    {  ?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <select id="CustomColumn<? echo $HCol;?>" name="CustomColumn[<? echo $HCol;?>]" onchange='return ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","ChangeFieldLabel","<? echo $HCol;?>");' style="width: 150px;">
                                <option value="" >Select</option>
                                <?
                                    foreach($ArrForCustomColumn as $IndexForCusCol => $CustomColVal)
                                    {
                                        ?><option value="<? echo $IndexForCusCol;?>" ><? echo $CustomColVal;?></option><?
                                    }
                                ?>
                            </select> <font style="color:red;"> * </font> 
                            <input type="number" name="ColumnValueWidth[<? echo $HCol;?>]" id="ColumnValueWidth<? echo $HCol;?>" placeholder="Width (%)" min="0" style="width:30%;" >
                        </td><?
                    }?>  
                </tr>
                <tr>
                    <?for($HCol=1;$HCol<=$HeaderColum;$HCol++)
                    {?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <input type="text" name="ColumnLabel[<? echo $HCol;?>]" id="ColumnLabel<? echo $HCol;?>"  placeholder="Enter Label" style="width:150px;">  <font style="color:red;"> * </font>
                            <input type="number" name="ColumnWidth[<? echo $HCol;?>]" id="ColumnWidth<? echo $HCol;?>" placeholder="Width (%)" style="width:30%"  min="0">
                        </td><?
                    }?> 
                </tr>
                <tr>
                    <?
                    
                    for($HCol=1;$HCol<=$HeaderColum;$HCol++)
                    {  ?>
                        <td style="padding-top:5px !important;padding-bottom:5px !important;" align="center">
                            <select id="CustomBoldField<? echo $HCol;?>" name="CustomBoldField[<? echo $HCol;?>]" >
                                <option value="" >Select</option><?php
                                foreach($ArrForBoldVal as $IndexBold => $BoldVal)
                                {?>
                                    <option value="<?php echo $IndexBold; ?>" > <?php echo $BoldVal; ?></option><?php
                                }?>
                            </select>
                        </td><?
                    }?>  
                </tr>
            </tbody>
        </table><?php
        foreach($MarkSheetHeaderJsonDecode as $HeaderInfo)
        {
            if($HeaderInfo[RowNo]==$HeaderRowNo and $HeaderInfo[ColumnNo]==$HeaderColum)
            {
                $ArrColumnName=$HeaderInfo[ColumnName];
                $ArrColumnWidth=$HeaderInfo[ColumnWidth];
                $ArrColumnValueWidth=$HeaderInfo[ColumnValueWidth];
                $ArrColumnLabel=$HeaderInfo[ColumnLabel];
                $ArrCustomBoldField=$HeaderInfo[CustomBoldField];
                for($HCol=1;$HCol<=$HeaderColum;$HCol++)
                {
                    ?><script> 
                        $('#CustomColumn<? echo $HCol;?>').val('<? echo $ArrColumnName[$HCol];?>');
                        $('#ColumnWidth<? echo $HCol;?>').val('<? echo $ArrColumnWidth[$HCol];?>');
                        $('#ColumnLabel<? echo $HCol;?>').val("<? echo $ArrColumnLabel[$HCol];?>");
                        $('#CustomBoldField<? echo $HCol;?>').val('<? echo $ArrCustomBoldField[$HCol];?>');
                        $('#ColumnValueWidth<? echo $HCol;?>').val('<? echo $ArrColumnValueWidth[$HCol];?>');
                    </script><?
                }
            }
               
            if(!empty($HeaderInfo['LeftCustomColumn']))
            {
                 $LeftCustomColumn=$HeaderInfo['LeftCustomColumn'];
            }
            if(!empty($HeaderInfo['RightCustomColumn']))
            {
                 $RightCustomColumn=$HeaderInfo['RightCustomColumn'];
            }
            ?><script> 
                $('#LeftCustomColumn').val('<? echo $LeftCustomColumn;?>');
                $('#RightCustomColumn').val('<? echo $RightCustomColumn;?>');
            </script><?
        }
    }
}
elseif($_REQUEST['spcl_value']=='HeaderConfigTbl')
{
     $MarkSheetHeader=get_val("select MarkSheetHeader from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$MarkSheetId' limit 1","MarkSheetHeader");
    $JsonArrOfMarkSheetHeader=json_decode($MarkSheetHeader,true); 

    foreach($JsonArrOfMarkSheetHeader as $ConfigIndex => $ArrOfMarkSheetHeader)
	{
		$RowNo=$ArrOfMarkSheetHeader[RowNo];
		$ArrToCheckMaxColumnNo[]=$ArrOfMarkSheetHeader[ColumnNo];
		if(!empty($RowNo))
		{	
			$MarkSheetHeaderJsonDecode[$RowNo]=$ArrOfMarkSheetHeader;
		}
		else
		{
			if(empty($LeftCustomColumn)){$LeftCustomColumn=$ArrOfMarkSheetHeader['LeftCustomColumn']; }
			if(empty($RightCustomColumn)){$RightCustomColumn=$ArrOfMarkSheetHeader['RightCustomColumn'];}
		}
	}

    ksort($MarkSheetHeaderJsonDecode);
    $RightCustomColumn='';
    $LeftCustomColumn='';
    foreach($JsonArrOfMarkSheetHeader as $HeaderInfo)
    {
        if(!empty($HeaderInfo['LeftCustomColumn']))
        {
            $LeftCustomColumn=$HeaderInfo['LeftCustomColumn'];
        }
        if(!empty($HeaderInfo['RightCustomColumn']))
        {
            $RightCustomColumn=$HeaderInfo['RightCustomColumn'];
        }
    }
    
    ?> <script>  $("#MarkSheetHeader").val('<? echo $MarkSheetHeader; ?>'); </script>  <?
    if(!empty($MarkSheetHeader))
    {?>
        <div class="col-md-2">
            <table class="table table-bordered" style="height: 116px;vertical-align: middle !important;">
                <tr> 
                    <td rowspan="3" style="vertical-align: middle !important;;" align="center"><? echo $CorneredColumn[$LeftCustomColumn];?></td>
                </tr>
            </table>
        </div>
        <div class="col-md-8">
        <?
        foreach($MarkSheetHeaderJsonDecode as $HeaderInfo)
        {
            $ToFindColNo=$HeaderInfo[ColumnNo];
            if(!empty($ToFindColNo))
            { ?>
                <table class="table table-bordered" >
                    <thead>
                        <tr>
                            <th style="text-align:center" width="10%"></th>
                            <th></th> <?
                            for($ColNo=1;$ColNo<=$ToFindColNo;$ColNo++)
                            {
                                ?><th colspan="2">Column <? echo $ColNo;?></th><?
                            }?>
                            <th style="text-align:center" width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td  rowspan="3" align="center" style="vertical-align:middle !important">Row No  <? echo $HeaderInfo[RowNo]; ?> </td>
                            <td width="10%">Field Name</td><? 
                            for($ColNo=1;$ColNo<=$ToFindColNo;$ColNo++)
                            {
                                $ColValWidth=$HeaderInfo[ColumnValueWidth][$ColNo];?>
                                <td> <? echo $ArrForCustomColumn[$HeaderInfo[ColumnName][$ColNo]]; ?></td>
                                <td>Width :<? if(!empty($ColValWidth)){ echo $ColValWidth.'%'; } else{ echo 'NA';} ?></td>
                               <?
                            } 
                            $DelPara=$HeaderInfo[RowNo]."|".$ToFindColNo;?>
                            <td style="text-align:center" width="10%" rowspan="3" style="vertical-align:middle !important">
                                <a href="#" onclick='ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","DeleteHeaderConfig","<? echo $DelPara;?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i> </a>
                            </td>
                        </tr>
                        <tr>
                            <td>Label</td> <? 
                            for($ColNo=1;$ColNo<=$ToFindColNo;$ColNo++)
                            {
                                $ColWidth=$HeaderInfo[ColumnWidth][$ColNo];?>
                                <td> <? echo $HeaderInfo[ColumnLabel][$ColNo]; ?></td>
                                <td> Width :<?if(!empty($ColWidth)){ echo $ColWidth.'%'; } else{ echo 'NA';} ?></td><?
                            } ?>
                        </tr>
                        <tr>
                            <td>Bold</td> <? 
                            for($ColNo=1;$ColNo<=$ToFindColNo;$ColNo++)
                            {?>
                                <td colspan="2"> <? echo $ArrForBoldVal[$HeaderInfo[CustomBoldField][$ColNo]]; ?></td><?
                            } ?>
                        </tr>
                </tbody>
                </table><?
            }
        }?>
        </div>
        <div class="col-md-2">
            <table class="table table-bordered" style="height: 116px;vertical-align: middle !important;" >
                <tr> 
                    <td rowspan="3" style="vertical-align: middle !important;;" align="center"> <? echo $CorneredColumn[$RightCustomColumn]; ?> </td>
                </tr>
            </table>
        </div><?
    }
}
elseif($_REQUEST['spcl_value']=='ChangeFieldLabel')
{
    $CustomColumn=$CustomColumn[$del_id];
    if($CustomColumn=='NA')
    {
        ?><script> 
            $('#ColumnLabel<? echo $del_id;?>').val('NA'); $('#ColumnLabel<? echo $del_id;?>').css('background-color','#eee');$('#ColumnLabel<? echo $del_id;?>').prop('readonly',true);$('#ColumnWidth<? echo $del_id;?>').val(''); $('#CustomBoldField<? echo $del_id;?>').val('');$('#ColumnValueWidth<? echo $del_id;?>').val('');
        </script><?
    }
    else
    {
        ?><script> $('#ColumnLabel<? echo $del_id;?>').val(''); $('#ColumnLabel<? echo $del_id;?>').css('background-color',''); $('#ColumnLabel<? echo $del_id;?>').prop('readonly',false); $('#ColumnWidth<? echo $del_id;?>').val('');  $('#CustomBoldField<? echo $del_id;?>').val(''); $('#ColumnValueWidth<? echo $del_id;?>').val('');</script><?
    }
    
}