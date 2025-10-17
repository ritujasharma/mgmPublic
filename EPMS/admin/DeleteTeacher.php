<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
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
function DeleteTeacherRecord(TId)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('DeleteTeacherSave.php','#DeleteTeacher','#DelMsg','','.body_overlay','BtnDelTeacher',TId);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="DeleteTeacher" name="DeleteTeacher" method="POST" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Delete Teacher Details</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="col-md-12" style="height:60px; font-size:12px!important;">
						<div class="col-md-5 form-group">
							<label>Enter ( Name OR Mobile No. OR Email Id OR Aadhaar No. ) To Search</label>
							<input type="text" class="form-control input-sm" name="SearchField" id="SearchField" />
						</div>
						<div class="col-md-1 form-group">
							<div style="margin-top:22px;">  
								<input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("DeleteTeacherSave.php","#DeleteTeacher","#ShowList","",".body_overlay","SearchTeacherDel")' style="width:100%;"/>
                        </div>
						</div>
					</div>
				</div>
			</div>
			<div id="ShowList" class='container-fluid' style="padding:0px;">
				<? include 'DeleteTeacherTbl.php'; ?>
			</div>
			<div id="DelMsg"></div>
		</div>
	</form>
</body>
</html>