<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<html>
<head>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<script>
function  AvoidSpace(e) {  
	//console.log(this.value);
	if (e.which === 32 &&  e.target.selectionStart === 0) {
		return false;
	}  
}

$(document).ready(function(){
	$(document).on('change','#sel_faculty',function(){
		$("#sel_course").val("");
		$("#sel_branch").val("");
		$("#EmId").val("");
		$("#tsel_subject_mast").val("");
		$("#td_sub_dep_1").empty();
		$("#td_sub_dep_2").empty();
		$("#td_sub_dep_3").empty();
		$("#td_sub_dep_4").empty();
		$("#td_sub_dep_5").empty();
	});

	$(document).on('change','#sel_course',function(){
    	$("#sel_branch").val("");
		$("#EmId").val("");
		$("#tsel_subject_mast").val("");
		$("#td_sub_dep_1").empty();
		$("#td_sub_dep_2").empty();
		$("#td_sub_dep_3").empty();
		$("#td_sub_dep_4").empty();
		$("#td_sub_dep_5").empty();
	});

	$(document).on('change','#sel_branch',function(){
		$("#EmId").val("");
		$("#tsel_subject_mast").val("");
		$("#td_sub_dep_1").empty();
		$("#td_sub_dep_2").empty();
		$("#td_sub_dep_3").empty();
		$("#td_sub_dep_4").empty();
		$("#td_sub_dep_5").empty();
	});

	$(document).on('change','#EmId',function(){
		$("#tsel_subject_mast").val("");
		$("#td_sub_dep_1").empty();
		$("#td_sub_dep_2").empty();
		$("#td_sub_dep_3").empty();
		$("#td_sub_dep_4").empty();
		$("#td_sub_dep_5").empty();
	});
});

function ValForSub()
{
	ajax_combo3("ajax_admin.php","#subject","#SubSaveMsg","",".body_overlay","cts_btn_save");
}

function UpdForSub(upd_id)
{
	ajax_combo3("ajax_admin.php","#subject","#SubUpdMsg","",".body_overlay","cts_btn_upd",upd_id);
}

function ValForPaper()
{
	ajax_combo3("ajax_admin.php","#subject","#PaperSaveMsg","",".body_overlay","cts_btn_save_ppr");
}

function UpdForPpr(upd_id)
{
	ajax_combo3("ajax_admin.php","#subject","#PaperUpdMsg","",".body_overlay","cts_btn_updp",upd_id);
}

function ValForPart()
{
	ajax_combo3("ajax_admin.php","#subject","#PartSaveMsg","",".body_overlay","cts_btn_save_part");
}

function UpdForPart(upd_id)
{
	ajax_combo3("ajax_admin.php","#subject","#PartUpdMsg","",".body_overlay","cts_btn_updpr",upd_id);
}


function DelSub(del_id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("ajax_admin.php","#subject","#SubDelMsg","",".body_overlay","cts_btn_del",del_id);
			},
			cancel: function () {	
			}
		}
	});	
}

function DelPpr(del_id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("ajax_admin.php","#subject","#PprDelMsg","",".body_overlay","cts_btn_delp",del_id);
			},
			cancel: function () {	
			}
		}
	});	
}

function DelPart(del_id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("ajax_admin.php","#subject","#PartDelMsg","",".body_overlay","cts_btn_delpr",del_id);
			},
			cancel: function () {	
			}
		}
	});	
}


function EditSub(edit_id)
{
	$("input").prop('disabled', false);
	$("select").prop('disabled', false);
	ajax_combo3("ajax_admin.php","#subject","#td_subject","",".body_overlay","cts_btn_edit1",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_1","",".body_overlay","cts_btn_edit2",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","",".body_overlay","cts_btn_edit3",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","",".body_overlay","cts_btn_edit4",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","",".body_overlay","cts_btn_edit5",edit_id);
	$("#sel_faculty").prop('disabled', true);
	$("#sel_course").prop('disabled', true);
	$("#sel_branch").prop('disabled', true);
	$("#EmId").prop('disabled', true);
}

