<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center;">No.</th>
            <th width="60%" style="text-align:left;">Exam Name</th>
            <th width="10%" style="text-align:center;">Total Records</th>
            <th width="10%" style="text-align:center;">Processed Records</th>
            <th width="10%" style="text-align:center;">Status Report</th>
            <th width="10%" style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$Counters=0;
$SqlExams="select EmId, EmName, EmSrNo from Exams where CfBrId=$sel_branch and CfCoId=$sel_course and EntryStat=1";
$ResExams=fexecute($SqlExams);
while($GetExams=farray_fetch($ResExams)){
    extract($GetExams);

    $TotalRecords=0;
    $ProcessedRecords=0;
    $ErrorRecords=0;
    $SqlRecordMaster="select TemplateId, TemplateStatus from TemplateMaster where ExmId=$ExmId and EmId=$EmId and TemplateFor=2 and EntryStat=1";
    $ResRecordMaster=fexecute($SqlRecordMaster);
    while($GetRecordMaster=farray_fetch($ResRecordMaster)){
        extract($GetRecordMaster);
        $TotalRecords++;
        if($TemplateStatus!=0){
            $ProcessedRecords++;
        }
    }
    ?>
    <tr>
        <td width="05%" style="text-align:center;"><?php echo ++$Counters; ?></td>
        <td width="60%" style="text-align:left;"><?php echo $EmName; ?></td>
        <td width="10%" style="text-align:center;"><?php echo $TotalRecords; ?></td>
        <td width="10%" style="text-align:center;"><?php echo $ProcessedRecords; ?></td>
        <td width="10%" style="text-align:center;"><a target="_blank" href="ProcessOldStudentDataExcelReport.php?ExmId=<?php echo base64_encode($ExmId); ?>&EmId=<?php echo base64_encode($EmId); ?>">Download</a></td>
        <td width="10%" style="text-align:center;"><input type='checkbox' name="ArrOfEmId[]" id="EmId_<?php echo $EmId; ?>" value="<?php echo $EmId; ?>"></td>
    </tr>
    <?php
}
?>
    </tbody>
</table>