<?
ini_set("display_errors","0");
session_start();
echo $CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
echo $login_id=$_SESSION['login_id'];
echo "hii";
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?>