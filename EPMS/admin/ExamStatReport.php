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
				font-size:20px;
				padding:2px !important;
				padding-left:05px !important;
			}
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script>
			function ToPdf()
			{
				document.getElementById("ExamStatReport").target = "_blank";
				document.ExamStatReport.action = "TabStudRegFormBulkPdf.php";
				document.ExamStatReport.submit();
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>

    </head>
	<body>
		<form id="ExamStatReport" name="ExamStatReport" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Exam Stat Report</strong>
							</div>
							<div class="col-md-6">
								<!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button> -->
								
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivExmName","",".body_overlay","Session")',"1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivExmName">
								<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivFaculty","",".body_overlay","ExamName")'); ?>
							</div>	

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivCourse","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<!--<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
								<label style="padding-left:0;" class="control-label" for="textinput">Course Level</label><span style="color:red"> *</span>
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1"); ?>
							</div>-->

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivCourse">
								<?
									$condition="where CfFcId='$FacId'";
									if($_SESSION['CgId']!='')
									{
										$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college')";
									}
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivBranch","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<div class="form-group col-md-2 col-sm-12">
								<div id="DivBranch">
									<? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#DivExam","",".body_overlay","Branch");',"",$compl,"1",""); ?>
								</div>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
								<div id="DivExam">
									<? 
										select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#SaveMessage","",".body_overlay","Exam");',$label,"","1");
									?>
								</div>
							</div>
						</div>
						<!-- Line One End -->

						<!-- Line Two Start -->
						<div class="row">
							

							<? if($_SESSION['CgId']==''){?>
								<div class="form-group col-md-3 col-sm-12">
									<label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span>
									<div id="DivCollege">
									<?
										$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
										select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#ShowStudList","",".body_overlay","ShowStudList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
										$Condition="";
									?>
									</div>
								</div>
							<?}?>
							
							<!--<div class="form-group col-md-2" id="TdReportStat">
								<? SelectCodes($condition,"1","form-control input-sm","ExamStat",'ajax_combo3("ExamStatReportSave.php","#ExamStatReport","#ShowStudList","",".body_overlay","ShowStudList")',"1","Exam Type","ExamType",$disabled);
								?>
							</div>-->
					
							<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
							</div>
						</div>
						<!-- Line Two End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
				<div id="ShowStudList" class="table-responsive"></div>
			</div>

		</form>
	</body>
</html>
