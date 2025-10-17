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

$u_id=$_SESSION['uid'];
$FcCode=get_val("select FcCode from " . TABLE_FACULTY . " where CfFacId='$sel_faculty'", "FcCode");
$CoCode=get_val("select CoCode from " . TABLE_COURSES . " where CfCoId='$m_sel_course'","CoCode");
$sel_sup_fact=get_val("Select SFacId from " . TABLE_FACULTY . " where CfFacId='$sel_faculty'","SFacId");

if($m_sel_session=="" or $sel_sup_fact=="" or $sel_faculty=="" or $m_sel_course=="" or $sel_clg_type=="" or $m_sel_cet=="" or $m_sel_cate=="")
{
	alert_fail("assign_doc.php","Please Select All The Fields...!");
	exit();
}

$chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_DOC . " where CfFcId='$sel_faculty' and CTypeId='$sel_clg_type'","cnt");
if($chk_duplicate!=0)
{
	$m_query="delete from " . TABLE_ASSIGN_DOC . " where CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and CTypeId='$sel_clg_type' and CasteCode='$m_sel_cate' and SnNo='$m_sel_session'"; 
	$res = fexecute($m_query);
}

foreach($_POST['assign'] as $assign) 
{
	$docid = $assign;
	$query = "insert into " . TABLE_ASSIGN_DOC . " (SnNo,CfFcId,FcCode,CfCoId,CoCode,CTypeId,CetCode,CasteCode,DocId) values 
	('$m_sel_session','$sel_faculty','$FcCode','$m_sel_course','$CoCode','$sel_clg_type','$m_sel_cet','$m_sel_cate','$docid')";
	$result = fexecute($query);
}

if($res and !$result)
{
	alert_sucess("assign_doc.php?sel_session=$m_sel_session&sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_clg_type=$sel_clg_type&sel_cet=$m_sel_cet&sel_cate=$m_sel_cate","Document Deallocation Done Successfully...!");
}
elseif($result or $res)
{
	alert_sucess("assign_doc.php?sel_session=$m_sel_session&sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_clg_type=$sel_clg_type&sel_cet=$m_sel_cet&sel_cate=$m_sel_cate","Document Allocation Done Successfully...!");
}
else
{
	alert_fail("assign_doc.php","Something Went Wrong, Please Try Again...!");
	exit;
}
F_db_close($conn);?>