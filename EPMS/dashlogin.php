<script>
function CheckBrowser(){
	if (navigator.appName == 'Microsoft Internet Explorer' ||  !!(navigator.userAgent.match(/Trident/) || navigator.userAgent.match(/rv:11/)) || (typeof $.browser !== "undefined" && $.browser.msie == 1))
	{
		alert("This Software Does Not Supports Internet Explorer...!");
		window.location.href = 'https://muhs.ac.in/';
		return false;
	}
}
CheckBrowser();


</script>
<?php
session_destroy();
session_unset();
require_once("./shared/config.php");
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


:-ms-input-placeholder { /* Internet Explorer 10-11 */
 color: white;
}

</style>
</head>
<body onunload="HandleOnClose()"> 
<div class="fluid-container">
<?include ("./shared/header_index.php");?>
<div class="body_overlay"><div><img src="images/loading11.gif" width="80px" height="80px"/></div></div>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
</div>
<script type="text/javascript" language="JavaScript" src="./js/hash.js"></script>
<link href="./css/bootstrap-datepicker.css" rel="stylesheet">
<script src="./js/bootstrap-datepicker.js"></script>
<div class="container" id="sn">
    <div class="w3layoutscontaineragileits" id="screen_login" style="width: 470px; height: 300px;background-color: transparent;">
	<!--<h2 style="color:white; font-size: 20px;">Login</h2>-->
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
				<!--<a href="#" style="color:black;align:left;float:left;" data-toggle="modal" data-target="#myModal4">College Registration</a>-->
				<a href="#" style="color:whitesmoke;align:left;float:left;" data-toggle="modal" data-target="#myModal5">Teacher Forget Password</a>
				<a href="#" style="color:whitesmoke;align:right;float:right;" data-toggle="modal" data-target="#myModal3">Administrative User's Forget Password</a>
				<? //include('mymodal4.php');?>
				<? include('mymodal3.php');?>
				
				<? include('mymodal5.php');?>
			</div>
			
			<input style="color:white;" type="hidden" name="otp_disp" id="otp_disp" value="0" />		
		</form>
	</div>
	<?if(PARAM_CONFIG_MODE=="MUHS"){?>
	<div class="w3layoutscontaineragileits" id="screen_login" style="width: 350px; height: 300px;background-color: transparent;">
		<br>
		<div align="left" style="color:#ffffff;">
			<h5><u><a href="#" style="color:#ffffff;align:right;float:right;" data-toggle="modal" data-target="#myModalA">Academic Contact Details</a></u></h5>
		</div>
		<? include('ModelAcademic.php');?>
		<br>
		<div align="left" style="color:#ffffff;">
			<h5><u><a href="#" style="color:#ffffff;align:right;float:right;" data-toggle="modal" data-target="#myModalE">Eligibility Contact Details</a></u></h5>
		</div>
		<? include('ModelEligibility.php');?>
	
		
		<!-- <div align="left" style="color:#ffffff;">
			<h4><u>Contact Numbers</u></h4>
		</div>
		<div align="left" style="color:#ffffff;">
			<h6>Academic Medical Faculty : <br><b>(0253) 2539234, academic1@muhs.ac.in</b></h6>
			<h6>Academic Dental Faculty : <br><b>(0253) 2539192, academic1@muhs.ac.in</b></h6>
			<h6>Academic Ayurved / Unani  Faculty : <br><b>(0253) 2539235, academic1@muhs.ac.in</b></h6>
			<h6>Academic Homoepathy Faculty : <br><b>(0253) 2539247, academic2@muhs.ac.in</b></h6>
			<h6>Academic Allied Faculty : <br><b>(0253) 2539198, 2539200, academic2@muhs.ac.in</b></h6>
		</div> -->
	</div>
	
	<?}?>
</div>
<div id="otp_dialog"></div>
<div id="final_login_stat"></div>
<div style="float:right; position:absolute; bottom:25px;">
	<b style="color:red">&nbsp;&nbsp;Note: </b><span style="color:black">Best viewed in Google Chrome browser.</span>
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
	//ajax_combo3('./admin/ajax_admin.php','#login','#otp_dialog','','.body_overlay','btn_main_login');
	document.login.action="dashlogin_chk.php";
	document.login.submit();
	return true;
}
</script>
</body>
</html>