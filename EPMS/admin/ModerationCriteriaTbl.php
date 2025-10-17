<table id="myTable" class="table table-hover" width="100%">
<thead>
    <tr>
        <th style="text-align:center">No.</th>
        <th style="text-align:left">Moderation Criteria Name</th>
        <th style="text-align:left">Moderation Criteria Description</th>
        <th style="text-align:center">Action</th>
    </tr>
</thead>
<tbody>
<?
    $SqlModCriteria="select * from ModCriteriaMaster where ModCriStat='1'";
    $ResFetch=fexecute($SqlModCriteria);
    $Count=0;
    while($GetRes=farray_fetch($ResFetch))
    {
        extract($GetRes);
?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $ModCriName; ?></td>
            <td style="text-align:left; vertical-align:middle;"><? echo $ModCriDesc; ?></td>
            <td style="text-align:center; vertical-align:middle;">
                <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick='return ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#SaveMessage","",".body_overlay","EditCriteria","<? echo $ModCriId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                <b> | </b>
                <a href="ConfModCriteriaMaster.php?A=<? echo base64_encode($ModCriId); ?>" data-toggle="tooltip" title="Configure Criteria" data-placement="left"><i class="fa fa-cogs" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                <b> | </b>
                <a href="#" onclick="return del_ModCriId(<?echo $ModCriId; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
        </tr>
<?
    }
    if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="5">No Records Found...!</td>
                <!-- <script>$("#Entpdf").prop("disabled", true);</script> -->
            </tr>
    <?
        }
    ?>
</tbody>
</table>
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>