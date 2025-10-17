<?
require_once("../shared/config.php");
//require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
//require_once("../shared/funclib/func_combobox.php");
//require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
//require_once("../shared/combo.php");
require_once("form_post.php");
$AcptDate=date("Y-m-d");
//$id=$_GET['id'];
$m_mode=$_GET['mode'];

$id=$_REQUEST['id']; 
$login_id=$_SESSION['login_id'];
$Tid=$_REQUEST['Tid'];
$remark=$_REQUEST['remark']; 
if ($m_mode=='accept') 
	{
		$sql="UPDATE CtAssignRole SET AcptStat='Y',AcptDate='$AcptDate',EntryUser='$login_id' where id='$id'";
		$res=fexecute($sql);
		if($res)
		{
			alert_sucess("assign_role_prac.php?sel_session=$sel_session&ExmId=$ExmId","Your Request has been accepted..!");
			exit();
		}
	}
elseif($m_mode=='reject')
	{
		$sql="UPDATE CtAssignRole SET AcptStat='N',AcptDate='$AcptDate',EntryUser='$login_id' where id='$id'";
		$res=fexecute($sql);
		if($res)
		{
			alert_sucess("assign_role_prac.php?sel_session=$sel_session&ExmId=$ExmId","Your Request has been rejected..!");
			exit();
		}
	}

$remark=array_filter($remark);
if(empty($remark)){ alert_fail("assign_role_prac.php?sel_session=$sel_session&ExmId=$ExmId","Please Enter Remark..!");exit(); }

foreach($Tid as $key => $TechId)
{
	if(!empty($remark[$key]))
	{
		$sql="UPDATE CtAssignRole SET Remark='$remark[$key]' where id='$TechId' limit 1";
		$res=fexecute($sql);	
	}
}
if($res)
	{
		alert_sucess("assign_role_prac.php?sel_session=$sel_session&ExmId=$ExmId","Remark Save Successfully..");
		exit();
	}

	
?>