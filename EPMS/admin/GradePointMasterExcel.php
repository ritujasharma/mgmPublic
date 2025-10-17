<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Relative_Grade_Point.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$login_id=$_SESSION['login_id'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$PtName=GetMasterName("pattern",$sel_branch);

$SqlExamSub="select EsId, EsName from ExamSub where EsEmId=$EmId and EntryStat=1 and EsType='S'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub)){
    extract($GetExamSub);
    $ArrOfSubjectMaster[$EsId]=$EsName;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
</style>
</head>
<body>
<?php
$HeaderColspan=5;
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><?php echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <?php echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <?php echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <?php echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <?php echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <?php echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <?php echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Relative Grade Point Chart</th></tr>
</table>
<?php
foreach($ArrOfSubjectMaster as $EsIdIndex => $SingleSubjectMaster){

$Variable='RG_'.$EmId.'_'.$EsIdIndex;
$SqlAmHm="select activity from CtChangeLog where activity_for='$Variable' and activity_id=$ExmId";
$ResAmHm=fexecute($SqlAmHm);
$GetAmHm=farray_fetch($ResAmHm);
extract($GetAmHm);
$activity = json_decode($activity, true);
?>
<br>
<table  id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead>
        <tr>
            <th colspan="<? echo $HeaderColspan; ?>" style='text-align:center'>Subject Name : <?php echo $ArrOfSubjectMaster[$EsIdIndex]; ?></th>
        </tr>
    </thead>
    <thead>
        <tr>
            <th style='text-align:center'>HM</th>
            <th style='text-align:center'>AM</th>
            <th style='text-align:center'>Case</th>
            <th style='text-align:center'>UI</th>
            <th style='text-align:center'>LD</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style='text-align:center'><?php echo $activity['HM']; ?></td>
            <td style='text-align:center'><?php echo $activity['AM']; ?></td>
            <td style='text-align:center'><?php echo $activity['Case']; ?></td>
            <td style='text-align:center'><?php echo $activity['UI']; ?></td>
            <td style='text-align:center'><?php echo $activity['LD']; ?></td>
        </tr>
    </tbody>
</table>
<table  id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead>
        <tr>
            <th style='text-align:center'>Sr No.</th>
            <!-- <th style='text-align:left'>Subject Name</th> -->
            <th style='text-align:center'>From Marks</th>
            <th style='text-align:center'>To Marks</th>
            <th style='text-align:center'>Grade Points</th>
            <th style='text-align:center'>Grade</th>
        </tr>
    </thead>
    <tbody>
<?php

    $SqlGrdPoints="select MarksFrom, MarksTo, GradePoints, GradeName from GradePointMaster where LevelMaster=$LevelMaster and GradeType=$GrdPnt_Type and ExmId=$ExmId and EmId=$EmId and EsId=$EsIdIndex and EntryStat=1 order by EsId";
    $ResGrdPoints=fexecute($SqlGrdPoints);
    $Counter=1;
    while($GetGrdPoints=farray_fetch($ResGrdPoints)){
        extract($GetGrdPoints);
        ?>
            <tr>
                <td style='text-align:center'><?php echo $Counter++; ?></td>
                <!-- <td style='text-align:left'></td> -->
                <td style='text-align:center'><?php echo $MarksFrom; ?></td>
                <td style='text-align:center'><?php echo $MarksTo; ?></td>
                <td style='text-align:center'><?php echo $GradePoints; ?></td>
                <td style='text-align:center'><?php echo $GradeName; ?></td>
            </tr>
        <?php
    }
    ?>
    </tbody>
</table>
<?php
}
?>
</body>
</html>