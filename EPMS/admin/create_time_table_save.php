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

$date_sr_no=$_REQUEST['date_sr_no'];
$d_rem_zero = ltrim($date_sr_no, '0'); 
$d_length=strlen($d_rem_zero);

if($d_length=='1')
{
	$n_date_sr_no= str_pad($d_rem_zero,2,"0",STR_PAD_LEFT);
	
}
else
{
	 $n_date_sr_no=$d_rem_zero;
}
$time_sr_no=$_REQUEST['time_sr_no'];
$t_rem_zero = ltrim($time_sr_no, '0'); 
$t_length=strlen($t_rem_zero);

if($t_length=='1')
{
	$ntime_sr_no= str_pad($t_rem_zero,2,"0",STR_PAD_LEFT);
	
}
else
{
	 $ntime_sr_no=$t_rem_zero;
}
$cpl_code=$_REQUEST['cpl_code'];
$cap_30=$_REQUEST['cap_30'];
$cap_15=$_REQUEST['cap_15'];
$sel_paper=$_REQUEST['sel_paper'];
$verified=$_REQUEST['verified']; 
$all_autoid=$_REQUEST['all_auto_id'];
$mode=$_REQUEST['mode']; 
$auto_id=$_REQUEST['id']; 
$dis_ar=$_REQUEST['disabled_arr']; 
$condi= " and id!='$auto_id'";

if(isset($_POST['btn_save']) or ($mode=='edit'))
{
	$chk_duplicate=get_val("SELECT count(*) as num FROM ". TABLE_TIME_TABLE ." WHERE SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Paper='$sel_paper'","num"); 
	if($chk_duplicate>='1')
	{
		 alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Duplicate Entry Of Subject..!!!");	
		 exit();
	}

	$chk_sr_no=get_val("select count(*) as num from CtTimeTable where Sr_No='$n_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' $condi","num");
	if($chk_sr_no>='1')
	{
		alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Duplicate Sr No Is Assigned For Selected Exam");
		exit();
	}
	
	$chk_tme_no=get_val("select count(*) as num from ". TABLE_TIME_MASTER ." where SrNo='$ntime_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","num");
	if($chk_tme_no=='0')
	{
		alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Entered Time Sr No. Does Not Exists In Time Master Module");
		exit();
	}
	
	$chk_dt_no=get_val("select count(*) as num from ". TABLE_DATE_MASTER ." where sr_no='$n_date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","num");
	if($chk_dt_no=='0')
	{
		alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Entered Date Sr No. Does Not Exists In Date Master Module");
		exit();
	}
	
if(isset($_POST['btn_save']))
{ 
	$sql_ins="INSERT INTO ". TABLE_TIME_TABLE ." (`SnNo`,`ExmId`, `FcId`, `CoId`, `BrId`, `EmId`, `Sr_No`,`EsId`,`Paper`, `Date_sr_no`, `Time_sr_no`, `CAP_30`, `CAP_15`) VALUES ('$m_sel_session','$ExmId','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$n_sr_no','$sel_subject','$sel_paper','$n_date_sr_no','$ntime_sr_no','$cap_30','$cap_15')";
	$res_ins=fexecute($sql_ins);

	if ($res_ins) 
		{
			alert_sucess("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Inserted Successfully..!");
		}
}

elseif($mode=='edit')
{
	$sql_upd="update ". TABLE_TIME_TABLE ." set Sr_No='$n_sr_no',Date_sr_no='$n_date_sr_no',Time_sr_no='$ntime_sr_no',CAP_30='$cap_30',CAP_15='$cap_15' where id='$auto_id'";   
	$res_edit=fexecute($sql_upd);
	
	if($res_edit)
	{
		alert_sucess("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Edited successfully");
	}
	else
	{
		alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Failed To Edit Data...!!");	
	}
}
}

elseif($mode=='delete')
{
	$sql_del="DELETE FROM ". TABLE_TIME_TABLE ." WHERE id='$auto_id'";
	$res_del=fexecute($sql_del);
	
	if($res_del)
	{
		alert_sucess("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Deleted successfully");
		exit();
	}
	else
	{
		alert_fail("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Failed To Delete Record...!!");	
		exit();
	}
}

elseif(isset($_POST['mark_check']))
{
    
  foreach($all_autoid as $val)
  {
	 $ver_stat=get_val("select Verified from ". TABLE_TIME_TABLE ." where id='$val'","Verified");
	 if($ver_stat=='F' || $ver_stat=='N' || $ver_stat=='')
	 {
	  if(in_array($val,$verified))
		{
			  $upd_yes="update ". TABLE_TIME_TABLE ." set Verified='F' where id='$val'"; 
			  $res_yes=fexecute($upd_yes);
		}
	else
		{
			 $upd_no="update ". TABLE_TIME_TABLE ." set Verified='N' where id='$val'"; 
			 $res_no=fexecute($upd_no);
		}
	 }
  }
  
   if($res_yes|| $res_no)
   {
	  alert_sucess("create_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Saved successfully");
	  exit();
  }
   else
   {
	   alert_fail("create_time_table.php","Some Internal Error Occured...!");	
	   exit();	   
   }
}
	

mysqli_close($conn);
?>