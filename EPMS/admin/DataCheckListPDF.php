<?php 
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',3,3,41,15,5,6);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
$SnSrNo=GetSnSrNo($sel_session);
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course']; 
$sel_level = $_REQUEST['sel_level']; 
$sel_college=$_REQUEST['sel_college'];
$m_sel_session=$_REQUEST['sel_session'];
$sel_level = $_REQUEST['sel_level']; 
$clg_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
$header = '<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 410004</div>
				</td>
			</tr>
				
		</table> <br>
		<table style="width: 100%;">
			<tr>
				<th colspan="2" style="text-align:center;text-transform:uppercase;font-size:14px"><b> List of Student Admitted (PG) for the Academic Year '. $session_year.' (Data List / Check List)</b></th>
			</tr>
		</table>';
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
 $condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' order by DocOrder asc";
 $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
$resAssi=fexecute($sqlAssi);
 
 if(mysql_num_rows($resAssi) > 0)
 {
    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl'];}
 }
 else
 {
 	 $condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0' order by DocOrder asc";
      $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
    $resAssi=fexecute($sqlAssi);
    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl']; }
 }
 
$ImpDocId="'".implode("','", $ArrDocId)."'";
$SqlDocList="select DocId,DocName,DocShName, Reportorder from CtListDoc where DocId in ($ImpDocId) and IsReport='1' order by Reportorder";
$ResDocList=fexecute($SqlDocList);
while($GetDocList=farray_fetch($ResDocList))
{
	extract($GetDocList);
	$ArrayDocId[]=$DocId;
	//$ArrayDocName[]=$DocName;
	$DocShName=$DocShName;
	if(!empty($DocShName))
	{
		$ArrayDocName[]=$DocShName;
		$ArrayReportorder[]=$Reportorder;
	}else{

	$ArrayDocName[]=$DocName;
	$ArrayReportorder[]=$Reportorder;
	}
}
if(!$_SESSION['CgCode'])
	{
		//To Get List Of College Code For Selected Course...
		if($m_sel_course!='All')
		{
			$sql_cocolleges="select distinct CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$m_sel_course'  and EntryStat='1'";
		}
		elseif($m_sel_course=='All'){
			 $sql_cocolleges="select distinct CfCgId from cocolleges where CfCoId in (select distinct CfCoId from cocolleges where SnNo='$m_sel_session' and CfLevelId='$sel_level'  and EntryStat='1') and SnNo='$m_sel_session' and CfLevelId='$sel_level'  and EntryStat='1'";
		}else{
			$sql_cocolleges='';
		}
		$res_cocolleges=fexecute($sql_cocolleges);
		while($data_cocolleges=farray_fetch($res_cocolleges))
		{
			$Arr_CfCgId[]=$data_cocolleges['CfCgId'];
		}
		
	}
//print_r($ArrayDocId);
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

?>
<html>
<head>

</head>
<body>
<? 
	if($sel_college=='All')
	{
		?>
		<table width="100%">
			<tr>
				<td style="font-size:10px; text-align:left;"><b>Course : </b><? echo $course_name; ?></td>
				<td style="font-size:10px; text-align:left;"><b>College : </b><? echo $sel_college; ?></td>
			</tr>
			<tr>
				<td style="font-size:10px; text-align:left;"colspan="2"><b>Faculty : </b><? echo $faculty_name; ?></td>
			</tr>

		</table><br>
		<?
	
		$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
		echo "<b>" . $course_name . "</b><br>";
		foreach ($Arr_CfCgId as $key => $value)
		{
			$sel_college=$value;
			$clg_name=get_val("select CgName from Colleges where CgId='$value' limit 1","CgName");
			echo "<b>College Name : ". $clg_name ."</b>";
			include("DataChkListpdftbl.php");
		}
	}
elseif ($sel_course=='All')
{?>
	<table width="100%">
		<tr>
			<td style="font-size:10px; text-align:left;"><b>Course : </b><? echo $m_sel_course; ?></td>
			<td style="font-size:10px; text-align:left;"><b>College : </b><? echo $clg_name; ?></td>
		</tr>
		<tr>
			<td style="font-size:10px; text-align:left;"colspan="2"><b>Faculty : </b><? echo $faculty_name; ?></td>
		</tr>

	</table><br><?
	$clg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
	echo "<b>". $clg_name ."</b><br>";
	$SqlAllCourse = "select c.CoName, co.CfCoId  from  Courses as c  join  ". TABLE_COCOLLEGES ." as co on  c.CfCoId=co.CfCoId where c.CfFcId='$sel_faculty' and c.CfLevelId='$sel_level' and c.IsExamDept='1' and co.SnNo='$m_sel_session' and co.SnSrNo='$SnSrNo' and co.CfCgId='$sel_college' and co.CfLevelId='$sel_level' and co.EntryStat='1'";
	$ResAllCourse = fexecute($SqlAllCourse);
	unset($ArrCfCoId);
	while ($GetAllCourses=farray_fetch($ResAllCourse)) 
	{
		extract($GetAllCourses);
		$CfCoId; 
		$ArrCfCoId[]= $CfCoId;
	}
	foreach ($ArrCfCoId as $key => $value2) 
	{
		$m_sel_course=$value2;
		$course_name=get_val("select CoName from Courses where CfCoId='$value2' limit 1","CoName");
		echo "<b>Course Name: " .$course_name . "</b>";
		include("DataChkListpdftbl.php");
	}
}
elseif($sel_college!='All' and $sel_course!='All')
{
	?>
	<table width="100%">
			<tr>
				<td style="font-size:10px; text-align:left;"><b>Course : </b><? echo $course_name; ?></td>
				<td style="font-size:10px; text-align:left;"><b>College : </b><? echo $clg_name; ?></td>
			</tr>
			<tr>
				<td style="font-size:10px; text-align:left;"colspan="2"><b>Faculty : </b><? echo $faculty_name; ?></td>
			</tr>
	</table><br><?
	include("DataChkListpdftbl.php");
}
?>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?> 