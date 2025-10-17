<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,40,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_sel_course=$_REQUEST['sel_course']; 
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_session = $_REQUEST['sel_session'];
$SnName=GetSnName($sel_session);

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

	$header='
		<table border="1" width="100%" style="border-collapse: collapse;">
			<tbody>
				<tr>
					<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
					<td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.' <br> COURSEWISE INTAKE CAPACITY REPORT </h5></td>
				</tr>
			</tbody>
		</table>
		<table border="1" width="100%" style="border-collapse: collapse;">
			<tbody>
				<tr>
					<td width="30%" ><b>Academic Year: </b>'.$SnName.'</td>
					<td width="30%" ><b>Faculty: </b>'.$faculty_name.'</td>
				</tr>
			</tbody>
		</table>
	';
	if(PARAM_CONFIG_MODE=="MUHS")
	{
		$header=$header.'
		<table border="1" width="100%" style="border-collapse: collapse;">
			<tbody>
				<tr><td width="30%" ><b>Course: </b>'.$course_name.'</td></tr>
			</tbody>
		</table>
		';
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
.text-left{
	text-align: left;
}
.text-center{
	text-align: center;
}
</style>
</head>
<body>
<table width="100%">
<thead>
 <tr>
 	<th class="text-center">Sr No.</th>
	<th class="text-left">College Code</th>
	<th class="text-left">College Name</th><?
	if(PARAM_CONFIG_MODE!="MUHS"){ ?> <th class="text-left">Course Name</th> <?}?>
	
	<th class="text-center">Intake Capacity</th>
	<th class="text-center">No. of Admitted Students</th>
</tr>
</thead>
<?php
	$SqlCollege="select CgName,CgId from Colleges where EntryStat='1' and CfCgAffTo='1'";
	$ResSqlCollege=fexecute($SqlCollege); $ArrClgMaster=$ArrCgId=array();
	while ($DataCollege=farray_fetch($ResSqlCollege)) 
	{
		extract($DataCollege);
		$ArrClgMaster[$CgId]=$CgName;
		$ArrCgId[$CgId]=$CgId;
	}
	if(PARAM_CONFIG_MODE=="MUHS")
	{
		 $sql="select (a.CfCgId), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a where CfCoId='$m_sel_course' and SnNo='$sel_session' and EntryStat='1' and a.CfCgId IN ('" . implode($ArrCgId, "', '") . "') group by CfCgId,CfCoId,SnNo  order by CfCgId asc";
	}
	else
	{
		$SqlCourses="select CoName,CfCoId from Courses where CoStat='1'";
		$ResSqlCourses=fexecute($SqlCourses); $ArrCouMaster=array();
		while ($DataCourses=farray_fetch($ResSqlCourses)) 
		{
			extract($DataCourses);
			$ArrCouMaster[$CfCoId]=$CoName;
		}
		$sql="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.CfCoId=b.CfCoId and b.CfFcId='$sel_faculty' and b.EntryStat='1'";
	}

	$res=fexecute($sql);
	$sr_no=1;
	while ($rows=farray_fetch($res)) 
	{
		$clg_code=$rows['CCgCode'];
		$clg_id=$rows['CfCgId'];
		$CfBrId=$rows['CfBrId'];
		$CfIntkLvl=$rows['CfIntkLvl'];
		$clg_name=$ArrClgMaster[$clg_id];
		$course_code=$rows['CCoCode'];
		$course_id=$rows['CfCoId'];
		$ArrCfCoId[]=$course_id;
		$intake=$rows['Intake'];					
		if(PARAM_CONFIG_MODE=="MUHS")
		{
			$StudIntake=get_val("select count(*) as num from icrregnforms where CgId='$clg_id' and CfCoId='$course_id' and BatchNo='$sel_session' and EmId!='0'","num");
		}
		else
		{
			$StudIntake=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$course_id' and b.StuAcadCgId='$clg_id' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");
			$course_name=$ArrCouMaster[$course_id];
		}
		?>
		<tr>
			<td class="text-center"><?php echo $sr_no++; ?></td>
			<td class="text-left"><?php echo $clg_code; ?></td>
			<td class="text-left"><?php echo $clg_name; ?></td><?
			if(PARAM_CONFIG_MODE!="MUHS")
			{
				?><td class="text-left"><?php echo $course_name ; ?></td><?
			}?>
			<td class="text-center"><?php echo $intake; ?></td>
			<td class="text-center"><?php echo $StudIntake; ?></td>
		</tr>
			
	<?php
	}
	?>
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