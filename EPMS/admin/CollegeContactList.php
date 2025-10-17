<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
if($CgCode){
	check_logged();
	$sel_college=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");
	$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
}
?>
<html>
<head>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="ColgContactList" id="ColgContactList" method="post" autocomplete="off">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>College Contact List</b></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="row">
					<div class="col-md-2">
						<? select_faculty($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeContactListSave.php","#ColgContactList","#td_college","",".body_overlay","ccl_faculty")'); ?>
					</div>
					<div class="col-md-2" id="td_college">
						<? select_college("1","","","form-control input-sm",""," where CgId=''","",'ajax_combo3("CollegeContactListSave.php","#ColgContactList","#show_contacts","",".body_overlay","ccl_college")'); ?>
					</div>
					<div class="col-md-2">
						<label for="UserType">Contact Type</label>
						<select name="user_type" id="user_type" class="form-control input-sm" onchange='ajax_combo3("CollegeContactListSave.php","#ColgContactList","#show_contacts","",".body_overlay","ccl_college")'>
							<option value="">Select</option>
							<option value="CCR">Result</option>
							<option value="CCE">Eligibility</option>
							<option value="CCA">Academic</option>
							<option value="CCEX">Exam</option>
						<select>
					</div>
				</div>
			</div>
		</div>

		<div class="row" id="show_contacts" style="padding:10px;">

		</div>
	</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>