<?php
/* $ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php"); */
/* $SnNo='1';
$ExmId='1'; */
extract($_POST);
?>
<html>
<head>
<!-- <meta charset="UTF-8">
<meta name="description" content="Free Web tutorials">
<meta name="keywords" content="HTML,CSS,XML,JavaScript">
<meta name="author" content="John Doe">
<meta name="viewport" content="width=device-width, initial-scale=1.0"> -->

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
$SqlCategoy="select * from CtCatMaster  where IsActive='1'";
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
    $SqlCoName="select CfCoId, CoName from Courses where CoYears='$CoYears' and IsExamDept='1' and CoStat='1'";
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
?>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <th width="1%" rowspan="2">Sr No</th> <!--  अ.क्र -->
        <th width="1%" rowspan="2">Course Name</th>   <!-- अभ्यास क्रमाचे नाव -->
        <th width="1%" >Year</th>
        <th width="1%" colspan="2">Admitted students</th>   <!-- परिक्षेसाठी नोंद -->
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><th width="2%" colspan="2"><?echo $Category;?></th><?
        }
        ?>
        <th width="1%" colspan="2">PHY</th>
        <th width="1%" colspan="2">Minority</th>
        <th width="1%" colspan="2">Foreigner</th>
        <th width="1%" colspan="2">Total</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td></td>   
        <td></td>
        <td></td>
        <td>Girls</td>   
        <td>Boys</td>
<?  
    foreach($ArrCatId as $Index=>$SingleCate)
    {
?>
        <td>Girls</td>   
        <td>Boys</td><?
    }
?>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
    </tr>
<?
    foreach($ArrCoYears as $Index => $SingleCoYears)
    {  
        $ArrSingleCoId= $ArrAllCfCoId[$Index];
        $ArrSingleCoName= $ArrAllCoName[$Index];
        $ArrSingleEmId= $ArrAllEmId[$Index];
        $ArrSingleEmName= $ArrAllEmName[$Index];
        if($SingleCoYears==1){$SingleCoYears="One Year Courses";}
        if($SingleCoYears==2){$SingleCoYears="Two Year Courses";}
        if($SingleCoYears==3){$SingleCoYears="Three Year Courses";}
        if($SingleCoYears==4){$SingleCoYears="Four Year Courses";}
        if($SingleCoYears==5){$SingleCoYears="Five Year Courses";}
        if($SingleCoYears==6){$SingleCoYears="Six Year Courses";} 
?>
    <tr>
        <td colspan="38"><?echo $SingleCoYears;?></td>
    </tr>
<?
        $Count=0;

        foreach($ArrSingleEmId as $Key => $SingleEmId)
        {
            $SingleCoId=$ArrSingleCoId[$Key];
            $SingleCoName=$ArrSingleCoName[$Key];
            $SingleEmName=$ArrSingleEmName[$Key];
            $ExamCount=sizeof($SingleEmId);

            foreach($SingleEmId as $Key2 => $EmId)
            {
                $EmName=$SingleEmName[$Key2];
                $FemaleCount=get_val("select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='F'","Count");
                /* echo "<br>select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='M'"; */

                $MaleCount=get_val("select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='M'","Count");
                $CondiPassStud="";
                if(PARAM_CONFIG_MODE!= 'MUHS')
                {
                   // $CondiPassStud=" and a.EfResult='P'"; 
                }
                $TotF=get_val("select count(a.EfId) as TotF from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' $CondiPassStud and b.sex='F'","TotF");

                $TotM=get_val("select count(a.EfId) as TotM from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M'","TotM");

                $PhyCntF=get_val("select count(a.EfId) as TotPhyF from ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and r.StuPhyHand > 0  limit 1","TotPhyF");

                $PhyCntM=get_val("select count(a.EfId) as TotPhyM from ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and r.StuPhyHand > 0  limit 1","TotPhyM");

                $MinorityCntF=get_val("select count(a.EfId) as MinorityF from   ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and r.StuMinority!=0","MinorityF");

                $MinorityCntM=get_val("select count(a.EfId) as MinorityM from   ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and r.StuMinority!=0","MinorityM");

                $ForeignerF=get_val("select count(a.EfId) as ForeignF from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='F' and b.Nation!='77'","ForeignF");

                $ForeignerM=get_val("select count(a.EfId) as ForeignM from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M' and b.Nation!='77'","ForeignM");

               
                if($Key2<1)
                {
?>
                    <tr>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo ++$Count; ?></td>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo $SingleCoName; ?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.EfId) as Fcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='F' and b.Caste='$SingleCate'  $CondiPassStud","Fcnt"); 

                            //echo "<br>select count(a.EfId) as Fcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='F' and b.Caste='$SingleCate'  $CondiPassStud";
                            
                            $GetCasteM=get_val("select count(a.EfId) as Mcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='M' and b.Caste='$SingleCate' $CondiPassStud","Mcnt");

?>
                            <td><? echo $GetCasteF; ?></td>
                            <td><? echo $GetCasteM; ?></td>
                           
<?
                        } 
                             
?>                     <td><?echo $PhyCntF;?></td>
                        <td><?echo $PhyCntM;?></td>
                        <td><?echo $MinorityCntF;?></td>
                        <td><?echo $MinorityCntM;?></td>
                        <td><?echo $ForeignerF;?></td>
                        <td><?echo $ForeignerM;?></td>
                        <td><?echo $TotF;?></td>
                       <td><?echo $TotM;?></td>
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
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.EfId) as Fcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='F' and b.Caste='$SingleCate' $CondiPassStud ","Fcnt");

                            $GetCasteM=get_val("select count(a.EfId) as Mcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.sex='M' and b.Caste='$SingleCate' $CondiPassStud","Mcnt");           
                            
?>
                            <td><? echo $GetCasteF; ?></td>
                            <td><? echo $GetCasteM; ?></td>
                           
<?
                        }
                         
?>                      <td><?echo $PhyCntF;?></td>
                        <td><?echo $PhyCntM;?></td>
                        <td><?echo $MinorityCntF;?></td>
                        <td><?echo $MinorityCntM;?></td>
                        <td><?echo $ForeignerF;?></td>
                        <td><?echo $ForeignerM;?></td>
                        <td><?echo $TotF;?></td>
                        <td><?echo $TotM;?></td>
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
