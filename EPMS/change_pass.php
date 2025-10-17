<?php
ini_set('display_errors','0');
$myusername=$_GET['uname'];
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MUHS</title>
<script type="text/javascript">
var message="Function Disabled!";
function clickIE4(){
if (event.button==2){
alert(message);
return false;
}
}

function clickNS4(e){
if (document.layers||document.getElementById&&!document.all){
if (e.which==2||e.which==3){
alert(message);
return false;
}
}
}

if (document.layers){
document.captureEvents(Event.MOUSEDOWN);
document.onmousedown=clickNS4;
}
else if (document.all&&!document.getElementById){
document.onmousedown=clickIE4;
}
document.oncontextmenu=new Function("alert(message);return false")
</script>
<script type="text/javascript" language="javascript">
function update()
{
    if(document.change_pass.upass.value=="")
	{
		alert("Enter Password..");
		return false;
	}

	document.change_pass.uname_hsh.value=calcMD5(document.change_pass.uname_disp.value);
	document.change_pass.upass_hsh.value=calcMD5(document.change_pass.upass.value);
	document.change_pass.uname.value=base64_encode(document.change_pass.uname_disp.value);
	document.change_pass.upass.value=base64_encode(document.change_pass.upass.value);
	document.change_pass.action="./stu_login_chk.php";
	return true;
}
</script>
</head>
<body><br><br>
<form name="change_pass" method="POST">
<div style="width:99%; border: solid 1px #f2f2f2;" align="left"><center><font size="4px"><label>Change Password</label></font></center>
	<div style="margin:5px;">
		<div align="center">
			<div style="width:50%; border: solid 1px #333333; border-radius: 5px; background-color:#ffe5cc;" align="left" ></br>
				<div style="margin:4px;" align="center">
					<table style="border: solid 0px #333333;" border="0" width="70%" cellpadding="0" cellspacing="0" align="center" style="color: black;">
						<tr height="50">
							<td><b>Username</b></td>
							<td><?php echo $myusername ;?></td>
						</tr>
						<tr>
							<td><b>New Password</b></td>
							<td><input type="password" name="txt_npswd" size="15" required /><input type="hidden" name="newpass_hsh"></td>
						</tr>
						<tr height="50">
							<td><b>Confirm Password</b></td>
							<td><input type="password" name="txt_cpswd" size="15" required /><input type="hidden" name="cpass_hsh"></td>
						</tr>
						<tr>
							<td></td>
							<td><input type="submit" name="btn_update" value="SAVE" onclick="return update()"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<input type="button" value="Cancel" onclick="window.location.href='./stud_login.php'"/>
							</td>
						</tr>
					</table>
					<input type="hidden" name="mode" value="<? echo $m_mode; ?>"/>
				</div>
			</div>
		</div>
	</div>
</table>
</form>
</body>
</html>