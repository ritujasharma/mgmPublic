<?php
require_once("../shared/shared_files.php");

$MenuSettingForPgCet='';
// if($sid=='' and $sturoleid=='R25')
// {
// 	$MenuSettingForPgCet=" and menu_id=''";
// }

if($XLMode!="True")
{
?>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<script src="../js/jquery.min.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="../font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="../font-awesome/4.5.0/fonts/fontawesome-webfont.ttf" /> 
<script src="../js/hd1.js"></script>
<script src="../js/jquery.validate.min.js"></script>
<script src="../js/ajax_js.js"></script>
<?
}
$CgName=$_SESSION['CgName'];
$UsrName=$_SESSION['UsrName'];
if ($_SESSION['uname']) 
{
	$unmae=$_SESSION['uname'];
}elseif ($_SESSION['login_id']) 
{
	$logId=$_SESSION['login_id'];
	$unmae=get_val("select uname from CtLogin where login_id='$logId' limit 1","uname");
}
if($_SESSION['sturoleid'])
{
	$check_login=$_SESSION['sturoleid'];
}elseif ($_SESSION['UsrRoleId']) {
	$check_login=$_SESSION['UsrRoleId'];
}
$StuUniqId=$_SESSION['uniq_id'];

$RoleNme=get_val("select role_description from RoleMaster where role_type='LOGIN' and role_id='$check_login' limit 1","role_description");
$_SESSION['RoleName']=$RoleNme;
$UserDeptVal=$_SESSION['UserDeptVal'];
$MenusArray=$_SESSION['MenusArray'];
$MenuIsHeadArray=$_SESSION['MenuIsHeadArray'];

if(!$_SESSION['SArrayOfMenuCaption'])
{
	$SqlHeadMenu="select menu_caption, menu_id from menu where is_heading=0 and menu_id IN ( '" . implode($MenuIsHeadArray, "', '") . "' ) $MenuSettingForPgCet order by heading_order";
	$ResHeadMenu=$conn->query($SqlHeadMenu);
	while($GetHeadMenu=mysqli_fetch_array($ResHeadMenu))
	{
		extract($GetHeadMenu);
		$SArrayOfMenuCaption[]=$menu_caption;
		$SArrayOfMenuAutoIds[]=$menu_id;
		$SqlChildMenu="select menu_caption, menu_id, is_heading, menu_action from menu where is_heading='$menu_id' and menu_id IN ( '" . implode($MenusArray, "', '") . "' ) order by menu_order";
		$ResChildMenu=$conn->query($SqlChildMenu);
		while($GetChildMenu=mysqli_fetch_array($ResChildMenu))
		{
			extract($GetChildMenu);
			$SArrayOfChildMenuCaption[]=$menu_caption;
			$SArrayOfChildMenuAutoIds[]=$menu_id;
			$SArrayOfChildMenuHeadIds[]=$is_heading;
			$SArrayOfChildMenuActions[]=$menu_action;
		}
	}

	$_SESSION['SArrayOfMenuCaption']=$SArrayOfMenuCaption;
	$_SESSION['SArrayOfMenuAutoIds']=$SArrayOfMenuAutoIds;
	$_SESSION['SArrayOfChildMenuCaption']=$SArrayOfChildMenuCaption;
	$_SESSION['SArrayOfChildMenuAutoIds']=$SArrayOfChildMenuAutoIds;
	$_SESSION['SArrayOfChildMenuHeadIds']=$SArrayOfChildMenuHeadIds;
	$_SESSION['SArrayOfChildMenuActions']=$SArrayOfChildMenuActions;
}

