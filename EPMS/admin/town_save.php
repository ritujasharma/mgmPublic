<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$m_dscode=get_val("select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$m_sel_district'","DsCode");

if($m_mode=='add')
{
	if(!empty($m_txt_town_no))
	{
		$chk_dupli=get_val("select TnCode from ". TABLE_TOWNS ." where TnCode='$m_txt_town_no'","TnCode");
		if($chk_dupli){
			alert_fail("list_towns.php","Duplicate Town Code Found...!");
		}
		echo $sql="INSERT INTO ". TABLE_TOWNS ." VALUES ('','$m_txt_town_no','$m_txt_town_name','$m_dscode','$m_sel_district','','','','')";
		$res=fexecute($sql);
		if($res)
		{
			alert_sucess("list_towns.php","Town Details Added Successfully...!!");
		}
		else
		{
			alert_fail("list_towns.php","Unable To Add Town Details. Try again...!!");
		}
	}
	else
	{
		alert_fail("create_town.php","Town Code Must Not Be Empty...!!");
	}
}

elseif($m_mode=='edit')
{
	$sql_update="Update ". TABLE_TOWNS ." SET TnName='$m_txt_town_name' where CfTnId='$m_tnid' limit 1";
	$res_update=fexecute($sql_update);
	
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query')";
	$res_change=fexecute($sql_change);
	
	if($res_update)
	{
		alert_sucess("list_towns.php","Town Detail Updated Successfully...!!");
	}
	else
	{
		alert_fail("list_towns.php","Unable To Update Town...!!");
		exit;
	}
}

elseif($m_mode=='delete')
{
	$get_town=get_val("Select count(CfTnId) as cnt from " . TABLE_COLLEGE . " where CfTnId='$m_tnid'","cnt");
	if($get_town!=0){
		alert_fail("list_towns.php","Unable To Delete, Town In Use With College Master...!!");
	}
	else{
		$sql_delete="Delete from " . TABLE_TOWNS . " where CfTnId='$m_tnid' limit 1";
		$res_delete=fexecute($sql_delete);
		
		$query=mysqli_real_escape_string($conn,$sql_delete);
		$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query')";
		$res_change=fexecute($sql_change);
		
		if($res_delete and $res_change){
			alert_sucess("list_towns.php","Town Deleted Successfully...!!");
		}
		else{
			alert_fail("list_towns.php","Unable To Delete Town...!!");
		}
	}
}
mysqli_close($conn);?>