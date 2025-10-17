<?php
require_once("../shared/config.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$CgId=$_REQUEST['CgId'];
$dist_code=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$m_sel_district'","DsCode");
$dist_name=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$m_sel_district'","DsName");
$taluka_code=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$m_sel_taluka'","TnCode");
$taluka_name=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$m_sel_taluka'","TnName");
date_default_timezone_set('Asia/Kolkata');
$last_modify=date('Y-m-d h:i:sa');
$CgCode=$_SESSION['CgCode'];
extract($_POST);
if($m_mode=='add')
{
	$chk_duplicate=get_val("Select count(*) as cnt from " . TABLE_COLLEGE . " where CgCode='$col_code'","cnt");
	if($chk_duplicate=='0'){
		$sql_insert="insert into " . TABLE_COLLEGE . " (CgCode,CgName,CfTnId,TnCode,TnName,CfDsId,DsCode,DsName,CfAdd1,
		CfAdd2,CfCgType,CfCgPrinName,CfCgPrinContact,CfCgPrinEmail,CfCgWeb,CfFcId,CfCgAffTo,CfCgAffStat) values('$col_code',
		'".mysql_real_escape_string($col_name)."','$m_sel_taluka','$taluka_code','$taluka_name','$m_sel_district','$dist_code','$dist_name','$m_clg_add',
		'$m_col_city','$sel_clg_type','$m_prin_name','$m_prin_contact','$m_prin_email','$m_web_address','$sel_faculty','$sel_affi_type','$sel_affi_stat')";
		$res_insert=fexecute($sql_insert);
		
		$last_id = $conn->insert_id;
		$m_cocode=get_val("Select CoCode from " . TABLE_COURSES . " where CfCoId='$m_sel_course'","CoCode");
		$sql="insert into " . TABLE_COCOLLEGES . " (CCgCode,CfCgId,CCoCode,CfCoId) values('$col_code','$last_id','$m_cocode','$m_sel_course')";
		$res=fexecute($sql);
		
		$upass=base64_encode($col_code);
		$sql_login="insert into " . TABLE_LOGIN . " (uname,upass,last_modify,CgCode,role_id) values('$col_code','$upass','$last_modify','$col_code','R1')";
		$res_login=fexecute($sql_login);
		
		if($res_insert and $res){
			alert_sucess("list_college.php","New College Details Added Successfully...!!");
		}
		else{
			alert_fail("list_college.php","Failed To Add College Details. Try Again...!!");
		}
	}
	else{
		alert_fail("list_college.php","Duplicate College Code Found. Try Again...!!");
	}
}
elseif($m_mode=='edit'){
	$sql_update="Update " . TABLE_COLLEGE . " SET CgName='$col_name',CfCgType='$sel_clg_type',CfAdd1='$m_clg_add',CfAdd2='$m_col_city', CfCgAffTo='$sel_affi_type', CfCgAffStat='$sel_affi_stat', CfDsId='$m_sel_district',CfTnId='$m_sel_taluka' where CgCode='$col_code' limit 1";
	$res_update=fexecute($sql_update);
	
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query','','')";
	$res_change=fexecute($sql_change);
	
	if($res_update){
		alert_sucess("list_college.php","College Details Updated Successfully...!!");
	}
	else{
		alert_fail("list_college.php","Unabled To Update College Details. Try Again...!!");
	}
}
elseif($m_mode=='colg'){
	$sql_update="Update " . TABLE_COLLEGE . " SET CfCgPrinName='$m_prin_name', CfCgPrinContact='$m_prin_contact',CfCgPrinEmail='$m_prin_email',CfCgWeb='$m_web_address' where CgCode='$CgCode'";
	$res_update=fexecute($sql_update);
	
	$UpdCtUserInfo="update CtUserInfo set MobNo='$m_prin_contact', EmailId='$m_prin_email' CgRegStat='$CollegeApprove' where CgCode='$col_code' and role_id='R1' limit 1"; //Fname='$fname', Mname='$mname', Lname='$lname',
	$ResCtUserInfo=fexecute($UpdCtUserInfo);
	
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query','','')";
	$res_change=fexecute($sql_change);
	
	if($res_update and $res_change){
		alert_sucess("col_profile.php","College Details Updated Successfully...!!");
	}
	else{
		alert_fail("col_profile.php","Unabled To Update College Details. Try Again...!!");
	}
}
elseif($m_mode=='delete')
{
	$sql_delete="Delete from Colleges , cocolleges USING " . TABLE_COLLEGE . " INNER JOIN " . TABLE_COCOLLEGES . " ON Colleges.CgId = cocolleges.CfCgId where Colleges.CgId='$CgId'";
	$res_delete=fexecute($sql_delete);
	$CgCode=$_REQUEST['CgCode'];
	$sql_delete_login="delete from  " . TABLE_LOGIN . " where CgCode='$CgCode' limit 1";
	$res_delete_login=fexecute($sql_delete_login);
	
	$query=mysqli_real_escape_string($conn,$sql_delete);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query','','')";
	$res_change=fexecute($sql_change);
	
	if($res_delete and $res_change and $res_delete_login){
		alert_sucess("list_college.php","College Details Deleted Successfully...!!");
	}
	else{
		alert_fail("list_college.php","Unable To Delete College Details...!!");
	}
}
F_db_close($conn);?>