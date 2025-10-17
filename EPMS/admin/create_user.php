<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$session_cgid=$_SESSION['CgId'];
?>
<html>
<head>
<script src="../js/ajax_js.js"></script>
<!-- Js file included (mamta) -->
<script src="../js/JsFunctions.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<script>
$(document).ready(function()
{
    $("#user_type").change(function(){
        $("#sel_faculty").val('');
        $("#sel_college").val('');
        $("#UsrDeptId").val('');
    });

    // $("#sel_faculty").change(function(){
    //     var user_type=document.getElementById('user_type').value;
	// 	if(user_type=='R1')
	// 	{
	// 		ajax_combo3("create_user_save.php","#create_user","#colleges","",".body_overlay","colleges");
	// 	}
    // });

});
function disable()
{
	changeHashOnLoad();
	$( "#user_type" ).prop( "disabled", false );
}

function ajax_en_dis(ajax_php,form_name,element_id,spcl_value)
{
	var user_type=document.getElementById('user_type').value;
	$("#fname").val("");
	$("#mname").val("");
	$("#lname").val("");
	$("#sel_gender").val("");
	$("#mob").val("");
	$("#emailid").val("");
	$("#new_uname").val("");
	$("#password").val("");
	$("#cpassword").val("");
	$("#FcId").val("");
	$("#CgId").val("");
	$("#new_uname").attr("disabled",false);
	$("#password").attr("disabled",false);
	$("#cpassword").attr("disabled",false);
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("create_user_save.php","#create_user","#res","",".body_overlay","save_user","<? echo $Id;?>")');
	
	if(user_type=='R2')
	{
		$("#create_user :input").attr("disabled", false);
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty");
		ajax_combo3("create_user_save.php","#create_user","#div_colvl","",".body_overlay","role_courselvl");
		$("#sel_faculty" ).attr( "disabled", false );
		$("#LevelId" ).attr( "disabled", false );
		$("#UsrDeptId" ).attr( "disabled", false );
	    $("#sel_college" ).attr( "disabled", true );
	}
    else if(user_type=='R1')
	{
		$("#create_user :input").attr("disabled", false);
		//ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_college");
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty");
		$("#sel_faculty" ).attr( "disabled", false );
		$("#UsrDeptId" ).attr( "disabled", false );
		$("#LevelId" ).attr( "disabled", true );
	    $("#sel_college" ).attr( "disabled", false );
	}
	else if(user_type=='R3')
	{
		$("#create_user :input").attr("disabled", false);
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty");
		ajax_combo3("create_user_save.php","#create_user","#div_colvl","",".body_overlay","role_courselvl");
		$("#sel_faculty" ).attr( "disabled", false );
		$("#LevelId" ).attr( "disabled", false );
		$("#UsrDeptId" ).attr( "disabled", false );
	    $("#sel_college" ).attr( "disabled", true );
	}
	else if(user_type=='R4' || user_type=='R23' || user_type=='R24')
	{
		$("#create_user :input").attr("disabled", false);
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty");
		$("#sel_faculty" ).attr( "disabled", false );
		$("#LevelId" ).attr( "disabled", true );
		$("#UsrDeptId" ).attr( "disabled", false );
	    $("#sel_college" ).attr( "disabled", true );
	}
	else if(user_type=='R5')
	{
		$("#create_user :input").attr("disabled", true);
		//$("#create_user :select").attr("disabled", true);
		$("#user_type" ).attr( "disabled", false );
	}
    else
    {
        $("#sel_faculty" ).attr( "disabled", true );
		$("#LevelId" ).attr( "disabled", true );
	    $("#sel_college" ).attr( "disabled", true );
		$("#UsrDeptId" ).attr( "disabled", true );
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_other");
    }
}

function AvoidSpace(event) {
    var k = event ? event.which : window.event.keyCode;
    if (k == 32) return false;
}

