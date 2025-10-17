<?
require_once("../shared/shared_files.php");
function randomPassword()
{
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}
extract($_POST);
$StuId=$_REQUEST['StuId'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
// $SqlTH="select RgNo,AfId,EmId from ".TABLE_THESIS." where StuId='$StuId'";
// $ResTH=fexecute($SqlTH);
// $DataTH=farray_fetch($ResTH);
// extract($DataTH);

if($_REQUEST['spcl_value']=='Div_response')
{
	?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("THAssignGuideSave.php","#AssignGuide","#StuStatus","",".body_overlay","SaveStuDetails");');
	</script><?
	 exit();
}
elseif($_REQUEST['spcl_value']=='SaveStuDetails')
{
	// $App_Stat=get_val("select App_Stat from ".TABLE_GUIDE_DETAILS." where `ThesisId`='$StuId' and EntryStat='1'","App_Stat");
	// if($App_Stat=="N")
	// {
	// 	if($doc!=='')
		{
			$TcFilePath="../uploads/NOC".$StuId;

					if(!file_exists($TcFilePath))
					{
						mkdir($TcFilePath,0777,true);
					}

				   $DocTcCertFile=$_FILES['doc']['name'];
					if($DocTcCertFile!="")
					{
						$ext=pathinfo($DocTcCertFile, PATHINFO_EXTENSION);
						if($ext!='')
						{
							$FileName=$StuId."_".$DocTcCertFile;
						    $FileName_Path=$TcFilePath."/".$FileName;
							move_uploaded_file($_FILES['doc']['tmp_name'], $FileName_Path);
						}
						else
						{
							$FileName='';
						}
						$StuFileName=$FileName;
					}
					else
					{
						 new_alert('fa fa-warning', 'WARNING', 'Please Upload Document..!', 'Red', 'close','','','','doc');
						exit();
					}
		}
	// }
	
	$ValidArray=['sel_guide'];
   
   foreach($ValidArray as $HtmlEle)
    {
		$HtmlEle;
        if($$HtmlEle=='')
        {	
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle); exit();
        }
	}
	
	$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$sel_guide' limit 1","TeacherId");
	$chk_dupli=get_val("select count(*) as cnt from ".TABLE_GUIDE_DETAILS." where ThesisId='$StuId' and App_Stat='N' ","cnt");
	if($chk_dupli=='1')
	{
		$sqlupd="UPDATE `".TABLE_THESIS."` SET  `TId`='$sel_guide',`TeacherId`='$TeacherId', `Topic`='$Topic' WHERE `StuId`='$StuId' ";
		$ressqlupd=fexecute($sqlupd);
		
		$SqlTH="select * from ".TABLE_THESIS." where StuId='$StuId'";
		$ResTH=fexecute($SqlTH);
		$DataTH=farray_fetch($ResTH);
		extract($DataTH);

		$update_entry_status="Update ".TABLE_GUIDE_DETAILS." set EntryStat='0' where ThesisId='$StuId' and RgNo='$RgNo' and AfId='$AfId' and EmId='$EmId'";
		$res_update_entry_status=fexecute($update_entry_status); 	
		
		$sqlins="INSERT INTO ".TABLE_GUIDE_DETAILS." (`ThesisId`, `TId`, `TeacherId`, `RgNo`, `AfId`, `EfId`, `EmId`, `GuideNOCDocId`,`EntryTime`) VALUES ('$StuId','$sel_guide','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$StuFileName','$date')";
		$ressqlins=fexecute($sqlins);

		
		$GetLoginId=get_val("Select LoginId from TeacherProfile where TId='$sel_guide' and TeacherId='$TeacherId' limit 1","LoginId");
		if($GetLoginId=="")
		{
			$ftchr_mob=get_val("select Mobile from TeacherProfile where TId='$sel_guide' limit 1","Mobile");	
			$pass=randomPassword();
			if(PARAM_CONFIG_MODE=="MGM")
			{
				$enc_pass=PasswordEncryption($pass,PWDKEY);
			}
			else{
				$enc_pass=base64_encode($pass);
			}
			//$enc_pass=base64_encode($pass);
			$end_time=date('Y-m-d h:i:sa');
			$uname="T".$ftchr_mob;
			$Sqllogin="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`,  `role_id`) VALUES ('','$uname','$enc_pass','$end_time','','TH1')";
			$ResSqllogin=fexecute($Sqllogin);

			$GetLoginIds=get_val("select login_id from CtLogin where uname='$uname' and upass='$enc_pass' limit 1","login_id");
			$UpdateLogId="update TeacherProfile set LoginId='$GetLoginIds' where TeacherId='$TeacherId' limit 1";
			$res_update=fexecute($UpdateLogId);

			$ftchr_email=get_val("SELECT EmailId from TeacherProfile  where TId='$sel_guide'","EmailId");
			$RecipientEmail=$ftchr_email;
			$SenderEmail=EMAIL_USERNAME;
			$SenderName=EMAIL_SENDER;
			$Subject="Login Details";
			$Message=
			"Dear user,

				Greetings from ". UNIVERSITY_TITLE .".
				Your login id for Guide login is: ". $uname ." and password is: ". $pass .".

				<br>
				University has been assigned you as Guide.
				<br>
				From,
				". EMAIL_SENDER .".";
			//Function To Send Email...
			EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName); 
		}
		else
		{
			$ftchr_email=get_val("SELECT EmailId from TeacherProfile  where TId='$sel_guide'","EmailId");
			$RecipientEmail=$ftchr_email;
			$SenderEmail=EMAIL_USERNAME;
			$SenderName=EMAIL_SENDER;
			$Subject="Login Details";
			$Message=
			"Dear user,
				University has been assigned you as Guide.
				<br>
				From,
				". EMAIL_SENDER .".";
			//Function To Send Email...
			EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName); 
		}
	}
	else
	{
		$sqlupd="UPDATE `".TABLE_THESIS."` SET `TeacherId`='$sel_guide',`Topic`='$Topic' WHERE `StuId`='$StuId' ";
		$ressqlupd=fexecute($sqlupd);
			
		$update_entry_status="Update ".TABLE_GUIDE_DETAILS." set EntryStat='0' where ThesisId='$StuId' and RgNo='$RgNo' and AfId='$AfId' and EmId='$EmId'";
		$res_update_entry_status=fexecute($update_entry_status); 	
		
		$sqlins="INSERT INTO `".TABLE_GUIDE_DETAILS."` ( `ThesisId`,`TId`,`TeacherId`, `RgNo`,`AfId`, `EfId`, `EmId`,`GuideNOCDocId`,`EntryTime`) VALUES ('$StuId','$sel_guide','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$StuFileName','$date')";
		$ressqlins=fexecute($sqlins); 	
	}
	
	
	$SuccessMessages="Guide Updated Successfully...!";
	$SuccessMessage="Guide Assigned Successfully...!";
	$FailureMessage="Unable To Assign Guide...!";
    $url="THChangeAssGuide.php?A=".base64_encode($StuId);
    
	if($chk_dupli > 0)
	{
        
		new_alert('fa fa-check', 'Success', $SuccessMessages, 'Green', 'close',$url,'','','');
        exit();
	}
	if($ressqlupd && $ressqlins )
	{
		
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$url,'','','');
        exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close', $url,'','','');
			exit();
	}
}
?>