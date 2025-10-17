<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
?>
<html>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
   width: 1280px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 400px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script>


$(document).ready(function(){
	$("#FeesLevel").change(function()
	{
		$('.abc').hide(); $('#sel_course').val('');$('#sel_faculty').val('');$('#sel_level').val(''); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
		var FeesLevel=$('#FeesLevel').val();
		if(FeesLevel=='2')
		{
			$('#sel_course').prop("disabled",false);
		}
		else if(FeesLevel=='1')
		{
			$('#sel_course').prop("disabled",true);
		}
		
    });


    $("#sel_faculty").change(function(){
		$('.abc').hide(); $('#sel_level').val(''); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
		ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
    });
	
	$("#sel_level").change(function(){
		$('.abc').hide(); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
		var FeesLevel=$('#FeesLevel').val();
		if(FeesLevel=='2')
		{
			ajax_combo3("fees_master_save.php","#fees_master","#show_course","",".body_overlay","show_course");
		}
		if(FeesLevel=='1')
		{
			ajax_combo3("fees_master_save.php","#fees_master","#show_Quota","",".body_overlay","show_Quota");
		}
		ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
		
    });
	
	$("#sel_quota").change(function(){
		$('.abc').hide(); //$('#sel_cgtype').val(''); $('#sel_stutype').val(''); 
		$('#sel_feetype').val('');
		//ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","show_fees");
    });
	
	$("#sel_cgtype").change(function(){
		$('#sel_stutype').val(''); $('#sel_feetype').val('');
    });

    $("#sel_feetype").change(function(){
		$('#sel_crncy').val(''); $('#text_fees').val('');
    });
	
	$("#myInput").on("keyup", function() {
		var value = $(this).val().toLowerCase();
		$("#myTable tr").filter(function() {
		  $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	});
});
function PrintPdf()
{
	document.fees_master.action="ConsoliElgFeesRptTbl.php?mode=pdf";
	return true;
}
</script>
<head>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="fees_master" id="fees_master" method="POST" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>Consolidated Fees Master</b></div>
<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
</div>
</div><br>
<div class="panel-body" style="background-color:#EEEEEE; font-size:12px !important;">
	
	<div class="col-md-2"><?	
		SelectCodes($condition,"","form-control input-sm","FeesLevel",$onclick,$compl,"Fees Level","FEESLVL");?>
	</div>

	<div class="col-md-2"><? select_faculty("","","","","form-control input-sm",$disabled);?></div>

	<div class="col-md-2"><? select_level($condition,"","",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets); ?>
	</div>
	<div class="col-md-2" id="show_course"><? 
	 select_course(" and ".$condiLevelId." and CfCoId in (select CfCoId from ". TABLE_COCOLLEGES ." where CfLevelId in ( '" . implode($sel_level, "', '") . "' ) ) ","1","","","form-control input-sm chosen","",$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,"1",'',""); ?>
	</div>

	<div class="col-md-2"><? 
	select_cgtype("1","","","form-control input-sm",$disabled,'','ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","ShowTbl")'); ?>
	</div>

	<div class="col-md-2" id="show_Quota"><? 
		select_quota("1","","","",$disabled,"",'ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");'); ?>
	</div>
	<div class="col-md-2" style="padding-top: 25px;">
		<a href="univ_home.php"><input class="btn btn-danger btn-xs" type="button" name="btn_back" value="Back"/></a>
		<input type="submit" name="Print" id="Print" value="Print" class="btn btn-primary btn-xs" onclick="return PrintPdf();" formtarget="_blank" disabled>
	</div>	
</div>
</div>
<div id="show_fees">
</div>
</div><input type="hidden" name="PageType" value="Rpt">
</form>
</body>
</html>
<script type="text/javascript">
	$(".chosen").chosen();
</script>