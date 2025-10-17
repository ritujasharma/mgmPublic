<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=='SavePhotoDetails')
{
    if($StuUniqId!='')
	{
		$path="../uploads/".$StuUniqId;
		if(!file_exists($path))
		{
			mkdir($path,0777);
		}

		if (PARAM_CONFIG_MODE=="GU" OR PARAM_CONFIG_MODE=="PAHSU" OR PARAM_CONFIG_MODE=="SRTMU") 
		{
			$DocProfile=$StuProfFile;
			$DocSign=$StuSignFile;
		}
		else
		{
			$DocProfile=$_FILES['StuProfFile']['name'];
			$DocSign=$_FILES['StuSignFile']['name'];
		}
		
		if(empty($DocProfile) and !empty($HidStuProfFile))
		{
			$StuProfFile=$HidStuProfFile;
		}
		else 
		{
			if (PARAM_CONFIG_MODE!="GU"  AND PARAM_CONFIG_MODE!="PAHSU"  AND PARAM_CONFIG_MODE!="SRTMU") 
			{
				$allowed_image_extension = array("png","jpg","jpeg","PNG","JPG","JPEG");
				$ArrAllowedFile = array("image/png","image/jpg","image/jpeg","image/PNG","image/JPG","image/JPEG");

				$SizeDesc="100 KB";
				$SizeValu="100000";

				if(PARAM_CONFIG_MODE=='SUK')
				{
					$SizeDesc="100 KB";
					$SizeValu="100000";
					unset($allowed_image_extension);
					$allowed_image_extension = array(
						"jpeg",
						"jpg",
						"JPEG",
						"JPG"
					);
					$ArrAllowedFile = array("image/jpg","image/jpeg","image/PNG","image/JPEG");
				}
				
				$AlertAllowedImages=implode(',', $allowed_image_extension);

				/** ****** Check MIME ****** **/
				$DocProfileTempPath = $_FILES['StuProfFile']['tmp_name'];
				$DocSignTempPath = $_FILES['StuSignFile']['tmp_name'];
				
				$MimeTypeProfile = ChkFileExt($DocProfileTempPath,$ArrAllowedFile);
				$MimeTypeSign = ChkFileExt($DocSignTempPath,$ArrAllowedFile);
				if ($MimeTypeProfile != '1' AND $MimeTypeSign != '1') 
				{
					new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AlertAllowedImages.' File Formats Are Allowed...!', 'Red', 'close','','','','');
					exit();
				}
				/** ****** Check MIME ****** **/


				$file_extension = pathinfo($_FILES["StuProfFile"]["name"], PATHINFO_EXTENSION);
				$file_extensionSign = pathinfo($_FILES["StuProfFile"]["name"], PATHINFO_EXTENSION);
				if (! in_array($file_extension, $allowed_image_extension) or ! in_array($file_extensionSign, $allowed_image_extension) ) 
				{
					new_alert('fa fa-warning', 'WARNING', 'Upload Valid Images. Only '.$AlertAllowedImages.' File Formats Are Allowed....!', 'Red', 'close','','','','');
					exit();
				}
				else if (($_FILES["StuProfFile"]["size"] > $SizeValu) or ($_FILES["StuSignFile"]["size"] > $SizeValu)) 
				{
					new_alert('fa fa-warning', 'WARNING', 'Please Upload File Size Less Than '.$SizeDesc.'...!', 'Red', 'close','','','','');
					exit();
				}
			}

			if($DocProfile!="")
			{
				$ext=pathinfo($DocProfile, PATHINFO_EXTENSION);

				if($ext!='')
				{
					$FileName="PROF_".$StuUniqId.".".$ext;
				}
				else
				{
					$FileName='';
				}

				$FileName_Final="../uploads/".$StuUniqId."/".$FileName;
				if (PARAM_CONFIG_MODE=="GU"  OR PARAM_CONFIG_MODE=="PAHSU"  OR PARAM_CONFIG_MODE=="SRTMU") 
				{
					if(copy("../uploads/CropImg/".$DocProfile, $FileName_Final))
					{
						unlink("../uploads/CropImg/".$DocProfile);
					}
				}
				else
				{
					move_uploaded_file($_FILES['StuProfFile']['tmp_name'], $FileName_Final);
				}
				$StuProfFile=$FileName;
			}
			else
			{
				$StuProfFile=get_val("SELECT StuProfFile FROM TabStuProfSign WHERE `StuProfId`='$StuProfId' and StuId='$HidStuId'  LIMIT 1","StuProfFile");
				if($StuProfFile=="")
				{
					new_alert('fa fa-warning', 'WARNING', 'Please Upload Profile Picture...!', 'Red', 'close','','','','StuProfFile');
					exit();
				}
			}
		}
		
		if(empty($DocSign) and !empty($HidStuSignFile))
		{
			$StuSignFile=$HidStuSignFile;
		}
		else 
		{
			if($DocSign!="")
			{
				$ext=pathinfo($DocSign, PATHINFO_EXTENSION);

				if($ext!='')
				{
					$FileName1="SIGN_".$StuUniqId.".".$ext;
				}
				else
				{
					$FileName1='';
				}

				$FileName_Final1="../uploads/".$StuUniqId."/".$FileName1;
				if (PARAM_CONFIG_MODE=="GU"  OR PARAM_CONFIG_MODE=="PAHSU"  OR PARAM_CONFIG_MODE=="SRTMU") 
				{
					if(copy("../uploads/CropSign/".$DocSign, $FileName_Final1))
					{
						unlink("../uploads/CropSign/".$DocSign);
					}
				}
				else
				{
					move_uploaded_file($_FILES['StuSignFile']['tmp_name'], $FileName_Final1);
				}
				$StuSignFile=$FileName1;
			}
			else
			{
				$StuSignFile=get_val("SELECT StuSignFile FROM TabStuProfSign WHERE `StuProfId`='$StuProfId' and StuId='$HidStuId' LIMIT 1","StuSignFile");
				if($StuSignFile=="")
				{
					new_alert('fa fa-warning', 'WARNING', 'Please Upload Signature Picture...!', 'Red', 'close','','','','StuSignFile');
					exit();
				}
			}
		}

		if($StuProfId=='')
		{
			$SqlPhotoDetails="INSERT INTO `TabStuProfSign` (`StuUniqId`, `StuRgNo`, `StuProfFile`, `StuSignFile`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId', '$StuRgNo', '$StuProfFile', '$StuSignFile', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$HidStuId')";
			$ResPhotoDetails=fexecute($SqlPhotoDetails);
			$LastInsId=$conn->insert_id;
			?><script>$("#StuProfId").val("<? echo $LastInsId; ?>"); $('.NextPhotoTab').show();</script><?
			$SuccessMessage="Student Profile / Signature Photo Uploaded Successfully...!";
			$FailureMessage="Unable To Upload Student Profile / Signature Photo...!";
		}
		else
		{
			$SqlPhotoDetails="UPDATE `TabStuProfSign` SET `StuProfFile`='$StuProfFile', `StuSignFile`='$StuSignFile', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryStat`='E', `EntryBy`='$login_id', `EntryTime`='$CurrentTime' WHERE `StuProfId`='$StuProfId' LIMIT 1";
			$ResPhotoDetails=fexecute($SqlPhotoDetails);
			$SuccessMessage="Student Profile / Signature Photo Uploaded Successfully...!";
			$FailureMessage="Unable To Upload Student Profile / Signature Photo...!";
		}

		if($ResPhotoDetails)
		{
			if($SpclId==1)
			{
				?><script>
					ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabPhotoDets; ?>');
				</script><?
			}
			new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
			exit();
		}
	}
	else
    {
        new_alert('fa fa-warning', 'Warning', 'OOPS! Something Went Wrong...!', 'Red', 'close','','','','');
        exit();
    }
}
?>