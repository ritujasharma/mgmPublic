<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CourseAddRptExcel.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
$SnName=GetSnName($sel_session); 
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
//CourseAddRptExcel.php
?>
<!DOCTYPE html>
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
	<center><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3></center>
	<center><h3>Coursewise Admission Report</h3></center>
	<center><h3>Academic Year : <?echo $SnName; ?></h3></center>
	<center><h3>Faculty : <?echo $faculty_name; ?></h3></center>
	<table border="1" style="border-collapse: collapse;">
	<thead>
		<tr>
		<th style="text-align:center;">Sr No.</th>
		<th>Course Name</th>
		<th>College Code</th>
		<th>College Name</th>
		<th style="text-align:center;">Intake Capacity</th>
		<th style="text-align:center;">No. of Admitted Students</th>
		</tr>
	</thead>
	<tbody>
		<?
			$sql="select * from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and EntryStat='1') and SnNo='$sel_session' order by CfCoId asc";
			$res=fexecute($sql);
			$sr_no=1;
			while ($rows=farray_fetch($res)) 
			{
				$clg_code=$rows['CCgCode'];
				$clg_id=$rows['CfCgId'];
				$CfBrId=$rows['CfBrId'];
				$CfIntkLvl=$rows['CfIntkLvl'];
				$clg_name=get_val("select CgName from Colleges where CgId='$clg_id'","CgName");
				$course_code=$rows['CCoCode'];
				$course_id=$rows['CfCoId'];
				$ArrCfCoId[]=$course_id;
				$course_name=get_val("select CoName from Courses where CfCoId='$course_id'","CoName");
				$intake=$rows['Intake'];
				
				$StuIntake=get_val("SELECT COUNT(StuId) as Count FROM `TabStuPersonal` WHERE StuSnNo='$sel_session' AND StuStat='1' and StuUniqId IN (SELECT StuUniqId FROM `TabStuAcademic` WHERE StuAcadFacId='$sel_faculty' AND StuAcadCoId='$course_id' AND StuAcadBrId='$CfBrId' AND StuAcadCgId='$clg_id')","Count");
				
				$std_cnt=get_val("select count(*) as num from icrregnforms where CgId='$clg_id' and CfCoId='$course_id' and BatchNo='$sel_session' and EmId!='0'","num");
				?>
					<tr>
						<td style="text-align:center;"><?php echo $sr_no++; ?></td>
						<td><?php echo $course_name ; ?></td>
						<td><?php echo $clg_code; ?></td>
						<td><?php echo $clg_name; ?></td>
						<td style="text-align:center;"><?php echo $intake; ?></td>
						<td style="text-align:center;"><?php echo $StuIntake; ?></td>
					</tr>
				<?
			}
		?>
	</tbody>
	</table>
</body>