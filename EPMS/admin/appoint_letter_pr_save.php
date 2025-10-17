<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$sel_course=$_REQUEST['m_sel_course'];
$start_date=$_REQUEST['sdate'];
$end_date=$_REQUEST['edate'];
$id=$_REQUEST['TId'];
$auto_id=$_REQUEST['id']; 
 
if (isset($_POST['btn_save'])) 
{
	

if($m_mode=="add")
	{
	$chk_duplicate=get_val("select count(*) as num from CtAppointPr where SnNo='$m_sel_session' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CntId='$sel_center' and RoleId='$sel_role' and TId='$sel_teacher'","num"); 
	if($chk_duplicate>=1)
	{
		alert_sucess("appoint_letter_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Duplicate Entry");
		exit();
	}
	$sql_ins="INSERT INTO `CtAppointPr`(`SnNo`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `CntId`, `RoleId`, `TId`, `FromDate`, `ToDate`) VALUES ('$m_sel_session','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$sel_subject','$sel_center','$sel_role','$sel_teacher','$start_date','$end_date')"; 
	$res_ins = fexecute($sql_ins);
		if ($res_ins) 
		{
				alert_sucess("appoint_letter_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Data Entered Successfully");
				
		}
	}
}

if($m_mode=="edit") 
	{
	 	$chk_duplicate=get_val("select count(*) as num from CtAppointPr where SnNo='$m_sel_session' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CntId='$sel_center' and RoleId='$sel_role' and TId='$sel_teacher' and FromDate='$start_date' and ToDate='end_date'","num"); 
		if($chk_duplicate>=1)
		{
			alert_sucess("appoint_letter_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Duplicate Entry");
			exit();
		} 
		$update="UPDATE `CtAppointPr` SET `FromDate`='$start_date',`ToDate`='$end_date' WHERE id='$auto_id' limit 1";
		$res_up=fexecute($update);
		if ($res_up) 
		{
			alert_sucess("appoint_letter_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Data Updated Successfully...!");
		}
	}

elseif($m_mode=="delete")
{
	$delete_query = "DELETE FROM CtAppointPr WHERE id='$auto_id' limit 1";
	$del_query=fexecute($delete_query);
	if($del_query)
	{
		alert_sucess("appoint_letter_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Data Deleted Successfully...!");
	}
}




/* $chk_duplicate=get_val("select count(*) as num from CtAppointPr where SnNo='$m_sel_session' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CntId='$sel_center' and RoleId='$sel_role' and TId='$sel_teacher'","num"); 
if($chk_duplicate>=1)
{
	alert_sucess("appoint_letter_pr.php","Duplicate Entry");
	exit();
}
$sql_ins="INSERT INTO `CtAppointPr`(`SnNo`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `CntId`, `RoleId`, `TId`, `FromDate`, `ToDate`) VALUES ('$m_sel_session','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$sel_subject','$sel_center','$sel_role','$sel_teacher','$start_date','$end_date')"; 
$res_ins = fexecute($sql_ins);


if($res_ins )
{
	alert_sucess("appoint_letter_pr.php","Data Entered Successfully");
} */

mysqli_close($conn);
?>