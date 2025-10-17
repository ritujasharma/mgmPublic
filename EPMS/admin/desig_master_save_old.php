<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
if($fact_login){
	check_faculty_logged();
}
elseif($scrut_login){
	check_scrutny_logged();
}
elseif($hod_login){
	check_hod_logged();
}
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
<div class="container-fluid">
	<?
	$Des_order =get_val("select DesOrder from " . TABLE_DESIGMASTER . " where DesStat='1' order by DesOrder desc limit 1","DesOrder");
	$Des_order = $Des_order+1;
	$chk_dupli=get_val("select count(*) as cnt from " . TABLE_DESIGMASTER . " where DesName='$desig_name' and DesType='$sel_desig_type'","cnt");
	if($chk_dupli=='0')
	{
		$sql_insert ="INSERT INTO " . TABLE_DESIGMASTER . " (DesCode, DesName, DesShName, DesType, DesStat, DesOrder) VALUES
		('','$desig_name','','$sel_desig_type','1','$Des_order')";
		$result = fexecute($sql_insert);
		if($result)
			{
				alert_sucess("desig_master.php","Designation Added Successfully...!!");
				exit;
			}
			else
			{
				alert_fail("desig_master.php","Unable To Add New Designation. Try again...!!");
				exit;
			}
	}else{

		alert_fail("desig_master.php","Designation Record Already exist...!!");
				exit;
	}
	
	?>
</div>
<? require_once("../shared/footer.php");?>
</body>
</html>