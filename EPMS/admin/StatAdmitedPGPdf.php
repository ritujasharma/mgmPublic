<?
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,10,10,10,10,6);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_REQUEST);

$sel_faculty=base64_decode($sel_faculty);
$sel_course=base64_decode($sel_course);
$sel_college=base64_decode($sel_college);
$sel_session=base64_decode($sel_session);
$sel_levelimplo=base64_decode($sel_level);
$sel_level=explode("|", $sel_levelimplo);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$clg_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
unset($LevelDesc);
foreach ($sel_level as $key => $value) 
{
    $LevelDesc[]=GetMasterName("CtCourseLevel",$value);
}
$implodedlevel=implode(',', $LevelDesc);

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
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
text-align:center; 
vertical-align: top;

}
.VerticalText
{
height: 150px;
transform: rotate(-90deg) !important;
word-wrap: break-word !important;
transform-origin: left bottom 0;
}
p{
	font-size: 10px;
	margin-top: -17px;
	margin-left: 5px;
}
</style>
</head>
<body>
<table width="100%">
	<tr>
		<td width="10%">
		<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
		</td>
		<td align="left" colspan="0" width="90%">
			<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
			<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
			<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
			<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 410004</div>
			<div style="padding-top:05px !important;font-size:12px;"><b>List of Students Admitted for PG <?echo $faculty_name;?> Courses in Academic Year <?echo $session_year;?> Data List / Check List</b></div>
		</td>
	</tr>
	<tr><td colspan="3" align="left"><b>Faculty : </b><?echo $faculty_name; ?></td></tr>
	<tr><td colspan="3" align="left"><b>Course Level : </b><?echo $implodedlevel; ?></td></tr>
</table><?

$ArrayOfColleges=explode('|',$sel_college);
$ArrayOfCourse=array_filter(explode('|',$sel_course));
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
{
	$ArrayOfColleges=array_filter($ArrayOfColleges);
	foreach ($ArrayOfColleges as $key => $SingleCollege) 
	{
		$CheckClgData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId in ( '" . implode($ArrayOfCourse, "', '") . "') and $condiLevelId  limit 1","id");
		if($CheckClgData!='')
		{
			$ClgName=get_val("select CgName from Colleges where CgId='$SingleCollege' limit 1","CgName");
			echo "<font color='Orange'><b>College Name: </b>" .$ClgName ."</b></font><br>";
		}

		foreach($ArrayOfCourse as $Index2 => $SingleCourse)
		{
			$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' and $condiLevelId  limit 1","id");
			if($CheckData!='')
			{	
				$CoName=get_val("select CoName from Courses where CfCoId='$SingleCourse' limit 1","CoName");
				echo "<font color='green'><b>Course Name: </b>" .$CoName ."</b></font>";?>
				 <table width="100%" class="table mytable table-hover table-bordered">
					<tr>
						<th>Intake</th>
						<th>Admitted Students</th>
						<th>Vacant Seat</th>
					</tr><?
					
					$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and $condiLevelId","Intake");
					
					$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");?>
					<tr>
						<td><?echo $intake; ?></td>
						<td><?echo $Admitd_stud ?></td>
						<td><?echo $vacant=($intake - $Admitd_stud); ?></td>
					</tr>
				</table><?
			}
		}
	}
}?>

</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>