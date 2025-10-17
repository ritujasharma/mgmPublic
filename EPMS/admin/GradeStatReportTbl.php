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
$SqlCourse="select distinct(CoYears) as CoYears from Courses where IsExamDept='1' and CoStat='1' order by CoYears";
$ResCourse=fexecute($SqlCourse);
unset($ArrCoYears); unset($ArrAllCfCoId); unset($ArrAllCoName); unset($ArrAllEmId); unset($ArrAllEmName); 
while($GetCourse=farray_fetch($ResCourse))
{
    $CoYears=$GetCourse['CoYears'];
    $ArrCoYears[]=$CoYears;
    
    unset($ArrCfCoId); unset($ArrCoName); unset($ArrEmId); unset($ArrEmName);
  /* echo "<br>".  */$SqlCoName="select CfCoId, CoName from Courses where CoYears='$CoYears' and IsExamDept='1' and CoStat='1'";
    $ResCoName=fexecute($SqlCoName);
    while($GetCoName=farray_fetch($ResCoName))
    {
        extract($GetCoName);
        $ArrCfCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;
        $CoMarkList=get_val("select CoMarkList from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoMarkList");

        unset($ArrayEmId); unset($ArrayEmName);
        $SqlExams="select EmId, EmName, CfBrId from Exams where CfCoId='$CfCoId'";
        $ResExams=fexecute($SqlExams);
        while($DataExams=farray_fetch($ResExams))
        {
            $ArrayEmId[]=$EmId=$DataExams['EmId'];
            $ArrayEmName[]=$EmName=$DataExams['EmName'];

            if($CoMarkList=='1')
            {
                $ArrGradePointMaster=GradePointMaster($sel_faculty,$CfCoId,$CfBrId,$EmId);
            }
            elseif($CoMarkList=='2')
            {
                $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$CfCoId,$CfBrId,$EmId);
            }
        }

        $ArrEmId[]=$ArrayEmId;
        $ArrEmName[]=$ArrayEmName;
    }
    $ArrAllCfCoId[]=$ArrCfCoId;
    $ArrAllCoName[]=$ArrCoName;
    $ArrAllEmId[]=$ArrEmId;
    $ArrAllEmName[]=$ArrEmName;
}


?>
<!-- <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
</thead>
<tr>
    <th width="1%" rowspan="2">Sr No</th> <!--  अ.क्र -->
    <th width="1%" rowspan="2">Course Name</th>   <!-- अभ्यास क्रमाचे नाव -->
    <th width="1%" >Exam</th>
</tr>
</table> -->
</body>
</html>