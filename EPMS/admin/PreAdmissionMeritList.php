<?php 
$ShowHeader='1';
$ShowFooter='1';
$ShowPagination=1;
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
function getresult(Url,FormId,ResponseId,LoaderClass) {
			$.ajax({
				url: Url,
				type: "POST",
				data: $(FormId).serialize(),
				beforeSend: function(){$(LoaderClass).show();},
				success: function(data){
					$(ResponseId).html(data);
					$(LoaderClass).hide();
				},
				error: function() 
				{} 	        
			});
		}
</script>
<style>
table thead tr {
	background-color:#d8d6d4;
}
table thead th {
	font-size:11px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:11px;
	padding:2px !important;
	padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
#pdf1, #pdf2{
	margin-top:22px;border-radius: 0px;display: none;
}
</style>
<script>
function ToPdf(pdfname)
{
	var pdfpage
	if (pdfname == 'list1') {  pdfpage = "PreAdmissionMeritListPdf.php"; }
	else if (pdfname == 'list2'){  pdfpage = "PreAdmissionMeritListNewPdf.php"; }
	document.getElementById("PreAdmMarksImport").target = "_blank";
	document.PreAdmMarksImport.action = pdfpage;
	document.PreAdmMarksImport.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="PreAdmMarksImport" id="PreAdmMarksImport" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Merit List</strong>
		</div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<?php  select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("PreAdmissionMeritListSave.php","#PreAdmMarksImport","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp")','1'); ?>
				</div>
				<div class="col-md-3 form-group" id="TdAdmModeType">
					<?php  SelectAdmModeType(" and AdmModeType=0",$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
				<div class="col-md-1" style="margin-right: 25px;">
					<button name="pdf1" id="pdf1" class="btn btn-success btn-sm" onclick='ToPdf("list1");'>
					<b>Merit List Format 1</b></button>
				</div>
				<div class="col-md-1">
					<button name="pdf2" id="pdf2" class="btn btn-info btn-sm" onclick='ToPdf("list2");'>
					<b>Merit List Format 2</b></button>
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