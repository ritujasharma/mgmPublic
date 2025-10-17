<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/combo.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$CgCode=get_val("Select CgCode from ". TABLE_COLLEGE ." where CgId='$sel_college'","CgCode");
$disabled1="disabled";
$href="#";
$target="";
if ($m_sel_session!="" and $sel_center!="" and $sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";
	$href="student_count_pdf.php?sel_session=$m_sel_session&sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_center=$sel_center";
	$target="_blank";
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 600px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
label { font-size:12px; }
</style>
</head>
<body>
<form name="assign_role" id="assign_role" method="POST" autocomplete="off" action="">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Total Student Count Report</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-12">
					<div class="col-md-2">
					<? select_session("1","0","","form-control input-sm",$disabled); ?>
					</div>
					<div class="col-md-4">
					<?	select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick)?>
					</div>
					<div class="col-md-3">
					<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</div>
					<div class="col-md-3">
					<? select_course("","1","0","","form-control input-sm",$disabled);?>
					</div>
					
				</div>
				<div class="col-md-12">
					<div class="col-md-3">
					<? 
					select_center("1","0","","form-control input-sm",$disabled,"  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH')"); ?>
					</div>
					<div class="col-md-3">
					<div style="margin-top:22px;">
						<a href='<?echo $href;?>' target="<?echo $target;?>" class="btn btn-primary btn-sm" <? echo $disabled1; ?> >Genrate Report</a>
						<!-- <button class="btn btn-primary btn-sm" type="submit" name="btn_save" onclick="return save()" title="Click here to assign...!" >Genrate Report</button> -->
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
					</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>