
<?php
session_destroy();
session_unset();

require_once("./shared/config_new.php");
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_combobox.php");
require_once("./shared/combo.php");
require_once("./shared/table_config.php");
require_once("./shared/ParamConfig.php");
$dob=$_POST['dob'];
$sel_gender=$_POST['sel_gender'];
$mobile=$_POST['mobile'];
$adhar=$_POST['uid'];
$email=$_POST['email'];
$OTP_BASED_LOGIN=OTP_BASED_LOGIN;
if($_REQUEST['dev']=='1'){
	$_SESSION['abcd']="dev";
}?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="./css/style_lg.css" type="text/css" media="all">

<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script> -->
<script>
function ajax_combo1(ajax_php,form_name,element_id,spcl_value,message)
{
	$.ajax({
		type:"post",
		url:ajax_php.concat("?sel_stud="+spcl_value),
		data:$(form_name).serialize(),
		beforeSend: function() {
			$(".body_overlay").fadeIn();
		},
		success: function(response){
			$('.body_overlay').fadeOut("slow");
			$(element_id).html(response);
			if(response.indexOf("COLLEGE") > -1){ alert("College Registration Done Successfully...!");  window.location.assign("index.php");}
			if(response.indexOf("SUCCESS") > -1){ alert("Teacher Registration Done Successfully...!");  window.location.assign("index.php");}
			if(response.indexOf("FAIL") > -1){ alert("Failed To Register...!"); window.location.assign("index.php");}
		}
	});
}

function ajax_combo2(ajax_php,form_name,element_id,spcl_value,message)
{
	$.ajax({
		type:"post",
		url:ajax_php.concat("?sel_stud="+spcl_value),
		data:$(form_name).serialize(),
		beforeSend: function() {
			$(".body_overlay").fadeIn();
		},
		success: function(response){
			$('.body_overlay').fadeOut("slow");
			$(element_id).html(response);
			if(response.indexOf("SUCCESS") > -1){ alert("Your Username & Password Is Sent To Your Registered Mobile No. & Email Id.");  window.location.assign("index.php");}
			else if(response.indexOf("EMAIL") > -1){alert("Your Username & Password Is Sent To Your Registered Email Id.");  window.location.assign("index.php");}
			else if(response.indexOf("MOBILE") > -1){alert("Your Username & Password Is Sent To Your Registered Mobile No.");  window.location.assign("index.php");}
			if(response.indexOf("FAIL") > -1){ alert("Failed. Please Contact to MUHS...!"); window.location.assign("index.php");}
		}
	});
}

/* $(function () {
    $("a").not('#lnkLogOut').click(function () {
        window.onbeforeunload = null;
    });
    $(".btn").click(function () {
        window.onbeforeunload = null;
});
}); */
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 99999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
::placeholder {
  color: white;
  opacity: 1; /* Firefox */
}
#mydb, #mode{
	width: 90%;
    font-size: 14px;
    background: transparent;
    border: 1px solid gray;
    outline: none;
    margin-bottom: 26px;
    font-family: 'Quicksand', sans-serif;
}
/*.custom-label{
	    position: relative;
    left: -105px;
}*/
#login-form #outerDiv {
    width: 100%;
    height: 100vh !important;
    margin: -40px 0;
}
:-ms-input-placeholder { /* Internet Explorer 10-11 */
 color: white;
}

</style>
</head>
<body onunload="HandleOnClose()"> 
<div class="fluid-container">
<?include ("./shared/header_index_new.php");?>
<div class="body_overlay"><div><img src="images/loading11.gif" width="80px" height="80px"/></div></div>
</div>
<script type="text/javascript" language="JavaScript" src="./js/hash.js"></script>
<link href="./css/bootstrap-datepicker.css" rel="stylesheet">
<script src="./js/bootstrap-datepicker.js"></script>


