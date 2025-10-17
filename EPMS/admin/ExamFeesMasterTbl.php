<div class="wrap">
    <table class="table responsive">
        <thead>
            <tr>
                <th style='text-align:center'>Sr No.</th>
                <th style='text-align:left'>Faculty</th>
                <th style='text-align:left'>Course</th>
                <th style='text-align:left'>Branch</th>
                <th style='text-align:left'>Exam</th>
                <th style='text-align:left'>Fees Level</th>
                <th style='text-align:center'>Action</th>
            </tr>
        </thead>
        <tbody>
        <?
        $SqlFeesTbl="select FeesId, FcId, CrId, BrId, EmId, ExmFeeLvl from ExamFeesMaster where ExmId='$ExmId' and EntryStat='1'";
        $ResFeesTbl=fexecute($SqlFeesTbl);
        while($GetFeesTbl=farray_fetch($ResFeesTbl))
        {
            extract($GetFeesTbl);
            $FacultyName=GetMasterName('Faculty',$FcId);
            $CourseName=GetMasterName('Courses',$CrId);
            $BranchName=GetMasterName('branch',$BrId);
            $ExamName=GetMasterName('Exams',$EmId);
            $ExamLvl=get_val("select CdDesc from codes where CdId='$ExmFeeLvl' and CdType='FEELVL' limit 1","CdDesc");
            ?>
            <tr>
                <td style='text-align:center'><? echo ++$Count; ?></td>
                <td><? echo $FacultyName; ?></td>
                <td><? echo $CourseName; ?></td>
                <td><? echo $BranchName; ?></td>
                <td><? echo $ExamName; ?></td>
                <td><? echo $ExamLvl; ?></td>
                <td style='text-align:center'><a href="#" onclick='return ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","DeleteExamFees","<? echo $FeesId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a></td>
            </tr>
            <?
        }
        ?>
        </tbody>
    </table>
</div>