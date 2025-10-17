<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
if($CgCode){
	$sel_college=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");
	$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
}
?>
<html>
<head>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<script>
$(document).ready(function()
{
    $("#sel_faculty" ).prop( "disabled", true );
	$("#sel_college" ).prop( "disabled", true );
});

function AvoidSpace(event) {
    var k = event ? event.which : window.event.keyCode;
    if (k == 32) return false;
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="create_user" id="create_user" method="post" autocomplete="off">
<div class="container">
	<div class="col-md-10 col-md-offset-1 well">
		<legend class="text-center font-weight-bold"><font size="5">Contact Person Information</font></legend>
		<form name="change_pass" id="change_pass" method="POST" autocomplete="off">
			<div class="form-group col-md-3">
				<label for="Username">User Type</label>
				<select name="user_type" id="user_type" class="form-control input-sm">
					<option value="">Select</option>
					<option value="CCR">Result</option>
					<option value="CCE">Eligibility</option>
					<option value="CCA">Academic</option>
					<option value="CCEX">Exam</option>
				<select>
			</div>
			<div class="form-group col-md-3">
				<? select_faculty("","","","","form-control input-sm",$disabled,''); ?>
				<input type="hidden" name="hid_facid" id="hid_facid" value="<?echo $sel_faculty;?>" />
			</div>
			<div class="form-group col-md-6" id="colleges">
				<? select_college("","","","form-control input-sm","","","",""); ?>
				<input type="hidden" name="hid_cgid" id="hid_cgid" value="<?echo $sel_college;?>" />
			</div>
			<div class="form-group col-md-4">
				<label for="Username">Enter First Name</label>
				<input type="text" name="fname" id="fname" class="form-control input-sm" placeholder="Enter First Name" />
			</div>
			<div class="form-group col-md-4">
				<label for="Username">Enter Middle Name</label>
				<input type="text" name="mname" id="mname" class="form-control input-sm" placeholder="Enter Middle Name" />
			</div>
			<div class="form-group col-md-4">
				<label for="Username">Enter Last Name</label>
				<input type="text" name="lname" id="lname" class="form-control input-sm" placeholder="Enter Last Name" />
			</div>

			<div class="form-group col-md-3">
				<? select_gender(); ?>
			</div>
			<div class="form-group col-md-3">
				<label for="Username">Enter Mobile No.</label>
				<input type="number" name="mob" id="mob" class="form-control input-sm" placeholder="Enter Mobile No" maxlength='10'/>
			</div>
			<div class="form-group col-md-6">
				<label for="Username">Enter Email Id</label>
				<input type="email" name="emailid" id="emailid" class="form-control input-sm" placeholder="Enter Eamil Id" />
			</div>

			<!-- <div class="form-group col-md-3">
				<label for="Username">Enter New Username</label>
				<input type="text" name="new_uname" id="new_uname" class="form-control input-sm" placeholder="Enter Username" onkeypress="return AvoidSpace(event);" />
			</div>
			<div class="form-group col-md-3">
				<label for="Password">Enter New Password</label>
				<input type="password" name="password" id="password" maxlength="15" class="form-control input-sm" placeholder="Enter Password" required />
			</div>
			
			<div class="form-group col-md-3">
				<label for="Password">Confirm Password</label>
				<input type="password" name="cpassword" id="cpassword" maxlength="15" class="form-control input-sm" placeholder="Re-enter Password" required />
			</div> -->
			<div class="form-group col-md-6" style="margin-top:10px;">
				<button style="margin-top:05px;" class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='ajax_combo3("CreateContactPersonSave.php","#create_user","#res","",".body_overlay","save_user")' >Submit</button>
				<button style="margin-top:05px;" class="btn btn-danger btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('univ_home.php');">Cancel</button>

				<button style="margin-top:05px;" class="btn btn-success btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('contact_user_list.php');">View Contact List</button>
			</div>
			<div class="col-md-12 col-md-offset-0" id="res" style="height:10px;"></div>
		</form>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>