<?php
require_once("../shared/config.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");

$u_id=$_SESSION['uid'];
$m_assign=$_POST['assign'];

if($sel_faculty_appt=="" or $sel_course_appt=="" or $sel_acadsub=="" or $sel_faculty=="" or $m_sel_course=="" or $sel_branch=="" or $EmId=="")
{
	alert_fail("assign_acadsub.php","Please Select All The Fields...!");
	exit();
}

$chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ACADSUBASSIGN . " where AcdSubId='$sel_acadsub'","cnt");
if($chk_duplicate!=0)
{
	$m_query="delete from " . TABLE_ACADSUBASSIGN . " where AcdSubId='$sel_acadsub'"; 
	$res = fexecute($m_query);
}

foreach($m_assign as $assign) 
{
	$query = "insert into " . TABLE_ACADSUBASSIGN . " (AcdSubId,ExmSubId) values ('$sel_acadsub','$assign')";
	$result = fexecute($query);
}

if($res and !$result)
{
	alert_sucess("assign_acadsub.php?sel_faculty_appt=$sel_faculty_appt&sel_course_appt=$sel_course_appt&sel_level=$sel_level&sel_dept=$sel_dept&sel_acadsub=$sel_acadsub&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Academic Subject Deallocation Done Successfully...!");
}
elseif($result or $res)
{
	alert_sucess("assign_acadsub.php?sel_faculty_appt=$sel_faculty_appt&sel_course_appt=$sel_course_appt&sel_level=$sel_level&sel_dept=$sel_dept&sel_acadsub=$sel_acadsub&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Academic Subject Allocation / Deallocation Done Successfully...!");
}
else
{
	alert_fail("assign_acadsub.php","Something Went Wrong, Please Try Again...!");
	exit;
}
F_db_close($conn);
?>