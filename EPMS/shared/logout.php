<?php
session_start();
$login_id=$_SESSION['login_id'];
$login_time=$_SESSION['login_time'];
require_once("config.php");
require_once("funclib/func_fetch.php");
require_once("../shared/ParamConfig.php");
date_default_timezone_set('Asia/Kolkata');
$last_updated=date('Y-m-d h:i:s');
$user_ip = getUserIP();
$SqlInsert="update CtLoginTrack set OutTime='$last_updated' where LoginId='$login_id' and InTime='$login_time' and LoginIp='$user_ip' order by Id desc limit 1";
$ResInsert= fexecute($SqlInsert);
$stu_login=$_SESSION['FormNo'];
$col_login=$_SESSION['croleid'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$SsoToken=$_SESSION['SsoToken'];

session_unset();
session_destroy();

if($ApiArrOfIndexUrl1[0]=='1' and $_REQUEST['MODE']=='Dashboard')
{
	header("location:".$ApiArrOfIndexUrl1[1]."?ukv_sess_tkn=$SsoToken");
	exit();
}
elseif($ApiArrOfDashboardUrl1[0]!='1')
{
	if($_REQUEST['LoginType']!='R25'){
		header("location: ../index.php");
	}
	elseif($_REQUEST['LoginType']=='R25'){
		header("location: ../stud_login.php");
	}
	else
	{
		header("location: index.php");
	}
	exit();
}
elseif($ApiArrOfDashboardUrl1[0]=='1')
{
	header("location:".$ApiArrOfDashboardUrl1[1]);
	exit();
}
?>