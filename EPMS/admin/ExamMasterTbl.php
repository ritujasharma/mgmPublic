<div class="container-fluid" id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">Sr No.</th>
                <th style="text-align:left;">Exam Code</th>
                <th style="text-align:left;">Exam Name</th>
                <th style="text-align:center;" width="08%">Exam Sr No.</th>
                <th style="text-align:center;" width="09%">Total Subjects</th>
                <th style="text-align:center;" width="09%">Total Marks</th>
                <th style="text-align:center;" width="09%">Passing Percent</th>
                <th style="text-align:center;" width="10%">College Level Exam</th>
                <th style="text-align:center;" width="09%">Lateral Entry</th>
                <th width="05%" style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
            $SqlExams="select EmId, EmSrNo, EmCode, EmName, EmTotSub, EmMaxTot, EmPassPC, EmColg, EmLatEntry from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1' order by EmSrNo"; 
            $ResExams=fexecute($SqlExams);
            $count=0;
            while($DataExams=farray_fetch($ResExams))
            {
                extract($DataExams);
                ++$count;
        ?>
                <tr>
                    <td style="text-align:center;"><?echo ++$SrNo;?></td>
                    <td style="text-align:left;"><?echo $EmCode;?></td>
                    <td style="text-align:left;"><?echo $EmName;?></td>
                    <td style="text-align:center;"><?echo $EmSrNo;?></td>
                    <td style="text-align:center;"><?echo $EmTotSub;?></td>
                    <td style="text-align:center;"><?echo $EmMaxTot;?></td>
                    <td style="text-align:center;"><?echo $EmPassPC;?></td>
                    <td style="text-align:center;"><?echo $EmColg;?></td>
                    <td style="text-align:center;"><?echo $EmLatEntry;?></td>
                    <td style="text-align:center">
                        <a href="#" onclick='return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","EditExam","<? echo $EmId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick='return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","DeleteExam","<? echo $EmId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    </td>
                </tr>
        <?
            }?>
            </tbody>
    </table>
    
<? if($count==0){ ?>
    <div style="text-align:center;color:red" colspan="4">No Records Found...!</div>
<? } ?>
</div>
