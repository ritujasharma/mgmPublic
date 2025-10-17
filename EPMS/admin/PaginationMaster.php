<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style>
#overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
#overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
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
</style>

<script>
function getresult(url) {
	$.ajax({
		url: url,
		type: "GET",
		data: $("#ExamFeesMaster").serialize(),
		beforeSend: function(){$("#overlay").show();},
		success: function(data){
		$("#pagination-result").html(data);
		$("#overlay").hide();
		},
		error: function() 
		{} 	        
   });
}
</script>
</head>
<body>
<form method="post" name="ExamFeesMaster" id="ExamFeesMaster" autocomplete="off" class="form-group">
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Examination Fees Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
			<div class="form-group col-md-2" id="td_faculty">
                <? select_login_type("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#TdFaculty","",".body_overlay","ShowFaculty")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PaginationMasterSave.php","#ExamFeesMaster","#pagination-result","","#overlay","");'); ?>
            </div>
		</div>
		</div>
		</div>
	</div>
</div>
<div id="overlay"><div><img src="../images/loading11.gif" width="64px" height="64px"/></div></div>
<div class="page-content col-md-12">
	<div id="pagination-result">
		<input type="hidden" name="rowcount" id="rowcount" />
	</div>
</div>
</form>
</body>
</html>
<script>
getresult("PaginationMasterSave.php");
</script>