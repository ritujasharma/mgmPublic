<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/CustomFunctions.php");
extract($_POST);
extract($_FILES);
session_start();

$login_id=$_SESSION['login_id'];
if($_SESSION['uniq_id'])
{
	$m_uniq_id=$_SESSION['uniq_id'];
	$FormNo=$_SESSION['FormNo'];
	$url="../admin/stud_reg_form.php?page=enroll&mode=view&FormNo=$FormNo&UniqId=$m_uniq_id";
}else{
	$url="../admin/stud_reg_form.php?page=enroll&mode=view&FormNo=$FormNo&UniqId=$m_uniq_id";
}

if(isset($submit_form) and !isset($upload_doc))
{
	if($CfApprovStat=='HR'){$ApprovStat='VHR';}
	elseif($CfApprovStat=='SR'){$ApprovStat='VSR';}
	elseif($CfApprovStat=='FR'){$ApprovStat='VFR';}
	elseif($CfApprovStat=='CR'){$ApprovStat='VCR';}
	else{$ApprovStat='N';}
	$update=" Update icrregnforms SET stage4='yes', CfApprovStat='$ApprovStat',stage3='no' where uniq_id='$m_uniq_id' and FormNo='$FormNo' ";
	$res=fexecute($update);
	if($res)
	{
		change_log($FormNo,$CfApprovStat,$login_id,"ApproveWithRmk");
		alert_sucess("../admin/stud_reg_form.php", "Form Submitted Successfully...!!");exit();
	}
	else
	{
		alert_sucess("../admin/stud_reg_form.php", "Form Not Submitted...!!");exit();
	}
}

elseif($approv_prof=="Approve Profile")
{
	$BackUrl=$_REQUEST['BackUrl'];
	$ArrUniqId=array($m_uniq_id);
	$ArrFormNo=array($FormNo);
	$Approve=array($FormNo);
	$ReturnUrl=$BackUrl;
	$returnval=ApproveProfile($Approve,$ArrFormNo,$ArrUniqId);
	if($returnval==true)
	{
		alert_sucess($ReturnUrl, "Profile Approved Successfully...!!");
	}
	else
	{
		alert_sucess($ReturnUrl, "OOPS Something Went Wrong...!!");exit();
	}
}
elseif($approv_prof=="Bulk Approve Profile")
{
	
	$ReturnUrl="../admin/stu_app_list.php?sel_session=$sel_session&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$sel_college&sel_level=$sel_level";
	$returnval=ApproveProfile($Approve,$ArrFormNo,$ArrUniqId,$ReturnUrl);
	if($returnval==true)
	{
		alert_sucess($ReturnUrl, "Profile Approved Successfully...!!");
	}
	else
	{
		alert_sucess($ReturnUrl, "OOPS Something Went Wrong...!!");exit();
	}
} 


elseif($approv_prof=="Update Remark")
{
	$update_remark="update doc_upload set Remark='', RmkStatus='0', RmkBy='' where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
	$result_remark=fexecute($update_remark);
	$RmkBy="C";
	if($_SESSION['froleid']){ $RmkBy='F'; }
	elseif($_SESSION['scroleid']){ $RmkBy='S'; }
	elseif($_SESSION['hroleid']){ $RmkBy='H'; }
	foreach($UpDocId as $DocId)
	{
		$FileName='';
		$PostRmkVar="txt_rmk_".$DocId;
		$txt_rmk=$_POST[$PostRmkVar];
		if($txt_rmk==''){$txt_rmk=''; $RmkStatus='0';}
		else{$RmkStatus='1'; $FileName="Filename=''";}
		$update_remark="update doc_upload set Remark='$txt_rmk', RmkStatus='$RmkStatus', RmkBy='$RmkBy', $FileName where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1";
		$result_remark=fexecute($update_remark);
	}
	$ApprovStat='CR';
	if($_SESSION['froleid']){ $ApprovStat='FR'; }
	elseif($_SESSION['scroleid']){ $ApprovStat='SR'; }
	elseif($_SESSION['hroleid']){ $ApprovStat='HR'; }
	$sql="update icrregnforms set CfApprovStat='$ApprovStat' where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("../admin/stu_app_list.php?sel_session=$sel_session&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$CfCgId&sel_level=$LevelId", "Remark Updated Successfully...!");
	}
	else
	{
		alert_sucess("../admin/stu_app_list.php?sel_session=$sel_session&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$CfCgId&sel_level=$LevelId", "OOPS Something Went Wrong...!");
	}
}
else{
	alert_sucess("../admin/stu_app_list.php?sel_session=$sel_session&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$CfCgId&sel_level=$LevelId", "Remark Updated Successfully...!");
}

?>