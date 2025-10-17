<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$teach_login=$_SESSION['troleid'];
$m_mode=$_GET['mode'];

$a=$TeacherId=$_SESSION['TeacherId'];
$b=$TId=$_SESSION['TId'];

if($m_mode=='edit'){
	$b=$TId=$_GET['TId'];
	$a=$TeacherId=$_GET['TeacherId'];
}

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<!DOCTYPE html>
<html>
<head>
<script>
function selection()
{ 
	ajax_combo3("ajax_admin2.php","#teach_exp","#SaveMsg","",".body_overlay","tes_save");
	return true;
}

function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
			var Id=checkboxes[i].id;
			$("#ExpYr"+Id).prop("disabled",false);
			$("#ExpMn"+Id).prop("disabled",false);
		}
		button.value = 'Deselect All'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
			var Id=checkboxes[i].id;
			$("#ExpYr"+Id).val("");
			$("#ExpYr"+Id).prop("disabled",true);
			$("#ExpMn"+Id).val("");
			$("#ExpMn"+Id).prop("disabled",true);
		}
		button.value = 'Select All';
	}
}

$(document).ready(function(){
	$(document).on('change','#sel_faculty_appt',function(){
		$("#sel_course_appt").val("");
		$("#sel_acadsub").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#sel_course_appt',function(){
		$("#sel_acadsub").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#sel_acadsub',function(){
		$("#EmId").val("");
		$("#teaching_subject").val("");
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

    $(document).on('change','#sel_faculty',function(){
		$("#sel_course").val("");
		$("#sel_branch").val("");
		$("#EmId").val("");
		$("#teaching_subject").val("");
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#sel_course',function(){
		$("#sel_branch").val("");
		$("#EmId").val("");
		$("#teaching_subject").val("");
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#sel_branch',function(){
		$("#EmId").val("");
		$("#teaching_subject").val("");
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#EmId',function(){
		$("#teaching_subject").val("");
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#teaching_subject',function(){
		$("#teaching_paper").val("");
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});

	$(document).on('change','#teaching_paper',function(){
		$("#teaching_part").val("");
		$("#div_college_list").empty();
	});
	
	$("#myInput").on("keyup", function() {
		var value = $(this).val().toLowerCase();
		$("#myTable tr").filter(function() {
		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	});
});

function EnableExp(CgId)
{
	var Checked=document.getElementById(CgId).checked;
	if(Checked)
	{
		$("#ExpYr"+CgId).prop("disabled",false);
		$("#ExpMn"+CgId).prop("disabled",false);
	}
	else
	{
		$("#ExpYr"+CgId).val("");
		$("#ExpYr"+CgId).prop("disabled",true);
		$("#ExpMn"+CgId).val("");
		$("#ExpMn"+CgId).prop("disabled",true);
	}
}

function isNumber(evt)
{
	var iKeyCode = (evt.which) ? evt.which : evt.keyCode;
	if ((iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)))
	{
		return false;
	}
	return true;
}
</script>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="changeHashOnLoad();">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form name="teach_exp" id="teach_exp" method="POST">
        <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
            <div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Teaching Experience Summary</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<? $width=100/8; $style="style='padding:0px 3px 0px 3px; border:0px; white-space:nowrap;'"?>
					<div class="row">
						<div class="col-md-6">
							<legend style="font-size:14px;"><b>Academic Subjects</b></legend>
                            <div class="row">
                                <div class="col-md-4">
                                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_course","",".body_overlay","tes_faculty")',"","sel_faculty_appt","sel_faculty_appt"); ?>
                                </div>
                                <div class="col-md-4" id="td_course">
                                    <?php select_course_appt("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_subject","",".body_overlay","tes_course")'); ?>
                                </div>
                                <div class="col-md-4" id="td_subject">
                                    <?php acad_sub("","","","form-control input-sm",$disabled,"where CfFacId='$sel_faculty_appt' and CfCoId='$sel_course_appt'",'','Subject','sel_acadsub','sel_acadsub'); ?>
                                </div>
							</div>
							<div class="row" style="padding-top:10px;">
								<div class="col-md-4" id="div_district">
									<? select_district("1","","","form-control input-sm",$disabled,"1",'ajax_combo3("ajax_admin2.php","#teach_exp","#div_college_list","",".body_overlay","tes_part")'); ?>
                                </div>
								<div class="col-md-8" id="div_district">
									<div style="margin-top:24px;">
										<input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...">
									</div>
                                </div>
								
                            </div>
						</div>
						<div class="col-md-6" style="border-left: solid 1px;">
							<legend style="font-size:14px;"><b>Taught Subjects</b></legend>
							<div class="row">
                                <div class="col-md-3">
                                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_course_exam","",".body_overlay","tes_faculty_exam")',""); ?>
                                </div>

                                <div class="col-md-3" id="td_course_exam">
                                    <?php select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_branch_exam","",".body_overlay","tes_course_exam")',""); ?>
                                </div>

                                <div class="col-md-3" id="td_branch_exam">
                                    <? select_branch("1","","0","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin2.php","#teach_exp","#td_exam_exam","",".body_overlay","tes_branch_exam")',"");?>
                                </div>

                                <div class="col-md-3" id="td_exam_exam">
                                    <? select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_sub","",".body_overlay","tes_exam_exam")'); ?>
                                </div>
                            </div>

                            <div class="row" style="padding-top:10px;">
                                <div class="col-md-3" id="td_taught_sub">
                                    <? TeachingSubject('ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_ppr","",".body_overlay","tes_subject")'); ?>
                                </div>
                                <div class="col-md-3" id="td_taught_ppr">
                                    <? TeachingPaper('ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_part","",".body_overlay","tes_paper")'); ?>
                                </div>

                                <div class="col-md-3" id="td_taught_part">
                                    <? TeachingPart('ajax_combo3("ajax_admin2.php","#teach_exp","#div_college_list","",".body_overlay","tes_part")'); //'ajax_combo3("ajax_admin2.php","#teach_exp","#div_college_list","",".body_overlay","tes_part")'?>
                                </div>
                                
                                <div class="col-md-3">
                                    <div style="margin-top:24px;">
                                        <button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick="return selection()" title="Click Here To Save Teaching Experience...!" >Save</button>
										<?if($m_mode=='edit'){?>
											<a href="list_teacher.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
										<?}?>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
			<div id="div_college_list">
				<? require('teaching_experience_tbl.php'); ?>
			</div>
		</div>
        <div id="SaveMsg"></div>

		<input type="hidden" name="TeacherId" id="TeacherId" value="<?echo $TeacherId;?>" />
    </form>
</body>
<?php require_once("../shared/footer.php");?>
</html>