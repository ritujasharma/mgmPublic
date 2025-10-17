<?
session_start();
$_SESSION["a1"] = "LOGGED";
session_destroy();
require_once("./shared/config.php");
require_once("./shared/ParamConfig.php");

function get_val($str,$column_name)
{
	global $conn;
	$resultstr=$conn->query($str);//. " limit 1");
	if($resultstr)
	{
		while($myrow1=mysqli_fetch_array($resultstr))
		{
			 $m_name=$myrow1[$column_name];
		}
	}
	return $m_name;
}

$AppName="Integrated University Management System";
if(FOOTER_MODE=='SMB')
{
	$AppName="University Management System";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="./css/style_lg.css" type="text/css" media="all">
<script type="text/javascript" language="javascript">
function chk_login()
{
	if(document.stu_login.uname_disp.value=="")
    {
	  alert("Enter Username...!");
	  return false;
	}
	
    if(document.stu_login.upass.value=="")
	{
		alert("Enter Password...!");
		return false;
	}

	document.stu_login.uname_hsh.value=calcMD5(document.stu_login.uname_disp.value);
	document.stu_login.upass_hsh.value=calcMD5(document.stu_login.upass.value);
	document.stu_login.uname.value=base64_encode(document.stu_login.uname_disp.value);
	document.stu_login.upass.value=base64_encode(document.stu_login.upass.value);
	document.stu_login.action="./stu_login_chk.php";
	return true;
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
		}
	});
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 99999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
::placeholder {
  color: white;
  opacity: 1; /* Firefox */
}
.link-7 a:before {
  content: '';
  border-bottom: solid 1px #d9534f;
  position: absolute;
  bottom: 0; left: 30%;
  width: 0;
  -webkit-transform: scale(0);
     -moz-transform: scale(0);
      -ms-transform: scale(0);
       -o-transform: scale(0);
          transform: scale(0); 
}

.link-7 a:hover:before {
  border-bottom: solid thin #d9534f;
  width: 40%;
  -webkit-animation: heartbeat-x 1.7s infinite ease-in;
          animation: heartbeat-x 1.7s infinite ease-in;
}

.link-7 a:hover {
  -webkit-animation: heartbeat 1.7s infinite ease-in;
          animation: heartbeat 1.7s infinite ease-in;
}

@-webkit-keyframes heartbeat {
  0% { -webkit-transform: scale(1); }
  10% { -webkit-transform: scale(1.1); }
  20% { -webkit-transform: scale(1); }
  30% { -webkit-transform: scale(1.1); }
  40% { -webkit-transform: scale(1); }
}

@-webkit-keyframes heartbeat-x {
  0% { -webkit-transform: scaleX(0); }
  10% { -webkit-transform: scaleX(1); }
  20% { -webkit-transform: scaleX(0); }
  30% { -webkit-transform: scaleX(1); }
  40% { -webkit-transform: scaleX(0); }
}

@keyframes heartbeat {
  0% { transform: scale(1); }
  10% { transform: scale(1.1); }
  20% { transform: scale(1); }
  30% { transform: scale(1.1); }
  40% { transform: scale(1); }
}

