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

$auto_id=$_REQUEST['id'];
$all_ids=$_REQUEST['hid_ids']; 
$vtype=$_REQUEST['vtype'];
$ver1=$_REQUEST['ver1'];
$ver2=$_REQUEST['ver2'];
$ver3=$_REQUEST['ver3'];
$ver4=$_REQUEST['ver4'];
$remark=$_REQUEST['remark'];

$mode=$_REQUEST['mode'];
$chk_ids=$_REQUEST['verified'];

if(isset($_POST['btn_save']))
{
	foreach($all_ids as $all_id => $value)
	{  
	  if(in_array($value,$chk_ids))
		{ 
				  $sql_upd_y="update ". TABLE_TIME_TABLE ." set`Version_type`='$vtype[$all_id]', `Ver1`='$ver1[$all_id]', `Ver2`='$ver2[$all_id]', `Ver3`='$ver3[$all_id]', `Ver4`='$ver4[$all_id]',`Remark`='$remark[$all_id]',`Verified`='FS' where id='$value'"; 
				  $res_upd_y=fexecute($sql_upd_y); 
				
		}
		else
		{  
				$sql_upd_n="update ". TABLE_TIME_TABLE ." set`Version_type`='$vtype[$all_id]', `Ver1`='$ver1[$all_id]', `Ver2`='$ver2[$all_id]', `Ver3`='$ver3[$all_id]', `Ver4`='$ver4[$all_id]',`Remark`='$remark[$all_id]', `Verified`='F' where id='$value'"; 
				$res_upd_n=fexecute($sql_upd_n);
			
			
		}
	}
	if($res_upd_y || $res_upd_n)
		{
			alert_sucess("theory_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Inserted Successfully..!");
		}
    else
		{
			alert_fail("theory_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Failed To Insert Data...!!");	
		} 
}

elseif($mode=='delete')
{  
	$sql_del="UPDATE ". TABLE_TIME_TABLE ." SET `Delete_stat`='delete' WHERE id='$auto_id'";  
	$res_del=fexecute($sql_del);
		if($res_del)
		{
				alert_sucess("theory_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Data Deleted Successfully..!");
		}
		else
			{
				alert_fail("theory_time_table.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Failed To Delete Data...!!");	
			} 
}

mysqli_close($conn);
?>