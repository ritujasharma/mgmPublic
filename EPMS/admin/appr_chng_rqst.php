<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width:1020px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 370px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form name="appr_change_cred" id="appr_change_cred" method="post">
		<div class="container-fluid">
			<div class="col-md-10 col-md-offset-1">
				<div class="well" style="height:550px; padding-top:05px;">
					<legend class="text-center font-weight-bold"><font size="5">Approve Change Request List</font></legend>
					<div class="row">
						<div class="form-group col-md-2">
							<? 
								sel_chng_stat("1",$required,$size,"form-control input-sm","","",'ajax_combo3("ajax_admin.php","#appr_change_cred","#reqst_fld","",".body_overlay","chng_stat");ajax_combo3("ajax_admin.php","#appr_change_cred","#tab_tchr_list","",".body_overlay","appr_chng");');
							?>
						</div>
						<div class="form-group col-md-4" id="reqst_fld">
							<label>Select Field</label>
							<?	$sql_field="select Id, FieldName from CtChngReqstField where Id='0'";
							sel_property("SelField",$sql_field,"Id","FieldName", $SelField,"1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#appr_change_cred","#tab_tchr_list","",".body_overlay","appr_chng");'); ?>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12" id="tab_tchr_list">
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</body>
</html>