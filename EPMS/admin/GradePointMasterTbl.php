<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="wrap">
    <table class="table responsive">
        <thead>
            <tr>
                <th style='text-align:center'>Sr No.</th>
                <th style='text-align:left'>Faculty</th>
                <th style='text-align:left'>Course</th>
                <th style='text-align:left'>Branch</th>
                <th style='text-align:left'>Exam</th>
                <th style='text-align:center'>From Marks</th>
                <th style='text-align:center'>To Marks</th>
                <th style='text-align:center'>Grade Points</th>
                <th style='text-align:center'>Grade Name</th>
                <th style='text-align:center'>Grade Description</th>
                <th style='text-align:center'>Action</th>
            </tr>
        </thead>
        <tbody>
        <?
        if($LevelMaster=='1')
        {
            $Condition=" and FcId='$sel_faculty'";
        }
        elseif($LevelMaster=='2')
        {
            $Condition=" and FcId='$sel_faculty' and CrId='$sel_course'";
        }
        elseif($LevelMaster=='3')
        {
            $Condition=" and FcId='$sel_faculty' and CrId='$sel_course' and BrId='$sel_branch'";
        }
        elseif($LevelMaster=='4')
        {
            $Condition=" and FcId='$sel_faculty' and CrId='$sel_course' and BrId='$sel_branch' and EmId='$EmId'";
        }

        $SqlFeesTbl="select * from GradePointMaster where LevelMaster='$LevelMaster' and SnNo='$sel_session' and ExmId='$ExmId' and GradeType='$GrdPnt_Type' $Condition and EntryStat='1' order by GradeId";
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
                <td style='text-align:center'><? echo $MarksFrom; ?></td>
                <td style='text-align:center'><? echo $MarksTo; ?></td>
                <td style='text-align:center'><? echo $GradePoints; ?></td>
                <td style='text-align:center'><? echo $GradeName; ?></td>
                <td style='text-align:center'><? echo $GradeDesc; ?></td>
                <td style='text-align:center'>
                <a href="#" onclick='return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","EditGrdPnt","<? echo $GradeId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		        <b>|</b>
                <a href="#" onclick='return ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","DeleteGrades","<? echo $GradeId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                </td>
            </tr>
            <?
        }
        ?>
        </tbody>
    </table>
</div>
<script>$('#btn_save').show();</script>
<?php
$ExmSrNo=GetExmSrNo($ExmId);
$SqlCheckRefInt="select EfId from ExamForms where EfEmId IN (select EmId from Exams where CfCoId=$sel_course) and ExmSrNo>$ExmSrNo limit 1";
$ResCheckRefInt=fexecute($SqlCheckRefInt);
$GetCheckRefInt=farray_fetch($ResCheckRefInt);
extract($GetCheckRefInt);
if($EfId>0){
    ?><script>$('#btn_save').hide();</script><?php
    new_alert('fa fa-warning', 'WARNING', 'Dear User, Grade Point Master Alteration Disabled...!', 'Red', 'close','','','','');
}
?>