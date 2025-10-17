<?php
require_once("../shared/shared_files.php");
$u_id=$_SESSION['uid'];

extract($_POST);

if($sel_sup_fact=="" or $sel_faculty=="" or $sel_cgtype=="")
{
	alert_fail("assign_colg_type.php","Please Select All The Fields...!");
	exit();
}

//Update the colg type to blank before assign the colg type...
$upd_Colleges1="update Colleges set CfCgType='' where CfFcId='$sel_faculty' and CfCgType='$sel_cgtype'";
$resupd_Colleges1=fexecute($upd_Colleges1);


foreach($assign as $value) 
{
	$upd_Colleges2="update Colleges set CfCgType='$sel_cgtype' where CfFcId='$sel_faculty' and CgId='$value' limit 1";
	$resupd_Colleges2=fexecute($upd_Colleges2);
}

if($resupd_Colleges2 or $resupd_Colleges1)
{
	alert_sucess("assign_colg_type.php","College Type Assigned / Disassigned Successfully...!");
	exit();
}
else
{
	alert_fail("assign_colg_type.php","Something Went Wrong, Please Try Again...!");
	exit();
}

F_db_close($conn);
?>