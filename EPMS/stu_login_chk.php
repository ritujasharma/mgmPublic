<?php
ini_set('display_errors','1');
require_once("./shared/config.php");
require_once("./shared/funclib/func_alert.php"); 
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_security.php");
require_once("./shared/table_config.php");
require_once("./shared/ParamConfig.php");
require_once("./shared/CustomFunctions.php");

$LoginMode=$_GET['LoginMode'];
$StuLoginId=$_GET['StuLoginId'];
$IsCaptcha = CAPTCHA_MODE;
if($_SERVER["REQUEST_METHOD"] == "POST" or $StuLoginId!='' or $LoginMode=="SSO" )
{
	if($LoginMode!="SSO")
	{
		$myusername=$_REQUEST['uname'];
		$mypassword=$_REQUEST['upass'];
		
		$myusername=htmlspecialchars(base64_decode($myusername,true));
		$mypassword=htmlspecialchars(base64_decode($mypassword,true));

		$date=date('Y-m-d h:i:sa');
		$m_uname_hsh=$_POST['uname_hsh'];
		$m_upass_hsh=$_POST['upass_hsh'];
		$m_role=$_POST['role'];

		sql_call($myusername,"Invalid Username or Password","stud_login.php");
		sql_call($mypassword,"Invalid Username or Password","stud_login.php");
		if ($IsCaptcha == 'on') 
		{
			$CheckCaptcha=$_POST['vercode'];
			sql_call($CheckCaptcha,"invalid data in Password","./stud_login.php");
			// Check Entered Captcha code and generated code
			if ($CheckCaptcha != $_SESSION["vercode"] OR $_SESSION["vercode"]=='')  
			{
				alert_fail("./stud_login.php","Invalid Vertfication Code...!");
				exit();
			}
		}

		// Mamta
		if (PARAM_CONFIG_MODE=='MGMTEST') 
		{
			$CreatePass = $PrivateKeyPreFix.$mypassword.$PrivateKeyPostFix;
			$mypassword = base64_encode($CreatePass);
		}
		elseif(PARAM_CONFIG_MODE=="MGM")
		{
			 $mypassword=PasswordEncryption($mypassword,PWDKEY);
		}
		else
		{
			$mypassword=base64_encode($mypassword);
		}

		$myusername = mysqli_real_escape_string($conn, $myusername);
		$mypassword = mysqli_real_escape_string($conn, $mypassword);

		$SqlLogin="select login_id, role_id from CtLogin where uname='$myusername' and upass='$mypassword' and role_id='R25' limit 1";
		if($StuLoginId!='')
		{
			$SqlLogin="select login_id, role_id from CtLogin where login_id='$StuLoginId' limit 1";
		}
	}
	elseif($LoginMode=="SSO")
	{
		$myusername=$_GET['uname'];
		$mypassword=$_POST['upass'];
		$date=date('Y-m-d h:i:sa');
		sql_call($myusername,"invalid data in Username","stud_login.php");
		$mypassword=base64_encode($mypassword);
		$SqlLogin="select login_id, role_id from CtLogin where uname='$myusername' and role_id='R25' limit 1";
	}

	$ResLogin=fexecute($SqlLogin);
	$RowLogin=farray_fetch($ResLogin);
	extract($RowLogin);
	if($login_id!='')
	{
		// Student Login Track
		$user_ip = getUserIP();
		date_default_timezone_set('Asia/Kolkata');
		$last_updated=date('Y-m-d h:i:s');
		$_SESSION['login_time']=$last_updated;
		$Browser=GetBrowser();
		$SqlInsert="insert into CtLoginTrack (`Id`, `LoginId`, `InTime`, `OutTime`,`LoginIp`,`Browser`) VALUES ('','$login_id','$last_updated','','$user_ip','$Browser')";
		$ResInsert= fexecute($SqlInsert);
		// Student Login Track End

		if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='MGM')
		{
			$AdmissionConfirmedStudent="False";
			$SqlTabBasedForm="select a.StuUniqId, a.StuRgNo, a.StuId, b.StuAcadCgId, b.StuAcadFacId, b.StuAcadCoId, b.StuAcadEmId,b.StuAcadBrId from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuId=b.StuId where a.StuLoginId='$login_id' and a.StuStat='1' and b.StuStat='1'";
			$ResTabBasedForm=fexecute($SqlTabBasedForm);
			while($GetTabBasedForm=farray_fetch($ResTabBasedForm))
			{
				extract($GetTabBasedForm);
				$AdmissionConfirmedStudent="True";
				$ArrOfAllValue[] = array('StuId'=> $StuId,'StuUniqId'=>$StuUniqId,'StuRgNo'=>$StuRgNo,'StuAcadCgId'=>$StuAcadCgId,'StuAcadFacId'=>$StuAcadFacId,'StuAcadCoId'=>$StuAcadCoId,'StuAcadBrId'=>$StuAcadBrId,'StuAcadEmId'=>$StuAcadEmId);
			}
			
			$SqlTabBasedForm="select a.StuUniqId, a.StuRgNo, a.StuId, b.StuAcadCgId, b.StuAcadFacId, b.StuAcadCoId, b.StuAcadEmId from TabStuPersonal as a inner join TabStuAcademicTemp as b on a.StuUniqId=b.StuUniqId and a.StuId=b.StuId where a.StuLoginId='$login_id' and a.StuStat='1' and b.StuStat='1'";
			$ResTabBasedForm=fexecute($SqlTabBasedForm);
			while($GetTabBasedForm=farray_fetch($ResTabBasedForm))
			{
				extract($GetTabBasedForm);
				$AdmissionConfirmedStudent="True";
				$ArrOfAllValue[] = array('StuId'=> $StuId,'StuUniqId'=>$StuUniqId,'StuRgNo'=>$StuRgNo,'StuAcadCgId'=>$StuAcadCgId,'StuAcadFacId'=>$StuAcadFacId,'StuAcadCoId'=>$StuAcadCoId,'StuAcadBrId'=>$StuAcadBrId,'StuAcadEmId'=>$StuAcadEmId);
			}

			$ArrOfUniqValue = array_unique($ArrOfAllValue, SORT_REGULAR);
			$ArrOfStuId = array_column($ArrOfUniqValue,'StuId');
			$ArrOfStuUniqId = array_column($ArrOfUniqValue,'StuUniqId');
			$ArrOfStuRgNo = array_column($ArrOfUniqValue,'StuRgNo');
			$ArrOfStuAcadCgId = array_column($ArrOfUniqValue,'StuAcadCgId');
			$ArrOfStuAcadFacId = array_column($ArrOfUniqValue,'StuAcadFacId');
			$ArrOfStuAcadCoId = array_column($ArrOfUniqValue,'StuAcadCoId');
			$ArrOfStuAcadBrId = array_column($ArrOfUniqValue,'StuAcadBrId');
			$ArrOfStuAcadEmId = array_column($ArrOfUniqValue,'StuAcadEmId');
			
			//for cet mode & merit mode	
			if(sizeof($ArrOfStuUniqId)==0)
			{
				$SqlTabBasedForm="select a.StuAdmMode, a.StuWrkFlwMode, a.StuUniqId, a.StuId, a.StuRgNo from TabStuPersonal as a where a.StuLoginId='$login_id' and a.StuStat='1'";
				$ResTabBasedForm=fexecute($SqlTabBasedForm);
				while($GetTabBasedForm=farray_fetch($ResTabBasedForm))
				{
					extract($GetTabBasedForm);
					$ArrOfStuId[]=$StuId;
					$ArrOfStuUniqId[]=$StuUniqId;
					$ArrOfStuRgNo[]=$StuRgNo;
					$ArrOfStuAdmMode[]=$StuAdmMode;
					$ArrOfStuWrkFlwMode[]=$StuWrkFlwMode;
				}
			}

		}
		else
		{
			$SqlIcrTbl="select FormNo, uniq_id, CgId, CfFcId, CfCoId, Branch, EmId, RgNo from icrregnforms where EMail='$myusername' limit 1";
			$ResIcrTbl=fexecute($SqlIcrTbl);
			while($GetIcrTbl=farray_fetch($ResIcrTbl))
			{
				$AdmissionConfirmedStudent="True";
				extract($GetIcrTbl);
				$GetBrIdFromCode = get_val("SELECT CfBrId FROM branch WHERE branch_code = '$Branch' LIMIT 1","CfBrId");

				$ArrOfStuId[]=$StuId;
				$ArrOfStuFormNo[]=$FormNo;
				$ArrOfStuUniqId[]=$StuUniqId=$uniq_id;
				$ArrOfStuRgNo[]=$RgNo;
				$ArrOfStuAcadCgId[]=$CgId;
				$ArrOfStuAcadFacId[]=$CfFcId;
				$ArrOfStuAcadCoId[]=$CfCoId;
				$ArrOfStuAcadEmId[]=$EmId;
				$ArrOfStuAcadBrId[] = $GetBrIdFromCode;

				$_SESSION['FormNo']=$FormNo;
				//$_SESSION['uniq_id']=$uniq_id;
			}
		}
					
		if($AdmissionConfirmedStudent=="True")
		{
			$SqlMenus="select distinct(MenuId) from CtAssignRight where UserRole='$role_id'";
			$ResMenus=fexecute($SqlMenus);
			while($DatMenu=farray_fetch($ResMenus))
			{
				extract($DatMenu);
				$MenusArray[]=$MenuId;
			}
			$_SESSION['MenusArray']=$MenusArray;
			
			$SqlMenuHeading="select distinct(is_heading) from menu where menu_id IN ( '" . implode($MenusArray, "', '") . "' )";
			$ResMenuHeading=fexecute($SqlMenuHeading);
			while($DatMenuH=farray_fetch($ResMenuHeading))
			{
				extract($DatMenuH);
				$MenuIsHeadArray[]=$is_heading;
			}
		}

		$_SESSION['MenuIsHeadArray']=$MenuIsHeadArray;
		$_SESSION['UsrRoleId']=$_SESSION['sturoleid']=$_SESSION['Role']=$role_id;
		$_SESSION['ArrOfStuId']=$ArrOfStuId;
		$_SESSION['ArrOfStuFormNo']=$ArrOfStuFormNo;
		$_SESSION['ArrOfStuUniqId']=$ArrOfStuUniqId;
		$_SESSION['ArrOfStuRgNo']=$ArrOfStuRgNo;
		$_SESSION['ArrOfStuAcadCgId']=$ArrOfStuAcadCgId;
		$_SESSION['ArrOfStuAcadFacId']=$ArrOfStuAcadFacId;
		$_SESSION['ArrOfStuAcadCoId']=$ArrOfStuAcadCoId;
		$_SESSION['ArrOfStuAcadEmId']=$ArrOfStuAcadEmId;
		$_SESSION['ArrOfStuAcadBrId']=$ArrOfStuAcadBrId;
		$_SESSION['uniq_id']=$StuUniqId;
		$_SESSION['uname']=$myusername;
		$_SESSION['login_id']=$login_id;

		header('location:./admin/stu_home.php');
	}
	else
	{
		alert_fail("stud_login.php","Your Username or Password is Incorrect...!");
	}
}
else{
	alert_fail("stud_login.php","Something Went Wrong, Please Try Again...!");
}
F_db_close($conn);?>