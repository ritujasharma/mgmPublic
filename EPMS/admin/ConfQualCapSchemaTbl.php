<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">University</th>
            <th style="text-align:left">Qualification Name</th>
            <th style="text-align:left">Pattern</th>
            <th style="text-align:center">No. Of Years / Semesters</th>
            <th style="text-align:left">Totalling Mode</th>
            <th style="text-align:left">Gap Deduction Level</th>
            <th style="text-align:center">Gap Deduction Percentage</th>
            <th style="text-align:center">End Of Hierarchy</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $Condition="";
        if($QualUniType!='')
        {
            $Condition=$Condition." and QualUniType='$QualUniType'";
            // if($QualPattern!='')
            // {
            //     $Condition=$Condition." and QualPattern='$QualPattern'";
            // }
        }
        $SqlMarkCaptQualMaster="select * from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId' and QualStat='1' $Condition";
        $ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
        $Count=0;
        while($GetMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster))
        {
            extract($GetMarkCaptQualMaster);
            $QualUniTypeVal=get_val("select CdDesc from codes where CdType='PRE_UNI' and CdId='$QualUniType' limit 1","CdDesc");
            $QualPatternVal=get_val("select CdDesc from codes where CdType='PAT' and CdId='$QualPattern' limit 1","CdDesc");
            $QualTotalVal=get_val("select CdDesc from codes where CdType='QMarkTot' and CdId='$QualTotal' limit 1","CdDesc");
            $QualDedLvlVal=get_val("select CdDesc from codes where CdType='DedLvlGap' and CdId='$QualDedLvl' limit 1","CdDesc");
            $QualEndTreeVal="No";
            if($QualEndTree==1){ $QualEndTreeVal="Yes"; }
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $QualUniTypeVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $QualName; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $QualPatternVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $QualDuration; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $QualTotalVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $QualDedLvlVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $QualDedPercent; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $QualEndTreeVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <a href="#" onclick='return ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","EditSchema","<? echo $QualId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="ConfExamCapSchema.php?A=<? echo base64_encode($MCaptSchmId); ?>&B=<? echo base64_encode($QualId); ?>"><i class="fa fa-cogs" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="#" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:blue;font-size:15px;"></i></a>
                    </td>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="10">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>