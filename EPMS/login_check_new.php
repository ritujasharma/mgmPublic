<?php
session_start();
ini_set('display_errors','0');

// mamta
$DB = $_POST['mydb'];
$MODE = $_POST['mode'];
$_SESSION['database'] = $DB;
$_SESSION['param'] = $MODE;
// mamta

require_once("./shared/config_new.php"); 
require_once("./shared/funclib/func_alert.php");
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_security.php");
require_once("./shared/table_config.php");
require_once("./shared/ParamConfig.php");

$LoginMode=$_GET['LoginMode'];
$IsCaptcha = CAPTCHA_MODE;
// if($_SESSION['login_id']!='' and $LoginMode!="SSO")
// {
// 	alert_fail("./index_new.php","Another Login Is Already Open In Your Browser...!");
// 	die();
// }

$_SESSION['IpsAddress'] = getUserIP();
$_SESSION['MacAddress'] = GetMacAddress();

if($_SERVER["REQUEST_METHOD"] == "POST" or $LoginMode=="SSO")
{
	$date=date('Y-m-d h:i:sa');
	if($LoginMode!="SSO")
	{
		$myusername=$_POST['uname'];
		$mypassword=$_POST['upass'];
		$myusername=base64_decode($myusername);
		$mypassword=base64_decode($mypassword);
		$m_uname_hsh=$_POST['uname_hsh'];
		$m_upass_hsh=$_POST['upass_hsh'];
		sql_call($myusername,"invalid data in Username","./index_new.php");
		sql_call($mypassword,"invalid data in Password","./index_new.php");

		if ($IsCaptcha == 'on') 
		{
			$CheckCaptcha=$_POST['vercode'];
			sql_call($CheckCaptcha,"invalid data in Password","./index_new.php");
			// Check Entered Captcha code and generated code
			if ($CheckCaptcha != $_SESSION["vercode"] OR $_SESSION["vercode"]=='')  
			{
				alert_fail("./index_new.php","Invalid Vertfication Code...!");
				exit();
			}
		}
		if (PARAM_CONFIG_MODE=='MGM') 
		{
			$PrivateKeyPreFix = "S@M#B-";
			$PrivateKeyPostFix = "-Exx@n";
			$CreatePass = $PrivateKeyPreFix.$mypassword.$PrivateKeyPostFix;
			$mypassword = base64_encode($CreatePass);
		}
		else
		{
			$mypassword=base64_encode($mypassword);
		}
		
		$sql = "SELECT login_id, uname, CgCode, role_id, upass FROM " . TABLE_LOGIN . " where uname='$myusername' AND upass='$mypassword' limit 1";
	}
	elseif($LoginMode=="SSO")
	{
		//sql_call($myusername,"invalid data in Username","./index_new.php");
		$myusername=$_GET['uname'];
		$sql = "SELECT login_id, uname, CgCode, role_id FROM " . TABLE_LOGIN . " where uname='$myusername' limit 1";
	}
	
	$result = fexecute($sql);
	$num = fnum_rows($result);
	$row = farray_fetch($result); 
	$CgCode=$row['CgCode'];
	$check_login=$row['role_id'];
	$_SESSION['UsrRoleId']=$check_login;
	$login_id=$row['login_id'];
	$uname=$row['uname'];
	$dbUpass=$row['upass']; // Mamta
	$_SESSION['uname']=$uname;
	
	if (PARAM_CONFIG_MODE=='MGM') 
	{
		// compare databased pass hash with php md5 hash function
		echo $ComparePass = $mypassword;
		echo "<br>ddd".$dbUpass; 
		if ($dbUpass != $mypassword) 
		{
			session_unset();
			session_destroy();
			alert_fail("./index_new.php","Invalid Password...!");
			exit();
		}
	}
	
	$SqlCtUserInfo="select FcId, LevelId, UsrDeptId, CfCoId, IsActive,UsrRole, CgId, CfBrId from CtUserInfo where UsrName='$myusername' limit 1";
	$ResCtUserInfo=fexecute($SqlCtUserInfo);
	$DataCtUserInfo=farray_fetch($ResCtUserInfo);
	$get_faculty=$DataCtUserInfo['FcId'];
	$get_colvl=$DataCtUserInfo['LevelId'];
	$GetDept=$DataCtUserInfo['UsrDeptId'];
	$IsActive=$DataCtUserInfo['IsActive'];
	$get_course=$DataCtUserInfo['CfCoId'];
	$get_branch=$DataCtUserInfo['CfBrId'];
	$UsrRole=$DataCtUserInfo['UsrRole'];
	$CgId=$DataCtUserInfo['CgId'];
	
	if($CgId > 0)
	{
		$_SESSION['CgId']=$CgId;
	}
	
	if($IsActive=="0")
	{
		session_unset();
		session_destroy();
		alert_fail("./index_new.php","This User Is Deactivated By Admin...!");
		exit();
	}
	
	$UserDeptVal=array_filter(explode('|',$GetDept));
	$_SESSION['fac_id']=$get_faculty;
	$_SESSION['co_lvl']=$get_colvl;
	$_SESSION['UserDeptVal']=$UserDeptVal;
	$_SESSION['pipe_course_id']=$get_course;
	$_SESSION['pipe_branch_id']=$get_branch;
	$_SESSION['UserRole']=$UsrRole;
	if($GetDept!='' and sizeof($UserDeptVal)>0)
	{
		 $Condtion="and UserDept IN ( '" . implode($UserDeptVal, "', '") . "' )";
	}

	$SqlMenus="select distinct(MenuId) from CtAssignRight where UserRole='$check_login' $Condtion";
	$ResMenus=fexecute($SqlMenus);
	while($DatMenu=farray_fetch($ResMenus))
	{
		extract($DatMenu);
		$MenusArray[]=$MenuId;
	}

	if(sizeof($MenusArray)==0)
	{
		$SqlMenus="select distinct(MenuId) from CtAssignRight where UserRole='$check_login'";
		$ResMenus=fexecute($SqlMenus);
		while($DatMenu=farray_fetch($ResMenus))
		{
			extract($DatMenu);
			$MenusArray[]=$MenuId;
		}
	}
	
	$_SESSION['MenusArray']=$MenusArray;
	
	$SqlMenuHeading="select distinct(is_heading) from menu where menu_id IN ( '" . implode($MenusArray, "', '") . "' )";
	$ResMenuHeading=fexecute($SqlMenuHeading);
	while($DatMenuH=farray_fetch($ResMenuHeading))
	{
		extract($DatMenuH);
		$MenuIsHeadArray[]=$is_heading;
	}
	$_SESSION['MenuIsHeadArray']=$MenuIsHeadArray;
	
	switch($check_login)
	{
		case "R1":
			$_SESSION['croleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['CgCode']=$CgCode;
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['CgName']=$CgName;
			$FcId=get_val("select CfFcId from " . TABLE_COLLEGE . " where CgId='$CgId'","CfFcId");
			$_SESSION['CfFcId']=$FcId;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['CgId']=$CgId;
			break; 
		case "R81":
			$_SESSION['UsrRoleId']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['CenterCode']=$CgCode;
			
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['CenterName']=$CgName;
			$FcId=get_val("select CfFcId from " . TABLE_COLLEGE . " where CgId='$CgId'","CfFcId");
			$_SESSION['CfFcId']=$FcId;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['CenterId']=$CgId;
			break;
		case "R82":
			$_SESSION['UsrRoleId']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['ZoneCode']=$CgCode;
			
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['ZoneNmae']=$CgName;
			$FcId=get_val("select CfFcId from " . TABLE_COLLEGE . " where CgId='$CgId'","CfFcId");
			$_SESSION['CfFcId']=$FcId;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['ZoneId']=$CgId;
			break; 
		case "R77":
				$_SESSION['croleid']=$check_login;
				$_SESSION['login_id']=$login_id;
				$_SESSION['CgCode']=$CgCode;
				
				$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
				$_SESSION['CgName']=$CgName;
				$FcId=get_val("select CfFcId from " . TABLE_COLLEGE . " where CgId='$CgId'","CfFcId");
				$_SESSION['CfFcId']=$FcId;
				$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
				if($CgId=='')
				{
					alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
					die();
				}
				$_SESSION['CgId']=$CgId;
				break;
		case "CR1":
			$_SESSION['croleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['CgCode']=$CgCode;
			
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['CgName']=$CgName;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['CgId']=$CgId;
			break;
		case "CR2":
			$_SESSION['croleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['CgCode']=$CgCode;
			
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['CgName']=$CgName;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['CgId']=$CgId;
			break;
		case "CR3":
			$_SESSION['croleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['CgCode']=$CgCode;
			
			$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
			$_SESSION['CgName']=$CgName;
			$CgId=get_val("select CgId from " . TABLE_COLLEGE . " where CgId='$CgId'","CgId");
			if($CgId=='')
			{
				alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
				die();
			}
			$_SESSION['CgId']=$CgId;
			break;
		case "R2":
			$_SESSION['froleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			$_SESSION['uname']=$uname;
			break;
		
		case "R3":
			$_SESSION['scroleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			break;
		
		case "R4":
			$_SESSION['hroleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			break;

		case "R21":
			$_SESSION['login_id']=$login_id;
			break;
			
		case "R5":
			$_SESSION['troleid']=$check_login;
			$_SESSION['login_id']=$login_id;
			
			$_SESSION['TeacherId']=$TeacherId=get_val_new("Select TeacherId from TeacherProfile where LoginId='$login_id' limit 1","TeacherId");
			$_SESSION['TId']=$TId=get_val_new("Select TId from TeacherProfile where LoginId='$login_id' limit 1","TId");
			$sql_TeacherVerifiy="select MobileVerify, EmailVerify from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1";
			$res_TeacherVerify=fexecute($sql_TeacherVerifiy);
			$data_TeacherVerify=farray_fetch($res_TeacherVerify);
			$_SESSION['MobileVerify']=$data_TeacherVerify['MobileVerify'];
			$_SESSION['EmailVerify']=$data_TeacherVerify['EmailVerify'];
			break;

		default:
			$_SESSION['UsrRoleId']=$check_login;
			$_SESSION['login_id']=$login_id;
			break;
	}
	
	if($num==1)
	{
		$user_ip = getUserIP();
		date_default_timezone_set('Asia/Kolkata');
		$last_updated=date('Y-m-d h:i:s');
		$_SESSION['login_time']=$last_updated;
		$Browser=GetBrowser();
		$SqlInsert="insert into CtLoginTrack (`Id`, `LoginId`, `InTime`, `OutTime`,`LoginIp`,`Browser`) VALUES ('','$login_id','$last_updated','','$user_ip','$Browser')";
		$ResInsert= fexecute($SqlInsert);

		$SqlCondDet="select CondId, CondPhp from CtExmWrkFlwCond where CondStat='1' and CondPhp IS NOT NULL";
		$ResCondDet=fexecute($SqlCondDet);
		while($GetCondStat=farray_fetch($ResCondDet))
		{
			extract($GetCondStat);
			$CondIdsArrr[]=$CondId;
			$CondPhpArrr[]=$CondPhp;
		}
		$_SESSION['CondIdsArrr']=$CondIdsArrr;
		$_SESSION['CondPhpArrr']=$CondPhpArrr;

		if($check_login!='')
		{
			$SqlRoleMaster="select id, role_action as ActionPhp from RoleMaster where role_id='$check_login' and role_type like '%LOGIN%' limit 1";
			$ResRoleMaster=fexecute($SqlRoleMaster);
			$GetRoleMaster=farray_fetch($ResRoleMaster);
			extract($GetRoleMaster);
			$_SESSION['RoleAutoId']=$id;
			header('Location: '.$ActionPhp);
		}
		else
		{
			session_unset();
			session_destroy();
			alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
		}
	}
	else
	{
		session_unset();
		session_destroy();
		alert_fail("./index_new.php","Your Username or Password is Incorrect..!!!");
	}
}
else
{
	session_unset();
	session_destroy();
	alert_fail("./index_new.php","Something Went Wrong. Try Again.!!!");
}
?>