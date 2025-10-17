
<table id="myTable" class="table table-hover" width="100%">
<thead>
    <tr>
        <th style="text-align:left">No.</th>
        <th style="text-align:left">Exam Name </th>
        <th style="text-align:left">Action</th>
    </tr>
</thead>
<tbody>
    <?
       $SqlExam="select EmName, EmId from Exams where CfBrId='$sel_branch' and CfCoId='$sel_course' and EntryStat='1'";
        $ResExam=fexecute($SqlExam);
        $Count=0;
        while($GetRes=farray_fetch($ResExam))
        {
            extract($GetRes);
            $GetEmId=get_val("select EmId from AssignModCriteria where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' and ModCriId='$ModCriId' limit 1","EmId");
            $GetCap=get_val("select ModCriName from ModCriteriaMaster where ModCriId='$ModCriId' and ModCriStat='1' limit 1","ModCriName");
            ?>
            <tr>
                <td><?echo ++$Count; ?></td>
                <td><?echo $EmName; ?></td>
                <td>
                <input type="checkbox" name="EmId" id="EmId" value="<? echo $EmId; ?>" <?if($EmId==$GetEmId){?> Checked <?}?> required/>
                    <?if($EmId==$GetEmId)
                    {
                        echo $GetCap;
                    }?>
                </td>
               <!--  <input type="text" name="EmId" id="EmId" value="<? echo $EmId; ?>" /> -->
            </tr>
            <?
        }
    ?>
</tbody>
<table>