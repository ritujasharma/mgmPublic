<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$EditModeCond='';
if($_GET['mode']=='edit')
{
	$del_id=$_GET['id'];
	$SqlEdit="select * from CtUserInfo where Id='$del_id'";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$DecPass=base64_decode($EncPass);
	$HtmlEleArray=['ArrDeptId','user_type','ArrFcId','ArrCoLvl','ArrCoId','sel_college','fname','mname','lname','sel_gender','mob','emailid','new_uname','password','cpassword'];
	$PhpArray=['UsrDeptId','UsrRole','FcId','LevelId','CfCoId','CgId','Fname','Mname','Lname','Gender','MobNo','EmailId','UsrName','DecPass','DecPass'];
	$user_type = $UsrRole;
	$sel_college = $CgId;
	$sel_gender = $Gender;
	foreach($PhpArray as $key => $Value)
	{
		?><script>$("#<? echo $HtmlEleArray[$key];?>").val("<? echo $$Value; ?>");</script><?
	}

	$EditModeCond=" and role_id='$UsrRole'";
}
?>
<html>
<head>
<style>
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<!-- Js file included (mamta) -->
<!-- <script src="../js/JsFunctions.js"></script> -->
</head>
<body>
<form name="NewUser" id="NewUser" method="post" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>New User Creation</strong>
				</div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div class="row">
						<div class="form-group col-md-2">
							<?
							if(PARAM_CONFIG_MODE!='SEBA')
							{
								$SebaCond=" and role_id!='R81' and role_id!='R82'";
							}
							select_login_type('1',$required,$size,$m_bootstrap_css,$disabled," and role_id Not In ('T','S') and role_id!='R25' $EditModeCond $SebaCond",'ajax_combo3("NewUserCreationSave.php","#NewUser","#ShowExams","",".body_overlay","UserSelection")'); ?>
						</div>
						<div class="form-group col-md-2" id="DivDept">
							<label for="DeptId">Department<span style="color:red">*</span></label>
							<select name="ArrDeptId[]" id="ArrDeptId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivFaculty","",".body_overlay","DeptSelection")' size='6'>
								<?  
									$SqlDept="select UsrDeptId, UsrDeptName from CtUserDept";
									$ResDept=fexecute($SqlDept);
									while($GetDept=farray_fetch($ResDept))
									{
										$MultiDeptId= $GetDept['UsrDeptId'];
										$MultiDeptName = $GetDept['UsrDeptName'];
										$ArrUsrDeptId = explode('|', $UsrDeptId); 
										?>
										<!-- <option value="<?=$MultiDeptId;?>"><?=$MultiDeptName;?></option> -->
										<option <? if(in_array($MultiDeptId,$ArrUsrDeptId)){?> selected <?}?> value="<?=$MultiDeptId;?>"><?=$MultiDeptName;?></option>
									<? 
									} 
								?>
							<select>
						</div>
						<div class="form-group col-md-2" id="DivFaculty">
							<label for="FacultyId">Faculty<span style="color:red">*</span></label>
							<select name="ArrFcId[]" id="ArrFcId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivCoLvl","",".body_overlay","FacultySelection")' size='6'>
								<?  
									$SqlFaculty="select CfFacId, FcDesc from Faculty where EntryStat='1'";
									$ResFaculty=fexecute($SqlFaculty);
									while($GetFaculty=farray_fetch($ResFaculty))
									{
										$MultiFcId = $GetFaculty['CfFacId'];
										$MultiFcDesc = $GetFaculty['FcDesc']; 
										$ArruserFcId = explode('|', $FcId); ?>
										<option <? if(in_array($MultiFcId,$ArruserFcId)){?> selected <?}?> value="<?=$MultiFcId;?>"><?=$MultiFcDesc;?></option>
									<? 
									} 
								?>
							<select>
						</div>
						<div class="form-group col-md-2" id="DivCoLvl">
							<label for="CourseLevel">Course Level<span style="color:red">*</span></label>
							<select name="ArrCoLvl[]" id="ArrCoLvl" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivCourse","",".body_overlay","CoLvlSelection")' size='6'>
								<?  
									$SqlCoLvl="select LevelId, LevelName from CtCourseLevel where EntryStat='E'";
									$ResCoLvl=fexecute($SqlCoLvl);
									while($GetCoLvl=farray_fetch($ResCoLvl))
									{
										$MultiLvlId = $GetCoLvl['LevelId'];
										$MultiLvlName = $GetCoLvl['LevelName'];
										$ArruserCoLvl = explode('|', $LevelId);
										?>
										<!-- <option value="<?=$MultiLvlId;?>"><?=$MultiLvlName;?></option> -->
										<option <? if(in_array($MultiLvlId,$ArruserCoLvl)){?> selected <?}?> value="<?=$MultiLvlId;?>"><?=$MultiLvlName;?></option>
									<? 
									} 
								?>
							<select>
						</div>
						<div class="form-group col-md-4" id="DivCourse">
							<label for="Course">Course<span style="color:red">*</span></label>
							<select name="ArrCoId[]" id="ArrCoId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivBranch","",".body_overlay","BranchSelection")' size='6'>
								<?
									$SqlCourse="select CfCoId, CoName from Courses where EntryStat='1'";
									$ResCourse=fexecute($SqlCourse);
									while($GetCourse=farray_fetch($ResCourse))
									{
										$MultiCfCoId = $GetCourse['CfCoId'];
										$MultiCoName = $GetCourse['CoName']; 
										$ArrUsrCo = explode('|', $CfCoId);
										?>
										<option <? if(in_array($MultiCfCoId,$ArrUsrCo)){?> selected <?}?> value="<?=$MultiCfCoId;?>"><?=$MultiCoName;?></option>
										
									<? 
									} 
								?>
							<select>
						</div>
					</div>
					<div class="row">
						<div class="form-group col-md-4" id="DivBranch">
							<label for="Course">Branch - Pattern</label>
							<select name="ArrBrId[]" id="ArrBrId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#colleges","",".body_overlay","CourseSelection")' size='6'>
								<?
								$SqlCourse="select CfBrId, concat(branch_name,' _ ',pattern_name) as BranchName from branch where EntryStat='1'";
								$ResCourse=fexecute($SqlCourse);
								while($GetCourse=farray_fetch($ResCourse))
								{
									$MultiCfBrId = $GetCourse['CfBrId'];
									$MultiBranchName = $GetCourse['BranchName']; 
									$ArrUsrBranch = explode('|', $CfBrId);
									?>
									<option <? if(in_array($MultiCfBrId,$ArrUsrBranch)){?> selected <?}?> value="<?=$MultiCfBrId;?>"><?=$MultiBranchName;?></option>
									
								<? 
								} 
								?>
							<select>
						</div>
						<div class="form-group col-md-4" id="colleges">
							<? select_college("","","","form-control input-sm chosen","","","","","1","","","1"); ?>
						</div>
						<div class="form-group col-md-2">
					        <label>First Name<span style="color:red">*</span></label>
					        <input type="text" name="fname" id="fname" value="<? echo $Fname;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label>Middle Name<span style="color:red">*</span></label>
					        <input type="text" name="mname" id="mname" value="<? echo $Mname;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label>Last Name<span style="color:red">*</span></label>
					        <input type="text" name="lname" id="lname" value="<? echo $Lname;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
							<label for="Username">Enter Mobile No.<span style="color:red">*</span></label>
							<input type="text" name="mob" id="mob" class="form-control input-sm" value="<? echo $MobNo;?>" placeholder="Enter Mobile No" maxlength='10' maxlength='10' onkeypress="return isNumber(event)" />
						</div>
					
						<div class="form-group col-md-4">
							<label for="Username">Enter Email Id<span style="color:red">*</span></label>
							<input type="email" name="emailid" id="emailid" class="form-control input-sm" value="<? echo $EmailId;?>" placeholder="Enter Eamil Id" />
						</div>
					</div>
					<div class="row">
						
						<div class="form-group col-md-2">
							<? select_gender(); ?>
						</div>
						<div class="form-group col-md-2">
							<label for="Username">Enter Username<span style="color:red">*</span></label>
							<input type="text" name="new_uname" id="new_uname" class="form-control input-sm"  value="<? echo $UsrName;?>" placeholder="Enter Username" onkeypress="return AvoidSpace(event);" />
						</div>
						<div class="form-group col-md-2">
							<label for="Password">Enter Password</label>
							<input type="password" name="Password" id="Password" maxlength="15"  value="<? echo $DecPass;?>" class="form-control input-sm" placeholder="Enter Password" required />
						</div>
						<div class="form-group col-md-2">
							<label for="Password">Confirm Password</label>
							<input type="password" name="CPassword" id="CPassword" maxlength="15" value="<? echo $DecPass;?>" class="form-control input-sm" placeholder="Re-enter Password" required />
						</div>
						<div class="form-group col-md-1" style="margin-top:29px;">
								<input type="checkbox" name="IsActive" id="IsActive" value="0" <?if($IsActive=="0"){?> checked <?}?>/><b> Deactivate</b>
						</div>
					</div>
					<div class="row">	
						<div class="form-group col-md-1" style="margin-top:23px;">
							<input style="width:100%" class="btn btn-primary btn-sm" type="button" value="Save"  name="btn_saves" id="btn_saves" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#ShowExams","",".body_overlay","CreateNewUser")'>
						</div>
						<div class="form-group col-md-1" style="margin-top:23px;">
							<input style="width:100%" class="btn btn-danger btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('univ_home.php');" value="Cancel">
						</div>
						<div class="form-group col-md-1" style="margin-top:23px;">
							<input style="width:100%" class="btn btn-success btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('NewUserList.php');" value="View User">
						</div>
					</div>
				</div>
			</div>
			<div id="ShowExams">
			</div>
			<div id="GenEmCode" class="table-responsive">
			</div>
		</div>
	</form>
