<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>
<html>
<head>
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
	</style>
</head>
<body>
	<form method="post" name="BosFacList" id="BosFacList" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>BOS / Faculty List</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2">
							<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateBosFacListSave.php","#BosFacList","#SaveMsg","",".body_overlay","Session");'); ?>
						</div>
						<div class="form-group col-md-2">
						<?
							SelectAuthMeetType('','1','','','form-control input-sm',$disabled,'MeetType','ajax_combo3("CreateBosFacListSave.php","#BosFacList","#SaveMsg","",".body_overlay","MeetType")');
						?>
						</div>
					</div>
				</div>
			</div>
			<div id="BosFacListTbl" class="row"></div>
		</div>
		<div id="SaveMsg"></div>
		<input type="hidden" name="BosFacChId" id="BosFacChId" />
		<input type="hidden" name="Mode" id="Mode" />
	</form>
	<script>
	function GeneratePdf(BosFacChId)
	{
		$("#BosFacChId").val(BosFacChId);
		$("#BosFacList").attr("target","_blank");
		$("#BosFacList").attr("action","CreateBosFacMemPdf.php");
		$("#BosFacList").submit();
	}
	function CreateAgenda(Mode, BosFacChId)
	{
		$("#BosFacChId").val(BosFacChId);
		$("#Mode").val(Mode);
		$("#BosFacList").attr("target","_blank");
		$("#BosFacList").attr("action","CreateBosFacAgenda.php");
		$("#BosFacList").submit();
	}
	</script>
</body>
</html>