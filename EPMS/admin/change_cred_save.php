<?
ini_set("display_errors","0");
require_once("../shared/shared_files.php");
extract($_POST);
$hid_pass=base64_decode($hid_epass);

if($change_type=='')			{	echo "<font color='red'>Error: Please Select Change Type...!</font>";exit();}

if($change_type=='U' or $change_type=='UP')
{
	if($uname=='')				{ 	echo "<font color='red'>Error: Enter Old User Name...!</font>"; exit();}
	if($hid_uname!=$uname)		{	echo "<font color='red'>Error: Old User Name Is Wrong...!</font>"; exit();}
	if($new_uname=='')			{ 	echo "<font color='red'>Error: Enter New User Name...!</font>"; exit(); 					}
	if($uname==$new_uname)		{	echo "<font color='red'>Error: New & Old User Name Should Not Be Same...!</font>";exit();	}
	else
	{
		$sql_uname="update CtLogin set uname='$new_uname',last_modify='$end_time' where login_id='$hid_logid' limit 1";
		$res_uname=fexecute($sql_uname);
	}
}

if($change_type=='P' or $change_type=='UP')
{
	if($opassword=='')			{	echo "<font color='red'>Error: Enter Old Password...!</font>";exit();						}
	if($opassword!=$hid_pass)	{	echo "<font color='red'>Error: Old Password Is Wrong...!</font>";exit();					}
	if($password=='')			{	echo "<font color='red'>Error: Enter New Password...!</font>";exit();						}
	if($cpassword=='')			{	echo "<font color='red'>Error: Confirm New Password...!</font>";exit();						}
	if($opassword==$password)	{	echo "<font color='red'>Error: New & Old Password Should Not Be Same...!</font>";exit();	}
	if($cpassword!=$password)	{	echo "<font color='red'>Error: Passowrd & Confirm Should Be Same...!</font>";exit();		}
	else
	{
		date_default_timezone_set('Asia/Kolkata');
		$end_time=date('Y-m-d h:i:sa');
		$enc_new_pass=base64_encode($password);
		$sql_pass="update CtLogin set upass='$enc_new_pass',last_modify='$end_time' where login_id='$hid_logid' limit 1";
		$res_pass=fexecute($sql_pass);
	}
}

if($res_uname and !$res_pass and $change_type=='U')		{echo "Success1";exit();}
elseif(!$res_uname and $res_pass and $change_type=='P')	{echo "Success2";exit();}
elseif($res_uname and $res_pass and $change_type=='UP')	{echo "Success3";exit();}
else{echo "<font color='green'>Fail</font>";exit();}
?>