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
<!-- if($sel_college!="")
{
     $SqlCoName="select CfCoId, CoName from Courses where  CfCoId in (select CfCoId from cocolleges where CfCgId='$sel_college') and IsExamDept='1' and CoStat='1'";
}
else
{
     echo $SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in (select CfCoId from cocolleges where CfCgId in ($p)) and IsExamDept='1' and CoStat='1'";
} 

$SqlCoName="select CfCoId, CoName from Courses where  CfCoId in (select CfCoId from cocolleges where CfCgId='$sel_college') and IsExamDept='1' and CoStat='1'";
$Arrcgid= array("1", "2", "3", "4");
echo $SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in (select CfCoId from cocolleges where CfCgId in ('1','2', '3','4')) and IsExamDept='1' and CoStat='1'"; 

 if($sel_college!="")
        {
            $AdmitedCount=get_val("select count(a.AfId) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId='$sel_college' and a.CfCoId='$SingleCourse'","Count");
        }
        else
        {
            $AdmitedCount=get_val("select count(a.AfId) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CfCoId='$SingleCourse'","Count");
        }
--> 
</head>
<?

$B= $sel_college;
$A=  explode("|",$B);
$SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in (select CfCoId from cocolleges where CfCgId in ('" . implode($A, "', '") . "')and EntryStat='1') and IsExamDept='1' and CoStat='1' and EntryStat='1' ";

unset($ArrCfCoId); unset($ArrCoName);
$ResCoName=fexecute($SqlCoName);
$Count=0;
while($GetCoName=farray_fetch($ResCoName))
{
    extract($GetCoName);
    $ArrCfCoId[]=$CfCoId;
    $ArrCoName[]=$CoName;

} $SinglCgId=array_filter($A);

?>
<body>

<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
    <th width="1%" >Sr No</th>
    <th width="4%" style="text-align: left">Course Name</th>
    <th width="4%" >Intake</th>
    <th width="10%">Total Admitted Students</th>
    </tr>
</thead>
<tbody>
   
    <?
    foreach($ArrCfCoId as $Index => $SingleCourse)
    {
        $CourseName=$ArrCoName[$Index];

        $AdmitedCount=get_val("select count(a.AfId) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId in ('" . implode($A, "', '") . "') and a.CfCoId='$SingleCourse'","Count");

        $Intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' and CfCgId in ('" . implode($A, "', '") . "')  and CfCoId='$SingleCourse' and EntryStat='1' ","Intake");

       
        ?>
        <tr>
        <td align="center"><? echo ++$Count; ?></td>
        <td><? echo $CourseName; ?></td>
        <td align="center"><? echo $Intake; ?></td>
        <?
         if($_SESSION['CgId']==''){
            ?> <!-- <td align="center"><a href="CollegewiseCount.php?sel_session=<? echo $sel_session; ?>&CfCoId=<? echo $SingleCourse; ?>&ExmId=<? echo $ExmId; ?>"  target="_blank"><? echo $AdmitedCount; ?></a></td> -->
            
            <td align="center"><a href="CoursewiseCount.php?sel_session=<? echo $sel_session; ?>&sel_college=<? echo $sel_college; ?>&CfCoId=<? echo $SingleCourse; ?>&ExmId=<? echo $ExmId; ?>"  target="_blank"><? echo $AdmitedCount; ?></a></td>
            <?
         }
         elseif($_SESSION['CgId']!='')
         {
            ?><td align="center"><a href="CoursewiseCount.php?sel_session=<? echo $sel_session; ?>&CfCoId=<? echo $SingleCourse; ?>&ExmId=<? echo $ExmId; ?>&sel_college=<? echo $sel_college; ?>"  target="_blank"><? echo $AdmitedCount; ?></a></td> <?
         }
        ?>
       

        <!-- -->
       
        </tr>
        <?
    }
    ?>
   
</tbody>
</table>
</body>
</html>
