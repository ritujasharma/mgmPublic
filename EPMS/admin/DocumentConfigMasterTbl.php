<style>
    tr:hover {
            background-color: #b9b9bb;
        }
</style>
<table id="myTable" class="table" style="font-size:13px;">
    <thead>
        <tr>
            <th style="text-align:center;">Sr.No.</th>
            <th style="text-align:left;">Document Schema Name</th>
            <th style="text-align:left;">Document Schema Type</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
    $SqlMarkSheetMaster="select * from DocConfigMaster where DcmStat='1'";
    $ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
    while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
    {
        extract($GetMarkSheetMaster);
        ?>
        <tr>
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:left;"><? echo $DcmSchName; ?></td>
            <td style="text-align:left;"><? echo $DcmSchUpd; ?></td>
            <td style="text-align:center;">
                <a href="DocumentConfig.php?DocId=<? echo $DcmId; ?>"><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;padding-right:2px;"></i><b>|<b>
                <a href="#"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;padding-left:2px;"  onclick='ajax_combo3("DocumentConfigSave.php","#DocConfig","#ShowMsg","",".body_overlay","DeleteDocSchema",<? echo $DcmId; ?>)'></i>
            </td>
        </tr>
        <?
    }
?>
</tbody>
</table>