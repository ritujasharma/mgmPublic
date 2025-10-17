<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
if($fact_login){
	check_faculty_logged();
}
elseif($scrut_login){
	check_scrutny_logged();
}
elseif($hod_login){
	check_hod_logged();
}
elseif($CgCode){
	check_logged();
}
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$m_mode=$_REQUEST['mode'];
$te_id=$_REQUEST['TeId']; 
$auto_id=$_REQUEST['id'];
$m_sel_session=$_REQUEST['sel_session'];
$sel_division=$_REQUEST['sel_division'];
$sel_district=$_REQUEST['sel_district'];
$sel_college=$_REQUEST['sel_college'];
$sel_role=$_REQUEST['sel_role'];
$sel_teacher=$_REQUEST['sel_teacher'];
$start_date=$_REQUEST['sdate'];

if($m_mode=="add")
{
	$chk_duplicate=get_val("select count(*) as num from ". TABLE_ASSIGN_SEM ." where SnNo='$m_sel_session' and Div_id='$sel_division' and Dis_id='$sel_district' and  CgId='$sel_college' and RoleId='$sel_role' and TeId='$sel_teacher' and Start_date='$start_date'","num");
		if($chk_duplicate>=1)
		{
			alert_sucess("assign_seminar.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Duplicate Entry");
			exit();
		} 

	$sql_ins="INSERT INTO ". TABLE_ASSIGN_SEM ." (`SnNo`, `Div_id`, `Dis_id`, `CgId`, `RoleId`, `TeId`, `Start_date`) VALUES ('$m_sel_session','$sel_division','$sel_district','$sel_college','$sel_role','$sel_teacher','$start_date')";
	$res_ins=fexecute($sql_ins);
	if ($res_ins) 
	{
		alert_sucess("assign_seminar.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Seminar Schedule Created Successfully...!");
	}
}
elseif($m_mode=="edit") 
{
	$chk_duplicate=get_val("select count(*) as num from ". TABLE_ASSIGN_SEM ." where SnNo='$m_sel_session' and Div_id='$sel_division' and Dis_id='$sel_district' and  CgId='$sel_college' and RoleId='$sel_role' and TeId='$sel_teacher' and Start_date='$start_date'","num");
		if($chk_duplicate>=1)
		{
			alert_sucess("assign_seminar.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Duplicate Entry");
			exit();
		}
	
	$update="UPDATE ". TABLE_ASSIGN_SEM ." SET TeId='$sel_teacher',`Start_date`='$start_date' WHERE id='$auto_id' limit 1";
	$res_up=fexecute($update);
	if ($res_up) 
	{
		alert_sucess("assign_seminar.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Seminar Schedule Updated Successfully...!");
	}
}
elseif($m_mode=="delete")
{
	$delete_query = "DELETE FROM " . TABLE_ASSIGN_SEM . " WHERE id='$auto_id' limit 1";
	$del_query=fexecute($delete_query);
	if($del_query)
	{
		alert_sucess("assign_seminar.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Seminar Schedule Deleted Successfully...!");
	}
}
mysqli_close($conn);
?>