<?
// TeacherProfileDash.php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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

		// function ShowList()
		// {
		// 	$("#SearchValue").val("");
		// 	$("#rowcount").val("");
		// 	ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ShowTeacherStat","",".body_overlay","ShowTeacherList");
		// }
		function ShowSearchList()
		{
			$("#rowcount").val("");
			ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ShowTeacherStat","",".body_overlay","ShowTeacherList");
		}
	</script>
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form method="post" name="TeacherProfileDash" id="TeacherProfileDash" autocomplete="off" class="form-group">
		<?if($_SESSION['CgId']==""){?>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Teacher Profile Dashboard</strong></div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="col-md-2 form-group">
						<? 
							if($_SESSION['froleid']!="")
							{
								$Condition="and role_flag in ('C','F')";
							}
							elseif($_SESSION['hroleid']!="")
							{
								$Condition="and role_flag in ('C','F','H')";
							}
							select_login_type("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","UserType")'); ?>
						</div>
						
						<div class="form-group col-md-2">
							<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","Session")'); ?>
						</div>
						<div class="col-md-2 form-group">
							<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","Faculty")'); ?>
						</div>
						<div class="form-group col-md-2">
							<? select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","","",'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#TdCourse","",".body_overlay","ShowCourse")'); ?>
						</div>
						<div class="form-group col-md-4" id="TdCourse">
							<? select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","Course")',"","","","","1","","","1"); ?>
						</div>
						<div class="col-md-2 form-group">
							<? select_affilation("1",$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","AffilatedTo")'); ?>
						</div>
						<div class="col-md-2 form-group">
							<? select_affi_status("1",$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","AffilatedStatus")'); ?>
						</div>
						<div class="col-md-4 form-group">
							<div style="margin-top:24px;"></div>
							<input type="text" name="SearchValue" id="SearchValue" class="form-control input-sm" placeholder="Search Here...!" />
						</div>
						<div class="col-md-1 form-group">
							<div style="margin-top:24px;"></div>
							<input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='return ShowSearchList();' style="width:100%;"/>
						</div>
						
					</div>
					<div class="row">
						<div class="col-md-2 form-group">
							<label>Total Teachers</label>
							<input type="text" name="GrandTotal" id="GrandTotal" class="form-control input-sm" readonly />
						</div>
						<div class="col-md-2 form-group">
							<label>Registered Teachers</label>
							<input type="text" name="GrandTotalReg" id="GrandTotalReg" class="form-control input-sm" readonly />
						</div>
						<div class="col-md-2 form-group">
							<label>Un-Registered Teachers</label>
							<input type="text" name="GrandTotalUnReg" id="GrandTotalUnReg" class="form-control input-sm" readonly />
						</div>
						<div class="col-md-2 form-group">
							<label>Not Submitted By Teacher</label>
							<input type="text" name="GrandNACnt" id="GrandNACnt" class="form-control input-sm" readonly />
						</div>
						<div class="col-md-2 form-group">
							<label>Submitted By Teacher</label>
							<input type="text" name="GrandTCnt" id="GrandTCnt" class="form-control input-sm" readonly />
						</div>
					</div>
				</div>
			</div>
		</div>
		<?}?>
		<div class="container-fluid">
			<div class="row" id="ShowTeacherStat">
				<?if($_SESSION['CgId']!=""){
					require_once("TeacherProfileDashTbl.php");
				}?>
			</div>
		</div>
		<div id="ResponseDiv"></div>
		<input type="hidden" name="rowcount" id="rowcount" />
	</form>
</body>
</html>