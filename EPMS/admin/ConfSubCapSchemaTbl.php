<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Subject Name</th>
            <th style="text-align:left">Totalling Mode</th>
            <th style="text-align:left">Mark Mode</th>
            <th style="text-align:left">Child</th>
            <th style="text-align:center">End Of Hierarchy</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlMarkCaptSubMaster="select * from MarkCaptSubMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubStat='1'";
        $ResMarkCaptSubMaster=fexecute($SqlMarkCaptSubMaster);
        $Count=0;
        while($GetMarkCaptSubMaster=farray_fetch($ResMarkCaptSubMaster))
        {
            extract($GetMarkCaptSubMaster);
            $SubTotalVal=get_val("select CdDesc from codes where CdType='QMarkTot' and CdId='$SubTotal' limit 1","CdDesc");    
            $SubMarkModeVal=get_val("select CdDesc from codes where CdType='MkMode' and CdId='$SubMarkMode' limit 1","CdDesc");
            $ArrSubChild=array_filter(explode("|",$SubChild));
            $StrSubChild="";
            foreach ($ArrSubChild as $SingleSubChild)
            {
                $StrSubChild=$StrSubChild.get_val("select CdDesc from codes where CdType='MkModeVal' and CdId='$SingleSubChild' and CdSpFlag like '%|$SubMarkMode|%' limit 1","CdDesc")."<br>";
            }
            $SubEndTreeVal="No";
            if($SubEndTree==1){ $SubEndTreeVal="Yes"; }
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $SubName; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $SubTotalVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $SubMarkModeVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $StrSubChild; ?></td>
                    <td style="text-align:center; vertical-align:middle;"><? echo $SubEndTreeVal; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <a href="#" onclick='return ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","EditSchema","<? echo $SubId; ?>")'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;"></i></a>
                        <b> | </b>
                        <a href="#" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:blue;font-size:15px;"></i></a>
                    </td>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="7">No Records Found...!</td>
                <script>$("#Entpdf").prop("disabled", true);</script>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>