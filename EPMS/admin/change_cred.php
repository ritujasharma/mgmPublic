<?php 
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$GetOldPass=get_val_new("select upass from CtLogin where login_id='$login_id' limit 1","upass");
$uname=get_val_new("select uname from CtLogin where login_id='$login_id' limit 1","uname");
$GetLoginId=$login_id;
?>
<html>
<head>
<script>
function ajax_combo(ajax_php,form_name,element_id,spcl_value)
{
	$.ajax({
		type:"post",
		url:ajax_php.concat("?spcl_value="+spcl_value),
		data:$(form_name).serialize(),
		success: function(response){
			$(element_id).html(response);
			if(response.indexOf("Success1") > -1){ alert("Username Updated Successfully. Please Log In Again.");  window.location.assign("../shared/logout.php"); $('#res').hide();}
			if(response.indexOf("Success2") > -1){ alert("Password Updated Successfully. Please Log In Again.");  window.location.assign("../shared/logout.php"); $('#res').hide();}
			if(response.indexOf("Success3") > -1){ alert("Credentials Updated Successfully. Please Log In Again.");  window.location.assign("../shared/logout.php"); $('#res').hide();}
			if(response.indexOf("Fail") > -1){ alert("Something Went Wrong."); window.location.assign(".../shared/logout.php"); $('#res').hide();}
		}
	});
}

function disable()
{
	$( "#uname" ).prop( "disabled", true );
	$( "#new_uname" ).prop( "disabled", true );
	$( "#opassword" ).prop( "disabled", true );
	$( "#password" ).prop( "disabled", true );
	$( "#cpassword" ).prop( "disabled", true );
}

function ajax_en_dis(ajax_php,form_name,element_id,spcl_value)
{
	$( "#uname" ).prop( "disabled", true );
	$( "#new_uname" ).prop( "disabled", true );
	$( "#opassword" ).prop( "disabled", true );
	$( "#password" ).prop( "disabled", true );
	$( "#cpassword" ).prop( "disabled", true );
	
	var change_type=document.getElementById('change_type').value;
	if(change_type=='U')
	{
		$( "#uname" ).prop( "disabled", false );
		$( "#new_uname" ).prop( "disabled", false );
		$( "#opassword" ).prop( "disabled", true );
		$( "#password" ).prop( "disabled", true );
		$( "#cpassword" ).prop( "disabled", true );
	}
	
	if(change_type=='P')
	{
		$( "#uname" ).prop( "disabled", true );
		$( "#new_uname" ).prop( "disabled", true );
		$( "#opassword" ).prop( "disabled", false );
		$( "#password" ).prop( "disabled", false );
		$( "#cpassword" ).prop( "disabled", false );
	}
	
	if(change_type=='UP')
	{
		$( "#uname" ).prop( "disabled", false );
		$( "#new_uname" ).prop( "disabled", false );
		$( "#opassword" ).prop( "disabled", false );
		$( "#password" ).prop( "disabled", false );
		$( "#cpassword" ).prop( "disabled", false );
	}
}
</script>
</head>
<body onload="return disable();">
<form name="change_cred" id="change_cred" method="post" autocomplete="off">
<div class="container">
	<div class="col-md-8 col-md-offset-2">
		<div class="well" style="margin-top:20px;height:400px;"><legend class="text-center font-weight-bold"><font size="5">Change Credentials</font></legend>
			<form name="change_pass" id="change_pass" method="POST" autocomplete="off">
				<div class="form-group col-md-6">
					<label for="Username">Enter Change Type</label>
					<select name="change_type" id="change_type" class="form-control input-sm" onchange="ajax_en_dis('','#change_cred','#res','')">
						<option value="">Select</option>
						<!--<option value="U">Change Username</option>-->
						<option value="P">Change Password</option>
						<!--<option value="UP">Change Username & Password</option>-->
					<select>
				</div>
				<div class="form-group col-md-6">
					<label for="Username">Enter Old Username</label>
					<input type="text" name="uname" id="uname" class="form-control input-sm" placeholder="Enter Username" />
				</div>
				<div class="form-group col-md-6">
					<label for="Username">Enter New Username</label>
					<input type="text" name="new_uname" id="new_uname" class="form-control input-sm" placeholder="Enter Username" />
				</div>
				
				<div class="form-group col-md-6">
					<label for="Password">Enter Old Password</label>
					<input type="password" name="opassword" id="opassword" maxlength="20" class="form-control input-sm" placeholder="Enter Old Password" required />
				</div>
				<div class="form-group col-md-6">
					<label for="Password">Enter New Password</label>
					<input type="password" name="password" id="password" maxlength="15" class="form-control input-sm" placeholder="Enter Password" required />
				</div>
				
				<div class="form-group col-md-6">
					<label for="Password">Confirm Password</label>
					<input type="password" name="cpassword" id="cpassword" maxlength="15" class="form-control input-sm" placeholder="Re-enter Password" required />
				</div>
				<input type="hidden" name="hid_uname" id="hid_uname" value="<? echo $uname;?>">
				<input type="hidden" name="hid_epass" id="hid_epass" value="<? echo $GetOldPass;?>">
				<input type="hidden" name="hid_logid" id="hid_logid" value="<? echo $GetLoginId;?>">
				<div class="col-md-12 col-md-offset-0" id="res" style="height:10px;"></div>
				<div class="form-group col-md-6" style="margin-top:23px;">
					<button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick="ajax_combo('change_cred_save.php','#change_cred','#res','')">Submit</button>
                </div>
			</form>
		</div>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>