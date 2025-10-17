<?php
require_once("../shared/config.php");
//require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/header_menu2.php");
$TchrLogId=$_SESSION['login_id'];
$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
if(!$_SESSION['login_id'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
$MobileVerify=$_SESSION['MobileVerify'];
if($MobileVerify=="")
{
	$MobileVerify=get_val("select MobileVerify from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","MobileVerify");
}
$EmailVerify=$_SESSION['EmailVerify'];
if($EmailVerify=="")
{
	$EmailVerify=get_val("select EmailVerify from TeacherVerifiy where TId='$TId' and TeacherId='$TeacherId' limit 1","EmailVerify");
}

$sql_TeacherProfile="select Mobile, EmailId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1";
$res_TeacherProfile=fexecute($sql_TeacherProfile);
$data_TeacherProfile=farray_fetch($res_TeacherProfile);
$Mobile=$data_TeacherProfile['Mobile'];
$EmailId=$data_TeacherProfile['EmailId'];
?>
<html>
<head>
<?
// COMMENTED for stop mobile otp verification
if($MobileVerify!="Y"){//or $EmailVerify!="Y" // for stop email otp?>
<script type="text/javascript">
    $(window).on('load',function(){
        $('#addBookDialog').modal('show');
		$('#addBookDialog').modal({backdrop: 'static', keyboard: false});
    });
</script>
<?}?>
<script type="text/javascript">
	function ajax_combo1(ajax_php,form_name,element_id,loader_class,spcl_value)
	{
		$.ajax({
			type:"post",
			url:ajax_php.concat("?spcl_value="+spcl_value),
			data:$(form_name).serialize(),
			beforeSend: function() {
                $(element_id).hide();
				$(loader_class).show();
            },
			success: function(response){
				$(loader_class).hide();
				$(element_id).show();
				$(element_id).html(response);
				setTimeout(function() 
				{
				    $(element_id).fadeOut("slow");
				}, 4000);
			}
		});
	}

	function send_emailotp()
	{
		document.newModalForm.action="sendotp.php?mode=email";
		return true;
	}

</script>
</head>
<body onload="changeHashOnLoad();">
	<div style="margin-top:15%;">
		<h1 class="text-center">Welcome to <br><? echo UNIVERSITY_NAME; ?></h1>
	</div>

	<div class="modal fade" id="addBookDialog" data-keyboard="false" data-backdrop="static" style="margin-top:100px; ">
		<div class="modal-dialog modal-lg" style="left: 454.83;margin-left: 0px;width:63%;">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><b><center>Mobile No. and Email Id Verification</center></b></h4>
				</div>
				<div class="modal-body">
					<form role="form" name="newModalForm" id="newModalForm" method="post">
						<input type="hidden" name="TeacherId" id="TeacherId" value="<?echo $TeacherId;?>" />
						<input type="hidden" name="TId" id="TId" value="<?echo $TId;?>" />
						<div class="row">
							<div class="col-md-3 col-md-offset-1">
								<label>Mobile No.:</label>
								<input type="text" name="Mobile" id="Mobile" value="<?echo $Mobile;?>" class="form-control input-sm" readonly />
							</div>
							<?if($MobileVerify!="Y"){?>
							<div class="col-md-2">
								<div style="margin-top:23px;">
									<button type="button" name="btn_mobotp" id="btn_mobotp" class="btn btn-primary btn-sm form-control" onclick="ajax_combo1('ajax_admin.php','#newModalForm','#div_mob','.loader_mob','mobile_otp');">Send OTP</button>
								</div>
							</div>
							<?}?>
							<div class="col-md-3">
								<label>Enter OTP: </label>
								<input type="number" name="txt_mobotp" id="txt_mobotp" class="form-control input-sm" />
							</div>
							<?if($MobileVerify!="Y"){?>
							<div class="col-md-2">
								<div style="margin-top:23px;">
									<button type="button" name="btn_vmobotp" id="btn_vmobotp" class="btn btn-success btn-sm form-control" onclick="ajax_combo1('ajax_admin.php','#newModalForm','#div_mob','.loader_mob','ver_mobile_otp');">Verify Mobile No.</button>
								</div>
							</div>
							<?}
							elseif($MobileVerify=="Y"){?>
								<div class="col-md-2">
									<div style="margin-top:25px;">
										<span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
									</div>
								</div>
							<?}?>
							<!-- -->
								<div class="col-md-2" id="mob_check" style="display:none;">
									<div>
										<span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
									</div>
								</div>
							<!-- -->
						</div>
						<div class="row" id="row_mob" style="height:10px;">
							<div class="loader_mob col-md-10 col-md-offset-1" style="display:none;">
								<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
							</div>
							<div class="col-md-10 col-md-offset-1" id='div_mob'>
							</div>
						</div>

						<!-- <div class="row" style="margin-top:30px;"> // comiited for stop email otp
							<div class="col-md-3 col-md-offset-1">
								<label>Email Id:</label>
								<input type="text" name="EmailId" id="EmailId" value="<?echo $EmailId;?>" class="form-control input-sm" readonly />
							</div>
							<?if($EmailVerify!="Y"){?>
							<div class="col-md-2">
								<div style="margin-top:23px;">
									<button type="button" name="btn_email" id="btn_email" class="btn btn-primary btn-sm form-control" onclick="ajax_combo1('ajax_admin.php','#newModalForm','#div_email','.loader_email','email_otp');">Send OTP</button>
								</div>
							</div>
							<?}?>
							<div class="col-md-3">
								<label>Enter OTP: </label>
								<input type="number" name="txt_email" id="txt_email" class="form-control input-sm" />
							</div>
							<?if($EmailVerify!="Y"){?>
							<div class="col-md-2">
								<div style="margin-top:23px;">
									<button type="button" name="btn_vemail" id="btn_vemail" class="btn btn-success btn-sm form-control" onclick="ajax_combo1('ajax_admin.php','#newModalForm','#div_email','.loader_email','ver_email_otp');">Verify Email Id</button>
								</div>
							</div>
							<?}
							elseif($EmailVerify=="Y"){?>
								<div class="col-md-2">
									<div style="margin-top:25px;">
										<span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
									</div>
								</div>
							<?}?>
							--><!-- 
								<div class="col-md-2" id="email_check" style="display:none;">
									<div>
										<span style="color:green;"><i class="fa fa-check" aria-hidden="true" style="color:green;font-size:30px;"></i> <b>VERIFIED</b></span>
									</div>
								</div>
							End Here -->
						</div>
						<div class="row" id="row_email" style="height:10px;">
							<div class="loader_email col-md-10 col-md-offset-1" style="display:none;">
								<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
							</div>
							<div class="col-md-10 col-md-offset-1" id='div_email'>
							</div>
						</div> 
					</form>
				</div>
				<div class="modal-footer">
					<a href="../shared/logout.php" class="btn btn-danger btn-sm">Logout</a>
				</div>
			</div>
		</div>
	</div>
</body>
<footer id="main">
	<?php require_once("../shared/footer.php"); ?>
</footer>
</html>