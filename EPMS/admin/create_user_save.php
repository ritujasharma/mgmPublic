<script>
// $(document).ready(function()
// {
//     $("#sel_faculty").change(function(){
//         var user_type=document.getElementById('user_type').value;
// 		if(user_type=='R1')
// 		{
// 			ajax_combo3("create_user_save.php","#create_user","#colleges","",".body_overlay","colleges");
// 		}
//     });

// });
</script>
<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);

$Data=array(
"Master"=>"SsoUserMaster",
"Mode"=>"I",
"UserFName"=>$fname,
"UserMName"=>$mname,
"UserLName"=>$lname,
"UserEmail"=>$emailid,
"UserMobNo"=>$mob,
"UserModule"=>'UAEMS',
"UserRole"=>$user_type,
"UserLogName"=>$new_uname,
"UserLogPwd"=>$password,
"UserStat"=>'1',
"UserEntBy"=>$login_id,
);

json_encode(array($RequestFor => $ArrayOfData), JSON_PRETTY_PRINT);
WebApi(WEB_API_MODE, $Master, $Data);

if ($_SESSION['CgId']) {
	$del_id=$_REQUEST['del_id'];
	$HtmlEleArray=['mob','emailid']; //'mname',
	$HtmlAlrtArray=['Enter Mobile Number','Enter Email Id']; //'Enter Middle Name',
	foreach($HtmlEleArray as $key => $PhpVar)
	{
		if($$PhpVar=='')
		{
			$Alert=$HtmlAlrtArray[$key];
			new_alert('fa fa-warning', 'WARNING', 'Please '.$Alert.'...!', 'Red', 'close');
			exit();
		}
	}
	
	if(mob_no_validation($mob)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
		exit();
	}

	if (email_validation($emailid)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
		exit();
	}
	
	$ChkDup=get_val("select Id from TeacherProfile where TId!='$del_id' and (Mobile='$mob' or EmailId='$emailid') limit 1","Id");
	if($ChkDup!='')
	{
		?><script>$('#mob').val(''); $('#emailid').val('');</script><?
		new_alert('fa fa-check', 'SUCCESS', 'Mobile No or Email Id Already In Use...!', 'Green', 'close');
		exit();
	}
	
	$UpdateUser="update TeacherProfile set `Mobile`='$mob', `EmailId`='$emailid' where TId='$del_id' limit 1";
	$ResUpdate=fexecute($UpdateUser);
	if($ResUpdate)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Teacher Information Updated Successfully...!', 'Green', 'close','user_list.php');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Teacher Information...!', 'Red', 'close','create_user.php');
		exit();
	}
}
if($_GET['spcl_value']=='colleges')
{

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId IN ( '" . implode($sel_faculty, "', '") . "' )";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
		foreach($sel_faculty as $SingleFaculty)
		{
			$SqlClgMaster="select CgId from Colleges where CfFcId like '%|$SingleFaculty|%'";
			$ResClgMaster=fexecute($SqlClgMaster);
			while($GetClgMaster=farray_fetch($ResClgMaster))
			{
				extract($GetClgMaster);
				$ArrOfCgId[]=$CgId;
			}
		}
		$condition=" where CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )";
    }
    select_college("","","","form-control input-sm chosen","",$condition,"",'');
    ?>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
	<?
    exit();
}
if($_GET['spcl_value']=='save_user')
{
    $HtmlEleArray=['user_type','fname','lname','sel_gender','mob','emailid','new_uname','password','cpassword']; //'mname',
    $HtmlAlrtArray=['Select User Type','Enter First Name','Enter Last Name','Select Gender','Enter Mobile Number','Enter Email Id','Enter Username','Enter Password','Confirm Password']; //'Enter Middle Name',
    foreach($HtmlEleArray as $key => $PhpVar)
    {
        if($$PhpVar=='')
        {
            $Alert=$HtmlAlrtArray[$key];
            new_alert('fa fa-warning', 'WARNING', 'Please '.$Alert.'...!', 'Red', 'close');
		    exit();
        }
	}
	
	if(mob_no_validation($mob)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
		exit();
	}

	if (email_validation($emailid)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
		exit();
	}
	
    if($sel_faculty=='' and ($user_type=='R1' or $user_type=='R2' or $user_type=='R3'))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Faculty...!', 'Red', 'close');
		exit();
	}
	
	if($LevelId=="" and ($user_type=='R2' or $user_type=='R3'))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Course Level...!', 'Red', 'close');
		exit();
	}

    elseif($sel_college=='' and $user_type=='R1')
    {
		new_alert('fa fa-warning', 'WARNING', 'Please Select College...!', 'Red', 'close');
		exit();
    }
	elseif($UsrDeptId=='' and $user_type=='R4')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select User Deparment...!', 'Red', 'close');
		exit();
	}
    elseif($password!=$cpassword)
    {
		?><script>$('#cpassword').val(''); $('#password').val('');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Password And Confirm Password Should Be Same...!', 'Red', 'close');
		exit();
    }
    else {
        $ChkUserName=get_val("select uname from CtLogin where uname='$new_uname' limit 1","uname");
        if(strtolower($ChkUserName)==strtolower($new_uname))
        {
            new_alert('fa fa-warning', 'WARNING', 'Username Is Already In Use...!', 'Red', 'close');
		    exit();
        }
		if(strlen($mob)>10)
        {
            ?><script>$('#mob').val('');</script><?
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile No...!', 'Red', 'close');
		    exit();
        }
		
		$ChkDup=get_val("select MobNo from CtUserInfo where IsActive!='2' and (MobNo='$mob' or EmailId='$emailid') limit 1","MobNo");
        if($ChkDup!='')
        {
            ?><script>$('#mob').val(''); $('#emailid').val('');</script><?
			new_alert('fa fa-warning', 'WARNING', 'Mobile No. / Email Id Already In Use...!', 'Red', 'close');
		    exit();
        }

        if($user_type=='R2' or $user_type=='R3' or $user_type=='R4' or $user_type=='R23' or $user_type=='R24' or $user_type=='R1'){
            $sel_faculty="|".implode("|",$sel_faculty)."|";
		}
		
		if($user_type=='R2' or $user_type=='R3'){
            $LevelId="|".implode("|",$LevelId)."|";
		}

		$UsrDeptId="|".implode("|",$UsrDeptId)."|";
		
        $enoded_pass=base64_encode($password);
        $SqlInsert="insert into CtUserInfo (`Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `UsrName`, `EncPass`, `FcId`, `LevelId`, `CgId`, `IsActive`, `UsrDeptId`, `UsrRole`, `CreatedBy`) values('$fname','$mname','$lname','$sel_gender','$mob','$emailid','$new_uname','$enoded_pass','$sel_faculty','$LevelId','$sel_college','1','$UsrDeptId','$user_type','$login_id')";
        $ResInsert=fexecute($SqlInsert);
		
        $college_code=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
        $SqlLogin="insert into CtLogin (`uname`, `upass`, `last_modify`, `CgCode`, `role_id`) VALUES ('$new_uname','$enoded_pass','','$college_code','$user_type')";
        $ResLogin=fexecute($SqlLogin);
        if($ResInsert and $ResLogin)
        {
            ?><script>$("#create_user").trigger('reset');ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_college");</script><?
            new_alert('fa fa-check', 'SUCCESS', 'User Created Successfully...!', 'Green', 'close');
            exit();
        }
        else
        {
            ?><script>$("#create_user").trigger('reset');ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_college");</script><?
            new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close');
		    exit();
        }
    }
}

