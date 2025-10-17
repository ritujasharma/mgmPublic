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
<form name="PreAdmExamAttend" id="PreAdmExamAttend" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Exam Attendance</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2 form-group">
					<?php  select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#TdAdmModeType","",".body_overlay","ShowAdmModeTyp")','1'); ?>
				</div>
				<div class="col-md-3 form-group" id="TdAdmModeType">
					<?php  SelectAdmModeType($condition,$refresh,"form-control input-sm","AdmModeId",$onclick,'1',"Admission Mode Child") ?>
				</div>
				<div class="col-md-2 form-group" id="state">
				    <?php  select_state("1","1","","",$disabled,"",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#Division","",".body_overlay","Division")',"","",'1'); ?>
				</div>
                <div class="col-md-2 form-group" id="Division">
                    <?php  select_district("1","1","","form-control input-sm chosen",$disabled,"1",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#TdCollege","",".body_overlay","Centers")',"1","","",$sel_state,"",'1'); ?>
                </div>
                <div class="col-md-3 form-group" id="TdCollege">
                    <?php  select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","Exam Center",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#ShowStudList","",".body_overlay","ShowStudData")','1'); ?>
                </div>
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#Res","",".body_overlay","SaveAttendance")'>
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
<?php
if($_SESSION['CgId']!='')
{
	?>
	<script>
		$("#state").hide();
		$("#Division").hide();
		$("#TdCollege").hide();
	</script>
	<input type='hidden' name='HidCgId' id='HidCgId' value='<?php echo $_SESSION['CgId']; ?>'>
	<?php
}
?>
</form>
</body>
</html>