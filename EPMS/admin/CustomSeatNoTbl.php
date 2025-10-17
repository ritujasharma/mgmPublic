<?
$SqlExmForms="select distinct(EfCgId) from ExamForms where ExmId='$ExmId' and EfEmId='$EmId'";
$ResExmForms=fexecute($SqlExmForms);
while($GetExmForms=farray_fetch($ResExmForms))
{
    extract($GetExmForms);
    $ArrOfCollegeId[]=$EfCgId;
}
?>
<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th nowrap width="05%" style="text-align:center;">Sr. No.</th>
                    <th nowrap width="10%" style="text-align:center;">College Code</th>
                    <th nowrap width="65%" style="text-align:left;">College Name</th>
                    <th nowrap width="10%" style="text-align:center;">Sequence No.</th>
                    <th nowrap width="10%" style="text-align:center;">Buffer Size</th>
                </tr>
            </thead>
            <tbody>
            <?
            $SqlCounter="select CId, CgId, CgSeqNo, CgBufSize from counter where ExmId='$ExmId' and EmId='$EmId' and CounterFor='EXAM'";
            $ResCounter=fexecute($SqlCounter);
            while($GetCounter=farray_fetch($ResCounter))
            {
                extract($GetCounter);
                $ArrOfCounterCId[]=$CId;
                $ArrOfCounterCgId[]=$CgId;
                $ArrOfCounterCgSeqNo[]=$CgSeqNo;
                $ArrOfCounterCgBufSize[]=$CgBufSize;
            }
            
            $SqlClgMaster="select CgCode, CgId, CgName from Colleges where CgId IN ( '" . implode($ArrOfCollegeId, "', '") . "' )";
            $ResClgMaster=fexecute($SqlClgMaster);
            while($GetClgMaster=farray_fetch($ResClgMaster))
            {
                extract($GetClgMaster);
                $Mode='I';
                if(in_array($CgId, $ArrOfCounterCgId))
                {
                    $Index1=array_search($CgId, $ArrOfCounterCgId);
                    $SequeNo=$ArrOfCounterCgSeqNo[$Index1];
                    $BufSize=$ArrOfCounterCgBufSize[$Index1];
                    $AutoId=$ArrOfCounterCId[$Index1];
                    $Mode='U';
                }
            ?>
                <tr>
                    <td nowrap style="text-align:center;"><? echo ++$Counter; ?></td>
                    <td nowrap style="text-align:center;"><? echo $CgCode; ?></td>
                    <td nowrap style="text-align:left;"><? echo $CgName; ?></td>
                    <td nowrap style="text-align:center;"><input type='number' name='SequeNo[]' id='SequeNo[]' value='<? echo $SequeNo; ?>'></td>
                    <td nowrap style="text-align:center;"><input type='number' name='BufSize[]' id='BufSize[]' value='<? echo $BufSize; ?>'></td>
                </tr>
                <input type='hidden' name='ArrOfCgId[]' id='ArrOfCgId[]' value='<? echo $CgId; ?>'>
                <input type='hidden' name='ArrOfCgMode[]' id='ArrOfCgMode[]' value='<? echo $Mode; ?>'>
                <input type='hidden' name='ArrOfAutoId[]' id='ArrOfAutoId[]' value='<? echo $AutoId; ?>'>
            <?
            } ?>
            </tbody>
        </table>
    </div>
</div>