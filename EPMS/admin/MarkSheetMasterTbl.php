<style>
  #myTable tr:hover {
          background-color: #b9b9bb;
        }
</style>
<table id="myTable" class="table" style="font-size:13px;">
<thead>
    <tr>
        <th style="text-align:center;">Sr.No.</th>
        <th style="text-align:left;">Mark Sheet Name</th>
        <th style="text-align:left;">Mark Sheet Orientation</th>
        <th style="text-align:left;">Mark Sheet Type</th>
        <th style="text-align:left;">Mark Sheet Remark</th>
        <th style="text-align:center;">Action</th>
    </tr>
</thead>
<tbody>
<?
 $SqlAssignMarkSheet="SELECT distinct MarkSheetId FROM `AssignMarkSheet` where EntryStat='1'";
$ResSqlAssignMarkSheet=fexecute($SqlAssignMarkSheet); unset($AssignedMarkSheetId);
while($GetResAssignMarkSheet=farray_fetch($ResSqlAssignMarkSheet))
{
    extract($GetResAssignMarkSheet);
    $AssignedMarkSheetId[]=$MarkSheetId;
}

$SqlMarkSheetMaster="select * from MarkSheetMaster where MarkSheetStat='1'";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
{
    extract($GetMarkSheetMaster);
    $JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
    $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
    $MarkSheetOrientName=get_val("select CdDesc from codes where CdType='ORIEN' and CdId='$MarkSheetOrient' limit 1","CdDesc");
    $DataId=$MarkSheetId;
    ?>
    <tr>
        <td style="text-align:center;"><? echo ++$Counter; ?></td>
        <td style="text-align:left;"><? echo $MarkSheetName; ?></td>
        <td style="text-align:left;"><? echo $MarkSheetOrientName; ?></td>
        <td style="text-align:left;"><? if($MarksheetType=='2'){ echo "Subject Group Wise Marksheet";}else{ echo "General Marksheet";}?></td>
        <td style="text-align:left;"><? echo $MarkSheetRmk; ?></td>
        <td style="text-align:center;">
            <a href="MarkSheetConfig.php?MarkSheetId=<? echo $MarkSheetId; ?>"><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;padding-right:2px;"></i>
            <b>|<b>
            <a  data-toggle="modal" data-prod-id="<? echo "Marksheet Schema : ".$MarkSheetName;?>" data-id="<? echo $DataId ;?>" title="Copy" class="open-AddBookDialog" data-target="#myModal_<? echo $MarkSheetId; ?>" >
                <i class="fa fa-files-o" aria-hidden="true" style="color:blue;font-size:15px;padding-right:2px;" ></i>
            </a>

            <? 
            if(( !in_array($MarkSheetId,$AssignedMarkSheetId) and $MarksheetType=='1') or $MarksheetType=='2' )
            {?>
                <b>|<b>
                <a href="#"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;padding-left:2px;"  onclick='ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#ShowMsg","",".body_overlay","DeleteMarkSheetConfirmation",<?php echo $MarkSheetId; ?>)'></i><?
            }
            ?>
           
        </td>
    </tr>
    <div id="myModal_<? echo $MarkSheetId; ?>" class="modal fade  " role="dialog" >
        <div class="modal-dialog modal-lg" style="left: 0px; margin-left: 200px;margin-right: 200px;width: 975px;">
            <div class="modal-content">
                <div class="modal-header" style="padding-top: 5px; padding-bottom: 5px; height: 36px;">
                    <h4 class="modal-title"><p id="pTest"></p></h4>
                </div>
                <div class="modal-body row" id="CpySchema_<? echo $MarkSheetId; ?>"> 
                
                </div>
            </div>
        </div>
    </div>
    <?
}
?>
</tbody>
</table>
<script>
    $(document).on("click", ".open-AddBookDialog", function ()
    {
        var myBookId = $(this).data('id');
        var docname = $(this).data('prod-id');
        $('p#pTest').text(docname);
        ajax_combo3("MarkSheetConfigSave.php","#MarkSheetMaster","#CpySchema_"+myBookId,"",".body_overlay","CopyMarksheetSchema",myBookId);
    });
</script>