<?php

ob_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
ini_set("display_errors", "0");
session_start();

// Mamta
$PrivateKeyPreFix = "S@M#B-";
$PrivateKeyPostFix = "-Exx@n";

// for DMIMS db is EDPS_DMIMS
// for MGM dn is EDPS_MGM_live
//session_regenerate_id();
$login_id = $_SESSION['login_id'];
$mysql_hostname = "p:localhost";
if ($LocalBulkQryUpdate == 1) {
	// For bulk insert/update query  Mamta
	$mysql_database = $mysql_database;
} elseif ($ip_address == '192.168.1.115') {
	$mysql_database = "EDPS_RegToConv";
	define('PARAM_CONFIG_MODE', 'BATU');
} elseif ($ip_address == '192.168.1.82') 
{
	// $mysql_database = "DMIMS_EPMS_Live";
	// define('PARAM_CONFIG_MODE', 'DMIMS');
	$mysql_database = "MGM";
	define('PARAM_CONFIG_MODE', 'MGM');
}
 elseif ($ip_address == '192.168.1.142') 
{
	$mysql_database = "DMIMS_EPMS_Live";
	define('PARAM_CONFIG_MODE', 'DMIMS');
//$mysql_database = "EPMS_MGM";
//define('PARAM_CONFIG_MODE', 'MGM');
}
elseif ($ip_address == '192.168.1.50')
{
	$mysql_database = "DMIMS_EPMS";
	define('PARAM_CONFIG_MODE', 'DMIMS');
	/* $mysql_database = "EDPS_MGM_live2";
	define('PARAM_CONFIG_MODE', 'MGM'); */
} elseif ($ip_address == '192.168.1.93') {
	$mysql_database = "DMIMS_EPMS";
	define('PARAM_CONFIG_MODE', 'DMIMS');
} elseif ($ip_address == '192.168.1.152') {
	$mysql_database = "EDPS_RegToConv";
	define('PARAM_CONFIG_MODE', 'BATU');
} elseif ($ip_address == '192.168.1.150') {
	$mysql_database = "EDPS_MUHS_Live2";
	define('PARAM_CONFIG_MODE', 'MUHS');
} elseif ($ip_address == '192.168.1.114') {
	$mysql_database = "EDPS_BATU";
	define('PARAM_CONFIG_MODE', 'BATU');
} elseif ($ip_address == '192.168.1.149') {
	$mysql_database = "EDPS_MUHS_Live2";
	define('PARAM_CONFIG_MODE', 'MUHS');
} elseif ($ip_address == '192.168.1.139') {
	$mysql_database = "EDPS_MUHS_Live";
	define('PARAM_CONFIG_MODE', 'MUHS');
} elseif ($ip_address == '192.168.1.85') {
	// $mysql_database = "muhs_211223";
	// define('PARAM_CONFIG_MODE', 'MUHS');
	$mysql_database = "muhs_live_new";
	define('PARAM_CONFIG_MODE', 'MUHS');
} elseif ($ip_address == '192.168.1.122') {
	$mysql_database = "EDPS_RegToConv";
	define('PARAM_CONFIG_MODE', 'HBSU');
} elseif ($ip_address == '192.168.1.89') {
	$mysql_database = "MGM"; //EPMS_MGM_Live
	define('PARAM_CONFIG_MODE', 'MGM');
	// define('PARAM_CONFIG_MODE', 'MGM');
} elseif ($ip_address == '192.168.1.191') {
	$mysql_database = "EDPS_MUHS";
	define('PARAM_CONFIG_MODE', 'MUHS');
} elseif ($ip_address == '192.168.1.250') {
	$mysql_database = "EDPS_RegToConv";
	define('PARAM_CONFIG_MODE', 'BATU');
} elseif ($ip_address == '192.168.1.215') {
	$mysql_database = "edps_mgm_live";
	define('PARAM_CONFIG_MODE', 'MGM');
} else {
	// $mysql_database="EDPS_BATU";
	// define('PARAM_CONFIG_MODE','BATU');
	// $mysql_database = "EDPS_MUHS_Live2";
	// define('PARAM_CONFIG_MODE', 'MUHS');
	// $mysql_database = "muhs_live_new";
	// define('PARAM_CONFIG_MODE', 'KIMS_KARAD');
	$mysql_database = "mgm_13_10_2025";
	define('PARAM_CONFIG_MODE', 'MGM');
}
//echo PARAM_CONFIG_MODE;
$mysql_user 	= "root";
$mysql_password = "";
$conn 			= new mysqli($mysql_hostname, $mysql_user, $mysql_password, $mysql_database) or die("Oops connect went wrong");
date_default_timezone_set('Asia/Kolkata');
$CurrentTime 	= date('Y-m-d h:i:s');

if($is_call_api != 1)
{
	if ($XLMode != "True") 
	{
		if ($JqueryInclude != '1') 
		{
			if (basename($_SERVER["PHP_SELF"]) != 'index.php') 
			{
				?>
				<!-- <script src="../js/jquery.min.js"></script> commented for muhs module -->
				<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
				<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
				<?php
			}
		}
		?>
		<script type="text/javascript">
			window.onload = function() 
			{
				window.location.href += "#";
				setTimeout("changeHashAgain()", "50");
			}
			function changeHashAgain() 
			{
				window.location.href += "1";
			}
	
			var storedHash = window.location.hash;
			window.setInterval(function() 
			{
				if (window.location.hash != storedHash) 
				{
					window.location.hash = storedHash;
				}
			}, 50);
		</script>
		<?
	}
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
	if (filter_var($client, FILTER_VALIDATE_IP)) {
		$ip = $client;
	} elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
		$ip = $forward;
	} else {
		$ip = $remote;
	}
	return $ip;
}

function GetMacAddress()
{
	$MAC = exec('getmac');
	return $MAC = strtok($MAC, ' ');
}

date_default_timezone_set('Asia/Kolkata');
$CurrentTime = date('Y-m-d h:i:sa');
$CurrentDate = date('Y-m-d');
?>