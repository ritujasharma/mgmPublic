<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_mode=$_REQUEST['mode'];
$login_id=$_SESSION['login_id'];
$ArrOfsel_batch=$_REQUEST['sel_batch'];

$id=$_REQUEST['TId'];
$auto_id=$_REQUEST['id'];
$sel_teacher=$_REQUEST['sel_teacher'];
$sel_subject=$_REQUEST['sel_pracsubject'];
if (isset($_POST['btn_save'])) 
{

	if($m_mode=="add")
	{

		foreach ($ArrOfsel_batch as $key => $sel_batch1) 
		{
			
			$chk_duplicate=get_val("select count(*) as num from ". TABLE_SCHEDULE_BATCH ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and  BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' and Batch='$sel_batch1' and Role='$sel_role' and EntryStat='1'","num"); // remove for one batch assigned to only one teacher and TId='$sel_teacher'
			if($chk_duplicate>=1)
			{
				alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_pracsubject=$sel_subject&sel_center=$sel_center&sel_role=$sel_role&sel_batch=$sel_batch","Duplicate Entry Found..!");
				exit();
			}
		}
		foreach ($ArrOfsel_batch as $key => $sel_batch1) 
		{
			$To_date=get_val("select To_date from BatchMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and Batch_name='$sel_batch1' ","To_date");
			$sql_ins="INSERT INTO ". TABLE_SCHEDULE_BATCH ." (`SnNo`, `FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `CentreId`, `Batch`, `Role`, `TId`, `Date`,`ExmId`, `EntryStat`, `EntryUser`, `EntryTime`) VALUES ('$m_sel_session','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$sel_subject','$sel_center','$sel_batch1','$sel_role','$sel_teacher','$To_date','$ExmId','1','$login_id','$CurrentTime')";
			$res_ins=fexecute($sql_ins);
		}
		if ($res_ins) 
		{
				/* alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center&sel_batch=$sel_batch&sel_role=$sel_role&sel_teacher=$sel_teacher&sdate=$start_date","Schedule Assigned To Teacher Successfully"); */
				alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_pracsubject=$sel_subject&sel_center=$sel_center&sel_role=$sel_role&sel_batch=$sel_batch","Schedule Assigned To Teacher Successfully");
				
		}
	}
}
if($m_mode=="edit") 
	{
		foreach ($ArrOfsel_batch as $key => $sel_batch1) 
		{
			$To_date=get_val("select To_date from BatchMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$sel_center' and Batch_name='$sel_batch1' ","To_date");
	 		$chk_duplicate=get_val("select count(*) as num from ". TABLE_SCHEDULE_BATCH ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and  BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$sel_center' and Batch='$sel_batch1' and Role='$sel_role' and TId='$sel_teacher' and Date='$To_date' and EntryStat='1'","num");
			if($chk_duplicate>=1)
			{
				alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_pracsubject=$sel_subject&sel_center=$sel_center","Duplicate Entry Found..!");
				exit();
			}
			$update="UPDATE ". TABLE_SCHEDULE_BATCH ." SET `TId`='$sel_teacher',Date='$To_date'  WHERE id='$auto_id' and EntryStat='1' limit 1";
			$res_up=fexecute($update); 
		}
		
		if ($res_up) 
		{
			alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_subject=$sel_subject&sel_center=$sel_center","Teacher Schedule Updated Successfully...!");
		}
	}
elseif($m_mode=="delete")
{
	$delete_query = "update ". TABLE_SCHEDULE_BATCH ." set EntryStat='0' WHERE id='$auto_id' limit 1";
	$del_query=fexecute($delete_query);
	if($del_query)
	{
		alert_sucess("batch_schedule_pr.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId&sel_pracsubject=$sel_subject&sel_center=$sel_center&sel_role=$sel_role&sel_batch=$sel_batch","Teacher Schedule Deleted Successfully...!");
	}
}
mysqli_close($conn);
?>