<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='branch';
?>
<html>
<head>
<script>
function ChngYrsLabel()
{
	var CoPattern=$("#CoPattern").val();
	if(CoPattern=='Y')
	{
		$("#MaxYrLabel").html("No. of Years<font color='red'>*</font>");
	}
	else if(CoPattern=='S')
	{
		$("#MaxYrLabel").html("No. of Semesters<font color='red'>*</font>");
	}
}
function ToPdf()
{
	document.getElementById("branch_info").target = "_blank";
	document.branch_info.action = "BranchMasterPdf.php";
	document.branch_info.submit();
}
</script>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
}
</style>
</head>
<body>
<form method="post" name="branch_info" id="branch_info" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Branch - Pattern Master</strong>
		<button class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
			<a href="BranchMasterXls.php" style="float: right;font-size: 20px;" title="Excel"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-2">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AjaxSaveBranch.php","#branch_info","#td_course","",".body_overlay","ShowCourse")',$FacTitle,"","","1"); ?>
				</div>
				<div class="form-group col-md-2" id="td_course">
					<? select_course(" ","1","","","form-control input-sm",$disabled,'ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","branch_display")'); ?>
				</div>
				<div class="form-group col-md-2" id="td_course">
					<? SelectCodes($condition,"1","form-control input-sm","br_type",'ajax_combo3("AjaxSaveBranch.php","#branch_info","#response_div","",".body_overlay","BrComboHideShow")',$compl,"Entry Type","BrType"); ?>
				</div>
				<div class="col-md-2" id="td_branch">
					<? select_branch("1","","","form-control input-sm","","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#show_sublist","",".body_overlay","ShowExams")','Branch','','1',$name); ?>
				</div>
                <div class="form-group col-md-2">
                    <label id="BrCode">Branch Code</label>
					<input type="text" name="branch_code" id="branch_code" value="<? echo $branch_code;?>" class="form-control input-sm"  <?if(AUTOCLGCODE=='True'){?> readonly <? }?> >
				</div>
                <div class="form-group col-md-2">
                    <label id="BrCode">Branch Name</label>
					<input type="text" name="branch_name" id="branch_name" value="<? echo $branch_name;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
                    <label id="PatternCode">Pattern Code</label>
					<input type="text" name="pattern_code" id="pattern_code" value="<? echo $pattern_code;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
                    <label id="PatternName">Pattern Name</label>
					<input type="text" name="pattern_name" id="pattern_name" value="<? echo $pattern_name;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Admission Open?","IsActive",$IsActive,$disabled,$onclick); ?>
				</div>
                <div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AjaxSaveBranch.php","#branch_info","#branch_display","",".body_overlay","SaveBranch");'/>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="branch_display">
	</div>
	<div id="response_div">
	</div>
</div>
<input type='hidden' name='HidPBrId' id='HidPBrId' >
</form>
<?$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
</body>
</html>