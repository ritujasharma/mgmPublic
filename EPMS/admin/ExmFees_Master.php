<?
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

$stu_type=$_REQUEST['stu_type'];
$m_sub_cou=$_REQUEST['m_sub_cou'];
$mode=$_REQUEST['mode'];

?>
<!doctype html>
<html>
<head>	
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script type="text/javascript">
function check_valid_num(val,id)
{ 
	if (parseInt(val) < 0 || isNaN(val)) 
	{
		alert("Please Enter Numbers Only...!");
		$(id).val("");
		$(id).focus();
	}
}	
$(document).ready(function(){
   $("input:text").val("0"); 
});
</script>


<style type="text/css">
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.tdclass{
		padding-bottom: 5px !important;
		padding-top: 5px !important;
	}

</style>
</head>
<body>
<div class="container-fluid" >
<form name="fees_master" id="fees_master" method="post" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>	
<div class="panel panel-default" style="margin-top:10px;">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Fees Master</b></div>
<div class="panel-body">
<? $width=100/10; $style="style='font-size:14px;;padding:0px 3px 0px 3px; border:0px; white-space:nowrap;'"?>	
<div class="row">
	<div class="form-group col-md-2">
		<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ExamFeesSave.php","#fees_master","#TdExmName","",".body_overlay","Session");'); ?>
	</div>
	<div class="form-group col-md-2" id="TdExmName">
		<?select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdFaculty","",".body_overlay","ExamName")'); ?>
	</div>
	<div class="form-group col-md-2" id="TdFaculty">
		<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdCourse","",".body_overlay","Faculty")'); ?>
	</div>
	<div class="form-group col-md-2" id="TdCourse">
		<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdBranch","",".body_overlay","TdCourse")'); ?>
	</div>
	<div class="form-group col-md-2" id="TdBranch">
		<? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesSave.php","#fees_master","#TdExam","",".body_overlay","Branch")');?>
	</div>
	<div class="form-group col-md-2" id="TdExam">
		<? select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesSave.php","#fees_master","#TdFeetype","",".body_overlay","Exam")'); ?>
	</div>
	<div class="form-group col-md-2" id="TdFeetype">
		<? FeesType("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdStutype","",".body_overlay","Feetype")');?>
	</div>

	<div class="form-group col-md-2" id="TdStutype" style="display: none"></div>
	
	<div class="form-group col-md-2" id="TdPaper" style="display: none" ></div>
	
	<div class="form-group col-md-2" id="TdSubject" style="display: none"></div>
	
	<div class="form-group col-md-2" id="TdOperator" style="display: none"></div>

	<div class="form-group col-md-1" style="padding-top: 22px;">
		 <input class="btn btn-primary btn-sm" type="button" name="save_fees" id="save_fees" value="Save" onclick='ajax_combo3("ExamFeesSave.php","#fees_master","#SaveMsg","",".body_overlay","SaveAttendance")' style="width:100%;"/>
	</div><div id="SaveMsg"></div>
</div>

<div class="row" id="FeeHeads">

</div>
</div>
</div>
</form>
</div>
</body>
</html>
<? include '../shared/footer.php';?>
					
				
		