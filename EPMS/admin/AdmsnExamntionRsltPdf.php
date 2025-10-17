<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
define("COPYRIGHT", "Powered by Talisma, a wholly owned subsidiary of Campus Management.", true);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Coursewise Admission Examination Result Report</h4></td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tr>
<td><b>Academic Year : </b>'.$SnName.'</td>
</tr>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
	<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
	<td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
	<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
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
    <?
        $SqlCourse="select CfCoId, CoName from Courses where EntryStat='1'";
        $ResCourse=fexecute($SqlCourse);
        while($GetCourse=farray_fetch($ResCourse))
        {
            extract($GetCourse);
            $ArrCoId[]=$CfCoId;
            $ArrCoName[]=$CoName;
        }

        /* $AdmitedStudCount=get_val("select count(AfId) as AdmitCnt from CtAdmsnForm where SnNo='$sel_session' limit 1","AdmitCnt");

        $ExamApprd=get_val("select count(EfId) as ExmApr from ExamForms where SnNo='$sel_session' limit 1","ExmApr");

        $PassStud=get_val("select count(EfId) as PassCnt from ExamForms where SnNo='$sel_session' and EfResult='P' limit 1","PassCnt");

        $FailStud=get_val("select count(EfId) as FailCnt from ExamForms where SnNo='$sel_session' and EfResult='F' limit 1","FailCnt"); */

        $AdmitedStudCount=get_val("SELECT COUNT(a.StuId) as Count FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId WHERE a.StuSnNo='$sel_session' and b.StuAcadCoId!='0' and b.StuAcadCgId!='0' and b.StuAcadBrId!='0'  and b.StuAcadEmId!='0' AND a.StuStat='1' AND b.StuStat='1'","Count");

        $ExamApprd=get_val("select count(distinct(EfRgId)) as ExmApr from ExamForms as e inner join TabStuAcademic as a on e.EfRgId=a.StuRgNo where e.SnNo='$sel_session' and a.StuAcadCoId!='0' and a.StuAcadCgId!='0' and a.StuAcadBrId!='0'  and a.StuAcadEmId!='0' limit 1","ExmApr"); 
      
        $PassStud=get_val("select count(distinct(EfRgId)) as PassCnt from ExamForms where SnNo='$sel_session' and EfResult='P' limit 1","PassCnt");

        $FailStud=get_val("select count(distinct(EfRgId)) as FailCnt from ExamForms where SnNo='$sel_session' and EfResult='F' limit 1","FailCnt");
    ?>
 <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
 <thead>
     <tr>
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
 </tbody>
 </table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>