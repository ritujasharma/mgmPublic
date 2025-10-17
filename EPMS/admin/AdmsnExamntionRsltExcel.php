<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$SnName=GetSnName($sel_session);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AdmissionExamination.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

?>
<html>
<head>
</head>
<body>
    <?
    $SqlCourse="select CfCoId, CoName from Courses where EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    while($GetCourse=farray_fetch($ResCourse))
    {
        extract($GetCourse);
        $ArrCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;
    }

        $AdmitedStudCount=get_val("SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId WHERE a.StuSnNo='$sel_session' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0'  and b.StuAcadEmId!='0' AND a.StuStat='1' AND b.StuStat='1'","Count");

        $ExamApprd=get_val("select count(distinct(EfRgId)) as ExmApr from ExamForms as e inner join TabStuAcademic as a on e.EfRgId=a.StuRgNo where e.SnNo='$sel_session' and a.StuAcadCoId!='0' and a.StuAcadCgId!='0' and a.StuAcadBrId!='0'  and a.StuAcadEmId!='0' limit 1","ExmApr"); 
      
        $PassStud=get_val("select count(distinct(EfRgId)) as PassCnt from ExamForms where SnNo='$sel_session' and EfResult='P' limit 1","PassCnt");

        $FailStud=get_val("select count(distinct(EfRgId)) as FailCnt from ExamForms where SnNo='$sel_session' and EfResult='F' limit 1","FailCnt");
    ?>

    <center><h4>Academic Session: <?echo $SnName;?></h4></center>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
        <thead>
            <th>Admitted Student</th>
            <th>Exam Appeared Student</th>
            <th>Pass Student</th>
            <th>Fail Student</th>
        </thead>
        <tbody>
            <tr>
            <td align="center"><?echo $AdmitedStudCount;?></td>
            <td align="center"><?echo $ExamApprd;?></td>
            <td align="center"><?echo $PassStud;?></td>
            <td align="center"><?echo $FailStud;?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
