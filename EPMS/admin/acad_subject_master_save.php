<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$m_mode=$_REQUEST['mode'];
$auto_id=$_REQUEST['id'];
$subject_name=$_REQUEST['subject_name']; 
$subject_code=$_REQUEST['subject_code']; 
$sel_course=$_REQUEST['sel_course']; 
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_sup_fact=$_REQUEST['sel_sup_fact'];	

if($subject_name=='')
{
	alert_sucess("acad_subject_master.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$sel_course","Enter Subject Name");
	exit();
}

$chk_duplicate=get_val("select count(*) as num from CtAcadSub where SFacId='$sel_sup_fact' and CfFacId='$sel_faculty' and CfCoId='$sel_course' and EsCode='$subject_code' and EsName='$subject_name'","num"); 
if($chk_duplicate>=1)
{
	alert_sucess("acad_subject_master.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$sel_course","Duplicate Entry Of Record");
	exit();
}

if($m_mode=="add")
{
	$chk_duplicate=get_val("select count(*) as num from CtAcadSub where EsCode='$subject_code' or EsName='$subject_name'","num"); 
	if($chk_duplicate>=1)
	{
		alert_sucess("acad_subject_master.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$sel_course","Duplicate Subject Code/Subject Name");
		exit();
	}	
	
	$course_code=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode"); 
	$fac_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode"); 
	$sup_fac_code=get_val("select SFacCode from CtSuperFaculty where SFacId='$sel_sup_fact' limit 1","SFacCode"); 
	$sql_ins="INSERT INTO `CtAcadSub`(`SFacId`, `SFacCode`, `CfFacId`, `FcCode`, `CfCoId`, `CoCode`, `EsCode`, `EsName`, `IsActive`) VALUES ('$sel_sup_fact','$sup_fac_code','$sel_faculty','$fac_code','$sel_course','$course_code','$subject_code','$subject_name','1')"; 
	$res_ins = fexecute($sql_ins);
	if ($res_ins) 
	{
		alert_sucess("acad_subject_master.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$sel_course","Subject Added Successfully");
	}
}

if($m_mode=="edit") 
{
	$update="UPDATE `CtAcadSub` SET `EsName`='$subject_name' WHERE id='$auto_id' limit 1";
	$res_up=fexecute($update);
	if ($res_up) 
	{
		alert_sucess("acad_subject_master.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$sel_course","Subject Updated Successfully...!");
	}
}
mysqli_close($conn);
?>