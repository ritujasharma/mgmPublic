<?
require_once("../shared/shared_files.php");
extract($_POST);
$keyForEncy= QPAPER_ENC_KEY;
$TimeStamp=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
$CurrentDateTime = date('Y-m-d H:i A');
?>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
}
table tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
    display: block;
}
</style>
<div class="wrap" style="margin-top:10px;">  
<div class="inner_table">
 <? 
    include 'QPaperCommonPage.php';?>
    <table id="myTable" class="table mytable table-hover table-bordered table-inverse">
    <tr style="background-color: #d8d6d4;">
        <th>Subject Name</th>
        <th>Live Date</th>
        <th>Live Time From</th>
        <th>Live Time Till</th>
        <th>Enter Password</th>
        <th>Confirm Password</th>
        <th>E-paper Upload</th>
        <th style="text-align:center">Action</th>
    </tr><?
    foreach ($ArrEsId as $key => $EsId) 
    {
        $UniqKey=$ArrPprEsId[$key];
        $DbStartTime=$ArrQpDownFrmTime[$UniqKey];
        $DbEndTime=$ArrQpDownToTime[$UniqKey];
        $DbLiveDt=$ArrQpDownDt[$UniqKey];
      
        $StartDateTime = date('Y-m-d H:i A', strtotime("$DbLiveDt $DbStartTime"));
        $EndDateTime = date('Y-m-d H:i A', strtotime("$DbLiveDt $DbEndTime")); ?>
        <input type="hidden" name="ArrHidEsId[]" id="ArrHidEsId" value="<?echo $UniqKey;?>">
        <input type="hidden" name="ArrHidEsName[]" id="ArrHidEsName" value='<?echo $ArrEsName[$key];?>'>
        <tr>
            <td><? echo $ArrEsName[$key];?></td>
            <td> 
                <input type="date" name="live_date[<? echo $UniqKey;?>]" id="live_date_<? echo $UniqKey;?>" min="<? echo $date; ?>" >
                <input type="hidden" name="Hidlive_date[<? echo $UniqKey;?>]" id="Hidlive_date_<? echo $UniqKey;?>">
            </td>
            <td> 
                <? SelectTime("1","","","",$disabled,$condition,"return ChkTime(start_time_".$UniqKey.", end_time_".$UniqKey.")","","start_time[$UniqKey]",$STime,"start_time_".$UniqKey);?>
                <input type="hidden" name="Hidstart_time[<? echo $UniqKey;?>]" id="Hidstart_time_<? echo $UniqKey;?>">
            </td>

            <td>
                <? SelectTime("1","","","",$disabled,$condition,"return ChkTime(start_time_".$UniqKey.", end_time_".$UniqKey.")","","end_time[$UniqKey]",$STime,"end_time_".$UniqKey);?>
                <input type="hidden" name="Hidend_time[<? echo $UniqKey;?>]" id="Hidend_time_<? echo $UniqKey;?>">
            </td>
            <td>
                <input type="password" name="password[<? echo $UniqKey;?>]" id="password_<? echo $UniqKey;?>" placeholder="Enter Password">
            </td>
            <td>
                <input type="password" name="conf_pass[<? echo $UniqKey;?>]" id="conf_pass_<? echo $UniqKey;?>" placeholder="Enter Confirm Password">
            </td>
            
            <td><?
                if(empty($ArrQpPdfFile[$UniqKey]) )
                {?>
                    <input type="file" name="browse_<? echo $UniqKey;?>" id="browse_<? echo $UniqKey;?>"><?
                }?>
                <input type="hidden" name="HiddenBrowse[<? echo $UniqKey;?>]" id="HiddenBrowse_<? echo $UniqKey;?>">
            </td>
            <td align="center">
                <?
                if(!empty($ArrQpPdfFile[$UniqKey]) )
                {
                    ?><a href="#" onclick="window.open('UploadQPaperView.php?OXX=<?echo base64_encode($ArrQpId[$UniqKey]); ?>', '_blank', 'location=yes,height=570,width=520,scrollbars=yes,status=yes');"> <i class="fa fa-eye" style="font-size:14px"></i> </a> 
                
                    <?  
                    if(empty($AssignEPaper[$ArrQpId[$UniqKey]]))
                    { 
                        if( ($DbLiveDt > $CurrentDate) or ($DbLiveDt>=$CurrentDate and ($CurrentDateTime < $StartDateTime or $CurrentDateTime < $EndDateTime)  ) )
                        {?>
                            | <a href="#" onclick='ajax_combo3("UploadQPaperSave.php","#pdf_upload","#res","",".body_overlay","EnableToEdit","<? echo $UniqKey; ?>");'> <i class="fa fa-pencil-square" style="font-size:14px"></i> </a>
                           <?
                        }
                        ?>
                        |
                           <a href="#" onclick='ajax_combo3("UploadQPaperSave.php","#pdf_upload","#res","",".body_overlay","ConfirmToDelete","<? echo $ArrQpId[$UniqKey]; ?>");'> <i class="fa fa-trash" style="font-size:14px;color:red;"></i> </a>
                       <?
                    }
                }
                ?>
            </td>
        </tr> <?
        if(!empty($ArrQpId[$UniqKey]))
        {
            $decrypted = openssl_decrypt($ArrQpPassword[$UniqKey],"AES-128-ECB", $keyForEncy);
            
            ?>
            <script type="text/javascript">
                $('#live_date_<? echo $UniqKey;?>').val('<? echo $DbLiveDt; ?>');
                $('#Hidlive_date_<? echo $UniqKey;?>').val('<? echo $DbLiveDt; ?>');
                $('#start_time_<? echo $UniqKey;?>').val('<? echo $DbStartTime;?>');
                $('#Hidstart_time_<? echo $UniqKey;?>').val('<? echo $DbStartTime;?>');
                $('#end_time_<? echo $UniqKey;?>').val('<? echo $DbEndTime;?>');
                $('#Hidend_time_<? echo $UniqKey;?>').val('<? echo $DbEndTime;?>');
                $('#password_<? echo $UniqKey;?>').val('<? echo $decrypted;?>');
                $('#conf_pass_<? echo $UniqKey;?>').val('<? echo $decrypted;?>');
                $('#HiddenBrowse_<? echo $UniqKey;?>').val('<? echo $ArrQpPdfFile[$UniqKey];?>');

                var numbers = ['live_date_<? echo $UniqKey;?>','start_time_<? echo $UniqKey;?>','end_time_<? echo $UniqKey;?>','password_<? echo $UniqKey;?>','conf_pass_<? echo $UniqKey;?>'];
                numbers.forEach(DisableAllFields);

                function DisableAllFields(value, index, array) 
                {
                    $('#'+value).prop('disabled',true);
                    $('#'+value).css('background-color','#eeee');
                   $('#'+value).css('pointer-events;','none');
                }
            </script> <?
        }
    }?>
</div>
</div>