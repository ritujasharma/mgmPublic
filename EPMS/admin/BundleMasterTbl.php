<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table  th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<table id="myTable" width="20%" class="table mytable table-hover table-bordered">
<tr style="font-weight:bold;">
    <th style="text-align:center;">Sr. No.</th>
    <th style="text-align:center;">Bundle Number</th>
    <th style="text-align:center;">Bundle Size</th>
    <th style="text-align:center;">Action</th>
</tr>
<?
extract($_POST);
$ChildEsId = GetChildEsId($CfIsAns);

$SqlBundleMaster="select BundleId, BundleNo, BundleSize, BundleSizeReg from BundleMaster where CapCentId='$sel_center' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and BundleStat='1' and EntryStat='1'";
$ResBundleMaster=fexecute($SqlBundleMaster);
while($GetBundleMaster=farray_fetch($ResBundleMaster))
{
    extract($GetBundleMaster);
    ?>
    <tr>
        <td style="text-align:center;"><? echo ++$Counter; ?></td>
        <td style="text-align:center;"><? echo $BundleNo; ?></td>
        <td style="text-align:center;"><? echo $BundleSize; ?></td>
        <td style="text-align:center">
            <a href="#" onclick='return ajax_combo3("BundleMasterSave.php","#BundleMaster","#SaveMsg","",".body_overlay","EditBundle","<? echo $BundleId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
            <?php if($BundleSizeReg==0){ echo " <b>|</b> ";?>
            <a href="#" onclick='return ajax_combo3("BundleMasterSave.php","#BundleMaster","#SaveMsg","",".body_overlay","DeleteBundle","<? echo $BundleId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><?php } ?>
        </td>
    </tr>
    <?
}
?>
</table>