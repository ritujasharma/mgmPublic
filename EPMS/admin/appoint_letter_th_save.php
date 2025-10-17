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
require_once("../shared/combo.php");
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$id=$_REQUEST['TId'];
$auto_id=$_REQUEST['id']; 
$m_sel_session=$_REQUEST['sel_session'];
$m_sel_course= $_REQUEST['sel_course']; 
$sel_branch=$_REQUEST['sel_branch'];
$EmId=$_REQUEST['EmId'];
$sel_center=$_REQUEST['sel_center'];
$sel_role=$_REQUEST['sel_role'];
$sel_teacher=$_REQUEST['sel_teacher'];
$start_date=$_REQUEST['sdate'];
$end_date=$_REQUEST['edate'];
$TeId=$_REQUEST['assign']; 
$semdate=$_REQUEST['semdate'];

if($sel_role=='R6')
{
	if ($sel_session=="" or $sel_role=="" or $sel_center=="") 
	{
		alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_role=$sel_role&sel_center=$sel_center","Please Select All Field...!");
	}	
}
elseif ($sel_role=='R5' or $sel_role=='R7') 
{
	if ($sel_session=="" or $sel_role=="" or $sel_center=="") 
	{
		alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_center=$sel_center&sel_role=$sel_role","Please Select All Field...!");
	}
}

	if(empty($TeId))
	{ // Counting number of checked checkboxes.
		
		   if($sel_role=='R5' or $sel_role=='R7')
			{
				$checked_count= get_val("select count(*) as cnt from CtAppointTh where CntId='$sel_center' and RoleId='$sel_role'","cnt");
				if($checked_count==0)
				{
					alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_role=$sel_role&sel_center=$sel_center","Please Select Atleast One Teacher...!");
				}
			}
			elseif($sel_role=='R6')
			{  
				$checked_count= get_val("select count(*) as cnt from CtAppointTh where CntId='$sel_center' and RoleId='$sel_role'","cnt");
				if($checked_count==0)
				{
					alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_role=$sel_role&sel_center=$sel_center","Please Select Atleast One Teacher...!");
				}
			}
	}

	$sql_del="delete from ".TABLE_APPOINT_TH." where SnNo='$sel_session' and CntId='$sel_center' and RoleId='$sel_role'";
	$res_deallocate=fexecute($sql_del);

foreach($TeId as $all_id)
	{
		$sql_ins="INSERT INTO ".TABLE_APPOINT_TH." (`SnNo`, `CoId`, `BrId`, `EmId`, `CntId`, `RoleId`, `TeId`, `FromDate`, `ToDate`,`sem_date`) VALUES ('$m_sel_session','-1','-1','-1','$sel_center','$sel_role','$all_id','$start_date','$end_date','$semdate')";
		$res_ins = fexecute($sql_ins); 
		//$res_ins=fexecute($sql_ins);
	}
	if ($res_ins) 
		{
			
			alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_center=$sel_center&sel_role=$sel_role","Data Save Sucessfully..!");
			exit;	
		}
	elseif($res_deallocate and !$res_ins)
	{ 
	if($sel_role=='R6')
	{
		alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_role=$sel_role&sel_center=$sel_center","Role Deallocated Successfully");
	}
	elseif($sel_role=='R5' or $sel_role=='R7')
	{
		alert_sucess("appoint_letter_th.php?sel_session=$m_sel_session&sel_role=$sel_role&sel_center=$sel_center","Role Deallocated Successfully");
	}
	
		exit;
	}
	else
	{
		alert_fail("appoint_letter_th.php","Something Went Wrong");
		exit;
	}

F_db_close($conn);
?>