$ArrayOfMenuCaption=$_SESSION['SArrayOfMenuCaption'];
$ArrayOfMenuAutoIds=$_SESSION['SArrayOfMenuAutoIds'];
$ArrayOfChildMenuCaption=$_SESSION['SArrayOfChildMenuCaption'];
$ArrayOfChildMenuActions=$_SESSION['SArrayOfChildMenuActions'];
$ArrayOfChildMenuHeadIds=$_SESSION['SArrayOfChildMenuHeadIds'];
$ArrayOfChildMenuAutoIds=$_SESSION['SArrayOfChildMenuAutoIds'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href=" ../resources/css/stylesheet.min.css?ver=5" type="text/css" rel="Stylesheet" />
<link rel="shortcut icon" href="<?echo UNIVERSITY_LOGO;?>">
<title><?echo UNIVERSITY_TITLE;?></title>
<style>
	display: inline-block !imporatnt;
	margin-left: 2px !imporatnt;
	vertical-align: middle !imporatnt;

	.navbar-default{
		background-color:#f7f5dc !important;
	}
	
	.nav a{ color: Black !important; }
	.nav a:hover{ background-color: #f5f5f5 !important; }
</style>
<script>
$(function(){
	$(".dropdown").hover(            
		function() {
			$('.dropdown-menu', this).stop( true, true ).fadeIn("fast");
			$(this).toggleClass('open');
			$('b', this).toggleClass("caret caret-up");
		},
		function() {
			$('.dropdown-menu', this).stop( true, true ).fadeOut("fast");
			$(this).toggleClass('open');
			$('b', this).toggleClass("caret caret-up");
		});
});
</script>
</head>
<nav class="navbar" style="background-color: #fbf8f0 !important;">
<div class="container-fluid" style="background-color: #fbf8f0 !important;">
	<div class="navbar-header" style="height:50px;">
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>      
		</button>
		<a class="navbar-brand" href="#" style="padding-top: -0px;"><img src="<?echo UNIVERSITY_HEADER_LOGO;?>" height="50"></a>
	</div>
	<div class="collapse navbar-collapse nav navbar-nav navbar-right" id="myNavbar">
		<ul class="nav navbar-nav">
			<?
				if($check_login=='R1'){ $HomePage="col_home.php"; }
				elseif($check_login=='R25'){ $HomePage="stu_home.php"; }
				else{ $HomePage="univ_home.php"; }
			?>
				<li><a href='<? echo $HomePage; ?>'>Home</a></li>
			<?
			for($i=0; $i<sizeof($ArrayOfMenuAutoIds); $i++)
			{
				$HeadMenuCaption=$ArrayOfMenuCaption[$i];
				$HeadMenuAutoIds=$ArrayOfMenuAutoIds[$i];
				?>
				<li class="dropdown"><a href="<? echo $HeadMenuActions; ?>"><?php echo $HeadMenuCaption;?></a>
				<ul class="dropdown-menu" style="background-color: #FFF !important;">
				<?
				for($k=0; $k<sizeof($ArrayOfChildMenuAutoIds); $k++)
				{
					if($HeadMenuAutoIds==$ArrayOfChildMenuHeadIds[$k])
					{
						$ChildMenuCaption=$ArrayOfChildMenuCaption[$k];
						$ChildMenuActions=$ArrayOfChildMenuActions[$k];
						?>
							<li><a href="<?php echo $ChildMenuActions;?>" style="text-decoration:none !important;"><?php echo $ChildMenuCaption;?></a></li>
						<?
					} 
				} 
				?>
				</ul></li><?
			}
			?>
			<li><a href='../shared/logout.php?LoginType=<? echo $check_login; ?>'>Logout</a></li>
		</ul>
	</div>
</div>
</nav>
<hr style="margin-top: -20px; margin-bottom: 20px; border: 0; border-top: 3px solid darkgoldenrod;">
<div class="container-fluid" style="background-color: grey; margin-top: -20px;">
	<div class="col-md-6">
		<? //http://qipmp4efmj.muhs.edu.in/admin/univ_home.php // for server
		$Home_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		if ($CgName!='' and $Home_link!='http://192.168.1.151:81/dev/EDPS/admin/univ_home.php' and $Home_link!='http://192.168.1.151:81/dev/EDPS/admin/col_home.php') 
			{?>
		<p style="color: white;padding-top: 10px;"><span><label>College Name : </label>&nbsp;<? echo $CgName;?></span></p>
		<? }  ?>
	</div>
	
	<div class="col-md-6">
		<p style="float: right;color: white;padding-top: 10px;"> 

		  <span><label>User Type : </label>&nbsp;<? echo $_SESSION['RoleName']; ?></span>&nbsp;&nbsp;
		  <span><span class="glyphicon glyphicon-user"></span>&nbsp;&nbsp;<?php echo $unmae;?></span>
		</p>
	</div>  
</div>
<br>
<script type = "text/javascript" >
function changeHashOnLoad() {
window.location.href += "#";
setTimeout("changeHashAgain()", "50");
}

function changeHashAgain() {
window.location.href += "1";
}

var storedHash = window.location.hash;
window.setInterval(function () {
if (window.location.hash != storedHash) {
window.location.hash = storedHash;
}
}, 50);

/* Function to allow only alphanumeric value */
var specialKeys = new Array();
specialKeys.push(8); //Backspace
specialKeys.push(9); //Tab
specialKeys.push(46); //Delete
specialKeys.push(36); //Home
specialKeys.push(35); //End
specialKeys.push(37); //Left
specialKeys.push(39); //Right

function IsAlphaNumeric(e) {
	var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
	var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
	//document.getElementById("error").style.display = ret ? "none" : "inline";
	if(!ret){
		alert("Special Characters Not Allowed");
	}
	return ret;
}

/* Function to allow only numbers */
function isNumber(evt) {
	var iKeyCode = (evt.which) ? evt.which : evt.keyCode
	if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)){
		alert("Please Enter Numbers Only...!");
		return false;
	}
	return true;
}
</script>