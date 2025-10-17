<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Schema Name</th>
            <th style="text-align:left">Schema Description</th>
            <th style="text-align:center">
                <input type="button" id="toggle" width="100px" class="btn btn-primary btn-xs" value="Select All" onClick="AssignRightsDoThis('ArrFees','toggle')" />
            </th>
        </tr>
    </thead>
    <tbody>
    <?
        $ClgStatCondi="";
        if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
        {
            $ClgStatCondi = " and ClgStat='$ClgStat'";
        }
        
        $FetchOld="select FeeSchmId from AdmFeeMaster where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi";
        $ResFetchOld=fexecute($FetchOld);
        while ($FetChId=farray_fetch($ResFetchOld)) 
        {
            $ArrFeeSchmId[]=$FetChId['FeeSchmId'];
        }

        $SqlAdmFeeSchmMaster="select * from AdmFeeSchmMaster where FeeSchmStat='1'";
        $ResAdmFeeSchmMaster=fexecute($SqlAdmFeeSchmMaster);
        $Count=0;
        while($GetAdmFeeSchmMaster=farray_fetch($ResAdmFeeSchmMaster))
        {
            extract($GetAdmFeeSchmMaster);
            $ArrFeeSchmIdMaster[]=$FeeSchmId;
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $FeeSchmName; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $FeeSchmDesc; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <input type="checkbox" name="ArrFees[]" value="<?php echo $FeeSchmId;?>" 
                        <?if (in_array ($FeeSchmId,$ArrFeeSchmId)){ echo "checked"; }?> />
                        <input type="hidden" name="HidFeeSchmId[]" value="<?php echo $FeeSchmId; ?>">
                        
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