@keyframes heartbeat-x {
  0% { transform: scaleX(0); }
  10% { transform: scaleX(1); }
  20% { transform: scaleX(0); }
  30% { transform: scaleX(1); }
  40% { transform: scaleX(0); }
}
<?
if(PARAM_CONFIG_MODE=='MGM')
{?>
	body{background-image: url("images/mgm-entrance.jpg");}
<?	}
?>
</style>
</head>
<body>
<form action="#" method="post" name="stu_login" id="stu_login" autocomplete="off">
<div class="fluid-container">
<?include ("./shared/header_index.php");?>
<div class="body_overlay"><div><img src="images/loading11.gif" width="80px" height="80px"/></div></div>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
</div>
<script type="text/javascript" language="JavaScript" src="./js/hash.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<?
if (PARAM_CONFIG_MODE=='MUHS') 
{
	?><style type="text/css">	body{background-image: url("images/Muhs_Front.jpg");}</style><?
}
?>
<div class="container" id="login-form">
	<div class="center-div">
		<img src="images/book1.png" class="img-responsive">
	</div>
	<div class="flexbox-container">
	  <div class="flexbox-item fixed" style="position: fixed; width: 80%;">
	    <div class="demo">
	    	<div class="col-sm-6 stud_login111">
	    		<p><b><?php echo $AppName; ?></b></p>
	    		<?php if (PARAM_CONFIG_MODE=="HBSU")
	    		{
	    			?>
	    			<ul style="">
						<!-- <li style="padding: 10px;color:red;"><a target="_BLANK" href='./admin/MeritList.php?SX=<? echo base64_encode(2);?>&AX=<? echo base64_encode(5);?>&PX=<? //echo base64_encode('true');?>' >Merit list </a></li> -->
						<li style="padding: 10px;color:red;"><a href="HbsuPdfSecondMeritList.php">Second Merit List</a></li>
						<li style="padding: 10px;color:red;"><a href="HbsuPdfFirstMeritList.php">First Merit List</a></li>
						<li style="padding: 10px;color:red;"><a href="HbsuPdfMeritList.php">General Merit List</a></li>
						<li style="padding: 10px;color:red;">General Merit list will be displayed on 07th Aug,2020 at 11.00 am</li>
						<li style="padding: 10px;color:red;">Admission part fee Payment link for eligible students will be available from 06th Aug,2020 at 11.00 am</li>
	    				<li style="padding: 10px;"><a href="Notification/Sydenham College Prospectus - 2020-21.pdf"  target="_blank">Sydenham College Brochure </a></li>
	    				<li style="padding: 10px;"><a href="Notification/Elphinstone_College_Fee_Structure_2020-21.pdf"  target="_blank">Elphinstone College Brochure </a></li>
	    				<li style="padding: 10px;"><a href="Notification/HBSU_Admission_Notification_(Revised).pdf"  target="_blank">Notification Link</a></li>
	    				<li style="padding: 10px;"><a href="Notification/User  Manual-HBSU.pdf"  target="_blank">Admission User Manual -pdf </a></li>
	    				<li style="padding: 10px;"><a href="https://iums.ustp.in/support/getcustomform?emailId=&name=&mobileNo=&formId=Rk9STTAwMDAwNg=="  target="_blank">Submit Your Query Online </a></li>
	    				<li style="padding: 10px;"><a href="Notification/Undertaking_format.pdf"  target="_blank">Undertaking format </a></li>
	    				<li style="padding: 10px;">HELPLINE  Timing  : 9.30 a.m to 6.00 p.m</li>
	    				<li style="padding: 10px;">Helpdesk number: 18002662998</li>
	    				<li style="padding: 10px;">You can raise your ticket using Email id: e_support@leexam-ust-global.com</li>

	    				<!-- <li style="padding: 10px;"><a href="#">Admission Tutorial -video </a></li> -->
	    			</ul>
	    		<?php } ?>
				<?if(PARAM_CONFIG_MODE=="MGM"){?>
				<div class="w3layoutscontaineragileits" id="screen_login" style="width: 350px; height: 200px;">
					<div align="left" style="color:#ffffff;">
						<h4 style="margin-top:0px;"><u>Instructions</u></h4>
					</div>
					<div align="left" style="color:#ffffff; text-align: justify;">
						Before filling the Examination Form, the student has to register his/her profile. This is a onetime activity. For the same the candidate should be ready with :
						<b>Clearly scanned latest passport size photograph (3.5cms x 4.5cms), signature impression; all in .jpeg format.</b>
					</div>
				</div>
				<?}?>
	    	</div>
	    	<div class="col-sm-6">
	    		<div id="outerDiv">
	    			<center>
	    				<h4>Login</h4>
	    				<br>
							<input type="text" Name="uname_disp" placeholder="USERNAME" id="look" required maxlength="40"><input type="hidden" name="uname" ><input type="hidden" name="uname_hsh">
							<input type="password" Name="upass" placeholder="PASSWORD" id="look" required="" maxlength="40"><input type="hidden" name="upass_hsh">
							
							<div class="aitssendbuttonw3ls">
								<input type="submit" value="LOGIN" id="bt" onclick="return chk_login();">
								<div class="clear"></div>
							</div>
							<? if(PARAM_CONFIG_MODE=='MGM'){ ?>
							<div align="center" style="margin-top:10px;">
								<a href="#" style="color:blue;" data-toggle="modal" data-target="#StudReg">New Student Registration</a>
							</div>
							<? } 
							elseif(PARAM_CONFIG_MODE=='HBSU'){ ?>
							<div align="center" style="margin-top:5px;">
								<a href="#" style="color:blue;" data-toggle="modal" data-target="#StudGenUnamePwd">For Second Year Admission Click Here</a>
							</div>
							<? } ?>
							<div align="center" style="margin-top:5px;">
								<a href="#" style="color:blue;align:center;" data-toggle="modal" data-target="#stud_frgt_pwd">Forgot Password</a>
							</div>
						<br>
						<div style="clear: both;"></div>
						<?php
						if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS')
						{
							$HideRegLink="display:none;";
						}
						include('CheckSessCal.php');
						$m_link_mess="Click Here For New Registration [ Student ]";
						?>
						<p>					
							<a style="color:blue;<?php echo $HideRegLink; ?>"  href="AdmissionModes.php"><?php echo $m_link_mess;?></a><br>
							<span style="color: red;">Note : * denotes, the field is mandatory.</span>
						</p>
					</center>
				</div>
	    	</div>
	    </div>
	  </div>
	</div>
	<? include('StudReg.php');?>
	<? include('StudGenCred.php');?>
	<? include('stud_frgt_pwd.php');?>
</div>
<?php require_once("./shared/footer.php"); ?>
<script type="text/javascript" src="./js/jquery-2.1.4.min.js"></script>
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./js/jquery.min.js"></script>
<script src="./bootstrap/js/bootstrap.min.js"></script>
<script src="./js/jquery1.9.1.js"></script>
</form>
</body>
</html>