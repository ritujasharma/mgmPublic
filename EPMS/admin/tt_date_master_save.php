<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");

$m_mode=$_GET['mode'];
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

$date_exam=$_REQUEST['date_exam'];
$ExmId=$_REQUEST['ExmId'];
$id=$_REQUEST['id'];

if ($m_mode=='add') 
{
	$chk_dup=get_val("select count(*) as num from ". CtDateMaster ." where (sr_no='$n_sr_no' or date_of_exam='$date_exam')  and SnNo='$m_sel_session' and ExmId='$ExmId'","num");
	if($chk_dup>='1')
	{
		alert_fail("tt_date_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Duplicate SrNo/Exam Date");
		exit();
	}
	
	$sql="insert into ". CtDateMaster ." (sr_no,ExmId,date_of_exam,SnNo) values('$n_sr_no','$ExmId','$date_exam','$m_sel_session')";
	$result=fexecute($sql);
	if ($result) 
	{
		alert_sucess("tt_date_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Date Inserted Successfully..!");
	}
}
/* elseif ($m_mode=='edit') 
{
	$sql_up="UPDATE `Ct_date_master` SET `sr_no`='$sr_no',`date_of_exam`='$date_exam',`session`='$m_sel_session' WHERE id='$id'";
	$result_up=fexecute($sql_up);
	if ($result_up) 
	{
		alert_sucess("tt_date_master.php","Date Updated Successfully..!");
	}
} */
elseif ($m_mode=='delete') 
{
	$del_query="DELETE FROM ". CtDateMaster ." WHERE id='$id'";
	$result_del=fexecute($del_query);
	if ($result_del) 
	{
		alert_sucess("tt_date_master.php?sel_session=$m_sel_session&ExmId=$ExmId","Date Delete Successfully..!");
	}
}

?>