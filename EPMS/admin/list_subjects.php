<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$href="list_subjects_pdf.php?a=".base64_encode($EmId)."&b=".base64_encode($sel_branch)."&c=".base64_encode($m_sel_course)."&d=".base64_encode($sel_faculty);
?>
<!DOCTYPE html>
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
.block
{
	display: block;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
	$(document).ready(function(){
		$('.print').hide();
	});
</script>
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form name="sub_list" id="sub_list" method="post" autocomplete="off"> 
		<div class="container-fluid">
			<div class="panel panel-default">
				<div style="padding-top:3px;padding-bottom:3px;" class="panel-heading col-md-12">
					<div style="margin-left:0px;"><b>Subject Master</b>
						<a href="SubjectMasterXls.php" style="float: right;"><input class="btn btn-primary btn-xs" type="button" name="btn_back" value="Subject Master Excel"/></a>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div class="col-md-12" style="margin-top:10px">
						<div class="col-md-2">
							<? select_faculty($condition,"1","","","form-control input-sm","",'ajax_combo3("list_subjects_save.php","#sub_list","#td_course","",".body_overlay","ls_faculty")'); ?>
						</div>
						<div class="col-md-2" id="td_course">
							<? 
								select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("list_subjects_save.php","#sub_list","#td_branch","",".body_overlay","ls_course")');
							?>
						</div>
						<div class="col-md-2" id="td_branch">
							<? select_branch("1","","","form-control input-sm","","",'ajax_combo3("list_subjects_save.php","#sub_list","#td_exam","",".body_overlay","ls_branch")'); ?>
						</div>
						<div class="col-md-2"  id="td_exam">
							<? select_exam("1","","","form-control input-sm","","",'ajax_combo3("list_subjects_save.php","#sub_list","#show_sublist","",".body_overlay","ls_exam")'); ?>
						</div>
						<div class="col-md-4" style="margin-top:21px;">
							<a href='create_subject.php' ><input class="btn btn-success btn-sm" type="button" name="btn_back" value="Add New Subject"/></a>
							<a href="SubjectMasterExmSection.php"><input class="btn btn-primary btn-sm" type="button" name="btn_back" value="Exam Section Excel"/></a>
							<a href='<? echo $href; ?>' target="_blank" class='print'><input class="btn btn-info btn-sm" type="button" value="Print"/></a>
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
				        </div>
					</div>
				</div>
			</div>
		</div>
		<div class="container-fluid" id="show_sublist">
		</div>
	</form>
</body>
</html>