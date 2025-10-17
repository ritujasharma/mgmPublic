<?php 
	/* require_once("../shared/config.php");
	require_once("../shared/funclib/func_fetch.php");
	require_once("../shared/funclib/func_combobox.php");
	require_once("../shared/table_config.php"); */
	require_once("../shared/shared_files.php");
	 $sel_session=$_REQUEST['sel_session'];
	$faculty_id=$_REQUEST['sel_faculty'];
	$fac_name=get_val("select FcDesc from Faculty where CfFacId='$faculty_id'","FcDesc");
	echo $college_id=$_REQUEST['sel_college'];
	$cog_name=get_val("select CgName from Colleges where CgCode='$college_id'","CgName");

	$clevel_id=$_REQUEST['sel_clevel'];
	$clevel_name=get_val("select LevelName from CtCourseLevel where LevelId='$clevel_id'","LevelName");
	 $course_id=$_REQUEST['sel_course'];
	$course_Name=get_val("select CoName from Courses where CoCode='$course_id'","CoName");
	$branch_id=$_REQUEST['sel_branch'];
	$fccode=$_REQUEST['FcCode'];//die();
	//echo $GetIntkCap=ChkIntakeLevel($CgCode,$sel_session,$m_sel_course,$sel_branch); //anuja
	$GetIntkCap=ChkIntakeLevel($college_id,$sel_session,$course_id,$branch_id); 
	 $get_intake=get_val( "select Intake from cocolleges where SnNo='$session_id' and CCgCode='$college_id' and 	CfCoId=''  order by id desc limit 1","Intake");
	 $total_admited=get_val("select count(*) as admited_stud  from  icrregnforms where CfSnSrNo='$sel_session' and CgCode='$college_id' and CoCode='course_id'","admited_stud");
//$GetIntkCap=get_val("select Intake from cocolleges where SnNo='$session_id' and CCgCode='$college_id' and CfCoId='$m_sel_course'
	$vacant=$total_admited-$get_intake;
?>
<html>
	<head>
		<title>Stat</title>
	</head>
	<body>
		<center>
		<table>
			<tr>
				<td rowspan="2">
					<img src="../shared/images/logo.png" height="50px;" width="50px;" align="left ">
				</td>
			</tr>
			<tr>
				<td>
					<b>Maharastra University of Health Sciences</b><br>
					Vani-Dindori Road,Mhasrul,Nashik-422004<br>
					Admission Year:2018<br>
					Various Statistics of Admitted Students(PG)<br>
				</td>
			</tr>
			</table><br>
			<table border="0">
			
			<tr>
				<td colspan="3"><b> Faculty:-</b><?echo $fac_name; ?></td>
			</tr>
			<tr>
				<td colspan="3"><b> College:-</b><?echo $cog_name; ?></td>
			</tr>	
			<tr>	
				<td colspan="3"><b> Course Type:-</b><?echo $clevel_name; ?></td>
			</tr>
			<tr>
				<td colspan="3"><b> Course Name:-</b><?echo $course_Name; ?></td>
			</tr>
			<tr>
				<td><b>Intake</b></td>
				<td><b>Admited Students</b></td>
				<td><b>Vacunt Seat</b></td>
			</tr>
			<tr>
				<td><?echo $GetIntkCap;?></td>
				<td><?echo $total_admited;?></td>
				<td><?echo $vacant;?></td>
			</tr>
		
		</center>
	</body>
</html>
	