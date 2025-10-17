<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_alert.php");
require_once("shared/funclib/func_combobox.php");
require_once("shared/combo.php");
require_once("shared/table_config.php");
require_once("shared/CustomFunctions.php");
require_once("shared/ResProFunctions.php");
require_once("shared/ParamConfig.php");
require_once("shared/ApiFunctions.php");
extract($_POST);

// student is integrated or standalone value
$FormLock = 'standalone';
$FormLock = CONVO_CERTI; 

$PhpArray=['username','password'];
$AlertArray=['Enter PRN Number','Enter DOB'];
foreach($PhpArray as $index => $PhpEle)
{
	if($$PhpEle=='')
	{
		echo "<font color='red'>Please ".$AlertArray[$index]."...!</font>";
		die();
	}
}
$StuMaster = get_val("SELECT id FROM StudentMaster WHERE RgNo = '$username' AND BirthDate = '$password' LIMIT 1","id");
if($StuMaster == '')
{
	// echo "<font color='red'>No Data Found...!</font>";
	alert_fail('stud_login.php', 'No Data Found...!');
	die();
}
else
{
	date_default_timezone_set('Asia/Kolkata');
	$end_time=date('Y-m-d h:i:sa');
	$StudentRoleId = 'R25';

	// Get Menus
	$SqlMenus="select distinct(MenuId) from CtAssignRight where UserRole='$StudentRoleId' $Condtion";
	$ResMenus=fexecute($SqlMenus);
	while($DatMenu=farray_fetch($ResMenus))
	{
		extract($DatMenu);
		$MenusArray[]=$MenuId;
	}
	$_SESSION['MenusArray']=$MenusArray;
	
	$SqlMenuHeading="select distinct(is_heading) from menu where menu_id IN ( '" . implode($MenusArray, "', '") . "' )";
	$ResMenuHeading=fexecute($SqlMenuHeading);
	while($DatMenuH=farray_fetch($ResMenuHeading))
	{
		extract($DatMenuH);
		$MenuIsHeadArray[]=$is_heading;
	}
	$_SESSION['MenuIsHeadArray']=$MenuIsHeadArray;
	// Get Menus

	$GetStuData = "SELECT * FROM StudentMaster WHERE id = '$StuMaster' LIMIT 1";
	$ResStuData = fexecute($GetStuData);
	$num = fnum_rows($ResStuData);
	$RowStudData = farray_fetch($ResStuData);
	extract($RowStudData);

	$_SESSION['UsrRoleId']=$StudentRoleId;
	$_SESSION['login_id']=$StuMaster;
	$_SESSION['uniq_id'] = $StuMaster;
	$_SESSION['StuRgNo'] = $RgNo;

	?>
	<script type="text/javascript">
		window.location.replace("./admin/stu_home.php");
	</script>
	<?php
}
?>