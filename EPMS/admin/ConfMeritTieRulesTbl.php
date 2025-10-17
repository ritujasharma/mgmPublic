<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Tie Rule</th>
            <th style="text-align:left">Tie On</th>
            <th style="text-align:left">Tie Weight</th>
        </tr>
    </thead>
    <tbody>
    <?
        $AdmMeritId=get_val("select AdmMeritId from AdmMeritTieMaster where MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualId='$QualId' and TieType='$TieType' and AdmMeritStat='1' and EntryStat='E' limit 1","AdmMeritId");
        $SqlAdmMeritTieChild="select * from AdmMeritTieChild where AdmMeritId='$AdmMeritId' and AdmMeritChildStat='1' and EntryStat='E'";
        $ResAdmMeritTieChild=fexecute($SqlAdmMeritTieChild);
        $Count=0;
        while($GetAdmMeritTieChild=farray_fetch($ResAdmMeritTieChild))
        {
            extract($GetAdmMeritTieChild);
            $TieRuleVal=get_val("select CdDesc from codes where CdType='TieRule' and CdId='$TieRule' limit 1","CdDesc");
            $ArrTieOn=array_filter(explode("|",$TieOn));
            $StrTieOn="";
            foreach ($ArrTieOn as $SingleTieOn)
            {
                $StrTieOn=$StrTieOn.get_val("select ExmName from MarkCaptExmMaster where ExmId='$SingleTieOn' limit 1","ExmName")."<br>";
            }    

            $QualEndTreeVal="No";
            if($QualEndTree==1){ $QualEndTreeVal="Yes"; }
    ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $TieRuleVal; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $StrTieOn; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $TieWeight; ?></td>
                </tr>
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