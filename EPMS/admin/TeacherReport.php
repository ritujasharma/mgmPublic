<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
$CgId=$_SESSION['CgId'];
$disabledP="";
if($_SESSION['CgId'])
{
	$Condition=" CgId='$CgId'";
	if($sel_teacher_type=="")
	{
		$disabledP="disabled";
	}	
}
else{
	$Condition=" CgId='$sel_college'";
	if($sel_faculty=="" or $m_sel_course=="" or $sel_college=="" or $sel_teacher_type=="")
	{
		$disabledP="disabled";
	}
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
	table thead tr {
		background-color:#d8d6d4;
	}
	table  th {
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
<script>

function print_cocolg(){
	document.TeacherReport.action="TeacherReportPdf.php";
	return true;
}
</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="TeacherReport" name="TeacherReport" method="POST" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Teacher List</strong>
				<button type="submit" style="float: right;" name="btn_print" id="btn_print" class="btn btn-primary btn-xs" formtarget="_blank" onclick="return print_cocolg();" <? echo $disabledP; ?>>Print</button>
			</div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="col-md-12" style="height:60px; font-size:12px!important;">
						<? if(!$_SESSION['CgId']) {?>
						<div class="col-md-2 form-group" id="td_session">
							<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("TeacherReportSave.php","#TeacherReport","#Session_name","",".body_overlay","Session_name")'); ?>
						</div>
						<div class="col-md-2" id="Session_name">
						<? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherReportSave.php","#TeacherReport","#Sel_Course","",".body_overlay","Sel_Course")'); ?>
						</div>
						<div class="col-md-2" id="Sel_Course">
						<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherReportSave.php","#TeacherReport","#Sel_College","",".body_overlay","Sel_College")');?>
						</div>
						<div class="col-md-4 form-group" id="Sel_College">
						<? 	unset($CfCgId);
							$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$m_sel_session'";
							$res_sql=fexecute($sql_cg);
							while ($row=farray_fetch($res_sql)) {
								
								$CfCgId[]=$row['CfCgId'];
							}
						  select_college("1","","","form-control input-sm chosen",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' )","",'ajax_combo3("TeacherReportSave.php","#TeacherReport","#T_type","",".body_overlay","T_type")'); ?>
							</div>
						<? }?>
						<div class="col-md-2 form-group" id="T_type">
						<? 
						select_teacher_type("1",$required,$size,"form-control input-sm",$disabled,"where CdType='TT' order by CdSeq",'ajax_combo3("TeacherReportSave.php","#TeacherReport","#show_list","",".body_overlay","show_list")');?>
						</div>
					</div>
				</div>
			</div>
		<div id="show_list">
			<? include 'TeacherReportTbl.php'; ?>
		</div>
</div>
	</form>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
</body>
</html>