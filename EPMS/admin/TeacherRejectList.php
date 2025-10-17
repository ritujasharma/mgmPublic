<?
// TeacherProfileDash.php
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
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form method="post" name="TeacherProfileReject" id="TeacherProfileReject" autocomplete="off" class="form-group">
		<div class="container-fluid">
			<? 
			if($_SESSION['CgId']=="")
			{?>
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<strong>Teacher Reject List</strong>
					</div>
					<div class="panel-body" style="background-color:#EEEEEE;">
						<div class="col-md-2 form-group" id="td_faculty">
							<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherRejectListSave.php","#TeacherProfileReject","#TdFac","",".body_overlay","Faculty")'); ?>
						</div>
						<div class="col-md-2 form-group" id="TdFac">
							<?
								select_college("1",$required,$size,"form-control input-sm",$disabled,"where CfFcId like '%|$sel_faculty|%' ",$label,'ajax_combo3("TeacherRejectListSave.php","#TeacherProfileReject","#ShowTeacherStat","",".body_overlay","ShowList")',$compl,$AllId,$AllLabel, $IncludeCgCode,$name,$IsLabel);
							?>
						</div>
					</div>
				</div>

			<?}	
			?>
			<div class="row" id="ShowTeacherStat">
				<?
					if ($_SESSION['CgId']!="") 
					{
						require_once("TeacherRejectListTbl.php");
					}	
				?>
			</div>
		</div>
		<div id="ResponseDiv"></div>
		<input type="hidden" name="rowcount" id="rowcount" />
	</form>
</body>
</html>