<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr style="font-weight:bold;">
        <th width="05%" style="text-align:center;">No.</th>
        <th width="65%" style="text-align:left;">College Name</th>
        <th width="15%" style="text-align:center;">PR No.</th>
        <th width="15%" style="text-align:center;">Roll No.</th>
    </tr>
</thead>
<tbody>
<?php
$SqlCollegeMaster="select CgId, CgCode, CgName from Colleges where EntryStat='1'";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($AbsentStudentData=farray_fetch($ResCollegeMaster))
{
    extract($AbsentStudentData);
    $ArrOfCgName[$CgId]=$CgCode." - ".$CgName;
}
$SrNo=0;
$SqlAbsentStudentData="select RgNo, CgId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId='$AnsChildEsId' and ChildSeq='CAP_AB' and ObtMarks=-11 and EntryFlag='E'";
$ResAbsentStudentData=fexecute($SqlAbsentStudentData);
while($GetAbsentStudentData=farray_fetch($ResAbsentStudentData))
{
    extract($GetAbsentStudentData);
    $ArrOfRgNo[]=$RgNo;
    $ArrOfCgId[$RgNo]=$CgId;
}

$SqlRollNoData="select EfRgId, EfRollNo from ExamForms where EfRgId IN ( '" . implode($ArrOfRgNo, "', '") . "' )";
$ResRollNoData=fexecute($SqlRollNoData);
while($GetRollNoData=farray_fetch($ResRollNoData))
{
    extract($GetRollNoData);
    $ArrOfEfRollNo[$EfRgId]=$EfRollNo;

}

foreach($ArrOfRgNo as $SingleRgNo)
{  
    $CgId=$ArrOfCgId[$SingleRgNo];
    ?>
    <tr>
        <td style="text-align:center;"><?php echo ++$SrNo; ?></td>
        <td style="text-align:left;"><?php echo $ArrOfCgName[$CgId]; ?></td>
        <td style="text-align:center;"><?php echo $SingleRgNo; ?></td>
        <td style="text-align:center;"><?php echo $ArrOfEfRollNo[$SingleRgNo]; ?></td>
    </tr>
    <?php
}
?>
</tbody>
</table>