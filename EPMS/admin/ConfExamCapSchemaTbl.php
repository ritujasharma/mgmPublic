<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Exam Name</th>
            <th style="text-align:center">Exam Sr. No.</th>
            <th style="text-align:center">No. Of Subjects</th>
            <th style="text-align:left">Totalling Mode</th>
            <th style="text-align:left">Attempt Deduction Level</th>
            <th style="text-align:center">Attempt Deduction Percentage</th>
            <th style="text-align:center">End Of Hierarchy</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlMarkCaptExmMaster="select * from MarkCaptExmMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmStat='1'";
        $ResMarkCaptExmMaster=fexecute($SqlMarkCaptExmMaster);
        $Count=0;
        while($GetMarkCaptExmMaster=farray_fetch($ResMarkCaptExmMaster))
        {
            extract($GetMarkCaptExmMaster);
            $QualUniTypeVal=get_val("select CdDesc from codes where CdType='PRE_UNI' and CdId='$QualUniType' limit 1","CdDesc");
            $QualPatternVal=get_val("select CdDesc from codes where CdType='PAT' and CdId='$QualPattern' limit 1","CdDesc");
            $ExmTotalVal=get_val("select CdDesc from codes where CdType='QMarkTot' and CdId='$ExmTotal' limit 1","CdDesc");
            $ExmDedLvlVal=get_val("select CdDesc from codes where CdType='DedLvlAtm' and CdId='$ExmDedLvl' limit 1","CdDesc");
            $ExmEndTreeVal="No";
            if($ExmEndTree==1){ $ExmEndTreeVal="Yes"; }
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ExmName; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $ExmSrNo; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $ExmSub; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ExmTotalVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ExmDedLvlVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $ExmDedPercent; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $ExmEndTreeVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <a href="#" onclick='return ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","EditSchema","<? echo $ExmId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="ConfSubCapSchema.php?A=<? echo base64_encode($MCaptSchmId); ?>&B=<? echo base64_encode($QualId); ?>&C=<? echo base64_encode($ExmId); ?>"><i class="fa fa-cogs" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="#" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:blue;font-size:15px;"></i></a>
                    </td>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="9">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>