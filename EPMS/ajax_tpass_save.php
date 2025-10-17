<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
$email=$_REQUEST['email'];
$pswd=$_POST['npass'];
$pawd_e=base64_encode($pswd);
date_default_timezone_set('Asia/Kolkata');
$last_updated=date('Y-m-d h:i:s');

$sql="insert into CtLogin (uname,upass,last_modify,upass_d,role_id) values ('$email','$pawd_e','$last_updated','$pswd','R5')";
$res=fexecute($sql);

if($res){
	alert_sucess("index.php"," Successfully...!!");
}
else{
	alert_fail("index.php","Unable To ...!!");
	exit;
}?>