if($_GET['spcl_value']=='role_depttyp')
{
	$Id=$_GET['del_id'];
	$GetDeptTyp=get_val("select UsrDeptId from CtUserInfo where Id='$Id'","UsrDeptId");
	$UsrDeptId = array_filter(explode('|', $GetDeptTyp));
	$sql="select UsrDeptId, UsrDeptName from ". TABLE_USR_DEPT ." where UsrDeptType='U'";
?>
	<label for="DeptType">Department</label>
	<select name="UsrDeptId[]" id="UsrDeptId" class="form-control input-sm" multiple="multiple">
		<!-- <option value="">Select</option>  style="height: 30px; line-height: 30px;" -->
		<?  
			global $conn;
			$result1 = $conn->query($sql);
			
			while($orow1 = $result1->fetch_assoc())
			{
				$a1 = $orow1['UsrDeptId'];
				$a2 = $orow1['UsrDeptName']; ?>
				<option <? if(in_array($a1,$UsrDeptId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
		<? } 
		?>
	<select>
<?
}

if($_GET['spcl_value']=='role_courselvl')
{
	$Id=$_GET['del_id'];
	$GetLevelId=get_val("select LevelId from CtUserInfo where Id='$Id'","LevelId");
	$LevelId = array_filter(explode('|', $GetLevelId));
	$sql="select LevelId, LevelDesc from CtCourseLevel where LevelId!=''";
?>
    <label for="CurseLevel">Course Level</label>
    <select name="LevelId[]" id="LevelId" class="form-control input-sm" multiple="multiple">
        <!-- <option value="">Select</option>  style="height: 30px; line-height: 30px;" -->
        <?  
            global $conn;
			$result1 = $conn->query($sql);
			
			while($orow1 = $result1->fetch_assoc())
			{
				$a1 = $orow1['LevelId'];
				$a2 = $orow1['LevelDesc']; ?>
				<option <? if(in_array($a1,$LevelId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
        <? } 
        ?>
    <select> 
<?
}

if($_GET['spcl_value']=='role_faculty')
{
	$Id=$_GET['del_id'];
	$GetFcId=get_val("select FcId from CtUserInfo where Id='$Id'","FcId");
	$FcId = array_filter(explode('|', $GetFcId));
	$sql="select CfFacId, FcDesc from " . TABLE_FACULTY . " where CfFacId!=''";
?>
    <label for="Faculty">Faculty</label>
    <select name="sel_faculty[]" id="sel_faculty" class="form-control input-sm" multiple="multiple" <? if($user_type=='R1'){?> onchange="ajax_combo3('create_user_save.php','#create_user','#colleges','','.body_overlay','colleges');" <?} ?> >
        <!-- <option value="">Select</option>  style="height: 30px; line-height: 30px;" -->
        <?  
            global $conn;
			$result1 = $conn->query($sql);
			
			while($orow1 = $result1->fetch_assoc())
			{
				$a1 = $orow1['CfFacId'];
				$a2 = $orow1['FcDesc']; ?>
				<option <? if(in_array($a1,$FcId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
        <? } 
        ?>
    <select> 
<?
}

if($_GET['spcl_value']=='role_single_faculty')
{
	$Id=$_GET['del_id'];
	$GetFcId=get_val("select FcId from CtUserInfo where Id='$Id'","FcId");
	$FcId = array_filter(explode('|', $GetFcId));
	$sel_faculty=$FcId[1];
	select_faculty("","","","","form-control input-sm",$disabled,'');
	?><script>$("#sel_faculty").attr("disabled",true);</script><?
}

if($_GET['spcl_value']=='update_user')
{
	$del_id=$_REQUEST['del_id'];
	
	if($user_type!="R5")
	{
		if(($user_type=='R4' or $user_type=='R23' or $user_type=='R24') and $UsrDeptId=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select User Department...!', 'Red', 'close');
			exit();
		}
		
		$HtmlEleArray=['user_type','fname','lname','sel_gender','mob','emailid']; // 'mname',
		$HtmlAlrtArray=['Select User Type','Enter First Name','Enter Last Name','Select Gender','Enter Mobile Number','Enter Email Id']; // 'Enter Middle Name',
		foreach($HtmlEleArray as $key => $PhpVar)
		{
			if($$PhpVar=='')
			{
				$Alert=$HtmlAlrtArray[$key];
				new_alert('fa fa-warning', 'WARNING', 'Please '.$Alert.'...!', 'Red', 'close');
				exit();
			}
		}
		
		if(mob_no_validation($mob)=='False')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
			exit();
		}

		if (email_validation($emailid)=='False')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
			exit();
		}
		
		/* $ChkDup=get_val("select Id from CtUserInfo where Id!='$del_id' and (MobNo='$mob' or EmailId='$emailid') limit 1","Id");
		if($ChkDup!='')
		{
			?><script>$('#mob').val(''); $('#emailid').val('');</script><?
			new_alert('fa fa-warning', 'SUCCESS', 'Mobile No or Email Id Already In Use...!', 'Red', 'close');
			exit();
		} */

		if($LevelId=="" and ($user_type=='R2' or $user_type=='R3'))
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select Course Level...!', 'Red', 'close');
			exit();
		}
		
		if($password!=$cpassword)
		{
			?><script>$('#cpassword').val(''); $('#password').val('');</script><?
			new_alert('fa fa-warning', 'WARNING', 'Password And Confirm Password Should Be Same...!', 'Red', 'close');
			exit();
		}

		
		if($user_type=='R2' or $user_type=='R3' or $user_type=='R4' or $user_type=='R23' or $user_type=='R24' or $user_type=='R1')
		{
			$sel_faculty="|".implode("|", $sel_faculty)."|";
			$Cond=", `FcId`='$sel_faculty'";
		}
		if($user_type=='R1')
		{
			$enoded_pass=base64_encode($password);
			$Cond=$Cond.", `EncPass`='$enoded_pass'";
		}

		if($user_type=='R2' or $user_type=='R3'){
			$LevelId="|".implode("|",$LevelId)."|";
		}
		

		$UsrDeptId="|".implode("|",$UsrDeptId)."|";
		
		if($IsActive!="0"){$IsActive="1";}
		
		$UpdateUser="update CtUserInfo set `UsrDeptId`='$UsrDeptId', `Fname`='$fname', `Mname`='$mname', `Lname`='$lname', `Gender`='$sel_gender', `MobNo`='$mob', `EmailId`='$emailid', LevelId='$LevelId', IsActive='$IsActive' $Cond where Id='$del_id' limit 1";
		$ResUpdate=fexecute($UpdateUser);
		if($ResUpdate)
		{
			if($user_type=='R1')
			{
				$UsrName=get_val("select UsrName from CtUserInfo where Id='$del_id' limit 1","UsrName");
				$UpdCtLogin="update CtLogin set upass='$enoded_pass' where uname='$UsrName' limit 1";
				$ResUpdCtLogin=fexecute($UpdCtLogin);
			}
			
			new_alert('fa fa-check', 'SUCCESS', 'User Information Updated Successfully...!', 'Green', 'close','create_user.php');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close','create_user.php');
			exit();
		}
	}
	elseif($user_type=="R5")
	{
		$HtmlEleArray=['user_type','fname','lname','sel_gender','mob','emailid']; //'mname',
		$HtmlAlrtArray=['Select User Type','Enter First Name','Enter Last Name','Select Gender','Enter Mobile Number','Enter Email Id']; //'Enter Middle Name',
		foreach($HtmlEleArray as $key => $PhpVar)
		{
			if($$PhpVar=='')
			{
				$Alert=$HtmlAlrtArray[$key];
				new_alert('fa fa-warning', 'WARNING', 'Please '.$Alert.'...!', 'Red', 'close');
				exit();
			}
		}
		
		if(mob_no_validation($mob)=='False')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
			exit();
		}

		if (email_validation($emailid)=='False')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
			exit();
		}
		
		//$ChkDup=get_val("select TId from TeacherProfile where TId!='$del_id' and (Mobile='$mob' or EmailId='$emailid') limit 1","TId");
		//if($ChkDup!='')
		//{
			//?><script>//$('#mob').val(''); $('#emailid').val('');</script><?
			//new_alert('fa fa-warning', 'WARNING', 'Mobile No or Email Id Already In Use...!', 'Red', 'close');
			//exit();
		//}
		
		$UpdateUser="update TeacherProfile set `FullName`='$fname', `MiddleName`='$mname', `LastName`='$lname', `Gender`='$sel_gender', `Mobile`='$mob', `EmailId`='$emailid' where TId='$del_id' limit 1";
		$ResUpdate=fexecute($UpdateUser);
		if($ResUpdate)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Teacher Information Updated Successfully...!', 'Green', 'close','create_user.php');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Unable To Update Teacher Information...!', 'Red', 'close','create_user.php');
			exit();
		}
	}
	
}

if($_GET['spcl_value']=='role_college')
{
    select_faculty("","","","","form-control input-sm",$disabled,'');
}
if($_GET['spcl_value']=='role_other')
{
    select_faculty("","","","","form-control input-sm","disabled",'');
}
?>