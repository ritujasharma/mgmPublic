<html>
<head>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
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
    <?
     
        $SqlCourse="select CfCoId, CoName from Courses where EntryStat='1'";
        $ResCourse=fexecute($SqlCourse);
        while($GetCourse=farray_fetch($ResCourse))
        {
            extract($GetCourse);
            $ArrCoId[]=$CfCoId;
            $ArrCoName[]=$CoName;
        }

        //$AdmitedStudCount=get_val("select count(AfId) as AdmitCnt from CtAdmsnForm where SnNo='$sel_session' limit 1","AdmitCnt");
        //$AdmitedStudCount=get_val("SELECT COUNT(a.StuId) as AdmitCnt FROM `TabStuPersonal` as a inner join `CtAdmsnForm` as b on a.StuRgNo=b.RgNo WHERE a.StuSnNo='$sel_session' AND a.StuStat='1'","AdmitCnt");

      $AdmitedStudCount=get_val("SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId WHERE a.StuSnNo='$sel_session' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0'  and b.StuAcadEmId!='0' AND a.StuStat='1' AND b.StuStat='1'","Count");

        $ExamApprd=get_val("select count(distinct(EfRgId)) as ExmApr from ExamForms as e inner join TabStuAcademic as a on e.EfRgId=a.StuRgNo where e.SnNo='$sel_session' and a.StuAcadCoId!='0' and a.StuAcadCgId!='0' and a.StuAcadBrId!='0'  and a.StuAcadEmId!='0' limit 1","ExmApr"); 
      
        $PassStud=get_val("select count(distinct(EfRgId)) as PassCnt from ExamForms where SnNo='$sel_session' and EfResult='P' limit 1","PassCnt");

        $FailStud=get_val("select count(distinct(EfRgId)) as FailCnt from ExamForms where SnNo='$sel_session' and EfResult='F' limit 1","FailCnt");
    ?>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <!-- <th style="text-align: left">Course</th> -->
       <th>Admitted Student</th>
       <th>Exam Appeared Student</th>
       <th>Pass Student</th>
       <th>Fail Student</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td align="center"><?echo $AdmitedStudCount;?></td>
        <td align="center"><?echo $ExamApprd;?></td>
        <td align="center"><?echo $PassStud;?></td>
        <td align="center"><?echo $FailStud;?></td>
    </tr>
   <?
    

       /*  foreach($ArrCoId as $Index => $SingleCourse)
        {
            $CourseName=$ArrCoName[$Index];
            
            $AdmitedStudCount=get_val("select count(AfId) as AdmitCnt from CtAdmsnForm where SnNo='$sel_session' and CfCoId='$SingleCourse' limit 1","AdmitCnt");

            $ExamApprd=get_val("select count(EfId) as ExmApr from ExamForms where SnNo='$sel_session' and AfId in (select AfId from CtAdmsnForm where CfCoId='$SingleCourse') limit 1","ExmApr");

            $PassStud=get_val("select count(EfId) as PassCnt from ExamForms where SnNo='$sel_session' and AfId in (select AfId from CtAdmsnForm where CfCoId='$SingleCourse') and EfResult='P' limit 1","PassCnt");

            $FailStud=get_val("select count(EfId) as FailCnt from ExamForms where SnNo='$sel_session' and AfId in (select AfId from CtAdmsnForm where CfCoId='$SingleCourse') and EfResult='F' limit 1","FailCnt");

            ?>
            <tr>
                <td><?echo $CourseName;?></td>
                <td align="center"><?echo $AdmitedStudCount;?></td>
                <td align="center"><?echo $ExamApprd;?></td>
                <td align="center"><?echo $PassStud;?></td>
                <td align="center"><?echo $FailStud;?></td>
            </tr>
            <?
        } */
   ?>
      <input type="hidden" name="AdmitedStudCount" id="AdmitedStudCount" value="<?echo $AdmitedStudCount;?>">
      <input type="hidden" name="ExamApprd" id="ExamApprd" value="<?echo $ExamApprd;?>">
      <input type="hidden" name="PassStud" id="PassStud" value="<?echo $PassStud;?>">
      <input type="hidden" name="FailStud" id="FailStud" value="<?echo $FailStud;?>">
</tbody>
</table>
<script>
    $("#AdmitedStudCount").val("<?echo $AdmitedStudCount;?>");
</script>
</body>
</html>