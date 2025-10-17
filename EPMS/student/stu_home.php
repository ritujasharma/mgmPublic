<?php 
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
if(!$_SESSION['uniq_id'])
{
	header("Location: ../stud_login.php");
	echo "<script type='text/javascript'>window.location.href = '../stud_login.php';</script>";
	exit();
}
require_once("../shared/config.php");
include("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/ParamConfig.php");
$sid=$_SESSION['FormNo'];
$fist_log_stat=get_val("select CfFirstAttempt from icrregnforms where FormNo='$sid'","CfFirstAttempt");
?>
<html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.14.0/jquery.validate.min.js"></script>
<? if($fist_log_stat=="N"){?>
<script type="text/javascript">
    $(window).on('load',function(){
        $('#addBookDialog').modal('show');
		$('#addBookDialog').modal({backdrop: 'static', keyboard: false}) ;
    });
	
$(function() {
  $("#newModalForm").validate({
    rules: {
      cnf_pass: {
        required: true,
        minlength: 7
      },
	  new_pass: {
        required: true,
        minlength: 7
      },
      action: "required"
    },
    messages: {
      cnf_pass: {
        required: "Please Enter Confirm Password",
        minlength: "Password must be at least 8 characters"
      },
	  new_pass: {
        required: "Please Enter Password",
        minlength: "Password must be at least 8 characters"
      },
      action: "Enter New Password"
    }
  });
});

function save()
{
	alert();
}
</script>
<? } ?>

<body onload="changeHashOnLoad();"><div style="margin-top:15%;"><h1 class="text-center"><font color="red">Welcome to <br><? echo UNIVERSITY_NAME; ?></font></h1></div></body>
<!--<a data-backdrop="static" data-keyboard="false" data-toggle="modal" data-id="ISBN564541" title="Add this item" class="open-AddBookDialog btn btn-primary" href="#addBookDialog">test</a>-->
<div class="modal fade" id="addBookDialog" data-keyboard="false" data-backdrop="static" style="margin-top:150px">
	<div class="modal-dialog modal-lg" style="">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><p><b><center>Forcefully Chnage Password</center></b></p></h4>
			</div>

			<div class="modal-body">
				<form role="form" id="newModalForm" action="confirm_password.php">
					<div class="form-group">
						<label class="control-label col-md-3 col-md-offset-1" for="password">Enter New Password<font color="red">*</font></label>
						<div class="col-md-6">
							<input type="password" class="form-control" id="new_pass" name="new_pass" require/>
						</div>
					</div>
					<br>
					<div class="form-group" style="margin-top:30px">
						<label class="control-label col-md-3 col-md-offset-1" for="password">Confirm Password<font color="red">*</font></label>
						<div class="col-md-6">
							<input type="password" class="form-control" id="cnf_pass" name="cnf_pass" require>
						</div>
					</div>
					<br>
					<div class="modal-footer" style="margin-top:40px;">
						<button type="submit" class="btn btn-success" id="btnSaveIt">Save</button>
						<button type="submit" class="btn btn-danger" id="btnSaveIt" onclick="location.href='../shared/logout.php'">Logout</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>