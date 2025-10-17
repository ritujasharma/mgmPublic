<?
ini_set('display_errors','0');
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['froleid'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function do_this(){
	var checkboxes = document.getElementsByName('ChkCoId[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect All'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="AssignEvalCrit" id="AssignEvalCrit" method="post" autocomplete="off">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Assign Evaluation Criterias</b></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12" >
					<div class="form-group col-md-2">
						<? select_session("1","1","","","form-control input-sm",$disabled,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#td_esession","",".body_overlay","Examination")'); ?>
					</div>
					<div class="col-md-2 form-group" id="td_esession">
						<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#td_faculty","",".body_overlay","Faculty")'); ?>
					</div>
					<div class="form-group col-md-2" id="td_faculty">
						<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#ShowCourses","",".body_overlay","Eval")'); ?>
					</div>
					<div class="form-group col-md-2">
						<? select_eval_crit("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#ShowCourses","",".body_overlay","VarianceCrit")'); ?>
					</div>
					<div class="form-group col-md-2">
						<? variance_crit("1",$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#ShowCourses","",".body_overlay","Course")'); ?>
					</div>
					<div class="form-group col-md-1">
                        <button style="margin-top:22px;" class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#ShowCourses","",".body_overlay","SaveEvalCrit")' title="Click here to assign...!" >Save</button>
                    </div>
					<div class="form-group col-md-1"> 
					    <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"  style="margin-top:22px;" /></a>
                    </div>
				</div>
			</div>
		</div>
		<div class="" id="ShowCourses">
		</div>
	</div>
</form>
</body>
</html>