<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
if($m_mode=='add')
{
	if(!empty($m_txt_dist_no))
	{
		$chk_dupli=get_val("select DsCode from ". TABLE_DISTRICTS ." where DsCode='$m_txt_dist_no'","DsCode");
		if($chk_dupli){
			alert_fail("list_district.php","Duplicate District Code Found...!");?>
		<?}
		
		 $sql="INSERT INTO ". TABLE_DISTRICTS ." VALUES ('','$m_txt_dist_no','$m_txt_dist_name', '1','1','E','$login_id','$TimeStamp')"; 
		$res=fexecute($sql);
		if($res)
		{
			alert_sucess("list_district.php","District Added Successfully...!!");
		}
		else
		{
			alert_fail("list_district.php","District Not Added. Try again...!!");
		}
	}
	else
	{
		alert_fail("create_district.php","Some Internal Error Occured, Try again...!!");
	}
}
	
elseif($m_mode=='edit')
{
	$sql_update="Update ". TABLE_DISTRICTS ."  SET DsName='$m_txt_dist_name' where CfDsId='$m_dsid' limit 1";
	$res_update=fexecute($sql_update);
	
	$query=mysqli_real_escape_string($conn,$sql_update);
	$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query','','')";
	$res_change=fexecute($sql_change);
	
	if($res_update and $res_change)
	{
		alert_sucess("list_district.php","District Details Updated Successfully!!");
	}
	else
	{
		alert_fail("list_district.php","District not Updated! Please try again..");
	}
}

elseif($m_mode=='delete')
{
	$get_district=get_val("Select count(CfTnDsId) as cnt from " . TABLE_TOWNS . " where CfTnDsId='$m_dsid'","cnt");
	if($get_district!=0){
		alert_fail("list_district.php","Unable To Delete, District In Use With Town Master...!!");
	}
	else{
		$sql_delete="Delete from " . TABLE_DISTRICTS . " where CfDsId='$m_dsid' limit 1";
		$res_delete=fexecute($sql_delete);
		
		$query=mysqli_real_escape_string($conn,$sql_delete);
		$sql_change="Insert into " . TABLE_CHANGELOG . " values('','$login_id','$activity_date','$query','','')";
		$res_change=fexecute($sql_change);
		
		if($res_delete and $res_change){
			alert_sucess("list_district.php","District Deleted Successfully...!!");
		}
		else{
			alert_fail("list_district.php","Unable To Delete District...!!");
		}
	}
}
mysqli_close($conn);
?>