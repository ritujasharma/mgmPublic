<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<script>
function asgn_colgtyp()
{
	document.assi_colg_typ.action="assign_colg_type_save.php";
	return true;
}
function print_colgtyp()
{
	document.assi_colg_typ.action="assign_colg_type_print.php";
	return true;
}
function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}

$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
    width: 1050px;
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
<form method="post" name="assi_colg_typ" id="assi_colg_typ" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Assign College Type</b></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
					<?select_Sfaculty("1","","","form-control input-sm","","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_fac","",".body_overlay","Act_SupFac")');?>
				</div>
				<div class="col-md-2" id="div_fac">
					<?select_faculty("and SFacId='$sel_sup_fact'","1","","","form-control input-sm","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_division","",".body_overlay","ShowDivi")');?>
				</div>
				<div class="col-md-2" id="div_division">
					<?$onclick='ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_dist","",".body_overlay","ShowDist")';
					 select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);?>
				</div>
				<div class="col-md-2" id="div_dist">
					<?$onclick='ajax_combo3("ajax_admin.php","#assi_colg_typ","#div_clgtyp","",".body_overlay","Act_Fac")';
					 select_district("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);?>
				</div>
				<div class="col-md-2" id="div_clgtyp">
					<?select_cgtype("1","","","form-control input-sm","","",'ajax_combo3("ajax_admin.php","#assi_colg_typ","#tab_colg","",".body_overlay","Act_ColgTyp")');?>
				</div>
				<div class="col-md-1" style="margin-top:25px;">
					<button style="width:100%" type="submit" name="assi_btn" id="assi_btn" class="btn btn-primary btn-sm" onclick="return asgn_colgtyp();">Assign</button>
				</div>
				<div class="col-md-1" style="margin-top:25px;">
					<button style="width:100%" type="submit" name="btn_print" id="btn_print" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return print_colgtyp();" disabled>Print</button>
				</div>
				<div class="col-md-2" style="margin-top:25px;">
					<input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...!">
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-10 col-md-offset-1" id="tab_colg">
			
		</div>
	</div>
</div>
</form>
</body>
</html>