</body>
<?
if($_GET['mode']=='edit')
{
	?><script>
	$("#btn_saves").val("Update");
	$('#btn_saves').attr('onclick','return ajax_combo3("NewUserCreationSave.php","#NewUser","#ShowExams","",".body_overlay","update_user","<? echo $Id;?>")');
</script>
<?
	$DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
	foreach($DisableFieldArray as $SingleField)
	{
		?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",false);</script><?
	}

	if($user_type=='R78' or $user_type=='R79' or $user_type=='OAE1')
	{
		$DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
		foreach($DisableFieldArray as $SingleField)
		{
			?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
		}
	}
	elseif($user_type=='R1' and FOOTER_MODE=='CMI' and PARAM_CONFIG_MODE!='BATU')
	{
		$DisableFieldArray=['ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
		foreach($DisableFieldArray as $SingleField)
		{
			?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
		}
	}
    elseif($user_type!='R1' and $user_type!='R77' and $user_type!='R81' and $user_type!='R82')
    {
        ?> <script type="text/javascript">$("#sel_college").prop("disabled",true);</script><?
    }
}?>

<script type="text/javascript">
$(".chosen").chosen();
</script>
<br><br><br>
</html><?
$TblArray=array('CtUserInfo');
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');

foreach($InfoSchem as $Key =>$Schem)
{
    if($Key=='Fname'){$Key='fname';}
    elseif($Key=='Mname'){$Key='mname';}
    elseif($Key=='Lname'){$Key='lname';}
    elseif($Key=='UsrName'){$Key='new_uname';}
    elseif($Key=='EmailId'){$Key='emailid';}
    ?> <script> $("#<? echo $Key?>").attr('maxlength','<? echo $Schem;?>');</script><?
}