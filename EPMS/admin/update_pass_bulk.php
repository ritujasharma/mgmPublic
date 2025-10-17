<?php

require_once("../shared/config.php"); 
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_security.php");
require_once("../shared/table_config.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/CustomFunctions.php");

 echo $NewEncPwd=PasswordEncryption('Faculty',PWDKEY); echo "<br>";
 echo $NewPwd=PasswordDecryption('+oltrqOQ378ZYtRXkZjaFB00TNaYhZvsMpV8EQeQ8YM=',PWDKEY);
die();
$Query="select * from CtLogin join icrregnforms on CtLogin.uname=icrregnforms.EMail ";
$result = fexecute($Query);
while($row = farray_fetch($result))
{
    extract($row);
    echo $upd="update icrregnforms set password='$upass' where EMail='$uname' limit 1";// , upass_d='$NewPwd'
    $Resupd = fexecute($upd);
}
    
die();
echo $NewPwd=PasswordDecryption('q6HDFSNf6PnMXpPVewPcQq0YlMkb3XJ9idhSiXzZj3I=',PWDKEY);


die();
$sql="SELECT * FROM `CtLogin` where stat='0' limit 1";
$result = fexecute($sql);
while($row = farray_fetch($result))
{
    extract($row);
    $OldPwd=base64_decode($upass);
   // $NewEncPwd=PasswordEncryption($OldPwd,'yuvi#7291');
    //$OldPwd=PasswordDecryption($upass,'yuvi#7291');

    $NewEncPwd=PasswordEncryption($OldPwd,PWDKEY);
   echo $NewPwd=PasswordDecryption($NewEncPwd,PWDKEY);
   echo $upd="update CtLogin set upass='$NewEncPwd',stat='1' where login_id='$login_id' limit 1";// , upass_d='$NewPwd'
   $Resupd = fexecute($upd);
    echo "<br>";
}
die();
function uuiddddd()
{
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

echo uuiddddd();


	$charid = strtoupper(md5(uniqid(rand(), true)));
	$hyphen = chr(45);// "-"
	$uuid = chr(123)// "{"
	.substr($charid, 0, 8).$hyphen
	.substr($charid, 8, 4).$hyphen
	.substr($charid,12, 4).$hyphen
	.substr($charid,16, 4).$hyphen
	.substr($charid,20,12)
		.chr(125);// "}"



echo "<br><br>".uniqid();
echo "<br><br>".$charid;
exit;


$AppTranID = mt_rand(111111111,999999999);
$AppTranIDDup = '234234234';
$HC = '234234234';
while (true){
    if ($AppTranIDDup == $HC) 
    {
        $AppTranIDDup = mt_rand(111111111,999999999);
    }
    else {
        break;
    }
}

echo "<br><br>Mt_rand -- >".$AppTranID;
echo "<br><br>Dup -- > ".$AppTranIDDup;
?>