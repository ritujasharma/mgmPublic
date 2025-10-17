<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
?>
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
   echo "<b>Course Name :</b>".$GetCourse= get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName"); echo "<br><br>";
    $SqlCollege= "select CgId, CgName From Colleges where CgId in (select CfCgId from cocolleges where CfCoId='$CfCoId')";
    $ResCollege=fexecute($SqlCollege);
    unset($ArrCgId); unset($ArrCgName);
    while($GetCollege=farray_fetch($ResCollege))
    {
            extract($GetCollege);
            $ArrCgId[]=$CgId;
            $ArrCgName[]=$CgName;
    }
    ?>
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <thead>
            <tr>
                <th width="1%">Sr No</th>
                <th width="4%" style="text-align: left">College Name</th>
                <th width="10%">Admitted Students</th>
            </tr>
        </thead>
        <tbody>
            <?
            foreach($ArrCgId as $Index => $SingleCollege)
            {
               $CollegeName=$ArrCgName[$Index];
               $AdmitedCountClg=get_val("select count(a.AfId) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId='$SingleCollege' and a.CfCoId='$CfCoId'","Count");

              // echo "<br>select count(a.AfId) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId='$SingleCollege' and a.CfCoId='$CfCoId'";
                ?><tr>
                    <td align="center"><?echo ++$Count;?></td>
                    <td><?echo $CollegeName;?></td>
                    <td align="center"><a href="CoursewiseCount.php?sel_session=<? echo $sel_session; ?>&CfCoId=<? echo $CfCoId; ?>&ExmId=<? echo $ExmId; ?>&sel_college=<? echo $SingleCollege; ?>"  target="_blank"><? echo $AdmitedCountClg; ?></a></td>
                  </tr>
                <?
            }
            ?>
        </tbody>
    </table>
</body>
</html>