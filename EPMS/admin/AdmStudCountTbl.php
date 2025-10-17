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
<?
$SqlCategoy="select * from CtCatMaster";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}

$SqlCourse="select distinct(CoYears) as CoYears from Courses where IsExamDept='1' and CoStat='1' order by CoYears";
$ResCourse=fexecute($SqlCourse);
unset($ArrCoYears); unset($ArrAllCfCoId); unset($ArrAllCoName); unset($ArrAllEmId); unset($ArrAllEmName); 
while($GetCourse=farray_fetch($ResCourse))
{
    $CoYears=$GetCourse['CoYears'];
    $ArrCoYears[]=$CoYears;
    
    unset($ArrCfCoId); unset($ArrCoName); unset($ArrEmId); unset($ArrEmName);
    $SqlCoName="select CfCoId, CoName from Courses where CoYears='$CoYears' and CfCoId in (select CfCoId from cocolleges where CfCgId='$sel_college') and IsExamDept='1' and CoStat='1' and EntryStat='1'";
    $ResCoName=fexecute($SqlCoName);
    while($GetCoName=farray_fetch($ResCoName))
    {
        extract($GetCoName);
        $ArrCfCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;

        unset($ArrayEmId); unset($ArrayEmName);
        $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId'";
        $ResExams=fexecute($SqlExams);
        while($DataExams=farray_fetch($ResExams))
        {
            $ArrayEmId[]=$EmId=$DataExams['EmId'];
            $ArrayEmName[]=$EmName=$DataExams['EmName'];
        }

        $ArrEmId[]=$ArrayEmId;
        $ArrEmName[]=$ArrayEmName;
    }
    $ArrAllCfCoId[]=$ArrCfCoId;
    $ArrAllCoName[]=$ArrCoName;
    $ArrAllEmId[]=$ArrEmId;
    $ArrAllEmName[]=$ArrEmName;
}
//print_r($ArrAllEmName);
?>
<body>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <th width="1%" rowspan="2">Sr No</th> <!--  अ.क्र -->
        <th width="1%" rowspan="2">Course Name</th>   <!-- अभ्यास क्रमाचे नाव -->
        <th width="1%" >Exam</th>
        <th width="1%" colspan="2">Admitted students</th>   <!-- परिक्षेसाठी नोंद -->
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><th width="2%" colspan="2"><?echo $Category;?></th><?
        }
        ?>
    </tr>
</thead>
<tbody>
    <tr>
        <td></td>   
        <td></td>
        <td></td>
        <td>Girls</td>   
        <td>Boys</td>
<?      foreach($ArrCatId as $Index=>$SingleCate)
        {
            ?><td>Girls</td>   
            <td>Boys</td><?
        }   
?>
    </tr>
<?
    $Count=0;
    foreach($ArrCoYears as $Index => $SingleCoYears)
    {
        $ArrSingleCoId= $ArrAllCfCoId[$Index];
        $ArrSingleCoName= $ArrAllCoName[$Index];
        $ArrSingleEmId= $ArrAllEmId[$Index];
        $ArrSingleEmName= $ArrAllEmName[$Index];

        foreach($ArrSingleEmId as $Key => $SingleEmId)
        {
            $SingleCoId=$ArrSingleCoId[$Key];
            $SingleCoName=$ArrSingleCoName[$Key];
            $SingleEmName=$ArrSingleEmName[$Key];
            $ExamCount=sizeof($SingleEmId);

            foreach($SingleEmId as $Key2 => $EmId)
            {
                $EmName=$SingleEmName[$Key2];
                $FemaleCount=get_val("select count(a.AfId) as FCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college'  and b.sex='F'","FCount");

               // echo "<br>select count(a.AfId) as FCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college'  and b.sex='F'";
                $MaleCount=get_val("select count(a.AfId) as MCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college'  and b.sex='M'","MCount");


                if($Key2<1)
                {
                    ?><tr>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo ++$Count; ?></td> 
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo $SingleCoName; ?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.AfId) as Fcnt from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college' and b.sex='F' and b.Caste='$SingleCate' limit 1","Fcnt"); 

                            $GetCasteM=get_val("select count(a.AfId) as Mcnt from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college' and b.sex='M' and b.Caste='$SingleCate' limit 1","Mcnt");
                           

                            ?>
                            <td><? echo $GetCasteF; ?></td>
                            <td><? echo $GetCasteM; ?></td>
                            <?
                        }
                        ?>   
                    </tr>
                    <?
                }
                else
                {
                    ?>
                    <tr>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
<?                      foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.AfId) as Fcnt from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college' and b.sex='F' and b.Caste='$SingleCate' limit 1","Fcnt");

                            $GetCasteM=get_val("select count(a.AfId) as Mcnt from CtAdmsnForm as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$sel_college' and b.sex='M' and b.Caste='$SingleCate' limit 1","Mcnt"); 

?>
                            <td><? echo $GetCasteF; ?></td>
                            <td><? echo $GetCasteM; ?></td>
<?
                        }
?>                          
                    </tr>
                    <?
                }
            }
        }
    }
?>
</tbody>
</table>
</body>
</html>
