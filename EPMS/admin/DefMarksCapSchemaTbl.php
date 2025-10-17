<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Schema Name</th>
            <th style="text-align:left">Schema Description</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlMarkCaptSchmMaster="select * from MarkCaptSchmMaster where MCaptSchmStat='1'";
        $ResMarkCaptSchmMaster=fexecute($SqlMarkCaptSchmMaster);
        $Count=0;
        while($GetMarkCaptSchmMaster=farray_fetch($ResMarkCaptSchmMaster))
        {
            extract($GetMarkCaptSchmMaster);
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $MCaptSchmName; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $MCaptSchmDesc; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <a href="#" data-toggle="tooltip" data-placement="left" title="Edit" onclick='return ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#SaveMessage","",".body_overlay","EditSchema","<? echo $MCaptSchmId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="ConfQualCapSchema.php?A=<? echo base64_encode($MCaptSchmId); ?>" data-toggle="tooltip" data-placement="left" title="Configure Qualification Schema"><i class="fa fa-cogs" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="ConfMeritTieRules.php?A=<? echo base64_encode($MCaptSchmId); ?>" data-toggle="tooltip" data-placement="left" title="Configure Merit Tie Rules"><i class="fa fa-balance-scale" aria-hidden="true" style="color:brown;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="#" data-toggle="tooltip" data-placement="left" title="Print" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:blue;font-size:15px;"></i></a>
                    </td>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="5">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);</script>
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