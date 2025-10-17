<?php

session_start();
$_SESSION["a1"] = "LOGGED";
session_destroy();
session_unset();

require_once("./shared/config.php");
require_once("./shared/funclib/func_fetch.php");
require_once("./shared/funclib/func_combobox.php");
require_once("./shared/combo.php");
require_once("./shared/table_config.php");
require_once("./shared/ParamConfig.php");

$IsCaptcha = CAPTCHA_MODE;
// $IsCaptcha = 'off';
$dob=$_POST['dob'];
$sel_gender=$_POST['sel_gender'];
$mobile=$_POST['mobile'];
$adhar=$_POST['uid'];
$email=$_POST['email'];
$OTP_BASED_LOGIN=OTP_BASED_LOGIN;
if($_REQUEST['dev']=='1')
{
	$_SESSION['abcd']="dev";
}

$AppName="Integrated University Management System";
if(FOOTER_MODE=='SMB')
{
	$AppName="University Management System";
}

if(PARAM_CONFIG_MODE=='DYPL')
{
	$AppName="College Management System";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="shortcut icon" href="<?echo UNIVERSITY_LOGO_FRONT;?>">
<link rel="stylesheet" href="./css/style_lg.css" type="text/css" media="all">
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
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 99999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
::placeholder {
  color: black;
  opacity: 1; /* Firefox */
}


:-ms-input-placeholder { /* Internet Explorer 10-11 */
 color: black;
}
.look
{
	width: 90%;
    padding: 15px 10px 15px;
    font-size: 14px;
    background: transparent;
    border: 1px solid gray;
    outline: none;
    margin-bottom: 26px;
    font-family: 'Quicksand', sans-serif;
}
</style>
</head>

<body onunload="HandleOnClose()"> 
<form action="login_check.php" method="post" name="login" id="login" autocomplete="off">
<div class="fluid-container">
<?include ("./shared/header_index.php");?>
<div class="body_overlay"><div><img src="images/loading11.gif" width="80px" height="80px"/></div></div>
</div>
<script type="text/javascript" language="JavaScript" src="./js/hash.js"></script>
<link href="./css/bootstrap-datepicker.css" rel="stylesheet">
<script src="./js/bootstrap-datepicker.js"></script>
<?
if (PARAM_CONFIG_MODE=='MUHS') 
{
	$kmisdis="display:block;";
	?><style type="text/css">	body{background-image: url("images/Muhs_Front.jpg");}</style><?
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
	$kmisdis="display:block;";
	?>
	<style type="text/css"> body{background-image: url("images/mgm-entrance.jpg");}</style>
<?	}
elseif (PARAM_CONFIG_MODE=='KIMS_KARAD') 
{
	$kmisdis="display:block;";
	?>
	<style type="text/css"> body{background-image: url("images/kims_karad.jpg");}</style>
<?
}
elseif (PARAM_CONFIG_MODE=='DYPL') 
{
	$kmisdis="display:block;";
	?>
	<style type="text/css"> body{background-image: url("images/D_Y_Patil.jpg");}</style>
<?
}
else
{
	$kmisdis="display:block;";
}
?>
<div class="container" id="login-form">

	<div class="center-div">
		<img src="images/book1.png" class="img-responsive">
	</div>
	<div class="flexbox-container">
	  <div class="flexbox-item fixed">
	    <div class="demo">
	    	<div class="col-sm-6" style="background:white;">
				<br>
	    		<p><b><?php echo $AppName; ?></b></p>
	    		<?php
	    		$GetSession=get_val("select SnNo from Sessions where SnAdmStat='1' limit 1","SnNo");
	    		$SqlFetch="select Title,Body,Attachments from HomeNotificationMaster where UserType='1' and NotificationStatus='1' and Session='$GetSession' and Fromdate < NOW() and ToDate > NOW() ORDER BY OrderBy Asc";
		        $ResFetch=fexecute($SqlFetch);
		        while($GetFetch=farray_fetch($ResFetch))
		        {
		            extract($GetFetch);
		            ?>
		            <h3><?php echo $Title; ?></h3>
		            <p><?php echo $Body; ?></p>
		          <?php 
		            $doc = explode("|",$Attachments);
		            foreach ($doc as $value) 
		            { ?>
		            	<a href="uploads/NotificationDoc/<?php echo $value; ?>"><?php echo $value; ?></a><br>
		            <?php 
		            }
		        }
	    		?>
	    	</div>
	    	<div class="col-sm-6">
	    		<div id="outerDiv">
	    			<center>
	    				<h4>Login</h4>
	    				<br>
							<input type="text" Name="uname_disp" placeholder="USERNAME" id="look" class="un"><input type="hidden" name="uname"><input type="hidden" name="uname_hsh">
							<input type="password" Name="upass" placeholder="PASSWORD" id="look" class="up"><input type="hidden" name="upass_hsh">
							
							<?php 
							if ($IsCaptcha == 'on') 
							{
								?>
								<div class="form-group clearfix">
									<label>Verification Code</label>
									&nbsp;&nbsp;<img id="capImg" src="captcha.php" >
									<img src="./images/refresh.jpg" width="25" alt="" id="refresh"/>
								</div> 

								<div class="form-group">
									<input type="text" name="vercode" id="vercode" class="look" placeholder="Verfication Code" required="required">
								</div>
								<?php
							}
							?>
							<div class="aitssendbuttonw3ls">
								<input type="button" value="LOGIN" id="bt" onclick="return chk_login();">
							</div>
							<br>
							<?php 
							//if (PARAM_CONFIG_MODE != 'SSUHS' and PARAM_CONFIG_MODE != 'MGM'){
							if (PARAM_CONFIG_MODE != 'SSUHS' ){
								 ?>
							<a class="TchProfLinks" style="<?echo $kmisdis;?>" href="#" data-toggle="modal" data-target="#myModal">Teacher Registration</a>
							<br>
							<a class="TchProfLinks" style="<?echo $kmisdis;?>" href="#" data-toggle="modal" data-target="#myModal2">Old Teacher Registration</a>
							<br>
							<a class="TchProfLinks" style="display:none;" href="#" data-toggle="modal" data-target="#myModal5">Teacher Forget Password</a>
							
							<a href="#" data-toggle="modal" data-target="#myModal3">Administrative User's Forget Password</a>	
							<?php } ?>
							<input style="color:white;" type="hidden" name="otp_disp" id="otp_disp" value="0" />		
					</center>
				</div>
	    	</div>
	    </div>
	  </div>
	</div>
	
</div>
<? if(PARAM_CONFIG_MODE=='MUHS'){ ?><script>$(".TchProfLinks").css("display","block")</script><?php }?>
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
<!-- <link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css"> 
<script src="./js/jquery.min.js"></script> -->
<script src="./bootstrap/js/bootstrap.min.js"></script>
<link href="./css/bootstrap-datepicker.css" rel="stylesheet">  
<script src="./js/jquery1.9.1.js"></script>
<script src="./js/ajax_js.js"></script>
<script src="./js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="./jquery_confirm/dist/jquery-confirm.min.css">
<script src="./jquery_confirm/dist/jquery-confirm.min.js"></script>

<script type="text/javascript" language="javascript">
$(document).ready(function()
{
	/*For Datepicker*/
	$('#dob').datepicker({
		autoclose: true,
		format: "dd-mm-yyyy"
		//format: "yyyy/mm/dd"
	});

	$('img#refresh').click(function() {  
		change_captcha();
	});
});
function change_captcha()
{
	document.getElementById('capImg').src="./captcha.php";
}
function chk_login()
{
	var OTP_BASED_LOGIN='<? echo $OTP_BASED_LOGIN;?>';
	var IsCaptcha='<? echo $IsCaptcha;?>';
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

	if(IsCaptcha == 'on')
	{
		if(document.login.vercode.value=="")
		{
			//alert("Enter Password...!");
			$("#vercode").focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please Enter Verification Code...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}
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
		document.login.action="login_check.php";
		document.login.submit();
		return true;
	}
	
	
}
</script>
</form>
</body>
</html>