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
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$EmId=$_REQUEST['EmId'];
$m_CoCode=get_val("select CoCode from " . TABLE_COURSES . " where CfCoId='$m_sel_course'","CoCode");

if($m_mode=='add')
{
	$is_branch=get_val("select is_branch from " . TABLE_COURSES . " where CfCoId='$m_sel_course'","is_branch");
	$chk_dupli=get_val("select count(*) as cnt from " . TABLE_EXAMS . " where EmCode='$m_txt_code' and CfCoId='$m_sel_course' and CfBrId='$sel_branch'","cnt");
	if($chk_dupli=='0')
	{    
		if($m_chk_colg_exam==''){ $m_chk_colg_exam='N';}
		$sql_insert="INSERT INTO " . TABLE_EXAMS . " (EmCoCode,EmSrNo,EmCode,EmName,EmStreams,EmTotSub,EmMaxTot,EmPassPC,EmColg,CfCoId,CfBrId) VALUES
		('$m_CoCode','$m_txt_srno','$m_txt_code','$m_txt_name','$is_branch','$m_txt_sub','$m_txt_marks','$m_txt_passpc','$m_chk_colg_exam','$m_sel_course','$sel_branch')";
		$res_insert=fexecute($sql_insert);
		if($res_insert)
		{
			alert_sucess("list_exam.php","Exam Details Added Successfully...!!");
			exit;
		}
		else
		{
			alert_fail("create_exam.php","Unable To Add New Exam Details. Try again...!!");
			exit;
		}
	}
	else{
		alert_fail("create_exam.php","Exam Code Already In Use....!");
		exit;
	}
}

elseif($m_mode=='edit')
{
	$sql_update="UPDATE " . TABLE_EXAMS . " SET EmName='$m_txt_name', EmShName='$m_txt_sname', EmStreams='$m_txt_branch', EmTotSub='$m_txt_sub', EmMaxTot='$m_txt_marks', EmPassPC ='$m_txt_passpc',EmColg ='$m_chk_colg_exam' WHERE EmId ='$EmId'";//die();
	$res_update=fexecute($sql_update);
	
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query')";
	$res_change=fexecute($sql_change);
	
	if($res_update and $res_change)
	{
		alert_sucess("list_exam.php","Exam Details Updated Successfully...!!");
		exit;
	}
	else
	{
		alert_fail("list_exam.php","Unable To Update Exam Details. Try again...!!");
		exit;
	}
}
elseif($m_mode=='delete')
{
	$get_exam=get_val("Select count(EsEmId) as cnt from " . TABLE_EXAMSUB . " where EsEmId='$EmId'","cnt");
	if($get_exam!=0){
		alert_fail("list_exam.php","Unable To Delete, Exam In Use With Subject Master...!!");
	}
	else{
		$sql_delete="Delete from " . TABLE_EXAMS . " where EmId ='$EmId' limit 1";
		$res_delete=fexecute($sql_delete);
		
		$query=mysqli_real_escape_string($conn,$sql_delete);
		$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query')";
		$res_change=fexecute($sql_change);
		
		if($res_delete and $res_change){
			alert_sucess("list_exam.php","Exam Details Deleted Successfully...!!");
		}
		else{
			alert_fail("list_exam.php","Unable To Delete Exam Details...!!");
		}
	}
}
F_db_close($conn);
?>