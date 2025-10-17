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

$batch_size=$_REQUEST['batch_size'];

if(isset($_POST['btn_save']))
{
		$sql="INSERT INTO `BatchMaster`(`SnNo`, `ExmId`, `FacId`, `CoId`, `BrId`, `EmId`, `EsId`, `Batch_size`)VALUES('$m_sel_session','$ExmId','$sel_faculty','$m_sel_course','$sel_branch','$EmId','$sel_subject','$batch_size')"; 
		$res=fexecute($sql);		 
}

if($res)
{	
	alert_sucess("batch_master.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Batch Created Successfully...!");		
	
}
else
{
	 alert_sucess("batch_master.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_sup_fact=$sel_sup_fact&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_branch=$sel_branch&EmId=$EmId","Failed To Create Batch...!");		
}

mysqli_close($conn);
?>