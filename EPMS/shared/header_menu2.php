
<?php
require_once("../shared/shared_files.php");
if($XLMode!="True")
{
?>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<script src="../js/jquery.min.js"></script>
<script src="../sidebar/js/jquery.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="../font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="../font-awesome/4.5.0/fonts/fontawesome-webfont.ttf" /> 
<script src="../js/hd1.js"></script>
<script src="../js/jquery.validate.min.js"></script>
<script src="../js/ajax_js.js"></script>
<?
}
$CgName=$_SESSION['CgName'];
if (PARAM_CONFIG_MODE == 'MGM') 
{
	$CgCode=$_SESSION['CgCode'];
	$check_login=$_SESSION['UsrRoleId'];
	$logId=$_SESSION['login_id'];
	if($check_login=='R54')
	{
		$Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$logId' limit 1","uname");
		$CgId=get_val("SELECT CgId FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","CgId");
		$CgName=get_val("select concat(CgCode,' - ' ,CgName) as CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
	}
}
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

$ShowMenu ="";
if(PARAM_CONFIG_MODE=="BATU" OR PARAM_CONFIG_MODE=="HBSU")
{
	$WrkFlwId='2';//Workflow Id Of Post Admission Approval
	$UsrRoleId='R1';//College Login Role
	$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
	$WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
	///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

	$SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
	$ResNextWrkFlwPId=$conn->query($SqlNextWrkFlwPId);
	while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
	{
		$ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
	}

	$StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

	if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
	{
		$ShowMenu = "True";
	}
	else
	{
		$ShowMenu = "False";
	}
}
else
{
	$ShowMenu = "True";
}

///$A=IsStudEligibleForPayment('2','R1',$StuUniqId);

$RoleNme=get_val("select role_description from RoleMaster where role_type='LOGIN' and role_id='$check_login' limit 1","role_description");
$_SESSION['RoleName']=$RoleNme;
$UserDeptVal=$_SESSION['UserDeptVal'];
$MenusArray=$_SESSION['MenusArray'];
$MenuIsHeadArray=$_SESSION['MenuIsHeadArray'];

if(!$_SESSION['SArrayOfMenuCaption'] and sizeof($MenuIsHeadArray)>0)
{
	if($check_login=='R25')
	{
		$SArrayOfChildRelatedPage[]='TabStudRegForm.php';
	}

	$SqlHeadMenu="select menu_caption, menu_id, menu_icon, menu_color from menu where is_heading=0 and menu_id IN ( '" . implode($MenuIsHeadArray, "', '") . "' ) $MenuSettingForPgCet order by heading_order";
	$ResHeadMenu=$conn->query($SqlHeadMenu);
	while($GetHeadMenu=mysqli_fetch_array($ResHeadMenu))
	{
		extract($GetHeadMenu);
		$SArrayOfMenuCaption[]=$menu_caption;
		$SArrayOfMenuAutoIds[]=$menu_id;
		$SArrayOfMenuIcons[]=$menu_icon;
		$SArrayOfMenuColors[]=$menu_color;
		$SqlChildMenu="select menu_caption, menu_id, is_heading, menu_action, menu_icon, menu_color, related_pages from menu where is_heading='$menu_id' and menu_id IN ( '" . implode($MenusArray, "', '") . "' ) order by menu_order";
		$ResChildMenu=$conn->query($SqlChildMenu);
		while($GetChildMenu=mysqli_fetch_array($ResChildMenu))
		{
			extract($GetChildMenu);
			unset($ArrayRelatedPages);
			$SArrayOfChildMenuCaption[]=$menu_caption;
			$SArrayOfChildMenuAutoIds[]=$menu_id;
			$SArrayOfChildMenuHeadIds[]=$is_heading;
			$SArrayOfChildMenuActions[]=$menu_action;
			$ArrayRelatedPages=explode(",", $related_pages);
			foreach($ArrayRelatedPages as $SingleRelatedPage)
			{
				$SArrayOfChildRelatedPage[]=$SingleRelatedPage;
			}
			$SArrayOfChildMenuIcons[]=$menu_icon;
			$SArrayOfChildMenuColors[]=$menu_color;
		}
	}
	
	$_SESSION['SArrayOfMenuCaption']=$SArrayOfMenuCaption;
	$_SESSION['SArrayOfMenuAutoIds']=$SArrayOfMenuAutoIds;
	$_SESSION['SArrayOfMenuIcons']=$SArrayOfMenuIcons;
	$_SESSION['SArrayOfMenuColors']=$SArrayOfMenuColors;
	$_SESSION['SArrayOfChildMenuCaption']=$SArrayOfChildMenuCaption;
	$_SESSION['SArrayOfChildMenuAutoIds']=$SArrayOfChildMenuAutoIds;
	$_SESSION['SArrayOfChildMenuHeadIds']=$SArrayOfChildMenuHeadIds;
	$_SESSION['SArrayOfChildMenuActions']=$SArrayOfChildMenuActions;
	$_SESSION['SArrayOfChildRelatedPage']=$SArrayOfChildRelatedPage;
	$_SESSION['SArrayOfChildMenuIcons']=$SArrayOfChildMenuIcons;
	$_SESSION['SArrayOfChildMenuColors']=$SArrayOfChildMenuColors;
}

$ArrayOfMenuCaption=$_SESSION['SArrayOfMenuCaption'];
$ArrayOfMenuAutoIds=$_SESSION['SArrayOfMenuAutoIds'];
$SArrayOfMenuIcons=$_SESSION['SArrayOfMenuIcons'];
$SArrayOfMenuColors=$_SESSION['SArrayOfMenuColors'];
$ArrayOfChildMenuCaption=$_SESSION['SArrayOfChildMenuCaption'];
$ArrayOfChildMenuActions=$_SESSION['SArrayOfChildMenuActions'];
$SArrayOfChildRelatedPage=$_SESSION['SArrayOfChildRelatedPage'];
$ArrayOfChildMenuHeadIds=$_SESSION['SArrayOfChildMenuHeadIds'];
$ArrayOfChildMenuAutoIds=$_SESSION['SArrayOfChildMenuAutoIds'];
$SArrayOfChildMenuIcons=$_SESSION['SArrayOfChildMenuIcons'];
$SArrayOfChildMenuColors=$_SESSION['SArrayOfChildMenuColors'];

$CurrentPg=basename($_SERVER['PHP_SELF']);
if((!in_array($CurrentPg,$_SESSION['SArrayOfChildMenuActions']) and !in_array($CurrentPg,$_SESSION['SArrayOfChildRelatedPage'])) and $CurrentPg!='univ_home.php' and $CurrentPg!='stu_home.php' and $CurrentPg!='col_home.php' and $CurrentPg!='teacher_dashboard.php')
{
	$message="Error Code : 401 Unauthorized...!";
	alert_fail('../shared/logout.php', $message);
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href=" ../resources/css/stylesheet.min.css?ver=5" type="text/css" rel="Stylesheet" />
 <link rel="stylesheet" href="../sidebar/css/font-awesome.css"> 
<!-- <script src='../sidebar/js/font-awesome.js'></script> -->
<link href='../sidebar/css/sidebar.css' rel='stylesheet' type='text/css' />
<link rel="shortcut icon" href="<?echo UNIVERSITY_LOGO;?>">
<title><?echo UNIVERSITY_TITLE;?></title>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script src='../sidebar/js/breadcrumbs.js'></script>
<script src='../js/multilang.js'></script>
<script src="../resources/js/CDAC-Typing.js" type="text/javascript"></script>

<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>
<style type="text/css">
	.btn-block {
    display: block;
    width: 100%;
    padding-right: 0;
    padding-left: 0;
    padding: 2px 5px;
    font-size: 12px;
    line-height: 2;
}

.caret {
    background: url(../img/carat.png) no-repeat  top right;
    border: 0;
    width: 12px;
    height: 12px;
    float: right;
    margin-top: 10px;
}
</style>
</head>
<?php require_once("../shared/top-bar.php"); ?>

<div style="clear: both;"></div>
<span class="sidebar-menu1">&#9776;</span>

<div id="mySidenav" class="sidenav">
	<div class="closebtn-div">
	  <a href="javascript:void(0)" class="closebtn" style="color: white;">&times;</a>
	</div>

  <ul class="mainmenu"  id="sitemaps">
    
		<?
			if($check_login=='R1'){ $HomePage="col_home.php"; }
			elseif($check_login=='R25'){ $HomePage="stu_home.php"; }
			else{ $HomePage="univ_home.php"; }
		?>
		<li class="homemenu"><span class="icons"><i class="fa fa-home"></i></span> <a href='<? echo $HomePage; ?>'>Home</a></li>

        <?
			for($i=0; $i<sizeof($ArrayOfMenuAutoIds); $i++)
			{
				$HeadMenuCaption=$ArrayOfMenuCaption[$i];
				$HeadMenuAutoIds=$ArrayOfMenuAutoIds[$i];
				$HeadMenuIcons=$SArrayOfMenuIcons[$i];
				$HeadMenuColors=$SArrayOfMenuColors[$i];
				?>
				<li class="sidebar-dropdown">
					<span class="icons"><i class="<? echo $HeadMenuIcons; ?>"></i></span>
					<a href="#"><b><?php echo $HeadMenuCaption;?> </b>
						 <span class="icon"><i class="fa fa-angle-right"></i></span>
					</a>
            		<div class="sidebar-submenu">
						<ul>
					<?
					for($k=0; $k<sizeof($ArrayOfChildMenuAutoIds); $k++)
					{
						if($HeadMenuAutoIds==$ArrayOfChildMenuHeadIds[$k])
						{
							$ChildMenuCaption=$ArrayOfChildMenuCaption[$k];
							$ChildMenuActions=$ArrayOfChildMenuActions[$k];
							$ChildMenuIcons=$SArrayOfChildMenuIcons[$k];
							$ChildMenuColors=$SArrayOfChildMenuColors[$k];

							if(PARAM_CONFIG_MODE=="BATU")
							{
								if($ChildMenuActions=="PayAdmFeeOnline.php")
								{
									if($ShowMenu=="True")
									{
										$ChildMenuActions="PayAdmFeeOnline.php";
										//$ChildMenuActions="#";
										$DisplayMenu ="";
									}
									else
									{
										$ChildMenuActions="#";
										$DisplayMenu = "style='display:none;'";
									}
								}
							}
							else
							{
								$DisplayMenu ="";
							}
							?>
								<li <?php echo $DisplayMenu;?> >
									<span class="icons"><i class="<? echo $ChildMenuIcons; ?>"></i></span>
									<a href="<?php echo $ChildMenuActions;?>"><?php echo $ChildMenuCaption;?></a>
								</li>
							<?
						} 
					} 
					?>
						</ul>
					</div>
				</li>
				<?
			}
		?>
  </ul>
</div>

<script>
$(function() {
  $('#breadcrumbs').breadcrumbsGenerator();
});
</script> 

<?
if(MENUBAR=='Overlay')
{
	?>
	<script>
		$(".sidebar-menu1").click(function() {
			$("#mySidenav").toggleClass("sidenav1");
		});

		$(".closebtn").click(function() {
			$("#mySidenav").removeClass("sidenav1");
		});

		$(document).click(function(event) {
		  if (!$(event.target).closest(".sidebar-menu1, #mySidenav").length) {
		    $("body").find("#mySidenav").removeClass("sidenav1");
		  }
		});

	</script>
	<?
}
elseif(MENUBAR=='Toggle')
{
	?>
	<script>
	if($(window).width() < 767)
	{	
		$(".sidebar-menu1").click(function() {
			$("#mySidenav").toggleClass("sidenav1");
			$("#main").css("marginLeft", "0px");
		});

		$(".closebtn").click(function() {
			$("#mySidenav").removeClass("sidenav1");
			$("#main").css("marginLeft", "0px");
		});

		$(document).click(function(event) {
		  if (!$(event.target).closest(".sidebar-menu1, #mySidenav").length) {
		    $("body").find("#mySidenav").removeClass("sidenav1");
		    $("#main").css("marginLeft", "0px");
		  }
		});

	} else {
		$(".sidebar-menu1").click(function() {
			$("#mySidenav").addClass("sidenav1");
			$("#main").css("marginLeft", "200px");
		});

		$(".closebtn").click(function() {
			$("#mySidenav").removeClass("sidenav1");
			$("#main").css("marginLeft", "0px");
		});	

	}
	</script>
	<?
}
elseif(MENUBAR=='Fixed')
{
	?>
	<script>

	if($(window).width() < 767)
	{	
		$(".sidebar-menu1").click(function() {
			$("#mySidenav").toggleClass("sidenav1");
			$("#main").css("marginLeft", "0px");
		});

		$(".closebtn").click(function() {
			$("#mySidenav").removeClass("sidenav1");
			$("#main").css("marginLeft", "0px");
		});

		$(document).click(function(event) {
		  if (!$(event.target).closest(".sidebar-menu1, #mySidenav").length) {
		    $("body").find("#mySidenav").removeClass("sidenav1");
		    $("#main").css("marginLeft", "0px");
		  }
		});
	} else {	
		
		$(document).ready(function() {
		    $("#main").addClass("main2");
			$(".main2").css("marginLeft", "200px");
			$("#mySidenav").css("width", "200px");
			<?php if(PARAM_CONFIG_MODE=="MGM" AND $check_login == 'R25' ){?>
				$(".sidebar-submenu").css("display","block");
				$(".mainmenu .homemenu").attr('style', 'background-color: #21315e !important;margin-top: -5px !important');
			<?php } ?>
		});

		$(".sidebar-menu1").click(function() {
			$("#mySidenav").addClass("sidenav1");
			$("#main").css("marginLeft", "200px");
			$("#mySidenav").css("width", "200px");
		});

		$(".closebtn").click(function() {
			$("#mySidenav").removeClass("sidenav1");
			$("#main").css("marginLeft", "0px");
			$("#mySidenav").css("width", "0px");
		});
	}
	</script>
	<?
}
?>

<script>

$(".sidebar-dropdown > a").click(function() {
  $(".sidebar-submenu").slideUp(200);
  if (
    $(this)
      .parent()
      .hasClass("active")
  ) {
    $(".sidebar-dropdown").removeClass("active");
    $(this)
      .parent()
      .removeClass("active");
  } else {
    $(".sidebar-dropdown").removeClass("active");
    $(this)
      .next(".sidebar-submenu")
      .slideDown(200);
    $(this)
      .parent()
      .addClass("active");
  }
});

</script>


<!-- Sidebar page end -->

<script type="text/javascript">
  
function zoom1(){
  var myImg = document.getElementById("openNav");
  var currWidth = myImg.clientWidth;
  myImg.style.width = "90px";
}
function zoom2(){
  var myImg = document.getElementById("openNav");
  var currWidth = myImg.clientWidth;
  if(currWidth == 100) return false;
  else{
    myImg.style.width = "110px";
  }
}
</script>

<!-- Main page start -->
<div class="new-wrapper">
  <div id="main">

    <div class="main-pagination">
      <div class="row">
        <div class="page-name col-sm-4" style="padding-right: 0px;">
			<?
				if($check_login=='R1'){ $HomePage="col_home.php"; }
				elseif($check_login=='R25'){ $HomePage="stu_home.php"; }
				else{ $HomePage="univ_home.php"; }

				if (PARAM_CONFIG_MODE == "PAHSU" && $check_login=='R25'){
					$GetStuName = get_val("SELECT CONCAT(StuFirstNameEng, ' ',StuMidNameEng, ' ',StuLastNameEng) AS name FROM TabStuPersonal WHERE StuUniqId='".$_SESSION['uniq_id']."' LIMIT 1","name");
					$UserTypName = $GetStuName;
				}
				else
				{
					$UserTypName = $_SESSION['RoleName'];
				}
			?>
			<ol id="breadcrumbs" style="margin-top: 10px; padding-left: 5px;"></ol>
        </div>
        <div class="col-sm-4" style="padding: 0px;">
        	<? if($CgName != ''){?>
        		<div style=" border-right: 1px solid #fff; border-left: 1px solid #fff;text-align: center;">
		          	<h6 style="margin-top: 7px;"></h6>
		          	<p><?php echo $CgCode.' '.$CgName; ?></p>
        		</div>
        	<? } ?>
        </div>
        <div class="page-pagination col-sm-4" style="padding: 0px;float:right">
          <div class="right-pagination">
          	<h6 style="margin-top: 5px;"></h6>
            <span ><label>User Type : </label>&nbsp;<? echo $UserTypName; ?></span>&nbsp;&nbsp;
		  	<span ><span class="glyphicon glyphicon-user"></span>&nbsp;&nbsp;<?php echo $unmae;?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="main-page">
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