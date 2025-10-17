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
 <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
 <thead>
    <tr>
        <th width="7%">Sr. No.</th>
        <th  width="15%">Academic Session</th>
        <th width="20%" style="text-align: left">Course Level</th>
        <th  align="left">Course Name</th>
    </tr>
</thead>
<tbody>
    <?
   $SqlCourse="select * from Courses where EntryStat='1'";
   $ResCourse=fexecute($SqlCourse);
   while($GetCourse=farray_fetch($ResCourse))
   {
       extract($GetCourse);
       $CourseLvl=get_val("select LevelDesc from CtCourseLevel where LevelId='$CfLevelId' limit 1","LevelDesc");
       ?>
       <tr>
           <td align="center"><?echo ++$count;?></td>
           <td align="center"><?echo $SnName;?></td>
           <td align="left"><?echo $CourseLvl;?></td>
           <td align="left"><?echo $CoName;?></td>
       </tr>
       <?
   }

    ?>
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