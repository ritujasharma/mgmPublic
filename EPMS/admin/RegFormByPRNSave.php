<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

if ($_REQUEST['spcl_value'] == 'viewForm')
{
	if($Student_PRN=='')
 	{
	 	new_alert('fa fa-warning', 'WARNING', 'Please Enter Student PRN/Name/Application Form No. ..!', 'Red', 'close','','','');
		exit();
	}
	else
	{
		include 'RegFormByPRNTbl.php';
	}
} // if Request