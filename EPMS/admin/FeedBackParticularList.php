<?
$ShowPagination='1';
require("../shared/shared_files.php");
?>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
height: 10px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<script>
function AssignRightsDoThis()
{
    var checkboxes = document.getElementsByName('ArrFhId[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
    }
    else{
        button.value = 'Select All';
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
</script>
<div class="col-md-12">
    <table id="abc" class="table table-hover" style="width:100%!important;">
    <thead>
        <tr>
            <th width="2%">SrNo.</th>
            <th width="2%">Order</th>
            <th>Particulars</th>
            <th width="08%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
        </tr>
    </thead>
    <tbody>
        <?
        $ParticularSql = "SELECT * FROM `CtAssignFeedbackHeads` where FHeadTyp='$Gri_HType' and FSubHTyp='$Gri_SHType' and AssFhStat='1' and EntryStat='E'";
        $ParticularRes = fexecute($ParticularSql);
        while($ParticularRow=farray_fetch($ParticularRes))
        {
            $ArrPrevFhId[] = $ParticularRow['FhId'];
        }

        $GetFMasterId = get_val("SELECT count(FmId) as Cnt FROM `CtFeedbackMaster` where FeedHeadTyp='$Gri_HType' and FeedSubHTyp ='$Gri_SHType' and FeedMStat='1' and EntryStat='E'","Cnt");
        if ($GetFMasterId>0) 
        {
            $GetMasterSql = "SELECT FmId FROM `CtFeedbackMaster` where FeedHeadTyp='$Gri_HType' and FeedSubHTyp ='$Gri_SHType' and FeedMStat='1' and EntryStat='E'";
            $ResMasterSql = fexecute($GetMasterSql);
            unset($AllArrFhId);
            while($RowMasterSql = farray_fetch($ResMasterSql))
            {
                $FmId = $RowMasterSql['FmId'];
                $GetChildSql = "SELECT FhId from CtFeedbackMasterChild where FmId='$FmId' and FbStat='1' and EntryStat='E'";
                $ResChildSql = fexecute($GetChildSql);
                unset($ArrFhId);
                while($RowChildSql = farray_fetch($ResChildSql))
                {
                    $ArrFhId[]=$RowChildSql['FhId'];
                }
                $AllArrFhId = array_merge($ArrFhId);
            }
        }
        
        $Sql = "select * from CtFeedbackHeads where ParticularsStat='1'";
        $ResSql = fexecute($Sql);
        $Count = 1;
        while($RowSql=farray_fetch($ResSql))
        {
            extract($RowSql);
            ?>
            <tr>
                <td><?echo $Count++;?></td>
                <td><?echo $FhId;?></td>
                <td><?echo $Particulars;?></td>
                <td style="text-align:center">
                    <input name="ArrFhId[]" type="checkbox" value="<?echo $FhId;?>" <? if(in_array($FhId,$ArrPrevFhId)){ echo "checked"; }?> <?if(in_array($FhId,$AllArrFhId)){ echo "disabled"; }?>/>
                </td>
                <input name="ArrAllFhId[]" type="hidden" value="<?echo $FhId;?>">
            </tr>
            <?
        }
        ?>
    </tbody>
    </table>
</div>