<div class="container" id="login-form">

	<div class="center-div">
		<img src="images/book1.png" class="img-responsive">
	</div>
	<div class="flexbox-container">
	  <div class="flexbox-item fixed">
	    <div class="demo">
	    	<div class="col-sm-6" style="background:white;">
	    		<!--<div class="row">
					<div class="col-sm-5" style="width: 50%; float: left;">
						<h5>
							<u>
							<a href="#" data-toggle="modal" data-target="#myModalA" style="color: red;">
								<h4>Academic Contact Details</h4>
							</a>
							</u>
						</h5>
					</div>
					<div class="col-sm-5" style="width: 50%; float: left;">
						<h5>
							<u>
								<a href="#" data-toggle="modal" data-target="#myModalE" style="color: red;">
									<center><h4>Eligibility Contact Details</h4></center>
								</a>
							</u>
						</h5>
					</div>
				</div>-->
				<br>
	    		<p><b>Integrated University Management System</b></p>
	    		<p style="color:white;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
	    		<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
	    		
	    	</div>
	    	<div class="col-sm-6">
	    		<div id="outerDiv">
	    			<center>
	    				<h4>Login</h4>
	    				<br>
						<form action="login_check_new.php" method="POST" name="login" id="login" autocomplete="off">
						<!-- databases -->
						<label class="custom-label">Select Database</label>

						<?php 

							$sql = "SHOW DATABASES";
							sel_property("mydb",$sql,"Database","Database",$mydb,'0','1','',"form-control input-sm",$disabled);
						 ?>
					

						<!-- databases -->

						<!-- modes -->
						<label class="custom-label">Select Mode</label>
						<select name="mode" id="mode" class="form-control input-sm">
							<option value="">Mode</option>
							<?php  
								$modes = array('MUHS','MU','HBSU','KKSU','MGM','KLE','AHS','TU','YCMOU');
								foreach ($modes as $value) { ?>
									<option value="<?=$value;?>"><?=$value;?></option>
							<?	}
						?>
						</select>

						<!-- modes -->

							<!-- Uname Pass -->
							<input type="text" Name="uname_disp" placeholder="USERNAME" id="look" class="un"><input type="hidden" name="uname"><input type="hidden" name="uname_hsh">

							<input type="password" Name="upass" placeholder="PASSWORD" id="look" class="up">
							<input type="hidden" name="upass_hsh">
							<!-- Uname Pass -->


							<div class="aitssendbuttonw3ls">
								<input type="button" value="LOGIN" id="bt" onclick="chk_login();">
							</div>
							<br>
							
							<a href="#" data-toggle="modal" data-target="#myModal">Teacher Registration</a>
							<br>
							<a href="#" data-toggle="modal" data-target="#myModal2">Old Teacher Registration</a>
							<br>

							<a href="#" data-toggle="modal" data-target="#myModal5">Teacher Forget Password</a>
							<br>
							<a href="#" data-toggle="modal" data-target="#myModal3">Administrative User's Forget Password</a>
							
							<input style="color:white;" type="hidden" name="otp_disp" id="otp_disp" value="0" />		
						</form>
						<br>
						<p>Don't have an account? <a href="">Register Here</a></p>
					</center>
				</div>
	    	</div>
	    </div>
	  </div>
	</div>
    <!--<div class="w3layoutscontaineragileits" id="screen_login" style="width: 470px; height: 300px;background-color: transparent;">
		<form action="login_check.php" method="post" name="login" id="login" autocomplete="off">
			<input type="text" Name="uname_disp" placeholder="USERNAME" id="look" class="un"><input type="hidden" name="uname"><input type="hidden" name="uname_hsh">
			<input type="password" Name="upass" placeholder="PASSWORD" id="look" class="up"><input type="hidden" name="upass_hsh">
			
			<div class="aitssendbuttonw3ls">
				<input type="button" value="LOGIN" id="bt" onclick="return chk_login();">
			</div>
			
			<div align="left" style="margin-top:5px;">
				<a href="#" style="color:whitesmoke;align:left;float:left;" data-toggle="modal" data-target="#myModal">Teacher Registration</a>
				<a href="#" style="color:whitesmoke;align:right;float:right;" data-toggle="modal" data-target="#myModal2">Old Teacher Registration</a>
				<? include('mymodal.php');?>
				<? include('mymodal2.php');?>
			</div>
			<div align="left">
				<a href="#" style="color:whitesmoke;align:left;float:left;" data-toggle="modal" data-target="#myModal5">Teacher Forget Password</a>
				<a href="#" style="color:whitesmoke;align:right;float:right;" data-toggle="modal" data-target="#myModal3">Administrative User's Forget Password</a>
				<? //include('mymodal4.php');?>
				<? include('mymodal3.php');?>
				
				<? include('mymodal5.php');?>
			</div>
			
			<input style="color:white;" type="hidden" name="otp_disp" id="otp_disp" value="0" />		
		</form>
	</div>-->
	<!--<?if(PARAM_CONFIG_MODE=="MUHS"){?>
	<div class="w3layoutscontaineragileits" id="screen_login" style="width: 350px; height: 300px;background-color: transparent;">
		<br>
		<div align="left">
			<h5><u><a href="#" style="align:right;float:right;" data-toggle="modal" data-target="#myModalA">Academic Contact Details</a></u></h5>
		</div>
		<? include('ModelAcademic.php');?>
		<br>
		<div align="left">
			<h5><u><a href="#" style="align:right;float:right;" data-toggle="modal" data-target="#myModalE">Eligibility Contact Details</a></u></h5>
		</div>
		<? include('ModelEligibility.php');?>
	
	</div>
	
	<?}?>-->
