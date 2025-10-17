<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Course Part Term Wise Difference.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$SnName=GetSnName($sel_session);
$FacName=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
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
<h4> <?echo UNIVERSITY_NAME_HALLTICKET;?></h4>
<h4>Discrepancy Report for Faculty of <?echo $FacName;?> (with Credits)-<?echo $ExmName;?> - <?echo $BrName;?> -  [Academic Year <?echo $SnName;?>]</h4>
<br>
<table border="1" style="border-collapse: collapse;">
<thead>
<tr>
<th width="4%">Sr No</th>
<th align="center">College Code</th>
<th style="text-align: left">College Name</th>
<?
                
foreach($Exam as $Key => $SinglValue)
{
    $ExamName=get_val("select EmName from Exams where EmId='$SinglValue' limit 1","EmName");
    ?><th align="center">Total Admissions submitted for <?echo $ExamName;?></th><?
}
?>
<th style="text-align: left">Difference</th>
</tr>
</thead>
<tbody>
<?
 $SqlClg="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.CfCoId=b.CfCoId and b.CfFcId='$sel_faculty' and a.CfBrId='$sel_branch' and b.EntryStat='1'";
 $Result=fexecute($SqlClg);
 $sr_no=1; 
 while($GetResult=farray_fetch($Result))
{
    extract($GetResult);
    $clg_name=get_val("select CgName from Colleges where CgId='$CfCgId' limit 1","CgName");
    ?>
    <tr>
        <td  style="padding-left:15px;"><?php echo $sr_no++; ?></td>
        <td align="center" style="padding-left:10px;"><?php echo $CCgCode; ?></td>
        <td style="padding-left:10px;"><?php echo $clg_name; ?></td>
        <?
        unset($ArrAdmStud);
         foreach($Exam as $Key => $SinglValue)
         {
            $AdmStud=get_val("select count(AfId) as AfIdCnt from CtAdmsnForm where SnNo='$sel_session' and ExmId='$ExmId' and CfCoId='$sel_course' and CgId='$CfCgId' and CfBrId='$sel_branch' and EmId='$SinglValue' limit 1","AfIdCnt");
           
            ?><td align="center"><?echo $AdmStud;?></td><?
            $ArrAdmStud[]=$AdmStud;
           $DiffStudCount=$ArrAdmStud[0]-$ArrAdmStud[1];
         }
        ?>
        <td align="center"><?echo $DiffStudCount;?></td>
    </tr>
    <?
}
?>
</tbody>
</table>