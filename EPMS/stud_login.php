<?php
session_start();
$_SESSION["a1"] = "LOGGED";
session_destroy();
require_once("./shared/config.php");
require_once("./shared/ParamConfig.php");
$IsCaptcha = CAPTCHA_MODE;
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
if(PARAM_CONFIG_MODE=='DYPL')
{
	$AppName="College Management System";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="./css/style_lg.css" type="text/css" media="all">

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

.blinking
{
	animation:blinkingText 0.7s infinite;
}
@keyframes blinkingText
{
	0%{	color: red; }
	49%{ color: transparent; }
	50%{ color: transparent; }
	99%{ color:transparent; }
	100%{ color: red; }
}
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
elseif (PARAM_CONFIG_MODE=='DYPL') 
{
	?>
	<style type="text/css"> body{background-image: url("images/D_Y_Patil.jpg");}</style>
<?
}
?>
<div class="container" id="login-form">
	<div class="center-div">
		<img src="images/book1.png" class="img-responsive">
	</div>
	<div class="flexbox-container">
	  <div class="flexbox-item fixed">
	    <div class="demo">
	    	<div class="col-sm-6 stud_login111">
	    		<p><b><?php echo $AppName; ?></b></p>
	    		<?php 
	    		$GetSession=get_val("select SnNo from Sessions where SnAdmStat='1' limit 1","SnNo");
	    		$SqlFetch="select Title,Body,Attachments from HomeNotificationMaster where UserType='2' and NotificationStatus='1' and Session='$GetSession' and Fromdate < NOW() and ToDate > NOW() ORDER BY OrderBy Asc";
		        $result = $conn->query($SqlFetch);
		        while($row = $result->fetch_assoc()) {
		        	extract($row);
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
							<input type="text" Name="uname_disp" placeholder="USERNAME" id="look" required maxlength="40"><input type="hidden" name="uname" ><input type="hidden" name="uname_hsh">
							<input type="password" Name="upass" placeholder="PASSWORD" id="look" required="" maxlength="26"><input type="hidden" name="upass_hsh">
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
									<input type="text" name="vercode" id="vercode" class="look" placeholder="Verfication Code">
								</div>
								<?php
							}
							?>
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
							<a href="#" style="color:blue;" data-toggle="modal" data-target="#StudGenUnamePwd"><span class="blinking"><b>Click here :</b> </span>Generate login credentials, if you don't have login credentials</a>
							</div>
							<? } ?>
							<div align="center" style="margin-top:5px;">
								<a href="#" style="color:blue;align:center;" data-toggle="modal" data-target="#stud_frgt_pwd">Forgot Password</a>
							</div>
							<!-- <div align="center" style="margin-top:5px;display: block;">
								<a href="#" style="color:blue;align:center;" data-toggle="modal" data-target="#convoModal">Apply For Convocation</a>
							</div> -->
						<br>
						<div style="clear: both;"></div>
						<?php
						if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS')
						{
							$HideRegLink="display:none;";
						}
						if (PARAM_CONFIG_MODE == 'SSUHS') 
						{
							$RegLink = "ApplyPgCet.php?AM=".base64_encode('1');
						}
						else {
							$RegLink = "AdmissionModes.php";
						}
						include('CheckSessCal.php');
						$m_link_mess="Click Here For New Registration [ Student ]";
						?>
						<p>					
							<a style="color:blue;<?php echo $HideRegLink; ?>"  href="<?php echo $RegLink; ?>"><?php echo $m_link_mess;?></a><br>
							<span style="color: red;">Note : * denotes, the field is mandatory.</span>
						</p>
					</center>
				</div>
	    	</div>
	    </div>
	  </div>
	</div>
	<?php
	include('StudReg.php');
	include('StudGenCred.php');
	include('stud_frgt_pwd.php');
	// include('convoModal.php');
	?>

</div>
<?php require_once("./shared/footer.php"); ?>
<script type="text/javascript" src="./js/jquery-2.1.4.min.js"></script>
<!-- <link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css"> -->
<script src="./js/jquery.min.js"></script>
<script src="./bootstrap/js/bootstrap.min.js"></script>
<script src="./js/jquery1.9.1.js"></script>
</form>

<script type="text/javascript" language="javascript">
	$(document).ready(function()
	{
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
		var IsCaptcha='<?php echo $IsCaptcha; ?>';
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
		if(IsCaptcha == 'on')
		{
			if(document.stu_login.vercode.value=="")
			{
				alert("Enter Verification Code...!");
				return false;
			}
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
</body>
</html>