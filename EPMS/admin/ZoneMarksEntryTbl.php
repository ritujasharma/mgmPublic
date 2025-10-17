<?
$SqlSchoolId="select CgId from Colleges where CfBhiseCode IN (select CfCgOtherCode from Colleges where CgId='$CenterId')";
$ResSchoolId=fexecute($SqlSchoolId);
while($GetSchoolId=farray_fetch($ResSchoolId))
{
    extract($GetSchoolId);
    $ArrOfCgId[]=$CgId;
}
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="30%" style="text-align:center">Roll No</th>
            <th width="10%" style="text-align:center">Marks Obtained</th>
            <th width="10%" style="text-align:center">Passing Marks</th>
            <th width="10%" style="text-align:center">Total Marks</th>
            <th width="15%" style="text-align:center">Ip Address</th>
            <th width="15%" style="text-align:center">Entry Time</th>
        </tr>
    </thead>
    <tbody>
<?php
$SqlShowMarks="select ObtMarks, MaxMarks, PassMarks, RgNo, EntryTime, IpAddress from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and CgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) and EntryFlag='E' order by EntryTime desc limit 20";
$ResShowMarks=fexecute($SqlShowMarks);
while($GetShowMarks=farray_fetch($ResShowMarks))
{
    extract($GetShowMarks);
    $EfRollNo=get_val("select EfRollNo from ExamForms where EfRgId='$RgNo' and ExmId='$ExmId' and EfEmId='$EmId' limit 1","EfRollNo");

    if($ObtMarks=="-11.11" or $ObtMarks=="-11")
    {
        $ObtMarks="AB";
    }

    if($ObtMarks=="-12")
    {
        $ObtMarks="NA";
    }

    if($ObtMarks=="-13")
    {
        $ObtMarks="UF";
    }
    ?>
        <tr>
            <td style="text-align:center"><? echo ++$Counter; ?></td>
            <td style="text-align:center"><? echo $EfRollNo; ?></td>
            <td style="text-align:center"><? echo $ObtMarks; ?></td>
            <td style="text-align:center"><? echo $PassMarks; ?></td>
            <td style="text-align:center"><? echo $MaxMarks; ?></td>
            <td style="text-align:center"><? echo $IpAddress; ?></td>
            <td style="text-align:center"><? echo $EntryTime; ?></td>
        </tr>
    <?php
}
?>
    </tbody>
</table>