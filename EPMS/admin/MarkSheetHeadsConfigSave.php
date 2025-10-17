<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$del_id=$_REQUEST['del_id'];
if($_REQUEST['spcl_value']=='ViewHeads')
{
    ?>
    <div class="col-md-12">
    <table id="myTable" class="table" style="font-size:13px;">
        <thead>
            <tr>
                <th style="text-align:center;">Sr.No.</th>
                <th style="text-align:left;">Group Name</th>
                <th style="text-align:left;">Head Label</th>
                <th style="text-align:left;">Head Name</th>
                <th style="text-align:left;">Head Order</th>
                <th style="text-align:left;">Head Sequence</th>
                <th style="text-align:left;">Head Width</th>
                <th style="text-align:left;">Head Height</th>
                <th style="text-align:left;">Head Alignment</th>
                <th style="text-align:left;">Is Group?</th>
                <th style="text-align:left;">Is Active</th>
                <th style="text-align:left;">Apply For</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
        $SqlGetHeads="select MsHeadId, MsHeadName, MsHeadCode,MsGroupName, MsHeadGroup,MsOrder,MsSeqNo,MsWidth,MsAlign,MsHeight,MsHeadActive,MsApplyFor from MarkSheetHead where MarkSheetId='$MarkSheetId' and MsHeadStat='1'";
        $ResGetHeads=fexecute($SqlGetHeads);
        while($DataGetHeads=farray_fetch($ResGetHeads))
        {
            extract($DataGetHeads);
            unset($ArrMsHeadCode);
            unset($HeadingNames);
            $ArrMsHeadCode=explode("|",$MsHeadCode);
            foreach($ArrMsHeadCode as $SingleMSHeadCode)
            {
                $IndexPos=array_search($SingleMSHeadCode,$HidArrHeadingCode);
                $HeadingNames[]=$HidArrHeadingName[$IndexPos];
            }
            $PipeHeadingNames=implode('<br>',$HeadingNames);
            if($MsHeadGroup=='1'){ $MsHeadGroup='Yes'; }
            elseif($MsHeadGroup=='0'){ $MsHeadGroup='No'; }
            $MsHeadName=str_replace("`","'",$MsHeadName); 
           
            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$Counter; ?></td>
                <td style="text-align:left;"><? echo $MsGroupName; ?></td>
                <td style="text-align:left;"><? echo $MsHeadName; ?></td>
                <td style="text-align:left;"><? echo $PipeHeadingNames; ?></td>
                <td style="text-align:left;"><? echo $MsOrder; ?></td>
                
                <td style="text-align:left;"><? echo $MsSeqNo; ?></td>
                <td style="text-align:left;"><? echo $MsWidth; ?></td>
                <td style="text-align:left;"><? echo $MsHeight; ?></td>
                <td style="text-align:left;"><? if(!empty($MsAlign)){echo $MsAlign." Alignment" ;} ?></td>
                <td style="text-align:left;"><? echo $MsHeadGroup; ?></td>
                <td style="text-align:left;"><?if($MsHeadActive=='on'){ echo "Active";}else{ echo "In-Active"; }?></td>
                <td style="text-align:left;"><?if($MsApplyFor=='1'){ echo "Marksheet";}elseif($MsApplyFor=='2'){ echo "Ledger";}elseif($MsApplyFor=='3'){ echo "Both Ledger & Marksheet"; }?></td>
                <td style="text-align:center;">
                
                    <a href="#" onclick='ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","EditMarkSheetHead",<? echo $MsHeadId; ?>)'> <i class="fa fa-pencil" aria-hidden="true" style="color:black;font-size:14px;"></i> | 

                    <a href="#" onclick='ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","DeleteMarkSheetHead",<? echo $MsHeadId; ?>)'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i> 
                </td>  
            </tr> <?
        }
        ?>
        </tbody>
    </table>
    </div> <?
}
elseif($_REQUEST['spcl_value']=='EditMarkSheetHead')
{
    $DelId=$_REQUEST['del_id'];
    $SqlEdit="select * from MarkSheetHead where MsHeadId='$DelId' and MsHeadStat='1'  limit 1";//AND MsHeadActive='on'
    $ResSqlEdit=fexecute($SqlEdit);
    $DataResSqlEdit=farray_fetch($ResSqlEdit);
    extract($DataResSqlEdit);
    
    $ArrMsOrder=array_filter(explode("|",$MsOrder));
    $decodedMsHeadExtra=json_decode($MsHeadExtra,true);
    $ArrMsSummation=array_filter(explode("|",$MsSummation));
    $ArrExpectedOrder=array("1"=>"Min","2"=>"Max","3"=>"Obt");
	$ArrExpectedOrderSumm=array();
    unset($ArrExpectedOrderSeq); unset($ArrExpectedOrderSumm);
    foreach($ArrExpectedOrder as $key=> $order)
    {
		if(in_array($order,$ArrMsOrder))
        {
            $ArrExpectedOrderSeq[]=array_search($order,$ArrMsOrder);// $ArrExpectedOrderSumm[]=$ArrMsSummation[$key];
           $ArrExpectedOrderSumm[]=$ArrMsSummation[array_search($order,$ArrMsOrder)];//23-03-2020
        }
        else 
        {
            $ArrExpectedOrderSeq[]=0;
            $ArrExpectedOrderSumm[]=0;
        }
    }
    if(empty($MsHeadActive)){ $MsHeadActive='off';}
    ?>
    <script>
        var MsSummation_min='<? echo $ArrExpectedOrderSumm[0];?>';
        var MsSummation_max='<? echo $ArrExpectedOrderSumm[1];?>';
        var MsSummation_obt='<? echo $ArrExpectedOrderSumm[2];?>';
        if (MsSummation_min=='1')
        {
            $( "#MsSummation_min").prop('checked', true);
        }
        else
        {
            $( "#MsSummation_min").prop('checked', false);
        }
        if (MsSummation_max=='1')
        {
            $( "#MsSummation_max").prop('checked', true);
        }
        else
        {
            $( "#MsSummation_max").prop('checked', false);
        }
        if (MsSummation_obt=='1')
        {
            $( "#MsSummation_obt").prop('checked', true);
        }
        else
        {
            $( "#MsSummation_obt").prop('checked', false);
        }

        $('#MsSeqNo').val('<? echo $MsSeqNo;?>');
        $('#MarksMode').val('<? echo $decodedMsHeadExtra[MarksMode];?>');
        $('#IsBold').val('<? echo $decodedMsHeadExtra[IsBold];?>');
        $('#MsApplyFor').val('<? echo $MsApplyFor;?>');
        $('#MsGroupCode').css('pointer-events','none');$('#MsGroupCode').css('background-color','#eee');
        $('#MsGroupCode').val('<? echo $MsGroupName;?>');
        ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#ShowHeadId","",".body_overlay","ShowGroupWiseHeads","<? echo $MsHeadCode;?>");
        $('#MsWidth').val('<? echo $MsWidth;?>');
        $('#MsHeight').val('<? echo $MsHeight;?>');
        $('#MsHeadName').val('<? echo $MsHeadName;?>');
        $('#MsAlign').val('<? echo $MsAlign;?>');
        $('#ShowTyp').val('<? echo $MsShowType;?>');
        //$('#MsHeadActive').bootstrapToggle('<? echo $MsHeadActive;?>');
        $('#MsHeadActive').val('<? echo $MsHeadActive;?>');
        $("#ShowTyp").attr("disabled",true);
        $('#MinOrder').val('<? echo $ArrExpectedOrderSeq[0];?>');
        $('#MaxOrder').val('<? echo $ArrExpectedOrderSeq[1];?>');
        $('#ObtOrder').val('<? echo $ArrExpectedOrderSeq[2];?>');
        $("#BtnSaveHead").val("Update");
	    $('#BtnSaveHead').attr('onclick','return ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","UpdateMarkSheetHead",<? echo $DelId; ?>);');
        //setTimeout(function(){    $('#MsHeadCode').val('<? echo $MsHeadCode;?>'); $("#MsHeadCode").attr("disabled",true);}, 2000);
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='UpdateMarkSheetHead')
{
    $DelId=$_REQUEST['del_id'];
    $ArrOrder=array($MinOrder,$MaxOrder,$ObtOrder);
    $ArrOrderSumm=array($MsSummation_min,$MsSummation_max,$MsSummation_obt);
    $ArrOrderName=array("Min","Max","Obt");
    $AssociativOrder=array();$AssociativOrderForSumm=array();

    foreach($ArrOrder as $KeyIndex =>$OrderVal)
    {
        $SummVal=$ArrOrderSumm[$KeyIndex];
        if($SummVal!='1'){ $SummVal='0';}
        if($OrderVal!='0')
        {
            $AssociativOrder[$OrderVal] = $ArrOrderName[$KeyIndex];
            $AssociativOrderForSumm[$OrderVal] = $SummVal;
        }
    }
    ksort($AssociativOrder);
    ksort($AssociativOrderForSumm);

    $ArrMsShowTyp=array('EC','SN','AM','SC','C','G','GP','CG','NO','EXM','REMARK');
    if(in_array($ShowTyp,$ArrMsShowTyp))
    {
        $MsOrder="|Obt|";
    }
    else
    {
        $MsOrder="|".implode('|',$AssociativOrder)."|";
    }
    if(empty($MsHeadActive)){ $MsHeadActive='off';}
    $MsSummation="|".implode('|',$AssociativOrderForSumm)."|";

    $ExtraINfoForHeads=array("MarksMode"=>$MarksMode,"IsBold"=>$IsBold);
    $EncodedExtraINfoForHeads=json_encode($ExtraINfoForHeads);
    $UpdateMarkSheetHead="update `MarkSheetHead` set MsHeadName='$MsHeadName',MsOrder='$MsOrder',MsSeqNo='$MsSeqNo', MsWidth='$MsWidth',MsAlign='$MsAlign',MsSummation='$MsSummation',MsHeight='$MsHeight',MsHeadActive='$MsHeadActive',MsApplyFor='$MsApplyFor',MsHeadExtra='$EncodedExtraINfoForHeads' where MsHeadId='$DelId' and MsHeadStat='1' limit 1 "; 
    $ResUpdateMarkSheetHead=fexecute($UpdateMarkSheetHead);
    $TrackString=array("Table"=>"MarkSheetHead","MarkSheetId"=>$MarkSheetId,"MarkSheetTime"=>$CurrentTime,"MsHeadId"=>$DelId,"MsHeadName"=>$MsHeadName,"MsOrder"=>$MsOrder,"MsSeqNo"=>$MsSeqNo,"MsWidth"=>$MsWidth,"MsAlign"=>$MsAlign,"MsSummation"=>$MsSummation,"MsHeight"=>$MsHeight,"MsHeadActive"=>$MsHeadActive,"MsApplyFor"=>$MsApplyFor,"MsHeadExtra"=>$ExtraINfoForHeads,"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","UPDATE_MARK_HEAD");

    $ArrHtmlNameToSetVal=array('MsGroupCode','TextGrpName','ShowTyp','MsHeadCode','MaxOrder','MinOrder','ObtOrder','MsHeight','MsSeqNo','MsWidth','MsAlign','MsHeadName','MsApplyFor','BtnSaveHead','MarksMode','IsBold');
    $ArrHtmlToSetVal=array('','','','','0','0','0','0','0','0','Center','','3',"Define Marksheet Heads",'DECI','0');
    foreach($ArrHtmlNameToSetVal as $KeySetVal=> $SetVal)
    {
        ?><script>$('<? echo "#".$SetVal;?>').val("<? echo $ArrHtmlToSetVal[$KeySetVal]; ?>");</script><?
    }
    ?><script>
        ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#ViewHeads","",".body_overlay","ViewHeads");
        $("#MsHeadGroup").prop('checked', false);
        $("#MsSummation_min").prop('checked', false);
        $("#MsSummation_max").prop('checked', false);
        $("#MsSummation_obt").prop('checked', false);
        $("#ShowTyp").attr("disabled",false);
        $("#MsHeadCode").attr("disabled",false);
        $('#MsHeadActive').val('on');
        $('#MsGroupCode').css('pointer-events','');$('#MsGroupCode').css('background-color','');
        $('#BtnSaveHead').attr('onclick','return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","DefineMarksheetHeads")');
    </script><?
    if($ResUpdateMarkSheetHead)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Details Updated Successfully...!', 'Green', 'close','','','');exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Marksheet Details...!', 'Red', 'close','','',''); exit();
    }
}

