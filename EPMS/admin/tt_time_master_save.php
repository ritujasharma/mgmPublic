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

$login_id=$_SESSION['login_id'];
$m_sel_session=$_REQUEST['sel_session'];  
$sr_no=$_REQUEST['sr_no'];

$rem_zero = ltrim($sr_no, '0'); 
$length=strlen($rem_zero);

if($length=='1')
{
	$n_sr_no= str_pad($rem_zero,2,"0",STR_PAD_LEFT);
	
}
else
{
	 $n_sr_no=$rem_zero;
}

$start_time=$_REQUEST['start_time']; 
$end_time=$_REQUEST['end_time']; 
$exm_session=$_REQUEST['exm_session'];  
$id=$_REQUEST['id']; 
$mode=$_REQUEST['mode'];  

$ExmId=$_REQUEST['ExmId'];
/* 
if($mode=='edit')
{
	$sql_upd="UPDATE `Ct_time_master` SET `SnNo`='$m_sel_session',`SrNo`='$sr_no',`Stime`='$start_time',`Etime`='$end_time',`Exm_session`= '$exm_session' WHERE id='$id'"; 
	$res_upd=fexecute($sql_upd);
	if($res_upd)
	{
		alert_sucess("tt_time_master.php","Data Updated Successfully..!!!");
	}
	
} */
if($mode=='delete')
{
	//$sql_del="update " . TABLE_TIME_MASTER . " set EntryStat='0' where id='$id' limit 1";
	$sql_del="delete from ". TABLE_TIME_MASTER ." where id='$id'"; //die();
	$res_del=fexecute($sql_del);
	if($res_del)
	{
		alert_sucess("tt_time_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Data Deleted Successfully..!!!");
	}
}
else
{
	$chk_sr_no=get_val("select count(*) as num from ". TABLE_TIME_MASTER ." where SrNo='$n_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","num");
	if($chk_sr_no>='1')
	{
		alert_fail("tt_time_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Duplicate SrNo");
		exit();
	}
	$chk_time=get_val("select count(*) as num from ". TABLE_TIME_MASTER ." where Stime='$start_time' and Etime='$end_time' and SnNo='$m_sel_session' and ExmId='$ExmId'","num");
	if($chk_time>='1')
	{
		alert_fail("tt_time_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Duplicate Exam Time");
		exit();
	}
	
		$sql_ins="insert into ". TABLE_TIME_MASTER ." (`SnNo`,`ExmId`,`SrNo`,`Stime`, `Etime`, `Exm_session`,`EntryBy`,`EntryTime`,`EntryStat`) values('$m_sel_session','$ExmId','$n_sr_no','$start_time','$end_time','$exm_session','$login_id','$CurrentTime','1')"; 
		$res_ins=fexecute($sql_ins);
		if($res_ins)
		{
			alert_sucess("tt_time_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Time Assigned Successfully..!!!");
		}

}
mysqli_close($conn);
?>