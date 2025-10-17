<?php
session_start();
require_once("./shared/config.php");
require_once("./shared/funclib/func_alert.php");
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/table_config.php");
$RgNo=$_SESSION['RgNo'];
$FormNo=$_SESSION['FormNo'];
$uniq_id=$_SESSION['uniq_id'];

//code to upload DOB Certificate
$filetemp=$_FILES['dob_cert']['tmp_name'];
$filename=$_FILES['dob_cert']['name'];
$filetype=$_FILES['dob_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$dob_file=$uniq_id."_dob.".$ext;
}
else
{
	$dob_file=$dob_file;
}
rename($filename,$dob_file);
$target_path="./uploads/dob_certificate/".$dob_file;
move_uploaded_file($filetemp, $target_path);

//code to upload Caste Certificate
$filetemp=$_FILES['cast_cert']['tmp_name'];
$filename=$_FILES['cast_cert']['name'];
$filetype=$_FILES['cast_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$cast_cert_file=$uniq_id."_cast_cert.".$ext;
}
else
{
	$cast_cert_file=$cast_cert_file;
}

rename($filename,$cast_cert_file);
$target_path="./uploads/caste_certificate/".$cast_cert_file;
move_uploaded_file($filetemp, $target_path);

//code to upload Caste Validity Certificate
$filetemp=$_FILES['cvalid_cert']['tmp_name'];
$filename=$_FILES['cvalid_cert']['name'];
$filetype=$_FILES['cvalid_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$cast_valid_file=$uniq_id."_cast_valid.".$ext;
}
else
{
	$cast_valid_file=$cast_valid_file;
}

rename($filename,$cast_valid_file);
$target_path="./uploads/caste_validity/".$cast_valid_file;
move_uploaded_file($filetemp, $target_path);

//code to upload Non-Creamy Layer Certificate
$filetemp=$_FILES['noncre_cert']['tmp_name'];
$filename=$_FILES['noncre_cert']['name'];
$filetype=$_FILES['noncre_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$non_creamy_file=$uniq_id."_non_creamy.".$ext;
}
else
{
	$non_creamy_file=$non_creamy_file;
}
rename($filename,$non_creamy_file);
$target_path="./uploads/non_creamy_layer/".$non_creamy_file;
move_uploaded_file($filetemp, $target_path);

//code to upload ssc certificate
$filetemp=$_FILES['ssc_cert']['tmp_name'];
$filename=$_FILES['ssc_cert']['name'];
$filetype=$_FILES['ssc_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$ssc_file=$uniq_id."_ssc.".$ext;
}
else
{
	$ssc_file=$ssc_file;
}
rename($filename,$ssc_file);
$target_path="./uploads/ssc_certificate/".$ssc_file;
move_uploaded_file($filetemp, $target_path);

//code to upload hsc certificate
$filetemp=$_FILES['hsc_cert']['tmp_name'];
$filename=$_FILES['hsc_cert']['name'];
$filetype=$_FILES['hsc_cert']['type'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
if($ext!='')
{
	$hsc_file=$uniq_id."_hsc.".$ext;
}
else
{
	$hsc_file=$hsc_file;
}
rename($filename,$hsc_file);
$target_path="./uploads/hsc_certificate/".$hsc_file;
move_uploaded_file($filetemp, $target_path);

 $sql="Insert into doc_upload (FormNo,dob_cert,cast_cert,cast_validity_cert,non_creamy_cert,ssc_cert,hsc_cert,uniq_id) 
values ('$FormNo','$dob_file','$cast_cert_file','$cast_valid_file','$non_creamy_file','$ssc_file','$hsc_file','$uniq_id')"; //die();
$res_upload=fexecute($sql);

 $update="Update " . TABLE_ICRREGN . " SET stage4='yes',app_date='$app_date' where uniq_id='$uniq_id' and FormNo='$FormNo'";
$res=fexecute($update);

//die();
if($res_upload and $res){
	alert_sucess("Registration.php?mode=$m_mode&stage=tabs4", "Document Upload Done Successfully...!!");
}
else{
	alert_fail("stu_doc_upload.php","Documents Are Not Uploaded. Try Again...!!");
}

mysqli_close($conn); ?>