elseif($_REQUEST['spcl_value']=='DeleteMarkSheetHead')
{
    $DelId=$_REQUEST['del_id'];
    $SqlDelMarkSheetHead="update MarkSheetHead set MsHeadStat='0' where MsHeadId='$DelId' and MarkSheetId='$MarkSheetId' limit 1";
    $ResDelMarkSheetHead=fexecute($SqlDelMarkSheetHead);

    $TrackString=array("Table"=>"MarkSheetHead","MarkSheetId"=>$MarkSheetId,"MarkSheetTime"=>$CurrentTime,"MsHeadId"=>$DelId,"MsHeadStat"=>'0',"MarkSheetBy"=>$login_id,"Page"=>"MarkSheetConfigSave.php");
    $JsonTrackString=json_encode($TrackString);
    change_log($login_id,$JsonTrackString,"MARKSHEET","DELETE_MARK_HEAD");

    $ArrHtmlNameToSetVal=array('MsGroupCode','TextGrpName','ShowTyp','MsHeadCode','MaxOrder','MinOrder','ObtOrder','MsHeight','MsSeqNo','MsWidth','MsAlign','MsSummation_min','MsSummation_max','MsSummation_obt','MsHeadName','MsApplyFor','MarksMode','IsBold');
    $ArrHtmlToSetVal=array('','','','','0','0','0','0','0','0','Center','1','1','1','','3','DECI','0');
    foreach($ArrHtmlNameToSetVal as $KeySetVal=> $SetVal)
    {
        ?><script>$('<? echo "#".$SetVal;?>').val("<? echo $ArrHtmlToSetVal[$KeySetVal]; ?>");</script><?
    }
    ?>
    <script>
        $("#MsHeadGroup").prop('checked', false);
        $('#MsGroupCode').prop("disabled",false);
        $("#ShowTyp").attr("disabled",false);
        $("#MsHeadCode").attr("disabled",false);
        ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#ViewHeads","",".body_overlay","ViewHeads");
        $("#BtnSaveHead").val("Define Marksheet Heads");
        $('#BtnSaveHead').attr('onclick','return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#HeadsRes","",".body_overlay","DefineMarksheetHeads")');
    </script> <?
    if($ResDelMarkSheetHead)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Marksheet Head Details Deleted Successfully...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Marksheet Head Details...!', 'Red', 'close','','',''); exit();
    }

}