</script>
</head>
<body onload="return disable();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="create_user" id="create_user" method="post" autocomplete="off">
<div class="container-fluid">
	<div class="col-md-12">
		<div class="well" style="margin-top:20px;height:500px;"><legend class="text-center font-weight-bold"><font size="5"><? if ($_SESSION['CgId']) {
				echo "Change Mobile Number and Email-Id";}else{ echo "Create New User";} ?></font></legend>
			<form name="change_pass" id="change_pass" method="POST" autocomplete="off">
				<? if (!$_SESSION['CgId']) {
							//$condition=" and id='31'"; ?>
				<div class="row">
					<div class="form-group col-md-2">
						<? 
						select_login_type('1',$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_en_dis("","#change_cred","#res","")');?>
					</div>
					<div class="form-group col-md-2" id="div_depttyp">
						<? $sql="select UsrDeptId, UsrDeptName from ". TABLE_USR_DEPT ." where UsrDeptType='U'";?>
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
					</div>
					<div class="form-group col-md-2" id="div_fac">
						<? select_faculty("","","","","form-control input-sm",$disabled,''); ?>
					</div>
					<div class="form-group col-md-2" id="div_colvl">
						<? select_level("","","","","form-control input-sm","","Course Level","LevelId","LevelId",""); ?>  
					</div>
					<div class="form-group col-md-4" id="colleges">
					<? select_college("","","","form-control input-sm chosen","","","",""); ?>
					</div>

				</div><? } ?>
				<div class="row">
					<div class="form-group col-md-3">
						<label for="Username">Enter First Name</label>
						<input type="text" name="fname" id="fname" value="<? echo $Fname;?>" class="form-control input-sm" placeholder="Enter First Name" />
					</div>
					<div class="form-group col-md-3">
						<label for="Username">Enter Middle Name</label>
						<input type="text" name="mname" id="mname" value="<? echo $Mname;?>" class="form-control input-sm" placeholder="Enter Middle Name" />
					</div>
					<div class="form-group col-md-3">
						<label for="Username">Enter Last Name</label>
						<input type="text" name="lname" id="lname" value="<? echo $Lname;?>" class="form-control input-sm" placeholder="Enter Last Name" />
					</div>

					<div class="form-group col-md-3">
						<? select_gender(); ?>
					</div>
				</div>

				<div class="row">
					<div class="form-group col-md-3">
						<label for="Username">Enter Mobile No.</label>
						<input type="text" name="mob" id="mob" class="form-control input-sm" placeholder="Enter Mobile No" maxlength='10' onkeypress="return isNumber(event)" />
					</div>
					<div class="form-group col-md-6">
						<label for="Username">Enter Email Id</label>
						<input type="email" name="emailid" id="emailid" class="form-control input-sm" placeholder="Enter Eamil Id" />
					</div>

					<div class="form-group col-md-3">
						<label for="Username">Enter New Username</label>
						<input type="text" name="new_uname" id="new_uname" class="form-control input-sm" placeholder="Enter Username" onkeypress="return AvoidSpace(event);" />
					</div>
				</div>

				<div class="row">
					<div class="form-group col-md-3">
						<label for="Password">Enter New Password</label>
						<input type="password" name="password" id="password" maxlength="15" class="form-control input-sm" placeholder="Enter Password" required />
					</div>
					
					<div class="form-group col-md-3">
						<label for="Password">Confirm Password</label>
						<input type="password" name="cpassword" id="cpassword" maxlength="15" class="form-control input-sm" placeholder="Re-enter Password" required />
					</div>
					
					<div class="form-group col-md-3" style="margin-top:29px;">
						<input type="checkbox" name="IsActive" id="IsActive" value="0" /><b>Click Here To Deactivate User...!</b>
					</div>
					
					<div class="form-group col-md-1" style="margin-top:23px;">
						<input style="width:100%" class="btn btn-primary btn-sm" type="button" value="Save"  name="btns_save" id="btns_save" onclick='ajax_combo3("create_user_save.php","#create_user","#res","",".body_overlay","save_user")'>
					</div>
					<div class="form-group col-md-1" style="margin-top:23px;">
						<input style="width:100%" class="btn btn-danger btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('univ_home.php');" value="Cancel">
					</div>
					<div class="form-group col-md-1" style="margin-top:23px;">
						<input style="width:100%" class="btn btn-success btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('user_list.php');" value="View User">
					</div>
				</div>
				<div class="row">
					<div class="col-md-12 col-md-offset-0" id="res" style="height:10px;"></div>
				</div>
			</form>
		</div>
	</div>
</div>
</form>
<? 
if ($_SESSION['CgId']) { ?>
	<script type="text/javascript">
		$("#fname" ).attr( "disabled", true );
		$("#mname" ).attr( "disabled", true );
		$("#lname" ).attr( "disabled", true );
		$("#sel_gender" ).attr( "disabled", true );
	</script>
<?	}
?>
</body>
<?php 
require_once("../shared/footer.php"); 
if ($_SESSION['CgId']) 
{
	$mode="edit1";
	//$user_type="";
	if ($mode=="edit1" and $_GET['mode']!='edit') 
	{?>
		<script type="text/javascript">
			$("#btn_save").prop("disabled",true);
		</script>
	<?}
}

if($_GET['mode']=='edit')
{
	$Id=$_GET['id'];
	$user_type=$_GET['user_type'];
	if($user_type!='R5' and $user_type!='R25')
	{
		$SqlUser="select * from CtUserInfo where Id='$Id' limit 1";
		$ResUser=fexecute($SqlUser);
		$DataUser=farray_fetch($ResUser);
		extract($DataUser);
		$DecPass=base64_decode($EncPass);
		$HtmlEleArray=['UsrDeptId','user_type','sel_faculty','sel_college','fname','mname','lname','sel_gender','mob','emailid','new_uname','password','cpassword'];
		$PhpArray=['UsrDeptId','UsrRole','FcId','CgId','Fname','Mname','Lname','Gender','MobNo','EmailId','UsrName','DecPass','DecPass'];
		
		
		?><script>$("#IsActive").prop("checked", false);</script><?
		if($IsActive=="0")
		{
			?><script>$("#IsActive").prop("checked", true);</script><?
		}
	}
	if($user_type=='R5')
	{
		$SqlUser="select * from TeacherProfile where TId='$Id' limit 1";
		$ResUser=fexecute($SqlUser);
		$DataUser=farray_fetch($ResUser);
		extract($DataUser);
		$HtmlEleArray=['UsrDeptId','sel_faculty','sel_college','fname','mname','lname','sel_gender','mob','emailid','new_uname','password','cpassword'];
		$PhpArray=['UsrDeptId','CfFacId','CgId','FullName','MiddleName','LastName','Gender','Mobile','EmailId','UsrName','EncPass','EncPass'];
		
		?><script>$("#user_type").val("R5");$("#IsActive").prop("disabled", true);</script><?
	}
	
	foreach($PhpArray as $key => $Value)
	{
		?><script>$("#<? echo $HtmlEleArray[$key];?>").val("<? echo $$Value; ?>");</script><?
	}
	
	
	
	if($user_type=='R2' or $user_type=='R3')
	{
		?><script>
		$("#UsrDeptId" ).attr( "disabled", true );
		$("#sel_faculty").attr("disabled",false); 
		$("#LevelId").attr("disabled",false); 
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty",<? echo $Id; ?>);
		ajax_combo3("create_user_save.php","#create_user","#div_colvl","",".body_overlay","role_courselvl",<? echo $Id; ?>);
		ajax_combo3("create_user_save.php","#create_user","#div_depttyp","",".body_overlay","role_depttyp",<? echo $Id; ?>);
		$("#sel_college").attr("disabled",true);
		</script><?
	}
	elseif($user_type=='R1')
	{
		?><script>
		$("#UsrDeptId" ).attr( "disabled", false );
		$("#LevelId").attr("disabled",true); 
		$("#sel_college").attr("disabled",true);
		ajax_combo3("create_user_save.php","#create_user","#div_depttyp","",".body_overlay","role_depttyp",<? echo $Id; ?>);
		//ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_single_faculty",<? //echo $Id; ?>);
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty",<? echo $Id; ?>);
		</script><?
	}
	elseif($user_type=='R4' or $user_type=='R23' or $user_type=='R24')
	{
		?><script>
		ajax_combo3("create_user_save.php","#create_user","#div_fac","",".body_overlay","role_faculty",<? echo $Id; ?>);
		$("#UsrDeptId" ).attr( "disabled", false );
		$("#LevelId").attr("disabled",true); 
		$("#sel_faculty").attr("disabled",false);
		$("#sel_college").attr("disabled",true);
		ajax_combo3("create_user_save.php","#create_user","#div_depttyp","",".body_overlay","role_depttyp",<? echo $Id; ?>);
		</script><?
	}
	else
	{
		?><script>
		$("#UsrDeptId" ).attr( "disabled", true );
		$("#LevelId").attr("disabled",true); 
		$("#sel_faculty").attr("disabled",true);
		$("#sel_college").attr("disabled",true);
		</script><?
	}
	
	$HtmlEleArrays2=['new_uname','password','cpassword'];
	if($user_type=='R1')
	{
		$HtmlEleArrays2=['new_uname'];
	}
	
	foreach($HtmlEleArrays2 as $key => $Values2)
	{
		?><script>$("#<? echo $Values2;?>").attr("disabled",true);</script><?
	}
	?>
	<script>$("#btns_save").val("Update");
	$('#btns_save').attr('onclick','return ajax_combo3("create_user_save.php","#create_user","#res","",".body_overlay","update_user","<? echo $Id;?>")');
	</script>
<?
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<br><br><br>
</html>