<?php
$ip_address=$_SERVER['REMOTE_ADDR']; 
ini_set("display_errors","0");
session_start();
$login_id=$_SESSION['login_id'];
$mysql_hostname = "localhost";

	// mamta
	if (isset($_SESSION['database']) && $_SESSION['database'] != '') {
		$mysql_database=$_SESSION['database'];
	}else{
		$mysql_database="EDPS_RegToConv";
	}

	if(isset($_SESSION['param']) && $_SESSION['param'] != ''){
        define('PARAM_CONFIG_MODE',$_SESSION['param']);
    }else{
        define('PARAM_CONFIG_MODE','MUHS');
    }
	// mamta

$mysql_user = "root";
$mysql_password = "";
$conn = new mysqli($mysql_hostname,$mysql_user,$mysql_password,$mysql_database) or die("Oops connect went wrong");
date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('Y-m-d h:i:s');
if($XLMode!="True")
{
	if($JqueryInclude!='1')
	{
	?>
	<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
	<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
	<?
	}
	?>

		<script type = "text/javascript" >
			 window.onload = function () {
			 window.location.href += "#";
			 setTimeout("changeHashAgain()", "50");
			 }

			function changeHashAgain() {
			window.location.href += "1";
			}

			var storedHash = window.location.hash;
			 window.setInterval(function () {
			 if (window.location.hash != storedHash) {
				 window.location.hash = storedHash;
			}
			}, 50);
		</script>
	<?
}

function getUserIP()
{
	if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
			  $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
			  $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
	}
	$client  = @$_SERVER['HTTP_CLIENT_IP'];
	$forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
	$remote  = $_SERVER['REMOTE_ADDR'];
	if(filter_var($client, FILTER_VALIDATE_IP))
	{
		$ip = $client;
	}
	elseif(filter_var($forward, FILTER_VALIDATE_IP))
	{
		$ip = $forward;
	}
	else
	{
		$ip = $remote;
	}
	return $ip;
}

date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
?>