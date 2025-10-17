<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
date_default_timezone_set('Asia/Kolkata');
$m_mode=$_REQUEST['mode'];
$TeacherId=$_REQUEST['TeacherId'];
$TotalDocId=$_POST['TotalDocId'];
$TotalDocCode=$_POST['TotalDocCode'];
$tid=$_REQUEST['TId'];

if($TeacherId=='')
{
	$a=$TeacherId=$_SESSION['TeacherId'];
	$b=$TId=$_SESSION['TId'];
}

/* echo "[";
foreach ($_POST as $key => $value)
	echo "'".htmlspecialchars($key)."', ";
echo "]";
die(); */

if($m_mode='edit'){
	$path="../TeacherDoc/".$TeacherId;
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
	
	foreach($TotalDocId as $key => $value)
	{
		if($value!="Blank")
		{
			if($_FILES[$value]['name']!="")
			{
				$document=$_FILES[$value]['name'];
				$ext=pathinfo($document, PATHINFO_EXTENSION);
				if($ext!='')
				{
					$cur_timestamp=date("Y-m-d H:i:s");
					$Timestamp=strtotime($cur_timestamp);
					$FileName=$TotalDocCode[$key]."_".$TeacherId."_".$Timestamp.".".$ext;
				}
				else
				{
					$FileName='';
				}
				$FileName_Final="../TeacherDoc/".$TeacherId."/".$FileName;
				move_uploaded_file($_FILES[$value]['tmp_name'], $FileName_Final);
			}
		}
	}
	if(!$_SESSION['TeacherId'])
	{
		alert_sucess("teacher_profile.php?mode=edit&TId=$tid&TeacherId=$TeacherId","Profile Updated Successfully...!");
	}
	else
	{
		alert_sucess("teacher_profile.php","Profile Updated Successfully...!");
	}
}
?>