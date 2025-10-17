<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");

?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 840px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="PreAdmFeeConfig" id="PreAdmFeeConfig" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Fees Configuration</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<label> Action Type <span style="color:red;"> * </span> </label>
					<select name="ActionTyp" id="ActionTyp" onchange='ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#Res","",".body_overlay","ActionType")' class='form-control input-sm'>
						<option value=""> Select </option>
						<option value="1"> Admission Mode Child Wise </option>
						<option value="2"> Course Wise  </option>
					</select>
				</div>
				<div class="col-md-2 form-group">
					<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#Res","",".body_overlay","Session")','1'); ?>
				</div>
				<div class="form-group col-md-2" id="TdAdmMode">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#Res","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
				<div class="col-md-2 form-group" id="TdAdmLevel">
					<? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
				</div>
				<div class="col-md-4 form-group" id="TdAdmModeType">
					<? SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
				<div class="form-group col-md-2" id="TdFaculty" style="display:none">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
				</div>
				<div class="form-group col-md-2" id="TdCourse" style="display:none">
					<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#TdBranch","",".body_overlay","Course")',"","","","1"); ?>
				</div>
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("EntExmFeeMasterSave.php","#PreAdmFeeConfig","#Res","",".body_overlay","Btn_save")'>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
			</div>	
		</div>
	</div>
	<div id="ShowList" ></div>
	<div id="Res" ></div>
</div>


</div>
</form>
</body>
</html>