</div>

							<? include('mymodal.php');?>
							<? include('mymodal2.php');?>
							<? include('mymodal3.php');?>
								
							<? include('mymodal5.php');?>

							<? include('ModelAcademic.php');?>
					<? include('ModelEligibility.php');?>
<div id="otp_dialog"></div>
<div id="final_login_stat"></div>
<div class="note" style="float:right; position:absolute; bottom:25px;">
	<b style="color:red">&nbsp;&nbsp;Note: </b><span style="color:white">Best viewed in Google Chrome browser.</span>
</div>
<? require_once ("./shared/footer.php"); ?>
<script type="text/javascript" src="./js/jquery-2.1.4.min.js"></script>
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./js/jquery.min.js"></script>
<script src="./bootstrap/js/bootstrap.min.js"></script>
<link href="./css/bootstrap-datepicker.css" rel="stylesheet">  
<script src="./js/jquery1.9.1.js"></script>
<script src="./js/ajax_js.js"></script>
<script src="./js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="jquery_confirm/dist/jquery-confirm.min.css">
<script src="jquery_confirm/dist/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="jquery_confirm/dist/jquery-confirm.min.css">
	<script src="jquery_confirm/dist/jquery-confirm.min.js"></script>

<script>
function CheckBrowser(){
	if (navigator.appName == 'Microsoft Internet Explorer' ||  !!(navigator.userAgent.match(/Trident/) || navigator.userAgent.match(/rv:11/)) || (typeof $.browser !== "undefined" && $.browser.msie == 1))
	{
		alert("This Software Does Not Supports Internet Explorer...!");
		window.location.href = 'https://google.com/';
		return false;
	}
}
CheckBrowser();


</script>
<script type="text/javascript" language="javascript">
$(document).ready(function()
{
	/*For Datepicker*/
	$('#dob').datepicker({
		autoclose: true,
		format: "dd-mm-yyyy"
		//format: "yyyy/mm/dd"
	});
});

function chk_login()
{
	var OTP_BASED_LOGIN='<? echo $OTP_BASED_LOGIN;?>';
	if(document.login.uname_disp.value=="")
    {
		//alert("Enter Username...!");
		$(".un").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter Username...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
    if(document.login.upass.value=="")
	{
		//alert("Enter Password...!");
		$(".up").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter Password...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
		document.login.uname_hsh.value=calcMD5(document.login.uname_disp.value);
		document.login.upass_hsh.value=calcMD5(document.login.upass.value);
		document.login.uname.value=base64_encode(document.login.uname_disp.value);
		document.login.upass.value=base64_encode(document.login.upass.value);
	if(OTP_BASED_LOGIN=='1')
	{
		ajax_combo3('./admin/ajax_admin.php','#login','#otp_dialog','','.body_overlay','btn_main_login');
	}
	else
	{
		document.login.action="login_check_new.php";
		document.login.submit();
	}
}
</script>
</body>
</html>