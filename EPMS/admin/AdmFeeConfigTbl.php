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
        $SqlAdmFeeSchmMaster="select * from AdmFeeSchmMaster where FeeSchmStat='1'";
        $ResAdmFeeSchmMaster=fexecute($SqlAdmFeeSchmMaster);
        $Count=0;
        while($GetAdmFeeSchmMaster=farray_fetch($ResAdmFeeSchmMaster))
        {
            extract($GetAdmFeeSchmMaster);
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $FeeSchmName; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $FeeSchmDesc; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick='return ajax_combo3("AdmFeeConfigSave.php","#AdmFeesConfig","#SaveMessage","",".body_overlay","EditSchema","<? echo $FeeSchmId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="AdmFeeMaster.php?A=<? echo base64_encode($FeeSchmId); ?>" data-toggle="tooltip" title="Configure Fees Structure" data-placement="left"><i class="fa fa-cogs" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="#" data-toggle="tooltip" title="Print" data-placement="left" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:blue;font-size:15px;"></i></a>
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