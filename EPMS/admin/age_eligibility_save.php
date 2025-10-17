<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");

require_once("../shared/combo.php");
require_once("form_post.php");
$CoId=$_REQUEST['assign']; 
$elgdate=$_REQUEST['elgdate'];

if(empty($CoId))
{ // Counting number of checked checkboxes.
	$checked_count= get_val("select count(*) as cnt from ". TABLE_AGE_ELEGIBILITY ." where SnNo='$m_sel_session' and FcId='$sel_faculty'","cnt");
		if($checked_count==0)
		{
			alert_sucess("age_eligibility.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&elgdate=$elgdate","Please Select Atleast One Course..!");
		}
}

$sql_del="delete from ". TABLE_AGE_ELEGIBILITY ." where SnNo='$m_sel_session' and FcId='$sel_faculty' and ElgDate='$elgdate'";
$res_deallocate=fexecute($sql_del);

foreach($CoId as $all_id)
	{
		$sql_ins="INSERT INTO ". TABLE_AGE_ELEGIBILITY ."(`SnNo`, `FcId`, `CfCoId`, `ElgDate`) VALUES ('$m_sel_session','$sel_faculty','$all_id','$elgdate')";
		$res_ins=fexecute($sql_ins);		
	}
	if ($res_ins) 
	{
		alert_sucess("age_eligibility.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&elgdate=$elgdate","Date Assigned Sucessfully..!");
	}
	elseif ($res_deallocate and !$res_ins) 
	{
		alert_sucess("age_eligibility.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&elgdate=$elgdate","Date Dassigned Sucessfully..!");
	}
	
?>