<?php
require_once('../shared/config.php');
require_once('../shared/table_config.php');
require_once('../shared/funclib/func_fetch.php');
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_chklogs.php");
check_board_logged();

 function encryptData1($value,$enc_dest,$key){
	$text = $value;
	$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
	$iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
	$crypttext = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $key, $text, MCRYPT_MODE_ECB, $iv);
	$fp = fopen($enc_dest, 'a+') or die("Could not open file for writing.");
	chmod($enc_dest,0777);
	fwrite($fp, $crypttext) or die("Could not write to file.");
	fclose($fp);
	return $crypttext;
} 

 function encryptData($value,$enc_dest,$key,$dest){
	$text = $value;
	$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
	$iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
	$crypttext = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $key, $text, MCRYPT_MODE_ECB, $iv);
	$fp = fopen($enc_dest, 'wb') or die("Could not open file for writing.");
	fwrite($fp, $crypttext) or die("Could not write to file.");
	fclose($fp);
	return $crypttext;
	//unlink($dest);
} 

$mode=$_REQUEST['mode']; 
$m_id=$_REQUEST['m_id'];
$session=$_REQUEST['session'];
$faculty=$_REQUEST['faculty'];
$courses=$_REQUEST['courses'];
$browse=$_REQUEST['browse']; 
$branch=$_REQUEST['branch'];
$semester=$_REQUEST['semester'];
$head=$_REQUEST['heads'];
$paper=$_REQUEST['paper'];
$semester=get_val("select EmCode from ".TABLE_EXAMS." where EmId='$semester' limit 1","EmCode");
$live_date=$_REQUEST['live_date'];
$start_time=$_REQUEST['start_time'];
$end_time=$_REQUEST['end_time']; 
$key_salt=$password=$_REQUEST['password'];
$conf_pass=$_REQUEST['conf_pass'];
$subject=$_REQUEST['subject'];

date_default_timezone_set('Asia/Kolkata');
$date = date('Y/m/d H:i:s'); 
$photo_img=$_FILES['browse']['name']; 
$key = 'dinu#7291';
$encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $password, MCRYPT_MODE_CBC, md5(md5($key))));
$password = $encrypted;

	
if($mode=="edit")
{ 
	$m_id=$_REQUEST['m_id']; 
	$session=$_REQUEST['session'];
	$faculty=$_REQUEST['faculty'];
	$courses=$_REQUEST['courses'];
	$browse=$_REQUEST['browse']; 
	$branch=$_REQUEST['branch'];
	$semester=$_REQUEST['semester'];
	$paper=$_REQUEST['paper'];
	$head=$_REQUEST['head'];
	$semester=get_val("select EmCode from ".TABLE_EXAMS." where EmId='$semester' limit 1","EmCode");
	$live_date=$_REQUEST['live_date'];
	$start_time=$_REQUEST['start_time'];
	$end_time=$_REQUEST['end_time']; 
	$password=$_REQUEST['password'];
	$conf_pass=$_REQUEST['conf_pass'];
	$subject=$_REQUEST['subject'];
	
	$update_detail="UPDATE ". TABLE_MODULE1 ." SET `live_time_till`='$end_time',`last_update`='$date' WHERE m_id='$m_id' limit 1";
	$res_update=fexecute($update_detail);
	if($res_update)
	{ 
		header('location:send_mail_new.php?id='.$m_id);
		//alert_sucess("upload_q_paper.php","Question Paper Details Updated Successfully...!");
	}else
	{
		alert_fail("upload_q_paper_new.php","Please Try Again...!");
		
	}
}
else
{
	$check_duplicate=get_val("select m_id from ".TABLE_MODULE1 ." where session='$session' and faculty='$faculty' and courses='$courses' and branch='$branch' and semester='$semester' and subject='$subject'and paper='$paper' and head='$head' limit 1","m_id");
	if($check_duplicate!='')
	{
		alert_fail("upload_q_paper_new.php","Trying To Upload Duplicate Entry...!");
		exit();
	}
		
	$m_photo_img_path = "../upload/".$photo_img; 
	$ext = pathinfo($m_photo_img_path, PATHINFO_EXTENSION);
	if($ext!='')
	{
		$m_photo_img_name=$session.$faculty.$courses.$branch.$subject.$head."_P".".".$ext;
	}
	else
	{
		$m_photo_img_name=$photo_img;
	}
	$m_photo_imgfile1="../upload/".$m_photo_img_name;   
	//rename($m_photo_img_path,$m_photo_imgfile1);
	move_uploaded_file($_FILES['browse']['tmp_name'], $m_photo_imgfile1);
	chmod($m_photo_imgfile1,0777); 

	$filename = $m_photo_imgfile1;
	$enc_file=$session."-".$faculty."-".$courses."-".$branch."-".$semester."-".$subject."-".$head."-enc";
	$enc_dest="../upload/".$enc_file.".pdf";
	$handle = fopen($m_photo_imgfile1, "rb");
	$contents = fread($handle, filesize($m_photo_imgfile1));
	fclose($handle);
	$EncryptedData=encryptData($contents,$enc_dest,$key_salt,$m_photo_imgfile1);
	if($EncryptedData)
	{
		//unlink($m_photo_imgfile1);

		if($check_duplicate=='')
		{
			$sql="INSERT INTO ". TABLE_MODULE1 ."(`session`, `faculty`, `courses`, `branch`, `semester`, `browse_file`, `live_date`, `live_time_from`, `password`,`live_time_till`,`last_update`,`subject`,`paper`,`head`) VALUES ('$session','$faculty','$courses','$branch','$semester','$enc_dest','$live_date','$start_time','$password','$end_time','$date','$subject','$paper','$head')"; 
			$res=fexecute($sql);
			if($res)
			{
				alert_sucess("upload_q_paper_new.php","Question Paper Uploaded Successfully...!");
			}
			else
			{
				alert_fail("upload_q_paper_new.php","Question Paper Upload Failed...!");
			}
		}
	}
	
}
	mysqli_close($conn);
?>
  
  
  
  

