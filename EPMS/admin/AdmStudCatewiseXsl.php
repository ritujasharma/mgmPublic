<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudIntakeCate.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

$SqlCategoy="select * from CtCatMaster";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
    
}
$ColSpan =sizeof($ArrCatId);
?>
<html>
<head>
<style type="text/css">
table thead tr {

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
<table border="1" style="border-collapse: collapse;">
<thead>
    <tr>
        <td rowspan="2">Sr No.</td>
        <td rowspan="2">Course Name</td>
        <td rowspan="2">College Name</td>
        <td rowspan="2">Course Level</td>
        <td rowspan="2">District</td>
        <td rowspan="2">Semester</td>
        <td rowspan="2">Intake Capacity</td>
        <td colspan="<?echo $ColSpan+2;?>" align="center">Male</td>
        <td colspan="<?echo $ColSpan+2;?>" align="center">Female</td>
       
    </tr>
    <tr>
<?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><td><?echo $Category;?></td><?
        }
        ?><td>Ph</td><?
        ?><td>Total</td><?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><td><?echo $Category;?></td><?
        }
        ?><td>Ph</td><?
        ?><td>Total</td><?
?>
 
    </tr>
</thead>
<tbody>
    <?
    $sqlList="select * from cocolleges where  SnNo='$sel_session' and EntryStat='1' order by CfCoId asc";
    $ResList=fexecute($sqlList);
    $Count=0; //$ph=-11;
    while($GetList=farray_fetch($ResList))
    {
        extract($GetList);
        $course_name=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
        $clg_name=get_val("select CgName from Colleges where CgId='$CfCgId' limit 1","CgName");
        $CourseLvl=get_val("select LevelName from CtCourseLevel where LevelId='$CfLevelId' limit 1","LevelName");
        $District=get_val("select DsName from Colleges where CgId='$CfCgId' limit 1","DsName");
        $Semester=get_val("select EmName from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' limit 1","EmName");
        $GetPhMale=get_val("SELECT COUNT(a.StuId) as PhCnt FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE b.StuPhyHand!= -11 and  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='M' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","PhCnt");

        $GetPhFeMale=get_val("SELECT COUNT(a.StuId) as PhCnt FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE b.StuPhyHand!= -11 and  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='F' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","PhCnt");

        $TotMale=get_val("SELECT COUNT(a.StuId) as Totmale FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='M' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","Totmale");

        $TotFeMale=get_val("SELECT COUNT(a.StuId) as TotFmale FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='F' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","TotFmale");
     

        

?>
        <tr>
            <td><?echo ++$Count;?></td>
            <td><?echo $course_name;?></td>
            <td><?echo $clg_name;?></td>
            <td><?echo $CourseLvl;?></td>
            <td><?echo $District;?></td>
            <td><?echo $Semester;?></td>
            <td><?echo $Intake;?></td>
<?
             foreach($ArrCatId as $Index=>$SingleCate)
             {
                $MIntake=get_val("SELECT COUNT(a.StuId) as MCount, b.StuConstiCate FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE b.StuConstiCate='$SingleCate' and  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='M' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","MCount");
                ?><td><?echo $MIntake;?></td><?
             }
             ?><td><?echo $GetPhMale;?></td><?
             ?><td><?echo $TotMale;?></td><?
             foreach($ArrCatId as $Index=>$SingleCate)
             {
                $FIntake=get_val("SELECT COUNT(a.StuId) as FCount, b.StuConstiCate FROM `TabStuPersonal` as a  join `TabStuReservation` as b on a.StuUniqId=b.StuUniqId WHERE b.StuConstiCate='$SingleCate' and  a.StuSnNo='$sel_session' AND a.StuStat='1' and a.StuGender='F' and a.StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadCoId='$CfCoId' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$CfCgId')","FCount");
                ?><td><?echo $FIntake;?></td><?
             }
             ?><td><?echo $GetPhFeMale;?></td><?
             ?><td><?echo $TotFeMale;?></td><?
               
                
             
?>
         
           <!--   -->
        </tr>
<?
    }
    ?>
</tbody>
</table>
<br>
<table border="0" style="border-collapse: collapse;">
<tr>
    <td align="left" colspan="3"> Powered by Campus Management International. </td>
    <td align="right" colspan="12">Print Date: <?echo $TimeStamp;?></td>
</tr>
</table>

</body>
</html>