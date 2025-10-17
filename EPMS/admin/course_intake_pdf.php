<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,50,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");

$m_sel_course=$_REQUEST['sel_course']; 
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_session=$_REQUEST['AcadaminYear'];
$sel_level=explode('|', $_REQUEST['sel_level']);
$AcadaminYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");

$CourseArr=explode('|', $m_sel_course);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header = '<table style="width: 100%;">
			<tr>
			<td width="10%">
				<img src="../shared/images/logo.png" height="75" width="100" class="img img-responsive">
			</td>
			<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
				<div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
			</td>
		</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td colspan="3" style="text-align:center;text-transform:uppercase;font-size:12px"><b>Coursewise Intake Capacity Report</b></td>
		</tr>
		<tr>
			<td style="font-size:12px;"><b>Acadamic Year : </b>'. $AcadaminYear.'</td>';
if(count($CourseArr) =='1')
{
	$header =$header.'<td style="font-size:12px;"><b>Faculty : </b>'. $faculty_name.'</td><td style="font-size:12px;"><b>Course : </b>'. $course_name.'</td></tr></table>';
}else{
	$header =$header.'<td style="font-size:12px;" colspan="2"><b>Faculty : </b>'. $faculty_name.'</td></tr></table>';
}
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
	
}
table,td
{
	font-size:12px;
}
</style>
</head>
<body>
<table width="100%">
<thead>
 <tr>
 	<th>Sr. No</th>
    <th>College Name</th><?
    if(count($CourseArr) >'1'){?><th>Course Name</th><?}?>
    <th> Intake Capacity</th> 
    <th> College Type</th> 
</tr>
</thead>
<?
	//$sql="select * from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
	$sql="SELECT * FROM `cocolleges` where CfCoId in ( '" . implode($CourseArr, "', '") . "' ) and SnNo='$sel_session' and $condiLevelId and EntryStat='1' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA')";
	$res=fexecute($sql);
	$sr_no=1;
	while ($rows=farray_fetch($res)) 
	{
		$clg_code=$rows['CCgCode'];
		$clg_id=$rows['CfCgId'];
		$clg_name=get_val("select CgName from Colleges where CgId='$clg_id'","CgName");
		$course_code=$rows['CCoCode'];
		$course_id=$rows['CfCoId'];
		$course_name=get_val("select CoName from Courses where CfCoId='$course_id'","CoName");
		$intake=$rows['Intake'];
		$College_Type=get_val("select CfCgType from Colleges where CgId='$clg_id' limit 1","CfCgType");
		$CgType=get_val("SELECT `CoType` FROM `CtCoType` WHERE  CTypeId='$College_Type' limit 1","CoType");
							
?>
<tr>
	<td style="text-align:center;"><? echo $sr_no++;?></td>
	<td><? echo $clg_name;?></td><?
	if(count($CourseArr) >'1'){?><td><? echo $course_name;?></td><?}?>
	<td style="text-align:center;"><? echo $intake;?></td>
	<td style="text-align:center;"><? echo $CgType;?></td>
</tr>
<? } ?>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>