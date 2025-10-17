<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>
<!DOCTYPE html>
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
			function To_TabStudRegForm(StuUniqId)
			{
				// document.getElementById("AcadTeacher").target = "_blank";
				document.AcadTeacher.action="TabStudRegForm.php?A="+StuUniqId;
				document.AcadTeacher.submit();
			}
		</script>
    </head>
	<body>
		<form id="AcadTeacher" name="AcadTeacher" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group" action="AcdSubTechListXls.php">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<strong>Academic Subject Wise Teacher</strong>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2">
	                        <? select_session("","","","","form-control input-sm",$disabled,''); ?>
	                   		</div>
							<div class="form-group col-md-3 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivCoLevel","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
								<label style="padding-left:0;" class="control-label" for="textinput">Course Level</label><span style="color:red"> *</span>
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1"); ?>
							</div>

							<div class="form-group col-md-3 col-sm-12">
								<label style="padding-left:0;" class="control-label" for="textinput">Course</label><span style="color:red"> *</span>
								<div id="DivCourse">
								<?
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivBranch","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<div class="form-group col-md-2 col-sm-12">
								<label style="padding-left:0;" class="control-label" for="textinput">Branch</label><span style="color:red"> *</span>
								<div id="DivBranch">
									<? select_branch("1","","","form-control input-sm",$disabled," ",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivExam","",".body_overlay","Branch");',"",$compl,"1",""); ?>
								</div>
							</div>
						</div>
						<!-- Line One End -->

						<!-- Line Two Start -->
						<div class="row">
							<div class="form-group col-md-3 col-sm-12">
								<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
								<div id="DivExam">
									<? 
										select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#AcadSub","",".body_overlay","Exam");',$label,"","1");
									?>
								</div>
							</div>
							<div class="form-group col-md-3 col-sm-12" id="AcadSub">
								<?
									select_subject($refresh,$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#Sel_College","",".body_overlay","college");');
								?>
							</div>
							<? if (!$_SESSION['CgId']) { ?>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 	unset($CfCgId);
							$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
							$res_sql=fexecute($sql_cg);
							while ($row=farray_fetch($res_sql)) {
								
								$CfCgId[]=$row['CfCgId'];
							}
						  select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$FacId' and CfCgAffStat='CA'","",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#ShowTList","",".body_overlay","ShowTList")'); ?>
						</div>
						<? }?>
							<div class="form-group col-md-2 col-sm-12" id="DivSendCredBtn" style="margin-top:23px;">
								<input type="submit" name="print" id="btn_print" value="Export To Excel" class="btn btn-primary btn-sm"  disabled="disabled" />
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
							</div>
						</div>
						<!-- Line Two End -->

					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
			</div>
			<div id="ShowTList" class="table-responsive abc"></div>
			<div id="SaveMessage"></div>
		</form>
	</body>
</html>
