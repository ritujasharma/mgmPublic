<?
require_once("../shared/shared_files.php");
extract($_POST);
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
$StuId=$_REQUEST['StuId'];
$CheckTeacher=base64_decode($_REQUEST['CheckTeacher']);
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
$SqlTH="select * from ".TABLE_THESIS." where StuId='$StuId'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);

$TeacherId=$teachers;
if(empty($TeacherId))
{
	$TeacherId=array('');
}
if(!empty($sel_ineval))
{
	array_push($TeacherId,$sel_ineval);
}


if($_REQUEST['spcl_value']=='SaveStuDetails')
{
	$count=get_val("select count(*) as cnt from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' ","cnt");
	
	if($count=='0')
	{
		$ValidArray=['sel_ineval','teachers'];
		foreach($ValidArray as $HtmlEle)
		{
			if($$HtmlEle=='')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				exit();
			}
		}
	}

    //for university to assign for first time evaluator//
    if($CheckTeacher=='')
	{
		$teachercount=count($teachers);
		$ExternalCnt=get_val("select count(*) as excnt from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' and TechType='E'","excnt");
		if($teachercount > 2)
		{
			new_alert('fa fa-warning', 'Warning', 'Cannot Assign More Than Two Evaluator Of External...!', 'Red', 'close','','','','');
			exit();
		}
		if($ExternalCnt=='0')
		{
			if($teachercount < 2)
			{
				new_alert('fa fa-warning', 'Warning', 'Need To Assign Atleast Two Evaluator Of External...!', 'Red', 'close','','','','');
				exit();
			}
		}
		
		$array_new=array_filter($TeacherId);
		foreach ($array_new as $key => $value) 
		{
			
			$chk_dup=get_val("SELECT count(*) as cnt FROM ".TABLE_THESIS_DETAILS." WHERE ThesisId='$StuId' and TeacherId='$value' and EntryStat='1'","cnt");
			if($chk_dup=='0')
			{
				$cnts="Evaluator ".++$EvalCnt;
				$TechType=get_val("select TechType from  ".TABLE_TPROFILE." where TId='$value'","TechType");
				
				$ExCnt=get_val("select count(*) as ExCnt from ".TABLE_THESIS_DETAILS." where  ThesisId='$StuId' and TechType='E' and Assign_Stat='Yes'","ExCnt");
				$InCnt=get_val("select count(*) as InCnt from ".TABLE_THESIS_DETAILS." where  ThesisId='$StuId' and TechType='I' and Assign_Stat='Yes'","InCnt");
				
				if($ExCnt!='2' || $InCnt!='1')
				{
					$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$value' limit 1","TeacherId");
					$sqlins="INSERT INTO ".TABLE_THESIS_DETAILS."( `ThesisId`,`TId`,`TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`UserId`, `Assign_Stat`,`EvalType`,`TechType`, `EntryStat`, `EntryTime`) VALUES ('$StuId','$value','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$login_id','Yes','$cnts','$TechType','1','$date')";
					$ressqlins=fexecute($sqlins);

					//to genearte passwordfor the teacher login//	
					$GetLoginId=get_val("Select LoginId from TeacherProfile where TId='$value' and TeacherId='$TeacherId' limit 1","LoginId");
					if($GetLoginId=="")
					{
						
						$ftchr_mob=get_val("select Mobile from TeacherProfile where TId='$value' limit 1","Mobile");	
						//$pass=randomPassword();
						$pass="pooja123";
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
						$Sqllogin="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`) VALUES ('','$uname','$enc_pass','$end_time','','R5')";
						$ResSqllogin=fexecute($Sqllogin);

						$GetLoginIds=get_val("select login_id from CtLogin where uname='$uname' and upass='$enc_pass' limit 1","login_id");
						$UpdateLogId="update TeacherProfile set LoginId='$GetLoginIds' where TeacherId='$TeacherId' limit 1";
						$res_update=fexecute($UpdateLogId);

						$ftchr_email=get_val("SELECT EmailId from TeacherProfile  where TId='$value'","EmailId");
						$RecipientEmail=$ftchr_email;
						$SenderEmail=EMAIL_USERNAME;
						$SenderName=EMAIL_SENDER;
						$Subject="Login Details";
						$Message=
						"Dear user,

							Greetings from ". UNIVERSITY_TITLE .".
							Your login id for teacher login is: ". $uname ." and password is: ". $pass .".

							<br>
							University has been assigned you as Evaluator.
							<br>
							From,
							". EMAIL_SENDER .".";
						//Function To Send Email...
						EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName); 
					}
					else
					{
						$ftchr_email=get_val("SELECT EmailId from TeacherProfile  where TId='$value'","EmailId");
						$RecipientEmail=$ftchr_email;
						$SenderEmail=EMAIL_USERNAME;
						$SenderName=EMAIL_SENDER;
						$Subject="Login Details";
						$Message=
						"Dear user,
							University has been assigned you as Evaluator.
							<br>
							From,
							". EMAIL_SENDER .".";
						//Function To Send Email...
						EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName); 
					}

				}
				/* if($ExCnt!='2' and $TeacherId!='')
				{
					$sqlins="INSERT INTO ".TABLE_THESIS_DETAILS."( `ThesisId`, `TeacherId`, `UserId`, `Assign_Stat`,`EvalType`,`TechType`, `EntryStat`, `EntryTime`) VALUES ('$StuId','$value','$login_id','Yes','$cnts','$TechType','1','$date')";
					$ressqlins=fexecute($sqlins);
				}
				if($InCnt!='1' and $sel_ineval!='')
				{
					$sqlins="INSERT INTO ".TABLE_THESIS_DETAILS."( `ThesisId`, `TeacherId`, `UserId`, `Assign_Stat`,`EvalType`,`TechType`, `EntryStat`, `EntryTime`) VALUES ('$StuId','$value','$login_id','Yes','$cnts','$TechType','1','$date')";
					$ressqlins=fexecute($sqlins);
				} */
			}
		}
		
		$sqlupd="UPDATE ".TABLE_THESIS." SET `App_Stat`='E' WHERE `StuId`='$StuId' ";
		$ressqlupd=fexecute($sqlupd);
		if($ressqlins and $ressqlupd)
		{
			$StuIds=base64_encode($StuId);
			$loc="THAssignEval.php?A=$StuIds&mode=admin";
			new_alert('fa fa-check', 'Success', 'Evaluator Assigned Successfully...!', 'Green', 'close',$loc,'','','');
			exit();
		}
		
		else
		{
			new_alert('fa fa-warning', 'Warning', 'Unable To Assign Evaluator...!', 'Red', 'close','','','','');
			exit();
		}
	}
    elseif($CheckTeacher!="")
	{
		if($TechType=='I'){$ValidArray=['sel_ineval'];}elseif($TechType=='E'){$ValidArray=['sel_exeval'];}
	
		foreach($ValidArray as $HtmlEle)
		{
			if($$HtmlEle=='')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				exit();
			}
		}
		$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$CheckTeacher' limit 1","TeacherId");
		$EvalType=get_val("select EvalType from ".TABLE_THESIS_DETAILS." where TId='$CheckTeacher' and TechType='$TechType'","EvalType");
		$sqlupd="UPDATE ".TABLE_THESIS_DETAILS." SET `EntryStat`='0' WHERE `ThesisId`='$StuId' and TId='$CheckTeacher' and TeacherId='$TeacherId' and TechType='$TechType'";
		$ressqlupd=fexecute($sqlupd);
		
		
		if($TechType=='I'){$eval_id=$sel_ineval;}elseif($TechType=='E'){$eval_id=$sel_exeval;}
		
      	$sqlins="INSERT INTO ".TABLE_THESIS_DETAILS."( `ThesisId`,`TId`,`TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`UserId`, `Assign_Stat`,`EvalType`,`TechType`, `EntryStat`, `EntryTime`) VALUES ('$StuId','$eval_id','$TeacherId','$RgNo','$AfId','$EfId','$EmId','$login_id','Yes','$EvalType','$TechType','1','$date')";
		$ressqlins=fexecute($sqlins);
		
		if($ressqlins and $ressqlupd)
		{
			new_alert('fa fa-check', 'Success', 'Evaluator Re-Assigned Successfully...!', 'Green', 'close','','','','');
			exit();
		}
		
		else
		{
			new_alert('fa fa-warning', 'Warning', 'Unable To Re-Assign Evaluator...!', 'Red', 'close','','','','');
			exit();
		}
		
	}
}
?>