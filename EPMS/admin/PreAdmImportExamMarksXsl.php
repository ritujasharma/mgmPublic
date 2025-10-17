<?php
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=EntrnaceExamMarksStudList_".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$HeaderColspan=5;
?>
<table border='1'>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Academic Year : <? echo $AcadSesName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Pre Admission Marks Import File</th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;"><?php echo GetChildAdmModeName($AdmModeId); ?></th></tr>
</table>
<br>
<br>
<table border='1'>
    <tr>
        <th style="text-align:Center;">Sr. No.</th>
        <th style="text-align:Center;">Academic Year Id</th>
        <th style="text-align:Center;">Admission Mode Id</th>
        <th style="text-align:Center;">Roll No.</th>
        <th style="text-align:Center;">Marks Obtained</th>
    </tr>
<?php
$SqlExportExcel="select StudReqSnNo, StudReqAdmModeId, StudReqRollNo from PreAdmStudRequest where StudReqSnNo='$sel_session' and StudReqAdmModeId='$AdmModeId' and StudReqHallTkt='1' and StudReqStat='1' and EntryStat='E' and StudReqId IN (select StudReqId from PreAdmAttendMarks where AdmModeId='$AdmModeId' and StudStatus='1' and IsActive='1') order by StudReqCent, StudReqRollNo";
$ResExportExcel=fexecute($SqlExportExcel);
while($GetExportExcel=farray_fetch($ResExportExcel))
{
    extract($GetExportExcel);
    ?>
    <tr>
        <td style="mso-number-format:'@';text-align:Center;"><?php echo ++$Counter; ?></td>
        <td style="mso-number-format:'@';text-align:Center;"><?php echo $StudReqSnNo; ?></td>
        <td style="mso-number-format:'@';text-align:Center;"><?php echo $StudReqAdmModeId; ?></td>
        <td style="mso-number-format:'@';text-align:Center;"><?php echo $StudReqRollNo; ?></td>
        <td style="mso-number-format:'@';text-align:Center;"></td>
    </tr>
    <?php
}
?>
</table>