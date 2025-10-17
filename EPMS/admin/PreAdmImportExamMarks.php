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
<script>
$(document).ready(function (e) {
	$("#PreAdmMarksImport").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "PreAdmImportExamMarksSave.php?spcl_value=UploadFile",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#Res').html(response);
			}	        
	   	});
	}));
});

function ToExcel()
{
    document.getElementById("PreAdmMarksImport").target = "_blank";
    document.PreAdmMarksImport.action = "PreAdmImportExamMarksXsl.php";
    document.PreAdmMarksImport.submit();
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="PreAdmMarksImport" id="PreAdmMarksImport" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Import Exam Marks</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<?php  select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("PreAdmImportExamMarksSave.php","#PreAdmMarksImport","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp")','1'); ?>
				</div>
				<div class="col-md-3 form-group" id="TdAdmModeType">
					<?php  SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
                <div class="col-md-3 form-group" id="TdAdmModeType">
                    <label>Select File To Upload ( CSV Format Only )</label> <font color='red'><b>*</b></font>
					<input type='file' class="form-control input-sm" name='PreAdmMarksImportFile' id='PreAdmMarksImportFile'>
				</div>
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="submit" name="UpFile" id="UpFile" value="Upload File" style="margin-top:22px;" onclick='return ajax_combo3("PreAdmImportExamMarksSave.php","#PreAdmMarksImport","#Res","",".body_overlay","SaveAttendance")' disabled>
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="DownFile" id="DownFile" value="Download File" style="margin-top:22px;" onclick='ToExcel();' disabled>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
			</div>	
		</div>
	</div>
	<div id="ShowStudList" class="abc"></div>
	<div id="Res"></div>
	<input type="hidden" name="rowcount" id="rowcount" />
</div>
</div>
</form>
</body>
</html>