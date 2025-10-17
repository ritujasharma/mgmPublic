<?php 
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<script>

function check() 
{
	var html_elements = ['opassword','password','cpassword'];
	var html_captions = ['Old Password','New Password','Confirm Password'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Enter " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
	
	document.change_cred.action="change_pw_save.php";
	return true;
}
</script>
</head>
<body onload="changeHashOnLoad();">
<form name="change_cred" id="change_cred" method="post" autocomplete="off">
<div class="container">
	<div class="col-md-8 col-md-offset-2">
		<div class="well" style="margin-top:20px;height:400px;"><legend class="text-center font-weight-bold"><font size="5">Change Password</font></legend>
			<form name="change_pass" id="change_pass" method="POST" autocomplete="off">
		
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
				<div class="col-md-12 col-md-offset-0" id="res" style="height:10px;"></div> 
				<div class="form-group col-md-6" style="margin-top:23px;">
					<button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return check();">Submit</button>
					<a href="../admin/stu_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a> 
                </div>
			</form>
		</div>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>