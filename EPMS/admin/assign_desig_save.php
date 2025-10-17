<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

if($sel_sup_fact=="" or $sel_faculty=="")
{
	alert_fail("assign_desig.php","Please Select All The Fields...!");
	exit();
}

$chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_DESIGNATION . " where SFacId='$sel_sup_fact' and CfFacId='$sel_faculty'","cnt");
if($chk_duplicate!=0)
{
	$m_query="delete from " . TABLE_ASSIGN_DESIGNATION . " where SFacId='$sel_sup_fact' and CfFacId='$sel_faculty'"; 
	$res = fexecute($m_query);
}
foreach($_POST['assign'] as $assign) 
{
	$desig_id = $assign;
	$query = "insert into " . TABLE_ASSIGN_DESIGNATION . " (SFacId,CfFacId,DesId) values ('$sel_sup_fact','$sel_faculty','$desig_id')";
	$result = fexecute($query);
}
if ($res and !$result) {
	alert_sucess("assign_desig.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty","Designation Allocation Done Successfully...!");
	exit();
}
if ($res or $result) {
	alert_sucess("assign_desig.php?sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty","Designation Allocation Done Successfully...!");
	exit();
}
else
{
	alert_fail("assign_desig.php","Something Went Wrong, Please Try Again...!");
	exit();
}
?>