function EditPpr(edit_id)
{
	$("input").prop('disabled', false);
	$("select").prop('disabled', false);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","",".body_overlay","cts_btn_editp1",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","",".body_overlay","cts_btn_editp2",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","",".body_overlay","cts_btn_editp3",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_btn_editp4",edit_id);
	$("#sel_faculty").prop('disabled', true);
	$("#sel_course").prop('disabled', true);
	$("#sel_branch").prop('disabled', true);
	$("#EmId").prop('disabled', true);
	$("#tsel_subject_mast").prop('disabled', true);
	$("#sel_entry").prop('disabled', true);
}

function EditPart(edit_id)
{
	$("input").prop('disabled', false);
	$("select").prop('disabled', false);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","",".body_overlay","cts_btn_editpr1",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","",".body_overlay","cts_btn_editpr2",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","",".body_overlay","cts_btn_editpr3",edit_id);
	ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_btn_editpr4",edit_id);
	$("#tsel_head").prop('disabled', true);
}

function Cancel()
{
	$("input").prop('disabled', false);
	$("select").prop('disabled', false);
	$("#tsel_subject_mast").val("");
	$("#td_sub_dep_1").empty();
	$("#td_sub_dep_2").empty();
	$("#td_sub_dep_3").empty();
	$("#td_sub_dep_4").empty();
	$("#td_sub_dep_5").empty();
	$("#td_sub_dep_6").empty();
	ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1");
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="post" name="subject" id="subject" autocomplete="off" class="form-group">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Add Taught Subject</b></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
					<? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#subject","#td_course","",".body_overlay","cts_faculty")'); ?>
				</div>
				<div class="col-md-2" id="td_course">
					<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin.php","#subject","#td_branch","",".body_overlay","cts_course")'); ?>
				</div>
				<div class="col-md-2" id="td_branch">
					<? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#subject","#td_exam","",".body_overlay","cts_branch")'); ?>
				</div>
				<div class="col-md-2" id="td_exam">
					<? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin.php","#subject","#td_subject","","","cts_exam");ajax_combo3("ajax_admin.php","#subject","#div_table","",".body_overlay","cts_exam1")'); ?>
				</div>
				<div class="col-md-2" id="td_subject">
					<? tsubject_master("0","0","","form-control input-sm",$disabled,"",'ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_1","","","cts_subject1");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_2","","","cts_subject2");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_3","","","cts_subject3");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_4","","","cts_subject4");ajax_combo3("ajax_admin.php","#subject","#td_sub_dep_5","",".body_overlay","cts_subject5")'); ?>
				</div>
				<div class="col-md-2" id="td_sub_dep_1">

				</div>
			</div>
			<div class="row" style="margin-top:10px;">
				<div class="col-md-2" id="td_sub_dep_2">

				</div>
				<div class="col-md-2" id="td_sub_dep_3">

				</div>
				<div class="col-md-2" id="td_sub_dep_4">

				</div>
				<div class="col-md-2" id="td_sub_dep_5">
				
				</div>
				<div class="col-md-2" id="td_sub_dep_6">
				
				</div>
				<div class="col-md-2"></div>
			</div>
		</div>
		<div id="EntryTypErr"></div>
		<div id="SubSaveMsg"></div>
		<div id="PaperSaveMsg"></div>
		<div id="PartSaveMsg"></div>
		<div id="SubDelMsg"></div>
		<div id="PprDelMsg"></div>
		<div id="PartDelMsg"></div>
		<!-- <div id="SubEditMsg"></div> -->
		<div id="SubUpdMsg"></div>
		<div id="PaperUpdMsg"></div>
		<div id="PartUpdMsg"></div>
	</div>

	<div id="div_table" class="table-responsive">
		
	</div>
</div>
<input type="hidden" name="marks_validation" id="marks_validation" value="<? echo $marks_validation;?>">
</form>
<? include "../shared/footer.php";?>
</body>
</html>